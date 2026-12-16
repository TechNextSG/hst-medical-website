<?php
$_SERVER['HTTP_HOST'] = 'localhost:3974';
require __DIR__ . '/wordpress/wp-load.php';
$lang = strtolower( get_option( 'ec_option_language' ) );
$data = get_option( 'ec_option_language_data' );
$data = is_string( $data ) ? json_decode( $data ) : $data;
echo "language: $lang; data type: " . gettype( $data ) . "\n";
$want = array( 'product_details' => array( 'product_details_add_to_cart', 'product_details_model_number', 'product_details_your_price', 'product_details_quantity' ),
	'cart' => array( 'cart_checkout', 'cart_continue_shopping', 'cart_remove' ) );
foreach ( $want as $sec => $keys ) {
	foreach ( $keys as $k ) {
		$v = isset( $data->{$lang}->options->{$sec}->options->{$k}->value ) ? $data->{$lang}->options->{$sec}->options->{$k}->value : '(missing)';
		echo "$sec.$k = $v\n";
	}
}
foreach ( $data->{$lang}->options as $sec => $o ) {
	foreach ( $o->options as $k => $v ) {
		if ( is_string( $v->value ) && $v->value !== '' && strtoupper( $v->value ) === $v->value && preg_match( '/[A-Z]{3}/', $v->value ) && in_array( $sec, array( 'product_details', 'cart', 'cart_process', 'cart_checkout_details', 'cart_payment_information', 'cart_shipping_method' ), true ) ) {
			echo "  CAPS $sec.$k = {$v->value}\n";
		}
	}
}
