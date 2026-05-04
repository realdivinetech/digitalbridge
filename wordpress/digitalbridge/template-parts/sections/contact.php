<?php
/**
 * Contact Section
 *
 * @package DigitalBridge
 */

$email   = get_theme_mod( 'digitalbridge_contact_email', 'digitalbridgepublishing@gmail.com' );
$phone   = get_theme_mod( 'digitalbridge_contact_phone', '+234 [Insert Number]' );
$address = get_theme_mod( 'digitalbridge_contact_address', __( 'Ibadan Digital Academy, Oyo State', 'digitalbridge' ) );
$heading = ( isset( $args['heading'] ) && $args['heading'] !== '' ) ? $args['heading'] : get_theme_mod( 'digitalbridge_contact_heading', __( 'Contact <span class="db-accent">Us.</span>', 'digitalbridge' ) );
?>
<section id="contact" class="db-contact">
	<div class="db-container">
		<div class="db-contact__grid">
			<div class="animate-on-scroll animate-fade-in-left">
				<h2 class="font-display text-4xl md:text-5xl font-bold text-dark dark:text-white mb-8 tracking-tight transition-colors"><?php echo digitalbridge_kses_post( $heading ); ?></h2>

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
							<div class="db-contact__info-label"><?php esc_html_e( 'Location', 'digitalbridge' ); ?></div>
							<div class="db-contact__info-value"><?php echo esc_html( $address ); ?></div>
						</div>
					</div>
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
						<input type="hidden" name="db_form_started" value="<?php echo esc_attr( time() ); ?>">
						<div style="display:none;">
							<label for="contact-website"><?php esc_html_e( 'Website', 'digitalbridge' ); ?></label>
							<input type="text" id="contact-website" name="db_form_hp" tabindex="-1" autocomplete="off">
						</div>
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
								<option><?php esc_html_e( 'Textbooks & Workbooks', 'digitalbridge' ); ?></option>
								<option><?php esc_html_e( 'E-Learning Platform', 'digitalbridge' ); ?></option>
								<option><?php esc_html_e( 'Teacher Training', 'digitalbridge' ); ?></option>
							</select>
						</div>
						<div class="db-contact__field">
							<label for="contact-message"><?php esc_html_e( 'Message', 'digitalbridge' ); ?></label>
							<textarea id="contact-message" name="message" rows="4" required placeholder="<?php esc_attr_e( 'Tell us about your needs...', 'digitalbridge' ); ?>"></textarea>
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
