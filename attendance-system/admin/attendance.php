<?php
$ROLE_REQUIRED='admin';
require_once __DIR__.'/../includes/auth.php';

$filters = [
    'date_from' => $_GET['date_from'] ?? '',
    'date_to'   => $_GET['date_to']   ?? '',
    'student'   => $_GET['student']   ?? '',
    'subject'   => $_GET['subject']   ?? '',
    'department'=> $_GET['department']?? '',
];
$where = [];  $args = [];
if ($filters['date_from']) { $where[] = 'a.date >= ?';    $args[] = $filters['date_from']; }
if ($filters['date_to'])   { $where[] = 'a.date <= ?';    $args[] = $filters['date_to']; }
if ($filters['student'])   { $where[] = '(s.name LIKE ? OR s.student_id LIKE ?)'; $args[] = '%'.$filters['student'].'%'; $args[] = '%'.$filters['student'].'%'; }
if ($filters['subject'])   { $where[] = 'a.subject_id = ?'; $args[] = $filters['subject']; }
if ($filters['department']){ $where[] = 's.department_id = ?'; $args[] = $filters['department']; }
$wsql = $where ? ('WHERE '.implode(' AND ',$where)) : '';

$sql = "SELECT a.*, s.name AS sname, s.student_id AS suid, sub.subject_name, sub.subject_code, t.name AS tname, d.department_name
        FROM attendance a
        LEFT JOIN students s   ON s.id = a.student_id
        LEFT JOIN subjects sub ON sub.id = a.subject_id
        LEFT JOIN teachers t   ON t.id = a.teacher_id
        LEFT JOIN departments d ON d.id = s.department_id
        $wsql
        ORDER BY a.date DESC, a.time DESC LIMIT 500";
$stmt = $pdo->prepare($sql); $stmt->execute($args); $rows = $stmt->fetchAll();

$subjects = $pdo->query('SELECT id,subject_name FROM subjects ORDER BY subject_name')->fetchAll();
$depts    = $pdo->query('SELECT id,department_name FROM departments ORDER BY department_name')->fetchAll();

$page_title='View Attendance';
include __DIR__.'/../includes/header.php';
?>
<div class="card panel mb-3">
  <div class="card-body">
    <form method="get" class="row g-2 align-items-end">
      <div class="col-md-2"><label class="form-label small">From</label><input type="date" name="date_from" value="<?= e($filters['date_from']) ?>" class="form-control form-control-sm"></div>
      <div class="col-md-2"><label class="form-label small">To</label><input type="date" name="date_to" value="<?= e($filters['date_to']) ?>" class="form-control form-control-sm"></div>
      <div class="col-md-3"><label class="form-label small">Student</label><input name="student" value="<?= e($filters['student']) ?>" class="form-control form-control-sm" placeholder="Name or ID"></div>
      <div class="col-md-2"><label class="form-label small">Subject</label><select name="subject" class="form-select form-select-sm"><option value="">All</option><?php foreach ($subjects as $s): ?><option value="<?= $s['id'] ?>" <?= $filters['subject']==$s['id']?'selected':'' ?>><?= e($s['subject_name']) ?></option><?php endforeach; ?></select></div>
      <div class="col-md-2"><label class="form-label small">Department</label><select name="department" class="form-select form-select-sm"><option value="">All</option><?php foreach ($depts as $d): ?><option value="<?= $d['id'] ?>" <?= $filters['department']==$d['id']?'selected':'' ?>><?= e($d['department_name']) ?></option><?php endforeach; ?></select></div>
      <div class="col-md-1 d-flex gap-1">
        <button class="btn btn-primary btn-sm w-100"><i class="bi bi-funnel"></i></button>
      </div>
    </form>
    <div class="mt-2 d-flex gap-2">
      <a href="export.php?type=excel&<?= http_build_query($filters) ?>" class="btn btn-outline-success btn-sm"><i class="bi bi-file-earmark-excel"></i> Export Excel</a>
      <a href="export.php?type=pdf&<?= http_build_query($filters) ?>" class="btn btn-outline-danger btn-sm" target="_blank"><i class="bi bi-file-earmark-pdf"></i> Export PDF</a>
    </div>
  </div>
</div>

<div class="card panel">
  <div class="card-header"><h6 class="m-0 fw-bold">Attendance Records (<?= count($rows) ?>)</h6></div>
  <div class="table-responsive"><table id="dtable" class="table table-hover align-middle mb-0">
    <thead class="table-light"><tr><th>Date</th><th>Time</th><th>Student</th><th>Dept</th><th>Subject</th><th>Teacher</th><th>Status</th></tr></thead>
    <tbody><?php foreach ($rows as $r): ?><tr>
      <td><?= e($r['date']) ?></td><td><?= e($r['time']) ?></td>
      <td><span class="fw-semibold"><?= e($r['sname']) ?></span><small class="d-block text-muted"><?= e($r['suid']) ?></small></td>
      <td><?= e($r['department_name']??'-') ?></td>
      <td><?= e($r['subject_name']??'-') ?><small class="d-block text-muted"><?= e($r['subject_code']??'') ?></small></td>
      <td><?= e($r['tname']??'-') ?></td>
      <td><span class="badge bg-<?= $r['status']==='Present'?'success':($r['status']==='Late'?'warning text-dark':'danger') ?>"><?= e($r['status']) ?></span></td>
    </tr><?php endforeach; if(!$rows): ?><tr><td colspan="7" class="text-center text-muted p-4">No records found for the selected filters.</td></tr><?php endif; ?></tbody>
  </table></div>
</div>
<?php include __DIR__.'/../includes/footer.php'; ?>
