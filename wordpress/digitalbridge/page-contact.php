<?php
/**
 * Template Name: Contact Page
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
			'caption'  => __( 'Get in Touch', 'digitalbridge' ),
			'title'    => 'Get in <span class="db-accent">Touch.</span>',
			'subtitle' => __( 'Whether you have a specific proposal or just want to explore a potential collaboration, our global team is ready to connect and architect solutions together.', 'digitalbridge' ),
		) );
		get_template_part( 'template-parts/sections/contact' );
	}
	?>

	<?php get_template_part( 'template-parts/sections/faq' ); ?>

	<?php get_template_part( 'template-parts/sections/offices' ); ?>
</main>
<?php
get_footer();
