<?php include 'includes/header.php'; ?>

 <div class="auth auth-login" data-kind="log-in">
  <section class="auth-hero">
    <div class="auth-copy">
      <h1 class="h1 v" data-l="">
        <span class="ln">
          <span style="--d: 0s;">Sign in.</span>
        </span>
      </h1>
      <p class="lead v" data-r="" style="--d:.25s">Your library, orders and invoices are behind this door.</p>
    </div>
  </section>
  <i class="cm-band" aria-hidden="true"></i>
  <section class="auth-body">
    <form class="form auth-form v" novalidate="" data-r="" style="--d:.4s">
      <div class="auth-fields">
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
              <input class="field-input" type="password" name="password" value="seoulpixel" placeholder="Your password" autocomplete="current-password" required="">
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
      </div>
      <div class="auth-mid">
        <a class="seal-link" href="/forgot-password">
          <b lang="ko" aria-hidden="true">
            <span>찾</span>
            <span>기</span>
          </b>Forgot your password? </a>
      </div>
      <button class="ink-btn full">Sign in</button>
      <p class="auth-foot">New here? <a class="seal-link" data-carry-next="" href="/sign-up">
          <b lang="ko" aria-hidden="true">
            <span>가</span>
            <span>입</span>
          </b>Create an account </a>
      </p>
    </form>
  </section>
  <span class="auth-obj l flip v" data-r="rise" style="--d:.3s" aria-hidden="true">
    <img src="assets/img/pages/log-in/padlock.png" width="290" height="1400" alt="">
  </span>
  <span class="auth-obj r v" data-r="rise" style="--d:.45s" aria-hidden="true">
    <img src="assets/img/pages/log-in/padlock.png" width="290" height="1400" alt="">
  </span>
</div>

<?php include 'includes/footer.php'; ?>