(function () {
  console.log("JavaScript home  file is working!");
  'use strict';

  var D = document, H = D.documentElement, sp = window.sp;
  var RM = matchMedia('(prefers-reduced-motion: reduce)').matches;
  var $ = function (s, r) { return (r || D).querySelector(s); };
  var $$ = function (s, r) { return [].slice.call((r || D).querySelectorAll(s)); };
  var clamp = function (v, a, b) { return Math.min(Math.max(v, a), b); };
  var MOBILE = 820, TABLET = 1100;
  var isMobile = function () { return innerWidth <= MOBILE; };
  var FEATURED = ['112', '025', '117', '114'];
  var HERO_IMG = [2400, 1356];
  var MOBILE_HERO_SHIFT = 0.4714;

  /* hero: three painted layers, parallax on scroll and pointer */
  var hero = $('#hero'), layers = $$('.hm-layer', hero);
  var px = 0, py = 0, tx = 0, ty = 0, heroRaf = 0;
  function fitHero() {
    var mob = isMobile(), H0 = innerHeight;
    layers.forEach(function (l) {
      var w = l.offsetWidth, h = mob ? l.offsetHeight : l.offsetHeight - 0.4 * H0;
      var sc = Math.max(w / HERO_IMG[0], h / HERO_IMG[1]), bw = HERO_IMG[0] * sc, bh = HERO_IMG[1] * sc;
      var x = mob ? Math.max(-MOBILE_HERO_SHIFT * bw, w - bw) : (w - bw) * 0.7, y = mob ? 0 : (h - bh) * 0.6;
      l.style.backgroundSize = bw.toFixed(1) + 'px auto';
      l.style.backgroundPosition = x.toFixed(1) + 'px ' + y.toFixed(1) + 'px';
    });
  }
  function heroFrame() {
    heroRaf = 0;
    tx += (px - tx) * 0.06; ty += (py - ty) * 0.06;
    var sy = Math.min(scrollY, innerHeight * 1.2), hh = hero.offsetHeight || 1, p = clamp(sy / hh, 0, 1), mob = isMobile();
    if (mob) {
      layers.forEach(function (l) {
        l.style.transform = 'translate3d(0,' + (sy * (0.18 + +l.getAttribute('data-d') * 0.06)).toFixed(2) + 'px,0)';
      });
      return;
    }
    layers.forEach(function (l) {
      var d = +l.getAttribute('data-d'), m = mob ? 0 : +l.getAttribute('data-p');
      l.style.transform = 'translate3d(' + (-tx * m).toFixed(2) + 'px,' + (-sy * d * 0.35 - ty * m).toFixed(2) + 'px,0) scale(' + (1 + p * d * 0.12).toFixed(4) + ')';
    });
    if (Math.abs(px - tx) > 0.001 || Math.abs(py - ty) > 0.001) heroTick();
  }
  function heroTick() { if (!heroRaf) heroRaf = requestAnimationFrame(heroFrame); }
  fitHero();
  if (!RM) {
    addEventListener('scroll', heroTick, { passive: true });
    addEventListener('pointermove', function (e) { if (e.pointerType !== 'mouse' || scrollY > innerHeight) return; px = e.clientX / innerWidth - 0.5; py = e.clientY / innerHeight - 0.5; heroTick(); });
    heroTick();
  }

  /* petals drifting across the hero */
  var petals = $('#petals'), petalsLive = 0;
  var PETAL = '<svg viewBox="0 0 20 24"><path d="M10 1C15 6 19 12 17 18C15.5 22 12 23 10 21.5C8 23 4.5 22 3 18C1 12 5 6 10 1Z" fill="currentColor"/></svg>';
  function petal() {
    if (RM || D.hidden || petalsLive >= 3 || scrollY > innerHeight || !petals.animate) return;
    var el = D.createElement('span'), sz = 10 + Math.random() * 9, W = petals.offsetWidth, Hh = petals.offsetHeight;
    var y0 = Hh * (0.05 + Math.random() * 0.5), drop = Hh * (0.25 + Math.random() * 0.35), dur = 9000 + Math.random() * 7000, sw = 20 + Math.random() * 30, r0 = Math.random() * 360;
    el.className = 'hm-petal'; el.innerHTML = PETAL;
    el.style.width = sz + 'px'; el.style.height = sz * 1.2 + 'px';
    el.style.color = Math.random() < 0.7 ? '#4a4440' : '#9c6b62';
    el.style.opacity = (0.18 + Math.random() * 0.14).toFixed(2);
    petals.appendChild(el); petalsLive++;
    var k = [];
    for (var i = 0; i <= 8; i++) {
      var t = i / 8;
      k.push({ transform: 'translate3d(' + (W + 40 - (W + 120) * t).toFixed(1) + 'px,' + (y0 + drop * t + Math.sin(t * Math.PI * 3) * sw).toFixed(1) + 'px,0) rotate(' + (r0 - t * 420).toFixed(0) + 'deg) rotateY(' + (t * 720).toFixed(0) + 'deg)' });
    }
    el.animate(k, { duration: dur, easing: 'linear' }).onfinish = function () { el.remove(); petalsLive--; };
  }
  if (!RM) (function loop() { petal(); setTimeout(loop, 2500 + Math.random() * 4500); })();

  /* gallery: cards hang from beams, rendered from the catalogue */
  var shelf = $('#hm-shelf'), shelfDots = $('#hm-shelf-dots'), shelfIds = FEATURED.slice(), shelfCols = 0, shelfMini = false;
  function colsFor() { return innerWidth > MOBILE ? 4 : 0; }
  function idsFor(cat) {
    if (!cat) return FEATURED.slice();
    return sp.catalogue.resources.filter(function (r) { return r.cat === cat; })
      .sort(function (a, b) { return a.rank - b.rank; }).slice(0, 4).map(function (r) { return r.id; });
  }
  function buildShelf() {
    var cols = colsFor(), rows = [], html = '';
    shelfCols = cols; shelfMini = innerWidth <= TABLET;
    if (!cols) rows.push(shelfIds);
    else for (var i = 0; i < shelfIds.length; i += cols) rows.push(shelfIds.slice(i, i + cols));
    rows.forEach(function (ids, r) {
      html += '<div class="hm-row" data-reveal><div class="beam" aria-hidden="true"><i></i></div>' +
        (r === 0 ? '<i class="hm-perch" data-at="beam"></i>' : '') +
        '<div class="hm-cards">' + ids.map(function (id) { return sp.card(id, { mini: innerWidth <= TABLET }); }).join('') + '</div></div>';
    });
    shelf.innerHTML = html;
    $$('.hm-row', shelf).forEach(function (row) { $$('.pcard', row).forEach(function (c, k) { c.style.setProperty('--d', (k * 0.14) + 's'); }); });
    sp.reveal(shelf);
    dots($('.hm-cards', shelf), shelfDots, shelfIds.length);
    perches();
  }
  $$('.hm-tabs .tab').forEach(function (b, _, all) {
    b.addEventListener('click', function () {
      all.forEach(function (x) { x.setAttribute('aria-pressed', x === b); });
      shelfIds = idsFor(b.getAttribute('data-cat'));
      buildShelf();
      $$('.hm-row', shelf).forEach(function (r) { r.classList.add('v'); });
      $$('.pcard', shelf).forEach(function (c) { c.classList.add('v'); });
      tick();
    });
  });

  var shelfTop = $('.hm-shelftop');
  function tabsEnd() { shelfTop.classList.toggle('end', shelfTop.scrollLeft + shelfTop.clientWidth >= shelfTop.scrollWidth - 2); }
  shelfTop.addEventListener('scroll', tabsEnd, { passive: true });

  /* carousel dots for the mobile shelves */
  function dots(track, holder, n) {
    if (!holder) return;
    holder.innerHTML = '';
    if (!track || !isMobile()) return;
    for (var i = 0; i < n; i++) holder.appendChild(D.createElement('i'));
    var items = [].slice.call(track.children);
    function paint() {
      var c = track.scrollLeft + track.clientWidth / 2, best = 0, bd = 1e9;
      items.forEach(function (it, k) { var d = Math.abs(it.offsetLeft + it.offsetWidth / 2 - c); if (d < bd) { bd = d; best = k; } });
      [].forEach.call(holder.children, function (d, k) { d.classList.toggle('on', k === best); });
    }
    track.onscroll = paint;
    paint();
  }
  var screen = $('#hm-screen');
  function screenDots() { dots(screen, $('#hm-screen-dots'), 5); }

  /* stepping stones: the copy patch sits under each stone */
  function stonePatches() {
    $$('.hm-stone').forEach(function (s) { var r = $('.hm-rock img', s); if (r && r.offsetHeight) s.style.setProperty('--rock-h', r.offsetHeight + 'px'); });
  }

  /* catalogue: the handscroll unrolls with the page */
  var hs = $('#hs'), sheet = $('#sheet'), strip = $('#strip'), rr = $('#rr'), hsn = $('#hsn'), stations = $$('.hm-stn', strip);
  var UNROLL = 0.2, ROD_INSET = 43, SHEET_MAX = 1400;
  function handscroll() {
    if (RM || isMobile()) { sheet.style.clipPath = ''; strip.style.transform = ''; rr.style.transform = ''; return; }
    var vh = innerHeight, r = hs.getBoundingClientRect(), span = hs.offsetHeight - vh;
    var p = clamp(-r.top / Math.max(span, 1), 0, 1), sw = sheet.offsetWidth;
    var g = parseFloat(getComputedStyle(sheet.parentNode).marginLeft) || 48;
    var stw = strip.scrollWidth, vis = Math.min(stw, innerWidth - 2 * g - 40, SHEET_MAX), u, shift;
    if (p < UNROLL) { u = 0.06 + 0.94 * p / UNROLL; shift = 0; } else { u = 1; shift = (p - UNROLL) / (1 - UNROLL) * Math.max(stw - vis, 0); }
    var edge = u * vis;
    sheet.style.clipPath = 'inset(0 ' + (sw - edge).toFixed(1) + 'px 0 0)';
    rr.style.transform = 'translate3d(' + (edge - ROD_INSET).toFixed(1) + 'px,0,0)';
    strip.style.transform = 'translate3d(' + (-shift).toFixed(1) + 'px,0,0)';
    var c = 0;
    stations.forEach(function (s, i) { if (i && s.offsetLeft - shift < edge - s.offsetWidth * 0.45) c = i; });
    hsn.textContent = Math.max(c, 1);
  }

  /* questions: sliding doors, an accordion at narrower widths */
  var doors = $('#doors'), drs = $$('.hm-dr', doors), doorPerch = $('.hm-trk .hm-perch', doors), openI = 0;
  var OPEN_GROW = 3.19, DOOR_GAP = 14, DOOR_PERCH = 91;
  function doorSize() {
    var w = $('.hm-drs', doors).clientWidth;
    doors.style.setProperty('--ow', Math.round((w - DOOR_GAP * 3) * OPEN_GROW / (OPEN_GROW + 3) - 16) + 'px');
  }
  function perchAt(i) {
    doorPerch.style.left = DOOR_PERCH + '%';
  }
  function setDoor(i) {
    openI = i;
    drs.forEach(function (d, k) { d.classList.toggle('on', k === i); $('.hm-dr-face', d).setAttribute('aria-expanded', k === i); });
    if (i > -1) perchAt(i);
  }
  drs.forEach(function (d, i) {
    $('.hm-dr-face', d).addEventListener('click', function () {
      if (innerWidth <= TABLET) { setDoor(openI === i ? -1 : i); tick(); return; }
      if (i === openI) return;
      setDoor(i); hop();
    });
  });
  doors.addEventListener('keydown', function (e) {
    if (innerWidth <= TABLET || !e.target.closest('.hm-dr-face')) return;
    var n = drs.length, k = e.key, to = -1;
    if (k === 'ArrowRight' || k === 'ArrowDown') to = (openI + 1) % n;
    if (k === 'ArrowLeft' || k === 'ArrowUp') to = (openI + n - 1) % n;
    if (to < 0) return;
    e.preventDefault(); setDoor(to); hop();
    $('.hm-dr-face', drs[to]).focus({ preventScroll: true });
  });
  doorSize(); perchAt(0);

  /* the magpie: one bird, one perch per section, desktop only */
  var pie = $('#pie'), imgs = {}, dim = {};
  var POSE = { pl: [0.7189, 0.35, 0.578, 1.11], pr: [0.9389, 0.665, 0.578, 1.11], pb: [0.7583, 0.77, 0.578, 1.11], ld: [1.375, 0.70, 0.94, 0.88], fu: [1.5306, 0.58, 0.62, 0.79], fd: [1.5611, 0.58, 0.60, 0.79], st: [2.0972, 0.78, 0.955, 0.72] };
  $$('img', pie).forEach(function (i) { imgs[i.getAttribute('data-s')] = i; });
  var P = [];
  function perches() {
    var row = $('.hm-row', shelf);
    P = [
      { m: $('.hm-perch[data-at=beam]', shelf), t: row, pose: 'pr', row: row },
      { m: $('.hm-perch[data-at=stone]'), t: $('.hm-stones'), pose: 'st', flip: 1 },
      { m: doorPerch, t: doors, pose: 'pl' },
      { m: $('.hm-perch[data-at=roof]'), t: $('#close'), pose: 'pb' }
    ];
    if (cur > -1 && mode === 'sit') follow();
  }
  function sizeBird() {
    var Hb = isMobile() ? 58 : clamp(innerWidth * 0.0885, 96, 180);
    Object.keys(POSE).forEach(function (k) { var h = Hb * POSE[k][3], w = h * POSE[k][0]; imgs[k].style.width = w.toFixed(1) + 'px'; dim[k] = [w, h]; });
  }
  var cur = -1, mode = 'hid', bx = 0, by = 0, shown = '', flyRaf = 0, birdOn = false;
  function at(i) { var r = P[i].m.getBoundingClientRect(); return [r.left + scrollX, r.top + scrollY]; }
  function draw(k, x, y, flip) {
    if (shown !== k) { if (shown) imgs[shown].classList.remove('s'); imgs[k].classList.add('s'); shown = k; }
    var d = dim[k], s = POSE[k], im = imgs[k];
    im.style.transformOrigin = (s[1] * d[0]).toFixed(1) + 'px ' + (s[2] * d[1]).toFixed(1) + 'px';
    im.style.transform = 'translate3d(' + (x - s[1] * d[0]).toFixed(1) + 'px,' + (y - s[2] * d[1]).toFixed(1) + 'px,0)' + (flip ? ' scaleX(-1)' : '');
  }
  function want() {
    if (!birdOn) return -1;
    var vh = innerHeight, w = -1, mob = isMobile();
    P.forEach(function (p, i) { if ((!mob || !i) && p.m && p.t && p.t.getBoundingClientRect().top < vh * (mob ? 0.7 : 0.62)) w = i; });
    return w;
  }
  function fly(to, leave) {
    var vh = innerHeight, from = [bx, by], goal = leave ? [bx + innerWidth * 0.3, scrollY - 260] : at(to);
    if (mode === 'hid') from = isMobile() ? [goal[0] - innerWidth * 0.98, scrollY + innerHeight * 0.12] : [goal[0] + innerWidth * 0.28, scrollY - 200];
    else if (from[1] < scrollY - 240) from[1] = scrollY - 240;
    else if (from[1] > scrollY + vh + 240) from[1] = scrollY + vh + 240;
    pie.classList.add('on'); mode = 'fly'; cur = to;
    P.forEach(function (p) { if (p.m) p.m.classList.remove('has'); });
    var d0 = Math.hypot(goal[0] - from[0], goal[1] - from[1]), mob = isMobile(), dur = RM ? 0 : mob ? clamp(d0 * 1.7, 1100, 1600) : clamp(d0 * 1.15, 850, 1700), t0 = performance.now(), flip = goal[0] < from[0];
    cancelAnimationFrame(flyRaf);
    (function step(t) {
      var k = dur ? clamp((t - t0) / dur, 0, 1) : 1, e = k < 0.5 ? 4 * k * k * k : 1 - Math.pow(-2 * k + 2, 3) / 2, g = leave ? goal : at(to);
      var lift = Math.min(mob ? 50 : 180, d0 * 0.22), cx = (from[0] + g[0]) / 2, cy = Math.min(from[1], g[1]) - lift;
      bx = (1 - e) * (1 - e) * from[0] + 2 * (1 - e) * e * cx + e * e * g[0];
      by = (1 - e) * (1 - e) * from[1] + 2 * (1 - e) * e * cy + e * e * g[1];
      if (k < 1) { draw(k > 0.9 && !leave ? 'ld' : (Math.floor(t / 105) % 2 ? 'fu' : 'fd'), bx, by, flip); flyRaf = requestAnimationFrame(step); }
      else if (leave) { pie.classList.remove('on'); mode = 'hid'; cur = -1; check(); }
      else {
        mode = 'sit'; bx = g[0]; by = g[1]; draw(P[to].pose, bx, by, P[to].flip); P[to].m.classList.add('has'); settle();
        if (P[to].row) { var rw = P[to].row; rw.classList.add('dip'); setTimeout(function () { rw.classList.remove('dip'); }, 260); }
        check();
      }
    })(t0);
  }
  function hop() { if (cur === 2 && mode === 'sit') setTimeout(follow, 1100); }
  function settle() { var t1 = performance.now(); (function s(t) { follow(); if (t - t1 < 1700 && mode === 'sit') requestAnimationFrame(s); })(t1); }
  function follow() { if (mode === 'sit' && P[cur] && P[cur].m) { var q = at(cur); bx = q[0]; by = q[1]; draw(P[cur].pose, bx, by, P[cur].flip); } }
  function check() {
    if (mode === 'fly') return;
    var w = want();
    if (w === cur) return;
    if (w < 0) { if (mode === 'sit') fly(-1, 1); } else fly(w);
  }

  /* scroll driven pieces: clouds, studio, paintings */
  var CLOUD_RATE = [[-0.05, 0.08], [0.04, 0.13], [0.06, 0.07], [-0.07, 0.2], [0.08, 0.24], [-0.04, 0.16]];
  var clouds = $$('.hm-cloud').map(function (c, k) { return { el: c, cls: $$('.cl', c), amp: k ? 0.8 : 1 }; });
  var studio = $('.hm-studio'), big = $('.hm-big', studio), artA = $('.hm-ground-a i'), artB = $('#hm-art-b');
  var raf = 0;
  function frame() {
    raf = 0;
    var vh = innerHeight, r;
    if (!RM && !isMobile()) {
      clouds.forEach(function (cb) {
        var t = cb.el.getBoundingClientRect().top;
        if (t > -vh && t < vh * 1.8) { var c = (t - vh * 0.5) * cb.amp; cb.cls.forEach(function (el, i) { var q = CLOUD_RATE[i % 6]; el.style.translate = (c * q[0]).toFixed(1) + 'px ' + (c * -q[1]).toFixed(1) + 'px'; }); }
      });
      r = studio.getBoundingClientRect();
      if (r.bottom > 0 && r.top < vh) { var q = clamp((vh - r.top) / (r.height + vh), 0, 1); big.style.translate = '0 ' + ((0.5 - q) * 90).toFixed(1) + 'px'; }
      r = artA.parentNode.getBoundingClientRect();
      if (r.bottom > 0 && r.top < vh) artA.style.transform = 'translate3d(0,' + ((0.5 - (r.top + r.height / 2) / vh) * 60).toFixed(1) + 'px,0)';
      r = artB.parentNode.getBoundingClientRect();
      if (r.top < vh) artB.style.transform = 'translate3d(0,' + (Math.max(r.bottom - vh, 0) * 0.1).toFixed(1) + 'px,0)';
      handscroll();
    }
    if (mode === 'sit') follow();
    check();
  }
  function tick() { if (!raf) raf = requestAnimationFrame(frame); }

  var PAINT_B = { ratio: 4250 / 2400, shown: 0.524, perch: [0.547, 0.7475] };
  function footHeight() {
    var f = $('.foot'); if (f) $('#close').style.setProperty('--fh', f.offsetHeight + 'px');
    var ground = artB.parentNode, perch = $('.hm-perch', artB), W = ground.offsetWidth;
    if (isMobile()) { artB.style.height = ''; artB.style.transform = ''; perch.style.left = ''; perch.style.top = ''; return; }
    var h = Math.max(W * PAINT_B.ratio, ground.offsetHeight / PAINT_B.shown), iw = h / PAINT_B.ratio;
    artB.style.height = h.toFixed(1) + 'px';
    perch.style.left = ((W - iw) / 2 + PAINT_B.perch[0] * iw).toFixed(1) + 'px';
    perch.style.top = (PAINT_B.perch[1] * 100) + '%';
  }
  function remeasure() {
    if (colsFor() !== shelfCols || (innerWidth <= TABLET) !== shelfMini) buildShelf();
    fitHero(); heroTick(); tabsEnd(); doorSize(); if (openI > -1) perchAt(openI); sizeBird(); footHeight(); stonePatches(); screenDots(); handscroll(); tick();
  }

  buildShelf();
  tabsEnd();
  sizeBird();
  footHeight();
  stonePatches();
  screenDots();
  handscroll();
  addEventListener('scroll', tick, { passive: true });
  addEventListener('resize', function () { fitHero(); heroTick(); tick(); });
  D.addEventListener('sp:remeasure', remeasure);
  addEventListener('load', function () { footHeight(); stonePatches(); tick(); });
  function wake() { birdOn = true; tick(); }
  if (RM) wake(); else D.addEventListener('sp:go', function once() { D.removeEventListener('sp:go', once); setTimeout(wake, 600); });
  tick();

  sp.home = {
    state: function () { return { shelf: shelfIds, cols: shelfCols, door: openI, bird: { perch: cur, mode: mode, at: [Math.round(bx), Math.round(by)] } }; },
    door: setDoor,
    remeasure: remeasure
  };
})();
