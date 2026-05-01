<?php
/**
 * Archive Template for Roadmap Items
 *
 * @package DigitalBridge
 */
get_header(); ?>

<main id="primary" class="site-main" tabindex="-1">
	<header class="page-header">
		<?php the_archive_title( '<h1 class="page-title">', '</h1>' ); ?>
	</header>

	<div class="db-roadmap-timeline">
		<?php if ( have_posts() ) : ?>
			<?php while ( have_posts() ) : the_post(); ?>
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'db-roadmap-item-card' ); ?>>
					<header class="db-roadmap-item-card__header">
						<?php the_title( '<h2 class="db-roadmap-item-card__title">', '</h2>' ); ?>
					</header>
					<div class="db-roadmap-item-card__content">
						<?php the_excerpt(); ?>
					</div>
				</article>
			<?php endwhile; ?>
		<?php else : ?>
			<p><?php esc_html_e( 'No roadmap items found.', 'digitalbridge' ); ?></p>
		<?php endif; ?>
	</div>
</main>

<?php get_footer(); ?>
