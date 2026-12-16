<?php
// Re-runs each Theme Check check individually and names the ones whose check() returns false.
$_SERVER['HTTP_HOST'] = 'localhost:3974';
require __DIR__ . '/wordpress/wp-load.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once WP_PLUGIN_DIR . '/theme-check/checkbase.php';
$theme = wp_get_theme( 'hst-medical' );
$files = $theme->get_files( null, -1, true );
unset( $files[0] );
$php = $css = $other = array();
foreach ( $files as $f ) {
	if ( tc_is_php_file( $f ) ) {
		$php[ $f ] = tc_strip_comments( file_get_contents( $f ) );
	} elseif ( '.css' === strtolower( substr( $f, -4 ) ) ) {
		$css[ $f ] = file_get_contents( $f );
	} else {
		$other[ $f ] = file_get_contents( $f );
	}
}
global $themechecks, $theme_check_current_theme;
$theme_check_current_theme = $theme;
tc_adapt_checks_for_fse_themes( $php, $css, $other );
foreach ( $themechecks as $check ) {
	if ( is_callable( array( $check, 'set_context' ) ) ) {
		$check->set_context( array( 'theme' => $theme, 'slug' => 'hst-medical' ) );
	}
	if ( ! $check->check( $php, $css, $other ) ) {
		echo get_class( $check ), ': ', implode( ' | ', array_map( function ( $e ) { return mb_substr( wp_strip_all_tags( $e ), 0, 200 ); }, (array) $check->getError() ) ), "\n";
	}
}
echo "done\n";
