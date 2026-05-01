<?php
/**
 * Resources CTA Section Template Part (HomePage)
 *
 * @package DigitalBridge
 */

$label = get_theme_mod( 'digitalbridge_resources_cta_label', __( 'Knowledge Share', 'digitalbridge' ) );
$heading = get_theme_mod( 'digitalbridge_resources_cta_heading', __( 'Access our institutional <br />resource library.', 'digitalbridge' ) );
$btn_text = get_theme_mod( 'digitalbridge_resources_cta_btn', __( 'Browse All Resources', 'digitalbridge' ) );
$btn_link = get_theme_mod( 'digitalbridge_resources_cta_link', home_url( '/resources' ) );
?>
<section class="db-resources-cta">
	<div class="db-resources-cta__orb"></div>
	<div class="db-container">
		<div class="db-resources-cta__inner animate-on-scroll animate-fade-in-scale">
			<span class="db-resources-cta__label"><?php echo esc_html( $label ); ?></span>
			<h2 class="db-resources-cta__title"><?php echo wp_kses_post( $heading ); ?></h2>
			<a href="<?php echo esc_url( $btn_link ); ?>" class="pill-button db-resources-cta__btn">
				<?php echo esc_html( $btn_text ); ?>
				<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 17L17 7M17 7H7M17 7v10"/></svg>
			</a>
		</div>
	</div>
</section>
