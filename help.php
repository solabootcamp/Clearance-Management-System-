<?php
require_once 'includes/functions.php';
 require_login();
  $title='Help & User Guide'; 
  $base=''; $u=current_user();
   require 'includes/header.php';
?>
<div class="page-head">
    <div>
        <h1>Help & User Guide</h1>
        <div class="subtext">Quick guidance for your <?=e($u['role'])?> account.
    </div>
</div>
</div>
<div class="grid">
<div class="card">
    <h2>Student</h2>
    <p>Review your profile, submit a clearance request, monitor each office, read announcements and view clearance history. When all offices approve a request, use the printable certificate page for your records.</p>
</div>
<div class="card">
    <h2>Officer</h2>
    <p>Review pending clearance items for your assigned office, manage office materials, record lending and returns, and monitor your recent activity.</p>
</div>
<div class="card">
    <h2>Registrar</h2>
    <p>Register and update students, monitor clearance requests, review reports, perform final approval for completed requests, and export report data.</p>
</div>
<div class="card">
    <h2>Administrator</h2>
    <p>Manage users, offices, officer assignments, announcements, audit records and the academic operating information used by the system.</p>
</div>
</div>
<div class="card">
    <h2>Security & Support</h2>
    <ul><li>Never share your password.</li>
    <li>Use Logout when leaving a shared computer.</li>
    <li>Required forms use CSRF protection and role-based authorization.</li>
    <li>Sessions expire after the configured inactivity period.</li>
    <li>For an account or academic-record correction, contact the Registrar or Administrator.</li>
</ul>
</div>
<?php require 'includes/footer.php'; ?>
