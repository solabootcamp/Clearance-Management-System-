<?php

require_once '../includes/functions.php';

require_roles(['STUDENT']);

$title = 'Edit Profile';

$base = '../';

$st = student_for_user(current_user()['id']);

$error = '';

if (!$st) {
    http_response_code(404);
    exit('Student record not found.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verify_csrf();

    $phone = trim($_POST['phone'] ?? '');

    $age = (int)($_POST['age'] ?? 0);

    $gpa = trim($_POST['gpa'] ?? '');

    $email = trim($_POST['email'] ?? '');

    if ($age && ($age < 15 || $age > 100))
        $error = 'Enter a valid age.';

    elseif ($gpa !== '' && ((float)$gpa < 0 || (float)$gpa > 4))
        $error = 'GPA must be between 0 and 4.';

    elseif ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL))
        $error = 'Enter a valid email address.';

    else {

        $g = (float)$gpa;

        $s = $db->prepare(
            'UPDATE students SET age=?,phone=?,gpa=? WHERE student_id=?'
        );

        $s->bind_param(
            'isds',
            $age,
            $phone,
            $g,
            $st['student_id']
        );

        $s->execute();

        $s = $db->prepare(
            'UPDATE users SET email=? WHERE id=?'
        );

        $s->bind_param(
            'si',
            $email,
            $st['user_id']
        );

        $s->execute();

        audit(
            'UPDATE_STUDENT_PROFILE',
            'student',
            $st['student_id'],
            'Student updated contact information'
        );

        flash(
            'success',
            'Profile updated successfully.'
        );

        redirect('profile.php');
    }
}

require '../includes/header.php';

?>

<div class="page-head">

    <div>

        <h1>Edit Profile</h1>

        <div class="subtext">
            Academic identity fields are managed by the Registrar.
        </div>

    </div>

</div>

<?php if ($error): ?>

<div class="alert danger">
    <?=e($error)?>
</div>

<?php endif; ?>

<div class="card">

    <form method="post">

        <input
            type="hidden"
            name="csrf"
            value="<?=e(csrf_token())?>"
        >

        <div class="grid">

            <div class="form-group">

                <label>Email</label>

                <input
                    type="email"
                    name="email"
                    value="<?=e($st['email'])?>"
                >

            </div>

            <div class="form-group">

                <label>Phone</label>

                <input
                    name="phone"
                    value="<?=e($st['phone'])?>"
                    maxlength="30"
                >

            </div>

            <div class="form-group">

                <label>Age</label>

                <input
                    type="number"
                    name="age"
                    min="15"
                    max="100"
                    value="<?=e((string)$st['age'])?>"
                >

            </div>

            <div class="form-group">

                <label>GPA</label>

                <input
                    type="number"
                    name="gpa"
                    step="0.01"
                    min="0"
                    max="4"
                    value="<?=e((string)$st['gpa'])?>"
                >

            </div>

        </div>

        <button class="btn">
            Save Changes
        </button>

        <a
            class="btn secondary"
            href="profile.php"
        >
            Cancel
        </a>

    </form>

</div>

<?php

require '../includes/footer.php';

?>

