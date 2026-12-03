<?php
/**
 * GENERATED from design-prototype/contact.html by tools/build-theme.py. Edit the prototype and rebuild.
 */
defined( 'ABSPATH' ) || exit;
get_header();
?>
<main id="main">
    <div class="wrap page-head">
      <p class="eyebrow">Contact</p>
      <h1 class="display h1 lines"><span class="line"><span>Talk</span></span><span class="line" style="--i:1"><span class="fire">to us.</span></span></h1>
      <p class="lede reveal">Sizing, an order, or anything else.<br>Reach out and our team will help.</p>
      <ul class="chips on-dark jump reveal" aria-label="Looking for something else?"><li><a class="chip" href="<?php echo esc_url( kupe_link( 'stockists' ) ); ?>">Find a store</a></li><li><a class="chip" href="<?php echo esc_url( kupe_link( 'reseller' ) ); ?>">Become a reseller</a></li></ul>
    </div>

    <section class="section section--tight contact-dark" id="details" aria-label="Contact details and message form">
      <div class="wrap two-col">
        <div>
          <div class="contact-list">
            <a href="tel:+27104986228"><span class="mono">Phone</span><b>010 498 6228</b></a>
            <a href="https://wa.me/27662071103" target="_blank" rel="noopener"><span class="mono">WhatsApp<span class="sr"> (opens WhatsApp)</span></span><b>066 207 1103</b></a>
            <a href="mailto:info@kupeactive.com"><span class="mono">Email</span><b>info@kupeactive.com</b></a>
            <a href="https://www.google.com/maps/search/?api=1&amp;query=Kupe+Active+3+Suttie+Ave+Halfway+House+Midrand" target="_blank" rel="noopener"><span class="mono">Visit<span class="sr"> (opens Google Maps)</span></span><b>3 Suttie Ave, Halfway House, Midrand, 1685</b></a>
          </div>
          <p class="mono" style="margin:28px 0 12px">Follow us on social</p>
          <ul class="socials">
            <li><a class="social" href="https://www.instagram.com/kupe_active/" target="_blank" rel="noopener" title="Instagram" aria-label="Instagram (opens in a new tab)"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="3.5" y="3.5" width="17" height="17" rx="5"/><circle cx="12" cy="12" r="4"/><path d="M17.3 6.7h.01"/></svg></a></li>
            <li><a class="social" href="https://www.facebook.com/KupeActive" target="_blank" rel="noopener" title="Facebook" aria-label="Facebook (opens in a new tab)"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg></a></li>
            <li><a class="social" href="https://www.tiktok.com/@kupe_active" target="_blank" rel="noopener" title="TikTok" aria-label="TikTok (opens in a new tab)"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M14 3v11.2a4.2 4.2 0 1 1-4.2-4.2"/><path d="M14 3c.3 2.9 2.3 4.9 5.2 5.2"/></svg></a></li>
            <li><a class="social" href="https://www.youtube.com/@Kupe_Active" target="_blank" rel="noopener" title="YouTube" aria-label="YouTube (opens in a new tab)"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.25 29 29 0 0 0-.46-5.33z"/><path d="M9.75 15.02l5.75-3.27-5.75-3.27v6.54z"/></svg></a></li>
          </ul>
        </div>

        <form class="form form--dark" data-form data-endpoint="<?php echo esc_url( kupe_form_endpoint( 'contact' ) ); ?>" data-subject="Website enquiry" data-success="Thanks — we’ve got your message and will reply as soon as we can.">
<?php kupe_form_guard(); ?>
          <h2 class="h3">Send a message</h2>
          <p class="hint">Fields marked <span aria-hidden="true">*</span><span class="sr">with an asterisk</span> are required.</p>
          <div class="form__summary" data-summary hidden role="alert"></div>
          <div class="form__grid">
            <div class="field"><label for="c-first">First name <i aria-hidden="true">*</i></label><input id="c-first" name="First name" type="text" required autocomplete="given-name" data-label="your first name"></div>
            <div class="field"><label for="c-last">Surname <i aria-hidden="true">*</i></label><input id="c-last" name="Surname" type="text" required autocomplete="family-name" data-label="your surname"></div>
            <div class="field"><label for="c-email">Email address <i aria-hidden="true">*</i></label><input id="c-email" name="Email" type="email" required autocomplete="email" inputmode="email" data-label="your email address"></div>
            <div class="field"><label for="c-phone">Phone number</label><input id="c-phone" name="Phone" type="tel" autocomplete="tel" inputmode="tel"><p class="hint">Optional — if you’d prefer a call back</p></div>
            <div class="field full"><label for="c-type">What’s it about? <i aria-hidden="true">*</i></label>
              <select id="c-type" name="Enquiry type" required data-label="what your message is about">
                <option value="">Choose one…</option>
                <option>General enquiry</option>
                <option>Pre-sales question</option>
                <option>Following up on my order</option>
                <option>Becoming a reseller</option>
              </select>
            </div>
            <div class="field full"><label for="c-msg">Your message <i aria-hidden="true">*</i></label><textarea id="c-msg" name="Message" required minlength="10" data-label="your message"></textarea><p class="hint">Following up on an order? Include your order number.</p></div>
          </div>
          <button class="btn btn--fire btn--steady" type="submit" style="justify-self:start">Send message <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></button>
          <div class="form__ok" data-ok hidden></div>
        </form>
      </div>
    </section>
  </main>
<?php get_footer();
