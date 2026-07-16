<?php
$ROLE_REQUIRED='admin';
require_once __DIR__.'/../includes/auth.php';

$type = $_GET['type'] ?? 'monthly';
$month = $_GET['month'] ?? date('Y-m');
$subject_id = $_GET['subject_id'] ?? '';

// Monthly summary per student
$rows = [];
if ($type === 'monthly') {
    $args = [$month.'-01', $month.'-31'];
    $sub_clause = '';
    if ($subject_id) { $sub_clause = 'AND a.subject_id = ?'; $args[]=$subject_id; }
    $sql = "SELECT s.id, s.student_id, s.name, d.department_name,
            COUNT(DISTINCT CASE WHEN a.status='Present' THEN CONCAT(a.date,a.subject_id) END) presents,
            COUNT(DISTINCT CASE WHEN a.status='Late'    THEN CONCAT(a.date,a.subject_id) END) lates,
            COUNT(DISTINCT CONCAT(a.date,a.subject_id)) total
            FROM students s
            LEFT JOIN attendance a ON a.student_id=s.id AND a.date BETWEEN ? AND ? $sub_clause
            LEFT JOIN departments d ON d.id = s.department_id
            GROUP BY s.id ORDER BY s.name";
    $stmt = $pdo->prepare($sql); $stmt->execute($args); $rows = $stmt->fetchAll();
}

$subjects = $pdo->query('SELECT id,subject_name FROM subjects ORDER BY subject_name')->fetchAll();

$page_title = 'Reports & Analytics';
include __DIR__.'/../includes/header.php';
?>
<div class="card panel mb-3">
  <div class="card-body">
    <form method="get" class="row g-2 align-items-end">
      <div class="col-md-3"><label class="form-label small">Report Type</label>
        <select name="type" class="form-select form-select-sm">
          <option value="monthly" <?= $type==='monthly'?'selected':'' ?>>Monthly Summary</option>
        </select></div>
      <div class="col-md-3"><label class="form-label small">Month</label><input type="month" name="month" value="<?= e($month) ?>" class="form-control form-control-sm"></div>
      <div class="col-md-3"><label class="form-label small">Subject (optional)</label><select name="subject_id" class="form-select form-select-sm"><option value="">All</option><?php foreach ($subjects as $s): ?><option value="<?= $s['id'] ?>" <?= $subject_id==$s['id']?'selected':'' ?>><?= e($s['subject_name']) ?></option><?php endforeach; ?></select></div>
      <div class="col-md-3 d-flex gap-2">
        <button class="btn btn-primary btn-sm"><i class="bi bi-funnel me-1"></i>Generate</button>
        <a class="btn btn-outline-success btn-sm" href="export.php?type=excel&report=monthly&month=<?= e($month) ?>&subject_id=<?= e($subject_id) ?>"><i class="bi bi-file-earmark-excel"></i></a>
        <a class="btn btn-outline-danger btn-sm" target="_blank" href="export.php?type=pdf&report=monthly&month=<?= e($month) ?>&subject_id=<?= e($subject_id) ?>"><i class="bi bi-file-earmark-pdf"></i></a>
      </div>
    </form>
  </div>
</div>

<div class="card panel">
  <div class="card-header"><h6 class="m-0 fw-bold">Monthly Summary – <?= e(date('F Y', strtotime($month.'-01'))) ?></h6></div>
  <div class="table-responsive"><table id="dtable" class="table table-hover align-middle mb-0">
    <thead class="table-light"><tr><th>Student ID</th><th>Name</th><th>Department</th><th>Present</th><th>Late</th><th>Total Sessions</th><th>%</th></tr></thead>
    <tbody>
    <?php foreach ($rows as $r): $pct = $r['total']?round((($r['presents']+$r['lates'])/$r['total'])*100,2):0; ?>
      <tr>
        <td class="fw-semibold"><?= e($r['student_id']) ?></td>
        <td><?= e($r['name']) ?></td>
        <td><?= e($r['department_name']??'-') ?></td>
        <td><span class="badge bg-success-subtle text-success"><?= $r['presents'] ?></span></td>
        <td><span class="badge bg-warning-subtle text-warning"><?= $r['lates'] ?></span></td>
        <td><?= $r['total'] ?></td>
        <td><div class="d-flex align-items-center gap-2"><div class="progress flex-grow-1" style="height:8px"><div class="progress-bar bg-<?= $pct>=75?'success':($pct>=50?'warning':'danger') ?>" style="width:<?= $pct ?>%"></div></div><small class="fw-semibold"><?= $pct ?>%</small></div></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
</div>
<?php include __DIR__.'/../includes/footer.php'; ?>
