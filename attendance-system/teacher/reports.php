<?php
$ROLE_REQUIRED='teacher';
require_once __DIR__.'/../includes/auth.php';
$my = $_SESSION['user']['id'];
$month = $_GET['month'] ?? date('Y-m');
$rows = $pdo->prepare("SELECT a.date, sub.subject_name, COUNT(*) present FROM attendance a LEFT JOIN subjects sub ON sub.id=a.subject_id WHERE a.teacher_id=? AND a.date BETWEEN ? AND ? AND a.status='Present' GROUP BY a.date, sub.subject_name ORDER BY a.date DESC");
$rows->execute([$my, $month.'-01', $month.'-31']); $rows = $rows->fetchAll();
$page_title='My Reports';
include __DIR__.'/../includes/header.php';
?>
<div class="card panel mb-3"><div class="card-body">
  <form method="get" class="row g-2 align-items-end">
    <div class="col-md-3"><label class="form-label small">Month</label><input type="month" name="month" value="<?= e($month) ?>" class="form-control form-control-sm"></div>
    <div class="col-md-2"><button class="btn btn-primary btn-sm w-100">Generate</button></div>
  </form>
</div></div>
<div class="card panel"><div class="card-header"><h6 class="m-0 fw-bold">Sessions in <?= e(date('F Y', strtotime($month.'-01'))) ?></h6></div>
<div class="table-responsive"><table id="dtable" class="table table-hover align-middle mb-0">
  <thead class="table-light"><tr><th>Date</th><th>Subject</th><th>Students Present</th></tr></thead>
  <tbody><?php foreach ($rows as $r): ?><tr><td><?= e($r['date']) ?></td><td><?= e($r['subject_name']??'-') ?></td><td><span class="badge bg-success"><?= $r['present'] ?></span></td></tr><?php endforeach; if (!$rows): ?><tr><td colspan="3" class="text-center text-muted p-4">No sessions this month.</td></tr><?php endif; ?></tbody>
</table></div></div>
<?php include __DIR__.'/../includes/footer.php'; ?>
