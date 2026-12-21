<?php
/**
 * ACF Pro field groups, registered in code so they ship with the theme.
 *
 * Keys come from names: field_{group}_{parent}_{name}, e.g. field_blbb_page_sections and
 * field_blbb_opt_phone. inc/seed.php relies on this.
 */

defined( 'ABSPATH' ) || exit;

function blbb_f( $type, $name, $label, $extra = array() ) {
	return array_merge( array( 'type' => $type, 'name' => $name, 'label' => $label ), $extra );
}

function blbb_f_image( $name, $label, $extra = array() ) {
	return blbb_f( 'image', $name, $label, array_merge( array( 'return_format' => 'id', 'preview_size' => 'medium' ), $extra ) );
}

function blbb_f_link( $name = 'button', $label = 'Button', $extra = array() ) {
	return blbb_f( 'link', $name, $label, array_merge( array( 'return_format' => 'array' ), $extra ) );
}

function blbb_f_select( $name, $label, $choices, $default, $extra = array() ) {
	return blbb_f( 'select', $name, $label, array_merge( array( 'choices' => $choices, 'default_value' => $default, 'ui' => 0 ), $extra ) );
}

function blbb_f_heading( $name = 'heading', $label = 'Heading' ) {
	return blbb_f( 'textarea', $name, $label, array( 'rows' => 2, 'new_lines' => '', 'instructions' => 'Press Enter for a line break.' ) );
}

function blbb_f_text( $name = 'text', $label = 'Text', $rows = 3 ) {
	return blbb_f( 'textarea', $name, $label, array( 'rows' => $rows, 'new_lines' => '' ) );
}

function blbb_f_editor( $name = 'text', $label = 'Text' ) {
	return blbb_f( 'wysiwyg', $name, $label, array( 'tabs' => 'all', 'toolbar' => 'basic', 'media_upload' => 0 ) );
}

function blbb_f_anchor() {
	return blbb_f( 'text', 'anchor', 'Anchor', array( 'instructions' => 'Optional id for links like /about/#team (letters, numbers and dashes).', 'wrapper' => array( 'width' => 30 ) ) );
}

function blbb_f_source() {
	return blbb_f_select( 'source', 'Articles from', array( 'blbb' => 'BLBB News', 'charitable' => 'BLBB Charitable' ), 'blbb', array( 'wrapper' => array( 'width' => 30 ) ) );
}

/** Adds keys to fields, sub fields and layouts from their names. */
function blbb_acf_keyify( array $fields, $prefix ) {
	foreach ( $fields as $i => $field ) {
		$fields[ $i ]['key'] = 'field_' . $prefix . '_' . $field['name'];
		if ( ! empty( $field['sub_fields'] ) ) {
			$fields[ $i ]['sub_fields'] = blbb_acf_keyify( $field['sub_fields'], $prefix . '_' . $field['name'] );
		}
		if ( ! empty( $field['layouts'] ) ) {
			$layouts = array();
			foreach ( $field['layouts'] as $name => $layout ) {
				$key                  = 'layout_' . $prefix . '_' . $field['name'] . '_' . $name;
				$layout['key']        = $key;
				$layout['name']       = $name;
				$layout['display']    = isset( $layout['display'] ) ? $layout['display'] : 'block';
				$layout['sub_fields'] = blbb_acf_keyify( isset( $layout['sub_fields'] ) ? $layout['sub_fields'] : array(), $prefix . '_' . $field['name'] . '_' . $name );
				$layouts[ $key ]      = $layout;
			}
			$fields[ $i ]['layouts'] = $layouts;
		}
	}
	return $fields;
}

function blbb_add_group( $key, $title, $fields, $location, $extra = array() ) {
	acf_add_local_field_group( array_merge( array(
		'key'      => 'group_' . $key,
		'title'    => $title,
		'fields'   => blbb_acf_keyify( $fields, $key ),
		'location' => $location,
		'style'    => 'default',
		'position' => 'normal',
	), $extra ) );
}

