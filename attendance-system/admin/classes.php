<?php
$ROLE_REQUIRED='admin';
require_once __DIR__.'/../includes/auth.php';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    csrf_verify(); $a=$_POST['action']??'';
    try {
        if ($a==='add') $pdo->prepare('INSERT INTO classes (class_name, department_id) VALUES (?,?)')->execute([sanitize($_POST['class_name']), $_POST['department_id']?:null]);
        elseif ($a==='edit') $pdo->prepare('UPDATE classes SET class_name=?, department_id=? WHERE id=?')->execute([sanitize($_POST['class_name']),$_POST['department_id']?:null,(int)$_POST['id']]);
        elseif ($a==='delete') $pdo->prepare('DELETE FROM classes WHERE id=?')->execute([(int)$_POST['id']]);
        flash('success','Saved.');
    } catch (Exception $e){ flash('danger',$e->getMessage()); }
    redirect('classes.php');
}
$depts=$pdo->query('SELECT id,department_name FROM departments ORDER BY department_name')->fetchAll();
$rows=$pdo->query('SELECT c.*, d.department_name, (SELECT COUNT(*) FROM students WHERE class_id=c.id) sc FROM classes c LEFT JOIN departments d ON d.id=c.department_id ORDER BY c.id DESC')->fetchAll();
$page_title='Manage Classes';
include __DIR__.'/../includes/header.php';
?>
<div class="card panel">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h6 class="m-0 fw-bold">Classes (<?= count($rows) ?>)</h6>
    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addM"><i class="bi bi-plus-lg"></i> Add Class</button>
  </div>
  <div class="table-responsive"><table id="dtable" class="table table-hover align-middle mb-0">
    <thead class="table-light"><tr><th>#</th><th>Class</th><th>Department</th><th>Students</th><th>Actions</th></tr></thead>
    <tbody><?php foreach ($rows as $r): ?><tr>
      <td><?= $r['id'] ?></td><td class="fw-semibold"><?= e($r['class_name']) ?></td>
      <td><?= e($r['department_name']??'-') ?></td>
      <td><span class="badge bg-primary-subtle text-primary"><?= $r['sc'] ?></span></td>
      <td>
        <button class="btn btn-sm btn-outline-primary" onclick='editC(<?= json_encode($r, JSON_HEX_APOS|JSON_HEX_QUOT) ?>)'><i class="bi bi-pencil"></i></button>
        <form method="post" class="d-inline" onsubmit="return confirmDelete(event)"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $r['id'] ?>"><button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form>
      </td>
    </tr><?php endforeach; ?></tbody>
  </table></div>
</div>

<div class="modal fade" id="addM" tabindex="-1"><div class="modal-dialog"><div class="modal-content"><form method="post">
  <?= csrf_field() ?><input type="hidden" name="action" value="add">
  <div class="modal-header"><h5 class="modal-title">Add Class</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
  <div class="modal-body row g-3">
    <div class="col-md-6"><label class="form-label">Class Name *</label><input name="class_name" class="form-control" required></div>
    <div class="col-md-6"><label class="form-label">Department</label><select name="department_id" class="form-select"><option value="">--</option><?php foreach ($depts as $d): ?><option value="<?= $d['id'] ?>"><?= e($d['department_name']) ?></option><?php endforeach; ?></select></div>
  </div>
  <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button><button class="btn btn-primary">Save</button></div>
</form></div></div></div>

<div class="modal fade" id="editM" tabindex="-1"><div class="modal-dialog"><div class="modal-content"><form method="post">
  <?= csrf_field() ?><input type="hidden" name="action" value="edit"><input type="hidden" name="id" id="ec_id">
  <div class="modal-header"><h5 class="modal-title">Edit Class</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
  <div class="modal-body row g-3">
    <div class="col-md-6"><label class="form-label">Class Name *</label><input name="class_name" id="ec_name" class="form-control" required></div>
    <div class="col-md-6"><label class="form-label">Department</label><select name="department_id" id="ec_dept" class="form-select"><option value="">--</option><?php foreach ($depts as $d): ?><option value="<?= $d['id'] ?>"><?= e($d['department_name']) ?></option><?php endforeach; ?></select></div>
  </div>
  <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button><button class="btn btn-primary">Update</button></div>
</form></div></div></div>
<script>function editC(r){document.getElementById('ec_id').value=r.id;document.getElementById('ec_name').value=r.class_name;document.getElementById('ec_dept').value=r.department_id||'';new bootstrap.Modal(document.getElementById('editM')).show();}</script>
<?php include __DIR__.'/../includes/footer.php'; ?>
