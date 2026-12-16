<?php
// Router for PHP's built-in server: serve real files/dirs, send everything else to WordPress.
// Static text assets (css/js/svg/json/txt) are gzip-compressed with long cache headers, the way any
// production web server (Apache mod_deflate, Nginx gzip, LiteSpeed) serves them, so local performance
// tests are not distorted by the dev server's lack of compression. Other files are served as-is.
$root = __DIR__ . '/wordpress';
$path = urldecode( parse_url( $_SERVER['REQUEST_URI'], PHP_URL_PATH ) );
$file = $root . $path;

if ( $path !== '/' && is_file( $file ) ) {
	$types = array( 'css' => 'text/css', 'js' => 'application/javascript', 'svg' => 'image/svg+xml', 'json' => 'application/json', 'txt' => 'text/plain' );
	$ext   = strtolower( pathinfo( $file, PATHINFO_EXTENSION ) );
	if ( isset( $types[ $ext ] ) && false !== strpos( $_SERVER['HTTP_ACCEPT_ENCODING'] ?? '', 'gzip' ) ) {
		header( 'Content-Type: ' . $types[ $ext ] . '; charset=utf-8' );
		header( 'Content-Encoding: gzip' );
		header( 'Vary: Accept-Encoding' );
		header( 'Cache-Control: public, max-age=31536000' );
		echo gzencode( file_get_contents( $file ), 6 );
		return true;
	}
	return false;
}
if ( $path !== '/' && is_dir( $file ) ) {
	return false;
}
$_SERVER['SCRIPT_NAME']     = '/index.php';
$_SERVER['SCRIPT_FILENAME'] = $root . '/index.php';
chdir( $root );
ob_start( 'ob_gzhandler' ); // HTML compression, as on a production host
require $root . '/index.php';
