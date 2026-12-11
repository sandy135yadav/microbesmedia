<?php
/**
 * Template helpers. Every value printed by these helpers is escaped here or by the caller.
 */
defined( 'ABSPATH' ) || exit;

/** A custom field on a post (current post by default). Works without the fields plugin too. */
function mm_field( $key, $post_id = null, $default = '' ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$value   = function_exists( 'get_field' ) ? get_field( $key, $post_id ) : get_post_meta( $post_id, $key, true );
	return ( null === $value || '' === $value || false === $value || array() === $value ) ? $default : $value;
}

/** A value from Site Settings. */
function mm_opt( $key, $default = '' ) {
	$value = function_exists( 'get_field' ) ? get_field( $key, 'option' ) : get_option( 'options_' . $key );
	return ( null === $value || '' === $value || false === $value || array() === $value ) ? $default : $value;
}

/** Repeater rows as a plain array (empty array when unset). */
function mm_rows( $key, $post_id = null ) {
	$rows = 'option' === $post_id ? mm_opt( $key, array() ) : mm_field( $key, $post_id, array() );
	return is_array( $rows ) ? $rows : array();
}

/** Phone numbers from Site Settings, e.g. array( '+91-7428385188', ... ). */
function mm_phones() {
	$out = array();
	foreach ( mm_rows( 'phones', 'option' ) as $row ) {
		if ( ! empty( $row['number'] ) ) {
			$out[] = $row['number'];
		}
	}
	return $out;
}

/** tel: link target for a phone number as written ("+91-7428385188" -> "tel:+917428385188"). */
function mm_tel( $number ) {
	return 'tel:' . preg_replace( '/[^0-9+]/', '', $number );
}

/** Phone links joined with ", " (footer, home contact block). */
function mm_phone_links( $sep = ', ' ) {
	$links = array();
	foreach ( mm_phones() as $p ) {
		$links[] = '<a href="' . esc_attr( mm_tel( $p ) ) . '">' . esc_html( $p ) . '</a>';
	}
	return implode( $sep, $links );
}

function mm_email() {
	return mm_opt( 'email', get_option( 'admin_email' ) );
}

function mm_brochure_url() {
	$file = mm_opt( 'brochure' );
	return is_array( $file ) ? $file['url'] : (string) $file;
}

/** Logo URL: the uploaded logo, or the SVG that ships with the theme. */
function mm_logo_url( $white = false ) {
	$id = mm_opt( $white ? 'logo_white' : 'logo' );
	if ( $id ) {
		$url = wp_get_attachment_url( $id );
		if ( $url ) {
			return $url;
		}
	}
	return MM_URI . '/assets/img/' . ( $white ? 'logo-white.svg' : 'logo.svg' );
}

/**
 * <img> for an attachment ID. $attrs adds or overrides attributes (alt, loading, fetchpriority, class).
 */
function mm_img( $id, $size = 'large', $attrs = array() ) {
	if ( is_array( $id ) ) {
		$id = $id['ID'] ?? 0;
	}
	if ( ! $id ) {
		return '';
	}
	$attrs = wp_parse_args( $attrs, array( 'loading' => 'lazy', 'class' => '' ) );
	if ( '' === $attrs['class'] ) {
		unset( $attrs['class'] );
	}
	if ( 'eager' === $attrs['loading'] ) {
		$attrs['loading']  = false; // Above the fold: no lazy loading.
		$attrs['decoding'] = 'async';
	}
	return wp_get_attachment_image( $id, $size, false, $attrs );
}

/** Image alt text for an attachment, with a fallback. */
function mm_alt( $id, $fallback = '' ) {
	$alt = $id ? get_post_meta( $id, '_wp_attachment_image_alt', true ) : '';
	return $alt ? $alt : $fallback;
}

/**
 * A button or link from a Link field (array with url, title, target).
 * Links to PDFs and other sites open in a new tab, as in the static build.
 */
function mm_link( $link, $class = 'btn btn--primary', $icon = '' ) {
	if ( empty( $link['url'] ) ) {
		return '';
	}
	$target = ! empty( $link['target'] ) ? $link['target'] : '';
	$rel    = '_blank' === $target ? ' rel="noopener"' : '';
	return sprintf(
		'<a class="%s" href="%s"%s%s>%s%s</a>',
		esc_attr( $class ),
		esc_url( mm_resolve_url( $link['url'] ) ),
		$target ? ' target="' . esc_attr( $target ) . '"' : '',
		$rel,
		$icon ? mm_icon( $icon ) : '',
		esc_html( $link['title'] ?? '' )
	);
}

/**
 * Resolves the shortcuts the import uses in link fields:
 * "{brochure}" -> brochure PDF, "{phone}" -> first phone number, "/about-us/" -> home_url( '/about-us/' ).
 */
