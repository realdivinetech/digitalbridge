<?php
/**
 * Template Name: Front Page
 *
 * @package DigitalBridge
 */

get_header();
?>
<main id="primary" class="site-main" tabindex="-1">
	<?php
	/* 
	 * 1. If edited with Elementor, render Elementor content.
	 * 2. If it's a standard WordPress page (not a "Home" import), render normal content.
	 */
	if ( digitalbridge_is_elementor_page() || ! is_front_page() || get_theme_mod( 'db_demo_imported', false ) ) {
		the_content();
	} else {
		/* Show standard WordPress loop for fresh installations */
		if ( have_posts() ) :
			while ( have_posts() ) : the_post();
				the_content();
			endwhile;
		else :
			get_template_part( 'template-parts/content/content-none' );
		endif;
	}
	?>
</main>
<?php
get_footer();
