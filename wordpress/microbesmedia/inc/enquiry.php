<?php
/**
 * Enquiry form handler.
 *
 * POST /wp-json/microbesmedia/v1/enquiry
 * 1. Spam checks: hidden honeypot field, 5 enquiries an hour per visitor, optional Cloudflare Turnstile.
 * 2. Saves the enquiry under Enquiries in the admin (so nothing is lost if an email fails).
 * 3. Emails the inbox set in Site Settings > Forms, with Reply-To set to the visitor.
 * JavaScript gets JSON back; without JavaScript the visitor is sent back to the page with a message.
 */
defined( 'ABSPATH' ) || exit;

const MM_ENQUIRY_LIMIT = 5; // Per visitor per hour.

add_action( 'rest_api_init', function () {
	register_rest_route( 'microbesmedia/v1', '/enquiry', array(
		'methods'             => 'POST',
		'callback'            => 'mm_handle_enquiry',
		'permission_callback' => '__return_true', // Public form; protected by the checks below.
	) );
} );

/** Turnstile script, only when keys are set. */
add_action( 'wp_enqueue_scripts', function () {
	if ( mm_opt( 'turnstile_site' ) && mm_opt( 'turnstile_secret' ) ) {
		wp_enqueue_script( 'cf-turnstile', 'https://challenges.cloudflare.com/turnstile/v0/api.js', array(), null, array( 'strategy' => 'defer', 'in_footer' => true ) );
	}
} );

function mm_enquiry_respond( WP_REST_Request $req, $ok, $message, $status = 200 ) {
	$wants_json = str_contains( (string) $req->get_header( 'accept' ), 'application/json' );
	if ( $wants_json ) {
		return new WP_REST_Response( array( 'ok' => $ok, 'message' => $message ), $status );
	}
	$back = wp_validate_redirect( esc_url_raw( (string) $req->get_param( '_page' ) ), home_url( '/' ) );
	wp_safe_redirect( add_query_arg( 'enquiry', $ok ? 'sent' : 'error', $back ) . '#enquiry', 303 );
	exit;
}

function mm_visitor_key() {
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	return 'mm_enq_' . md5( $ip . wp_salt( 'nonce' ) );
}

function mm_handle_enquiry( WP_REST_Request $req ) {
	$success = mm_opt( 'form_success', 'Thank you. Your message has been sent. Our team will be in touch soon.' );

	// Bots fill the hidden field: pretend it worked and drop it.
	if ( '' !== trim( (string) $req->get_param( '_honey' ) ) ) {
		return mm_enquiry_respond( $req, true, $success );
	}

	$key   = mm_visitor_key();
	$count = (int) get_transient( $key );
	if ( $count >= MM_ENQUIRY_LIMIT ) {
		return mm_enquiry_respond( $req, false, 'Too many messages. Please try again later or email us.', 429 );
	}

	$data = array(
		'name'    => sanitize_text_field( mb_substr( (string) $req->get_param( 'name' ), 0, 120 ) ),
		'email'   => sanitize_email( (string) $req->get_param( 'email' ) ),
		'subject' => sanitize_text_field( mb_substr( (string) $req->get_param( 'subject' ), 0, 200 ) ),
		'message' => sanitize_textarea_field( mb_substr( (string) $req->get_param( 'message' ), 0, 5000 ) ),
		'page'    => esc_url_raw( (string) $req->get_param( '_page' ) ),
	);
	if ( '' === $data['name'] || ! is_email( $data['email'] ) || '' === $data['subject'] ) {
		return mm_enquiry_respond( $req, false, 'Please fill in your name, a valid email and a subject.', 422 );
	}

	$secret = mm_opt( 'turnstile_secret' );
	if ( $secret && mm_opt( 'turnstile_site' ) ) {
		$check = wp_remote_post( 'https://challenges.cloudflare.com/turnstile/v0/siteverify', array(
			'timeout' => 8,
			'body'    => array(
				'secret'   => $secret,
				'response' => (string) $req->get_param( 'cf-turnstile-response' ),
				'remoteip' => isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '',
			),
		) );
		$body = is_wp_error( $check ) ? array() : json_decode( wp_remote_retrieve_body( $check ), true );
		if ( empty( $body['success'] ) ) {
			return mm_enquiry_respond( $req, false, 'Please complete the spam check and try again.', 400 );
		}
	}

	set_transient( $key, $count + 1, HOUR_IN_SECONDS );

	$post_id = wp_insert_post( array(
		'post_type'   => 'enquiry',
		'post_status' => 'private',
		'post_title'  => $data['name'] . ' – ' . $data['subject'],
	) );
	if ( $post_id && ! is_wp_error( $post_id ) ) {
		foreach ( $data as $k => $v ) {
			update_post_meta( $post_id, '_mm_' . $k, $v );
		}
	}

	$to      = mm_opt( 'form_to', mm_email() );
	$headers = array( 'Content-Type: text/plain; charset=UTF-8', 'Reply-To: ' . $data['name'] . ' <' . $data['email'] . '>' );
	if ( mm_opt( 'form_cc' ) ) {
		$headers[] = 'Cc: ' . mm_opt( 'form_cc' );
	}
	$body = "Name: {$data['name']}\nEmail: {$data['email']}\nSubject: {$data['subject']}\nPage: {$data['page']}\n\n{$data['message']}\n\n—\nSaved in the website admin under Enquiries: " . admin_url( 'post.php?post=' . (int) $post_id . '&action=edit' );
	$sent = wp_mail( $to, 'Website enquiry: ' . $data['subject'], $body, $headers );
	if ( $post_id ) {
		update_post_meta( $post_id, '_mm_emailed', $sent ? 'yes' : 'no' );
	}

	// Saved even if the email failed, so the visitor still gets a thank-you.
	return mm_enquiry_respond( $req, true, $success );
}

