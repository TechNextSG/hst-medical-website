<?php
/**
 * Working enquiry forms for the Classic Editor: put [hst_contact_form] or [hst_trade_form] on its own line in a
 * page. Messages are emailed (wp_mail) to the addresses set in Appearance > Customize > HST Medical: shop facts >
 * Delivery and contact, with the sender as Reply-To. Spam guard: nonce, hidden honeypot field, one message per
 * visitor per 30 seconds. Nothing is stored in the database. On production, use the host's mail or an SMTP plugin.
 *
 * @package HST_Medical_Core
 */

defined( 'ABSPATH' ) || exit;

/** Field definitions per form: name => [label, type, required, autocomplete|choices]. */
function hstc_form_fields( $form ) {
	if ( 'trade' === $form ) {
		return array(
			'company' => array( __( 'Business name', 'hst-medical-core' ), 'text', true, 'organization' ),
			'type'    => array( __( 'Business type', 'hst-medical-core' ), 'select', true, array( __( 'Pharmacy', 'hst-medical-core' ), __( 'Clinic / GP', 'hst-medical-core' ), __( 'TCM hall', 'hst-medical-core' ), __( 'Online seller', 'hst-medical-core' ), __( 'Distributor (outside Singapore)', 'hst-medical-core' ), __( 'Other', 'hst-medical-core' ) ) ),
			'name'    => array( __( 'Your name', 'hst-medical-core' ), 'text', true, 'name' ),
			'email'   => array( __( 'Email', 'hst-medical-core' ), 'email', true, 'email' ),
			'phone'   => array( __( 'Phone', 'hst-medical-core' ), 'tel', false, 'tel' ),
			'country' => array( __( 'Country', 'hst-medical-core' ), 'text', false, 'country-name' ),
			'message' => array( __( 'Which products, roughly how many, and anything else we should know', 'hst-medical-core' ), 'textarea', true, '' ),
		);
	}
	return array(
		'name'    => array( __( 'Name', 'hst-medical-core' ), 'text', true, 'name' ),
		'email'   => array( __( 'Email', 'hst-medical-core' ), 'email', true, 'email' ),
		'phone'   => array( __( 'Phone (optional)', 'hst-medical-core' ), 'tel', false, 'tel' ),
		'topic'   => array( __( 'Topic', 'hst-medical-core' ), 'select', true, array( __( 'Product question', 'hst-medical-core' ), __( 'Order or delivery', 'hst-medical-core' ), __( 'Collaboration, events or sponsorship', 'hst-medical-core' ), __( 'Feedback', 'hst-medical-core' ), __( 'Other', 'hst-medical-core' ) ) ),
		'message' => array( __( 'Message', 'hst-medical-core' ), 'textarea', true, '' ),
	);
}

/** Where a form's messages go. */
function hstc_form_recipient( $form ) {
	$to = function_exists( 'hst_opt' ) ? hst_opt( 'trade' === $form ? 'trade_email' : 'contact_email' ) : '';
	return is_email( $to ) ? $to : get_option( 'admin_email' );
}

