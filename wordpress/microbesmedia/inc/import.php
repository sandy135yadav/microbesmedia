<?php
/**
 * One-time content import into a fresh WordPress install.
 *
 *   wp microbesmedia import            (WP-CLI)
 *   Tools > Microbes Media import      (admin button, for hosts without WP-CLI)
 *
 * Creates or updates: site options, Site Settings, pages (with their fields), 48 products,
 * product formats, the product category, blog posts, testimonials and menus, and copies every
 * photo and PDF into the media library. PDFs keep their old /wp-content/uploads/YYYY/MM/ paths,
 * so existing links keep working. Running it again updates the same items instead of adding copies.
 */
defined( 'ABSPATH' ) || exit;

class MM_Importer {

	private $dir;
	private $content;
	private $log  = array();
	private $media = array();
	private $skip_pdfs;

	public function __construct( $skip_pdfs = false ) {
		$this->dir       = MM_DIR . '/import';
		$this->skip_pdfs = $skip_pdfs;
	}

	public function log() {
		return $this->log;
	}

	private function say( $msg ) {
		$this->log[] = $msg;
		if ( defined( 'WP_CLI' ) && WP_CLI ) {
			WP_CLI::log( $msg );
		}
	}

	public function run() {
		if ( ! function_exists( 'update_field' ) ) {
			$this->say( 'ERROR: activate Secure Custom Fields first.' );
			return false;
		}
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/media.php';
		require_once ABSPATH . 'wp-admin/includes/image.php';
		wp_raise_memory_limit( 'admin' );
		if ( function_exists( 'set_time_limit' ) ) {
			set_time_limit( 900 );
		}

		$this->content = require $this->dir . '/content.php';
		$this->options();
		$this->settings();
		$pages = $this->pages();
		$this->products();
		$this->posts();
		$this->testimonials();
		$this->menus( $pages );
		flush_rewrite_rules();
		$this->say( 'Done.' );
		return true;
	}

	/* ---------- helpers ---------- */

