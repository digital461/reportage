<?php
/**
 * CRM integration: sends every successful form submission to the CRM's
 * lead-intake endpoint (POST /api/public/leads/intake).
 *
 * Settings live in Appearance → Customize → Landing page → 12. CRM integration:
 *   - CRM URL     (domain or full intake URL)
 *   - Source ID   → sent as header  x-lead-source
 *   - Secret key  → sent as header  x-lead-token
 *
 * The request is made server-side only; the secret key never reaches the browser.
 * Each submission carries a unique external_event_id. If the CRM can't be reached
 * the same request (same external_event_id) is retried in the background.
 *
 * @package MonteNapoleone
 */

defined( 'ABSPATH' ) || exit;

const MN_CRM_PATH = '/api/public/leads/intake';

/** CRM settings from the Customizer. */
function mn_crm_settings() {
	return array(
		'url'    => mn_crm_endpoint( get_theme_mod( 'crm_url', '' ) ),
		'source' => trim( (string) get_theme_mod( 'crm_source_id', '' ) ),
		'token'  => trim( (string) get_theme_mod( 'crm_secret_key', '' ) ),
	);
}

/** True when URL, Source ID and Secret key are all filled in. */
function mn_crm_enabled() {
	$s = mn_crm_settings();
	return '' !== $s['url'] && '' !== $s['source'] && '' !== $s['token'];
}

/**
 * Accepts "crm.example.com", "https://crm.example.com" or the full intake URL
 * and returns the full intake URL (adds https:// and the intake path if missing).
 */
function mn_crm_endpoint( $url ) {
	$url = trim( (string) $url );
	if ( '' === $url ) {
		return '';
	}
	if ( ! preg_match( '#^https?://#i', $url ) ) {
		$url = 'https://' . $url;
	}
	$path = (string) wp_parse_url( $url, PHP_URL_PATH );
	if ( '' === trim( $path, '/' ) ) {
		$url = rtrim( $url, '/' ) . MN_CRM_PATH;
	}
	return esc_url_raw( $url );
}

/**
 * Build the JSON payload for one submission.
 *
 * @param string $form_id  Form key (register / popup …).
 * @param array  $form     Form config.
 * @param array  $values   Validated field rows (name, label, type, value).
 * @param array  $meta     page_url, ip, date, utm_*, gclid, fbclid.
 * @param array  $vars     name, first_name …
 */
