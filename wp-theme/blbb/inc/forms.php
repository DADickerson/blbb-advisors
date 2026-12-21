<?php
/**
 * Contact form: emails each message to the address in Site Settings → Forms.
 * Nonce, honeypot and validation; nothing is stored in the database.
 */

defined( 'ABSPATH' ) || exit;

/** "How can we help?" choices as key => label. */
function blbb_form_subjects() {
	$default = "individuals : Individuals & Families\nbusiness : Businesses & Corporations\nnonprofit : Endowments & Nonprofits\ncharitable : BLBB Charitable / Grants\ncareers : Careers\nother : Something else";
	$out     = array();
	foreach ( blbb_lines( blbb_opt( 'subjects', $default ) ) as $line ) {
		$parts = array_map( 'trim', explode( ':', $line, 2 ) );
		$key   = sanitize_key( $parts[0] );
		if ( $key ) {
			$out[ $key ] = isset( $parts[1] ) && '' !== $parts[1] ? $parts[1] : $parts[0];
		}
	}
	return $out;
}

add_action( 'admin_post_nopriv_blbb_contact', 'blbb_handle_contact' );
add_action( 'admin_post_blbb_contact', 'blbb_handle_contact' );

function blbb_handle_contact() {
	$back = wp_get_referer() ? wp_get_referer() : blbb_page_link( 'contact' );
	$back = remove_query_arg( array( 'sent', 'form_error' ), $back );

	if ( ! isset( $_POST['blbb_contact_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['blbb_contact_nonce'] ) ), 'blbb_contact' ) ) {
		wp_safe_redirect( add_query_arg( 'form_error', 'expired', $back ) . '#contact-form' );
		exit;
	}
	// Honeypot: people never see this field, so anything in it is a bot.
	if ( ! empty( $_POST['website'] ) ) {
		wp_safe_redirect( add_query_arg( 'sent', '1', $back ) . '#contact-form' );
		exit;
	}

	$field = function ( $key ) {
		return isset( $_POST[ $key ] ) ? sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	};
	$first    = $field( 'first_name' );
	$last     = $field( 'last_name' );
	$email    = sanitize_email( $field( 'email' ) );
	$phone    = $field( 'phone' );
	$org      = $field( 'organization' );
	$subjects = blbb_form_subjects();
	$subject  = isset( $subjects[ $field( 'subject' ) ] ) ? $subjects[ $field( 'subject' ) ] : '';
	$message  = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';

	if ( ! $first || ! $last || ! is_email( $email ) || ! $message ) {
		wp_safe_redirect( add_query_arg( 'form_error', 'missing', $back ) . '#contact-form' );
		exit;
	}

	$to   = blbb_opt( 'form_email', get_option( 'admin_email' ) );
	$body = implode( "\n", array_filter( array(
		'Name: ' . $first . ' ' . $last,
		'Email: ' . $email,
		$phone ? 'Phone: ' . $phone : '',
		$org ? 'Business/Organization: ' . $org : '',
		$subject ? 'Topic: ' . $subject : '',
		'',
		$message,
	), function ( $line ) {
		return null !== $line;
	} ) );
	$sent = wp_mail(
		$to,
		sprintf( '[%s] %s', get_bloginfo( 'name' ), $subject ? $subject : __( 'Website message', 'blbb' ) ),
		$body,
		array( 'Reply-To: ' . $first . ' ' . $last . ' <' . $email . '>' )
	);

	wp_safe_redirect( add_query_arg( $sent ? 'sent' : 'form_error', $sent ? '1' : 'mail', $back ) . '#contact-form' );
	exit;
}
