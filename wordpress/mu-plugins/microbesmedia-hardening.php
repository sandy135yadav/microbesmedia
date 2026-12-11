<?php
/**
 * Plugin Name: Microbes Media hardening
 * Description: Security rules that should stay on whatever theme is active. Upload to wp-content/mu-plugins/ (loads automatically, cannot be switched off from the admin).
 * Version: 1.0.0
 */
defined( 'ABSPATH' ) || exit;

/* 1. No code editing from the admin (also set DISALLOW_FILE_EDIT in wp-config.php). */
if ( ! defined( 'DISALLOW_FILE_EDIT' ) ) {
	define( 'DISALLOW_FILE_EDIT', true );
}

/* 2. XML-RPC off (old remote-publishing API, a common brute-force target). */
add_filter( 'xmlrpc_enabled', '__return_false' );
add_filter( 'wp_headers', function ( $headers ) {
	unset( $headers['X-Pingback'] );
	return $headers;
} );

/* 3. Hide usernames: no author archives, no public user list in the REST API. */
add_action( 'template_redirect', function () {
	if ( is_author() || isset( $_GET['author'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		wp_safe_redirect( home_url( '/' ), 301 );
		exit;
	}
} );
add_filter( 'rest_endpoints', function ( $endpoints ) {
	if ( ! is_user_logged_in() ) {
		foreach ( array_keys( $endpoints ) as $route ) {
			if ( str_starts_with( $route, '/wp/v2/users' ) ) {
				unset( $endpoints[ $route ] );
			}
		}
	}
	return $endpoints;
} );
add_filter( 'oembed_response_data', function ( $data ) {
	unset( $data['author_name'], $data['author_url'] );
	return $data;
} );

/* 4. Login: generic error message and at most 5 failed attempts per 15 minutes per IP. */
add_filter( 'login_errors', fn() => 'The login details are not correct.' );

function mmh_ip_key() {
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
	return 'mmh_login_' . md5( $ip );
}
add_filter( 'authenticate', function ( $user ) {
	if ( (int) get_transient( mmh_ip_key() ) >= 5 ) {
		return new WP_Error( 'mmh_locked', 'Too many failed login attempts. Try again in 15 minutes.' );
	}
	return $user;
}, 30 );
add_action( 'wp_login_failed', function () {
	$key = mmh_ip_key();
	set_transient( $key, (int) get_transient( $key ) + 1, 15 * MINUTE_IN_SECONDS );
} );
add_action( 'wp_login', function () {
	delete_transient( mmh_ip_key() );
} );

/* 5. Security headers. */
add_action( 'send_headers', function () {
	if ( headers_sent() ) {
		return;
	}
	header( 'X-Content-Type-Options: nosniff' );
	header( 'Referrer-Policy: strict-origin-when-cross-origin' );
	header( 'X-Frame-Options: SAMEORIGIN' );
	header( "Content-Security-Policy: frame-ancestors 'self'" );
	header( 'Permissions-Policy: camera=(), microphone=(), geolocation=()' );
	if ( is_ssl() ) {
		header( 'Strict-Transport-Security: max-age=31536000' );
	}
} );

/* 6. Uploads: editors may upload images and PDFs only. */
add_filter( 'upload_mimes', function ( $mimes ) {
	if ( current_user_can( 'manage_options' ) ) {
		return $mimes;
	}
	return array_intersect_key( $mimes, array_flip( array( 'jpg|jpeg|jpe', 'png', 'gif', 'webp', 'pdf' ) ) );
} );

/* 7. Keep everything updated automatically (core, plugins, translations). */
add_filter( 'auto_update_core', '__return_true' );
add_filter( 'allow_major_auto_core_updates', '__return_true' );
add_filter( 'auto_update_plugin', '__return_true' );
add_filter( 'auto_update_translation', '__return_true' );

/* 8. Remove the WordPress version from page source and feeds. */
remove_action( 'wp_head', 'wp_generator' );
add_filter( 'the_generator', '__return_empty_string' );
