<?php
$ROLE_REQUIRED='student';
require_once __DIR__.'/../includes/auth.php';
$sid = $_SESSION['user']['id'];
$stu = $pdo->prepare('SELECT * FROM students WHERE id=?'); $stu->execute([$sid]); $stu = $stu->fetch();
if (empty($stu['qr_code'])) {
    $t = qr_generate_token($stu['student_id']);
    $pdo->prepare('UPDATE students SET qr_code=? WHERE id=?')->execute([$t,$sid]); $stu['qr_code']=$t;
}
$page_title='My QR Code';
include __DIR__.'/../includes/header.php';
?>
<div class="card panel" style="max-width:520px;margin:0 auto">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h6 class="m-0 fw-bold">Your Attendance QR Code</h6>
    <div>
      <button class="btn btn-outline-primary btn-sm" onclick="downloadQR()"><i class="bi bi-download"></i> Download</button>
      <button class="btn btn-outline-secondary btn-sm" onclick="window.print()"><i class="bi bi-printer"></i> Print</button>
    </div>
  </div>
  <div class="card-body text-center">
    <div class="qr-card mx-auto" id="qr-print">
      <div class="qr-brand"><i class="bi bi-qr-code-scan"></i> QRAttend</div>
      <div id="qrbox" class="my-3"></div>
      <h5 class="fw-bold mb-0"><?= e($stu['name']) ?></h5>
      <div class="text-muted"><?= e($stu['student_id']) ?></div>
      <div class="small mt-2"><?= e($stu['email']) ?></div>
    </div>
    <div class="alert alert-info mt-3 text-start small"><i class="bi bi-info-circle me-1"></i> Show this QR to your teacher during class to be marked present. Do NOT share it — tokens are signed and unique to you.</div>
  </div>
</div>
<script>
const qrToken = <?= json_encode($stu['qr_code']) ?>;
document.addEventListener('DOMContentLoaded',()=>{ new QRCode(document.getElementById('qrbox'), { text: qrToken, width: 280, height: 280, correctLevel: QRCode.CorrectLevel.H }); });
function downloadQR(){ const c=document.querySelector('#qrbox canvas'); const a=document.createElement('a'); a.download='MyQR_<?= e($stu['student_id']) ?>.png'; a.href=c.toDataURL('image/png'); a.click(); }
</script>
<?php include __DIR__.'/../includes/footer.php'; ?>
