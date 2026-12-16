<?php
/**
 * EasyCart store settings for HST Medical (idempotent; run after import_easycart.php):
 *  - language strings in sentence case with clearer labels (EasyCart's own language data, as its admin
 *    language editor would save them)
 *  - checkout: Singapore first in country lists, company name field off
 *  - product descriptions: "what it is" + benefits only (How to use / Ingredients are theme tabs now)
 */
$_SERVER['HTTP_HOST'] = 'localhost:3974';
require __DIR__ . '/wordpress/wp-load.php';
global $wpdb;

/* ---- language ---- */
$lang = strtolower( get_option( 'ec_option_language' ) );
$data = json_decode( html_entity_decode( get_option( 'ec_option_language_data' ) ) );
$set  = array(
	'product_details' => array(
		'product_details_add_to_cart'     => 'Add to cart',
		'product_details_added_to_cart'   => 'Go to checkout',
		'product_details_model_number'    => 'Item code',
		'product_details_your_price'      => 'Total:',
		'product_details_out_of_stock'    => 'Out of stock',
		'product_details_inquire'         => 'Send enquiry',
		'product_details_reduced_price'   => 'You save',
		'product_details_backorder_button'=> 'Backorder',
		'product_details_sign_up_now'     => 'Sign up',
		'product_details_gift_card_from_name' => 'From',
	),
	'cart' => array(
		'cart_title'                   => 'Your cart',
		'cart_checkout_details_title'  => 'Delivery details',
		'cart_submit_payment_title'    => 'Payment',
		'your_cart_title'              => 'Your cart',
		'cart_item_update_button'      => 'Update',
		'cart_item_remove_button'      => 'Remove',
		'cart_return_to_store'         => 'Continue shopping',
	),
	'cart_shipping_method' => array( 'cart_shipping_method_continue_button' => 'Continue' ),
	'cart_totals' => array(
		'cart_totals_title'       => 'Order summary',
		'cart_totals_label'       => 'Order summary',
		'cart_totals_subtotal'    => 'Subtotal',
		'cart_totals_shipping'    => 'Delivery',
		'cart_totals_discounts'   => 'Discounts',
		'cart_totals_grand_total' => 'Total (GST incl.)',
	),
	// Singapore wording: postal code, not zip code
	'cart_billing_information'     => array( 'cart_billing_information_zip' => 'Postal code' ),
	'cart_shipping_information'    => array( 'cart_shipping_information_zip' => 'Postal code' ),
	'account_billing_information'  => array( 'account_billing_information_zip' => 'Postal code' ),
	'account_shipping_information' => array( 'account_shipping_information_zip' => 'Postal code' ),
	'cart_form_notices' => array(
		'cart_notice_billing_zip_code'  => 'Billing postal code',
		'cart_notice_shipping_zip_code' => 'Delivery postal code',
	),
	'ec_minicart_widget' => array( 'checkout_button_text' => 'Checkout' ),
	'cart_payment_information' => array(
		'cart_payment_information_review_order_button' => 'Review order',
		'cart_payment_information_submit_order_button' => 'Place order',
		'cart_payment_information_cancel_order_button' => 'Edit order',
		'cart_payment_information_order_notes_title'   => 'Order notes',
		'cart_payment_information_review_title'        => 'Review your order',
		'cart_payment_review_totals_title'             => 'Order total',
	),
);
$changed = 0;
foreach ( $set as $section => $vals ) {
	foreach ( $vals as $key => $val ) {
		if ( isset( $data->{$lang}->options->{$section}->options->{$key} ) ) {
			$data->{$lang}->options->{$section}->options->{$key}->value = $val;
			$changed++;
		} else {
			echo "  (not found) $section.$key\n";
		}
	}
}
// Any remaining ALL-CAPS button/heading text in the cart/checkout sections -> sentence case.
foreach ( array( 'cart', 'cart_login', 'cart_billing_information', 'cart_shipping_information', 'cart_contact_information', 'cart_shipping_method', 'cart_payment_information', 'cart_success', 'product_details' ) as $section ) {
	if ( empty( $data->{$lang}->options->{$section}->options ) ) {
		continue;
	}
	foreach ( $data->{$lang}->options->{$section}->options as $key => $o ) {
		if ( is_string( $o->value ) && preg_match( '/^[A-Z0-9 &\'\-\/:]{4,}$/', $o->value ) && preg_match( '/[A-Z]{3}/', $o->value ) && ! preg_match( '/^(GST|VAT|SKU|USD|SGD)\b/', $o->value ) ) {
			$o->value = ucfirst( strtolower( $o->value ) );
			$changed++;
		}
	}
}
// Title Case labels ("Cart Totals", "Apply Coupon") -> sentence case, keeping brand/acronym words.
$keep = array( 'PayPal', 'GST', 'SGD', 'ID', 'PIN', 'CVV', 'SKU', 'VAT', 'ZIP', 'Stripe', 'Square', 'Apple', 'Google', 'Pay' );
foreach ( array( 'cart', 'cart_login', 'cart_billing_information', 'cart_shipping_information', 'cart_contact_information', 'cart_shipping_method', 'cart_payment_information', 'cart_coupons', 'cart_estimate_shipping', 'cart_success', 'product_details', 'account_login', 'account_navigation' ) as $section ) {
	if ( empty( $data->{$lang}->options->{$section}->options ) ) {
		continue;
	}
	foreach ( $data->{$lang}->options->{$section}->options as $key => $o ) {
		if ( ! is_string( $o->value ) || ! preg_match( '/^[A-Z][a-z]+(?:,? [A-Z][a-z]*\.?)+[:*]?$/', $o->value ) ) {
			continue; // only short labels where every word is capitalised
		}
		$words = explode( ' ', $o->value );
		foreach ( $words as $i => $w ) {
			if ( $i > 0 && ! in_array( rtrim( $w, ',:*.' ), $keep, true ) ) {
				$words[ $i ] = strtolower( $w );
			}
		}
		$o->value = implode( ' ', $words );
		$changed++;
	}
}
update_option( 'ec_option_language_data', json_encode( $data ) );
echo "language strings updated: $changed\n";

