<?php
/**
 * Catalogue access, URL helpers and the [hst_products] shortcode (markup comes from the theme).
 *
 * Source: WP EasyCart's product tables (inc/live-catalogue.php) over data/catalogue.json, which supplies the
 * fields EasyCart has no place for and is the fallback when EasyCart is inactive. Templates do not change.
 *
 * @package HST_Medical_Core
 */

defined( 'ABSPATH' ) || exit;

function hst_catalogue() {
	static $data = null;
	if ( null === $data ) {
		$file = HSTC_DIR . '/data/catalogue.json';
		$data = is_readable( $file ) ? json_decode( file_get_contents( $file ), true ) : array();
		$data = apply_filters( 'hst_catalogue', $data ? $data : array( 'products' => array(), 'categories' => array() ) );
		$data['by_slug'] = array();
		foreach ( $data['products'] as $p ) {
			$data['by_slug'][ $p['slug'] ] = $p;
		}
	}
	return $data;
}

function hst_product( $slug ) {
	$c = hst_catalogue();
	return isset( $c['by_slug'][ $slug ] ) ? $c['by_slug'][ $slug ] : null;
}

function hst_cat_products( $cid ) {
	return array_values( array_filter( hst_catalogue()['products'], function ( $p ) use ( $cid ) {
		return $p['category'] === $cid;
	} ) );
}

function hst_product_count() {
	return count( hst_catalogue()['products'] );
}

/* URLs: one place to repoint when EasyCart owns the store. */
function hst_store_url() {
	return apply_filters( 'hst_store_url', hst_url( 'shop/' ) );
}
function hst_shelf_url( $cid ) {
	return $cid ? apply_filters( 'hst_shelf_url', hst_url( 'shop/' . $cid . '/' ), $cid ) : hst_store_url();
}
function hst_product_url( $slug ) {
	return apply_filters( 'hst_product_url', hst_url( 'store/' . $slug . '/' ), $slug );
}
function hst_product_img( $image, $thumb = true ) {
	hst_catalogue(); // loads the EasyCart photo overrides
	$o = function_exists( 'hst_image_overrides' ) ? hst_image_overrides() : array();
	if ( ! empty( $o[ $image ] ) ) {
		return $o[ $image ]; // the shop manager replaced the photo in EasyCart
	}
	if ( ! is_file( HSTC_DIR . '/assets/img/products/' . $image . '.webp' ) ) {
		return HSTC_URI . '/assets/img/products/placeholder.svg'; // product added in EasyCart without a photo yet
	}
	return HSTC_URI . '/assets/img/products/' . $image . ( $thumb ? '-thumb' : '' ) . '.webp';
}

/*
 * Shortcodes for Classic Editor content. Markup is the active theme's job: the theme supplies
 * hst_product_card(); without it a plain linked list is returned.
 */
function hstc_plain_list( $items ) {
	$out = '<ul>';
	foreach ( $items as $p ) {
		$out .= '<li><a href="' . esc_url( hst_product_url( $p['slug'] ) ) . '">' . esc_html( $p['name'] ) . '</a> ' . esc_html( $p['size'] . ', ' . hst_money( $p['price'] ) ) . '</li>';
	}
	return $out . '</ul>';
}
add_shortcode( 'hst_products', function ( $atts ) {
	$atts  = shortcode_atts( array( 'shelf' => '', 'slugs' => '' ), $atts );
	$items = $atts['slugs'] ? array_filter( array_map( 'hst_product', array_map( 'trim', explode( ',', $atts['slugs'] ) ) ) ) : hst_cat_products( sanitize_key( $atts['shelf'] ) );
	return function_exists( 'hst_product_card' ) ? '<div class="pgrid">' . implode( "\n", array_map( 'hst_product_card', $items ) ) . '</div>' : hstc_plain_list( $items );
} );
/* The EasyCart store page is only a container for /store/<product>/ URLs (kept from the live site). The
   designed catalogue is /shop/, so a bare /store/ visit is sent there. */
add_action( 'template_redirect', function () {
	$store = (int) get_option( 'ec_option_storepage' );
	if ( $store && is_page( $store ) && empty( $_GET ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		wp_safe_redirect( hst_store_url(), 301 );
		exit;
	}
} );

/** Catalogue entry for an EasyCart product post (matched by slug). */
function hst_product_for_post( $post_id ) {
	return hst_product( get_post_field( 'post_name', $post_id ) );
}

/** EasyCart cart summary for the header: [ items, subtotal ] or null when EasyCart is not running. */
function hst_cart_summary() {
	static $sum = false;
	if ( false !== $sum ) {
		return $sum;
	}
	$sum = null;
	if ( class_exists( 'ec_cart' ) && ! empty( $GLOBALS['ec_cart_data']->ec_cart_id ) ) {
		$cart = new ec_cart( $GLOBALS['ec_cart_data']->ec_cart_id );
		$sum  = array( 'items' => (int) $cart->total_items, 'subtotal' => (float) $cart->subtotal );
	}
	return $sum;
}

/** EasyCart product id -> its ec_store post id (0 when unknown). */
function hst_ec_post_id( $product_id ) {
	global $wpdb;
	return (int) $wpdb->get_var( $wpdb->prepare( 'SELECT post_id FROM ec_product WHERE product_id = %d', $product_id ) );
}

/**
 * Pack sizes of an EasyCart product as sold: [ id (ec_optionitem id = the value EasyCart's option select uses),
 * label, price (base + adjustment), code ]. Empty when the product has a single pack.
 */
function hst_ec_packs( $product_id ) {
	global $wpdb;
	$row = $wpdb->get_row( $wpdb->prepare( 'SELECT price, option_id_1 FROM ec_product WHERE product_id = %d', $product_id ) );
	if ( ! $row || ! (int) $row->option_id_1 ) {
		return array();
	}
	$items = $wpdb->get_results( $wpdb->prepare( 'SELECT optionitem_id, optionitem_name, optionitem_price, optionitem_model_number FROM ec_optionitem WHERE option_id = %d ORDER BY optionitem_order, optionitem_id', $row->option_id_1 ) );
	$out   = array();
	foreach ( $items as $i ) {
		$out[] = array(
			'id'    => (int) $i->optionitem_id,
			'label' => $i->optionitem_name,
			'price' => round( (float) $row->price + (float) $i->optionitem_price, 2 ),
			'code'  => $i->optionitem_model_number,
		);
	}
	return $out;
}
