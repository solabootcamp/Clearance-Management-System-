<?php
require_once '../includes/functions.php';
require_roles(['STUDENT']);
$title = 'Certificate Status';
$base = '../';
$st = student_for_user((int)current_user()['id']);
$cr = null;
$borrowed = [];
if ($st) {
    $q = $db->prepare("SELECT * FROM clearance_requests WHERE student_id=? ORDER BY id DESC LIMIT 1");
    $q->bind_param('s', $st['student_id']);
    $q->execute();
    $cr = $q->get_result()->fetch_assoc();
    $borrowed = student_borrowed_materials($st['student_id']);
}
require '../includes/header.php';
?>
<div class="page-head">
    <div>
        <h1>Certificate Status</h1>
        <div class="subtext">Check your eligibility, borrowed material clearance, and current digital certificate.</div>
    </div>
    <div class="actions">
        <a class="btn secondary" href="clearance.php">Back to Clearance</a>
    </div>
</div>

<?php if (!empty($borrowed)): ?>
    <div class="alert danger">
        <strong>Certificate Issuance Blocked:</strong>
        You have unreturned borrowed material(s): <?= e(format_borrowed_materials($borrowed, true)) ?>.
        Return all items to the responsible office(s) before requesting your official certificate.
    </div>
<?php endif; ?>

<div class="card">
<?php if (!$cr): ?>
    <div class="alert warning">No clearance request has been found. Submit a clearance request first.</div>
<?php else:
    $finalDecision = $cr['final_decision'] ?? 'PENDING';
    $certState = $cr['certificate_status'] ?? 'NOT_ISSUED';
    $status = 'NOT_ELIGIBLE';
    $message = 'Complete all required office clearances to become eligible.';
    if ($cr['status'] === 'IN_PROGRESS' || $cr['status'] === 'PENDING') {
        $status = 'PROCESSING';
        $message = 'Your clearance is still being processed by one or more offices.';
    }
    if (!empty($borrowed) && $finalDecision !== 'FREE') {
        $status = 'BLOCKED_BY_MATERIAL';
        $message = 'You must return all borrowed materials before final approval and certificate issuance.';
    } elseif ($cr['status'] === 'COMPLETED' && $certState === 'NOT_ISSUED') {
        $status = in_array($finalDecision, ['APPROVED', 'FREE'], true) ? 'ELIGIBLE' : 'AWAITING_FINAL_APPROVAL';
        $message = $status === 'ELIGIBLE'
            ? 'You are eligible to issue your digital clearance certificate.'
            : 'All offices approved. Waiting for final Registrar approval.';
    }
    if ($certState === 'CURRENT') {
        $status = 'CURRENT';
        $message = 'Your current certificate is active and can be verified using its QR code.';
    }
    if ($certState === 'REVOKED') {
        $status = 'REVOKED';
        $message = 'This certificate is no longer valid.';
    }
    ?>
    <div class="section-title-row">
        <h2>Current Status: <?= e(str_replace('_', ' ', $status)) ?></h2>
        <span class="badge <?= in_array($status, ['CURRENT', 'ELIGIBLE'], true) ? 'success' : (in_array($status, ['REVOKED', 'BLOCKED_BY_MATERIAL'], true) ? 'danger' : 'warning') ?>">
            <?= e(str_replace('_', ' ', $status)) ?>
        </span>
    </div>
    <p class="muted"><?= e($message) ?></p>

    <div class="grid">
        <div class="stat accent-info"><span>Clearance Request</span><strong>#<?= (int)$cr['id'] ?></strong></div>
        <div class="stat accent-success"><span>Office Status</span><strong><?= status_badge($cr['status']) ?></strong></div>
        <div class="stat accent-gold"><span>Final Decision</span><strong><?= status_badge($finalDecision) ?></strong></div>
        <div class="stat <?= !empty($borrowed) ? 'accent-danger' : 'accent-success' ?>"><span>Borrowed Items</span><strong><?= count($borrowed) ?></strong><small><?= !empty($borrowed) ? 'Return required' : 'All clear' ?></small></div>
        <div class="stat accent-info">
            <span>Certificate Number</span>
            <strong style="font-size:15px">
                <?= e($cr['certificate_number'] ?? '—') ?>
                <?php if (!empty($cr['certificate_number'])): ?>
                    <button type="button" class="copy-btn" data-copy="<?= e($cr['certificate_number']) ?>">Copy</button>
                <?php endif; ?>
            </strong>
        </div>
    </div>

    <div class="actions">
        <a class="btn" href="certificate.php?id=<?= (int)$cr['id'] ?>">View Certificate</a>
        <a class="btn secondary" href="history.php">Clearance History</a>
    </div>
    <p class="subtext" style="margin-top:12px">Note: The certificate page is always available. Before final approval and full material return, it is displayed as a preview and is not yet an official valid certificate.</p>
<?php endif; ?>
</div>
<?php require '../includes/footer.php'; ?>
