<?php
/**
 * Appearance > Customize > "HST Medical: shop facts": the facts the whole site repeats (delivery terms, contact
 * details, the current promotion, awards, Google rating, Bestsellers, TV commercial), edited in one place with
 * live preview. Stored in the option hst_site_options; data/site.json supplies the defaults. hst_site() merges both,
 * so the header, footer, home page, product pages and the chat assistant all read the same values.
 *
 * @package HST_Medical_Core
 */

defined( 'ABSPATH' ) || exit;

/** Saved Customizer values (array). */
function hst_site_options() {
	$o = get_option( 'hst_site_options', array() );
	return is_array( $o ) ? $o : array();
}

/** Default value of a Customizer field, from data/site.json. */
function hst_site_default( $key ) {
	$d = hst_site_file();
	$m = array(
		'free_above'      => $d['delivery']['free_above'] ?? 30,
		'delivery_fee'    => $d['delivery']['fee'] ?? 1.99,
		'overseas'        => $d['delivery']['overseas'] ?? '',
		'order_email'     => $d['order_email'] ?? 'order@hstmedical.com',
		'contact_email'   => 'contact@hstmedical.com',
		'trade_email'     => 'resellercontact@hstmedical.com',
		'phone'           => '+65 6536 5108',
		'phone_ext'       => '816',
		'address'         => '152 Paya Lebar Road, #02-06 Citipoint Industrial Complex, Singapore 409020',
		'uen'             => '199405743E',
		'telegram_url'    => $d['telegram']['url'] ?? '',
		'telegram_handle' => $d['telegram']['handle'] ?? '',
		'promo_active'    => ! empty( $d['promo']['active'] ),
		'promo_headline'  => $d['promo']['headline'] ?? '',
		'promo_detail'    => $d['promo']['detail'] ?? '',
		'promo_terms'     => $d['promo']['terms'] ?? '',
		'promo_discount'  => $d['promo']['discount'] ?? 0,
		'promo_min'       => $d['promo']['min_spend'] ?? 0,
		'promo_image'     => 0,
		'rating_score'    => $d['rating']['score'] ?? '',
		'rating_source'   => $d['rating']['source'] ?? 'Google',
		'rating_label'    => $d['rating']['label'] ?? '',
		'rating_by'       => $d['rating']['verified_by'] ?? '',
		'rating_url'      => $d['rating']['url'] ?? '',
		'tvc_url'         => ! empty( $d['tvc']['youtube'] ) ? 'https://www.youtube.com/watch?v=' . $d['tvc']['youtube'] : '',
		'tvc_title'       => $d['tvc']['title'] ?? '',
		'tvc_text'        => __( 'Watch our TV commercial, then try the balm Singapore keeps in the cupboard for back, joint and muscle aches.', 'hst-medical-core' ),
		'tvc_product'     => $d['tvc']['product'] ?? '',
	);
	for ( $n = 1; $n <= 3; $n++ ) {
		$a                         = $d['awards'][ $n - 1 ] ?? array();
		$m[ "award_{$n}_event" ]   = $a['event'] ?? '';
		$m[ "award_{$n}_title" ]   = $a['title'] ?? '';
		$m[ "award_{$n}_award" ]   = ( isset( $a['award'], $a['event'] ) && $a['award'] !== $a['event'] ) ? $a['award'] : '';
		$m[ "award_{$n}_product" ] = $a['product'] ?? '';
		$m[ "award_{$n}_image" ]   = 0;
	}
	for ( $n = 1; $n <= 8; $n++ ) {
		$m[ "best_{$n}" ] = $d['best_sellers'][ $n - 1 ] ?? '';
	}
	return array_key_exists( $key, $m ) ? $m[ $key ] : '';
}

/** A Customizer value, or its default. */
function hst_opt( $key ) {
	$o = hst_site_options();
	return array_key_exists( $key, $o ) ? $o[ $key ] : hst_site_default( $key );
}

/** YouTube video id from a link or a bare id. */
function hst_youtube_id( $url ) {
	if ( preg_match( '~(?:youtu\.be/|v=|embed/|shorts/)([A-Za-z0-9_-]{11})~', (string) $url, $m ) ) {
		return $m[1];
	}
	return preg_match( '~^[A-Za-z0-9_-]{11}$~', (string) $url ) ? $url : '';
}

/* ---------------- sanitizers ---------------- */
function hstc_sanitize_money( $v ) {
	return max( 0, round( (float) $v, 2 ) );
}
function hstc_sanitize_check( $v ) {
	return ! empty( $v );
}
function hstc_sanitize_product( $v ) {
	$v = sanitize_title( $v );
	return ( '' === $v || ( function_exists( 'hst_product' ) && hst_product( $v ) ) ) ? $v : '';
}

