<?php
/**
 * Education Shift Section — Why We Exist (Nigeria's New Curriculum)
 *
 * @package DigitalBridge
 */

$caption  = ( isset( $args['caption'] ) && $args['caption'] !== '' )  ? $args['caption']  : __( 'OUR MISSION', 'digitalbridge' );
$heading  = ( isset( $args['heading'] ) && $args['heading'] !== '' )  ? $args['heading']  : __( 'Empowering Nigeria\'s Future Through <span class="db-accent">Digital & Vocational Education.</span>', 'digitalbridge' );

$curriculum_data = (isset($args['curriculum_data']) && is_array($args['curriculum_data'])) ? $args['curriculum_data'] : array(
	array(
		'text' => __( 'Digital Technologies as a core subject', 'digitalbridge' ),
		'icon' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 10h-1.26A8 8 0 1 0 9 20h9a5 5 0 0 0 0-10z"/></svg>'
	),
	array(
		'text' => __( 'Trade & vocational skills as mainstream learning', 'digitalbridge' ),
		'icon' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>'
	),
	array(
		'text' => __( 'Greater focus on employability and entrepreneurship', 'digitalbridge' ),
		'icon' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>'
	),
);

$image_url = (isset($args['image_url']) && $args['image_url'] !== '') ? $args['image_url'] : 'https://images.pexels.com/photos/30441569/pexels-photo-30441569/free-photo-of-smiling-students-engaged-in-classroom-learning.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1';

$challenges_raw = ( isset( $args['challenges_raw'] ) && $args['challenges_raw'] !== '' ) ? $args['challenges_raw'] : get_theme_mod( 'digitalbridge_shift_challenges', "Limited practical teaching resources\nLack of structured digital and trade content\nInsufficient teacher capacity for skill-based learning" );
$challenges = array_filter( array_map( 'trim', explode( "\n", $challenges_raw ) ) );

$closing  = ( isset( $args['closing'] ) && $args['closing'] !== '' ) ? $args['closing'] : get_theme_mod( 'digitalbridge_shift_closing', __( 'DigitalBridge is here to bridge the gap.<br>We provide comprehensive learning systems that transform traditional classrooms into dynamic skill-building hubs, equipping students with the tools they need to thrive in Nigeria\'s evolving economy.', 'digitalbridge' ) );
?>
<section id="shift" class="db-education-shift">
	<div class="db-container">
		<div class="db-education-shift__grid">
			<div class="db-education-shift__content">
				<div class="db-education-shift__header animate-on-scroll animate-fade-in-up">
					<span class="caption-mono"><?php echo esc_html( $caption ); ?></span>
					<h2 class="heading-lg"><?php echo wp_kses_post( $heading ); ?></h2>
				</div>

				<div class="db-education-shift__curriculum animate-on-scroll animate-fade-in-up animate-delay-100">
					<p class="db-education-shift__curriculum-intro"><?php esc_html_e( 'Nigeria\'s evolving education framework has introduced:', 'digitalbridge' ); ?></p>
					<div class="db-education-shift__curriculum-grid">
						<?php foreach ( $curriculum_data as $item ) : ?>
							<div class="db-education-shift__curriculum-card glass-card">
								<div class="db-education-shift__curriculum-icon">
									<?php echo wp_kses( $item['icon'], digitalbridge_kses_svg() ); ?>
								</div>
								<span class="db-education-shift__curriculum-text"><?php echo esc_html( $item['text'] ); ?></span>
							</div>
						<?php endforeach; ?>
					</div>
				</div>

				<?php if ( ! empty( $challenges ) ) : ?>
				<div class="db-education-shift__challenges animate-on-scroll animate-fade-in-up animate-delay-200">
					<h3 class="db-education-shift__challenges-title"><?php esc_html_e( 'Yet, most schools face a major challenge:', 'digitalbridge' ); ?></h3>
					<div class="db-education-shift__challenges-list">
						<?php foreach ( $challenges as $challenge ) : ?>
							<div class="db-education-shift__challenge-item">
								<span class="db-education-shift__challenge-icon">
									<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
								</span>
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
			<div class="db-education-shift__image animate-on-scroll animate-fade-in-right">
				<div class="db-education-shift__img-wrapper glass-card">
					<img src="<?php echo esc_url( $image_url ); ?>" alt="<?php esc_attr_e( 'Students learning digital skills', 'digitalbridge' ); ?>" onerror="this.style.opacity='0';" loading="lazy">
					<div class="db-education-shift__img-overlay"></div>
					<div class="db-education-shift__img-badge animate-pulse">
						<span class="db-education-shift__badge-icon">✓</span>
						<span class="db-education-shift__badge-text"><?php esc_html_e( 'Curriculum Aligned', 'digitalbridge' ); ?></span>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
