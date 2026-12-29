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
$historyRows = [];
$borrowedMaterials = [];

if ($studentReady) {
    $borrowedMaterials = student_borrowed_materials($student['student_id']);
}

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

    $hq = $db->prepare(
        'SELECT h.old_status, h.new_status, h.remark, h.change_note, h.changed_at, o.name AS office_name
         FROM clearance_item_history h
         JOIN clearance_items ci ON ci.id = h.clearance_item_id
         JOIN offices o ON o.id = ci.office_id
         WHERE ci.clearance_id = ?
         ORDER BY h.id DESC
         LIMIT 25'
    );
    if ($hq) {
        $hq->bind_param('i', $cr['id']);
        $hq->execute();
        $historyRows = $hq->get_result()->fetch_all(MYSQLI_ASSOC);
        $hq->close();
    }
}

require '../includes/header.php';

?>

<h1>Clearance Request</h1>

<?php if ($error): ?>

    <div class="alert danger">
        <?= e($error) ?>
    </div>

<?php endif; ?>

<?php if (!empty($borrowedMaterials)): ?>

    <div class="alert warning">
        <strong>Unreturned Borrowed Material(s):</strong>
        Your clearance cannot be approved until the following material(s) are returned:
        <?= e(format_borrowed_materials($borrowedMaterials, true)) ?>.
        Please return them to the responsible office(s).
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

<?php else:
    $cApproved = 0;
    $cRejected = 0;
    $cPending = 0;
    foreach ($items as $it) {
        if ($it['status'] === 'APPROVED') $cApproved++;
        elseif ($it['status'] === 'REJECTED') $cRejected++;
        else $cPending++;
    }
    $cTotal = count($items);
    $cPct = $cTotal ? (int)round($cApproved / $cTotal * 100) : 0;
    $cCirc = 2 * M_PI * 44;
    $cOff = $cCirc * (1 - $cPct / 100);
?>

    <div class="card">

        <div class="section-title-row">
            <h2>Request #<?= (int)$cr['id'] ?></h2>
            <div class="actions">
                <?= status_badge($cr['status']) ?>
                <?php if ($cRejected > 0): ?>
                    <a class="btn danger sm" href="resubmit.php">Resubmit Rejected</a>
                <?php endif; ?>
                <a class="btn secondary sm" href="certificate_status.php">Certificate Status</a>
            </div>
        </div>

        <div class="progress-ring-wrap" style="margin-bottom:18px">
            <div class="progress-ring">
                <svg viewBox="0 0 100 100" aria-hidden="true">
                    <circle class="ring-bg" cx="50" cy="50" r="44"></circle>
                    <circle class="ring-fg" cx="50" cy="50" r="44"
                        stroke-dasharray="<?= round($cCirc, 2) ?>"
                        stroke-dashoffset="<?= round($cOff, 2) ?>"
                        style="stroke: <?= $cPct === 100 ? '#047857' : ($cRejected > 0 ? '#b91c1c' : '#6b021c') ?>"></circle>
                </svg>
                <div class="progress-ring-label">
                    <strong><?= $cPct ?>%</strong>
                    <span>Done</span>
                </div>
            </div>
            <div style="flex:1;min-width:220px">
                <p style="margin:0 0 8px">
                    <b>Reason:</b> <?= e($cr['reason']) ?>
                    &nbsp;&bull;&nbsp;
                    <b>Academic Year:</b> <?= e($cr['academic_year_snapshot'] ?? '-') ?>
                    &nbsp;&bull;&nbsp;
                    <b>Semester:</b> <?= e($cr['semester']) ?>
                </p>
                <div class="progress" style="margin-bottom:8px"><div style="width:<?= $cPct ?>%"></div></div>
                <div class="chart-legend" style="margin-top:0">
                    <span><span class="legend-dot" style="background:#10b981"></span>Approved: <strong><?= $cApproved ?></strong></span>
                    <span><span class="legend-dot" style="background:#f59e0b"></span>Pending: <strong><?= $cPending ?></strong></span>
                    <span><span class="legend-dot" style="background:#ef4444"></span>Rejected: <strong><?= $cRejected ?></strong></span>
                </div>
            </div>
        </div>

        <div class="table-wrap">

            <table>

                <thead>
                <tr>
                    <th>Office</th>
                    <th>Status</th>
                    <th>Remark</th>
                    <th>Reviewed At</th>
                </tr>
                </thead>
                <tbody>

                <?php foreach ($items as $i): ?>

                    <tr>

                        <td>
                            <strong><?= e($i['name']) ?></strong>
                        </td>

                        <td>
                            <?= status_badge($i['status']) ?>
                        </td>

                        <td>
                            <?= e($i['remark'] ?: '—') ?>
                        </td>

                        <td>
                            <small><?= e($i['reviewed_at'] ?? '—') ?></small>
                        </td>

                    </tr>

                <?php endforeach; ?>
                </tbody>

            </table>

        </div>

    </div>

    <?php if (!empty($historyRows)): ?>
        <div class="card">
            <h2>Decision Timeline</h2>
            <div class="timeline">
                <?php foreach ($historyRows as $hr): ?>
                    <div class="timeline-item">
                        <h4><?= e($hr['office_name']) ?>: <?= e($hr['old_status']) ?> &rarr; <?= e($hr['new_status']) ?></h4>
                        <p>
                            <?= e($hr['remark'] ?: ($hr['change_note'] ?: 'Status updated')) ?>
                            &bull; <small><?= e($hr['changed_at']) ?></small>
                        </p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

<?php endif; ?>

<?php

require '../includes/footer.php';

?>