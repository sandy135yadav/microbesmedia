<?php
/**
 * Every custom field group, defined in code (Secure Custom Fields local field groups).
 * Nothing here is created from the admin, and the field editor is hidden (see inc/admin.php),
 * so fields stay version-controlled with the theme.
 *
 * Field shorthand used below: array( name, label, type, extra settings... ).
 */
defined( 'ABSPATH' ) || exit;

/** Expand shorthand field arrays into full SCF field arrays with stable keys. */
function mm_build_fields( $prefix, $fields ) {
	$out = array();
	foreach ( $fields as $f ) {
		list( $name, $label, $type ) = $f;
		$extra = array_slice( $f, 3, null, true );
		$field = array_merge(
			array(
				'key'   => 'field_' . $prefix . '_' . $name,
				'name'  => 'tab' === $type ? '' : $name,
				'label' => $label,
				'type'  => $type,
			),
			$extra
		);
		if ( isset( $field['sub_fields'] ) ) {
			$field['sub_fields'] = mm_build_fields( $prefix . '_' . $name, $field['sub_fields'] );
			if ( 'repeater' === $type ) {
				$field += array( 'layout' => 'block', 'button_label' => 'Add row' );
			}
		}
		if ( 'image' === $type ) {
			$field += array( 'return_format' => 'id', 'preview_size' => 'medium' );
		}
		if ( 'link' === $type ) {
			$field += array( 'return_format' => 'array' );
		}
		if ( 'wysiwyg' === $type ) {
			$field += array( 'tabs' => 'visual', 'toolbar' => 'basic', 'media_upload' => 0 );
		}
		$out[] = $field;
	}
	return $out;
}

/** Register one field group. */
function mm_group( $key, $title, $fields, $location, $extra = array() ) {
	acf_add_local_field_group( array_merge( array(
		'key'                   => 'group_' . $key,
		'title'                 => $title,
		'fields'                => mm_build_fields( $key, $fields ),
		'location'              => $location,
		'position'              => 'normal',
		'style'                 => 'default',
		'label_placement'       => 'top',
		'instruction_placement' => 'field',
	), $extra ) );
}

function mm_is_template( $template ) {
	return array( array( array( 'param' => 'page_template', 'operator' => '==', 'value' => $template ) ) );
}

/** Shared field shapes. */
function mm_icon_field( $name = 'icon', $label = 'Icon' ) {
	return array( $name, $label, 'select', 'choices' => mm_icon_choices(), 'ui' => 0, 'wrapper' => array( 'width' => 30 ) );
}
function mm_cards_field( $name, $label, $max = 0, $with_icon = true ) {
	$sub = array();
	if ( $with_icon ) {
		$sub[] = mm_icon_field();
	}
	$sub[] = array( 'title', 'Title', 'text', 'wrapper' => array( 'width' => $with_icon ? 70 : 100 ) );
	$sub[] = array( 'text', 'Text', 'textarea', 'rows' => 2, 'new_lines' => '' );
	return array( $name, $label, 'repeater', 'sub_fields' => $sub, 'max' => $max, 'layout' => 'block', 'button_label' => 'Add card' );
}
function mm_heading_fields( $prefix, $eyebrow = true ) {
	$f = array();
	if ( $eyebrow ) {
		$f[] = array( $prefix . '_eyebrow', 'Small label above the heading', 'text', 'wrapper' => array( 'width' => 40 ) );
	}
	$f[] = array( $prefix . '_heading', 'Heading', 'text', 'wrapper' => array( 'width' => $eyebrow ? 60 : 100 ) );
	return $f;
}

