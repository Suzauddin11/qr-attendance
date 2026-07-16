<?php
/**
 * Auth guard - include at the top of any protected page.
 * Usage:
 *   $ROLE_REQUIRED = 'admin';   // or 'teacher' or 'student'
 *   require_once __DIR__ . '/../includes/auth.php';
 */
require_once __DIR__ . '/functions.php';

if (!isset($ROLE_REQUIRED)) $ROLE_REQUIRED = null;
require_login($ROLE_REQUIRED);

// Session idle timeout (in addition to session_regenerate_id in config)
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > SESSION_TIMEOUT)) {
    session_unset(); session_destroy();
    header('Location: ' . (strpos($_SERVER['PHP_SELF'], '/admin/') !== false ||
                          strpos($_SERVER['PHP_SELF'], '/teacher/') !== false ||
                          strpos($_SERVER['PHP_SELF'], '/student/') !== false
                          ? '../login.php?timeout=1' : 'login.php?timeout=1'));
    exit;
}
$_SESSION['last_activity'] = time();
