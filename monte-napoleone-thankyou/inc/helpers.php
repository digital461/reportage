<?php
/**
 * Template helpers: option getters and inline SVG icons.
 *
 * @package monte-napoleone
 */

defined( 'ABSPATH' ) || exit;

/**
 * Get a theme_mod with the theme default as fallback.
 */
function mn_mod( $key ) {
	$d = mn_defaults();
	$default = isset( $d[ $key ] ) ? $d[ $key ] : '';
	if ( is_array( $default ) ) {
		return mn_list( $key );
	}
	return get_theme_mod( $key, $default );
}

/**
 * Get a list (repeater) setting as an array of rows.
 */
function mn_list( $key ) {
	$d     = mn_defaults();
	$value = get_theme_mod( $key, null );
	if ( null === $value || '' === $value ) {
		return isset( $d[ $key ] ) ? $d[ $key ] : array();
	}
	if ( is_string( $value ) ) {
		$value = json_decode( $value, true );
	}
	return is_array( $value ) ? $value : array();
}

/** Echo an escaped text theme_mod. */
function mn_e( $key ) {
	echo esc_html( mn_mod( $key ) );
}

/** Is a section enabled? */
function mn_show( $section ) {
	return (bool) mn_mod( $section . '_show' );
}

/** WhatsApp link. */
function mn_wa_href() {
	$num = preg_replace( '/\D/', '', (string) mn_mod( 'whatsapp_number' ) );
	$msg = (string) mn_mod( 'whatsapp_message' );
	$url = 'https://wa.me/' . $num;
	if ( '' !== $msg ) {
		$url .= '?text=' . rawurlencode( $msg );
	}
	return $url;
}

/** Section eyebrow ("01 — label"). */
function mn_eyebrow( $section ) {
	$num   = mn_mod( $section . '_num' );
	$label = mn_mod( $section . '_eyebrow' );
	if ( '' === $num && '' === $label ) {
		return;
	}
	echo '<p class="mn-eyebrow">';
	if ( '' !== $num ) {
		echo '<span>' . esc_html( $num ) . '</span> — ';
	}
	echo esc_html( $label ) . '</p>';
}

/** Section H2 with bold + light parts. */
function mn_title( $section, $tag = 'h2', $class = 'mn-h2' ) {
	$bold  = mn_mod( $section . '_title_bold' );
	$light = mn_mod( $section . '_title_light' );
	printf(
		'<%1$s class="%2$s">%3$s %4$s</%1$s>',
		tag_escape( $tag ),
		esc_attr( $class ),
		esc_html( $bold ),
		'' !== $light ? '<span>' . esc_html( $light ) . '</span>' : ''
	);
}

/**
 * Classes added to every WhatsApp link, for click tracking (e.g. GTM
 * {{Click Classes}} contains "mn-wa-btn"). $loc tells where the button is.
 */
function mn_wa_classes( $class, $loc ) {
	return trim( $class . ' mn-wa-btn' . ( $loc ? ' mn-wa--' . sanitize_html_class( $loc ) : '' ) );
}

/** WhatsApp button. */
function mn_wa_button( $class = 'btn btn-o btn-md', $icon_size = 20, $label = null, $loc = '' ) {
	if ( null === $label ) {
		$label = mn_mod( 'whatsapp_btn_text' );
	}
	$class = mn_wa_classes( $class, $loc );
	printf(
		'<a class="%1$s" href="%2$s" target="_blank" rel="noopener">%3$s%4$s</a>',
		esc_attr( $class ),
		esc_url( mn_wa_href() ),
		mn_icon( 'whatsapp', $icon_size ), // phpcs:ignore WordPress.Security.EscapeOutput
		esc_html( $label )
	);
}

/** "Register now" button which opens the popup form. */
function mn_reg_button( $class = 'btn btn-y btn-md', $with_arrow = false ) {
	printf(
		'<a class="%1$s" href="#register" data-mn-modal>%2$s%3$s</a>',
		esc_attr( $class ),
		esc_html( mn_mod( 'register_btn_text' ) ),
		$with_arrow ? mn_icon( 'arrow', 18 ) : '' // phpcs:ignore WordPress.Security.EscapeOutput
	);
}

/** Choices for feature icons (used by the Customizer). */
function mn_icon_choices() {
	return array(
		'finish'    => 'Finishing / paint roller',
		'keys'      => 'Keys / delivery',
		'percent'   => 'Percent / discount',
		'kids'      => 'Kids',
		'community' => 'Community / people',
		'swim'      => 'Swimming pool',
		'gym'       => 'Gym',
		'wifi'      => 'Wi-Fi / internet',
		'parking'   => 'Parking (P)',
		'car'       => 'Car',
		'clubhouse' => 'Clubhouse / home',
		'mall'      => 'Mall / shopping bag',
		'shield'    => 'Security shield',
		'gate'      => 'Lock / gate',
		'fire'      => 'Fire',
		'calendar'  => 'Calendar',
		'tree'      => 'Tree / green',
		'star'      => 'Star',
	);
}

/**
 * Inline SVG icon markup (static, safe strings).
 */
