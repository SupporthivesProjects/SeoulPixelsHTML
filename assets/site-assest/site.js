(function () {
  console.log("JavaScript site file is working!");
  'use strict';

  var VERSION = '1.0';
  var BUILT = '2026-11-25';

  var D = document, H = D.documentElement, B = D.body;
  var RM = matchMedia('(prefers-reduced-motion: reduce)').matches;
  var FINE = matchMedia('(pointer: fine)').matches;
  var PAGE = B.getAttribute('data-page') || '';
  var IMG = 'assets/img/';

  var $ = function (s, r) { return (r || D).querySelector(s); };
  var $$ = function (s, r) { return [].slice.call((r || D).querySelectorAll(s)); };
  var clamp = function (v, a, b) { return Math.min(Math.max(v, a), b); };
  var emit = function (name, detail) { D.dispatchEvent(new CustomEvent(name, { detail: detail })); };
  var esc = function (s) { return String(s).replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]; }); };

  /* storage: wrapped, with a memory fallback */
  var memory = {};
  function storage(kind) {
    return {
      get: function (k) {
        try { var v = window[kind].getItem(k); if (v !== null) return JSON.parse(v); } catch (e) {}
        return memory.hasOwnProperty(kind + k) ? memory[kind + k] : null;
      },
      set: function (k, v) {
        memory[kind + k] = v;
        try { window[kind].setItem(k, JSON.stringify(v)); } catch (e) {}
      },
      del: function (k) {
        delete memory[kind + k];
        try { window[kind].removeItem(k); } catch (e) {}
      }
    };
  }
  var LS = storage('localStorage'), SS = storage('sessionStorage');

  /* catalogue */
  var CAT = window.CATALOGUE || { resources: [], services: [], categories: [], subjects: [] };
  var BY = {};
  CAT.resources.forEach(function (r) { BY[r.id] = r; });
  var COVER = {};
  (window.COVERS || []).forEach(function (id) { COVER[id] = 1; });

  /* money */
  var RATES = { USD: 1, AUD: 1.53, CAD: 1.40, EUR: 0.95, GBP: 0.79 };
  var RATES_DATE = '25 November 2026';
  var CURRENCIES = { USD: ['$', 'US dollar'], AUD: ['A$', 'Australian dollar'], CAD: ['C$', 'Canadian dollar'], EUR: ['€', 'Euro'], GBP: ['£', 'Pound sterling'] };
  var PROMOS = { SEOUL10: 0.10 };

  function code(c) { return RATES[c] ? c : currency(); }
  function toCents(usd, c) { return Math.round(+(usd * RATES[code(c)] * 100).toFixed(6)); }
  function fmtCents(cents, c) {
    c = code(c);
    var n = Math.abs(cents) / 100;
    return (cents < 0 ? '−' : '') + CURRENCIES[c][0] + n.toLocaleString('en-GB', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
  }
  function price(usd, c) { return fmtCents(toCents(usd, c), c); }
  function promoRate(p) { return PROMOS[String(p || '').trim().toUpperCase()] || 0; }
  function totals(ids, c, promo) {
    c = code(c);
    var lines = (ids || []).filter(function (id) { return BY[id]; }).map(function (id) {
      var cents = toCents(BY[id].usd, c);
      return { id: id, title: BY[id].title, cat: BY[id].cat, cents: cents, amount: cents / 100, text: fmtCents(cents, c) };
    });
    var sub = lines.reduce(function (s, l) { return s + l.cents; }, 0);
    var rate = promoRate(promo);
    var disc = Math.round(sub * rate);
    return {
      currency: c, lines: lines, promo: rate ? String(promo).trim().toUpperCase() : null,
      subtotal: sub / 100, discount: disc / 100, total: (sub - disc) / 100,
      text: { subtotal: fmtCents(sub, c), discount: fmtCents(disc, c), total: fmtCents(sub - disc, c) }
    };
  }

  /* the cart starts empty; clears the old demo cart once for returning visitors */
  if (!LS.get('sp.fresh')) { LS.set('sp.cart', []); LS.set('sp.fresh', 1); }

  /* consent: one gate every optional script passes through */
  var CONSENT_KEYS = ['preferences', 'analytics', 'marketing'];
  var consent = SS.get('sp.consent');
  var queued = [];
  function allowed(cat) { return cat === 'necessary' || !!(consent && consent[cat]); }
  function setConsent(v) {
    consent = { preferences: !!v.preferences, analytics: !!v.analytics, marketing: !!v.marketing, at: Date.now() };
    SS.set('sp.consent', consent);
    if (consent.preferences) LS.set('sp.cur', currency());
    else LS.del('sp.cur');
    queued = queued.filter(function (q) { if (allowed(q.cat)) { try { q.fn(); } catch (e) {} return false; } return true; });
    emit('sp:consent', consent);
  }
  function whenAllowed(cat, fn) {
    if (allowed(cat)) { try { fn(); } catch (e) {} } else queued.push({ cat: cat, fn: fn });
  }

  /* currency */
  function currency() { var c = SS.get('sp.cur') || LS.get('sp.cur'); return RATES[c] ? c : 'USD'; }
  function setCurrency(c) {
    c = String(c || '').toUpperCase();
    if (!RATES[c]) return currency();
    SS.set('sp.cur', c);
    if (allowed('preferences')) LS.set('sp.cur', c);
    paintCurrency();
    emit('sp:currency', { currency: c });
    return c;
  }
  function paintCurrency() {
    var c = currency();
    $$('[data-cur-label]').forEach(function (el) { el.textContent = c; });
    $$('.cur-list[data-currency] li').forEach(function (li) { li.setAttribute('aria-selected', li.getAttribute('data-v') === c); });
    paintPrices();
  }
  function paintPrices(root) {
    var c = currency();
    $$('[data-price]', root).forEach(function (el) { var r = BY[el.getAttribute('data-price')]; if (r) el.textContent = price(r.usd, c); });
    $$('[data-usd]', root).forEach(function (el) { el.textContent = price(+el.getAttribute('data-usd'), c); });
  }

  /* cart */
  function cartIds() { var a = LS.get('sp.cart'); return Array.isArray(a) ? a.filter(function (id) { return BY[id]; }) : []; }
  function cartSave(a) { LS.set('sp.cart', a); paintCart(); emit('sp:cart', { ids: a.slice() }); }
  var cart = {
    ids: cartIds,
    count: function () { return cartIds().length; },
    has: function (id) { return cartIds().indexOf(String(id)) > -1; },
    add: function (id) {
      id = String(id);
      if (!BY[id]) return 'unknown';
      var a = cartIds();
      if (a.indexOf(id) > -1) return 'already';
      a.push(id); cartSave(a); pulseCart();
      return 'added';
    },
    remove: function (id) { cartSave(cartIds().filter(function (x) { return x !== String(id); })); },
    clear: function () { cartSave([]); },
    totals: function (c, promo) { return totals(cartIds(), c, promo); }
  };
  function paintCart() {
    var n = cartIds().length;
    $$('[data-cart-count]').forEach(function (el) { el.textContent = n; });
    $$('[data-add]').forEach(paintAdd);
  }
  function pulseCart() {
    $$('.nav-cart').forEach(function (el) { el.classList.remove('pulse'); void el.offsetWidth; el.classList.add('pulse'); });
  }

  /* add to cart buttons: [data-add="043"] */
  var ADD_TEXT = { rest: 'Add to cart', added: 'Added', inCart: 'In cart', already: 'Already in cart' };
  function addLabel(btn) { return btn.querySelector('[data-add-label]') || btn.querySelector('span') || btn; }
  function paintAdd(btn) {
    if (btn._say) return;
    var inCart = cart.has(btn.getAttribute('data-add'));
    btn.classList.toggle('done', inCart);
    btn.setAttribute('aria-pressed', inCart);
    addLabel(btn).textContent = inCart ? (btn.getAttribute('data-label-in') || ADD_TEXT.inCart) : (btn.getAttribute('data-label') || ADD_TEXT.rest);
  }
  function sayAdd(btn, text) {
    var lab = addLabel(btn);
    btn._say = 1; lab.textContent = text; btn.classList.add('say', 'done');
    clearTimeout(btn._t);
    btn._t = setTimeout(function () { btn._say = 0; btn.classList.remove('say'); paintAdd(btn); }, 1800);
  }
  D.addEventListener('click', function (e) {
    var btn = e.target.closest('[data-add]');
    if (!btn) return;
    e.preventDefault();
    var r = cart.add(btn.getAttribute('data-add'));
    if (r === 'added') { sayAdd(btn, btn.getAttribute('data-label-added') || ADD_TEXT.added); swayCard(btn); }
    else if (r === 'already') sayAdd(btn, btn.getAttribute('data-label-already') || ADD_TEXT.already);
  });

  function swayCard(btn) {
    var sw = btn.closest('.pcard') && btn.closest('.pcard').querySelector('.pcard-swing');
    if (!sw || RM) return;
    sw.classList.remove('sway'); void sw.offsetWidth; sw.classList.add('sway');
  }

  /* account */
  var DEMO_USER = { name: 'John Smith', email: 'john@example.com' };
  function user() { return LS.get('sp.user'); }
  function signIn(u) { LS.set('sp.user', u || DEMO_USER); paintAuth(); emit('sp:auth', { signedIn: true }); return user(); }
  function signOut() { LS.del('sp.user'); paintAuth(); emit('sp:auth', { signedIn: false }); }
  function paintAuth() {
    var u = user();
    H.classList.toggle('signed-in', !!u);
    $$('[data-user-name]').forEach(function (el) { el.textContent = u ? u.name : ''; });
    $$('[data-user-email]').forEach(function (el) { el.textContent = u ? u.email : ''; });
  }
  if (B.hasAttribute('data-signin') && !user()) LS.set('sp.user', DEMO_USER);
  $$('.menu-signed .who').forEach(function (w) {
    var a = D.createElement('a');
    a.className = 'who'; a.href = 'account-library.html';
    a.innerHTML = '<b data-user-name>John Smith</b>';
    w.parentNode.replaceChild(a, w);
  });

  /* orders */
  var DEMO_ORDERS = [
    { id: 'SP-000148', date: '2026-11-19', items: ['112', '025', '117'], promo: 'SEOUL10' },
    { id: 'SP-000131', date: '2026-11-02', items: ['032'], promo: null }
  ];
  function orders() { var o = LS.get('sp.orders'); return Array.isArray(o) ? o : DEMO_ORDERS.slice(); }
  function orderTotals(o, c) { return totals(o.items, c, o.promo); }
  function recordOrder(promo) {
    var ids = cartIds();
    var o = { id: 'SP-000148', date: '2026-11-19', items: ids.length ? ids : DEMO_ORDERS[0].items.slice(), promo: promo === undefined ? (SS.get('sp.promo') || null) : promo };
    var list = orders().filter(function (x) { return x.id !== o.id; });
    list.unshift(o);
    LS.set('sp.orders', list);
    SS.set('sp.lastOrder', o);
    return o;
  }
  function lastOrder() { return SS.get('sp.lastOrder') || orders()[0]; }
  function fmtDate(iso, long) {
    var d = new Date(iso + 'T12:00:00');
    return d.toLocaleDateString('en-GB', { day: 'numeric', month: long ? 'long' : 'short', year: 'numeric' });
  }
  function pay(ok) {
    if (ok === false) { go('payment-error.html'); return 'payment-error.html'; }
    recordOrder();
    cart.clear();
    SS.del('sp.promo');
    go('payment-complete.html');
    return 'payment-complete.html';
  }
  function next(fallback) {
    var n = new URLSearchParams(location.search).get('next');
    return n && /^[a-z0-9-]+\.html(\?[a-z0-9=&-]*)?$/i.test(n) ? n : (fallback || 'index.html');
  }

  /* markup helpers for page builds */
  var TASSEL = '<svg class="pcard-tassel" viewBox="0 0 12 34" aria-hidden="true"><rect x="5" width="2" height="12" fill="#B32A2A"/><path d="M3 16H9L12 34H0Z" fill="#B32A2A"/><path d="M2 16V34M4.5 16V34M7 16V34M9.5 16V34" stroke="#8F1F1F" stroke-width=".8"/><circle cx="6" cy="14" r="4" fill="#B32A2A"/></svg>';
  function coverHTML(id, cls) {
    var r = BY[id];
    var img = r && COVER[id] ? '<img src="' + IMG + 'covers/' + id + '.jpg" width="1200" height="675" alt="Cover of ' + esc(r.title) + '" loading="lazy" decoding="async">' : '';
    return '<span class="' + (cls || 'cover') + '"' + (img ? '' : ' data-empty') + '>' + img + '</span>';
  }
  function thumbHTML(id) {
    var r = BY[id];
    var img = r && COVER[id] ? '<img src="' + IMG + 'covers/' + id + '.jpg" width="112" height="112" alt="" loading="lazy" decoding="async">' : '';
    return '<span class="thumb"' + (img ? '' : ' data-empty') + '>' + img + '</span>';
  }
  function cardHTML(id, o) {
    o = o || {};
    var r = BY[id]; if (!r) return '';
    var h = o.heading || 'h3';
    return '<article class="pcard' + (o.mini ? ' mini' : '') + '" data-id="' + id + '">' +
      '<i class="pcard-pin" aria-hidden="true"></i>' +
      '<svg class="pcard-rod" viewBox="0 0 327 59" preserveAspectRatio="none" aria-hidden="true"><path d="M0.2 59L163.7 4L327.2 59" vector-effect="non-scaling-stroke"/></svg>' +
      '<div class="pcard-swing"><div class="pcard-paper">' + coverHTML(id) +
      '<div class="pcard-body"><div><p class="pcard-cat">' + esc(r.cat) + '</p><' + h + ' class="pcard-title"><a href="product.html?id=' + id + '">' + esc(r.title) + '</a></' + h + '></div>' +
      '<div class="pcard-rule"></div><div class="pcard-row"><span class="price" data-price="' + id + '">' + price(r.usd) + '</span>' +
      '<button type="button" class="addseal" data-add="' + id + '" aria-label="Add ' + esc(r.title) + ' to cart"><b aria-hidden="true">+</b><span>Add to cart</span></button></div></div></div>' +
      TASSEL + '</div></article>';
  }
  function rackCols() { var w = innerWidth; return w > 1100 ? 3 : w > 820 ? 2 : 1; }
  var racks = [];
  function rack(el, ids, o) {
    if (typeof el === 'string') el = $(el);
    if (!el) return;
    var rec = racks.filter(function (x) { return x.el === el; })[0];
    if (!rec) { rec = { el: el }; racks.push(rec); }
    rec.ids = ids.slice(); rec.o = o || {}; rec.cols = rackCols();
    el.classList.add('rack');
    var html = '';
    for (var i = 0; i < ids.length; i += rec.cols) {
      html += '<div class="rack-row"><div class="beam" aria-hidden="true"><i></i></div><div class="rack-cards">' +
        ids.slice(i, i + rec.cols).map(function (id) { return cardHTML(id, rec.o); }).join('') + '</div></div>';
    }
    el.innerHTML = html;
    $$('.rack-row', el).forEach(function (row) { $$('.pcard', row).forEach(function (c, k) { c.style.setProperty('--d', (k * 0.14) + 's'); }); });
    paintCart();
    observe(el);
    return el;
  }
  function pages(current, total) {
    var out = [];
    if (total <= 7) { for (var i = 1; i <= total; i++) out.push(i); return out; }
    var s = Math.max(1, Math.min(current - 2, total - 6));
    if (current <= 4) s = 1;
    var e = Math.min(total - 1, s + 5);
    for (var p = s; p <= e; p++) out.push(p);
    if (e < total - 1) out.push('…');
    out.push(total);
    if (s > 1) { out.unshift('…'); out.unshift(1); }
    return out;
  }

  /* reveals */
  var started = false, io = null, pendingObs = [];
  function prepLines(root) {
    $$('[data-l]', root).forEach(function (h) {
      $$('.ln>span', h).forEach(function (s, i) { if (!s.style.getPropertyValue('--d')) s.style.setProperty('--d', (i * 0.1) + 's'); });
    });
  }
  function observe(root) {
    var els = $$('[data-r],[data-l],[data-g],.pcard,[data-reveal]', root);
    if (root && root.matches && root.matches('[data-r],[data-l],[data-g],[data-reveal]')) els.push(root);
    prepLines(root);
    if (RM) { els.forEach(function (el) { el.classList.add('v'); }); return; }
    if (!started) { pendingObs = pendingObs.concat(els); return; }
    els.forEach(function (el) { io.observe(el); });
  }
  function startReveals() {
    if (started) return;
    started = true;
    H.classList.add('go'); B.classList.add('go');
    if (RM) { observe(); return; }
    io = new IntersectionObserver(function (es) {
      es.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('v'); io.unobserve(e.target); } });
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.01 });
    pendingObs.concat($$('[data-r],[data-l],[data-g],.pcard,[data-reveal]')).forEach(function (el) { io.observe(el); });
    pendingObs = [];
    prepLines();
    emit('sp:go');
  }

  /* smooth scroll: lerp on wheel and trackpad only; touch stays native; reduced motion is static */
  var smooth = { lerp: 0.085, on: !RM && FINE, y: scrollY, target: scrollY, raf: 0, busy: false };
  function canScrollInside(el, dy) {
    for (; el && el !== B && el !== H; el = el.parentElement) {
      var cs = getComputedStyle(el);
      if (/(auto|scroll)/.test(cs.overflowY) && el.scrollHeight > el.clientHeight + 1) {
        if (dy > 0 ? el.scrollTop + el.clientHeight < el.scrollHeight - 1 : el.scrollTop > 0) return true;
      }
    }
    return false;
  }
  function maxScroll() { return Math.max(0, H.scrollHeight - innerHeight); }
  function smoothStep() {
    smooth.raf = 0;
    smooth.y += (smooth.target - smooth.y) * smooth.lerp;
    if (Math.abs(smooth.target - smooth.y) < 0.5) smooth.y = smooth.target;
    var dpr = devicePixelRatio || 1;
    smooth.busy = true;
    scrollTo(scrollX, Math.round(smooth.y * dpr) / dpr);
    if (smooth.y !== smooth.target) smooth.raf = requestAnimationFrame(smoothStep);
    else setTimeout(function () { smooth.busy = false; }, 30);
  }
  if (smooth.on) {
    addEventListener('wheel', function (e) {
      if (!smooth.on || e.ctrlKey || e.defaultPrevented || Math.abs(e.deltaX) > Math.abs(e.deltaY)) return;
      if (B.classList.contains('menu-open') || B.classList.contains('pop-open') || H.classList.contains('door-run') || H.classList.contains('pt-lock')) return;
      if (canScrollInside(e.target, e.deltaY)) return;
      e.preventDefault();
      var d = e.deltaY * (e.deltaMode === 1 ? 40 : e.deltaMode === 2 ? innerHeight : 1);
      if (!smooth.raf) smooth.y = scrollY;
      smooth.target = clamp((smooth.raf ? smooth.target : scrollY) + d, 0, maxScroll());
      if (!smooth.raf) smooth.raf = requestAnimationFrame(smoothStep);
    }, { passive: false });
    addEventListener('scroll', function () { if (!smooth.busy && !smooth.raf) { smooth.y = smooth.target = scrollY; } }, { passive: true });
    addEventListener('keydown', function () { if (smooth.raf) { cancelAnimationFrame(smooth.raf); smooth.raf = 0; smooth.busy = false; } });
  }

  /* nav: blurs to a solid bar once the page moves */
  var nav = $('.nav');
  function navState() { if (nav && !H.classList.contains('pt-lock')) nav.classList.toggle('solid', scrollY > 20); }
  addEventListener('scroll', navState, { passive: true });

  var SECTION = { product: 'shop', shop: 'shop', 'design-services': 'services', about: 'about', faq: 'faq', contact: 'contact' };
  function markCurrent() {
    var s = SECTION[PAGE];
    $$('[data-nav]').forEach(function (a) {
      if (a.getAttribute('data-nav') === s) a.setAttribute('aria-current', 'page'); else a.removeAttribute('aria-current');
    });
  }

  /* listbox used by the currency dropdown and branded selects */
  function listbox(root, button, list, pick) {
    var opts = function () { return $$('[role=option]', list); };
    function open(o, focus) {
      root.classList.toggle('on', o);
      button.setAttribute('aria-expanded', o);
      if (o && focus) { var sel = opts().filter(function (x) { return x.getAttribute('aria-selected') === 'true'; })[0] || opts()[0]; if (sel) sel.focus(); }
    }
    button.addEventListener('click', function (e) { e.preventDefault(); e.stopPropagation(); open(!root.classList.contains('on'), e.detail === 0); });
    list.addEventListener('click', function (e) { var li = e.target.closest('[role=option]'); if (!li) return; e.stopPropagation(); pick(li); open(false); button.focus(); });
    root.addEventListener('keydown', function (e) {
      var o = opts(), i = o.indexOf(D.activeElement);
      if (e.key === 'Escape') { if (root.classList.contains('on')) { e.stopPropagation(); open(false); button.focus(); } }
      else if (e.key === 'ArrowDown') { e.preventDefault(); if (!root.classList.contains('on')) open(true, true); else o[Math.min(i + 1, o.length - 1)].focus(); }
      else if (e.key === 'ArrowUp') { e.preventDefault(); if (i > 0) o[i - 1].focus(); }
      else if (e.key === 'Home' && i > -1) { e.preventDefault(); o[0].focus(); }
      else if (e.key === 'End' && i > -1) { e.preventDefault(); o[o.length - 1].focus(); }
      else if ((e.key === 'Enter' || e.key === ' ') && i > -1) { e.preventDefault(); pick(o[i]); open(false); button.focus(); }
    });
    D.addEventListener('click', function () { open(false); });
    return { open: open };
  }
  function currencyItems() {
    return Object.keys(RATES).map(function (c) {
      return '<li role="option" tabindex="-1" data-v="' + c + '" aria-selected="' + (c === currency()) + '"><b>' + c + '</b><span>' + CURRENCIES[c][1] + '</span></li>';
    }).join('');
  }
  function initCurrency() {
    $$('.cur').forEach(function (root) {
      var btn = $('button', root), list = $('.cur-list', root);
      if (!btn || !list) return;
      list.setAttribute('data-currency', '');
      if (!list.children.length) list.innerHTML = currencyItems();
      listbox(root, btn, list, function (li) { setCurrency(li.getAttribute('data-v')); });
    });
  }

  /* branded select: <div class="field-box field-select"><select data-select>…</select></div> */
  function initSelects(root) {
    $$('select[data-select]', root).forEach(function (sel) {
      if (sel._sp) return; sel._sp = 1;
      var box = sel.closest('.field-box');
      if (!box) return;
      sel.tabIndex = -1; sel.setAttribute('aria-hidden', 'true'); sel.style.pointerEvents = 'none';
      var val = $('.field-value', box);
      if (!val) { val = D.createElement('span'); val.className = 'field-value'; (($('.field-copy', box)) || box).appendChild(val); }
      var btn = D.createElement('button');
      btn.type = 'button'; btn.className = 'vh-btn'; btn.setAttribute('aria-haspopup', 'listbox'); btn.setAttribute('aria-expanded', 'false');
      btn.style.cssText = 'position:absolute;inset:0;width:100%;opacity:0';
      var lab = $('.field-label', box); if (lab) btn.setAttribute('aria-label', lab.textContent);
      box.appendChild(btn);
      var list = D.createElement('ul');
      list.className = 'cur-list'; list.setAttribute('role', 'listbox');
      [].slice.call(sel.options).forEach(function (o) {
        if (o.disabled && !o.value) return;
        var li = D.createElement('li');
        li.setAttribute('role', 'option'); li.tabIndex = -1; li.setAttribute('data-v', o.value); li.innerHTML = '<b>' + esc(o.textContent) + '</b>';
        list.appendChild(li);
      });
      box.appendChild(list);
      function paint() {
        var o = sel.options[sel.selectedIndex];
        var empty = !o || !o.value;
        val.textContent = o ? o.textContent : '';
        val.classList.toggle('ph', empty);
        $$('li', list).forEach(function (li) { li.setAttribute('aria-selected', li.getAttribute('data-v') === sel.value); });
      }
      listbox(box, btn, list, function (li) { sel.value = li.getAttribute('data-v'); sel.dispatchEvent(new Event('change', { bubbles: true })); });
      sel.addEventListener('change', paint);
      var d = Object.getOwnPropertyDescriptor(HTMLSelectElement.prototype, 'value');
      Object.defineProperty(sel, 'value', { get: function () { return d.get.call(this); }, set: function (v) { d.set.call(this, v); paint(); } });
      paint();
    });
  }

  /* forms: password eye, file name, captcha stub, consent, validation */
  function initForms(root) {
    initSelects(root);
    $$('[data-eye]', root).forEach(function (b) {
      if (b._sp) return; b._sp = 1;
      b.addEventListener('click', function () {
        var inp = b.closest('.field-box').querySelector('input');
        var show = inp.type === 'password';
        inp.type = show ? 'text' : 'password';
        b.setAttribute('aria-pressed', show);
        b.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
      });
    });
    $$('.field-file input[type=file]', root).forEach(function (inp) {
      if (inp._sp) return; inp._sp = 1;
      inp.addEventListener('change', function () {
        var box = inp.closest('.field-box'), v = box && $('[data-file-name]', box);
        if (v) { v.textContent = inp.files && inp.files.length ? [].slice.call(inp.files).map(function (f) { return f.name; }).join(', ') : v.getAttribute('data-file-name'); v.classList.toggle('ph', !(inp.files && inp.files.length)); }
        var f = inp.closest('.field'); if (f) f.classList.remove('is-error');
      });
    });
    $$('[data-captcha]', root).forEach(function (c) {
      if (c._sp) return; c._sp = 1;
      c.setAttribute('role', 'checkbox');
      if (!c.hasAttribute('aria-checked')) c.setAttribute('aria-checked', 'false');
      c.addEventListener('click', function () {
        if (c.getAttribute('aria-checked') === 'true' || c.classList.contains('busy')) return;
        c.classList.add('busy');
        setTimeout(function () { c.classList.remove('busy', 'is-error'); c.setAttribute('aria-checked', 'true'); }, RM ? 0 : 700);
      });
    });
    $$('input,textarea,select', root).forEach(function (el) {
      if (el._spv) return; el._spv = 1;
      el.addEventListener('input', function () { clearError(el); });
      el.addEventListener('change', function () { clearError(el); });
    });
  }
  function clearError(el) {
    var f = el.closest('.field,.check'); if (f) f.classList.remove('is-error');
  }
  function validate(form) {
    var ok = true, first = null;
    $$('[required]', form).forEach(function (el) {
      var bad = el.type === 'checkbox' ? !el.checked : el.type === 'email' ? !/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(el.value.trim()) : el.type === 'file' ? !(el.files && el.files.length) : !String(el.value).trim();
      var wrap = el.closest('.field,.check');
      if (wrap) wrap.classList.toggle('is-error', bad);
      if (bad) { ok = false; first = first || el; }
    });
    $$('[data-captcha]', form).forEach(function (c) {
      var bad = c.getAttribute('aria-checked') !== 'true';
      c.classList.toggle('is-error', bad);
      if (bad) { ok = false; first = first || c; }
    });
    if (first) first.focus({ preventScroll: false });
    return ok;
  }
  function keep(el, v) {
    if (!el) return el;
    el.setAttribute('data-keep', v == null ? el.value : v);
    return el;
  }
  function snapKeep() {
    $$('select[data-select]').forEach(function (s) { if (s._spInit == null) s._spInit = s.value; });
  }
  function resetForm(form) {
    var kept = $$('[data-keep],select[data-select]', form).map(function (el) {
      var k = el.getAttribute('data-keep');
      return [el, k ? k : k === '' ? el.value : el._spInit];
    });
    form.reset();
    kept.forEach(function (p) { if (p[1] != null) p[0].value = p[1]; });
    $$('[data-captcha]', form).forEach(function (c) { c.setAttribute('aria-checked', 'false'); });
    $$('.is-error', form).forEach(function (el) { el.classList.remove('is-error'); });
    $$('[data-file-name]', form).forEach(function (v) { v.textContent = v.getAttribute('data-file-name'); v.classList.add('ph'); });
    $$('select[data-select]', form).forEach(function (s) { s.dispatchEvent(new Event('change')); });
  }
  D.addEventListener('submit', function (e) {
    var form = e.target.closest('form[data-form]');
    if (!form) return;
    e.preventDefault();
    if (!validate(form)) return;
    var mail = $('input[type=email]', form);
    var btn = e.submitter || $('button:not([type=button]):not([type=reset]),input[type=submit]', form);
    popup(form.getAttribute('data-form'), { email: mail && mail.value.trim() ? mail.value.trim() : null, opener: btn, onClose: function () { resetForm(form); } });
  });

  /* focus trap */
  function focusables(root) {
    return $$('a[href],button:not([disabled]),input:not([disabled]):not([type=hidden]),select:not([disabled]),textarea,[tabindex]:not([tabindex="-1"])', root)
      .filter(function (el) { return el.offsetParent !== null || el === D.activeElement; });
  }
  function trap(root, e) {
    if (e.key !== 'Tab') return;
    var f = focusables(root); if (!f.length) return;
    var i = f.indexOf(D.activeElement);
    if (e.shiftKey && i <= 0) { e.preventDefault(); f[f.length - 1].focus(); }
    else if (!e.shiftKey && i === f.length - 1) { e.preventDefault(); f[0].focus(); }
  }

  /* popups: sp.popup('message-sent') */
  var POPUPS = {
    'message-sent': { title: 'Message sent', body: 'A person reads it and replies to {email}.', alt: 'Ink painting of a magpie in flight carrying a letter tied with red string' },
    'brief-received': { title: 'Brief received', body: 'The studio reads every brief and replies to {email} with a scope, a fixed quote and a start date.', alt: 'Ink painting of a magpie on a wooden drawer of scrolls on a stone wall' },
    'reset-link-sent': { title: 'Reset link sent', body: 'Check {email} for a link to set a new password. It works once.', alt: 'Ink painting of a magpie in flight carrying a key on a red cord' },
    'password-updated': { title: 'Password updated', body: 'Use the new one next time you sign in.', alt: 'Ink painting of a magpie on the roof of a wooden gate beside plum blossom' },
    'details-saved': { title: 'Details saved', body: 'Your next invoice uses these.', alt: 'Ink painting of a magpie beside a bundle of papers and a celadon jar' }
  };
  var popEl = null, popLast = null, popOpts = {};
  function popup(name, o) {
    var p = POPUPS[name];
    if (!p) return false;
    o = o || {};
    var mail = o.email || (user() && user().email) || DEMO_USER.email;
    if (!popEl) {
      popEl = D.createElement('div');
      popEl.className = 'pop';
      popEl.innerHTML = '<div class="pop-box" role="dialog" aria-modal="true" aria-labelledby="pop-title" tabindex="-1">' +
        '<svg class="pop-rod" viewBox="0 0 520 74" preserveAspectRatio="none" aria-hidden="true"><path d="M0.2 74L260.2 4L520.2 74" vector-effect="non-scaling-stroke"/><rect x="256.2" width="8" height="8"/></svg>' +
        '<div class="pop-paper"><img class="pop-art" alt="" width="1040" height="587"><div class="pop-content"><h2 id="pop-title"></h2><p></p><button type="button" class="ink-btn full" data-pop-close>Close</button></div></div></div>';
      B.appendChild(popEl);
      popEl.addEventListener('click', function (e) { if (e.target === popEl || e.target.closest('[data-pop-close]')) closePopup(); });
      popEl.addEventListener('keydown', function (e) { if (e.key === 'Escape') { e.stopPropagation(); closePopup(); } trap(popEl, e); });
    }
    var art = $('.pop-art', popEl);
    art.src = IMG + 'popup-' + name + '.jpg'; art.alt = p.alt;
    $('#pop-title', popEl).textContent = o.title || p.title;
    $('.pop-content p', popEl).textContent = (o.body || p.body).replace('{email}', mail);
    $('[data-pop-close]', popEl).textContent = o.button || 'Close';
    popOpts = o;
    popLast = o.opener || (D.activeElement !== B ? D.activeElement : null);
    popEl.setAttribute('data-name', name);
    popEl.classList.remove('on'); void popEl.offsetWidth;
    popEl.classList.add('on');
    B.classList.add('pop-open');
    setTimeout(function () { $('[data-pop-close]', popEl).focus({ preventScroll: true }); }, RM ? 0 : 60);
    return true;
  }
  function closePopup() {
    if (!popEl || !popEl.classList.contains('on')) return;
    popEl.classList.remove('on');
    B.classList.remove('pop-open');
    var back = popLast; popLast = null;
    var cb = popOpts.onClose; popOpts = {};
    if (typeof cb === 'function') cb();
    if (back && back.isConnected && back.focus) back.focus({ preventScroll: true });
  }
  D.addEventListener('click', function (e) {
    var t = e.target.closest('[data-popup]');
    if (t) { e.preventDefault(); popup(t.getAttribute('data-popup'), { opener: t }); }
  });

  /* mobile menu */
  var menu = $('.menu'), menuLast = null;
  function menuOpen(o) {
    if (!menu) return;
    if (o) menuLast = D.activeElement;
    menu.classList.toggle('on', o);
    menu.classList.remove('cur-open');
    B.classList.toggle('menu-open', o);
    menu.setAttribute('aria-hidden', !o);
    $$('[data-menu-open]').forEach(function (b) { b.setAttribute('aria-expanded', o); });
    if (o) setTimeout(function () { var c = $('[data-menu-close]', menu); if (c) c.focus({ preventScroll: true }); }, 60);
    else if (menuLast && menuLast.focus) menuLast.focus({ preventScroll: true });
  }
  function initMenu() {
    if (!menu) return;
    menu.setAttribute('aria-hidden', 'true');
    D.addEventListener('click', function (e) {
      if (e.target.closest('[data-menu-open]')) { e.preventDefault(); menuOpen(true); }
      else if (e.target.closest('[data-menu-close]')) { e.preventDefault(); menuOpen(false); }
      else if (e.target.closest('[data-menu-cur]')) { e.preventDefault(); menu.classList.add('cur-open'); var s = $('.menu-curs [aria-selected=true]', menu); if (s) s.focus(); }
    });
    var list = $('.menu-curs .cur-list', menu);
    if (list) {
      list.setAttribute('data-currency', '');
      if (!list.children.length) list.innerHTML = currencyItems();
      list.addEventListener('click', function (e) {
        var li = e.target.closest('[role=option]'); if (!li) return;
        setCurrency(li.getAttribute('data-v')); menu.classList.remove('cur-open');
        var b = $('[data-menu-cur]', menu); if (b) b.focus();
      });
      list.addEventListener('keydown', function (e) {
        var o = $$('[role=option]', list), i = o.indexOf(D.activeElement);
        if (e.key === 'ArrowDown') { e.preventDefault(); o[Math.min(i + 1, o.length - 1)].focus(); }
        else if (e.key === 'ArrowUp') { e.preventDefault(); o[Math.max(i - 1, 0)].focus(); }
        else if ((e.key === 'Enter' || e.key === ' ') && i > -1) { e.preventDefault(); o[i].click(); }
      });
    }
    menu.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') { e.stopPropagation(); if (menu.classList.contains('cur-open')) menu.classList.remove('cur-open'); else menuOpen(false); }
      trap(menu, e);
    });
    addEventListener('resize', function () { if (innerWidth > 1023 && menu.classList.contains('on')) menuOpen(false); });
  }
  D.addEventListener('click', function (e) {
    var t = e.target.closest('[data-signout]');
    if (!t) return;
    e.preventDefault();
    signOut();
    menuOpen(false);
    if (/^account/.test(PAGE) || PAGE === 'checkout') go('log-in.html');
  });

  /* cookie banner and settings */
  var CK_CATS = [
    ['necessary', 'Strictly necessary', 'Sign in, the cart, checkout security and this choice.'],
    ['preferences', 'Preferences', 'Your currency and the products you viewed last.'],
    ['analytics', 'Analytics', 'How people use the site, so we can fix what is slow.'],
    ['marketing', 'Marketing', 'Ads on other sites and embedded social content.']
  ];
  var CLOSE_SVG = '<svg viewBox="0 0 14 14" aria-hidden="true"><path d="M1 1L13 13M13 1L1 13" stroke="currentColor" stroke-width="1.5" fill="none"/></svg>';
  var ck, ckp, ckLast;
  function buildConsent() {
    ck = D.createElement('section');
    ck.className = 'ck'; ck.setAttribute('aria-label', 'Cookies');
    ck.innerHTML = '<div class="ck-head"><p>We use the cookies the site needs to work. With your permission we use a few more to remember your choices and see how the site is used. <a href="cookie-policy.html">Cookie policy</a></p>' +
      '<img class="ck-plate" src="' + IMG + 'yakgwa.png" width="360" height="248" alt=""></div>' +
      '<span class="ck-name" lang="ko" aria-hidden="true"><span>약</span><span>과</span></span>' +
      '<div class="btnrow"><button type="button" class="ink-btn s" data-ck="all">Accept all</button><button type="button" class="ink-btn s" data-ck="none">Reject all</button><button type="button" class="ink-btn s w" data-ck="set">Manage settings</button></div>';
    ckp = D.createElement('div');
    ckp.className = 'ckp';
    ckp.innerHTML = '<div class="ckp-box" role="dialog" aria-modal="true" aria-labelledby="ckp-title">' +
      '<div class="ckp-head"><div class="ckp-top"><h2 id="ckp-title">Cookie settings</h2><button type="button" class="ckp-close" data-ck="close">Close ' + CLOSE_SVG + '</button></div>' +
      '<p>Choose what this site may remember. Strictly necessary cookies stay on, or the cart and sign in stop working.</p></div>' +
      '<div class="ckp-panes">' + CK_CATS.map(function (c, i) {
        var locked = c[0] === 'necessary';
        return '<div class="ckp-pane"><i class="ckp-lat" aria-hidden="true"></i><div class="ckp-copy"><h3><small>0' + (i + 1) + '</small>' + c[1] + '</h3><p>' + c[2] + '</p>' +
          '<div class="ckp-sw"><button type="button" class="toggle" role="switch" data-k="' + c[0] + '" aria-label="' + c[1] + '" aria-checked="' + (locked ? 'true' : 'false') + '"' + (locked ? ' aria-disabled="true"' : '') + '></button><span>' + (locked ? 'Always on' : 'Off') + '</span></div></div></div>';
      }).join('') + '</div>' +
      '<div class="ckp-foot"><div class="btnrow"><button type="button" class="ink-btn" data-ck="all">Accept all</button><button type="button" class="ink-btn" data-ck="none">Reject all</button><button type="button" class="ink-btn r" data-ck="save">Save my choices</button></div>' +
      '<a class="seal-link" href="cookie-policy.html"><b lang="ko" aria-hidden="true">쿠<br>키</b>Read the cookie policy</a></div></div>';
    B.appendChild(ck); B.appendChild(ckp);
    [ck, ckp].forEach(function (r) {
      r.addEventListener('click', function (e) {
        var b = e.target.closest('[data-ck]');
        if (b) { consentAct(b.getAttribute('data-ck')); return; }
        var t = e.target.closest('.toggle');
        if (t && !t.hasAttribute('aria-disabled')) { var on = t.getAttribute('aria-checked') !== 'true'; t.setAttribute('aria-checked', on); t.nextElementSibling.textContent = on ? 'On' : 'Off'; }
      });
    });
    ckp.addEventListener('click', function (e) { if (e.target === ckp) closeSettings(); });
    ckp.addEventListener('keydown', function (e) { if (e.key === 'Escape') { e.stopPropagation(); closeSettings(); } trap(ckp, e); });
  }
  function consentAct(k) {
    if (k === 'all') applyConsent({ preferences: 1, analytics: 1, marketing: 1 });
    else if (k === 'none') applyConsent({});
    else if (k === 'set') openSettings();
    else if (k === 'close') closeSettings();
    else if (k === 'save') {
      var v = {};
      $$('.toggle:not([aria-disabled])', ckp).forEach(function (t) { v[t.getAttribute('data-k')] = t.getAttribute('aria-checked') === 'true'; });
      applyConsent(v);
    }
  }
  function applyConsent(v) { setConsent(v); ck.classList.remove('on'); closeSettings(); }
  function openSettings() {
    ckLast = D.activeElement;
    $$('.toggle', ckp).forEach(function (t) {
      if (t.hasAttribute('aria-disabled')) return;
      var on = allowed(t.getAttribute('data-k'));
      t.setAttribute('aria-checked', on); t.nextElementSibling.textContent = on ? 'On' : 'Off';
    });
    ckp.classList.add('on');
    B.classList.add('pop-open');
    setTimeout(function () { $('.ckp-close', ckp).focus({ preventScroll: true }); }, RM ? 0 : 80);
  }
  function closeSettings() {
    if (!ckp.classList.contains('on')) return;
    ckp.classList.remove('on');
    B.classList.remove('pop-open');
    if (ckLast && ckLast.focus) ckLast.focus({ preventScroll: true });
  }
  function showBanner(delay) {
    if (consent) return;
    setTimeout(function () { if (!consent) ck.classList.add('on'); }, RM ? 0 : delay);
  }
  D.addEventListener('click', function (e) {
    if (e.target.closest('[data-cookie-settings]')) { e.preventDefault(); openSettings(); }
  });

  /* inert tooltip for stubs: a[href="#"] or [data-inert] */
  var tip = D.createElement('div'), tipT = 0;
  tip.className = 'tip'; tip.setAttribute('role', 'status');
  D.addEventListener('click', function (e) {
    var a = e.target.closest('a[href="#"],[data-inert]');
    if (!a) return;
    e.preventDefault(); e.stopPropagation();
    showTip(a, a.getAttribute('data-inert') || 'Page not built yet');
  }, true);
  function showTip(el, text) {
    if (!tip.parentNode) B.appendChild(tip);
    tip.textContent = text;
    var r = el.getBoundingClientRect(), up = r.top > 52;
    tip.className = 'tip ' + (up ? 'up' : 'dn');
    var w = tip.offsetWidth, cx = r.left + r.width / 2, x = clamp(cx - w / 2, 8, innerWidth - w - 8);
    tip.style.left = x + 'px';
    tip.style.top = (up ? r.top - tip.offsetHeight - 10 : r.bottom + 10) + 'px';
    tip.style.setProperty('--ax', clamp(cx - x, 10, w - 10) + 'px');
    tip.classList.add('on');
    clearTimeout(tipT); tipT = setTimeout(function () { tip.classList.remove('on'); }, 1600);
  }
  addEventListener('scroll', function () { tip.classList.remove('on'); }, { passive: true });

  var leaving = false;
  var arriving = H.classList.contains('pt-in') && !RM;
  SS.del('sp.pt');
  if (!arriving) H.classList.remove('pt-in');
  /* a real crossfade where the browser can draw one, otherwise a short fade through the paper */
  var VT = !RM && location.protocol !== 'file:' && 'onpageswap' in window;
  var toHome = false;
  function quiet(vt, skip) { function no() {} vt.ready.catch(no); vt.finished.catch(no); vt.updateCallbackDone.catch(no); if (skip) vt.skipTransition(); }
  addEventListener('pageswap', function (e) { if (e.viewTransition) quiet(e.viewTransition, toHome); });
  addEventListener('pagereveal', function (e) { if (e.viewTransition) quiet(e.viewTransition, H.classList.contains('door-in')); });
  function internalUrl(a) {
    if (!a || !a.href || a.target && a.target !== '_self' || a.hasAttribute('download') || a.hasAttribute('data-no-transition')) return null;
    var href = a.getAttribute('href');
    if (!href || href.charAt(0) === '#' || /^(mailto|tel|javascript|data|blob):/i.test(href)) return null;
    var u = new URL(a.href, location.href);
    if (u.protocol !== location.protocol || u.host !== location.host) return null;
    if (u.pathname === location.pathname && u.search === location.search) return null;
    if (!/\.html?$|\/$/.test(u.pathname)) return null;
    return u.href;
  }
  function isHome(url) {
    var u = new URL(url, location.href);
    return u.protocol === location.protocol && u.host === location.host && /(^|\/)(index\.html?)?$/.test(u.pathname);
  }
  function lock() {
    var sy = scrollY;
    H.style.setProperty('--pt-y', (-sy) + 'px');
    H.classList.add('pt-lock');
    scrollTo(0, 0);
    H._ptY = sy;
  }
  var shut = [], DOOR_SHUT = 1600;
  function closeDoors(url) {
    lock();
    var sent = false;
    function send() { if (sent || !leaving) return; sent = true; location.href = url; }
    function panel(cls, html) { var d = D.createElement('div'); d.className = cls; d.setAttribute('aria-hidden', 'true'); d.innerHTML = html; B.appendChild(d); return d; }
    var l = panel('door l', '<i></i>'), r = panel('door r', '<i></i>');
    var card = panel('door-card', '<div><i></i><b></b><small></small></div>');
    l.style.transform = 'translateX(-101%)'; r.style.transform = 'translateX(101%)'; card.style.opacity = 0;
    l.style.transition = r.style.transition = 'transform ' + DOOR_SHUT + 'ms var(--ease)';
    card.style.transition = 'opacity .7s ease ' + (DOOR_SHUT - 700) + 'ms';
    shut = [l, r, card];
    void l.offsetWidth;
    l.style.transform = r.style.transform = 'none'; card.style.opacity = 1;
    setTimeout(send, DOOR_SHUT + 160);
  }
  var FADE_OUT = 300;
  function go(url) {
    if (leaving) return;
    if (RM) { location.href = url; return; }
    leaving = true;
    if (isHome(url)) { toHome = true; closeDoors(url); return; }
    if (VT) { location.href = url; return; }
    H.classList.add('pt-run');
    setTimeout(function () {
      if (!leaving) return;
      SS.set('sp.pt', { t: Date.now() });
      location.href = url;
    }, FADE_OUT);
  }
  D.addEventListener('click', function (e) {
    if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
    var a = e.target.closest('a[href]');
    var url = internalUrl(a);
    if (!url) return;
    e.preventDefault();
    if (menu && menu.classList.contains('on')) { menu.classList.remove('on'); B.classList.remove('menu-open'); }
    go(url);
  });
  addEventListener('pageshow', function (e) {
    if (!e.persisted && !leaving) return;
    leaving = false; toHome = false;
    SS.del('sp.pt');
    var y = H._ptY || 0;
    H.classList.remove('pt-run', 'pt-in');
    shut.forEach(function (n) { B.removeChild(n); }); shut = [];
    H.classList.remove('pt-lock');
    H.style.removeProperty('--pt-y');
    scrollTo(0, y);
    navState();
  });

  /* ink cursor */
  function initCursor() {
    if (!FINE || RM) return;
    var dot = D.createElement('span'), cx = 0, cy = 0, dx = 0, dy = 0, raf = 0;
    dot.className = 'icur'; dot.setAttribute('aria-hidden', 'true');
    B.appendChild(dot); H.classList.add('ink-cur');
    function mv() {
      raf = 0; dx += (cx - dx) * 0.35; dy += (cy - dy) * 0.35;
      dot.style.transform = 'translate3d(' + dx.toFixed(1) + 'px,' + dy.toFixed(1) + 'px,0)';
      if (Math.abs(cx - dx) > 0.3 || Math.abs(cy - dy) > 0.3) raf = requestAnimationFrame(mv);
    }
    addEventListener('pointermove', function (e) {
      if (e.pointerType !== 'mouse') return;
      cx = e.clientX; cy = e.clientY; dot.classList.add('on');
      var t = e.target.closest && e.target.closest('a,button,[role=option],label,.toggle,[data-captcha]');
      dot.classList.toggle('ring', !!t);
      dot.classList.toggle('lt', !!(e.target.closest && e.target.closest('.foot,.menu,.ckp,.pop')));
      if (!raf) raf = requestAnimationFrame(mv);
    });
    D.addEventListener('pointerleave', function () { dot.classList.remove('on'); });
  }

  /* the magpie: flies down on load and lands on [data-perch] */
  var PIE = {
    up: ['flap-up', 1.531, 0.58, 0.62, 0.79],
    down: ['flap-down', 1.5625, 0.58, 0.60, 0.79],
    land: ['landing', 1.376, 0.70, 0.94, 0.88]
  };
  var FEET = [0.34, 0.56];
  var pie = { el: null, imgs: {}, perch: null, mode: 'idle', raf: 0 };
  function perchPoint(p) {
    var r = p.getBoundingClientRect();
    return [r.left + scrollX + r.width * FEET[0], r.top + scrollY + r.height * FEET[1], r.width, r.height];
  }
  function landNow(p) { p.classList.add('landed'); pie.mode = 'landed'; if (pie.el) pie.el.remove(); pie.el = null; emit('sp:landed'); }
  function magpie(o) {
    o = o || {};
    var p = o.perch ? (typeof o.perch === 'string' ? $(o.perch) : o.perch) : $('[data-perch]');
    if (!p) return false;
    pie.perch = p;
    if (!$('.pie-landed', p)) {
      var li = D.createElement('img');
      li.className = 'pie-landed'; li.src = IMG + 'magpie-landed.png'; li.alt = ''; li.width = 436; li.height = 606;
      p.appendChild(li);
    }
    p.classList.remove('landed');
    var r = p.getBoundingClientRect();
    if (RM || !r.width || getComputedStyle(p).display === 'none') { landNow(p); return true; }
    if (!pie.el) {
      pie.el = D.createElement('div'); pie.el.className = 'pie'; pie.el.setAttribute('aria-hidden', 'true');
      Object.keys(PIE).forEach(function (k) { var im = D.createElement('img'); im.src = IMG + 'magpie-' + PIE[k][0] + '.png'; im.alt = ''; pie.el.appendChild(im); pie.imgs[k] = im; });
      B.appendChild(pie.el);
    }
    var t0 = perchPoint(p), Hh = t0[3] / 1.11;
    var dims = {};
    Object.keys(PIE).forEach(function (k) { var h = Hh * PIE[k][4]; dims[k] = [h * PIE[k][1], h]; pie.imgs[k].style.width = dims[k][0].toFixed(1) + 'px'; });
    var from = [scrollX + innerWidth + Math.max(80, t0[2]), scrollY - Math.max(220, t0[3] * 1.6)];
    if (o.from === 'left') from[0] = scrollX - Math.max(80, t0[2]) * 2;
    var d0 = Math.hypot(t0[0] - from[0], t0[1] - from[1]);
    var dur = clamp(d0 * 1.25, 1200, 2200), start = performance.now(), shown = '';
    var flip = t0[0] < from[0];
    pie.mode = 'flying';
    cancelAnimationFrame(pie.raf);
    function draw(k, x, y) {
      if (shown !== k) { if (shown) pie.imgs[shown].classList.remove('s'); pie.imgs[k].classList.add('s'); shown = k; }
      var d = dims[k], s = PIE[k], im = pie.imgs[k];
      im.style.transformOrigin = (s[2] * d[0]).toFixed(1) + 'px ' + (s[3] * d[1]).toFixed(1) + 'px';
      im.style.transform = 'translate3d(' + (x - s[2] * d[0]).toFixed(1) + 'px,' + (y - s[3] * d[1]).toFixed(1) + 'px,0)' + (flip ? ' scaleX(-1)' : '');
    }
    (function step(t) {
      var k = clamp((t - start) / dur, 0, 1);
      var e = k < 0.5 ? 4 * k * k * k : 1 - Math.pow(-2 * k + 2, 3) / 2;
      var g = perchPoint(p);
      var lift = Math.min(160, d0 * 0.18), cx = (from[0] + g[0]) / 2, cy = Math.min(from[1], g[1]) - lift;
      var x = (1 - e) * (1 - e) * from[0] + 2 * (1 - e) * e * cx + e * e * g[0];
      var y = (1 - e) * (1 - e) * from[1] + 2 * (1 - e) * e * cy + e * e * g[1];
      if (k < 1) { draw(k > 0.86 ? 'land' : (Math.floor(t / 105) % 2 ? 'up' : 'down'), x, y); pie.raf = requestAnimationFrame(step); }
      else landNow(p);
    })(start);
    return true;
  }

  /* pending rows flip to ready: [data-pending="3000"] */
  function initPending(root) {
    $$('[data-pending]', root).forEach(function (el) {
      if (el._sp) return; el._sp = 1;
      var ms = parseInt(el.getAttribute('data-pending'), 10) || 3000;
      if (RM) { el.classList.add('ready'); return; }
      setTimeout(function () { el.classList.add('ready'); emit('sp:ready', { el: el }); }, ms);
    });
  }

  /* hanji doors: every arrival at the homepage, except back and forward */
  function runDoor() {
    var doors = $$('.door,.door-card');
    H.classList.remove('door-in');
    if (!doors.length) return false;
    var nav = performance.getEntriesByType && performance.getEntriesByType('navigation')[0];
    if (RM || nav && nav.type === 'back_forward') { doors.forEach(function (d) { d.remove(); }); return false; }
    H.classList.add('door-run');
    if ('scrollRestoration' in history) history.scrollRestoration = 'manual';
    scrollTo(0, 0);
    setTimeout(function () {
      H.classList.add('doors-open');
      setTimeout(startReveals, 1100);
      setTimeout(function () {
        H.classList.remove('door-run');
        doors.forEach(function (d) { d.remove(); });
        emit('sp:doors');
      }, 2100);
    }, 1300);
    return true;
  }

  /* console namespace */
  function remeasure() {
    racks.forEach(function (r) { if (r.cols !== rackCols()) rack(r.el, r.ids, r.o); });
    smooth.y = smooth.target = scrollY;
    navState();
    emit('sp:remeasure');
  }
  var resizeT = 0;
  addEventListener('resize', function () { clearTimeout(resizeT); resizeT = setTimeout(remeasure, 120); });

  window.sp = {
    version: function () { return VERSION + ' (' + BUILT + ')'; },
    state: function () {
      var c = currency();
      return {
        version: VERSION, page: PAGE, currency: c, rates: RATES, ratesDate: RATES_DATE,
        cart: cartIds(), cartTotals: totals(cartIds(), c, SS.get('sp.promo')).text,
        signedIn: !!user(), user: user(), orders: orders().map(function (o) { return o.id; }),
        consent: consent, reducedMotion: RM, smoothScroll: smooth.on, magpie: pie.mode,
        coversMissing: CAT.resources.length - Object.keys(COVER).length
      };
    },
    currency: function (c) { return c ? setCurrency(c) : currency(); },
    pay: pay,
    remeasure: remeasure,
    covers: function () {
      var miss = CAT.resources.filter(function (r) { return !COVER[r.id]; }).map(function (r) { return r.id; });
      try { console.log(miss.length + ' of ' + CAT.resources.length + ' resources still on the empty cover'); } catch (e) {}
      return miss;
    },
    catalogue: CAT,
    get: function (id) { return BY[String(id)] || null; },
    hasCover: function (id) { return !!COVER[id]; },
    rates: RATES, ratesDate: RATES_DATE, currencies: CURRENCIES,
    price: price, money: function (amount, c) { return fmtCents(Math.round(amount * 100), c); },
    toCents: toCents, totals: totals, promo: promoRate,
    cart: cart,
    user: user, signIn: signIn, signOut: signOut,
    orders: orders, orderTotals: orderTotals, recordOrder: recordOrder, lastOrder: lastOrder, date: fmtDate, next: next,
    consent: { allowed: allowed, run: whenAllowed, open: function () { openSettings(); }, set: function (v) { applyConsent(v); }, state: function () { return consent; } },
    popup: popup, closePopup: closePopup,
    card: cardHTML, cover: coverHTML, thumb: thumbHTML, rack: rack, pages: pages,
    reveal: function (root) { observe(root); paintPrices(root); paintCart(); initForms(root); initPending(root); },
    prices: paintPrices,
    validate: validate, resetForm: resetForm, keep: keep,
    tip: showTip, go: go, magpie: magpie,
    menu: menuOpen,
    tune: function (k, v) { if (k === 'lerp') smooth.lerp = v; if (k === 'smooth') smooth.on = !!v && !RM; return { lerp: smooth.lerp, smooth: smooth.on }; }
  };

  function initSkip() {
    var m = $('main'); if (!m) return;
    if (!m.id) m.id = 'main';
    if (!m.hasAttribute('tabindex')) m.setAttribute('tabindex', '-1');
    var a = D.createElement('a');
    a.className = 'skip'; a.href = '#' + m.id; a.textContent = 'Skip to content'; a.setAttribute('data-no-transition', '');
    a.addEventListener('click', function (e) { e.preventDefault(); e.stopPropagation(); m.focus({ preventScroll: true }); m.scrollIntoView(); });
    B.insertBefore(a, B.firstChild);
  }

  /* boot */
  initSkip();
  if (D.readyState === 'complete') setTimeout(snapKeep, 0); else addEventListener('load', snapKeep);
  paintAuth();
  markCurrent();
  initCurrency();
  initMenu();
  paintCurrency();
  paintCart();
  initForms();
  initPending();
  buildConsent();
  initCursor();
  navState();
  observe();
  var door = runDoor();
  H.classList.remove('pt-run');
  if (arriving) requestAnimationFrame(function () { requestAnimationFrame(function () { H.classList.remove('pt-in'); }); });
  if (!door) setTimeout(startReveals, RM ? 0 : arriving ? 200 : 450);
  if (!B.hasAttribute('data-no-magpie') && $('[data-perch]')) {
    if (RM) magpie();
    else D.addEventListener('sp:go', function once() { D.removeEventListener('sp:go', once); setTimeout(magpie, 600); });
  }
  showBanner(door ? 4800 : 2600);
  emit('sp:ready-kit');
})();
