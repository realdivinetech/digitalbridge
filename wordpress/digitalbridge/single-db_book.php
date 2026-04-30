<?php
/**
 * Single Book Template
 *
 * @package DigitalBridge
 */
get_header(); ?>

<main id="primary" class="site-main" tabindex="-1">
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'db-book-single' ); ?>>
		<div class="db-book-single__inner">
			<?php if ( has_post_thumbnail() ) : ?>
				<div class="db-book-single__cover">
					<?php the_post_thumbnail( 'large' ); ?>
				</div>
			<?php endif; ?>
			<div class="db-book-single__info">
				<?php the_title( '<h1 class="db-book-single__title">', '</h1>' ); ?>
				<?php
				$category = get_post_meta( get_the_ID(), '_db_book_category', true );
				$book_id = get_post_meta( get_the_ID(), '_db_book_id', true );
				?>
				<?php if ( $category ) : ?>
					<p class="db-book-single__category"><?php echo esc_html( $category ); ?></p>
				<?php endif; ?>
				<?php if ( $book_id ) : ?>
					<p class="db-book-single__sku"><?php echo esc_html( $book_id ); ?></p>
				<?php endif; ?>
				<div class="db-book-single__excerpt">
					<?php the_excerpt(); ?>
				</div>
			</div>
		</div>
	</article>
</main>

<?php get_footer(); ?>
