(function () {
  // Welcome screen (hanya di beranda): geser ke atas / klik / scroll
  var w = document.getElementById('welcome');
  if (w) {
    var seen = false; try { seen = sessionStorage.getItem('dk_welcome') } catch (e) {}
    if (seen) { w.remove(); }
    else {
      document.body.style.overflow = 'hidden';
      var go = function () { w.classList.add('up'); document.body.style.overflow = ''; try { sessionStorage.setItem('dk_welcome', 1) } catch (e) {} setTimeout(function () { w.remove() }, 900) };
      var y0 = null;
      w.addEventListener('touchstart', function (e) { y0 = e.touches[0].clientY });
      w.addEventListener('touchend', function (e) { if (y0 !== null && y0 - e.changedTouches[0].clientY > 40) go(); });
      w.addEventListener('wheel', function (e) { if (e.deltaY > 10) go() });
      w.addEventListener('click', go);
      document.addEventListener('keydown', function (e) { if (['ArrowUp', 'ArrowDown', 'Enter', ' '].indexOf(e.key) > -1) go() });
    }
  }

  // Si Deka
  var btn = document.getElementById('deka-btn'), box = document.getElementById('deka'), log = document.getElementById('deka-log');
  if (!btn) return;
  btn.onclick = function () { box.classList.toggle('open') };
  document.getElementById('deka-x').onclick = function () { box.classList.remove('open') };
  function add(t, c) { var d = document.createElement('div'); d.className = 'msg ' + c; d.textContent = t; log.appendChild(d); log.scrollTop = log.scrollHeight; }
  function ask(q) {
    add(q, 'me');
    var ty = document.createElement('div'); ty.className = 'msg bot typing'; ty.innerHTML = '<span></span><span></span><span></span>'; log.appendChild(ty); log.scrollTop = log.scrollHeight;
    var t0 = Date.now(), done = function (txt) { setTimeout(function () { ty.remove(); add(txt, 'bot'); }, Math.max(0, 650 - (Date.now() - t0))); };
    fetch(window.DEKA_URL, { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': window.CSRF, 'Accept': 'application/json' }, body: JSON.stringify({ q: q }) })
      .then(function (r) { return r.json() }).then(function (j) { done(j.answer || 'Maaf, terjadi kesalahan.') })
      .catch(function () { done('Maaf, Si Deka sedang tidak tersambung.') });
  }
  document.getElementById('deka-form').onsubmit = function (e) { e.preventDefault(); var i = document.getElementById('deka-q'); if (i.value.trim()) { ask(i.value.trim()); i.value = ''; } };
  log.addEventListener('click', function (e) { if (e.target.tagName === 'BUTTON' && !e.target.hasAttribute('data-tour')) ask(e.target.textContent) });
})();
