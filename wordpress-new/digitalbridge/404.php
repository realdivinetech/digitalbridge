<?php get_header(); ?>
<main id="primary" class="site-main" tabindex="-1">
	<div class="db-404">
		<div class="db-container">
			<div class="db-404__inner animate-on-scroll animate-fade-in-scale">
				<div class="db-404__orb"></div>
				<span class="db-404__code">404</span>
				<h1 class="db-404__title"><?php esc_html_e( 'Page Not Found', 'digitalbridge' ); ?></h1>
				<p class="db-404__desc"><?php esc_html_e( 'The page you are looking for may have been removed, had its name changed, or is temporarily unavailable.', 'digitalbridge' ); ?></p>
				<div class="db-404__actions">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="pill-button db-404__btn-primary"><?php esc_html_e( 'Back to Home', 'digitalbridge' ); ?></a>
					<a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="pill-button db-404__btn-secondary"><?php esc_html_e( 'Contact Us', 'digitalbridge' ); ?></a>
				</div>
			</div>
		</div>
	</div>
</main>
<?php get_footer();
