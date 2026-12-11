<?php
/**
 * Microbes Media theme bootstrap.
 *
 * inc/setup.php       theme supports, menus, assets
 * inc/icons.php       inline SVG icon set (mm_icon())
 * inc/helpers.php     template helpers (settings, images, links, product drawing)
 * inc/post-types.php  product, document, testimonial, enquiry + taxonomies
 * inc/fields.php      every custom field group, registered in PHP
 * inc/settings.php    the Site Settings screen
 * inc/menus.php       menu output that matches the design's markup
 * inc/enquiry.php     enquiry form handler (REST route) and admin list
 * inc/seo.php         titles, meta description, Open Graph, schema, redirects
 * inc/admin.php       admin tidy-ups
 * inc/import.php      one-time content import (WP-CLI and Tools screen)
 */

defined( 'ABSPATH' ) || exit;

define( 'MM_VERSION', '1.0.0' );
define( 'MM_DIR', get_template_directory() );
define( 'MM_URI', get_template_directory_uri() );

foreach ( array( 'setup', 'icons', 'helpers', 'post-types', 'fields', 'settings', 'menus', 'enquiry', 'seo', 'admin', 'import' ) as $mm_file ) {
	require_once MM_DIR . '/inc/' . $mm_file . '.php';
}