function mn_icon( $name, $size = 24 ) {
	$s = (int) $size;
	if ( 'whatsapp' === $name ) {
		return '<svg width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="#25D366" aria-hidden="true"><path d="M17.47 14.38c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.16-.17.2-.35.22-.64.08-.3-.15-1.26-.47-2.39-1.48-.88-.79-1.48-1.76-1.65-2.06-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.03-.52-.07-.15-.67-1.61-.92-2.21-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48s1.07 2.88 1.21 3.07c.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.69.63.71.23 1.36.2 1.87.12.57-.09 1.76-.72 2.01-1.41.25-.7.25-1.29.17-1.41-.07-.13-.27-.2-.57-.35M12.05 21.78h-.01a9.87 9.87 0 0 1-5.03-1.38l-.36-.21-3.74.98 1-3.65-.24-.37a9.86 9.86 0 0 1-1.51-5.26c0-5.45 4.44-9.88 9.89-9.88 2.64 0 5.12 1.03 6.99 2.9a9.83 9.83 0 0 1 2.89 6.99c0 5.45-4.44 9.88-9.88 9.88m8.41-18.3A11.82 11.82 0 0 0 12.05 0C5.5 0 .16 5.34.16 11.89c0 2.1.55 4.14 1.59 5.95L.06 24l6.3-1.65a11.88 11.88 0 0 0 5.68 1.45h.01c6.55 0 11.89-5.34 11.89-11.89a11.82 11.82 0 0 0-3.48-8.41Z"/></svg>';
	}

	$paths = array(
		'arrow'     => '<path d="M19 12H5M11 6l-6 6 6 6"/>',
		'chev-r'    => '<path d="M9 18l6-6-6-6"/>',
		'chev-l'    => '<path d="M15 18l-6-6 6-6"/>',
		'close'     => '<path d="M6 6l12 12M18 6L6 18"/>',
		'check'     => '<path d="M5 12.5l4.5 4.5L19 7.5"/>',
		'calendar'  => '<rect x="3" y="5" width="18" height="15" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/>',
		'finish'    => '<rect x="3" y="3" width="15" height="6" rx="1.5"/><path d="M18 6h2a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1h-8v3"/><rect x="10" y="14" width="4" height="7" rx="1"/>',
		'keys'      => '<circle cx="8" cy="15" r="4"/><path d="M10.8 12.2L20 3M17 6l2 2M15 8l2 2"/>',
		'percent'   => '<path d="M19 5L5 19"/><circle cx="7" cy="7" r="2.5"/><circle cx="17" cy="17" r="2.5"/>',
		'kids'      => '<circle cx="12" cy="8" r="5"/><path d="M12 13v3M10.5 16h3l-1.5 2v3"/><path d="M10 7.5h.01M14 7.5h.01M10.5 10c.8.6 2.2.6 3 0"/>',
		'community' => '<circle cx="9" cy="8" r="3"/><path d="M3 20c0-3.3 2.7-6 6-6s6 2.7 6 6"/><circle cx="17" cy="9" r="2.5"/><path d="M16 14.2c2.9.4 5 2.8 5 5.8"/>',
		'swim'      => '<path d="M2 16c1.7 0 1.7-1.5 3.3-1.5S7 16 8.7 16s1.6-1.5 3.3-1.5 1.7 1.5 3.3 1.5 1.7-1.5 3.4-1.5S20.3 16 22 16"/><path d="M2 20c1.7 0 1.7-1.5 3.3-1.5S7 20 8.7 20s1.6-1.5 3.3-1.5 1.7 1.5 3.3 1.5 1.7-1.5 3.4-1.5S20.3 20 22 20"/><path d="M8 12V5a2 2 0 0 1 4 0M16 12V5a2 2 0 0 0-4 0M8 8h8"/>',
		'gym'       => '<path d="M6.5 6.5v11M17.5 6.5v11M6.5 12h11"/><path d="M3.5 9v6M20.5 9v6"/>',
		'wifi'      => '<path d="M2 8.5a15 15 0 0 1 20 0M5 12a10.5 10.5 0 0 1 14 0M8.5 15.5a5.5 5.5 0 0 1 7 0"/><circle cx="12" cy="19" r="1"/>',
		'parking'   => '<rect x="4" y="3" width="16" height="18" rx="2"/><path d="M10 17V7h3a3 3 0 0 1 0 6h-3"/>',
		'car'       => '<path d="M3 17v-4l2-5h14l2 5v4z"/><path d="M3 13h18"/><circle cx="7.5" cy="17" r="1.8"/><circle cx="16.5" cy="17" r="1.8"/>',
		'clubhouse' => '<path d="M3 21h18M5 21V10l7-5 7 5v11"/><path d="M10 21v-5h4v5"/>',
		'mall'      => '<path d="M5 8h14l-1 13H6z"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/>',
		'shield'    => '<path d="M12 3l8 3v6c0 4.5-3.4 8.3-8 9-4.6-.7-8-4.5-8-9V6z"/><path d="M9 12l2 2 4-4"/>',
		'gate'      => '<rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/><circle cx="12" cy="16" r="1.3"/>',
		'fire'      => '<path d="M12 3c1 3.5 5 5.5 5 10a5 5 0 0 1-10 0c0-2.5 1.5-4 2.5-5 .3 1.5 1 2.5 2 3 .5-2.5 0-5.5.5-8z"/>',
		'tree'      => '<path d="M12 22v-6"/><path d="M12 2l6 8h-3l4 6H5l4-6H6z"/>',
		'star'      => '<path d="M12 3l2.7 5.6 6.1.9-4.4 4.3 1 6.1L12 17l-5.4 2.9 1-6.1-4.4-4.3 6.1-.9z"/>',
	);
	if ( ! isset( $paths[ $name ] ) ) {
		$name = 'star';
	}
	$sw = in_array( $name, array( 'arrow', 'chev-r', 'chev-l', 'close' ), true ) ? '2' : ( 'check' === $name ? '2.4' : '1.7' );
	return '<svg width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="' . $sw . '" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $paths[ $name ] . '</svg>';
}
