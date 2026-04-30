<?php
/**
 * Why Choose Us Section Template Part (from CPT)
 *
 * @package DigitalBridge
 */

$features = digitalbridge_cached_query( 'why_choose_us', array(
	'post_type'              => 'db_feature',
	'posts_per_page'         => -1,
	'orderby'                => 'menu_order',
	'order'                  => 'ASC',
	'post_status'            => 'publish',
	'no_found_rows'          => true,
	'update_post_term_cache' => false,
), 3 * HOUR_IN_SECONDS );

$section_label = get_theme_mod( 'digitalbridge_why_label', __( 'System Integrity', 'digitalbridge' ) );
$section_heading = get_theme_mod( 'digitalbridge_why_heading', __( 'Why Partner <span style="color:var(--color-primary);font-style:italic;">With Us?</span>', 'digitalbridge' ) );
$section_desc = get_theme_mod( 'digitalbridge_why_desc', __( 'Afrinoverse combines deep pedagogical domain expertise with high-fidelity infrastructure to deliver resources built for 2026 and beyond.', 'digitalbridge' ) );

$default_features = array(
	array( 'title' => __( 'Academic Rigor', 'digitalbridge' ), 'desc' => __( 'Expert selection and peer-review processes.', 'digitalbridge' ) ),
	array( 'title' => __( 'High-Quality Editorial', 'digitalbridge' ), 'desc' => __( 'Meticulous standards for every publication.', 'digitalbridge' ) ),
	array( 'title' => __( 'Modern Workflows', 'digitalbridge' ), 'desc' => __( 'Efficiency powered by 2026 publishing tech.', 'digitalbridge' ) ),
	array( 'title' => __( 'Print + Digital', 'digitalbridge' ), 'desc' => __( 'Seamless integration across all platforms.', 'digitalbridge' ) ),
	array( 'title' => __( 'Scalable Solutions', 'digitalbridge' ), 'desc' => __( 'Impactful results for any institution size.', 'digitalbridge' ) ),
	array( 'title' => __( 'Ecosystem Support', 'digitalbridge' ), 'desc' => __( 'Deep integration with the Afrinoverse network.', 'digitalbridge' ) ),
);
?>
<section class="db-why-choose-us">
	<div class="db-container">
		<div class="db-why-choose-us__grid">
			<div class="db-why-choose-us__text animate-on-scroll animate-fade-in-left">
				<span class="caption-mono"><?php echo esc_html( $section_label ); ?></span>
				<h2 class="heading-lg"><?php echo wp_kses_post( $section_heading ); ?></h2>
				<p class="text-xl text-white/60 mb-10 leading-relaxed font-medium tracking-tight"><?php echo esc_html( $section_desc ); ?></p>
				<div class="db-why-choose-us__protocol">
					<span class="db-why-choose-us__protocol-line"></span>
					<span class="db-why-choose-us__protocol-text"><?php esc_html_e( 'CORE PROTOCOLS ENGAGED', 'digitalbridge' ); ?></span>
				</div>
			</div>

			<div class="db-why-choose-us__cards">
				<?php
				$i = 0;
				if ( ! empty( $features ) ) :
					foreach ( $features as $post_data ) :
						$desc = ( $post_data['meta']['_db_feature_desc'][0] ?? '' ) ?: $post_data['excerpt'];
						?>
						<div class="db-why-choose-us__card glass-card glow-hover animate-on-scroll animate-fade-in-scale animate-delay-<?php echo esc_attr( ( $i + 1 ) * 50 ); ?>">
							<div class="db-why-choose-us__card-inner">
								<div class="db-why-choose-us__card-icon">
									<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
								</div>
								<div class="db-why-choose-us__card-text">
									<h4 class="db-why-choose-us__card-title"><?php echo esc_html( $post_data['title'] ); ?></h4>
									<p class="db-why-choose-us__card-desc"><?php echo esc_html( wp_trim_words( $desc, 8 ) ); ?></p>
								</div>
							</div>
						</div>
						<?php
						$i++;
					endforeach;
				else :
					foreach ( $default_features as $idx => $f ) :
						?>
						<div class="db-why-choose-us__card glass-card glow-hover animate-on-scroll animate-fade-in-scale animate-delay-<?php echo esc_attr( ( $idx + 1 ) * 50 ); ?>">
							<div class="db-why-choose-us__card-inner">
								<div class="db-why-choose-us__card-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg></div>
								<div class="db-why-choose-us__card-text">
									<h4 class="db-why-choose-us__card-title"><?php echo esc_html( $f['title'] ); ?></h4>
									<p class="db-why-choose-us__card-desc"><?php echo esc_html( $f['desc'] ); ?></p>
								</div>
							</div>
						</div>
						<?php
					endforeach;
				endif;
				?>
				<div class="db-why-choose-us__card-image animate-on-scroll animate-fade-in-scale">
					<img src="<?php echo esc_url( 'https://images.unsplash.com/photo-1519389950473-47ba0277781c?auto=format&fit=crop&q=80&w=1200' ); ?>" alt="<?php esc_attr_e( 'Technology Collaboration', 'digitalbridge' ); ?>">
					<div class="db-why-choose-us__card-image-label">
						<p class="db-why-choose-us__card-image-text"><?php esc_html_e( 'Systemic Integration :: Real-time Assets', 'digitalbridge' ); ?></p>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="db-why-choose-us__scanline"></div>
</section>
