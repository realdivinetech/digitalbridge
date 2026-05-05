<?php
/**
 * Template part for the footer
 *
 * @package DigitalBridge
 */

$nav_items = array(
	array( 'name' => __( 'Home', 'digitalbridge' ),        'path' => '#hero' ),
	array( 'name' => __( 'Solutions', 'digitalbridge' ),   'path' => '#solutions' ),
	array( 'name' => __( 'Products', 'digitalbridge' ),    'path' => '#products' ),
	array( 'name' => __( 'Partnership', 'digitalbridge' ), 'path' => '#partnership' ),
	array( 'name' => __( 'About', 'digitalbridge' ),       'path' => '#about' ),
	array( 'name' => __( 'Contact', 'digitalbridge' ),     'path' => '#contact' ),
);

$solutions = explode("\n", get_theme_mod( 'digitalbridge_footer_solutions', "Digital Skills\nTrade & Vocational\nEntrepreneurship" ));

$footer_desc = get_theme_mod( 'digitalbridge_footer_description', __( 'The curriculum implementation brand of Ibadan Digital Academy. Making quality skills education accessible to every Nigerian student.', 'digitalbridge' ) );
$copyright = get_theme_mod( 'digitalbridge_footer_copyright', '&copy; ' . date('Y') . ' DigitalBridge. A brand of Ibadan Digital Academy.' );
$whatsapp = get_theme_mod( 'digitalbridge_contact_whatsapp', '' );

