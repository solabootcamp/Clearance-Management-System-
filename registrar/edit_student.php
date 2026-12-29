<?php

require_once '../includes/functions.php';

require_roles(['REGISTRAR']);

$title = 'Edit Student';
$base = '../';

$id = trim($_GET['id'] ?? $_POST['student_id'] ?? '');

$s = $db->prepare(
    'SELECT s.*, u.username, u.email, u.active
     FROM students s
     JOIN users u ON u.id = s.user_id
     WHERE s.student_id = ?'
);

$s->bind_param('s', $id);
$s->execute();

$st = $s->get_result()->fetch_assoc();

if (!$st) {
    http_response_code(404);
    exit('Student not found.');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $first = trim($_POST['first_name'] ?? '');
    $middle = trim($_POST['middle_name'] ?? '');
    $last = trim($_POST['last_name'] ?? '');
    $sex = $_POST['sex'] ?? '';
    $dept = trim($_POST['department'] ?? '');
    $faculty = trim($_POST['faculty'] ?? '');
    $year = trim($_POST['year_of_study'] ?? '');
    $ay = trim($_POST['academic_year'] ?? '');
    $sem = trim($_POST['semester'] ?? '');
    $age = (int)($_POST['age'] ?? 0);
    $phone = trim($_POST['phone'] ?? '');
    $gpa = trim($_POST['gpa'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if (
        !$first ||
        !$middle ||
        !$last ||
        !in_array($sex, ['Male', 'Female', 'Other'], true) ||
        !$dept ||
        !$faculty ||
        !$year ||
        !$ay ||
        !in_array($sem, ['I', 'II'], true)
    ) {
        $error = 'Complete all required fields.';
    } elseif (
        $gpa !== '' &&
        ((float)$gpa < 0 || (float)$gpa > 4)
    ) {
        $error = 'GPA must be between 0 and 4.';
    } else {
        $g = (float)$gpa;

        $q = $db->prepare(
            'UPDATE students
             SET first_name = ?,
                 middle_name = ?,
                 last_name = ?,
                 sex = ?,
                 age = ?,
                 department = ?,
                 faculty = ?,
                 year_of_study = ?,
                 academic_year = ?,
                 semester = ?,
                 gpa = ?,
                 phone = ?
             WHERE student_id = ?'
        );

        $q->bind_param(
            'ssssisssssdss',
            $first,
            $middle,
            $last,
            $sex,
            $age,
            $dept,
            $faculty,
            $year,
            $ay,
            $sem,
            $g,
            $phone,
            $id
        );

        $q->execute();

        $q = $db->prepare(
            'UPDATE users
             SET email = ?
             WHERE id = ?'
        );

        $q->bind_param('si', $email, $st['user_id']);
        $q->execute();

        audit(
            'UPDATE_STUDENT',
            'student',
            $id,
            'Registrar updated student academic information'
        );

        flash('success', 'Student record updated.');

        redirect('students.php');
    }
}

require '../includes/header.php';

?>

<div class="page-head">
    <div>
        <h1>Edit Student</h1>

        <div class="subtext">
            Student ID: <?= e($st['student_id']) ?>
            · Username: <?= e($st['username']) ?>
        </div>
    </div>

    <a class="btn secondary" href="students.php">
        Back
    </a>
</div>

<?php if ($error): ?>

    <div class="alert danger">
        <?= e($error) ?>
    </div>

<?php endif; ?>

<div class="card">
    <form method="post">

        <input
            type="hidden"
            name="csrf"
            value="<?= e(csrf_token()) ?>"
        >

        <input
            type="hidden"
            name="student_id"
            value="<?= e($st['student_id']) ?>"
        >

        <div class="grid">

            <div class="form-group">
                <label>First Name</label>

                <input
                    name="first_name"
                    required
                    value="<?= e($st['first_name']) ?>"
                >
            </div>

            <div class="form-group">
                <label>Middle Name</label>

                <input
                    name="middle_name"
                    required
                    value="<?= e($st['middle_name']) ?>"
                >
            </div>

            <div class="form-group">
                <label>Last Name</label>

                <input
                    name="last_name"
                    required
                    value="<?= e($st['last_name']) ?>"
                >
            </div>

            <div class="form-group">
                <label>Sex</label>

                <select name="sex">
                    <option <?= $st['sex'] === 'Male' ? 'selected' : '' ?>>
                        Male
                    </option>

                    <option <?= $st['sex'] === 'Female' ? 'selected' : '' ?>>
                        Female
                    </option>

                    <option <?= $st['sex'] === 'Other' ? 'selected' : '' ?>>
                        Other
                    </option>
                </select>
            </div>

            <div class="form-group">
                <label>Department</label>

                <input
                    name="department"
                    required
                    value="<?= e($st['department']) ?>"
                >
            </div>

            <div class="form-group">
                <label>Faculty / College</label>

                <input
                    name="faculty"
                    required
                    value="<?= e($st['faculty']) ?>"
                >
            </div>

            <div class="form-group">
                <label>Year of Study</label>

                <select name="year_of_study" required>
                    <?php foreach (
                        ['1st Year', '2nd Year', '3rd Year', '4th Year', '5th Year', '6th Year']
                        as $v
                    ): ?>

                        <option <?= $st['year_of_study'] === $v ? 'selected' : '' ?>>
                            <?= $v ?>
                        </option>

                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Academic Year</label>

                <input
                    name="academic_year"
                    required
                    value="<?= e($st['academic_year']) ?>"
                >
            </div>

            <div class="form-group">
                <label>Semester</label>

                <select name="semester">
                    <option <?= $st['semester'] === 'I' ? 'selected' : '' ?>>
                        I
                    </option>

                    <option <?= $st['semester'] === 'II' ? 'selected' : '' ?>>
                        II
                    </option>
                </select>
            </div>

            <div class="form-group">
                <label>Age</label>

                <input
                    type="number"
                    name="age"
                    value="<?= e((string)$st['age']) ?>"
                >
            </div>

            <div class="form-group">
                <label>GPA</label>

                <input
                    type="number"
                    step="0.01"
                    min="0"
                    max="4"
                    name="gpa"
                    value="<?= e((string)$st['gpa']) ?>"
                >
            </div>

            <div class="form-group">
                <label>Phone</label>

                <input
                    name="phone"
                    value="<?= e($st['phone']) ?>"
                >
            </div>

            <div class="form-group">
                <label>Email</label>

                <input
                    type="email"
                    name="email"
                    value="<?= e($st['email']) ?>"
                >
            </div>

        </div>

        <button class="btn">
            Save Student
        </button>

    </form>
</div>

<?php require '../includes/footer.php'; ?>

