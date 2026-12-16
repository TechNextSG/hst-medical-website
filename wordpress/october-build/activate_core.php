<?php
$_SERVER['HTTP_HOST'] = 'localhost:3974';
require __DIR__ . '/wordpress/wp-load.php';
require_once ABSPATH . 'wp-admin/includes/plugin.php';
$r = activate_plugin( 'hst-medical-core/hst-medical-core.php' );
echo 'core plugin: ' . ( is_wp_error( $r ) ? $r->get_error_message() : 'active' ) . "\n";
update_option( 'default_comment_status', 'closed' );
update_option( 'default_ping_status', 'closed' );
global $wpdb;
$wpdb->query( "UPDATE {$wpdb->posts} SET comment_status='closed', ping_status='closed' WHERE post_type IN ('post','page')" );
flush_rewrite_rules();
echo "comments closed, rules flushed\n";
