<?php

require_once '../includes/functions.php';

require_roles(['STUDENT']);

$title = 'My Clearance';
$base = '../';

$s = $db->prepare(
    'SELECT *
     FROM students
     WHERE user_id=?'
);

$s->bind_param(
    'i',
    current_user()['id']
);

$s->execute();

$student = $s->get_result()->fetch_assoc();

$error = '';
$studentReady = is_array($student)
    && !empty($student['student_id'])
    && !empty($student['academic_year'])
    && !empty($student['year_of_study'])
    && !empty($student['semester']);

if (!$student) {
    $error = 'Your student academic record is not linked to this login account. Please contact the Registrar to link or complete your student record.';
} elseif (!$studentReady) {
    $error = 'Your student record is missing academic year, year of study, or semester information. Please ask the Registrar to update your academic record before submitting clearance.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$studentReady) {
    // Do not create a clearance request without a complete student record.
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verify_csrf();

    $reason = trim($_POST['reason'] ?? '');
    $semester = trim((string)($student['semester'] ?? '')); 

    if ($reason === '') {

        $error = 'All fields are required.';

    } else {

        $q = $db->prepare(
            "SELECT id
             FROM clearance_requests
             WHERE student_id=?
             AND academic_year_snapshot=? AND semester=?
             LIMIT 1"
        );

        $q->bind_param(
            'sss',
            $student['student_id'],
            $student['academic_year'],
            $semester
        );

        $q->execute();

        if ($q->get_result()->fetch_assoc()) {

            $error = 'A clearance request already exists for this academic year and semester. Continue it from History or use Resubmit Corrected Clearance if it was rejected.';

        } else {

            $db->begin_transaction();

            try {

                $q = $db->prepare(
                    "INSERT INTO clearance_requests
                    (
                        student_id,
                        reason,
                        semester,
                        academic_year_snapshot,
                        year_of_study_snapshot,
                        status
                    )
                    VALUES
                    (
                        ?,
                        ?,
                        ?,
                        ?,
                        ?,
                        'IN_PROGRESS'
                    )"
                );

                $q->bind_param(
                    'sssss',
                    $student['student_id'],
                    $reason,
                    $semester,
                    $student['academic_year'],
                    $student['year_of_study']
                );

                $q->execute();

                $cid = $db->insert_id;

                $off = $db->query(
                    'SELECT id
                     FROM offices
                     WHERE active=1
                     ORDER BY sort_order'
                );

                $ins = $db->prepare(
                    'INSERT INTO clearance_items
                    (
                        clearance_id,
                        office_id
                    )
                    VALUES
                    (
                        ?,
                        ?
                    )'
                );

                while ($o = $off->fetch_assoc()) {

                    $ins->bind_param(
                        'ii',
                        $cid,
                        $o['id']
                    );

                    $ins->execute();
                }

                $db->commit();

                audit(
                    'SUBMIT_CLEARANCE',
                    'clearance',
                    (string)$cid,
                    'Student submitted clearance request'
                );

                flash(
                    'success',
                    'Clearance request submitted successfully.'
                );

                redirect('clearance.php');

            } catch (Throwable $e) {

                $db->rollback();

                $error = 'Could not submit the clearance request.';
            }
        }
    }
}

$cr = null;

if ($studentReady) {
    $q = $db->prepare(
        'SELECT *
         FROM clearance_requests
         WHERE student_id=?
         ORDER BY id DESC
         LIMIT 1'
    );

    $q->bind_param(
        's',
        $student['student_id']
    );

    $q->execute();

    $cr = $q->get_result()->fetch_assoc();
}

$items = [];

if ($cr) {

    $q = $db->prepare(
        'SELECT
            ci.*,
            o.name
         FROM clearance_items ci
         JOIN offices o
            ON o.id=ci.office_id
         WHERE ci.clearance_id=?
         ORDER BY o.sort_order'
    );

    $q->bind_param(
        'i',
        $cr['id']
    );

    $q->execute();

    $items = $q
        ->get_result()
        ->fetch_all(MYSQLI_ASSOC);
}

require '../includes/header.php';

?>

<h1>Clearance Request</h1>

<?php if ($error): ?>

    <div class="alert danger">
        <?= e($error) ?>
    </div>

<?php endif; ?>

<?php if (!$studentReady): ?>

    <div class="card">
        <h2>Student academic information required</h2>
        <p><?= e($error) ?></p>
        <p>Please contact the Registrar's Office and ask them to verify your Student ID and academic details.</p>
    </div>

<?php elseif (!$cr): ?>

    <div class="card">

        <form method="post">

            <input
                type="hidden"
                name="csrf"
                value="<?= e(csrf_token()) ?>"
            >

            <div class="grid">
                <div class="stat">Academic Year<strong><?= e($student['academic_year'] ?? 'Not recorded') ?></strong></div>
                <div class="stat">Year of Study<strong><?= e($student['year_of_study'] ?? 'Not recorded') ?></strong></div>
                <div class="stat">Semester<strong><?= e($student['semester'] ?? 'Not recorded') ?></strong></div>
            </div>

            <div class="form-group">

                <label>
                    Reason for Clearance
                </label>

                <textarea
                    name="reason"
                    maxlength="200"
                    required
                    placeholder="Graduation, withdrawal, completion, etc."
                ></textarea>

            </div>

            <button class="btn">
                Submit Clearance
            </button>

        </form>

    </div>

<?php else: ?>

    <div class="card">

        <h2>
            Request #<?= $cr['id'] ?>
        </h2>

        <p>

            <b>Reason:</b>

            <?= e($cr['reason']) ?>

            &nbsp;

            <b>Status:</b>

            <?= status_badge($cr['status']) ?>

        </p>

        <div class="table-wrap">

            <table>

                <tr>
                    <th>Office</th>
                    <th>Status</th>
                    <th>Remark</th>
                </tr>

                <?php foreach ($items as $i): ?>

                    <tr>

                        <td>
                            <?= e($i['name']) ?>
                        </td>

                        <td>
                            <?= status_badge($i['status']) ?>
                        </td>

                        <td>
                            <?= e($i['remark']) ?>
                        </td>

                    </tr>

                <?php endforeach; ?>

            </table>

        </div>

        <?php if ($cr['status'] === 'COMPLETED'): ?>

          

        <?php endif; ?>

    </div>

<?php endif; ?>

<?php

require '../includes/footer.php';

?>