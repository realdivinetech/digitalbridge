<?php
/**
 * Partnership Section Template Part
 *
 * @package DigitalBridge
 */

$heading = get_theme_mod( 'digitalbridge_partnership_heading', __( 'Connected for <br />Empowerment', 'digitalbridge' ) );
$desc = get_theme_mod( 'digitalbridge_partnership_desc', __( 'Digital Bridge doesn\'t work in isolation. We are a specialized hub within the Afrinoverse ecosystem, focused on bridging the skills gap through tech-driven education.', 'digitalbridge' ) );
$cta_text = get_theme_mod( 'digitalbridge_partnership_cta', __( 'Join the Network', 'digitalbridge' ) );

$partners_raw = get_theme_mod( 'digitalbridge_partnership_partners', "EduBoard\nLogisticsSync\nAfrinoPay\nEduTech Africa" );
$partners = array_filter( array_map( 'trim', explode( "\n", $partners_raw ) ) );

$stat_1_value = get_theme_mod( 'digitalbridge_partnership_stat_1', '1,200+' );
$stat_1_label = get_theme_mod( 'digitalbridge_partnership_stat_1_label', __( 'Schools Impacted', 'digitalbridge' ) );
$stat_2_value = get_theme_mod( 'digitalbridge_partnership_stat_2', '400+' );
$stat_2_label = get_theme_mod( 'digitalbridge_partnership_stat_2_label', __( 'Eco-Resources', 'digitalbridge' ) );
?>
<section id="partnership" class="db-partnership">
	<div class="db-container">
		<div class="db-partnership__card animate-on-scroll animate-fade-in-scale">
			<div class="db-partnership__grid">
				<div>
					<div class="db-partnership__icon">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
					</div>
					<h2 class="font-display text-4xl md:text-5xl font-bold text-white mb-6"><?php echo wp_kses_post( $heading ); ?></h2>
					<p class="text-white/80 text-lg mb-8 leading-relaxed max-w-md"><?php echo esc_html( $desc ); ?></p>
					<div class="db-partnership__partners">
						<?php foreach ( $partners as $partner ) : ?>
							<div class="db-partnership__partner"><?php echo esc_html( $partner ); ?></div>
						<?php endforeach; ?>
					</div>
					<button class="db-partnership__cta"><?php echo esc_html( $cta_text ); ?></button>
				</div>

				<div>
					<div class="db-partnership__stats-grid">
						<div class="db-partnership__stat">
							<div class="db-partnership__stat-value"><?php echo esc_html( $stat_1_value ); ?></div>
							<div class="db-partnership__stat-label"><?php echo esc_html( $stat_1_label ); ?></div>
						</div>
						<div class="db-partnership__stat-image">
							<img src="<?php echo esc_url( 'https://images.unsplash.com/photo-1543269865-cbf427effbad?auto=format&fit=crop&q=80&w=400' ); ?>" alt="<?php esc_attr_e( 'Digital Math Platform', 'digitalbridge' ); ?>">
							<div class="db-partnership__stat-image-label"><span class="db-partnership__stat-image-text"><?php esc_html_e( 'ECOSYSTEM :: LIVE', 'digitalbridge' ); ?></span></div>
						</div>
						<div class="db-partnership__stat-image">
							<img src="<?php echo esc_url( 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&q=80&w=400' ); ?>" alt="<?php esc_attr_e( 'Digital Innovation', 'digitalbridge' ); ?>">
							<div class="db-partnership__stat-image-label"><span class="db-partnership__stat-image-text"><?php esc_html_e( 'ASSETS :: SYNC', 'digitalbridge' ); ?></span></div>
						</div>
						<div class="db-partnership__stat">
							<div class="db-partnership__stat-value"><?php echo esc_html( $stat_2_value ); ?></div>
							<div class="db-partnership__stat-label"><?php echo esc_html( $stat_2_label ); ?></div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
