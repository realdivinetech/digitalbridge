<?php
/**
 * Services Section — Empowering Next Generation (Integrated Design)
 *
 * @package DigitalBridge
 */

$section_caption = (isset($args['section_caption']) && $args['section_caption'] !== '') ? $args['section_caption'] : get_theme_mod( 'digitalbridge_services_caption', __( 'Empowering the Next Generation of Learners.', 'digitalbridge' ) );
$section_heading = (isset($args['section_heading']) && $args['section_heading'] !== '') ? $args['section_heading'] : get_theme_mod( 'digitalbridge_services_heading', __( 'DigitalBridge is a specialized innovation hub within the Afrinoverse Ecosystem. We are focused on delivering impactful educational media, master digital literacies, and scalable knowledge-sharing solutions for the modern age.', 'digitalbridge' ) );

$features = (isset($args['features']) && is_array($args['features'])) ? $args['features'] : array(
	__( 'Educational publishing excellence', 'digitalbridge' ),
	__( 'Print and digital solutions', 'digitalbridge' ),
	__( 'Innovation-driven learning resources', 'digitalbridge' ),
	__( 'Institutional partnerships', 'digitalbridge' ),
);

$quote_text = (isset($args['quote_text']) && $args['quote_text'] !== '') ? $args['quote_text'] : __( '"We don’t just publish books; we bridge the gap between static content and dynamic learning futures."', 'digitalbridge' );
$quote_author = (isset($args['quote_author']) && $args['quote_author'] !== '') ? $args['quote_author'] : __( 'DigitalBridge Team', 'digitalbridge' );
$quote_role = (isset($args['quote_role']) && $args['quote_role'] !== '') ? $args['quote_role'] : __( 'Innovation Hub', 'digitalbridge' );

$image_url = (isset($args['image_url']) && $args['image_url'] !== '') ? $args['image_url'] : 'https://images.pexels.com/photos/34211744/pexels-photo-34211744.jpeg';

?>
<section id="solutions" class="db-services db-services--integrated">
	<div class="db-container">
		<div class="db-services__integrated-grid">
			<!-- Left Column: Image and Floating Quote -->
			<div class="db-services__integrated-visual animate-on-scroll">
				<div class="db-services__integrated-img-wrapper">
					<img src="<?php echo esc_url( $image_url ); ?>" alt="<?php esc_attr_e( 'Innovation in Education', 'digitalbridge' ); ?>" onerror="this.style.opacity='0';" loading="lazy">
					
					<!-- Floating Quote Card -->
					<div class="db-services__integrated-quote glass-card animate-on-scroll animate-fade-in-up">
						<p class="db-services__integrated-quote-text"><?php echo esc_html( $quote_text ); ?></p>
						<div class="db-services__integrated-quote-author">
							<div class="db-services__integrated-author-avatar"></div>
							<div class="db-services__integrated-author-info">
								<h4 class="db-services__integrated-author-name"><?php echo esc_html( $quote_author ); ?></h4>
								<span class="db-services__integrated-author-role"><?php echo esc_html( $quote_role ); ?></span>
							</div>
						</div>
					</div>
				</div>
			</div>

			<!-- Right Column: Content and Features -->
			<div class="db-services__integrated-content">
				<div class="db-services__integrated-header">
					<h2 class="heading-lg animate-on-scroll animate-fade-in-up">
						Empowering the<br>Next Generation of<br><span class="db-accent">Learners.</span>
					</h2>
					<p class="db-services__integrated-desc animate-on-scroll animate-fade-in-up animate-delay-100">
						<?php echo esc_html( $section_heading ); ?>
					</p>
				</div>

				<div class="db-services__integrated-features animate-on-scroll animate-fade-in-up animate-delay-200">
					<ul class="db-services__integrated-features-list">
						<?php foreach ( $features as $feature ) : ?>
							<li class="db-services__integrated-feature-item">
								<span class="db-services__integrated-feature-dot"></span>
								<span class="db-services__integrated-feature-text"><?php echo esc_html( $feature ); ?></span>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>

				<div class="db-services__integrated-cta animate-on-scroll animate-fade-in-up animate-delay-300">
					<a href="#about" class="btn-primary-dark">
						<?php esc_html_e( 'Learn More About Us', 'digitalbridge' ); ?>
					</a>
				</div>
			</div>
		</div>
	</div>
</section>
