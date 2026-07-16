<?php
/**
 * ONE-TIME INSTALLER
 *  - Re-hashes default seed passwords using this server's PHP
 *  - Generates signed QR tokens for seed students
 *  - Marks itself as installed (creates .installed flag)
 *
 * Run once by visiting  http://localhost/attendance-system/install.php
 * After success, delete this file (or leave the .installed lock).
 */
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$lock = __DIR__ . '/.installed';
$done = false; $errors = [];

if (file_exists($lock) && !isset($_GET['force'])) {
    $done = true;
} else {
    try {
        // Re-hash admin
        $pdo->prepare('UPDATE admins SET password = ? WHERE username = ?')
            ->execute([password_hash('admin123', PASSWORD_BCRYPT), 'admin']);

        // Re-hash teachers
        $pdo->prepare('UPDATE teachers SET password = ?')
            ->execute([password_hash('teacher123', PASSWORD_BCRYPT)]);

        // Re-hash students & generate signed QR tokens
        $students = $pdo->query('SELECT id, student_id FROM students')->fetchAll();
        $sp = $pdo->prepare('UPDATE students SET password = ?, qr_code = ? WHERE id = ?');
        foreach ($students as $s) {
            $sp->execute([
                password_hash('student123', PASSWORD_BCRYPT),
                qr_generate_token($s['student_id']),
                $s['id'],
            ]);
        }

        file_put_contents($lock, date('c'));
        $done = true;
    } catch (Exception $e) {
        $errors[] = $e->getMessage();
    }
}
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Install · <?= e(SITE_NAME) ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>body{background:#0f172a;color:#e2e8f0;font-family:system-ui;min-height:100vh;display:flex;align-items:center;justify-content:center}.card{background:#1e293b;color:#e2e8f0;border:1px solid #334155;max-width:640px;border-radius:16px}</style>
</head><body>
<div class="card p-4">
  <h2 class="mb-3">🚀 QR Attendance – Installer</h2>
  <?php if ($errors): ?>
    <div class="alert alert-danger"><?= e(implode(' | ', $errors)) ?></div>
  <?php elseif ($done): ?>
    <div class="alert alert-success">✅ Install complete. Default passwords have been re-hashed and QR tokens generated.</div>
    <p><strong>Default credentials:</strong></p>
    <ul>
      <li>Admin — <code>admin</code> / <code>admin123</code></li>
      <li>Teacher — <code>T1001</code> or <code>T1002</code> / <code>teacher123</code></li>
      <li>Student — <code>S2001..S2004</code> / <code>student123</code></li>
    </ul>
    <p class="text-warning mb-4">For security, delete <code>install.php</code> once you are done.</p>
    <a class="btn btn-primary" href="login.php">Go to Login →</a>
  <?php endif; ?>
</div>
</body></html>
