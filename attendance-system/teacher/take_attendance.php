<?php
$ROLE_REQUIRED='teacher';
require_once __DIR__.'/../includes/auth.php';

$my_id = $_SESSION['user']['id'];
$subjects = $pdo->prepare('SELECT id, subject_code, subject_name FROM subjects WHERE teacher_id=? ORDER BY subject_name');
$subjects->execute([$my_id]); $subjects = $subjects->fetchAll();
if (!$subjects) { $subjects = $pdo->query('SELECT id, subject_code, subject_name FROM subjects ORDER BY subject_name')->fetchAll(); }
$classes  = $pdo->query('SELECT id, class_name FROM classes ORDER BY class_name')->fetchAll();

$page_title='Take Attendance';
include __DIR__.'/../includes/header.php';
?>
<div class="row g-3">
  <div class="col-lg-4">
    <div class="card panel">
      <div class="card-header"><h6 class="m-0 fw-bold"><i class="bi bi-gear me-1"></i> Session Setup</h6></div>
      <div class="card-body">
        <div class="mb-3"><label class="form-label">Subject *</label><select id="subject_id" class="form-select"><option value="">-- Select subject --</option><?php foreach ($subjects as $s): ?><option value="<?= $s['id'] ?>"><?= e($s['subject_name'].' ('.$s['subject_code'].')') ?></option><?php endforeach; ?></select></div>
        <div class="mb-3"><label class="form-label">Class (optional)</label><select id="class_id" class="form-select"><option value="">Any</option><?php foreach ($classes as $c): ?><option value="<?= $c['id'] ?>"><?= e($c['class_name']) ?></option><?php endforeach; ?></select></div>
        <div class="mb-3"><label class="form-label">Camera</label><select id="cam-select" class="form-select"></select></div>
        <div class="d-flex gap-2">
          <button id="btn-start" class="btn btn-primary w-100"><i class="bi bi-play-circle me-1"></i>Start Scanner</button>
          <button id="btn-stop" class="btn btn-outline-danger w-100 d-none"><i class="bi bi-stop-circle me-1"></i>Stop</button>
        </div>
        <hr>
        <div class="session-stats">
          <div class="d-flex justify-content-between"><span>Marked this session:</span><strong id="stat-count">0</strong></div>
          <div class="d-flex justify-content-between"><span>Duplicates blocked:</span><strong id="stat-dup">0</strong></div>
          <div class="d-flex justify-content-between"><span>Invalid QRs:</span><strong id="stat-invalid">0</strong></div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="card panel">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="m-0 fw-bold"><i class="bi bi-camera me-1"></i> Scanner</h6>
        <span id="scanner-status" class="badge bg-secondary">Idle</span>
      </div>
      <div class="card-body p-2">
        <div id="reader" class="scanner-frame"></div>
        <div id="scanner-info" class="text-center text-muted p-3 small">Select a subject and click <strong>Start Scanner</strong>.</div>
      </div>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="card panel h-100">
      <div class="card-header"><h6 class="m-0 fw-bold"><i class="bi bi-check2-all me-1"></i> Marked Students</h6></div>
      <div class="card-body p-2" style="max-height:520px;overflow:auto"><ul id="marked-list" class="list-unstyled m-0"><li class="text-muted small text-center p-3">No scans yet.</li></ul></div>
    </div>
  </div>
</div>

<script>
let html5QrCode = null; let scanning = false; let cameras = []; let stats={ok:0,dup:0,invalid:0}; let scannedSet = new Set();
const csrf = <?= json_encode(csrf_token()) ?>;

function updateStats(){ document.getElementById('stat-count').textContent=stats.ok; document.getElementById('stat-dup').textContent=stats.dup; document.getElementById('stat-invalid').textContent=stats.invalid; }

Html5Qrcode.getCameras().then(devs => {
  cameras = devs;
  const sel = document.getElementById('cam-select');
  sel.innerHTML = devs.map((d,i)=>`<option value="${d.id}">${d.label||'Camera '+(i+1)}</option>`).join('') || '<option>No camera found</option>';
}).catch(err => { document.getElementById('cam-select').innerHTML='<option>No camera permission</option>'; });

