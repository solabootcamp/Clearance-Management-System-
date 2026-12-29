<?php
require_once '../includes/functions.php';
require_roles(['OFFICER']);

$title = 'Lending';
$base = '../';
$u = current_user();
$of = officer_for_user($u['id']);
$officeId = (int)($of['office_id'] ?? 0);
$officeName = $of['office_name'] ?? 'Unassigned Office';

$search = trim($_GET['q'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';

    if (!$officeId) {
        flash('danger', 'Your account is not assigned to an active clearance office. Contact the system administrator.');
        redirect('lends.php');
    }

    if ($action === 'borrow') {
        $student = trim($_POST['student_id'] ?? '');
        $material = (int)($_POST['material_id'] ?? 0);
        $qty = max(1, (int)($_POST['quantity'] ?? 1));

        $q = $db->prepare('SELECT available_quantity,name FROM materials WHERE id=? AND office_id=? LIMIT 1');
        $q->bind_param('ii', $material, $officeId);
        $q->execute();
        $m = $q->get_result()->fetch_assoc();

        $q = $db->prepare('SELECT student_id FROM students WHERE student_id=?');
        $q->bind_param('s', $student);
        $q->execute();
        $studentExists = (bool)$q->get_result()->fetch_assoc();

        if (!$studentExists) {
            flash('danger', 'Student ID not found.');
        } elseif (!$m) {
            flash('danger', 'The selected material does not belong to your assigned office.');
        } elseif ((int)$m['available_quantity'] < $qty) {
            flash('danger', 'Insufficient quantity available for '.e($m['name']).'.');
        } else {
            try {
                $db->begin_transaction();

                $q = $db->prepare('SELECT available_quantity FROM materials WHERE id=? AND office_id=? FOR UPDATE');
                $q->bind_param('ii', $material, $officeId);
                $q->execute();
                $locked = $q->get_result()->fetch_assoc();

                if (!$locked || (int)$locked['available_quantity'] < $qty) {
                    throw new RuntimeException('The material quantity changed. Please try again.');
                }

                $q = $db->prepare('INSERT INTO lends(student_id,material_id,quantity,recorded_by) VALUES(?,?,?,?)');
                $q->bind_param('siii', $student, $material, $qty, $u['id']);
                $q->execute();
                $lendId = $db->insert_id;

                $q = $db->prepare('UPDATE materials SET available_quantity=available_quantity-? WHERE id=? AND office_id=?');
                $q->bind_param('iii', $qty, $material, $officeId);
                $q->execute();

                $db->commit();
                audit('LEND_MATERIAL', 'lend', (string)$lendId, 'office_id='.$officeId.' quantity='.$qty);

                $activeClearance = $db->prepare("SELECT id, status FROM clearance_requests WHERE student_id=? AND status IN ('PENDING','IN_PROGRESS','COMPLETED') ORDER BY id DESC LIMIT 1");
                $activeClearance->bind_param('s', $student);
                $activeClearance->execute();
                $crRow = $activeClearance->get_result()->fetch_assoc();
                $activeClearance->close();

                if ($crRow) {
                    flash('warning', 'Material lent successfully. Note: this student has a clearance request (#' . (int)$crRow['id'] . ', ' . $crRow['status'] . ') and cannot be approved until this material is returned.');
                } else {
                    flash('success', 'Material lent successfully.');
                }
            } catch (Throwable $e) {
                $db->rollback();
                flash('danger', 'Could not record the lending transaction.');
            }
        }
    } elseif ($action === 'return') {
        $lend = (int)($_POST['lend_id'] ?? 0);

        try {
            $db->begin_transaction();
            $q = $db->prepare("SELECT l.quantity,l.material_id FROM lends l JOIN materials m ON m.id=l.material_id WHERE l.id=? AND m.office_id=? AND l.status='BORROWED' FOR UPDATE");
            $q->bind_param('ii', $lend, $officeId);
            $q->execute();
            $r = $q->get_result()->fetch_assoc();

            if (!$r) {
                throw new RuntimeException('Borrowing record not found.');
            }

            $q = $db->prepare("UPDATE lends SET status='RETURNED', returned_at=NOW() WHERE id=? AND status='BORROWED'");
            $q->bind_param('i', $lend);
            $q->execute();

            $q = $db->prepare('UPDATE materials SET available_quantity=available_quantity+? WHERE id=? AND office_id=?');
            $q->bind_param('iii', $r['quantity'], $r['material_id'], $officeId);
            $q->execute();

            $db->commit();
            audit('RETURN_MATERIAL', 'lend', (string)$lend, 'office_id='.$officeId);
            flash('success', 'Material returned successfully.');
        } catch (Throwable $e) {
            $db->rollback();
            flash('danger', 'Could not complete the return.');
        }
    }

    redirect('lends.php');
}

$materials = [];
if ($officeId) {
    $q = $db->prepare('SELECT id,name,available_quantity FROM materials WHERE office_id=? AND available_quantity>0 ORDER BY name');
    $q->bind_param('i', $officeId);
    $q->execute();
    $materials = $q->get_result()->fetch_all(MYSQLI_ASSOC);
}

$sql = "SELECT l.*,m.name,s.first_name,s.middle_name,s.last_name,
        (SELECT cr.status FROM clearance_requests cr WHERE cr.student_id = l.student_id ORDER BY cr.id DESC LIMIT 1) AS clearance_status
        FROM lends l
        JOIN materials m ON m.id=l.material_id
        JOIN students s ON s.student_id=l.student_id
        WHERE m.office_id=?";

if ($search !== '') {
    $sql .= ' AND (l.student_id LIKE CONCAT("%",?,"%") OR s.first_name LIKE CONCAT("%",?,"%") OR s.last_name LIKE CONCAT("%",?,"%") OR m.name LIKE CONCAT("%",?,"%"))';
    $sql .= ' ORDER BY l.id DESC';
    $q = $db->prepare($sql);
    $q->bind_param('issss', $officeId, $search, $search, $search, $search);
} else {
    $sql .= ' ORDER BY l.id DESC';
    $q = $db->prepare($sql);
    $q->bind_param('i', $officeId);
}
$q->execute();
$rows = $q->get_result()->fetch_all(MYSQLI_ASSOC);

$borrowedCount = 0;
$overdueCount = 0;
$returnedCount = 0;
$unitsOut = 0;
$nowTs = time();
foreach ($rows as $r) {
    if ($r['status'] === 'BORROWED') {
        $borrowedCount++;
        $unitsOut += (int)$r['quantity'];
        $ts = strtotime((string)$r['borrowed_at']);
        if ($ts && (($nowTs - $ts) / 86400) > 14) {
            $overdueCount++;
        }
    } else {
        $returnedCount++;
    }
}

require '../includes/header.php';
?>

<div class="page-head">
    <div>
        <h1>Material Lending</h1>
        <div class="subtext">Office: <strong><?= e($officeName) ?></strong>. Track borrowing, overdue items, and returns.</div>
    </div>
    <div class="actions no-print">
        <button type="button" class="btn secondary" data-print>Print Records</button>
    </div>
</div>

<div class="grid">
    <div class="stat accent-warning"><span>Active Borrowed</span><strong><?= $borrowedCount ?></strong><small>Unreturned transactions</small></div>
    <div class="stat accent-danger"><span>Overdue (&gt;14 days)</span><strong><?= $overdueCount ?></strong><small>Needs follow-up</small></div>
    <div class="stat accent-info"><span>Units Currently Out</span><strong><?= $unitsOut ?></strong><small>Total borrowed quantity</small></div>
    <div class="stat accent-success"><span>Returned</span><strong><?= $returnedCount ?></strong><small>Completed returns</small></div>
</div>

<div class="alert info">
    <strong>Clearance Rule:</strong>
    A student with any unreturned borrowed material cannot be approved for clearance in your office or receive final Registrar approval until the material is marked <strong>Returned</strong>.
</div>

<?php if (!$officeId): ?>
    <div class="alert warning">Your officer account has no office assignment. Ask an administrator to assign your office before using Lending.</div>
<?php endif; ?>

<div class="card">
    <h2>Record Borrowing</h2>
    <form method="post">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="action" value="borrow">
        <div class="grid">
            <div class="form-group"><label>Student ID</label><input name="student_id" required <?= !$officeId ? 'disabled' : '' ?>></div>
            <div class="form-group">
                <label>Material</label>
                <select name="material_id" required <?= !$officeId || !$materials ? 'disabled' : '' ?>>
                    <option value="">Select available material</option>
                    <?php foreach ($materials as $m): ?>
                        <option value="<?= $m['id'] ?>"><?= e($m['name']) ?> (<?= (int)$m['available_quantity'] ?> available)</option>
                    <?php endforeach; ?>
                </select>
                <?php if ($officeId && !$materials): ?><small class="muted">No available materials have been registered for <?= e($officeName) ?>.</small><?php endif; ?>
            </div>
            <div class="form-group"><label>Quantity</label><input type="number" name="quantity" value="1" min="1" required <?= !$officeId ? 'disabled' : '' ?>></div>
        </div>
        <button class="btn" <?= !$officeId || !$materials ? 'disabled' : '' ?>>Record Borrowing</button>
    </form>
</div>

<div class="card">
    <form method="get" class="search-form">
        <div class="form-group"><label>Search Lending Records</label><input name="q" value="<?= e($search) ?>" placeholder="Student ID, student name or material"></div>
        <button class="btn">Search</button><a class="btn secondary" href="lends.php">Clear</a>
    </form>
</div>

<div class="card">
    <div class="section-title-row">
        <h2>Lending Records</h2>
    </div>
    <div class="table-toolbar" data-filter-table="lendsTable">
        <div class="filter-pills">
            <button type="button" class="filter-pill active" data-filter-value="all">All <span class="pill-count"><?= count($rows) ?></span></button>
            <button type="button" class="filter-pill" data-filter-value="borrowed">Borrowed <span class="pill-count"><?= $borrowedCount ?></span></button>
            <button type="button" class="filter-pill" data-filter-value="overdue">Overdue <span class="pill-count"><?= $overdueCount ?></span></button>
            <button type="button" class="filter-pill" data-filter-value="returned">Returned <span class="pill-count"><?= $returnedCount ?></span></button>
        </div>
        <input type="text" class="live-search-input" data-table-search placeholder="Instant filter by student or material...">
        <span class="table-match-count" data-match-count></span>
    </div>
    <div class="table-wrap">
        <table id="lendsTable">
            <thead>
            <tr>
                <th data-sort-key>Student</th>
                <th data-sort-key>Material</th>
                <th data-sort-key>Qty</th>
                <th data-sort-key>Borrowed</th>
                <th>Age</th>
                <th data-sort-key>Clearance</th>
                <th data-sort-key>Status</th>
                <th>Action</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($rows as $r):
                $borrowedTs = strtotime((string)$r['borrowed_at']);
                $returnedTs = !empty($r['returned_at']) ? strtotime((string)$r['returned_at']) : $nowTs;
                $daysHeld = $borrowedTs ? max(0, (int)floor(($returnedTs - $borrowedTs) / 86400)) : 0;
                $isOverdue = $r['status'] === 'BORROWED' && $daysHeld > 14;
                $tags = strtolower($r['status']) . ($isOverdue ? ' overdue' : '');
                $clrStatus = $r['clearance_status'] ?? '';
            ?>
                <tr data-row data-filter-tags="<?= e($tags) ?>">
                    <td><strong><?= e($r['student_id']) ?></strong><br><small><?= e($r['first_name'].' '.$r['last_name']) ?></small></td>
                    <td><?= e($r['name']) ?></td>
                    <td><?= (int)$r['quantity'] ?></td>
                    <td><small><?= e($r['borrowed_at']) ?></small><?php if (!empty($r['returned_at'])): ?><br><small class="muted">Ret: <?= e($r['returned_at']) ?></small><?php endif; ?></td>
                    <td>
                        <?php if ($r['status'] === 'BORROWED'): ?>
                            <span class="badge <?= $isOverdue ? 'danger' : ($daysHeld > 7 ? 'warning' : 'info') ?>">
                                <?= $isOverdue ? 'Overdue ' : '' ?><?= $daysHeld ?>d
                            </span>
                        <?php else: ?>
                            <small class="muted"><?= $daysHeld ?>d</small>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($clrStatus !== ''): ?>
                            <?= status_badge($clrStatus) ?>
                        <?php else: ?>
                            <small class="muted">None</small>
                        <?php endif; ?>
                    </td>
                    <td><?= status_badge($r['status']) ?></td>
                    <td>
                        <?php if ($r['status'] === 'BORROWED'): ?>
                            <form method="post" class="inline-form">
                                <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="return"><input type="hidden" name="lend_id" value="<?= (int)$r['id'] ?>">
                                <button class="btn success sm">Mark Returned</button>
                            </form>
                        <?php else: ?><span class="small">Returned</span><?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$rows): ?><tr><td colspan="8" class="empty">No lending records found for your office.</td></tr><?php endif; ?>
            <tr data-dynamic-empty style="display:none"><td colspan="8" class="empty">No matching lending records found.</td></tr>
            </tbody>
        </table>
    </div>
</div>

<?php require '../includes/footer.php'; ?>
