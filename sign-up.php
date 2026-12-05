<?php include 'includes/header.php'; ?>

<div class="auth sign-up-main" data-kind="sign-up" id="main" tabindex="-1">
  <section class="auth-hero">
    <div class="auth-copy">
      <h1 class="h1 v" data-l="">
        <span class="ln">
          <span style="--d: 0s;">Create an account.</span>
        </span>
      </h1>
      <p class="lead v" data-r="" style="--d:.25s">One account holds every purchase you make here.</p>
    </div>
  </section>
  <i class="cm-band" aria-hidden="true"></i>
  <section class="auth-body">
    <form class="form auth-form wide v" novalidate="" data-r="" style="--d:.4s">
      <div class="auth-grid">
        <div class="field">
          <label class="field-box">
            <span class="field-copy">
              <span class="field-label">Full name</span>
              <input class="field-input" type="text" name="name" value="John Smith" placeholder="John Smith" autocomplete="name" required="">
            </span>
          </label>
          <p class="field-error">Please check this field.</p>
        </div>
        <div class="field">
          <label class="field-box">
            <span class="field-copy">
              <span class="field-label">Email</span>
              <input class="field-input" type="email" name="email" value="john@example.com" placeholder="john@example.com" autocomplete="email" required="">
            </span>
          </label>
          <p class="field-error">Please check this field.</p>
        </div>
        <div class="field">
          <label class="field-box">
            <span class="field-copy">
              <span class="field-label">Password</span>
              <input class="field-input" type="password" name="password" placeholder="Choose a password" autocomplete="new-password" required="">
            </span>
            <button type="button" class="field-eye" data-eye="" aria-label="Show password" aria-pressed="false">
              <svg viewBox="0 0 16 16" fill="none" stroke="#5C615D" stroke-width="1.4">
                <path d="M1 8c2-3.5 4.5-5 7-5s5 1.5 7 5c-2 3.5-4.5 5-7 5S3 11.5 1 8Z"></path>
                <circle cx="8" cy="8" r="2"></circle>
              </svg>
            </button>
          </label>
          <p class="field-error">Please check this field.</p>
        </div>
        <div class="field">
          <label class="field-box">
            <span class="field-copy">
              <span class="field-label">Confirm password</span>
              <input class="field-input" type="password" name="confirm" placeholder="Type it again" autocomplete="new-password" required="">
            </span>
            <button type="button" class="field-eye" data-eye="" aria-label="Show password" aria-pressed="false">
              <svg viewBox="0 0 16 16" fill="none" stroke="#5C615D" stroke-width="1.4">
                <path d="M1 8c2-3.5 4.5-5 7-5s5 1.5 7 5c-2 3.5-4.5 5-7 5S3 11.5 1 8Z"></path>
                <circle cx="8" cy="8" r="2"></circle>
              </svg>
            </button>
          </label>
          <p class="field-error">Please type the same password again.</p>
        </div>
      </div>
      <div class="auth-consent">
        <label class="check">
          <input type="checkbox" name="consent" required="">
          <i></i>
          <span>I agree to the <a href="/terms">Terms and Conditions</a> and the <a href="/privacy">Privacy Policy</a>. </span>
        </label>
        <button type="button" class="captcha" data-captcha="" role="checkbox" aria-checked="false">
          <i></i>
          <span>I'm not a robot</span>
          <small>reCAPTCHA</small>
        </button>
      </div>
      <button class="ink-btn full">Create account</button>
      <p class="auth-foot">Already have one? <a class="seal-link" data-carry-next="" href="/log-in">
          <b lang="ko" aria-hidden="true">
            <span>로</span>
            <span>그</span>
            <span>인</span>
          </b>Sign in </a>
      </p>
    </form>
  </section>
  <span class="auth-obj l flip v" data-r="rise" style="--d:.3s" aria-hidden="true">
    <img src="assets/img/pages/sign-up/hopae.png" width="220" height="1560" alt="">
  </span>
  <span class="auth-obj r v" data-r="rise" style="--d:.45s" aria-hidden="true">
    <img src="assets/img/pages/sign-up/hopae.png" width="220" height="1560" alt="">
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
        <h2 id="pop-title">Password updated</h2>
        <p>Use the new one next time you sign in.</p>
        <button type="button" class="ink-btn full" data-pop-close="">Close</button>
      </div>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>