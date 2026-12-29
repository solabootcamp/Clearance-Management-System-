<?php
require_once '../includes/functions.php';
require_roles(['STUDENT']);
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

verify_csrf();

$id = (int)($_POST['id'] ?? 0);
$st = student_for_user((int)current_user()['id']);

if (!$st) {
    echo json_encode(['success' => false, 'message' => 'Student account not found']);
    exit;
}

// Certificate issuance does not require an internet connection.
$q = $db->prepare('SELECT id,status,certificate_status,final_decision,final_approved_by,final_approved_at FROM clearance_requests WHERE id=? AND student_id=? LIMIT 1');

if (!$q) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $db->error]);
    exit;
}

$q->bind_param('is', $id, $st['student_id']);
$q->execute();
$cr = $q->get_result()->fetch_assoc();

if (!$cr) {
    echo json_encode(['success' => false, 'message' => 'Clearance request not found']);
    exit;
}

if (
    $cr['status'] !== 'COMPLETED'
    || !in_array(($cr['final_decision'] ?? 'PENDING'), ['APPROVED', 'FREE'], true)
    || empty($cr['final_approved_by'])
    || empty($cr['final_approved_at'])
) {
    echo json_encode([
        'success' => false,
        'message' => 'The Registrar has not approved or freed this clearance yet.'
    ]);
    exit;
}

if (($cr['certificate_status'] ?? '') === 'REVOKED') {
    echo json_encode(['success' => false, 'message' => 'Certificate is revoked']);
    exit;
}

if (($cr['final_decision'] ?? 'PENDING') === 'APPROVED') {
    $borrowed = student_borrowed_materials($st['student_id']);
    if (!empty($borrowed)) {
        echo json_encode([
            'success' => false,
            'message' => 'Certificate cannot be issued while borrowed material(s) remain unreturned: '
                . format_borrowed_materials($borrowed, true)
                . '.'
        ]);
        exit;
    }
}

$q = $db->prepare("UPDATE clearance_requests SET certificate_status='CURRENT', certificate_issued_at=COALESCE(certificate_issued_at,NOW()) WHERE id=?");

if (!$q) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $db->error]);
    exit;
}

$q->bind_param('i', $id);
$q->execute();

audit('GENERATE_CERTIFICATE', 'clearance_request', (string)$id, 'Official certificate generated without an internet requirement');

echo json_encode(['success' => true]);
