<?php
/**
 * Single Process Step Template
 *
 * @package DigitalBridge
 */
get_header(); ?>

<main id="primary" class="site-main" tabindex="-1">
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'db-process-step-single' ); ?>>
		<div class="db-process-step-single__inner">
			<?php
			$number = get_post_meta( get_the_ID(), '_db_process_number', true );
			if ( $number ) : ?>
				<span class="db-process-step-single__number"><?php echo esc_html( $number ); ?></span>
			<?php endif; ?>
			<?php the_title( '<h1 class="db-process-step-single__title">', '</h1>' ); ?>
			<div class="db-process-step-single__content">
				<?php the_content(); ?>
			</div>
		</div>
	</article>
</main>

<?php get_footer(); ?>
