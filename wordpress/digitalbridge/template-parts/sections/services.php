<?php
/**
 * Services Section Template Part (Bento Grid from CPT)
 *
 * @package DigitalBridge
 */

$services = new WP_Query( array(
	'post_type'      => 'db_service',
	'posts_per_page' => 6,
	'orderby'        => 'menu_order',
	'order'          => 'ASC',
	'post_status'    => 'publish',
) );

if ( ! $services->have_posts() ) :
	$services = new WP_Query( array(
		'post_type'      => 'post',
		'posts_per_page' => 6,
		'post_status'    => 'publish',
	) );
endif;

$section_caption = get_theme_mod( 'digitalbridge_services_caption', __( 'Strategic Core', 'digitalbridge' ) );
$section_heading = get_theme_mod( 'digitalbridge_services_heading', __( 'Empowering Minds <span style="color:var(--color-primary);font-style:italic;">Through Systemic Innovation.</span>', 'digitalbridge' ) );
$section_tagline = get_theme_mod( 'digitalbridge_services_tagline', __( 'DigitalBridge infrastructure enables high-fidelity educational media distribution at scale.', 'digitalbridge' ) );

$module_labels = array( '01', '02', '03', '04', '05', '06' );
$default_images = array(
	'https://images.unsplash.com/photo-1491843384429-1834e72599b7?auto=format&fit=crop&q=80&w=600',
	'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&q=80&w=600',
	'https://images.unsplash.com/photo-1566121316354-91b3563a2fa8?auto=format&fit=crop&q=80&w=600',
	'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?auto=format&fit=crop&q=80&w=600',
	'https://images.unsplash.com/photo-1550751827-4bd374c3f58b?auto=format&fit=crop&q=80&w=600',
	'https://images.unsplash.com/photo-1455390582262-044cdead277a?auto=format&fit=crop&q=80&w=600',
);
?>
<section id="services" class="db-services">
	<div class="db-container">
		<div class="db-services__header">
			<div class="db-services__header-text">
				<span class="caption-mono animate-on-scroll animate-fade-in-right"><?php echo esc_html( $section_caption ); ?></span>
				<h2 class="db-services__subtitle animate-on-scroll animate-fade-in-up animate-delay-100"><?php echo wp_kses_post( $section_heading ); ?></h2>
			</div>
			<p class="db-services__tagline animate-on-scroll animate-fade-in animate-delay-400"><?php echo esc_html( $section_tagline ); ?></p>
		</div>

		<div class="db-services__bento">
			<?php
			$i = 0;
			if ( $services->have_posts() ) :
				while ( $services->have_posts() ) : $services->the_post();
					$has_bg   = in_array( $i, array( 0, 3, 4 ), true );
					$image    = $has_bg ? ( has_post_thumbnail() ? get_the_post_thumbnail_url( get_the_ID(), 'db-card' ) : $default_images[ $i ] ) : '';
					$title    = get_the_title();
					$excerpt  = get_the_excerpt();
					$icon_svg = digitalbridge_get_service_icon( $i );
					?>
					<div class="db-services__card animate-on-scroll animate-fade-in-up animate-delay-<?php echo esc_attr( ( $i + 1 ) * 100 ); ?>">
						<?php if ( $has_bg && $image ) : ?>
							<div class="db-services__card-bg">
								<img src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( $title ); ?>">
								<div class="db-services__card-gradient"></div>
							</div>
						<?php endif; ?>
						<div class="db-services__card-content">
							<div>
								<div class="db-services__card-icon">
									<?php echo $icon_svg; ?>
								</div>
								<h3 class="db-services__card-title"><?php echo esc_html( $title ); ?></h3>
								<p class="db-services__card-desc"><?php echo esc_html( wp_trim_words( $excerpt, 15 ) ); ?></p>
							</div>
							<div class="db-services__card-footer">
								<span class="db-services__card-module"><?php printf( esc_html__( 'Module :: %s', 'digitalbridge' ), esc_html( $module_labels[ $i ] ) ); ?></span>
								<div class="db-services__card-line"></div>
							</div>
						</div>
					</div>
					<?php
					$i++;
				endwhile;
				wp_reset_postdata();
			endif;
			?>
		</div>
	</div>
</section>
