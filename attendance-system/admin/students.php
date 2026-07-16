<?php
$ROLE_REQUIRED = 'admin';
require_once __DIR__ . '/../includes/auth.php';

// Handle Add/Edit/Delete
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $action = $_POST['action'] ?? '';
    try {
        if ($action === 'add' || $action === 'edit') {
            $sid   = sanitize($_POST['student_id']);
            $name  = sanitize($_POST['name']);
            $email = sanitize($_POST['email']);
            $phone = sanitize($_POST['phone']);
            $dept  = $_POST['department_id'] ?: null;
            $cls   = $_POST['class_id'] ?: null;
            $sem   = $_POST['semester'] ?: null;

            if ($action === 'add') {
                $pass  = password_hash($_POST['password'] ?: 'student123', PASSWORD_BCRYPT);
                $qr    = qr_generate_token($sid);
                $stmt = $pdo->prepare('INSERT INTO students (student_id,name,email,phone,department_id,class_id,semester,qr_code,password) VALUES (?,?,?,?,?,?,?,?,?)');
                $stmt->execute([$sid,$name,$email,$phone,$dept,$cls,$sem,$qr,$pass]);
                flash('success','Student added successfully.');
            } else {
                $id = (int)$_POST['id'];
                if (!empty($_POST['password'])) {
                    $pass = password_hash($_POST['password'], PASSWORD_BCRYPT);
                    $pdo->prepare('UPDATE students SET student_id=?,name=?,email=?,phone=?,department_id=?,class_id=?,semester=?,password=? WHERE id=?')
                        ->execute([$sid,$name,$email,$phone,$dept,$cls,$sem,$pass,$id]);
                } else {
                    $pdo->prepare('UPDATE students SET student_id=?,name=?,email=?,phone=?,department_id=?,class_id=?,semester=? WHERE id=?')
                        ->execute([$sid,$name,$email,$phone,$dept,$cls,$sem,$id]);
                }
                flash('success','Student updated successfully.');
            }
        } elseif ($action === 'regen_qr') {
            $id = (int)$_POST['id'];
            $sid = $pdo->query('SELECT student_id FROM students WHERE id='.$id)->fetchColumn();
            $qr = qr_generate_token($sid);
            $pdo->prepare('UPDATE students SET qr_code=? WHERE id=?')->execute([$qr,$id]);
            flash('success','QR code regenerated.');
        } elseif ($action === 'delete') {
            $pdo->prepare('DELETE FROM students WHERE id=?')->execute([(int)$_POST['id']]);
            flash('success','Student deleted.');
        }
    } catch (Exception $e) { flash('danger','Error: '.$e->getMessage()); }
    redirect('students.php');
}

$depts = $pdo->query('SELECT id,department_name FROM departments ORDER BY department_name')->fetchAll();
$classes = $pdo->query('SELECT id,class_name FROM classes ORDER BY class_name')->fetchAll();
$students = $pdo->query('SELECT s.*, d.department_name, c.class_name FROM students s LEFT JOIN departments d ON d.id=s.department_id LEFT JOIN classes c ON c.id=s.class_id ORDER BY s.id DESC')->fetchAll();

$page_title = 'Manage Students';
include __DIR__ . '/../includes/header.php';
?>

