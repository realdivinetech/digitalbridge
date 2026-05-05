<?php
/**
 * About Section — DigitalBridge Publishing
 *
 * @package DigitalBridge
 */

$heading     = (isset($args['heading']) && $args['heading'] !== '') ? $args['heading'] : get_theme_mod( 'digitalbridge_about_heading', __( 'About <span class="db-accent">DigitalBridge.</span>', 'digitalbridge' ) );
$description = (isset($args['description']) && $args['description'] !== '') ? $args['description'] : get_theme_mod( 'digitalbridge_about_desc', __( 'DigitalBridge Publishing is the educational publishing arm of Ibadan Digital Academy, focused on developing curriculum-aligned learning resources in digital and vocational education.', 'digitalbridge' ) );
$sub_description = (isset($args['sub_description']) && $args['sub_description'] !== '') ? $args['sub_description'] : get_theme_mod( 'digitalbridge_about_sub_desc', __( 'Through DigitalBridge Publishing, we deliver integrated learning solutions that combine publishing, technology, and training to support schools across Nigeria.', 'digitalbridge' ) );

$parent_logo = (isset($args['parent_logo']) && $args['parent_logo'] !== '') ? $args['parent_logo'] : get_theme_mod( 'digitalbridge_parent_logo', 'https://images.unsplash.com/photo-1599305090598-fe179d501227?auto=format&fit=crop&q=80&w=200' );
$parent_name = (isset($args['parent_name']) && $args['parent_name'] !== '') ? $args['parent_name'] : get_theme_mod( 'digitalbridge_parent_name', __( 'Ibadan Digital Academy', 'digitalbridge' ) );
$parent_desc = (isset($args['parent_desc']) && $args['parent_desc'] !== '') ? $args['parent_desc'] : get_theme_mod( 'digitalbridge_parent_desc', __( 'A forward-thinking education technology organization focused on digital literacy, skills training, and educational innovation.', 'digitalbridge' ) );
$parent_link = get_theme_mod( 'digitalbridge_parent_link', '#' );
$about_image = (isset($args['about_image']) && $args['about_image'] !== '') ? $args['about_image'] : 'https://images.pexels.com/photos/32293361/pexels-photo-32293361.jpeg';
$badge_num = (isset($args['badge_num']) && $args['badge_num'] !== '') ? $args['badge_num'] : '';
$badge_text = (isset($args['badge_text']) && $args['badge_text'] !== '') ? $args['badge_text'] : __( 'Innovation Focus', 'digitalbridge' );
?>
<section id="about" class="db-about">
	<div class="db-container">
		<div class="db-about__grid">
			<div class="animate-on-scroll animate-fade-in-left">
				<h2 class="db-about__text-title"><?php echo digitalbridge_kses_post( $heading ); ?></h2>
				<p class="db-about__text-desc"><?php echo digitalbridge_kses_post( $description ); ?></p>
				<p class="db-about__text-desc db-about__text-desc--secondary"><?php echo digitalbridge_kses_post( $sub_description ); ?></p>
				
				<div class="db-about__identity-card glass-card mt-8">
					<div class="db-about__identity-header">
						<div class="db-about__identity-logo">
							<img src="<?php echo esc_url( $parent_logo ); ?>" alt="<?php echo esc_attr( $parent_name ); ?>">
						</div>
						<span class="db-about__identity-label"><?php esc_html_e( 'Parent Organization', 'digitalbridge' ); ?></span>
					</div>
					<h3 class="db-about__identity-name"><?php echo esc_html( $parent_name ); ?></h3>
					<p class="db-about__identity-desc"><?php echo esc_html( $parent_desc ); ?></p>
					<div class="db-about__identity-links">
						<a href="<?php echo esc_url( $parent_link ); ?>" class="db-about__identity-link" target="_blank" rel="noopener noreferrer">
							<?php esc_html_e( 'Learn More', 'digitalbridge' ); ?>
							<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6M15 3h6v6M10 14L21 3"/></svg>
						</a>
					</div>
				</div>
			</div>

			<div class="animate-on-scroll animate-fade-in-right">
				<div class="db-about__image-container glass-card">
					<img src="<?php echo esc_url( $about_image ); ?>" alt="<?php esc_attr_e( 'Ibadan Digital Academy Campus', 'digitalbridge' ); ?>" onerror="this.style.opacity='0';" loading="lazy">
					<div class="db-about__image-badge">
						<span class="db-about__badge-num"><?php echo esc_html( $badge_num ); ?></span>
						<span class="db-about__badge-text"><?php echo esc_html( $badge_text ); ?></span>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
