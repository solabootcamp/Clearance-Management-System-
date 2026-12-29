<?php

require_once '../includes/functions.php';

require_roles(['STUDENT']);

$title = 'Clearance History';

$base = '../';

$st = student_for_user(current_user()['id']);

$q = $db->prepare(
    'SELECT cr.*,u.full_name final_name
     FROM clearance_requests cr
     LEFT JOIN users u ON u.id=cr.final_approved_by
     WHERE cr.student_id=?
     ORDER BY cr.id DESC'
);

$q->bind_param(
    's',
    $st['student_id']
);

$q->execute();

$rows = $q->get_result()->fetch_all(MYSQLI_ASSOC);

require '../includes/header.php';

?>

<div class="page-head">

    <div>

        <h1>Clearance History</h1>

        <div class="subtext">
            All submitted clearance requests for <?=e($st['student_id'])?>.
        </div>

    </div>

    <a
        class="btn"
        href="clearance.php"
    >
        Current Clearance
    </a>

</div>

<div class="card">

    <div class="table-wrap">

        <table>

            <tr>
                <th>ID</th>
                <th>Reason</th>
                <th>Academic Year</th>
                <th>Year of Study</th>
                <th>Semester</th>
                <th>Requested</th>
                <th>Status</th>
                <th>Final Approval</th>
                <th>Action</th>
            </tr>

            <?php foreach ($rows as $r): ?>

            <tr>

                <td>
                    #<?=$r['id']?>
                </td>

                <td>
                    <?=e($r['reason'])?>
                </td>

                <td><?=e($r['academic_year_snapshot'] ?? '—')?></td>
                <td><?=e($r['year_of_study_snapshot'] ?? '—')?></td>
                <td><?=e($r['semester'])?></td>

                <td>
                    <?=e($r['requested_at'])?>
                </td>

                <td>
                    <?=status_badge($r['status'])?>
                </td>

                <td>
                    <?=e($r['final_name']??'—')?>
                </td>

                <td>
                    <a
                        class="btn light"
                        href="certificate.php?id=<?=$r['id']?>"
                    >
                        View clearance 
                    </a>
                </td>

            </tr>

            <?php endforeach; ?>

            <?php if (!$rows): ?>

            <tr>

                <td
                    colspan="9"
                    class="empty"
                >
                    No clearance history yet.
                </td>

            </tr>

            <?php endif; ?>

        </table>

    </div>

</div>

<?php

require '../includes/footer.php';

?>

