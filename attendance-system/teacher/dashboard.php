<?php
$ROLE_REQUIRED='teacher';
require_once __DIR__.'/../includes/auth.php';

$tid = $_SESSION['user']['id'];
$today = date('Y-m-d');
$sessions_today = (int)$pdo->query("SELECT COUNT(DISTINCT subject_id) FROM attendance WHERE teacher_id={$tid} AND date='{$today}'")->fetchColumn();
$students_today = (int)$pdo->query("SELECT COUNT(DISTINCT student_id) FROM attendance WHERE teacher_id={$tid} AND date='{$today}'")->fetchColumn();
$q = $pdo->prepare('SELECT COUNT(*) FROM attendance WHERE teacher_id=?'); $q->execute([$tid]);
$total_marked  = (int)$q->fetchColumn();
$mysub = (int)$pdo->query("SELECT COUNT(*) FROM subjects WHERE teacher_id={$tid}")->fetchColumn();

$recent = $pdo->prepare("SELECT a.date,a.time,a.status,s.name,s.student_id,sub.subject_name FROM attendance a LEFT JOIN students s ON s.id=a.student_id LEFT JOIN subjects sub ON sub.id=a.subject_id WHERE a.teacher_id=? ORDER BY a.date DESC, a.time DESC LIMIT 10");
$recent->execute([$tid]); $recent = $recent->fetchAll();

$page_title='Teacher Dashboard';
include __DIR__.'/../includes/header.php';
?>
<div class="row g-3 mb-3">
  <div class="col-6 col-md-3"><div class="stat-card stat-primary"><div class="stat-icon"><i class="bi bi-camera"></i></div><div><div class="stat-num"><?= $sessions_today ?></div><div class="stat-label">Sessions Today</div></div></div></div>
  <div class="col-6 col-md-3"><div class="stat-card stat-success"><div class="stat-icon"><i class="bi bi-people"></i></div><div><div class="stat-num"><?= $students_today ?></div><div class="stat-label">Students Marked</div></div></div></div>
  <div class="col-6 col-md-3"><div class="stat-card stat-warning"><div class="stat-icon"><i class="bi bi-book"></i></div><div><div class="stat-num"><?= $mysub ?></div><div class="stat-label">My Subjects</div></div></div></div>
  <div class="col-6 col-md-3"><div class="stat-card stat-danger"><div class="stat-icon"><i class="bi bi-clipboard-check"></i></div><div><div class="stat-num"><?= $total_marked ?></div><div class="stat-label">Total Marks</div></div></div></div>
</div>

<div class="card panel mb-3">
  <div class="card-body d-flex align-items-center justify-content-between flex-wrap gap-3">
    <div><h5 class="fw-bold mb-1">Ready to take attendance?</h5><p class="text-muted m-0">Open the QR scanner and start a session in seconds.</p></div>
    <a href="take_attendance.php" class="btn btn-primary btn-lg"><i class="bi bi-camera me-2"></i>Start Scanner</a>
  </div>
</div>

<div class="card panel">
  <div class="card-header"><h6 class="m-0 fw-bold">Recent Attendance</h6></div>
  <div class="table-responsive"><table class="table align-middle mb-0">
    <thead class="table-light"><tr><th>Date</th><th>Time</th><th>Student</th><th>Subject</th><th>Status</th></tr></thead>
    <tbody><?php foreach ($recent as $r): ?><tr>
      <td><?= e($r['date']) ?></td><td><?= e($r['time']) ?></td>
      <td><?= e($r['name']) ?><small class="d-block text-muted"><?= e($r['student_id']) ?></small></td>
      <td><?= e($r['subject_name']??'-') ?></td>
      <td><span class="badge bg-<?= $r['status']==='Present'?'success':($r['status']==='Late'?'warning text-dark':'danger') ?>"><?= e($r['status']) ?></span></td>
    </tr><?php endforeach; if(!$recent): ?><tr><td colspan="5" class="text-center text-muted p-4">No sessions yet.</td></tr><?php endif; ?></tbody>
  </table></div>
</div>
<?php include __DIR__.'/../includes/footer.php'; ?>
