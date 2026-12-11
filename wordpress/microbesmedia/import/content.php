<?php
/**
 * Content for the one-time import: Site Settings, pages and menus, with the exact wording of the
 * approved static site. Products, posts and testimonials come from the JSON files next to this one.
 *
 * Images are file names in import/images/. Link URLs may use {brochure} (brochure PDF) and
 * {phone} (first phone number); paths starting with / are relative to the site address.
 */
defined( 'ABSPATH' ) || exit;

$link = fn( $title, $url, $target = '' ) => array( 'title' => $title, 'url' => $url, 'target' => $target );
$card = fn( $icon, $title, $text ) => array( 'icon' => $icon, 'title' => $title, 'text' => $text );

return array(
	'brochure' => 'https://microbesmedia.com/wp-content/uploads/2026/04/MICROBES-MEDIA-BROCHURE_2026-final.pdf',

	'image_alts' => array(
		'about-1.jpg'          => 'Laboratory technician at work',
		'about-2.jpg'          => 'Young scientists working in a laboratory',
		'about-3.jpg'          => 'Scientist examining samples under a microscope',
		'lab-closeup.jpg'      => 'Microbiologist working with culture plates in a laboratory',
		'lab-goggles.jpg'      => 'Microbiologist wearing safety goggles in the lab',
		'cards/clinical.jpg'   => 'Clinical microbiology laboratory',
		'cards/pharma.jpg'     => 'Pharmaceutical laboratory',
		'cards/food.jpg'       => 'Food and beverage testing',
		'cards/environment.jpg' => 'Scientist at work in a laboratory',
		'cards/academic.jpg'   => 'Academic research laboratory',
	),

	'settings' => array(
		'brochure_label'   => 'Download Brochure',
		'phones'           => array( array( 'number' => '+91-7428385188' ), array( 'number' => '+91-7428385189' ) ),
		'email'            => 'info@microbesmedia.com',
		'address'          => '202/93, Sector-11, Gurugram, Haryana',
		'address_full'     => '202/93, Sector-11, Gurugram, Haryana-122001',
		'hours'            => 'Mon - Sat : 9:30AM to 7:00PM',
		'footer_tagline'   => "At Microbes Media, we are passionate about our role in improving the quality of people's lives.",
		'appt_heading'     => 'Make an Appointment',
		'appt_text'        => 'Getting an accurate diagnosis can be one of the most impactful experiences that you can have.',
		'appt_button'      => $link( 'Send an enquiry', '/contact-us/' ),
		'copyright'        => 'Copyright © {year} Microbes Media',
		'form_to'          => 'info@microbesmedia.com',
		'form_success'     => 'Thank you. Your message has been sent. Our team will be in touch soon.',
		'show_testimonials' => 1,
		'show_partners'    => 0,
		'product_hero_image' => 'about-3.jpg',
	),

	'pages' => array(
		array(
			'slug' => 'home', 'title' => 'Home', 'front' => true,
			'seo'  => array( 'Microbes Media – Microbes Media', 'Microbes Media is a rapidly growing microbiology solutions provider dedicated to improving patient access to quality healthcare by making it more affordable, transparent, and trustworthy.' ),
			'fields' => array(
				'slides' => array(
					array( 'image' => 'about-3.jpg', 'eyebrow' => 'Led by passionate experts', 'heading' => 'We Employ Latest Research Technology & Company', 'text' => 'We Follow High Quality Standard In Our Lab And Using Best In Class Tools And Machine For Develop Our Final Product For Clinical Microbiology, Pharmaceutical And Food Industries.', 'button_1' => $link( 'Make Appointment', '{phone}' ), 'button_2' => $link( 'Products', '/products/' ) ),
					array( 'image' => 'lab-closeup.jpg', 'eyebrow' => 'Microbes Media', 'heading' => 'Fueling precision in microbial diagnostics', 'text' => "At Microbes Media, we are passionate about our role in improving the quality of people's lives.", 'button_1' => $link( 'About us', '/about-us/' ), 'button_2' => $link( 'Download Brochure', '{brochure}', '_blank' ) ),
					array( 'image' => 'about-2.jpg', 'eyebrow' => 'Ready-to-Use Culture Media', 'heading' => 'Ready to simplify your lab operations?', 'text' => 'Partner with us for reliable, compliant, and customized Ready-to-Use Culture Media', 'button_1' => $link( 'Send an enquiry', '#enquiry' ), 'button_2' => $link( 'Products', '/products/' ) ),
				),
				'about_eyebrow' => 'About us',
				'about_heading' => 'Fueling precision in microbial diagnostics',
				'about_lead'    => 'Microbes Media is a rapidly growing microbiology solutions provider dedicated to improving patient access to quality healthcare by making it more affordable, transparent, and trustworthy.',
				'about_text'    => '<p>Our team of skilled and passionate professionals is committed to delivering reliable diagnostic tools for hospitals, laboratories, and research institutions. By combining innovation with precision, we strive to provide best-in-class solutions that meet the evolving needs of modern healthcare.</p><p>At Microbes Media, we offer a comprehensive portfolio of microbiology products designed to deliver accurate, efficient, and cost-effective diagnostics. Our focus is on bridging healthcare gaps by supplying high-quality clinical diagnostic products that empower providers to achieve better patient outcomes.</p>',
				'about_button'  => $link( 'Read More', '/about-us/' ),
				'about_image'   => 'lab-closeup.jpg',
				'products_heading' => 'Products',
				'products_link' => $link( 'All products', '/products/' ),
				'categories'    => array(
					array( 'image' => 'cards/clinical.jpg', 'title' => 'Clinical Microbiology', 'link' => $link( 'Read More', '/products/' ), 'text' => '' ),
					array( 'image' => 'cards/pharma.jpg', 'title' => 'Pharmaceutical', 'link' => $link( 'Read More', '/products/' ), 'text' => '' ),
					array( 'image' => 'cards/food.jpg', 'title' => 'Food & Beverages', 'link' => $link( 'Read More', '/products/' ), 'text' => '' ),
					array( 'image' => 'cards/environment.jpg', 'title' => 'Environmental & Water Testing', 'link' => $link( 'Read More', '/products/' ), 'text' => '' ),
					array( 'image' => 'cards/academic.jpg', 'title' => 'Academic & Research Institutions', 'link' => $link( 'Read More', '/products/' ), 'text' => '' ),
					array( 'image' => 'lab-goggles.jpg', 'title' => 'Support Services', 'link' => $link( 'Read More', '/support-services/' ), 'text' => 'Assisting clients in selecting the right media and equipment, along with conducting training sessions for best practices in microbiology.' ),
				),
				'enquiry_eyebrow' => 'Contact Us',
				'enquiry_heading' => 'Ready to simplify your lab operations?',
				'enquiry_text'    => 'Partner with us for reliable, compliant, and customized Ready-to-Use Culture Media',
				'enquiry_form_title' => 'Send us a message',
				'why_eyebrow'  => 'Why Choose Us?',
				'why_heading'  => 'Why People Trust Us',
				'why_lead'     => 'We are there to support you with highly efficient, evidence-based and state-of-the-art diagnostic technology.',
				'why_button'   => $link( 'Send an enquiry', '#enquiry' ),
				'why_cards'    => array(
					$card( 'check-shield', 'Consistency You Can Trust', 'Every batch undergoes rigorous QC testing for sterility and performance.' ),
					$card( 'badge', 'Compliance Assured', 'Manufactured under ISO-certified, GMP-compliant facilities.' ),
					$card( 'sliders', 'Custom Solutions', 'Tailored formulations to meet your specific research and diagnostic needs.' ),
					$card( 'box', 'Convenience Delivered', 'Save time and resources with media that’s ready to use.' ),
				),
				'testimonials_eyebrow' => 'Testimonials',
				'testimonials_heading' => 'What our clients say',
				'blog_eyebrow' => 'Blogs',
				'blog_heading' => 'Explore the Future of Science',
				'blog_count'   => 3,
			),
		),
		array(
			'slug' => 'about-us', 'title' => 'About Us', 'template' => 'page-templates/about.php',
			'seo'  => array( 'About Us | Microbes Media', 'Microbes Media is a rapidly growing microbiology solutions provider dedicated to improving patient access to quality healthcare by making it more affordable, transparent, and trustworthy.' ),
			'fields' => array(
				'hero_sub' => 'Fueling precision in microbial diagnostics', 'hero_image' => 'about-2.jpg',
				'intro_eyebrow' => 'Who we are',
				'intro_heading' => 'Microbes Media',
				'intro_lead'    => 'Microbes Media is a rapidly growing microbiology solutions provider dedicated to improving patient access to quality healthcare by making it more affordable, transparent, and trustworthy.',
				'intro_text'    => '<p>Our team of skilled and passionate professionals is committed to delivering reliable diagnostic tools for hospitals, laboratories, and research institutions. By combining innovation with precision, we strive to provide best-in-class solutions that meet the evolving needs of modern healthcare.</p><p>At Microbes Media, we offer a comprehensive portfolio of microbiology products designed to deliver accurate, efficient, and cost-effective diagnostics. Our focus is on bridging healthcare gaps by supplying high-quality clinical diagnostic products that empower providers to achieve better patient outcomes.</p>',
				'intro_gallery' => array( 'about-1.jpg', 'about-2.jpg', 'about-3.jpg' ),
				'mv' => array(
					$card( 'target', 'Mission', 'To revolutionize diagnostics by providing innovative, reliable and accessible solutions that enhances public health.' ),
					$card( 'eye', 'Vision', 'To be the leading Indian diagnostics company recognized globally for excellence and innovation.' ),
				),
				'values_eyebrow' => 'What drives us',
				'values_heading' => 'Core Values',
				'values' => array(
					$card( 'spark', 'Innovation', 'Continuous development of cutting-edge technologies.' ),
					$card( 'check-shield', 'Integrity', 'Upholding the highest ethical standards.' ),
					$card( 'users', 'Customer Focus', 'Prioritizing client needs and satisfaction.' ),
				),
				'media_eyebrow' => 'Our products',
				'media_heading' => 'Microbial Culture Media',
				'media_image'   => 'lab-closeup.jpg',
				'media_button'  => $link( 'View Products', '/products/' ),
				'media_items'   => array(
					array( 'title' => 'Pre-formulated Media', 'text' => 'Ready-to-use solutions optimized for growth, isolation, and identification various micro organisms, ensuring reliable results for microbial studies.' ),
					array( 'title' => 'Custom Culture Media Solutions', 'text' => 'Tailored culture media formulations to meet industrial requirements, optimizing conditions for bacterial growth.' ),
					array( 'title' => 'Specialized Media', 'text' => 'Designed for specific applications such as selective isolation, differential growth, and biochemical testing of bacteria, including anaerobic and fastidious organisms.' ),
				),
				'support_eyebrow' => 'How we help',
				'support_heading' => 'Support Services',
				'support_link'    => $link( 'Read More', '/support-services/' ),
				'support_cards'   => array(
					$card( 'support', 'Consultation and Trainings', 'Assisting clients in selecting the right media and equipment, along with conducting training sessions for best practices in microbiology.' ),
					$card( 'wrench', 'Technical Support', 'A dedicated support team available for troubleshooting and queries related to our products.' ),
					$card( 'hospital', 'Microbiology Lab Setup Services', 'Comprehensive support in setting up microbiology laboratories, ensuring optimal configuration and functionality.' ),
				),
				'future_eyebrow' => 'Looking ahead',
				'future_heading' => 'Future Directions',
				'future_image'   => 'cards/environment.jpg',
				'future_items'   => array(
					$card( 'flask', 'Product Line Extension', 'Developing new media formulations, advanced equipment, and integrated solutions for microbiological applications.' ),
					$card( 'pin', 'Expansion Across India', 'Extending our reach through partnerships and distribution networks to make our products and services available nationwide.' ),
				),
			),
		),
		array(
			'slug' => 'products', 'title' => 'Products', 'template' => 'page-templates/products.php',
			'seo'  => array( 'Products | Ready-to-Use Culture Media | Microbes Media', 'Ready-to-use agar plates, bi-plates, slants, broths, tubed media and blood culture bottles from Microbes Media, made to ISO and sector-specific quality standards.' ),
			'fields' => array(
				'hero_sub' => 'Ready-to-Use Culture Media in 90 mm plates, slants, and liquid media in tubes', 'hero_image' => 'cards/clinical.jpg',
				'intro_eyebrow' => 'Our products',
				'intro_heading' => 'Ready-to-Use Culture Media',
				'intro_text'    => '<p>Culture media preparation requires skilled personnel, strict quality control, and significant time investment. Prepared culture media, ready for immediate use, provides professionals with enhanced safety, convenience, and efficiency, simplifying daily workflows and enabling them to focus on key, value-added activities.</p><p>At Microbes Media, we offer a comprehensive range of prepared culture media formulated in compliance with ISO regulations and sector-specific quality standards. Our products are available in multiple formats, including 90 mm plates, slants, and liquid media in tubes. In addition, we also provide customized culture media solutions tailored to meet the specific requirements of our customers.</p>',
				'intro_image'   => 'about-1.jpg',
				'highlights'    => array(
					array( 'title' => 'Agar Plates & Slants', 'text' => 'Wide range for microbiology, clinical, and research labs.' ),
					array( 'title' => 'Broths & Liquid Media', 'text' => 'Sterile, stable, and quality-assured for reproducible results.' ),
					array( 'title' => 'Customized Media', 'text' => 'Special formulations based on your requirements.' ),
				),
				'list_heading' => 'All products',
			),
		),
		array(
			'slug' => 'documents', 'title' => 'Documents', 'template' => 'page-templates/documents.php',
			'seo'  => array( 'Documents | Certificates of Analysis | Microbes Media', 'Search Microbes Media Certificates of Analysis and download product documents.' ),
			'fields' => array(
				'hero_sub' => 'Certificates of Analysis and product data sheets', 'hero_image' => 'cards/pharma.jpg',
				'coa_heading'    => 'Certificates of Analysis',
				'coa_text'       => 'Enter a document title above and click search.',
				'brochure_title' => 'Product Brochure 2026',
				'sheets_heading' => 'Product Data Sheets',
			),
		),
		array(
			'slug' => 'contact-us', 'title' => 'Contact Us', 'template' => 'page-templates/contact.php',
			'seo'  => array( 'Contact Us | Microbes Media', 'Contact Microbes Media in Gurugram for culture media orders, quotes, technical support and microbiology lab setup.' ),
			'fields' => array(
				'hero_sub' => 'Each and every one of our customers receives personalised assistance from our dedicated support team.', 'hero_image' => 'lab-closeup.jpg',
				'heading'       => 'Get In Touch',
				'form_title'    => 'Send us a message',
				'support_title' => '24/7 Dedicated Support',
				'support_text'  => 'Each and every one of our customers receives personalised assistance from our dedicated support team.',
			),
		),
		array(
			'slug' => 'support-services', 'title' => 'Support Services', 'template' => 'page-templates/support.php',
			'seo'  => array( 'Support Services | Microbes Media', 'Consultation and training, technical support and end-to-end microbiology lab setup services from Microbes Media.' ),
			'fields' => array(
				'hero_sub' => 'Consultation, technical support and microbiology lab setup', 'hero_image' => 'cards/academic.jpg',
				'cards' => array(
					$card( 'support', 'Consultation and Trainings', 'Assisting clients in selecting the right media and equipment, along with conducting training sessions for best practices in microbiology.' ),
					$card( 'wrench', 'Technical Support', 'A dedicated support team available for troubleshooting and queries related to our products.' ),
					$card( 'hospital', 'Microbiology Lab Setup Services', 'Comprehensive support in setting up microbiology laboratories, ensuring optimal configuration and functionality.' ),
				),
				'button_1' => $link( 'Contact Us', '/contact-us/' ),
				'button_2' => $link( 'Download Brochure', '{brochure}', '_blank' ),
				'image'    => 'lab-goggles.jpg',
			),
		),
		array(
			'slug' => 'privacy-policy', 'title' => 'Privacy Policy',
			'seo'  => array( 'Privacy Policy | Microbes Media', 'Privacy Policy for the Microbes Media website.', true ),
			'content' => '<p>This page is being updated. For any questions, please email <a href="mailto:info@microbesmedia.com">info@microbesmedia.com</a>.</p>',
			'fields' => array( 'hero_sub' => 'Microbes Media', 'hero_image' => 'about-1.jpg' ),
		),
		array(
			'slug' => 'terms', 'title' => 'Terms',
			'seo'  => array( 'Terms | Microbes Media', 'Terms for the Microbes Media website.', true ),
			'content' => '<p>This page is being updated. For any questions, please email <a href="mailto:info@microbesmedia.com">info@microbesmedia.com</a>.</p>',
			'fields' => array( 'hero_sub' => 'Microbes Media', 'hero_image' => 'about-1.jpg' ),
		),
	),

	// Menu name => location and items (page slugs; 'home' is the front page).
	'menus' => array(
		'Main menu'   => array( 'primary', array( 'home' => 'Home', 'about-us' => 'About us', 'products' => 'Products', 'documents' => 'Documents', 'contact-us' => 'Contact Us' ) ),
		'Quick Links' => array( 'footer_quick', array( 'home' => 'Home', 'about-us' => 'About', 'products' => 'Products', 'documents' => 'Documents', 'contact-us' => 'Contact Us' ) ),
		'Other Pages' => array( 'footer_other', array( 'support-services' => 'Support Services', 'privacy-policy' => 'Privacy Policy', 'terms' => 'Terms' ) ),
	),

	// Product formats: JSON group name => label, slug, drawing, order.
	'groups' => array(
		'Agar plates'           => array( 'Agar plates & slants', 'agar-plates', 'plate', 1 ),
		'Bi-plates'             => array( 'Bi-plates', 'bi-plates', 'split', 2 ),
		'Broths & liquid media' => array( 'Broths & liquid media', 'broths-liquid-media', 'tube', 3 ),
		'Tubed media'           => array( 'Tubed media', 'tubed-media', 'tube', 4 ),
	),
);
