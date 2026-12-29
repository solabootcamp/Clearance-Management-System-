<?php
require_once '../includes/functions.php';
require_roles(['ADMIN']);

$title = 'User Management';
$base = '../';
$error = '';
$search = trim($_GET['q'] ?? '');
$roleFilter = trim($_GET['role'] ?? '');
$statusFilter = trim($_GET['status'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';

    if ($action === 'create') {
        $username = trim($_POST['username'] ?? '');
        $name = trim($_POST['full_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $role = $_POST['role'] ?? '';
        $pass = $_POST['password'] ?? '';

        if ($role === 'STUDENT') {
            $error = 'Student accounts must be created through Registrar > Students so the login account is linked to the required academic student record.';
        } elseif (!$username || !$name || !in_array($role, ['OFFICER','REGISTRAR','ADMIN'], true) || strlen($pass) < 8) {
            $error = 'Complete all required fields and use a password of at least 8 characters.';
        } else {
            try {
                $h = password_hash($pass, PASSWORD_DEFAULT);
                $q = $db->prepare('INSERT INTO users(username,password_hash,role,full_name,email) VALUES(?,?,?,?,?)');
                $q->bind_param('sssss', $username, $h, $role, $name, $email);
                $q->execute();
                $uid = $db->insert_id;
                audit('CREATE_USER', 'user', (string)$uid, 'role='.$role);
                flash('success', 'User account created.');
                redirect('users.php');
            } catch (Throwable $e) {
                $error = 'Could not create account. Username may already exist.';
            }
        }
    } elseif ($action === 'edit') {
        $uid = (int)($_POST['user_id'] ?? 0);
        $name = trim($_POST['full_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $role = $_POST['role'] ?? '';

        $q = $db->prepare('SELECT role FROM users WHERE id=?');
        $q->bind_param('i', $uid);
        $q->execute();
        $old = $q->get_result()->fetch_assoc();

        if (!$old || !$name || !in_array($role, ['STUDENT','OFFICER','REGISTRAR','ADMIN'], true)) {
            $error = 'Invalid user information.';
        } elseif ($uid === (int)current_user()['id'] && $role !== 'ADMIN') {
            $error = 'You cannot remove your own administrator role.';
        } else {
            $q = $db->prepare('SELECT COUNT(*) c FROM students WHERE user_id=?');
            $q->bind_param('i', $uid);
            $q->execute();
            $hasStudent = (int)$q->get_result()->fetch_assoc()['c'] > 0;

            if ($hasStudent && $role !== 'STUDENT') {
                $error = 'A student account must remain a STUDENT role. Use student management for student records.';
            } elseif (!$hasStudent && $role === 'STUDENT') {
                $error = 'A user cannot be changed to STUDENT until a Registrar creates and links the academic student record. Use Registrar > Students.';
            } else {
                $q = $db->prepare('UPDATE users SET full_name=?, email=?, role=? WHERE id=?');
                $q->bind_param('sssi', $name, $email, $role, $uid);
                $q->execute();

                if ($old['role'] === 'OFFICER' && $role !== 'OFFICER') {
                    $q = $db->prepare('DELETE FROM officers WHERE user_id=?');
                    $q->bind_param('i', $uid);
                    $q->execute();
                }

                audit('UPDATE_USER', 'user', (string)$uid, 'role='.$role);
                flash('success', 'User information updated successfully.');
                redirect('users.php');
            }
        }
    } elseif ($action === 'toggle') {
        $uid = (int)($_POST['user_id'] ?? 0);
        if ($uid !== (int)current_user()['id']) {
            $q = $db->prepare('UPDATE users SET active=IF(active=1,0,1) WHERE id=?');
            $q->bind_param('i', $uid);
            $q->execute();
            audit('TOGGLE_USER', 'user', (string)$uid);
            flash('success', 'User status updated successfully.');
        }
        redirect('users.php');
    } elseif ($action === 'reset') {
        $uid = (int)($_POST['user_id'] ?? 0);
        $pass = $_POST['password'] ?? '';
        if (strlen($pass) >= 8) {
            $h = password_hash($pass, PASSWORD_DEFAULT);
            $q = $db->prepare('UPDATE users SET password_hash=? WHERE id=?');
            $q->bind_param('si', $h, $uid);
            $q->execute();
            audit('RESET_PASSWORD', 'user', (string)$uid);
            flash('success', 'Password reset.');
        } else {
            $error = 'Password must be at least 8 characters.';
        }
    } elseif ($action === 'delete') {
        $uid = (int)($_POST['user_id'] ?? 0);
        if ($uid === (int)current_user()['id']) {
            $error = 'You cannot delete your own account.';
        } else {
            $q = $db->prepare('SELECT role FROM users WHERE id=?');
            $q->bind_param('i', $uid);
            $q->execute();
            $target = $q->get_result()->fetch_assoc();

            $q = $db->prepare('SELECT COUNT(*) c FROM students WHERE user_id=?');
            $q->bind_param('i', $uid);
            $q->execute();
            $studentLinked = (int)$q->get_result()->fetch_assoc()['c'] > 0;

            if ($studentLinked) {
                $error = 'Student accounts cannot be permanently deleted because their academic and clearance history must be preserved. Deactivate the account instead.';
            } elseif (!$target) {
                $error = 'User not found.';
            } else {
                $q = $db->prepare('DELETE FROM users WHERE id=?');
                $q->bind_param('i', $uid);
                $q->execute();
                audit('DELETE_USER', 'user', (string)$uid, 'role='.$target['role']);
                flash('success', 'User account deleted.');
                redirect('users.php');
            }
        }
    }
}

$sql = 'SELECT id,username,full_name,email,role,active,created_at FROM users';
$where = [];
$types = '';
$params = [];

if ($search !== '') {
    $where[] = '(username LIKE CONCAT("%",?,"%") OR full_name LIKE CONCAT("%",?,"%") OR email LIKE CONCAT("%",?,"%"))';
    $types .= 'sss';
    array_push($params, $search, $search, $search);
}
if ($roleFilter && in_array($roleFilter, ['STUDENT','OFFICER','REGISTRAR','ADMIN'], true)) {
    $where[] = 'role=?';
    $types .= 's';
    $params[] = $roleFilter;
}
if ($statusFilter === 'active' || $statusFilter === 'inactive') {
    $where[] = 'active=?';
    $types .= 'i';
    $params[] = $statusFilter === 'active' ? 1 : 0;
}

if ($where) {
    $sql .= ' WHERE '.implode(' AND ', $where);
}
$sql .= ' ORDER BY role, full_name';

$q = $db->prepare($sql);
if ($types) {
    $refs = [$types];
    foreach ($params as $k => $v) {
        $refs[] = &$params[$k];
    }
    call_user_func_array([$q, 'bind_param'], $refs);
}
$q->execute();
$rows = $q->get_result()->fetch_all(MYSQLI_ASSOC);

$editId = (int)($_GET['edit'] ?? 0);
$edit = null;
if ($editId) {
    $q = $db->prepare('SELECT id,username,full_name,email,role,active FROM users WHERE id=?');
    $q->bind_param('i', $editId);
    $q->execute();
    $edit = $q->get_result()->fetch_assoc();
}

require '../includes/header.php';
?>

<div class="page-head">
    <div>
        <h1>User Management</h1>
        <div class="subtext">Create, search, modify, activate, reset and safely remove system accounts.</div>
    </div>
</div>

<?php if ($error): ?><div class="alert danger"><?= e($error) ?></div><?php endif; ?>

<div class="card">
    <h2><?= $edit ? 'Modify User' : 'Create User Account' ?></h2>
    <form method="post">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="action" value="<?= $edit ? 'edit' : 'create' ?>">
        <input type="hidden" name="user_id" value="<?= (int)($edit['id'] ?? 0) ?>">

        <div class="grid">
            <?php if (!$edit): ?>
                <div class="form-group"><label>Username</label><input name="username" required></div>
            <?php else: ?>
                <div class="form-group"><label>Username</label><input value="<?= e($edit['username']) ?>" disabled></div>
            <?php endif; ?>
            <div class="form-group"><label>Full Name</label><input name="full_name" required value="<?= e($edit['full_name'] ?? '') ?>"></div>
            <div class="form-group"><label>Email</label><input type="email" name="email" value="<?= e($edit['email'] ?? '') ?>"></div>
            <div class="form-group">
                <label>Role</label>
                <select name="role" required>
                    <?php
                    $availableRoles = $edit
                        ? ['STUDENT', 'OFFICER', 'REGISTRAR', 'ADMIN']
                        : ['OFFICER', 'REGISTRAR', 'ADMIN'];
                    ?>

                    <?php foreach ($availableRoles as $r): ?>
                        <option
                            value="<?= e($r) ?>"
                            <?= ($edit['role'] ?? '') === $r ? 'selected' : '' ?>
                        >
                            <?= e($r) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <?php if (!$edit): ?>
                <div class="form-group"><label>Password</label>
                <input type="password" name="password" minlength="8" required></div>
            <?php endif; ?>
        </div>

        <?php if (!$edit): ?>
            <p class="subtext">
                Student accounts must be registered by the Registrar
                so that each account is connected to a complete student
                academic record.
            </p>
        <?php endif; ?>

        <button class="btn"><?= $edit ? 'Save Changes' : 'Create User' ?></button>
        <?php if ($edit): ?><a class="btn secondary" href="users.php">Cancel</a><?php endif; ?>
    </form>
</div>

<div class="card">
    <h2>Search & Filter Users</h2>
    <form method="get" class="search-form">
        <div class="form-group"><label>Search</label><input name="q" value="<?= e($search) ?>" placeholder="Name, username or email"></div>
        <div class="form-group"><label>Role</label><select name="role"><option value="">All roles</option><?php foreach(['STUDENT','OFFICER','REGISTRAR','ADMIN'] as $r): ?><option value="<?= $r ?>" <?= $roleFilter === $r ? 'selected' : '' ?>><?= $r ?></option><?php endforeach; ?></select></div>
        <div class="form-group"><label>Status</label><select name="status"><option value="">All</option><option value="active" <?= $statusFilter === 'active' ? 'selected' : '' ?>>Active</option><option value="inactive" <?= $statusFilter === 'inactive' ? 'selected' : '' ?>>Inactive</option></select></div>
        <button class="btn">Search</button><a class="btn secondary" href="users.php">Clear</a>
    </form>
</div>

<div class="card">
    <h2>System Users <span class="count-badge"><?= count($rows) ?></span></h2>
    <div class="table-wrap">
        <table>
            <tr><th>Name</th><th>Username</th><th>Role</th><th>Email</th><th>Status</th><th>Created</th><th>Actions</th></tr>
            <?php foreach ($rows as $r): ?>
                <tr>
                    <td><?= e($r['full_name']) ?></td>
                    <td><?= e($r['username']) ?></td>
                    <td><span class="badge info"><?= e($r['role']) ?></span></td>
                    <td><?= e($r['email']) ?></td>
                    <td><?= $r['active'] ? '<span class="badge success">Active</span>' : '<span class="badge secondary">Inactive</span>' ?></td>
                    <td><?= e($r['created_at']) ?></td>
                    <td>
                        <div class="actions">
                            <a class="btn light" href="users.php?edit=<?= (int)$r['id'] ?>">Modify</a>
                            <?php if ((int)$r['id'] !== (int)current_user()['id']): ?>
                                <form method="post" class="inline-form">
                                    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                                    <input type="hidden" name="action" value="toggle">
                                    <input type="hidden" name="user_id" value="<?= (int)$r['id'] ?>">
                                    <button class="btn secondary"><?= $r['active'] ? 'Deactivate' : 'Activate' ?></button>
                                </form>
                                <form method="post" class="inline-form" onsubmit="return confirm('Delete this account permanently?')">
                                    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="user_id" value="<?= (int)$r['id'] ?>">
                                    <button class="btn danger">Delete</button>
                                </form>
                            <?php endif; ?>
                        </div>
                        <form method="post" class="reset-inline">
                            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                            <input type="hidden" name="action" value="reset">
                            <input type="hidden" name="user_id" value="<?= (int)$r['id'] ?>">
                            <input type="password" name="password" minlength="8" placeholder="New password" required>
                            <button class="btn">Reset</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$rows): ?><tr><td colspan="7" class="empty">No users match your search.</td></tr><?php endif; ?>
        </table>
    </div>
</div>

<script>
if ( window.history.replaceState ) {
  window.history.replaceState( null, null, window.location.href );
}
</script>
<?php 
require '../includes/footer.php';
 ?>
