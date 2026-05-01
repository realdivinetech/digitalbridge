<?php
/**
 * Ecosystem Section Template Part (HomePage)
 *
 * @package DigitalBridge
 */

$label = (isset($args['label']) && $args['label'] !== '') ? $args['label'] : get_theme_mod( 'digitalbridge_ecosystem_label', __( 'Part of Afrinoverse', 'digitalbridge' ) );
$heading = (isset($args['heading']) && $args['heading'] !== '') ? $args['heading'] : get_theme_mod( 'digitalbridge_ecosystem_heading', __( 'The Ecosystem of <span style="color:var(--color-primary);">Impact.</span>', 'digitalbridge' ) );
$desc = (isset($args['desc']) && $args['desc'] !== '') ? $args['desc'] : get_theme_mod( 'digitalbridge_ecosystem_desc', __( 'DigitalBridge operates as a cornerstone of the Afrinoverse Ecosystem. We leverage a parent network of digital logistics, infrastructure, and financial technology to ensure that educational resources are not just created, but delivered to those who need them most.', 'digitalbridge' ) );

$features_raw = (isset($args['features_raw']) && $args['features_raw'] !== '') ? $args['features_raw'] : get_theme_mod( 'digitalbridge_ecosystem_features', "Unified Logistics\nDigital Reach\nFintech Integration\nCultural Integrity" );
$features = array_filter( array_map( 'trim', explode( "\n", $features_raw ) ) );
?>
<section class="db-ecosystem">
	<div class="db-ecosystem__orb"></div>
	<div class="db-container">
		<div class="db-ecosystem__grid">
			<div class="animate-on-scroll animate-fade-in-left">
				<span class="db-ecosystem__label"><?php echo esc_html( $label ); ?></span>
				<h2 class="db-ecosystem__title"><?php echo wp_kses_post( $heading ); ?></h2>
				<p class="db-ecosystem__desc"><?php echo esc_html( $desc ); ?></p>
				<div class="db-ecosystem__features">
					<?php foreach ( $features as $feature ) : ?>
						<div class="db-ecosystem__feature">
							<div class="db-ecosystem__feature-dot"></div>
							<span><?php echo esc_html( $feature ); ?></span>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
			<div class="db-ecosystem__visual animate-on-scroll animate-fade-in-scale animate-delay-300">
				<div class="db-ecosystem__visual-inner">
					<div class="db-ecosystem__visual-brand">AFRINOVERSE</div>
					<div class="db-ecosystem__visual-card">
						<div class="db-ecosystem__visual-logo">DB</div>
						<div class="db-ecosystem__visual-label">DigitalBridge Engine</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
