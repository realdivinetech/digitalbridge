<?php
/**
 * Archive Template for Process Steps
 *
 * @package DigitalBridge
 */
get_header(); ?>

<main id="primary" class="site-main" tabindex="-1">
	<header class="page-header">
		<?php the_archive_title( '<h1 class="page-title">', '</h1>' ); ?>
	</header>

	<div class="db-process-steps">
		<?php if ( have_posts() ) : ?>
			<?php while ( have_posts() ) : the_post(); ?>
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'db-process-step-card' ); ?>>
					<?php
					$number = get_post_meta( get_the_ID(), '_db_process_number', true );
					if ( $number ) : ?>
						<span class="db-process-step-card__number"><?php echo esc_html( $number ); ?></span>
					<?php endif; ?>
					<header class="db-process-step-card__header">
						<?php the_title( '<h2 class="db-process-step-card__title">', '</h2>' ); ?>
					</header>
					<div class="db-process-step-card__content">
						<?php the_excerpt(); ?>
					</div>
				</article>
			<?php endwhile; ?>
		<?php else : ?>
			<p><?php esc_html_e( 'No process steps found.', 'digitalbridge' ); ?></p>
		<?php endif; ?>
	</div>
</main>

<?php get_footer(); ?>
