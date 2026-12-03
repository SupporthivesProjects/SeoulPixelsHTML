<?php include 'includes/header.php'; ?>

<main id="main" tabindex="-1">
  <section class="acc-hero">
    <div class="acc-hero-in">
      <div class="acc-copy">
        <p class="caps acc-who" data-user-name="" data-r="fade">John Smith</p>
        <h1 class="h1 v" data-l="">
          <span class="ln">
            <span style="--d: 0s;">Orders.</span>
          </span>
        </h1>
        <p class="acc-lede v" id="acc-lede" data-r="" style="--d:.25s">Every order with its invoice.</p>
      </div>
      <div class="acc-object wide v" data-r="rise" style="--d:.35s">
        <img src="assets/img/pages/account/orders-abacus.png" width="560" height="260" alt="">
      </div>
    </div>
  </section>
  <div class="acc-silk" aria-hidden="true"></div>
  <section class="acc-body">
    <nav class="acc-nav v" aria-label="Account" data-r="fade" style="--d:.2s">
      <div class="acc-head">
        <b data-user-name="">John Smith</b>
        <span data-user-email="">test@gmail.com</span>
      </div>
      <div class="acc-items">
        <a class="acc-item" href="account-library.html">Library</a>
        <a class="acc-item" href="account-orders.html" aria-current="page">Orders</a>
        <a class="acc-item" href="account-details.html">Account details</a>
        <button type="button" class="acc-item out" data-acc-out="">Log out</button>
      </div>
    </nav>
    <div class="acc-main">
      <div class="acc-otable" role="table" aria-label="Orders">
        <div class="acc-ohead caps v" role="row" data-r="fade">
          <span class="c-ref" role="columnheader">Order</span>
          <span class="c-date" role="columnheader">Date</span>
          <span class="c-items" role="columnheader">Items</span>
          <span class="c-total" role="columnheader">Total</span>
          <span class="c-act" role="columnheader">
            <span class="sr">Invoice</span>
          </span>
        </div>
        <div id="acc-orders" role="rowgroup">
          <div class="acc-orow v" role="row" data-r="" style="--d:0.10s">
            <div class="c-ref" role="cell">
              <p class="h5">SP-000148</p>
              <p class="acc-ometa">19 Nov 2026 · 3 products</p>
            </div>
            <p class="c-date" role="cell">19 Nov 2026</p>
            <p class="c-items" role="cell">3 products</p>
            <p class="c-total" role="cell">€149.72</p>
            <div class="c-act" role="cell">
              <a class="ink-btn s" href="invoice.html?ref=SP-000148">View invoice</a>
            </div>
          </div>
          <div class="acc-orow v" role="row" data-r="" style="--d:0.18s">
            <div class="c-ref" role="cell">
              <p class="h5">SP-000131</p>
              <p class="acc-ometa">2 Nov 2026 · 1 product</p>
            </div>
            <p class="c-date" role="cell">2 Nov 2026</p>
            <p class="c-items" role="cell">1 product</p>
            <p class="c-total" role="cell">€11.93</p>
            <div class="c-act" role="cell">
              <a class="ink-btn s" href="invoice.html?ref=SP-000131">View invoice</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>  

<?php include 'includes/footer.php'; ?>
