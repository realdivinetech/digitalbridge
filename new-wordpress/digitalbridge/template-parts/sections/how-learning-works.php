<?php
/**
 * How Learning Works Section — From Classroom to Career
 *
 * @package DigitalBridge
 */

$caption = ( isset( $args['caption'] ) && $args['caption'] !== '' ) ? $args['caption'] : __( 'How Learning Works', 'digitalbridge' );
$heading = ( isset( $args['heading'] ) && $args['heading'] !== '' ) ? $args['heading'] : __( 'From Classroom <span class="db-accent">to Career.</span>', 'digitalbridge' );
$description = ( isset( $args['description'] ) && $args['description'] !== '' ) ? $args['description'] : __( 'Our approach is simple and effective. Students don\'t just learn—they create, build, and earn.', 'digitalbridge' );

$steps = array(
	array(
		'num'   => '01',
		'title' => __( 'Learn', 'digitalbridge' ),
		'desc'  => __( 'Clear, simplified concepts', 'digitalbridge' ),
	),
	array(
		'num'   => '02',
		'title' => __( 'Practice', 'digitalbridge' ),
		'desc'  => __( 'Guided exercises and activities', 'digitalbridge' ),
	),
	array(
		'num'   => '03',
		'title' => __( 'Build', 'digitalbridge' ),
		'desc'  => __( 'Real-world projects', 'digitalbridge' ),
	),
	array(
		'num'   => '04',
		'title' => __( 'Apply', 'digitalbridge' ),
		'desc'  => __( 'Skills linked to income opportunities', 'digitalbridge' ),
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

		<div class="db-how-learning__closing animate-on-scroll animate-fade-in-up animate-delay-500">
			<p class="db-how-learning__closing-text"><?php esc_html_e( 'Bridging the gap between theory and real-world impact — where learners become creators.', 'digitalbridge' ); ?></p>
		</div>
	</div>
</section>
