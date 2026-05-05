<?php
/**
 * Newsletter Section Template Part
 *
 * @package DigitalBridge
 */

$heading = get_theme_mod( 'digitalbridge_newsletter_heading', __( 'Stay at the Forefront of Education', 'digitalbridge' ) );
$desc    = get_theme_mod( 'digitalbridge_newsletter_desc', __( 'Weekly insights delivered directly to your inbox. No fluff, just results of our ongoing research.', 'digitalbridge' ) );
$subtext = get_theme_mod( 'digitalbridge_newsletter_subtext', __( 'Join 12,000+ educational leaders worldwide.', 'digitalbridge' ) );
?>
<section class="db-newsletter">
	<div class="db-container">
		<div class="db-newsletter__inner animate-on-scroll animate-fade-in-scale">
			<div class="db-newsletter__icon">
				<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
			</div>
			<h2 class="db-newsletter__title"><?php echo esc_html( $heading ); ?></h2>
			<p class="db-newsletter__desc"><?php echo esc_html( $desc ); ?></p>
			<form class="db-newsletter__form" id="newsletter-form" action="<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>" method="post">
				<input type="hidden" name="action" value="digitalbridge_newsletter_signup">
				<?php wp_nonce_field( 'digitalbridge_newsletter_nonce', 'newsletter_nonce' ); ?>
				<input type="hidden" name="db_form_started" value="<?php echo esc_attr( time() ); ?>">
				<div style="display:none;">
					<label for="newsletter-website"><?php esc_html_e( 'Website', 'digitalbridge' ); ?></label>
					<input type="text" id="newsletter-website" name="db_form_hp" tabindex="-1" autocomplete="off">
				</div>
				<input type="email" name="email" placeholder="<?php esc_attr_e( 'Enter your business email', 'digitalbridge' ); ?>" class="db-newsletter__input" required>
				<button type="submit" class="db-newsletter__btn"><?php esc_html_e( 'Subscribe Now', 'digitalbridge' ); ?></button>
			</form>
			<p class="db-newsletter__subtext"><?php echo esc_html( $subtext ); ?></p>
			<div class="db-newsletter__message" style="display:none;"></div>
		</div>
	</div>
</section>