function mm_resolve_url( $url ) {
	if ( '{brochure}' === $url ) {
		return mm_brochure_url();
	}
	if ( '{phone}' === $url ) {
		$phones = mm_phones();
		return $phones ? mm_tel( $phones[0] ) : '';
	}
	if ( str_starts_with( $url, '/' ) && ! str_starts_with( $url, '//' ) ) {
		return home_url( $url );
	}
	return $url;
}

/** Plain text, with line breaks kept as <br>. */
function mm_text( $text ) {
	return nl2br( esc_html( $text ) );
}

/* ---------- Products ---------- */

/** The product's format group term (Agar plates & slants, Bi-plates, ...). */
function mm_product_group( $post_id ) {
	$terms = get_the_terms( $post_id, 'product_group' );
	return ( $terms && ! is_wp_error( $terms ) ) ? $terms[0] : null;
}

/** All products in catalogue order. */
function mm_products( $args = array() ) {
	return get_posts( wp_parse_args( $args, array(
		'post_type'      => 'product',
		'posts_per_page' => -1,
		'orderby'        => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
		'no_found_rows'  => true,
	) ) );
}

/** Data sheet URL for a product ('' when none). */
function mm_datasheet_url( $post_id ) {
	$file = mm_field( 'datasheet', $post_id );
	return is_array( $file ) ? $file['url'] : (string) $file;
}

/**
 * Small illustration for a product: a petri dish tinted like the medium, a split dish for
 * bi-plates, or a tube for liquid and tubed media. Same rules as the static build.
 */
function mm_plate_svg( $post_id ) {
	$t     = strtolower( get_the_title( $post_id ) );
	$group = mm_product_group( $post_id );
	$shape = $group ? get_term_meta( $group->term_id, 'shape', true ) : 'plate';
	$fill  = '#e8cf86';
	$rules = array(
		'blood culture' => '#e9c9a4',
		'chocolate'     => '#7a4a2c',
		'blood'         => '#b3262d',
		'cna'           => '#b3262d',
		'macconkey'     => '#d9798f',
		'chrom'         => '#c9b7d9',
		'xylose'        => '#d9534f',
		'hektoen'       => '#6f9e5c',
		'tcbs'          => '#4f9a6a',
		'thiosulfate'   => '#4f9a6a',
		'simmons'       => '#4f9a6a',
		'mannitol salt' => '#e88a7a',
		'urea'          => '#e88a7a',
		'sabouraud'     => '#e6cf9a',
	);
	foreach ( $rules as $needle => $color ) {
		if ( str_contains( $t, $needle ) ) {
			$fill = $color;
			break;
		}
	}
	if ( 'tube' === $shape ) {
		return '<svg viewBox="0 0 88 88" aria-hidden="true"><rect x="34" y="6" width="20" height="76" rx="10" fill="#fff" stroke="#9fb2bd" stroke-width="2"/>'
			. '<path d="M36 40h16v32a8 8 0 0 1-16 0z" fill="' . $fill . '" opacity=".9"/><rect x="31" y="4" width="26" height="10" rx="3" fill="#0b6b70"/></svg>';
	}
	$half = 'split' === $shape ? '<path d="M44 12v64" stroke="#fff" stroke-width="3"/>' : '';
	return '<svg viewBox="0 0 88 88" aria-hidden="true"><circle cx="44" cy="44" r="40" fill="#fff" stroke="#9fb2bd" stroke-width="2"/>'
		. '<circle cx="44" cy="44" r="33" fill="' . $fill . '" opacity=".92"/>' . $half
		. '<circle cx="34" cy="36" r="3" fill="#fff" opacity=".7"/><circle cx="52" cy="50" r="2.4" fill="#fff" opacity=".6"/><circle cx="46" cy="30" r="1.8" fill="#fff" opacity=".6"/></svg>';
}

/* ---------- Shared blocks ---------- */

/**
 * Inner-page header band: photo, breadcrumbs, title and subheading.
 *
 * @param string $title    Page title (plain text).
 * @param string $sub_html Subheading HTML (already escaped).
 * @param int    $image    Attachment ID.
 * @param array  $crumbs   Middle breadcrumbs: array( array( url, label ), ... ).
 */
function mm_page_hero( $title, $sub_html, $image, $crumbs = array() ) {
	get_template_part( 'template-parts/page-hero', null, compact( 'title', 'sub_html', 'image', 'crumbs' ) );
}

/** The enquiry form. $dark = light-on-blue variant. */
function mm_enquiry_form( $fid, $dark = false ) {
	get_template_part( 'template-parts/enquiry-form', null, array( 'fid' => $fid, 'dark' => $dark ) );
}

/** Format a date like the live site: 28 June 2026. */
function mm_date( $post_id = null ) {
	return get_the_date( 'j F Y', $post_id );
}

/** First tag of a post (used as the small label on post cards). */
function mm_post_tag( $post_id ) {
	$tags = get_the_tags( $post_id );
	return $tags ? $tags[0]->name : '';
}
