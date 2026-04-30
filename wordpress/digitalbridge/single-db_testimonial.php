<?php
/**
 * Single Testimonial Template
 *
 * @package DigitalBridge
 */
get_header(); ?>

<main id="primary" class="site-main" tabindex="-1">
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'db-testimonial-single' ); ?>>
		<div class="db-testimonial-single__inner">
			<?php the_title( '<h1 class="db-testimonial-single__author">', '</h1>' ); ?>
			<blockquote class="db-testimonial-single__quote">
				<?php
				$quote = get_post_meta( get_the_ID(), '_db_testimonial_quote', true );
				if ( $quote ) {
					echo wp_kses_post( wpautop( $quote ) );
				} else {
					the_content();
				}
				?>
			</blockquote>
			<?php
			$role = get_post_meta( get_the_ID(), '_db_testimonial_role', true );
			if ( $role ) : ?>
				<cite class="db-testimonial-single__role"><?php echo esc_html( $role ); ?></cite>
			<?php endif; ?>
		</div>
	</article>
</main>

<?php get_footer(); ?>
