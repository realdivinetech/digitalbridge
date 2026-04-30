<?php
/**
 * Single Case Study Template
 *
 * @package DigitalBridge
 */
get_header(); ?>

<main id="primary" class="site-main" tabindex="-1">
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'db-case-study-single' ); ?>>
		<?php if ( has_post_thumbnail() ) : ?>
			<div class="db-case-study-single__image">
				<?php the_post_thumbnail( 'large' ); ?>
			</div>
		<?php endif; ?>
		<header class="db-case-study-single__header">
			<?php the_title( '<h1 class="db-case-study-single__title">', '</h1>' ); ?>
		</header>
		<div class="db-case-study-single__content">
			<?php the_content(); ?>
		</div>
	</article>
</main>

<?php get_footer(); ?>
