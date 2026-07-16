<?php
$ROLE_REQUIRED='teacher';
require_once __DIR__.'/../includes/auth.php';
$my = $_SESSION['user']['id'];
$rows = $pdo->prepare("SELECT a.*, s.name AS sname, s.student_id AS suid, sub.subject_name FROM attendance a LEFT JOIN students s ON s.id=a.student_id LEFT JOIN subjects sub ON sub.id=a.subject_id WHERE a.teacher_id=? ORDER BY a.date DESC, a.time DESC LIMIT 500");
$rows->execute([$my]); $rows = $rows->fetchAll();
$page_title = 'Attendance History';
include __DIR__.'/../includes/header.php';
?>
<div class="card panel"><div class="card-header d-flex justify-content-between align-items-center">
  <h6 class="m-0 fw-bold">My Attendance Sessions (<?= count($rows) ?>)</h6>
  <a href="reports.php" class="btn btn-outline-primary btn-sm">Reports →</a>
</div>
<div class="table-responsive"><table id="dtable" class="table table-hover align-middle mb-0">
  <thead class="table-light"><tr><th>Date</th><th>Time</th><th>Student</th><th>Subject</th><th>Status</th></tr></thead>
  <tbody><?php foreach ($rows as $r): ?><tr>
    <td><?= e($r['date']) ?></td><td><?= e($r['time']) ?></td>
    <td><?= e($r['sname']) ?><small class="d-block text-muted"><?= e($r['suid']) ?></small></td>
    <td><?= e($r['subject_name']??'-') ?></td>
    <td><span class="badge bg-<?= $r['status']==='Present'?'success':($r['status']==='Late'?'warning text-dark':'danger') ?>"><?= e($r['status']) ?></span></td>
  </tr><?php endforeach; ?></tbody>
</table></div></div>
<?php include __DIR__.'/../includes/footer.php'; ?>
