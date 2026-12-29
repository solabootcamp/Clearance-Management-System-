<?php

require_once '../includes/functions.php';

require_roles(['REGISTRAR']);

$title = 'Final Approvals';
$base = '../';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verify_csrf();

    $id = (int)($_POST['id'] ?? 0);
    $action = strtoupper(trim($_POST['action'] ?? ''));
    $remark = trim($_POST['remark'] ?? '');
    $registrarId = (int)current_user()['id'];

    if ($id <= 0 || !in_array($action, ['APPROVE', 'REJECT', 'FREE', 'REOPEN'], true)) {
        flash('danger', 'Invalid final clearance decision.');
        redirect('approvals.php');
    }

    if ($action === 'REOPEN') {
        $q = $db->prepare(
            'SELECT student_id FROM clearance_requests WHERE id = ? LIMIT 1'
        );
        if (!$q) {
            die('Database error: ' . e($db->error));
        }
        $q->bind_param('i', $id);
        $q->execute();
        $existing = $q->get_result()->fetch_assoc();

        if ($existing) {
            $q = $db->prepare(
                'SELECT user_id FROM students WHERE student_id = ? LIMIT 1'
            );
            $q->bind_param('s', $existing['student_id']);
            $q->execute();
            $studentUser = $q->get_result()->fetch_assoc();

            $q = $db->prepare(
                'UPDATE clearance_requests
                 SET status = "IN_PROGRESS",
                     final_decision = "PENDING",
                     final_remark = NULL,
                     final_approved_by = NULL,
                     final_approved_at = NULL,
                     certificate_status = "REVOKED",
                     certificate_revoked_at = NOW(),
                     certificate_revoked_by = ?,
                     certificate_revoke_reason = "Registrar reopened final clearance"
                 WHERE id = ?'
            );
            $q->bind_param('ii', $registrarId, $id);
            $q->execute();

            if ($studentUser) {
                notify(
                    (int)$studentUser['user_id'],
                    'Clearance reopened',
                    'The Registrar reopened your clearance request #' . $id . '. Any previous official certificate is no longer valid.'
                );
            }

            audit('REOPEN_FINAL_CLEARANCE', 'clearance', (string)$id, 'Registrar reopened final decision');
            flash('warning', 'Final clearance reopened. Previous certificate is no longer valid.');
        } else {
            flash('danger', 'Clearance request not found.');
        }

        redirect('approvals.php');
    }

    if (in_array($action, ['REJECT', 'FREE'], true) && $remark === '') {
        flash('danger', 'A reason/remark is required when rejecting or freeing a student.');
        redirect('approvals.php');
    }

    $db->begin_transaction();

    try {
        $q = $db->prepare(
            'SELECT
                cr.*,
                s.user_id,
                CONCAT(s.first_name, " ", s.middle_name, " ", s.last_name) AS student_name
             FROM clearance_requests cr
             JOIN students s ON s.student_id = cr.student_id
             WHERE cr.id = ?
             LIMIT 1
             FOR UPDATE'
        );

        if (!$q) {
            throw new RuntimeException('Database error: ' . $db->error);
        }

        $q->bind_param('i', $id);
        $q->execute();
        $r = $q->get_result()->fetch_assoc();

        if (!$r) {
            $db->rollback();
            flash('danger', 'Clearance request not found.');
            redirect('approvals.php');
        }

        if ($action === 'APPROVE' && $r['status'] !== 'COMPLETED') {
            $db->rollback();
            flash('danger', 'You can approve only after all required offices have approved the student.');
            redirect('approvals.php');
        }

        $borrowedMaterials = student_borrowed_materials($r['student_id'], null, true);

        if ($action === 'APPROVE' && !empty($borrowedMaterials)) {
            $db->rollback();
            flash(
                'danger',
                'Cannot approve this student while borrowed material(s) have not been returned: '
                . format_borrowed_materials($borrowedMaterials, true)
                . '. All materials must be returned before final approval.'
            );
            redirect('approvals.php');
        }

        $decision = $action === 'APPROVE'
            ? 'APPROVED'
            : ($action === 'REJECT' ? 'REJECTED' : 'FREE');

        // FREE is an explicit Registrar override: it releases the student even
        // when one or more office decisions are still pending or rejected.
        $newStatus = $decision === 'REJECTED' ? 'REJECTED' : 'COMPLETED';

        $q = $db->prepare(
            'UPDATE clearance_requests
             SET status = ?,
                 final_decision = ?,
                 final_remark = ?,
                 final_approved_by = ?,
                 final_approved_at = NOW(),
                 certificate_status = "NOT_ISSUED",
                 certificate_issued_at = NULL,
                 certificate_revoked_at = NULL,
                 certificate_revoked_by = NULL,
                 certificate_revoke_reason = NULL
             WHERE id = ?'
        );

        if (!$q) {
            throw new RuntimeException('Database error: ' . $db->error);
        }

        $q->bind_param(
            'sssii',
            $newStatus,
            $decision,
            $remark,
            $registrarId,
            $id
        );

        if (!$q->execute()) {
            throw new RuntimeException('Could not save Registrar decision: ' . $q->error);
        }

        $db->commit();
    } catch (Throwable $e) {
        $db->rollback();
        flash('danger', $e->getMessage());
        redirect('approvals.php');
    }

    $auditNote = $remark !== '' ? $remark : 'Final approval granted';
    if ($decision === 'FREE' && !empty($borrowedMaterials)) {
        $auditNote .= ' [Unreturned materials at override: ' . format_borrowed_materials($borrowedMaterials, true) . ']';
    }

    $notificationTitle = match ($decision) {
        'APPROVED' => 'Final clearance approved',
        'REJECTED' => 'Final clearance rejected',
        'FREE' => 'Student cleared by Registrar'
    };

    $notificationMessage = match ($decision) {
        'APPROVED' => 'Your clearance request #' . $id . ' has been finally approved by the Registrar.',
        'REJECTED' => 'Your clearance request #' . $id . ' was rejected by the Registrar. Reason: ' . $remark,
        'FREE' => 'The Registrar has cleared/released you from the remaining clearance requirements for request #' . $id . '. Remark: ' . $remark
    };

    notify((int)$r['user_id'], $notificationTitle, $notificationMessage);

    audit(
        'REGISTRAR_FINAL_' . $decision,
        'clearance',
        (string)$id,
        $auditNote
    );

    flash(
        $decision === 'REJECTED' ? 'warning' : 'success',
        'Registrar decision saved: ' . $decision . '.'
    );

    redirect('approvals.php');
}

