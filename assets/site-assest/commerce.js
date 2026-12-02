(function () {
  'use strict';
  var sp = window.sp;
  if (!sp) return;

  var D = document;
  var PAGE = D.body.getAttribute('data-page');
  var $ = function (s, r) { return (r || D).querySelector(s); };
  var $$ = function (s, r) { return [].slice.call((r || D).querySelectorAll(s)); };
  var esc = function (s) { return String(s).replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]; }); };
  var RM = matchMedia('(prefers-reduced-motion: reduce)').matches;
  var REMOVE_MS = 450;
  var PROMO_KEY = 'sp.promo';
  var DEFAULT_PROMO = 'SEOUL10';

  function plural(n) { return n + (n === 1 ? ' product' : ' products'); }

  /* the applied code lives in session storage, JSON encoded like the rest of the kit; an empty string means the visitor cleared it */
  var promoMemory = null;
  function getPromo() {
    try { var v = sessionStorage.getItem(PROMO_KEY); if (v !== null) return JSON.parse(v); } catch (e) {}
    return promoMemory;
  }
  function setPromo(code) {
    promoMemory = code;
    try {
      if (code === null) sessionStorage.removeItem(PROMO_KEY);
      else sessionStorage.setItem(PROMO_KEY, JSON.stringify(code));
    } catch (e) {}
  }

  /* next page after signing in: accepts checkout or checkout.html */
  function nextPage(fallback) {
    var n = new URLSearchParams(location.search).get('next');
    if (n && /^[a-z0-9-]+$/i.test(n)) n += '.html';
    return n && /^[a-z0-9-]+\.html$/i.test(n) ? n : fallback;
  }
  function carryNext() {
    var n = new URLSearchParams(location.search).get('next');
    if (!n) return;
    $$('[data-carry-next]').forEach(function (a) {
      var u = a.getAttribute('href').split('?')[0];
      a.setAttribute('href', u + '?next=' + encodeURIComponent(nextPage('index.html')));
    });
  }

  /* cart */
  function cartPage() {
    var root = $('.cart');
    var list = $('.cart-list', root);

    function line(id) {
      var r = sp.get(id);
      return '<li class="cart-line" data-id="' + id + '" data-r>' + sp.thumb(id) +
        '<div class="cart-copy"><p class="caps">' + esc(r.cat) + '</p><h2 class="h4"><a href="product.html?id=' + id + '">' + esc(r.title) + '</a></h2></div>' +
        '<div class="cart-pb"><span class="price" data-price="' + id + '"></span><button type="button" class="cart-rm" data-remove="' + id + '" aria-label="Remove ' + esc(r.title) + '">Remove</button></div></li>';
    }
    function summary() {
      var t = sp.cart.totals();
      $('[data-count]', root).textContent = plural(t.lines.length);
      $$('[data-sub]', root).forEach(function (el) { el.textContent = t.text.subtotal; });
    }
    function render(first) {
      var ids = sp.cart.ids();
      root.classList.toggle('is-empty', !ids.length);
      list.innerHTML = ids.map(line).join('');
      if (first) $$('.cart-line', list).forEach(function (li, i) { li.style.setProperty('--d', (0.15 + i * 0.1) + 's'); });
      else $$('.cart-line', list).forEach(function (li) { li.classList.add('v'); });
      sp.prices(list);
      sp.reveal(list);
      summary();
    }
    list.addEventListener('click', function (e) {
      var b = e.target.closest('[data-remove]');
      if (!b) return;
      var li = b.closest('.cart-line');
      li.classList.add('out');
      setTimeout(function () { sp.cart.remove(b.getAttribute('data-remove')); }, RM ? 0 : REMOVE_MS);
    });
    D.addEventListener('sp:cart', function () { render(false); });
    D.addEventListener('sp:currency', summary);
    render(true);
  }

  /* checkout */
  function checkoutPage() {
    var root = $('.co');
    var codeBox = $('.co-code', root);
    var codeInput = $('input', codeBox);
    var applyBtn = $('button', codeBox);
    var fail = /(^|[?&])pay=fail(&|$)/.test(location.search.slice(1));
    if (!sp.cart.count()) { location.replace('cart.html'); return; }
    if (getPromo() === null) setPromo(DEFAULT_PROMO);

    function paint() {
      var ids = sp.cart.ids();
      var promo = getPromo();
      var t = sp.cart.totals(null, promo);
      $('.co-lines', root).innerHTML = t.lines.map(function (l) {
        return '<li class="cm-row"><span>' + esc(l.title) + '</span><span>' + l.text + '</span></li>';
      }).join('');
      $('[data-sub]', root).textContent = t.text.subtotal;
      var disc = $('[data-disc]', root);
      disc.hidden = !t.promo;
      if (t.promo) {
        $('[data-disc-label]', root).textContent = t.promo + ', ' + Math.round(sp.promo(t.promo) * 100) + '% off';
        $('[data-disc-value]', root).textContent = '−' + t.text.discount;
      }
      $('[data-total]', root).textContent = t.text.total;
      root.classList.toggle('is-empty', !ids.length);
      var pay = $('.co-pay', root);
      if (!ids.length) pay.setAttribute('aria-disabled', 'true'); else pay.removeAttribute('aria-disabled');
    }
    function setApplied(on) {
      applyBtn.textContent = on ? 'Applied' : 'Apply';
      applyBtn.setAttribute('aria-pressed', on ? 'true' : 'false');
    }
    function apply() {
      var code = codeInput.value.trim().toUpperCase();
      if (!code) { codeInput.focus(); return; }
      if (!sp.promo(code)) { codeBox.classList.add('bad'); setPromo(''); setApplied(false); paint(); return; }
      codeBox.classList.remove('bad');
      codeInput.value = code;
      setPromo(code); setApplied(true); paint();
    }
    applyBtn.addEventListener('click', apply);
    codeInput.addEventListener('keydown', function (e) { if (e.key === 'Enter') { e.preventDefault(); apply(); } });
    codeInput.addEventListener('input', function () {
      codeBox.classList.remove('bad');
      if (getPromo() && codeInput.value.trim().toUpperCase() !== getPromo()) { setPromo(''); setApplied(false); paint(); }
    });
    var held = getPromo();
    if (held && sp.promo(held)) { codeInput.value = held; setApplied(true); }

    $('.co-pay', root).addEventListener('click', function (e) {
      e.preventDefault();
      if (!sp.user()) { $('.co-gate a', root).focus(); return; }
      if (!sp.cart.count()) return;
      var form = $('.co-form', root);
      if (!sp.validate(form)) return;
      sp.pay(!fail);
    });
    $('.co-form', root).addEventListener('submit', function (e) { e.preventDefault(); $('.co-pay', root).click(); });

    D.addEventListener('sp:cart', paint);
    D.addEventListener('sp:currency', paint);
    D.addEventListener('sp:auth', function () { sp.reveal(root); });
    paint();
  }

  /* payment complete: the order just recorded, else the demo order with its code */
  function completePage() {
    var o = null;
    try { o = JSON.parse(sessionStorage.getItem('sp.lastOrder')); } catch (e) {}
    if (!o || !o.id) o = { id: 'SP-000148', items: ['112', '025', '117'], promo: DEFAULT_PROMO };
    var u = sp.user() || { email: 'john@example.com' };
    function paint() {
      var t = sp.orderTotals(o);
      $('[data-order]').textContent = o.id;
      $('[data-email]').textContent = u.email;
      $('[data-total]').textContent = t.text.total;
    }
    D.addEventListener('sp:currency', paint);
    paint();
  }

  /* sign in family */
  function fieldError(input, on) {
    var f = input.closest('.field');
    if (f) f.classList.toggle('is-error', on);
  }
  function logInPage() {
    var form = $('.auth-form');
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      if (!sp.validate(form)) return;
      sp.signIn({ name: 'John Smith', email: form.email.value.trim() });
      sp.go(nextPage('account-library.html'));
    });
  }
  function signUpPage() {
    var form = $('.auth-form');
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var ok = sp.validate(form);
      var match = form.password.value === form.confirm.value;
      if (ok && !match) { fieldError(form.confirm, true); form.confirm.focus(); }
      if (!ok || !match) return;
      sp.signIn({ name: form.name.value.trim(), email: form.email.value.trim() });
      sp.go(nextPage('account-library.html'));
    });
  }
  function newPasswordPage() {
    var form = $('.auth-form');
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var ok = sp.validate(form);
      var match = form.password.value === form.confirm.value;
      if (ok && !match) { fieldError(form.confirm, true); form.confirm.focus(); }
      if (!ok || !match) return;
      sp.popup('password-updated', { onClose: function () { sp.resetForm(form); sp.go('log-in.html'); } });
    });
  }

  carryNext();
  if (PAGE === 'cart') cartPage();
  else if (PAGE === 'checkout') checkoutPage();
  else if (PAGE === 'payment-complete') completePage();
  else if (PAGE === 'log-in') logInPage();
  else if (PAGE === 'sign-up') signUpPage();
  else if (PAGE === 'new-password') newPasswordPage();
})();
