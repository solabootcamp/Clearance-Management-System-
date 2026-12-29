<?php
require_once '../includes/functions.php';
require_roles(['STUDENT']);
$title='Certificate Status'; $base='../';
$st=student_for_user((int)current_user()['id']);
$q=$db->prepare("SELECT * FROM clearance_requests WHERE student_id=? ORDER BY id DESC LIMIT 1");
$q->bind_param('s',$st['student_id']); $q->execute(); $cr=$q->get_result()->fetch_assoc();
require '../includes/header.php';
?>
<div class="page-head"><div><h1>Certificate Status</h1><div class="subtext">Check your eligibility and current clearance certificate.</div></div></div>
<div class="card">
<?php if(!$cr): ?>
 <div class="alert danger">No clearance request has been found. Submit a clearance request first.</div>
<?php else:
 $status='NOT_ELIGIBLE'; $message='Complete all required office clearances to become eligible.';
 if($cr['status']==='IN_PROGRESS' || $cr['status']==='PENDING'){ $status='PROCESSING'; $message='Your clearance is still being processed by one or more offices.'; }
 if($cr['status']==='COMPLETED' && ($cr['certificate_status'] ?? 'NOT_ISSUED')==='NOT_ISSUED'){ $status='ELIGIBLE'; $message='You are eligible to issue your digital clearance certificate.'; }
 if(($cr['certificate_status'] ?? '')==='CURRENT'){ $status='CURRENT'; $message='Your current certificate is active and can be verified using its QR code.'; }
 if(($cr['certificate_status'] ?? '')==='REVOKED'){ $status='REVOKED'; $message='This certificate is no longer valid.'; }
 ?>
 <h2>Current Status: <?= e(str_replace('_',' ',$status)) ?></h2>
 <p><?= e($message) ?></p>
 <div class="grid">
  <div class="stat"><span>Clearance Request</span><strong>#<?= (int)$cr['id'] ?></strong></div>
  <div class="stat"><span>Clearance Status</span><strong><?= status_badge($cr['status']) ?></strong></div>
  <div class="stat"><span>Certificate Status</span><strong><?= e(str_replace('_',' ',$cr['certificate_status'] ?? 'NOT_ISSUED')) ?></strong></div>
  <div class="stat"><span>Certificate Number</span><strong><?= e($cr['certificate_number'] ?? '-') ?></strong></div>
 </div>
 <p><a class="btn" href="certificate.php?id=<?= (int)$cr['id'] ?>">View Certificate</a></p>
 <p class="subtext">Note: The certificate page is always available. Before all required offices approve, it is displayed as a clearly marked preview and is not yet an official valid certificate.</p>
 <?php endif; ?>
</div>
<?php require '../includes/footer.php'; ?>
