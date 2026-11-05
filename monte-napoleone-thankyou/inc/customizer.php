<?php
/**
 * Customizer: every text, image, color and list on the landing page.
 *
 * Appearance → Customize → "Landing Page — …" panels.
 *
 * @package monte-napoleone
 */

defined( 'ABSPATH' ) || exit;

/**
 * Sanitize a repeater (JSON list) value against its field definitions.
 */
function mn_sanitize_repeater( $value, $fields ) {
	$rows = is_string( $value ) ? json_decode( $value, true ) : $value;
	if ( ! is_array( $rows ) ) {
		return '[]';
	}
	$clean = array();
	foreach ( $rows as $row ) {
		if ( ! is_array( $row ) ) {
			continue;
		}
		$out = array();
		foreach ( $fields as $key => $f ) {
			$v = isset( $row[ $key ] ) ? $row[ $key ] : '';
			switch ( $f['type'] ) {
				case 'checkbox':
					$out[ $key ] = ! empty( $v ) && 'false' !== $v;
					break;
				case 'image':
				case 'url':
					$out[ $key ] = esc_url_raw( (string) $v );
					break;
				case 'link':
					$out[ $key ] = mn_sanitize_link( $v );
					break;
				case 'textarea':
					$out[ $key ] = wp_kses_post( (string) $v );
					break;
				case 'select':
					$out[ $key ] = array_key_exists( (string) $v, $f['choices'] ) ? (string) $v : (string) key( $f['choices'] );
					break;
				default:
					$out[ $key ] = sanitize_text_field( (string) $v );
			}
		}
		$clean[] = $out;
	}
	return wp_json_encode( $clean, JSON_UNESCAPED_UNICODE );
}

/**
 * Sanitize a link that may be an anchor (#section) or a full URL.
 */
function mn_sanitize_link( $v ) {
	$v = trim( (string) $v );
	if ( '' === $v ) {
		return '';
	}
	if ( '#' === $v[0] ) {
		return '#' . sanitize_title( substr( $v, 1 ) );
	}
	return esc_url_raw( $v );
}

function mn_sanitize_checkbox( $v ) {
	return ! empty( $v );
}

/**
 * Repeater fields for each list setting.
 */
function mn_repeater_fields() {
	return array(
		'nav_items'      => array(
			'label' => array( 'type' => 'text', 'label' => 'Label' ),
			'url'   => array( 'type' => 'link', 'label' => 'Link (e.g. #features or https://…)' ),
		),
		'hero_facts'     => array(
			'label' => array( 'type' => 'text', 'label' => 'Label (small text)' ),
			'value' => array( 'type' => 'text', 'label' => 'Value (bold text)' ),
		),
		'overview_stats' => array(
			'num'   => array( 'type' => 'text', 'label' => 'Number (e.g. +60)' ),
			'label' => array( 'type' => 'text', 'label' => 'Label' ),
		),
		'features'       => array(
			'title'     => array( 'type' => 'text', 'label' => 'Title' ),
			'text'      => array( 'type' => 'text', 'label' => 'Description' ),
			'icon'      => array( 'type' => 'select', 'label' => 'Icon', 'choices' => mn_icon_choices() ),
			'image'     => array( 'type' => 'image', 'label' => 'Custom icon image (optional, replaces icon)' ),
			'highlight' => array( 'type' => 'checkbox', 'label' => 'Highlight card (accent background)' ),
		),
		'distances'      => array(
			'num'   => array( 'type' => 'text', 'label' => 'Number' ),
			'unit'  => array( 'type' => 'text', 'label' => 'Unit (e.g. دقائق)' ),
			'place' => array( 'type' => 'text', 'label' => 'Place' ),
		),
		'units'          => array(
			'type'  => array( 'type' => 'text', 'label' => 'Unit type' ),
			'price' => array( 'type' => 'text', 'label' => 'Starting price' ),
			'image' => array( 'type' => 'image', 'label' => 'Image' ),
		),
		'plans'          => array(
			'pre'   => array( 'type' => 'text', 'label' => 'Top text' ),
			'big'   => array( 'type' => 'text', 'label' => 'Big number' ),
			'label' => array( 'type' => 'text', 'label' => 'Bottom text' ),
		),
		'gallery'        => array(
			'caption' => array( 'type' => 'text', 'label' => 'Caption' ),
			'image'   => array( 'type' => 'image', 'label' => 'Image' ),
			'fit'     => array( 'type' => 'select', 'label' => 'Image fit', 'choices' => array( 'cover' => 'Cover (fill frame)', 'contain' => 'Contain (show whole image, e.g. master plan)' ) ),
		),
	);
}

