<?php
/**
 * Site Settings screen: everything shared across pages (logo, contact details, footer, forms).
 */
defined( 'ABSPATH' ) || exit;

add_action( 'acf/init', function () {
	if ( ! function_exists( 'acf_add_options_page' ) ) {
		return;
	}
	acf_add_options_page( array(
		'page_title' => 'Site Settings',
		'menu_title' => 'Site Settings',
		'menu_slug'  => 'mm-settings',
		'capability' => 'edit_pages',
		'icon_url'   => 'dashicons-admin-generic',
		'position'   => 3,
		'redirect'   => false,
		'autoload'   => true,
		'update_button'   => 'Save settings',
		'updated_message' => 'Settings saved.',
	) );

	mm_group( 'mm_settings', 'Site Settings', array(
		array( 'tab_header', 'Header', 'tab' ),
		array( 'logo', 'Logo (header)', 'image', 'instructions' => 'Leave empty to use the logo that ships with the theme.', 'wrapper' => array( 'width' => 50 ) ),
		array( 'logo_white', 'Logo (footer, white)', 'image', 'wrapper' => array( 'width' => 50 ) ),
		array( 'brochure', 'Brochure (PDF)', 'file', 'return_format' => 'array', 'mime_types' => 'pdf', 'wrapper' => array( 'width' => 50 ) ),
		array( 'brochure_label', 'Brochure button label', 'text', 'default_value' => 'Download Brochure', 'wrapper' => array( 'width' => 50 ) ),

		array( 'tab_contact', 'Contact', 'tab' ),
		array( 'phones', 'Phone numbers', 'repeater', 'layout' => 'table', 'button_label' => 'Add phone number', 'sub_fields' => array(
			array( 'number', 'Number', 'text', 'placeholder' => '+91-7428385188' ),
		), 'instructions' => 'The first number is used on the "Make Appointment" buttons.' ),
		array( 'email', 'Email', 'email' ),
		array( 'address', 'Address (footer)', 'text', 'wrapper' => array( 'width' => 50 ) ),
		array( 'address_full', 'Address with PIN code (contact page, home)', 'text', 'wrapper' => array( 'width' => 50 ) ),
		array( 'hours', 'Opening hours', 'text' ),

		array( 'tab_footer', 'Footer', 'tab' ),
		array( 'footer_tagline', 'Footer text under the logo', 'textarea', 'rows' => 2, 'new_lines' => '' ),
		array( 'appt_heading', 'Appointment band heading', 'text', 'wrapper' => array( 'width' => 50 ) ),
		array( 'appt_button', 'Appointment band second button', 'link', 'wrapper' => array( 'width' => 50 ) ),
		array( 'appt_text', 'Appointment band text', 'textarea', 'rows' => 2, 'new_lines' => '' ),
		array( 'copyright', 'Copyright line', 'text', 'instructions' => '{year} is replaced with the current year.' ),

		array( 'tab_forms', 'Forms', 'tab' ),
		array( 'form_to', 'Send enquiries to', 'email', 'instructions' => 'Every enquiry is also saved under Enquiries.', 'wrapper' => array( 'width' => 50 ) ),
		array( 'form_cc', 'Copy to (optional)', 'email', 'wrapper' => array( 'width' => 50 ) ),
		array( 'form_success', 'Thank-you message', 'text' ),
		array( 'turnstile_site', 'Cloudflare Turnstile site key (optional)', 'text', 'instructions' => 'Fill both keys to add the free Turnstile check against spam bots.', 'wrapper' => array( 'width' => 50 ) ),
		array( 'turnstile_secret', 'Cloudflare Turnstile secret key', 'password', 'wrapper' => array( 'width' => 50 ) ),

		array( 'tab_extras', 'Home extras and products', 'tab' ),
		array( 'show_testimonials', 'Show testimonials on the home page', 'true_false', 'ui' => 1, 'default_value' => 1, 'wrapper' => array( 'width' => 50 ) ),
		array( 'show_partners', 'Show partner logos on the home page', 'true_false', 'ui' => 1, 'default_value' => 0, 'wrapper' => array( 'width' => 50 ) ),
		array( 'partners', 'Partner logos', 'gallery', 'return_format' => 'id', 'preview_size' => 'thumbnail' ),
		array( 'product_hero_image', 'Header photo on product pages', 'image' ),
	), array( array( array( 'param' => 'options_page', 'operator' => '==', 'value' => 'mm-settings' ) ) ) );
} );