/** Product choices for dropdowns: slug => name. */
function hstc_product_choices() {
	$out = array( '' => __( '(none)', 'hst-medical-core' ) );
	foreach ( hst_catalogue()['products'] as $p ) {
		$out[ $p['slug'] ] = $p['name'];
	}
	return $out;
}

add_action( 'customize_register', function ( $wpc ) {
	$wpc->add_panel( 'hst_store', array(
		'title'       => __( 'HST Medical: shop facts', 'hst-medical-core' ),
		'description' => __( 'Facts the whole site repeats: change them here once and the header, footer, home page, product pages and the Ask HST chat all follow. Products themselves (names, prices, pack sizes, photos, labels) are edited in WP EasyCart > Products.', 'hst-medical-core' ),
		'priority'    => 25,
	) );
	$add = function ( $section, $key, $label, $type = 'text', $sanitize = 'sanitize_text_field', $extra = array() ) use ( $wpc ) {
		$wpc->add_setting( "hst_site_options[$key]", array(
			'type'              => 'option',
			'default'           => hst_site_default( $key ),
			'sanitize_callback' => $sanitize,
			'capability'        => 'edit_theme_options',
		) );
		$args = array_merge( array( 'section' => $section, 'label' => $label, 'type' => $type ), $extra );
		if ( 'media' === $type ) {
			unset( $args['type'] );
			$args['mime_type'] = 'image';
			$wpc->add_control( new WP_Customize_Media_Control( $wpc, "hst_site_options[$key]", $args ) );
			return;
		}
		$wpc->add_control( "hst_site_options[$key]", $args );
	};
	$money = array( 'input_attrs' => array( 'min' => 0, 'step' => '0.01' ) );

	$wpc->add_section( 'hst_delivery', array( 'panel' => 'hst_store', 'title' => __( 'Delivery and contact', 'hst-medical-core' ) ) );
	$add( 'hst_delivery', 'free_above', __( 'Free Singapore delivery on orders above (S$)', 'hst-medical-core' ), 'number', 'hstc_sanitize_money', array_merge( $money, array( 'description' => __( 'Shown in the top bar, footer, product pages and chat. The rate charged at checkout is set in WP EasyCart > Settings > Shipping: keep both the same.', 'hst-medical-core' ) ) ) );
	$add( 'hst_delivery', 'delivery_fee', __( 'Delivery fee below that amount (S$)', 'hst-medical-core' ), 'number', 'hstc_sanitize_money', $money );
	$add( 'hst_delivery', 'overseas', __( 'Overseas shipping, one sentence', 'hst-medical-core' ), 'textarea', 'sanitize_textarea_field' );
	$add( 'hst_delivery', 'order_email', __( 'Email for order problems', 'hst-medical-core' ), 'email', 'sanitize_email' );
	$add( 'hst_delivery', 'contact_email', __( 'Email for general enquiries (contact form goes here)', 'hst-medical-core' ), 'email', 'sanitize_email' );
	$add( 'hst_delivery', 'trade_email', __( 'Email for resellers (trade form goes here)', 'hst-medical-core' ), 'email', 'sanitize_email' );
	$add( 'hst_delivery', 'phone', __( 'Phone number', 'hst-medical-core' ) );
	$add( 'hst_delivery', 'phone_ext', __( 'Phone extension (optional)', 'hst-medical-core' ) );
	$add( 'hst_delivery', 'address', __( 'Company address', 'hst-medical-core' ), 'textarea', 'sanitize_textarea_field' );
	$add( 'hst_delivery', 'uen', __( 'Business registration (UEN)', 'hst-medical-core' ) );
	$add( 'hst_delivery', 'telegram_url', __( 'Telegram channel link', 'hst-medical-core' ), 'url', 'esc_url_raw' );
	$add( 'hst_delivery', 'telegram_handle', __( 'Telegram name, e.g. @hstmedical', 'hst-medical-core' ) );

	$wpc->add_section( 'hst_promo', array(
		'panel'       => 'hst_store',
		'title'       => __( 'Promotion', 'hst-medical-core' ),
		'description' => __( 'The promotion band on the home page and the chat\'s answer about offers. The discount itself is applied by WP EasyCart > Marketing > Promotions: switch both on or off together.', 'hst-medical-core' ),
	) );
	$add( 'hst_promo', 'promo_active', __( 'Show the promotion', 'hst-medical-core' ), 'checkbox', 'hstc_sanitize_check' );
	$add( 'hst_promo', 'promo_headline', __( 'Headline', 'hst-medical-core' ) );
	$add( 'hst_promo', 'promo_detail', __( 'Details', 'hst-medical-core' ), 'textarea', 'sanitize_textarea_field' );
	$add( 'hst_promo', 'promo_terms', __( 'Small print', 'hst-medical-core' ) );
	$add( 'hst_promo', 'promo_discount', __( 'Discount for the chat answer (S$)', 'hst-medical-core' ), 'number', 'hstc_sanitize_money', $money );
	$add( 'hst_promo', 'promo_min', __( 'Minimum spend for the chat answer (S$)', 'hst-medical-core' ), 'number', 'hstc_sanitize_money', $money );
	$add( 'hst_promo', 'promo_image', __( 'Campaign banner (2:1, e.g. 1024 x 512)', 'hst-medical-core' ), 'media', 'absint' );

	$wpc->add_section( 'hst_awards', array( 'panel' => 'hst_store', 'title' => __( 'Awards and rating', 'hst-medical-core' ) ) );
	for ( $n = 1; $n <= 3; $n++ ) {
		/* translators: %d: award number */
		$t = sprintf( __( 'Award %d', 'hst-medical-core' ), $n );
		$add( 'hst_awards', "award_{$n}_event", $t . ': ' . __( 'event, e.g. Guardian Awards 2024', 'hst-medical-core' ) );
		$add( 'hst_awards', "award_{$n}_title", $t . ': ' . __( 'title, e.g. Best Hair Supplements', 'hst-medical-core' ) );
		$add( 'hst_awards', "award_{$n}_award", $t . ': ' . __( 'award name (optional)', 'hst-medical-core' ) );
		$add( 'hst_awards', "award_{$n}_product", $t . ': ' . __( 'product', 'hst-medical-core' ), 'select', 'hstc_sanitize_product', array( 'choices' => hstc_product_choices() ) );
		$add( 'hst_awards', "award_{$n}_image", $t . ': ' . __( 'award artwork (square)', 'hst-medical-core' ), 'media', 'absint' );
	}
	$add( 'hst_awards', 'rating_score', __( 'Rating score, e.g. 5.0', 'hst-medical-core' ) );
	$add( 'hst_awards', 'rating_source', __( 'Rating source, e.g. Google', 'hst-medical-core' ) );
	$add( 'hst_awards', 'rating_label', __( 'Rating label', 'hst-medical-core' ) );
	$add( 'hst_awards', 'rating_by', __( 'Verified by', 'hst-medical-core' ) );
	$add( 'hst_awards', 'rating_url', __( 'Rating link', 'hst-medical-core' ), 'url', 'esc_url_raw' );

	$wpc->add_section( 'hst_best', array(
		'panel'       => 'hst_store',
		'title'       => __( 'Bestsellers', 'hst-medical-core' ),
		'description' => __( 'The eight products in the home page Bestsellers row, in order. Labels such as "Popular" are set per product in WP EasyCart > Products (Tag).', 'hst-medical-core' ),
	) );
	for ( $n = 1; $n <= 8; $n++ ) {
		/* translators: %d: position */
		$add( 'hst_best', "best_{$n}", sprintf( __( 'Position %d', 'hst-medical-core' ), $n ), 'select', 'hstc_sanitize_product', array( 'choices' => hstc_product_choices() ) );
	}

	$wpc->add_section( 'hst_tvc', array( 'panel' => 'hst_store', 'title' => __( 'TV commercial', 'hst-medical-core' ) ) );
	$add( 'hst_tvc', 'tvc_url', __( 'YouTube link', 'hst-medical-core' ), 'url', 'esc_url_raw', array( 'description' => __( 'Leave empty to hide the video block.', 'hst-medical-core' ) ) );
	$add( 'hst_tvc', 'tvc_title', __( 'Video title (read out to screen-reader users)', 'hst-medical-core' ) );
	$add( 'hst_tvc', 'tvc_text', __( 'Text beside the video', 'hst-medical-core' ), 'textarea', 'sanitize_textarea_field' );
	$add( 'hst_tvc', 'tvc_product', __( 'Product the video promotes', 'hst-medical-core' ), 'select', 'hstc_sanitize_product', array( 'choices' => hstc_product_choices() ) );
} );

// the chat assistant caches its data: a new revision number makes browsers fetch the new facts
add_action( 'customize_save_after', function () {
	update_option( 'hst_site_options_rev', (int) get_option( 'hst_site_options_rev', 0 ) + 1, false );
} );
