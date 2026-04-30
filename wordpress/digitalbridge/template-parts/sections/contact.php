<?php
/**
 * Contact Section Template Part
 *
 * @package DigitalBridge
 */

$email   = get_theme_mod( 'digitalbridge_contact_email', 'hello@digitalbridge.pub' );
$phone   = get_theme_mod( 'digitalbridge_contact_phone', '+234 800 DIGITAL' );
$address = get_theme_mod( 'digitalbridge_contact_address', __( 'Innovation District, Lagos, Nigeria', 'digitalbridge' ) );
$heading = get_theme_mod( 'digitalbridge_contact_heading', __( "Let's Build Better <br />Learning Together", 'digitalbridge' ) );
$desc    = get_theme_mod( 'digitalbridge_contact_desc', __( 'Have a publishing project or want to collaborate on institutional solutions? Reach out to our team of experts.', 'digitalbridge' ) );

$socials = array(
	get_theme_mod( 'digitalbridge_social_instagram', '#' ),
	get_theme_mod( 'digitalbridge_social_twitter', '#' ),
	get_theme_mod( 'digitalbridge_social_linkedin', '#' ),
	get_theme_mod( 'digitalbridge_social_facebook', '#' ),
);

$social_icons = array(
	'<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>',
	'<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 4s-.7 2.1-2 3.4c1.6 10-9.4 17.3-18 11.6 2.2.1 4.4-.6 6-2C3 15.5.5 9.6 3 5c2.2 2.6 5.6 4.1 9 4-.9-4.2 4-6.6 7-3.8 1.1 0 3-1.2 3-1.2z"/></svg>',
	'<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/></svg>',
	'<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>',
);
?>
<section id="contact" class="db-contact">
	<div class="db-container">
		<div class="db-contact__grid">
			<div class="animate-on-scroll animate-fade-in-left">
				<h2 class="font-display text-4xl md:text-5xl font-bold text-dark dark:text-white mb-8 tracking-tight transition-colors"><?php echo wp_kses_post( $heading ); ?></h2>
				<p class="text-lg text-dark/60 dark:text-white/60 mb-12 font-medium transition-colors"><?php echo wp_kses_post( $desc ); ?></p>

				<div class="db-contact__info">
					<div class="db-contact__info-item">
						<div class="db-contact__info-icon">
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
						</div>
						<div>
							<div class="db-contact__info-label"><?php esc_html_e( 'Email', 'digitalbridge' ); ?></div>
							<div class="db-contact__info-value"><?php echo esc_html( $email ); ?></div>
						</div>
					</div>
					<div class="db-contact__info-item">
						<div class="db-contact__info-icon">
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
						</div>
						<div>
							<div class="db-contact__info-label"><?php esc_html_e( 'Phone', 'digitalbridge' ); ?></div>
							<div class="db-contact__info-value"><?php echo esc_html( $phone ); ?></div>
						</div>
					</div>
					<div class="db-contact__info-item">
						<div class="db-contact__info-icon">
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
						</div>
						<div>
							<div class="db-contact__info-label"><?php esc_html_e( 'Studio', 'digitalbridge' ); ?></div>
							<div class="db-contact__info-value"><?php echo esc_html( $address ); ?></div>
						</div>
					</div>
				</div>

				<div class="db-contact__socials">
					<?php foreach ( $socials as $i => $url ) : ?>
						<a href="<?php echo esc_url( $url ); ?>" class="db-contact__social-link" aria-label="Social link"><?php echo $social_icons[ $i ]; ?></a>
					<?php endforeach; ?>
				</div>
			</div>

			<div class="animate-on-scroll animate-fade-in-right">
				<div class="db-contact__form-card">
					<div class="db-contact__success" id="contact-success">
						<div class="db-contact__success-icon">
							<svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
						</div>
						<h3 class="db-contact__success-title"><?php esc_html_e( 'Message Sent!', 'digitalbridge' ); ?></h3>
						<p class="db-contact__success-desc"><?php esc_html_e( 'Thank you for reaching out. Our team will get back to you within 24 hours.', 'digitalbridge' ); ?></p>
						<button type="button" class="db-contact__success-link" id="contact-reset"><?php esc_html_e( 'Send another message', 'digitalbridge' ); ?></button>
					</div>

					<form class="db-contact__form" id="contact-form" action="<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>" method="post">
						<input type="hidden" name="action" value="digitalbridge_contact_form">
						<?php wp_nonce_field( 'digitalbridge_contact_nonce', 'contact_nonce' ); ?>
						<div class="db-contact__form-row">
							<div class="db-contact__field">
								<label for="contact-name"><?php esc_html_e( 'Full Name', 'digitalbridge' ); ?></label>
								<input type="text" id="contact-name" name="name" required placeholder="<?php esc_attr_e( 'John Doe', 'digitalbridge' ); ?>">
							</div>
							<div class="db-contact__field">
								<label for="contact-email"><?php esc_html_e( 'Email Address', 'digitalbridge' ); ?></label>
								<input type="email" id="contact-email" name="email" required placeholder="<?php esc_attr_e( 'john@example.com', 'digitalbridge' ); ?>">
							</div>
						</div>
						<div class="db-contact__field">
							<label for="contact-subject"><?php esc_html_e( 'Subject', 'digitalbridge' ); ?></label>
							<select id="contact-subject" name="subject">
								<option><?php esc_html_e( 'Partnership Inquiry', 'digitalbridge' ); ?></option>
								<option><?php esc_html_e( 'Book Publishing', 'digitalbridge' ); ?></option>
								<option><?php esc_html_e( 'Digital Solutions', 'digitalbridge' ); ?></option>
								<option><?php esc_html_e( 'Consulting', 'digitalbridge' ); ?></option>
							</select>
						</div>
						<div class="db-contact__field">
							<label for="contact-message"><?php esc_html_e( 'Message', 'digitalbridge' ); ?></label>
							<textarea id="contact-message" name="message" rows="4" required placeholder="<?php esc_attr_e( 'Tell us about your project...', 'digitalbridge' ); ?>"></textarea>
						</div>
						<button type="submit" class="db-contact__submit">
							<?php esc_html_e( 'Send Message', 'digitalbridge' ); ?>
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
						</button>
					</form>
				</div>
			</div>
		</div>
	</div>
</section>
