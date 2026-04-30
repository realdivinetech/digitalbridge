<?php get_header(); ?>
<main id="primary" class="site-main" tabindex="-1">
	<?php get_template_part( 'template-parts/global/page-header', null, array( 
		'caption'  => __( 'Editorial', 'digitalbridge' ), 
		'title'    => __( 'Digital <span style="color:var(--color-primary);font-style:italic;">Insights.</span>', 'digitalbridge' ), 
		'subtitle' => __( 'Exploring the intersection of technology, education, and publishing excellence.', 'digitalbridge' ) 
	) ); ?>

	<div class="db-blog-archive">
		<div class="db-container">
			<div class="db-blog-archive__grid">
				<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
					<article class="db-blog-card animate-on-scroll">
						<div class="db-blog-card__image-wrapper">
							<?php if ( has_post_thumbnail() ) : ?>
								<?php the_post_thumbnail( 'db-card', array( 'class' => 'db-blog-card__image' ) ); ?>
							<?php endif; ?>
							<span class="db-blog-card__badge">
								<?php $cats = get_the_category(); echo !empty($cats) ? esc_html($cats[0]->name) : __( 'Insight', 'digitalbridge' ); ?>
							</span>
						</div>
						
						<div class="db-blog-card__content">
							<div class="db-blog-card__meta">
								<span><?php echo get_the_date(); ?></span>
								<span>&bull;</span>
								<span><?php digitalbridge_reading_time(); ?></span>
							</div>
							
							<h2 class="db-blog-card__title">
								<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
							</h2>
							
							<div class="db-blog-card__excerpt">
								<?php echo wp_trim_words( get_the_excerpt(), 20 ); ?>
							</div>
							
							<div class="db-blog-card__footer">
								<a href="<?php the_permalink(); ?>" class="db-blog-card__link"><?php _e( 'Read Article', 'digitalbridge' ); ?></a>
							</div>
						</div>
					</article>
				<?php endwhile; ?>
				<?php endif; ?>
			</div>

			<div class="pagination">
				<?php
				echo paginate_links( array(
					'prev_text' => '&larr;',
					'next_text' => '&rarr;',
				) );
				?>
			</div>
		</div>
	</div>
</main>
<?php get_footer();
