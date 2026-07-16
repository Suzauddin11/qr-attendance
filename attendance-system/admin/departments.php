<?php
$ROLE_REQUIRED='admin';
require_once __DIR__.'/../includes/auth.php';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    csrf_verify();
    $a=$_POST['action']??'';
    try {
        if ($a==='add') { $pdo->prepare('INSERT INTO departments (department_name) VALUES (?)')->execute([sanitize($_POST['department_name'])]); flash('success','Department added.'); }
        elseif ($a==='edit') { $pdo->prepare('UPDATE departments SET department_name=? WHERE id=?')->execute([sanitize($_POST['department_name']),(int)$_POST['id']]); flash('success','Updated.'); }
        elseif ($a==='delete') { $pdo->prepare('DELETE FROM departments WHERE id=?')->execute([(int)$_POST['id']]); flash('success','Deleted.'); }
    } catch (Exception $e){ flash('danger',$e->getMessage()); }
    redirect('departments.php');
}
$rows=$pdo->query('SELECT d.*, (SELECT COUNT(*) FROM students WHERE department_id=d.id) sc, (SELECT COUNT(*) FROM teachers WHERE department_id=d.id) tc FROM departments d ORDER BY d.id DESC')->fetchAll();
$page_title='Manage Departments';
include __DIR__.'/../includes/header.php';
?>
<div class="card panel">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h6 class="m-0 fw-bold">Departments (<?= count($rows) ?>)</h6>
    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addM"><i class="bi bi-plus-lg"></i> Add Department</button>
  </div>
  <div class="table-responsive"><table id="dtable" class="table table-hover align-middle mb-0">
    <thead class="table-light"><tr><th>#</th><th>Department Name</th><th>Students</th><th>Teachers</th><th>Actions</th></tr></thead>
    <tbody><?php foreach ($rows as $r): ?>
      <tr>
        <td><?= $r['id'] ?></td><td class="fw-semibold"><?= e($r['department_name']) ?></td>
        <td><span class="badge bg-primary-subtle text-primary"><?= $r['sc'] ?></span></td>
        <td><span class="badge bg-info-subtle text-info"><?= $r['tc'] ?></span></td>
        <td>
          <button class="btn btn-sm btn-outline-primary" onclick="editD(<?= $r['id'] ?>,'<?= e($r['department_name']) ?>')"><i class="bi bi-pencil"></i></button>
          <form method="post" class="d-inline" onsubmit="return confirmDelete(event)"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $r['id'] ?>"><button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form>
        </td>
      </tr>
    <?php endforeach; ?></tbody>
  </table></div>
</div>

<div class="modal fade" id="addM" tabindex="-1"><div class="modal-dialog"><div class="modal-content"><form method="post">
  <?= csrf_field() ?><input type="hidden" name="action" value="add">
  <div class="modal-header"><h5 class="modal-title">Add Department</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
  <div class="modal-body"><label class="form-label">Department Name *</label><input name="department_name" class="form-control" required></div>
  <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button><button class="btn btn-primary">Save</button></div>
</form></div></div></div>

<div class="modal fade" id="editM" tabindex="-1"><div class="modal-dialog"><div class="modal-content"><form method="post">
  <?= csrf_field() ?><input type="hidden" name="action" value="edit"><input type="hidden" name="id" id="ed_id">
  <div class="modal-header"><h5 class="modal-title">Edit Department</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
  <div class="modal-body"><label class="form-label">Department Name *</label><input name="department_name" id="ed_name" class="form-control" required></div>
  <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button><button class="btn btn-primary">Update</button></div>
</form></div></div></div>
<script>function editD(id,name){document.getElementById('ed_id').value=id;document.getElementById('ed_name').value=name;new bootstrap.Modal(document.getElementById('editM')).show();}</script>
<?php include __DIR__.'/../includes/footer.php'; ?>
