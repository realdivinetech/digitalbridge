<?php
/**
 * Impact Vision Section — Building a Generation That Can Create
 *
 * @package DigitalBridge
 */

$caption = ( isset( $args['caption'] ) && $args['caption'] !== '' ) ? $args['caption'] : get_theme_mod( 'digitalbridge_stats_caption', __( 'OUR IMPACT VISION', 'digitalbridge' ) );
$heading = ( isset( $args['heading'] ) && $args['heading'] !== '' ) ? $args['heading'] : get_theme_mod( 'digitalbridge_stats_heading', __( 'Building a Generation That Can <span class="db-accent">Create, Not Just Consume.</span>', 'digitalbridge' ) );
$footer_text = ( isset( $args['footer_text'] ) && $args['footer_text'] !== '' ) ? $args['footer_text'] : get_theme_mod( 'digitalbridge_stats_footer', __( 'We are committed to expanding access to digital and vocational education, equipping learners with employable skills, supporting schools in curriculum transformation, and driving innovation and entrepreneurship among young people.', 'digitalbridge' ) );

$vision_items = (isset($args['vision_items']) && is_array($args['vision_items'])) ? $args['vision_items'] : array(
	__( 'Expanding access to digital and vocational education', 'digitalbridge' ),
	__( 'Equipping learners with employable skills', 'digitalbridge' ),
	__( 'Supporting schools in curriculum transformation', 'digitalbridge' ),
	__( 'Driving innovation and entrepreneurship among young people', 'digitalbridge' ),
);
?>
<section id="impact" class="db-stats">
	<div class="db-container">
		<div class="db-stats__header animate-on-scroll animate-fade-in-up">
			<span class="caption-mono"><?php echo esc_html( $caption ); ?></span>
			<h2 class="heading-lg"><?php echo wp_kses_post( $heading ); ?></h2>
		</div>

		<div class="db-stats__commitments">
			<?php foreach ( $vision_items as $i => $item ) : ?>
				<div class="db-stats__commitment animate-on-scroll animate-fade-in-up animate-delay-<?php echo esc_attr( ( $i + 1 ) * 100 ); ?>">
					<div class="db-stats__commitment-icon">
						<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
					</div>
					<p class="db-stats__commitment-text"><?php echo esc_html( $item ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>

		<div class="db-stats__footer animate-on-scroll animate-fade-in-up animate-delay-500">
			<p class="db-stats__footer-text"><?php echo wp_kses_post( $footer_text ); ?></p>
		</div>
	</div>
</section>
