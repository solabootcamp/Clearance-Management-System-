<?php
require_once '../includes/functions.php';
require_roles(['ADMIN']);
$title='Certificate Management'; $base='../';
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf(); $id=(int)($_POST['id']??0); $action=$_POST['action']??''; $reason=trim($_POST['reason']??'');
 if($action==='revoke'){
  $q=$db->prepare("UPDATE clearance_requests SET certificate_status='REVOKED',certificate_revoked_at=NOW(),certificate_revoked_by=?,certificate_revoke_reason=? WHERE id=? AND certificate_status='CURRENT'");
  $uid=(int)current_user()['id']; $q->bind_param('isi',$uid,$reason,$id); $q->execute(); audit('REVOKE_CERTIFICATE','clearance_request',(string)$id,$reason); flash('success','Certificate revoked successfully.');
 } elseif($action==='restore'){
  $q=$db->prepare("UPDATE clearance_requests SET certificate_status='CURRENT',certificate_revoked_at=NULL,certificate_revoked_by=NULL,certificate_revoke_reason=NULL WHERE id=? AND certificate_token IS NOT NULL"); $q->bind_param('i',$id); $q->execute(); audit('RESTORE_CERTIFICATE','clearance_request',(string)$id,'Certificate restored'); flash('success','Certificate restored as current.');
 }
 redirect('certificates.php');
}
$filter=$_GET['status']??'';
$sql="SELECT cr.*,CONCAT(s.first_name,' ',s.middle_name,' ',s.last_name) student_name FROM clearance_requests cr JOIN students s ON s.student_id=cr.student_id WHERE cr.certificate_token IS NOT NULL";
$params=[]; if(in_array($filter,['CURRENT','REVOKED','NOT_ISSUED'],true)){ $sql.=' AND cr.certificate_status=?'; $params[]=$filter; } $sql.=' ORDER BY cr.certificate_issued_at DESC,cr.id DESC';
$q=$db->prepare($sql); if($params){$q->bind_param('s',$params[0]);} $q->execute(); $rows=$q->get_result()->fetch_all(MYSQLI_ASSOC);
require '../includes/header.php';
?>
<div class="page-head"><div><h1>Certificate Management</h1><div class="subtext">Monitor current and revoked digitally verifiable certificates.</div></div></div>
<div class="card"><div class="actions"><a class="btn secondary" href="certificates.php">All</a><a class="btn secondary" href="certificates.php?status=CURRENT">Current</a><a class="btn secondary" href="certificates.php?status=REVOKED">Revoked</a></div>
<div class="table-wrap"><table><tr><th>No.</th><th>Student</th><th>Certificate No.</th><th>Status</th><th>Issued</th><th>Action</th></tr>
<?php foreach($rows as $r): ?><tr><td>#<?= (int)$r['id'] ?></td><td><?= e($r['student_name']) ?><br><small><?= e($r['student_id']) ?></small></td><td><?= e($r['certificate_number']??'-') ?></td><td><?= e($r['certificate_status']??'NOT_ISSUED') ?></td><td><?= e($r['certificate_issued_at']??'-') ?></td><td><form method="post" style="display:inline"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><?php if(($r['certificate_status']??'')==='CURRENT'): ?><input name="reason" placeholder="Reason (optional)"><button class="btn danger" name="action" value="revoke">Revoke</button><?php elseif(($r['certificate_status']??'')==='REVOKED'): ?><button class="btn" name="action" value="restore">Restore</button><?php endif; ?></form></td></tr><?php endforeach; ?>
</table></div></div>
<?php require '../includes/footer.php'; ?>
