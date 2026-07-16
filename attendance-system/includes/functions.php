<?php
/**
 * Common helper functions
 */
require_once __DIR__ . '/../config/database.php';

/* --------------------------------------------------------------------------
 *  SECURITY / SANITIZATION
 * -------------------------------------------------------------------------- */
function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

function sanitize($v) { return trim((string)$v); }

function redirect($url) { header('Location: ' . $url); exit; }

/* CSRF */
function csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}
function csrf_field() {
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}
function csrf_verify() {
    $t = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!hash_equals($_SESSION['csrf_token'] ?? '', $t)) {
        http_response_code(419);
        die('Invalid CSRF token.');
    }
}

/* --------------------------------------------------------------------------
 *  FLASH MESSAGES
 * -------------------------------------------------------------------------- */
function flash($type, $msg) { $_SESSION['flash'] = ['type' => $type, 'msg' => $msg]; }
function get_flash() {
    if (isset($_SESSION['flash'])) { $f = $_SESSION['flash']; unset($_SESSION['flash']); return $f; }
    return null;
}

/* --------------------------------------------------------------------------
 *  AUTH HELPERS
 * -------------------------------------------------------------------------- */
function current_user() { return $_SESSION['user'] ?? null; }
function current_role() { return $_SESSION['user']['role'] ?? null; }
function is_logged_in() { return isset($_SESSION['user']); }
function require_login($role = null) {
    if (!is_logged_in()) { flash('warning', 'Please login to continue.'); redirect('../login.php'); }
    if ($role && current_role() !== $role) { flash('danger', 'Access denied.'); redirect('../login.php'); }
}

/* --------------------------------------------------------------------------
 *  QR CODE SIGNED TOKEN
 *  Format:  ATTND|{student_id}|{issued_ts}|{signature}
 * -------------------------------------------------------------------------- */
function qr_generate_token($student_id) {
    $ts   = time();
    $data = $student_id . '|' . $ts;
    $sig  = substr(hash_hmac('sha256', $data, QR_SECRET_KEY), 0, 24);
    return 'ATTND|' . $student_id . '|' . $ts . '|' . $sig;
}

function qr_verify_token($token) {
    if (!is_string($token)) return false;
    $parts = explode('|', trim($token));
    if (count($parts) !== 4 || $parts[0] !== 'ATTND') return false;
    [$prefix, $sid, $ts, $sig] = $parts;
    $expected = substr(hash_hmac('sha256', $sid . '|' . $ts, QR_SECRET_KEY), 0, 24);
    if (!hash_equals($expected, $sig)) return false;
    return ['student_id' => $sid, 'ts' => (int)$ts];
}

/* --------------------------------------------------------------------------
 *  ATTENDANCE HELPERS
 * -------------------------------------------------------------------------- */
function student_attendance_percentage($pdo, $student_pk_id) {
    $q = $pdo->prepare('SELECT COUNT(*) FROM attendance WHERE student_id = ? AND status = "Present"');
    $q->execute([$student_pk_id]);
    $present = (int)$q->fetchColumn();

    $q = $pdo->prepare('SELECT COUNT(DISTINCT date, subject_id) FROM attendance WHERE student_id = ?');
    $q->execute([$student_pk_id]);
    $total = (int)$q->fetchColumn();
    if ($total === 0) return 0.0;
    return round(($present / $total) * 100, 2);
}

function total_attendance_percentage($pdo) {
    $total_students = (int)$pdo->query('SELECT COUNT(*) FROM students')->fetchColumn();
    if (!$total_students) return 0;
    $today = date('Y-m-d');
    $present_today = (int)$pdo->query("SELECT COUNT(DISTINCT student_id) FROM attendance WHERE date='{$today}'")->fetchColumn();
    return round(($present_today / $total_students) * 100, 2);
}

/* --------------------------------------------------------------------------
 *  UI HELPERS
 * -------------------------------------------------------------------------- */
function role_home() {
    switch (current_role()) {
        case 'admin':   return '../admin/dashboard.php';
        case 'teacher': return '../teacher/dashboard.php';
        case 'student': return '../student/dashboard.php';
    }
    return '../login.php';
}

function base_url_prefix() {
    // relative prefix to project root from admin/teacher/student subdir
    return '../';
}

function active($file) {
    return basename($_SERVER['PHP_SELF']) === $file ? 'active' : '';
}
