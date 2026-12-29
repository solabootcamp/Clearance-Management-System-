<?php

require_once __DIR__.'/functions.php';

$u = current_user();
$currentScript = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');

$isActiveNav = static function (string $target) use ($currentScript): string {
    $normalized = ltrim(str_replace('\\', '/', $target), '/');
    return str_ends_with($currentScript, '/' . $normalized) ? ' active' : '';
};

$assetBase = $base ?? '../';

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
        <?= e($title ?? APP_NAME) ?> — WCU Clearance
    </title>

    <script>
        (function () {
            try {
                var saved = localStorage.getItem('wcu-theme');
                if (saved === 'dark') {
                    document.documentElement.setAttribute('data-theme', 'dark');
                }
            } catch (e) {}
        })();
    </script>

    <link
        rel="stylesheet"
        href="<?= $assetBase ?>assets/css/style.css"
    >
    <link
        rel="stylesheet"
        href="<?= $assetBase ?>assets/css/enhanced.css"
    >

</head>

<body>

<header class="topbar">

<div class="brand-section">

    <a
        href="<?= $assetBase ?>dashboard.php"
        class="brand-link"
    >

        <img
            src="<?= $assetBase ?>assets/images/wcu-logo.jpg"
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

    <div class="topbar-controls">
        <?php if ($u): ?>
            <button type="button" id="cmdOpenBtn" class="icon-tool-btn" title="Quick navigation (Ctrl+K)">
                <span aria-hidden="true">⌕</span>
                <span>Jump</span>
                <span class="kbd">Ctrl+K</span>
            </button>
        <?php endif; ?>

        <button type="button" id="themeToggle" class="icon-tool-btn" aria-label="Toggle color theme" title="Toggle color theme">
            <span data-theme-icon aria-hidden="true">☾</span>
            <span data-theme-label>Dark</span>
        </button>

        <?php if ($u): ?>
            <button type="button" id="mobileNavToggle" class="nav-toggle-btn" aria-label="Toggle menu" aria-expanded="false">
                ☰
            </button>

            <div class="userbox">

                <div class="user-info">

                    <span class="user-name">
                        <?= e($u['full_name']) ?>
                    </span>

                    <span class="user-role">
                        <?= e($u['role']) ?>
                    </span>

                </div>

                <a
                    href="<?= $assetBase ?>logout.php"
                    class="logout-btn"
                >
                    Logout
                </a>

            </div>
        <?php endif; ?>
    </div>

</header>


<?php if ($u): ?>

