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
	/* Elementor support: output the_content for Elementor to render */
	if ( digitalbridge_is_elementor_page() ) {
		the_content();
	} else {
		get_template_part( 'template-parts/sections/hero' );
		get_template_part( 'template-parts/sections/ecosystem' );
		get_template_part( 'template-parts/sections/about' );
		get_template_part( 'template-parts/sections/featured-books' );
		get_template_part( 'template-parts/sections/services' );
		get_template_part( 'template-parts/sections/case-studies' );
		get_template_part( 'template-parts/sections/why-choose-us' );
		get_template_part( 'template-parts/sections/stats' );
		get_template_part( 'template-parts/sections/process' );
		get_template_part( 'template-parts/sections/testimonials' );
		get_template_part( 'template-parts/sections/blog-preview' );
		get_template_part( 'template-parts/sections/resources-cta' );
		get_template_part( 'template-parts/sections/partnership' );
		get_template_part( 'template-parts/sections/contact' );
	}
	?>
</main>
<?php
get_footer();
