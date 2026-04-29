<?php
/**
 * Single Roadmap Item Template
 *
 * @package DigitalBridge
 */
get_header(); ?>

<main id="primary" class="site-main">
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'db-roadmap-item-single' ); ?>>
		<header class="db-roadmap-item-single__header">
			<?php the_title( '<h1 class="db-roadmap-item-single__title">', '</h1>' ); ?>
		</header>
		<div class="db-roadmap-item-single__content">
			<?php the_content(); ?>
		</div>
	</article>
</main>

<?php get_footer(); ?>
