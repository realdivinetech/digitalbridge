<?php
/**
 * Partnership Section — Transform Learning in Your School
 *
 * @package DigitalBridge
 */

$heading = ( isset( $args['heading'] ) && $args['heading'] !== '' ) ? $args['heading'] : get_theme_mod( 'digitalbridge_partnership_heading', __( 'Transform Learning <span class="db-accent">in Your School.</span>', 'digitalbridge' ) );
$desc = ( isset( $args['desc'] ) && $args['desc'] !== '' ) ? $args['desc'] : get_theme_mod( 'digitalbridge_partnership_desc', __( 'Partner with DigitalBridge to implement digital and trade subjects effectively, access curriculum-aligned learning resources, equip teachers with modern teaching tools, and prepare students for real-world opportunities.', 'digitalbridge' ) );

$partnership_items = array(
	__( 'Implement digital and trade subjects effectively', 'digitalbridge' ),
	__( 'Access curriculum-aligned learning resources', 'digitalbridge' ),
	__( 'Equip teachers with modern teaching tools', 'digitalbridge' ),
	__( 'Prepare students for real-world opportunities', 'digitalbridge' ),
);
?>
<section id="partnership" class="db-partnership">
	<div class="db-container">
		<div class="db-partnership__header animate-on-scroll animate-fade-in-up">
			<h2 class="heading-lg"><?php echo wp_kses_post( $heading ); ?></h2>
		</div>

		<div class="db-partnership__items">
			<?php foreach ( $partnership_items as $i => $item ) : ?>
				<div class="db-partnership__item animate-on-scroll animate-fade-in-up animate-delay-<?php echo esc_attr( ( $i + 1 ) * 100 ); ?>">
					<div class="db-partnership__item-icon">
						<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
					</div>
					<p class="db-partnership__item-text"><?php echo esc_html( $item ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>

		<div class="db-partnership__ctas animate-on-scroll animate-fade-in-up animate-delay-400">
			<a href="#contact" class="db-btn db-btn--primary">
				<?php esc_html_e( 'Request Partnership', 'digitalbridge' ); ?>
				<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
			</a>
			<a href="#contact" class="db-btn db-btn--secondary">
				<?php esc_html_e( 'Download Catalogue', 'digitalbridge' ); ?>
			</a>
			<a href="#contact" class="db-btn db-btn--outline">
				<?php esc_html_e( 'Schedule Demo', 'digitalbridge' ); ?>
			</a>
		</div>
	</div>
</section>
