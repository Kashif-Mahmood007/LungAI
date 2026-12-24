/* ── NAVBAR ── */
const nav = document.getElementById('topnav');
window.addEventListener('scroll', () => {
  nav.classList.toggle('lifted', scrollY > 36);
  const ids = ['home','features','about','research','classify'];
  let cur = '';
  ids.forEach(id => {
    const el = document.getElementById(id);
    if (el && scrollY >= el.offsetTop - 110) cur = id;
  });
  document.querySelectorAll('.nav-menu a:not(.nav-cta)').forEach(a => {
    a.classList.toggle('active', a.getAttribute('href') === '#' + cur);
  });
});

/* ── MOBILE NAV ── */
const hmbg = document.getElementById('hmbg');
const menu = document.getElementById('navMenu');
const ico  = document.getElementById('hmbgIco');
hmbg.addEventListener('click', () => {
  const o = menu.classList.toggle('open');
  ico.className = o ? 'fas fa-times' : 'fas fa-bars';
});
menu.querySelectorAll('a').forEach(a => {
  a.addEventListener('click', () => { menu.classList.remove('open'); ico.className = 'fas fa-bars'; });
});

/* ── SCROLL REVEAL ── */
document.querySelectorAll('.sr').forEach(el => {
  new IntersectionObserver(([e]) => { if (e.isIntersecting) { el.classList.add('in'); } }, { threshold: 0.07 }).observe(el);
});

/* ── FILE UPLOAD PREVIEW ── */
const fileInput   = document.getElementById('fileInput');
const uploadZone  = document.getElementById('uploadZone');
const defaultUI   = document.getElementById('defaultUI');
const previewWrap = document.getElementById('previewWrap');
const previewImg  = document.getElementById('previewImg');
const previewName = document.getElementById('previewName');
const analyseBtn  = document.getElementById('analyseBtn');

function showPreview(file) {
  const reader = new FileReader();
  reader.onload = ev => {
    previewImg.src = ev.target.result;
    const name = file.name.length > 30 ? file.name.substring(0, 27) + '…' : file.name;
    previewName.textContent = name + ' · ' + (file.size / 1024).toFixed(0) + ' KB';
    defaultUI.style.display = 'none';
    previewWrap.style.display = 'block';
    analyseBtn.style.display = 'flex';
    uploadZone.style.background = '#000';
    uploadZone.style.border = '2.5px solid rgba(26,111,191,.4)';
  };
  reader.readAsDataURL(file);
}

fileInput.addEventListener('change', function () {
  if (this.files && this.files[0]) showPreview(this.files[0]);
});

/* Drag & Drop */
uploadZone.addEventListener('dragover',  e => { e.preventDefault(); uploadZone.classList.add('dragon'); });
uploadZone.addEventListener('dragleave', () => uploadZone.classList.remove('dragon'));
uploadZone.addEventListener('drop', e => {
  e.preventDefault(); uploadZone.classList.remove('dragon');
  const file = e.dataTransfer.files[0];
  if (!file) return;
  try {
    const dt = new DataTransfer();
    dt.items.add(file);
    fileInput.files = dt.files;
  } catch(err) { /* Safari fallback */ }
  showPreview(file);
});

/* Don't re-open file dialog when clicking on preview area */
uploadZone.addEventListener('click', () => {
  if (previewWrap.style.display === 'block') return;
});

/* ── AJAX FORM SUBMIT ── */
document.getElementById('classifyForm').addEventListener('submit', function(e) {
  e.preventDefault();

  const fileInput = document.getElementById('fileInput');
  if (!fileInput.files || !fileInput.files[0]) return;

  const formData = new FormData();
  formData.append('image', fileInput.files[0]);

  const btn = document.getElementById('analyseBtn');
  btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Analysing…';
  btn.disabled = true;

  fetch('index.php', {
    method: 'POST',
    body: formData
  })
  .then(res => res.text())
  .then(html => {
    const parser = new DOMParser();
    const doc = parser.parseFromString(html, 'text/html');

    const newPanel = doc.getElementById('resultPanel');
    const currentPanel = document.getElementById('resultPanel');

    if (newPanel) {
      currentPanel.innerHTML = newPanel.innerHTML;
      currentPanel.style.display = 'block';

      const fill = currentPanel.querySelector('.conf-fill');
      if (fill) {
        const target = fill.getAttribute('data-width') || fill.style.width;
        fill.style.width = '0%';
        requestAnimationFrame(() => {
          setTimeout(() => { fill.style.width = target; }, 80);
        });
      }

      currentPanel.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    const placeholder = document.getElementById('resultPlaceholder');
    if (placeholder) placeholder.style.display = 'none';

    btn.innerHTML = '<i class="fas fa-microscope"></i> Analyse Lung Scan';
    btn.disabled = false;
  })
  .catch(() => {
    btn.innerHTML = '<i class="fas fa-microscope"></i> Analyse Lung Scan';
    btn.disabled = false;
    alert('Something went wrong. Please try again.');
  });
});

/* ── RESET TOOL (Try Another Image) ── */
function resetTool() {
  document.getElementById('defaultUI').style.display = 'flex';
  document.getElementById('previewWrap').style.display = 'none';
  document.getElementById('analyseBtn').style.display = 'none';
  document.getElementById('fileInput').value = '';

  const zone = document.getElementById('uploadZone');
  zone.style.background = '';
  zone.style.border = '';

  document.getElementById('resultPanel').style.display = 'none';
  document.getElementById('resultPlaceholder').style.display = 'block';

  document.getElementById('classify').scrollIntoView({ behavior: 'smooth', block: 'start' });
}