<?php
require_once '../includes/functions.php';
require_roles(['OFFICER']);

$title = 'Dormitory Student Management';
$base = '../';
$of = officer_for_user((int)current_user()['id']);
$officeName = (string)($of['office_name'] ?? '');

if (strcasecmp(trim($officeName), 'Dormitory') !== 0) {
    http_response_code(403);
    exit('This page is available only to the Dormitory office officer.');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $studentId = trim($_POST['student_id'] ?? '');
    $blockNumber = trim($_POST['block_number'] ?? '');
    $roomNumber = trim($_POST['room_number'] ?? '');

    if ($studentId === '' || $blockNumber === '' || $roomNumber === '') {
        $error = 'Student ID, Block Number and Room Number are required.';
    } else {
        $check = $db->prepare('SELECT student_id FROM students WHERE student_id=?');
        $check->bind_param('s', $studentId);
        $check->execute();
        if (!$check->get_result()->fetch_assoc()) {
            $error = 'Student ID was not found.';
        } else {
            $save = $db->prepare('UPDATE students SET block_number=?, room_number=? WHERE student_id=?');
            $save->bind_param('sss', $blockNumber, $roomNumber, $studentId);
            $save->execute();
            audit('ASSIGN_DORMITORY_ROOM', 'student', $studentId, 'block='.$blockNumber.'; room='.$roomNumber);
            flash('success', 'Dormitory assignment saved successfully.');
            redirect('dormitory.php');
        }
    }
}

$search = trim($_GET['q'] ?? '');
if ($search !== '') {
    $stmt = $db->prepare("SELECT student_id,first_name,middle_name,last_name,department,block_number,room_number FROM students WHERE student_id LIKE CONCAT('%',?,'%') OR first_name LIKE CONCAT('%',?,'%') OR last_name LIKE CONCAT('%',?,'%') OR block_number LIKE CONCAT('%',?,'%') OR room_number LIKE CONCAT('%',?,'%') ORDER BY block_number,room_number,first_name");
    $stmt->bind_param('sssss', $search,$search,$search,$search,$search);
} else {
    $stmt = $db->prepare('SELECT student_id,first_name,middle_name,last_name,department,block_number,room_number FROM students ORDER BY block_number,room_number,first_name');
}
$stmt->execute();
$students = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

require '../includes/header.php';
?>
<div class="page-head"><div><h1>Dormitory Student Management</h1><div class="subtext">Manage student accommodation using Block Number and Room Number.</div></div></div>
<?php if ($error): ?><div class="alert danger"><?= e($error) ?></div><?php endif; ?>
<div class="card"><h2>Assign / Update Accommodation</h2><form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><div class="grid"><div class="form-group"><label>Student ID</label><input name="student_id" required></div><div class="form-group"><label>Block Number</label><input name="block_number" required placeholder="e.g. Block A"></div><div class="form-group"><label>Room Number</label><input name="room_number" required placeholder="e.g. 204"></div></div><button class="btn">Save Dormitory Assignment</button></form></div>
<div class="card"><form method="get" class="search-form"><div class="form-group"><label>Search Students</label><input name="q" value="<?= e($search) ?>" placeholder="Student ID, name, block or room"></div><button class="btn">Search</button><a class="btn secondary" href="dormitory.php">Clear</a></form></div>
<div class="card"><h2>Student Accommodation Records</h2><div class="table-wrap"><table><tr><th>Student ID</th><th>Student</th><th>Department</th><th>Block</th><th>Room</th></tr><?php foreach ($students as $student): ?><tr><td><?= e($student['student_id']) ?></td><td><?= e($student['first_name'].' '.$student['middle_name'].' '.$student['last_name']) ?></td><td><?= e($student['department']) ?></td><td><?= e($student['block_number'] ?? '-') ?></td><td><?= e($student['room_number'] ?? '-') ?></td></tr><?php endforeach; ?><?php if (!$students): ?><tr><td colspan="5" class="empty">No students found.</td></tr><?php endif; ?></table></div></div>
<?php require '../includes/footer.php'; ?>
