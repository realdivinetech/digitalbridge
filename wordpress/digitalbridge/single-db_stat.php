<?php
/**
 * Single Stat Template
 *
 * @package DigitalBridge
 */
get_header(); ?>

<main id="primary" class="site-main" tabindex="-1">
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'db-stat-single' ); ?>>
		<div class="db-stat-single__inner">
			<?php
			$value = get_post_meta( get_the_ID(), '_db_stat_value', true );
			$suffix = get_post_meta( get_the_ID(), '_db_stat_suffix', true );
			$desc = get_post_meta( get_the_ID(), '_db_stat_desc', true );
			?>
			<div class="db-stat-single__value">
				<?php echo esc_html( $value ); ?><?php echo esc_html( $suffix ); ?>
			</div>
			<?php the_title( '<h2 class="db-stat-single__title">', '</h2>' ); ?>
			<?php if ( $desc ) : ?>
				<p class="db-stat-single__desc"><?php echo esc_html( $desc ); ?></p>
			<?php endif; ?>
		</div>
	</article>
</main>

<?php get_footer(); ?>
