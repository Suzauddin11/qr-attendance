<?php
$ROLE_REQUIRED = 'admin';
require_once __DIR__ . '/../includes/auth.php';

if ($_SERVER['REQUEST_METHOD']==='POST') {
    csrf_verify();
    $a = $_POST['action'] ?? '';
    try {
        if ($a==='add' || $a==='edit') {
            $tid=sanitize($_POST['teacher_id']); $name=sanitize($_POST['name']);
            $email=sanitize($_POST['email']); $phone=sanitize($_POST['phone']);
            $dept=$_POST['department_id']?:null;
            if ($a==='add') {
                $pass=password_hash($_POST['password']?:'teacher123', PASSWORD_BCRYPT);
                $pdo->prepare('INSERT INTO teachers (teacher_id,name,email,phone,department_id,password) VALUES (?,?,?,?,?,?)')
                    ->execute([$tid,$name,$email,$phone,$dept,$pass]);
                flash('success','Teacher added.');
            } else {
                $id=(int)$_POST['id'];
                if (!empty($_POST['password'])) {
                    $pass=password_hash($_POST['password'], PASSWORD_BCRYPT);
                    $pdo->prepare('UPDATE teachers SET teacher_id=?,name=?,email=?,phone=?,department_id=?,password=? WHERE id=?')
                        ->execute([$tid,$name,$email,$phone,$dept,$pass,$id]);
                } else {
                    $pdo->prepare('UPDATE teachers SET teacher_id=?,name=?,email=?,phone=?,department_id=? WHERE id=?')
                        ->execute([$tid,$name,$email,$phone,$dept,$id]);
                }
                flash('success','Teacher updated.');
            }
        } elseif ($a==='delete') {
            $pdo->prepare('DELETE FROM teachers WHERE id=?')->execute([(int)$_POST['id']]);
            flash('success','Teacher deleted.');
        }
    } catch (Exception $e) { flash('danger','Error: '.$e->getMessage()); }
    redirect('teachers.php');
}

$depts=$pdo->query('SELECT id,department_name FROM departments ORDER BY department_name')->fetchAll();
$rows=$pdo->query('SELECT t.*, d.department_name FROM teachers t LEFT JOIN departments d ON d.id=t.department_id ORDER BY t.id DESC')->fetchAll();
$page_title='Manage Teachers';
include __DIR__.'/../includes/header.php';
?>
<div class="card panel">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h6 class="m-0 fw-bold">All Teachers (<?= count($rows) ?>)</h6>
    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addM"><i class="bi bi-plus-lg"></i> Add Teacher</button>
  </div>
  <div class="table-responsive"><table id="dtable" class="table table-hover align-middle mb-0">
    <thead class="table-light"><tr><th>Teacher ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Department</th><th>Actions</th></tr></thead>
    <tbody><?php foreach ($rows as $r): ?>
      <tr>
        <td class="fw-semibold"><?= e($r['teacher_id']) ?></td>
        <td><?= e($r['name']) ?></td>
        <td><?= e($r['email']) ?></td>
        <td><?= e($r['phone']) ?></td>
        <td><?= e($r['department_name'] ?? '-') ?></td>
        <td>
          <button class="btn btn-sm btn-outline-primary" onclick='editT(<?= json_encode($r, JSON_HEX_APOS|JSON_HEX_QUOT) ?>)'><i class="bi bi-pencil"></i></button>
          <form method="post" class="d-inline" onsubmit="return confirmDelete(event)"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $r['id'] ?>"><button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form>
        </td>
      </tr>
    <?php endforeach; ?></tbody>
  </table></div>
</div>

<div class="modal fade" id="addM" tabindex="-1"><div class="modal-dialog"><div class="modal-content"><form method="post">
  <?= csrf_field() ?><input type="hidden" name="action" value="add">
  <div class="modal-header"><h5 class="modal-title">Add Teacher</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
  <div class="modal-body row g-3">
    <div class="col-md-6"><label class="form-label">Teacher ID *</label><input name="teacher_id" class="form-control" required></div>
    <div class="col-md-6"><label class="form-label">Name *</label><input name="name" class="form-control" required></div>
    <div class="col-md-6"><label class="form-label">Email *</label><input type="email" name="email" class="form-control" required></div>
    <div class="col-md-6"><label class="form-label">Phone</label><input name="phone" class="form-control"></div>
    <div class="col-md-6"><label class="form-label">Department</label><select name="department_id" class="form-select"><option value="">--</option><?php foreach ($depts as $d): ?><option value="<?= $d['id'] ?>"><?= e($d['department_name']) ?></option><?php endforeach; ?></select></div>
    <div class="col-md-6"><label class="form-label">Password</label><input name="password" class="form-control" placeholder="Default: teacher123"></div>
  </div>
  <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button><button class="btn btn-primary">Save</button></div>
</form></div></div></div>

<div class="modal fade" id="editM" tabindex="-1"><div class="modal-dialog"><div class="modal-content"><form method="post">
  <?= csrf_field() ?><input type="hidden" name="action" value="edit"><input type="hidden" name="id" id="et_id">
  <div class="modal-header"><h5 class="modal-title">Edit Teacher</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
  <div class="modal-body row g-3">
    <div class="col-md-6"><label class="form-label">Teacher ID *</label><input name="teacher_id" id="et_tid" class="form-control" required></div>
    <div class="col-md-6"><label class="form-label">Name *</label><input name="name" id="et_name" class="form-control" required></div>
    <div class="col-md-6"><label class="form-label">Email *</label><input type="email" name="email" id="et_email" class="form-control" required></div>
    <div class="col-md-6"><label class="form-label">Phone</label><input name="phone" id="et_phone" class="form-control"></div>
    <div class="col-md-6"><label class="form-label">Department</label><select name="department_id" id="et_dept" class="form-select"><option value="">--</option><?php foreach ($depts as $d): ?><option value="<?= $d['id'] ?>"><?= e($d['department_name']) ?></option><?php endforeach; ?></select></div>
    <div class="col-md-6"><label class="form-label">New Password</label><input name="password" class="form-control" placeholder="Leave blank"></div>
  </div>
  <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button><button class="btn btn-primary">Update</button></div>
</form></div></div></div>

<script>
function editT(r){document.getElementById('et_id').value=r.id;document.getElementById('et_tid').value=r.teacher_id;document.getElementById('et_name').value=r.name;document.getElementById('et_email').value=r.email;document.getElementById('et_phone').value=r.phone||'';document.getElementById('et_dept').value=r.department_id||'';new bootstrap.Modal(document.getElementById('editM')).show();}
</script>
<?php include __DIR__.'/../includes/footer.php'; ?>
