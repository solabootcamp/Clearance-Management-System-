<?php

require_once 'includes/functions.php';

require_login();

$title = 'Notifications';

$base = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verify_csrf();

    $action = $_POST['action'] ?? '';

    $uid = current_user()['id'];

    if ($action === 'all') {

        $q = $db->prepare(
            'UPDATE notifications
             SET is_read = 1
             WHERE user_id = ?'
        );

        $q->bind_param(
            'i',
            $uid
        );

        $q->execute();

    } else {

        $id = (int) (
            $_POST['id'] ?? 0
        );

        $q = $db->prepare(
            'UPDATE notifications
             SET is_read = 1
             WHERE id = ?
                AND user_id = ?'
        );

        $q->bind_param(
            'ii',
            $id,
            $uid
        );

        $q->execute();

    }

    redirect('notifications.php');
}

$uid = current_user()['id'];

$q = $db->prepare(
    'SELECT *
     FROM notifications
     WHERE user_id = ?
     ORDER BY id DESC
     LIMIT 100'
);

$q->bind_param(
    'i',
    $uid
);

$q->execute();

$rows = $q->get_result()->fetch_all(
    MYSQLI_ASSOC
);

require 'includes/header.php';

?>

<div class="page-head">

    <div>

        <h1>
            Notifications
        </h1>

        <div class="subtext">
            System messages and clearance updates.
        </div>

    </div>

    <form method="post">

        <input
            type="hidden"
            name="csrf"
            value="<?= e(csrf_token()) ?>"
        >

        <input
            type="hidden"
            name="action"
            value="all"
        >

        <button class="btn secondary">
            Mark All Read
        </button>

    </form>

</div>

<div class="card">

    <?php if (!$rows): ?>

        <p>
            No notifications.
        </p>

    <?php else: ?>

        <?php foreach ($rows as $r): ?>

            <div class="card">

                <h3>
                    <?= e($r['title']) ?>
                </h3>

                <p>
                    <?= nl2br(e($r['message'])) ?>
                </p>

                <small>
                    <?= e($r['created_at']) ?>
                </small>

                <?php if (!$r['is_read']): ?>

                    <form
                        method="post"
                        style="margin-top:10px"
                    >

                        <input
                            type="hidden"
                            name="csrf"
                            value="<?= e(csrf_token()) ?>"
                        >

                        <input
                            type="hidden"
                            name="id"
                            value="<?= $r['id'] ?>"
                        >

                        <button class="btn secondary">
                            Mark as read
                        </button>

                    </form>

                <?php endif; ?>

            </div>

        <?php endforeach; ?>

    <?php endif; ?>

</div>

<?php

require 'includes/footer.php';

?>
