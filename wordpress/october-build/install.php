<?php
// One-shot local install: core install, theme + plugins, pretty permalinks, Application Password.
// Writes credentials to C:\Users\leuss\.wp\hst-local.env (never printed).
$_SERVER['HTTP_HOST'] = 'localhost:3974';
$_SERVER['REQUEST_URI'] = '/';
define('WP_INSTALLING', true);
require __DIR__ . '/wordpress/wp-load.php';
require_once ABSPATH . 'wp-admin/includes/upgrade.php';
require_once ABSPATH . 'wp-admin/includes/plugin.php';

$user = 'claude-admin';
$envFile = getenv('USERPROFILE') . '\\.wp\\hst-local.env';

if (!is_blog_installed()) {
    $pass = wp_generate_password(24, false);
    wp_install('HST Medical (local)', $user, 'dev@localhost.test', false, '', $pass);
    echo "installed\n";
} else {
    echo "already installed\n";
    $pass = null;
}

update_option('permalink_structure', '/%postname%/');
update_option('blog_public', '0');
switch_theme('generatepress');
foreach (['wp-easycart/wpeasycart.php'] as $p) {
    if (file_exists(WP_PLUGIN_DIR . '/' . $p) && !is_plugin_active($p)) {
        $r = activate_plugin($p);
        echo $p . ': ' . (is_wp_error($r) ? $r->get_error_message() : 'active') . "\n";
    }
}
flush_rewrite_rules();

$u = get_user_by('login', $user);
// Local dev host is plain http: allow Application Passwords there.
add_filter('wp_is_application_passwords_available', '__return_true');
foreach (WP_Application_Passwords::get_user_application_passwords($u->ID) as $item) {
    if ($item['name'] === 'Claude') {
        WP_Application_Passwords::delete_application_password($u->ID, $item['uuid']);
    }
}
[$appPass] = WP_Application_Passwords::create_new_application_password($u->ID, ['name' => 'Claude']);

if (!is_dir(dirname($envFile))) {
    mkdir(dirname($envFile), 0700, true);
}
$lines = [
    'WP_URL=http://localhost:3974',
    'WP_USER=' . $user,
    'WP_APP_PASSWORD=' . $appPass,
];
if ($pass) {
    $lines[] = 'WP_ADMIN_PASSWORD=' . $pass;
} elseif (file_exists($envFile)) {
    foreach (file($envFile, FILE_IGNORE_NEW_LINES) as $l) {
        if (str_starts_with($l, 'WP_ADMIN_PASSWORD=')) $lines[] = $l;
    }
}
file_put_contents($envFile, implode("\n", $lines) . "\n");
echo "theme: " . get_stylesheet() . "\ncredentials -> $envFile\n";
