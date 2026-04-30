<?php
/**
 * Archive Template for Books
 *
 * @package DigitalBridge
 */
get_header(); ?>

<main id="primary" class="site-main" tabindex="-1">
	<header class="page-header">
		<?php the_archive_title( '<h1 class="page-title">', '</h1>' ); ?>
	</header>

	<div class="db-books-grid">
		<?php if ( have_posts() ) : ?>
			<?php while ( have_posts() ) : the_post(); ?>
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'db-book-card' ); ?>>
					<?php if ( has_post_thumbnail() ) : ?>
						<a href="<?php the_permalink(); ?>" class="db-book-card__cover">
							<?php the_post_thumbnail( 'medium', array( 'loading' => 'lazy', 'decoding' => 'async', 'sizes' => '(max-width: 600px) 100vw, (max-width: 1024px) 33vw, 25vw' ) ); ?>
						</a>
					<?php endif; ?>
					<header class="db-book-card__header">
						<?php the_title( '<h2 class="db-book-card__title"><a href="' . esc_url( get_permalink() ) . '">', '</a></h2>' ); ?>
						<?php
						$category = get_post_meta( get_the_ID(), '_db_book_category', true );
						if ( $category ) : ?>
							<p class="db-book-card__category"><?php echo esc_html( $category ); ?></p>
						<?php endif; ?>
					</header>
				</article>
			<?php endwhile; ?>
		<?php else : ?>
			<p><?php esc_html_e( 'No books found.', 'digitalbridge' ); ?></p>
		<?php endif; ?>
	</div>
</main>

<?php get_footer(); ?>
