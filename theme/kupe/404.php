<?php
defined( 'ABSPATH' ) || exit;
status_header( 404 );
get_header();
?>
<main id="main">
	<div class="wrap page-head">
		<p class="eyebrow">404</p>
		<h1 class="display h1">We couldn’t find that page.</h1>
		<p class="lede">It may have moved. Have a look through the full range instead.</p>
		<p><a class="btn btn--fire" href="<?php echo esc_url( kupe_link( 'shop' ) ); ?>">Shop all gear <?php echo kupe_icon( 'arrow' ); ?></a></p>
	</div>
</main>
<?php
get_footer();