/* Get logos */
$footer_logo_url = get_theme_mod( 'digitalbridge_footer_logo' );
$site_icon_url = function_exists( 'has_site_icon' ) && has_site_icon() ? get_site_icon_url( 96 ) : '';
?>
<footer class="db-footer" role="contentinfo">
	<div class="db-container">
		<div class="db-footer__grid">
			<div>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="db-footer__brand">
					<div class="db-footer__logo-wrapper">
						<?php 
						if ( $footer_logo_url ) : ?>
							<img src="<?php echo esc_url( $footer_logo_url ); ?>" alt="<?php bloginfo( 'name' ); ?>" class="db-footer__logo-img">
						<?php elseif ( function_exists( 'has_custom_logo' ) && has_custom_logo() ) : ?>
							<?php 
							$custom_logo_id = get_theme_mod( 'custom_logo' );
						$logo = $custom_logo_id ? wp_get_attachment_image_src( $custom_logo_id , 'full' ) : false;
						if ( $logo ) : ?>
							<img src="<?php echo esc_url( $logo[0] ); ?>" alt="<?php bloginfo( 'name' ); ?>" class="db-footer__logo-img">
						<?php endif; ?>
					<?php elseif ( $site_icon_url ) : ?>
						<img src="<?php echo esc_url( $site_icon_url ); ?>" alt="<?php bloginfo( 'name' ); ?>" class="db-footer__logo-img">
						<?php else : ?>
							<div class="db-footer__logo"><?php echo esc_html( substr( get_bloginfo( 'name' ) ?: 'D', 0, 1 ) ); ?></div>
						<?php endif; ?>
					</div>
					<span class="db-footer__name">
						<?php 
						$footer_site_name = get_bloginfo( 'name' );
						if ( strpos( $footer_site_name, ' ' ) === false && preg_match( '/([a-z])([A-Z])/', $footer_site_name ) ) {
							$footer_site_name = preg_replace( '/([a-z])([A-Z])/', '$1 $2', $footer_site_name );
						}
						
						$footer_name_parts = explode( ' ', $footer_site_name );
						if ( count( $footer_name_parts ) > 1 ) {
							$footer_first = array_shift( $footer_name_parts );
							$footer_second = array_shift( $footer_name_parts );
							$footer_rem = implode( ' ', $footer_name_parts );
							echo esc_html( $footer_first ) . '<span>' . esc_html( $footer_second ) . '</span>';
							if ( $footer_rem ) {
								echo ' ' . esc_html( $footer_rem );
							}
						} else {
							echo esc_html( $footer_site_name );
						}
						?>
					</span>
				</a>
				<p class="db-footer__tagline"><?php echo esc_html( get_theme_mod( 'digitalbridge_footer_tagline', 'Beyond Books. Into Skills.' ) ); ?></p>
				<p class="db-footer__desc"><?php echo wp_kses_post( $footer_desc ); ?></p>
			</div>

			<div>
				<h4 class="db-footer__title"><?php esc_html_e( 'Navigation', 'digitalbridge' ); ?></h4>
				<ul class="db-footer__links">
					<?php foreach ( $nav_items as $item ) : ?>
						<li><a href="<?php echo esc_url( $item['path'] ); ?>"><?php echo esc_html( $item['name'] ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</div>

			<div>
				<h4 class="db-footer__title"><?php esc_html_e( 'Solutions', 'digitalbridge' ); ?></h4>
				<ul class="db-footer__links">
					<?php foreach ( $solutions as $sol ) : ?>
						<?php if (trim($sol)) : ?>
							<li><a href="#solutions"><?php echo esc_html( trim($sol) ); ?></a></li>
						<?php endif; ?>
					<?php endforeach; ?>
				</ul>
			</div>

			<div>
				<h4 class="db-footer__title"><?php esc_html_e( 'Newsletter', 'digitalbridge' ); ?></h4>
				<p class="db-footer__newsletter-text"><?php esc_html_e( 'Stay updated with our latest insights and publishing news.', 'digitalbridge' ); ?></p>
				<form id="newsletter-form" class="db-footer__newsletter-form" action="<?php echo esc_url( admin_url('admin-ajax.php?action=digitalbridge_newsletter_signup') ); ?>" method="post">
					<?php wp_nonce_field( 'digitalbridge_newsletter_nonce', 'newsletter_nonce' ); ?>
					<input type="hidden" name="db_form_started" value="<?php echo esc_attr( time() ); ?>">
					<div style="display:none;">
						<label for="footer-newsletter-website"><?php esc_html_e( 'Website', 'digitalbridge' ); ?></label>
						<input type="text" id="footer-newsletter-website" name="db_form_hp" tabindex="-1" autocomplete="off">
					</div>
					<label for="footer-newsletter-email" class="screen-reader-text"><?php esc_html_e( 'Email Address', 'digitalbridge' ); ?></label>
					<input type="email" id="footer-newsletter-email" name="email" placeholder="<?php esc_attr_e( 'Enter your email', 'digitalbridge' ); ?>" class="db-footer__newsletter-input" required>
					<button type="submit" class="db-footer__newsletter-btn"><?php esc_html_e( 'Subscribe', 'digitalbridge' ); ?></button>
				</form>
			</div>
		</div>

		<div class="db-footer__bottom">
			<div class="db-footer__bottom-left">
				<p class="db-footer__copyright"><?php echo wp_kses_post( $copyright ); ?></p>
				<div class="db-footer__social">
					<a href="<?php echo esc_url( get_theme_mod( 'digitalbridge_social_instagram', '#' ) ); ?>" class="db-footer__social-link" aria-label="<?php esc_attr_e( 'Follow us on Instagram', 'digitalbridge' ); ?>">
						<svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
					</a>
					<a href="<?php echo esc_url( get_theme_mod( 'digitalbridge_social_twitter', '#' ) ); ?>" class="db-footer__social-link" aria-label="<?php esc_attr_e( 'Follow us on Twitter', 'digitalbridge' ); ?>">
						<svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/></svg>
					</a>
					<a href="<?php echo esc_url( get_theme_mod( 'digitalbridge_social_linkedin', '#' ) ); ?>" class="db-footer__social-link" aria-label="<?php esc_attr_e( 'Follow us on LinkedIn', 'digitalbridge' ); ?>">
						<svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M4.98 3.5c0 1.381-1.11 2.5-2.48 2.5s-2.48-1.119-2.48-2.5c0-1.38 1.11-2.5 2.48-2.5s2.48 1.12 2.48 2.5zm.02 4.5h-5v16h5v-16zm7.982 0h-4.968v16h4.969v-8.399c0-4.67 6.029-5.052 6.029 0v8.399h4.988v-10.131c0-7.88-8.922-7.593-11.018-3.714v-2.155z"/></svg>
					</a>
					<?php if ( ! empty( $whatsapp ) ) : ?>
					<a href="https://wa.me/<?php echo esc_attr( preg_replace( '/[^0-9]/', '', $whatsapp ) ); ?>" class="db-footer__social-link" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Contact us on WhatsApp', 'digitalbridge' ); ?>" style="background: rgba(37, 211, 102, 0.1); color: #25D366;">
						<svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
					</a>
					<?php endif; ?>
				</div>
			</div>
			<div class="db-footer__legal">
				<a href="<?php echo esc_url( home_url( '/privacy' ) ); ?>" class="db-footer__legal-link"><?php esc_html_e( 'Privacy', 'digitalbridge' ); ?></a>
				<a href="<?php echo esc_url( home_url( '/terms' ) ); ?>" class="db-footer__legal-link"><?php esc_html_e( 'Terms', 'digitalbridge' ); ?></a>
			</div>
		</div>
	</div>
</footer>
