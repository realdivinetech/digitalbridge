<?php get_header(); ?>
<main id="primary" class="site-main" tabindex="-1">
	<?php get_template_part( 'template-parts/global/page-header', null, array( 'caption' => __( 'Search Results', 'digitalbridge' ), 'title' => sprintf( __( 'Results for "%s"', 'digitalbridge' ), esc_html( get_search_query() ) ) ) ); ?>
	<section class="db-blog-preview"><div class="db-container"><div class="db-blog-preview__grid">
		<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
			<article class="db-blog-preview__card">
				<div class="db-blog-preview__card-image"><?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'db-card' ); } ?></div>
				<div class="db-blog-preview__card-body"><h3 class="db-blog-preview__card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3></div>
			</article>
		<?php endwhile; else : ?>
			<p style="text-align:center;padding:4rem 0;"><?php esc_html_e( 'No results found. Try a different search.', 'digitalbridge' ); ?></p>
		<?php endif; ?>
	</div></div></section>
</main>
<?php get_footer();
