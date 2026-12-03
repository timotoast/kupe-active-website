<?php
/**
 * GENERATED from design-prototype/about.html by tools/build-theme.py. Edit the prototype and rebuild.
 */
defined( 'ABSPATH' ) || exit;
get_header();
?>
<main id="main">
    <div class="wrap page-head">
      <h1 class="display h1">Our story.</h1>
      <!-- THE STORY: edit the paragraphs below. Each paragraph sits inside its own <p> … </p> tags. -->
      <div class="story-text">
        <p>Founded in August 2023, Kupe Active began when Rowen van Vuuren, a professional football goalkeeper at the time, introduced Jason Kupritz to an opportunity in the sports products market. Jason was also looking to pursue an opportunity in sport, and with his established business experience, sporting background and the Kupe® trademark, the two joined forces to build a brand around a shared passion for sport and entrepreneurship.</p>
        <p>Combining business expertise, sporting knowledge and a drive to identify exciting new products, Kupe Active was created to bring premium, functional and accessible products to athletes and active individuals across all levels of sport.</p>
        <p>At the heart of everything we do is our philosophy: Believe in your fire. To us, it means believing in yourself, recognising your potential and striving to become better every day. Whether you’re a professional athlete or simply enjoy being active, we want our products to remind you to believe in yourself just 1% more.</p>
      </div>
      <p class="story-sign display">Kupe Active.<br><span>Believe in your fire.®</span></p>
    </div>

    <!-- Photo of Jason and Rowen together. To change it, replace assets/img/story-jason-rowen.webp (landscape, 16:9). -->
    <div class="wrap">
      <div class="story-photo"><img src="<?php echo esc_url( kupe_asset( 'img/story-jason-rowen.webp' ) ); ?>" alt="Jason Kupritz and Rowen van Vuuren in Kupe Active shirts" width="1600" height="900" decoding="async"></div>
    </div>

    <section class="wrap" aria-labelledby="story-cta-h">
      <div class="story-cta">
        <h2 class="display h2" id="story-cta-h">Find your fire.</h2>
        <div class="story-cta__btns">
          <a class="btn btn--fire" href="<?php echo esc_url( kupe_link( 'shop' ) ); ?>">Shop all gear <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
          <a class="btn btn--ghost" href="<?php echo esc_url( kupe_link( 'stockists' ) ); ?>">Find a store</a>
        </div>
      </div>
    </section>
  </main>
<?php get_footer();