add_action( 'acf/init', function () {

	/* ---------- Products ---------- */
	mm_group( 'mm_product', 'Product details', array(
		array( 'code', 'Catalogue number', 'text', 'required' => 1, 'placeholder' => 'M100', 'wrapper' => array( 'width' => 25 ) ),
		array( 'pack', 'Pack size', 'text', 'placeholder' => '20 plates/pack', 'wrapper' => array( 'width' => 35 ) ),
		array( 'group', 'Format', 'taxonomy', 'taxonomy' => 'product_group', 'field_type' => 'select', 'add_term' => 0, 'save_terms' => 1, 'load_terms' => 1, 'return_format' => 'id', 'allow_null' => 0, 'required' => 1, 'wrapper' => array( 'width' => 40 ) ),
		array( 'description', 'Description', 'wysiwyg' ),
		array( 'datasheet', 'Data sheet (PDF)', 'file', 'return_format' => 'array', 'mime_types' => 'pdf', 'instructions' => 'Shown as "Download Data Sheet" on the product page and listed on the Documents page.' ),
		array( 'refs', 'For more details, refer to products', 'relationship', 'post_type' => array( 'product' ), 'filters' => array( 'search' ), 'return_format' => 'id', 'instructions' => 'For bi-plates: the single-plate products this one is made of.' ),
	), array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'product' ) ) ), array( 'menu_order' => 0, 'hide_on_screen' => array( 'the_content' ) ) );

	mm_group( 'mm_product_group', 'Format settings', array(
		array( 'shape', 'Drawing on product cards', 'select', 'choices' => array( 'plate' => 'Petri dish', 'split' => 'Split dish (bi-plate)', 'tube' => 'Tube' ), 'default_value' => 'plate' ),
		array( 'order', 'Order in the product table', 'number', 'default_value' => 0 ),
	), array( array( array( 'param' => 'taxonomy', 'operator' => '==', 'value' => 'product_group' ) ) ) );

	/* ---------- Certificates ---------- */
	mm_group( 'mm_document', 'Certificate details', array(
		array( 'product', 'Product', 'post_object', 'post_type' => array( 'product' ), 'return_format' => 'id', 'allow_null' => 1, 'wrapper' => array( 'width' => 50 ) ),
		array( 'lot', 'Lot number', 'text', 'required' => 1, 'wrapper' => array( 'width' => 50 ) ),
		array( 'pdf', 'Certificate (PDF)', 'file', 'return_format' => 'array', 'mime_types' => 'pdf', 'required' => 1 ),
	), array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'document' ) ) ), array( 'instruction_placement' => 'label', 'description' => 'Title example: M1640 – 1245 (code – lot). Visitors find it by searching the title or lot number on the Documents page.' ) );

	/* ---------- Testimonials ---------- */
	mm_group( 'mm_testimonial', 'Testimonial', array(
		array( 'quote', 'Quote', 'textarea', 'rows' => 4, 'required' => 1 ),
		array( 'role', 'Role and organisation', 'text', 'placeholder' => 'Head of Microbiology, multispecialty hospital, Gurugram' ),
	), array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'testimonial' ) ) ), array( 'description' => 'The title is the person\'s name.' ) );

	/* ---------- Page header band (all pages except Home) ---------- */
	mm_group( 'mm_page_hero', 'Page header', array(
		array( 'hero_sub', 'Subheading', 'text' ),
		array( 'hero_image', 'Header photo', 'image' ),
	), array(
		array(
			array( 'param' => 'post_type', 'operator' => '==', 'value' => 'page' ),
			array( 'param' => 'page_type', 'operator' => '!=', 'value' => 'front_page' ),
		),
	), array( 'menu_order' => 0, 'position' => 'acf_after_title' ) );

	/* ---------- SEO (pages, posts, products) ---------- */
	mm_group( 'mm_seo', 'Search engines', array(
		array( 'seo_title', 'Page title in Google', 'text', 'instructions' => 'Leave empty to use "<title> | Microbes Media".' ),
		array( 'seo_description', 'Description in Google', 'textarea', 'rows' => 2, 'maxlength' => 160 ),
		array( 'seo_noindex', 'Hide from search engines', 'true_false', 'ui' => 1 ),
	), array(
		array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'page' ) ),
		array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'post' ) ),
		array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'product' ) ),
	), array( 'menu_order' => 99 ) );

	/* ---------- Home ---------- */
	mm_group( 'mm_home', 'Home page', array_merge(
		array(
			array( 'tab_hero', 'Slider', 'tab' ),
			array( 'slides', 'Slides', 'repeater', 'min' => 1, 'max' => 6, 'button_label' => 'Add slide', 'instructions' => 'In button links, {phone} calls the first phone number and {brochure} opens the brochure PDF from Site Settings.', 'sub_fields' => array(
				array( 'image', 'Photo', 'image', 'wrapper' => array( 'width' => 30 ) ),
				array( 'eyebrow', 'Small label', 'text', 'wrapper' => array( 'width' => 70 ) ),
				array( 'heading', 'Heading', 'text' ),
				array( 'text', 'Text', 'textarea', 'rows' => 2, 'new_lines' => '' ),
				array( 'button_1', 'Button 1', 'link', 'wrapper' => array( 'width' => 50 ) ),
				array( 'button_2', 'Button 2', 'link', 'wrapper' => array( 'width' => 50 ) ),
			) ),
			array( 'tab_about', 'About', 'tab' ),
		),
		mm_heading_fields( 'about' ),
		array(
			array( 'about_lead', 'Intro (larger text)', 'textarea', 'rows' => 3, 'new_lines' => '' ),
			array( 'about_text', 'Text', 'wysiwyg' ),
			array( 'about_button', 'Button', 'link', 'wrapper' => array( 'width' => 50 ) ),
			array( 'about_image', 'Photo', 'image', 'wrapper' => array( 'width' => 50 ) ),
			array( 'tab_products', 'Product cards', 'tab' ),
			array( 'products_heading', 'Heading', 'text', 'wrapper' => array( 'width' => 50 ) ),
			array( 'products_link', 'Link next to the heading', 'link', 'wrapper' => array( 'width' => 50 ) ),
			array( 'categories', 'Cards', 'repeater', 'button_label' => 'Add card', 'sub_fields' => array(
				array( 'image', 'Photo', 'image', 'wrapper' => array( 'width' => 30 ) ),
				array( 'title', 'Title', 'text', 'wrapper' => array( 'width' => 40 ) ),
				array( 'link', 'Links to', 'link', 'wrapper' => array( 'width' => 30 ) ),
				array( 'text', 'Text (optional)', 'textarea', 'rows' => 2, 'new_lines' => '' ),
			) ),
			array( 'tab_enquiry', 'Enquiry', 'tab' ),
		),
		mm_heading_fields( 'enquiry' ),
		array(
			array( 'enquiry_text', 'Text', 'textarea', 'rows' => 2, 'new_lines' => '' ),
			array( 'enquiry_form_title', 'Form title', 'text', 'instructions' => 'Phone, email, address and hours come from Site Settings.' ),
			array( 'tab_why', 'Why People Trust Us', 'tab' ),
		),
		mm_heading_fields( 'why' ),
		array(
			array( 'why_lead', 'Text', 'textarea', 'rows' => 2, 'new_lines' => '' ),
			array( 'why_button', 'Button', 'link' ),
			mm_cards_field( 'why_cards', 'Cards', 4 ),
			array( 'tab_more', 'Testimonials and blog', 'tab' ),
		),
		mm_heading_fields( 'testimonials' ),
		mm_heading_fields( 'blog' ),
		array( array( 'blog_count', 'Number of latest posts shown', 'number', 'default_value' => 3, 'min' => 0, 'max' => 9 ) )
	), array( array( array( 'param' => 'page_type', 'operator' => '==', 'value' => 'front_page' ) ) ), array( 'hide_on_screen' => array( 'the_content' ) ) );

	/* ---------- About ---------- */
	mm_group( 'mm_about', 'About page', array_merge(
		array( array( 'tab_intro', 'Who we are', 'tab' ) ),
		mm_heading_fields( 'intro' ),
		array(
			array( 'intro_lead', 'Intro (larger text)', 'textarea', 'rows' => 3, 'new_lines' => '' ),
			array( 'intro_text', 'Text', 'wysiwyg' ),
			array( 'intro_gallery', 'Photos (3)', 'gallery', 'return_format' => 'id', 'max' => 3, 'preview_size' => 'thumbnail' ),
			array( 'tab_mv', 'Mission and vision', 'tab' ),
			mm_cards_field( 'mv', 'Blocks', 2 ),
			array( 'tab_values', 'Core values', 'tab' ),
		),
		mm_heading_fields( 'values' ),
		array(
			mm_cards_field( 'values', 'Values' ),
			array( 'tab_media', 'Culture media', 'tab' ),
		),
		mm_heading_fields( 'media' ),
		array(
			array( 'media_image', 'Photo', 'image', 'wrapper' => array( 'width' => 50 ) ),
			array( 'media_button', 'Button', 'link', 'wrapper' => array( 'width' => 50 ) ),
			mm_cards_field( 'media_items', 'Checklist items', 0, false ),
			array( 'tab_support', 'Support services', 'tab' ),
		),
		mm_heading_fields( 'support' ),
		array(
			array( 'support_link', 'Link next to the heading', 'link' ),
			mm_cards_field( 'support_cards', 'Cards' ),
			array( 'tab_future', 'Future directions', 'tab' ),
		),
		mm_heading_fields( 'future' ),
		array(
			array( 'future_image', 'Photo', 'image' ),
			mm_cards_field( 'future_items', 'Items' ),
		)
	), mm_is_template( 'page-templates/about.php' ), array( 'hide_on_screen' => array( 'the_content' ) ) );

	/* ---------- Products page (also used by /productcat/...) ---------- */
	mm_group( 'mm_products_page', 'Products page', array_merge(
		mm_heading_fields( 'intro' ),
		array(
			array( 'intro_text', 'Text', 'wysiwyg' ),
			array( 'intro_image', 'Photo', 'image' ),
			mm_cards_field( 'highlights', 'Highlight cards', 3, false ),
			array( 'list_heading', 'Product table heading', 'text', 'instructions' => 'Products are listed automatically, in the order set under Products.' ),
		)
	), mm_is_template( 'page-templates/products.php' ), array( 'hide_on_screen' => array( 'the_content' ) ) );

	/* ---------- Documents page ---------- */
	mm_group( 'mm_documents_page', 'Documents page', array(
		array( 'coa_heading', 'Certificates heading', 'text', 'wrapper' => array( 'width' => 50 ) ),
		array( 'coa_text', 'Certificates hint', 'text', 'wrapper' => array( 'width' => 50 ), 'instructions' => 'Certificates are added under Certificates.' ),
		array( 'brochure_title', 'Brochure card title', 'text' ),
		array( 'sheets_heading', 'Data sheets heading', 'text', 'instructions' => 'Data sheets are listed automatically from the products.' ),
	), mm_is_template( 'page-templates/documents.php' ), array( 'hide_on_screen' => array( 'the_content' ) ) );

	/* ---------- Contact page ---------- */
	mm_group( 'mm_contact_page', 'Contact page', array(
		array( 'heading', 'Heading', 'text', 'wrapper' => array( 'width' => 50 ) ),
		array( 'form_title', 'Form title', 'text', 'wrapper' => array( 'width' => 50 ) ),
		array( 'support_title', 'Support card title', 'text' ),
		array( 'support_text', 'Support card text', 'textarea', 'rows' => 2, 'new_lines' => '', 'instructions' => 'Email, phone and address come from Site Settings.' ),
	), mm_is_template( 'page-templates/contact.php' ), array( 'hide_on_screen' => array( 'the_content' ) ) );

	/* ---------- Support services page ---------- */
	mm_group( 'mm_support_page', 'Support services page', array(
		mm_cards_field( 'cards', 'Service cards' ),
		array( 'button_1', 'Button 1', 'link', 'wrapper' => array( 'width' => 50 ) ),
		array( 'button_2', 'Button 2', 'link', 'wrapper' => array( 'width' => 50 ) ),
		array( 'image', 'Photo', 'image' ),
	), mm_is_template( 'page-templates/support.php' ), array( 'hide_on_screen' => array( 'the_content' ) ) );
} );
