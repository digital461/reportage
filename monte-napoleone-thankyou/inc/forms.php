<?php
/**
 * Landing forms: data, front-end rendering, AJAX submission, validation,
 * email notification (+ optional auto-reply) and SMTP.
 *
 * @package monte-napoleone
 */

defined( 'ABSPATH' ) || exit;

/** Supported field types. */
function mn_field_types() {
	return array(
		'text'     => 'Text',
		'email'    => 'Email',
		'tel'      => 'Phone / mobile',
		'number'   => 'Number',
		'textarea' => 'Long text (textarea)',
		'select'   => 'Dropdown (select)',
		'radio'    => 'Radio buttons',
		'checkbox' => 'Checkboxes',
		'date'     => 'Date',
		'hidden'   => 'Hidden (value = placeholder)',
	);
}

/** Global mail / message settings with defaults. */
function mn_mail_settings() {
	$defaults = array(
		'from_name'    => get_bloginfo( 'name' ),
		'from_email'   => '',
		'save_leads'   => true,
		'country_code' => '20',
		'smtp_enabled' => false,
		'smtp_host'    => '',
		'smtp_port'    => 587,
		'smtp_secure'  => 'tls',
		'smtp_auth'    => true,
		'smtp_user'    => '',
		'smtp_pass'    => '',
		'msg_required' => 'من فضلك أكمل حقل «{label}».',
		'msg_phone'    => 'من فضلك أدخل رقم موبايل صحيح.',
		'msg_email'    => 'من فضلك أدخل بريدًا إلكترونيًا صحيحًا.',
		'msg_invalid'  => 'من فضلك تحقق من حقل «{label}».',
		'msg_failed'   => 'حدث خطأ أثناء الإرسال، حاول مرة أخرى أو تواصل معنا عبر واتساب.',
		'msg_spam'     => 'تم إرسال طلبات كثيرة، من فضلك حاول بعد قليل.',
	);
	$saved = get_option( 'mn_mail', array() );
	return wp_parse_args( is_array( $saved ) ? $saved : array(), $defaults );
}

/** All forms (saved values merged over defaults). */
function mn_get_forms() {
	$defaults = mn_default_forms();
	$saved    = get_option( 'mn_forms', array() );
	$forms    = array();
	foreach ( $defaults as $id => $def ) {
		$s = ( is_array( $saved ) && isset( $saved[ $id ] ) && is_array( $saved[ $id ] ) ) ? $saved[ $id ] : array();
		$f = wp_parse_args( $s, $def );
		if ( empty( $f['fields'] ) || ! is_array( $f['fields'] ) ) {
			$f['fields'] = $def['fields'];
		}
		$forms[ $id ] = $f;
	}
	return $forms;
}

function mn_get_form( $id ) {
	$forms = mn_get_forms();
	return isset( $forms[ $id ] ) ? $forms[ $id ] : null;
}

/** Field options (one per line) → array. */
function mn_field_options( $field ) {
	$lines = preg_split( '/\r\n|\r|\n/', (string) ( isset( $field['options'] ) ? $field['options'] : '' ) );
	return array_values( array_filter( array_map( 'trim', $lines ), 'strlen' ) );
}

/** Replace {placeholders} in a string. */
function mn_fill( $text, $vars ) {
	return preg_replace_callback(
		'/\{([a-z0-9_]+)\}/i',
		function ( $m ) use ( $vars ) {
			return isset( $vars[ $m[1] ] ) ? $vars[ $m[1] ] : '';
		},
		(string) $text
	);
}

/* -------------------------------------------------------------------------
 * Front-end rendering
 * ---------------------------------------------------------------------- */

/**
 * Render a form. $context: 'section' | 'modal' | 'shortcode'.
 */
