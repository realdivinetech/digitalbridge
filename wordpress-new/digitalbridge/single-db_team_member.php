<?php
/**
 * Single Team Member Template
 *
 * @package DigitalBridge
 */
get_header(); ?>

<main id="primary" class="site-main" tabindex="-1">
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'db-team-single' ); ?>>
		<div class="db-team-single__inner">
			<?php if ( has_post_thumbnail() ) : ?>
				<div class="db-team-single__image">
					<?php the_post_thumbnail( 'large' ); ?>
				</div>
			<?php endif; ?>
			<div class="db-team-single__info">
				<?php the_title( '<h1 class="db-team-single__name">', '</h1>' ); ?>
				<?php
				$role = get_post_meta( get_the_ID(), '_db_team_role', true );
				if ( $role ) : ?>
					<p class="db-team-single__role"><?php echo esc_html( $role ); ?></p>
				<?php endif; ?>
				<div class="db-team-single__bio">
					<?php the_content(); ?>
				</div>
			</div>
		</div>
	</article>
</main>

<?php get_footer(); ?>
