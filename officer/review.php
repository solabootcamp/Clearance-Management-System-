
<?php

require_once '../includes/functions.php';

require_roles(['OFFICER', 'REGISTRAR']);

$title = 'Office Clearance Review';
$base = '../';

$current = current_user();
$userId = (int)$current['id'];
$isRegistrar = $current['role'] === 'REGISTRAR';

$assignment = $db->prepare(
    'SELECT
        o.id AS office_id,
        o.name AS office_name
     FROM officers a
     JOIN offices o ON o.id = a.office_id
     WHERE a.user_id = ?
     AND o.active = 1
     LIMIT 1'
);

if (!$assignment) {
    die('Could not load office assignment: ' . e($db->error));
}

$assignment->bind_param('i', $userId);
$assignment->execute();

$office = $assignment->get_result()->fetch_assoc();

if (!$office) {
    http_response_code(403);

    exit(
        $isRegistrar
        ? 'Your Registrar account has not been assigned to the Registrar office. Ask the system administrator to assign your account to Office ID 11.'
        : 'Your account has not been assigned to an active clearance office. Contact the system administrator.'
    );
}

$officeId = (int)$office['office_id'];

if ($isRegistrar && $officeId !== 11) {
    http_response_code(403);
    exit('Registrar accounts can review clearance only for the Registrar office (Office ID 11).');
}

if (!$isRegistrar && $officeId === 11) {
    http_response_code(403);
    exit('The Registrar office must be handled by a Registrar account.');
}