function mn_render_form( $id, $context = 'section' ) {
	$form = mn_get_form( $id );
	if ( ! $form ) {
		return;
	}
	$uid = 'mn-' . $id . '-' . wp_rand( 100, 999 );
	?>
	<div class="mn-form-wrap" data-mn-form-wrap>
		<div data-mn-form-body>
			<?php if ( 'modal' === $context ) : ?>
				<div class="mn-modal__head">
					<h2 id="mn-modal-title"><?php echo esc_html( $form['title'] ); ?></h2>
					<?php if ( $form['intro'] ) : ?><p><?php echo esc_html( $form['intro'] ); ?></p><?php endif; ?>
				</div>
			<?php else : ?>
				<div class="reg__head">
					<?php if ( 'section' === $context ) { mn_eyebrow( 'register' ); } ?>
					<h2><?php echo esc_html( $form['title'] ); ?></h2>
					<?php if ( $form['intro'] ) : ?><p><?php echo esc_html( $form['intro'] ); ?></p><?php endif; ?>
				</div>
			<?php endif; ?>

			<form class="mn-form" data-mn-form novalidate>
				<input type="hidden" name="form_id" value="<?php echo esc_attr( $id ); ?>">
				<input type="hidden" name="mn_ts" value="">
				<input type="hidden" name="page_url" value="">
				<div class="mn-hp" aria-hidden="true"><label>Leave empty <input type="text" name="mn_hp" tabindex="-1" autocomplete="off"></label></div>
				<?php
				foreach ( $form['fields'] as $i => $f ) {
					mn_render_field( $f, $uid . '-' . $i );
				}
				?>
				<p class="mn-form__err" role="alert" data-mn-error></p>
				<button class="mn-form__submit btn-y btn" type="submit"><?php echo esc_html( $form['button'] ); ?></button>
				<?php if ( $form['consent'] ) : ?>
					<p class="mn-form__consent"><?php echo esc_html( $form['consent'] ); ?></p>
				<?php endif; ?>
			</form>

			<?php if ( 'section' === $context ) : ?>
				<div class="reg__alt">
					<span><?php mn_e( 'register_alt_text' ); ?></span>
					<?php mn_wa_button( '', 20 ); ?>
				</div>
			<?php endif; ?>
		</div>

		<div class="mn-success" data-mn-success hidden>
			<span class="mn-success__ic" aria-hidden="true"><?php echo mn_icon( 'check', 32 ); // phpcs:ignore ?></span>
			<h2 role="status" data-mn-success-title></h2>
			<p data-mn-success-text></p>
			<div class="mn-btns" style="justify-content:center">
				<?php mn_wa_button( 'btn btn-od btn-md', 20 ); ?>
				<?php if ( $form['again_text'] ) : ?>
					<button class="mn-link-btn" type="button" data-mn-<?php echo 'modal' === $context ? 'close' : 'again'; ?>><?php echo esc_html( $form['again_text'] ); ?></button>
				<?php endif; ?>
			</div>
		</div>
	</div>
	<?php
}

/** Render one field. */
function mn_render_field( $f, $dom_id ) {
	$type  = isset( $f['type'] ) ? $f['type'] : 'text';
	$name  = 'f[' . $f['name'] . ']';
	$req   = ! empty( $f['required'] );
	$ph    = isset( $f['placeholder'] ) ? $f['placeholder'] : '';
	$label = isset( $f['label'] ) ? $f['label'] : '';
	$half  = ( isset( $f['width'] ) && 'half' === $f['width'] ) ? ' mn-f--half' : '';

	if ( 'hidden' === $type ) {
		printf( '<input type="hidden" name="%s" value="%s">', esc_attr( $name ), esc_attr( $ph ) );
		return;
	}

	$label_html = esc_html( $label ) . ( $req ? '' : ' <span class="mn-f__opt">(اختياري)</span>' );
	$common     = sprintf(
		' class="field" id="%1$s" name="%2$s" data-label="%3$s" data-type="%4$s"%5$s',
		esc_attr( $dom_id ),
		esc_attr( $name ),
		esc_attr( $label ),
		esc_attr( $type ),
		$req ? ' required aria-required="true"' : ''
	);

	echo '<div class="mn-f' . esc_attr( $half ) . '">';

	if ( in_array( $type, array( 'radio', 'checkbox' ), true ) ) {
		$opts = mn_field_options( $f );
		echo '<span class="mn-f__label">' . $label_html . '</span>'; // phpcs:ignore
		echo '<div class="mn-choices" data-label="' . esc_attr( $label ) . '" data-type="' . esc_attr( $type ) . '"' . ( $req ? ' data-required="1"' : '' ) . '>';
		if ( empty( $opts ) && 'checkbox' === $type ) {
			$opts = array( 'نعم' );
		}
		foreach ( $opts as $j => $o ) {
			printf(
				'<label><input type="%1$s" name="%2$s" value="%3$s"> %4$s</label>',
				esc_attr( $type ),
				esc_attr( 'checkbox' === $type ? $name . '[]' : $name ),
				esc_attr( $o ),
				esc_html( $o )
			);
		}
		echo '</div></div>';
		return;
	}

	printf( '<label for="%s">%s</label>', esc_attr( $dom_id ), $label_html ); // phpcs:ignore

	switch ( $type ) {
		case 'textarea':
			printf( '<textarea%s placeholder="%s" rows="4"></textarea>', $common, esc_attr( $ph ) ); // phpcs:ignore
			break;
		case 'select':
			printf( '<select%s>', $common ); // phpcs:ignore
			printf( '<option value="">%s</option>', esc_html( $ph ? $ph : '—' ) );
			foreach ( mn_field_options( $f ) as $o ) {
				printf( '<option value="%1$s">%1$s</option>', esc_attr( $o ) );
			}
			echo '</select>';
			break;
		default:
			$extra = '';
			if ( 'tel' === $type ) {
				$extra = ' inputmode="tel" autocomplete="tel" dir="ltr"';
			} elseif ( 'email' === $type ) {
				$extra = ' autocomplete="email" dir="ltr"';
			} elseif ( 'name' === $f['name'] ) {
				$extra = ' autocomplete="name"';
			}
			printf( '<input type="%s"%s%s placeholder="%s">', esc_attr( $type ), $common, $extra, esc_attr( $ph ) ); // phpcs:ignore
	}
	echo '</div>';
}

