<?php
require_once '../includes/functions.php';
require_roles(['OFFICER']);
$title = 'Officer Activity';
$base = '../';
$u = current_user();
$of = officer_for_user($u['id']);
$q = $db->prepare('SELECT al.* FROM audit_logs al WHERE al.user_id=? ORDER BY al.id DESC LIMIT 100');
$q->bind_param('i', $u['id']);
$q->execute();
$rows = $q->get_result()->fetch_all(MYSQLI_ASSOC);
require '../includes/header.php';
?>

<div class="page-head">
    <div>
        <h1>My Activity</h1>
        <div class="subtext">
            Recent actions recorded for <?= e($of['office_name'] ?? 'your office') ?>.
        </div>
    </div>
</div>

<div class="card">
    <div class="table-wrap">
        <table>
            <tr>
                <th>Date</th>
                <th>Action</th>
                <th>Entity</th>
                <th>Details</th>
               
            </tr>

            <?php foreach ($rows as $r): ?>
                <tr>
                    <td><?= e($r['created_at']) ?></td>
                    <td><?= e($r['action']) ?></td>
                    <td><?= e($r['entity'] . ' ' . $r['entity_id']) ?></td>
                    <td><?= e($r['details']) ?></td>
                    
                </tr>
            <?php endforeach; ?>

            <?php if (!$rows): ?>
                <tr>
                    <td colspan="5" class="empty">
                        No activity recorded.
                    </td>
                </tr>
            <?php endif; ?>
        </table>
    </div>
</div>

<?php
require '../includes/footer.php';
?>