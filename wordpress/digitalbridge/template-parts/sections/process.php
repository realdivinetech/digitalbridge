<?php
/**
 * Process Section Template Part (from CPT)
 *
 * @package DigitalBridge
 */

$steps = digitalbridge_cached_query( 'process', array(
	'post_type'              => 'db_process_step',
	'posts_per_page'         => -1,
	'orderby'                => 'menu_order',
	'order'                  => 'ASC',
	'post_status'            => 'publish',
	'no_found_rows'          => true,
	'update_post_term_cache' => false,
), 3 * HOUR_IN_SECONDS );

$section_label = (isset($args['section_label']) && $args['section_label'] !== '') ? $args['section_label'] : get_theme_mod( 'digitalbridge_process_caption', __( 'Our Methodology', 'digitalbridge' ) );
$section_heading = (isset($args['section_heading']) && $args['section_heading'] !== '') ? $args['section_heading'] : get_theme_mod( 'digitalbridge_process_heading', __( 'Precision from <br /><span style="color:var(--color-primary);font-style:italic;">Research to Results.</span>', 'digitalbridge' ) );
$section_desc = (isset($args['section_desc']) && $args['section_desc'] !== '') ? $args['section_desc'] : get_theme_mod( 'digitalbridge_process_desc', __( 'A systematic multi-stage workflow designed for institutional scaling and pedagogical integrity.', 'digitalbridge' ) );

$default_images = array(
	'https://images.unsplash.com/photo-1526628953301-3e589a6a8b74?auto=format&fit=crop&q=80&w=800',
	'https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&q=80&w=800',
	'https://images.unsplash.com/photo-1455390582262-044cdead277a?auto=format&fit=crop&q=80&w=800',
	'https://images.unsplash.com/photo-1516321497487-e288fb19713f?auto=format&fit=crop&q=80&w=800',
	'https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&q=80&w=800',
);
?>
<section class="db-process">
	<div class="db-container">
		<div class="db-process__header">
			<div>
				<span class="caption-mono animate-on-scroll animate-fade-in-right"><?php echo esc_html( $section_label ); ?></span>
				<h2 class="heading-lg animate-on-scroll animate-fade-in-up animate-delay-100"><?php echo wp_kses_post( $section_heading ); ?></h2>
			</div>
			<p class="text-lg text-gray dark:text-white/60 font-medium leading-relaxed transition-colors animate-on-scroll animate-fade-in animate-delay-300"><?php echo esc_html( $section_desc ); ?></p>
		</div>

		<div class="db-process__timeline">
			<div class="db-process__line"></div>

			<?php
			$i = 0;
			if ( ! empty( $steps ) ) :
				foreach ( $steps as $post_data ) :
					$number = ( $post_data['meta']['_db_process_number'][0] ?? '' ) ?: sprintf( '%02d', $i + 1 );
					$image  = $post_data['thumbnail_url'] ?: $default_images[ $i % count( $default_images ) ];
					?>
					<div class="db-process__step">
						<div class="db-process__step-number animate-on-scroll animate-fade-in-scale"><?php echo esc_html( $number ); ?></div>
						<div class="db-process__step-content animate-on-scroll animate-fade-in-left">
							<h3 class="db-process__step-title"><?php echo esc_html( $post_data['title'] ); ?></h3>
							<p class="db-process__step-desc"><?php echo esc_html( $post_data['excerpt'] ); ?></p>
						</div>
						<div class="db-process__step-image-wrapper animate-on-scroll animate-fade-in-right">
							<div class="db-process__step-image-card">
								<img src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( $post_data['title'] ); ?>" class="db-process__step-image" loading="lazy">
								<div class="db-process__step-image-tint"></div>
							</div>
						</div>
					</div>
					<?php
					$i++;
				endforeach;
				wp_reset_postdata();
			endif;
			?>
		</div>
	</div>
</section>
