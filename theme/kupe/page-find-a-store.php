<?php
/**
 * GENERATED from design-prototype/stockists.html by tools/build-theme.py. Edit the prototype and rebuild.
 */
defined( 'ABSPATH' ) || exit;
get_header();
?>
<main id="main">
    <div class="wrap page-head">
      <p class="eyebrow">Find a store</p>
      <h1 class="display h1 lines"><span class="line"><span>Find Kupe</span></span><span class="line" style="--i:1"><span class="fire">near you.</span></span></h1>
      <p class="lede reveal">Search by club, store or suburb, then tap for directions.</p>
    </div>

    <section class="wrap" aria-label="Store finder" style="padding-bottom:var(--section)">
      <div class="stock-tools">
        <div class="stock-search">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.8-3.8"/></svg>
          <label class="sr" for="stock-q">Search stores by name or area</label>
          <input id="stock-q" type="search" placeholder="Club, store or suburb…" autocomplete="off" enterkeyhint="search" data-stock-q>
        </div>
        <div class="chips on-dark" role="group" aria-label="Popular searches">
          <button class="chip" type="button" data-stock-quick="Africa Padel"><span>Africa Padel</span></button>
          <button class="chip" type="button" data-stock-quick="Virgin Active"><span>Virgin Active</span></button>
          <button class="chip" type="button" data-stock-quick="Cricket Company"><span>The Cricket Company</span></button>
          <button class="chip" type="button" data-stock-quick="Sandton"><span>Sandton</span></button>
          <button class="chip" type="button" data-stock-quick="Centurion"><span>Centurion</span></button>
          <button class="chip" type="button" data-stock-quick="Stellenbosch"><span>Stellenbosch</span></button>
        </div>
        <p class="shop-count" data-stock-count aria-live="polite"></p>
      </div>
      <ul class="stock-list" data-stockists></ul>
    </section>

    <section class="split" aria-label="Become a stockist">
      <div class="split__cell split__cell--fire" style="min-height:clamp(300px,34vw,460px)">
        <p class="eyebrow">Wholesale</p>
        <div style="display:grid;gap:20px;justify-items:start">
          <h2 class="display h2">Want to be on this list?</h2>
          <p>Apply in two minutes. Our team replies within 24–48 hours on weekdays.</p>
          <a class="btn btn--ink" href="<?php echo esc_url( kupe_link( 'reseller' ) ); ?>">Become a reseller <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
        </div>
      </div>
      <div class="split__cell" style="min-height:clamp(300px,34vw,460px)">
        <img src="<?php echo esc_url( kupe_asset( 'img/2024/12/Our-Stockists-Kupe-Active.webp' ) ); ?>" alt="" loading="lazy">
        <p class="eyebrow" style="color:var(--text)">No store nearby?</p>
        <div style="display:grid;gap:20px;justify-items:start">
          <h2 class="display h2">We deliver.</h2>
          <p>Free shipping on South African orders over <?php echo esc_html( kupe_money( kupe_free_ship_threshold() ) ); ?>.</p>
          <a class="btn btn--fire" href="<?php echo esc_url( kupe_link( 'shop' ) ); ?>">Shop online <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
        </div>
      </div>
    </section>
  </main>
<?php get_footer();
