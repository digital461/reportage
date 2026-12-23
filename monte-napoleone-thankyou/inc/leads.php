<?php
/**
 * Leads: every form submission is stored as a private "mn_lead" post,
 * viewable under Landing Forms → Leads, with CSV export.
 *
 * @package monte-napoleone
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'init',
	function () {
		register_post_type(
			'mn_lead',
			array(
				'labels'          => array(
					'name'          => 'Leads',
					'singular_name' => 'Lead',
					'all_items'     => 'Leads',
					'edit_item'     => 'Lead details',
					'search_items'  => 'Search leads',
					'not_found'     => 'No leads yet.',
				),
				'public'          => false,
				'show_ui'         => true,
				'show_in_menu'    => 'mn-forms',
				'show_in_rest'    => false,
				'supports'        => array( 'title' ),
				'capability_type' => 'post',
				'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
				'map_meta_cap'    => true,
			)
		);
	}
);

/** Save one submission. */
function mn_save_lead( $form_id, $form, $values, $meta, $vars, $mail_ok ) {
	$phone = '';
	foreach ( $values as $r ) {
		if ( 'tel' === $r['type'] && '' !== $r['value'] ) {
			$phone = $r['value'];
			break;
		}
	}
	$title = trim( $vars['name'] . ( $phone ? ' — ' . $phone : '' ) );
	$id    = wp_insert_post(
		array(
			'post_type'   => 'mn_lead',
			'post_status' => 'private',
			'post_title'  => $title ? $title : 'Lead',
		),
		true
	);
	if ( is_wp_error( $id ) ) {
		return 0;
	}
	update_post_meta( $id, '_mn_form', $form_id );
	update_post_meta( $id, '_mn_values', wp_slash( wp_json_encode( $values, JSON_UNESCAPED_UNICODE ) ) );
	update_post_meta( $id, '_mn_meta', wp_slash( wp_json_encode( $meta, JSON_UNESCAPED_UNICODE ) ) );
	update_post_meta( $id, '_mn_mail', $mail_ok ? 'sent' : 'failed' );
	return $id;
}

function mn_lead_values( $post_id ) {
	$v = json_decode( (string) get_post_meta( $post_id, '_mn_values', true ), true );
	return is_array( $v ) ? $v : array();
}

function mn_lead_meta( $post_id ) {
	$v = json_decode( (string) get_post_meta( $post_id, '_mn_meta', true ), true );
	return is_array( $v ) ? $v : array();
}

/* List table columns */
add_filter(
	'manage_mn_lead_posts_columns',
	function () {
		return array(
			'cb'      => '<input type="checkbox">',
			'title'   => 'Name / phone',
			'mn_data' => 'Details',
			'mn_form' => 'Form',
			'mn_mail' => 'Email',
			'date'    => 'Date',
		);
	}
);

add_action(
	'manage_mn_lead_posts_custom_column',
	function ( $col, $post_id ) {
		if ( 'mn_form' === $col ) {
			$f    = get_post_meta( $post_id, '_mn_form', true );
			$form = mn_get_form( $f );
			echo esc_html( $form ? $form['label'] : $f );
		} elseif ( 'mn_mail' === $col ) {
			$m = get_post_meta( $post_id, '_mn_mail', true );
			echo 'sent' === $m ? '<span style="color:#008a20">✔ sent</span>' : '<span style="color:#b32d2e">✖ failed</span>';
		} elseif ( 'mn_data' === $col ) {
			$out = array();
			foreach ( mn_lead_values( $post_id ) as $r ) {
				if ( '' !== $r['value'] && ! in_array( $r['name'], array( 'name' ), true ) && 'tel' !== $r['type'] ) {
					$out[] = '<strong>' . esc_html( $r['label'] ) . ':</strong> ' . esc_html( wp_trim_words( $r['value'], 12 ) );
				}
			}
			echo implode( '<br>', $out ); // phpcs:ignore
		}
	},
	10,
	2
);

