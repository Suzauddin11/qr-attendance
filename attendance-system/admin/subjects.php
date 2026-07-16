<?php
$ROLE_REQUIRED='admin';
require_once __DIR__.'/../includes/auth.php';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    csrf_verify(); $a=$_POST['action']??'';
    try {
        if ($a==='add') $pdo->prepare('INSERT INTO subjects (subject_code,subject_name,department_id,teacher_id) VALUES (?,?,?,?)')
            ->execute([sanitize($_POST['subject_code']),sanitize($_POST['subject_name']),$_POST['department_id']?:null,$_POST['teacher_id']?:null]);
        elseif ($a==='edit') $pdo->prepare('UPDATE subjects SET subject_code=?,subject_name=?,department_id=?,teacher_id=? WHERE id=?')
            ->execute([sanitize($_POST['subject_code']),sanitize($_POST['subject_name']),$_POST['department_id']?:null,$_POST['teacher_id']?:null,(int)$_POST['id']]);
        elseif ($a==='delete') $pdo->prepare('DELETE FROM subjects WHERE id=?')->execute([(int)$_POST['id']]);
        flash('success','Saved.');
    } catch (Exception $e){ flash('danger',$e->getMessage()); }
    redirect('subjects.php');
}
$depts=$pdo->query('SELECT id,department_name FROM departments ORDER BY department_name')->fetchAll();
$teachers=$pdo->query('SELECT id,name,teacher_id FROM teachers ORDER BY name')->fetchAll();
$rows=$pdo->query('SELECT s.*, d.department_name, t.name AS tname FROM subjects s LEFT JOIN departments d ON d.id=s.department_id LEFT JOIN teachers t ON t.id=s.teacher_id ORDER BY s.id DESC')->fetchAll();
$page_title='Manage Subjects';
include __DIR__.'/../includes/header.php';
?>
<div class="card panel">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h6 class="m-0 fw-bold">Subjects (<?= count($rows) ?>)</h6>
    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addM"><i class="bi bi-plus-lg"></i> Add Subject</button>
  </div>
  <div class="table-responsive"><table id="dtable" class="table table-hover align-middle mb-0">
    <thead class="table-light"><tr><th>Code</th><th>Subject Name</th><th>Department</th><th>Assigned Teacher</th><th>Actions</th></tr></thead>
    <tbody><?php foreach ($rows as $r): ?><tr>
      <td class="fw-semibold"><?= e($r['subject_code']) ?></td><td><?= e($r['subject_name']) ?></td>
      <td><?= e($r['department_name']??'-') ?></td><td><?= e($r['tname']??'-') ?></td>
      <td>
        <button class="btn btn-sm btn-outline-primary" onclick='editS(<?= json_encode($r, JSON_HEX_APOS|JSON_HEX_QUOT) ?>)'><i class="bi bi-pencil"></i></button>
        <form method="post" class="d-inline" onsubmit="return confirmDelete(event)"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $r['id'] ?>"><button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form>
      </td>
    </tr><?php endforeach; ?></tbody>
  </table></div>
</div>

<div class="modal fade" id="addM" tabindex="-1"><div class="modal-dialog"><div class="modal-content"><form method="post">
  <?= csrf_field() ?><input type="hidden" name="action" value="add">
  <div class="modal-header"><h5 class="modal-title">Add Subject</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
  <div class="modal-body row g-3">
    <div class="col-md-4"><label class="form-label">Subject Code *</label><input name="subject_code" class="form-control" required></div>
    <div class="col-md-8"><label class="form-label">Subject Name *</label><input name="subject_name" class="form-control" required></div>
    <div class="col-md-6"><label class="form-label">Department</label><select name="department_id" class="form-select"><option value="">--</option><?php foreach ($depts as $d): ?><option value="<?= $d['id'] ?>"><?= e($d['department_name']) ?></option><?php endforeach; ?></select></div>
    <div class="col-md-6"><label class="form-label">Assigned Teacher</label><select name="teacher_id" class="form-select"><option value="">--</option><?php foreach ($teachers as $t): ?><option value="<?= $t['id'] ?>"><?= e($t['name'].' ('.$t['teacher_id'].')') ?></option><?php endforeach; ?></select></div>
  </div>
  <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button><button class="btn btn-primary">Save</button></div>
</form></div></div></div>

<div class="modal fade" id="editM" tabindex="-1"><div class="modal-dialog"><div class="modal-content"><form method="post">
  <?= csrf_field() ?><input type="hidden" name="action" value="edit"><input type="hidden" name="id" id="es_id">
  <div class="modal-header"><h5 class="modal-title">Edit Subject</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
  <div class="modal-body row g-3">
    <div class="col-md-4"><label class="form-label">Code *</label><input name="subject_code" id="es_code" class="form-control" required></div>
    <div class="col-md-8"><label class="form-label">Name *</label><input name="subject_name" id="es_name" class="form-control" required></div>
    <div class="col-md-6"><label class="form-label">Department</label><select name="department_id" id="es_dept" class="form-select"><option value="">--</option><?php foreach ($depts as $d): ?><option value="<?= $d['id'] ?>"><?= e($d['department_name']) ?></option><?php endforeach; ?></select></div>
    <div class="col-md-6"><label class="form-label">Teacher</label><select name="teacher_id" id="es_teacher" class="form-select"><option value="">--</option><?php foreach ($teachers as $t): ?><option value="<?= $t['id'] ?>"><?= e($t['name'].' ('.$t['teacher_id'].')') ?></option><?php endforeach; ?></select></div>
  </div>
  <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button><button class="btn btn-primary">Update</button></div>
</form></div></div></div>
<script>function editS(r){document.getElementById('es_id').value=r.id;document.getElementById('es_code').value=r.subject_code;document.getElementById('es_name').value=r.subject_name;document.getElementById('es_dept').value=r.department_id||'';document.getElementById('es_teacher').value=r.teacher_id||'';new bootstrap.Modal(document.getElementById('editM')).show();}</script>
<?php include __DIR__.'/../includes/footer.php'; ?>
