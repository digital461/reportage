<?php
/**
 * Admin: "Landing Forms" menu — form builder per form (fields, texts,
 * recipient emails, auto-reply) + Email / SMTP settings.
 *
 * @package monte-napoleone
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'admin_menu',
	function () {
		add_menu_page( 'Landing Forms', 'Landing Forms', 'manage_options', 'mn-forms', 'mn_forms_page', 'dashicons-feedback', 58 );
		add_submenu_page( 'mn-forms', 'Forms & fields', 'Forms & fields', 'manage_options', 'mn-forms', 'mn_forms_page' );
		add_submenu_page( 'mn-forms', 'Email & SMTP', 'Email & SMTP', 'manage_options', 'mn-mail', 'mn_mail_page' );
	}
);

add_action(
	'admin_enqueue_scripts',
	function ( $hook ) {
		if ( false === strpos( $hook, 'mn-forms' ) && false === strpos( $hook, 'mn-mail' ) ) {
			return;
		}
		wp_enqueue_style( 'mn-admin', get_template_directory_uri() . '/assets/css/admin.css', array(), MN_VERSION );
		wp_enqueue_script( 'mn-admin-forms', get_template_directory_uri() . '/assets/js/admin-forms.js', array( 'jquery', 'jquery-ui-sortable' ), MN_VERSION, true );
	}
);

/* -------------------------------------------------------------------------
 * Forms page
 * ---------------------------------------------------------------------- */

function mn_forms_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$forms = mn_get_forms();
	$tab   = isset( $_GET['form'] ) ? sanitize_key( wp_unslash( $_GET['form'] ) ) : 'register'; // phpcs:ignore
	if ( ! isset( $forms[ $tab ] ) ) {
		$tab = 'register';
	}
	$form  = $forms[ $tab ];
	$types = mn_field_types();
	?>
	<div class="wrap mn-admin">
		<h1>Landing Forms</h1>
		<?php if ( isset( $_GET['saved'] ) ) : // phpcs:ignore ?>
			<div class="notice notice-success is-dismissible"><p>Form saved.</p></div>
		<?php endif; ?>
		<?php if ( isset( $_GET['reset'] ) ) : // phpcs:ignore ?>
			<div class="notice notice-success is-dismissible"><p>Form reset to defaults.</p></div>
		<?php endif; ?>

		<nav class="nav-tab-wrapper">
			<?php foreach ( $forms as $id => $f ) : ?>
				<a class="nav-tab <?php echo $id === $tab ? 'nav-tab-active' : ''; ?>" href="<?php echo esc_url( admin_url( 'admin.php?page=mn-forms&form=' . $id ) ); ?>"><?php echo esc_html( $f['label'] ); ?></a>
			<?php endforeach; ?>
		</nav>

		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<?php wp_nonce_field( 'mn_save_form' ); ?>
			<input type="hidden" name="action" value="mn_save_form">
			<input type="hidden" name="form_id" value="<?php echo esc_attr( $tab ); ?>">

			<div class="mn-card">
				<h2>1. Fields</h2>
				<p class="description">Drag rows to reorder. <b>Key</b> is the internal name (English letters, used in email placeholders like <code>{phone}</code>). For dropdown / radio / checkboxes write one option per line. A field with key <code>name</code> is used for <code>{name}</code> / <code>{first_name}</code>.</p>
				<table class="widefat mn-fields">
					<thead>
						<tr>
							<th class="mn-col-drag"></th>
							<th>Label (shown to visitor)</th>
							<th>Key</th>
							<th>Type</th>
							<th>Required</th>
							<th>Placeholder / hidden value</th>
							<th>Options (one per line)</th>
							<th>Width</th>
							<th></th>
						</tr>
					</thead>
					<tbody id="mn-field-rows">
						<?php
						foreach ( $form['fields'] as $i => $f ) {
							mn_admin_field_row( $i, $f, $types );
						}
						?>
					</tbody>
				</table>
				<p><button type="button" class="button" id="mn-add-field">+ Add field</button></p>
				<script type="text/template" id="mn-field-tpl"><?php mn_admin_field_row( '__i__', array(), $types ); ?></script>
			</div>

			<div class="mn-card">
				<h2>2. Texts</h2>
				<table class="form-table">
					<?php
					mn_admin_input( 'title', 'Form title', $form );
					mn_admin_input( 'intro', 'Intro text', $form, 'textarea' );
					mn_admin_input( 'button', 'Submit button text', $form );
					mn_admin_input( 'consent', 'Consent / privacy note under the button', $form, 'textarea' );
					mn_admin_input( 'success_title', 'Success title', $form, 'text', 'Placeholders: {first_name}, {name}, or any field key like {phone}.' );
					mn_admin_input( 'success_text', 'Success message', $form, 'textarea' );
					mn_admin_input( 'again_text', 'Link under success message', $form, 'text', 'Section form: “send another request”. Popup: “close”. Leave empty to hide.' );
					mn_admin_input( 'redirect', 'Redirect after success (optional URL)', $form, 'url', 'Leave empty to use the site Thank You page (' . esc_html( mn_thank_you_url() ) . '), which all forms use by default.' );
					?>
				</table>
			</div>

			<div class="mn-card">
				<h2>3. Email notification</h2>
				<table class="form-table">
					<?php
					mn_admin_input( 'recipients', 'Send submissions to', $form, 'text', 'One or more emails separated by commas. Empty = site admin email (' . esc_html( get_option( 'admin_email' ) ) . ').' );
					mn_admin_input( 'cc', 'CC', $form, 'text', 'Optional, comma separated.' );
					mn_admin_input( 'bcc', 'BCC', $form, 'text', 'Optional, comma separated.' );
					mn_admin_input( 'subject', 'Email subject', $form, 'text', 'Placeholders: {name}, {first_name}, {form}, {site}, {date}, or any field key.' );
					?>
				</table>
			</div>

			<div class="mn-card">
				<h2>4. Auto-reply to the visitor (optional)</h2>
				<p class="description">Only works when the form has a field of type <b>Email</b>.</p>
				<table class="form-table">
					<?php
					mn_admin_input( 'autoreply', 'Send auto-reply', $form, 'checkbox' );
					mn_admin_input( 'autoreply_subject', 'Auto-reply subject', $form );
					mn_admin_input( 'autoreply_body', 'Auto-reply message', $form, 'textarea' );
					?>
				</table>
			</div>

			<p class="submit">
				<?php submit_button( 'Save form', 'primary', 'submit', false ); ?>
				&nbsp; <button type="submit" name="mn_reset" value="1" class="button button-link-delete" onclick="return confirm('Reset this form to the default fields and texts?');">Reset to defaults</button>
			</p>
			<p class="description">Use this form anywhere with the shortcode <code>[mn_form id="<?php echo esc_html( $tab ); ?>"]</code>.</p>
		</form>
	</div>
	<?php
}

