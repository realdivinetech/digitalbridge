<?php
/**
 * Products & Solutions Section — Curriculum Publications, E-Learning, Training
 *
 * @package DigitalBridge
 */

$section_caption = (isset($args['section_caption']) && $args['section_caption'] !== '') ? $args['section_caption'] : get_theme_mod( 'digitalbridge_products_caption', __( 'Products & Solutions', 'digitalbridge' ) );
$section_heading = (isset($args['section_heading']) && $args['section_heading'] !== '') ? $args['section_heading'] : get_theme_mod( 'digitalbridge_products_heading', __( 'Our Products <span class="db-accent">& Solutions.</span>', 'digitalbridge' ) );

$products = array(
	array(
		'icon'  => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>',
		'title' => __( 'Curriculum-Aligned Publications', 'digitalbridge' ),
		'desc'  => __( 'Comprehensive learning resources mapped to Nigeria\'s new curriculum framework.', 'digitalbridge' ),
		'image' => 'https://images.unsplash.com/photo-IgUR1iX0mqM?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80',
		'list'  => array(
			__( 'Digital Literacy (Primary 4)', 'digitalbridge' ),
			__( 'Digital Technologies (JSS & SSS)', 'digitalbridge' ),
			__( 'Trade Subject Series (Solar, Fashion, Tech Repairs, etc.)', 'digitalbridge' ),
			__( 'Teacher guides and assessment resources', 'digitalbridge' ),
		),
	),
	array(
		'icon'  => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>',
		'title' => __( 'E-Learning Platform', 'digitalbridge' ),
		'desc'  => __( 'Digital access to textbooks, tutorials, and interactive assessments across all devices.', 'digitalbridge' ),
		'image' => 'https://images.unsplash.com/photo-zXcuKSFjRwE?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80',
		'list'  => array(
			__( 'Digital textbook access', 'digitalbridge' ),
			__( 'Video tutorials and practical demonstrations', 'digitalbridge' ),
			__( 'Interactive assessments', 'digitalbridge' ),
			__( 'Teacher dashboards and student tracking', 'digitalbridge' ),
			__( 'Multi-device access (mobile, tablet, desktop)', 'digitalbridge' ),
		),
	),
	array(
		'icon'  => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c0 2 4 3 6 3s6-1 6-3v-5"/></svg>',
		'title' => __( 'Training & Capacity Building', 'digitalbridge' ),
		'desc'  => __( 'Professional development programmes for educators and school administrators.', 'digitalbridge' ),
		'image' => 'https://images.unsplash.com/photo-G5usPDdPF1M?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80',
		'list'  => array(
			__( 'Teacher training for digital and trade subjects', 'digitalbridge' ),
			__( 'School onboarding and implementation support', 'digitalbridge' ),
			__( 'Workshops and skill development programmes', 'digitalbridge' ),
		),
	),
);

if ( isset( $args['products'] ) && is_array( $args['products'] ) ) {
	$products = $args['products'];
}
?>
<section id="products" class="db-products">
	<div class="db-container">
		<div class="db-products__header">
			<span class="caption-mono animate-on-scroll animate-fade-in-right"><?php echo esc_html( $section_caption ); ?></span>
			<h2 class="heading-lg animate-on-scroll animate-fade-in-up animate-delay-100"><?php echo wp_kses_post( $section_heading ); ?></h2>
		</div>

		<div class="db-products__grid">
			<?php foreach ( $products as $i => $product ) : ?>
				<div class="db-products__card glass-card animate-on-scroll animate-fade-in-up animate-delay-<?php echo esc_attr( ( $i + 1 ) * 100 ); ?>">
					<div class="db-products__card-image">
						<img src="<?php echo esc_url( $product['image'] ); ?>" 
							 alt="<?php echo esc_attr( $product['title'] ); ?>"
						 onerror="this.src='https://images.unsplash.com/photo-1580489944761-15a19d654956?auto=format&fit=crop&q=80&w=800';">
					</div>
					<div class="db-products__card-icon">
						<?php echo wp_kses( $product['icon'], digitalbridge_kses_svg() ); ?>
					</div>
					<h3 class="db-products__card-title"><?php echo esc_html( $product['title'] ); ?></h3>
					<p class="db-products__card-desc"><?php echo esc_html( $product['desc'] ); ?></p>
					<?php if ( isset( $product['list'] ) && ! empty( $product['list'] ) ) : ?>
						<ul class="db-products__card-list">
							<?php foreach ( $product['list'] as $item ) : ?>
								<li class="db-products__card-list-item">
									<span class="db-products__card-list-dot"></span>
									<span><?php echo esc_html( $item ); ?></span>
								</li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
					<div class="db-products__card-number"><?php echo esc_html( str_pad( $i + 1, 2, '0', STR_PAD_LEFT ) ); ?></div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
