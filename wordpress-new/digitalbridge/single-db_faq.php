<?php
/**
 * Single FAQ Template
 *
 * @package DigitalBridge
 */
get_header(); ?>

<main id="primary" class="site-main" tabindex="-1">
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'db-faq-single' ); ?>>
		<div class="db-faq-single__inner">
			<?php the_title( '<h1 class="db-faq-single__question">', '</h1>' ); ?>
			<div class="db-faq-single__answer">
				<?php
				$answer = get_post_meta( get_the_ID(), '_db_faq_answer', true );
				if ( $answer ) {
					echo wp_kses_post( wpautop( $answer ) );
				} else {
					the_content();
				}
				?>
			</div>
		</div>
	</article>
</main>

<?php get_footer(); ?>