function mn_admin_input( $key, $label, $form, $type = 'text', $help = '' ) {
	$name = 'form[' . $key . ']';
	$val  = isset( $form[ $key ] ) ? $form[ $key ] : '';
	echo '<tr><th scope="row"><label for="mn-' . esc_attr( $key ) . '">' . esc_html( $label ) . '</label></th><td>';
	if ( 'textarea' === $type ) {
		echo '<textarea class="large-text" rows="3" dir="auto" id="mn-' . esc_attr( $key ) . '" name="' . esc_attr( $name ) . '">' . esc_textarea( $val ) . '</textarea>';
	} elseif ( 'checkbox' === $type ) {
		echo '<label><input type="checkbox" id="mn-' . esc_attr( $key ) . '" name="' . esc_attr( $name ) . '" value="1"' . checked( ! empty( $val ), true, false ) . '> Enabled</label>';
	} else {
		echo '<input class="large-text" dir="auto" type="' . ( 'url' === $type ? 'url' : 'text' ) . '" id="mn-' . esc_attr( $key ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( $val ) . '">';
	}
	if ( $help ) {
		echo '<p class="description">' . wp_kses_post( $help ) . '</p>';
	}
	echo '</td></tr>';
}

function mn_admin_field_row( $i, $f, $types ) {
	$f = wp_parse_args(
		$f,
		array(
			'label'       => '',
			'name'        => '',
			'type'        => 'text',
			'required'    => false,
			'placeholder' => '',
			'options'     => '',
			'width'       => 'full',
		)
	);
	$n = 'form[fields][' . $i . ']';
	?>
	<tr class="mn-field-row">
		<td class="mn-col-drag"><span class="dashicons dashicons-menu"></span></td>
		<td><input type="text" dir="auto" name="<?php echo esc_attr( $n ); ?>[label]" value="<?php echo esc_attr( $f['label'] ); ?>" class="mn-f-label"></td>
		<td><input type="text" dir="ltr" name="<?php echo esc_attr( $n ); ?>[name]" value="<?php echo esc_attr( $f['name'] ); ?>" class="mn-f-key" placeholder="e.g. budget"></td>
		<td>
			<select name="<?php echo esc_attr( $n ); ?>[type]" class="mn-f-type">
				<?php foreach ( $types as $k => $l ) : ?>
					<option value="<?php echo esc_attr( $k ); ?>" <?php selected( $f['type'], $k ); ?>><?php echo esc_html( $l ); ?></option>
				<?php endforeach; ?>
			</select>
		</td>
		<td style="text-align:center"><input type="checkbox" name="<?php echo esc_attr( $n ); ?>[required]" value="1" <?php checked( ! empty( $f['required'] ) ); ?>></td>
		<td><input type="text" dir="auto" name="<?php echo esc_attr( $n ); ?>[placeholder]" value="<?php echo esc_attr( $f['placeholder'] ); ?>"></td>
		<td><textarea dir="auto" rows="2" name="<?php echo esc_attr( $n ); ?>[options]" class="mn-f-options"><?php echo esc_textarea( $f['options'] ); ?></textarea></td>
		<td>
			<select name="<?php echo esc_attr( $n ); ?>[width]">
				<option value="full" <?php selected( $f['width'], 'full' ); ?>>Full</option>
				<option value="half" <?php selected( $f['width'], 'half' ); ?>>Half</option>
			</select>
		</td>
		<td><button type="button" class="button-link button-link-delete mn-del-field" title="Remove field"><span class="dashicons dashicons-trash"></span></button></td>
	</tr>
	<?php
}

add_action(
	'admin_post_mn_save_form',
	function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'Not allowed' );
		}
		check_admin_referer( 'mn_save_form' );

		$id       = isset( $_POST['form_id'] ) ? sanitize_key( wp_unslash( $_POST['form_id'] ) ) : '';
		$defaults = mn_default_forms();
		if ( ! isset( $defaults[ $id ] ) ) {
			wp_die( 'Unknown form' );
		}
		$all = get_option( 'mn_forms', array() );
		$all = is_array( $all ) ? $all : array();

		if ( ! empty( $_POST['mn_reset'] ) ) {
			unset( $all[ $id ] );
			update_option( 'mn_forms', $all, false );
			wp_safe_redirect( admin_url( 'admin.php?page=mn-forms&form=' . $id . '&reset=1' ) );
			exit;
		}

		$in  = isset( $_POST['form'] ) && is_array( $_POST['form'] ) ? wp_unslash( $_POST['form'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
		$out = array();

		foreach ( array( 'title', 'button', 'success_title', 'again_text', 'subject', 'autoreply_subject' ) as $k ) {
			$out[ $k ] = isset( $in[ $k ] ) ? sanitize_text_field( $in[ $k ] ) : '';
		}
		foreach ( array( 'intro', 'consent', 'success_text', 'autoreply_body' ) as $k ) {
			$out[ $k ] = isset( $in[ $k ] ) ? sanitize_textarea_field( $in[ $k ] ) : '';
		}
		foreach ( array( 'recipients', 'cc', 'bcc' ) as $k ) {
			$out[ $k ] = implode( ', ', mn_parse_emails( isset( $in[ $k ] ) ? $in[ $k ] : '' ) );
		}
		$out['redirect']  = isset( $in['redirect'] ) ? esc_url_raw( $in['redirect'] ) : '';
		$out['autoreply'] = ! empty( $in['autoreply'] );

		$types  = mn_field_types();
		$fields = array();
		$used   = array();
		$n      = 0;
		foreach ( ( isset( $in['fields'] ) && is_array( $in['fields'] ) ) ? $in['fields'] : array() as $f ) {
			$label = isset( $f['label'] ) ? sanitize_text_field( $f['label'] ) : '';
			if ( '' === $label ) {
				continue;
			}
			$n++;
			$key = isset( $f['name'] ) ? sanitize_key( str_replace( '-', '_', $f['name'] ) ) : '';
			if ( '' === $key || in_array( $key, array( 'form_id', 'action', 'mn_hp', 'mn_ts', 'page_url', 'first_name', 'form', 'site', 'date' ), true ) ) {
				$key = 'field_' . $n;
			}
			$base = $key;
			$k2   = 2;
			while ( in_array( $key, $used, true ) ) {
				$key = $base . '_' . $k2++;
			}
			$used[]   = $key;
			$type     = isset( $f['type'], $types[ $f['type'] ] ) ? $f['type'] : 'text';
			$fields[] = array(
				'label'       => $label,
				'name'        => $key,
				'type'        => $type,
				'required'    => ! empty( $f['required'] ),
				'placeholder' => isset( $f['placeholder'] ) ? sanitize_text_field( $f['placeholder'] ) : '',
				'options'     => isset( $f['options'] ) ? sanitize_textarea_field( $f['options'] ) : '',
				'width'       => ( isset( $f['width'] ) && 'half' === $f['width'] ) ? 'half' : 'full',
			);
		}
		$out['fields'] = $fields ? $fields : $defaults[ $id ]['fields'];

		$all[ $id ] = $out;
		update_option( 'mn_forms', $all, false );
		wp_safe_redirect( admin_url( 'admin.php?page=mn-forms&form=' . $id . '&saved=1' ) );
		exit;
	}
);

