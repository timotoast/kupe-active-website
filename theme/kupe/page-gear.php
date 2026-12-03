<?php
/**
 * GENERATED from design-prototype/gear.html by tools/build-theme.py. Edit the prototype and rebuild.
 */
defined( 'ABSPATH' ) || exit;
get_header();
?>
<main id="main">
    <div class="wrap page-head">
      <nav aria-label="Breadcrumb"><ol class="crumbs"><li><a href="<?php echo esc_url( kupe_link( 'home' ) ); ?>">Home</a></li><li aria-current="page">Gear</li></ol></nav>
      <h1 class="display h1">Gear</h1>
      <p class="lede">Pick a range to see everything in it.</p>
    </div>

    <section class="wrap" aria-label="Gear ranges" style="padding-bottom:var(--section)">
      <ul class="tiles" data-tiles><?php kupe_range_tiles(); ?></ul>
      <p style="margin-top:clamp(28px,4vw,48px)"><a class="btn btn--ghost" href="<?php echo esc_url( kupe_link( 'shop' ) ); ?>">Shop all gear <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a></p>
    </section>
  </main>
<?php get_footer();