/** The section layouts. The seed uses these names. */
function blbb_section_layouts() {
	return array(
		'hero' => array(
			'label'      => 'Hero (photo slides)',
			'sub_fields' => array(
				blbb_f_select( 'size', 'Height', array( 'home' => 'Home (600px)', 'large' => 'Large (650px)', 'small' => 'Short (400px)' ), 'large', array( 'wrapper' => array( 'width' => 35 ) ) ),
				blbb_f_image( 'logo', 'Logo beside the heading', array( 'instructions' => 'Used on the BLBB Charitable pages.', 'wrapper' => array( 'width' => 35 ) ) ),
				blbb_f( 'true_false', 'autoplay', 'Rotate slides', array( 'ui' => 1, 'default_value' => 1, 'wrapper' => array( 'width' => 30 ) ) ),
				blbb_f( 'repeater', 'slides', 'Slides', array(
					'layout'       => 'block',
					'min'          => 1,
					'button_label' => 'Add Slide',
					'sub_fields'   => array(
						blbb_f_image( 'image', 'Photo', array( 'required' => 1, 'wrapper' => array( 'width' => 30 ) ) ),
						blbb_f( 'text', 'eyebrow', 'Small label above heading', array( 'wrapper' => array( 'width' => 70 ) ) ),
						blbb_f_heading(),
						blbb_f_text(),
						blbb_f_link(),
						blbb_f_text( 'quote', 'Blue box quote (bottom right)', 2 ),
					),
				) ),
			),
		),
		'featured_post' => array(
			'label'      => 'Hero: Featured Article',
			'sub_fields' => array(
				blbb_f( 'message', 'note', 'How it works', array( 'message' => 'Shows the newest article marked "Stick to the top of the blog", or else the newest article, over its featured image.' ) ),
				blbb_f_source(),
				blbb_f( 'text', 'eyebrow', 'Small label above heading', array( 'default_value' => 'BLBB News', 'wrapper' => array( 'width' => 70 ) ) ),
			),
		),
		'split_image' => array(
			'label'      => 'Photo + Text',
			'sub_fields' => array(
				blbb_f_image( 'image', 'Photo', array( 'wrapper' => array( 'width' => 35 ) ) ),
				blbb_f_image( 'inner_image', 'Small image over the photo', array( 'wrapper' => array( 'width' => 35 ) ) ),
				blbb_f_select( 'image_side', 'Photo side', array( 'left' => 'Left', 'right' => 'Right' ), 'left', array( 'wrapper' => array( 'width' => 30 ) ) ),
				blbb_f_heading(),
				blbb_f_text( 'text', 'Text', 4 ),
				blbb_f_link(),
			),
		),
		'photo_band' => array(
			'label'      => 'Photo Band (heading + text over a photo)',
			'sub_fields' => array(
				blbb_f_anchor(),
				blbb_f_image( 'image', 'Background photo', array( 'wrapper' => array( 'width' => 35 ) ) ),
				blbb_f_select( 'layout', 'Layout', array( 'split' => 'Heading left, text right', 'left' => 'Heading and text on the left' ), 'split', array( 'wrapper' => array( 'width' => 35 ) ) ),
				blbb_f_heading(),
				blbb_f_editor(),
				blbb_f( 'repeater', 'buttons', 'Buttons', array(
					'layout'       => 'table',
					'button_label' => 'Add Button',
					'sub_fields'   => array( blbb_f_link( 'link', 'Link' ) ),
				) ),
			),
		),
		'testimonials' => array(
			'label'      => 'Testimonials',
			'sub_fields' => array(
				blbb_f( 'text', 'eyebrow', 'Small label', array( 'wrapper' => array( 'width' => 60 ) ) ),
				blbb_f_image( 'image', 'Photo on the right', array( 'wrapper' => array( 'width' => 40 ) ) ),
				blbb_f( 'repeater', 'quotes', 'Quotes', array(
					'layout'       => 'block',
					'button_label' => 'Add Quote',
					'sub_fields'   => array(
						blbb_f_text( 'quote', 'Quote', 3 ),
						blbb_f( 'text', 'name', 'Name and detail' ),
					),
				) ),
			),
		),
		'schedule' => array(
			'label'      => 'Call to Action Band (blue)',
			'display'    => 'row',
			'sub_fields' => array(
				blbb_f( 'text', 'heading', 'Heading', array( 'default_value' => 'Schedule a Meeting' ) ),
				blbb_f_text( 'text', 'Text', 2 ),
				blbb_f_link(),
			),
		),
		'charitable_stories' => array(
			'label'      => 'Latest BLBB Charitable Articles',
			'display'    => 'row',
			'sub_fields' => array(
				blbb_f( 'text', 'heading', 'Heading', array( 'default_value' => 'Read the Latest from BLBB Charitable' ) ),
				blbb_f( 'number', 'count', 'Articles', array( 'default_value' => 4, 'min' => 2, 'max' => 8 ) ),
				blbb_f_link(),
			),
		),
		'intro_media' => array(
			'label'      => 'Intro (photo + heading)',
			'sub_fields' => array(
				blbb_f_image( 'image', 'Photo', array( 'wrapper' => array( 'width' => 35 ) ) ),
				blbb_f_heading(),
				blbb_f_text(),
				blbb_f_link(),
			),
		),
		'intro_text' => array(
			'label'      => 'Centered Heading + Text',
			'sub_fields' => array(
				blbb_f_anchor(),
				blbb_f_heading(),
				blbb_f_text(),
			),
		),
		'tab_panels' => array(
			'label'      => 'Tabbed Panels (list on the left)',
			'sub_fields' => array(
				blbb_f_anchor(),
				blbb_f_heading( 'heading', 'Heading (optional)' ),
				blbb_f_text( 'text', 'Intro (optional)' ),
				blbb_f( 'repeater', 'tabs', 'Tabs', array(
					'layout'       => 'block',
					'button_label' => 'Add Tab',
					'collapsed'    => 'field_blbb_page_sections_tab_panels_tabs_label',
					'sub_fields'   => array(
						blbb_f( 'text', 'label', 'Tab label' ),
						blbb_f( 'repeater', 'columns', 'Columns', array(
							'layout'       => 'block',
							'max'          => 3,
							'button_label' => 'Add Column',
							'instructions' => 'One to three columns side by side.',
							'sub_fields'   => array( blbb_f( 'wysiwyg', 'content', 'Content', array( 'tabs' => 'all', 'toolbar' => 'full', 'media_upload' => 1 ) ) ),
						) ),
					),
				) ),
			),
		),
		'process_cards' => array(
			'label'      => 'Numbered Steps (blue)',
			'sub_fields' => array(
				blbb_f_heading(),
				blbb_f_text(),
				blbb_f( 'repeater', 'cards', 'Steps', array(
					'layout'       => 'table',
					'button_label' => 'Add Step',
					'sub_fields'   => array( blbb_f( 'text', 'title', 'Title' ), blbb_f_text( 'text', 'Text', 2 ) ),
				) ),
			),
		),
		'service_cards' => array(
			'label'      => 'Service Cards',
			'sub_fields' => array(
				blbb_f( 'repeater', 'cards', 'Cards', array(
					'layout'       => 'block',
					'button_label' => 'Add Card',
					'sub_fields'   => array( blbb_f( 'text', 'heading', 'Heading' ), blbb_f_text( 'text', 'Text', 2 ), blbb_f_link() ),
				) ),
			),
		),
		'team' => array(
			'label'      => 'Team (tabs of team groups)',
			'sub_fields' => array(
				blbb_f( 'message', 'note', 'How it works', array( 'message' => 'People come from Team in the admin menu. Each tab shows one Team Group, in each person\'s Order, then by name.' ) ),
				blbb_f_anchor(),
				blbb_f_select( 'columns', 'Photos per row (desktop)', array( '2' => '2', '4' => '4' ), '2', array( 'wrapper' => array( 'width' => 30 ) ) ),
				blbb_f_heading(),
				blbb_f_text(),
				blbb_f( 'repeater', 'tabs', 'Tabs', array(
					'layout'       => 'table',
					'button_label' => 'Add Tab',
					'sub_fields'   => array(
						blbb_f( 'text', 'label', 'Tab label' ),
						blbb_f( 'taxonomy', 'group', 'Team group', array( 'taxonomy' => 'team_group', 'field_type' => 'select', 'return_format' => 'id', 'add_term' => 1, 'load_terms' => 0, 'save_terms' => 0 ) ),
						blbb_f( 'text', 'anchor', 'Link id', array( 'instructions' => 'e.g. team-advisors: /about/#team-advisors opens this tab.' ) ),
					),
				) ),
			),
		),
		'community' => array(
			'label'      => 'Text + Photo Carousel',
			'sub_fields' => array(
				blbb_f_anchor(),
				blbb_f_heading(),
				blbb_f_editor(),
				blbb_f_link(),
				blbb_f( 'gallery', 'photos', 'Photos', array( 'return_format' => 'id', 'preview_size' => 'medium', 'instructions' => 'Shown in this order. The strip on the right previews the next photo.' ) ),
			),
		),
		'history' => array(
			'label'      => 'Photo + Text Columns',
			'sub_fields' => array(
				blbb_f_image( 'image', 'Photo', array( 'wrapper' => array( 'width' => 35 ) ) ),
				blbb_f( 'text', 'heading', 'Heading', array( 'wrapper' => array( 'width' => 65 ) ) ),
				blbb_f_text( 'text', 'Text', 5 ),
				blbb_f_text( 'text_2', 'Second column (optional)', 5 ),
			),
		),
		'partners' => array(
			'label'      => 'Partner Logos (tabs)',
			'sub_fields' => array(
				blbb_f_heading(),
				blbb_f_text(),
				blbb_f( 'repeater', 'tabs', 'Tabs', array(
					'layout'       => 'block',
					'button_label' => 'Add Tab',
					'sub_fields'   => array(
						blbb_f( 'text', 'label', 'Tab label' ),
						blbb_f( 'gallery', 'logos', 'Logos', array( 'return_format' => 'id', 'preview_size' => 'thumbnail', 'instructions' => 'The image\'s Alt Text is used as the partner name.' ) ),
					),
				) ),
			),
		),
		'news_list' => array(
			'label'      => 'Article List (with category filter)',
			'sub_fields' => array(
				blbb_f( 'message', 'note', 'How it works', array( 'message' => 'Lists articles from Posts. The filter buttons are the categories that have articles (for BLBB Charitable, the sub-categories of Charitable).' ) ),
				blbb_f_source(),
				blbb_f( 'number', 'count', 'Articles', array( 'default_value' => 12, 'min' => 1, 'max' => 50, 'wrapper' => array( 'width' => 30 ) ) ),
				blbb_f( 'text', 'heading', 'Heading', array( 'default_value' => 'See What We’re Up To', 'wrapper' => array( 'width' => 40 ) ) ),
			),
		),
		'contact_form' => array(
			'label'      => 'Contact Form',
			'sub_fields' => array(
				blbb_f( 'message', 'note', 'How it works', array( 'message' => 'Messages are emailed to the address in Site Settings → Forms. The "How can we help?" choices are set there too.' ) ),
				blbb_f( 'text', 'eyebrow', 'Small label' ),
				blbb_f( 'text', 'heading', 'Heading' ),
				blbb_f_text( 'text', 'Intro' ),
			),
		),
		'location' => array(
			'label'      => 'Office Location',
			'sub_fields' => array(
				blbb_f( 'message', 'note', 'How it works', array( 'message' => 'Phone, email, address and hours come from Site Settings → Contact.' ) ),
				blbb_f_image( 'map_image', 'Map image', array( 'wrapper' => array( 'width' => 40 ) ) ),
				blbb_f( 'text', 'heading', 'Heading', array( 'default_value' => 'Visit Our Office', 'wrapper' => array( 'width' => 60 ) ) ),
			),
		),
		'portal' => array(
			'label'      => 'Client Portal',
			'sub_fields' => array(
				blbb_f( 'text', 'eyebrow', 'Small label', array( 'wrapper' => array( 'width' => 50 ) ) ),
				blbb_f( 'text', 'heading', 'Heading', array( 'wrapper' => array( 'width' => 50 ) ) ),
				blbb_f_text( 'text', 'Intro' ),
				blbb_f( 'repeater', 'apps', 'App buttons', array(
					'layout'       => 'table',
					'button_label' => 'Add App',
					'sub_fields'   => array(
						blbb_f_select( 'icon', 'Icon', array( 'apple' => 'Apple', 'android' => 'Android', 'none' => 'None' ), 'apple' ),
						blbb_f_link( 'link', 'Link' ),
					),
				) ),
				blbb_f( 'text', 'login_heading', 'Log-in box heading', array( 'default_value' => 'Client Portal Login', 'wrapper' => array( 'width' => 34 ) ) ),
				blbb_f( 'url', 'login_action', 'Portal log-in address', array( 'instructions' => 'Where the form sends the username and password (from the portal provider).', 'wrapper' => array( 'width' => 33 ) ) ),
				blbb_f( 'url', 'forgot_url', '"Forgot password?" link', array( 'wrapper' => array( 'width' => 33 ) ) ),
				blbb_f( 'text', 'custodians_heading', 'Custodians heading', array( 'default_value' => 'Custodian Portals' ) ),
				blbb_f_text( 'custodians_text', 'Custodians intro' ),
				blbb_f( 'repeater', 'custodians', 'Custodians', array(
					'layout'       => 'table',
					'button_label' => 'Add Custodian',
					'sub_fields'   => array( blbb_f( 'text', 'name', 'Name' ), blbb_f_text( 'text', 'Text', 2 ), blbb_f( 'url', 'url', 'Log-in address' ) ),
				) ),
			),
		),
	);
}

