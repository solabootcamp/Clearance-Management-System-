<?php
require_once '../includes/functions.php';
require_roles(['ADMIN']);

$title = 'Officer Management';
$base = '../';
$error = '';
$search = trim($_GET['q'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';
    $userId = (int)($_POST['user_id'] ?? 0);
    $officeId = (int)($_POST['office_id'] ?? 0);

    if ($action === 'assign' && $userId > 0 && $officeId > 0) {
        $officeCheck = $db->prepare('SELECT id,name FROM offices WHERE id=? AND active=1');
        $officeCheck->bind_param('i', $officeId);
        $officeCheck->execute();
        $officeRow = $officeCheck->get_result()->fetch_assoc();

        $userCheck = $db->prepare("SELECT id,role FROM users WHERE id=? AND role IN ('OFFICER','REGISTRAR') AND active=1");
        $userCheck->bind_param('i', $userId);
        $userCheck->execute();
        $officerUser = $userCheck->get_result()->fetch_assoc();

        if (!$officeRow) {
            $error = 'Invalid or inactive Office ID.';
        } elseif (!$officerUser) {
            $error = 'Select an active Officer or Registrar account.';
        } elseif ($officerUser['role'] === 'REGISTRAR' && $officeId !== 11) {
            $error = 'Registrar accounts must be assigned to Registrar Office ID 11.';
        } elseif ($officerUser['role'] === 'OFFICER' && $officeId === 11) {
            $error = 'Registrar Office ID 11 can only be assigned to a Registrar account.';
        } else {
            $save = $db->prepare('INSERT INTO officers(user_id,office_id) VALUES(?,?) ON DUPLICATE KEY UPDATE office_id=VALUES(office_id)');
            $save->bind_param('ii', $userId, $officeId);
            if ($save->execute()) {
                audit('ASSIGN_OFFICER_BY_OFFICE_ID', 'officer', (string)$userId, 'office_id='.$officeId.'; office='.$officeRow['name']);
                flash('success', 'Officer successfully assigned using Office ID '.$officeId.'.');
            } else {
                $error = 'Could not save the officer assignment.';
            }
        }
    } elseif ($action === 'remove' && $userId > 0) {
        $remove = $db->prepare('DELETE FROM officers WHERE user_id=?');
        $remove->bind_param('i', $userId);
        $remove->execute();
        audit('REMOVE_OFFICER_ASSIGNMENT', 'officer', (string)$userId);
        flash('success', 'Officer assignment removed.');
    }

    if ($error === '') {
        redirect('officers.php');
    }
}

$users = $db->query("SELECT id,full_name,username,role FROM users WHERE role IN ('OFFICER','REGISTRAR') AND active=1 ORDER BY role,full_name")->fetch_all(MYSQLI_ASSOC);
$offices = $db->query('SELECT id,name FROM offices WHERE active=1 ORDER BY id')->fetch_all(MYSQLI_ASSOC);

$sql = "SELECT a.user_id, u.full_name, u.username, u.email, office.id AS office_id, office.name AS office_name,
               (SELECT COUNT(*) FROM materials m WHERE m.office_id=office.id) AS material_count,
               (SELECT COUNT(*) FROM clearance_items ci WHERE ci.office_id=office.id AND ci.status='PENDING') AS pending_count
        FROM officers a
        JOIN users u ON u.id=a.user_id
        JOIN offices office ON office.id=a.office_id";
if ($search !== '') {
    $sql .= ' WHERE u.full_name LIKE CONCAT("%",?,"%") OR u.username LIKE CONCAT("%",?,"%") OR office.name LIKE CONCAT("%",?,"%") OR CAST(office.id AS CHAR) LIKE CONCAT("%",?,"%")';
    $stmt = $db->prepare($sql.' ORDER BY office.id,u.full_name');
    $stmt->bind_param('ssss', $search, $search, $search, $search);
} else {
    $stmt = $db->prepare($sql.' ORDER BY office.id,u.full_name');
}
$stmt->execute();
$rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$assignedIds = array_map('intval', array_column($db->query('SELECT user_id FROM officers')->fetch_all(MYSQLI_ASSOC), 'user_id'));

require '../includes/header.php';
?>
<div class="page-head"><div><h1>Officer Management</h1><div class="subtext">Assign officers to their offices and assign the Registrar account to Registrar Office ID 11 for its separate office-level review.</div></div></div>
<?php if ($error): ?><div class="alert danger"><?= e($error) ?></div><?php endif; ?>
<div class="card">
<h2>Assign / Change Officer by Office ID</h2>
<form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="assign">
<div class="grid"><div class="form-group"><label>Officer</label><select name="user_id" required><option value="">Select account</option><?php foreach ($users as $u): ?><option value="<?= (int)$u['id'] ?>"><?= e($u['full_name'].' ('.$u['username'].') — '.$u['role']) ?></option><?php endforeach; ?></select></div>
<div class="form-group"><label>Office ID</label><select name="office_id" required><option value="">Select Office ID</option><?php foreach ($offices as $o): ?><option value="<?= (int)$o['id'] ?>">ID <?= (int)$o['id'] ?> — <?= e($o['name']) ?></option><?php endforeach; ?></select></div></div>
<button class="btn">Save Assignment</button></form></div>
<div class="card"><form method="get" class="search-form"><div class="form-group"><label>Search Officer / Office</label><input name="q" value="<?= e($search) ?>" placeholder="Name, username, office or Office ID"></div><button class="btn">Search</button><a class="btn secondary" href="officers.php">Clear</a></form></div>
<div class="card"><h2>Current Assignments</h2><div class="table-wrap"><table><tr><th>Officer</th><th>Username</th><th>Office ID</th><th>Office</th><th>Materials</th><th>Pending Reviews</th><th>Action</th></tr><?php foreach ($rows as $r): ?><tr><td><?= e($r['full_name']) ?></td><td><?= e($r['username']) ?></td><td><strong><?= (int)$r['office_id'] ?></strong></td><td><?= e($r['office_name']) ?></td><td><?= (int)$r['material_count'] ?></td><td><?= (int)$r['pending_count'] ?></td><td><form method="post" class="inline-form" onsubmit="return confirm('Remove this officer assignment?')"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="remove"><input type="hidden" name="user_id" value="<?= (int)$r['user_id'] ?>"><button class="btn danger">Remove</button></form></td></tr><?php endforeach; ?><?php if (!$rows): ?><tr><td colspan="7" class="empty">No officer assignments found.</td></tr><?php endif; ?></table></div></div>
<div class="card"><h2>Unassigned Active Officers</h2><div class="table-wrap"><table><tr><th>Officer</th><th>Username</th><th>Status</th></tr><?php foreach ($users as $u): if (!in_array((int)$u['id'], $assignedIds, true)): ?><tr><td><?= e($u['full_name']) ?></td><td><?= e($u['username']) ?></td><td><span class="badge warning">Needs Office ID assignment</span></td></tr><?php endif; endforeach; ?></table></div></div>
<?php require '../includes/footer.php'; ?>
