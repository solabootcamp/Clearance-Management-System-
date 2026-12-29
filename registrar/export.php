<?php

require_once '../includes/functions.php';

require_roles(['REGISTRAR']);

$academic = trim($_GET['academic_year'] ?? '');
$semester = trim($_GET['semester'] ?? '');
$department = trim($_GET['department'] ?? '');

$where = [];
$types = '';
$params = [];

if ($academic) {
    $where[] = 's.academic_year=?';
    $types .= 's';
    $params[] = $academic;
}

if ($semester) {
    $where[] = 's.semester=?';
    $types .= 's';
    $params[] = $semester;
}

if ($department) {
    $where[] = 's.department=?';
    $types .= 's';
    $params[] = $department;
}

$sql =
    'SELECT cr.id,
            cr.student_id,
            CONCAT(s.first_name," ",s.middle_name," ",s.last_name) student_name,
            s.department,
            s.year_of_study,
            s.academic_year,
            s.semester,
            cr.reason,
            cr.status,
            cr.requested_at,
            cr.final_approved_at
     FROM clearance_requests cr
     JOIN students s ON s.student_id=cr.student_id' .
    ($where
        ? ' WHERE ' . implode(' AND ', $where)
        : '') .
    ' ORDER BY cr.id DESC';

$q = $db->prepare($sql);

if ($types) {
    $refs = [$types];

    foreach ($params as $k => &$v) {
        $refs[] = &$v;
    }

    call_user_func_array(
        [$q, 'bind_param'],
        $refs
    );
}

$q->execute();

$rs = $q->get_result();

$rows = [];

while ($r = $rs->fetch_assoc()) {
    $rows[] = [
        $r['id'],
        $r['student_id'],
        $r['student_name'],
        $r['department'],
        $r['year_of_study'],
        $r['academic_year'],
        $r['semester'],
        $r['reason'],
        $r['status'],
        $r['requested_at'],
        $r['final_approved_at']
    ];
}

audit(
    'EXPORT_CLEARANCE_REPORT',
    'report',
    null,
    'CSV export'
);

csv_download(
    'wcu_clearance_report_' . date('Ymd_His') . '.csv',
    [
        'Request ID',
        'Student ID',
        'Student Name',
        'Department',
        'Year of Study',
        'Academic Year',
        'Semester',
        'Reason',
        'Status',
        'Requested At',
        'Final Approved At'
    ],
    $rows
);