add_action( 'customize_register', 'mn_customize_register' );
function mn_customize_register( WP_Customize_Manager $wp ) {

	require_once get_template_directory() . '/inc/class-mn-repeater-control.php';

	$d      = mn_defaults();
	$fields = mn_repeater_fields();

	$wp->add_panel(
		'mn_landing',
		array(
			'title'       => 'Landing Page (Monte Napoleone)',
			'description' => 'Edit every text, image and list of the landing page. Form fields and email recipients are under Dashboard → Landing Forms.',
			'priority'    => 20,
		)
	);

	/* Small helpers */
	$add = function ( $section, $key, $label, $type = 'text', $extra = array() ) use ( $wp, $d ) {
		$sanitize = 'sanitize_text_field';
		if ( 'textarea' === $type ) {
			$sanitize = 'wp_kses_post';
		} elseif ( 'checkbox' === $type ) {
			$sanitize = 'mn_sanitize_checkbox';
		} elseif ( 'image' === $type || 'url' === $type ) {
			$sanitize = 'esc_url_raw';
		} elseif ( 'color' === $type ) {
			$sanitize = 'sanitize_hex_color';
		} elseif ( 'number' === $type ) {
			$sanitize = 'absint';
		}
		$wp->add_setting(
			$key,
			array(
				'default'           => isset( $d[ $key ] ) ? $d[ $key ] : '',
				'sanitize_callback' => $sanitize,
				'transport'         => 'refresh',
			)
		);
		$args = array_merge(
			array(
				'label'   => $label,
				'section' => $section,
			),
			$extra
		);
		if ( 'image' === $type ) {
			$wp->add_control( new WP_Customize_Image_Control( $wp, $key, $args ) );
		} elseif ( 'color' === $type ) {
			$wp->add_control( new WP_Customize_Color_Control( $wp, $key, $args ) );
		} else {
			$args['type'] = $type;
			$wp->add_control( $key, $args );
		}
	};

	$rep = function ( $section, $key, $label, $description = '' ) use ( $wp, $d, $fields ) {
		$f = $fields[ $key ];
		$wp->add_setting(
			$key,
			array(
				'default'           => wp_json_encode( $d[ $key ], JSON_UNESCAPED_UNICODE ),
				'sanitize_callback' => function ( $v ) use ( $f ) {
					return mn_sanitize_repeater( $v, $f );
				},
				'transport'         => 'refresh',
			)
		);
		$wp->add_control(
			new MN_Repeater_Control(
				$wp,
				$key,
				array(
					'label'       => $label,
					'description' => $description,
					'section'     => $section,
					'fields'      => $f,
				)
			)
		);
	};

	$sec = function ( $id, $title, $prio, $desc = '' ) use ( $wp ) {
		$wp->add_section(
			$id,
			array(
				'title'       => $title,
				'panel'       => 'mn_landing',
				'priority'    => $prio,
				'description' => $desc,
			)
		);
	};

	$heading = function ( $s, $key, $num_label = 'Section number' ) use ( $add ) {
		$add( $s, $key . '_show', 'Show this section', 'checkbox' );
		$add( $s, $key . '_num', $num_label );
		$add( $s, $key . '_eyebrow', 'Small heading (eyebrow)' );
		if ( 'register' !== $key ) {
			$add( $s, $key . '_title_bold', 'Title — bold part' );
			$add( $s, $key . '_title_light', 'Title — light part' );
		}
	};

	/* 1. General */
	$sec( 'mn_general', '1. General, colors & WhatsApp', 10 );
	$add( 'mn_general', 'accent_color', 'Accent color (buttons, highlights)', 'color' );
	$add( 'mn_general', 'accent_hover', 'Accent hover color', 'color' );
	$add( 'mn_general', 'accent_dark', 'Accent text color on light backgrounds', 'color' );
	$add( 'mn_general', 'whatsapp_number', 'WhatsApp number (international, digits only, e.g. 2012…)' );
	$add( 'mn_general', 'whatsapp_message', 'WhatsApp pre-filled message', 'textarea' );
	$add( 'mn_general', 'whatsapp_btn_text', 'WhatsApp button text' );
	$add( 'mn_general', 'register_btn_text', '“Register” button text' );
	$add( 'mn_general', 'show_whatsapp_fab', 'Show floating WhatsApp button (desktop)', 'checkbox' );

	/* 2. Header */
	$sec( 'mn_header', '2. Header & menu', 20, 'If you assign a menu to the “Header menu” location (Appearance → Menus) it replaces the links below.' );
	$add( 'mn_header', 'header_logo', 'Header logo', 'image' );
	$rep( 'mn_header', 'nav_items', 'Menu links' );

	/* 3. Hero */
	$sec( 'mn_hero', '3. Hero (top banner)', 30 );
	$add( 'mn_hero', 'hero_bg', 'Background image', 'image' );
	$add( 'mn_hero', 'hero_logo', 'Project logo', 'image' );
	$add( 'mn_hero', 'hero_kicker', 'Small text above title' );
	$add( 'mn_hero', 'hero_title', 'Title' );
	$add( 'mn_hero', 'hero_subtitle', 'Subtitle' );
	$add( 'mn_hero', 'hero_text', 'Paragraph', 'textarea' );
	$rep( 'mn_hero', 'hero_facts', 'Facts bar (bottom of hero)' );

	/* 4. Overview */
	$sec( 'mn_overview', '4. About the project', 40 );
	$heading( 'mn_overview', 'overview' );
	$add( 'mn_overview', 'overview_text', 'Paragraph (you can use <strong>bold</strong>)', 'textarea' );
	$rep( 'mn_overview', 'overview_stats', 'Stats boxes' );
	$add( 'mn_overview', 'overview_img_main', 'Main image', 'image' );
	$add( 'mn_overview', 'overview_img_secondary', 'Secondary image (overlapping)', 'image' );

	/* 5. Features */
	$sec( 'mn_features', '5. Features / amenities', 50 );
	$heading( 'mn_features', 'features' );
	$rep( 'mn_features', 'features', 'Feature cards' );

	/* 6. Location */
	$sec( 'mn_location', '6. Location', 60 );
	$heading( 'mn_location', 'location' );
	$rep( 'mn_location', 'distances', 'Distance cards' );
	$add( 'mn_location', 'location_map', 'Map image', 'image' );
	$add( 'mn_location', 'location_map_alt', 'Map image description (alt text)' );
	$add( 'mn_location', 'location_map_link', 'Map link (optional, e.g. Google Maps URL)', 'url' );

	/* 7. Units */
	$sec( 'mn_units', '7. Units', 70 );
	$heading( 'mn_units', 'units' );
	$add( 'mn_units', 'units_price_label', 'Price label' );
	$add( 'mn_units', 'units_currency', 'Currency' );
	$rep( 'mn_units', 'units', 'Unit cards' );
	$add( 'mn_units', 'units_note', 'Note bar under the cards' );

	/* 8. Payment */
	$sec( 'mn_payment', '8. Payment plans', 80 );
	$heading( 'mn_payment', 'payment' );
	$rep( 'mn_payment', 'plans', 'Plan cards' );

	/* 9. Gallery */
	$sec( 'mn_gallery', '9. Gallery', 90 );
	$heading( 'mn_gallery', 'gallery' );
	$add( 'mn_gallery', 'gallery_autoplay', 'Autoplay every N seconds (0 = off)', 'number', array( 'input_attrs' => array( 'min' => 0, 'max' => 60 ) ) );
	$rep( 'mn_gallery', 'gallery', 'Slides' );

	/* 10. Register section */
	$sec(
		'mn_register',
		'10. Registration section',
		100,
		sprintf(
			'Form title, fields, button, messages and email recipients are managed in <a href="%s" target="_blank">Dashboard → Landing Forms</a>.',
			esc_url( admin_url( 'admin.php?page=mn-forms' ) )
		)
	);
	$heading( 'mn_register', 'register' );
	$add( 'mn_register', 'register_alt_text', 'Text before WhatsApp link' );

	/* 11. Footer */
	$sec( 'mn_footer', '11. Footer', 110 );
	$add( 'mn_footer', 'footer_logo', 'Footer logo', 'image' );
	$add( 'mn_footer', 'footer_tagline', 'Tagline' );
	$add( 'mn_footer', 'footer_copyright', 'Copyright text ({year} = current year)' );
}

/** Customizer control script. */
add_action( 'customize_controls_enqueue_scripts', function () {
	wp_enqueue_media();
	wp_enqueue_script( 'mn-customizer-repeater', get_template_directory_uri() . '/assets/js/customizer-repeater.js', array( 'jquery', 'customize-controls', 'jquery-ui-sortable' ), MN_VERSION, true );
	wp_enqueue_style( 'mn-customizer-repeater', get_template_directory_uri() . '/assets/css/admin.css', array(), MN_VERSION );
} );
