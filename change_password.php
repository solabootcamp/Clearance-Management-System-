<?php

require_once 'includes/functions.php';

require_login();

$title = 'Change Password';
$base = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verify_csrf();

    $old = $_POST['old_password'] ?? '';
    $new = $_POST['new_password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    $q = $db->prepare(
        'SELECT password_hash
         FROM users
         WHERE id=?'
    );

    $q->bind_param(
        'i',
        current_user()['id']
    );

    $q->execute();

    $row = $q
        ->get_result()
        ->fetch_assoc();

    if (
        !$row ||
        !password_verify(
            $old,
            $row['password_hash']
        )
    ) {

        $error = 'Current password is incorrect.';

    } elseif (strlen($new) < 8) {

        $error = 'New password must be at least 8 characters.';

    } elseif ($new !== $confirm) {

        $error = 'New passwords do not match.';

    } else {

        $h = password_hash(
            $new,
            PASSWORD_DEFAULT
        );

        $q = $db->prepare(
            'UPDATE users
             SET password_hash=?
             WHERE id=?'
        );

        $q->bind_param(
            'si',
            $h,
            current_user()['id']
        );

        $q->execute();

        audit(
            'CHANGE_PASSWORD',
            'users',
            (string) current_user()['id']
        );

        flash(
            'success',
            'Password changed successfully.'
        );

        redirect('dashboard.php');
    }
}

require 'includes/header.php';

?>

<div class="card">

    <h1>Change Password</h1>

    <?php if ($error): ?>

        <div class="alert danger">
            <?= e($error) ?>
        </div>

    <?php endif; ?>

    <form method="post">

        <input
            type="hidden"
            name="csrf"
            value="<?= e(csrf_token()) ?>"
        >

        <div class="form-group">

            <label>
                Current Password
            </label>

            <input
                type="password"
                name="old_password"
                required
            >

        </div>

        <div class="form-group">

            <label>
                New Password
            </label>

            <input
                type="password"
                name="new_password"
                required
                minlength="8"
            >

        </div>

        <div class="form-group">

            <label>
                Confirm New Password
            </label>

            <input
                type="password"
                name="confirm_password"
                required
                minlength="8"
            >

        </div>

        <button class="btn">
            Change Password
        </button>

    </form>

</div>

<?php

require 'includes/footer.php';

?>