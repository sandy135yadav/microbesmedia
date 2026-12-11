<?php
/**
 * Search engine basics: titles, meta description, Open Graph, schema.org data and old-URL redirects.
 * If an SEO plugin (Yoast or Rank Math) is installed later, the tags here switch off by themselves.
 */
defined( 'ABSPATH' ) || exit;

function mm_seo_plugin_active() {
	return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' );
}

/** The post whose SEO fields apply (the front page counts as a page). */
function mm_seo_post_id() {
	return is_singular() || is_front_page() ? get_queried_object_id() : 0;
}

add_filter( 'pre_get_document_title', function ( $title ) {
	if ( mm_seo_plugin_active() ) {
		return $title;
	}
	$id = mm_seo_post_id();
	if ( $id && mm_field( 'seo_title', $id ) ) {
		return mm_field( 'seo_title', $id );
	}
	return $title;
} );
add_filter( 'document_title_separator', fn() => '|' );

/** Meta description: the field, else the start of the page's text. */
function mm_meta_description() {
	$id = mm_seo_post_id();
	if ( ! $id ) {
		return get_bloginfo( 'description' );
	}
	$desc = mm_field( 'seo_description', $id );
	if ( ! $desc ) {
		$source = get_post_type( $id ) === 'product' ? mm_field( 'description', $id ) : get_post_field( 'post_content', $id );
		$desc   = wp_trim_words( wp_strip_all_tags( strip_shortcodes( (string) $source ) ), 28, '…' );
	}
	return $desc;
}

function mm_share_image( $id ) {
	$img = 0;
	if ( $id ) {
		$img = get_post_thumbnail_id( $id );
		if ( ! $img && get_post_type( $id ) === 'page' ) {
			$img = mm_field( 'hero_image', $id );
		}
		if ( ! $img && is_front_page() ) {
			$slides = mm_rows( 'slides', $id );
			$img    = $slides[0]['image'] ?? 0;
		}
	}
	return $img ? wp_get_attachment_image_url( $img, 'mm-hero' ) : '';
}

add_action( 'wp_head', function () {
	if ( mm_seo_plugin_active() ) {
		return;
	}
	$id    = mm_seo_post_id();
	$desc  = mm_meta_description();
	$title = wp_get_document_title();
	$url   = $id ? get_permalink( $id ) : home_url( add_query_arg( array() ) );
	$image = mm_share_image( $id );
	if ( $desc ) {
		printf( '<meta name="description" content="%s">' . "\n", esc_attr( $desc ) );
	}
	printf( '<meta property="og:title" content="%s">' . "\n", esc_attr( $title ) );
	if ( $desc ) {
		printf( '<meta property="og:description" content="%s">' . "\n", esc_attr( $desc ) );
	}
	printf( '<meta property="og:type" content="%s">' . "\n", is_singular( 'post' ) ? 'article' : 'website' );
	printf( '<meta property="og:url" content="%s">' . "\n", esc_url( $url ) );
	printf( '<meta property="og:site_name" content="%s">' . "\n", esc_attr( get_bloginfo( 'name' ) ) );
	if ( $image ) {
		printf( '<meta property="og:image" content="%s">' . "\n", esc_url( $image ) );
		echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
	}

	// schema.org structured data.
	$graph = array();
	if ( is_front_page() ) {
		$phones  = mm_phones();
		$graph[] = array_filter( array(
			'@type'     => 'Organization',
			'name'      => get_bloginfo( 'name' ),
			'url'       => home_url( '/' ),
			'logo'      => mm_logo_url(),
			'email'     => mm_email(),
			'telephone' => $phones[0] ?? '',
			'address'   => mm_opt( 'address_full' ),
		) );
	} elseif ( is_singular( 'product' ) ) {
		$graph[] = array_filter( array(
			'@type'       => 'Product',
			'name'        => get_the_title( $id ),
			'sku'         => mm_field( 'code', $id ),
			'description' => $desc,
			'url'         => get_permalink( $id ),
			'brand'       => array( '@type' => 'Brand', 'name' => get_bloginfo( 'name' ) ),
		) );
	} elseif ( is_singular( 'post' ) ) {
		$graph[] = array_filter( array(
			'@type'         => 'Article',
			'headline'      => get_the_title( $id ),
			'datePublished' => get_the_date( 'c', $id ),
			'dateModified'  => get_the_modified_date( 'c', $id ),
			'image'         => $image,
			'author'        => array( '@type' => 'Organization', 'name' => get_bloginfo( 'name' ) ),
			'publisher'     => array( '@type' => 'Organization', 'name' => get_bloginfo( 'name' ), 'logo' => array( '@type' => 'ImageObject', 'url' => mm_logo_url() ) ),
		) );
	}
	if ( $graph ) {
		echo '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@graph' => $graph ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG ) . "</script>\n";
	}
}, 5 );

/** "Hide from search engines" switch on a page, post or product. */
add_filter( 'wp_robots', function ( $robots ) {
	$id = mm_seo_post_id();
	if ( $id && mm_field( 'seo_noindex', $id ) ) {
		$robots['noindex'] = true;
	}
	return $robots;
} );

/** Old addresses from the previous site that now forward elsewhere (301). */
function mm_redirects() {
	return apply_filters( 'mm_redirects', array(
		'home-2'                          => '/',
		'sample-page'                     => '/',
		// Empty categories and the one certificate entry (without a PDF) on the old site.
		'productcat/clinical-microbiology' => '/products/',
		'productcat/food-beverages'        => '/products/',
		'productcat/pharmaceutical'        => '/products/',
		'document/m1640_simmons-citrate-agar' => '/documents/',
	) );
}

add_action( 'template_redirect', function () {
	// Product categories with no products (e.g. /productcat/pharmaceutical/) forward to the product list.
	if ( is_tax( 'productcat' ) ) {
		$term = get_queried_object();
		if ( $term && 0 === (int) $term->count ) {
			wp_safe_redirect( home_url( '/products/' ), 301 );
			exit;
		}
	}
	if ( ! is_404() ) {
		return;
	}
	$path = trim( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '', PHP_URL_PATH ), '/' );
	$map  = mm_redirects();
	if ( isset( $map[ $path ] ) ) {
		wp_safe_redirect( home_url( $map[ $path ] ), 301 );
		exit;
	}
} );

/** Keep internal post types out of the sitemap. */
add_filter( 'wp_sitemaps_post_types', function ( $types ) {
	unset( $types['document'], $types['testimonial'], $types['enquiry'] );
	return $types;
} );
add_filter( 'wp_sitemaps_taxonomies', function ( $tax ) {
	unset( $tax['product_group'], $tax['category'], $tax['post_tag'] );
	return $tax;
} );
add_filter( 'wp_sitemaps_add_provider', fn( $provider, $name ) => 'users' === $name ? false : $provider, 10, 2 );
