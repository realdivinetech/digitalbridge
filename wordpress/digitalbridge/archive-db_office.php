<?php
/**
 * Archive Template for Offices
 *
 * @package DigitalBridge
 */
get_header(); ?>

<main id="primary" class="site-main" tabindex="-1">
	<header class="page-header">
		<?php the_archive_title( '<h1 class="page-title">', '</h1>' ); ?>
	</header>

	<div class="db-offices-grid">
		<?php if ( have_posts() ) : ?>
			<?php while ( have_posts() ) : the_post(); ?>
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'db-office-card' ); ?>>
					<?php the_title( '<h2 class="db-office-card__name">', '</h2>' ); ?>
					<dl class="db-office-card__details">
						<?php
						$region = get_post_meta( get_the_ID(), '_db_office_region', true );
						$address = get_post_meta( get_the_ID(), '_db_office_address', true );
						$email = get_post_meta( get_the_ID(), '_db_office_email', true );
						if ( $region ) : ?>
							<dt><?php esc_html_e( 'Region', 'digitalbridge' ); ?></dt>
							<dd><?php echo esc_html( $region ); ?></dd>
						<?php endif; ?>
						<?php if ( $address ) : ?>
							<dt><?php esc_html_e( 'Address', 'digitalbridge' ); ?></dt>
							<dd><?php echo esc_html( $address ); ?></dd>
						<?php endif; ?>
						<?php if ( $email ) : ?>
							<dt><?php esc_html_e( 'Email', 'digitalbridge' ); ?></dt>
							<dd><a href="<?php echo esc_url( 'mailto:' . $email ); ?>"><?php echo esc_html( $email ); ?></a></dd>
						<?php endif; ?>
					</dl>
				</article>
			<?php endwhile; ?>
		<?php else : ?>
			<p><?php esc_html_e( 'No offices found.', 'digitalbridge' ); ?></p>
		<?php endif; ?>
	</div>
</main>

<?php get_footer(); ?>
