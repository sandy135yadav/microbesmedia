<?php
/**
 * Content types. Names match the old site (product, document, productcat) so URLs stay the same.
 */
defined( 'ABSPATH' ) || exit;

add_action( 'init', function () {
	register_post_type( 'product', array(
		'labels'        => array(
			'name'          => 'Products',
			'singular_name' => 'Product',
			'add_new_item'  => 'Add product',
			'edit_item'     => 'Edit product',
			'all_items'     => 'All products',
			'search_items'  => 'Search products',
		),
		'public'        => true,
		'has_archive'   => false, // The product list lives on the Products page.
		'rewrite'       => array( 'slug' => 'product', 'with_front' => false ),
		'menu_icon'     => 'dashicons-portfolio',
		'menu_position' => 20,
		'supports'      => array( 'title', 'thumbnail', 'page-attributes', 'revisions' ),
		'show_in_rest'  => true,
	) );

	register_taxonomy( 'productcat', 'product', array(
		'labels'            => array( 'name' => 'Product categories', 'singular_name' => 'Product category' ),
		'public'            => true,
		'hierarchical'      => true,
		'rewrite'           => array( 'slug' => 'productcat', 'with_front' => false ),
		'show_admin_column' => true,
		'show_in_rest'      => true,
	) );

	// Format groups used to group and filter the product table (Agar plates & slants, Bi-plates, ...).
	register_taxonomy( 'product_group', 'product', array(
		'labels'            => array( 'name' => 'Product formats', 'singular_name' => 'Product format' ),
		'public'            => false,
		'show_ui'           => true,
		'hierarchical'      => true,
		'show_admin_column' => true,
		'show_in_rest'      => true,
		'meta_box_cb'       => false, // Picked with the "Format" field instead.
	) );

	register_post_type( 'document', array(
		'labels'        => array(
			'name'          => 'Certificates',
			'singular_name' => 'Certificate of Analysis',
			'add_new_item'  => 'Add certificate',
			'edit_item'     => 'Edit certificate',
			'all_items'     => 'All certificates',
		),
		'description'   => 'Certificates of Analysis, searchable on the Documents page.',
		'public'        => true,
		'has_archive'   => false,
		'rewrite'       => array( 'slug' => 'document', 'with_front' => false ),
		'menu_icon'     => 'dashicons-media-document',
		'menu_position' => 21,
		'supports'      => array( 'title' ),
		'exclude_from_search' => true,
	) );

	register_post_type( 'testimonial', array(
		'labels'        => array(
			'name'          => 'Testimonials',
			'singular_name' => 'Testimonial',
			'add_new_item'  => 'Add testimonial',
			'edit_item'     => 'Edit testimonial',
		),
		'public'        => false,
		'show_ui'       => true,
		'menu_icon'     => 'dashicons-format-quote',
		'menu_position' => 22,
		'supports'      => array( 'title', 'page-attributes' ),
	) );

	register_post_type( 'enquiry', array(
		'labels'          => array(
			'name'          => 'Enquiries',
			'singular_name' => 'Enquiry',
			'edit_item'     => 'Enquiry',
			'search_items'  => 'Search enquiries',
			'not_found'     => 'No enquiries yet.',
		),
		'public'          => false,
		'show_ui'         => true,
		'menu_icon'       => 'dashicons-email-alt',
		'menu_position'   => 23,
		'supports'        => array( 'title' ),
		'capability_type' => 'post',
		'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
		'map_meta_cap'    => true,
	) );
} );

/** A certificate URL (/document/<slug>/) forwards to its PDF. */
add_action( 'template_redirect', function () {
	if ( is_singular( 'document' ) ) {
		$file = mm_field( 'pdf', get_queried_object_id() );
		$url  = is_array( $file ) ? $file['url'] : $file;
		wp_safe_redirect( $url ? $url : home_url( '/documents/' ), 301 );
		exit;
	}
} );

/** Products are listed in catalogue order in the admin too. */
add_action( 'pre_get_posts', function ( $q ) {
	if ( is_admin() && $q->is_main_query() && 'product' === $q->get( 'post_type' ) && ! $q->get( 'orderby' ) ) {
		$q->set( 'orderby', array( 'menu_order' => 'ASC', 'title' => 'ASC' ) );
	}
} );

/** PDFs on other domains are allowed as redirect targets for certificates. */
add_filter( 'allowed_redirect_hosts', function ( $hosts ) {
	$hosts[] = 'microbesmedia.com';
	return $hosts;
} );
