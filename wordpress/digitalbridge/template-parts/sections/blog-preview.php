<?php
/**
 * Blog Preview Section Template Part
 *
 * @package DigitalBridge
 */

$posts = new WP_Query( array(
	'post_type'      => 'post',
	'posts_per_page' => 3,
	'post_status'    => 'publish',
) );

$section_title = get_theme_mod( 'digitalbridge_blog_heading', __( 'Latest Insights', 'digitalbridge' ) );
$section_desc = get_theme_mod( 'digitalbridge_blog_desc', __( 'Exploring the intersection of technology, education, and publishing excellence.', 'digitalbridge' ) );
$view_all_text = get_theme_mod( 'digitalbridge_blog_link', __( 'View All Articles', 'digitalbridge' ) );
?>
<section id="insights" class="db-blog-preview">
	<div class="db-container">
		<div class="db-blog-preview__header">
			<div>
				<h2 class="db-blog-preview__title animate-on-scroll animate-fade-in-up"><?php echo esc_html( $section_title ); ?></h2>
				<p class="db-blog-preview__desc animate-on-scroll animate-fade-in-up animate-delay-100"><?php echo esc_html( $section_desc ); ?></p>
			</div>
			<a href="<?php echo esc_url( home_url( '/insights' ) ); ?>" class="db-blog-preview__link animate-on-scroll animate-fade-in animate-delay-200"><?php echo esc_html( $view_all_text ); ?></a>
		</div>

		<?php if ( $posts->have_posts() ) : ?>
			<div class="db-blog-preview__grid">
				<?php
				$i = 0;
				while ( $posts->have_posts() ) : $posts->the_post();
					$category = get_the_category();
					$cat_name = ! empty( $category ) ? $category[0]->name : __( 'Insights', 'digitalbridge' );
					?>
					<article class="db-blog-preview__card animate-on-scroll animate-fade-in-up animate-delay-<?php echo esc_attr( ( $i + 1 ) * 100 ); ?>">
						<div class="db-blog-preview__card-image">
							<?php if ( has_post_thumbnail() ) : ?>
								<?php the_post_thumbnail( 'db-card', array( 'alt' => get_the_title() ) ); ?>
							<?php endif; ?>
						</div>
						<div class="db-blog-preview__card-body">
							<span class="db-blog-preview__card-category"><?php echo esc_html( $cat_name ); ?></span>
							<h3 class="db-blog-preview__card-title"><?php the_title(); ?></h3>
							<div class="db-blog-preview__card-footer">
								<span class="db-blog-preview__card-date"><?php echo esc_html( get_the_date( 'F j, Y' ) ); ?></span>
								<span class="db-blog-preview__card-arrow">&rarr;</span>
							</div>
						</div>
					</article>
					<?php
					$i++;
				endwhile;
				wp_reset_postdata();
				?>
			</div>
		<?php endif; ?>
	</div>
</section>
