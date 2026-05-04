<?php
/**
 * Why Choose Us Section — Not Just a Publisher
 *
 * @package DigitalBridge
 */

$section_label = (isset($args['section_label']) && $args['section_label'] !== '') ? $args['section_label'] : get_theme_mod( 'digitalbridge_why_label', __( 'Why DigitalBridge', 'digitalbridge' ) );
$section_heading = (isset($args['section_heading']) && $args['section_heading'] !== '') ? $args['section_heading'] : get_theme_mod( 'digitalbridge_why_heading', __( 'Not Just a Publisher—<span class="db-accent">A Curriculum Implementation Partner.</span>', 'digitalbridge' ) );

$features = array(
	__( 'Fully aligned with Nigeria\'s new curriculum', 'digitalbridge' ),
	__( 'Focused on digital, vocational, and entrepreneurship skills', 'digitalbridge' ),
	__( 'Practical, hands-on learning approach', 'digitalbridge' ),
	__( 'Integrated print + digital solutions', 'digitalbridge' ),
	__( 'Designed for real classroom use', 'digitalbridge' ),
	__( 'Built for scalability across schools', 'digitalbridge' ),
);
?>
<section id="why-us" class="db-why-choose-us">
	<div class="db-container">
		<div class="db-why-choose-us__grid">
			<div class="db-why-choose-us__text animate-on-scroll animate-fade-in-left">
				<span class="caption-mono"><?php echo esc_html( $section_label ); ?></span>
				<h2 class="heading-lg"><?php echo wp_kses_post( $section_heading ); ?></h2>
			</div>

			<div class="db-why-choose-us__cards">
				<?php foreach ( $features as $idx => $f ) : ?>
					<div class="db-why-choose-us__card glass-card glow-hover animate-on-scroll animate-fade-in-scale animate-delay-<?php echo esc_attr( ( $idx + 1 ) * 50 ); ?>">
						<div class="db-why-choose-us__card-inner">
							<div class="db-why-choose-us__card-icon">
								<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
							</div>
							<div class="db-why-choose-us__card-text">
								<h4 class="db-why-choose-us__card-title"><?php echo esc_html( $f ); ?></h4>
							</div>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>
