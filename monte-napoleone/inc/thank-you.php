<?php
/**
 * Thank You page at /thank-you.
 *
 * Served by a rewrite rule (no WordPress page needed, so there is never a
 * duplicate). Every successful registration form submission redirects here.
 *
 * @package monte-napoleone
 */

defined( 'ABSPATH' ) || exit;

define( 'MN_THANK_YOU_SLUG', 'thank-you' );

/** Public URL of the Thank You page on the current domain. */
function mn_thank_you_url() {
	if ( get_option( 'permalink_structure' ) ) {
		return home_url( user_trailingslashit( MN_THANK_YOU_SLUG ) );
	}
	// "Plain" permalinks: pretty URLs don't reach WordPress, use the query form.
	return add_query_arg( 'mn_thank_you', '1', home_url( '/' ) );
}

/** WhatsApp link used on the Thank You page (number from Customize → General). */
function mn_thank_you_wa_href() {
	$num = preg_replace( '/\D/', '', (string) mn_mod( 'whatsapp_number' ) );
	return 'https://wa.me/' . $num . '?text=' . rawurlencode( 'مرحبًا، سجلت اهتمامي بمشروع مونتي نابوليوني وأرغب في معرفة المزيد.' );
}

function mn_is_thank_you() {
	return (bool) get_query_var( 'mn_thank_you' );
}

add_action(
	'init',
	function () {
		add_rewrite_rule( '^' . MN_THANK_YOU_SLUG . '/?$', 'index.php?mn_thank_you=1', 'top' );

		// Make the rule live once after this theme version is installed/updated.
		if ( get_option( 'mn_rewrite_version' ) !== MN_VERSION ) {
			flush_rewrite_rules( false );
			update_option( 'mn_rewrite_version', MN_VERSION );
		}
	}
);

add_action(
	'after_switch_theme',
	function () {
		delete_option( 'mn_rewrite_version' );
	}
);

add_filter(
	'query_vars',
	function ( $vars ) {
		$vars[] = 'mn_thank_you';
		return $vars;
	}
);

add_filter(
	'template_include',
	function ( $template ) {
		if ( mn_is_thank_you() ) {
			status_header( 200 );
			$t = locate_template( 'thank-you.php' );
			return $t ? $t : $template;
		}
		return $template;
	},
	99
);

/* Standalone design: no site styles/scripts, and the design's own <title>. */
add_action(
	'wp',
	function () {
		if ( ! mn_is_thank_you() ) {
			return;
		}
		global $wp_query;
		$wp_query->is_404  = false;
		$wp_query->is_home = false; // Not the landing page (skips its hero preload).
		remove_action( 'wp_head', '_wp_render_title_tag', 1 );
		remove_action( 'wp_head', 'rel_canonical' );
		remove_action( 'wp_enqueue_scripts', 'wp_enqueue_global_styles' );
		remove_action( 'wp_footer', 'wp_enqueue_global_styles', 1 );
	}
);

add_action(
	'wp_enqueue_scripts',
	function () {
		if ( ! mn_is_thank_you() ) {
			return;
		}
		foreach ( array( 'mn-fonts', 'mn-theme', 'wp-block-library', 'wp-block-library-theme', 'classic-theme-styles', 'global-styles' ) as $h ) {
			wp_dequeue_style( $h );
		}
		wp_dequeue_script( 'mn-landing' );
	},
	100
);
