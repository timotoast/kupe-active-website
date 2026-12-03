<?php
/** Fallback for anything without its own template (e.g. a blog post): shown like a plain page. */
defined( 'ABSPATH' ) || exit;
get_header();
?>
<main id="main">
	<div class="wrap page-head"><h1 class="display h1"><?php echo is_singular() ? esc_html( get_the_title() ) : esc_html( wp_strip_all_tags( get_the_archive_title() ) ); ?></h1></div>
	<div class="wrap" style="padding-bottom:var(--section)"><div class="policy">
		<?php
		if ( have_posts() ) {
			while ( have_posts() ) {
				the_post();
				if ( is_singular() ) {
					the_content();
				} else {
					echo '<h2><a href="' . esc_url( get_permalink() ) . '">' . esc_html( get_the_title() ) . '</a></h2>';
					the_excerpt();
				}
			}
			the_posts_pagination();
		}
		?>
	</div></div>
</main>
<?php
get_footer();
