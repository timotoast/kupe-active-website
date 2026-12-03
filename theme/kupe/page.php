<?php
/**
 * Policies and any other plain page (layout from design-prototype/shipping-policy.html),
 * plus WooCommerce's checkout, cart and account pages, which keep their own forms inside the design.
 */
defined( 'ABSPATH' ) || exit;
get_header();
the_post();
$kupe_store = kupe_is_store_flow();
$kupe_title = get_the_title();

if ( is_account_page() && ! is_user_logged_in() && ! is_wc_endpoint_url( 'lost-password' ) ) :
	// Signed out: the design's "Welcome back." page (design-prototype/account.html).
	?>
<main id="main">
	<div class="wrap page-head">
		<p class="eyebrow">My account</p>
		<h1 class="display h1">Welcome back.</h1>
		<p class="lede">Sign in to track your orders, save your address and check out faster.</p>
	</div>
	<section class="section section--bone section--tight" aria-label="Sign in or create an account">
		<div class="wrap store store--account"><?php the_content(); ?></div>
	</section>
</main>
	<?php
	get_footer();
	return;
endif;
?>
<main id="main">
	<div class="wrap page-head">
		<p class="eyebrow"><?php echo $kupe_store ? 'Kupe Active' : 'Help'; ?></p>
		<h1 class="display h1"><?php echo esc_html( rtrim( $kupe_title, '.' ) ); ?>.</h1>
	</div>
	<div class="wrap" style="padding-bottom:var(--section)">
		<div class="<?php echo $kupe_store ? 'store' : 'policy'; ?>">
			<?php the_content(); ?>
		</div>
	</div>
</main>
<?php
get_footer();
