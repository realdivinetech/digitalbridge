<?php
/**
 * Main CTA Section Template Part
 *
 * @package DigitalBridge
 */

$title = isset($args['title']) ? $args['title'] : __( 'Ready to shape the future?', 'digitalbridge' );
$desc = isset($args['description']) ? $args['description'] : __( 'We are always looking for visionary partners, authors, and institutions to join our ecosystem.', 'digitalbridge' );
$btn_1_text = isset($args['btn_1_text']) ? $args['btn_1_text'] : __( 'Work With Us', 'digitalbridge' );
$btn_1_link = isset($args['btn_1_link']) ? $args['btn_1_link'] : home_url( '/contact' );
$btn_2_text = isset($args['btn_2_text']) ? $args['btn_2_text'] : __( 'Explore Solutions', 'digitalbridge' );
$btn_2_link = isset($args['btn_2_link']) ? $args['btn_2_link'] : home_url( '/services' );
?>
<section class="db-cta-section">
	<div class="db-container">
		<div class="db-cta-section__inner animate-on-scroll animate-fade-in-scale">
			<h2 class="db-cta-section__title"><?php echo wp_kses_post( $title ); ?></h2>
			<p class="db-cta-section__desc"><?php echo wp_kses_post( $desc ); ?></p>
			<div class="db-cta-section__buttons">
				<a href="<?php echo esc_url( $btn_1_link ); ?>" class="pill-button db-cta-section__btn-primary"><?php echo esc_html( $btn_1_text ); ?></a>
				<a href="<?php echo esc_url( $btn_2_link ); ?>" class="pill-button db-cta-section__btn-secondary"><?php echo esc_html( $btn_2_text ); ?></a>
			</div>
		</div>
	</div>
</section>
