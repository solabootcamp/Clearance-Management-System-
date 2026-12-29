
<?php

require_once '../includes/functions.php';

require_roles(['STUDENT']);

$title = 'Announcements';

$base = '../';

$rows = $db->query(
    'SELECT a.title,a.body,a.created_at,u.full_name
     FROM announcements a
     LEFT JOIN users u ON u.id=a.created_by
     ORDER BY a.id DESC
     LIMIT 50'
)->fetch_all(MYSQLI_ASSOC);

require '../includes/header.php';

?>

<h1>
    University Announcements
</h1>

<?php if (!$rows): ?>

<div class="card">

    <p>
        No announcements are available.
    </p>

</div>

<?php else: ?>

    <?php foreach ($rows as $r): ?>

    <div class="card">

        <h2>
            <?=e($r['title'])?>
        </h2>

        <p>
            <?=nl2br(e($r['body']))?>
        </p>

        <small>
            Published
            <?=e($r['created_at'])?>
            by
            <?=e($r['full_name']??'University')?>
        </small>

    </div>

    <?php endforeach; ?>

<?php endif; ?>

<?php

require '../includes/footer.php';

?>