function mn_crm_payload( $form_id, $form, $values, $meta, $vars ) {
	$fields = array();
	$phone  = '';
	$email  = '';
	foreach ( $values as $r ) {
		$fields[ $r['name'] ] = $r['value'];
		if ( '' === $phone && 'tel' === $r['type'] && '' !== $r['value'] ) {
			$phone = $r['value'];
		}
		if ( '' === $email && 'email' === $r['type'] && '' !== $r['value'] ) {
			$email = $r['value'];
		}
	}

	$full  = isset( $vars['name'] ) ? (string) $vars['name'] : '';
	$parts = preg_split( '/\s+/u', trim( $full ), 2 );
	$intl  = '' !== $phone ? mn_wa_number( $phone ) : '';

	$payload = array(
		'external_event_id' => wp_generate_uuid4(),
		'name'              => $full,
		'first_name'        => isset( $parts[0] ) ? $parts[0] : '',
		'last_name'         => isset( $parts[1] ) ? $parts[1] : '',
		'phone'             => $phone,
		'phone_international' => '' !== $intl ? '+' . $intl : '',
		'email'             => $email,
		'unit_type'         => isset( $fields['unit_type'] ) ? $fields['unit_type'] : '',
		'form_id'           => $form_id,
		'form_name'         => isset( $form['label'] ) ? $form['label'] : $form_id,
		'project'           => get_bloginfo( 'name' ),
		'page_url'          => isset( $meta['page_url'] ) ? $meta['page_url'] : '',
		'website'           => home_url( '/' ),
		'ip'                => isset( $meta['ip'] ) ? $meta['ip'] : '',
		'user_agent'        => isset( $_SERVER['HTTP_USER_AGENT'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_USER_AGENT'] ) ) : '',
		'submitted_at'      => gmdate( 'c' ),
		'fields'            => (object) $fields,
	);
	foreach ( array( 'utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content', 'gclid', 'fbclid' ) as $k ) {
		$payload[ $k ] = isset( $meta[ $k ] ) ? $meta[ $k ] : '';
	}

	/** Filter to rename / add fields if the CRM expects a different shape. */
	return apply_filters( 'mn_crm_payload', $payload, $form_id, $values, $meta );
}

/**
 * POST the payload. Returns array( ok, code, message, retry ).
 */
function mn_crm_post( $payload ) {
	$s = mn_crm_settings();
	if ( '' === $s['url'] || '' === $s['source'] || '' === $s['token'] ) {
		return array( 'ok' => false, 'code' => 0, 'message' => 'CRM not configured', 'retry' => false );
	}

	$res = wp_remote_post(
		$s['url'],
		array(
			'timeout'     => (int) apply_filters( 'mn_crm_timeout', 8 ),
			'redirection' => 0,
			'headers'     => array(
				'Content-Type'  => 'application/json; charset=utf-8',
				'Accept'        => 'application/json',
				'x-lead-source' => $s['source'],
				'x-lead-token'  => $s['token'],
			),
			'body'        => wp_json_encode( $payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ),
		)
	);

	if ( is_wp_error( $res ) ) {
		return array( 'ok' => false, 'code' => 0, 'message' => $res->get_error_message(), 'retry' => true );
	}
	$code = (int) wp_remote_retrieve_response_code( $res );
	$body = trim( wp_strip_all_tags( (string) wp_remote_retrieve_body( $res ) ) );
	$ok   = $code >= 200 && $code < 300;
	return array(
		'ok'      => $ok,
		'code'    => $code,
		'message' => $ok ? 'sent' : mb_substr( $body, 0, 300 ),
		// Retry only temporary problems (timeouts, rate limits, server errors).
		'retry'   => ! $ok && ( 408 === $code || 429 === $code || $code >= 500 ),
	);
}

/**
 * Send a submission to the CRM and record the result.
 * Never blocks or breaks the visitor's submission: errors are only logged.
 *
 * @param int $lead_id Saved lead post ID (0 if leads aren't saved).
 */
function mn_crm_send( $form_id, $form, $values, $meta, $vars, $lead_id = 0 ) {
	if ( ! mn_crm_enabled() ) {
		return;
	}
	$payload = mn_crm_payload( $form_id, $form, $values, $meta, $vars );
	if ( $lead_id ) {
		update_post_meta( $lead_id, '_mn_crm_event_id', $payload['external_event_id'] );
	}
	mn_crm_attempt( $payload, $lead_id, 1 );
}

/** One delivery attempt (also used by the background retry). */
function mn_crm_attempt( $payload, $lead_id, $attempt ) {
	$r      = mn_crm_post( $payload );
	$status = $r['ok']
		? sprintf( 'sent (HTTP %d)', $r['code'] )
		: sprintf( 'failed%s: %s', $r['code'] ? ' (HTTP ' . $r['code'] . ')' : '', $r['message'] );

	$max = (int) apply_filters( 'mn_crm_max_attempts', 4 );
	if ( ! $r['ok'] && $r['retry'] && $attempt < $max ) {
		// 2 min, 10 min, 30 min …
		$delays = array( 1 => 120, 2 => 600, 3 => 1800 );
		$delay  = isset( $delays[ $attempt ] ) ? $delays[ $attempt ] : 3600;
		wp_schedule_single_event( time() + $delay, 'mn_crm_retry', array( $payload, (int) $lead_id, $attempt + 1 ) );
		$status .= sprintf( ' — retry %d/%d scheduled', $attempt + 1, $max );
	}

	if ( $lead_id ) {
		update_post_meta( $lead_id, '_mn_crm', $status );
	}
	update_option(
		'mn_crm_last',
		array(
			'time'   => current_time( 'mysql' ),
			'status' => $status,
			'ok'     => $r['ok'],
		),
		false
	);
	return $r;
}
add_action( 'mn_crm_retry', 'mn_crm_attempt', 10, 3 );

/* Customizer section. */
add_action(
	'customize_register',
	function ( $wp ) {
		$last = get_option( 'mn_crm_last' );
		$desc = 'Every successful form submission is also sent to your CRM (' . MN_CRM_PATH . ') with the headers <code>x-lead-source</code> and <code>x-lead-token</code>. Leave any field empty to switch the CRM connection off. Emails and saved leads keep working either way.';
		if ( is_array( $last ) && ! empty( $last['time'] ) ) {
			$desc .= '<br><br><strong>Last CRM delivery:</strong> ' . esc_html( $last['time'] ) . ' — <span style="color:' . ( $last['ok'] ? '#1a7f37' : '#b32d2e' ) . '">' . esc_html( $last['status'] ) . '</span>';
		}

		$wp->add_section(
			'mn_crm',
			array(
				'title'       => '12. CRM integration',
				'panel'       => 'mn_landing',
				'priority'    => 120,
				'description' => $desc,
			)
		);

		$fields = array(
			'crm_url'        => array( 'CRM URL', 'Your CRM domain, e.g. crm.example.com (the intake path is added automatically), or the full intake URL.', 'url' ),
			'crm_source_id'  => array( 'Source ID (x-lead-source)', 'Copy “Source ID” from the CRM → Website & landing pages.', 'text' ),
			'crm_secret_key' => array( 'Secret key (x-lead-token)', 'Copy “Secret key” from the same CRM screen. Kept on the server only.', 'password' ),
		);
		foreach ( $fields as $key => $f ) {
			$wp->add_setting(
				$key,
				array(
					'default'           => '',
					'sanitize_callback' => 'crm_url' === $key ? 'mn_sanitize_crm_url' : 'mn_sanitize_crm_text',
					'transport'         => 'postMessage', // Nothing visible changes on the page.
				)
			);
			$wp->add_control(
				$key,
				array(
					'label'       => $f[0],
					'description' => $f[1],
					'section'     => 'mn_crm',
					'type'        => 'url' === $f[2] ? 'text' : $f[2],
					'input_attrs' => array(
						'dir'          => 'ltr',
						'autocomplete' => 'off',
						'spellcheck'   => 'false',
					),
				)
			);
		}
	},
	20
);

function mn_sanitize_crm_text( $v ) {
	return preg_replace( '/\s+/', '', sanitize_text_field( (string) $v ) );
}

function mn_sanitize_crm_url( $v ) {
	$v = trim( sanitize_text_field( (string) $v ) );
	if ( '' === $v ) {
		return '';
	}
	return preg_match( '#^https?://#i', $v ) ? esc_url_raw( $v ) : preg_replace( '/\s+/', '', $v );
}
