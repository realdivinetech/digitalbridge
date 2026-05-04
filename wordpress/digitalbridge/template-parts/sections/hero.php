<?php
/**
 * Hero Section Template Part
 *
 * @package DigitalBridge
 */

$badge_text   = (isset($args['badge_text']) && $args['badge_text'] !== '') ? $args['badge_text'] : get_theme_mod( 'digitalbridge_hero_badge', __( 'Master Digital Literacies', 'digitalbridge' ) );
$heading_1    = (isset($args['heading_1']) && $args['heading_1'] !== '') ? $args['heading_1'] : get_theme_mod( 'digitalbridge_hero_heading_1', __( 'Empowering', 'digitalbridge' ) );
$highlight    = (isset($args['highlight']) && $args['highlight'] !== '') ? $args['highlight'] : get_theme_mod( 'digitalbridge_hero_highlight', __( 'Creativity.', 'digitalbridge' ) );
$heading_2    = (isset($args['heading_2']) && $args['heading_2'] !== '') ? $args['heading_2'] : get_theme_mod( 'digitalbridge_hero_heading_2', __( 'Bridging Dreams.', 'digitalbridge' ) );
$description  = (isset($args['description']) && $args['description'] !== '') ? $args['description'] : get_theme_mod( 'digitalbridge_hero_desc', __( 'Transforming individual potential through modern digital skills, innovative publishing, and the power of collaborative knowledge sharing.', 'digitalbridge' ) );
$cta_primary  = (isset($args['cta_primary']) && $args['cta_primary'] !== '') ? $args['cta_primary'] : get_theme_mod( 'digitalbridge_hero_cta_primary', __( 'Start Your Journey', 'digitalbridge' ) );
$cta_primary_link = (isset($args['cta_primary_link']) && $args['cta_primary_link'] !== '') ? $args['cta_primary_link'] : get_theme_mod( 'digitalbridge_hero_cta_primary_link', home_url( '/services' ) );
$cta_secondary = (isset($args['cta_secondary']) && $args['cta_secondary'] !== '') ? $args['cta_secondary'] : get_theme_mod( 'digitalbridge_hero_cta_secondary', __( 'Our Mission', 'digitalbridge' ) );
$cta_secondary_link = (isset($args['cta_secondary_link']) && $args['cta_secondary_link'] !== '') ? $args['cta_secondary_link'] : get_theme_mod( 'digitalbridge_hero_cta_secondary_link', home_url( '/about' ) );
$hero_image   = (isset($args['hero_image']) && $args['hero_image'] !== '') ? $args['hero_image'] : get_theme_mod( 'digitalbridge_hero_image', 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&q=80&w=1200' );
$hud_text     = (isset($args['hud_text']) && $args['hud_text'] !== '') ? $args['hud_text'] : get_theme_mod( 'digitalbridge_hero_hud_text', __( 'Bridging traditional education with digital transformation paradigms.', 'digitalbridge' ) );
$creators_count = (isset($args['creators_count']) && $args['creators_count'] !== '') ? $args['creators_count'] : get_theme_mod( 'digitalbridge_hero_creators', __( '2.5k+ Creators', 'digitalbridge' ) );
$orbital_value = (isset($args['orbital_value']) && $args['orbital_value'] !== '') ? $args['orbital_value'] : get_theme_mod( 'digitalbridge_hero_orbital_value', '100%' );
$orbital_label = (isset($args['orbital_label']) && $args['orbital_label'] !== '') ? $args['orbital_label'] : get_theme_mod( 'digitalbridge_hero_orbital_label', __( 'EMPOWERMENT', 'digitalbridge' ) );

$side_indicators = array( 'VISION', 'LEARN', 'HUB', 'GROW' );
?>
<section id="hero" class="db-hero">
	<div class="db-hero__grid"></div>
	<div class="db-hero__orbs">
		<div class="db-hero__orb db-hero__orb--primary"></div>
		<div class="db-hero__orb db-hero__orb--secondary"></div>
	</div>

	<div class="db-hero__content container">
		<div class="db-hero__grid-layout">
			<div class="db-hero__text animate-on-scroll animate-fade-in-up">
				<div class="db-hero__badge">
					<span class="db-hero__badge-dot"></span>
					<span class="db-hero__badge-text"><?php echo esc_html( $badge_text ); ?></span>
				</div>

				<h1 class="heading-xl db-hero__title">
					<?php echo digitalbridge_kses_post( $heading_1 ); ?><br>
					<span class="db-hero__title-underline"><?php echo digitalbridge_kses_post( $highlight ); ?></span><br>
					<span class="db-hero__title-accent"><?php echo digitalbridge_kses_post( $heading_2 ); ?></span>
				</h1>

				<p class="db-hero__description"><?php echo digitalbridge_kses_post( $description ); ?></p>

				<div class="db-hero__ctas">
					<a href="<?php echo esc_url( $cta_primary_link ); ?>" class="db-hero__cta-primary magnetic-btn">
						<span><?php echo esc_html( $cta_primary ); ?></span>
						<span class="db-hero__cta-arrow">&#8594;</span>
					</a>
					<a href="<?php echo esc_url( $cta_secondary_link ); ?>" class="db-hero__cta-secondary magnetic-btn"><?php echo esc_html( $cta_secondary ); ?></a>
				</div>
			</div>

			<div class="db-hero__visual animate-on-scroll">
				<div class="db-hero__image-wrapper reveal-image">
					<div class="db-hero__image-card">
						<img src="<?php echo esc_url( $hero_image ); ?>" alt="<?php esc_attr_e( 'Digital Literacy and Innovation', 'digitalbridge' ); ?>" class="db-hero__image">
						<div class="db-hero__image-overlay"></div>

						<div class="db-hero__hud">
							<div class="db-hero__hud-caption"><?php esc_html_e( 'Hub 01 :: Innovation', 'digitalbridge' ); ?></div>
							<div class="db-hero__hud-dots">
								<span class="db-hero__hud-dot db-hero__hud-dot--active"></span>
								<span class="db-hero__hud-dot db-hero__hud-dot--inactive"></span>
								<span class="db-hero__hud-dot db-hero__hud-dot--inactive"></span>
							</div>
							<p class="db-hero__hud-text"><?php echo esc_html( $hud_text ); ?></p>
						</div>

						<div class="db-hero__bottom-bar">
							<div class="db-hero__creators">
								<div class="db-hero__creators-avatars">
									<div class="db-hero__creators-avatar"></div>
									<div class="db-hero__creators-avatar"></div>
									<div class="db-hero__creators-avatar"></div>
								</div>
								<div class="db-hero__creators-info">
									<span class="db-hero__creators-count"><?php echo esc_html( $creators_count ); ?></span>
									<span class="db-hero__creators-label"><?php esc_html_e( 'Resource Network', 'digitalbridge' ); ?></span>
								</div>
							</div>
							<div class="db-hero__arrow-btn">
								<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
							</div>
						</div>
					</div>
				</div>

				<div class="db-hero__orbital">
					<div class="db-hero__orbital-value"><?php echo esc_html( $orbital_value ); ?></div>
					<div class="db-hero__orbital-label"><?php echo esc_html( $orbital_label ); ?></div>
				</div>
			</div>
		</div>
	</div>

	<div class="db-hero__side-indicators">
		<?php foreach ( $side_indicators as $i => $label ) : ?>
			<div class="db-hero__side-indicator">
				<span class="db-hero__side-text"><?php echo esc_html( $label ); ?></span>
				<span class="db-hero__side-dot<?php echo 0 === $i ? ' db-hero__side-dot--ping' : ''; ?>"></span>
			</div>
		<?php endforeach; ?>
	</div>

	<div class="db-hero__corner-label">
		<span class="db-hero__corner-text"><?php esc_html_e( 'Hub :: Digital Bridge', 'digitalbridge' ); ?></span>
	</div>
</section>
