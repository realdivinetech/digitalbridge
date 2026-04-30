<?php get_header(); ?>
<main id="primary" class="site-main" tabindex="-1">
	<?php while ( have_posts() ) : the_post(); ?>
		<article class="db-page-content">
			<div class="db-container">
				<div class="db-page-content__inner">
					<?php the_content(); ?>
				</div>
			</div>
		</article>
	<?php endwhile; ?>
</main>
<?php get_footer();
