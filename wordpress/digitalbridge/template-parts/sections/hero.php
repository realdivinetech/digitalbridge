<?php
/**
 * Hero Section Template Part
 *
 * @package DigitalBridge
 */

$badge_text   = (isset($args['badge_text']) && $args['badge_text'] !== '') ? $args['badge_text'] : get_theme_mod( 'digitalbridge_hero_badge', __( 'DigitalBridge Publishing', 'digitalbridge' ) );
$heading_1    = (isset($args['heading_1']) && $args['heading_1'] !== '') ? $args['heading_1'] : get_theme_mod( 'digitalbridge_hero_heading_1', __( 'Powering Nigeria\'s Digital', 'digitalbridge' ) );
$highlight    = (isset($args['highlight']) && $args['highlight'] !== '') ? $args['highlight'] : get_theme_mod( 'digitalbridge_hero_highlight', __( '& Skills-Based Curriculum.', 'digitalbridge' ) );
$heading_2    = (isset($args['heading_2']) && $args['heading_2'] !== '') ? $args['heading_2'] : get_theme_mod( 'digitalbridge_hero_heading_2', __( '', 'digitalbridge' ) );
$description  = (isset($args['description']) && $args['description'] !== '') ? $args['description'] : get_theme_mod( 'digitalbridge_hero_desc', __( 'We equip schools to deliver digital, vocational, and entrepreneurship education—preparing students for real-world careers, innovation, and income opportunities.', 'digitalbridge' ) );
$cta_primary  = (isset($args['cta_primary']) && $args['cta_primary'] !== '') ? $args['cta_primary'] : get_theme_mod( 'digitalbridge_hero_cta_primary', __( 'Explore Our Solutions', 'digitalbridge' ) );
$cta_primary_link = (isset($args['cta_primary_link']) && $args['cta_primary_link'] !== '') ? $args['cta_primary_link'] : get_theme_mod( 'digitalbridge_hero_cta_primary_link', '#solutions' );
$cta_secondary = (isset($args['cta_secondary']) && $args['cta_secondary'] !== '') ? $args['cta_secondary'] : get_theme_mod( 'digitalbridge_hero_cta_secondary', __( 'Partner With Us', 'digitalbridge' ) );
$cta_secondary_link = (isset($args['cta_secondary_link']) && $args['cta_secondary_link'] !== '') ? $args['cta_secondary_link'] : get_theme_mod( 'digitalbridge_hero_cta_secondary_link', '#partnership' );

$sub_description = (isset($args['sub_description']) && $args['sub_description'] !== '') ? $args['sub_description'] : get_theme_mod( 'digitalbridge_hero_sub_desc', get_theme_mod( 'digitalbridge_hero_hud_text', __( 'DigitalBridge Publishing provides curriculum-aligned learning systems that transform classrooms into skill-building environments.', 'digitalbridge' ) ) );
$creators_count = (isset($args['creators_count']) && $args['creators_count'] !== '') ? $args['creators_count'] : __( 'Nigeria\'s Schools', 'digitalbridge' );
$creators_label = (isset($args['creators_label']) && $args['creators_label'] !== '') ? $args['creators_label'] : __( 'Skill-Building Environments', 'digitalbridge' );
$orbital_value = (isset($args['orbital_value']) && $args['orbital_value'] !== '') ? $args['orbital_value'] : __( 'BEYOND', 'digitalbridge' );
$orbital_label = (isset($args['orbital_label']) && $args['orbital_label'] !== '') ? $args['orbital_label'] : __( 'BOOKS → SKILLS', 'digitalbridge' );

$side_indicators_raw = (isset($args['side_indicators_raw']) && $args['side_indicators_raw'] !== '') ? $args['side_indicators_raw'] : "VISION\nLEARN\nHUB\nGROW";
$side_indicators = array_filter( array_map( 'trim', explode( "\n", $side_indicators_raw ) ) );

$hero_image = (isset($args['hero_image']) && $args['hero_image'] !== '') ? $args['hero_image'] : 'https://images.pexels.com/photos/10638069/pexels-photo-10638069.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1';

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
					<span class="db-hero__title-underline"><?php echo digitalbridge_kses_post( $highlight ); ?></span>
					<?php if ( ! empty( $heading_2 ) ) : ?><br>
					<span class="db-hero__title-accent"><?php echo digitalbridge_kses_post( $heading_2 ); ?></span><?php endif; ?>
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
						<img src="<?php echo esc_url( $hero_image ); ?>" alt="<?php esc_attr_e( 'Digital Skills Education in Nigeria', 'digitalbridge' ); ?>" class="db-hero__image" onerror="this.style.opacity='0';" loading="lazy">
						<div class="db-hero__image-overlay"></div>

						<div class="db-hero__hud">
							<div class="db-hero__hud-caption"><?php esc_html_e( 'Edu Pub :: DigitalBridge Publishing', 'digitalbridge' ); ?></div>
							<div class="db-hero__hud-dots">
								<span class="db-hero__hud-dot db-hero__hud-dot--active"></span>
								<span class="db-hero__hud-dot db-hero__hud-dot--inactive"></span>
								<span class="db-hero__hud-dot db-hero__hud-dot--inactive"></span>
							</div>
							<p class="db-hero__hud-text"><?php echo esc_html( $sub_description ); ?></p>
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
									<span class="db-hero__creators-label"><?php echo esc_html( $creators_label ); ?></span>
								</div>
							</div>
							<a href="#solutions" class="db-hero__arrow-btn" aria-label="Scroll to next section">
								<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
							</a>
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
		<span class="db-hero__corner-text"><?php esc_html_e( 'DigitalBridge Publishing Studio', 'digitalbridge' ); ?></span>
	</div>
</section>
