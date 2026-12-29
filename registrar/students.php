<?php
require_once '../includes/functions.php';
require_roles(['REGISTRAR']);

$title = 'Student Management';
$base = '../';
$error = '';
$search = trim($_GET['q'] ?? '');
$departmentFilter = trim($_GET['department'] ?? '');
$academicFilter = trim($_GET['academic_year'] ?? '');
$semesterFilter = trim($_GET['semester'] ?? '');
$yearFilter = trim($_GET['year_of_study'] ?? '');
$statusFilter = trim($_GET['status'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';

    if ($action === 'create') {
        $sid = trim($_POST['student_id'] ?? '');
        $fn = trim($_POST['first_name'] ?? '');
        $mn = trim($_POST['middle_name'] ?? '');
        $ln = trim($_POST['last_name'] ?? '');
        $sex = $_POST['sex'] ?? '';
        $age = (int)($_POST['age'] ?? 0);
        $dept = trim($_POST['department'] ?? '');
        $faculty = trim($_POST['faculty'] ?? '');
        $year = trim($_POST['year_of_study'] ?? '');
        $academic = trim($_POST['academic_year'] ?? '');
        $semester = trim($_POST['semester'] ?? '');
        $gpa = ($_POST['gpa'] ?? '') !== '' ? (float)$_POST['gpa'] : null;
        $phone = trim($_POST['phone'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if (!$sid || !$fn || !$mn || !$ln || !in_array($sex, ['Male','Female','Other'], true) || !$dept || !$faculty || !$year || !$academic || !in_array($semester, ['I','II'], true) || !$username || strlen($password) < 8) {
            $error = 'Complete all required fields; password must be at least 8 characters.';
        } elseif ($age < 0 || $age > 100 || ($gpa !== null && ($gpa < 0 || $gpa > 4))) {
            $error = 'Enter a valid age and GPA.';
        } else {
            $transactionStarted = false;

            try {
                $db->begin_transaction();
                $transactionStarted = true;

                $hash = password_hash($password, PASSWORD_DEFAULT);
                $name = trim($fn . ' ' . $mn . ' ' . $ln);
                $emailValue = $email !== '' ? $email : null;
                $phoneValue = $phone !== '' ? $phone : null;
                $ageValue = $age > 0 ? $age : null;

                $studentRole = 'STUDENT';

                // Reuse an older, unlinked STUDENT login if one already exists.
                // This repairs accounts created before Registrar student linking was enforced.
                $userLookup = $db->prepare(
                    'SELECT id, role
                     FROM users
                     WHERE username = ?
                     LIMIT 1'
                );

                if (!$userLookup) {
                    throw new RuntimeException('Could not check the username: ' . $db->error);
                }

                $userLookup->bind_param('s', $username);

                if (!$userLookup->execute()) {
                    throw new RuntimeException('Username lookup failed: ' . $userLookup->error);
                }

                $existingUser = $userLookup->get_result()->fetch_assoc();

                if ($existingUser) {
                    if ($existingUser['role'] !== 'STUDENT') {
                        throw new RuntimeException('The username is already assigned to a non-student account.');
                    }

                    $existingLink = $db->prepare(
                        'SELECT student_id
                         FROM students
                         WHERE user_id = ?
                         LIMIT 1'
                    );

                    if (!$existingLink) {
                        throw new RuntimeException('Could not check the existing student link: ' . $db->error);
                    }

                    $existingUid = (int) $existingUser['id'];
                    $existingLink->bind_param('i', $existingUid);

                    if (!$existingLink->execute()) {
                        throw new RuntimeException('Existing student link check failed: ' . $existingLink->error);
                    }

                    if ($existingLink->get_result()->fetch_assoc()) {
                        throw new RuntimeException('This student login is already linked to a student record.');
                    }

                    $userUpdate = $db->prepare(
                        'UPDATE users
                         SET password_hash = ?, full_name = ?, email = ?, active = 1
                         WHERE id = ? AND role = ?'
                    );

                    if (!$userUpdate) {
                        throw new RuntimeException('Could not prepare the existing student account update: ' . $db->error);
                    }

                    $userUpdate->bind_param('sssis', $hash, $name, $emailValue, $existingUid, $studentRole);

                    if (!$userUpdate->execute()) {
                        throw new RuntimeException('Existing student account update failed: ' . $userUpdate->error);
                    }

                    $uid = $existingUid;
                } else {
                    $userInsert = $db->prepare(
                        'INSERT INTO users
                        (username, password_hash, role, full_name, email)
                        VALUES (?, ?, ?, ?, ?)'
                    );

                    if (!$userInsert) {
                        throw new RuntimeException('Could not prepare user account insert: ' . $db->error);
                    }

                    $userInsert->bind_param(
                        'sssss',
                        $username,
                        $hash,
                        $studentRole,
                        $name,
                        $emailValue
                    );

                    if (!$userInsert->execute()) {
                        throw new RuntimeException('User account insert failed: ' . $userInsert->error);
                    }

                    $uid = (int) $userInsert->insert_id;
                }

                if ($uid <= 0) {
                    throw new RuntimeException('The student login account ID could not be obtained.');
                }

                $studentInsert = $db->prepare(
                    'INSERT INTO students
                    (student_id, user_id, first_name, middle_name, last_name,
                     sex, age, department, faculty, year_of_study,
                     academic_year, semester, gpa, phone)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
                );

                if (!$studentInsert) {
                    throw new RuntimeException('Could not prepare student record insert: ' . $db->error);
                }

                $studentInsert->bind_param(
                    'sissssisssssds',
                    $sid,
                    $uid,
                    $fn,
                    $mn,
                    $ln,
                    $sex,
                    $ageValue,
                    $dept,
                    $faculty,
                    $year,
                    $academic,
                    $semester,
                    $gpa,
                    $phoneValue
                );

                if (!$studentInsert->execute()) {
                    throw new RuntimeException('Student record insert failed: ' . $studentInsert->error);
                }

                $verify = $db->prepare(
                    'SELECT s.student_id
                     FROM students s
                     INNER JOIN users u ON u.id = s.user_id
                     WHERE s.student_id = ? AND s.user_id = ? AND u.role = ?
                     LIMIT 1'
                );

                if (!$verify) {
                    throw new RuntimeException('Could not verify the newly registered student: ' . $db->error);
                }

                $verify->bind_param('sis', $sid, $uid, $studentRole);

                if (!$verify->execute() || !$verify->get_result()->fetch_assoc()) {
                    throw new RuntimeException('Student registration verification failed.');
                }

                $db->commit();
                $transactionStarted = false;

                audit(
                    'CREATE_STUDENT',
                    'student',
                    $sid,
                    'Registrar created student account and academic record'
                );

                flash('success', 'Student registered successfully. The student is now listed and can log in.');
                redirect('students.php');

            } catch (Throwable $e) {
                if ($transactionStarted) {
                    $db->rollback();
                }

                error_log('Registrar student registration failed: ' . $e->getMessage());

                $error = 'Student registration failed. No partial account was saved. Check that the Student ID and username are unique, then try again. If it continues, check the PHP error log.';
            }
        }
    } elseif ($action === 'toggle') {
        $sid = trim($_POST['student_id'] ?? '');
        $q = $db->prepare('SELECT user_id FROM students WHERE student_id=?');
        $q->bind_param('s', $sid);
        $q->execute();
        $student = $q->get_result()->fetch_assoc();
        if ($student) {
            $q = $db->prepare('UPDATE users SET active=IF(active=1,0,1) WHERE id=?');
            $q->bind_param('i', $student['user_id']);
            $q->execute();
            audit('TOGGLE_STUDENT', 'student', $sid);
            flash('success', 'Student account status updated.');
        }
        redirect('students.php');
    } elseif ($action === 'delete') {
        $sid = trim($_POST['student_id'] ?? '');
        $q = $db->prepare('SELECT user_id FROM students WHERE student_id=?');
        $q->bind_param('s', $sid);
        $q->execute();
        $student = $q->get_result()->fetch_assoc();

        if (!$student) {
            $error = 'Student not found.';
        } else {
            $q = $db->prepare('SELECT COUNT(*) c FROM clearance_requests WHERE student_id=?');
            $q->bind_param('s', $sid);
            $q->execute();
            $history = (int)$q->get_result()->fetch_assoc()['c'];

            $q = $db->prepare("SELECT COUNT(*) c FROM lends WHERE student_id=? AND status='BORROWED'");
            $q->bind_param('s', $sid);
            $q->execute();
            $borrowed = (int)$q->get_result()->fetch_assoc()['c'];

            if ($history > 0 || $borrowed > 0) {
                $error = 'This student has clearance or lending history and cannot be permanently deleted. Deactivate the account instead.';
            } else {
                $q = $db->prepare('DELETE FROM users WHERE id=?');
                $q->bind_param('i', $student['user_id']);
                $q->execute();
                audit('DELETE_STUDENT', 'student', $sid);
                flash('success', 'Student account deleted.');
                redirect('students.php');
            }
        }
    }
}

$departments = $db->query('SELECT DISTINCT department FROM students ORDER BY department')->fetch_all(MYSQLI_ASSOC);

$sql = 'SELECT s.*,u.username,u.email,u.active, u.id AS linked_user_id FROM students s LEFT JOIN users u ON u.id=s.user_id';
$where = [];
$types = '';
$params = [];

if ($search !== '') {
    $where[] = '(s.student_id LIKE CONCAT("%",?,"%") OR s.first_name LIKE CONCAT("%",?,"%") OR s.middle_name LIKE CONCAT("%",?,"%") OR s.last_name LIKE CONCAT("%",?,"%") OR u.username LIKE CONCAT("%",?,"%"))';
    $types .= 'sssss';
    array_push($params, $search, $search, $search, $search, $search);
}
if ($departmentFilter !== '') { $where[] = 's.department=?'; $types .= 's'; $params[] = $departmentFilter; }
if ($academicFilter !== '') { $where[] = 's.academic_year=?'; $types .= 's'; $params[] = $academicFilter; }
if ($semesterFilter !== '') { $where[] = 's.semester=?'; $types .= 's'; $params[] = $semesterFilter; }
if ($yearFilter !== '') { $where[] = 's.year_of_study=?'; $types .= 's'; $params[] = $yearFilter; }
if ($statusFilter === 'active' || $statusFilter === 'inactive') { $where[] = 'u.active=?'; $types .= 'i'; $params[] = $statusFilter === 'active' ? 1 : 0; }

if ($where) $sql .= ' WHERE '.implode(' AND ', $where);
$sql .= ' ORDER BY s.student_id DESC';

$q = $db->prepare($sql);
if ($types) {
    $refs = [$types];
    foreach ($params as $k => $v) $refs[] = &$params[$k];
    call_user_func_array([$q,'bind_param'],$refs);
}
$q->execute();
$rows = $q->get_result()->fetch_all(MYSQLI_ASSOC);

require '../includes/header.php';
?>

<div class="page-head">
    <div>
        <h1>Student Management</h1>
        <div class="subtext">Registrar-only student registration, academic records, search and clearance history management.</div>
    </div>
</div>

<?php if ($error): ?><div class="alert danger"><?= e($error) ?></div><?php endif; ?>

<div class="card">
    <h2>Register Student</h2>
    <form method="post">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="action" value="create">
        <div class="grid">
            <?php foreach ([['student_id','Student ID','text',true],['username','Username','text',true],['password','Password','password',true],['email','Email','email',false],['first_name','First Name','text',true],['middle_name','Middle Name','text',true],['last_name','Last Name','text',true],['phone','Phone','text',false]] as [$n,$label,$type,$required]): ?>
                <div class="form-group"><label><?= $label ?></label><input type="<?= $type ?>" name="<?= $n ?>" value="<?= e($_POST[$n] ?? '') ?>" <?= $required ? 'required' : '' ?> <?= $n === 'password' ? 'minlength="8"' : '' ?>></div>
            <?php endforeach; ?>
            <div class="form-group"><label>Sex</label><select name="sex" required><option value="">Select</option><?php foreach(['Male','Female'] as $v): ?><option value="<?= $v ?>" <?= ($_POST['sex'] ?? '') === $v ? 'selected' : '' ?>><?= $v ?></option><?php endforeach; ?></select></div>
            <div class="form-group"><label>Age</label><input type="number" name="age" min="1" max="100" value="<?= e($_POST['age'] ?? '') ?>"></div>
            <div class="form-group"><label>Department</label><input name="department" required value="<?= e($_POST['department'] ?? '') ?>"></div>
            <div class="form-group"><label>Faculty / College</label><input name="faculty" required value="<?= e($_POST['faculty'] ?? '') ?>"></div>
            <div class="form-group"><label>Year of Study</label><select name="year_of_study" required><option value="">Select</option><?php foreach(['1st Year','2nd Year','3rd Year','4th Year','5th Year','6th Year'] as $v): ?><option <?= ($_POST['year_of_study'] ?? '') === $v ? 'selected' : '' ?>><?= $v ?></option><?php endforeach; ?></select></div>
            <div class="form-group"><label>Academic Year</label><select name="academic_year" required><option value="">Select</option><?php foreach(['2026/27','2025/26','2024/25','2023/24'] as $v): ?><option <?= ($_POST['academic_year'] ?? '') === $v ? 'selected' : '' ?>><?= $v ?></option><?php endforeach; ?></select></div>
            <div class="form-group"><label>Semester</label><select name="semester" required><option value="">Select</option><?php foreach(['I','II'] as $v): ?><option <?= ($_POST['semester'] ?? '') === $v ? 'selected' : '' ?>><?= $v ?></option><?php endforeach; ?></select></div>
            <div class="form-group"><label>GPA</label><input type="number" step="0.01" min="0" max="4" name="gpa" value="<?= e($_POST['gpa'] ?? '') ?>"></div>
        </div>
        <button class="btn">Register Student</button>
    </form>
</div>

<div class="card">
    <h2>Search & Filter Students</h2>
    <form method="get" class="search-form">
        <div class="form-group"><label>Search</label><input name="q" value="<?= e($search) ?>" placeholder="Student ID, name or username"></div>
        <div class="form-group"><label>Department</label><select name="department"><option value="">All</option><?php foreach($departments as $d): ?><option value="<?= e($d['department']) ?>" <?= $departmentFilter === $d['department'] ? 'selected' : '' ?>><?= e($d['department']) ?></option><?php endforeach; ?></select></div>
        <div class="form-group"><label>Academic Year</label><select name="academic_year"><option value="">All</option><?php foreach(['2026/27','2025/26','2024/25','2023/24'] as $v): ?><option value="<?= $v ?>" <?= $academicFilter === $v ? 'selected' : '' ?>><?= $v ?></option><?php endforeach; ?></select></div>
        <div class="form-group"><label>Semester</label><select name="semester"><option value="">All</option><option <?= $semesterFilter === 'I' ? 'selected' : '' ?>>I</option><option <?= $semesterFilter === 'II' ? 'selected' : '' ?>>II</option></select></div>
        <div class="form-group"><label>Year</label><select name="year_of_study"><option value="">All</option><?php foreach(['1st Year','2nd Year','3rd Year','4th Year','5th Year','6th Year'] as $v): ?><option <?= $yearFilter === $v ? 'selected' : '' ?>><?= $v ?></option><?php endforeach; ?></select></div>
        <div class="form-group"><label>Status</label><select name="status"><option value="">All</option><option value="active" <?= $statusFilter === 'active' ? 'selected' : '' ?>>Active</option><option value="inactive" <?= $statusFilter === 'inactive' ? 'selected' : '' ?>>Inactive</option></select></div>
        <button class="btn">Search</button><a class="btn secondary" href="students.php">Clear</a>
    </form>
</div>

<div class="card">
    <h2>Registered Students <span class="count-badge"><?= count($rows) ?></span></h2>
    <div class="table-wrap">
        <table>
            <tr><th>ID</th><th>Name</th><th>Department</th><th>Year</th><th>Academic Year</th><th>Semester</th><th>Email</th><th>Status</th><th>Actions</th></tr>
            <?php foreach($rows as $r): ?>
                <tr>
                    <td><?= e($r['student_id']) ?></td>
                    <td><?= e($r['first_name'].' '.$r['middle_name'].' '.$r['last_name']) ?></td>
                    <td><?= e($r['department']) ?></td>
                    <td><?= e($r['year_of_study']) ?></td>
                    <td><?= e($r['academic_year']) ?></td>
                    <td><?= e($r['semester']) ?></td>
                    <td><?= e($r['email'] ?? '') ?></td>
                    <td><?php if (empty($r['linked_user_id'])): ?><span class="badge danger">Login link missing</span><?php elseif ((int)$r['active'] === 1): ?><span class="badge success">Active</span><?php else: ?><span class="badge secondary">Inactive</span><?php endif; ?></td>
                    <td>
                        <div class="actions">
                            <a class="btn light" href="edit_student.php?id=<?= urlencode($r['student_id']) ?>">Modify</a>
                            <form method="post" class="inline-form">
                                <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="toggle"><input type="hidden" name="student_id" value="<?= e($r['student_id']) ?>">
                                <button class="btn secondary"><?= $r['active'] ? 'Deactivate' : 'Activate' ?></button>
                            </form>
                            <form method="post" class="inline-form" onsubmit="return confirm('Delete this student permanently? This is allowed only when no clearance or lending history exists.')">
                                <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="student_id" value="<?= e($r['student_id']) ?>">
                                <button class="btn danger">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$rows): ?><tr><td colspan="9" class="empty">No students match your search.</td></tr><?php endif; ?>
        </table>
    </div>
</div>

<script>
if ( window.history.replaceState ) {
  window.history.replaceState( null, null, window.location.href );
}
</script>
<?php require '../includes/footer.php'; ?>
