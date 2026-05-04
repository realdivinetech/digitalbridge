<?php
/**
 * Core Pillars Section — Digital Skills, Trade/Vocational, Entrepreneurship
 *
 * @package DigitalBridge
 */

$caption = ( isset( $args['caption'] ) && $args['caption'] !== '' ) ? $args['caption'] : __( 'Our Core Pillars', 'digitalbridge' );
$heading = ( isset( $args['heading'] ) && $args['heading'] !== '' ) ? $args['heading'] : __( 'Three Pillars of <span class="db-accent">Skills Education.</span>', 'digitalbridge' );

$pillars = array(
	array(
		'icon'  => '<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>',
		'title' => __( 'Digital Skills Education', 'digitalbridge' ),
		'desc'  => __( 'Structured learning resources for digital literacy (Primary), digital technologies (JSS & SSS), coding and computational thinking, and internet safety.', 'digitalbridge' ),
		'list'  => array(
			__( 'Digital literacy (Primary level)', 'digitalbridge' ),
			__( 'Digital technologies (JSS & SSS)', 'digitalbridge' ),
			__( 'Coding and computational thinking', 'digitalbridge' ),
			__( 'Internet safety and productivity tools', 'digitalbridge' ),
		),
	),
	array(
		'icon'  => '<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M14.7 6.3a1 1 0 000 1.4l1.6 1.6a1 1 0 001.4 0l3.77-3.77a6 6 0 01-7.94 7.94l-6.91 6.91a2.12 2.12 0 01-3-3l6.91-6.91a6 6 0 017.94-7.94l-3.76 3.76z"/></svg>',
		'title' => __( 'Trade & Vocational Skills', 'digitalbridge' ),
		'desc'  => __( 'Practical, hands-on learning materials in high-demand vocational areas that prepare students for real-world trades.', 'digitalbridge' ),
		'list'  => array(
			__( 'Computer Hardware & GSM Repairs', 'digitalbridge' ),
			__( 'Solar PV Installation & Maintenance', 'digitalbridge' ),
			__( 'Fashion Design & Garment Making', 'digitalbridge' ),
			__( 'Agriculture & Livestock', 'digitalbridge' ),
			__( 'Beauty & Cosmetology', 'digitalbridge' ),
		),
	),
	array(
		'icon'  => '<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/></svg>',
		'title' => __( 'Entrepreneurship & Income Skills', 'digitalbridge' ),
		'desc'  => __( 'We connect learning to economic outcomes — teaching students to turn skills into income and sustainable businesses.', 'digitalbridge' ),
		'list'  => array(
			__( 'Business fundamentals', 'digitalbridge' ),
			__( 'Marketing and sales', 'digitalbridge' ),
			__( 'Financial literacy', 'digitalbridge' ),
			__( 'Small business development', 'digitalbridge' ),
		),
	),
);

if ( isset( $args['pillars'] ) && is_array( $args['pillars'] ) ) {
	$pillars = $args['pillars'];
}
?>
<section id="pillars" class="db-pillars">
	<div class="db-container">
		<div class="db-pillars__header animate-on-scroll animate-fade-in-up">
			<span class="caption-mono"><?php echo esc_html( $caption ); ?></span>
			<h2 class="heading-lg"><?php echo wp_kses_post( $heading ); ?></h2>
		</div>

		<div class="db-pillars__grid db-pillars__grid--three">
			<?php foreach ( $pillars as $i => $pillar ) : ?>
				<div class="db-pillars__card glass-card animate-on-scroll animate-fade-in-up animate-delay-<?php echo esc_attr( ( $i + 1 ) * 100 ); ?>">
					<div class="db-pillars__card-icon">
						<?php echo wp_kses( $pillar['icon'], digitalbridge_kses_svg() ); ?>
					</div>
					<h3 class="db-pillars__card-title"><?php echo esc_html( $pillar['title'] ); ?></h3>
					<p class="db-pillars__card-desc"><?php echo esc_html( $pillar['desc'] ); ?></p>
					<?php if ( isset( $pillar['list'] ) && ! empty( $pillar['list'] ) ) : ?>
						<ul class="db-pillars__card-list">
							<?php foreach ( $pillar['list'] as $item ) : ?>
								<li class="db-pillars__card-list-item">
									<span class="db-pillars__card-list-dot"></span>
									<span><?php echo esc_html( $item ); ?></span>
								</li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
					<div class="db-pillars__card-number"><?php echo esc_html( str_pad( $i + 1, 2, '0', STR_PAD_LEFT ) ); ?></div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
