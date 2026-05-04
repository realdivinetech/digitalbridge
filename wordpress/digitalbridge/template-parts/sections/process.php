<?php
/**
 * Process/Timeline Section Template Part
 *
 * @package DigitalBridge
 */

$section_title = get_theme_mod( 'digitalbridge_process_title', __( 'Our Publishing', 'digitalbridge' ) );
$section_accent = get_theme_mod( 'digitalbridge_process_accent', __( 'Process.', 'digitalbridge' ) );
$section_desc = get_theme_mod( 'digitalbridge_process_desc', __( 'A transparent, collaborative journey from initial concept to global educational impact.', 'digitalbridge' ) );

$steps = array(
	array(
		'num' => '01',
		'title' => __( 'Discovery & Audit', 'digitalbridge' ),
		'desc' => __( 'We analyze existing curriculum frameworks and institutional goals to identify content gaps.', 'digitalbridge' ),
		'icon' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>'
	),
	array(
		'num' => '02',
		'title' => __( 'Content Architecture', 'digitalbridge' ),
		'desc' => __( 'Our experts design digital-first learning pathways that are engaging, accessible, and pedagogically sound.', 'digitalbridge' ),
		'icon' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m12 3 8 4.5v9L12 21l-8-4.5v-9L12 3z"/><path d="m12 12 8-4.5"/><path d="M12 12v9"/><path d="m12 12-8-4.5"/><path d="m16 5.25-8 4.5"/></svg>'
	),
	array(
		'num' => '03',
		'title' => __( 'Ecosystem Integration', 'digitalbridge' ),
		'desc' => __( 'Seamless deployment across the Afrinoverse infrastructure, ensuring cross-platform compatibility.', 'digitalbridge' ),
		'icon' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>'
	),
	array(
		'num' => '04',
		'title' => __( 'Distribution & Impact', 'digitalbridge' ),
		'desc' => __( 'Global release with real-time analytics to track learner engagement and institutional outcomes.', 'digitalbridge' ),
		'icon' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>'
	),
);
?>
<section class="db-process">
	<div class="db-container">
		<div class="db-process__header">
			<span class="caption-mono animate-on-scroll animate-fade-in"><?php esc_html_e( 'How We Work', 'digitalbridge' ); ?></span>
			<h2 class="db-process__title animate-on-scroll animate-fade-in-up animate-delay-100">
				<?php echo esc_html( $section_title ); ?> <span class="db-accent"><?php echo esc_html( $section_accent ); ?></span>
			</h2>
			<p class="db-process__subtitle animate-on-scroll animate-fade-in-up animate-delay-200">
				<?php echo esc_html( $section_desc ); ?>
			</p>
		</div>

		<div class="db-process__grid">
			<?php foreach ( $steps as $i => $step ) : ?>
				<div class="db-process__step animate-on-scroll animate-fade-in-up animate-delay-<?php echo esc_attr( ($i + 1) * 100 ); ?>">
					<div class="db-process__step-line"></div>
					<div class="db-process__step-content">
						<div class="db-process__step-num"><?php echo esc_html( $step['num'] ); ?></div>
						<div class="db-process__step-icon"><?php echo wp_kses( $step['icon'], digitalbridge_kses_svg() ); ?></div>
						<h3 class="db-process__step-title"><?php echo esc_html( $step['title'] ); ?></h3>
						<p class="db-process__step-desc"><?php echo esc_html( $step['desc'] ); ?></p>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
