<?php

require_once '../includes/functions.php';

require_roles(['OFFICER']);

$title = 'Materials';

$base = '../';

$of = officer_for_user(current_user()['id']);

$officeId = (int)($of['office_id'] ?? 0);
$officeName = (string)($of['office_name'] ?? '');
$isCafeteria = strcasecmp(trim($officeName), 'Cafeteria') === 0;


$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verify_csrf();

    $action = $_POST['action'] ?? '';

    $id = (int)($_POST['id'] ?? 0);

    $name = trim($_POST['name'] ?? '');

    $desc = trim($_POST['description'] ?? '');

    $qty = max(0, (int)($_POST['quantity'] ?? 0));

    if ($action === 'save' && $name) {

        if (!$officeId) {
            $error = 'Your officer account is not assigned to an active office.';
        } elseif ($id) {

            $q = $db->prepare(
                'SELECT quantity,available_quantity
                 FROM materials
                 WHERE id=? AND office_id=?'
            );

            $q->bind_param(
                'ii',
                $id,
                $officeId
            );

            $q->execute();

            $old = $q->get_result()->fetch_assoc();

            if ($old) {

                $borrowed = (int)$old['quantity'] - (int)$old['available_quantity'];

                if ($qty < $borrowed) {

                    $error = 'Total quantity cannot be less than currently borrowed quantity.';

                } else {

                    $available = $qty - $borrowed;

                    $q = $db->prepare(
                        'UPDATE materials
                         SET name=?,description=?,quantity=?,available_quantity=?
                         WHERE id=? AND office_id=?'
                    );

                    $q->bind_param(
                        'ssiiii',
                        $name,
                        $desc,
                        $qty,
                        $available,
                        $id,
                        $officeId
                    );

                    $q->execute();

                    audit(
                        'UPDATE_MATERIAL',
                        'material',
                        (string)$id,
                        $name
                    );

                    flash(
                        'success',
                        'Material updated.'
                    );
                }
            }

        } else {

            $q = $db->prepare(
                'INSERT INTO materials
                (office_id,name,description,quantity,available_quantity,created_by)
                VALUES(?,?,?,?,?,?)'
            );

            $createdBy = (int)current_user()['id'];

            $q->bind_param(
                'issiii',
                $officeId,
                $name,
                $desc,
                $qty,
                $qty,
                $createdBy
            );

            $q->execute();

            audit(
                'CREATE_MATERIAL',
                'material',
                (string)$db->insert_id,
                $name
            );

            flash(
                'success',
                'Material registered.'
            );
        }

    } elseif ($action === 'delete' && $id) {

        $q = $db->prepare(
            "SELECT COUNT(*) c
             FROM lends
             WHERE material_id=? AND status='BORROWED'"
        );

        $q->bind_param(
            'i',
            $id
        );

        $q->execute();

        $c = (int)$q->get_result()->fetch_assoc()['c'];

        if ($c) {

            $error = 'Cannot delete a material with active borrowing records.';

        } else {

            $q = $db->prepare(
                'DELETE FROM materials
                 WHERE id=? AND office_id=?'
            );

            $q->bind_param(
                'ii',
                $id,
                $officeId
            );

            $q->execute();

            audit(
                'DELETE_MATERIAL',
                'material',
                (string)$id
            );

            flash(
                'success',
                'Material removed.'
            );
        }
    }

    if ($error) {
    } else {
        redirect('materials.php');
    }
}

$editId = (int)($_GET['edit'] ?? 0);

$edit = null;

if ($editId) {

    $q = $db->prepare(
        'SELECT *
         FROM materials
         WHERE id=? AND office_id=?'
    );

    $q->bind_param(
        'ii',
        $editId,
        $officeId
    );

    $q->execute();

    $edit = $q->get_result()->fetch_assoc();
}

$q = $db->prepare(
    'SELECT *
     FROM materials
     WHERE office_id=?
     ORDER BY id DESC'
);

$q->bind_param(
    'i',
    $officeId
);

$q->execute();

$rows = $q->get_result()->fetch_all(MYSQLI_ASSOC);

require '../includes/header.php';

?>

<div class="page-head">

    <div>

        <h1>
            Material Management
        </h1>

        <div class="subtext">
            <?=e($of['office_name'] ?? 'Assigned Office')?> inventory.
        </div>

    </div>

</div>

<?php if ($error): ?>

<div class="alert danger">
    <?=e($error)?>
</div>

<?php endif; ?>

<div class="card">

    <h2>
        <?=$edit ? 'Edit Material' : 'Register Material'?>
    </h2>

    <form method="post">

        <input
            type="hidden"
            name="csrf"
            value="<?=e(csrf_token())?>"
        >

        <input
            type="hidden"
            name="action"
            value="save"
        >

        <input
            type="hidden"
            name="id"
            value="<?=$edit['id'] ?? 0?>"
        >

        <div class="grid">

            <div class="form-group">

                <label>
                    Name
                </label>

                <input
                    name="name"
                    required
                    value="<?=e($edit['name'] ?? '')?>"
                >

            </div>

            <div class="form-group">

                <label>
                    Total Quantity
                </label>

                <input
                    type="number"
                    name="quantity"
                    min="0"
                    required
                    value="<?=e((string)($edit['quantity'] ?? 1))?>"
                >

            </div>

            <div class="form-group">

                <label>
                    Description
                </label>

                <input
                    name="description"
                    value="<?=e($edit['description'] ?? '')?>"
                >

            </div>

        </div>

        <button class="btn">
            Save Material
        </button>

        <?php if ($edit): ?>

            <a
                class="btn secondary"
                href="materials.php"
            >
                Cancel
            </a>

        <?php endif; ?>

    </form>

</div>

<div class="card">

    <h2>
        Inventory
    </h2>

    <div class="table-wrap">

        <table>

            <tr>

                <th>Name</th>

                <th>Description</th>

                <th>Total</th>

                <th>Available</th>

                <th>Borrowed</th>

                <th>Actions</th>

            </tr>

            <?php foreach ($rows as $r): ?>

                <?php

                $borrowed = (int)$r['quantity'] - (int)$r['available_quantity'];

                ?>

                <tr>

                    <td>
                        <?=e($r['name'])?>
                    </td>

                    <td>
                        <?=e($r['description'])?>
                    </td>

                    <td>
                        <?=$r['quantity']?>
                    </td>

                    <td>
                        <?=$r['available_quantity']?>
                    </td>

                    <td>
                        <?=$borrowed?>
                    </td>

                    <td>

                        <a
                            class="btn light"
                            href="materials.php?edit=<?=$r['id']?>"
                        >
                            Edit
                        </a>

                        <form
                            method="post"
                            style="display:inline"
                            onsubmit="return confirm('Remove this material?')"
                        >

                            <input
                                type="hidden"
                                name="csrf"
                                value="<?=e(csrf_token())?>"
                            >

                            <input
                                type="hidden"
                                name="action"
                                value="delete"
                            >

                            <input
                                type="hidden"
                                name="id"
                                value="<?=$r['id']?>"
                            >

                            <button class="btn danger">
                                Delete
                            </button>

                        </form>

                    </td>

                </tr>

            <?php endforeach; ?>

            <?php if (!$rows): ?>

                <tr>

                    <td
                        colspan="6"
                        class="empty"
                    >
                        No materials registered.
                    </td>

                </tr>

            <?php endif; ?>

        </table>

    </div>

</div>

<?php

require '../includes/footer.php';

?>

