<?php
$ROLE_REQUIRED='admin';
require_once __DIR__.'/../includes/auth.php';

$sel = $_GET['student'] ?? '';
$students = $pdo->query('SELECT s.id,s.student_id,s.name,s.email,s.qr_code, d.department_name, c.class_name FROM students s LEFT JOIN departments d ON d.id=s.department_id LEFT JOIN classes c ON c.id=s.class_id ORDER BY s.name')->fetchAll();
$page_title = 'Student QR Codes';
include __DIR__.'/../includes/header.php';
?>
<div class="row g-3">
  <div class="col-lg-4">
    <div class="card panel">
      <div class="card-header"><h6 class="m-0 fw-bold">Select Student</h6></div>
      <div class="card-body p-2">
        <input class="form-control mb-2" id="qrsearch" placeholder="Search...">
        <div class="qr-list">
        <?php foreach ($students as $s): ?>
          <a href="?student=<?= $s['id'] ?>" class="qr-list-item <?= $sel==$s['id']?'active':'' ?>">
            <div class="avatar"><?= strtoupper(substr($s['name'],0,1)) ?></div>
            <div><div class="fw-semibold"><?= e($s['name']) ?></div><small class="text-muted"><?= e($s['student_id']) ?> · <?= e($s['department_name']??'-') ?></small></div>
          </a>
        <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
  <div class="col-lg-8">
    <?php if ($sel):
      $stmt=$pdo->prepare('SELECT s.*, d.department_name, c.class_name FROM students s LEFT JOIN departments d ON d.id=s.department_id LEFT JOIN classes c ON c.id=s.class_id WHERE s.id=?');
      $stmt->execute([$sel]); $st=$stmt->fetch();
      if ($st): if (empty($st['qr_code'])) { $t=qr_generate_token($st['student_id']); $pdo->prepare('UPDATE students SET qr_code=? WHERE id=?')->execute([$t,$st['id']]); $st['qr_code']=$t; }
    ?>
    <div class="card panel">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="m-0 fw-bold">QR Code – <?= e($st['name']) ?></h6>
        <div><button class="btn btn-outline-primary btn-sm" onclick="downloadQR('<?= e($st['student_id']) ?>')"><i class="bi bi-download"></i> Download PNG</button>
        <button class="btn btn-outline-secondary btn-sm" onclick="window.print()"><i class="bi bi-printer"></i> Print</button></div>
      </div>
      <div class="card-body text-center">
        <div class="qr-card mx-auto" id="qr-print">
          <div class="qr-brand"><i class="bi bi-qr-code-scan"></i> QRAttend</div>
          <div id="qrbox" class="my-3"></div>
          <h5 class="fw-bold mb-0"><?= e($st['name']) ?></h5>
          <div class="text-muted"><?= e($st['student_id']) ?></div>
          <div class="small mt-2"><?= e($st['department_name']??'-') ?> · <?= e($st['class_name']??'-') ?> · Sem <?= e($st['semester']) ?></div>
        </div>
        <div class="mt-3 small text-muted">Token: <code><?= e($st['qr_code']) ?></code></div>
        <form method="post" action="students.php" class="mt-2"><?= csrf_field() ?><input type="hidden" name="action" value="regen_qr"><input type="hidden" name="id" value="<?= $st['id'] ?>"><button class="btn btn-warning btn-sm"><i class="bi bi-arrow-repeat"></i> Regenerate QR</button></form>
      </div>
    </div>
    <script>
      const qrToken = <?= json_encode($st['qr_code']) ?>;
      const qrLabel = <?= json_encode($st['student_id'].' - '.$st['name']) ?>;
      document.addEventListener('DOMContentLoaded',()=>{
        new QRCode(document.getElementById('qrbox'), { text: qrToken, width: 260, height: 260, correctLevel: QRCode.CorrectLevel.H });
      });
      function downloadQR(sid){
        const canvas = document.querySelector('#qrbox canvas');
        const link = document.createElement('a');
        link.download = 'QR_'+sid+'.png';
        link.href = canvas.toDataURL('image/png');
        link.click();
      }
    </script>
    <?php endif; else: ?>
      <div class="card panel"><div class="card-body text-center p-5"><i class="bi bi-qr-code display-1 text-muted"></i><h5 class="mt-3">Select a student</h5><p class="text-muted">Choose a student from the list to view their QR code.</p></div></div>
    <?php endif; ?>
  </div>
</div>
<script>
document.getElementById('qrsearch').addEventListener('input',function(){const q=this.value.toLowerCase();document.querySelectorAll('.qr-list-item').forEach(el=>{el.style.display=el.innerText.toLowerCase().includes(q)?'':'none';});});
</script>
<?php include __DIR__.'/../includes/footer.php'; ?>