/* Lead detail meta box */
add_action(
	'add_meta_boxes_mn_lead',
	function () {
		add_meta_box(
			'mn_lead_data',
			'Submitted data',
			function ( $post ) {
				echo '<table class="widefat striped" dir="rtl"><tbody>';
				foreach ( mn_lead_values( $post->ID ) as $r ) {
					echo '<tr><th style="width:30%">' . esc_html( $r['label'] ) . '</th><td>' . nl2br( esc_html( $r['value'] ) ) . '</td></tr>';
				}
				foreach ( mn_lead_meta( $post->ID ) as $k => $v ) {
					echo '<tr><th style="color:#777">' . esc_html( $k ) . '</th><td dir="ltr" style="color:#777">' . esc_html( $v ) . '</td></tr>';
				}
				$mail = get_post_meta( $post->ID, '_mn_mail', true );
				echo '<tr><th style="color:#777">email</th><td style="color:#777">' . esc_html( $mail ) . '</td></tr>';
				$crm = get_post_meta( $post->ID, '_mn_crm', true );
				if ( $crm ) {
					echo '<tr><th style="color:#777">CRM</th><td dir="ltr" style="color:#777">' . esc_html( $crm ) . '<br><small>' . esc_html( get_post_meta( $post->ID, '_mn_crm_event_id', true ) ) . '</small></td></tr>';
				}
				echo '</tbody></table>';
			},
			'mn_lead',
			'normal',
			'high'
		);
		remove_meta_box( 'submitdiv', 'mn_lead', 'side' );
	}
);

/* Export button above the list */
add_action(
	'restrict_manage_posts',
	function ( $post_type ) {
		if ( 'mn_lead' !== $post_type ) {
			return;
		}
		$url = wp_nonce_url( admin_url( 'admin-post.php?action=mn_export_leads' ), 'mn_export_leads' );
		echo '<a class="button button-primary" style="margin-inline-start:6px" href="' . esc_url( $url ) . '">Export all leads (CSV)</a>';
	}
);

add_action(
	'admin_post_mn_export_leads',
	function () {
		if ( ! current_user_can( 'edit_posts' ) || ! check_admin_referer( 'mn_export_leads' ) ) {
			wp_die( 'Not allowed' );
		}
		$posts = get_posts(
			array(
				'post_type'      => 'mn_lead',
				'post_status'    => 'any',
				'posts_per_page' => -1,
				'orderby'        => 'date',
				'order'          => 'DESC',
			)
		);
		$cols = array();
		$rows = array();
		foreach ( $posts as $p ) {
			$row = array(
				'Date' => get_the_date( 'Y-m-d H:i', $p ),
				'Form' => get_post_meta( $p->ID, '_mn_form', true ),
			);
			foreach ( mn_lead_values( $p->ID ) as $r ) {
				$row[ $r['label'] ] = $r['value'];
			}
			foreach ( mn_lead_meta( $p->ID ) as $k => $v ) {
				if ( 'date' !== $k ) {
					$row[ $k ] = $v;
				}
			}
			$row['Email status'] = get_post_meta( $p->ID, '_mn_mail', true );
			$row['CRM status']   = get_post_meta( $p->ID, '_mn_crm', true );
			$cols                = array_unique( array_merge( $cols, array_keys( $row ) ) );
			$rows[]              = $row;
		}
		nocache_headers();
		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename=leads-' . gmdate( 'Y-m-d' ) . '.csv' );
		$out = fopen( 'php://output', 'w' );
		fwrite( $out, "\xEF\xBB\xBF" ); // UTF-8 BOM so Excel shows Arabic correctly.
		fputcsv( $out, $cols );
		foreach ( $rows as $row ) {
			$line = array();
			foreach ( $cols as $c ) {
				$v = isset( $row[ $c ] ) ? (string) $row[ $c ] : '';
				// Prevent CSV formula injection.
				if ( '' !== $v && in_array( $v[0], array( '=', '+', '-', '@' ), true ) && ! preg_match( '/^\+?\d+$/', $v ) ) {
					$v = "'" . $v;
				}
				$line[] = $v;
			}
			fputcsv( $out, $line );
		}
		fclose( $out );
		exit;
	}
);