$sql = '
    SELECT
        cr.*,
        CONCAT(s.first_name, " ", s.middle_name, " ", s.last_name) AS student_name,
        s.department,
        s.year_of_study,
        s.academic_year,
        s.semester,
        u.full_name AS final_name
    FROM clearance_requests cr
    JOIN students s ON s.student_id = cr.student_id
    LEFT JOIN users u ON u.id = cr.final_approved_by
    ORDER BY
        CASE
            WHEN cr.final_decision = "PENDING" THEN 0
            ELSE 1
        END,
        cr.id DESC
    LIMIT 300
';

$result = $db->query($sql);

if (!$result) {
    die('Could not load final clearance requests: ' . e($db->error));
}

$rows = $result->fetch_all(MYSQLI_ASSOC);

$borrowedByStudent = borrowed_materials_by_student(null);

$readyCount = 0;
$blockedCount = 0;
$pendingFinalCount = 0;
$approvedFinalCount = 0;
$freeCount = 0;
$rejectedFinalCount = 0;
foreach ($rows as $r) {
    $d = ($r['final_decision'] ?? '') !== '' ? $r['final_decision'] : 'PENDING';
    $hasB = !empty($borrowedByStudent[$r['student_id']]);
    if ($hasB) $blockedCount++;
    if ($d === 'PENDING') {
        $pendingFinalCount++;
        if ($r['status'] === 'COMPLETED' && !$hasB) $readyCount++;
    } elseif ($d === 'APPROVED') {
        $approvedFinalCount++;
    } elseif ($d === 'FREE') {
        $freeCount++;
    } elseif ($d === 'REJECTED') {
        $rejectedFinalCount++;
    }
}

require '../includes/header.php';

?>

<div class="page-head">
    <div>
        <h1>Registrar Final Clearance</h1>
        <div class="subtext">
            Review every student's clearance and make the final decision:
            Approve, Reject, or Free/Clear the student.
        </div>
    </div>
    <div class="actions no-print">
        <button type="button" class="btn secondary" data-print>Print List</button>
    </div>
</div>

<div class="grid">
    <div class="stat accent-success"><span>Ready to Approve</span><strong><?= $readyCount ?></strong><small>Offices &amp; materials clear</small></div>
    <div class="stat accent-danger"><span>Blocked by Material</span><strong><?= $blockedCount ?></strong><small>Unreturned borrowed items</small></div>
    <div class="stat accent-warning"><span>Pending Final</span><strong><?= $pendingFinalCount ?></strong><small>Awaiting decision</small></div>
    <div class="stat accent-success"><span>Final Approved</span><strong><?= $approvedFinalCount ?></strong><small>Approved requests</small></div>
    <div class="stat accent-info"><span>Free / Override</span><strong><?= $freeCount ?></strong><small>Registrar overrides</small></div>
    <div class="stat accent-danger"><span>Rejected</span><strong><?= $rejectedFinalCount ?></strong><small>Final rejections</small></div>
</div>

<div class="alert warning">
    <strong>Important:</strong>
    Approve is available only after all offices approve the student <strong>and</strong>
    no borrowed materials remain unreturned in any office.
    Reject and Free require a written reason. Free is a Registrar override
    that releases the student from remaining clearance requirements.
</div>

