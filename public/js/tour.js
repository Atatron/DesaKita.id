/* Si Deka: sambutan dan tur fitur untuk pengunjung baru */
(function () {
  var KEY = 'dk_tour_done', IMG = (document.getElementById('deka-btn') || {}).firstElementChild;
  if (!IMG) return;
  var src = IMG.getAttribute('src');
  function seen() { try { return localStorage.getItem(KEY) } catch (e) { return '1' } }
  function mark() { try { localStorage.setItem(KEY, '1') } catch (e) {} }
  function link(p) { return document.querySelector('nav.main a[href$="' + p + '"]') }
  var steps = [
    { t: 'Selamat datang', d: 'Halo! Saya Si Deka, asisten virtual Desa. Saya akan mengajak Anda berkeliling singkat, hanya setengah menit.' },
    { t: 'Profil dan Pemerintahan', d: 'Kenali sejarah desa, visi misi, dan struktur perangkat desa di sini.', sel: function () { return link('/profil') } },
    { t: 'Infografis', d: 'Data penduduk, anggaran, dan peta desa dalam bentuk grafik yang mudah dibaca.', sel: function () { return link('/infografis') } },
    { t: 'Informasi', d: 'Berita, pengumuman, dan agenda kegiatan desa terbaru.', sel: function () { return link('/berita') } },
    { t: 'Pelayanan Warga', d: 'Ajukan surat, sampaikan pengaduan, dan ikut voting atau survei. Cukup masuk dengan NIK.', sel: function () { return link('/pelayanan') } },
    { t: 'Kontak', d: 'Alamat kantor desa, jam pelayanan, dan formulir pesan untuk perangkat desa.', sel: function () { return link('/kontak') } },
    { t: 'Tanya Si Deka kapan saja', d: 'Bingung mengurus sesuatu? Klik saya di pojok layar, dan saya jawab seputar layanan desa.', sel: function () { return document.getElementById('deka-btn') } }
  ];
  var el, i = 0, hl;
  function build() {
    el = document.createElement('div'); el.id = 'tour'; el.setAttribute('role', 'dialog'); el.setAttribute('aria-live', 'polite');
    el.innerHTML = '<img src="' + src + '" alt="" class="tour-mascot"><div class="tour-body"><b class="tour-t"></b><p class="tour-d"></p>' +
      '<div class="tour-bar"><span class="tour-dots"></span><span class="tour-act"><button type="button" data-a="skip" class="tour-ghost">Lewati</button><button type="button" data-a="prev" class="tour-ghost">Kembali</button><button type="button" data-a="next" class="tour-go">Lanjut</button></span></div></div>';
    document.body.appendChild(el);
    el.addEventListener('click', function (e) {
      var a = e.target.getAttribute && e.target.getAttribute('data-a'); if (!a) return;
      if (a === 'skip') end(); else if (a === 'prev') show(i - 1); else if (i >= steps.length - 1) end(true); else show(i + 1);
    });
  }
  function clear() { if (hl) { hl.classList.remove('tour-hl'); hl = null } }
  function show(n) {
    i = Math.max(0, Math.min(steps.length - 1, n)); var s = steps[i];
    clear();
    var t = s.sel && s.sel(); if (t && t.offsetParent !== null) { hl = t; t.classList.add('tour-hl') }
    el.querySelector('.tour-t').textContent = s.t; el.querySelector('.tour-d').textContent = s.d;
    el.querySelector('[data-a=prev]').style.visibility = i ? 'visible' : 'hidden';
    el.querySelector('[data-a=next]').textContent = i === steps.length - 1 ? 'Selesai' : (i ? 'Lanjut' : 'Pandu saya');
    el.querySelector('.tour-dots').innerHTML = steps.map(function (_, k) { return '<i' + (k === i ? ' class="on"' : '') + '></i>' }).join('');
    el.classList.remove('pop'); void el.offsetWidth; el.classList.add('pop');
  }
  function end(open) { clear(); if (el) { el.classList.remove('show'); setTimeout(function () { el && el.remove(); el = null }, 250) } mark(); if (open) { var b = document.getElementById('deka-btn'); b && b.click() } }
  function start() { if (el) return; var bx = document.getElementById('deka'); bx && bx.classList.remove('open'); build(); el.classList.add('show'); show(0) }
  window.DekaTour = { start: start };
  document.addEventListener('click', function (e) { if (e.target.closest && e.target.closest('[data-tour]')) { e.preventDefault(); start() } });
  var chips = document.querySelector('#deka-log .chips');
  if (chips) { var b = document.createElement('button'); b.setAttribute('data-tour', ''); b.textContent = 'Panduan fitur'; chips.insertBefore(b, chips.firstChild) }
  if (!seen() && !/\/(admin)/.test(location.pathname)) (function wait(){ if (document.getElementById('welcome')) return setTimeout(wait, 500); setTimeout(start, 1200) })();
})();