/* ---------- Admin: read-only enquiry screen ---------- */

function mm_enquiry_labels() {
	return array( 'name' => 'Name', 'email' => 'Email', 'subject' => 'Subject', 'message' => 'Message', 'page' => 'Sent from', 'emailed' => 'Email delivered' );
}

add_action( 'add_meta_boxes_enquiry', function () {
	remove_meta_box( 'submitdiv', 'enquiry', 'side' );
	add_meta_box( 'mm_enquiry', 'Enquiry', function ( $post ) {
		echo '<table class="form-table" role="presentation"><tbody>';
		foreach ( mm_enquiry_labels() as $k => $label ) {
			$v = (string) get_post_meta( $post->ID, '_mm_' . $k, true );
			if ( 'email' === $k ) {
				$v = '<a href="mailto:' . esc_attr( $v ) . '">' . esc_html( $v ) . '</a>';
			} elseif ( 'page' === $k ) {
				$v = '<a href="' . esc_url( $v ) . '" target="_blank" rel="noopener">' . esc_html( $v ) . '</a>';
			} else {
				$v = nl2br( esc_html( $v ) );
			}
			printf( '<tr><th scope="row">%s</th><td>%s</td></tr>', esc_html( $label ), $v ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above.
		}
		printf( '<tr><th scope="row">Received</th><td>%s</td></tr>', esc_html( get_the_date( 'j F Y, H:i', $post ) ) );
		echo '</tbody></table>';
	}, 'enquiry', 'normal', 'high' );
} );

add_filter( 'manage_enquiry_posts_columns', function () {
	return array( 'cb' => '<input type="checkbox">', 'title' => 'Enquiry', 'mm_email' => 'Email', 'mm_page' => 'Sent from', 'date' => 'Received' );
} );
add_action( 'manage_enquiry_posts_custom_column', function ( $col, $post_id ) {
	if ( 'mm_email' === $col ) {
		$e = get_post_meta( $post_id, '_mm_email', true );
		printf( '<a href="mailto:%1$s">%1$s</a>', esc_attr( $e ) );
	} elseif ( 'mm_page' === $col ) {
		echo esc_html( wp_parse_url( (string) get_post_meta( $post_id, '_mm_page', true ), PHP_URL_PATH ) );
	}
}, 10, 2 );
add_filter( 'post_row_actions', function ( $actions, $post ) {
	if ( 'enquiry' === $post->post_type ) {
		unset( $actions['inline hide-if-no-js'] );
		$actions['edit'] = '<a href="' . esc_url( get_edit_post_link( $post->ID ) ) . '">View</a>';
	}
	return $actions;
}, 10, 2 );
// The enquiry list shows private posts too.
add_action( 'pre_get_posts', function ( $q ) {
	if ( is_admin() && $q->is_main_query() && 'enquiry' === $q->get( 'post_type' ) ) {
		$q->set( 'post_status', array( 'private', 'publish' ) );
	}
} );
