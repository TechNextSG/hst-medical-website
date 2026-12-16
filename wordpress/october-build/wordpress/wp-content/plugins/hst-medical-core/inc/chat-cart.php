<?php
/**
 * Cart actions for the "Ask HST" chat: add a product (with its pack size) to the visitor's real WP EasyCart
 * cart, and read the cart summary. Mirrors EasyCart's own add-to-cart AJAX handler (wpeasycart.php
 * ec_ajax_add_to_cart): session first, then ec_db->add_to_cart() with the pack-size option item.
 * Payment is never handled here: the chat hands over to EasyCart's checkout page.
 *
 *   GET  /wp-json/hst/v1/cart        -> summary
 *   POST /wp-json/hst/v1/cart/add    { slug, pack (0-based pack index), qty (1-20) } -> summary
 *
 * Both require the X-HST-Nonce header (nonce action 'hst_chat_cart', printed by inc/finder.php).
 *
 * @package HST_Medical_Core
 */

defined( 'ABSPATH' ) || exit;

add_action( 'rest_api_init', function () {
	$auth = function ( WP_REST_Request $req ) {
		return (bool) wp_verify_nonce( $req->get_header( 'x_hst_nonce' ), 'hst_chat_cart' );
	};
	register_rest_route( 'hst/v1', '/cart', array(
		'methods'             => 'GET',
		'permission_callback' => $auth,
		'callback'            => function () {
			return hstc_chat_cart_ready() ? rest_ensure_response( hstc_chat_cart_summary() ) : new WP_Error( 'hst_cart_off', 'The store is not available right now.', array( 'status' => 503 ) );
		},
	) );
	register_rest_route( 'hst/v1', '/cart/add', array(
		'methods'             => 'POST',
		'permission_callback' => $auth,
		'callback'            => 'hstc_chat_cart_add',
		'args'                => array(
			'slug' => array( 'required' => true, 'sanitize_callback' => 'sanitize_title' ),
			'pack' => array( 'default' => 0, 'sanitize_callback' => 'absint' ),
			'qty'  => array( 'default' => 1, 'sanitize_callback' => 'absint' ),
		),
	) );
} );

/** EasyCart loaded and a cart session available? */
function hstc_chat_cart_ready() {
	if ( ! class_exists( 'ec_db' ) || ! class_exists( 'ec_cart' ) || ! function_exists( 'wpeasycart_session' ) ) {
		return false;
	}
	wpeasycart_session()->handle_session();
	return ! empty( $GLOBALS['ec_cart_data']->ec_cart_id );
}

function hstc_chat_cart_summary() {
	$cart  = new ec_cart( $GLOBALS['ec_cart_data']->ec_cart_id );
	$lines = array();
	foreach ( (array) $cart->cart as $item ) {
		$label = isset( $item->optionitem1_name ) ? (string) $item->optionitem1_name : ''; // ec_cartitem carries the chosen pack's name

		$lines[] = array(
			'title' => wp_strip_all_tags( $item->title ),
			'pack'  => $label,
			'qty'   => (int) $item->quantity,
			'total' => hst_money( (float) $item->unit_price * (int) $item->quantity ),
		);
	}
	$sub  = (float) $cart->subtotal;
	$free = hst_free_delivery_above(); // live terms: free above S$30, S$1.99 at S$30 and below
	return array(
		'items'     => (int) $cart->total_items,
		'subtotal'  => hst_money( $sub ),
		'sub_raw'   => $sub,
		'to_free'   => $sub > 0 && $sub <= $free ? hst_money( $free + 0.01 - $sub ) : '',
		'free_note' => sprintf( /* translators: 1: threshold, 2: fee */ __( 'Orders above %1$s ship free in Singapore; delivery is %2$s otherwise.', 'hst-medical-core' ), hst_money( $free ), hst_money( (float) hst_delivery( 'fee' ) ) ),
		'lines'     => $lines,
		'cart_url'  => hst_cart_url(),
		'checkout'  => function_exists( 'wpeasycart_links' ) ? wpeasycart_links()->get_cart_page( 'checkout_info' ) : hst_cart_url(),
	);
}

function hstc_chat_cart_add( WP_REST_Request $req ) {
	if ( ! hstc_chat_cart_ready() ) {
		return new WP_Error( 'hst_cart_off', 'The store is not available right now.', array( 'status' => 503 ) );
	}
	global $wpdb;
	$slug = $req['slug'];
	$qty  = max( 1, min( 20, (int) $req['qty'] ) );
	$post = get_page_by_path( $slug, OBJECT, 'ec_store' );
	$row  = $post ? $wpdb->get_row( $wpdb->prepare( 'SELECT product_id, price, catalog_mode, option_id_1, activate_in_store FROM ec_product WHERE post_id = %d', $post->ID ) ) : null;
	if ( ! $row || ! (int) $row->activate_in_store ) {
		return new WP_Error( 'hst_no_product', 'That product could not be found.', array( 'status' => 404 ) );
	}
	if ( (int) $row->catalog_mode || ! (float) $row->price ) {
		return new WP_Error( 'hst_price_on_request', 'This product is price on request and cannot be bought online.', array( 'status' => 409 ) );
	}
	$optionitem = 0;
	if ( (int) $row->option_id_1 ) {
		$items      = $wpdb->get_col( $wpdb->prepare( 'SELECT optionitem_id FROM ec_optionitem WHERE option_id = %d ORDER BY optionitem_order, optionitem_id', $row->option_id_1 ) );
		$pack       = min( (int) $req['pack'], max( 0, count( $items ) - 1 ) );
		$optionitem = isset( $items[ $pack ] ) ? (int) $items[ $pack ] : 0;
	}
	$db = new ec_db();
	$db->add_to_cart( (int) $row->product_id, $GLOBALS['ec_cart_data']->ec_cart_id, $qty, $optionitem, 0, 0, 0, 0, '', '', '', 0.00, false, 1 );
	wp_cache_flush();
	do_action( 'wpeasycart_cart_updated' );
	return rest_ensure_response( hstc_chat_cart_summary() );
}
