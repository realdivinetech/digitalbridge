<?php get_header(); ?>
<main id="primary" class="site-main" tabindex="-1">
	<?php while ( have_posts() ) : the_post(); ?>
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'db-single-post' ); ?>>
			<header class="db-single-post__header animate-on-scroll">
				<span class="caption-mono">
					<?php $cats = get_the_category(); echo !empty($cats) ? esc_html($cats[0]->name) : __( 'Insight', 'digitalbridge' ); ?>
				</span>
				
				<h1 class="db-single-post__title"><?php the_title(); ?></h1>
				
				<div class="db-blog-card__meta" style="justify-content: center;">
					<span><?php echo get_the_date(); ?></span>
					<span>&bull;</span>
					<span><?php echo get_the_author(); ?></span>
					<span>&bull;</span>
					<span><?php digitalbridge_reading_time(); ?></span>
				</div>

				<?php if ( has_post_thumbnail() ) : ?>
					<div class="db-single-post__image animate-on-scroll animate-delay-200">
						<?php the_post_thumbnail( 'db-featured' ); ?>
					</div>
				<?php endif; ?>
			</header>

			<div class="db-single-post__content animate-on-scroll animate-delay-400">
				<?php the_content(); ?>
			</div>

			<footer class="db-single-post__footer animate-on-scroll">
				<div class="db-single-post__tags">
					<?php the_tags( '<span class="tags-title">' . __( 'Tags:', 'digitalbridge' ) . '</span> ', ' ' ); ?>
				</div>
			</footer>
		</article>
		
		<?php get_template_part( 'template-parts/sections/blog-preview', null, array( 'title' => __( 'Related Insights', 'digitalbridge' ) ) ); ?>
	<?php endwhile; ?>
</main>
<?php get_footer();
