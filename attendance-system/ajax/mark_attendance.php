<?php
/** AJAX endpoint: verify QR + save attendance (idempotent). */
header('Content-Type: application/json');
require_once __DIR__.'/../includes/functions.php';

if (!is_logged_in() || current_role() !== 'teacher') { echo json_encode(['success'=>false,'error'=>'Unauthorized']); exit; }

// Verify CSRF from custom header
$hdr = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
if (!hash_equals($_SESSION['csrf_token'] ?? '', $hdr)) { echo json_encode(['success'=>false,'error'=>'Invalid CSRF']); exit; }

$qr        = trim($_POST['qr'] ?? '');
$subjectId = (int)($_POST['subject_id'] ?? 0);
$teacherId = $_SESSION['user']['id'];

if ($qr === '')       { echo json_encode(['success'=>false,'error'=>'Empty QR']); exit; }
if ($subjectId <= 0)  { echo json_encode(['success'=>false,'error'=>'Subject not selected']); exit; }

// Accept either signed token OR raw student_id (fallback)
$verified = qr_verify_token($qr);
$student_uid = $verified ? $verified['student_id'] : $qr;

try {
    $stmt = $pdo->prepare('SELECT id, name, student_id, department_id FROM students WHERE student_id = ? LIMIT 1');
    $stmt->execute([$student_uid]);
    $student = $stmt->fetch();
    if (!$student) { echo json_encode(['success'=>false,'error'=>'Student not found']); exit; }

    // Prevent duplicate for the same day + subject
    $chk = $pdo->prepare('SELECT id FROM attendance WHERE student_id=? AND subject_id=? AND date=CURDATE()');
    $chk->execute([$student['id'], $subjectId]);
    if ($chk->fetch()) { echo json_encode(['success'=>true,'duplicate'=>true,'student'=>$student]); exit; }

    $ins = $pdo->prepare('INSERT INTO attendance (student_id, teacher_id, subject_id, date, time, status) VALUES (?,?,?,CURDATE(),CURTIME(),"Present")');
    $ins->execute([$student['id'], $teacherId, $subjectId]);

    echo json_encode(['success'=>true,'student'=>$student,'signed'=>(bool)$verified]);
} catch (Exception $e) {
    echo json_encode(['success'=>false,'error'=>'DB error: '.$e->getMessage()]);
}
