<?php
// Sets a fresh local admin password and stores it in the env file (never printed).
$_SERVER['HTTP_HOST'] = 'localhost:3974';
require __DIR__ . '/wordpress/wp-load.php';
require_once ABSPATH . 'wp-admin/includes/plugin.php';
$envFile = getenv('USERPROFILE') . '\\.wp\\hst-local.env';
$u = get_user_by('login', 'claude-admin');
$pass = wp_generate_password(24, false);
wp_set_password($pass, $u->ID);
$lines = array_filter(file($envFile, FILE_IGNORE_NEW_LINES), fn($l) => !str_starts_with($l, 'WP_ADMIN_PASSWORD='));
$lines[] = 'WP_ADMIN_PASSWORD=' . $pass;
file_put_contents($envFile, implode("\n", $lines) . "\n");
echo 'easycart active: ' . (is_plugin_active('wp-easycart/wpeasycart.php') ? 'yes' : 'no') . "\n";
echo 'app passwords: ' . count(WP_Application_Passwords::get_user_application_passwords($u->ID)) . "\n";
