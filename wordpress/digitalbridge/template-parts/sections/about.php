<?php
/**
 * About Section Template Part
 *
 * @package DigitalBridge
 */

$heading     = (isset($args['heading']) && $args['heading'] !== '') ? $args['heading'] : get_theme_mod( 'digitalbridge_about_heading', __( 'Empowering the <br />Next Generation of <br /><span style="color:var(--color-primary);font-style:italic;">Learners.</span>', 'digitalbridge' ) );
$description = (isset($args['description']) && $args['description'] !== '') ? $args['description'] : get_theme_mod( 'digitalbridge_about_desc', __( 'Digital Bridge is a specialized innovation hub within the Afrinoverse Ecosystem. We are focused on delivering impactful educational media, master digital literacies, and scalable knowledge-sharing solutions for the modern age.', 'digitalbridge' ) );
$image       = (isset($args['image']) && $args['image'] !== '') ? $args['image'] : get_theme_mod( 'digitalbridge_about_image', 'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?auto=format&fit=crop&q=80&w=1000' );
$quote_text  = (isset($args['quote_text']) && $args['quote_text'] !== '') ? $args['quote_text'] : get_theme_mod( 'digitalbridge_about_quote', __( 'We don\'t just publish books; we bridge the gap between static content and dynamic learning futures.', 'digitalbridge' ) );
$quote_author = (isset($args['quote_author']) && $args['quote_author'] !== '') ? $args['quote_author'] : get_theme_mod( 'digitalbridge_about_quote_author', __( 'Digital Bridge Team', 'digitalbridge' ) );
$quote_role  = (isset($args['quote_role']) && $args['quote_role'] !== '') ? $args['quote_role'] : get_theme_mod( 'digitalbridge_about_quote_role', __( 'Innovation Hub', 'digitalbridge' ) );
$btn_text    = (isset($args['btn_text']) && $args['btn_text'] !== '') ? $args['btn_text'] : get_theme_mod( 'digitalbridge_about_btn', __( 'Learn More About Us', 'digitalbridge' ) );

$highlights_raw = (isset($args['highlights_raw']) && $args['highlights_raw'] !== '') ? $args['highlights_raw'] : get_theme_mod( 'digitalbridge_about_highlights', "Educational publishing excellence\nPrint and digital solutions\nInnovation-driven learning resources\nInstitutional partnerships" );
$highlights = array_filter( array_map( 'trim', explode( "\n", $highlights_raw ) ) );
?>
<section id="about" class="db-about">
	<div class="db-container">
		<div class="db-about__grid">
			<div class="db-about__image-wrapper animate-on-scroll animate-fade-in-scale">
				<div class="db-about__image-container">
					<img src="<?php echo esc_url( $image ); ?>" alt="<?php esc_attr_e( 'Modern Education', 'digitalbridge' ); ?>" class="db-about__image">
					<div class="db-about__image-tint"></div>
				</div>
				<div class="db-about__quote-card animate-on-scroll animate-fade-in-up animate-delay-300">
					<p class="db-about__quote-text">"<?php echo esc_html( $quote_text ); ?>"</p>
					<div class="db-about__quote-author">
						<div class="db-about__quote-avatar"></div>
						<div>
							<div class="db-about__quote-name"><?php echo esc_html( $quote_author ); ?></div>
							<div class="db-about__quote-role"><?php echo esc_html( $quote_role ); ?></div>
						</div>
					</div>
				</div>
			</div>

			<div class="animate-on-scroll animate-fade-in-up">
				<h2 class="db-about__text-title"><?php echo wp_kses_post( $heading ); ?></h2>
				<p class="db-about__text-desc"><?php echo wp_kses_post( $description ); ?></p>

				<?php if ( ! empty( $highlights ) ) : ?>
					<div class="db-about__highlights">
						<?php foreach ( $highlights as $item ) : ?>
							<div class="db-about__highlight">
								<div class="db-about__highlight-dot"></div>
								<span class="db-about__highlight-text"><?php echo esc_html( $item ); ?></span>
							</div>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>

				<a href="<?php echo esc_url( home_url( '/about' ) ); ?>" class="db-about__btn"><?php echo esc_html( $btn_text ); ?></a>
			</div>
		</div>
	</div>
</section>
