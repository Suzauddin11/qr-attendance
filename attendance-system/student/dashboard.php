<?php
$ROLE_REQUIRED='student';
require_once __DIR__.'/../includes/auth.php';
$sid = $_SESSION['user']['id'];
$stu = $pdo->prepare('SELECT s.*, d.department_name, c.class_name FROM students s LEFT JOIN departments d ON d.id=s.department_id LEFT JOIN classes c ON c.id=s.class_id WHERE s.id=?');
$stu->execute([$sid]); $stu = $stu->fetch();
$pct = student_attendance_percentage($pdo, $sid);
$q = $pdo->prepare('SELECT COUNT(*) FROM attendance WHERE student_id=? AND status="Present"'); $q->execute([$sid]);
$total_present = (int)$q->fetchColumn();
$q = $pdo->prepare('SELECT COUNT(*) FROM attendance WHERE student_id=?'); $q->execute([$sid]);
$total_sessions = (int)$q->fetchColumn();
$recent = $pdo->prepare('SELECT a.date,a.time,a.status,sub.subject_name,t.name AS tname FROM attendance a LEFT JOIN subjects sub ON sub.id=a.subject_id LEFT JOIN teachers t ON t.id=a.teacher_id WHERE a.student_id=? ORDER BY a.date DESC, a.time DESC LIMIT 10');
$recent->execute([$sid]); $recent = $recent->fetchAll();

// Subject-wise stats
$subs = $pdo->prepare('SELECT sub.subject_name, COUNT(*) total, SUM(a.status="Present") present FROM attendance a LEFT JOIN subjects sub ON sub.id=a.subject_id WHERE a.student_id=? GROUP BY sub.subject_name');
$subs->execute([$sid]); $subs = $subs->fetchAll();

$page_title = 'Student Dashboard';
include __DIR__.'/../includes/header.php';
?>
<div class="row g-3 mb-3">
  <div class="col-md-8">
    <div class="welcome-card">
      <div>
        <small class="opacity-75">Welcome back</small>
        <h3 class="fw-bold mb-1"><?= e($stu['name']) ?></h3>
        <div class="small opacity-90"><?= e($stu['student_id']) ?> · <?= e($stu['department_name']??'-') ?> · <?= e($stu['class_name']??'-') ?> · Sem <?= e($stu['semester']) ?></div>
      </div>
      <a class="btn btn-light" href="qr_code.php"><i class="bi bi-qr-code me-2"></i>My QR Code</a>
    </div>
  </div>
  <div class="col-md-4">
    <div class="pct-card">
      <div class="pct-ring" style="--pct:<?= min(100,$pct) ?>%"><div class="pct-value"><?= $pct ?>%</div></div>
      <div class="pct-label">Overall Attendance</div>
    </div>
  </div>
</div>

<div class="row g-3 mb-3">
  <div class="col-6 col-md-4"><div class="mini-card"><div><div class="mini-num"><?= $total_present ?></div><div class="mini-label">Total Presents</div></div><i class="bi bi-check2-circle"></i></div></div>
  <div class="col-6 col-md-4"><div class="mini-card"><div><div class="mini-num"><?= $total_sessions ?></div><div class="mini-label">Total Sessions</div></div><i class="bi bi-calendar-check"></i></div></div>
  <div class="col-12 col-md-4"><div class="mini-card"><div><div class="mini-num"><?= count($subs) ?></div><div class="mini-label">Subjects</div></div><i class="bi bi-book"></i></div></div>
</div>

<div class="row g-3">
  <div class="col-lg-6">
    <div class="card panel h-100">
      <div class="card-header"><h6 class="m-0 fw-bold">Subject-wise Attendance</h6></div>
      <div class="card-body">
      <?php foreach ($subs as $s): $p = $s['total']?round(($s['present']/$s['total'])*100,1):0; ?>
        <div class="mb-3">
          <div class="d-flex justify-content-between"><span class="fw-semibold"><?= e($s['subject_name']??'-') ?></span><small class="text-muted"><?= $s['present'] ?>/<?= $s['total'] ?> · <?= $p ?>%</small></div>
          <div class="progress" style="height:8px"><div class="progress-bar bg-<?= $p>=75?'success':($p>=50?'warning':'danger') ?>" style="width:<?= $p ?>%"></div></div>
        </div>
      <?php endforeach; if(!$subs): ?><p class="text-muted text-center m-0">No attendance data yet.</p><?php endif; ?>
      </div>
    </div>
  </div>
  <div class="col-lg-6">
    <div class="card panel h-100">
      <div class="card-header d-flex justify-content-between align-items-center"><h6 class="m-0 fw-bold">Recent Attendance</h6><a href="attendance_history.php" class="btn btn-sm btn-outline-primary">View all</a></div>
      <div class="table-responsive"><table class="table align-middle mb-0">
        <thead class="table-light"><tr><th>Date</th><th>Subject</th><th>Teacher</th><th>Status</th></tr></thead>
        <tbody><?php foreach ($recent as $r): ?><tr><td><?= e($r['date']) ?></td><td><?= e($r['subject_name']??'-') ?></td><td><?= e($r['tname']??'-') ?></td><td><span class="badge bg-<?= $r['status']==='Present'?'success':($r['status']==='Late'?'warning text-dark':'danger') ?>"><?= e($r['status']) ?></span></td></tr><?php endforeach; ?></tbody>
      </table></div>
    </div>
  </div>
</div>
<?php include __DIR__.'/../includes/footer.php'; ?>