	private function json( $file ) {
		return json_decode( file_get_contents( $this->dir . '/' . $file ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	}

	/** Find an item this import made before, by slug. */
	private function find( $type, $slug ) {
		global $wpdb;
		return (int) $wpdb->get_var( $wpdb->prepare(
			"SELECT ID FROM {$wpdb->posts} WHERE post_type = %s AND post_name = %s AND post_status NOT IN ('trash', 'auto-draft', 'inherit') ORDER BY ID LIMIT 1",
			$type,
			$slug
		) );
	}

	private function upsert( $type, $slug, $args ) {
		$id   = $this->find( $type, $slug );
		$args = array_merge( array( 'post_type' => $type, 'post_name' => $slug, 'post_status' => 'publish' ), $args );
		if ( $id ) {
			$args['ID'] = $id;
			wp_update_post( wp_slash( $args ) );
			return $id;
		}
		return wp_insert_post( wp_slash( $args ) );
	}

	/** Attachment ID for a file in import/images/ (copied into the media library once). */
	private function image( $name ) {
		if ( isset( $this->media[ $name ] ) ) {
			return $this->media[ $name ];
		}
		$existing = get_posts( array( 'post_type' => 'attachment', 'post_status' => 'inherit', 'meta_key' => '_mm_source', 'meta_value' => $name, 'posts_per_page' => 1, 'fields' => 'ids' ) );
		if ( $existing ) {
			return $this->media[ $name ] = $existing[0];
		}
		$path = $this->dir . '/images/' . $name;
		if ( ! file_exists( $path ) ) {
			$this->say( "WARNING: image $name not found." );
			return 0;
		}
		$up = wp_upload_bits( basename( $name ), null, file_get_contents( $path ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		if ( ! empty( $up['error'] ) ) {
			$this->say( "WARNING: could not copy $name: {$up['error']}" );
			return 0;
		}
		$id = $this->attach( $up['file'], $name, $this->content['image_alts'][ $name ] ?? '' );
		$this->say( "Image: $name" );
		return $this->media[ $name ] = $id;
	}

	/** Attachment ID for a PDF on the old site, stored at the same uploads path. */
	private function pdf( $url ) {
		if ( ! $url ) {
			return 0;
		}
		$existing = get_posts( array( 'post_type' => 'attachment', 'post_status' => 'inherit', 'meta_key' => '_mm_source', 'meta_value' => $url, 'posts_per_page' => 1, 'fields' => 'ids' ) );
		if ( $existing ) {
			return $existing[0];
		}
		if ( $this->skip_pdfs ) {
			return 0;
		}
		$tmp = download_url( $url, 120 );
		if ( is_wp_error( $tmp ) ) {
			$this->say( "WARNING: could not download $url (" . $tmp->get_error_message() . '). Run the import again later.' );
			return 0;
		}
		$time = preg_match( '#/uploads/(\d{4}/\d{2})/#', $url, $m ) ? $m[1] : null;
		$up   = wp_upload_bits( rawurldecode( basename( wp_parse_url( $url, PHP_URL_PATH ) ) ), null, file_get_contents( $tmp ), $time ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		wp_delete_file( $tmp );
		if ( ! empty( $up['error'] ) ) {
			$this->say( "WARNING: could not save $url: {$up['error']}" );
			return 0;
		}
		$this->say( 'PDF: ' . basename( $up['file'] ) );
		return $this->attach( $up['file'], $url, '' );
	}

	private function attach( $file, $source, $alt ) {
		$type = wp_check_filetype( $file );
		$id   = wp_insert_attachment( array(
			'post_mime_type' => $type['type'],
			'post_title'     => preg_replace( '/\.[^.]+$/', '', basename( $file ) ),
			'post_status'    => 'inherit',
		), $file );
		if ( str_starts_with( (string) $type['type'], 'image/' ) ) {
			wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $file ) );
		}
		update_post_meta( $id, '_mm_source', $source );
		if ( $alt ) {
			update_post_meta( $id, '_wp_attachment_image_alt', $alt );
		}
		return $id;
	}

	/** Swap image file names (anywhere in a value) for attachment IDs. */
	private function resolve_images( $value ) {
		if ( is_array( $value ) ) {
			return array_map( array( $this, 'resolve_images' ), $value );
		}
		if ( is_string( $value ) && preg_match( '/^[\w\/-]+\.(jpe?g|png|webp|svg)$/i', $value ) ) {
			return $this->image( $value );
		}
		return $value;
	}

	/** Save field values on a post (or 'option'), looking each field up in the given groups. */
	private function fields( $post_id, $values, $groups ) {
		foreach ( $values as $name => $value ) {
			$key = '';
			foreach ( $groups as $g ) {
				if ( acf_get_field( 'field_' . $g . '_' . $name ) ) {
					$key = 'field_' . $g . '_' . $name;
					break;
				}
			}
			if ( ! $key ) {
				$this->say( "WARNING: no field '$name' in " . implode( ', ', $groups ) );
				continue;
			}
			update_field( $key, $this->resolve_images( $value ), $post_id );
		}
	}

	/* ---------- steps ---------- */

	private function options() {
		update_option( 'blogname', 'Microbes Media' );
		update_option( 'blogdescription', 'Fueling precision in microbial diagnostics' );
		update_option( 'timezone_string', 'Asia/Kolkata' );
		update_option( 'date_format', 'j F Y' );
		update_option( 'default_comment_status', 'closed' );
		update_option( 'default_ping_status', 'closed' );
		update_option( 'permalink_structure', '/%postname%/' );
		update_option( 'uploads_use_yearmonth_folders', 1 );
		$this->say( 'Options: site name, time zone, permalinks.' );
	}

	private function settings() {
		$s = $this->content['settings'];
		$brochure = $this->pdf( $this->content['brochure'] );
		if ( $brochure ) {
			$s['brochure'] = $brochure;
		}
		$this->fields( 'option', $s, array( 'mm_settings' ) );
		$this->say( 'Site Settings saved.' );
	}

	private function pages() {
		$ids = array();
		$groups = array( 'mm_page_hero', 'mm_home', 'mm_about', 'mm_products_page', 'mm_documents_page', 'mm_contact_page', 'mm_support_page' );
		foreach ( $this->content['pages'] as $i => $p ) {
			$id = $this->upsert( 'page', $p['slug'], array(
				'post_title'   => $p['title'],
				'post_content' => $p['content'] ?? '',
				'menu_order'   => $i,
			) );
			update_post_meta( $id, '_wp_page_template', $p['template'] ?? 'default' );
			if ( ! empty( $p['front'] ) ) {
				update_option( 'show_on_front', 'page' );
				update_option( 'page_on_front', $id );
			}
			$this->fields( $id, $p['fields'], $groups );
			$this->seo( $id, $p['seo'][0], $p['seo'][1], ! empty( $p['seo'][2] ) );
			$ids[ $p['slug'] ] = $id;
			$this->say( "Page: {$p['title']}" );
		}
		return $ids;
	}

	private function seo( $id, $title, $desc, $noindex = false ) {
		update_field( 'field_mm_seo_seo_title', $title, $id );
		update_field( 'field_mm_seo_seo_description', $desc, $id );
		update_field( 'field_mm_seo_seo_noindex', $noindex ? 1 : 0, $id );
	}

	private function products() {
		$terms = array();
		foreach ( $this->content['groups'] as $json_name => list( $label, $slug, $shape, $order ) ) {
			$t = get_term_by( 'slug', $slug, 'product_group' );
			$t = $t ? $t->term_id : wp_insert_term( $label, 'product_group', array( 'slug' => $slug ) )['term_id'];
			wp_update_term( $t, 'product_group', array( 'name' => $label ) );
			update_term_meta( $t, 'shape', $shape );
			update_term_meta( $t, 'order', $order );
			$terms[ $json_name ] = $t;
		}
		$cat = get_term_by( 'slug', 'all-products', 'productcat' );
		$cat = $cat ? $cat->term_id : wp_insert_term( 'All products', 'productcat', array( 'slug' => 'all-products' ) )['term_id'];

		$products = $this->json( 'products.json' );
		$by_code  = array();
		foreach ( $products as $i => $p ) {
			$id = $this->upsert( 'product', $p['slug'], array( 'post_title' => $p['title'], 'menu_order' => $i + 1 ) );
			wp_set_object_terms( $id, array( (int) $terms[ $p['group'] ] ), 'product_group' );
			wp_set_object_terms( $id, array( (int) $cat ), 'productcat' );
			update_field( 'field_mm_product_code', $p['code'], $id );
			update_field( 'field_mm_product_pack', $p['pack'], $id );
			update_field( 'field_mm_product_group', (int) $terms[ $p['group'] ], $id );
			update_field( 'field_mm_product_description', empty( $p['refs'] ) ? $p['desc_html'] : '', $id );
			$pdf = $this->pdf( $p['pdf'] ?? '' );
			if ( $pdf ) {
				update_field( 'field_mm_product_datasheet', $pdf, $id );
			}
			$desc = trim( mb_substr( wp_strip_all_tags( $p['desc_html'] ), 0, 155 ) );
			$this->seo( $id, "{$p['title']} ({$p['code']}) | Microbes Media", $desc );
			$by_code[ $p['code'] ] = $id;
		}
		foreach ( $products as $p ) {
			if ( ! empty( $p['refs'] ) ) {
				$refs = array_values( array_filter( array_map( fn( $c ) => $by_code[ $c ] ?? 0, $p['refs'] ) ) );
				update_field( 'field_mm_product_refs', $refs, $by_code[ $p['code'] ] );
			}
		}
		$this->say( 'Products: ' . count( $products ) );
	}

	private function posts() {
		foreach ( $this->json( 'posts.json' ) as $i => $p ) {
			// Same-day posts keep the file's order (first = newest).
			$time = gmdate( 'H:i:s', 12 * HOUR_IN_SECONDS - $i * MINUTE_IN_SECONDS );
			$id   = $this->upsert( 'post', $p['slug'], array(
				'post_title'    => $p['title'],
				'post_content'  => $p['body'],
				'post_date'     => $p['iso'] . ' ' . $time,
				'post_date_gmt' => get_gmt_from_date( $p['iso'] . ' ' . $time ),
			) );
			wp_set_post_tags( $id, array( $p['tag'] ), false );
			$img = $this->image( $p['image'] );
			if ( $img ) {
				set_post_thumbnail( $id, $img );
			}
			$first = preg_match( '#<p>(.*?)</p>#s', $p['body'], $m ) ? wp_strip_all_tags( $m[1] ) : '';
			$this->seo( $id, "{$p['title']} – Microbes Media", trim( mb_substr( $first, 0, 155 ) ) );
			$this->say( "Post: {$p['title']}" );
		}
		// The default "Hello world!" post is not wanted.
		$hello = $this->find( 'post', 'hello-world' );
		if ( $hello ) {
			wp_delete_post( $hello, true );
		}
		$sample = $this->find( 'page', 'sample-page' );
		if ( $sample ) {
			wp_delete_post( $sample, true );
		}
	}

	private function testimonials() {
		$file = $this->dir . '/testimonials.json';
		if ( ! file_exists( $file ) ) {
			return;
		}
		foreach ( $this->json( 'testimonials.json' ) as $i => $t ) {
			$id = $this->upsert( 'testimonial', sanitize_title( $t['name'] ), array( 'post_title' => $t['name'], 'menu_order' => $i ) );
			update_field( 'field_mm_testimonial_quote', $t['quote'], $id );
			update_field( 'field_mm_testimonial_role', $t['role'] ?? '', $id );
		}
		$this->say( 'Testimonials imported (the current ones are placeholders: replace or unpublish them).' );
	}

	private function menus( $pages ) {
		$locations = get_theme_mod( 'nav_menu_locations', array() );
		foreach ( $this->content['menus'] as $name => list( $location, $items ) ) {
			$menu = wp_get_nav_menu_object( $name );
			$menu_id = $menu ? $menu->term_id : wp_create_nav_menu( $name );
			foreach ( (array) wp_get_nav_menu_items( $menu_id ) as $old ) {
				wp_delete_post( $old->ID, true );
			}
			$pos = 1;
			foreach ( $items as $slug => $label ) {
				if ( empty( $pages[ $slug ] ) ) {
					continue;
				}
				wp_update_nav_menu_item( $menu_id, 0, array(
					'menu-item-title'     => $label,
					'menu-item-object'    => 'page',
					'menu-item-object-id' => $pages[ $slug ],
					'menu-item-type'      => 'post_type',
					'menu-item-status'    => 'publish',
					'menu-item-position'  => $pos++,
				) );
			}
			$locations[ $location ] = $menu_id;
		}
		set_theme_mod( 'nav_menu_locations', $locations );
		$this->say( 'Menus: ' . implode( ', ', array_keys( $this->content['menus'] ) ) );
	}
}

/* ---------- WP-CLI ---------- */
if ( defined( 'WP_CLI' ) && WP_CLI ) {
	/**
	 * Import the Microbes Media content into this site.
	 *
	 * [--skip-pdfs]
	 * : Do not download data sheet PDFs from the old site.
	 */
	WP_CLI::add_command( 'microbesmedia import', function ( $args, $assoc ) {
		$ok = ( new MM_Importer( ! empty( $assoc['skip-pdfs'] ) ) )->run();
		$ok ? WP_CLI::success( 'Import finished.' ) : WP_CLI::error( 'Import stopped.' );
	} );
}

/* ---------- Tools > Microbes Media import ---------- */
add_action( 'admin_menu', function () {
	add_management_page( 'Microbes Media import', 'Microbes Media import', 'manage_options', 'mm-import', function () {
		echo '<div class="wrap"><h1>Microbes Media import</h1>';
		$log = get_transient( 'mm_import_log' );
		if ( $log ) {
			delete_transient( 'mm_import_log' );
			echo '<div class="notice notice-success"><p>Import finished.</p></div><pre style="background:#fff;padding:12px;max-height:420px;overflow:auto">' . esc_html( implode( "\n", $log ) ) . '</pre>';
		}
		echo '<p>Creates or updates every page, product, post, testimonial, menu and Site Settings value from the theme\'s <code>import/</code> folder, and copies the photos and PDFs into the media library. Running it again updates the same items: it does not make copies, but it does overwrite edits made in the admin.</p>';
		echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
		wp_nonce_field( 'mm_import' );
		echo '<input type="hidden" name="action" value="mm_import">';
		submit_button( 'Run import', 'primary', 'submit', false, array( 'onclick' => "return confirm('Run the import? It overwrites imported content with the original values.');" ) );
		echo '</form></div>';
	} );
} );

add_action( 'admin_post_mm_import', function () {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'Not allowed.' );
	}
	check_admin_referer( 'mm_import' );
	$importer = new MM_Importer();
	$importer->run();
	set_transient( 'mm_import_log', $importer->log(), 300 );
	wp_safe_redirect( admin_url( 'tools.php?page=mm-import' ) );
	exit;
} );
