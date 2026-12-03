<?php
/**
 * GENERATED from design-prototype/reseller.html by tools/build-theme.py. Edit the prototype and rebuild.
 */
defined( 'ABSPATH' ) || exit;
get_header();
?>
<main id="main">
    <div class="wrap page-head">
      <p class="eyebrow">Wholesale</p>
      <h1 class="display h1 lines"><span class="line"><span>Stock the No.1</span></span><span class="line" style="--i:1"><span class="fire">grip sock.</span></span></h1>
      <p class="lede reveal">Since launching in South Africa in 2023, Kupe Active has earned a reputation for performance and durability with athletes across every discipline. Join forces with us.</p>
      <p class="reveal"><a class="btn btn--fire" href="#apply">Apply now <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a></p>
    </div>

    <!-- How it works -->
    <section class="section section--bone section--white section--tight" aria-labelledby="how-h">
      <div class="wrap">
        <div class="section__head">
          <p class="eyebrow">How it works</p>
          <h2 class="display h2" id="how-h">Three steps to the shelf.</h2>
        </div>
        <ol class="steps">
          <li class="step reveal"><span class="display" aria-hidden="true">01</span><h3 class="h3">Apply</h3><p>Fill out the form below. Our accounts or sales team will reach out within 24 to 48 hours (weekdays only) to discuss next steps.</p></li>
          <li class="step reveal" style="--i:1"><span class="display" aria-hidden="true">02</span><h3 class="h3">Meet</h3><p>Every application is vetted by the Kupe Active team. A representative will arrange a meeting to discuss how we can best support your business.</p></li>
          <li class="step reveal" style="--i:2"><span class="display" aria-hidden="true">03</span><h3 class="h3">Onboard</h3><p>Welcome aboard. Your sales agent will complete a simple onboarding and communicate everything you need to know about ordering.</p></li>
        </ol>
      </div>
    </section>

    <!-- Form -->
    <section class="section contact-dark" id="apply" aria-labelledby="apply-h">
      <div class="wrap two-col">
        <div class="section__head" style="margin:0">
          <p class="eyebrow">Apply</p>
          <h2 class="display h2" id="apply-h">Tell us about your business.</h2>
          <p class="lede">Takes about two minutes. Fields marked <span aria-hidden="true">*</span><span class="sr">with an asterisk</span> are required.</p>
        </div>
        <form class="form form--dark" data-form data-endpoint="<?php echo esc_url( kupe_form_endpoint( 'reseller' ) ); ?>" data-subject="Reseller application" data-success="Thanks — your application is in. We’ll be in touch within 24–48 hours on weekdays.">
<?php kupe_form_guard(); ?>
          <div class="form__summary" data-summary hidden role="alert"></div>
          <fieldset class="form">
            <legend class="h3" style="margin-bottom:16px">Your business</legend>
            <div class="form__grid">
              <div class="field full"><label for="r-company">Company name <i aria-hidden="true">*</i></label><input id="r-company" name="Company" type="text" required autocomplete="organization" data-label="your company name"></div>
              <div class="field"><label for="r-reg">Registration number</label><input id="r-reg" name="Registration number" type="text" autocomplete="off"><p class="hint">Optional</p></div>
              <div class="field"><label for="r-vat">VAT number</label><input id="r-vat" name="VAT number" type="text" autocomplete="off" inputmode="numeric"><p class="hint">Optional</p></div>
              <div class="field full"><label for="r-address">Business address</label><input id="r-address" name="Address" type="text" autocomplete="street-address"><p class="hint">Optional — helps us route you to the right sales agent</p></div>
              <div class="field full"><label for="r-web">Website or main social profile</label><input id="r-web" name="Website or social" type="text" inputmode="url" autocomplete="url" placeholder="yourstore.co.za or @yourhandle"><p class="hint">Optional — one link is enough</p></div>
            </div>
          </fieldset>
          <fieldset class="form">
            <legend class="h3" style="margin-bottom:16px">Your details</legend>
            <div class="form__grid">
              <div class="field"><label for="r-first">First name <i aria-hidden="true">*</i></label><input id="r-first" name="First name" type="text" required autocomplete="given-name" data-label="your first name"></div>
              <div class="field"><label for="r-last">Surname <i aria-hidden="true">*</i></label><input id="r-last" name="Surname" type="text" required autocomplete="family-name" data-label="your surname"></div>
              <div class="field"><label for="r-email">Email address <i aria-hidden="true">*</i></label><input id="r-email" name="Email" type="email" required autocomplete="email" inputmode="email" data-label="your email address"></div>
              <div class="field"><label for="r-phone">Phone number <i aria-hidden="true">*</i></label><input id="r-phone" name="Phone" type="tel" required autocomplete="tel" inputmode="tel" data-label="your phone number"></div>
              <div class="field full"><label for="r-why">Why do you want to become a Kupe Active reseller? <i aria-hidden="true">*</i></label><textarea id="r-why" name="Why" required minlength="10" data-label="a short note about why you’d like to stock Kupe"></textarea><p class="hint">A sentence or two is plenty — who your customers are and what you’d like to stock.</p></div>
            </div>
          </fieldset>
          <button class="btn btn--fire btn--steady" type="submit" style="justify-self:start">Send application <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></button>
          <div class="form__ok" data-ok hidden></div>
        </form>
      </div>
    </section>
  </main>
<?php get_footer();
