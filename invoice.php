<?php include 'includes/header.php'; ?>

 <div class="inv-pages">
  <section class="inv-wrap">
    <div class="inv-bar v" data-r="fade">
      <a class="tlink" href="account-orders.html">Back to orders <i></i>
      </a>
    </div>
    <article class="inv v" data-r="" style="--d:.1s">
      <header class="inv-head">
        <div class="inv-top">
          <span class="logo dark inv-logo" aria-label="Seoulpixel">
            <span class="logo-seal" lang="ko" aria-hidden="true">
              <span>서</span>
              <span>울</span>
              <span>픽</span>
              <span>셀</span>
            </span>
            <span class="logo-wm" aria-hidden="true">SEOULPIXEL</span>
          </span>
          <h1>Invoice</h1>
        </div>
        <div class="inv-rule"></div>
        <div class="inv-parties">
          <div>
            <small>Billed to</small>
            <span id="inv-name">John Smith</span>
          </div>
          <div>
            <small>From</small>
            <span>Seoulpixel</span>
          </div>
          <div>
            <small>Invoice number</small>
            <span id="inv-ref">SP-000148</span>
          </div>
          <div>
            <small>Issued</small>
            <span id="inv-date">19 November 2026</span>
          </div>
        </div>
      </header>
      <div class="inv-slipwrap">
        <div class="inv-slip">
          <div>
            <div class="inv-lhead">
              <span>Item</span>
              <span>Amount</span>
            </div>
            <div id="inv-lines">
              <div class="inv-line">
                <div>
                  <b>Click &amp; Drag Graphics 2.0</b>
                  <small>Software</small>
                </div>
                <span>€56.02</span>
              </div>
              <div class="inv-line">
                <div>
                  <b>25 Web Design Articles</b>
                  <small>Templates</small>
                </div>
                <span>€32.80</span>
              </div>
              <div class="inv-line">
                <div>
                  <b>HTML 101 Kickstart</b>
                  <small>Video courses</small>
                </div>
                <span>€77.54</span>
              </div>
            </div>
          </div>
          <div class="inv-totals" id="inv-totals">
            <div class="inv-trow">
              <span>Subtotal</span>
              <span>€166.36</span>
            </div>
            <div class="inv-trow">
              <span>Discount, SEOUL10 (10%)</span>
              <span>−€16.64</span>
            </div>
            <div class="inv-trow big">
              <span>Total (EUR)</span>
              <span>€149.72</span>
            </div>
          </div>
          <div class="inv-push"></div>
          <div class="inv-foot">
            <div class="inv-c">
              <i lang="ko" aria-hidden="true">주</i>
              <div>
                <small>Studio</small>
                <span>24 Fenwick Street, Birmingham <span class="inv-nw">B3 2QD, United Kingdom</span>
                </span>
              </div>
            </div>
            <div class="inv-c">
              <i lang="ko" aria-hidden="true">전</i>
              <div>
                <small>Phone</small>
                <span>+44 121 456 7890</span>
              </div>
            </div>
            <div class="inv-c">
              <i lang="ko" aria-hidden="true">메</i>
              <div>
                <small>Email</small>
                <span>studio@seoulpixel.com</span>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="inv-silk" aria-hidden="true"></div>
    </article>
  </section>
</div>

<?php include 'includes/footer.php'; ?>