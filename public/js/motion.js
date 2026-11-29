/* DesaKita — gerak & umpan balik (tanpa pustaka). */
(function () {
  var reduce = window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches;
  var io = ('IntersectionObserver' in window) ? IntersectionObserver : null;
  function onView(els, fn, opt) {
    if (!els.length) return;
    if (!io || reduce) { els.forEach(fn); return; }
    var ob = new io(function (ents) { ents.forEach(function (e) { if (e.isIntersecting) { ob.unobserve(e.target); fn(e.target); } }); }, opt || { threshold: .15 });
    els.forEach(function (el) { ob.observe(el); });
  }
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };

  /* 1. Masuk halaman: muncul berurutan */
  if (!reduce) {
    var sel = ['main .page-head', '.phead', '.hero-t', '.dk-head > *', '.dk-hero', '.dk-tile', '.dk-person', '.dk-panel', '.card', '.fund',
      '.gc', '.news-card', '.tl', '.feat', '.acc', '.seg', '.tabs', '.adm-top', '.main-a .tbl', '.dk-login', '.chips2', '.map-ui'].join(',');
    var items = $$(sel).filter(function (el) { return !el.closest('#deka') && !el.closest('#welcome') && !el.parentElement.closest('.rv') && !el.closest('.fcar'); });
    var batch = 0, timer = null;
    items.forEach(function (el) { el.classList.add('rv'); });
    onView(items, function (el) {
      el.style.setProperty('--d', Math.min(batch++, 8) * 70 + 'ms');
      el.classList.add('in');
      clearTimeout(timer); timer = setTimeout(function () { batch = 0; }, 120);
      setTimeout(function () { el.classList.remove('rv'); el.classList.remove('in'); el.style.removeProperty('--d'); }, 1300);
    }, { threshold: .08 });
  }

  /* 2. Angka menghitung naik (format Indonesia: 1.234,5) */
  function countUp(el) {
    var tn = null, w = document.createTreeWalker(el, NodeFilter.SHOW_TEXT);
    while (w.nextNode()) { if (/\d/.test(w.currentNode.nodeValue)) { tn = w.currentNode; break; } }
    if (!tn) return;
    var m = tn.nodeValue.match(/^([^\d]*)([\d.]*\d(?:,\d+)?)(.*)$/s); if (!m) return;
    var raw = m[2], dec = (raw.split(',')[1] || '').length, target = parseFloat(raw.replace(/\./g, '').replace(',', '.'));
    if (!isFinite(target) || target === 0) return;
    if (/^(19|20)\d\d$/.test(raw)) return; // jangan animasikan tahun
    var fmt = function (v) { return v.toLocaleString('id-ID', { minimumFractionDigits: dec, maximumFractionDigits: dec }); };
    var t0 = null, dur = Math.min(1600, 700 + String(Math.round(target)).length * 120);
    tn.nodeValue = m[1] + fmt(0) + m[3];
    function step(t) { if (!t0) t0 = t; var p = Math.min(1, (t - t0) / dur), e = 1 - Math.pow(1 - p, 3);
      tn.nodeValue = m[1] + fmt(p < 1 ? target * e : target) + m[3]; if (p < 1) requestAnimationFrame(step); }
    requestAnimationFrame(step);
  }
  if (!reduce) onView($$('.dk-tile .num, .dk-totals .big, .big, .fund .tot, .stat b, .kpi b, .ring span, .dk-nav .n, [data-count]'), countUp, { threshold: .4 });

  /* 3. Bar & grafik mengisi saat terlihat */
  if (!reduce) {
    var bars = $$('.hbar i, .prog i, .bar i, .cols i, .dk-progress > span');
    bars.forEach(function (b, i) {
      var isH = /height\s*:/.test(b.getAttribute('style') || '') && !/width\s*:/.test(b.getAttribute('style') || '');
      var prop = isH ? 'height' : 'width', val = b.style[prop];
      if (!val) return;
      b.dataset.to = val; b.style[prop] = '0%'; b.classList.add(isH ? 'grow-h' : 'grow-w');
      b.style.setProperty('--d', (i % 12) * 40 + 'ms');
    });
    onView(bars.filter(function (b) { return b.dataset.to; }), function (b) {
      requestAnimationFrame(function () { requestAnimationFrame(function () { b.style[b.classList.contains('grow-h') ? 'height' : 'width'] = b.dataset.to; }); });
    }, { threshold: .2 });
    onView($$('.steps.pre'), function (s) { setTimeout(function () { s.classList.remove('pre'); }, 100); });
  } else { $$('.steps.pre').forEach(function (s) { s.classList.remove('pre'); }); }

  /* 4. Pil geser di segmented control & tab, lalu pindah halaman */
  $$('.seg, .tabs').forEach(function (bar) {
    var on = bar.querySelector('a.on'); if (!on || reduce) return;
    var pill = document.createElement('span'); pill.className = 'dk-slide'; bar.insertBefore(pill, bar.firstChild);
    function place(a) { pill.style.left = a.offsetLeft + 'px'; pill.style.top = a.offsetTop + 'px'; pill.style.width = a.offsetWidth + 'px'; pill.style.height = a.offsetHeight + 'px'; }
    pill.style.transition = 'none'; place(on); requestAnimationFrame(function () { pill.style.transition = ''; });
    bar.classList.add('has-slide');
    window.addEventListener('resize', function () { place(bar.querySelector('a.on') || on); });
    $$('a', bar).forEach(function (a) {
      a.addEventListener('click', function (e) {
        if (a === on || e.metaKey || e.ctrlKey || e.shiftKey) return;
        e.preventDefault(); on.classList.remove('on'); a.classList.add('on'); place(a); on = a;
        setTimeout(function () { location.href = a.href; }, 240);
      });
    });
  });

  /* 5. Notifikasi melayang (toast) dari pesan sukses */
  var flashes = $$('.flash:not(.bad)');
  if (flashes.length) {
    var box = document.createElement('div'); box.className = 'dk-toasts'; box.setAttribute('role', 'status'); document.body.appendChild(box);
    flashes.forEach(function (f) {
      var t = document.createElement('div'); t.className = 'dk-toast';
      t.innerHTML = '<span class="dot"></span><span></span><button aria-label="Tutup">×</button>';
      t.children[1].textContent = f.textContent.trim(); box.appendChild(t); f.remove();
      var close = function () { t.classList.add('out'); setTimeout(function () { t.remove(); }, 320); };
      t.querySelector('button').onclick = close; setTimeout(close, 6000);
    });
  }

  /* 6. Admin: baris antrian meluncur keluar sebelum formulir dikirim */
  $$('.main-a form').forEach(function (f) {
    var row = f.closest('tr, li, .vrow'); if (!row || reduce || (f.method || '').toLowerCase() !== 'post') return;
    f.addEventListener('submit', function (e) {
      if (f.dataset.sent || f.getAttribute('onsubmit')) return;
      e.preventDefault(); f.dataset.sent = 1; var sub = e.submitter;
      if (sub && sub.name) { var h = document.createElement('input'); h.type = 'hidden'; h.name = sub.name; h.value = sub.value; f.appendChild(h); }
      row.classList.add('leaving'); setTimeout(function () { f.submit(); }, 330);
    });
  });
})();
