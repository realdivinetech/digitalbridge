<?php
/**
 * The template for displaying all single posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package DigitalBridge
 */

get_header();
?>
<main id="primary" class="site-main" tabindex="-1">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'db-single-post' ); ?>>
			<header class="db-single-post__header animate-on-scroll">
				<div class="db-container db-container--narrow">
					<span class="caption-mono">
						<?php $cats = get_the_category(); echo !empty($cats) ? esc_html($cats[0]->name) : __( 'Insight', 'digitalbridge' ); ?>
					</span>
					
					<h1 class="db-single-post__title"><?php the_title(); ?></h1>
					
					<div class="db-blog-card__meta db-blog-card__meta--centered">
						<span><?php echo get_the_date(); ?></span>
						<span>&bull;</span>
						<span><?php the_author(); ?></span>
						<span>&bull;</span>
						<span><?php digitalbridge_reading_time(); ?></span>
					</div>
				</div>

				<?php if ( has_post_thumbnail() ) : ?>
					<div class="db-single-post__image-container animate-on-scroll animate-delay-200">
						<div class="db-container">
							<?php the_post_thumbnail( 'db-featured', array( 'class' => 'db-single-post__featured-img' ) ); ?>
						</div>
					</div>
				<?php endif; ?>
			</header>

			<div class="db-container db-container--narrow">
				<div class="db-single-post__content animate-on-scroll animate-delay-400">
					<?php
					the_content(
						sprintf(
							wp_kses(
								/* translators: %s: Name of current post. Only visible to screen readers */
								__( 'Continue reading<span class="screen-reader-text"> "%s"</span>', 'digitalbridge' ),
								array(
									'span' => array(
										'class' => array(),
									),
								)
							),
							wp_kses_post( get_the_title() )
						)
					);

					wp_link_pages(
						array(
							'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'digitalbridge' ),
							'after'  => '</div>',
						)
					);
					?>
				</div>

				<footer class="db-single-post__footer animate-on-scroll">
					<div class="db-single-post__tags">
						<?php the_tags( '<span class="tags-title">' . __( 'Tags:', 'digitalbridge' ) . '</span> ', ' ' ); ?>
					</div>

					<div class="db-single-post__share">
						<span class="share-title"><?php esc_html_e( 'Share this article:', 'digitalbridge' ); ?></span>
						<div class="share-links">
							<a href="https://twitter.com/intent/tweet?text=<?php echo rawurlencode( get_the_title() ); ?>&url=<?php echo rawurlencode( get_permalink() ); ?>" target="_blank" rel="noopener noreferrer" class="share-link share-link--twitter" title="Share on Twitter">X</a>
							<a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo rawurlencode( get_permalink() ); ?>" target="_blank" rel="noopener noreferrer" class="share-link share-link--facebook" title="Share on Facebook">FB</a>
							<a href="https://www.linkedin.com/shareArticle?mini=true&url=<?php echo rawurlencode( get_permalink() ); ?>&title=<?php echo rawurlencode( get_the_title() ); ?>" target="_blank" rel="noopener noreferrer" class="share-link share-link--linkedin" title="Share on LinkedIn">IN</a>
						</div>
					</div>

					<div class="db-author-bio">
						<div class="db-author-bio__avatar">
							<?php echo get_avatar( get_the_author_meta( 'ID' ), 80 ); ?>
						</div>
						<div class="db-author-bio__content">
							<h4 class="db-author-bio__name"><?php the_author(); ?></h4>
							<p class="db-author-bio__desc"><?php the_author_meta( 'description' ); ?></p>
						</div>
					</div>
				</footer>

				<?php
				// If comments are open or we have at least one comment, load up the comment template.
				if ( comments_open() || get_comments_number() ) :
					comments_template();
				endif;
				?>
			</div>
		</article>

		<?php 
		/* Related Posts */
		$related_args = array(
			'category__in'   => wp_get_post_categories( get_the_ID() ),
			'post__not_in'   => array( get_the_ID() ),
			'posts_per_page' => 3,
			'orderby'        => 'rand'
		);
		$related_query = new WP_Query( $related_args );
		
		if ( $related_query->have_posts() ) : ?>
			<section class="db-related-posts animate-on-scroll">
				<div class="db-container">
					<h3 class="db-related-posts__title"><?php esc_html_e( 'Related Insights', 'digitalbridge' ); ?></h3>
					<div class="db-blog-archive__grid">
						<?php while ( $related_query->have_posts() ) : $related_query->the_post(); ?>
							<article class="db-blog-card">
								<div class="db-blog-card__image-wrapper">
									<?php if ( has_post_thumbnail() ) : ?>
										<a href="<?php the_permalink(); ?>">
											<?php the_post_thumbnail( 'db-card', array( 'class' => 'db-blog-card__image' ) ); ?>
										</a>
									<?php endif; ?>
								</div>
								<div class="db-blog-card__content">
									<h4 class="db-blog-card__title">
										<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
									</h4>
									<div class="db-blog-card__meta">
										<span><?php echo get_the_date(); ?></span>
									</div>
								</div>
							</article>
						<?php endwhile; wp_reset_postdata(); ?>
					</div>
				</div>
			</section>
		<?php endif; ?>

	<?php endwhile; // End of the loop. ?>
</main>
<?php
get_footer();
