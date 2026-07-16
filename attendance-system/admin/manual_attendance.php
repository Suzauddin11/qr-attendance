<?php
$ROLE_REQUIRED='admin';
require_once __DIR__.'/../includes/auth.php';

if ($_SERVER['REQUEST_METHOD']==='POST') {
    csrf_verify();
    try {
        $sid=(int)$_POST['student_id']; $tid=$_POST['teacher_id']?:null;
        $subj=$_POST['subject_id']?:null; $date=$_POST['date']; $time=$_POST['time']; $st=$_POST['status'];
        $pdo->prepare('INSERT INTO attendance (student_id,teacher_id,subject_id,date,time,status) VALUES (?,?,?,?,?,?) ON DUPLICATE KEY UPDATE time=VALUES(time), status=VALUES(status), teacher_id=VALUES(teacher_id)')
            ->execute([$sid,$tid,$subj,$date,$time,$st]);
        flash('success','Attendance recorded.');
    } catch (Exception $e){ flash('danger',$e->getMessage()); }
    redirect('manual_attendance.php');
}
$students=$pdo->query('SELECT id,name,student_id FROM students ORDER BY name')->fetchAll();
$subjects=$pdo->query('SELECT id,subject_name,subject_code FROM subjects ORDER BY subject_name')->fetchAll();
$teachers=$pdo->query('SELECT id,name,teacher_id FROM teachers ORDER BY name')->fetchAll();
$page_title='Manual Attendance Entry';
include __DIR__.'/../includes/header.php';
?>
<div class="card panel" style="max-width:640px">
  <div class="card-header"><h6 class="m-0 fw-bold"><i class="bi bi-pencil-square me-1"></i> Manual Attendance</h6></div>
  <div class="card-body">
    <form method="post" class="row g-3">
      <?= csrf_field() ?>
      <div class="col-md-6"><label class="form-label">Student *</label><select name="student_id" class="form-select" required><option value="">--</option><?php foreach ($students as $s): ?><option value="<?= $s['id'] ?>"><?= e($s['name'].' ('.$s['student_id'].')') ?></option><?php endforeach; ?></select></div>
      <div class="col-md-6"><label class="form-label">Subject</label><select name="subject_id" class="form-select"><option value="">--</option><?php foreach ($subjects as $s): ?><option value="<?= $s['id'] ?>"><?= e($s['subject_name']) ?></option><?php endforeach; ?></select></div>
      <div class="col-md-6"><label class="form-label">Teacher</label><select name="teacher_id" class="form-select"><option value="">--</option><?php foreach ($teachers as $t): ?><option value="<?= $t['id'] ?>"><?= e($t['name']) ?></option><?php endforeach; ?></select></div>
      <div class="col-md-6"><label class="form-label">Status</label><select name="status" class="form-select"><option>Present</option><option>Late</option><option>Absent</option></select></div>
      <div class="col-md-6"><label class="form-label">Date</label><input type="date" name="date" class="form-control" value="<?= date('Y-m-d') ?>" required></div>
      <div class="col-md-6"><label class="form-label">Time</label><input type="time" name="time" class="form-control" value="<?= date('H:i') ?>" required></div>
      <div class="col-12"><button class="btn btn-primary"><i class="bi bi-save me-1"></i>Save Attendance</button></div>
    </form>
  </div>
</div>
<?php include __DIR__.'/../includes/footer.php'; ?>
