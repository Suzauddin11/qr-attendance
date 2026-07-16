<?php
require_once __DIR__ . '/includes/functions.php';

if (is_logged_in()) redirect('index.php');

$err = '';
$role = $_GET['role'] ?? ($_POST['role'] ?? 'admin');
if (!in_array($role, ['admin','teacher','student'])) $role = 'admin';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $identifier = sanitize($_POST['identifier'] ?? '');
    $password   = $_POST['password'] ?? '';

    if ($identifier === '' || $password === '') {
        $err = 'Please fill in all fields.';
    } else {
        try {
            if ($role === 'admin') {
                $stmt = $pdo->prepare('SELECT id, username AS uid, name, email, password FROM admins WHERE username = ? OR email = ? LIMIT 1');
                $stmt->execute([$identifier, $identifier]);
            } elseif ($role === 'teacher') {
                $stmt = $pdo->prepare('SELECT id, teacher_id AS uid, name, email, password FROM teachers WHERE teacher_id = ? OR email = ? LIMIT 1');
                $stmt->execute([$identifier, $identifier]);
            } else {
                $stmt = $pdo->prepare('SELECT id, student_id AS uid, name, email, password FROM students WHERE student_id = ? OR email = ? LIMIT 1');
                $stmt->execute([$identifier, $identifier]);
            }
            $u = $stmt->fetch();

            if ($u && password_verify($password, $u['password'])) {
                session_regenerate_id(true);
                $_SESSION['user'] = [
                    'id'    => $u['id'],
                    'uid'   => $u['uid'],
                    'name'  => $u['name'],
                    'email' => $u['email'],
                    'role'  => $role,
                ];
                $_SESSION['last_activity'] = time();
                flash('success', 'Welcome, ' . $u['name'] . '!');
                if ($role === 'admin')   redirect('admin/dashboard.php');
                if ($role === 'teacher') redirect('teacher/dashboard.php');
                redirect('student/dashboard.php');
            } else {
                $err = 'Invalid credentials.';
            }
        } catch (Exception $e) {
            $err = 'Login error: ' . $e->getMessage();
        }
    }
}
?>
<!doctype html>
<html lang="en" data-bs-theme="light">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login · <?= e(SITE_NAME) ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="auth-body">
<div class="auth-wrap">
  <div class="auth-hero">
    <div class="auth-brand">
      <i class="bi bi-qr-code-scan"></i>
      <div><div class="h4 m-0 fw-bold">QRAttend</div><small class="opacity-75">Smart Attendance System</small></div>
    </div>
    <h1 class="display-6 fw-bold mb-3">Attendance made <span class="text-warning">effortless</span>.</h1>
    <p class="lead opacity-90">Scan. Verify. Done. A modern QR-based attendance platform for administrators, teachers, and students.</p>
    <ul class="auth-features">
      <li><i class="bi bi-shield-check"></i> Secure signed QR tokens</li>
      <li><i class="bi bi-lightning-charge"></i> Instant duplicate detection</li>
      <li><i class="bi bi-bar-chart-line"></i> Live analytics & reports</li>
      <li><i class="bi bi-moon-stars"></i> Beautiful dark mode</li>
    </ul>
  </div>
  <div class="auth-card-wrap">
    <div class="auth-card">
      <h3 class="fw-bold mb-1">Sign in</h3>
      <p class="text-muted mb-4">Access your dashboard</p>

      <div class="role-tabs">
        <a class="role-tab <?= $role==='admin'?'active':'' ?>" href="?role=admin"><i class="bi bi-shield-lock"></i> Admin</a>
        <a class="role-tab <?= $role==='teacher'?'active':'' ?>" href="?role=teacher"><i class="bi bi-person-badge"></i> Teacher</a>
        <a class="role-tab <?= $role==='student'?'active':'' ?>" href="?role=student"><i class="bi bi-mortarboard"></i> Student</a>
      </div>

      <?php if ($err): ?><div class="alert alert-danger"><i class="bi bi-exclamation-triangle me-1"></i><?= e($err) ?></div><?php endif; ?>
      <?php if (isset($_GET['timeout'])): ?><div class="alert alert-warning">Session expired. Please login again.</div><?php endif; ?>

      <form method="post" autocomplete="off">
        <?= csrf_field() ?>
        <input type="hidden" name="role" value="<?= e($role) ?>">
        <div class="mb-3">
          <label class="form-label"><?= $role === 'admin' ? 'Username / Email' : ucfirst($role) . ' ID / Email' ?></label>
          <div class="input-group"><span class="input-group-text"><i class="bi bi-person"></i></span>
            <input type="text" name="identifier" class="form-control" required autofocus placeholder="Enter your ID or email">
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label">Password</label>
          <div class="input-group"><span class="input-group-text"><i class="bi bi-lock"></i></span>
            <input type="password" name="password" class="form-control" required placeholder="••••••••">
          </div>
        </div>
        <button class="btn btn-primary w-100 py-2 fw-semibold">Sign in <i class="bi bi-arrow-right ms-1"></i></button>
      </form>
      <hr class="my-4">
      <small class="text-muted">Default admin: <code>admin</code> / <code>admin123</code></small>
    </div>
  </div>
</div>
</body>
</html>
