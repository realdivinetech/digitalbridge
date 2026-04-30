<?php
/**
 * Single Resource Template
 *
 * @package DigitalBridge
 */
get_header(); ?>

<main id="primary" class="site-main" tabindex="-1">
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'db-resource-single' ); ?>>
		<?php if ( has_post_thumbnail() ) : ?>
			<div class="db-resource-single__cover">
				<?php the_post_thumbnail( 'large' ); ?>
			</div>
		<?php endif; ?>
		<header class="db-resource-single__header">
			<?php the_title( '<h1 class="db-resource-single__title">', '</h1>' ); ?>
			<?php
			$type = get_post_meta( get_the_ID(), '_db_resource_type', true );
			$category = get_post_meta( get_the_ID(), '_db_resource_category', true );
			$filesize = get_post_meta( get_the_ID(), '_db_resource_filesize', true );
			?>
			<div class="db-resource-single__meta">
				<?php if ( $type ) : ?>
					<span class="db-resource-single__type"><?php echo esc_html( $type ); ?></span>
				<?php endif; ?>
				<?php if ( $category ) : ?>
					<span class="db-resource-single__category"><?php echo esc_html( $category ); ?></span>
				<?php endif; ?>
				<?php if ( $filesize ) : ?>
					<span class="db-resource-single__filesize"><?php echo esc_html( $filesize ); ?></span>
				<?php endif; ?>
			</div>
		</header>
		<div class="db-resource-single__content">
			<?php the_content(); ?>
		</div>
	</article>
</main>

<?php get_footer(); ?>