add_action( 'acf/init', function () {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	blbb_add_group( 'blbb_page', 'Page Sections', array(
		blbb_f( 'flexible_content', 'sections', 'Sections', array(
			'button_label' => 'Add Section',
			'layouts'      => blbb_section_layouts(),
		) ),
	), array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'page' ) ) ), array(
		'hide_on_screen' => array( 'the_content', 'excerpt', 'discussion', 'comments', 'featured_image' ),
		'menu_order'     => 0,
	) );

	blbb_add_group( 'blbb_seo', 'Search Engines', array(
		blbb_f_text( 'meta_description', 'Meta description', 2 ),
	), array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'page' ) ) ), array( 'position' => 'side', 'menu_order' => 10 ) );

	blbb_add_group( 'blbb_team', 'Team Member', array(
		blbb_f( 'text', 'job_title', 'Job title', array( 'instructions' => 'Shown under the name on the photo card.' ) ),
	), array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'team' ) ) ), array( 'position' => 'acf_after_title' ) );

	blbb_add_group( 'blbb_post', 'Article Details', array(
		blbb_f( 'text', 'author_line', 'Author line', array( 'instructions' => 'e.g. "Edward J. Barnes, Financial Advisor". Leave empty to hide the author block.' ) ),
		blbb_f_image( 'author_photo', 'Author photo' ),
		blbb_f( 'text', 'edition', 'Money Notes edition', array( 'instructions' => 'Only for Money Notes, e.g. "February 2024 Edition".' ) ),
	), array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'post' ) ) ), array( 'position' => 'side' ) );

	blbb_add_group( 'blbb_opt', 'Site Settings', array(
		blbb_f( 'tab', 'tab_contact', 'Contact' ),
		blbb_f_image( 'logo', 'Header logo', array( 'wrapper' => array( 'width' => 50 ) ) ),
		blbb_f_image( 'footer_logo', 'Footer logo', array( 'wrapper' => array( 'width' => 50 ) ) ),
		blbb_f( 'text', 'phone', 'Phone', array( 'wrapper' => array( 'width' => 50 ) ) ),
		blbb_f( 'email', 'email', 'Email', array( 'wrapper' => array( 'width' => 50 ) ) ),
		blbb_f_text( 'address', 'Address', 2 ),
		blbb_f( 'text', 'hours', 'Office hours' ),
		blbb_f( 'url', 'linkedin', 'LinkedIn page' ),
		blbb_f( 'tab', 'tab_forms', 'Forms' ),
		blbb_f( 'email', 'form_email', 'Send contact form messages to' ),
		blbb_f( 'textarea', 'subjects', '"How can we help?" choices', array( 'rows' => 7, 'new_lines' => '', 'instructions' => 'One per line as  key : Label. The key can be used in links, e.g. /contact/?subject=careers.' ) ),
		blbb_f( 'tab', 'tab_footer', 'Footer' ),
		blbb_f( 'text', 'copyright_name', 'Copyright name', array( 'default_value' => 'BLBB Advisors' ) ),
		blbb_f_text( 'disclosure', 'Disclosure text', 4 ),
	), array( array( array( 'param' => 'options_page', 'operator' => '==', 'value' => 'blbb-settings' ) ) ) );
} );
