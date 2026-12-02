(function () {
  var sp = window.sp; if (!sp) return;
  var D = document, B = D.body, page = B.getAttribute('data-view') || '';
  var q = new URLSearchParams(location.search);
  function $(s, r) { return (r || D).querySelector(s); }
  function esc(s) { return String(s).replace(/[&<>"]/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]; }); }

  D.addEventListener('click', function (e) {
    var t = e.target.closest('[data-signout],[data-acc-out]');
    if (!t) return;
    e.preventDefault(); e.stopPropagation();
    sp.signOut(); sp.menu(false); sp.go('index.html');
  }, true);

  function orders() { return q.get('empty') === '1' ? [] : sp.orders(); }

  if (page === 'library') {
    var list = orders(), rows = $('#acc-rows'), empty = $('#acc-empty'), note = $('#acc-note');
    var items = [];
    list.forEach(function (o) { o.items.forEach(function (id) { if (sp.get(id) && !items.some(function (x) { return x.id === id; })) items.push({ id: id, date: o.date }); }); });
    if (!items.length) {
      rows.hidden = true; note.hidden = true; empty.hidden = false;
      $('#acc-lede').textContent = 'Everything you buy lands here.';
    } else {
      rows.innerHTML = items.map(function (it, i) {
        var r = sp.get(it.id);
        var ready = '<a data-state="ready" href="#" data-inert="Downloads open on the live site." aria-label="Download ' + esc(r.title) + '">Download</a>';
        var act = i === 0
          ? '<div class="acc-dl swap" aria-live="polite"><span data-state="pending">Download pending</span>' + ready + '</div>'
          : '<div class="acc-dl">' + ready + '</div>';
        return '<li class="acc-row" data-r style="--d:' + (0.1 + i * 0.08).toFixed(2) + 's"><div class="acc-row-top">' + sp.thumb(it.id) +
          '<div class="acc-row-copy"><p class="caps">' + esc(r.cat) + '</p><h2 class="h5">' + esc(r.title) + '</h2><p class="caption">Bought ' + sp.date(it.date) + '</p></div></div>' + act + '</li>';
      }).join('');
      sp.reveal(rows);
    }
  }

  if (page === 'orders') {
    var tb = $('#acc-orders');
    var paint = function () {
      tb.innerHTML = orders().map(function (o, i) {
        var t = sp.orderTotals(o), n = o.items.length, when = sp.date(o.date), cnt = n + (n === 1 ? ' product' : ' products');
        return '<div class="acc-orow" role="row" data-r style="--d:' + (0.1 + i * 0.08).toFixed(2) + 's">' +
          '<div class="c-ref" role="cell"><p class="h5">' + esc(o.id) + '</p><p class="acc-ometa">' + when + ' · ' + cnt + '</p></div>' +
          '<p class="c-date" role="cell">' + when + '</p><p class="c-items" role="cell">' + cnt + '</p>' +
          '<p class="c-total" role="cell">' + t.text.total + '</p>' +
          '<div class="c-act" role="cell"><a class="ink-btn s" href="invoice.html?ref=' + encodeURIComponent(o.id) + '">View invoice</a></div></div>';
      }).join('');
    };
    paint(); sp.reveal(tb);
    D.addEventListener('sp:currency', function () { paint(); tb.querySelectorAll('[data-r]').forEach(function (el) { el.classList.add('v'); }); });
  }

  if (page === 'details') {
    var df = $('#acc-details'), pf = $('#acc-password');
    df.addEventListener('submit', function (e) { e.preventDefault(); if (sp.validate(df)) sp.popup('details-saved', { email: df.email.value.trim() }); });
    pf.addEventListener('submit', function (e) {
      e.preventDefault();
      var ok = sp.validate(pf), c = pf.confirm;
      var miss = ok && c.value !== pf.newpass.value;
      c.closest('.field').classList.toggle('is-error', !!miss);
      if (!ok || miss) { if (miss) c.focus(); return; }
      sp.popup('password-updated', { onClose: function () { sp.resetForm(pf); } });
    });
  }

  if (page === 'invoice') {
    var all = sp.orders(), ref = q.get('ref');
    var o = all.filter(function (x) { return x.id === ref; })[0] || all[0];
    var u = sp.user() || { name: 'John Smith' };
    var draw = function () {
      var t = sp.orderTotals(o);
      $('#inv-name').textContent = u.name;
      $('#inv-ref').textContent = o.id;
      $('#inv-date').textContent = sp.date(o.date, true);
      $('#inv-lines').innerHTML = t.lines.map(function (l) { return '<div class="inv-line"><div><b>' + esc(l.title) + '</b><small>' + esc(l.cat) + '</small></div><span>' + l.text + '</span></div>'; }).join('');
      var rows = '<div class="inv-trow"><span>Subtotal</span><span>' + t.text.subtotal + '</span></div>';
      if (t.promo) rows += '<div class="inv-trow"><span>Discount, ' + esc(t.promo) + ' (10%)</span><span>−' + t.text.discount + '</span></div>';
      rows += '<div class="inv-trow big"><span>Total (' + t.currency + ')</span><span>' + t.text.total + '</span></div>';
      $('#inv-totals').innerHTML = rows;
      D.title = 'Invoice ' + o.id + ' · Seoulpixel';
    };
    draw();
    D.addEventListener('sp:currency', draw);
  }
})();
