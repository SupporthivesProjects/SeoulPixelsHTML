<?php include 'includes/header.php'; ?>

<div>
  <section class="ct-page" aria-labelledby="ct-h">
    <div class="ct-letter">
      <div class="ct-copy">
        <h1 class="ct-h1 v" id="ct-h" data-l="">
          <span class="ln">
            <span style="--d: 0s;">Contact.</span>
          </span>
        </h1>
        <p class="ct-lead v" data-r="" style="--d:.3s">For orders, files, or anything the pages did not cover.</p>
      </div>
      <div class="ct-scroll v" data-r="rise" style="--d:.35s">
        <picture>
          <source media="(max-width:820px)" srcset="assets/img/pages/contact/scroll-m.jpg" width="654" height="700">
          <img src="assets/img/pages/contact/scroll.jpg" width="834" height="1600" alt="A hanging scroll painted with a magpie on a plum branch, sealed with the word contact in Korean">
        </picture>
      </div>
      <form class="form ct-form v" data-form="message-sent" novalidate="" data-r="" style="--d:.45s">
        <div class="form-row">
          <div class="field">
            <label class="field-box">
              <span class="field-copy">
                <span class="field-label">Full name</span>
                <input class="field-input" name="name" autocomplete="name" placeholder="John Smith" required="">
              </span>
            </label>
            <p class="field-error">Please check this field.</p>
          </div>
          <div class="field">
            <label class="field-box">
              <span class="field-copy">
                <span class="field-label">Email</span>
                <input class="field-input" type="email" name="email" autocomplete="email" placeholder="john@example.com" required="">
              </span>
            </label>
            <p class="field-error">Please check this field.</p>
          </div>
        </div>
        <div class="field">
          <label class="field-box">
            <span class="field-copy">
              <span class="field-label">Phone (optional)</span>
              <input class="field-input" type="tel" name="phone" autocomplete="tel" placeholder="+44 7700 900123">
            </span>
          </label>
        </div>
        <div class="field">
          <label class="field-box area">
            <span class="field-copy">
              <span class="field-label">Message</span>
              <textarea class="field-input" name="message" placeholder="What can we help with?" required=""></textarea>
            </span>
          </label>
          <p class="field-error">Please check this field.</p>
        </div>
        <label class="check">
          <input type="checkbox" name="consent" required="">
          <i></i>
          <span>I agree to the <a href="terms.html">Terms and Conditions</a> and the <a href="privacy.html">Privacy Policy</a>. </span>
        </label>
        <div class="ct-send">
    <button type="button" class="captcha" data-captcha="" role="checkbox" aria-checked="false">
        <i></i>
        <span>I'm not a robot</span>
        <small>reCAPTCHA</small>
    </button>

    <button type="button" class="ink-btn" data-popup="message-sent">
        Send message
    </button>
</div>
      </form>
      <div class="ct-studio v" data-r="" style="--d:.55s">
        <h2 class="ct-h3">The studio.</h2>
        <dl class="ct-cols">
          <div>
            <dt>Email</dt>
            <dd>
              <a href="mailto:studio@seoulpixel.com">studio@seoulpixel.com</a>
            </dd>
          </div>
          <div>
            <dt>Phone</dt>
            <dd>
              <a href="tel:+441214567890">+44 121 456 7890</a>
            </dd>
          </div>
          <div>
            <dt>Address</dt>
            <dd>
              <span>24 Fenwick Street</span>
              <span>Birmingham B3 2QD</span>
              <span>United Kingdom</span>
            </dd>
          </div>
        </dl>
      </div>
    </div>
  </section>
</div>
<div class="pop" id="messagePopup">
    <div class="pop-box" role="dialog" aria-modal="true" aria-labelledby="pop-title" tabindex="-1">

        <svg class="pop-rod" viewBox="0 0 520 74" preserveAspectRatio="none" aria-hidden="true">
            <path d="M0.2 74L260.2 4L520.2 74" vector-effect="non-scaling-stroke"/>
            <rect x="256.2" width="8" height="8"/>
        </svg>

        <div class="pop-paper">
            <img class="pop-art" src="assets/img/popup-message-sent.jpg" alt="Magpie carrying a letter">

            <div class="pop-content">
                <h2 id="pop-title">Message sent</h2>
                <p>A person reads it and replies to your email.</p>
                <button type="button" class="ink-btn full" data-pop-close>Close</button>
            </div>
        </div>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
