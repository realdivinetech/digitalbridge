<?php get_header(); ?>
<main id="primary" class="site-main" tabindex="-1">
	<div class="db-container">
		<?php digitalbridge_the_breadcrumbs(); ?>
		<?php while ( have_posts() ) : the_post(); ?>
			<article class="db-single-post">
				<header class="db-single-post__header">
					<?php if ( has_post_thumbnail() ) : ?><div class="db-single-post__image"><?php the_post_thumbnail( 'db-featured' ); ?></div><?php endif; ?>
					<span class="caption-mono"><?php $cats = get_the_category(); echo !empty($cats) ? esc_html($cats[0]->name) : ''; ?></span>
					<h1 class="db-single-post__title"><?php the_title(); ?></h1>
					<div class="db-single-post__meta"><span><?php echo esc_html( get_the_date( 'F j, Y' ) ); ?></span><span><?php echo esc_html( get_the_author() ); ?></span></div>
				</header>
				<div class="db-single-post__content"><?php the_content(); ?></div>
			</article>
		<?php endwhile; ?>
	</div>
</main>
<?php get_footer();
