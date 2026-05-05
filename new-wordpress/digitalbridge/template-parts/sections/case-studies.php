<?php
/**
 * Case Studies Section Template Part (from CPT)
 *
 * @package DigitalBridge
 */

$projects = digitalbridge_cached_query( 'case_studies', array(
	'post_type'              => 'db_case_study',
	'posts_per_page'         => 3,
	'post_status'            => 'publish',
	'no_found_rows'          => true,
	'update_post_term_cache' => false,
), 2 * HOUR_IN_SECONDS );

$section_label = (isset($args['section_label']) && $args['section_label'] !== '') ? $args['section_label'] : get_theme_mod( 'digitalbridge_projects_caption', __( 'Case Studies', 'digitalbridge' ) );
$section_heading = (isset($args['section_heading']) && $args['section_heading'] !== '') ? $args['section_heading'] : get_theme_mod( 'digitalbridge_projects_heading', __( 'Proven Results in <span style="color:var(--color-primary);">Publishing.</span>', 'digitalbridge' ) );
$view_all = (isset($args['view_all']) && $args['view_all'] !== '') ? $args['view_all'] : get_theme_mod( 'digitalbridge_projects_link', __( 'View All Solutions', 'digitalbridge' ) );

$default_images = array(
	'https://images.unsplash.com/photo-1543269865-cbf427effbad?auto=format&fit=crop&q=80&w=600',
	'https://images.unsplash.com/photo-1497633762265-9a177c809852?auto=format&fit=crop&q=80&w=600',
	'https://images.unsplash.com/photo-1510070112810-d4e9a46d9e91?auto=format&fit=crop&q=80&w=600',
);
?>
<section class="db-projects">
	<div class="db-container">
		<div class="db-projects__header">
			<div>
				<span class="db-projects__label animate-on-scroll animate-fade-in-right"><?php echo esc_html( $section_label ); ?></span>
				<h2 class="db-projects__title animate-on-scroll animate-fade-in-up animate-delay-100"><?php echo wp_kses_post( $section_heading ); ?></h2>
			</div>
			<a href="<?php echo esc_url( home_url( '/services' ) ); ?>" class="db-projects__link animate-on-scroll animate-fade-in animate-delay-200">
				<?php echo esc_html( $view_all ); ?>
				<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 17L17 7M17 7H7M17 7v10"/></svg>
			</a>
		</div>

		<?php if ( ! empty( $projects ) ) : ?>
			<div class="db-projects__grid">
				<?php
				$i = 0;
				foreach ( $projects as $post_data ) :
					$client = ( $post_data['meta']['_db_case_study_client'][0] ?? '' ) ?: $post_data['excerpt'];
					$image  = $post_data['thumbnail_url'] ?: $default_images[ $i % count( $default_images ) ];
					?>
					<article class="db-projects__card animate-on-scroll animate-fade-in-up animate-delay-<?php echo esc_attr( ( $i + 1 ) * 100 ); ?>">
						<div class="db-projects__card-image">
							<img src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( $post_data['title'] ); ?>" loading="lazy">
							<div class="db-projects__card-image-tint"></div>
						</div>
						<div class="db-projects__card-content">
							<div class="db-projects__card-client"><?php echo esc_html( $client ); ?></div>
							<h3 class="db-projects__card-title"><?php echo esc_html( $post_data['title'] ); ?></h3>
							<p class="db-projects__card-desc"><?php echo esc_html( wp_trim_words( $post_data['excerpt'], 20 ) ); ?></p>
						</div>
					</article>
					<?php
					$i++;
				endforeach;
				wp_reset_postdata();
				?>
			</div>
		<?php endif; ?>
	</div>
</section>
