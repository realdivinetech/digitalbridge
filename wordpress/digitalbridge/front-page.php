<?php
/**
 * Template Name: Front Page
 *
 * One-page homepage experience. Renders all sections with anchor IDs
 * for smooth scroll navigation. Works in 3 modes:
 * 1. Elementor-edited → renders Elementor content
 * 2. Page has shortcode content (post-import) → renders via the_content()
 * 3. Fresh install (no import) → renders hardcoded template parts as fallback
 *
 * @package DigitalBridge
 */

get_header();

// Allow Elementor Theme Builder to take over the front page if a template is assigned
if ( function_exists( 'elementor_theme_do_location' ) && elementor_theme_do_location( 'single' ) ) {
	get_footer();
	exit;
}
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
		/* Mode 3: One-page layout — all sections with anchor IDs */

		// Hero
		get_template_part( 'template-parts/sections/hero' );

		// The Shift in Education (Why We Exist)
		get_template_part( 'template-parts/sections/education-shift' );

		// What We Do (Solutions)
		get_template_part( 'template-parts/sections/services' );

		// Detailed Solutions (Imported from Services page)
		get_template_part( 'template-parts/sections/detailed-services' );

		// Core Pillars (Digital Skills, Trade, Entrepreneurship)
		get_template_part( 'template-parts/sections/core-pillars' );

		// How Learning Works (Learn, Practice, Build, Apply)
		get_template_part( 'template-parts/sections/how-learning-works' );

        // Learning Library (temporarily removed): keep the hero and primary sections only
        // get_template_part( 'template-parts/sections/featured-books' );

		// Resources List (Imported from Resources page)
		get_template_part( 'template-parts/sections/resources-list' );

		// Who We Serve
		get_template_part( 'template-parts/sections/who-we-serve' );

		// Why DigitalBridge
		get_template_part( 'template-parts/sections/why-choose-us' );

		// Impact Vision
		get_template_part( 'template-parts/sections/stats' );

		// Partnership CTA
		get_template_part( 'template-parts/sections/partnership' );

		// About DigitalBridge
		get_template_part( 'template-parts/sections/about' );

		// Testimonials (optional — temporarily removed)
		// get_template_part( 'template-parts/sections/testimonials' );

		// Contact
		get_template_part( 'template-parts/sections/contact' );
	}
	?>
</main>
<?php
get_footer();
