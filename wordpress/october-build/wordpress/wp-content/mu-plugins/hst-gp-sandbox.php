<?php
/**
 * Sandbox for the HST GeneratePress handover (~/ClaudeWork/hst-gp-refresh). Inert unless switched on.
 *
 * CLI: tools/gp_css.php defines HST_GP_SANDBOX and fills $GLOBALS['hst_gp_options'] / ['hst_gp_mods'].
 * Web: visit any page with ?hstgp=1 (sets a cookie; ?hstgp=0 clears it) to see this local site as plain
 *      GeneratePress + WP EasyCart only, with the live baseline settings, the two v2.2 merge files
 *      (dist/hst-gp-1-global-colors.json, dist/hst-gp-2-typography.json) applied as GP Premium merges them,
 *      and dist/hst-refresh.css as Additional CSS. Used to test the cart and checkout styling.
 */
$hst_gp_root = 'C:/Users/leuss/ClaudeWork/hst-gp-refresh-v22'; // v2.2 (merge imports); v2.1 was ~/ClaudeWork/hst-gp-refresh

if ( ! defined( 'HST_GP_SANDBOX' ) && isset( $_SERVER['REQUEST_URI'] ) && 'cli' !== PHP_SAPI ) {
	if ( isset( $_GET['hstgp'] ) ) {
		$hst_on = '1' === $_GET['hstgp'];
		setcookie( 'hstgp', $hst_on ? '1' : '', $hst_on ? 0 : 1, '/' );
		$_COOKIE['hstgp'] = $hst_on ? '1' : '';
	}
	if ( ! empty( $_COOKIE['hstgp'] ) ) {
		define( 'HST_GP_SANDBOX', 'web' );
		$hst_base = json_decode( file_get_contents( $hst_gp_root . '/json/live-baseline.json' ), true );
		$hst_opts = (array) $hst_base['options'];
		$hst_colors = json_decode( file_get_contents( $hst_gp_root . '/dist/hst-gp-1-global-colors.json' ), true );
		$hst_type   = json_decode( file_get_contents( $hst_gp_root . '/dist/hst-gp-2-typography.json' ), true );
		$hst_opts['generate_settings']['global_colors'] = $hst_colors['global-colors'];
		$hst_opts['generate_settings']['typography']    = $hst_type['typography'];
		$GLOBALS['hst_gp_options'] = $hst_opts;
		$GLOBALS['hst_gp_mods']    = (array) ( $hst_base['mods'] ?? array() );
		add_filter( 'wp_get_custom_css', function () use ( $hst_gp_root ) {
			return file_get_contents( $hst_gp_root . '/dist/hst-refresh.css' );
		}, 99 );
		// stand-in for the GP Premium Hook Element: the homepage block after the header on the front page,
		// with live EasyCart product IDs mapped to this local copy's IDs (same model numbers)
		add_action( 'generate_after_header', function () use ( $hst_gp_root ) {
			// the 12 Oct 2026 slim package has no homepage Hook Element: show it only with ?hsthome=1
			if ( empty( $_GET['hsthome'] ) || ! is_front_page() || ! file_exists( $hst_gp_root . '/dist/hst-home.html' ) ) {
				return;
			}
			$map  = array( '16' => '1', '28' => '7', '29' => '43', '27' => '44', '24' => '46', '11' => '40', '31' => '8', '39' => '35' );
			$html = file_get_contents( $hst_gp_root . '/dist/hst-home.html' );
			$html = preg_replace_callback( '/productid="([^"]+)"/', function ( $m ) use ( $map ) {
				return 'productid="' . implode( ',', array_map( function ( $id ) use ( $map ) { return $map[ $id ] ?? $id; }, explode( ',', $m[1] ) ) ) . '"';
			}, $html );
			$html = str_replace( '/wp-content/uploads/hst-refresh/', 'http://localhost:8794/graphics/hst-refresh/', $html );
			echo do_shortcode( $html ); // phpcs:ignore
		} );
	}
}

if ( ! defined( 'HST_GP_SANDBOX' ) ) {
	return;
}
add_filter( 'option_active_plugins', function ( $plugins ) {
	return 'web' === HST_GP_SANDBOX ? array_values( array_intersect( (array) $plugins, array( 'wp-easycart/wpeasycart.php' ) ) ) : array();
}, 99 );
add_filter( 'template', function () { return 'generatepress'; }, 99 );
add_filter( 'stylesheet', function () { return 'generatepress'; }, 99 );
add_filter( 'generate_dynamic_css_skip_cache', '__return_true' );
foreach ( (array) $GLOBALS['hst_gp_options'] as $hst_key => $hst_val ) {
	add_filter( "pre_option_{$hst_key}", function () use ( $hst_val ) { return $hst_val; }, 99 );
}
foreach ( (array) $GLOBALS['hst_gp_mods'] as $hst_key => $hst_val ) {
	add_filter( "theme_mod_{$hst_key}", function () use ( $hst_val ) { return $hst_val; }, 99 );
}
// live GP Premium Menu Plus sets the mobile menu breakpoint to 800px (live generate-style-inline-css: @media (max-width:800px))
add_filter( 'generate_mobile_menu_media_query', function () { return '(max-width:800px)'; }, 99 );
