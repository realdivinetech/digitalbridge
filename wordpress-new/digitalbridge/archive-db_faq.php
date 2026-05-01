<?php
/**
 * Archive Template for FAQs
 *
 * @package DigitalBridge
 */
get_header(); ?>

<main id="primary" class="site-main" tabindex="-1">
	<header class="page-header">
		<?php the_archive_title( '<h1 class="page-title">', '</h1>' ); ?>
	</header>

	<div class="db-faq-list">
		<?php if ( have_posts() ) : ?>
			<?php while ( have_posts() ) : the_post(); ?>
				<details class="db-faq-item" id="post-<?php the_ID(); ?>">
					<summary class="db-faq-item__question">
						<?php the_title(); ?>
					</summary>
					<div class="db-faq-item__answer">
						<?php
						$answer = get_post_meta( get_the_ID(), '_db_faq_answer', true );
						if ( $answer ) {
							echo wp_kses_post( wpautop( $answer ) );
						} else {
							the_content();
						}
						?>
					</div>
				</details>
			<?php endwhile; ?>
		<?php else : ?>
			<p><?php esc_html_e( 'No FAQs found.', 'digitalbridge' ); ?></p>
		<?php endif; ?>
	</div>
</main>

<?php get_footer(); ?>
