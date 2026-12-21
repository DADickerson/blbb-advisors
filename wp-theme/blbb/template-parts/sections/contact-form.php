<?php
/**
 * Contact form (inc/forms.php sends it). ?subject=careers in the link pre-selects a topic.
 */

defined( 'ABSPATH' ) || exit;

$blbb_subjects = blbb_form_subjects();
$blbb_pick     = isset( $_GET['subject'] ) ? sanitize_key( wp_unslash( $_GET['subject'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
$blbb_sent     = isset( $_GET['sent'] ); // phpcs:ignore WordPress.Security.NonceVerification
$blbb_error    = isset( $_GET['form_error'] ) ? sanitize_key( wp_unslash( $_GET['form_error'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
$blbb_errors   = array(
	'missing' => __( 'Please fill in your first and last name, a valid email address and a message.', 'blbb' ),
	'expired' => __( 'The form expired. Please try again.', 'blbb' ),
	'mail'    => __( 'Sorry, your message could not be sent. Please call or email us instead.', 'blbb' ),
);
?>
<div class="contact-hero">
	<div class="uk-container uk-container-small">
		<?php if ( get_sub_field( 'eyebrow' ) ) : ?>
			<p class="uk-text-light uk-text-uppercase letter-spacing hero-eyebrow"><?php echo esc_html( get_sub_field( 'eyebrow' ) ); ?></p>
		<?php endif; ?>
		<h1 class="uk-text-light"><?php echo esc_html( get_sub_field( 'heading' ) ? get_sub_field( 'heading' ) : get_the_title() ); ?></h1>
		<?php if ( get_sub_field( 'text' ) ) : ?>
			<p class="contact-intro"><?php echo esc_html( get_sub_field( 'text' ) ); ?></p>
		<?php endif; ?>

		<?php if ( $blbb_sent ) : ?>
			<div id="contact-form" class="form-thanks" role="status"><p><?php esc_html_e( 'Thank you — your message has been received. We’ll be in touch soon.', 'blbb' ); ?></p></div>
		<?php else : ?>
			<form id="contact-form" class="uk-grid-small uk-child-width-1-2@s site-form" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post" uk-grid>
				<input type="hidden" name="action" value="blbb_contact">
				<?php wp_nonce_field( 'blbb_contact', 'blbb_contact_nonce' ); ?>
				<?php if ( $blbb_error && isset( $blbb_errors[ $blbb_error ] ) ) : ?>
					<div class="uk-width-1-1"><p class="form-error" role="alert"><?php echo esc_html( $blbb_errors[ $blbb_error ] ); ?></p></div>
				<?php endif; ?>
				<div class="form-honeypot" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
				<div><input class="uk-input blue-background white-placeholder" name="first_name" type="text" placeholder="<?php esc_attr_e( 'First Name', 'blbb' ); ?>" aria-label="<?php esc_attr_e( 'First Name', 'blbb' ); ?>" autocomplete="given-name" required></div>
				<div><input class="uk-input blue-background white-placeholder" name="last_name" type="text" placeholder="<?php esc_attr_e( 'Last Name', 'blbb' ); ?>" aria-label="<?php esc_attr_e( 'Last Name', 'blbb' ); ?>" autocomplete="family-name" required></div>
				<div><input class="uk-input blue-background white-placeholder" name="email" type="email" placeholder="<?php esc_attr_e( 'Email', 'blbb' ); ?>" aria-label="<?php esc_attr_e( 'Email', 'blbb' ); ?>" autocomplete="email" required></div>
				<div><input class="uk-input blue-background white-placeholder" name="phone" type="tel" placeholder="<?php esc_attr_e( 'Phone', 'blbb' ); ?>" aria-label="<?php esc_attr_e( 'Phone', 'blbb' ); ?>" autocomplete="tel"></div>
				<div><input class="uk-input blue-background white-placeholder" name="organization" type="text" placeholder="<?php esc_attr_e( 'Business/Organization', 'blbb' ); ?>" aria-label="<?php esc_attr_e( 'Business or Organization', 'blbb' ); ?>" autocomplete="organization"></div>
				<div>
					<select class="uk-select blue-background" name="subject" aria-label="<?php esc_attr_e( 'How can we help?', 'blbb' ); ?>">
						<option value=""><?php esc_html_e( 'How can we help?', 'blbb' ); ?></option>
						<?php foreach ( $blbb_subjects as $blbb_key => $blbb_label ) : ?>
							<option value="<?php echo esc_attr( $blbb_key ); ?>"<?php selected( $blbb_pick, $blbb_key ); ?>><?php echo esc_html( $blbb_label ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>
				<div class="uk-width-1-1"><textarea class="uk-textarea blue-background white-placeholder custom-textarea" name="message" placeholder="<?php esc_attr_e( 'Message', 'blbb' ); ?>" aria-label="<?php esc_attr_e( 'Message', 'blbb' ); ?>" required></textarea></div>
				<div class="uk-width-1-1">
					<button type="submit" class="custom-button uk-text-uppercase contact-submit"><?php esc_html_e( 'Send Message', 'blbb' ); ?></button>
				</div>
			</form>
		<?php endif; ?>
	</div>
</div>
