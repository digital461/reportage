<?php
/**
 * Monte Napoleone Landing — theme bootstrap.
 *
 * @package monte-napoleone
 */

defined( 'ABSPATH' ) || exit;

define( 'MN_VERSION', '1.3.0' );

require_once get_template_directory() . '/inc/defaults.php';
require_once get_template_directory() . '/inc/helpers.php';
require_once get_template_directory() . '/inc/customizer.php';
require_once get_template_directory() . '/inc/forms.php';
require_once get_template_directory() . '/inc/leads.php';
require_once get_template_directory() . '/inc/thank-you.php';
require_once get_template_directory() . '/inc/crm.php';
if ( is_admin() ) {
	require_once get_template_directory() . '/inc/admin-forms.php';
}

add_action(
	'after_setup_theme',
	function () {
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
		add_theme_support( 'responsive-embeds' );
		register_nav_menus( array( 'header' => 'Header menu' ) );
	}
);

add_action(
	'wp_enqueue_scripts',
	function () {
		$uri = get_template_directory_uri();
		wp_enqueue_style( 'mn-fonts', $uri . '/assets/css/fonts.css', array(), MN_VERSION );
		wp_enqueue_style( 'mn-theme', $uri . '/assets/css/theme.css', array( 'mn-fonts' ), MN_VERSION );

		$accent = sanitize_hex_color( mn_mod( 'accent_color' ) );
		$hover  = sanitize_hex_color( mn_mod( 'accent_hover' ) );
		$dark   = sanitize_hex_color( mn_mod( 'accent_dark' ) );
		$css    = ':root{';
		if ( $accent ) {
			list( $r, $g, $b ) = sscanf( $accent, '#%02x%02x%02x' );
			$css .= '--mn-accent:' . $accent . ';--mn-accent-soft:rgba(' . (int) $r . ',' . (int) $g . ',' . (int) $b . ',.12);';
		}
		if ( $hover ) {
			$css .= '--mn-accent-hover:' . $hover . ';';
		}
		if ( $dark ) {
			$css .= '--mn-accent-dark:' . $dark . ';';
		}
		wp_add_inline_style( 'mn-theme', $css . '}' );

		wp_enqueue_script( 'mn-landing', $uri . '/assets/js/landing.js', array(), MN_VERSION, true );
		$m = mn_mail_settings();
		wp_localize_script(
			'mn-landing',
			'MN_CFG',
			array(
				'ajax' => admin_url( 'admin-ajax.php' ),
				'msg'  => array(
					'required' => $m['msg_required'],
					'phone'    => $m['msg_phone'],
					'email'    => $m['msg_email'],
					'failed'   => $m['msg_failed'],
				),
			)
		);
	}
);

/* Preload the hero image for faster first paint on the landing page. */
add_action(
	'wp_head',
	function () {
		if ( is_front_page() && mn_mod( 'hero_bg' ) ) {
			echo '<link rel="preload" as="image" href="' . esc_url( mn_mod( 'hero_bg' ) ) . '">' . "\n";
		}
	},
	1
);

/* Quick link from the admin bar to the landing customizer. */
add_action(
	'admin_bar_menu',
	function ( $bar ) {
		if ( current_user_can( 'customize' ) ) {
			$bar->add_node(
				array(
					'id'    => 'mn-customize',
					'title' => 'Edit landing page',
					'href'  => admin_url( 'customize.php?autofocus[panel]=mn_landing' ),
				)
			);
		}
	},
	80
);

/*
 * Customizer settings are stored per theme folder. When this theme is
 * activated for the first time, copy the settings from the earlier
 * "monte-napoleone" theme so your texts, images and colors carry over.
 */
add_action(
	'after_switch_theme',
	function () {
		$mine = (array) get_option( 'theme_mods_' . get_stylesheet(), array() );
		if ( isset( $mine['mn_imported'] ) ) {
			return;
		}
		$old = get_option( 'theme_mods_monte-napoleone' );
		if ( is_array( $old ) && 'monte-napoleone' !== get_stylesheet() ) {
			unset( $old['nav_menu_locations'], $old['custom_css_post_id'] );
			$mine = array_merge( $old, $mine );
		}
		$mine['mn_imported'] = 1;
		update_option( 'theme_mods_' . get_stylesheet(), $mine );
	}
);

/* After activation, point the admin to the two places where things are edited. */
add_action(
	'after_switch_theme',
	function () {
		set_transient( 'mn_welcome', 1, HOUR_IN_SECONDS );
	}
);
add_action(
	'admin_notices',
	function () {
		if ( ! get_transient( 'mn_welcome' ) || ! current_user_can( 'manage_options' ) ) {
			return;
		}
		delete_transient( 'mn_welcome' );
		printf(
			'<div class="notice notice-info is-dismissible"><p><strong>Monte Napoleone + Thank You Page is active.</strong> Edit texts, images and colors in <a href="%1$s">Appearance → Customize → Landing Page</a>. Set form fields and the emails that receive submissions in <a href="%2$s">Landing Forms</a>.</p></div>',
			esc_url( admin_url( 'customize.php?autofocus[panel]=mn_landing' ) ),
			esc_url( admin_url( 'admin.php?page=mn-forms' ) )
		);
	}
);
