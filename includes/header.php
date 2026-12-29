<?php

require_once __DIR__.'/functions.php';

$u = current_user();

?>

<!doctype html>

<html lang="en">

<head>

    <meta charset="utf-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1"
    >

    <title>
        <?=e($title ?? APP_NAME)?>
    </title>

    <link
        rel="stylesheet"
        href="<?= $base ?? '../' ?>assets/css/style.css"
    >

</head>

<body>

<header class="topbar">

<div class="brand-section">

    <a
        href="<?= $base ?? '../' ?>dashboard.php"
        class="brand-link"
    >

        <img
            src="<?= $base ?? '../' ?>assets/images/wcu-logo.jpg"
            alt="Wachemo University Logo"
            class="university-logo"
        >

        <div class="brand-text">

            <div class="university-name">
                WACHEMO UNIVERSITY
            </div>

            <div class="system-name">
                Clearance Management System
            </div>

            <div class="university-motto">
                Let Your Light Shine in the Society!
            </div>

        </div>

    </a>

</div>



    <?php if ($u): ?>

        <div class="userbox">

            <div class="user-info">

                <span class="user-name">
                    <?=e($u['full_name'])?>
                </span>

                <span class="user-role">
                    <?=e($u['role'])?>
                </span>

            </div>

            <a
                href="<?= $base ?? '../' ?>logout.php"
                class="logout-btn"
            >
                Logout
            </a>

        </div>

    <?php endif; ?>

</header>


<?php if ($u): ?>

<nav class="nav">

    <div class="nav-inner">

        <a
            href="<?= $base ?? '../' ?>dashboard.php"
            class="nav-link"
        >
            <span class="nav-icon">⌂</span>
            Dashboard
        </a>


        <?php if ($u['role'] === 'STUDENT'): ?>

            <a
                href="<?= $base ?? '../' ?>student/clearance.php"
                class="nav-link"
            >
                <span class="nav-icon">✓</span>
                Clearance
            </a>

            <a
                href="<?= $base ?? '../' ?>student/profile.php"
                class="nav-link"
            >
                <span class="nav-icon">👤</span>
                Profile
            </a>
            <a
    href="<?= $base??'../' ?>contact.php"
    class="nav-link"
>
    <span class="nav-icon">☎</span>
    Contact
</a>

            <a href="<?= $base ?? '../' ?>student/resubmit.php" class="nav-link"><span class="nav-icon">↻</span>Resubmit Clearance</a>

            <a
                href="<?= $base ?? '../' ?>student/history.php"
                class="nav-link"
            >
                <span class="nav-icon">◷</span>
                History
            </a>
            <a href="<?= $base ?? '../' ?>student/certificate_status.php" class="nav-link"><span class="nav-icon">▣</span>Certificate</a>

            <a
                href="<?= $base ?? '../' ?>student/announcements.php"
                class="nav-link"
            >
                <span class="nav-icon">📢</span>
                Announcements
            </a>


        <?php elseif ($u['role'] === 'OFFICER'): ?>
            <?php $navOfficer = officer_for_user((int)$u['id']); $navOfficeName = (string)($navOfficer['office_name'] ?? ''); $navIsCafeteria = strcasecmp(trim($navOfficeName), 'Cafeteria') === 0; ?>

            <a
                href="<?= $base ?? '../' ?>officer/review.php"
                class="nav-link"
            >
                <span class="nav-icon">✓</span>
                Clearance Reviews
            </a>

            <?php if ($navIsCafeteria): ?>
                <a href="<?= $base ?? '../' ?>officer/cafeteria.php" class="nav-link"><span class="nav-icon">▣</span>Cafeteria Check</a>
            <?php endif; ?>
            <a href="<?= $base ?? '../' ?>officer/materials.php" class="nav-link"><span class="nav-icon">▣</span>Materials</a>
            <a href="<?= $base ?? '../' ?>officer/lends.php" class="nav-link"><span class="nav-icon">⇄</span>Lending</a>
            <?php if (strcasecmp(trim($navOfficeName), 'Dormitory') === 0): ?>
                <a href="<?= $base ?? '../' ?>officer/dormitory.php" class="nav-link"><span class="nav-icon">⌂</span>Dormitory Students</a>
            <?php endif; ?>

            <a
                href="<?= $base ?? '../' ?>officer/activity.php"
                class="nav-link"
            >
                <span class="nav-icon">◷</span>
                Activity
            </a>
<a
    href="<?= $base??'../' ?>contact.php"
    class="nav-link"
>
    <span class="nav-icon">☎</span>
    Contact
