<?php
/**
 * Education Shift Section — Why We Exist (Nigeria's New Curriculum)
 *
 * @package DigitalBridge
 */

$caption  = ( isset( $args['caption'] ) && $args['caption'] !== '' )  ? $args['caption']  : __( 'The Shift in Education', 'digitalbridge' );
$heading  = ( isset( $args['heading'] ) && $args['heading'] !== '' )  ? $args['heading']  : __( 'Nigeria\'s New Curriculum <span class="db-accent">Requires a New Approach.</span>', 'digitalbridge' );

$curriculum_items = array(
	__( 'Digital Technologies as a core subject', 'digitalbridge' ),
	__( 'Trade & vocational skills as mainstream learning', 'digitalbridge' ),
	__( 'Greater focus on employability and entrepreneurship', 'digitalbridge' ),
);

$challenges_raw = ( isset( $args['challenges_raw'] ) && $args['challenges_raw'] !== '' ) ? $args['challenges_raw'] : get_theme_mod( 'digitalbridge_shift_challenges', "Limited practical teaching resources\nLack of structured digital and trade content\nInsufficient teacher capacity for skill-based learning" );
$challenges = array_filter( array_map( 'trim', explode( "\n", $challenges_raw ) ) );

$closing  = ( isset( $args['closing'] ) && $args['closing'] !== '' ) ? $args['closing'] : get_theme_mod( 'digitalbridge_shift_closing', __( 'We don\'t just provide books. We enable schools to deliver the skills layer of the curriculum effectively.', 'digitalbridge' ) );
?>
<section id="shift" class="db-education-shift">
	<div class="db-container">
		<div class="db-education-shift__header animate-on-scroll animate-fade-in-up">
			<span class="caption-mono"><?php echo esc_html( $caption ); ?></span>
			<h2 class="heading-lg"><?php echo wp_kses_post( $heading ); ?></h2>
		</div>

		<div class="db-education-shift__curriculum animate-on-scroll animate-fade-in-up animate-delay-100">
			<p class="db-education-shift__curriculum-intro"><?php esc_html_e( 'Nigeria\'s evolving education framework has introduced:', 'digitalbridge' ); ?></p>
			<ul class="db-education-shift__curriculum-list">
				<?php foreach ( $curriculum_items as $item ) : ?>
					<li class="db-education-shift__curriculum-item">
						<span class="db-education-shift__curriculum-check"></span>
						<span><?php echo esc_html( $item ); ?></span>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>

		<?php if ( ! empty( $challenges ) ) : ?>
		<div class="db-education-shift__challenges animate-on-scroll animate-fade-in-up animate-delay-200">
			<h3 class="db-education-shift__challenges-title"><?php esc_html_e( 'Yet, most schools face a major challenge:', 'digitalbridge' ); ?></h3>
			<div class="db-education-shift__challenges-list">
				<?php foreach ( $challenges as $challenge ) : ?>
					<div class="db-education-shift__challenge-item">
						<span class="db-education-shift__challenge-icon">&#10060;</span>
						<span class="db-education-shift__challenge-text"><?php echo esc_html( $challenge ); ?></span>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
		<?php endif; ?>

		<div class="db-education-shift__closing animate-on-scroll animate-fade-in-up animate-delay-400">
			<p class="db-education-shift__closing-text"><?php echo wp_kses_post( $closing ); ?></p>
		</div>
	</div>
</section>
