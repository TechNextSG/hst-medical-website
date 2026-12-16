<?php
// Runs the official Theme Check plugin against the hst-medical child theme from the CLI.
// Output: one line per finding, grouped by type (REQUIRED / WARNING / RECOMMENDED / INFO).
$_SERVER['HTTP_HOST'] = 'localhost:3974';
require __DIR__ . '/wordpress/wp-load.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/theme.php';
require_once WP_PLUGIN_DIR . '/theme-check/checkbase.php';

$theme = wp_get_theme( 'hst-medical' );
$pass  = run_themechecks_against_theme( $theme, 'hst-medical' );

global $themechecks;
$out = array();
foreach ( $themechecks as $check ) {
	foreach ( (array) $check->getError() as $e ) {
		$e = trim( html_entity_decode( wp_strip_all_tags( $e ) ) );
		if ( '' !== $e ) {
			$out[ $e ] = true;
		}
	}
}
$out = array_keys( $out );
sort( $out );
$counts = array();
foreach ( $out as $e ) {
	$type = preg_match( '/^(REQUIRED|WARNING|RECOMMENDED|INFO)/', $e, $m ) ? $m[1] : 'OTHER';
	$counts[ $type ] = ( $counts[ $type ] ?? 0 ) + 1;
	echo $e, "\n";
}
echo "\nRESULT: ", $pass ? 'PASS' : 'FAIL', ' ', json_encode( $counts ), "\n";
