<?php
/**
 * The Template for displaying single Service posts
 *
 * @package DigitalBridge
 */
get_header(); ?>

<main id="primary" class="site-main" tabindex="-1">
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'db-service-single' ); ?>>
		<?php if ( has_post_thumbnail() ) : ?>
			<div class="db-service-single__image">
				<?php the_post_thumbnail( 'large' ); ?>
			</div>
		<?php endif; ?>

		<header class="db-service-single__header">
			<?php the_title( '<h1 class="db-service-single__title">', '</h1>' ); ?>
		</header>

		<div class="db-service-single__content">
			<?php the_content(); ?>
		</div>
	</article>
</main>

<?php get_footer(); ?>
