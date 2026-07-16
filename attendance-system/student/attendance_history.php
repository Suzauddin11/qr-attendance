<?php
$ROLE_REQUIRED='student';
require_once __DIR__.'/../includes/auth.php';
$sid = $_SESSION['user']['id'];
$rows = $pdo->prepare('SELECT a.*, sub.subject_name, sub.subject_code, t.name AS tname FROM attendance a LEFT JOIN subjects sub ON sub.id=a.subject_id LEFT JOIN teachers t ON t.id=a.teacher_id WHERE a.student_id=? ORDER BY a.date DESC, a.time DESC');
$rows->execute([$sid]); $rows = $rows->fetchAll();
$page_title='My Attendance History';
include __DIR__.'/../includes/header.php';
?>
<div class="card panel"><div class="card-header d-flex justify-content-between align-items-center">
  <h6 class="m-0 fw-bold">All Records (<?= count($rows) ?>)</h6>
  <span class="badge bg-success">Overall: <?= student_attendance_percentage($pdo, $sid) ?>%</span>
</div>
<div class="table-responsive"><table id="dtable" class="table table-hover align-middle mb-0">
  <thead class="table-light"><tr><th>Date</th><th>Time</th><th>Subject</th><th>Code</th><th>Teacher</th><th>Status</th></tr></thead>
  <tbody><?php foreach ($rows as $r): ?><tr>
    <td><?= e($r['date']) ?></td><td><?= e($r['time']) ?></td>
    <td><?= e($r['subject_name']??'-') ?></td><td><?= e($r['subject_code']??'-') ?></td>
    <td><?= e($r['tname']??'-') ?></td>
    <td><span class="badge bg-<?= $r['status']==='Present'?'success':($r['status']==='Late'?'warning text-dark':'danger') ?>"><?= e($r['status']) ?></span></td>
  </tr><?php endforeach; ?></tbody>
</table></div></div>
<?php include __DIR__.'/../includes/footer.php'; ?>
