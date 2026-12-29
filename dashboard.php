<?php
require_once 'includes/functions.php';
require_login();

$u = current_user();
$title = 'Dashboard';
$base = '';

$daysSince = static function (?string $datetime): int {
    if (!$datetime) return 0;
    $ts = strtotime($datetime);
    if (!$ts) return 0;
    return max(0, (int)floor((time() - $ts) / 86400));
};

require 'includes/header.php';

if ($u['role'] === 'STUDENT') {
    $s = $db->prepare('SELECT * FROM students WHERE user_id=?');
    $s->bind_param('i', $u['id']);
    $s->execute();
    $student = $s->get_result()->fetch_assoc();

    $cr = null;
    $items = [];
    $borrowed = [];
    if ($student) {
        $borrowed = student_borrowed_materials($student['student_id']);

        $q = $db->prepare('SELECT * FROM clearance_requests WHERE student_id=? ORDER BY id DESC LIMIT 1');
        $q->bind_param('s', $student['student_id']);
        $q->execute();
        $cr = $q->get_result()->fetch_assoc();

        if ($cr) {
            $q = $db->prepare('SELECT ci.*,o.name FROM clearance_items ci JOIN offices o ON o.id=ci.office_id WHERE ci.clearance_id=? ORDER BY o.sort_order');
            $q->bind_param('i', $cr['id']);
            $q->execute();
            $items = $q->get_result()->fetch_all(MYSQLI_ASSOC);
        }
    }

    $approved = 0;
    $rejected = 0;
    $pending = 0;
    foreach ($items as $item) {
        if ($item['status'] === 'APPROVED') $approved++;
        elseif ($item['status'] === 'REJECTED') $rejected++;
        else $pending++;
    }
    $total = count($items);
    $percent = $total ? (int)round($approved / $total * 100) : 0;
    $ringCircumference = 2 * M_PI * 44;
    $ringOffset = $ringCircumference * (1 - $percent / 100);
    $hasBorrowed = !empty($borrowed);
    $finalDecision = $cr['final_decision'] ?? 'PENDING';
    $certStatus = $cr['certificate_status'] ?? 'NOT_ISSUED';
    $isFinalCleared = $cr && $cr['status'] === 'COMPLETED' && in_array($finalDecision, ['APPROVED', 'FREE'], true);
    ?>

    <section class="dash-hero">
        <div class="dash-hero-text">
            <span class="dash-hero-eyebrow">Student Portal</span>
            <h1>Welcome back, <?= e($u['full_name']) ?></h1>
            <p>
                <?= e($student['department'] ?? 'Department not set') ?>
                &bull; <?= e($student['year_of_study'] ?? '-') ?>
                &bull; <?= e($student['academic_year'] ?? '-') ?> (Semester <?= e($student['semester'] ?? '-') ?>)
            </p>
        </div>
        <div class="dash-hero-meta">
            <div class="dash-hero-pill">
                <span>Student ID</span>
                <strong><?= e($student['student_id'] ?? '-') ?></strong>
            </div>
            <div class="dash-hero-pill">
                <span>Progress</span>
                <strong><?= $percent ?>%</strong>
            </div>
            <div class="dash-hero-pill">
                <span>Borrowed</span>
                <strong><?= count($borrowed) ?></strong>
            </div>
        </div>
    </section>

    <?php if ($hasBorrowed): ?>
        <div class="alert danger">
            <strong>Action Required — Unreturned Material(s):</strong>
            You currently have <strong><?= count($borrowed) ?></strong> unreturned borrowed material(s):
            <?= e(format_borrowed_materials($borrowed, true)) ?>.
            Your clearance cannot be approved until all borrowed items are returned.
        </div>
    <?php endif; ?>

    <div class="grid">
        <div class="stat accent-info">
            <span>Clearance Status</span>
            <strong><?= $cr ? status_badge($cr['status']) : 'Not Started' ?></strong>
            <small><?= $cr ? 'Request #' . (int)$cr['id'] : 'Submit a request to begin' ?></small>
        </div>
        <div class="stat accent-success">
            <span>Offices Approved</span>
            <strong><?= $approved ?> / <?= $total ?></strong>
            <small><?= $percent ?>% complete</small>
        </div>
        <div class="stat <?= $rejected > 0 ? 'accent-danger' : 'accent-warning' ?>">
            <span>Pending / Rejected</span>
            <strong><?= $pending ?> / <?= $rejected ?></strong>
            <small><?= $rejected > 0 ? 'Resubmission required' : 'Awaiting office review' ?></small>
        </div>
        <div class="stat <?= $hasBorrowed ? 'accent-danger' : 'accent-success' ?>">
            <span>Borrowed Materials</span>
            <strong><?= count($borrowed) ?></strong>
            <small><?= $hasBorrowed ? 'Blocks clearance approval' : 'All clear — nothing borrowed' ?></small>
        </div>
        <div class="stat accent-gold">
            <span>Certificate</span>
            <strong><?= e($cr ? str_replace('_', ' ', $certStatus) : 'NOT ELIGIBLE') ?></strong>
            <small><?= $isFinalCleared ? 'Ready for download' : 'Pending final approval' ?></small>
        </div>
    </div>

    <div class="card">
        <div class="section-title-row">
            <h2>Clearance Journey</h2>
            <div class="actions">
                <a class="btn" href="student/clearance.php">Open Clearance</a>
                <?php if ($rejected > 0): ?>
                    <a class="btn danger" href="student/resubmit.php">Resubmit Rejected</a>
                <?php endif; ?>
                <a class="btn secondary" href="student/certificate_status.php">Certificate Status</a>
            </div>
        </div>

        <div class="workflow-stepper">
            <div class="step-node <?= $cr ? 'done' : 'active' ?>">
                <span class="step-index"><?= $cr ? '✓' : '1' ?></span>
                <strong>1. Request Submitted</strong>
                <small><?= $cr ? 'Request #' . (int)$cr['id'] : 'Not submitted yet' ?></small>
            </div>
            <div class="step-node <?= ($cr && $total > 0 && $approved === $total) ? 'done' : ($rejected > 0 ? 'blocked' : ($cr ? 'active' : '')) ?>">
                <span class="step-index"><?= ($cr && $total > 0 && $approved === $total) ? '✓' : ($rejected > 0 ? '!' : '2') ?></span>
                <strong>2. Office Reviews</strong>
                <small><?= $cr ? "$approved of $total approved" : 'Waiting for request' ?></small>
            </div>
            <div class="step-node <?= $hasBorrowed ? 'blocked' : ($cr ? 'done' : '') ?>">
                <span class="step-index"><?= $hasBorrowed ? '!' : '✓' ?></span>
                <strong>3. Materials Returned</strong>
                <small><?= $hasBorrowed ? count($borrowed) . ' unreturned item(s)' : 'No active lending' ?></small>
            </div>
            <div class="step-node <?= $isFinalCleared ? 'done' : ($finalDecision === 'REJECTED' ? 'blocked' : (($cr && $approved === $total && !$hasBorrowed) ? 'active' : '')) ?>">
                <span class="step-index"><?= $isFinalCleared ? '✓' : ($finalDecision === 'REJECTED' ? '!' : '4') ?></span>
                <strong>4. Final Approval</strong>
                <small><?= e($cr ? $finalDecision : 'Registrar review') ?></small>
            </div>
            <div class="step-node <?= $certStatus === 'CURRENT' ? 'done' : ($isFinalCleared ? 'active' : '') ?>">
                <span class="step-index"><?= $certStatus === 'CURRENT' ? '✓' : '5' ?></span>
                <strong>5. Certificate</strong>
                <small><?= e(str_replace('_', ' ', $certStatus)) ?></small>
            </div>
        </div>
    </div>

    <div class="dashboard-columns wide-left">
        <div class="card">
            <div class="section-title-row">
                <h2>Office Clearance Progress</h2>
                <span class="small"><?= $approved ?> / <?= $total ?> approved</span>
            </div>
            <?php if (!$cr): ?>
                <p class="muted">You have not submitted a clearance request yet. Click <strong>Open Clearance</strong> to start.</p>
            <?php else: ?>
                <div class="progress-ring-wrap" style="margin-bottom:16px">
                    <div class="progress-ring">
                        <svg viewBox="0 0 100 100" aria-hidden="true">
                            <circle class="ring-bg" cx="50" cy="50" r="44"></circle>
                            <circle class="ring-fg" cx="50" cy="50" r="44"
                                stroke-dasharray="<?= round($ringCircumference, 2) ?>"
                                stroke-dashoffset="<?= round($ringOffset, 2) ?>"
                                style="stroke: <?= $percent === 100 ? '#047857' : ($rejected > 0 ? '#b91c1c' : '#6b021c') ?>"></circle>
                        </svg>
                        <div class="progress-ring-label">
                            <strong><?= $percent ?>%</strong>
                            <span>Done</span>
                        </div>
                    </div>
                    <div style="flex:1;min-width:200px">
                        <div class="progress" style="margin-bottom:10px"><div style="width:<?= $percent ?>%"></div></div>
                        <div class="chart-legend" style="margin-top:0">
                            <span><span class="legend-dot" style="background:#10b981"></span>Approved: <strong><?= $approved ?></strong></span>
                            <span><span class="legend-dot" style="background:#f59e0b"></span>Pending: <strong><?= $pending ?></strong></span>
                            <span><span class="legend-dot" style="background:#ef4444"></span>Rejected: <strong><?= $rejected ?></strong></span>
                        </div>
                    </div>
                </div>

                <div class="table-wrap">
                    <table>
                        <thead><tr><th>Office</th><th>Status</th><th>Remark</th><th>Reviewed</th></tr></thead>
                        <tbody>
                        <?php foreach ($items as $i): ?>
                            <tr>
                                <td><strong><?= e($i['name']) ?></strong></td>
                                <td><?= status_badge($i['status']) ?></td>
                                <td><?= e($i['remark'] ?: '—') ?></td>
                                <td><small><?= e($i['reviewed_at'] ?? '—') ?></small></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

        <div class="card">
            <h2>Borrowed Materials</h2>
            <?php if (!$borrowed): ?>
                <div class="alert success">All clear! You have no unreturned borrowed materials.</div>
            <?php else: ?>
                <div class="table-wrap">
                    <table>
                        <thead><tr><th>Material</th><th>Office</th><th>Qty</th><th>Age</th></tr></thead>
                        <tbody>
                        <?php foreach ($borrowed as $b): $days = $daysSince($b['borrowed_at']); ?>
                            <tr>
                                <td><strong><?= e($b['material_name']) ?></strong></td>
                                <td><?= e($b['office_name']) ?></td>
                                <td><?= (int)$b['quantity'] ?></td>
                                <td>
                                    <span class="badge <?= $days > 14 ? 'danger' : ($days > 7 ? 'warning' : 'info') ?>">
                                        <?= $days ?> day<?= $days === 1 ? '' : 's' ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>

            <h2 style="margin-top:20px">Quick Actions</h2>
            <div class="quick-actions-grid">
                <a class="quick-action-tile" href="student/clearance.php"><span class="quick-action-icon">✓</span>Clearance</a>
                <a class="quick-action-tile" href="student/history.php"><span class="quick-action-icon">◷</span>History</a>
                <a class="quick-action-tile" href="student/profile.php"><span class="quick-action-icon">👤</span>Profile</a>
                <a class="quick-action-tile" href="student/announcements.php"><span class="quick-action-icon">📢</span>Notices</a>
            </div>
        </div>
    </div>

<?php } elseif ($u['role'] === 'OFFICER') {
    $of = officer_for_user($u['id']);
    $officeId = (int)($of['office_id'] ?? 0);
    $officeName = $of['office_name'] ?? 'Unassigned Office';

    $q = $db->prepare("SELECT
        SUM(status='PENDING') AS pending_c,
        SUM(status='APPROVED') AS approved_c,
        SUM(status='REJECTED') AS rejected_c
        FROM clearance_items WHERE office_id=?");
    $q->bind_param('i', $officeId); $q->execute();
    $itemStats = $q->get_result()->fetch_assoc() ?: [];
    $pending = (int)($itemStats['pending_c'] ?? 0);
    $approved = (int)($itemStats['approved_c'] ?? 0);
    $rejected = (int)($itemStats['rejected_c'] ?? 0);
    $totalReviews = $pending + $approved + $rejected;
    $approvalRate = $totalReviews ? (int)round($approved / $totalReviews * 100) : 0;

    $q = $db->prepare("SELECT COUNT(*) c FROM lends l JOIN materials m ON m.id=l.material_id WHERE m.office_id=? AND l.status='BORROWED'");
    $q->bind_param('i', $officeId); $q->execute(); $borrowedCount = (int)$q->get_result()->fetch_assoc()['c'];
    $q = $db->prepare('SELECT COUNT(*) c, COALESCE(SUM(available_quantity),0) avail, SUM(available_quantity <= 2) low_c FROM materials WHERE office_id=?');
    $q->bind_param('i', $officeId); $q->execute();
    $matStats = $q->get_result()->fetch_assoc() ?: [];
    $materials = (int)($matStats['c'] ?? 0);
    $available = (int)($matStats['avail'] ?? 0);
    $lowStockCount = (int)($matStats['low_c'] ?? 0);

    $q = $db->prepare("SELECT ci.id, cr.student_id, CONCAT(s.first_name,' ',s.last_name) AS name,
            GROUP_CONCAT(CONCAT(m.name,' (x',l.quantity,')') SEPARATOR '; ') AS items
        FROM clearance_items ci
        JOIN clearance_requests cr ON cr.id = ci.clearance_id
        JOIN students s ON s.student_id = cr.student_id
        JOIN lends l ON l.student_id = cr.student_id AND l.status = 'BORROWED'
        JOIN materials m ON m.id = l.material_id AND m.office_id = ci.office_id
        WHERE ci.office_id = ? AND ci.status = 'PENDING'
        GROUP BY ci.id, cr.student_id, s.first_name, s.last_name
        ORDER BY ci.id DESC LIMIT 10");
    $q->bind_param('i', $officeId); $q->execute();
    $blockedRows = $q->get_result()->fetch_all(MYSQLI_ASSOC);

    $q = $db->prepare('SELECT id, name, quantity, available_quantity FROM materials WHERE office_id=? AND available_quantity <= 2 ORDER BY available_quantity ASC LIMIT 6');
    $q->bind_param('i', $officeId); $q->execute();
    $lowStock = $q->get_result()->fetch_all(MYSQLI_ASSOC);
    ?>

    <section class="dash-hero">
        <div class="dash-hero-text">
            <span class="dash-hero-eyebrow">Officer Console</span>
            <h1><?= e($officeName) ?> Dashboard</h1>
            <p>Manage student clearance reviews, office inventory, and material lending from one place.</p>
        </div>
        <div class="dash-hero-meta">
            <div class="dash-hero-pill">
                <span>Pending</span>
                <strong><?= $pending ?></strong>
            </div>
            <div class="dash-hero-pill">
                <span>Borrowed</span>
                <strong><?= $borrowedCount ?></strong>
            </div>
            <div class="dash-hero-pill">
                <span>Clear Rate</span>
                <strong><?= $approvalRate ?>%</strong>
            </div>
        </div>
    </section>

    <div class="grid">
        <div class="stat accent-warning"><span>Pending Reviews</span><strong><?= $pending ?></strong><small>Waiting for decision</small></div>
        <div class="stat accent-success"><span>Approved</span><strong><?= $approved ?></strong><small><?= $approvalRate ?>% of total</small></div>
        <div class="stat accent-danger"><span>Rejected</span><strong><?= $rejected ?></strong><small>Returned for correction</small></div>
        <div class="stat accent-danger"><span>Blocked by Lending</span><strong><?= count($blockedRows) ?></strong><small>Unreturned office items</small></div>
        <div class="stat accent-info"><span>Active Borrowed</span><strong><?= $borrowedCount ?></strong><small>Across <?= $materials ?> material(s)</small></div>
        <div class="stat accent-gold"><span>Available Units</span><strong><?= $available ?></strong><small><?= $lowStockCount ?> low-stock alert(s)</small></div>
    </div>

    <div class="card">
        <div class="section-title-row"><h2>Office Operations</h2></div>
        <div class="quick-actions-grid">
            <a class="quick-action-tile" href="officer/review.php"><span class="quick-action-icon">✓</span>Review Clearance</a>
            <a class="quick-action-tile" href="officer/lends.php"><span class="quick-action-icon">⇄</span>Material Lending</a>
            <a class="quick-action-tile" href="officer/materials.php"><span class="quick-action-icon">▣</span>Manage Materials</a>
            <a class="quick-action-tile" href="officer/activity.php"><span class="quick-action-icon">◷</span>My Activity</a>
        </div>
    </div>

    <div class="dashboard-columns wide-left">
        <div class="card">
            <div class="section-title-row">
                <h2>Pending Reviews Blocked by Unreturned Materials</h2>
                <a class="btn light sm" href="officer/lends.php">Open Lending</a>
            </div>
            <?php if (!$blockedRows): ?>
                <div class="alert success">No pending clearance reviews are currently blocked by borrowed materials in your office.</div>
            <?php else: ?>
                <div class="table-wrap">
                    <table>
                        <thead><tr><th>Student</th><th>Unreturned Item(s)</th><th>Action</th></tr></thead>
                        <tbody>
                        <?php foreach ($blockedRows as $br): ?>
                            <tr>
                                <td><strong><?= e($br['student_id']) ?></strong><br><small><?= e($br['name']) ?></small></td>
                                <td><span class="badge danger">Blocked</span><br><small><?= e($br['items']) ?></small></td>
                                <td><a class="btn sm" href="officer/lends.php?q=<?= urlencode($br['student_id']) ?>">Manage Return</a></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

        <div class="card">
            <div class="section-title-row">
                <h2>Low Stock Alerts</h2>
                <a class="btn light sm" href="officer/materials.php">Inventory</a>
            </div>
            <?php if (!$lowStock): ?>
                <div class="alert success">All office materials have healthy stock levels.</div>
            <?php else: ?>
                <div class="table-wrap">
                    <table>
                        <thead><tr><th>Material</th><th>Available</th><th>Total</th></tr></thead>
                        <tbody>
                        <?php foreach ($lowStock as $ls): ?>
                            <tr>
                                <td><?= e($ls['name']) ?></td>
                                <td><span class="badge <?= (int)$ls['available_quantity'] === 0 ? 'danger' : 'warning' ?>"><?= (int)$ls['available_quantity'] ?></span></td>
                                <td><?= (int)$ls['quantity'] ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

<?php } elseif ($u['role'] === 'REGISTRAR') {
    $students = (int)$db->query('SELECT COUNT(*) c FROM students')->fetch_assoc()['c'];
    $active = (int)$db->query("SELECT COUNT(*) c FROM users WHERE role='STUDENT' AND active=1")->fetch_assoc()['c'];
    $pendingApps = (int)$db->query("SELECT COUNT(*) c FROM student_applications WHERE status='PENDING'")->fetch_assoc()['c'];
    $pending = (int)$db->query("SELECT COUNT(*) c FROM clearance_requests WHERE status IN ('PENDING','IN_PROGRESS')")->fetch_assoc()['c'];
    $approved = (int)$db->query("SELECT COUNT(*) c FROM clearance_requests WHERE final_decision IN ('APPROVED','FREE')")->fetch_assoc()['c'];
    $rejected = (int)$db->query("SELECT COUNT(*) c FROM clearance_requests WHERE status='REJECTED'")->fetch_assoc()['c'];

    $borrowedByStudent = borrowed_materials_by_student(null);
    $readyRows = $db->query("SELECT id, student_id FROM clearance_requests WHERE status='COMPLETED' AND final_decision='PENDING'")->fetch_all(MYSQLI_ASSOC);
    $readyUnblocked = 0;
    $readyBlocked = 0;
    foreach ($readyRows as $rr) {
        if (!empty($borrowedByStudent[$rr['student_id']])) $readyBlocked++;
        else $readyUnblocked++;
    }

    $officePerf = $db->query(
        "SELECT o.name,
                SUM(ci.status='APPROVED') AS approved,
                SUM(ci.status='PENDING') AS pending,
                SUM(ci.status='REJECTED') AS rejected
         FROM offices o
         LEFT JOIN clearance_items ci ON ci.office_id=o.id
         WHERE o.active=1
         GROUP BY o.id, o.name
         ORDER BY o.sort_order"
    )->fetch_all(MYSQLI_ASSOC);

    $recent = $db->query("SELECT cr.id,cr.student_id,CONCAT(s.first_name,' ',s.last_name) name,s.department,cr.status,cr.final_decision,cr.requested_at FROM clearance_requests cr JOIN students s ON s.student_id=cr.student_id ORDER BY cr.id DESC LIMIT 12")->fetch_all(MYSQLI_ASSOC);
    ?>

    <section class="dash-hero">
        <div class="dash-hero-text">
            <span class="dash-hero-eyebrow">Registrar Portal</span>
            <h1>Registrar Command Center</h1>
            <p>Monitor university-wide office clearance performance, verify lending returns, approve student applications, and issue final clearance decisions.</p>
        </div>
        <div class="dash-hero-meta">
            <div class="dash-hero-pill">
                <span>Ready Now</span>
                <strong><?= $readyUnblocked ?></strong>
            </div>
            <div class="dash-hero-pill">
                <span>Blocked</span>
                <strong><?= $readyBlocked ?></strong>
            </div>
            <div class="dash-hero-pill">
                <span>Applications</span>
                <strong><?= $pendingApps ?></strong>
            </div>
        </div>
    </section>

    <div class="grid">
        <div class="stat accent-info"><span>Total Students</span><strong><?= $students ?></strong><small><?= $active ?> active accounts</small></div>
        <div class="stat accent-warning"><span>Pending Applications</span><strong><?= $pendingApps ?></strong><small>New registrations</small></div>
        <div class="stat accent-warning"><span>In Progress</span><strong><?= $pending ?></strong><small>Active clearances</small></div>
        <div class="stat accent-success"><span>Ready for Final Approval</span><strong><?= $readyUnblocked ?></strong><small>All offices &amp; materials clear</small></div>
        <div class="stat accent-danger"><span>Blocked by Materials</span><strong><?= count($borrowedByStudent) ?></strong><small>Student(s) with borrowed items</small></div>
        <div class="stat accent-success"><span>Final Approved / Free</span><strong><?= $approved ?></strong><small>Completed requests</small></div>
        <div class="stat accent-danger"><span>Rejected</span><strong><?= $rejected ?></strong><small>Awaiting resubmission</small></div>
    </div>

    <div class="card">
        <h2>Registrar Operations</h2>
        <div class="quick-actions-grid">
            <a class="quick-action-tile" href="registrar/approvals.php"><span class="quick-action-icon">★</span>Final Approvals</a>
            <a class="quick-action-tile" href="officer/review.php"><span class="quick-action-icon">✓</span>Registrar Office Review</a>
            <a class="quick-action-tile" href="registrar/applications.php"><span class="quick-action-icon">📝</span>Applications (<?= $pendingApps ?>)</a>
            <a class="quick-action-tile" href="registrar/students.php"><span class="quick-action-icon">👥</span>Students</a>
            <a class="quick-action-tile" href="registrar/reports.php"><span class="quick-action-icon">▤</span>Reports</a>
            <a class="quick-action-tile" href="registrar/export.php"><span class="quick-action-icon">⤓</span>Export CSV</a>
        </div>
    </div>

    <div class="dashboard-columns wide-left">
        <div class="card">
            <div class="section-title-row">
                <h2>Office Performance Overview</h2>
                <a class="btn light sm" href="registrar/reports.php">Full Report</a>
            </div>
            <div class="chart-list">
                <?php foreach ($officePerf as $op):
                    $a = (int)($op['approved'] ?? 0);
                    $p = (int)($op['pending'] ?? 0);
                    $rj = (int)($op['rejected'] ?? 0);
                    $tot = max(1, $a + $p + $rj);
                ?>
                    <div class="chart-row">
                        <div class="chart-row-head">
                            <strong><?= e($op['name']) ?></strong>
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
            <div class="section-title-row">
                <h2>Students with Unreturned Materials</h2>
                <a class="btn light sm" href="registrar/approvals.php">Approvals</a>
            </div>
            <?php if (!$borrowedByStudent): ?>
                <div class="alert success">No students currently have unreturned borrowed materials.</div>
            <?php else: ?>
                <div class="table-wrap">
                    <table>
                        <thead><tr><th>Student ID</th><th>Unreturned Material(s)</th></tr></thead>
                        <tbody>
                        <?php foreach ($borrowedByStudent as $sid => $blist): ?>
                            <tr>
                                <td><strong><?= e($sid) ?></strong></td>
                                <td><span class="badge danger"><?= count($blist) ?> item(s)</span><br><small><?= e(format_borrowed_materials($blist, true)) ?></small></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="card" style="margin-top:20px">
        <div class="section-title-row">
            <h2>Recent Clearance Requests</h2>
            <a class="btn light sm" href="registrar/reports.php">View All</a>
        </div>
        <div class="table-toolbar" data-filter-table="regRecentTable">
            <input type="text" class="live-search-input" data-table-search placeholder="Filter by student, ID, department or status...">
            <span class="table-match-count" data-match-count></span>
        </div>
        <div class="table-wrap">
            <table id="regRecentTable">
                <thead><tr><th data-sort-key>ID</th><th data-sort-key>Student</th><th data-sort-key>Department</th><th data-sort-key>Office Status</th><th>Materials</th><th data-sort-key>Requested</th></tr></thead>
                <tbody>
                <?php foreach ($recent as $r): $sb = $borrowedByStudent[$r['student_id']] ?? []; ?>
                    <tr data-row>
                        <td>#<?= (int)$r['id'] ?></td>
                        <td><strong><?= e($r['student_id']) ?></strong> — <?= e($r['name']) ?></td>
                        <td><?= e($r['department']) ?></td>
                        <td><?= status_badge($r['status']) ?></td>
                        <td><?= !empty($sb) ? '<span class="badge danger">Unreturned (' . count($sb) . ')</span>' : '<span class="badge success">Clear</span>' ?></td>
                        <td><small><?= e($r['requested_at']) ?></small></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

<?php } else {
    $students = (int)$db->query('SELECT COUNT(*) c FROM students')->fetch_assoc()['c'];
    $users = (int)$db->query('SELECT COUNT(*) c FROM users')->fetch_assoc()['c'];
    $officers = (int)$db->query("SELECT COUNT(*) c FROM users WHERE role='OFFICER' AND active=1")->fetch_assoc()['c'];
    $assigned = (int)$db->query('SELECT COUNT(*) c FROM officers')->fetch_assoc()['c'];
    $offices = (int)$db->query('SELECT COUNT(*) c FROM offices WHERE active=1')->fetch_assoc()['c'];
    $pending = (int)$db->query("SELECT COUNT(*) c FROM clearance_requests WHERE status IN ('PENDING','IN_PROGRESS')")->fetch_assoc()['c'];
    $done = (int)$db->query("SELECT COUNT(*) c FROM clearance_requests WHERE status='COMPLETED'")->fetch_assoc()['c'];
    $totalCr = max(1, (int)$db->query('SELECT COUNT(*) c FROM clearance_requests')->fetch_assoc()['c']);
    $supportOpen = (int)$db->query("SELECT COUNT(*) c FROM support_messages WHERE status <> 'RESOLVED'")->fetch_assoc()['c'];
    $supportTotal = max(1, (int)$db->query('SELECT COUNT(*) c FROM support_messages')->fetch_assoc()['c']);
    $supportResolved = max(0, $supportTotal - $supportOpen);
    $activeBorrowed = (int)$db->query("SELECT COUNT(*) c FROM lends WHERE status='BORROWED'")->fetch_assoc()['c'];
    $today = (int)$db->query("SELECT COUNT(*) c FROM audit_logs WHERE DATE(created_at)=CURDATE()")->fetch_assoc()['c'];
    $recentUsers = $db->query('SELECT username,full_name,role,active,created_at FROM users ORDER BY id DESC LIMIT 8')->fetch_all(MYSQLI_ASSOC);
    $activity = $db->query("SELECT a.action,a.entity,a.details,a.created_at,u.username FROM audit_logs a LEFT JOIN users u ON u.id=a.user_id ORDER BY a.id DESC LIMIT 10")->fetch_all(MYSQLI_ASSOC);

    $completionPct = (int)round($done / $totalCr * 100);
    $officeCoveragePct = min(100, (int)round($assigned / max(1, $offices) * 100));
    $supportPct = (int)round($supportResolved / $supportTotal * 100);
    ?>

    <section class="dash-hero">
        <div class="dash-hero-text">
            <span class="dash-hero-eyebrow">System Administration</span>
            <h1>Administrator Dashboard</h1>
            <p>Full visibility into user accounts, active clearance offices, officer coverage, material lending, and security audit activity.</p>
        </div>
        <div class="dash-hero-meta">
            <div class="dash-hero-pill">
                <span>Users</span>
                <strong><?= $users ?></strong>
            </div>
            <div class="dash-hero-pill">
                <span>Today</span>
                <strong><?= $today ?></strong>
            </div>
            <div class="dash-hero-pill">
                <span>Open Support</span>
                <strong><?= $supportOpen ?></strong>
            </div>
        </div>
    </section>

    <div class="grid">
        <div class="stat accent-info"><span>Total Users</span><strong><?= $users ?></strong><small><?= $students ?> students</small></div>
        <div class="stat accent-success"><span>Active Officers</span><strong><?= $officers ?></strong><small><?= $assigned ?> assignments</small></div>
        <div class="stat accent-gold"><span>Active Offices</span><strong><?= $offices ?></strong><small><?= $officeCoveragePct ?>% coverage</small></div>
        <div class="stat accent-warning"><span>Pending Clearance</span><strong><?= $pending ?></strong><small>In progress</small></div>
        <div class="stat accent-success"><span>Completed Clearance</span><strong><?= $done ?></strong><small><?= $completionPct ?>% completion</small></div>
        <div class="stat <?= $activeBorrowed > 0 ? 'accent-danger' : 'accent-success' ?>"><span>Active Borrowed</span><strong><?= $activeBorrowed ?></strong><small>Unreturned items</small></div>
        <div class="stat <?= $supportOpen > 0 ? 'accent-warning' : 'accent-success' ?>"><span>Open Support</span><strong><?= $supportOpen ?></strong><small><?= $supportPct ?>% resolved</small></div>
        <div class="stat accent-info"><span>Activities Today</span><strong><?= $today ?></strong><small>Audit log entries</small></div>
    </div>

    <div class="dashboard-columns wide-left" style="margin-bottom:20px">
        <div class="card">
            <h2>System Health &amp; Coverage</h2>
            <div class="chart-list">
                <div class="chart-row">
                    <div class="chart-row-head"><strong>Clearance Completion Rate</strong><span><?= $done ?> / <?= $totalCr ?> (<?= $completionPct ?>%)</span></div>
                    <div class="stacked-bar"><div class="seg-approved" style="width:<?= $completionPct ?>%"></div></div>
                </div>
                <div class="chart-row">
                    <div class="chart-row-head"><strong>Officer-to-Office Coverage</strong><span><?= $assigned ?> assigned / <?= $offices ?> offices (<?= $officeCoveragePct ?>%)</span></div>
                    <div class="stacked-bar"><div class="seg-primary" style="width:<?= $officeCoveragePct ?>%"></div></div>
                </div>
                <div class="chart-row">
                    <div class="chart-row-head"><strong>Support Ticket Resolution</strong><span><?= $supportResolved ?> / <?= $supportTotal ?> (<?= $supportPct ?>%)</span></div>
                    <div class="stacked-bar"><div class="seg-approved" style="width:<?= $supportPct ?>%"></div></div>
                </div>
            </div>
        </div>

        <div class="card">
            <h2>Administration Quick Links</h2>
            <div class="quick-actions-grid">
                <a class="quick-action-tile" href="admin/users.php"><span class="quick-action-icon">👥</span>Users</a>
                <a class="quick-action-tile" href="admin/officers.php"><span class="quick-action-icon">◈</span>Officers</a>
                <a class="quick-action-tile" href="admin/offices.php"><span class="quick-action-icon">⌂</span>Offices</a>
                <a class="quick-action-tile" href="admin/audit_logs.php"><span class="quick-action-icon">◷</span>Audit Logs</a>
                <a class="quick-action-tile" href="admin/announcements.php"><span class="quick-action-icon">📢</span>Notices</a>
                <a class="quick-action-tile" href="admin/support.php"><span class="quick-action-icon">💬</span>Support</a>
                <a class="quick-action-tile" href="admin/certificates.php"><span class="quick-action-icon">▣</span>Certificates</a>
                <a class="quick-action-tile" href="admin/system.php"><span class="quick-action-icon">⚙</span>System</a>
            </div>
        </div>
    </div>

    <div class="dashboard-columns">
        <div class="card">
            <div class="section-title-row"><h2>Recent Users</h2><a class="btn light sm" href="admin/users.php">View All</a></div>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>User</th><th>Role</th><th>Status</th></tr></thead>
                    <tbody>
                    <?php foreach ($recentUsers as $r): ?>
                        <tr>
                            <td><strong><?= e($r['full_name']) ?></strong><br><small><?= e($r['username']) ?></small></td>
                            <td><span class="badge info"><?= e($r['role']) ?></span></td>
                            <td><?= $r['active'] ? '<span class="badge success">Active</span>' : '<span class="badge secondary">Inactive</span>' ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card">
            <div class="section-title-row"><h2>Latest Audit Activity</h2><a class="btn light sm" href="admin/audit_logs.php">Audit Logs</a></div>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>User</th><th>Action</th><th>Date</th></tr></thead>
                    <tbody>
                    <?php foreach ($activity as $a): ?>
                        <tr>
                            <td><strong><?= e($a['username'] ?? 'System') ?></strong></td>
                            <td><?= e($a['action']) ?><?php if (!empty($a['details'])): ?><br><small><?= e($a['details']) ?></small><?php endif; ?></td>
                            <td><small><?= e($a['created_at']) ?></small></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

<?php } ?>

<?php require 'includes/footer.php'; ?>
