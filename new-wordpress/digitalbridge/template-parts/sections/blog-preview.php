<?php
/**
 * Blog Preview Section Template Part
 *
 * @package DigitalBridge
 */

$posts_per_page = isset( $args['count'] ) ? absint( $args['count'] ) : 3;

$posts = digitalbridge_cached_query( 'blog_preview', array(
	'post_type'      => 'post',
	'posts_per_page' => $posts_per_page,
	'post_status'    => 'publish',
	'no_found_rows'  => true,
) );

$section_title = get_theme_mod( 'digitalbridge_blog_heading', __( 'Latest Insights', 'digitalbridge' ) );
$section_desc = get_theme_mod( 'digitalbridge_blog_desc', __( 'Exploring the intersection of technology, education, and publishing excellence.', 'digitalbridge' ) );
$view_all_text = get_theme_mod( 'digitalbridge_blog_link', __( 'View All Articles', 'digitalbridge' ) );
?>
<section id="insights" class="db-blog-preview">
	<div class="db-container">
		<div class="db-blog-preview__header">
			<div>
				<h2 class="font-display text-5xl font-bold text-dark dark:text-white mb-4 tracking-tight transition-colors animate-on-scroll animate-fade-in-up"><?php echo esc_html( $section_title ); ?></h2>
				<p class="text-dark/60 dark:text-white/60 max-w-md font-medium transition-colors animate-on-scroll animate-fade-in-up animate-delay-100"><?php echo esc_html( $section_desc ); ?></p>
			</div>
			<a href="<?php echo esc_url( home_url( '/insights' ) ); ?>" class="db-blog-preview__link animate-on-scroll animate-fade-in animate-delay-200"><?php echo esc_html( $view_all_text ); ?></a>
		</div>

		<?php if ( ! empty( $posts ) ) : ?>
			<div class="db-blog-preview__grid">
				<?php foreach ( $posts as $i => $post_data ) : ?>
					<article class="db-blog-preview__card animate-on-scroll animate-fade-in-up animate-delay-<?php echo esc_attr( ( $i + 1 ) * 100 ); ?>">
						<div class="db-blog-preview__card-image">
							<?php 
							if ( ! empty( $post_data['thumbnail'] ) ) {
								echo wp_kses_post( $post_data['thumbnail'] );
							} else {
								$fallback_images = array(
									'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&q=80&w=400',
									'https://images.unsplash.com/photo-1497633762265-9a177c809852?auto=format&fit=crop&q=80&w=400',
									'https://images.unsplash.com/photo-1543269865-cbf427effbad?auto=format&fit=crop&q=80&w=400'
								);
								$bg_img = $fallback_images[ $i % count( $fallback_images ) ];
								echo '<img src="' . esc_url( $bg_img ) . '" alt="' . esc_attr( $post_data['title'] ) . '">';
							}
							?>
						</div>
						<div class="db-blog-preview__card-body">
							<span class="db-blog-preview__card-category"><?php echo ! empty( $post_data['categories'] ) ? esc_html( $post_data['categories'][0]->name ) : esc_html__( 'Insights', 'digitalbridge' ); ?></span>
							<h3 class="db-blog-preview__card-title"><a href="<?php echo esc_url( $post_data['permalink'] ); ?>"><?php echo esc_html( $post_data['title'] ); ?></a></h3>
							<div class="db-blog-preview__card-footer">
								<span class="db-blog-preview__card-date"><?php echo esc_html( $post_data['date'] ); ?></span>
								<span class="db-blog-preview__card-arrow">&rarr;</span>
							</div>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