/* -------------------------------------------------------------------------
 * Email & SMTP page
 * ---------------------------------------------------------------------- */

function mn_mail_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$s   = mn_mail_settings();
	$err = get_option( 'mn_last_mail_error' );
	?>
	<div class="wrap mn-admin">
		<h1>Email &amp; SMTP</h1>
		<?php if ( isset( $_GET['saved'] ) ) : // phpcs:ignore ?>
			<div class="notice notice-success is-dismissible"><p>Settings saved.</p></div>
		<?php endif; ?>
		<?php if ( isset( $_GET['test'] ) ) : // phpcs:ignore ?>
			<?php if ( 'ok' === $_GET['test'] ) : // phpcs:ignore ?>
				<div class="notice notice-success is-dismissible"><p>Test email sent. Check the inbox (and spam folder).</p></div>
			<?php else : ?>
				<div class="notice notice-error is-dismissible"><p>Test email failed<?php echo $err ? ': ' . esc_html( $err['message'] ) : ''; ?></p></div>
			<?php endif; ?>
		<?php endif; ?>

		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<?php wp_nonce_field( 'mn_save_mail' ); ?>
			<input type="hidden" name="action" value="mn_save_mail">

			<div class="mn-card">
				<h2>Sender</h2>
				<table class="form-table">
					<?php
					mn_admin_input( 'from_name', 'From name', $s );
					mn_admin_input( 'from_email', 'From email', $s, 'text', 'Use an address on your own domain (e.g. no-reply@reportageegypt.com) so emails don’t land in spam.' );
					mn_admin_input( 'save_leads', 'Save submissions as Leads', $s, 'checkbox', 'Keeps a copy of every submission in Landing Forms → Leads (with CSV export), even if the email fails.' );
					mn_admin_input( 'country_code', 'Default country code', $s, 'text', 'Used to build WhatsApp links in emails for local numbers (e.g. 010… → 2010…). Egypt = 20.' );
					?>
				</table>
			</div>

			<div class="mn-card">
				<h2>SMTP (recommended)</h2>
				<p class="description">Many hosts can’t deliver PHP mail reliably. Enter your mailbox SMTP details (Google Workspace, Microsoft 365, cPanel mail, Zoho…). Leave disabled to use the server default or an SMTP plugin.</p>
				<table class="form-table">
					<?php
					mn_admin_input( 'smtp_enabled', 'Use SMTP', $s, 'checkbox' );
					mn_admin_input( 'smtp_host', 'SMTP host', $s, 'text', 'e.g. smtp.gmail.com, smtp.office365.com, mail.yourdomain.com' );
					mn_admin_input( 'smtp_port', 'Port', $s, 'text', '587 for TLS, 465 for SSL' );
					?>
					<tr><th scope="row">Encryption</th><td>
						<select name="form[smtp_secure]">
							<?php foreach ( array( 'tls' => 'TLS', 'ssl' => 'SSL', 'none' => 'None' ) as $k => $l ) : ?>
								<option value="<?php echo esc_attr( $k ); ?>" <?php selected( $s['smtp_secure'], $k ); ?>><?php echo esc_html( $l ); ?></option>
							<?php endforeach; ?>
						</select>
					</td></tr>
					<?php
					mn_admin_input( 'smtp_auth', 'Authentication', $s, 'checkbox' );
					mn_admin_input( 'smtp_user', 'Username', $s );
					?>
					<tr><th scope="row"><label for="mn-smtp-pass">Password</label></th><td>
						<input type="password" class="regular-text" id="mn-smtp-pass" name="form[smtp_pass]" value="" autocomplete="new-password" placeholder="<?php echo $s['smtp_pass'] ? '•••••••• (saved — leave empty to keep)' : ''; ?>">
						<p class="description">For Gmail use an App Password.</p>
					</td></tr>
				</table>
			</div>

			<div class="mn-card">
				<h2>Validation messages (shown to visitors)</h2>
				<table class="form-table">
					<?php
					mn_admin_input( 'msg_required', 'Required field missing', $s, 'text', '{label} = field label' );
					mn_admin_input( 'msg_phone', 'Invalid phone', $s );
					mn_admin_input( 'msg_email', 'Invalid email', $s );
					mn_admin_input( 'msg_invalid', 'Invalid value', $s );
					mn_admin_input( 'msg_failed', 'Server / network error', $s );
					mn_admin_input( 'msg_spam', 'Too many submissions', $s );
					?>
				</table>
			</div>

			<?php submit_button( 'Save settings' ); ?>
		</form>

		<div class="mn-card">
			<h2>Send a test email</h2>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<?php wp_nonce_field( 'mn_test_mail' ); ?>
				<input type="hidden" name="action" value="mn_test_mail">
				<input type="email" class="regular-text" name="to" value="<?php echo esc_attr( get_option( 'admin_email' ) ); ?>">
				<?php submit_button( 'Send test', 'secondary', 'submit', false ); ?>
			</form>
			<?php if ( $err ) : ?>
				<p class="description">Last mail error (<?php echo esc_html( wp_date( 'Y-m-d H:i', $err['time'] ) ); ?>): <code><?php echo esc_html( $err['message'] ); ?></code></p>
			<?php endif; ?>
		</div>
	</div>
	<?php
}

