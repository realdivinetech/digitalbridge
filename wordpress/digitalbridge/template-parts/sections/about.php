<?php
/**
 * About Section — DigitalBridge Publishing Studio
 *
 * @package DigitalBridge
 */

$heading     = (isset($args['heading']) && $args['heading'] !== '') ? $args['heading'] : get_theme_mod( 'digitalbridge_about_heading', __( 'About <span class="db-accent">DigitalBridge.</span>', 'digitalbridge' ) );
$description = (isset($args['description']) && $args['description'] !== '') ? $args['description'] : get_theme_mod( 'digitalbridge_about_desc', __( 'DigitalBridge Publishing Studio is the educational publishing arm of Ibadan Digital Academy, focused on developing curriculum-aligned learning resources in digital and vocational education.', 'digitalbridge' ) );
$sub_description = (isset($args['sub_description']) && $args['sub_description'] !== '') ? $args['sub_description'] : get_theme_mod( 'digitalbridge_about_sub_desc', __( 'Through DigitalBridgeEdu, we deliver integrated learning solutions that combine publishing, technology, and training to support schools across Nigeria.', 'digitalbridge' ) );
?>
<section id="about" class="db-about">
	<div class="db-container">
		<div class="db-about__grid">
			<div class="animate-on-scroll animate-fade-in-up">
				<h2 class="db-about__text-title"><?php echo digitalbridge_kses_post( $heading ); ?></h2>
				<p class="db-about__text-desc"><?php echo digitalbridge_kses_post( $description ); ?></p>
				<p class="db-about__text-desc db-about__text-desc--secondary"><?php echo digitalbridge_kses_post( $sub_description ); ?></p>
			</div>

			<div class="animate-on-scroll animate-fade-in-up animate-delay-200">
				<div class="db-about__identity-card glass-card">
					<div class="db-about__identity-header">
						<span class="db-about__identity-label"><?php esc_html_e( 'Parent Organization', 'digitalbridge' ); ?></span>
					</div>
					<h3 class="db-about__identity-name"><?php esc_html_e( 'Ibadan Digital Academy', 'digitalbridge' ); ?></h3>
					<p class="db-about__identity-desc"><?php esc_html_e( 'A forward-thinking education technology organization focused on digital literacy, skills training, and educational innovation.', 'digitalbridge' ); ?></p>
					<div class="db-about__identity-links">
						<a href="<?php echo esc_url( home_url( '/about' ) ); ?>" class="db-about__identity-link">
							<?php esc_html_e( 'Learn More', 'digitalbridge' ); ?>
							<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
						</a>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