/** Shortcode: [mn_form id="register"] */
add_shortcode(
	'mn_form',
	function ( $atts ) {
		$atts = shortcode_atts( array( 'id' => 'register' ), $atts );
		ob_start();
		echo '<div class="reg__box">';
		mn_render_form( sanitize_key( $atts['id'] ), 'shortcode' );
		echo '</div>';
		return ob_get_clean();
	}
);

/* -------------------------------------------------------------------------
 * Submission
 * ---------------------------------------------------------------------- */

add_action( 'wp_ajax_mn_submit_form', 'mn_handle_submit' );
add_action( 'wp_ajax_nopriv_mn_submit_form', 'mn_handle_submit' );

/**
 * Handle an AJAX form submission.
 *
 * No nonce on purpose: this is a public lead form and page caching would make
 * nonces expire and silently break submissions. Spam protection is a
 * honeypot, a minimum fill time and a per-IP rate limit.
 */
function mn_handle_submit() {
	// phpcs:disable WordPress.Security.NonceVerification.Missing
	$settings = mn_mail_settings();
	$form_id  = isset( $_POST['form_id'] ) ? sanitize_key( wp_unslash( $_POST['form_id'] ) ) : '';
	$form     = mn_get_form( $form_id );
	if ( ! $form ) {
		wp_send_json_error( array( 'message' => $settings['msg_failed'] ), 400 );
	}

	// Honeypot / timing trap: pretend success to bots.
	$hp = isset( $_POST['mn_hp'] ) ? trim( (string) wp_unslash( $_POST['mn_hp'] ) ) : '';
	$ts = isset( $_POST['mn_ts'] ) ? (float) $_POST['mn_ts'] : 0;
	if ( '' !== $hp || ( $ts > 0 && ( microtime( true ) * 1000 - $ts ) < 1200 ) ) {
		wp_send_json_success( array( 'title' => mn_fill( $form['success_title'], array() ), 'text' => $form['success_text'] ) );
	}

	// Rate limit: 8 submissions per 10 minutes per IP.
	$ip  = mn_client_ip();
	$key = 'mn_rl_' . md5( $ip );
	$cnt = (int) get_transient( $key );
	if ( $cnt >= (int) apply_filters( 'mn_rate_limit', 8 ) ) {
		wp_send_json_error( array( 'message' => $settings['msg_spam'] ), 429 );
	}

	$raw    = isset( $_POST['f'] ) && is_array( $_POST['f'] ) ? wp_unslash( $_POST['f'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
	$values = array();
	$vars   = array();

	foreach ( $form['fields'] as $f ) {
		$name  = $f['name'];
		$label = $f['label'];
		$type  = $f['type'];
		$v     = isset( $raw[ $name ] ) ? $raw[ $name ] : '';
		$msg_r = mn_fill( $settings['msg_required'], array( 'label' => $label ) );
		$msg_i = mn_fill( $settings['msg_invalid'], array( 'label' => $label ) );

		if ( 'checkbox' === $type ) {
			$v    = is_array( $v ) ? array_map( 'sanitize_text_field', $v ) : ( '' === $v ? array() : array( sanitize_text_field( $v ) ) );
			$opts = mn_field_options( $f );
			if ( empty( $opts ) ) {
				$opts = array( 'نعم' );
			}
			$v = array_values( array_intersect( $v, $opts ) );
			if ( ! empty( $f['required'] ) && empty( $v ) ) {
				mn_fail( $msg_r, $name );
			}
			$v = implode( '، ', $v );
		} else {
			$v = is_array( $v ) ? '' : ( 'textarea' === $type ? sanitize_textarea_field( $v ) : sanitize_text_field( $v ) );
			$v = trim( $v );

			if ( '' === $v ) {
				if ( ! empty( $f['required'] ) ) {
					mn_fail( $msg_r, $name );
				}
			} else {
				switch ( $type ) {
					case 'email':
						if ( ! is_email( $v ) ) {
							mn_fail( $settings['msg_email'], $name );
						}
						break;
					case 'tel':
						$digits = preg_replace( '/\D/', '', mn_ascii_digits( $v ) );
						if ( strlen( $digits ) < 7 || strlen( $digits ) > 15 ) {
							mn_fail( $settings['msg_phone'], $name );
						}
						$v = ( 0 === strpos( ltrim( $v ), '+' ) ? '+' : '' ) . $digits;
						break;
					case 'number':
						if ( ! is_numeric( mn_ascii_digits( $v ) ) ) {
							mn_fail( $msg_i, $name );
						}
						$v = mn_ascii_digits( $v );
						break;
					case 'date':
						if ( ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $v ) ) {
							mn_fail( $msg_i, $name );
						}
						break;
					case 'select':
					case 'radio':
						if ( ! in_array( $v, mn_field_options( $f ), true ) ) {
							mn_fail( $msg_i, $name );
						}
						break;
					case 'text':
						if ( ! empty( $f['required'] ) && mb_strlen( $v ) < 2 ) {
							mn_fail( $msg_r, $name );
						}
						break;
				}
			}
		}

		$values[] = array(
			'name'  => $name,
			'label' => $label,
			'type'  => $type,
			'value' => $v,
		);
		$vars[ $name ] = $v;
	}

	set_transient( $key, $cnt + 1, 10 * MINUTE_IN_SECONDS );

	// Name helpers for placeholders.
	$full = isset( $vars['name'] ) ? $vars['name'] : '';
	if ( '' === $full ) {
		foreach ( $values as $row ) {
			if ( 'text' === $row['type'] && '' !== $row['value'] ) {
				$full = $row['value'];
				break;
			}
		}
	}
	$parts             = preg_split( '/\s+/u', trim( $full ) );
	$vars['name']      = $full;
	$vars['first_name'] = $parts ? $parts[0] : '';
	$vars['form']      = $form['label'];
	$vars['site']      = get_bloginfo( 'name' );
	$vars['date']      = wp_date( 'Y-m-d H:i' );

	// Meta (page, UTM).
	$meta = array(
		'page_url' => isset( $_POST['page_url'] ) ? esc_url_raw( wp_unslash( $_POST['page_url'] ) ) : '',
		'ip'       => $ip,
		'date'     => $vars['date'],
	);
	foreach ( array( 'utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content', 'gclid', 'fbclid' ) as $u ) {
		if ( ! empty( $_POST[ $u ] ) ) {
			$meta[ $u ] = sanitize_text_field( wp_unslash( $_POST[ $u ] ) );
		}
	}
	// phpcs:enable

	$mail_ok = mn_send_notification( $form_id, $form, $values, $meta, $vars, $settings );

	$lead_id = 0;
	if ( ! empty( $settings['save_leads'] ) ) {
		$lead_id = (int) mn_save_lead( $form_id, $form, $values, $meta, $vars, $mail_ok );
	}

	// Send the lead to the CRM (Customizer → 12. CRM integration). Failures never block the visitor.
	mn_crm_send( $form_id, $form, $values, $meta, $vars, $lead_id );

	do_action( 'mn_form_submitted', $form_id, $values, $meta );

	wp_send_json_success(
		array(
			'title'    => mn_fill( $form['success_title'], $vars ),
			'text'     => mn_fill( $form['success_text'], $vars ),
			// Lead is emailed + saved above; now send the visitor to the Thank You page.
			'redirect' => $form['redirect'] ? esc_url_raw( $form['redirect'] ) : mn_thank_you_url(),
		)
	);
}

function mn_fail( $message, $field = '' ) {
	wp_send_json_error( array( 'message' => $message, 'field' => $field ), 422 );
}

/** Convert Arabic-Indic / Persian digits to ASCII. */
function mn_ascii_digits( $s ) {
	return strtr(
		(string) $s,
		array(
			'٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4', '٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9',
			'۰' => '0', '۱' => '1', '۲' => '2', '۳' => '3', '۴' => '4', '۵' => '5', '۶' => '6', '۷' => '7', '۸' => '8', '۹' => '9',
		)
	);
}

function mn_client_ip() {
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	return (string) apply_filters( 'mn_client_ip', $ip );
}

/**
 * Phone → international digits for wa.me links (adds the default country
 * code to local numbers such as 010xxxxxxxx).
 */
function mn_wa_number( $phone ) {
	$raw = trim( (string) $phone );
	$d   = preg_replace( '/\D/', '', $raw );
	$cc  = preg_replace( '/\D/', '', (string) mn_mail_settings()['country_code'] );
	if ( 0 === strpos( $raw, '+' ) || 0 === strpos( $d, '00' ) ) {
		return ltrim( $d, '0' );
	}
	if ( $cc && 0 === strpos( $d, '0' ) ) {
		return $cc . substr( $d, 1 );
	}
	if ( $cc && 0 !== strpos( $d, $cc ) && strlen( $d ) <= 10 ) {
		return $cc . $d;
	}
	return $d;
}

/** Parse "a@x.com, b@y.com" into a list of valid emails. */
function mn_parse_emails( $s ) {
	$out = array();
	foreach ( preg_split( '/[\s,;]+/', (string) $s ) as $e ) {
		$e = sanitize_email( $e );
		if ( $e && is_email( $e ) ) {
			$out[] = $e;
		}
	}
	return array_values( array_unique( $out ) );
}

/**
 * Send the notification email (and optional auto-reply). Returns bool.
 */
function mn_send_notification( $form_id, $form, $values, $meta, $vars, $settings ) {
	$to = mn_parse_emails( $form['recipients'] );
	if ( empty( $to ) ) {
		$to = array( get_option( 'admin_email' ) );
	}

	$headers = array( 'Content-Type: text/html; charset=UTF-8' );
	foreach ( mn_parse_emails( $form['cc'] ) as $e ) {
		$headers[] = 'Cc: ' . $e;
	}
	foreach ( mn_parse_emails( $form['bcc'] ) as $e ) {
		$headers[] = 'Bcc: ' . $e;
	}
	$reply = '';
	foreach ( $values as $row ) {
		if ( 'email' === $row['type'] && is_email( $row['value'] ) ) {
			$reply     = $row['value'];
			$headers[] = 'Reply-To: ' . ( $vars['name'] ? '"' . str_replace( '"', '', $vars['name'] ) . '" ' : '' ) . '<' . $reply . '>';
			break;
		}
	}

	$subject = wp_strip_all_tags( mn_fill( $form['subject'], $vars ) );
	$body    = mn_email_html( $form, $values, $meta );

	$ok = wp_mail( $to, $subject, $body, $headers );

	if ( ! empty( $form['autoreply'] ) && $reply ) {
		$ar_body = '<div dir="rtl" style="font-family:Tahoma,Arial,sans-serif;font-size:15px;line-height:1.8;color:#111">' . nl2br( esc_html( mn_fill( $form['autoreply_body'], $vars ) ) ) . '</div>';
		wp_mail( $reply, wp_strip_all_tags( mn_fill( $form['autoreply_subject'], $vars ) ), $ar_body, array( 'Content-Type: text/html; charset=UTF-8' ) );
	}

	return (bool) $ok;
}

/** HTML body of the notification email. */
function mn_email_html( $form, $values, $meta ) {
	$accent = sanitize_hex_color( mn_mod( 'accent_color' ) );
	$accent = $accent ? $accent : '#FFC226';
	$rows   = '';
	foreach ( $values as $r ) {
		$val = '' === $r['value'] ? '—' : $r['value'];
		if ( 'tel' === $r['type'] && '' !== $r['value'] ) {
			$wa  = mn_wa_number( $r['value'] );
			$val = '<a href="tel:' . esc_attr( $r['value'] ) . '">' . esc_html( $r['value'] ) . '</a> &nbsp;·&nbsp; <a href="https://wa.me/' . esc_attr( $wa ) . '">WhatsApp</a>';
		} elseif ( 'email' === $r['type'] && '' !== $r['value'] ) {
			$val = '<a href="mailto:' . esc_attr( $r['value'] ) . '">' . esc_html( $r['value'] ) . '</a>';
		} else {
			$val = nl2br( esc_html( $val ) );
		}
		$rows .= '<tr><th style="text-align:right;padding:10px 12px;background:#f6f6f6;border-bottom:1px solid #eee;width:35%;font-weight:700">' . esc_html( $r['label'] ) . '</th><td style="padding:10px 12px;border-bottom:1px solid #eee">' . $val . '</td></tr>';
	}
	$meta_rows = '';
	$labels    = array(
		'page_url' => 'Page',
		'date'     => 'Date',
		'ip'       => 'IP',
	);
	foreach ( $meta as $k => $v ) {
		if ( '' === $v ) {
			continue;
		}
		$meta_rows .= '<tr><td style="padding:4px 12px;color:#777;font-size:12px">' . esc_html( isset( $labels[ $k ] ) ? $labels[ $k ] : $k ) . '</td><td style="padding:4px 12px;color:#777;font-size:12px" dir="ltr">' . esc_html( $v ) . '</td></tr>';
	}

	return '<div dir="rtl" style="background:#f4f3f0;padding:24px;font-family:Tahoma,Arial,sans-serif;color:#111">'
		. '<div style="max-width:600px;margin:0 auto;background:#fff;border-top:4px solid ' . esc_attr( $accent ) . ';border-radius:8px;overflow:hidden">'
		. '<div style="padding:18px 20px;font-size:18px;font-weight:700">' . esc_html( $form['title'] ) . ' <span style="font-size:13px;color:#777;font-weight:400">(' . esc_html( $form['label'] ) . ')</span></div>'
		. '<table style="width:100%;border-collapse:collapse;font-size:15px">' . $rows . '</table>'
		. '<table style="width:100%;border-collapse:collapse;margin:12px 0 8px">' . $meta_rows . '</table>'
		. '</div></div>';
}

/* -------------------------------------------------------------------------
 * Mail transport: From header + optional SMTP
 * ---------------------------------------------------------------------- */

add_filter(
	'wp_mail_from',
	function ( $from ) {
		$s = mn_mail_settings();
		return ( $s['from_email'] && is_email( $s['from_email'] ) ) ? $s['from_email'] : $from;
	}
);
add_filter(
	'wp_mail_from_name',
	function ( $name ) {
		$s = mn_mail_settings();
		return $s['from_name'] ? $s['from_name'] : $name;
	}
);

add_action(
	'phpmailer_init',
	function ( $mailer ) {
		$s = mn_mail_settings();
		if ( empty( $s['smtp_enabled'] ) || empty( $s['smtp_host'] ) ) {
			return;
		}
		$mailer->isSMTP();
		$mailer->Host     = $s['smtp_host'];
		$mailer->Port     = (int) $s['smtp_port'];
		$mailer->SMTPAuth = ! empty( $s['smtp_auth'] );
		if ( in_array( $s['smtp_secure'], array( 'ssl', 'tls' ), true ) ) {
			$mailer->SMTPSecure = $s['smtp_secure'];
		} else {
			$mailer->SMTPSecure  = '';
			$mailer->SMTPAutoTLS = false;
		}
		if ( $mailer->SMTPAuth ) {
			$mailer->Username = $s['smtp_user'];
			$mailer->Password = $s['smtp_pass'];
		}
	}
);

/** Remember the last mail error (shown on the Email settings page). */
add_action(
	'wp_mail_failed',
	function ( $error ) {
		update_option( 'mn_last_mail_error', array( 'time' => time(), 'message' => $error->get_error_message() ), false );
	}
);
