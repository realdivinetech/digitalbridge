<?php
/**
 * Archive Template for Team Members
 *
 * @package DigitalBridge
 */
get_header(); ?>

<main id="primary" class="site-main" tabindex="-1">
	<header class="page-header">
		<?php the_archive_title( '<h1 class="page-title">', '</h1>' ); ?>
	</header>

	<div class="db-team-grid">
		<?php if ( have_posts() ) : ?>
			<?php while ( have_posts() ) : the_post(); ?>
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'db-team-card' ); ?>>
					<?php if ( has_post_thumbnail() ) : ?>
						<a href="<?php the_permalink(); ?>" class="db-team-card__image">
							<?php the_post_thumbnail( 'medium', array( 'loading' => 'lazy', 'decoding' => 'async', 'sizes' => '(max-width: 600px) 100vw, (max-width: 1024px) 33vw, 25vw' ) ); ?>
						</a>
					<?php endif; ?>
					<header class="db-team-card__header">
						<?php the_title( '<h2 class="db-team-card__name"><a href="' . esc_url( get_permalink() ) . '">', '</a></h2>' ); ?>
						<?php
						$role = get_post_meta( get_the_ID(), '_db_team_role', true );
						if ( $role ) : ?>
							<p class="db-team-card__role"><?php echo esc_html( $role ); ?></p>
						<?php endif; ?>
					</header>
				</article>
			<?php endwhile; ?>
		<?php else : ?>
			<p><?php esc_html_e( 'No team members found.', 'digitalbridge' ); ?></p>
		<?php endif; ?>
	</div>
</main>

<?php get_footer(); ?>
