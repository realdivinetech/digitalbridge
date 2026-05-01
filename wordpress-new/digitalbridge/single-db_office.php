<?php
/**
 * Single Office Template
 *
 * @package DigitalBridge
 */
get_header(); ?>

<main id="primary" class="site-main" tabindex="-1">
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'db-office-single' ); ?>>
		<div class="db-office-single__inner">
			<?php the_title( '<h1 class="db-office-single__name">', '</h1>' ); ?>
			<?php
			$region = get_post_meta( get_the_ID(), '_db_office_region', true );
			$address = get_post_meta( get_the_ID(), '_db_office_address', true );
			$email = get_post_meta( get_the_ID(), '_db_office_email', true );
			?>
			<dl class="db-office-single__details">
				<?php if ( $region ) : ?>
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
		</div>
	</article>
</main>

<?php get_footer(); ?>
