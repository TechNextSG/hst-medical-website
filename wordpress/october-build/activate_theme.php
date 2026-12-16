<?php
// Activates the hst-medical child theme and applies the Reading/Privacy settings that REST cannot set.
$_SERVER['HTTP_HOST'] = 'localhost:3974';
require __DIR__ . '/wordpress/wp-load.php';
switch_theme( 'hst-medical' );
echo 'theme: ' . get_stylesheet() . ' (parent ' . get_template() . ")\n";
$ids = file_exists( __DIR__ . '/page_ids.json' ) ? json_decode( file_get_contents( __DIR__ . '/page_ids.json' ), true ) : array();
if ( $ids ) {
	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $ids['home'] );
	update_option( 'page_for_posts', $ids['blog'] );
	update_option( 'wp_page_for_privacy_policy', $ids['privacy'] );
	echo "front={$ids['home']} posts={$ids['blog']} privacy={$ids['privacy']}\n";
}
update_option( 'blogdescription', 'Pain relief, cough and cold remedies and health supplements from Singapore since 1994. Part of Kowa Pharmaceutical Asia.' );
flush_rewrite_rules();
echo "rewrite rules flushed\n";
