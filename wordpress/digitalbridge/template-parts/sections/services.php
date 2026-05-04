<?php
/**
 * Services Section — What We Do (Curriculum-Aligned Learning Systems)
 *
 * @package DigitalBridge
 */

$section_caption = (isset($args['section_caption']) && $args['section_caption'] !== '') ? $args['section_caption'] : get_theme_mod( 'digitalbridge_services_caption', __( 'What We Do', 'digitalbridge' ) );
$section_heading = (isset($args['section_heading']) && $args['section_heading'] !== '') ? $args['section_heading'] : get_theme_mod( 'digitalbridge_services_heading', __( 'We Build Curriculum-Aligned <span class="db-accent">Learning Systems.</span>', 'digitalbridge' ) );
$section_tagline = (isset($args['section_tagline']) && $args['section_tagline'] !== '') ? $args['section_tagline'] : get_theme_mod( 'digitalbridge_services_tagline', __( 'DigitalBridge combines textbooks, e-learning, and teacher training into one integrated solution designed for real classroom implementation.', 'digitalbridge' ) );

$what_we_do = array(
	array(
		'icon'  => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>',
		'title' => __( 'Textbooks & Workbooks', 'digitalbridge' ),
		'desc'  => __( 'Curriculum-aligned print resources for digital literacy, trade subjects, and entrepreneurship education.', 'digitalbridge' ),
	),
	array(
		'icon'  => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>',
		'title' => __( 'E-Learning Platform', 'digitalbridge' ),
		'desc'  => __( 'Digital textbook access, video tutorials, interactive assessments, and student tracking dashboards.', 'digitalbridge' ),
	),
	array(
		'icon'  => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>',
		'title' => __( 'Teacher Support & Training', 'digitalbridge' ),
		'desc'  => __( 'Capacity building programmes, school onboarding, and ongoing implementation support for educators.', 'digitalbridge' ),
	),
);

if ( isset( $args['services'] ) && is_array( $args['services'] ) ) {
	$what_we_do = $args['services'];
}
?>
<section id="solutions" class="db-services db-services--whatwedo">
	<div class="db-container">
		<div class="db-services__header">
			<div class="db-services__header-text">
				<span class="caption-mono animate-on-scroll animate-fade-in-right"><?php echo esc_html( $section_caption ); ?></span>
				<h2 class="heading-lg animate-on-scroll animate-fade-in-up animate-delay-100"><?php echo wp_kses_post( $section_heading ); ?></h2>
			</div>
			<p class="caption-mono animate-on-scroll animate-fade-in animate-delay-400"><?php echo esc_html( $section_tagline ); ?></p>
		</div>

		<div class="db-services__whatwedo-grid">
			<?php foreach ( $what_we_do as $i => $item ) : ?>
				<div class="db-services__whatwedo-card glass-card animate-on-scroll animate-fade-in-up animate-delay-<?php echo esc_attr( ( $i + 1 ) * 100 ); ?>">
					<div class="db-services__whatwedo-icon">
						<?php echo wp_kses( $item['icon'], digitalbridge_kses_svg() ); ?>
					</div>
					<h3 class="db-services__whatwedo-title"><?php echo esc_html( $item['title'] ); ?></h3>
					<p class="db-services__whatwedo-desc"><?php echo esc_html( $item['desc'] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
