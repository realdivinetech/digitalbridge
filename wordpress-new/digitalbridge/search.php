<?php get_header(); ?>
<main id="primary" class="site-main" tabindex="-1">
	<div class="db-container">
		<?php digitalbridge_the_breadcrumbs(); ?>
	</div>
	<?php get_template_part( 'template-parts/global/page-header', null, array( 'caption' => __( 'Search Results', 'digitalbridge' ), 'title' => sprintf( __( 'Results for "%s"', 'digitalbridge' ), esc_html( get_search_query() ) ) ) ); ?>
	<section class="db-blog-preview"><div class="db-container"><div class="db-blog-preview__grid">
		<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
			<article class="db-blog-preview__card">
				<div class="db-blog-preview__card-image"><?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'db-card', array( 'loading' => 'lazy', 'decoding' => 'async', 'sizes' => '(max-width: 600px) 100vw, (max-width: 1024px) 33vw, 25vw' ) ); } ?></div>
				<div class="db-blog-preview__card-body"><h3 class="db-blog-preview__card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3></div>
			</article>
		<?php endwhile; else : ?>
			<p style="text-align:center;padding:4rem 0;"><?php esc_html_e( 'No results found. Try a different search.', 'digitalbridge' ); ?></p>
		<?php endif; ?>
	</div>
	<?php
	the_posts_pagination( array(
		'mid_size'  => 2,
		'prev_text' => sprintf( '<span aria-hidden="true">&larr;</span> %s', __( 'Previous', 'digitalbridge' ) ),
		'next_text' => sprintf( '%s <span aria-hidden="true">&rarr;</span>', __( 'Next', 'digitalbridge' ) ),
		'before_page_number' => '<span class="screen-reader-text">' . __( 'Page', 'digitalbridge' ) . ' </span>',
	) );
	?>
	</div></section>
</main>
<?php get_footer();
