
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

/*
|--------------------------------------------------------------------------
| CALCULATE OFFICE STATISTICS
|--------------------------------------------------------------------------
*/

$pendingCount = 0;
$approvedCount = 0;
$rejectedCount = 0;

foreach ($rows as $row) {

    if ($row['status'] === 'PENDING') {
        $pendingCount++;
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

</div>

<div class="grid">

    <div class="stat">

        <span>Pending</span>

        <strong><?= $pendingCount ?></strong>

    </div>

    <div class="stat">

        <span>Approved</span>

        <strong><?= $approvedCount ?></strong>

    </div>

    <div class="stat">

        <span>Rejected</span>

        <strong><?= $rejectedCount ?></strong>

    </div>

</div>

<div class="card">

    <div class="table-wrap">

        <table>

            <tr>
                <th>Student</th>
                <th>Clearance Request</th>
                <th>Overall Progress</th>
                <th>Your Office Decision</th>
                <th>Action</th>
            </tr>

            <?php foreach ($rows as $r): ?>

                <tr>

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

                                    <option value="APPROVED">
                                        Approve
                                    </option>

                                    <option value="REJECTED">
                                        Reject
                                    </option>

                                </select>

                                <button class="btn" type="submit">
                                    <?= (int)($r['rejection_count'] ?? 0) > 0 ? 'Submit Reapproval Decision' : 'Submit Decision' ?>
                                </button>
                                <?php if ((int)($r['rejection_count'] ?? 0) > 0): ?>
                                    <small class="muted">Student resubmitted this item. Your new decision will replace its current PENDING status with APPROVED or REJECTED.</small>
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

        </table>

    </div>

</div>

<?php require '../includes/footer.php'; ?>
