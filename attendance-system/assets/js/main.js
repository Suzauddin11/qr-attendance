/* QRAttend main JS */
(function(){
  // ---------- THEME ----------
  const html = document.documentElement;
  const saved = localStorage.getItem('qra-theme') || 'light';
  html.setAttribute('data-bs-theme', saved);

  document.addEventListener('DOMContentLoaded', function(){
    // Theme toggle
    const tt = document.getElementById('themeToggle');
    if (tt) {
      updateThemeIcon();
      tt.addEventListener('click', function(){
        const cur = html.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
        html.setAttribute('data-bs-theme', cur);
        localStorage.setItem('qra-theme', cur);
        updateThemeIcon();
      });
    }
    function updateThemeIcon(){
      if (!tt) return;
      const dark = html.getAttribute('data-bs-theme') === 'dark';
      tt.innerHTML = dark ? '<i class="bi bi-sun"></i>' : '<i class="bi bi-moon-stars"></i>';
    }

    // Sidebar toggle (mobile)
    const st = document.getElementById('sidebarToggle');
    if (st) st.addEventListener('click', ()=> document.getElementById('sidebar').classList.toggle('open'));

    // DataTable
    if (window.jQuery && jQuery('#dtable').length && jQuery.fn.DataTable) {
      jQuery('#dtable').DataTable({ pageLength: 15, order: [], language:{ search:'', searchPlaceholder:'Search...' } });
    }

    // Charts (admin dashboard)
    if (window.__charts && document.getElementById('attChart')) {
      const c = window.__charts;
      const isDark = html.getAttribute('data-bs-theme') === 'dark';
      const gridColor = isDark ? 'rgba(255,255,255,.06)' : 'rgba(0,0,0,.06)';
      new Chart(document.getElementById('attChart'), {
        type:'line',
        data:{ labels:c.attLabels, datasets:[{ label:'Students Present', data:c.attData, borderColor:'#4f46e5', backgroundColor:'rgba(79,70,229,.15)', fill:true, tension:.35, pointRadius:4, pointBackgroundColor:'#4f46e5' }] },
        options:{ responsive:true, plugins:{ legend:{display:false} }, scales:{ x:{ grid:{color:gridColor} }, y:{ beginAtZero:true, grid:{color:gridColor} } } }
      });
      new Chart(document.getElementById('deptChart'), {
        type:'doughnut',
        data:{ labels:c.deptLabels, datasets:[{ data:c.deptData, backgroundColor:['#4f46e5','#7c3aed','#0ea5e9','#10b981','#f59e0b','#ef4444'], borderWidth:0 }] },
        options:{ responsive:true, plugins:{ legend:{ position:'bottom', labels:{ color: isDark ? '#e2e8f0' : '#0f172a' } } } }
      });
    }
  });

  // Global helpers
  window.confirmDelete = function(ev){
    ev.preventDefault();
    const form = ev.target;
    Swal.fire({
      title:'Delete this record?', text:'This action cannot be undone.', icon:'warning',
      showCancelButton:true, confirmButtonColor:'#ef4444', confirmButtonText:'Yes, delete'
    }).then(r => { if (r.isConfirmed) form.submit(); });
    return false;
  };
})();
