<?php
require_once '../includes/functions.php';
require_roles(['ADMIN']);

$title = 'Office Management';
$base = '../';
$error = '';

$blockedOffices = ['student loan', 'finance'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $action = $_POST['action'] ?? '';
    $id = (int)($_POST['id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $sort = (int)($_POST['sort_order'] ?? 0);

    if ($action === 'add') {
        if (!$name) {
            $error = 'Office name is required.';
        } elseif (in_array(strtolower(trim($name)), $blockedOffices, true)) {
            $error = 'This office is not part of the current clearance structure.';
        } else {
            $q = $db->prepare('INSERT INTO offices(name, description, sort_order) VALUES(?,?,?)');
            $q->bind_param('ssi', $name, $description, $sort);
            if ($q->execute()) {
                audit('CREATE_OFFICE', 'office', (string)$db->insert_id, $name);
                flash('success', 'Office added successfully.');
            } else {
                $error = 'Could not add the office. The name may already exist.';
            }
        }
    } elseif ($action === 'edit' && $id) {
        if (!$name) {
            $error = 'Office name is required.';
        } elseif (in_array(strtolower(trim($name)), $blockedOffices, true)) {
            $error = 'This office is not part of the current clearance structure.';
        } else {
            $q = $db->prepare('UPDATE offices SET name=?, description=?, sort_order=? WHERE id=?');
            $q->bind_param('ssii', $name, $description, $sort, $id);
            if ($q->execute()) {
                audit('UPDATE_OFFICE', 'office', (string)$id, $name);
                flash('success', 'Office updated successfully.');
            } else {
                $error = 'Could not update the office.';
            }
        }
    } elseif ($action === 'toggle' && $id) {
        $q = $db->prepare('UPDATE offices SET active=IF(active=1,0,1) WHERE id=?');
        $q->bind_param('i', $id);
        $q->execute();
        audit('TOGGLE_OFFICE', 'office', (string)$id);
        flash('success', 'Office status updated.');
    }

    if ($error === '') {
        redirect('offices.php');
    }
}

$editId = (int)($_GET['edit'] ?? 0);
$edit = null;

if ($editId) {
    $q = $db->prepare('SELECT * FROM offices WHERE id=? LIMIT 1');
    $q->bind_param('i', $editId);
    $q->execute();
    $edit = $q->get_result()->fetch_assoc();
}

$search = trim($_GET['q'] ?? '');

$sql = "SELECT o.*, COUNT(DISTINCT off.id) assigned_officers, COUNT(DISTINCT m.id) material_count
        FROM offices o
        LEFT JOIN officers off ON off.office_id=o.id
        LEFT JOIN materials m ON m.office_id=o.id";

$params = [];
$types = '';

if ($search !== '') {
    $sql .= ' WHERE (o.name LIKE CONCAT("%",?,"%") OR o.description LIKE CONCAT("%",?,"%"))';
    $types = 'ss';
    $params = [$search, $search];
}

$sql .= ($search === '' ? ' WHERE' : ' AND') . " LOWER(o.name) NOT IN ('student loan','finance') GROUP BY o.id ORDER BY o.active DESC, o.sort_order, o.name";
$q = $db->prepare($sql);
if ($types) {
    $q->bind_param($types, $params[0], $params[1]);
}
$q->execute();
$rows = $q->get_result()->fetch_all(MYSQLI_ASSOC);

require '../includes/header.php';
?>

<div class="page-head">
    <div>
        <h1>Office Management</h1>
        <div class="subtext">Manage active clearance offices, assignments and office inventory.</div>
    </div>
</div>

<?php if ($error): ?>
    <div class="alert danger"><?= e($error) ?></div>
<?php endif; ?>

<div class="card">
    <h2><?= $edit ? 'Modify Office' : 'Add Office' ?></h2>
    <form method="post">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="action" value="<?= $edit ? 'edit' : 'add' ?>">
        <input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">

        <div class="grid">
            <div class="form-group">
                <label>Office Name</label>
                <input name="name" required value="<?= e($edit['name'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Description</label>
                <input name="description" value="<?= e($edit['description'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Sort Order</label>
                <input type="number" name="sort_order" value="<?= e((string)($edit['sort_order'] ?? 0)) ?>">
            </div>
        </div>

        <button class="btn"><?= $edit ? 'Save Changes' : 'Add Office' ?></button>
        <?php if ($edit): ?>
            <a class="btn secondary" href="offices.php">Cancel</a>
        <?php endif; ?>
    </form>
</div>

<div class="card">
    <div class="toolbar">
        <form method="get" class="search-form">
            <div class="form-group">
                <label>Search Offices</label>
                <input name="q" value="<?= e($search) ?>" placeholder="Office name or description">
            </div>
            <button class="btn">Search</button>
            <a class="btn secondary" href="offices.php">Clear</a>
        </form>
    </div>
</div>

<div class="card">
    <h2>Clearance Offices</h2>
    <div class="table-wrap">
        <table>
            <tr>
                <th>Office</th>
                <th>Description</th>
                <th>Officers</th>
                <th>Materials</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>

            <?php foreach ($rows as $r): ?>
                <tr>
                    <td><strong><?= e($r['name']) ?></strong></td>
                    <td><?= e($r['description']) ?></td>
                    <td><?= (int)$r['assigned_officers'] ?></td>
                    <td><?= (int)$r['material_count'] ?></td>
                    <td><?= $r['active'] ? '<span class="badge success">Active</span>' : '<span class="badge secondary">Inactive</span>' ?></td>
                    <td>
                        <div class="actions">
                            <a class="btn light" href="offices.php?edit=<?= (int)$r['id'] ?>">Modify</a>
                            <form method="post" class="inline-form" onsubmit="return confirm('Change this office status?')">
                                <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                                <input type="hidden" name="action" value="toggle">
                                <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                                <button class="btn <?= $r['active'] ? 'danger' : 'success' ?>"><?= $r['active'] ? 'Deactivate' : 'Activate' ?></button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>

            <?php if (!$rows): ?>
                <tr><td colspan="6" class="empty">No offices found.</td></tr>
            <?php endif; ?>
        </table>
    </div>
</div>

<script>
if ( window.history.replaceState ) {
  window.history.replaceState( null, null, window.location.href );
}
</script>
<?php require '../includes/footer.php'; ?>
