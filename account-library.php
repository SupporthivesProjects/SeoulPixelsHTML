<?php include 'includes/header.php'; ?>

<div id="main" tabindex="-1">
  <section class="acc-hero">
    <div class="acc-hero-in acc_de_in">
      <div class="acc-copy">
        <p class="caps acc-who" data-r="fade">John Smith</p>
        <h1 class="h1 v" data-l="">
          <span class="ln">
            <span style="--d: 0s;">Your library.</span>
          </span>
        </h1>
        <p class="acc-lede v" id="acc-lede" data-r="" style="--d:.25s">Everything you have bought, ready to download again whenever you need it.</p>
      </div>
      <div class="acc-object v" data-r="rise" style="--d:.35s">
        <img src="assets/img/pages/account/bandaji.png" width="464" height="480" alt="">
      </div>
    </div>
  </section>
  <div class="acc-silk acc_de_silk" aria-hidden="true"></div>
  <section class="acc-body acc_li_body">
    <nav class="acc-nav v" aria-label="Account" data-r="fade" style="--d:.2s">
      <div class="acc-head">
        <b>John Smith</b>
        <span>test@gmail.com</span>
      </div>
      <div class="acc-items">
        <a class="acc-item" href="account-library.html" aria-current="page">Library</a>
        <a class="acc-item" href="account-orders.html">Orders</a>
        <a class="acc-item" href="account-details.html">Account details</a>
        <button type="button" class="acc-item out" data-acc-out="">Log out</button>
      </div>
    </nav>
    <div class="acc-main acc_li_main">
      <ul class="acc-rows" id="acc-rows" aria-label="Your resources">
        <li class="acc-row v" data-r="" style="--d:0.10s">
          <div class="acc-row-top">
            <span class="thumb">
              <img src="./assets/img/covers/122.jpg" width="112" height="112" alt="" loading="lazy" decoding="async">
            </span>
            <div class="acc-row-copy">
              <p class="caps">Software</p>
              <h2 class="h5">Click &amp; Drag Graphics 2.0</h2>
              <p class="caption">Bought 19 Nov 2026</p>
            </div>
          </div>
          <div class="acc-dl swap" aria-live="polite">
            <span data-state="pending">Download pending</span>
            <a data-state="pending" href="#" data-inert="Downloads open on the live site." aria-label="Download Click &amp; Drag Graphics 2.0">Download pending</a>
          </div>
        </li>
        <li class="acc-row v" data-r="" style="--d:0.18s">
          <div class="acc-row-top">
            <span class="thumb">
              <img src="./assets/img/covers/043.jpg" width="112" height="112" alt="" loading="lazy" decoding="async">
            </span>
            <div class="acc-row-copy">
              <p class="caps">Templates</p>
              <h2 class="h5">25 Web Design Articles</h2>
              <p class="caption">Bought 19 Nov 2026</p>
            </div>
          </div>
          <div class="acc-dl">
            <a data-state="ready" href="#" data-inert="Downloads open on the live site." aria-label="Download 25 Web Design Articles">Download</a>
          </div>
        </li>
        <li class="acc-row v" data-r="" style="--d:0.26s">
          <div class="acc-row-top">
            <span class="thumb">
              <img src="./assets/img/covers/025.jpg" width="112" height="112" alt="" loading="lazy" decoding="async">
            </span>
            <div class="acc-row-copy">
              <p class="caps">Video courses</p>
              <h2 class="h5">HTML 101 Kickstart</h2>
              <p class="caption">Bought 19 Nov 2026</p>
            </div>
          </div>
          <div class="acc-dl">
            <a data-state="ready" href="#" data-inert="Downloads open on the live site." aria-label="Download HTML 101 Kickstart">Download</a>
          </div>
        </li>
        <li class="acc-row v" data-r="" style="--d:0.34s">
          <div class="acc-row-top">
            <span class="thumb">
              <img src="./assets/img/covers/032.jpg" width="112" height="112" alt="" loading="lazy" decoding="async">
            </span>
            <div class="acc-row-copy">
              <p class="caps">E-books</p>
              <h2 class="h5">Blogging Quickstart</h2>
              <p class="caption">Bought 2 Nov 2026</p>
            </div>
          </div>
          <div class="acc-dl">
            <a data-state="ready" href="#" data-inert="Downloads open on the live site." aria-label="Download Blogging Quickstart">Download</a>
          </div>
        </li>
      </ul>
      <div class="acc-empty" id="acc-empty" data-r="" hidden="">
        <i aria-hidden="true"></i>
        <h2 class="h3">Nothing on the shelf yet.</h2>
        <p>Your first purchase will appear here with its download.</p>
        <a class="ink-btn" href="shop.html">Visit the shop</a>
      </div>
      <p class="acc-note v" id="acc-note" data-r="" style="--d:.5s">A file shows as pending until it is ready.</p>
    </div>
  </section>
</div>

<?php include 'includes/footer.php'; ?>
