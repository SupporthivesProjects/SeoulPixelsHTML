<?php include 'includes/header.php'; ?>


<div id="main" tabindex="-1">
  <section class="acc-hero">
    <div class="acc-hero-in acc_de_in">
      <div class="acc-copy">
        <p class="caps acc-who" data-r="fade">John Smith</p>
        <h1 class="h1 v" data-l="">
          <span class="ln">
            <span style="--d: 0s;">Account details.</span>
          </span>
        </h1>
        <p class="acc-lede v" id="acc-lede" data-r="" style="--d:.25s">What goes on your invoices, and your password.</p>
      </div>
      <div class="acc-object wide v" data-r="rise" style="--d:.35s">
        <img src="assets/img/pages/account/details-writing-set.png" width="560" height="224" alt="">
      </div>
    </div>
  </section>
  <div class="acc-silk acc_de_silk" aria-hidden="true"></div>
  <section class="acc-body acc_de_body">
    <nav class="acc-nav v" aria-label="Account" data-r="fade" style="--d:.2s">
      <div class="acc-head">
        <b>John Smith</b>
        <span>test@gmail.com</span>
      </div>
      <div class="acc-items">
        <a class="acc-item" href="account-library.html">Library</a>
        <a class="acc-item" href="account-orders.html">Orders</a>
        <a class="acc-item" href="account-details.html" aria-current="page">Account details</a>
        <button type="button" class="acc-item out" data-acc-out="">Log out</button>
      </div>
    </nav>
    <div class="acc-main">
      <div class="acc-dmain">
        <h2 class="h3 v" data-r="">Your details.</h2>
        <form class="form v" id="acc-details" novalidate="" data-r="" style="--d:.1s">
          <div class="form-row">
            <div class="field">
              <label class="field-box">
                <span class="field-copy">
                  <span class="field-label">Full name</span>
                  <input class="field-input" type="text" name="name" value="John Smith" autocomplete="name" required="">
                </span>
              </label>
              <p class="field-error">Please check this field.</p>
            </div>
            <div class="field">
              <label class="field-box">
                <span class="field-copy">
                  <span class="field-label">Email</span>
                  <input class="field-input" type="email" name="email" value="john@example.com" autocomplete="email" required="">
                </span>
              </label>
              <p class="field-error">Please check this field.</p>
            </div>
          </div>
          <div class="form-row">
            <div class="field">
              <label class="field-box">
                <span class="field-copy">
                  <span class="field-label">Phone</span>
                  <input class="field-input" type="tel" name="phone" value="+44 7700 900123" autocomplete="tel">
                </span>
              </label>
              <p class="field-error">Please check this field.</p>
            </div>
            <div class="field">
              <label class="field-box">
                <span class="field-copy">
                  <span class="field-label">Date of birth</span>
                  <input class="field-input" type="text" name="dob" value="12 / 05 / 1990" autocomplete="bday" inputmode="numeric">
                </span>
              </label>
              <p class="field-error">Please check this field.</p>
            </div>
          </div>
          <div class="form-row">
            <div class="field">
              <label class="field-box">
                <span class="field-copy">
                  <span class="field-label">Address</span>
                  <input class="field-input" type="text" name="address" value="14 Birch Lane" autocomplete="street-address">
                </span>
              </label>
              <p class="field-error">Please check this field.</p>
            </div>
            <div class="field">
              <div class="field-box field-select">
                <span class="field-copy">
                  <span class="field-label">Country</span>
                  <span class="field-value">United Kingdom</span>
                </span>
                <svg viewBox="0 0 12 12" fill="none" stroke="#1D201E" stroke-width="1.68" aria-hidden="true">
                  <path d="M1.8 4.2 6 8.4l4.2-4.2"></path>
                </svg>
                <select data-select="" name="country" autocomplete="country-name" aria-label="Country" tabindex="-1" aria-hidden="true" style="pointer-events: none;">
                  <option selected="">United Kingdom</option>
                  <option>Ireland</option>
                  <option>France</option>
                  <option>Germany</option>
                  <option>Netherlands</option>
                  <option>Spain</option>
                  <option>Italy</option>
                  <option>United States</option>
                  <option>Canada</option>
                  <option>Australia</option>
                  <option>South Korea</option>
                </select>
                <button type="button" class="vh-btn" aria-haspopup="listbox" aria-expanded="false" aria-label="Country" style="position: absolute; inset: 0px; width: 100%; opacity: 0;"></button>
                <ul class="cur-list" role="listbox">
                  <li role="option" tabindex="-1" data-v="United Kingdom" aria-selected="true">
                    <b>United Kingdom</b>
                  </li>
                  <li role="option" tabindex="-1" data-v="Ireland" aria-selected="false">
                    <b>Ireland</b>
                  </li>
                  <li role="option" tabindex="-1" data-v="France" aria-selected="false">
                    <b>France</b>
                  </li>
                  <li role="option" tabindex="-1" data-v="Germany" aria-selected="false">
                    <b>Germany</b>
                  </li>
                  <li role="option" tabindex="-1" data-v="Netherlands" aria-selected="false">
                    <b>Netherlands</b>
                  </li>
                  <li role="option" tabindex="-1" data-v="Spain" aria-selected="false">
                    <b>Spain</b>
                  </li>
                  <li role="option" tabindex="-1" data-v="Italy" aria-selected="false">
                    <b>Italy</b>
                  </li>
                  <li role="option" tabindex="-1" data-v="United States" aria-selected="false">
                    <b>United States</b>
                  </li>
                  <li role="option" tabindex="-1" data-v="Canada" aria-selected="false">
                    <b>Canada</b>
                  </li>
                  <li role="option" tabindex="-1" data-v="Australia" aria-selected="false">
                    <b>Australia</b>
                  </li>
                  <li role="option" tabindex="-1" data-v="South Korea" aria-selected="false">
                    <b>South Korea</b>
                  </li>
                </ul>
              </div>
              <p class="field-error">Please check this field.</p>
            </div>
          </div>
          <div class="form-row">
            <div class="field">
              <label class="field-box">
                <span class="field-copy">
                  <span class="field-label">City</span>
                  <input class="field-input" type="text" name="city" value="Bristol" autocomplete="address-level2">
                </span>
              </label>
              <p class="field-error">Please check this field.</p>
            </div>
            <div class="field">
              <label class="field-box">
                <span class="field-copy">
                  <span class="field-label">Postcode</span>
                  <input class="field-input" type="text" name="postcode" value="BS1 4DJ" autocomplete="postal-code">
                </span>
              </label>
              <p class="field-error">Please check this field.</p>
            </div>
          </div>
          <button type="button" class="ink-btn" data-bs-toggle="modal" data-bs-target="#exampleModal">Save details</button>
        </form>
        <h2 class="h3" data-r="">Password.</h2>
        <form class="form" id="acc-password" novalidate="" data-r="" style="--d:.1s">
          <div class="form-row acc-pw-row">
            <div class="field">
              <label class="field-box">
                <span class="field-copy">
                  <span class="field-label">Current password</span>
                  <input class="field-input" type="password" name="current" value="seoulpixel" placeholder="" autocomplete="current-password" required="">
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
                  <span class="field-label">New password</span>
                  <input class="field-input" type="password" name="newpass" placeholder="Choose a password" autocomplete="new-password" required="">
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
                  <span class="field-label">Confirm new password</span>
                  <input class="field-input" type="password" name="confirm" placeholder="Type it again" autocomplete="new-password" required="">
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
          <button class="ink-btn w">Update password</button>
        </form>
      </div>
    </div>
  </section>
</div>

<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content acc_de_modal">
      <img src="./assets/img/modal_accrod top.png" alt="">
      <div class="acc_de_modal_in">
        <img src="./assets/img/acc_popup magpie.png" alt="">
        <div class="acc_de_modal_main">
          <h2>Details saved.</h2>
          <p>Your next invoice uses these.</p>
          <button type="button" class="ink-btn w-100" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