document.getElementById('btn-start').addEventListener('click', startScan);
document.getElementById('btn-stop').addEventListener('click', stopScan);

async function startScan(){
  const sid = document.getElementById('subject_id').value;
  if (!sid) { Swal.fire('Select subject','Please select a subject first.','warning'); return; }
  const camId = document.getElementById('cam-select').value;
  if (!camId) { Swal.fire('No camera','No camera found or permission denied.','error'); return; }
  html5QrCode = new Html5Qrcode('reader');
  document.getElementById('scanner-info').classList.add('d-none');
  document.getElementById('scanner-status').textContent='Scanning'; document.getElementById('scanner-status').className='badge bg-success';
  document.getElementById('btn-start').classList.add('d-none'); document.getElementById('btn-stop').classList.remove('d-none');
  scanning = true;
  try { await html5QrCode.start(camId, { fps: 10, qrbox: { width: 240, height: 240 } }, onScan, () => {}); }
  catch (e) { Swal.fire('Camera error', e.message || e, 'error'); stopScan(); }
}
async function stopScan(){
  if (html5QrCode && scanning) { try { await html5QrCode.stop(); } catch(e){} }
  scanning=false;
  document.getElementById('scanner-status').textContent='Idle'; document.getElementById('scanner-status').className='badge bg-secondary';
  document.getElementById('btn-start').classList.remove('d-none'); document.getElementById('btn-stop').classList.add('d-none');
  document.getElementById('scanner-info').classList.remove('d-none');
}

let lastScan = 0;
async function onScan(text){
  const now = Date.now(); if (now - lastScan < 1200) return; lastScan = now;
  if (scannedSet.has(text)) { stats.dup++; updateStats(); return; }
  const sid = document.getElementById('subject_id').value;
  try {
    const res = await fetch('../ajax/mark_attendance.php', { method:'POST', headers:{'Content-Type':'application/x-www-form-urlencoded','X-CSRF-Token':csrf}, body: new URLSearchParams({ qr: text, subject_id: sid }) });
    const data = await res.json();
    if (data.success) {
      stats.ok++; scannedSet.add(text); addMarked(data.student, 'success');
      beep(880); Swal.fire({toast:true,position:'top-end',icon:'success',title:data.student.name+' marked!',showConfirmButton:false,timer:1500});
    } else if (data.duplicate) {
      stats.dup++; addMarked(data.student, 'warning'); Swal.fire({toast:true,position:'top-end',icon:'info',title:'Already marked',showConfirmButton:false,timer:1200});
    } else {
      stats.invalid++; beep(220); Swal.fire({toast:true,position:'top-end',icon:'error',title:data.error||'Invalid QR',showConfirmButton:false,timer:1500});
    }
  } catch (e) { stats.invalid++; }
  updateStats();
}

function addMarked(s, type){
  const ul = document.getElementById('marked-list');
  if (ul.querySelector('.text-muted')) ul.innerHTML='';
  const li = document.createElement('li');
  li.className = 'marked-item marked-' + type;
  li.innerHTML = `<div class="avatar">${(s.name||'?')[0].toUpperCase()}</div><div class="flex-grow-1"><div class="fw-semibold">${s.name}</div><small class="text-muted">${s.student_id} · ${new Date().toLocaleTimeString()}</small></div><i class="bi bi-${type==='success'?'check-circle-fill text-success':'exclamation-circle-fill text-warning'}"></i>`;
  ul.prepend(li);
}

function beep(freq=660){ try { const ctx=new (window.AudioContext||window.webkitAudioContext)(); const o=ctx.createOscillator(); const g=ctx.createGain(); o.type='sine'; o.frequency.value=freq; o.connect(g); g.connect(ctx.destination); g.gain.setValueAtTime(0.15,ctx.currentTime); o.start(); o.stop(ctx.currentTime+0.1); }catch(e){} }
</script>
<?php include __DIR__.'/../includes/footer.php'; ?>
