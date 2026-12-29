<?php

require_once '../includes/functions.php';

require_roles(['ADMIN']);

$title = 'Support Message';
$base = '../';

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$error = '';

$q = $db->prepare(
    'SELECT sm.*,
            u.full_name AS user_full_name
     FROM support_messages sm
     LEFT JOIN users u ON u.id = sm.user_id
     WHERE sm.id = ?'
);

$q->bind_param('i', $id);
$q->execute();

$message = $q->get_result()->fetch_assoc();

if (!$message) {
    http_response_code(404);
    exit('Support message not found.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $status = $_POST['status'] ?? '';
    $admin_reply = trim($_POST['admin_reply'] ?? '');

    if (
        !in_array(
            $status,
            ['UNREAD', 'IN_PROGRESS', 'RESOLVED'],
            true
        )
    ) {
        $error = 'Invalid status selected.';
    } else {
        $admin_id = (int)current_user()['id'];

        if ($admin_reply !== '') {
            $q = $db->prepare(
                'UPDATE support_messages
                 SET status = ?,
                     admin_reply = ?,
                     replied_by = ?,
                     replied_at = NOW()
                 WHERE id = ?'
            );

            $q->bind_param(
                'ssii',
                $status,
                $admin_reply,
                $admin_id,
                $id
            );

            $q->execute();
        } else {
            $q = $db->prepare(
                'UPDATE support_messages
                 SET status = ?
                 WHERE id = ?'
            );

            $q->bind_param(
                'si',
                $status,
                $id
            );

            $q->execute();
        }

        audit(
            'UPDATE_SUPPORT_MESSAGE',
            'support',
            (string)$id,
            'Administrator updated support message'
        );

        flash(
            'success',
            'Support message updated.'
        );

        redirect(
            'support_view.php?id=' . $id
        );
    }
}

if ($message['status'] === 'UNREAD') {
    $q = $db->prepare(
        "UPDATE support_messages
         SET status = 'IN_PROGRESS'
         WHERE id = ?
           AND status = 'UNREAD'"
    );

    $q->bind_param('i', $id);
    $q->execute();

    $message['status'] = 'IN_PROGRESS';
}

require '../includes/header.php';

?>

<div class="page-head">

    <div>

        <h1>
            Support Message #<?= (int)$message['id'] ?>
        </h1>

        <div class="subtext">
            Submitted on <?= e($message['created_at']) ?>
        </div>

    </div>

    <a
        class="btn secondary"
        href="support.php"
    >
        Back to Messages
    </a>

</div>

<?php if ($error): ?>

    <div class="alert danger">
        <?= e($error) ?>
    </div>

<?php endif; ?>

<div class="grid">

    <div class="card">

        <h2>Message Details</h2>

        <div class="form-group">
            <strong>Sender</strong>

            <div>
                <?= e($message['name']) ?>
            </div>
        </div>

        <div class="form-group">
            <strong>Email</strong>

            <div>
                <?= e($message['email']) ?>
            </div>
        </div>

        <?php if ($message['phone']): ?>

            <div class="form-group">
                <strong>Phone</strong>

                <div>
                    <?= e($message['phone']) ?>
                </div>
            </div>

        <?php endif; ?>

        <div class="form-group">
            <strong>Role</strong>

            <div>
                <?= e($message['role'] ?? 'VISITOR') ?>
            </div>
        </div>

        <div class="form-group">
            <strong>Category</strong>

            <div>
                <?= e($message['category']) ?>
            </div>
        </div>

        <div class="form-group">
            <strong>Priority</strong>

            <div>
                <?= e($message['priority']) ?>
            </div>
        </div>

        <div class="form-group">
            <strong>Subject</strong>

            <div>
                <?= e($message['subject']) ?>
            </div>
        </div>

        <div class="form-group">

            <strong>Message</strong>

            <div class="card">
                <?= nl2br(e($message['message'])) ?>
            </div>

        </div>

    </div>

    <div class="card">

        <h2>Administrator Response</h2>

        <form method="post">

            <input
                type="hidden"
                name="csrf"
                value="<?= e(csrf_token()) ?>"
            >

            <input
                type="hidden"
                name="id"
                value="<?= (int)$message['id'] ?>"
            >

            <div class="form-group">

                <label>Status</label>

                <select name="status">

                    <option
                        value="UNREAD"
                        <?= $message['status'] === 'UNREAD' ? 'selected' : '' ?>
                    >
                        Unread
                    </option>

                    <option
                        value="IN_PROGRESS"
                        <?= $message['status'] === 'IN_PROGRESS' ? 'selected' : '' ?>
                    >
                        In Progress
                    </option>

                    <option
                        value="RESOLVED"
                        <?= $message['status'] === 'RESOLVED' ? 'selected' : '' ?>
                    >
                        Resolved
                    </option>

                </select>

            </div>

            <div class="form-group">

                <label>Reply</label>

                <textarea
                    name="admin_reply"
                    rows="10"
                    placeholder="Write a response to the user..."
                ><?= e($message['admin_reply'] ?? '') ?></textarea>

            </div>

            <?php if ($message['admin_reply']): ?>

                <div class="form-group">

                    <strong>Previous Reply</strong>

                    <div class="card">
                        <?= nl2br(e($message['admin_reply'])) ?>
                    </div>

                    <?php if ($message['replied_at']): ?>

                        <span class="small">
                            Replied at:
                            <?= e($message['replied_at']) ?>
                        </span>

                    <?php endif; ?>

                </div>

            <?php endif; ?>

            <button class="btn">
                Save Response
            </button>

        </form>

    </div>

</div>

<script>
if ( window.history.replaceState ) {
  window.history.replaceState( null, null, window.location.href );
}
</script>
<?php require '../includes/footer.php'; ?>

