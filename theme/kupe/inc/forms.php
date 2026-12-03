<?php
/**
 * Contact, reseller and VIP forms. site.js posts each form as JSON to admin-ajax.php?action=kupe_form&form=<key>.
 *
 * - contact and reseller: emailed to the store address (Kupe contact email), with Reply-To set to the sender.
 * - vip: added to Mailchimp when KUPE_MAILCHIMP_API_KEY and KUPE_MAILCHIMP_LIST_ID are set in wp-config.php
 *   (keys never go in the theme or in Git). Without them, the sign-up is emailed to the store instead.
 *
 * Spam protection: a hidden "website" field that people never fill in, and a limit of 5 sends per visitor per 10 minutes.
 */

defined( 'ABSPATH' ) || exit;

function kupe_form_endpoint( $key ) {
	return add_query_arg( 'form', $key, admin_url( 'admin-ajax.php?action=kupe_form' ) );
}

/** Honeypot field, printed inside each form. */
function kupe_form_guard() {
	echo '<div class="hp" aria-hidden="true" style="position:absolute;left:-9999px;width:1px;height:1px;overflow:hidden"><label>Leave this empty<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>';
}

function kupe_forms() {
	return array(
		'contact'  => array( 'subject' => 'Website enquiry',      'required' => array( 'First name', 'Surname', 'Email', 'Enquiry type', 'Message' ) ),
		'reseller' => array( 'subject' => 'Reseller application', 'required' => array( 'Company', 'First name', 'Surname', 'Email', 'Phone', 'Why' ) ),
		'vip'      => array( 'subject' => 'VIP list sign-up',     'required' => array( 'email' ) ),
	);
}

add_action( 'wp_ajax_kupe_form', 'kupe_handle_form' );
add_action( 'wp_ajax_nopriv_kupe_form', 'kupe_handle_form' );

function kupe_handle_form() {
	$key   = sanitize_key( $_GET['form'] ?? '' );
	$forms = kupe_forms();
	if ( ! isset( $forms[ $key ] ) || 'POST' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) ) {
		wp_send_json( array( 'error' => 'Unknown form' ), 400 );
	}
	$data = json_decode( file_get_contents( 'php://input' ), true );
	if ( ! is_array( $data ) ) {
		wp_send_json( array( 'error' => 'Bad request' ), 400 );
	}
	// Honeypot: pretend it worked so bots learn nothing.
	if ( ! empty( $data['website'] ) ) {
		wp_send_json( array( 'ok' => true ) );
	}
	// Rate limit per visitor.
	$ip     = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$bucket = 'kupe_form_' . md5( $ip );
	$count  = (int) get_transient( $bucket );
	if ( $count >= 5 ) {
		wp_send_json( array( 'error' => 'Too many messages. Please try again in a few minutes.' ), 429 );
	}
	set_transient( $bucket, $count + 1, 10 * MINUTE_IN_SECONDS );

	$clean = array();
	foreach ( $data as $field => $value ) {
		if ( 'website' === $field || ! is_scalar( $value ) && ! is_array( $value ) ) {
			continue;
		}
		$field = sanitize_text_field( (string) $field );
		$value = is_array( $value ) ? implode( ', ', array_map( 'sanitize_text_field', $value ) ) : sanitize_textarea_field( (string) $value );
		if ( '' !== $field && '' !== $value && strlen( $value ) < 5000 ) {
			$clean[ $field ] = $value;
		}
	}
	foreach ( $forms[ $key ]['required'] as $req ) {
		if ( empty( $clean[ $req ] ) ) {
			wp_send_json( array( 'error' => 'Please fill in every required field.' ), 422 );
		}
	}
	$email = sanitize_email( $clean['Email'] ?? $clean['email'] ?? '' );
	if ( ! is_email( $email ) ) {
		wp_send_json( array( 'error' => 'Enter an email address like name@example.com.' ), 422 );
	}

	if ( 'vip' === $key && kupe_mailchimp_subscribe( $email ) ) {
		wp_send_json( array( 'ok' => true ) );   // Mailchimp's welcome email sends the 15% code.
	}

	$to   = apply_filters( 'kupe_form_recipient', kupe_contact()['email'], $key );
	$body = '';
	foreach ( $clean as $field => $value ) {
		$body .= $field . ":\n" . $value . "\n\n";
	}
	$body .= '— Sent from ' . home_url( '/' ) . ' on ' . wp_date( 'j F Y, H:i' );
	$name  = trim( ( $clean['First name'] ?? '' ) . ' ' . ( $clean['Surname'] ?? '' ) );
	$sent  = wp_mail(
		$to,
		$forms[ $key ]['subject'] . ( $name ? ' — ' . $name : '' ),
		$body,
		array( 'Reply-To: ' . ( $name ? $name . ' ' : '' ) . '<' . $email . '>' )
	);
	if ( ! $sent ) {
		wp_send_json( array( 'error' => 'That didn’t send.' ), 500 );
	}
	// Without Mailchimp nothing emails the code automatically, so don't promise it is already in their inbox.
	wp_send_json( 'vip' === $key ? array( 'ok' => true, 'message' => 'You’re on the list. We’ll email your 15% code to you shortly.' ) : array( 'ok' => true ) );
}

/** Adds (or re-subscribes) an email address on the Mailchimp audience. Returns false if Mailchimp isn't set up or fails. */
function kupe_mailchimp_subscribe( $email ) {
	if ( ! defined( 'KUPE_MAILCHIMP_API_KEY' ) || ! defined( 'KUPE_MAILCHIMP_LIST_ID' ) ) {
		return false;
	}
	$key = KUPE_MAILCHIMP_API_KEY;
	$dc  = substr( strrchr( $key, '-' ), 1 );
	if ( ! $dc ) {
		return false;
	}
	$url = sprintf( 'https://%s.api.mailchimp.com/3.0/lists/%s/members/%s', $dc, rawurlencode( KUPE_MAILCHIMP_LIST_ID ), md5( strtolower( $email ) ) );
	$res = wp_remote_request(
		$url,
		array(
			'method'  => 'PUT',
			'timeout' => 8,
			'headers' => array( 'Authorization' => 'Basic ' . base64_encode( 'kupe:' . $key ), 'Content-Type' => 'application/json' ),
			'body'    => wp_json_encode( array( 'email_address' => $email, 'status_if_new' => 'subscribed', 'tags' => array( 'Website VIP' ) ) ),
		)
	);
	return ! is_wp_error( $res ) && wp_remote_retrieve_response_code( $res ) < 300;
}
