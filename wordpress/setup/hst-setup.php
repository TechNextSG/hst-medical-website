<?php
/* One-off local setup: activate the HST theme, create one WordPress page per prototype page (same URL paths),
   set the static front page and pretty permalinks. Safe to run again: existing pages are kept. */
require __DIR__ . '/wp-load.php';
header('Content-Type: text/plain');
if (!current_user_can('manage_options') && php_sapi_name() !== 'cli' && empty($_GET['local'])) { exit('forbidden'); }

switch_theme('hst');
global $wp_rewrite;
$wp_rewrite->set_permalink_structure('/%postname%/');   /* on the live object too, so the flush below builds pretty rules */
update_option('blogname', 'HST Medical');
update_option('blogdescription', 'Remedies formulated by pharmacists and TCM physicians. Singapore since 1994.');

$dir = get_template_directory() . '/pages';
$paths = [];
foreach (glob($dir . '/*.php') as $f) {
    $n = basename($f, '.php');
    if ($n === '_shell' || $n === '404') continue;
    $paths[] = $n === 'index' ? '' : str_replace('__', '/', $n);
}
usort($paths, function ($a, $b) { return substr_count($a, '/') - substr_count($b, '/') ?: strcmp($a, $b); });

function hst_title_of($file, $fallback) {
    $h = file_get_contents($file);
    if (preg_match('~<title>(.*?)</title>~s', $h, $m)) {
        $t = html_entity_decode(trim(preg_replace('~\s*[—|-]\s*HST Medical.*$~u', '', $m[1])), ENT_QUOTES, 'UTF-8');
        if ($t !== '') return $t;
    }
    return ucwords(str_replace('-', ' ', $fallback));
}
function hst_ensure($path, $title) {
    $p = get_page_by_path($path, OBJECT, 'page');
    if ($p) return $p->ID;
    $parts = explode('/', $path);
    $slug = array_pop($parts);
    $parent = $parts ? hst_ensure(implode('/', $parts), ucwords(str_replace('-', ' ', end($parts)))) : 0;
    return wp_insert_post(['post_type' => 'page', 'post_status' => 'publish', 'post_title' => $title, 'post_name' => $slug, 'post_parent' => $parent, 'post_content' => '']);
}
$made = 0;
foreach ($paths as $path) {
    if ($path === '') {
        $id = hst_ensure('home', 'Home');
        update_option('show_on_front', 'page');
        update_option('page_on_front', $id);
        continue;
    }
    $file = $dir . '/' . str_replace('/', '__', $path) . '.php';
    hst_ensure($path, hst_title_of($file, basename($path)));
    $made++;
}
$wp_rewrite->init();
flush_rewrite_rules();
echo "theme: " . get_stylesheet() . "\npages: $made\nfront page: " . get_option('page_on_front') . "\n";
