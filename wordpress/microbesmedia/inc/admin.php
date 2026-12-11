<?php
/**
 * Admin tidy-ups: hide the field editor (fields live in code), drop unused menus, simple dashboard note.
 */
defined( 'ABSPATH' ) || exit;

// Fields are defined in inc/fields.php, so the field editor screens are hidden.
add_filter( 'acf/settings/show_admin', '__return_false' );

add_action( 'admin_menu', function () {
	remove_menu_page( 'edit-comments.php' );
}, 99 );

// Comments are not used on this site.
add_action( 'init', function () {
	foreach ( array( 'post', 'page' ) as $type ) {
		remove_post_type_support( $type, 'comments' );
		remove_post_type_support( $type, 'trackbacks' );
	}
} );
add_filter( 'comments_open', '__return_false', 20 );
add_filter( 'pings_open', '__return_false', 20 );
add_action( 'admin_bar_menu', function ( $bar ) {
	$bar->remove_node( 'comments' );
}, 99 );

// Product list: show the catalogue number.
add_filter( 'manage_product_posts_columns', function ( $cols ) {
	$out = array();
	foreach ( $cols as $k => $v ) {
		if ( 'title' === $k ) {
			$out['mm_code'] = 'Code';
		}
		$out[ $k ] = $v;
	}
	return $out;
} );
add_action( 'manage_product_posts_custom_column', function ( $col, $post_id ) {
	if ( 'mm_code' === $col ) {
		echo esc_html( mm_field( 'code', $post_id ) );
	}
}, 10, 2 );

// Warn if the fields plugin is missing.
add_action( 'admin_notices', function () {
	if ( ! function_exists( 'acf_add_local_field_group' ) && current_user_can( 'activate_plugins' ) ) {
		echo '<div class="notice notice-error"><p><strong>Microbes Media theme:</strong> please install and activate the Secure Custom Fields plugin. Page content and Site Settings need it.</p></div>';
	}
} );

// Block editor off for posts too: the classic editor matches the site's simple prose styles.
add_filter( 'use_block_editor_for_post_type', function ( $use, $type ) {
	return 'post' === $type ? $use : false;
}, 10, 2 );
