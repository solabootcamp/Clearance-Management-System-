<?php

require_once '../includes/functions.php';

require_roles(['ADMIN']);

$title = 'Announcements';

$base = '../';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verify_csrf();

    $titleText = trim(
        $_POST['title'] ?? ''
    );

    $body = trim(
        $_POST['body'] ?? ''
    );

    if ($titleText && $body) {

        $q = $db->prepare(
            'INSERT INTO announcements(title,body,created_by)
             VALUES(?,?,?)'
        );

        $uid = current_user()['id'];

        $q->bind_param(
            'ssi',
            $titleText,
            $body,
            $uid
        );

        $q->execute();

        $aid = $db->insert_id;

        notify_role(
            'STUDENT',
            'New university announcement',
            $titleText
        );

        notify_role(
            'OFFICER',
            'New university announcement',
            $titleText
        );

        notify_role(
            'REGISTRAR',
            'New university announcement',
            $titleText
        );

        audit(
            'CREATE_ANNOUNCEMENT',
            'announcement',
            (string) $aid
        );

        flash(
            'success',
            'Announcement published and users notified.'
        );
    }

    redirect('announcements.php');
}

$rows = $db->query(
    "SELECT
        a.*,
        u.full_name
    FROM announcements a
    LEFT JOIN users u
        ON u.id = a.created_by
    ORDER BY a.id DESC"
)->fetch_all(MYSQLI_ASSOC);

require '../includes/header.php';

?>

<h1>
    Announcements
</h1>

<div class="card">

    <h2>
        Publish Announcement
    </h2>

    <form method="post">

        <input
            type="hidden"
            name="csrf"
            value="<?= e(csrf_token()) ?>"
        >

        <div class="form-group">

            <label>
                Title
            </label>

            <input
                name="title"
                required
                maxlength="150"
            >

        </div>

        <div class="form-group">

            <label>
                Message
            </label>

            <textarea
                name="body"
                required
                maxlength="500"
            ></textarea>

        </div>

        <button class="btn">
            Publish
        </button>

    </form>

</div>

<div class="card">

    <h2>
        Published Announcements
    </h2>

    <?php foreach ($rows as $r): ?>

        <article class="card">

            <h3>
                <?= e($r['title']) ?>
            </h3>

            <p>
                <?= nl2br(e($r['body'])) ?>
            </p>

            <small>
                <?= e($r['created_at']) ?>
                ·
                <?= e($r['full_name'] ?? 'System') ?>
            </small>

        </article>

    <?php endforeach; ?>

</div>

<?php

require '../includes/footer.php';

?>

