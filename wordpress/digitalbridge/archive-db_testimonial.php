<?php
/**
 * Archive Template for Testimonials
 *
 * @package DigitalBridge
 */
get_header(); ?>

<main id="primary" class="site-main" tabindex="-1">
	<header class="page-header">
		<?php the_archive_title( '<h1 class="page-title">', '</h1>' ); ?>
	</header>

	<div class="db-testimonials-grid">
		<?php if ( have_posts() ) : ?>
			<?php while ( have_posts() ) : the_post(); ?>
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'db-testimonial-card' ); ?>>
					<?php the_title( '<h2 class="db-testimonial-card__author">', '</h2>' ); ?>
					<blockquote class="db-testimonial-card__quote">
						<?php
						$quote = get_post_meta( get_the_ID(), '_db_testimonial_quote', true );
						if ( $quote ) {
							echo wp_kses_post( wpautop( $quote ) );
						} else {
							the_excerpt();
						}
						?>
					</blockquote>
					<?php
					$role = get_post_meta( get_the_ID(), '_db_testimonial_role', true );
					if ( $role ) : ?>
						<cite class="db-testimonial-card__role"><?php echo esc_html( $role ); ?></cite>
					<?php endif; ?>
				</article>
			<?php endwhile; ?>
		<?php else : ?>
			<p><?php esc_html_e( 'No testimonials found.', 'digitalbridge' ); ?></p>
		<?php endif; ?>
	</div>
</main>

<?php get_footer(); ?>
