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

    $q = $db->prepare(
        'SELECT
            cr.*,
            s.user_id,
            CONCAT(s.first_name, " ", s.middle_name, " ", s.last_name) AS student_name
         FROM clearance_requests cr
         JOIN students s ON s.student_id = cr.student_id
         WHERE cr.id = ?
         LIMIT 1'
    );

    if (!$q) {
        die('Database error: ' . e($db->error));
    }

    $q->bind_param('i', $id);
    $q->execute();
    $r = $q->get_result()->fetch_assoc();

    if (!$r) {
        flash('danger', 'Clearance request not found.');
        redirect('approvals.php');
    }

    if ($action === 'APPROVE' && $r['status'] !== 'COMPLETED') {
        flash('danger', 'You can approve only after all required offices have approved the student.');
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
        die('Database error: ' . e($db->error));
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
        die('Could not save Registrar decision: ' . e($q->error));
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
        $remark !== '' ? $remark : 'Final approval granted'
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
</div>

<div class="alert warning">
    <strong>Important:</strong>
    Approve is available only after all offices approve the student.
    Reject and Free require a written reason. Free is a Registrar override
    that releases the student from remaining clearance requirements.
</div>

<div class="card">
    <div class="table-wrap">
        <table>
            <tr>
                <th>Request</th>
                <th>Student</th>
                <th>Department</th>
                <th>Academic Year</th>
                <th>Office Status</th>
                <th>Registrar Decision</th>
                <th>Remark</th>
                <th>Action</th>
            </tr>

            <?php foreach ($rows as $r): ?>
                <?php
                    $decision = $r['final_decision'] ?? 'PENDING';
                    if ($decision === '') {
                        $decision = 'PENDING';
                    }
                ?>
                <tr>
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
                                    <option value="APPROVE" <?= $r['status'] === 'COMPLETED' ? '' : 'disabled' ?>>
                                        Approve
                                    </option>
                                    <option value="REJECT">Reject</option>
                                    <option value="FREE">Free / Clear Student</option>
                                </select>

                                <button class="btn success" type="submit">
                                    Save Final Decision
                                </button>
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
                    <td colspan="8" class="empty">No clearance requests found.</td>
                </tr>
            <?php endif; ?>
        </table>
    </div>
</div>

<?php require '../includes/footer.php'; ?>
