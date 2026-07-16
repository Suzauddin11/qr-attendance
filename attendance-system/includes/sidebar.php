<?php $role = current_role(); $base = '../'; ?>
<aside class="sidebar" id="sidebar">
  <div class="brand">
    <div class="brand-logo"><i class="bi bi-qr-code-scan"></i></div>
    <div class="brand-text">
      <div class="brand-title">QRAttend</div>
      <div class="brand-sub">Attendance System</div>
    </div>
  </div>
  <nav class="nav flex-column">
<?php if ($role === 'admin'): ?>
    <a class="nav-link <?= active('dashboard.php') ?>" href="<?= $base ?>admin/dashboard.php"><i class="bi bi-speedometer2"></i><span>Dashboard</span></a>
    <div class="nav-section">Manage</div>
    <a class="nav-link <?= active('students.php') ?>" href="<?= $base ?>admin/students.php"><i class="bi bi-mortarboard"></i><span>Students</span></a>
    <a class="nav-link <?= active('teachers.php') ?>" href="<?= $base ?>admin/teachers.php"><i class="bi bi-person-badge"></i><span>Teachers</span></a>
    <a class="nav-link <?= active('departments.php') ?>" href="<?= $base ?>admin/departments.php"><i class="bi bi-building"></i><span>Departments</span></a>
    <a class="nav-link <?= active('classes.php') ?>" href="<?= $base ?>admin/classes.php"><i class="bi bi-diagram-3"></i><span>Classes</span></a>
    <a class="nav-link <?= active('subjects.php') ?>" href="<?= $base ?>admin/subjects.php"><i class="bi bi-book"></i><span>Subjects</span></a>
    <div class="nav-section">Attendance</div>
    <a class="nav-link <?= active('attendance.php') ?>" href="<?= $base ?>admin/attendance.php"><i class="bi bi-check2-square"></i><span>View Attendance</span></a>
    <a class="nav-link <?= active('manual_attendance.php') ?>" href="<?= $base ?>admin/manual_attendance.php"><i class="bi bi-pencil-square"></i><span>Manual Entry</span></a>
    <a class="nav-link <?= active('reports.php') ?>" href="<?= $base ?>admin/reports.php"><i class="bi bi-file-earmark-bar-graph"></i><span>Reports</span></a>
    <a class="nav-link <?= active('qr_codes.php') ?>" href="<?= $base ?>admin/qr_codes.php"><i class="bi bi-qr-code"></i><span>QR Codes</span></a>
    <div class="nav-section">System</div>
    <a class="nav-link <?= active('backup.php') ?>" href="<?= $base ?>admin/backup.php"><i class="bi bi-hdd"></i><span>Backup</span></a>
<?php elseif ($role === 'teacher'): ?>
    <a class="nav-link <?= active('dashboard.php') ?>" href="<?= $base ?>teacher/dashboard.php"><i class="bi bi-speedometer2"></i><span>Dashboard</span></a>
    <a class="nav-link <?= active('take_attendance.php') ?>" href="<?= $base ?>teacher/take_attendance.php"><i class="bi bi-camera"></i><span>Take Attendance</span></a>
    <a class="nav-link <?= active('attendance_history.php') ?>" href="<?= $base ?>teacher/attendance_history.php"><i class="bi bi-clock-history"></i><span>Attendance History</span></a>
    <a class="nav-link <?= active('reports.php') ?>" href="<?= $base ?>teacher/reports.php"><i class="bi bi-file-earmark-bar-graph"></i><span>Reports</span></a>
<?php elseif ($role === 'student'): ?>
    <a class="nav-link <?= active('dashboard.php') ?>" href="<?= $base ?>student/dashboard.php"><i class="bi bi-speedometer2"></i><span>Dashboard</span></a>
    <a class="nav-link <?= active('profile.php') ?>" href="<?= $base ?>student/profile.php"><i class="bi bi-person-circle"></i><span>Profile</span></a>
    <a class="nav-link <?= active('qr_code.php') ?>" href="<?= $base ?>student/qr_code.php"><i class="bi bi-qr-code"></i><span>My QR Code</span></a>
    <a class="nav-link <?= active('attendance_history.php') ?>" href="<?= $base ?>student/attendance_history.php"><i class="bi bi-clock-history"></i><span>My Attendance</span></a>
<?php endif; ?>
    <div class="mt-auto p-3 small text-muted">© <?= date('Y') ?> QRAttend</div>
  </nav>
</aside>
