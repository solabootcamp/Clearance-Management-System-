<?php
require_once 'includes/functions.php';
require_login();

$u = current_user();
$title = 'Dashboard';
$base = '';

require 'includes/header.php';

if ($u['role'] === 'STUDENT') {
    $s = $db->prepare('SELECT * FROM students WHERE user_id=?');
    $s->bind_param('i', $u['id']);
    $s->execute();
    $student = $s->get_result()->fetch_assoc();

    $cr = null;
    $items = [];
    if ($student) {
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
    foreach ($items as $item) if ($item['status'] === 'APPROVED') $approved++;
    $total = count($items);
    $percent = $total ? round($approved / $total * 100) : 0;
    ?>

    <div class="page-head">
        <div><h1>Student Dashboard</h1><div class="subtext">Track your academic information and clearance progress.</div></div>
    </div>

    <div class="grid">
        <div class="stat"><span>Student ID</span><strong><?= e($student['student_id'] ?? '-') ?></strong></div>
        <div class="stat"><span>Department</span><strong><?= e($student['department'] ?? '-') ?></strong></div>
        <div class="stat"><span>Academic Year</span><strong><?= e($student['academic_year'] ?? '-') ?></strong></div>
        <div class="stat"><span>Year of Study</span><strong><?= e($student['year_of_study'] ?? '-') ?></strong></div>
        <div class="stat"><span>Semester</span><strong><?= e($student['semester'] ?? '-') ?></strong></div>
        <div class="stat"><span>Clearance</span><strong><?= $cr ? status_badge($cr['status']) : 'Not started' ?></strong></div>
        <div class="stat"><span>Progress</span><strong><?= $percent ?>%</strong></div>
        <div class="stat"><span>Certificate</span><strong><?= $cr ? e(str_replace('_',' ', $cr['certificate_status'] ?? ($cr['status']==='COMPLETED'?'ELIGIBLE':'NOT ELIGIBLE'))) : 'Not eligible' ?></strong></div>
    </div>

    <div class="card">
        <div class="section-title-row"><h2>Clearance Progress</h2><div><a class="btn" href="student/clearance.php">Open Clearance</a> <a class="btn secondary" href="student/certificate_status.php">Certificate Status</a></div></div>
        <?php if (!$cr): ?>
            <p class="muted">You have not submitted a clearance request.</p>
        <?php else: ?>
            <div class="progress"><div style="width:<?= $percent ?>%"></div></div>
            <br>
            <div class="table-wrap"><table><tr><th>Office</th><th>Status</th><th>Remark</th></tr>
            <?php foreach ($items as $i): ?><tr><td><?= e($i['name']) ?></td><td><?= status_badge($i['status']) ?></td><td><?= e($i['remark']) ?></td></tr><?php endforeach; ?>
            </table></div>
        <?php endif; ?>
    </div>

<?php } elseif ($u['role'] === 'OFFICER') {
    $of = officer_for_user($u['id']);
    $officeId = (int)($of['office_id'] ?? 0);
    $officeName = $of['office_name'] ?? 'Unassigned Office';

    $q = $db->prepare("SELECT COUNT(*) c FROM clearance_items WHERE office_id=? AND status='PENDING'");
    $q->bind_param('i',$officeId); $q->execute(); $pending=(int)$q->get_result()->fetch_assoc()['c'];
    $q = $db->prepare("SELECT COUNT(*) c FROM lends l JOIN materials m ON m.id=l.material_id WHERE m.office_id=? AND l.status='BORROWED'");
    $q->bind_param('i',$officeId); $q->execute(); $borrowed=(int)$q->get_result()->fetch_assoc()['c'];
    $q = $db->prepare('SELECT COUNT(*) c FROM materials WHERE office_id=?');
    $q->bind_param('i',$officeId); $q->execute(); $materials=(int)$q->get_result()->fetch_assoc()['c'];
    $q = $db->prepare('SELECT COALESCE(SUM(available_quantity),0) c FROM materials WHERE office_id=?');
    $q->bind_param('i',$officeId); $q->execute(); $available=(int)$q->get_result()->fetch_assoc()['c'];
    ?>

    <div class="page-head"><div><h1>Officer Dashboard</h1><div class="subtext">Office: <strong><?= e($officeName) ?></strong></div></div></div>
    <div class="grid">
        <div class="stat"><span>Pending Reviews</span><strong><?= $pending ?></strong></div>
        <div class="stat"><span>Materials</span><strong><?= $materials ?></strong></div>
        <div class="stat"><span>Borrowed Items</span><strong><?= $borrowed ?></strong></div>
        <div class="stat"><span>Available Units</span><strong><?= $available ?></strong></div>
    </div>
    <div class="card"><h2>Office Operations</h2><div class="actions"><a class="btn" href="officer/review.php">Review Clearance</a><a class="btn secondary" href="officer/materials.php">Manage Materials</a><a class="btn secondary" href="officer/lends.php">Manage Lending</a><a class="btn secondary" href="officer/activity.php">My Activity</a></div></div>

<?php } elseif ($u['role'] === 'REGISTRAR') {
    $students = (int)$db->query('SELECT COUNT(*) c FROM students')->fetch_assoc()['c'];
    $active = (int)$db->query("SELECT COUNT(*) c FROM users WHERE role='STUDENT' AND active=1")->fetch_assoc()['c'];
    $inactive = (int)$db->query("SELECT COUNT(*) c FROM users WHERE role='STUDENT' AND active=0")->fetch_assoc()['c'];
    $pending = (int)$db->query("SELECT COUNT(*) c FROM clearance_requests WHERE status IN ('PENDING','IN_PROGRESS')")->fetch_assoc()['c'];
    $done = (int)$db->query("SELECT COUNT(*) c FROM clearance_requests WHERE status='COMPLETED' AND final_approved_by IS NULL")->fetch_assoc()['c'];
    $approved = (int)$db->query("SELECT COUNT(*) c FROM clearance_requests WHERE final_approved_by IS NOT NULL")->fetch_assoc()['c'];
    $rejected = (int)$db->query("SELECT COUNT(*) c FROM clearance_requests WHERE status='REJECTED'")->fetch_assoc()['c'];
    $recent = $db->query("SELECT cr.id,cr.student_id,CONCAT(s.first_name,' ',s.last_name) name,s.department,cr.status,cr.requested_at FROM clearance_requests cr JOIN students s ON s.student_id=cr.student_id ORDER BY cr.id DESC LIMIT 8")->fetch_all(MYSQLI_ASSOC);
    ?>

    <div class="page-head"><div><h1>Registrar Dashboard</h1><div class="subtext">Student records, clearance monitoring and final academic processing.</div></div></div>
    <div class="grid">
        <div class="stat"><span>Total Students</span><strong><?= $students ?></strong></div>
        <div class="stat"><span>Active Students</span><strong><?= $active ?></strong></div>
        <div class="stat"><span>Inactive Students</span><strong><?= $inactive ?></strong></div>
        <div class="stat"><span>Pending / In Progress</span><strong><?= $pending ?></strong></div>
        <div class="stat"><span>Ready for Final Approval</span><strong><?= $done ?></strong></div>
        <div class="stat"><span>Final Approved</span><strong><?= $approved ?></strong></div>
        <div class="stat"><span>Rejected</span><strong><?= $rejected ?></strong></div>
    </div>

    <div class="card"><div class="section-title-row"><div><h2>Registrar Operations</h2><p class="muted">The Registrar participates in office-level clearance and separately handles final decisions, student records and reports.</p></div></div><div class="actions"><a class="btn" href="officer/review.php">Registrar Office Review</a><a class="btn secondary" href="registrar/approvals.php">Final Approvals / Reject / Free</a><a class="btn secondary" href="registrar/students.php">Student Management</a><a class="btn secondary" href="registrar/export.php">Student Export</a><a class="btn secondary" href="registrar/reports.php">Clearance Reports</a></div></div>

    <div class="card"><div class="section-title-row"><h2>Recent Clearance Requests</h2><a class="btn light" href="registrar/reports.php">View Reports</a></div><div class="table-wrap"><table><tr><th>ID</th><th>Student</th><th>Department</th><th>Status</th><th>Requested</th></tr><?php foreach($recent as $r): ?><tr><td>#<?= $r['id'] ?></td><td><?= e($r['student_id'].' - '.$r['name']) ?></td><td><?= e($r['department']) ?></td><td><?= status_badge($r['status']) ?></td><td><?= e($r['requested_at']) ?></td></tr><?php endforeach; ?></table></div></div>

<?php } else {
    $students = (int)$db->query('SELECT COUNT(*) c FROM students')->fetch_assoc()['c'];
    $users = (int)$db->query('SELECT COUNT(*) c FROM users')->fetch_assoc()['c'];
    $officers = (int)$db->query("SELECT COUNT(*) c FROM users WHERE role='OFFICER' AND active=1")->fetch_assoc()['c'];
    $assigned = (int)$db->query('SELECT COUNT(*) c FROM officers')->fetch_assoc()['c'];
    $offices = (int)$db->query('SELECT COUNT(*) c FROM offices WHERE active=1')->fetch_assoc()['c'];
    $pending = (int)$db->query("SELECT COUNT(*) c FROM clearance_requests WHERE status IN ('PENDING','IN_PROGRESS')")->fetch_assoc()['c'];
    $done = (int)$db->query("SELECT COUNT(*) c FROM clearance_requests WHERE status='COMPLETED'")->fetch_assoc()['c'];
    $support = (int)$db->query("SELECT COUNT(*) c FROM support_messages WHERE status <> 'RESOLVED'")->fetch_assoc()['c'];
    $today = (int)$db->query("SELECT COUNT(*) c FROM audit_logs WHERE DATE(created_at)=CURDATE()")->fetch_assoc()['c'];
    $recentUsers = $db->query('SELECT username,full_name,role,active,created_at FROM users ORDER BY id DESC LIMIT 6')->fetch_all(MYSQLI_ASSOC);
    $activity = $db->query("SELECT a.action,a.entity,a.details,a.created_at,u.username FROM audit_logs a LEFT JOIN users u ON u.id=a.user_id ORDER BY a.id DESC LIMIT 8")->fetch_all(MYSQLI_ASSOC);
    ?>

    <div class="page-head"><div><h1>Administrator Dashboard</h1><div class="subtext">System-wide control, user administration, office configuration and security monitoring.</div></div></div>
    <div class="grid">
        <div class="stat"><span>Total Users</span><strong><?= $users ?></strong></div>
        <div class="stat"><span>Students</span><strong><?= $students ?></strong></div>
        <div class="stat"><span>Active Officers</span><strong><?= $officers ?></strong></div>
        <div class="stat"><span>Assigned Officers</span><strong><?= $assigned ?></strong></div>
        <div class="stat"><span>Active Offices</span><strong><?= $offices ?></strong></div>
        <div class="stat"><span>Pending Clearance</span><strong><?= $pending ?></strong></div>
        <div class="stat"><span>Completed Clearance</span><strong><?= $done ?></strong></div>
        <div class="stat"><span>Open Support</span><strong><?= $support ?></strong></div>
        <div class="stat"><span>Activities Today</span><strong><?= $today ?></strong></div>
    </div>

    <div class="card"><h2>System Administration</h2><p class="muted">Administrative controls are intentionally separated from Registrar student processing.</p><div class="actions"><a class="btn" href="admin/users.php">Manage Users</a><a class="btn secondary" href="admin/officers.php">Officer Assignments</a><a class="btn secondary" href="admin/offices.php">Office Management</a><a class="btn secondary" href="admin/audit_logs.php">System Activity</a><a class="btn secondary" href="admin/announcements.php">Announcements</a><a class="btn secondary" href="admin/support.php">Support Messages</a><a class="btn secondary" href="admin/system.php">System</a></div></div>

    <div class="dashboard-columns">
        <div class="card"><div class="section-title-row"><h2>Recent Users</h2><a class="btn light" href="admin/users.php">View All</a></div><div class="table-wrap"><table><tr><th>User</th><th>Role</th><th>Status</th></tr><?php foreach($recentUsers as $r): ?><tr><td><?= e($r['full_name'].' ('.$r['username'].')') ?></td><td><?= e($r['role']) ?></td><td><?= $r['active'] ? '<span class="badge success">Active</span>' : '<span class="badge secondary">Inactive</span>' ?></td></tr><?php endforeach; ?></table></div></div>
        <div class="card"><div class="section-title-row"><h2>Latest Activity</h2><a class="btn light" href="admin/audit_logs.php">Audit Logs</a></div><div class="table-wrap"><table><tr><th>User</th><th>Action</th><th>Date</th></tr><?php foreach($activity as $a): ?><tr><td><?= e($a['username'] ?? 'System') ?></td><td><?= e($a['action']) ?></td><td><?= e($a['created_at']) ?></td></tr><?php endforeach; ?></table></div></div>
    </div>

<?php } ?>

<?php require 'includes/footer.php'; ?>
