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

$unreturnedRows = $db->query(
    "SELECT l.id, l.student_id, CONCAT(s.first_name,' ',s.last_name) AS student_name,
            s.department, m.name AS material_name, o.name AS office_name,
            l.quantity, l.borrowed_at
     FROM lends l
     JOIN students s ON s.student_id = l.student_id
     JOIN materials m ON m.id = l.material_id
     JOIN offices o ON o.id = m.office_id
     WHERE l.status = 'BORROWED'
     ORDER BY l.borrowed_at ASC"
)->fetch_all(MYSQLI_ASSOC);

require '../includes/header.php';

?>

<div class="page-head">
    <div>
        <h1>Clearance Reports</h1>

        <div class="subtext">
            Filter, visualize, print, and export clearance and material lending data.
        </div>
    </div>

    <div class="actions no-print">
        <button type="button" class="btn secondary" data-print>Print Report</button>
        <a
            class="btn"
            href="export.php?academic_year=<?= urlencode($academic) ?>&semester=<?= urlencode($semester) ?>&department=<?= urlencode($department) ?>"
        >
            Export CSV
        </a>
    </div>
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

<div class="dashboard-columns wide-left" style="margin-bottom:20px">
    <div class="card">
        <h2>Office Performance Chart</h2>
        <div class="chart-list">
            <?php foreach ($office as $o):
                $a = (int)($o['approved'] ?? 0);
                $p = (int)($o['pending'] ?? 0);
                $rj = (int)($o['rejected'] ?? 0);
                $tot = max(1, $a + $p + $rj);
            ?>
                <div class="chart-row">
                    <div class="chart-row-head">
                        <strong><?= e($o['name']) ?></strong>
                        <span><?= $a ?> approved &bull; <?= $p ?> pending &bull; <?= $rj ?> rejected</span>
                    </div>
                    <div class="stacked-bar">
                        <div class="seg-approved" style="width:<?= round($a / $tot * 100, 1) ?>%"></div>
                        <div class="seg-pending" style="width:<?= round($p / $tot * 100, 1) ?>%"></div>
                        <div class="seg-rejected" style="width:<?= round($rj / $tot * 100, 1) ?>%"></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="chart-legend">
            <span><span class="legend-dot" style="background:#10b981"></span>Approved</span>
            <span><span class="legend-dot" style="background:#f59e0b"></span>Pending</span>
            <span><span class="legend-dot" style="background:#ef4444"></span>Rejected</span>
        </div>
    </div>

    <div class="card">
        <h2>Office Totals</h2>
        <div class="table-wrap">
            <table>
                <thead>
                <tr>
                    <th>Office</th>
                    <th>Approved</th>
                    <th>Rejected</th>
                    <th>Pending</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($office as $o): ?>
                    <tr>
                        <td><?= e($o['name']) ?></td>
                        <td><?= e((string)($o['approved'] ?? 0)) ?></td>
                        <td><?= e((string)($o['rejected'] ?? 0)) ?></td>
                        <td><?= e((string)($o['pending'] ?? 0)) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="card">
    <div class="section-title-row">
        <h2>Unreturned Borrowed Materials Report</h2>
        <span class="badge <?= count($unreturnedRows) > 0 ? 'danger' : 'success' ?>"><?= count($unreturnedRows) ?> active</span>
    </div>
    <?php if (!$unreturnedRows): ?>
        <div class="alert success">All borrowed materials across every office have been returned.</div>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                <tr>
                    <th data-sort-key>Student</th>
                    <th data-sort-key>Department</th>
                    <th data-sort-key>Material</th>
                    <th data-sort-key>Office</th>
                    <th data-sort-key>Qty</th>
                    <th data-sort-key>Borrowed</th>
                    <th>Age</th>
                </tr>
                </thead>
                <tbody>
                <?php $repNow = time(); foreach ($unreturnedRows as $ur):
                    $uts = strtotime((string)$ur['borrowed_at']);
                    $udays = $uts ? max(0, (int)floor(($repNow - $uts) / 86400)) : 0;
                ?>
                    <tr data-row>
                        <td><strong><?= e($ur['student_id']) ?></strong><br><small><?= e($ur['student_name']) ?></small></td>
                        <td><?= e($ur['department']) ?></td>
                        <td><?= e($ur['material_name']) ?></td>
                        <td><?= e($ur['office_name']) ?></td>
                        <td><?= (int)$ur['quantity'] ?></td>
                        <td><small><?= e($ur['borrowed_at']) ?></small></td>
                        <td><span class="badge <?= $udays > 14 ? 'danger' : ($udays > 7 ? 'warning' : 'info') ?>"><?= $udays > 14 ? 'Overdue ' : '' ?><?= $udays ?>d</span></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<div class="card">
    <h2>Clearance Requests</h2>

    <div class="table-toolbar" data-filter-table="reportsRequestsTable">
        <input type="text" class="live-search-input" data-table-search placeholder="Instant filter by student, department, status...">
        <span class="table-match-count" data-match-count></span>
    </div>

    <div class="table-wrap">
        <table id="reportsRequestsTable">
            <thead>
            <tr>
                <th data-sort-key>ID</th>
                <th data-sort-key>Student</th>
                <th data-sort-key>Department</th>
                <th data-sort-key>Year</th>
                <th data-sort-key>Academic Year</th>
                <th data-sort-key>Semester</th>
                <th data-sort-key>Status</th>
                <th data-sort-key>Date</th>
            </tr>
            </thead>
            <tbody>

            <?php foreach ($recent as $r): ?>

                <tr data-row>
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
            <tr data-dynamic-empty style="display:none"><td colspan="8" class="empty">No matching requests found.</td></tr>
            </tbody>

        </table>
    </div>
</div>

<?php require '../includes/footer.php'; ?>
