/* Anı Apart Otel – mobil menü, galeri filtresi, oda küçük resimleri, tek ışık kutu */
(function () {
  'use strict';
  var doc = document;
  var $ = function (s, c) { return (c || doc).querySelector(s); };
  var $$ = function (s, c) { return Array.prototype.slice.call((c || doc).querySelectorAll(s)); };

  /* Mobil menü: #bg açar/kapatır #mobile-menu (.open sınıfı) */
  var bg = $('#bg'), mn = $('#mobile-menu');
  if (bg && mn) {
    bg.addEventListener('click', function () {
      var on = mn.classList.toggle('open');
      bg.setAttribute('aria-expanded', String(on));
      bg.setAttribute('aria-label', on ? 'Menüyü kapat' : 'Menüyü aç');
    });
    $$('a', mn).forEach(function (a) {
      a.addEventListener('click', function () {
        mn.classList.remove('open');
        bg.setAttribute('aria-expanded', 'false');
        bg.setAttribute('aria-label', 'Menüyü aç');
      });
    });
    doc.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && mn.classList.contains('open')) {
        mn.classList.remove('open');
        bg.setAttribute('aria-expanded', 'false');
        bg.focus();
      }
    });
    matchMedia('(min-width: 1024px)').addEventListener('change', function () {
      mn.classList.remove('open');
      bg.setAttribute('aria-expanded', 'false');
    });
  }

  /* Galeri filtre sekmesi: Tümü / Tesis & sahil / Odalar (progressive load) */
  var fl = $('#fl'), gmMore = $('#gm-more');
  if (fl) {
    var currentFilter = 'all', visibleLimit = 20;
    function applyGalleryVisibility() {
      var imgs = $$('#gm img.gi'), matched = [];
      imgs.forEach(function (i) {
        var show = (currentFilter === 'all' || i.getAttribute('data-k') === currentFilter);
        i.style.display = show ? '' : 'none';
        if (show) { matched.push(i); }
      });
      matched.forEach(function (i, idx) {
        i.style.display = idx < visibleLimit ? '' : 'none';
      });
      if (gmMore) { gmMore.style.display = matched.length > visibleLimit ? '' : 'none'; }
    }
    fl.addEventListener('click', function (e) {
      var b = e.target.closest('button');
      if (!b) { return; }
      currentFilter = b.getAttribute('data-k');
      visibleLimit = 20;
      $$('button', fl).forEach(function (x) { x.classList.toggle('on', x === b); });
      applyGalleryVisibility();
    });
    if (gmMore) {
      gmMore.addEventListener('click', function () {
        visibleLimit += 20;
        applyGalleryVisibility();
      });
    }
    applyGalleryVisibility();
  }

  /* Oda sayfası: küçük resimler ana fotoğrafı değiştirir */
  var mi = $('#mi');
  if (mi) {
    var ths = $$('.thumbs img');
    ths.forEach(function (t) {
      t.addEventListener('click', function () {
        var full = t.getAttribute('data-full') || t.src;
        mi.src = full;
        mi.setAttribute('data-full', full);
        ths.forEach(function (x) { x.classList.toggle('on', x === t); });
      });
    });
  }

  /* Tek ışık kutu (<dialog id="lb">) */
  var lb = $('#lb'), li = $('#li'), lcap = $('#lcap'), list = [], idx = 0;
  function show() {
    var it = list[idx];
    li.src = it.src;
    li.alt = it.cap || '';
    if (lcap) { lcap.textContent = it.cap || ''; }
    lb.showModal();
  }
  function close() {
    lb.close();
    li.removeAttribute('src');
    if (lcap) { lcap.textContent = ''; }
  }
  function step(d) {
    idx = (idx + d + list.length) % list.length;
    show();
  }
  function items(nodes) {
    return nodes.map(function (i) {
      return {
        src: i.getAttribute('data-full') || i.src,
        cap: i.getAttribute('data-cap') || i.getAttribute('alt') || ''
      };
    });
  }
  if (lb && li) {
    doc.addEventListener('click', function (e) {
      var t = e.target;
      if (!t || !t.classList) { return; }
      if (t.classList.contains('gi')) {
        var scope = t.closest('.gallery, .mas');
        var imgs = $$('img.gi', scope).filter(function (i) { return i.style.display !== 'none'; });
        list = items(imgs);
        idx = Math.max(0, imgs.indexOf(t));
        show();
      } else if (t.id === 'mi') {
        var th = $$('.thumbs img');
        var src = t.getAttribute('data-full') || t.src;
        list = th.length ? items(th) : [{ src: src, cap: t.alt }];
        idx = Math.max(0, list.map(function (x) { return x.src; }).indexOf(src));
        show();
      }
    });
    $('#lx').addEventListener('click', close);
    $('#lp').addEventListener('click', function () { step(-1); });
    $('#ln').addEventListener('click', function () { step(1); });
    lb.addEventListener('click', function (e) { if (e.target === lb) { close(); } });
    doc.addEventListener('keydown', function (e) {
      if (!lb.open) { return; }
      if (e.key === 'Escape') { close(); }
      if (e.key === 'ArrowLeft') { step(-1); }
      if (e.key === 'ArrowRight') { step(1); }
    });
  }
})();