/* ---- checkout ---- */
update_option( 'ec_option_enable_company_name', '0' );
update_option( 'ec_option_show_giftcards', '0' ); // HST does not sell gift cards; coupons stay on
update_option( 'ec_option_use_estimate_shipping', '0' ); // flat island-wide rates: no zip-code estimator needed
update_option( 'ec_option_default_country', 'SG' );
$wpdb->query( "UPDATE ec_country SET sort_order = 1000 WHERE iso2_cnt <> 'SG'" ); // phpcs:ignore
$wpdb->query( "UPDATE ec_country SET sort_order = 0 WHERE iso2_cnt = 'SG'" ); // phpcs:ignore
echo 'Singapore first in country lists; company name and gift cards off' . "\n";

/* ---- delivery: live hstmedical.com terms (free above S$30, S$1.99 for S$30 and below) ---- */
$wpdb->query( 'DELETE FROM ec_shippingrate WHERE is_price_based = 1 AND is_demo_item = 0' ); // phpcs:ignore
foreach ( array( array( 0, 1.99, 'Singapore delivery', 1 ), array( 30.01, 0, 'Free Singapore delivery (orders above S$30)', 2 ) ) as $r ) {
	$wpdb->insert( 'ec_shippingrate', array( 'is_price_based' => 1, 'trigger_rate' => $r[0], 'shipping_rate' => $r[1], 'shipping_label' => $r[2], 'shipping_order' => $r[3], 'zone_id' => 0, 'free_shipping_at' => -1 ) );
}
echo "delivery rates: S$1.99 up to S$30, free above\n";

/* ---- promotion running on the live store: S$20 off orders of S$80 and above (type 6 = order subtotal over price2 gets price1 off) ---- */
$wpdb->query( "DELETE FROM ec_promotion WHERE name LIKE 'S$20 off%'" ); // phpcs:ignore
$wpdb->insert( 'ec_promotion', array(
	'name'       => 'S$20 off storewide (spend S$80)',
	'type'       => 6,
	'start_date' => '2026-10-01 00:00:00',
	'end_date'   => '2026-12-31 23:59:59', // end date not stated on the live site: confirm with HST Medical
	'price1'     => 20,
	'price2'     => 79.99,
) );
wp_cache_delete( 'wpeasycart-promotions' );
echo "promotion: S$20 off at S$80+\n";
/* ---- card labels live in EasyCart's product Tag (Tag type + Tag text), so shop managers edit them on the product screen.
   Seeded from the live store's own labels (data/site.json "badges"); a label already set in EasyCart is left alone. ---- */
$site = json_decode( file_get_contents( WP_PLUGIN_DIR . '/hst-medical-core/data/site.json' ), true );
$tagged = 0;
foreach ( (array) $site['badges'] as $slug => $text ) {
	$post = get_page_by_path( $slug, OBJECT, 'ec_store' );
	if ( ! $post ) {
		continue;
	}
	$tagged += (int) $wpdb->query( $wpdb->prepare( // phpcs:ignore
		"UPDATE ec_product SET tag_type = 1, tag_text = %s, tag_bg_color = %s, tag_text_color = '#FFFFFF' WHERE post_id = %d AND ( tag_text IS NULL OR tag_text = '' )",
		$text, 'New' === $text ? '#1B2A4A' : '#C8175D', $post->ID
	) );
}
echo "product tags seeded: $tagged\n";
/* ---- descriptions: what it is + benefits (usage/ingredients/origin/caution live in the tabs) ---- */
$items = json_decode( file_get_contents( __DIR__ . '/_import/easycart_products.json' ), true )['products'];
$n     = 0;
foreach ( $items as $p ) {
	$desc = '<p>' . esc_html( $p['description'] ) . '</p>';
	if ( $p['benefits'] ) {
		$desc .= '<h3>Benefits</h3><ul><li>' . implode( '</li><li>', array_map( 'esc_html', $p['benefits'] ) ) . '</li></ul>';
	}
	$post = get_page_by_path( $p['slug'], OBJECT, 'ec_store' );
	if ( $post ) {
		$n += (int) $wpdb->update( 'ec_product', array( 'description' => $desc ), array( 'post_id' => $post->ID ) );
	}
}
wp_cache_flush();
echo "descriptions updated: $n\n";
