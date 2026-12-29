<?php

require_once '../includes/functions.php';

require_roles(['STUDENT']);

$title = 'Student Profile';
$base = '../';

$st = student_for_user((int) current_user()['id']);

require '../includes/header.php';

?>

<div class="page-head">

    <div>

        <h1>My Profile</h1>

        <div class="subtext">
            Your registered academic and contact information.
        </div>

    </div>

    <?php if ($st): ?>

        <a
            class="btn"
            href="edit_profile.php"
        >
            Edit Contact Info
        </a>

    <?php endif; ?>

</div>

<?php if (!$st): ?>

    <div class="card profile-missing-card">

        <div class="profile-missing-icon">
            !
        </div>

        <h2>Student Record Not Found</h2>

        <p>
            Your login account exists, but it is not yet connected
            to a student academic record. This usually happens when
            an administrator creates a general user account with
            the STUDENT role instead of creating the student through
            the Registrar's student registration page.
        </p>

        <p>
            Please contact the Registrar's Office and ask them to
            register your student information and link it to this
            account. Your login account does not need to be recreated.
        </p>

        <a
            class="btn"
            href="../contact.php"
        >
            Contact Support
        </a>

    </div>

<?php else: ?>

    <div class="card">

        <div class="grid">

            <div>
                <b>Student ID</b>
                <p><?= e($st['student_id'] ?? '') ?></p>
            </div>

            <div>
                <b>Name</b>
                <p>
                    <?= e(
                        trim(
                            ($st['first_name'] ?? '') . ' ' .
                            ($st['middle_name'] ?? '') . ' ' .
                            ($st['last_name'] ?? '')
                        )
                    ) ?>
                </p>
            </div>

            <div>
                <b>Sex</b>
                <p><?= e($st['sex'] ?? '') ?></p>
            </div>

            <div>
                <b>Department</b>
                <p><?= e($st['department'] ?? '') ?></p>
            </div>

            <div>
                <b>Faculty</b>
                <p><?= e($st['faculty'] ?? '') ?></p>
            </div>

            <div>
                <b>Year of Study</b>
                <p><?= e($st['year_of_study'] ?? '') ?></p>
            </div>

            <div>
                <b>Academic Year</b>
                <p><?= e($st['academic_year'] ?? '') ?></p>
            </div>

            <div>
                <b>Semester</b>
                <p><?= e($st['semester'] ?? '') ?></p>
            </div>

            <div>
                <b>GPA</b>
                <p>
                    <?= $st['gpa'] !== null && $st['gpa'] !== ''
                        ? e((string) $st['gpa'])
                        : 'Not provided' ?>
                </p>
            </div>

            <div>
                <b>Email</b>
                <p><?= e($st['email'] ?? '') ?></p>
            </div>

            <div>
                <b>Phone</b>
                <p><?= e($st['phone'] ?? '') ?></p>
            </div>

        </div>

    </div>

<?php endif; ?>

<?php

require '../includes/footer.php';

?>
