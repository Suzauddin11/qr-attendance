<?php
/**
 * Application Configuration
 * QR Attendance System
 */

// Site Info
define('SITE_NAME', 'QR Attendance System');
define('SITE_URL', 'http://localhost/attendance-system');

// Secret key used to sign QR tokens (HMAC). CHANGE THIS in production!
define('QR_SECRET_KEY', 'change_this_super_secret_key_for_qr_signing_2024');

// Session timeout in seconds (30 minutes)
define('SESSION_TIMEOUT', 1800);

// Timezone
date_default_timezone_set('Asia/Kolkata');

// Error reporting (turn off in production)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Session security
if (!isset($_SESSION['created'])) {
    $_SESSION['created'] = time();
} elseif (time() - $_SESSION['created'] > 1800) {
    // Rotate session id every 30 minutes for security
    session_regenerate_id(true);
    $_SESSION['created'] = time();
}
