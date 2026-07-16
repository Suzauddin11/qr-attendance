<?php
/**
 * Database Configuration (PDO)
 * QR Attendance System
 */

require_once __DIR__ . '/config.php';

$DB_HOST = 'localhost';
$DB_NAME = 'attendance_system';
$DB_USER = 'root';
$DB_PASS = ''; // default XAMPP has empty password
$DB_CHARSET = 'utf8mb4';

try {
    $dsn = "mysql:host={$DB_HOST};dbname={$DB_NAME};charset={$DB_CHARSET}";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    $pdo = new PDO($dsn, $DB_USER, $DB_PASS, $options);
} catch (PDOException $e) {
    die('<div style="font-family:sans-serif;padding:40px;color:#b91c1c"><h2>Database Connection Failed</h2><p>' . htmlspecialchars($e->getMessage()) . '</p><p>Check <code>config/database.php</code> and ensure MySQL is running & the <code>attendance_system</code> database is imported.</p></div>');
}
