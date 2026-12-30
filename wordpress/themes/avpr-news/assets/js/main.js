/* AVPR News — small, dependency-free behaviour */
(function () {
  'use strict';
  var d = document, cfg = window.AVPR_NEWS || {};
  var toPersian = function (n) { return String(n).replace(/\d/g, function (x) { return '۰۱۲۳۴۵۶۷۸۹'[x]; }); };

  function toast(msg) {
    var t = d.querySelector('.toast');
    if (!t) { t = d.createElement('div'); t.className = 'toast'; t.setAttribute('role', 'status'); d.body.appendChild(t); }
    t.textContent = msg; t.classList.add('on');
    clearTimeout(t._tm); t._tm = setTimeout(function () { t.classList.remove('on'); }, 2400);
  }

  // Mobile menu
  var nav = d.getElementById('primary-nav'), mt = d.querySelector('.menu-toggle');
  if (nav && mt) {
    var setNav = function (open) {
      nav.classList.toggle('is-open', open); d.body.classList.toggle('nav-open', open);
      mt.setAttribute('aria-expanded', open ? 'true' : 'false');
      mt.innerHTML = open ? '<i class="bi bi-x-lg"></i>' : '<i class="bi bi-list"></i>';
    };
    mt.addEventListener('click', function () { setNav(!nav.classList.contains('is-open')); });
    d.addEventListener('click', function (e) { if (nav.classList.contains('is-open') && !nav.contains(e.target) && !mt.contains(e.target)) setNav(false); });
    d.addEventListener('keydown', function (e) { if (e.key === 'Escape') setNav(false); });
  }

  // Search panel
  var st = d.querySelector('.search-toggle'), sp = d.getElementById('search-panel');
  if (st && sp) st.addEventListener('click', function () {
    var open = sp.hidden; sp.hidden = !open; st.setAttribute('aria-expanded', open ? 'true' : 'false');
    if (open) { var i = sp.querySelector('input'); if (i) i.focus(); }
  });

  // Ticker: duplicate items once so the loop is seamless
  var tr = d.querySelector('.ticker__track');
  if (tr && tr.children.length) {
    tr.innerHTML += tr.innerHTML;
    [].slice.call(tr.children, tr.children.length / 2).forEach(function (li) { li.setAttribute('aria-hidden', 'true'); li.querySelector('a').tabIndex = -1; });
    tr.style.animationDuration = Math.max(30, tr.scrollWidth / 60) + 's';
  }

  // Slider
  [].forEach.call(d.querySelectorAll('[data-slider]'), function (s) {
    var slides = s.querySelectorAll('.slide'), dots = s.querySelectorAll('.slider__dot'), i = 0, timer;
    if (slides.length < 2) return;
    var go = function (n) {
      slides[i].classList.remove('is-active'); if (dots[i]) { dots[i].classList.remove('is-active'); dots[i].setAttribute('aria-selected', 'false'); }
      i = (n + slides.length) % slides.length;
      slides[i].classList.add('is-active'); if (dots[i]) { dots[i].classList.add('is-active'); dots[i].setAttribute('aria-selected', 'true'); }
    };
    var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var play = function () { if (reduce) return; clearInterval(timer); timer = setInterval(function () { go(i + 1); }, 6500); };
    s.querySelectorAll('.slider__btn').forEach(function (b) { b.addEventListener('click', function () { go(i + (b.dataset.dir === 'next' ? 1 : -1)); play(); }); });
    dots.forEach(function (dot, n) { dot.addEventListener('click', function () { go(n); play(); }); });
    s.addEventListener('mouseenter', function () { clearInterval(timer); });
    s.addEventListener('mouseleave', play);
    s.addEventListener('focusin', function () { clearInterval(timer); });
    // swipe: in RTL a swipe to the right shows the next slide
    var x0 = null;
    s.addEventListener('touchstart', function (e) { x0 = e.touches[0].clientX; }, { passive: true });
    s.addEventListener('touchend', function (e) { if (x0 === null) return; var dx = e.changedTouches[0].clientX - x0; if (Math.abs(dx) > 40) { go(i + (dx > 0 ? 1 : -1)); play(); } x0 = null; });
    play();
  });

  // Copy short link
  d.addEventListener('click', function (e) {
    var b = e.target.closest('[data-copy]'); if (!b) return;
    var u = b.getAttribute('data-copy');
    var ok = function () { toast('پیوند کوتاه کپی شد'); };
    if (navigator.clipboard && window.isSecureContext) navigator.clipboard.writeText(u).then(ok, function () { toast(u); });
    else { var a = d.createElement('textarea'); a.value = u; a.style.position = 'fixed'; a.style.opacity = '0'; d.body.appendChild(a); a.select(); try { d.execCommand('copy'); ok(); } catch (x) { toast(u); } a.remove(); }
  });

  // Print and text size
  d.addEventListener('click', function (e) {
    if (e.target.closest('[data-print]')) { window.print(); return; }
    var f = e.target.closest('[data-font]'); if (!f) return;
    var en = d.querySelector('[data-entry]'); if (!en) return;
    var cur = parseFloat(getComputedStyle(en).getPropertyValue('--entry-step')) || 0;
    cur = Math.max(-2, Math.min(6, cur + (parseInt(f.dataset.font, 10) * 2)));
    en.style.setProperty('--entry-step', cur + 'px');
    try { localStorage.setItem('avpr_font', cur); } catch (x) {}
  });
  try { var fs = localStorage.getItem('avpr_font'); var en0 = d.querySelector('[data-entry]'); if (fs && en0) en0.style.setProperty('--entry-step', fs + 'px'); } catch (x) {}
  if (d.body.classList.contains('is-print')) window.addEventListener('load', function () { window.print(); });

  // Cart count from the shop (WooCommerce Store API, same origin)
  var cc = d.querySelector('.avpr-cart-count');
  if (cc && cfg.cartApi && window.fetch) {
    fetch(cfg.cartApi, { credentials: 'same-origin' }).then(function (r) { return r.ok ? r.json() : null; }).then(function (c) {
      var n = c && (c.items_count || 0);
      if (n) { cc.textContent = toPersian(n); cc.hidden = false; }
    }).catch(function () {});
  }
})();
