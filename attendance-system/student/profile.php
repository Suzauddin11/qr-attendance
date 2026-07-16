<?php
$ROLE_REQUIRED='student';
require_once __DIR__.'/../includes/auth.php';
$sid = $_SESSION['user']['id'];

if ($_SERVER['REQUEST_METHOD']==='POST') {
    csrf_verify();
    $current = $_POST['current_password'] ?? '';
    $new = $_POST['new_password'] ?? '';
    $u = $pdo->prepare('SELECT password FROM students WHERE id=?'); $u->execute([$sid]); $hash = $u->fetchColumn();
    if (!password_verify($current, $hash)) flash('danger','Current password is incorrect.');
    elseif (strlen($new) < 6) flash('danger','New password must be at least 6 characters.');
    else { $pdo->prepare('UPDATE students SET password=? WHERE id=?')->execute([password_hash($new, PASSWORD_BCRYPT), $sid]); flash('success','Password updated.'); }
    redirect('profile.php');
}

$stu = $pdo->prepare('SELECT s.*, d.department_name, c.class_name FROM students s LEFT JOIN departments d ON d.id=s.department_id LEFT JOIN classes c ON c.id=s.class_id WHERE s.id=?');
$stu->execute([$sid]); $stu=$stu->fetch();
$page_title='My Profile';
include __DIR__.'/../includes/header.php';
?>
<div class="row g-3">
  <div class="col-md-4">
    <div class="card panel text-center">
      <div class="card-body">
        <div class="profile-avatar mx-auto"><?= strtoupper(substr($stu['name'],0,1)) ?></div>
        <h5 class="fw-bold mt-3 mb-0"><?= e($stu['name']) ?></h5>
        <div class="text-muted"><?= e($stu['student_id']) ?></div>
        <div class="badge bg-primary mt-2">Student</div>
      </div>
    </div>
  </div>
  <div class="col-md-8">
    <div class="card panel">
      <div class="card-header"><h6 class="m-0 fw-bold">Profile Details</h6></div>
      <div class="card-body">
        <div class="row g-3">
          <div class="col-md-6"><label class="form-label small text-muted">Full Name</label><div class="fw-semibold"><?= e($stu['name']) ?></div></div>
          <div class="col-md-6"><label class="form-label small text-muted">Student ID</label><div class="fw-semibold"><?= e($stu['student_id']) ?></div></div>
          <div class="col-md-6"><label class="form-label small text-muted">Email</label><div class="fw-semibold"><?= e($stu['email']) ?></div></div>
          <div class="col-md-6"><label class="form-label small text-muted">Phone</label><div class="fw-semibold"><?= e($stu['phone']?:'-') ?></div></div>
          <div class="col-md-6"><label class="form-label small text-muted">Department</label><div class="fw-semibold"><?= e($stu['department_name']??'-') ?></div></div>
          <div class="col-md-6"><label class="form-label small text-muted">Class</label><div class="fw-semibold"><?= e($stu['class_name']??'-') ?></div></div>
          <div class="col-md-6"><label class="form-label small text-muted">Semester</label><div class="fw-semibold"><?= e($stu['semester']?:'-') ?></div></div>
          <div class="col-md-6"><label class="form-label small text-muted">Enrolled Since</label><div class="fw-semibold"><?= date('d M Y', strtotime($stu['created_at'])) ?></div></div>
        </div>
      </div>
    </div>
    <div class="card panel mt-3">
      <div class="card-header"><h6 class="m-0 fw-bold">Change Password</h6></div>
      <div class="card-body">
        <form method="post" class="row g-3">
          <?= csrf_field() ?>
          <div class="col-md-6"><label class="form-label">Current Password</label><input type="password" name="current_password" class="form-control" required></div>
          <div class="col-md-6"><label class="form-label">New Password (min 6)</label><input type="password" name="new_password" minlength="6" class="form-control" required></div>
          <div class="col-12"><button class="btn btn-primary"><i class="bi bi-shield-lock me-1"></i>Update Password</button></div>
        </form>
      </div>
    </div>
  </div>
</div>
<?php include __DIR__.'/../includes/footer.php'; ?>
