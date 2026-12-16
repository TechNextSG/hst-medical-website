<?php
/**
 * Plugin Name: HST local: skip update checks
 * Description: Local staging only (WP_ENVIRONMENT_TYPE = local). Skips the background update checks to
 * api.wordpress.org, which are very slow from this network and block the single-threaded local server.
 * Plugin and theme installs still work. Not for production.
 */

defined( 'ABSPATH' ) || exit;

if ( 'local' === wp_get_environment_type() ) {
	add_filter( 'pre_http_request', function ( $pre, $args, $url ) {
		if ( preg_match( '#^https?://api\.wordpress\.org/(core/version-check|plugins/update-check|themes/update-check|translations/|core/browse-happy|core/serve-happy)#', $url ) ) {
			return new WP_Error( 'hst_local_offline', 'Update checks are skipped on the local staging copy.' );
		}
		return $pre;
	}, 10, 3 );
}
