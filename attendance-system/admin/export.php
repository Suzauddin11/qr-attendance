<?php
/** Export attendance to Excel (.xls) or Printable PDF. */
$ROLE_REQUIRED='admin';
require_once __DIR__.'/../includes/auth.php';

$type   = $_GET['type']   ?? 'excel';
$report = $_GET['report'] ?? '';

if ($report === 'monthly') {
    $month = $_GET['month'] ?? date('Y-m');
    $subject_id = $_GET['subject_id'] ?? '';
    $args = [$month.'-01', $month.'-31']; $sc='';
    if ($subject_id) { $sc='AND a.subject_id=?'; $args[]=$subject_id; }
    $sql="SELECT s.student_id, s.name, d.department_name,
            COUNT(DISTINCT CASE WHEN a.status='Present' THEN CONCAT(a.date,a.subject_id) END) presents,
            COUNT(DISTINCT CASE WHEN a.status='Late'    THEN CONCAT(a.date,a.subject_id) END) lates,
            COUNT(DISTINCT CONCAT(a.date,a.subject_id)) total
            FROM students s LEFT JOIN attendance a ON a.student_id=s.id AND a.date BETWEEN ? AND ? $sc
            LEFT JOIN departments d ON d.id=s.department_id GROUP BY s.id ORDER BY s.name";
    $stmt=$pdo->prepare($sql); $stmt->execute($args); $rows=$stmt->fetchAll();
    $title = 'Monthly Attendance Report - ' . date('F Y', strtotime($month.'-01'));
    $headers = ['Student ID','Name','Department','Present','Late','Total Sessions','Percentage %'];
    $data = array_map(function($r){$p=$r['total']?round((($r['presents']+$r['lates'])/$r['total'])*100,2):0;return [$r['student_id'],$r['name'],$r['department_name']??'-',$r['presents'],$r['lates'],$r['total'],$p];},$rows);
} else {
    // Detailed attendance list
    $where=[]; $args=[];
    foreach (['date_from'=>'a.date >= ?','date_to'=>'a.date <= ?'] as $k=>$col) { if (!empty($_GET[$k])) { $where[]=$col; $args[]=$_GET[$k]; } }
    if (!empty($_GET['student'])) { $where[]='(s.name LIKE ? OR s.student_id LIKE ?)'; $args[]='%'.$_GET['student'].'%'; $args[]='%'.$_GET['student'].'%'; }
    if (!empty($_GET['subject']))    { $where[]='a.subject_id=?'; $args[]=$_GET['subject']; }
    if (!empty($_GET['department'])) { $where[]='s.department_id=?'; $args[]=$_GET['department']; }
    $wsql = $where?('WHERE '.implode(' AND ',$where)):'';
    $sql="SELECT a.date, a.time, s.student_id, s.name, d.department_name, sub.subject_name, t.name AS tname, a.status
            FROM attendance a LEFT JOIN students s ON s.id=a.student_id
            LEFT JOIN subjects sub ON sub.id=a.subject_id
            LEFT JOIN teachers t ON t.id=a.teacher_id
            LEFT JOIN departments d ON d.id=s.department_id
            $wsql ORDER BY a.date DESC, a.time DESC";
    $stmt=$pdo->prepare($sql); $stmt->execute($args); $rows=$stmt->fetchAll();
    $title='Attendance Report'; $headers=['Date','Time','Student ID','Name','Department','Subject','Teacher','Status'];
    $data = array_map(fn($r)=>[$r['date'],$r['time'],$r['student_id'],$r['name'],$r['department_name']??'-',$r['subject_name']??'-',$r['tname']??'-',$r['status']],$rows);
}

if ($type==='excel') {
    header('Content-Type: application/vnd.ms-excel; charset=utf-8');
    header('Content-Disposition: attachment; filename="'.preg_replace('/\s+/','_',$title).'_'.date('Ymd_His').'.xls"');
    echo "<html><head><meta charset='utf-8'></head><body>";
    echo "<h3>$title</h3><p>Generated: ".date('Y-m-d H:i')."</p>";
    echo "<table border='1' cellspacing='0' cellpadding='6'><thead><tr>";
    foreach ($headers as $h) echo "<th style='background:#4f46e5;color:#fff'>".htmlspecialchars($h)."</th>";
    echo "</tr></thead><tbody>";
    foreach ($data as $row) { echo '<tr>'; foreach ($row as $c) echo '<td>'.htmlspecialchars((string)$c).'</td>'; echo '</tr>'; }
    echo "</tbody></table></body></html>";
    exit;
}

// Printable HTML (browser Save-as-PDF)
?>
<!doctype html><html><head><meta charset="utf-8"><title><?= e($title) ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
@media print {.no-print{display:none!important}}
body{padding:24px;font-family:system-ui}
h1{color:#4f46e5} .brand{display:flex;align-items:center;gap:12px;margin-bottom:24px}
.brand-logo{width:48px;height:48px;background:linear-gradient(135deg,#4f46e5,#7c3aed);border-radius:12px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:28px}
</style></head><body>
<div class="brand"><div class="brand-logo">QR</div><div><h1 class="m-0">QRAttend</h1><small class="text-muted">Attendance Management System</small></div></div>
<div class="d-flex justify-content-between align-items-end mb-3">
  <div><h4 class="mb-0"><?= e($title) ?></h4><small class="text-muted">Generated: <?= date('d M Y, H:i') ?></small></div>
  <button class="btn btn-primary no-print" onclick="window.print()"><i class="bi"></i> Save as PDF / Print</button>
</div>
<table class="table table-bordered table-sm">
  <thead class="table-dark"><tr><?php foreach ($headers as $h): ?><th><?= e($h) ?></th><?php endforeach; ?></tr></thead>
  <tbody><?php foreach ($data as $row): ?><tr><?php foreach ($row as $c): ?><td><?= e((string)$c) ?></td><?php endforeach; ?></tr><?php endforeach; ?></tbody>
</table>
<p class="text-muted small">Total rows: <?= count($data) ?></p>
<script>setTimeout(()=>window.print(), 500);</script>
</body></html>
