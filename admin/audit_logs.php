<?php
require_once '../includes/functions.php';
require_roles(['ADMIN']);

$title = 'Audit Logs';
$base = '../';
$search = trim($_GET['q'] ?? '');
$actionFilter = trim($_GET['action'] ?? '');
$userFilter = (int)($_GET['user_id'] ?? 0);
$dateFrom = trim($_GET['date_from'] ?? '');
$dateTo = trim($_GET['date_to'] ?? '');

$sql = 'SELECT a.*,u.username,u.full_name FROM audit_logs a LEFT JOIN users u ON u.id=a.user_id';
$where = [];
$types = '';
$params = [];

if ($search !== '') {
    $where[] = '(a.action LIKE CONCAT("%",?,"%") OR a.entity LIKE CONCAT("%",?,"%") OR a.entity_id LIKE CONCAT("%",?,"%") OR a.details LIKE CONCAT("%",?,"%") OR u.username LIKE CONCAT("%",?,"%") OR u.full_name LIKE CONCAT("%",?,"%"))';
    $types .= 'ssssss';
    array_push($params,$search,$search,$search,$search,$search,$search);
}
if ($actionFilter !== '') { $where[]='a.action=?'; $types.='s'; $params[]=$actionFilter; }
if ($userFilter) { $where[]='a.user_id=?'; $types.='i'; $params[]=$userFilter; }
if ($dateFrom !== '') { $where[]='DATE(a.created_at)>=?'; $types.='s'; $params[]=$dateFrom; }
if ($dateTo !== '') { $where[]='DATE(a.created_at)<=?'; $types.='s'; $params[]=$dateTo; }
if ($where) $sql .= ' WHERE '.implode(' AND ',$where);
$sql .= ' ORDER BY a.id DESC LIMIT 300';

$q=$db->prepare($sql);
if($types){$refs=[$types];foreach($params as $k=>$v)$refs[]=&$params[$k];call_user_func_array([$q,'bind_param'],$refs);}
$q->execute();
$rows=$q->get_result()->fetch_all(MYSQLI_ASSOC);

$users=$db->query('SELECT id,username,full_name FROM users ORDER BY full_name')->fetch_all(MYSQLI_ASSOC);
$actions=$db->query('SELECT DISTINCT action FROM audit_logs WHERE action<>"" ORDER BY action')->fetch_all(MYSQLI_ASSOC);

require '../includes/header.php';
?>

<div class="page-head"><div><h1>System Activity & Audit Logs</h1><div class="subtext">Search and review administrative, registrar, officer and student activity.</div></div></div>

<div class="card">
    <form method="get" class="search-form">
        <div class="form-group"><label>Search Activity</label><input name="q" value="<?= e($search) ?>" placeholder="User, action, entity or details"></div>
        <div class="form-group"><label>Action</label><select name="action"><option value="">All actions</option>
        <?php foreach($actions as $a): ?><option value="<?= e($a['action']) ?>" <?= $actionFilter===$a['action']?'selected':'' ?>><?= e($a['action']) ?></option><?php endforeach; ?></select></div>
        <div class="form-group"><label>User</label><select name="user_id"><option value="0">All users</option>
        <?php foreach($users as $usr): ?><option value="<?= $usr['id'] ?>" <?= $userFilter===(int)$usr['id']?'selected':'' ?>><?= e($usr['full_name'].' ('.$usr['username'].')') ?></option><?php endforeach; ?></select></div>
        <div class="form-group"><label>From</label><input type="date" name="date_from" value="<?= e($dateFrom) ?>"></div>
        <div class="form-group"><label>To</label><input type="date" name="date_to" value="<?= e($dateTo) ?>"></div>
        <button class="btn">Search</button><a class="btn secondary" href="audit_logs.php">Clear</a>
    </form>
</div>

<div class="card">
    <h2>Activity Results <span class="count-badge"><?= count($rows) ?></span></h2>
    <div class="table-wrap"><table>
        <tr><th>Date</th><th>User</th><th>Action</th><th>Entity</th><th>ID</th><th>Details</th></tr>
        <?php foreach($rows as $r): ?>
            <tr><td><?= e($r['created_at']) ?></td><td><?= e($r['username'] ? $r['full_name'].' ('.$r['username'].')' : 'System') ?></td><td><span class="badge info"><?= e($r['action']) ?></span></td><td><?= e($r['entity']) ?></td><td><?= e($r['entity_id']) ?></td><td><?= e($r['details']) ?></td></tr>
        <?php endforeach; ?>
        <?php if(!$rows): ?><tr><td colspan="7" class="empty">No activity matches the selected filters.</td></tr><?php endif; ?>
    </table></div>
</div>

<script>
if ( window.history.replaceState ) {
  window.history.replaceState( null, null, window.location.href );
}
</script>

<?php require '../includes/footer.php'; ?>
