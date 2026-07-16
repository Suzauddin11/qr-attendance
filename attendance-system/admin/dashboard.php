<?php
$ROLE_REQUIRED = 'admin';
require_once __DIR__ . '/../includes/auth.php';

$total_students = (int)$pdo->query('SELECT COUNT(*) FROM students')->fetchColumn();
$total_teachers = (int)$pdo->query('SELECT COUNT(*) FROM teachers')->fetchColumn();
$total_subjects = (int)$pdo->query('SELECT COUNT(*) FROM subjects')->fetchColumn();
$total_departments = (int)$pdo->query('SELECT COUNT(*) FROM departments')->fetchColumn();
$today = date('Y-m-d');
$present_today = (int)$pdo->query("SELECT COUNT(DISTINCT student_id) FROM attendance WHERE date='{$today}' AND status='Present'")->fetchColumn();
$absent_today = max(0, $total_students - $present_today);
$overall = total_attendance_percentage($pdo);

// Last 7 days attendance chart
$labels = []; $data = [];
for ($i = 6; $i >= 0; $i--) {
    $d = date('Y-m-d', strtotime("-{$i} days"));
    $labels[] = date('D', strtotime($d));
    $c = (int)$pdo->query("SELECT COUNT(DISTINCT student_id) FROM attendance WHERE date='{$d}' AND status='Present'")->fetchColumn();
    $data[] = $c;
}

// Department distribution
$deptDist = $pdo->query('SELECT d.department_name, COUNT(s.id) c FROM departments d LEFT JOIN students s ON s.department_id=d.id GROUP BY d.id')->fetchAll();

// Recent attendance
$recent = $pdo->query("SELECT a.date, a.time, a.status, s.name AS sname, s.student_id, sub.subject_name, t.name AS tname FROM attendance a LEFT JOIN students s ON s.id=a.student_id LEFT JOIN subjects sub ON sub.id=a.subject_id LEFT JOIN teachers t ON t.id=a.teacher_id ORDER BY a.date DESC, a.time DESC LIMIT 10")->fetchAll();

$page_title = 'Admin Dashboard';
include __DIR__ . '/../includes/header.php';
?>

<div class="row g-3 mb-3">
  <div class="col-6 col-md-3">
    <div class="stat-card stat-primary"><div class="stat-icon"><i class="bi bi-mortarboard"></i></div><div><div class="stat-num"><?= $total_students ?></div><div class="stat-label">Total Students</div></div></div>
  </div>
  <div class="col-6 col-md-3">
    <div class="stat-card stat-success"><div class="stat-icon"><i class="bi bi-check2-circle"></i></div><div><div class="stat-num"><?= $present_today ?></div><div class="stat-label">Present Today</div></div></div>
  </div>
  <div class="col-6 col-md-3">
    <div class="stat-card stat-danger"><div class="stat-icon"><i class="bi bi-x-circle"></i></div><div><div class="stat-num"><?= $absent_today ?></div><div class="stat-label">Absent Today</div></div></div>
  </div>
  <div class="col-6 col-md-3">
    <div class="stat-card stat-warning"><div class="stat-icon"><i class="bi bi-graph-up"></i></div><div><div class="stat-num"><?= $overall ?>%</div><div class="stat-label">Attendance %</div></div></div>
  </div>
</div>

<div class="row g-3 mb-3">
  <div class="col-6 col-md-3"><div class="mini-card"><div><div class="mini-num"><?= $total_teachers ?></div><div class="mini-label">Teachers</div></div><i class="bi bi-person-badge"></i></div></div>
  <div class="col-6 col-md-3"><div class="mini-card"><div><div class="mini-num"><?= $total_subjects ?></div><div class="mini-label">Subjects</div></div><i class="bi bi-book"></i></div></div>
  <div class="col-6 col-md-3"><div class="mini-card"><div><div class="mini-num"><?= $total_departments ?></div><div class="mini-label">Departments</div></div><i class="bi bi-building"></i></div></div>
  <div class="col-6 col-md-3"><div class="mini-card"><div><div class="mini-num"><?= date('d M') ?></div><div class="mini-label">Today</div></div><i class="bi bi-calendar3"></i></div></div>
</div>

<div class="row g-3">
  <div class="col-lg-8">
    <div class="card panel">
      <div class="card-header d-flex justify-content-between align-items-center"><h6 class="m-0 fw-bold">Attendance (Last 7 Days)</h6></div>
      <div class="card-body"><canvas id="attChart" height="110"></canvas></div>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="card panel">
      <div class="card-header"><h6 class="m-0 fw-bold">Students by Department</h6></div>
      <div class="card-body"><canvas id="deptChart" height="180"></canvas></div>
    </div>
  </div>
</div>

<div class="card panel mt-3">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h6 class="m-0 fw-bold">Recent Attendance</h6>
    <a href="attendance.php" class="btn btn-sm btn-outline-primary">View all</a>
  </div>
  <div class="table-responsive">
    <table class="table align-middle mb-0">
      <thead class="table-light"><tr><th>Date</th><th>Time</th><th>Student</th><th>Subject</th><th>Teacher</th><th>Status</th></tr></thead>
      <tbody>
      <?php foreach ($recent as $r): ?>
        <tr>
          <td><?= e($r['date']) ?></td>
          <td><?= e($r['time']) ?></td>
          <td><span class="fw-semibold"><?= e($r['sname']) ?></span> <small class="text-muted d-block"><?= e($r['student_id']) ?></small></td>
          <td><?= e($r['subject_name'] ?? '-') ?></td>
          <td><?= e($r['tname'] ?? '-') ?></td>
          <td><span class="badge bg-<?= $r['status']==='Present'?'success':($r['status']==='Late'?'warning text-dark':'danger') ?>"><?= e($r['status']) ?></span></td>
        </tr>
      <?php endforeach; if (!$recent): ?><tr><td colspan="6" class="text-center text-muted p-4">No attendance records yet.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<script>
const attLabels = <?= json_encode($labels) ?>;
const attData   = <?= json_encode($data) ?>;
const deptLabels = <?= json_encode(array_column($deptDist,'department_name')) ?>;
const deptData   = <?= json_encode(array_map('intval',array_column($deptDist,'c'))) ?>;
window.__charts = { attLabels, attData, deptLabels, deptData };
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
