<?php
/**
 * Single Feature Template
 *
 * @package DigitalBridge
 */
get_header(); ?>

<main id="primary" class="site-main" tabindex="-1">
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'db-feature-single' ); ?>>
		<header class="db-feature-single__header">
			<?php the_title( '<h1 class="db-feature-single__title">', '</h1>' ); ?>
		</header>
		<div class="db-feature-single__content">
			<?php the_content(); ?>
		</div>
	</article>
</main>

<?php get_footer(); ?>
