<?php

require_once '../includes/functions.php';

require_roles(['REGISTRAR']);

$title = 'Reports';
$base = '../';

$academic = trim($_GET['academic_year'] ?? '');
$semester = trim($_GET['semester'] ?? '');
$department = trim($_GET['department'] ?? '');

$where = [];
$types = '';
$params = [];

if ($academic) {
    $where[] = 's.academic_year=?';
    $types .= 's';
    $params[] = $academic;
}

if ($semester) {
    $where[] = 's.semester=?';
    $types .= 's';
    $params[] = $semester;
}

if ($department) {
    $where[] = 's.department=?';
    $types .= 's';
    $params[] = $department;
}

$filter = $where
    ? ' WHERE ' . implode(' AND ', $where)
    : '';

$departments = $db->query(
    'SELECT DISTINCT department
     FROM students
     ORDER BY department'
)->fetch_all(MYSQLI_ASSOC);

$counts = [];

$q = $db->prepare(
    "SELECT cr.status, COUNT(*) total
     FROM clearance_requests cr
     JOIN students s ON s.student_id = cr.student_id
     $filter
     GROUP BY cr.status"
);

if ($types) {
    $refs = [];
    $refs[] = $types;

    foreach ($params as $k => $v) {
        $refs[] = &$params[$k];
    }

    call_user_func_array(
        [$q, 'bind_param'],
        $refs
    );
}

$q->execute();

$counts = $q->get_result()->fetch_all(MYSQLI_ASSOC);

$recentSql =
    "SELECT cr.id,
            cr.student_id,
            CONCAT(s.first_name, ' ', s.last_name) name,
            s.department,
            s.year_of_study,
            s.academic_year,
            s.semester,
            cr.reason,
            cr.status,
            cr.requested_at
     FROM clearance_requests cr
     JOIN students s ON s.student_id = cr.student_id
     $filter
     ORDER BY cr.id DESC
     LIMIT 100";

$q = $db->prepare($recentSql);

if ($types) {
    $refs = [];
    $refs[] = $types;

    foreach ($params as $k => $v) {
        $refs[] = &$params[$k];
    }

    call_user_func_array(
        [$q, 'bind_param'],
        $refs
    );
}

$q->execute();

$recent = $q->get_result()->fetch_all(MYSQLI_ASSOC);

$office = $db->query(
    "SELECT o.name,
            SUM(ci.status = 'APPROVED') approved,
            SUM(ci.status = 'REJECTED') rejected,
            SUM(ci.status = 'PENDING') pending
     FROM offices o
     LEFT JOIN clearance_items ci ON ci.office_id = o.id
     WHERE o.active=1
     GROUP BY o.id, o.name
     ORDER BY o.sort_order"
)->fetch_all(MYSQLI_ASSOC);

require '../includes/header.php';

?>

<div class="page-head">
    <div>
        <h1>Clearance Reports</h1>

        <div class="subtext">
            Filter, review and export clearance data.
        </div>
    </div>

    <a
        class="btn"
        href="export.php?academic_year=<?= urlencode($academic) ?>&semester=<?= urlencode($semester) ?>&department=<?= urlencode($department) ?>"
    >
        Export CSV
    </a>
</div>

<div class="card">
    <h2>Filter Reports</h2>

    <form method="get">

        <div class="grid">

            <div class="form-group">
                <label>Academic Year</label>

                <select name="academic_year">
                    <option value="">
                        All
                    </option>

                    <?php foreach (
                        ['2026/27', '2025/26', '2024/25', '2023/24']
                        as $v
                    ): ?>

                        <option <?= $academic === $v ? 'selected' : '' ?>>
                            <?= $v ?>
                        </option>

                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Semester</label>

                <select name="semester">
                    <option value="">
                        All
                    </option>

                    <option <?= $semester === 'I' ? 'selected' : '' ?>>
                        I
                    </option>

                    <option <?= $semester === 'II' ? 'selected' : '' ?>>
                        II
                    </option>
                </select>
            </div>

            <div class="form-group">
                <label>Department</label>

                <select name="department">
                    <option value="">
                        All
                    </option>

                    <?php foreach ($departments as $d): ?>

                        <option <?= $department === $d['department'] ? 'selected' : '' ?>>
                            <?= e($d['department']) ?>
                        </option>

                    <?php endforeach; ?>
                </select>
            </div>

        </div>

        <button class="btn">
            Apply Filters
        </button>

    </form>
</div>

<div class="grid">

    <?php foreach (
        ['PENDING', 'IN_PROGRESS', 'COMPLETED', 'REJECTED']
        as $st
    ): ?>

        <?php
        $n = 0;

        foreach ($counts as $c) {
            if ($c['status'] === $st) {
                $n = $c['total'];
            }
        }
        ?>

        <div class="stat">
            <?= e($st) ?>

            <strong>
                <?= $n ?>
            </strong>
        </div>

    <?php endforeach; ?>

</div>

<div class="card">
    <h2>Office Performance</h2>

    <table>
        <tr>
            <th>Office</th>
            <th>Approved</th>
            <th>Rejected</th>
            <th>Pending</th>
        </tr>

        <?php foreach ($office as $o): ?>

            <tr>
                <td>
                    <?= e($o['name']) ?>
                </td>

                <td>
                    <?= e((string)($o['approved'] ?? 0)) ?>
                </td>

                <td>
                    <?= e((string)($o['rejected'] ?? 0)) ?>
                </td>

                <td>
                    <?= e((string)($o['pending'] ?? 0)) ?>
                </td>
            </tr>

        <?php endforeach; ?>

    </table>
</div>

<div class="card">
    <h2>Clearance Requests</h2>

    <div class="table-wrap">
        <table>
            <tr>
                <th>ID</th>
                <th>Student</th>
                <th>Department</th>
                <th>Year</th>
                <th>Academic Year</th>
                <th>Semester</th>
                <th>Status</th>
                <th>Date</th>
            </tr>

            <?php foreach ($recent as $r): ?>

                <tr>
                    <td>
                        <?= $r['id'] ?>
                    </td>

                    <td>
                        <?= e($r['student_id'] . ' - ' . $r['name']) ?>
                    </td>

                    <td>
                        <?= e($r['department']) ?>
                    </td>

                    <td>
                        <?= e($r['year_of_study']) ?>
                    </td>

                    <td>
                        <?= e($r['academic_year']) ?>
                    </td>

                    <td>
                        <?= e($r['semester']) ?>
                    </td>

                    <td>
                        <?= status_badge($r['status']) ?>
                    </td>

                    <td>
                        <?= e($r['requested_at']) ?>
                    </td>
                </tr>

            <?php endforeach; ?>

        </table>
    </div>
</div>

<?php require '../includes/footer.php'; ?>
