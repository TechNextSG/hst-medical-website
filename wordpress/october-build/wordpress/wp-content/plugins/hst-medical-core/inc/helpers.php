<?php
/**
 * Helpers shared with the hst-medical theme. Each is guarded so the theme can define the same fallback.
 *
 * @package HST_Medical_Core
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'hst_url' ) ) {
	/** Site URL for a path, e.g. hst_url( 'shop/pain-relief/' ). */
	function hst_url( $path = '' ) {
		return home_url( '/' . ltrim( $path, '/' ) );
	}
}

if ( ! function_exists( 'hst_money' ) ) {
	function hst_money( $v ) {
		return $v ? sprintf( 'S$%.2f', $v ) : __( 'Price on request', 'hst-medical-core' );
	}
}

/* Brand head tags (plugin territory): theme colour + favicon fallback when no Site Icon is set. */
add_action( 'wp_head', function () {
	echo '<meta name="theme-color" content="#1b2a4a">' . "\n";
	if ( ! has_site_icon() ) {
		echo '<link rel="icon" type="image/svg+xml" href="' . esc_url( HSTC_URI . '/assets/img/favicon.svg' ) . '">' . "\n";
	}
}, 2 );
