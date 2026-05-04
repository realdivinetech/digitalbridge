<?php
/**
 * How Learning Works Section — Visual process flow
 *
 * @package DigitalBridge
 */

$caption = ( isset( $args['caption'] ) && $args['caption'] !== '' ) ? $args['caption'] : __( 'The Process', 'digitalbridge' );
$heading = ( isset( $args['heading'] ) && $args['heading'] !== '' ) ? $args['heading'] : __( 'How Learning <span class="db-accent">Comes Alive.</span>', 'digitalbridge' );
$description = ( isset( $args['description'] ) && $args['description'] !== '' ) ? $args['description'] : __( 'From concept to classroom — our proven methodology turns raw knowledge into engaging, measurable learning experiences.', 'digitalbridge' );

$steps = array(
	array(
		'num'   => '01',
		'title' => __( 'Content Architecture', 'digitalbridge' ),
		'desc'  => __( 'We map curricula to learning objectives, structuring content for maximum retention and engagement.', 'digitalbridge' ),
	),
	array(
		'num'   => '02',
		'title' => __( 'Digital Transformation', 'digitalbridge' ),
		'desc'  => __( 'Static materials are converted into interactive, multimedia-rich digital formats with embedded assessments.', 'digitalbridge' ),
	),
	array(
		'num'   => '03',
		'title' => __( 'Quality Assurance', 'digitalbridge' ),
		'desc'  => __( 'Every resource undergoes rigorous pedagogical review, accessibility testing, and technical validation.', 'digitalbridge' ),
	),
	array(
		'num'   => '04',
		'title' => __( 'Deployment & Impact', 'digitalbridge' ),
		'desc'  => __( 'Content is distributed through our ecosystem, reaching learners with analytics to track real outcomes.', 'digitalbridge' ),
	),
);

if ( isset( $args['steps'] ) && is_array( $args['steps'] ) ) {
	$steps = $args['steps'];
}
?>
<section id="learning" class="db-how-learning">
	<div class="db-container">
		<div class="db-how-learning__header animate-on-scroll animate-fade-in-up">
			<span class="caption-mono"><?php echo esc_html( $caption ); ?></span>
			<h2 class="heading-lg"><?php echo wp_kses_post( $heading ); ?></h2>
			<p class="db-how-learning__desc"><?php echo esc_html( $description ); ?></p>
		</div>

		<div class="db-how-learning__timeline">
			<?php foreach ( $steps as $i => $step ) : ?>
				<div class="db-how-learning__step animate-on-scroll animate-fade-in-up animate-delay-<?php echo esc_attr( ( $i + 1 ) * 100 ); ?>">
					<div class="db-how-learning__step-marker">
						<span class="db-how-learning__step-num"><?php echo esc_html( $step['num'] ); ?></span>
						<?php if ( $i < count( $steps ) - 1 ) : ?>
							<div class="db-how-learning__step-line"></div>
						<?php endif; ?>
					</div>
					<div class="db-how-learning__step-content glass-card">
						<h3 class="db-how-learning__step-title"><?php echo esc_html( $step['title'] ); ?></h3>
						<p class="db-how-learning__step-desc"><?php echo esc_html( $step['desc'] ); ?></p>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
