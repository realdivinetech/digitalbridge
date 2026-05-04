<?php
/**
 * Template Name: About Page
 *
 * @package DigitalBridge
 */

get_header();
?>
<main id="primary" class="site-main" tabindex="-1">
	<?php
	/* Elementor support */
	if ( digitalbridge_is_elementor_page() ) {
		the_content();
	} else {
		get_template_part( 'template-parts/global/page-header', null, array(
			'caption'  => __( 'Our Identity', 'digitalbridge' ),
			'title'    => 'Pioneering the <br />Future of <span class="db-accent">Literacy.</span>',
			'subtitle' => __( 'DigitalBridge Publishing Studio is the architectural engine for the next generation of global education, operating at the intersection of media and infrastructure.', 'digitalbridge' ),
		) );
		get_template_part( 'template-parts/sections/about' );
	}
	?>

	<?php get_template_part( 'template-parts/sections/philosophy' ); ?>

	<?php
	get_template_part( 'template-parts/sections/why-choose-us' );
	?>

	<?php get_template_part( 'template-parts/sections/roadmap' ); ?>

	<?php
	get_template_part( 'template-parts/sections/stats' );
	?>

	<?php get_template_part( 'template-parts/sections/leadership' ); ?>

	<?php get_template_part( 'template-parts/sections/cta' ); ?>
</main>
<?php
get_footer();
