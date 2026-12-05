<?php include 'includes/header.php'; ?>

 <div class="auth forgot-password-main" data-kind="forgot-password">
  <section class="auth-hero">
    <div class="auth-copy">
      <h1 class="h1" data-l>
        <span class="ln">
          <span>Forgot your password?</span>
        </span>
      </h1>
      <p class="lead" data-r style="--d:.25s">Tell us the email on the account and we send a link to set a new one.</p>
    </div>
  </section>
  <i class="cm-band" aria-hidden="true"></i>
  <section class="auth-body">
    <form class="form auth-form" data-form="reset-link-sent" novalidate data-r style="--d:.4s">
      <div class="auth-fields">
        <div class="field">
          <label class="field-box">
            <span class="field-copy">
              <span class="field-label">Email</span>
              <input class="field-input" type="email" name="email" value="john@example.com" placeholder="john@example.com" autocomplete="email" required>
            </span>
          </label>
          <p class="field-error">Please check this field.</p>
        </div>
      </div>
      <button class="ink-btn full">Send reset link</button>
      <p class="auth-foot">Remembered it? <a class="seal-link" href="log-in.html">
          <b lang="ko" aria-hidden="true">
            <span>로</span>
            <span>그</span>
            <span>인</span>
          </b>Sign in </a>
      </p>
    </form>
  </section>
  <span class="auth-obj l" data-r="rise" style="--d:.3s" aria-hidden="true">
    <img src="assets/img/pages/forgot-password/lantern.png" width="308" height="1400" alt="">
  </span>
  <span class="auth-obj r" data-r="rise" style="--d:.45s" aria-hidden="true">
    <img src="assets/img/pages/forgot-password/lantern.png" width="308" height="1400" alt="">
  </span>
</div>

<div class="pop" data-name="password-updated">
  <div class="pop-box" role="dialog" aria-modal="true" aria-labelledby="pop-title" tabindex="-1">
    <svg class="pop-rod" viewBox="0 0 520 74" preserveAspectRatio="none" aria-hidden="true">
      <path d="M0.2 74L260.2 4L520.2 74" vector-effect="non-scaling-stroke"></path>
      <rect x="256.2" width="8" height="8"></rect>
    </svg>
    <div class="pop-paper">
      <img class="pop-art" alt="Ink painting of a magpie on the roof of a wooden gate beside plum blossom" width="1040" height="587" src="assets/img/popup-password-updated.jpg">
      <div class="pop-content">
        <h2 id="pop-title">Reset link sent</h2>
        <p>Check john@example.com for a link to set a new password. It works once clicked.</p>
        <button type="button" class="ink-btn full" data-pop-close="">Close</button>
      </div>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>