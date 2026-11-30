<script>
(function () {
  // Jam kecil di navigasi
  var clk = document.getElementById('clk');
  function tick() { if (clk) clk.textContent = new Date().toLocaleTimeString('id-ID', {hour: '2-digit', minute: '2-digit'}).replace('.', ':'); }
  tick(); setInterval(tick, 30000);

  // Garis bawah navigasi saat halaman digulir
  var tb = document.querySelector('.tb');
  function onScroll() { if (tb) tb.classList.toggle('scrolled', window.scrollY > 4); }
  window.addEventListener('scroll', onScroll, {passive: true}); onScroll();

  // Elemen muncul perlahan saat terlihat
  var els = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); } });
    }, {rootMargin: '0px 0px -40px 0px'});
    els.forEach(function (el, i) { el.style.transitionDelay = (i % 6) * 45 + 'ms'; io.observe(el); });
  } else { els.forEach(function (el) { el.classList.add('in'); }); }

  // Notifikasi hilang sendiri
  document.querySelectorAll('.toast').forEach(function (t) {
    function close() { t.classList.add('hide'); setTimeout(function () { t.remove(); }, 300); }
    var b = t.querySelector('button'); if (b) b.addEventListener('click', close);
    setTimeout(close, 4500);
  });

  // Tombol menampilkan status "memproses" & mencegah klik ganda
  document.addEventListener('submit', function (e) {
    var f = e.target;
    if (f.dataset.confirm && !window.confirm(f.dataset.confirm)) { e.preventDefault(); return; }
    if (e.defaultPrevented) return;
    var b = e.submitter || f.querySelector('button:not([type=button])');
    if (b && !b.classList.contains('link')) b.classList.add('is-loading');
  });
  window.addEventListener('pageshow', function () {
    document.querySelectorAll('.is-loading').forEach(function (b) { b.classList.remove('is-loading'); });
  });

  // Penambah/pengurang jumlah
  document.querySelectorAll('.qty').forEach(function (q) {
    var input = q.querySelector('input'); var timer;
    function set(v) {
      var min = +input.min || 1, max = +input.max || 99;
      input.value = Math.max(min, Math.min(max, v || min));
      if (input.dataset.autosubmit !== undefined) { clearTimeout(timer); timer = setTimeout(function () { input.form.requestSubmit(); }, 500); }
    }
    q.querySelectorAll('button[data-step]').forEach(function (b) {
      b.addEventListener('click', function () { set((+input.value || 0) + (+b.dataset.step)); });
    });
    input.addEventListener('change', function () { set(+input.value); });
  });

  // Foto bukti: pratinjau + diperkecil otomatis sebelum diunggah (hemat kuota & lolos batas upload hosting)
  document.querySelectorAll('input[type=file][data-compress]').forEach(function (inp) {
    var prev = document.getElementById(inp.dataset.preview), hint = document.getElementById(inp.dataset.hint);
    var btn = inp.form && inp.form.querySelector('button:not([type=button])');
    inp.addEventListener('change', function () {
      var f = inp.files && inp.files[0];
      if (!f || f.type.indexOf('image/') !== 0) return;
      var url = URL.createObjectURL(f);
      if (prev) { prev.src = url; prev.hidden = false; }
      if (hint) hint.textContent = f.name + ' · ketuk untuk mengganti';
      if (!window.DataTransfer || f.size < 1500000) return;
      if (btn) btn.disabled = true;
      var img = new Image();
      img.onload = function () {
        var s = Math.min(1, 1600 / Math.max(img.width, img.height)), c = document.createElement('canvas');
        c.width = Math.round(img.width * s); c.height = Math.round(img.height * s);
        c.getContext('2d').drawImage(img, 0, 0, c.width, c.height);
        c.toBlob(function (b) {
          if (b && b.size < f.size) { var dt = new DataTransfer(); dt.items.add(new File([b], 'bukti.jpg', {type: 'image/jpeg'})); inp.files = dt.files; }
          if (btn) btn.disabled = false;
        }, 'image/jpeg', 0.85);
      };
      img.onerror = function () { if (btn) btn.disabled = false; };
      img.src = url;
    });
  });

  // Tanggal selesai tidak boleh sebelum tanggal mulai
  document.querySelectorAll('[data-start]').forEach(function (s) {
    var e = document.getElementById(s.dataset.start);
    function sync() { if (!e) return; e.min = s.value; if (e.value < s.value) e.value = s.value; }
    s.addEventListener('change', sync); sync();
  });
})();
</script>