/*
|--------------------------------------------------------------------------
| PROCESS OFFICE APPROVAL OR REJECTION
|--------------------------------------------------------------------------
*/

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verify_csrf();

    $itemId = (int)($_POST['item_id'] ?? 0);
    $status = strtoupper(trim($_POST['status'] ?? ''));
    $remark = trim($_POST['remark'] ?? '');

    if (
        $itemId <= 0 ||
        !in_array($status, ['APPROVED', 'REJECTED'], true)
    ) {
        flash('danger', 'Invalid clearance review action.');
        redirect('review.php');
    }

    if ($status === 'REJECTED' && $remark === '') {
        flash('danger', 'Please provide a reason when rejecting a clearance.');
        redirect('review.php');
    }

    $db->begin_transaction();

    try {

        /*
        |--------------------------------------------------------------------------
        | VERIFY STUDENT CLEARANCE ITEM
        |--------------------------------------------------------------------------
        */

        $q = $db->prepare(
            "SELECT
                ci.id,
                ci.clearance_id,
                cr.student_id,
                s.user_id
             FROM clearance_items ci
             JOIN clearance_requests cr
                ON cr.id = ci.clearance_id
             JOIN students s
                ON s.student_id = cr.student_id
             WHERE ci.id = ?
             AND ci.office_id = ?
             AND ci.status = 'PENDING'
             FOR UPDATE"
        );

        if (!$q) {
            throw new Exception($db->error);
        }

        $q->bind_param('ii', $itemId, $officeId);
        $q->execute();

        $row = $q->get_result()->fetch_assoc();

        if (!$row) {
            throw new Exception(
                'This clearance item is not pending, does not exist, or does not belong to your office.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | BLOCK APPROVAL IF STUDENT HAS UNRETURNED BORROWED MATERIALS
        |--------------------------------------------------------------------------
        */

        if ($status === 'APPROVED') {
            $borrowedForOffice = student_borrowed_materials($row['student_id'], $officeId, true);
            if (!empty($borrowedForOffice)) {
                throw new Exception(
                    'Cannot approve this student while borrowed material(s) remain unreturned in '
                    . $office['office_name']
                    . ': '
                    . format_borrowed_materials($borrowedForOffice, false)
                    . '. Mark all borrowed material(s) as returned in Material Lending first.'
                );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | SAVE OFFICE DECISION
        |--------------------------------------------------------------------------
        */
        $reviewerId = $userId;
        $history = $db->prepare("INSERT INTO clearance_item_history(clearance_item_id,old_status,new_status,remark,changed_by,change_note) VALUES(?,'PENDING',?,?,?,'Officer decision')");
        if (!$history) throw new Exception($db->error);
        $history->bind_param('issi', $itemId, $status, $remark, $reviewerId);
        if (!$history->execute()) throw new Exception($history->error);

        $q = $db->prepare(
            "UPDATE clearance_items
             SET
                status = ?,
                remark = ?,
                reviewed_by = ?,
                reviewed_at = NOW()
             WHERE id = ?
             AND office_id = ?
             AND status = 'PENDING'"
        );

        if (!$q) {
            throw new Exception($db->error);
        }

        $q->bind_param(
            'ssiii',
            $status,
            $remark,
            $reviewerId,
            $itemId,
            $officeId
        );

        if (!$q->execute() || $q->affected_rows !== 1) {
            throw new Exception(
                'The clearance review could not be saved.'
            );
        }

        $clearanceId = (int)$row['clearance_id'];

        /*
        |--------------------------------------------------------------------------
        | CALCULATE OVERALL CLEARANCE STATUS
        |--------------------------------------------------------------------------
        */

        $q = $db->prepare(
            "SELECT
                SUM(status = 'PENDING') AS pending_count,
                SUM(status = 'REJECTED') AS rejected_count,
                COUNT(*) AS total_count,
                SUM(status = 'APPROVED') AS approved_count
             FROM clearance_items
             WHERE clearance_id = ?"
        );

        if (!$q) {
            throw new Exception($db->error);
        }

        $q->bind_param('i', $clearanceId);
        $q->execute();

        $counts = $q->get_result()->fetch_assoc();

        $pendingCount = (int)$counts['pending_count'];
        $rejectedCount = (int)$counts['rejected_count'];
        $totalCount = (int)$counts['total_count'];
        $approvedCount = (int)$counts['approved_count'];

        if ($rejectedCount > 0) {

            $newStatus = 'REJECTED';

        } elseif (
            $pendingCount === 0 &&
            $approvedCount === $totalCount
        ) {

            $newStatus = 'COMPLETED';

        } else {

            $newStatus = 'IN_PROGRESS';

        }

        /*
        |--------------------------------------------------------------------------
        | UPDATE CLEARANCE REQUEST
        |--------------------------------------------------------------------------
        */

        $q = $db->prepare(
            "UPDATE clearance_requests
             SET
                status = ?,
                final_decision = 'PENDING',
                final_remark = NULL,
                final_approved_by = NULL,
                final_approved_at = NULL,

                certificate_status =
                    CASE
                        WHEN certificate_status = 'CURRENT'
                        THEN 'REVOKED'
                        ELSE certificate_status
                    END,

                certificate_revoked_at =
                    CASE
                        WHEN certificate_status = 'CURRENT'
                        THEN NOW()
                        ELSE certificate_revoked_at
                    END,

                certificate_revoked_by =
                    CASE
                        WHEN certificate_status = 'CURRENT'
                        THEN ?
                        ELSE certificate_revoked_by
                    END,

                certificate_revoke_reason =
                    CASE
                        WHEN certificate_status = 'CURRENT'
                        THEN 'Office clearance decision changed'
                        ELSE certificate_revoke_reason
                    END

             WHERE id = ?"
        );

        if (!$q) {
            throw new Exception($db->error);
        }

        $q->bind_param(
            'sii',
            $newStatus,
            $reviewerId,
            $clearanceId
        );

        if (!$q->execute()) {
            throw new Exception($q->error);
        }

        /*
        |--------------------------------------------------------------------------
        | COMMIT DATABASE TRANSACTION
        |--------------------------------------------------------------------------
        */

        $db->commit();

        /*
        |--------------------------------------------------------------------------
        | GET REVIEWER IDENTITY
        |--------------------------------------------------------------------------
        */

        $reviewerName = trim(
            (string)($current['full_name'] ?? '')
        );

        if ($reviewerName === '') {

            $reviewerName = (string)(
                $current['username'] ?? 'Authorized officer'
            );

        }

        $officeName = $office['office_name'];

        /*
        |--------------------------------------------------------------------------
        | CREATE STUDENT NOTIFICATION
        |--------------------------------------------------------------------------
        */

        $decisionLabel = (
            $status === 'APPROVED'
            ? 'APPROVED'
            : 'REJECTED'
        );

        $studentMessage =
            'Your clearance was ' .
            $decisionLabel .
            ' by ' .
            $reviewerName .
            ' from the ' .
            $officeName .
            '.';

        if ($remark !== '') {

            $studentMessage .=
                ' Reason/remark: ' .
                $remark .
                '.';

        }

        $studentMessage .=
            ' Decision date: ' .
            date('Y-m-d H:i:s') .
            '.';

        notify(
            (int)$row['user_id'],
            $officeName . ' ' . $decisionLabel . ' your clearance',
            $studentMessage
        );

        /*
        |--------------------------------------------------------------------------
        | AUDIT LOG
        |--------------------------------------------------------------------------
        */

        audit(
            'REVIEW_CLEARANCE_ITEM',
            'clearance_item',
            (string)$itemId,
            $officeName .
            ': ' .
            $status .
            ($remark !== '' ? ' — ' . $remark : '')
        );

        flash(
            'success',
            'Your office decision was saved. The student has been notified.'
        );

    } catch (Throwable $e) {

        $db->rollback();

        flash('danger', $e->getMessage());

    }

    redirect('review.php');
}

/*
|--------------------------------------------------------------------------
| LOAD OFFICE CLEARANCE REQUESTS
|--------------------------------------------------------------------------
*/

$q = $db->prepare(
    "SELECT
        ci.id,
        ci.status,
        ci.remark,
        ci.reviewed_at,
        (SELECT h.remark FROM clearance_item_history h WHERE h.clearance_item_id = ci.id AND h.new_status = 'REJECTED' ORDER BY h.id DESC LIMIT 1) AS previous_rejection_reason,
        (SELECT COUNT(*) FROM clearance_item_history hx WHERE hx.clearance_item_id = ci.id AND hx.old_status = 'PENDING' AND hx.new_status = 'REJECTED') AS rejection_count,

        cr.id AS clearance_id,
        cr.student_id,
        cr.reason,
        cr.requested_at,
        cr.status AS request_status,

        s.first_name,
        s.middle_name,
        s.last_name,
        s.department,
        s.academic_year,
        s.semester

     FROM clearance_items ci

     JOIN clearance_requests cr
        ON cr.id = ci.clearance_id

     JOIN students s
        ON s.student_id = cr.student_id

     WHERE ci.office_id = ?

     ORDER BY
        (ci.status = 'PENDING') DESC,
        ci.id DESC"
);

if (!$q) {
    die('Could not load clearance reviews: ' . e($db->error));
}

$q->bind_param('i', $officeId);
$q->execute();

$rows = $q->get_result()->fetch_all(MYSQLI_ASSOC);

$allBorrowedByStudent = borrowed_materials_by_student(null);

/*
|--------------------------------------------------------------------------
| CALCULATE OFFICE STATISTICS
|--------------------------------------------------------------------------
*/

$pendingCount = 0;
$approvedCount = 0;
$rejectedCount = 0;
$blockedCount = 0;

foreach ($rows as $row) {
    $studentItems = $allBorrowedByStudent[$row['student_id']] ?? [];
    $isOfficeBlocked = false;
    foreach ($studentItems as $b) {
        if ((int)$b['office_id'] === $officeId) {
            $isOfficeBlocked = true;
            break;
        }
    }

    if ($row['status'] === 'PENDING') {
        $pendingCount++;
        if ($isOfficeBlocked) {
            $blockedCount++;
        }
    }

    if ($row['status'] === 'APPROVED') {
        $approvedCount++;
    }

    if ($row['status'] === 'REJECTED') {
        $rejectedCount++;
    }

}

require '../includes/header.php';

?>

<div class="page-head">

    <div>

        <h1>
            <?= e($office['office_name']) ?> Clearance Reviews
        </h1>

        <div class="subtext">

            Review and independently approve or reject students
            for your assigned office.

            <?= $isRegistrar
                ? 'This is the Registrar office-level review, separate from final Registrar approval.'
                : ''
            ?>

        </div>

    </div>

    <div class="actions no-print">
        <button type="button" class="btn secondary" data-print>Print List</button>
    </div>

</div>

<div class="grid">

    <div class="stat accent-warning">

        <span>Pending</span>

        <strong><?= $pendingCount ?></strong>

    </div>

    <div class="stat accent-danger">

        <span>Blocked by Material</span>

        <strong><?= $blockedCount ?></strong>

    </div>

    <div class="stat accent-success">

        <span>Approved</span>

        <strong><?= $approvedCount ?></strong>

    </div>

    <div class="stat accent-danger">

        <span>Rejected</span>

        <strong><?= $rejectedCount ?></strong>

    </div>

</div>

<div class="alert warning">
    <strong>Important:</strong>
    A student cannot be approved while they have any unreturned borrowed material(s)
    from your office. All borrowed items must be marked returned in
    <strong>Material Lending</strong> before approval.
</div>

<div class="card">

    <div class="table-toolbar" data-filter-table="reviewTable">
        <div class="filter-pills">
            <button type="button" class="filter-pill active" data-filter-value="all">All <span class="pill-count"><?= count($rows) ?></span></button>
            <button type="button" class="filter-pill" data-filter-value="pending">Pending <span class="pill-count"><?= $pendingCount ?></span></button>
            <button type="button" class="filter-pill" data-filter-value="blocked">Blocked <span class="pill-count"><?= $blockedCount ?></span></button>
            <button type="button" class="filter-pill" data-filter-value="approved">Approved <span class="pill-count"><?= $approvedCount ?></span></button>
            <button type="button" class="filter-pill" data-filter-value="rejected">Rejected <span class="pill-count"><?= $rejectedCount ?></span></button>
        </div>
        <input type="text" class="live-search-input" data-table-search placeholder="Search student ID, name, department...">
        <span class="table-match-count" data-match-count></span>
    </div>

    <div class="table-wrap">

        <table id="reviewTable">

            <thead>
            <tr>
                <th data-sort-key>Student</th>
                <th data-sort-key>Clearance Request</th>
                <th data-sort-key>Overall Progress</th>
                <th data-sort-key>Your Office Decision</th>
                <th>Action</th>
            </tr>
            </thead>
            <tbody>

            <?php foreach ($rows as $r): ?>
                <?php
                    $studentAllBorrowed = $allBorrowedByStudent[$r['student_id']] ?? [];
                    $officeBorrowed = array_values(array_filter(
                        $studentAllBorrowed,
                        static fn(array $b): bool => (int)$b['office_id'] === $officeId
                    ));
                    $otherBorrowed = array_values(array_filter(
                        $studentAllBorrowed,
                        static fn(array $b): bool => (int)$b['office_id'] !== $officeId
                    ));
                    $hasOfficeBorrowed = !empty($officeBorrowed);
                    $filterTags = strtolower($r['status']) . ($hasOfficeBorrowed && $r['status'] === 'PENDING' ? ' blocked' : '');
                ?>

                <tr data-row data-filter-tags="<?= e($filterTags) ?>">

                    <td>

                        <strong>
                            <?= e($r['student_id']) ?>
                        </strong>

                        <br>

                        <?= e(
                            trim(
                                $r['first_name'] . ' ' .
                                $r['middle_name'] . ' ' .
                                $r['last_name']
                            )
                        ) ?>

                        <br>

                        <small>
                            <?= e($r['department']) ?>
                        </small>

                        <?php if ($hasOfficeBorrowed): ?>
                            <br>
                            <span class="badge danger">Unreturned Material</span>
                            <br>
                            <small>
                                <?= e(format_borrowed_materials($officeBorrowed, false)) ?>
                            </small>
                        <?php elseif (!empty($otherBorrowed)): ?>
                            <br>
                            <span class="badge warning">Borrowed Elsewhere</span>
                            <br>
                            <small>
                                <?= e(format_borrowed_materials($otherBorrowed, true)) ?>
                            </small>
                        <?php endif; ?>

                    </td>

                    <td>

                        <?= e($r['reason']) ?>

                        <br>

                        <small>
                            <?= e(
                                $r['academic_year'] .
                                ' / ' .
                                $r['semester']
                            ) ?>
                        </small>

                        <br>

                        <small>
                            <?= e($r['requested_at']) ?>
                        </small>

                    </td>

                    <td>

                        <?= status_badge($r['request_status']) ?>

                    </td>

                    <td>

                        <?= status_badge($r['status']) ?>

                        <?php if ((int)($r['rejection_count'] ?? 0) > 0): ?>
                            <br><small><strong>Previous rejection:</strong> <?= e($r['previous_rejection_reason'] ?? 'See decision history') ?></small>
                        <?php endif; ?>

                        <br>

                        <small>
                            <?= e($r['remark'] ?? '') ?>
                        </small>

                        <?php if (!empty($r['reviewed_at'])): ?>

                            <br>

                            <small>
                                <?= e($r['reviewed_at']) ?>
                            </small>

                        <?php endif; ?>

                    </td>

                    <td>

                        <?php if ($r['status'] === 'PENDING'): ?>

                            <form method="post">

                                <input
                                    type="hidden"
                                    name="csrf"
                                    value="<?= e(csrf_token()) ?>"
                                >

                                <input
                                    type="hidden"
                                    name="item_id"
                                    value="<?= (int)$r['id'] ?>"
                                >

                                <textarea
                                    name="remark"
                                    rows="2"
                                    placeholder="Reason (required for rejection)"
                                ></textarea>

                                <select name="status" required>

                                    <option value="APPROVED" <?= $hasOfficeBorrowed ? 'disabled' : '' ?>>
                                        <?= $hasOfficeBorrowed ? 'Approve (Blocked — material not returned)' : 'Approve' ?>
                                    </option>

                                    <option value="REJECTED" <?= $hasOfficeBorrowed ? 'selected' : '' ?>>
                                        Reject
                                    </option>

                                </select>

                                <button class="btn" type="submit">
                                    <?= (int)($r['rejection_count'] ?? 0) > 0 ? 'Submit Reapproval Decision' : 'Submit Decision' ?>
                                </button>
                                <?php if ($hasOfficeBorrowed): ?>
                                    <br><small class="muted">Approval is blocked until all borrowed material(s) in your office are marked returned in <a href="lends.php?q=<?= urlencode($r['student_id']) ?>">Material Lending</a>.</small>
                                <?php endif; ?>
                                <?php if ((int)($r['rejection_count'] ?? 0) > 0): ?>
                                    <br><small class="muted">Student resubmitted this item. Your new decision will replace its current PENDING status with APPROVED or REJECTED.</small>
                                <?php endif; ?>

                            </form>

                        <?php else: ?>

                            <span class="small">
                                Decision recorded
                            </span>

                        <?php endif; ?>

                    </td>

                </tr>

            <?php endforeach; ?>

            <?php if (!$rows): ?>

                <tr>

                    <td colspan="5" class="empty">

                        No clearance requests have been submitted
                        for this office yet.

                    </td>

                </tr>

            <?php endif; ?>
            <tr data-dynamic-empty style="display:none"><td colspan="5" class="empty">No matching clearance reviews found.</td></tr>
            </tbody>

        </table>

    </div>

</div>

<?php require '../includes/footer.php'; ?>
