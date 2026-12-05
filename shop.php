<?php include 'includes/header.php'; ?>

<main id="main" tabindex="-1">
<section class="shop-hero" aria-labelledby="shop-h">
 <div class="shop-sheet" data-r="rise">
  <img class="shop-end l" src="assets/img/scroll-end-left.png" width="86" height="1180" alt="">
  <img class="shop-end r" src="assets/img/scroll-end-left.png" width="86" height="1180" alt="">
  <span class="shop-seal" lang="ko" aria-hidden="true"><span>상</span><span>점</span></span>
  <h1 class="shop-h" id="shop-h" data-l><span class="ln"><span>The shop.</span></span></h1>
  <p class="shop-lead" data-r style="--d:.35s">E-books, video courses, software, templates and audiobooks. Bought once, kept for good.</p>
 </div>
 <span class="shop-perch" data-perch aria-hidden="true"></span>
</section>
<i class="tear shop-tear" style="--tear:var(--grey)"></i>
<section class="shop-body" aria-label="Resources">
 <div class="shop-index">
  <div class="shop-group shop-cats-wrap" data-r style="--d:.2s">
   <p class="caps">Categories</p>
   <div class="shop-cats" role="group" aria-label="Categories"></div>
  </div>
  <div class="shop-group shop-subs-wrap" data-r style="--d:.3s">
   <p class="caps">Subject</p>
   <div class="shop-chips" role="group" aria-label="Subject"></div>
  </div>
 </div>
 <div class="shop-products">
  <div class="shop-tools" data-r style="--d:.1s">
   <div class="field shop-search"><label class="field-box"><svg class="field-icon" viewBox="0 0 16 16" fill="none" stroke="#5C615D" stroke-width="1.4" aria-hidden="true"><path d="M12 7A5 5 0 1 1 2 7a5 5 0 0 1 10 0ZM10.5 10.5 14 14"/></svg><span class="field-copy"><span class="vh">Search by title</span><input class="field-input" type="search" name="q" placeholder="Search" autocomplete="off"></span></label></div>
   <div class="field shop-sort"><div class="field-box field-select"><span class="field-copy"><span class="field-value"></span></span><svg viewBox="0 0 12 12" fill="none" stroke="#1D201E" stroke-width="1.68" aria-hidden="true"><path d="M1.8 4.2 6 8.4l4.2-4.2"/></svg><select data-select name="sort" aria-label="Sort"><option value="best">Best sellers</option><option value="low">Price low to high</option><option value="high">Price high to low</option><option value="new">Newest</option></select></div></div>
  </div>
  <div class="shop-drops" data-r style="--d:.2s">
   <div class="field shop-drop"><div class="field-box field-select"><span class="field-copy"><span class="field-label vh">Categories</span><span class="field-value"></span></span><svg viewBox="0 0 12 12" fill="none" stroke="#1D201E" stroke-width="1.68" aria-hidden="true"><path d="M1.8 4.2 6 8.4l4.2-4.2"/></svg><select data-select name="cat" class="shop-cat-sel"><option value="">All resources</option><option value="e-books">E-books</option><option value="video-courses">Video courses</option><option value="software">Software</option><option value="templates">Templates</option><option value="audiobooks">Audiobooks</option></select></div></div>
   <div class="field shop-drop"><div class="field-box field-select"><span class="field-copy"><span class="field-label vh">Subject</span><span class="field-value"></span></span><svg viewBox="0 0 12 12" fill="none" stroke="#1D201E" stroke-width="1.68" aria-hidden="true"><path d="M1.8 4.2 6 8.4l4.2-4.2"/></svg><select data-select name="subject" class="shop-sub-sel"><option value="">All subjects</option><option>Plugin</option><option>WordPress</option><option>Tips and tricks</option><option>Development</option><option>Design</option><option>HTML</option></select></div></div>
  </div>
  <div class="shop-rack" id="shop-rack" aria-live="polite"></div>
  <p class="shop-empty lead" hidden>No resources match that search.</p>
  <nav class="pager shop-pager" aria-label="Pages"><p class="pager-count caps" aria-live="polite">Showing 12 of 133</p><div class="pager-pages"></div><button type="button" class="seal-link shop-next"><b lang="ko" aria-hidden="true"><span>다</span><span>음</span></b>Next page</button></nav>
 </div>
