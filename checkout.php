<?php include 'includes/header.php'; ?>

<div class="co">
 <section class="cm-hero">
  <div class="cm-copy"><h1 class="h1 v" data-l=""><span class="ln"><span style="--d: 0s;">Checkout.</span></span></h1></div>
  <ol class="cm-steps v" aria-label="Checkout steps" data-r="" style="--d:.45s"><li><b lang="ko" aria-hidden="true">일</b>Cart</li><li aria-current="step"><b lang="ko" aria-hidden="true">이</b>Your details</li><li><b lang="ko" aria-hidden="true">삼</b>Payment</li></ol>
 </section>
 <i class="cm-band" aria-hidden="true"></i>
 <div class="co-body w-background">
  <div class="co-main">
   <!-- <div class="co-gate" data-auth="out" data-r="" style="--d:.2s" hidden>
    <h2 class="h3">Sign in to pay.</h2>
    <p class="lead">Paying needs an account, so everything you buy waits for you in your library.</p>
    <div class="btnrow"><a class="ink-btn" href="log-in.html?next=checkout.html">Sign in</a><a class="ink-btn w" href="sign-up.html?next=checkout.html">Create an account</a></div>
   </div> -->
   <form class="form co-form v" novalidate="" data-r="" style="--d:.2s">
    <h2 class="h3">Your details.</h2>
    <div class="form-row"><div class="field"><label class="field-box"><span class="field-copy"><span class="field-label">Full name</span><input class="field-input" type="text" name="name" value="John Smith" placeholder="John Smith" autocomplete="name" required=""></span></label><p class="field-error">Please check this field.</p></div><div class="field"><label class="field-box"><span class="field-copy"><span class="field-label">Email</span><input class="field-input" type="email" name="email" value="john@example.com" placeholder="john@example.com" autocomplete="email" required=""></span></label><p class="field-error">Please check this field.</p></div></div>
    <div class="form-row"><div class="field"><label class="field-box"><span class="field-copy"><span class="field-label">Phone</span><input class="field-input" type="tel" name="phone" value="+44 7700 900123" placeholder="+44 7700 900123" autocomplete="tel" required=""></span></label><p class="field-error">Please check this field.</p></div><div class="field"><label class="field-box"><span class="field-copy"><span class="field-label">Date of birth</span><input class="field-input" type="text" name="dob" value="12 / 05 / 1990" placeholder="DD / MM / YYYY" autocomplete="bday" required=""></span></label><p class="field-error">Please check this field.</p></div></div>
    <div class="form-row"><div class="field"><label class="field-box"><span class="field-copy"><span class="field-label">Address</span><input class="field-input" type="text" name="address" value="14 Birch Lane" placeholder="14 Birch Lane" autocomplete="street-address" required=""></span></label><p class="field-error">Please check this field.</p></div></div>
    <div class="form-row"><div class="field"><div class="field-box field-select"><span class="field-copy"><span class="field-label">Country</span><span class="field-value">United Kingdom</span></span><svg viewBox="0 0 12 12" fill="none" stroke="#1D201E" stroke-width="1.68" aria-hidden="true"><path d="M1.8 4.2 6 8.4l4.2-4.2"></path></svg><select data-select="" name="country" autocomplete="country-name" required="" tabindex="-1" aria-hidden="true" style="pointer-events: none;"><option value="">Choose a country</option><option selected="">United Kingdom</option><option>Ireland</option><option>France</option><option>Germany</option><option>Netherlands</option><option>Spain</option><option>Italy</option><option>United States</option><option>Canada</option><option>Australia</option><option>South Korea</option></select><button type="button" class="vh-btn" aria-haspopup="listbox" aria-expanded="false" aria-label="Country" style="position: absolute; inset: 0px; width: 100%; opacity: 0;"></button><ul class="cur-list" role="listbox"><li role="option" tabindex="-1" data-v="" aria-selected="false"><b>Choose a country</b></li><li role="option" tabindex="-1" data-v="United Kingdom" aria-selected="true"><b>United Kingdom</b></li><li role="option" tabindex="-1" data-v="Ireland" aria-selected="false"><b>Ireland</b></li><li role="option" tabindex="-1" data-v="France" aria-selected="false"><b>France</b></li><li role="option" tabindex="-1" data-v="Germany" aria-selected="false"><b>Germany</b></li><li role="option" tabindex="-1" data-v="Netherlands" aria-selected="false"><b>Netherlands</b></li><li role="option" tabindex="-1" data-v="Spain" aria-selected="false"><b>Spain</b></li><li role="option" tabindex="-1" data-v="Italy" aria-selected="false"><b>Italy</b></li><li role="option" tabindex="-1" data-v="United States" aria-selected="false"><b>United States</b></li><li role="option" tabindex="-1" data-v="Canada" aria-selected="false"><b>Canada</b></li><li role="option" tabindex="-1" data-v="Australia" aria-selected="false"><b>Australia</b></li><li role="option" tabindex="-1" data-v="South Korea" aria-selected="false"><b>South Korea</b></li></ul></div><p class="field-error">Please check this field.</p></div><div class="field"><label class="field-box"><span class="field-copy"><span class="field-label">City</span><input class="field-input" type="text" name="city" value="Bristol" placeholder="Bristol" autocomplete="address-level2" required=""></span></label><p class="field-error">Please check this field.</p></div></div>
    <div class="field"><label class="field-box"><span class="field-copy"><span class="field-label">Postcode</span><input class="field-input" type="text" name="postcode" value="BS1 4DJ" placeholder="BS1 4DJ" autocomplete="postal-code" required=""></span></label><p class="field-error">Please check this field.</p></div>
   </form>
  </div>
  <div class="co-side v" data-r="" style="--d:.35s">
   <aside class="cm-sum" aria-labelledby="co-sum-h">
    <i class="cm-edge" aria-hidden="true"></i>
    <div class="cm-sum-in">
     <h2 class="h3" id="co-sum-h">Your order.</h2>
     <ul class="co-lines"><li class="cm-row"><span>Click &amp; Drag Graphics 2.0</span><span>€56.02</span></li><li class="cm-row"><span>25 Web Design Articles</span><span>€32.80</span></li><li class="cm-row"><span>HTML 101 Kickstart</span><span>€77.54</span></li></ul>
     <i class="cm-rule" aria-hidden="true"></i>
     <div class="co-code">
      <div class="field"><label class="field-box"><span class="field-copy"><span class="field-label">Discount code</span><input class="field-input" name="code" placeholder="SEOUL10" autocomplete="off" spellcheck="false"></span></label></div>
      <button type="button" class="ink-btn s" aria-pressed="true">Applied</button>
     </div>
     <p class="co-code-err" role="alert">That code is not valid.</p>
     <div class="co-totals">
      <p class="cm-row"><span>Subtotal</span><span data-sub="">€166.36</span></p>
      <p class="cm-row" data-disc=""><span data-disc-label="">SEOUL10, 10% off</span><span data-disc-value="">−€16.64</span></p>
     </div>
     <i class="cm-rule" aria-hidden="true"></i>
     <div class="cm-total"><p class="caps">Total today</p><p class="cm-amt"><i lang="ko" aria-hidden="true">서</i><span data-total="">€149.72</span></p></div>
    </div>
    <i class="cm-edge b" aria-hidden="true"></i>
   </aside>
   <button type="button" class="ink-btn r co-pay" data-auth="in">Continue to secure payment</button>
   <div class="co-secure"><p class="cm-note">We accept</p><span><img src="assets/img/visa.svg" width="32" height="32" alt="Visa"><img src="assets/img/mastercard.svg" width="32" height="32" alt="Mastercard"></span></div>
  </div>
 </div>
</div>
        
<?php include 'includes/footer.php'; ?>
