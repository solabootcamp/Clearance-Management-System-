<?php

require_once '../includes/functions.php';

require_roles(['ADMIN']);

$title = 'Support Messages';
$base = '../';

$status = trim($_GET['status'] ?? '');
$category = trim($_GET['category'] ?? '');
$error = '';

$where = [];
$types = '';
$params = [];

if ($status) {
    $where[] = 'status = ?';
    $types .= 's';
    $params[] = $status;
}

if ($category) {
    $where[] = 'category = ?';
    $types .= 's';
    $params[] = $category;
}

$filter = $where
    ? ' WHERE ' . implode(' AND ', $where)
    : '';

$sql =
    "SELECT id,
            name,
            email,
            role,
            category,
            priority,
            subject,
            status,
            created_at
     FROM support_messages
     $filter
     ORDER BY
        CASE priority
            WHEN 'URGENT' THEN 1
            WHEN 'HIGH' THEN 2
            WHEN 'MEDIUM' THEN 3
            WHEN 'LOW' THEN 4
        END,
        created_at DESC
     LIMIT 200";

$q = $db->prepare($sql);

if ($types) {
    $refs = [$types];

    foreach ($params as $k => $v) {
        $refs[] = &$params[$k];
    }

    call_user_func_array(
        [$q, 'bind_param'],
        $refs
    );
}

$q->execute();

$messages = $q->get_result()->fetch_all(MYSQLI_ASSOC);

$categories = $db->query(
    "SELECT DISTINCT category
     FROM support_messages
     ORDER BY category"
)->fetch_all(MYSQLI_ASSOC);

$summary = $db->query(
    "SELECT
        SUM(status = 'UNREAD') unread,
        SUM(status = 'IN_PROGRESS') in_progress,
        SUM(status = 'RESOLVED') resolved
     FROM support_messages"
)->fetch_assoc();

require '../includes/header.php';

?>

<div class="page-head">
    <div>
        <h1>Support Messages</h1>

        <div class="subtext">
            Manage contact requests and system problems reported by users.
        </div>
    </div>
</div>

<div class="grid">

    <div class="stat">
        Unread

        <strong>
            <?= (int)($summary['unread'] ?? 0) ?>
        </strong>
    </div>

    <div class="stat">
        In Progress

        <strong>
            <?= (int)($summary['in_progress'] ?? 0) ?>
        </strong>
    </div>

    <div class="stat">
        Resolved

        <strong>
            <?= (int)($summary['resolved'] ?? 0) ?>
        </strong>
    </div>

</div>

<div class="card">
    <h2>Filter Messages</h2>

    <form method="get">

        <div class="grid">

            <div class="form-group">
                <label>Status</label>

                <select name="status">

                    <option value="">
                        All
                    </option>

                    <option
                        value="UNREAD"
                        <?= $status === 'UNREAD' ? 'selected' : '' ?>
                    >
                        Unread
                    </option>

                    <option
                        value="IN_PROGRESS"
                        <?= $status === 'IN_PROGRESS' ? 'selected' : '' ?>
                    >
                        In Progress
                    </option>

                    <option
                        value="RESOLVED"
                        <?= $status === 'RESOLVED' ? 'selected' : '' ?>
                    >
                        Resolved
                    </option>

                </select>
            </div>

            <div class="form-group">
                <label>Category</label>

                <select name="category">

                    <option value="">
                        All
                    </option>

                    <?php foreach ($categories as $c): ?>

                        <option
                            value="<?= e($c['category']) ?>"
                            <?= $category === $c['category'] ? 'selected' : '' ?>
                        >
                            <?= e($c['category']) ?>
                        </option>

                    <?php endforeach; ?>

                </select>
            </div>

        </div>

        <button class="btn">
            Apply Filters
        </button>

        <a
            class="btn secondary"
            href="support.php"
        >
            Clear
        </a>

    </form>
</div>

<div class="card">

    <h2>Messages</h2>

    <div class="table-wrap">

        <table>

            <tr>
                <th>ID</th>
                <th>Sender</th>
                <th>Role</th>
                <th>Category</th>
                <th>Priority</th>
                <th>Subject</th>
                <th>Status</th>
                <th>Date</th>
                <th>Action</th>
            </tr>

            <?php foreach ($messages as $m): ?>

                <tr>

                    <td>
                        #<?= (int)$m['id'] ?>
                    </td>

                    <td>
                        <?= e($m['name']) ?>

                        <br>

                        <span class="small">
                            <?= e($m['email']) ?>
                        </span>
                    </td>

                    <td>
                        <?= e($m['role'] ?? 'VISITOR') ?>
                    </td>

                    <td>
                        <?= e($m['category']) ?>
                    </td>

                    <td>
                        <?= e($m['priority']) ?>
                    </td>

                    <td>
                        <?= e($m['subject']) ?>
                    </td>

                    <td>
                        <?= e($m['status']) ?>
                    </td>

                    <td>
                        <?= e($m['created_at']) ?>
                    </td>

                    <td>
                        <a
                            class="btn secondary"
                            href="support_view.php?id=<?= (int)$m['id'] ?>"
                        >
                            View
                        </a>
                    </td>

                </tr>

            <?php endforeach; ?>

            <?php if (!$messages): ?>

                <tr>
                    <td
                        colspan="9"
                        class="empty"
                    >
                        No support messages found.
                    </td>
                </tr>

            <?php endif; ?>

        </table>

    </div>

</div>

<?php require '../includes/footer.php'; ?>

