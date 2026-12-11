<?php
/**
 * Product category archive (/productcat/<slug>/). Same layout as the Products page.
 * The old site's only category with products is "All products", so every category shows the full table.
 */
defined( 'ABSPATH' ) || exit;
get_header();
$mm_products_page = get_page_by_path( 'products' );
$mm_pid           = $mm_products_page ? $mm_products_page->ID : 0;
mm_page_hero( 'Products', esc_html( mm_field( 'hero_sub', $mm_pid ) ), mm_field( 'hero_image', $mm_pid ) );
if ( $mm_pid ) {
	get_template_part( 'template-parts/products-intro', null, array( 'page' => $mm_pid ) );
}
get_template_part( 'template-parts/products-table', null, array( 'heading' => single_term_title( '', false ) ) );
get_footer();