</a>

        <?php elseif ($u['role'] === 'REGISTRAR'): ?>

            <a href="<?= $base ?? '../' ?>officer/review.php" class="nav-link"><span class="nav-icon">✓</span> Registrar Office Review</a>

            <a
                href="<?= $base ?? '../' ?>registrar/students.php"
                class="nav-link"
            >
                <span class="nav-icon">👥</span>
                Students
            </a>

            <a href="<?= $base ?? '../' ?>registrar/applications.php" class="nav-link"><span class="nav-icon">📝</span>Student Applications</a>

            <a
                href="<?= $base ?? '../' ?>registrar/reports.php"
                class="nav-link"
            >
                <span class="nav-icon">▤</span>
                Reports
            </a>
            <a
    href="<?= $base??'../' ?>contact.php"
    class="nav-link"
>
    <span class="nav-icon">☎</span>
    Contact
</a>

            <a
                href="<?= $base ?? '../' ?>registrar/approvals.php"
                class="nav-link"
            >
                <span class="nav-icon">✓</span>
                Final Approvals
            </a>


        <?php elseif ($u['role'] === 'ADMIN'): ?>

            <a
                href="<?= $base ?? '../' ?>admin/users.php"
                class="nav-link"
            >
                Users
            </a>

            <a
                href="<?= $base ?? '../' ?>admin/offices.php"
                class="nav-link"
            >
                Offices
            </a>

            <a
                href="<?= $base ?? '../' ?>admin/officers.php"
                class="nav-link"
            >
                Officers
            </a>

            <a
                href="<?= $base ?? '../' ?>admin/announcements.php"
                class="nav-link"
            >
                Announcements
            </a>

<a
    href="<?= $base??'../' ?>admin/support.php"
    class="nav-link"
>
    <span class="nav-icon">💬</span>
    Support Messages
</a>


            <a
                href="<?= $base ?? '../' ?>admin/audit_logs.php"
                class="nav-link"
            >
                Audit Logs
            </a>
            <a href="<?= $base ?? '../' ?>admin/certificates.php" class="nav-link">Certificates</a>

            <a
                href="<?= $base ?? '../' ?>admin/system.php"
                class="nav-link"
            >
                System
            </a>

        <?php endif; ?>


        <a
            href="<?= $base ?? '../' ?>notifications.php"
            class="nav-link"
        >

            <span class="nav-icon">
                🔔
            </span>

            Notifications

            <?php
            $un = unread_notifications();

            if ($un):
            ?>

                <span class="notif-count">
                    <?= $un > 99 ? '99+' : $un ?>
                </span>

            <?php endif; ?>

        </a>


        <a
            href="<?= $base ?? '../' ?>help.php"
            class="nav-link"
        >
            <span class="nav-icon">?</span>
            Help
        </a>


        <a
            href="<?= $base ?? '../' ?>change_password.php"
            class="nav-link"
        >
            <span class="nav-icon">🔒</span>
            Password
        </a>

    </div>

</nav>

<?php endif; ?>


<main class="container">

<?php

if (isset($_SESSION['flash'])) {

    $f = $_SESSION['flash'];

    unset($_SESSION['flash']);

    $allowedTypes = [
        'success',
        'danger',
        'warning',
        'info'
    ];

    $flashType = in_array(
        $f['type'] ?? 'info',
        $allowedTypes,
        true
    )
        ? $f['type']
        : 'info';

    $flashMessage = (string) ($f['message'] ?? '');

    ?>

    <div
        class="toast-notification toast-<?= e($flashType) ?>"
        role="status"
        aria-live="polite"
        data-toast
    >

        <span class="toast-icon" aria-hidden="true">
            <?= $flashType === 'success' ? '✓' : ($flashType === 'danger' ? '!' : 'i') ?>
        </span>

        <div class="toast-content">
            <strong>
                <?= ucfirst(e($flashType)) ?>
            </strong>

            <p>
                <?= e($flashMessage) ?>
            </p>
        </div>

        <button
            type="button"
            class="toast-close"
            aria-label="Close notification"
            data-toast-close
        >
            &times;
        </button>

        <span class="toast-progress"></span>

    </div>

    <?php
}

?>


<?php if (!empty($error)): ?>
    <div class="toast-notification toast-danger" role="alert" aria-live="assertive" data-toast>
        <span class="toast-icon" aria-hidden="true">!</span>
        <div class="toast-content">
            <strong>Error</strong>
            <p><?= e((string) $error) ?></p>
        </div>
        <button type="button" class="toast-close" aria-label="Close notification" data-toast-close>&times;</button>
        <span class="toast-progress"></span>
    </div>
<?php endif; ?>
