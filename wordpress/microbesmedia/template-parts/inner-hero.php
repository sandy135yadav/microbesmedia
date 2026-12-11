<?php
/** Header band for a normal page, from its "Page header" fields. */
defined( 'ABSPATH' ) || exit;
mm_page_hero( get_the_title(), esc_html( mm_field( 'hero_sub' ) ), mm_field( 'hero_image' ) );
