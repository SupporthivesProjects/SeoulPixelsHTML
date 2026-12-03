<?php include 'includes/header.php'; ?>

<main class="auth" data-kind="forgot-password" id="main" tabindex="-1">
  <section class="auth-hero">
    <div class="auth-copy">
      <h1 class="h1 v" data-l="">
        <span class="ln">
          <span style="--d: 0s;">Forgot your password?</span>
        </span>
      </h1>
      <p class="lead v" data-r="" style="--d:.25s">Tell us the email on the account and we send a link to set a new one.</p>
    </div>
  </section>
  <i class="cm-band" aria-hidden="true"></i>
  <section class="auth-body">
    <form class="form auth-form" data-form="reset-link-sent" novalidate="" data-r="" style="--d:.4s">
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
      </div>
      <button class="ink-btn full">Send reset link</button>
      <p class="auth-foot">Remembered it? <a class="seal-link" href="/log-in">
          <b lang="ko" aria-hidden="true">
            <span>로</span>
            <span>그</span>
            <span>인</span>
          </b>Sign in </a>
      </p>
    </form>
  </section>
  <span class="auth-obj l v" data-r="rise" style="--d:.3s" aria-hidden="true">
    <img src="assets/img/pages/forgot-password/lantern.png" width="308" height="1400" alt="">
  </span>
  <span class="auth-obj r v" data-r="rise" style="--d:.45s" aria-hidden="true">
    <img src="assets/img/pages/forgot-password/lantern.png" width="308" height="1400" alt="">
  </span>
</main>

<?php include 'includes/footer.php'; ?>