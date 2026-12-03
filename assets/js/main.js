/* Anı Apart Otel – theme behaviour (ported from the original design). */
(function () {
  'use strict';
  var doc = document, root = doc.documentElement;
  var $ = function (s, c) { return (c || doc).querySelector(s); };
  var $$ = function (s, c) { return Array.prototype.slice.call((c || doc).querySelectorAll(s)); };

  /* Theme switcher (dark / light), remembered in localStorage */
  var tg = $('#tg');
  if (tg) {
    tg.addEventListener('click', function () {
      var next = root.dataset.theme === 'dark' ? 'light' : 'dark';
      root.dataset.theme = next;
      try { localStorage.setItem('ani-theme', next); } catch (e) {}
    });
  }

  /* Mobile menu */
  var bg = $('#bg'), mn = $('#mn');
  if (bg && mn) {
    bg.addEventListener('click', function () {
      var on = mn.classList.toggle('on');
      bg.setAttribute('aria-expanded', on ? 'true' : 'false');
    });
    $$('a', mn).forEach(function (a) { a.addEventListener('click', function () { mn.classList.remove('on'); bg.setAttribute('aria-expanded', 'false'); }); });
  }

  /* Header background + hero parallax */
  var hd = $('#hd'), px = $('#px'), ticking = false;
  var reduce = window.matchMedia && matchMedia('(prefers-reduced-motion:reduce)').matches;
  function onScroll() {
    if (hd) { hd.classList.toggle('sc', window.scrollY > 40); }
    if (px && !reduce && window.scrollY < window.innerHeight) { px.style.transform = 'translateY(' + (window.scrollY * 0.25) + 'px)'; }
    ticking = false;
  }
  window.addEventListener('scroll', function () { if (!ticking) { ticking = true; requestAnimationFrame(onScroll); } }, { passive: true });
  onScroll();

  /* Reveal on scroll */
  var rv = $$('.rv');
  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (es) {
      es.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); } });
    }, { threshold: 0.1 });
    rv.forEach(function (el) { io.observe(el); });
  } else { rv.forEach(function (el) { el.classList.add('in'); }); }

  /* Gallery filter */
  var fl = $('#fl');
  if (fl) {
    fl.addEventListener('click', function (e) {
      var b = e.target.closest('button'); if (!b) { return; }
      var k = b.getAttribute('data-k');
      $$('button', fl).forEach(function (x) { x.classList.toggle('on', x === b); });
      $$('#gm img').forEach(function (i) { i.style.display = (k === 'all' || i.getAttribute('data-k') === k) ? '' : 'none'; });
    });
  }

  /* Room page: thumbnails swap the main photo */
  var mi = $('#mi');
  if (mi) {
    var ths = $$('.th img');
    ths.forEach(function (t) {
      t.addEventListener('click', function () {
        var full = t.getAttribute('data-full') || t.currentSrc || t.src;
        mi.removeAttribute('srcset'); mi.removeAttribute('sizes');
        mi.src = full; mi.setAttribute('data-full', full);
        ths.forEach(function (x) { x.classList.toggle('on', x === t); });
      });
    });
  }

  /* Lightbox */
  var lb = $('#lb'), li = $('#li'), list = [], idx = 0;
  function show() { var it = list[idx]; li.src = it.src; li.alt = it.cap || ''; lb.classList.add('on'); }
  function close() { lb.classList.remove('on'); li.removeAttribute('src'); }
  function step(d) { idx = (idx + d + list.length) % list.length; show(); }
  function items(nodes) {
    return nodes.filter(function (i) { return i.style.display !== 'none'; }).map(function (i) {
      return { src: i.getAttribute('data-full') || i.currentSrc || i.src, cap: i.getAttribute('data-cap') || i.getAttribute('alt') };
    });
  }
  if (lb && li) {
    doc.addEventListener('click', function (e) {
      var t = e.target;
      if (!t || !t.classList) { return; }
      if (t.classList.contains('gi')) {
        var scope = t.closest('.mas');
        var imgs = $$('img.gi', scope);
        list = items(imgs); idx = Math.max(0, imgs.filter(function (i) { return i.style.display !== 'none'; }).indexOf(t)); show();
      } else if (t.id === 'mi') {
        var th = $$('.th img'); var src = t.getAttribute('data-full') || t.src;
        list = th.length ? items(th) : [{ src: src, cap: t.alt }];
        idx = Math.max(0, list.map(function (x) { return x.src; }).indexOf(src)); show();
      }
    });
    $('#lx').addEventListener('click', close);
    $('#lp').addEventListener('click', function () { step(-1); });
    $('#ln').addEventListener('click', function () { step(1); });
    lb.addEventListener('click', function (e) { if (e.target === lb) { close(); } });
    doc.addEventListener('keydown', function (e) {
      if (!lb.classList.contains('on')) { return; }
      if (e.key === 'Escape') { close(); }
      if (e.key === 'ArrowLeft') { step(-1); }
      if (e.key === 'ArrowRight') { step(1); }
    });
  }
})();
