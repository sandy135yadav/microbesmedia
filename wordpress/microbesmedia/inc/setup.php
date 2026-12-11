<?php
defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'responsive-embeds' );
	register_nav_menus( array(
		'primary'      => __( 'Main menu (header and mobile)', 'microbesmedia' ),
		'footer_quick' => __( 'Footer: Quick Links', 'microbesmedia' ),
		'footer_other' => __( 'Footer: Other Pages', 'microbesmedia' ),
	) );
	add_image_size( 'mm-card', 720, 480, true );
	add_image_size( 'mm-hero', 1600, 1000, false );
} );

add_action( 'wp_enqueue_scripts', function () {
	$ver = MM_VERSION . '.' . filemtime( MM_DIR . '/assets/css/styles.css' );
	wp_enqueue_style( 'mm-fonts', MM_URI . '/assets/fonts/fonts.css', array(), MM_VERSION );
	wp_enqueue_style( 'mm-styles', MM_URI . '/assets/css/styles.css', array( 'mm-fonts' ), $ver );
	wp_enqueue_script( 'mm-main', MM_URI . '/assets/js/main.js', array(), MM_VERSION . '.' . filemtime( MM_DIR . '/assets/js/main.js' ), array( 'strategy' => 'defer', 'in_footer' => true ) );

	// The front end needs no block-editor styles: the design system covers posts too.
	wp_dequeue_style( 'wp-block-library' );
	wp_dequeue_style( 'wp-block-library-theme' );
	wp_dequeue_style( 'global-styles' );
	wp_dequeue_style( 'classic-theme-styles' );
}, 20 );

// Preload the two fonts used above the fold.
add_action( 'wp_head', function () {
	foreach ( array( 'manrope', 'ibm-plex-sans' ) as $font ) {
		printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( MM_URI . '/assets/fonts/' . $font . '.woff2' ) );
	}
	printf( '<link rel="icon" href="%s" type="image/svg+xml">' . "\n", esc_url( MM_URI . '/assets/img/favicon.svg' ) );
	echo '<meta name="theme-color" content="#ffffff">' . "\n";
}, 1 );

// Remove front-end extras the design does not use.
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'wp_shortlink_wp_head' );
add_filter( 'show_admin_bar', function ( $show ) {
	return $show && current_user_can( 'edit_posts' );
} );

// "sizes=auto" lets the browser size lazy images from their box, which changes how a few
// shrink-to-fit photo boxes in the design measure; the explicit sizes keep the approved layout.
add_filter( 'wp_img_tag_add_auto_sizes', '__return_false' );