<div class="card">
    <div class="table-toolbar" data-filter-table="approvalsTable">
        <div class="filter-pills">
            <button type="button" class="filter-pill active" data-filter-value="all">All <span class="pill-count"><?= count($rows) ?></span></button>
            <button type="button" class="filter-pill" data-filter-value="ready">Ready <span class="pill-count"><?= $readyCount ?></span></button>
            <button type="button" class="filter-pill" data-filter-value="blocked">Blocked <span class="pill-count"><?= $blockedCount ?></span></button>
            <button type="button" class="filter-pill" data-filter-value="pending">Pending <span class="pill-count"><?= $pendingFinalCount ?></span></button>
            <button type="button" class="filter-pill" data-filter-value="approved">Approved <span class="pill-count"><?= $approvedFinalCount ?></span></button>
            <button type="button" class="filter-pill" data-filter-value="free">Free <span class="pill-count"><?= $freeCount ?></span></button>
            <button type="button" class="filter-pill" data-filter-value="rejected">Rejected <span class="pill-count"><?= $rejectedFinalCount ?></span></button>
        </div>
        <input type="text" class="live-search-input" data-table-search placeholder="Search student ID, name, department...">
        <span class="table-match-count" data-match-count></span>
    </div>
    <div class="table-wrap">
        <table id="approvalsTable">
            <thead>
            <tr>
                <th data-sort-key>Request</th>
                <th data-sort-key>Student</th>
                <th data-sort-key>Department</th>
                <th data-sort-key>Academic Year</th>
                <th data-sort-key>Office Status</th>
                <th>Borrowed Materials</th>
                <th data-sort-key>Registrar Decision</th>
                <th>Remark</th>
                <th>Action</th>
            </tr>
            </thead>
            <tbody>

            <?php foreach ($rows as $r): ?>
                <?php
                    $decision = $r['final_decision'] ?? 'PENDING';
                    if ($decision === '') {
                        $decision = 'PENDING';
                    }
                    $studentBorrowed = $borrowedByStudent[$r['student_id']] ?? [];
                    $hasBorrowed = !empty($studentBorrowed);
                    $canApprove = $r['status'] === 'COMPLETED' && !$hasBorrowed;
                    $rowTags = strtolower($decision) . ($hasBorrowed ? ' blocked' : '') . (($decision === 'PENDING' && $canApprove) ? ' ready' : '');
                ?>
                <tr data-row data-filter-tags="<?= e($rowTags) ?>">
                    <td>#<?= (int)$r['id'] ?></td>

                    <td>
                        <?= e($r['student_id'] . ' - ' . $r['student_name']) ?>
                    </td>

                    <td><?= e($r['department']) ?></td>

                    <td>
                        <?= e($r['academic_year']) ?>
                        <br>
                        <small><?= e($r['semester']) ?></small>
                    </td>

                    <td><?= status_badge($r['status']) ?></td>

                    <td>
                        <?php if ($hasBorrowed): ?>
                            <span class="badge danger">Not Returned (<?= count($studentBorrowed) ?>)</span>
                            <br>
                            <small><?= e(format_borrowed_materials($studentBorrowed, true)) ?></small>
                        <?php else: ?>
                            <span class="badge success">None</span>
                        <?php endif; ?>
                    </td>

                    <td>
                        <?= status_badge($decision) ?>
                        <br>
                        <small>
                            <?= e($r['final_name'] ?? '') ?>
                            <?= e($r['final_approved_at'] ?? '') ?>
                        </small>
                    </td>

                    <td><?= e($r['final_remark'] ?? '') ?></td>

                    <td>
                        <?php if ($decision === 'PENDING' || $decision === ''): ?>
                            <form method="post" class="final-decision-form">
                                <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                                <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">

                                <textarea
                                    name="remark"
                                    rows="2"
                                    placeholder="Reason / remark (required for Reject or Free)"
                                ></textarea>

                                <select name="action" required>
                                    <option value="">Select decision</option>
                                    <option value="APPROVE" <?= $canApprove ? '' : 'disabled' ?>>
                                        <?= $hasBorrowed ? 'Approve (Blocked — material not returned)' : 'Approve' ?>
                                    </option>
                                    <option value="REJECT">Reject</option>
                                    <option value="FREE">Free / Clear Student</option>
                                </select>

                                <button class="btn success" type="submit">
                                    Save Final Decision
                                </button>
                                <?php if ($hasBorrowed): ?>
                                    <br><small class="muted">Approval is blocked until all borrowed material(s) are returned.</small>
                                <?php endif; ?>
                            </form>
                        <?php else: ?>
                            <span class="small">Decision recorded</span>
                            <form method="post" class="inline-form"
                                  onsubmit="return confirm('Reopen this final decision? The current official certificate will no longer be valid until a new decision and certificate are issued.')">
                                <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                                <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                                <input type="hidden" name="action" value="REOPEN">
                                <button class="btn secondary" type="submit">Reopen</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>

            <?php if (!$rows): ?>
                <tr>
                    <td colspan="9" class="empty">No clearance requests found.</td>
                </tr>
            <?php endif; ?>
            <tr data-dynamic-empty style="display:none"><td colspan="9" class="empty">No matching clearance requests found.</td></tr>
            </tbody>
        </table>
    </div>
</div>

<?php require '../includes/footer.php'; ?>
