<?php
/**
 * Home page. Layout from design-prototype/index.html.
 * Bestsellers = products marked as Featured (the star in Products), in menu order.
 * Combos strip = the first three combos that have a number of pairs set.
 */
defined( 'ABSPATH' ) || exit;
get_header();

$kupe_offer = kupe_offer();
$kupe_all   = kupe_catalogue()['products'];

$kupe_featured_ids = wc_get_featured_product_ids();
$kupe_best         = array_values( array_filter( $kupe_all, function ( $p ) use ( $kupe_featured_ids ) { return in_array( $p['wc'], $kupe_featured_ids, true ); } ) );
if ( ! $kupe_best ) {
	foreach ( array( 'calf-grip-socks', 'long-sleeve-skins', 'short-skins', 'secret-grip-socks', 'anti-sweat-cap', 'quick-dry-sweat-towel', 'knee-grip-socks', 'three-quarter-skins' ) as $kupe_slug ) {
		$kupe_p = kupe_product_by_slug( $kupe_slug );
		if ( $kupe_p ) {
			$kupe_best[] = $kupe_p;
		}
	}
}
$kupe_best   = array_slice( $kupe_best, 0, 8 );
$kupe_on_sale = array_filter( $kupe_best, function ( $p ) { return '' !== kupe_saving( $p ) && empty( $p['worth'] ); } );
$kupe_combos = array_slice( array_values( array_filter( $kupe_all, function ( $p ) { return 'combos' === $p['cat'] && ! empty( $p['pairs'] ); } ) ), 0, 3 );
$kupe_arrow  = kupe_icon( 'arrow' );
$kupe_arrow_ur = kupe_icon( 'arrowUR' );
?>
<main id="main">

	<section class="hero hero--photo" aria-labelledby="hero-h">
		<picture>
			<source media="(min-width: 1024px)" type="image/webp" srcset="<?php echo esc_url( kupe_asset( 'img/hero-padel-wide-1600.webp' ) ); ?> 1600w, <?php echo esc_url( kupe_asset( 'img/hero-padel-wide-2581.webp' ) ); ?> 2581w" sizes="100vw" width="2581" height="1333">
			<source type="image/webp" srcset="<?php echo esc_url( kupe_asset( 'img/hero-padel-640.webp' ) ); ?> 640w, <?php echo esc_url( kupe_asset( 'img/hero-padel-960.webp' ) ); ?> 960w, <?php echo esc_url( kupe_asset( 'img/hero-padel-1280.webp' ) ); ?> 1280w, <?php echo esc_url( kupe_asset( 'img/hero-padel-2000.webp' ) ); ?> 2000w" sizes="100vw" width="2000" height="1333">
			<source media="(min-width: 1024px)" srcset="<?php echo esc_url( kupe_asset( 'img/hero-padel-wide.jpg' ) ); ?>" width="2581" height="1333">
			<img class="hero__bg" src="<?php echo esc_url( kupe_asset( 'img/hero-padel.jpg' ) ); ?>" alt="Padel player in a pink Kupe Active visor and Kupe grip socks stretching on a blue court" width="2000" height="1333" fetchpriority="high">
		</picture>
		<div class="hero__head">
			<h1 class="hero__title display lines" id="hero-h">
				<span class="line"><span>Believe</span></span>
				<span class="line" style="--i:1"><span>in your</span></span>
				<span class="line" style="--i:2"><span class="fire">fire.</span></span>
			</h1>
		</div>
		<div class="hero__foot">
			<div class="hero__cta reveal" style="--i:1">
				<?php if ( $kupe_offer['label'] ) : ?>
					<a class="btn btn--sale" href="<?php echo esc_url( $kupe_offer['url'] ? $kupe_offer['url'] : kupe_range_url( 'combos' ) ); ?>">Shop <?php echo esc_html( $kupe_offer['label'] ); ?> <?php echo $kupe_arrow; ?></a>
				<?php else : ?>
					<a class="btn btn--sale" href="<?php echo esc_url( kupe_link( 'shop' ) ); ?>">Shop all gear <?php echo $kupe_arrow; ?></a>
				<?php endif; ?>
				<a class="btn btn--ghost" href="<?php echo esc_url( kupe_range_url( 'socks' ) ); ?>">Shop grip socks</a>
			</div>
		</div>
	</section>

	<section class="section section--tight" aria-labelledby="gear-h">
		<div class="wrap">
			<header class="section__head section__head--split">
				<h2 class="display h2" id="gear-h">Shop by gear</h2>
				<a class="link" href="<?php echo esc_url( kupe_link( 'shop' ) ); ?>">Shop all gear <?php echo $kupe_arrow_ur; ?></a>
			</header>
			<ul class="tiles" data-tiles><?php kupe_range_tiles(); ?></ul>
		</div>
	</section>

	<section class="section section--tight" aria-labelledby="sale-h" style="border-top:1px solid var(--line)">
		<div class="wrap">
			<header class="section__head section__head--split">
				<div class="section__head" style="margin:0">
					<p class="eyebrow"><?php echo esc_html( $kupe_on_sale && $kupe_offer['label'] ? $kupe_offer['label'] : 'Bestsellers' ); ?></p>
					<h2 class="display h2" id="sale-h"><?php echo $kupe_on_sale ? 'On sale now' : 'Most-loved gear'; ?></h2>
				</div>
				<a class="link" href="<?php echo esc_url( kupe_link( 'shop' ) ); ?>">Shop all gear <?php echo $kupe_arrow_ur; ?></a>
			</header>
			<div class="grid-products" data-bestsellers data-server>
				<?php foreach ( $kupe_best as $kupe_i => $kupe_p ) { echo kupe_card_html( $kupe_p, 'black', $kupe_i ); } ?>
			</div>
		</div>
	</section>

	<?php if ( $kupe_combos ) : ?>
	<section class="section section--tight" aria-labelledby="combo-h">
		<div class="wrap">
			<header class="section__head section__head--split">
				<div class="section__head" style="margin:0">
					<p class="eyebrow">Sales &amp; Combos</p>
					<h2 class="display h2" id="combo-h">Bundle up. Save more.</h2>
				</div>
				<a class="link" href="<?php echo esc_url( kupe_range_url( 'combos' ) ); ?>">All combos <?php echo $kupe_arrow_ur; ?></a>
			</header>
			<div class="combos" data-combos data-server>
				<?php foreach ( $kupe_combos as $kupe_i => $kupe_p ) :
					$kupe_v = kupe_pick_variant( $kupe_p, 'black' );
					$kupe_n = count( array_filter( $kupe_p['variants'], function ( $x ) { return empty( $x['out'] ); } ) );
					$kupe_s = kupe_saving( $kupe_p );
					?>
					<article class="combo reveal" data-id="<?php echo esc_attr( $kupe_p['id'] ); ?>" data-colour="<?php echo esc_attr( $kupe_v['c'] ); ?>" style="--i:<?php echo (int) $kupe_i; ?>">
						<div class="combo__media"><img src="<?php echo esc_url( $kupe_p['variants'][0]['img'] ); ?>" alt="" width="800" height="800" loading="lazy" decoding="async"></div>
						<div class="combo__badges"><?php echo $kupe_s ? '<span class="pill pill--sale">' . esc_html( $kupe_s ) . '</span>' : ''; ?><?php echo ! empty( $kupe_p['badge'] ) ? '<span class="pill">' . esc_html( $kupe_p['badge'] ) . '</span>' : ''; ?></div>
						<div class="combo__body">
							<div><p class="combo__pairs display"><?php echo (int) $kupe_p['pairs']; ?><small>pairs</small></p></div>
							<div class="combo__foot">
								<div><h3 class="h3"><a href="<?php echo esc_url( $kupe_p['url'] ); ?>"><?php echo esc_html( $kupe_p['name'] ); ?></a></h3><p class="card__kicker" style="color:var(--text-inv-dim)"><?php echo $kupe_n > 1 ? 'Any of the ' . (int) $kupe_n . ' colours' : esc_html( $kupe_p['kicker'] ); ?></p></div>
								<?php echo kupe_price_html( kupe_from_price( $kupe_p ), kupe_has_range( $kupe_p ) ); ?>
							</div>
						</div>
						<button class="card__add combo__add" type="button" data-quick aria-label="<?php echo esc_attr( ( ! empty( $kupe_p['sizes'] ) || ! empty( $kupe_p['selects'] ) ) ? 'Choose options for ' . $kupe_p['name'] : 'Add ' . $kupe_p['name'] . ' to bag' ); ?>"><?php echo kupe_icon( 'bagPlus' ); ?></button>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<section class="section section--fire section--slim" aria-labelledby="vip-h">
		<div class="wrap vip">
			<div class="section__head" style="margin:0">
				<p class="eyebrow">VIP list</p>
				<h2 class="display h2 lines" id="vip-h"><span class="line"><span>15% off your</span></span><span class="line" style="--i:1"><span>first order.</span></span></h2>
			</div>
			<form class="vip__form" data-form data-endpoint="<?php echo esc_url( kupe_form_endpoint( 'vip' ) ); ?>" data-subject="VIP list sign-up" data-success="You’re on the list — check your inbox for your 15% code.">
				<?php kupe_form_guard(); ?>
				<div class="field field--bare">
					<label for="vip-email">Email address</label>
					<div class="vip__row">
						<input id="vip-email" name="email" type="email" required autocomplete="email" inputmode="email" placeholder="you@example.com" data-label="your email address" aria-describedby="vip-hint vip-err">
						<button class="btn btn--ink" type="submit">Join</button>
					</div>
					<p class="err" id="vip-err"><?php echo kupe_icon( 'alert' ); ?><span></span></p>
					<p class="hint" id="vip-hint">Plus exclusive monthly deals. Unsubscribe any time.</p>
				</div>
				<div class="form__ok" data-ok hidden></div>
			</form>
		</div>
	</section>

</main>
<?php
get_footer();
