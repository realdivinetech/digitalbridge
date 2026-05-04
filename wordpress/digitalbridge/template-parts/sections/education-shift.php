<?php
/**
 * Education Shift Section — Why the world needs DigitalBridge
 *
 * @package DigitalBridge
 */

$caption  = ( isset( $args['caption'] ) && $args['caption'] !== '' )  ? $args['caption']  : __( 'The Challenge', 'digitalbridge' );
$heading  = ( isset( $args['heading'] ) && $args['heading'] !== '' )  ? $args['heading']  : __( 'Education Is <span class="db-accent">Changing.</span> Are You?', 'digitalbridge' );
$description = ( isset( $args['description'] ) && $args['description'] !== '' ) ? $args['description'] : __( 'The traditional education model was built for a different era. Today\'s learners need dynamic, digital-first content that meets them where they are — on screens, on mobile, on demand.', 'digitalbridge' );
$stat_1_value = ( isset( $args['stat_1_value'] ) && $args['stat_1_value'] !== '' ) ? $args['stat_1_value'] : '87%';
$stat_1_label = ( isset( $args['stat_1_label'] ) && $args['stat_1_label'] !== '' ) ? $args['stat_1_label'] : __( 'of students prefer digital learning materials', 'digitalbridge' );
$stat_2_value = ( isset( $args['stat_2_value'] ) && $args['stat_2_value'] !== '' ) ? $args['stat_2_value'] : '3x';
$stat_2_label = ( isset( $args['stat_2_label'] ) && $args['stat_2_label'] !== '' ) ? $args['stat_2_label'] : __( 'faster knowledge retention with interactive content', 'digitalbridge' );
$stat_3_value = ( isset( $args['stat_3_value'] ) && $args['stat_3_value'] !== '' ) ? $args['stat_3_value'] : '60%';
$stat_3_label = ( isset( $args['stat_3_label'] ) && $args['stat_3_label'] !== '' ) ? $args['stat_3_label'] : __( 'of African schools lack modern digital resources', 'digitalbridge' );
$closing  = ( isset( $args['closing'] ) && $args['closing'] !== '' ) ? $args['closing'] : __( 'DigitalBridge exists to close this gap — transforming how educational content is created, distributed, and experienced across the continent.', 'digitalbridge' );
?>
<section id="education-shift" class="db-education-shift">
	<div class="db-container">
		<div class="db-education-shift__header animate-on-scroll animate-fade-in-up">
			<span class="caption-mono"><?php echo esc_html( $caption ); ?></span>
			<h2 class="heading-lg"><?php echo wp_kses_post( $heading ); ?></h2>
			<p class="db-education-shift__desc"><?php echo esc_html( $description ); ?></p>
		</div>

		<div class="db-education-shift__stats">
			<div class="db-education-shift__stat glass-card animate-on-scroll animate-fade-in-up animate-delay-100">
				<span class="db-education-shift__stat-value"><?php echo esc_html( $stat_1_value ); ?></span>
				<span class="db-education-shift__stat-label"><?php echo esc_html( $stat_1_label ); ?></span>
			</div>
			<div class="db-education-shift__stat glass-card animate-on-scroll animate-fade-in-up animate-delay-200">
				<span class="db-education-shift__stat-value"><?php echo esc_html( $stat_2_value ); ?></span>
				<span class="db-education-shift__stat-label"><?php echo esc_html( $stat_2_label ); ?></span>
			</div>
			<div class="db-education-shift__stat glass-card animate-on-scroll animate-fade-in-up animate-delay-300">
				<span class="db-education-shift__stat-value"><?php echo esc_html( $stat_3_value ); ?></span>
				<span class="db-education-shift__stat-label"><?php echo esc_html( $stat_3_label ); ?></span>
			</div>
		</div>

		<p class="db-education-shift__closing animate-on-scroll animate-fade-in-up animate-delay-400"><?php echo esc_html( $closing ); ?></p>
	</div>
</section>
