<?php
$ROLE_REQUIRED='admin';
require_once __DIR__.'/../includes/auth.php';

if (isset($_GET['do']) && $_GET['do']==='backup') {
    // Create a lightweight SQL dump using PHP (no exec)
    $dbName = 'attendance_system';
    $filename = 'backup_' . date('Ymd_His') . '.sql';
    $tables = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
    header('Content-Type: application/sql');
    header('Content-Disposition: attachment; filename="'.$filename.'"');
    echo "-- QR Attendance System backup\n-- " . date('c') . "\n\nSET FOREIGN_KEY_CHECKS=0;\n\n";
    foreach ($tables as $t) {
        $create = $pdo->query('SHOW CREATE TABLE `'.$t.'`')->fetch(PDO::FETCH_NUM);
        echo "DROP TABLE IF EXISTS `$t`;\n" . $create[1] . ";\n\n";
        $rows = $pdo->query('SELECT * FROM `'.$t.'`')->fetchAll(PDO::FETCH_ASSOC);
        foreach ($rows as $r) {
            $cols = array_map(function($c){return '`'.$c.'`';}, array_keys($r));
            $vals = array_map(function($v) use ($pdo){ return $v === null ? 'NULL' : $pdo->quote($v); }, array_values($r));
            echo "INSERT INTO `$t` (" . implode(',',$cols) . ") VALUES (" . implode(',',$vals) . ");\n";
        }
        echo "\n";
    }
    echo "SET FOREIGN_KEY_CHECKS=1;\n";
    exit;
}

$page_title='Database Backup';
include __DIR__.'/../includes/header.php';
?>
<div class="card panel" style="max-width:640px">
  <div class="card-body text-center p-5">
    <div class="display-1 text-primary"><i class="bi bi-hdd"></i></div>
    <h4 class="fw-bold">Backup Your Database</h4>
    <p class="text-muted">Download a full SQL dump of the <code>attendance_system</code> database. You can re-import this file at any time via phpMyAdmin.</p>
    <a href="?do=backup" class="btn btn-primary btn-lg"><i class="bi bi-download me-2"></i>Download Backup</a>
  </div>
</div>
<?php include __DIR__.'/../includes/footer.php'; ?>