<div class="card panel">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h6 class="m-0 fw-bold">All Students (<?= count($students) ?>)</h6>
    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addModal"><i class="bi bi-plus-lg"></i> Add Student</button>
  </div>
  <div class="table-responsive">
    <table id="dtable" class="table table-hover align-middle mb-0">
      <thead class="table-light"><tr><th>ID</th><th>Name</th><th>Email</th><th>Dept</th><th>Class</th><th>Sem</th><th>Actions</th></tr></thead>
      <tbody>
      <?php foreach ($students as $s): ?>
        <tr>
          <td class="fw-semibold"><?= e($s['student_id']) ?></td>
          <td><?= e($s['name']) ?><small class="d-block text-muted"><?= e($s['phone']) ?></small></td>
          <td><?= e($s['email']) ?></td>
          <td><?= e($s['department_name'] ?? '-') ?></td>
          <td><?= e($s['class_name'] ?? '-') ?></td>
          <td><?= e($s['semester']) ?></td>
          <td>
            <button class="btn btn-sm btn-outline-primary" onclick='editStudent(<?= json_encode($s, JSON_HEX_APOS|JSON_HEX_QUOT) ?>)' title="Edit"><i class="bi bi-pencil"></i></button>
            <form method="post" class="d-inline" onsubmit="return confirmDelete(event)">
              <?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $s['id'] ?>">
              <button class="btn btn-sm btn-outline-danger" title="Delete"><i class="bi bi-trash"></i></button>
            </form>
            <form method="post" class="d-inline">
              <?= csrf_field() ?><input type="hidden" name="action" value="regen_qr"><input type="hidden" name="id" value="<?= $s['id'] ?>">
              <button class="btn btn-sm btn-outline-warning" title="Regenerate QR"><i class="bi bi-arrow-repeat"></i></button>
            </form>
            <a class="btn btn-sm btn-outline-success" href="qr_codes.php?student=<?= $s['id'] ?>" title="View QR"><i class="bi bi-qr-code"></i></a>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addModal" tabindex="-1"><div class="modal-dialog modal-lg"><div class="modal-content">
  <form method="post">
    <?= csrf_field() ?><input type="hidden" name="action" value="add">
    <div class="modal-header"><h5 class="modal-title"><i class="bi bi-plus-circle me-2"></i>Add Student</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body">
      <div class="row g-3">
        <div class="col-md-6"><label class="form-label">Student ID *</label><input name="student_id" class="form-control" required></div>
        <div class="col-md-6"><label class="form-label">Full Name *</label><input name="name" class="form-control" required></div>
        <div class="col-md-6"><label class="form-label">Email *</label><input type="email" name="email" class="form-control" required></div>
        <div class="col-md-6"><label class="form-label">Phone</label><input name="phone" class="form-control"></div>
        <div class="col-md-4"><label class="form-label">Department</label>
          <select name="department_id" class="form-select"><option value="">--</option><?php foreach ($depts as $d): ?><option value="<?= $d['id'] ?>"><?= e($d['department_name']) ?></option><?php endforeach; ?></select>
        </div>
        <div class="col-md-4"><label class="form-label">Class</label>
          <select name="class_id" class="form-select"><option value="">--</option><?php foreach ($classes as $c): ?><option value="<?= $c['id'] ?>"><?= e($c['class_name']) ?></option><?php endforeach; ?></select>
        </div>
        <div class="col-md-4"><label class="form-label">Semester</label><input type="number" name="semester" min="1" max="12" class="form-control"></div>
        <div class="col-md-6"><label class="form-label">Password</label><input name="password" class="form-control" placeholder="Default: student123"></div>
      </div>
    </div>
    <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button><button class="btn btn-primary">Save Student</button></div>
  </form>
</div></div></div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1"><div class="modal-dialog modal-lg"><div class="modal-content">
  <form method="post">
    <?= csrf_field() ?><input type="hidden" name="action" value="edit"><input type="hidden" name="id" id="e_id">
    <div class="modal-header"><h5 class="modal-title"><i class="bi bi-pencil me-2"></i>Edit Student</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body">
      <div class="row g-3">
        <div class="col-md-6"><label class="form-label">Student ID *</label><input name="student_id" id="e_sid" class="form-control" required></div>
        <div class="col-md-6"><label class="form-label">Full Name *</label><input name="name" id="e_name" class="form-control" required></div>
        <div class="col-md-6"><label class="form-label">Email *</label><input type="email" name="email" id="e_email" class="form-control" required></div>
        <div class="col-md-6"><label class="form-label">Phone</label><input name="phone" id="e_phone" class="form-control"></div>
        <div class="col-md-4"><label class="form-label">Department</label>
          <select name="department_id" id="e_dept" class="form-select"><option value="">--</option><?php foreach ($depts as $d): ?><option value="<?= $d['id'] ?>"><?= e($d['department_name']) ?></option><?php endforeach; ?></select>
        </div>
        <div class="col-md-4"><label class="form-label">Class</label>
          <select name="class_id" id="e_class" class="form-select"><option value="">--</option><?php foreach ($classes as $c): ?><option value="<?= $c['id'] ?>"><?= e($c['class_name']) ?></option><?php endforeach; ?></select>
        </div>
        <div class="col-md-4"><label class="form-label">Semester</label><input type="number" name="semester" id="e_sem" class="form-control"></div>
        <div class="col-md-6"><label class="form-label">New Password (optional)</label><input name="password" class="form-control" placeholder="Leave blank to keep unchanged"></div>
      </div>
    </div>
    <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button><button class="btn btn-primary">Update</button></div>
  </form>
</div></div></div>

<script>
function editStudent(s){
  document.getElementById('e_id').value=s.id;
  document.getElementById('e_sid').value=s.student_id;
  document.getElementById('e_name').value=s.name;
  document.getElementById('e_email').value=s.email;
  document.getElementById('e_phone').value=s.phone||'';
  document.getElementById('e_dept').value=s.department_id||'';
  document.getElementById('e_class').value=s.class_id||'';
  document.getElementById('e_sem').value=s.semester||'';
  new bootstrap.Modal(document.getElementById('editModal')).show();
}
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