</section>
</main>
<script>
(function () {
  var C = window.CATALOGUE, $ = function (s, r) { return (r || document).querySelector(s); };
  var SPINE = { '': 'var(--ink)', 'e-books': 'var(--red)', 'video-courses': 'var(--wood)', 'software': 'var(--text)', 'templates': 'var(--wash)', 'audiobooks': 'var(--wood-lt)' };
  var cats = [{ name: 'All resources', slug: '', kr: '모두' }].concat(C.categories);
  var q = new URLSearchParams(location.search);
  var st = {
    cat: cats.some(function (c) { return c.slug === q.get('cat'); }) ? q.get('cat') : '',
    sub: C.subjects.indexOf(q.get('subject')) > -1 ? q.get('subject') : '',
    q: q.get('q') || '',
    sort: ['best', 'low', 'high', 'new'].indexOf(q.get('sort')) > -1 ? q.get('sort') : 'best',
    page: Math.max(1, parseInt(q.get('page'), 10) || 1)
  };
  var catBox = $('.shop-cats'), chipBox = $('.shop-chips'), rackEl = $('#shop-rack'), pager = $('.shop-pager');
  var catSel = $('.shop-cat-sel'), subSel = $('.shop-sub-sel');
  var search = $('.shop-search input'), sort = $('.shop-sort select'), empty = $('.shop-empty');
  var count = $('.pager-count', pager), pagesEl = $('.pager-pages', pager), nextBtn = $('.shop-next');

  catBox.innerHTML = cats.map(function (c) {
    return '<button type="button" class="shop-cat" data-cat="' + c.slug + '" style="--c:' + SPINE[c.slug] + '"><i aria-hidden="true"></i><span><b>' + c.name + '</b><small lang="ko">' + c.kr + '</small></span></button>';
  }).join('');
  chipBox.innerHTML = C.subjects.map(function (s) { return '<button type="button" class="shop-chip" data-sub="' + s + '">' + s + '</button>'; }).join('');
  search.value = st.q;
  sort.value = st.sort;
  sort.dispatchEvent(new Event('change'));

  function perPage() { return innerWidth <= 820 ? 6 : 12; }
  function list() {
    var name = st.cat ? cats.filter(function (c) { return c.slug === st.cat; })[0].name : '';
    var term = st.q.trim().toLowerCase();
    var out = C.resources.filter(function (r) {
      return (!name || r.cat === name) && (!st.sub || r.subjects.indexOf(st.sub) > -1) && (!term || r.title.toLowerCase().indexOf(term) > -1);
    });
    var by = {
      best: function (a, b) { return a.rank - b.rank; },
      low: function (a, b) { return a.usd - b.usd || a.rank - b.rank; },
      high: function (a, b) { return b.usd - a.usd || a.rank - b.rank; },
      'new': function (a, b) { return b.id < a.id ? -1 : 1; }
    };
    return out.sort(by[st.sort]);
  }
  function syncUrl() {
    var p = new URLSearchParams();
    if (st.cat) p.set('cat', st.cat);
    if (st.sub) p.set('subject', st.sub);
    if (st.q.trim()) p.set('q', st.q.trim());
    if (st.sort !== 'best') p.set('sort', st.sort);
    if (st.page > 1) p.set('page', st.page);
    var s = p.toString();
    try { history.replaceState(null, '', location.pathname + (s ? '?' + s : '')); } catch (e) {}
  }
  function compact(cur, total) {
    if (total <= 5) return sp.pages(cur, total);
    var a = cur <= 2 ? [1, 2, 3] : cur >= total - 1 ? [total - 2, total - 1] : [cur - 1, cur, cur + 1];
    var out = [];
    if (a[0] > 1) { out.push(1); if (a[0] > 2) out.push('…'); }
    out = out.concat(a.filter(function (n) { return n < total; }));
    if (out[out.length - 1] < total - 1) out.push('…');
    out.push(total);
    return out;
  }
  var lastPer = perPage();
  function render(jump) {
    var items = list(), per = perPage(), total = Math.max(1, Math.ceil(items.length / per));
    st.page = Math.min(st.page, total);
    var slice = items.slice((st.page - 1) * per, st.page * per);
    sp.rack(rackEl, slice.map(function (r) { return r.id; }));
    rackEl.hidden = !slice.length;
    empty.hidden = !!slice.length;
    count.textContent = 'Showing ' + slice.length + ' of ' + items.length;
    pagesEl.innerHTML = (innerWidth <= 820 ? compact(st.page, total) : sp.pages(st.page, total)).map(function (n) {
      return n === '…' ? '<span aria-hidden="true">…</span>' : '<button type="button" class="tab" data-page="' + n + '"' + (n === st.page ? ' aria-current="page"' : '') + ' aria-label="Page ' + n + '">' + n + '</button>';
    }).join('');
    pagesEl.parentNode.hidden = !slice.length;
    if (st.page >= total) nextBtn.setAttribute('aria-disabled', 'true'); else nextBtn.removeAttribute('aria-disabled');
    [].forEach.call(catBox.children, function (b) { b.setAttribute('aria-pressed', String(b.getAttribute('data-cat') === st.cat)); });
    [].forEach.call(chipBox.children, function (b) { b.setAttribute('aria-pressed', String(b.getAttribute('data-sub') === st.sub)); });
    catSel.value = st.cat; subSel.value = st.sub;
    syncUrl();
    if (jump) {
      var top = rackEl.closest('.shop-body').getBoundingClientRect().top + scrollY - (parseFloat(getComputedStyle(document.documentElement).getPropertyValue('--nav-h')) || 0) - 16;
      if (scrollY > top) scrollTo(0, top);
    }
    if (window.sp && sp.remeasure) sp.remeasure();
  }
  catBox.addEventListener('click', function (e) {
    var b = e.target.closest('.shop-cat'); if (!b) return;
    st.cat = b.getAttribute('data-cat'); st.page = 1; render(true);
  });
  chipBox.addEventListener('click', function (e) {
    var b = e.target.closest('.shop-chip'); if (!b) return;
    var s = b.getAttribute('data-sub'); st.sub = st.sub === s ? '' : s; st.page = 1; render(true);
  });
  catSel.addEventListener('change', function () { if (catSel.value !== st.cat) { st.cat = catSel.value; st.page = 1; render(true); } });
  subSel.addEventListener('change', function () { if (subSel.value !== st.sub) { st.sub = subSel.value; st.page = 1; render(true); } });
  var t = 0;
  search.addEventListener('input', function () { clearTimeout(t); t = setTimeout(function () { st.q = search.value; st.page = 1; render(false); }, 160); });
  search.closest('form') || search.addEventListener('keydown', function (e) { if (e.key === 'Enter') e.preventDefault(); });
  sort.addEventListener('change', function () { if (sort.value !== st.sort) { st.sort = sort.value; st.page = 1; render(false); } });
  pagesEl.addEventListener('click', function (e) {
    var b = e.target.closest('[data-page]'); if (!b) return;
    st.page = +b.getAttribute('data-page'); render(true);
  });
  nextBtn.addEventListener('click', function () { if (nextBtn.getAttribute('aria-disabled')) return; st.page++; render(true); });
  addEventListener('resize', function () { var p = perPage(); if (p !== lastPer) { st.page = Math.floor((st.page - 1) * lastPer / p) + 1; lastPer = p; render(false); } });
  render(false);
})();
</script>
<?php include 'includes/footer.php'; ?>