function hstc_render_form( $form ) {
	$fields = hstc_form_fields( $form );
	$status = isset( $_GET['hst_form'] ) && $form === $_GET['hst_form'] ? sanitize_key( wp_unslash( $_GET['hst_status'] ?? '' ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification -- display only
	$to     = hstc_form_recipient( $form );
	$title  = 'trade' === $form ? __( 'Trade enquiry', 'hst-medical-core' ) : __( 'Send us a message', 'hst-medical-core' );
	$out    = '<div class="hst-form-wrap" id="hst-' . esc_attr( $form ) . '-form">';
	$out   .= '<form class="label form" method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" data-validate novalidate>';
	$out   .= '<h2 class="form-title">' . esc_html( $title ) . '</h2>';
	if ( 'sent' === $status ) {
		$out .= '<p class="form-msg ok-msg" role="status">' . esc_html__( 'Thank you. Your message has been sent and we will reply by email.', 'hst-medical-core' ) . '</p>';
	} elseif ( 'failed' === $status ) {
		/* translators: %s: email address */
		$out .= '<p class="form-msg err-msg" role="alert">' . sprintf( esc_html__( 'Sorry, your message could not be sent just now. Please email us at %s.', 'hst-medical-core' ), '<a href="mailto:' . esc_attr( $to ) . '">' . esc_html( $to ) . '</a>' ) . '</p>';
	} elseif ( 'invalid' === $status ) {
		$out .= '<p class="form-msg err-msg" role="alert">' . esc_html__( 'Please fill in the required fields and use a valid email address.', 'hst-medical-core' ) . '</p>';
	} elseif ( 'wait' === $status ) {
		$out .= '<p class="form-msg err-msg" role="alert">' . esc_html__( 'Please wait a moment before sending another message.', 'hst-medical-core' ) . '</p>';
	}
	$row = array();
	foreach ( $fields as $name => $f ) {
		list( $label, $type, $req, $extra ) = $f;
		$id    = 'hst-' . $form . '-' . $name;
		$attr  = ' id="' . esc_attr( $id ) . '" name="hst[' . esc_attr( $name ) . ']"' . ( $req ? ' required' : '' );
		$field = '<label for="' . esc_attr( $id ) . '"><span' . ( $req ? ' class="req"' : '' ) . '>' . esc_html( $label ) . '</span>';
		if ( 'textarea' === $type ) {
			$field .= '<textarea' . $attr . ' rows="5" maxlength="4000"></textarea>';
		} elseif ( 'select' === $type ) {
			$field .= '<select' . $attr . '>' . ( $req ? '<option value="">' . esc_html__( 'Choose...', 'hst-medical-core' ) . '</option>' : '' );
			foreach ( $extra as $c ) {
				$field .= '<option>' . esc_html( $c ) . '</option>';
			}
			$field .= '</select>';
		} else {
			$field .= '<input type="' . esc_attr( $type ) . '"' . $attr . ( $extra ? ' autocomplete="' . esc_attr( $extra ) . '"' : '' ) . ' maxlength="200">';
		}
		$field .= $req ? '<span class="err">' . esc_html__( 'This field is needed.', 'hst-medical-core' ) . '</span>' : '';
		$field .= '</label>';
		// short fields pair up two per row; long ones take the full width
		if ( in_array( $type, array( 'textarea' ), true ) ) {
			$out .= $row ? '<div class="row">' . implode( '', $row ) . '</div>' : '';
			$row  = array();
			$out .= $field;
		} else {
			$row[] = $field;
			if ( 2 === count( $row ) ) {
				$out .= '<div class="row">' . implode( '', $row ) . '</div>';
				$row  = array();
			}
		}
	}
	$out .= $row ? '<div class="row">' . implode( '', $row ) . '</div>' : '';
	// honeypot: hidden from people, filled by bots
	$out .= '<p class="hp" aria-hidden="true"><label>' . esc_html__( 'Leave this empty', 'hst-medical-core' ) . '<input type="text" name="hst_website" tabindex="-1" autocomplete="off"></label></p>';
	$out .= '<input type="hidden" name="action" value="hst_form"><input type="hidden" name="hst_form" value="' . esc_attr( $form ) . '">';
	$out .= '<input type="hidden" name="hst_back" value="' . esc_url( get_permalink() ) . '">';
	$out .= wp_nonce_field( 'hst_form_' . $form, '_hstnonce', true, false );
	$privacy = get_page_by_path( 'privacy' );
	/* translators: %s: privacy policy link */
	$out .= '<p class="note">' . sprintf( esc_html__( 'We use your details only to reply to you. See our %s.', 'hst-medical-core' ), '<a href="' . esc_url( $privacy ? get_permalink( $privacy ) : home_url( '/privacy/' ) ) . '">' . esc_html__( 'privacy policy', 'hst-medical-core' ) . '</a>' ) . '</p>';
	$out .= '<button class="btn btn-primary" type="submit">' . esc_html__( 'Send', 'hst-medical-core' ) . '</button>';
	return $out . '</form></div>';
}

add_shortcode( 'hst_contact_form', function () {
	return hstc_render_form( 'contact' );
} );
add_shortcode( 'hst_trade_form', function () {
	return hstc_render_form( 'trade' );
} );

/* Submission (logged-in and visitors). */
function hstc_handle_form() {
	$form = isset( $_POST['hst_form'] ) && 'trade' === $_POST['hst_form'] ? 'trade' : 'contact'; // phpcs:ignore WordPress.Security.NonceVerification -- verified below
	$back = isset( $_POST['hst_back'] ) ? esc_url_raw( wp_unslash( $_POST['hst_back'] ) ) : home_url( '/' ); // phpcs:ignore WordPress.Security.NonceVerification
	$go   = function ( $status ) use ( $form, $back ) {
		wp_safe_redirect( add_query_arg( array( 'hst_form' => $form, 'hst_status' => $status ), $back ) . '#hst-' . $form . '-form' );
		exit;
	};
	if ( ! isset( $_POST['_hstnonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_hstnonce'] ) ), 'hst_form_' . $form ) ) {
		$go( 'invalid' );
	}
	if ( ! empty( $_POST['hst_website'] ) ) {
		$go( 'sent' ); // bot: pretend success, send nothing
	}
	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$key = 'hst_form_' . md5( $ip );
	if ( get_transient( $key ) ) {
		$go( 'wait' );
	}
	$in     = isset( $_POST['hst'] ) && is_array( $_POST['hst'] ) ? wp_unslash( $_POST['hst'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- sanitized per field below
	$lines  = array();
	$values = array();
	foreach ( hstc_form_fields( $form ) as $name => $f ) {
		$v = isset( $in[ $name ] ) ? ( 'textarea' === $f[1] ? sanitize_textarea_field( $in[ $name ] ) : sanitize_text_field( $in[ $name ] ) ) : '';
		if ( ( $f[2] && '' === trim( $v ) ) || ( 'email' === $f[1] && '' !== $v && ! is_email( $v ) ) ) {
			$go( 'invalid' );
		}
		$values[ $name ] = $v;
		$lines[]         = $f[0] . ":\n" . ( '' === $v ? '-' : $v );
	}
	/* translators: 1: form name, 2: sender name */
	$subject = sprintf( __( '[HST Medical website] %1$s from %2$s', 'hst-medical-core' ), 'trade' === $form ? __( 'Trade enquiry', 'hst-medical-core' ) : ( $values['topic'] ?? __( 'Message', 'hst-medical-core' ) ), $values['name'] );
	$body    = implode( "\n\n", $lines ) . "\n\n--\n" . __( 'Sent from the form at', 'hst-medical-core' ) . ' ' . $back;
	$headers = array( 'Reply-To: ' . str_replace( array( "\r", "\n" ), '', $values['name'] ) . ' <' . $values['email'] . '>' );
	set_transient( $key, 1, 30 );
	$go( wp_mail( hstc_form_recipient( $form ), $subject, $body, $headers ) ? 'sent' : 'failed' );
}
add_action( 'admin_post_nopriv_hst_form', 'hstc_handle_form' );
add_action( 'admin_post_hst_form', 'hstc_handle_form' );
