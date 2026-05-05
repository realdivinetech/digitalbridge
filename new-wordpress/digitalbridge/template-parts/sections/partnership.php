<?php
/**
 * Partnership Section — Transform Learning in Your School
 *
 * @package DigitalBridge
 */

$heading = ( isset( $args['heading'] ) && $args['heading'] !== '' ) ? $args['heading'] : get_theme_mod( 'digitalbridge_partnership_heading', __( 'Transform Learning <span class="db-accent">in Your School.</span>', 'digitalbridge' ) );
$intro = __( 'Partner with DigitalBridge to:', 'digitalbridge' );

$partnership_items = (isset($args['partnership_items']) && is_array($args['partnership_items'])) ? $args['partnership_items'] : array(
	array('text' => __( 'Implement digital and trade subjects effectively', 'digitalbridge' )),
	array('text' => __( 'Access curriculum-aligned learning resources', 'digitalbridge' )),
	array('text' => __( 'Equip teachers with modern teaching tools', 'digitalbridge' )),
	array('text' => __( 'Prepare students for real-world opportunities', 'digitalbridge' )),
);
?>
<section id="partnership" class="db-partnership">
	<div class="db-container">
		<div class="db-partnership__header animate-on-scroll animate-fade-in-up">
			<span class="caption-mono mb-4 block"><?php esc_html_e( '🔷 PARTNERSHIP OPPORTUNITY', 'digitalbridge' ); ?></span>
			<h2 class="heading-lg"><?php echo wp_kses_post( $heading ); ?></h2>
			<p class="db-partnership__intro mt-6"><?php echo esc_html( $intro ); ?></p>
		</div>

		<div class="db-partnership__items">
			<?php foreach ( $partnership_items as $i => $item ) : ?>
				<div class="db-partnership__item animate-on-scroll animate-fade-in-up animate-delay-<?php echo esc_attr( ( $i + 1 ) * 100 ); ?>">
					<div class="db-partnership__item-icon">
						<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6L9 17l-5-5"/></svg>
					</div>
					<p class="db-partnership__item-text"><?php echo esc_html( is_array($item) ? $item['text'] : $item ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>

		<div class="db-partnership__ctas animate-on-scroll animate-fade-in-up animate-delay-400">
			<a href="#contact" class="db-btn db-btn--primary">
				<?php esc_html_e( 'Request Partnership', 'digitalbridge' ); ?>
				<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
			</a>
			<a href="#catalogue" class="db-btn db-btn--secondary">
				<?php esc_html_e( 'Download Catalogue', 'digitalbridge' ); ?>
			</a>
			<a href="#contact" class="db-btn db-btn--primary">
				<?php esc_html_e( 'Schedule Demo', 'digitalbridge' ); ?>
				<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
			</a>
		</div>
	</div>
</section>
