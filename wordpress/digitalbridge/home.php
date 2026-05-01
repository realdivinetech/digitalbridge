<?php
/**
 * Blog Archive / Posts Page
 * Magazine-style layout with featured hero post + card grid
 *
 * @package DigitalBridge
 */

get_header();

/* Get all categories for filter pills */
$categories = get_categories( array( 'hide_empty' => true ) );
$current_cat = is_category() ? get_queried_object_id() : 0;
?>
<main id="primary" class="site-main" tabindex="-1">
	<?php get_template_part( 'template-parts/global/page-header', null, array(
		'caption'  => __( 'Editorial', 'digitalbridge' ),
		'title'    => __( 'Digital <span style="color:var(--color-primary);font-style:italic;">Insights.</span>', 'digitalbridge' ),
		'subtitle' => __( 'Exploring the intersection of technology, education, and publishing excellence.', 'digitalbridge' )
	) ); ?>

	<div class="db-blog-archive">
		<div class="db-container">

			<?php if ( ! empty( $categories ) && count( $categories ) > 1 ) : ?>
			<div class="db-blog-filters animate-on-scroll animate-fade-in">
				<a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ?: home_url( '/insights/' ) ); ?>"
				   class="db-blog-filter-pill <?php echo ! $current_cat ? 'active' : ''; ?>">
					<?php esc_html_e( 'All', 'digitalbridge' ); ?>
				</a>
				<?php foreach ( $categories as $cat ) : ?>
					<a href="<?php echo esc_url( get_category_link( $cat ) ); ?>"
					   class="db-blog-filter-pill <?php echo $current_cat === $cat->term_id ? 'active' : ''; ?>">
						<?php echo esc_html( $cat->name ); ?>
					</a>
				<?php endforeach; ?>
			</div>
			<?php endif; ?>

			<?php if ( have_posts() ) : ?>

				<?php
				/* ---- Featured / Hero Post (first sticky or first post) ---- */
				$featured_shown = false;
				$sticky_ids = get_option( 'sticky_posts' );

				if ( ! is_paged() && ! is_category() ) :
					/* Try sticky post first */
					if ( ! empty( $sticky_ids ) ) {
						$sticky_q = new WP_Query( array(
							'post__in'            => $sticky_ids,
							'posts_per_page'      => 1,
							'ignore_sticky_posts' => 1,
						) );
						if ( $sticky_q->have_posts() ) {
							$sticky_q->the_post();
							$featured_shown = get_the_ID();
							?>
							<article class="db-blog-hero animate-on-scroll animate-fade-in-up" id="featured-post-<?php the_ID(); ?>">
								<div class="db-blog-hero__image">
									<?php if ( has_post_thumbnail() ) : ?>
										<a href="<?php the_permalink(); ?>">
											<?php the_post_thumbnail( 'db-featured', array( 'class' => 'db-blog-hero__img' ) ); ?>
										</a>
									<?php else : ?>
										<a href="<?php the_permalink(); ?>" class="db-blog-hero__placeholder"></a>
									<?php endif; ?>
									<span class="db-blog-card__badge db-blog-card__badge--featured">
										<?php esc_html_e( 'Featured', 'digitalbridge' ); ?>
									</span>
								</div>
								<div class="db-blog-hero__content">
									<div class="db-blog-card__meta">
										<?php $cats = get_the_category(); if ( ! empty( $cats ) ) : ?>
											<a href="<?php echo esc_url( get_category_link( $cats[0] ) ); ?>" class="db-blog-card__cat"><?php echo esc_html( $cats[0]->name ); ?></a>
											<span>&bull;</span>
										<?php endif; ?>
										<span><?php echo get_the_date(); ?></span>
										<span>&bull;</span>
										<span><?php digitalbridge_reading_time(); ?></span>
									</div>
									<h2 class="db-blog-hero__title">
										<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
									</h2>
									<p class="db-blog-hero__excerpt"><?php echo wp_trim_words( get_the_excerpt(), 35 ); ?></p>
									<div class="db-blog-hero__author">
										<?php echo get_avatar( get_the_author_meta( 'ID' ), 40, '', '', array( 'class' => 'db-blog-hero__avatar' ) ); ?>
										<div>
											<span class="db-blog-hero__author-name"><?php the_author(); ?></span>
											<span class="db-blog-hero__author-role"><?php esc_html_e( 'Author', 'digitalbridge' ); ?></span>
										</div>
									</div>
									<a href="<?php the_permalink(); ?>" class="pill-button db-blog-hero__cta"><?php esc_html_e( 'Read Article', 'digitalbridge' ); ?> &rarr;</a>
								</div>
							</article>
							<?php
							wp_reset_postdata();
						}
					}

					/* Fallback: use first post in main loop as featured */
					if ( ! $featured_shown ) {
						the_post();
						$featured_shown = get_the_ID();
						?>
						<article class="db-blog-hero animate-on-scroll animate-fade-in-up" id="featured-post-<?php the_ID(); ?>">
							<div class="db-blog-hero__image">
								<?php if ( has_post_thumbnail() ) : ?>
									<a href="<?php the_permalink(); ?>">
										<?php the_post_thumbnail( 'db-featured', array( 'class' => 'db-blog-hero__img' ) ); ?>
									</a>
								<?php else : ?>
									<a href="<?php the_permalink(); ?>" class="db-blog-hero__placeholder"></a>
								<?php endif; ?>
							</div>
							<div class="db-blog-hero__content">
								<div class="db-blog-card__meta">
									<?php $cats = get_the_category(); if ( ! empty( $cats ) ) : ?>
										<a href="<?php echo esc_url( get_category_link( $cats[0] ) ); ?>" class="db-blog-card__cat"><?php echo esc_html( $cats[0]->name ); ?></a>
										<span>&bull;</span>
									<?php endif; ?>
									<span><?php echo get_the_date(); ?></span>
									<span>&bull;</span>
									<span><?php digitalbridge_reading_time(); ?></span>
								</div>
								<h2 class="db-blog-hero__title">
									<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
								</h2>
								<p class="db-blog-hero__excerpt"><?php echo wp_trim_words( get_the_excerpt(), 35 ); ?></p>
								<a href="<?php the_permalink(); ?>" class="pill-button db-blog-hero__cta"><?php esc_html_e( 'Read Article', 'digitalbridge' ); ?> &rarr;</a>
							</div>
						</article>
						<?php
					}
				endif; // !is_paged
				?>

				<div class="db-blog-archive__grid">
					<?php while ( have_posts() ) : the_post();
						/* Skip featured post if already shown */
						if ( $featured_shown && get_the_ID() === $featured_shown ) continue;
					?>
					<article <?php post_class( 'db-blog-card animate-on-scroll animate-fade-in-up' ); ?> id="post-card-<?php the_ID(); ?>">
						<div class="db-blog-card__image-wrapper">
							<?php if ( has_post_thumbnail() ) : ?>
								<a href="<?php the_permalink(); ?>">
									<?php the_post_thumbnail( 'db-card', array( 'class' => 'db-blog-card__image', 'loading' => 'lazy' ) ); ?>
								</a>
							<?php else : ?>
								<a href="<?php the_permalink(); ?>" class="db-blog-card__placeholder"></a>
							<?php endif; ?>
							<span class="db-blog-card__badge">
								<?php $cats = get_the_category(); echo ! empty( $cats ) ? esc_html( $cats[0]->name ) : esc_html__( 'Insight', 'digitalbridge' ); ?>
							</span>
						</div>

						<div class="db-blog-card__content">
							<div class="db-blog-card__meta">
								<span><?php echo get_the_date(); ?></span>
								<span>&bull;</span>
								<span><?php digitalbridge_reading_time(); ?></span>
							</div>

							<h3 class="db-blog-card__title">
								<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
							</h3>

							<p class="db-blog-card__excerpt">
								<?php echo wp_trim_words( get_the_excerpt(), 18 ); ?>
							</p>

							<div class="db-blog-card__footer">
								<div class="db-blog-card__author">
									<?php echo get_avatar( get_the_author_meta( 'ID' ), 28, '', '', array( 'class' => 'db-blog-card__avatar' ) ); ?>
									<span class="db-blog-card__author-name"><?php the_author(); ?></span>
								</div>
								<a href="<?php the_permalink(); ?>" class="db-blog-card__link" aria-label="<?php echo esc_attr( sprintf( __( 'Read %s', 'digitalbridge' ), get_the_title() ) ); ?>">&rarr;</a>
							</div>
						</div>
					</article>
					<?php endwhile; ?>
				</div>

				<nav class="db-pagination animate-on-scroll" aria-label="<?php esc_attr_e( 'Blog pagination', 'digitalbridge' ); ?>">
					<?php
					echo paginate_links( array(
						'prev_text' => '<span class="db-pagination__arrow">&larr;</span> <span>' . esc_html__( 'Newer', 'digitalbridge' ) . '</span>',
						'next_text' => '<span>' . esc_html__( 'Older', 'digitalbridge' ) . '</span> <span class="db-pagination__arrow">&rarr;</span>',
						'type'      => 'list',
					) );
					?>
				</nav>

			<?php else : ?>
				<div class="db-blog-empty">
					<div class="db-blog-empty__icon">📝</div>
					<h3><?php esc_html_e( 'No articles yet', 'digitalbridge' ); ?></h3>
					<p><?php esc_html_e( 'Check back soon — we are preparing thoughtful insights on technology, education, and publishing.', 'digitalbridge' ); ?></p>
				</div>
			<?php endif; ?>
		</div>
	</div>
</main>
<?php get_footer();
