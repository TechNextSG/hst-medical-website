<?php
/**
 * 4G page-weight budget (RFP 2.4).
 *
 * WP EasyCart enqueues jQuery, jQuery UI, a carousel, dashicons, a Google Fonts request and ~34 KB of inline
 * CSS on every request. Those assets are kept only on pages that actually render the store: EasyCart's own
 * store / cart / account pages, its product posts, and any page whose content uses an [ec_*] shortcode.
 * Core block CSS is dropped everywhere because the site is Classic Editor only.
 *
 * @package HST_Medical_Core
 */

defined( 'ABSPATH' ) || exit;

/** Does the current request render EasyCart UI? Filterable for edge cases. */
function hstc_is_store_request() {
	static $is = null;
	if ( null !== $is ) {
		return $is;
	}
	$is = false;
	global $wp;
	if ( ( isset( $wp->query_vars['post_type'] ) && 'ec_store' === $wp->query_vars['post_type'] ) || is_singular( 'ec_store' ) ) {
		$is = true;
	} elseif ( is_page() ) {
		$id  = get_queried_object_id();
		$ec  = array_filter( array_map( 'intval', array( get_option( 'ec_option_storepage' ), get_option( 'ec_option_cartpage' ), get_option( 'ec_option_accountpage' ) ) ) );
		$is  = in_array( $id, $ec, true ) || false !== strpos( (string) get_post_field( 'post_content', $id ), '[ec_' );
	}
	return $is = (bool) apply_filters( 'hstc_is_store_request', $is );
}

add_action( 'wp_enqueue_scripts', function () {
	global $wp_scripts, $wp_styles;
	if ( ! hstc_is_store_request() ) {
		foreach ( array( $wp_scripts, $wp_styles ) as $deps ) {
			foreach ( (array) $deps->queue as $handle ) {
				$src = isset( $deps->registered[ $handle ] ) ? (string) $deps->registered[ $handle ]->src : '';
				if ( 0 === strpos( $handle, 'wpeasycart' ) || false !== strpos( $src, '/plugins/wp-easycart/' ) ) {
					$deps instanceof WP_Scripts ? wp_dequeue_script( $handle ) : wp_dequeue_style( $handle );
				}
			}
		}
		wp_dequeue_style( 'wpeasycart_gfont' );
		if ( ! is_user_logged_in() ) {
			wp_dequeue_style( 'dashicons' ); // admin bar needs it when logged in
		}
		foreach ( array( 'jquery-ui-core', 'jquery-ui-accordion', 'jquery-ui-datepicker' ) as $h ) {
			wp_dequeue_script( $h );
		}
	}
	if ( hstc_is_store_request() ) {
		// Store screens keep EasyCart's core JS/CSS but drop what this store does not use:
		// customer reviews are off, subscriptions only matter on the account page, and the
		// jQuery UI "smoothness" theme only styles date pickers (no date options are sold).
		wp_dequeue_script( 'wpeasycart_reviews_js' );
		wp_dequeue_style( 'wpeasycart_reviews_css' );
		if ( (int) get_option( 'ec_option_accountpage' ) !== get_queried_object_id() ) {
			wp_dequeue_script( 'wpeasycart_account_subscriptions_js' );
		}
		$styles = wp_styles();
		if ( isset( $styles->registered['wpeasycart_css'] ) ) {
			$styles->registered['wpeasycart_css']->deps = array_diff( $styles->registered['wpeasycart_css']->deps, array( 'jquery-ui' ) );
		}
		wp_dequeue_style( 'jquery-ui' );
	}	wp_dequeue_style( 'wpeasycart_gfont' ); // EasyCart's Lato/Monda/Open Sans request: the theme self-hosts Noto Sans
	wp_dequeue_style( 'wpeasycart_owl_carousel_css' );
	wp_dequeue_script( 'wpeasycart_owl_carousel_js' ); // no carousels (RFP)
	foreach ( array( 'wp-block-library', 'wp-block-library-theme', 'classic-theme-styles', 'global-styles', 'core-block-supports' ) as $h ) {
		wp_dequeue_style( $h );
	}
}, 999 );

// EasyCart's inline <style> block (ec_theme_head_data) and footer payload only where the store renders.
add_action( 'wp', function () {
	if ( ! hstc_is_store_request() ) {
		remove_action( 'wp_head', 'ec_theme_head_data' );
		remove_action( 'wp_footer', 'ec_footer_load' );
	}
} );

// jQuery stays only if something on the page still depends on it (EasyCart on store pages).
add_action( 'wp_print_scripts', function () {
	if ( is_admin() || hstc_is_store_request() ) {
		return;
	}
	$wp_scripts = wp_scripts();
	$needed     = false;
	foreach ( $wp_scripts->queue as $h ) {
		if ( 'jquery' !== $h && 'jquery-core' !== $h && 'jquery-migrate' !== $h && isset( $wp_scripts->registered[ $h ] ) && in_array( 'jquery', (array) $wp_scripts->registered[ $h ]->deps, true ) ) {
			$needed = true;
		}
	}
	if ( ! $needed && ! is_user_logged_in() ) {
		wp_dequeue_script( 'jquery' );
	}
}, 1 );

// Classic site: no global-styles / SVG duotone output, no emoji detector, lean <head>.
remove_action( 'wp_enqueue_scripts', 'wp_enqueue_global_styles' );
remove_action( 'wp_footer', 'wp_enqueue_global_styles', 1 );
remove_action( 'wp_body_open', 'wp_global_styles_render_svg_filters' );
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wlwmanifest_link' );

/* EasyCart prints product images without width/height (layout-shift risk, flagged by audits). On store
   screens, add the real pixel size of each local EasyCart image to the rendered content. */
add_filter( 'the_content', function ( $html ) {
	if ( ! hstc_is_store_request() || false === strpos( $html, 'wp-easycart-data/products/' ) ) {
		return $html;
	}
	return preg_replace_callback( '/<img\b(?![^>]*\swidth=)([^>]*\ssrc="([^"]*wp-easycart-data\/products\/[^"]+)"[^>]*)>/i', function ( $m ) {
		$rel  = strstr( $m[2], 'wp-easycart-data/products/' );
		$file = WP_PLUGIN_DIR . '/' . rawurldecode( strtok( $rel, '?' ) );
		$size = is_readable( $file ) ? @getimagesize( $file ) : false; // phpcs:ignore WordPress.PHP.NoSilencedErrors
		return $size ? '<img width="' . (int) $size[0] . '" height="' . (int) $size[1] . '"' . $m[1] . '>' : $m[0];
	}, $html );
}, 99 );