add_action(
	'admin_post_mn_save_mail',
	function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'Not allowed' );
		}
		check_admin_referer( 'mn_save_mail' );
		$in  = isset( $_POST['form'] ) && is_array( $_POST['form'] ) ? wp_unslash( $_POST['form'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
		$old = mn_mail_settings();
		$out = array(
			'from_name'    => sanitize_text_field( isset( $in['from_name'] ) ? $in['from_name'] : '' ),
			'from_email'   => sanitize_email( isset( $in['from_email'] ) ? $in['from_email'] : '' ),
			'save_leads'   => ! empty( $in['save_leads'] ),
			'country_code' => preg_replace( '/\D/', '', isset( $in['country_code'] ) ? $in['country_code'] : '20' ),
			'smtp_enabled' => ! empty( $in['smtp_enabled'] ),
			'smtp_host'    => sanitize_text_field( isset( $in['smtp_host'] ) ? $in['smtp_host'] : '' ),
			'smtp_port'    => absint( isset( $in['smtp_port'] ) ? $in['smtp_port'] : 587 ),
			'smtp_secure'  => ( isset( $in['smtp_secure'] ) && in_array( $in['smtp_secure'], array( 'tls', 'ssl', 'none' ), true ) ) ? $in['smtp_secure'] : 'tls',
			'smtp_auth'    => ! empty( $in['smtp_auth'] ),
			'smtp_user'    => sanitize_text_field( isset( $in['smtp_user'] ) ? $in['smtp_user'] : '' ),
			'smtp_pass'    => ( isset( $in['smtp_pass'] ) && '' !== $in['smtp_pass'] ) ? (string) $in['smtp_pass'] : $old['smtp_pass'],
		);
		foreach ( array( 'msg_required', 'msg_phone', 'msg_email', 'msg_invalid', 'msg_failed', 'msg_spam' ) as $k ) {
			$out[ $k ] = sanitize_text_field( isset( $in[ $k ] ) ? $in[ $k ] : $old[ $k ] );
		}
		update_option( 'mn_mail', $out, false );
		wp_safe_redirect( admin_url( 'admin.php?page=mn-mail&saved=1' ) );
		exit;
	}
);

add_action(
	'admin_post_mn_test_mail',
	function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'Not allowed' );
		}
		check_admin_referer( 'mn_test_mail' );
		$to = isset( $_POST['to'] ) ? sanitize_email( wp_unslash( $_POST['to'] ) ) : '';
		$ok = $to && wp_mail( $to, 'Test email — ' . get_bloginfo( 'name' ), '<p dir="rtl">هذه رسالة تجريبية من نماذج صفحة الهبوط. إذا وصلتك، فالإعدادات تعمل بشكل صحيح.</p>', array( 'Content-Type: text/html; charset=UTF-8' ) );
		wp_safe_redirect( admin_url( 'admin.php?page=mn-mail&test=' . ( $ok ? 'ok' : 'fail' ) ) );
		exit;
	}
);
