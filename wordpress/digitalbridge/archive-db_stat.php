<?php
/**
 * Archive Template for Stats
 *
 * @package DigitalBridge
 */
get_header(); ?>

<main id="primary" class="site-main" tabindex="-1">
	<header class="page-header">
		<?php the_archive_title( '<h1 class="page-title">', '</h1>' ); ?>
	</header>

	<div class="db-stats-grid">
		<?php if ( have_posts() ) : ?>
			<?php while ( have_posts() ) : the_post(); ?>
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'db-stat-card' ); ?>>
					<?php
					$value = get_post_meta( get_the_ID(), '_db_stat_value', true );
					$suffix = get_post_meta( get_the_ID(), '_db_stat_suffix', true );
					$desc = get_post_meta( get_the_ID(), '_db_stat_desc', true );
					?>
					<div class="db-stat-card__value">
						<?php echo esc_html( $value ); ?><?php echo esc_html( $suffix ); ?>
					</div>
					<?php the_title( '<h2 class="db-stat-card__title">', '</h2>' ); ?>
					<?php if ( $desc ) : ?>
						<p class="db-stat-card__desc"><?php echo esc_html( $desc ); ?></p>
					<?php endif; ?>
				</article>
			<?php endwhile; ?>
		<?php else : ?>
			<p><?php esc_html_e( 'No stats found.', 'digitalbridge' ); ?></p>
		<?php endif; ?>
	</div>
</main>

<?php get_footer(); ?>