<nav class="nav" id="mainNav" aria-label="Main navigation">

    <div class="nav-inner">

        <a
            href="<?= $assetBase ?>dashboard.php"
            class="nav-link<?= $isActiveNav('dashboard.php') ?>"
        >
            <span class="nav-icon">⌂</span>
            Dashboard
        </a>


        <?php if ($u['role'] === 'STUDENT'): ?>

            <a
                href="<?= $assetBase ?>student/clearance.php"
                class="nav-link<?= $isActiveNav('student/clearance.php') ?>"
            >
                <span class="nav-icon">✓</span>
                Clearance
            </a>

            <a
                href="<?= $assetBase ?>student/profile.php"
                class="nav-link<?= $isActiveNav('student/profile.php') ?>"
            >
                <span class="nav-icon">👤</span>
                Profile
            </a>

            <a
                href="<?= $assetBase ?>student/resubmit.php"
                class="nav-link<?= $isActiveNav('student/resubmit.php') ?>"
            >
                <span class="nav-icon">↻</span>
                Resubmit Clearance
            </a>

            <a
                href="<?= $assetBase ?>student/history.php"
                class="nav-link<?= $isActiveNav('student/history.php') ?>"
            >
                <span class="nav-icon">◷</span>
                History
            </a>

            <a
                href="<?= $assetBase ?>student/certificate_status.php"
                class="nav-link<?= $isActiveNav('student/certificate_status.php') ?>"
            >
                <span class="nav-icon">▣</span>
                Certificate
            </a>

            <a
                href="<?= $assetBase ?>student/announcements.php"
                class="nav-link<?= $isActiveNav('student/announcements.php') ?>"
            >
                <span class="nav-icon">📢</span>
                Announcements
            </a>

            <a
                href="<?= $assetBase ?>contact.php"
                class="nav-link<?= $isActiveNav('contact.php') ?>"
            >
                <span class="nav-icon">☎</span>
                Contact
            </a>


        <?php elseif ($u['role'] === 'OFFICER'): ?>
            <?php
                $navOfficer = officer_for_user((int)$u['id']);
                $navOfficeName = (string)($navOfficer['office_name'] ?? '');
                $navIsCafeteria = strcasecmp(trim($navOfficeName), 'Cafeteria') === 0;
            ?>

            <a
                href="<?= $assetBase ?>officer/review.php"
                class="nav-link<?= $isActiveNav('officer/review.php') ?>"
            >
                <span class="nav-icon">✓</span>
                Clearance Reviews
            </a>

            <?php if ($navIsCafeteria): ?>
                <a href="<?= $assetBase ?>officer/cafeteria.php" class="nav-link<?= $isActiveNav('officer/cafeteria.php') ?>">
                    <span class="nav-icon">▣</span>Cafeteria Check
                </a>
            <?php endif; ?>

            <a href="<?= $assetBase ?>officer/materials.php" class="nav-link<?= $isActiveNav('officer/materials.php') ?>">
                <span class="nav-icon">▣</span>Materials
            </a>

            <a href="<?= $assetBase ?>officer/lends.php" class="nav-link<?= $isActiveNav('officer/lends.php') ?>">
                <span class="nav-icon">⇄</span>Lending
            </a>

            <?php if (strcasecmp(trim($navOfficeName), 'Dormitory') === 0): ?>
                <a href="<?= $assetBase ?>officer/dormitory.php" class="nav-link<?= $isActiveNav('officer/dormitory.php') ?>">
                    <span class="nav-icon">⌂</span>Dormitory Students
                </a>
            <?php endif; ?>

            <a
                href="<?= $assetBase ?>officer/activity.php"
                class="nav-link<?= $isActiveNav('officer/activity.php') ?>"
            >
                <span class="nav-icon">◷</span>
                Activity
            </a>

            <a
                href="<?= $assetBase ?>contact.php"
                class="nav-link<?= $isActiveNav('contact.php') ?>"
            >
                <span class="nav-icon">☎</span>
                Contact
            </a>

        <?php elseif ($u['role'] === 'REGISTRAR'): ?>

            <a href="<?= $assetBase ?>officer/review.php" class="nav-link<?= $isActiveNav('officer/review.php') ?>">
                <span class="nav-icon">✓</span>Registrar Office Review
            </a>

            <a
                href="<?= $assetBase ?>registrar/approvals.php"
                class="nav-link<?= $isActiveNav('registrar/approvals.php') ?>"
            >
                <span class="nav-icon">★</span>
                Final Approvals
            </a>

            <a
                href="<?= $assetBase ?>registrar/students.php"
                class="nav-link<?= $isActiveNav('registrar/students.php') ?>"
            >
                <span class="nav-icon">👥</span>
                Students
            </a>

            <a href="<?= $assetBase ?>registrar/applications.php" class="nav-link<?= $isActiveNav('registrar/applications.php') ?>">
                <span class="nav-icon">📝</span>Student Applications
            </a>

            <a
                href="<?= $assetBase ?>registrar/reports.php"
                class="nav-link<?= $isActiveNav('registrar/reports.php') ?>"
            >
                <span class="nav-icon">▤</span>
                Reports
            </a>

            <a
                href="<?= $assetBase ?>contact.php"
                class="nav-link<?= $isActiveNav('contact.php') ?>"
            >
                <span class="nav-icon">☎</span>
                Contact
            </a>


        <?php elseif ($u['role'] === 'ADMIN'): ?>

            <a
                href="<?= $assetBase ?>admin/users.php"
                class="nav-link<?= $isActiveNav('admin/users.php') ?>"
            >
                <span class="nav-icon">👥</span>
                Users
            </a>

            <a
                href="<?= $assetBase ?>admin/offices.php"
                class="nav-link<?= $isActiveNav('admin/offices.php') ?>"
            >
                <span class="nav-icon">⌂</span>
                Offices
            </a>

            <a
                href="<?= $assetBase ?>admin/officers.php"
                class="nav-link<?= $isActiveNav('admin/officers.php') ?>"
            >
                <span class="nav-icon">◈</span>
                Officers
            </a>

            <a
                href="<?= $assetBase ?>admin/announcements.php"
                class="nav-link<?= $isActiveNav('admin/announcements.php') ?>"
            >
                <span class="nav-icon">📢</span>
                Announcements
            </a>

            <a
                href="<?= $assetBase ?>admin/support.php"
                class="nav-link<?= $isActiveNav('admin/support.php') ?>"
            >
                <span class="nav-icon">💬</span>
                Support
            </a>

            <a
                href="<?= $assetBase ?>admin/audit_logs.php"
                class="nav-link<?= $isActiveNav('admin/audit_logs.php') ?>"
            >
                <span class="nav-icon">◷</span>
                Audit Logs
            </a>

            <a href="<?= $assetBase ?>admin/certificates.php" class="nav-link<?= $isActiveNav('admin/certificates.php') ?>">
                <span class="nav-icon">▣</span>
                Certificates
            </a>

            <a
                href="<?= $assetBase ?>admin/system.php"
                class="nav-link<?= $isActiveNav('admin/system.php') ?>"
            >
                <span class="nav-icon">⚙</span>
                System
            </a>

        <?php endif; ?>


        <a
            href="<?= $assetBase ?>notifications.php"
            class="nav-link<?= $isActiveNav('notifications.php') ?>"
        >
            <span class="nav-icon">🔔</span>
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
            href="<?= $assetBase ?>help.php"
            class="nav-link<?= $isActiveNav('help.php') ?>"
        >
            <span class="nav-icon">?</span>
            Help
        </a>


        <a
            href="<?= $assetBase ?>change_password.php"
            class="nav-link<?= $isActiveNav('change_password.php') ?>"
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
