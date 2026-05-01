<?php
/**
 * Template Name: Front Page
 *
 * Renders the homepage. Works in 3 modes:
 * 1. Elementor-edited → renders Elementor content
 * 2. Page has shortcode content (post-import) → renders via the_content()
 * 3. Fresh install (no import) → renders hardcoded template parts as fallback
 *
 * @package DigitalBridge
 */

get_header();
?>
<main id="primary" class="site-main" tabindex="-1">
	<?php
	if ( 'page' === get_option( 'show_on_front' ) && digitalbridge_is_elementor_page() ) {
		/* Mode 1: Elementor has taken over this page */
		the_content();
	} elseif ( 'page' === get_option( 'show_on_front' ) && trim( get_post_field( 'post_content', get_queried_object_id() ) ) !== '' ) {
		/* Mode 2: Page has content (shortcodes from import or manual editing) */
		while ( have_posts() ) : the_post();
			the_content();
		endwhile;
	} else {
		/* Mode 3: Pre-import or blank page — render hardcoded template parts as fallback */
		get_template_part( 'template-parts/sections/hero' );
		get_template_part( 'template-parts/sections/ecosystem' );
		get_template_part( 'template-parts/sections/services' );
		get_template_part( 'template-parts/sections/about' );
		get_template_part( 'template-parts/sections/stats' );
		get_template_part( 'template-parts/sections/testimonials' );
		get_template_part( 'template-parts/sections/process' );
		get_template_part( 'template-parts/sections/case-studies' );
	}
	?>
</main>
<?php
get_footer();
