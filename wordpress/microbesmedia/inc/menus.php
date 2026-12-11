<?php
/**
 * Menus are managed in Appearance > Menus. These helpers print them with the design's markup.
 */
defined( 'ABSPATH' ) || exit;

/** Top-level items of the menu in a location. */
function mm_menu_items( $location ) {
	$locations = get_nav_menu_locations();
	if ( empty( $locations[ $location ] ) ) {
		return array();
	}
	$items = wp_get_nav_menu_items( $locations[ $location ] );
	if ( ! $items ) {
		return array();
	}
	return array_values( array_filter( $items, function ( $i ) {
		return 0 === (int) $i->menu_item_parent;
	} ) );
}

/** The URL of the page being viewed, normalised for comparison. */
function mm_current_url() {
	if ( is_singular( 'product' ) || is_tax( 'productcat' ) ) {
		return trailingslashit( home_url( '/products/' ) );
	}
	if ( is_front_page() ) {
		return trailingslashit( home_url( '/' ) );
	}
	$obj = get_queried_object();
	if ( $obj instanceof WP_Post ) {
		return trailingslashit( get_permalink( $obj ) );
	}
	return '';
}

/**
 * Prints <li> items for a menu location.
 *
 * @param string $location   Menu location.
 * @param string $link_class Class on each <a> ('' for none).
 */
function mm_menu( $location, $link_class = '' ) {
	$current = mm_current_url();
	foreach ( mm_menu_items( $location ) as $item ) {
		$url = $item->url;
		$cur = $current && trailingslashit( $url ) === $current ? ' aria-current="page"' : '';
		printf(
			'<li><a%s href="%s"%s%s>%s</a></li>' . "\n",
			$link_class ? ' class="' . esc_attr( $link_class ) . '"' : '',
			esc_url( $url ),
			$item->target ? ' target="' . esc_attr( $item->target ) . '" rel="noopener"' : '',
			$cur,
			esc_html( $item->title )
		);
	}
}
