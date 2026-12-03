<?php
/**
 * Shop, range (product category) and product search pages. Layout from design-prototype/shop.html.
 * Uses WooCommerce's own query, so sorting, pagination and search all keep working.
 */
defined( 'ABSPATH' ) || exit;
get_header();

$kupe_term   = is_product_category() ? get_queried_object() : null;
$kupe_range  = null;
foreach ( kupe_ranges() as $kupe_r ) {
	if ( $kupe_term && (int) $kupe_term->term_id === $kupe_r['term'] ) {
		$kupe_range = $kupe_r;
	}
}
$kupe_search = is_search() ? get_search_query() : '';
if ( $kupe_search ) {
	$kupe_title = 'Results for “' . $kupe_search . '”';
	$kupe_blurb = '';
} elseif ( $kupe_range ) {
	$kupe_title = $kupe_range['nav'];
	$kupe_blurb = $kupe_term->description ? wp_strip_all_tags( $kupe_term->description ) : $kupe_range['blurb'];
} elseif ( $kupe_term ) {
	$kupe_title = $kupe_term->name;
	$kupe_blurb = wp_strip_all_tags( $kupe_term->description );
} else {
	$kupe_title = 'All gear';
	$kupe_blurb = 'Grip socks, skins, headwear and towels — every piece built to keep you locked in.';
}

// Cards: the catalogue entries for the products in this query, in the query's order.
$kupe_cards = array();
if ( have_posts() ) {
	while ( have_posts() ) {
		the_post();
		$kupe_p = kupe_product_by_slug( get_post_field( 'post_name', get_the_ID() ) );
		if ( $kupe_p ) {
			$kupe_cards[] = $kupe_p;
		}
	}
	rewind_posts();
}
$kupe_count = (int) $GLOBALS['wp_query']->found_posts;
?>
<main id="main">
	<div class="wrap page-head">
		<nav aria-label="Breadcrumb"><ol class="crumbs"><li><a href="<?php echo esc_url( kupe_link( 'home' ) ); ?>">Home</a></li><li><a href="<?php echo esc_url( kupe_link( 'shop' ) ); ?>">Shop</a></li><li aria-current="page"><?php echo esc_html( $kupe_range ? $kupe_range['nav'] : ( $kupe_term ? $kupe_term->name : ( $kupe_search ? 'Search' : 'All gear' ) ) ); ?></li></ol></nav>
		<h1 class="display h1"><?php echo esc_html( $kupe_title ); ?></h1>
		<?php if ( $kupe_blurb ) : ?><p class="lede"><?php echo esc_html( $kupe_blurb ); ?></p><?php endif; ?>
	</div>

	<section class="wrap" aria-label="Products" style="padding-bottom:var(--section)">
		<p class="shop-count" aria-live="polite" style="padding-block:0 24px"><?php echo esc_html( $kupe_count . ' product' . ( 1 === $kupe_count ? '' : 's' ) ); ?></p>
		<?php if ( $kupe_cards ) : ?>
			<div class="grid-products" data-shop-grid data-server>
				<?php foreach ( $kupe_cards as $kupe_i => $kupe_p ) { echo kupe_card_html( $kupe_p, 'black', $kupe_i ); } ?>
			</div>
			<?php
			the_posts_pagination( array( 'mid_size' => 1, 'prev_text' => 'Previous', 'next_text' => 'Next' ) );
			?>
		<?php else : ?>
			<div class="empty"><p class="h3">Nothing here yet.</p><p>Try another range, or search for “socks”, “skins” or a colour like “lime”.</p><a class="btn btn--ink" href="<?php echo esc_url( kupe_link( 'shop' ) ); ?>">Shop all gear <?php echo kupe_icon( 'arrow' ); ?></a></div>
		<?php endif; ?>
	</section>
</main>
<?php
get_footer();
