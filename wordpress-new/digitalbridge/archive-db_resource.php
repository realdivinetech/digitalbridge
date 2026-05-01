<?php
/**
 * Archive Template for Resources
 *
 * @package DigitalBridge
 */
get_header(); ?>

<main id="primary" class="site-main" tabindex="-1">
	<header class="page-header">
		<?php the_archive_title( '<h1 class="page-title">', '</h1>' ); ?>
	</header>

	<div class="db-resources-grid">
		<?php if ( have_posts() ) : ?>
			<?php while ( have_posts() ) : the_post(); ?>
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'db-resource-card' ); ?>>
					<?php if ( has_post_thumbnail() ) : ?>
						<a href="<?php the_permalink(); ?>" class="db-resource-card__cover">
							<?php the_post_thumbnail( 'medium', array( 'loading' => 'lazy', 'decoding' => 'async', 'sizes' => '(max-width: 600px) 100vw, (max-width: 1024px) 33vw, 25vw' ) ); ?>
						</a>
					<?php endif; ?>
					<header class="db-resource-card__header">
						<?php the_title( '<h2 class="db-resource-card__title"><a href="' . esc_url( get_permalink() ) . '">', '</a></h2>' ); ?>
						<?php
						$type = get_post_meta( get_the_ID(), '_db_resource_type', true );
						$category = get_post_meta( get_the_ID(), '_db_resource_category', true );
						?>
						<div class="db-resource-card__meta">
							<?php if ( $type ) : ?><span class="db-resource-card__type"><?php echo esc_html( $type ); ?></span><?php endif; ?>
							<?php if ( $category ) : ?><span class="db-resource-card__category"><?php echo esc_html( $category ); ?></span><?php endif; ?>
						</div>
					</header>
				</article>
			<?php endwhile; ?>
		<?php else : ?>
			<p><?php esc_html_e( 'No resources found.', 'digitalbridge' ); ?></p>
		<?php endif; ?>
	</div>
</main>

<?php get_footer(); ?>
