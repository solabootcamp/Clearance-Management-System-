<?php

require_once '../includes/functions.php';

require_roles(['ADMIN']);

$title = 'System Overview';

$base = '../';

$tables = [
    'users',
    'students',
    'offices',
    'officers',
    'materials',
    'lends',
    'clearance_requests',
    'clearance_items',
    'notifications',
    'announcements',
    'audit_logs'
];

$counts = [];

foreach ($tables as $t) {
    $r = $db->query(
        'SELECT COUNT(*) c FROM `' . $t . '`'
    )->fetch_assoc();

    $counts[$t] = (int) $r['c'];
}

$dbOk = $db->ping();

$php = PHP_VERSION;

$now = date('Y-m-d H:i:s');

$disk = @disk_free_space(__DIR__);

require '../includes/header.php';

?>

<div class="page-head">
    <div>
        <h1>
            System Overview
        </h1>

        <div class="subtext">
            Operational health and database summary.
        </div>
    </div>
</div>

<div class="grid">

    <div class="stat kpi">
        Database

        <strong>
            <?= $dbOk ? 'Connected' : 'Unavailable' ?>
        </strong>
    </div>

    <div class="stat kpi">
        PHP Version

        <strong>
            <?= e($php) ?>
        </strong>
    </div>

    <div class="stat kpi">
        Server Time

        <strong>
            <?= e($now) ?>
        </strong>
    </div>

    

</div>

<div class="card">

    <h2>
        Database Records
    </h2>

    <div class="grid">

        <?php foreach ($counts as $name => $count): ?>

            <div class="stat">

                <span>
                    <?= e(ucwords(str_replace('_', ' ', $name))) ?>
                </span>

                <strong>
                    <?= number_format($count) ?>
                </strong>

            </div>

        <?php endforeach; ?>

    </div>

</div>

<div class="card">

    <h2>
        Operational Recommendations
    </h2>

    <ul>

        <li>
            Review audit logs regularly.
        </li>

        <li>
            Back up the MySQL database before major changes.
        </li>

        <li>
            Keep officer assignments aligned with active offices.
        </li>

        <li>
            Deactivate accounts immediately when access is no longer required.
        </li>

    </ul>

</div>

<?php

require '../includes/footer.php';

?>

