<?php
require_once '../includes/functions.php';
require_roles(['OFFICER']);

$title = 'Cafeteria Student Check';
$base = '../';
$officer = officer_for_user((int)current_user()['id']);
$officeName = trim((string)($officer['office_name'] ?? ''));
$officeId = (int)($officer['office_id'] ?? 0);

if (strcasecmp($officeName, 'Cafeteria') !== 0 || !$officeId) {
    http_response_code(403);
    exit('This page is available only to an assigned Cafeteria officer.');
}

$search = trim($_GET['student_id'] ?? '');
$student = null;
$studentBorrowed = [];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $studentId = trim($_POST['student_id'] ?? '');
    $remark = trim($_POST['remark'] ?? '');
    $cardReceived = isset($_POST['card_received']) && $_POST['card_received'] === '1';
    $status = $cardReceived ? 'CLEARED' : 'PENDING';
    $uid = (int)current_user()['id'];

    if ($studentId === '') {
        flash('danger', 'Enter a valid Student ID.');
        redirect('cafeteria.php');
    }

    $q = $db->prepare('SELECT student_id FROM students WHERE student_id=? LIMIT 1');
    if (!$q) {
        error_log('Cafeteria student lookup prepare failed: '.$db->error);
        flash('danger', 'Could not search for the student. Please contact the administrator.');
        redirect('cafeteria.php?student_id='.rawurlencode($studentId));
    }
    $q->bind_param('s', $studentId);
    $q->execute();
    $studentExists = $q->get_result()->fetch_assoc();
    $q->close();

    if (!$studentExists) {
        flash('danger', 'Student ID was not found.');
        redirect('cafeteria.php?student_id='.rawurlencode($studentId));
    }

    try {
        $db->begin_transaction();

        if ($cardReceived) {
            $borrowedForCafeteria = student_borrowed_materials($studentId, $officeId, true);
            if (!empty($borrowedForCafeteria)) {
                $db->rollback();
                flash(
                    'danger',
                    'Cannot approve Cafeteria clearance while borrowed material(s) remain unreturned: '
                    . format_borrowed_materials($borrowedForCafeteria, false)
                    . '. Mark them returned in Material Lending first.'
                );
                redirect('cafeteria.php?student_id='.rawurlencode($studentId));
            }
        }

        $q = $db->prepare("INSERT INTO cafeteria_checks
            (student_id, meal_card_status, card_received, remark, checked_by, checked_at, card_received_at)
            VALUES (?, ?, ?, ?, ?, NOW(), IF(?=1,NOW(),NULL))
            ON DUPLICATE KEY UPDATE
                meal_card_status=VALUES(meal_card_status),
                card_received=VALUES(card_received),
                remark=VALUES(remark),
                checked_by=VALUES(checked_by),
                checked_at=NOW(),
                card_received_at=IF(VALUES(card_received)=1,NOW(),NULL)");
        if (!$q) {
            throw new RuntimeException('Cafeteria record prepare failed: '.$db->error);
        }
        $q->bind_param('ssisii', $studentId, $status, $cardReceived, $remark, $uid, $cardReceived);
        $q->execute();
        $q->close();

        // Update the cafeteria clearance item only after the officer confirms
        // that the physical meal card has been received in hand.
        $q = $db->prepare('SELECT id FROM clearance_requests WHERE student_id=? ORDER BY id DESC LIMIT 1');
        if (!$q) {
            throw new RuntimeException('Clearance lookup prepare failed: '.$db->error);
        }
        $q->bind_param('s', $studentId);
        $q->execute();
        $clearance = $q->get_result()->fetch_assoc();
        $q->close();

        if ($clearance) {
            $itemStatus = $cardReceived ? 'APPROVED' : 'PENDING';
            $itemRemark = $cardReceived
                ? 'Physical meal card received and verified by Cafeteria officer.'
                : 'Meal card has not yet been physically received.';
            if ($remark !== '') {
                $itemRemark .= ' '.$remark;
            }

            $q = $db->prepare('UPDATE clearance_items
                SET status=?, remark=?, reviewed_by=?, reviewed_at=NOW()
                WHERE clearance_id=? AND office_id=?');
            if (!$q) {
                throw new RuntimeException('Clearance item update prepare failed: '.$db->error);
            }
            $clearanceId = (int)$clearance['id'];
            $q->bind_param('ssiii', $itemStatus, $itemRemark, $uid, $clearanceId, $officeId);
            $q->execute();
            $q->close();

            $q = $db->prepare("SELECT
                    SUM(status='PENDING') AS pending_count,
                    SUM(status='REJECTED') AS rejected_count
                FROM clearance_items WHERE clearance_id=?");
            if (!$q) {
                throw new RuntimeException('Clearance status prepare failed: '.$db->error);
            }
            $q->bind_param('i', $clearanceId);
            $q->execute();
            $counts = $q->get_result()->fetch_assoc() ?: [];
            $q->close();

            $newRequestStatus = ((int)($counts['rejected_count'] ?? 0) > 0)
                ? 'REJECTED'
                : (((int)($counts['pending_count'] ?? 0) > 0) ? 'IN_PROGRESS' : 'COMPLETED');
            $q = $db->prepare('UPDATE clearance_requests SET status=? WHERE id=?');
            if (!$q) {
                throw new RuntimeException('Clearance request update prepare failed: '.$db->error);
            }
            $q->bind_param('si', $newRequestStatus, $clearanceId);
            $q->execute();
            $q->close();
        }

        $db->commit();
        audit('CAFETERIA_MEAL_CARD_CHECK', 'student', $studentId,
            $cardReceived ? 'Physical meal card received; cafeteria clearance approved.' : 'Meal card not received; cafeteria clearance remains pending.');
        flash('success', $cardReceived
            ? 'Meal card received in hand. Cafeteria clearance approved.'
            : 'Record saved. Cafeteria clearance remains pending until the physical meal card is received.');
    } catch (Throwable $e) {
        $db->rollback();
        error_log('Cafeteria workflow error: '.$e->getMessage());
        flash('danger', 'Could not save the cafeteria record. Check the database migration and PHP error log.');
    }

    redirect('cafeteria.php?student_id='.rawurlencode($studentId));
}

if ($search !== '') {
    $sql = 'SELECT s.student_id, s.first_name, s.middle_name, s.last_name,
                   s.department, s.academic_year,
                   c.meal_card_status, c.card_received, c.remark,
                   c.checked_at, c.card_received_at
            FROM students s
            LEFT JOIN cafeteria_checks c ON c.student_id=s.student_id
            WHERE s.student_id=? LIMIT 1';
    $q = $db->prepare($sql);
    if (!$q) {
        error_log('Cafeteria search prepare failed: '.$db->error);
        $error = 'The student record could not be loaded. Please try again.';
    } else {
        $q->bind_param('s', $search);
        $q->execute();
        $student = $q->get_result()->fetch_assoc();
        $q->close();

        if ($student) {
            $studentBorrowed = student_borrowed_materials($student['student_id'], $officeId);
        }
    }
}

require '../includes/header.php';
?>
<div class="page-head">
    <div>
        <h1>Cafeteria Student Check</h1>
        <div class="subtext">Search by Student ID, manage cafeteria materials, and approve clearance only after receiving the physical meal card.</div>
    </div>
    <a class="btn" href="materials.php">Manage Cafeteria Materials</a>
</div>

<?php if ($error): ?><div class="alert danger"><?= e($error) ?></div><?php endif; ?>
<div class="card">
    <form method="get" class="search-form">
        <div class="form-group"><label>Student ID</label><input name="student_id" value="<?= e($search) ?>" placeholder="Enter Student ID" required></div>
        <button class="btn">Search Student</button>
    </form>
</div>
<?php if ($search !== '' && !$student && !$error): ?><div class="alert warning">No student was found with that Student ID.</div><?php endif; ?>
<?php if ($student): ?>
<div class="card">
    <h2><?= e($student['first_name'].' '.$student['middle_name'].' '.$student['last_name']) ?></h2>
    <p><b>Student ID:</b> <?= e($student['student_id']) ?> &nbsp; <b>Department:</b> <?= e($student['department']) ?></p>
    <p><b>Meal card status:</b> <?= e($student['meal_card_status'] ?? 'PENDING') ?></p>
    <?php if (!empty($student['card_received_at'])): ?><p><b>Card received:</b> <?= e($student['card_received_at']) ?></p><?php endif; ?>
    <?php if (!empty($studentBorrowed)): ?>
        <div class="alert danger">
            <strong>Approval Blocked:</strong> This student has unreturned Cafeteria material(s):
            <?= e(format_borrowed_materials($studentBorrowed, false)) ?>.
            Return them in <a href="lends.php?q=<?= urlencode($student['student_id']) ?>">Material Lending</a> before approving Cafeteria clearance.
        </div>
    <?php endif; ?>
    <form method="post">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="student_id" value="<?= e($student['student_id']) ?>">
        <div class="form-group">
            <label>Physical meal card verification</label>
            <label class="checkbox-label">
                <input type="checkbox" name="card_received" value="1" <?= !empty($student['card_received']) ? 'checked' : '' ?> <?= !empty($studentBorrowed) ? 'disabled' : '' ?>>
                I confirm that the student's physical meal card is in my hand and has been received.
            </label>
            <small class="muted"><?= !empty($studentBorrowed) ? 'Disabled until all unreturned Cafeteria materials are returned.' : 'Do not check this box if the student has not handed over the actual meal card.' ?></small>
        </div>
        <div class="form-group"><label>Remark</label><input name="remark" value="<?= e($student['remark'] ?? '') ?>" placeholder="Optional remark"></div>
        <button class="btn success">Save and Update Cafeteria Clearance</button>
    </form>
    <?php if (!empty($student['checked_at'])): ?><p class="subtext">Last checked: <?= e($student['checked_at']) ?></p><?php endif; ?>
</div>
<?php endif; ?>
<?php require '../includes/footer.php'; ?>
