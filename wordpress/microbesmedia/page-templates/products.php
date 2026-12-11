<?php
/**
 * Template Name: Products
 */
defined( 'ABSPATH' ) || exit;
get_header();
get_template_part( 'template-parts/inner-hero' );
get_template_part( 'template-parts/products-intro', null, array( 'page' => get_the_ID() ) );
get_template_part( 'template-parts/products-table', null, array( 'heading' => mm_field( 'list_heading', null, 'All products' ) ) );
get_footer();
