<?php
/*
Plugin Name: HST Medical Setup
Description: One-click setup for the HST Medical theme: creates the site pages, loads the 80 products into WP EasyCart, and sets Singapore dollars, Singapore delivery and the S$1.99 / free-above-S$30 shipping. Run it once from Tools > HST Medical setup, then deactivate and delete this plugin.
Version: 1.0.0
Requires at least: 6.0
Requires PHP: 7.4
*/
if (!defined('ABSPATH')) exit;

add_action('admin_menu', function () {
    add_management_page('HST Medical setup', 'HST Medical setup', 'manage_options', 'hst-medical-setup', 'hst_setup_page');
});

/* after activation, open the setup page */
register_activation_hook(__FILE__, function () { set_transient('hst_setup_redirect', 1, 60); });
add_action('admin_init', function () {
    if (get_transient('hst_setup_redirect')) {
        delete_transient('hst_setup_redirect');
        if (!isset($_GET['activate-multi'])) { wp_safe_redirect(admin_url('tools.php?page=hst-medical-setup')); exit; }
    }
});

function hst_setup_checks() {
    global $wpdb;
    $theme = get_stylesheet() === 'hst';
    $ec = defined('EC_PLUGIN_DIRECTORY');
    $products = $ec ? (int) $wpdb->get_var('SELECT COUNT(*) FROM ec_product') : 0;
    return [
        'theme' => $theme,
        'easycart' => $ec,
        'kb' => $theme && file_exists(get_template_directory() . '/assets/data/chat-kb.json'),
        'products' => $products,
        'front' => (int) get_option('page_on_front'),
    ];
}

function hst_setup_page() {
    if (!current_user_can('manage_options')) return;
    $log = null;
    if (isset($_POST['hst_run']) && check_admin_referer('hst_setup_run')) {
        $c = hst_setup_checks();
        if ($c['theme'] && $c['easycart'] && $c['kb']) {
            $log = array_merge(hst_setup_pages(), hst_setup_store());
        }
    }
    $c = hst_setup_checks();
    $ok = '<span style="color:#008a20;font-weight:600">Ready</span>';
    $no = function ($t) { return '<span style="color:#b32d2e;font-weight:600">' . $t . '</span>'; };
    echo '<div class="wrap"><h1>HST Medical setup</h1>';
    if ($log) {
        echo '<div class="notice notice-success"><p><strong>Setup finished.</strong> Open the <a href="' . esc_url(home_url('/')) . '" target="_blank">website</a> to check it. You can now deactivate and delete this plugin.</p><ul style="list-style:disc;margin-left:1.5em">';
        foreach ($log as $l) echo '<li>' . esc_html($l) . '</li>';
        echo '</ul></div>';
    }
    echo '<p>This sets up the HST Medical website in one step. It is safe to run again: pages and products are updated, never duplicated.</p>';
    echo '<table class="widefat striped" style="max-width:720px"><tbody>';
    echo '<tr><td>1. WP EasyCart plugin installed and active</td><td>' . ($c['easycart'] ? $ok : $no('Install it first') . ' <a href="' . esc_url(admin_url('plugin-install.php?s=wp-easycart&tab=search&type=term')) . '">Plugins &gt; Add New</a>') . '</td></tr>';
    echo '<tr><td>2. HST Medical theme active</td><td>' . ($c['theme'] ? $ok : $no('Activate it first') . ' <a href="' . esc_url(admin_url('themes.php')) . '">Appearance &gt; Themes</a>') . '</td></tr>';
    echo '<tr><td>Products in the store now</td><td>' . (int) $c['products'] . '</td></tr>';
    echo '</tbody></table>';
    if ($c['theme'] && $c['easycart'] && $c['kb']) {
        echo '<form method="post" style="margin-top:1.5em">';
        wp_nonce_field('hst_setup_run');
        echo '<p>Running setup will:</p><ul style="list-style:disc;margin-left:1.5em">'
            . '<li>create the website pages (home, shop, product pages, about, contact, health notes and more) and set the home page</li>'
            . '<li>load the products into WP EasyCart with their prices, brands, shelves and photos</li>'
            . '<li>set Singapore dollars, Singapore-only delivery, and delivery at S$1.99 (free above S$30)</li>'
            . '<li>turn on bank transfer / PayNow as the payment method until a card payment gateway is connected</li></ul>';
        echo '<p><button class="button button-primary button-hero" name="hst_run" value="1">Run setup</button></p></form>';
    }
    echo '</div>';
}

/* 1. pages: one WordPress page per theme page, same URL paths; static home page; pretty links */
function hst_setup_pages() {
    /* pretty links: set them on the live rewrite object too, or the rules flushed below are built for plain links
       and every unknown address falls through to the home page instead of "Page not found" */
    global $wp_rewrite;
    $wp_rewrite->set_permalink_structure('/%postname%/');
    $dir = get_template_directory() . '/pages';
    $paths = [];
    foreach (glob($dir . '/*.php') as $f) {
        $n = basename($f, '.php');
        if ($n === '_shell' || $n === '404') continue;
        $paths[] = $n === 'index' ? '' : str_replace('__', '/', $n);
    }
    usort($paths, function ($a, $b) { return substr_count($a, '/') - substr_count($b, '/') ?: strcmp($a, $b); });
    $made = 0; $kept = 0;
    foreach ($paths as $path) {
        if (get_page_by_path($path === '' ? 'home' : $path, OBJECT, 'page')) $kept++;
        if ($path === '') {
            $id = hst_setup_ensure('home', 'Home', $made);
            update_option('show_on_front', 'page');
            update_option('page_on_front', $id);
            continue;
        }
        hst_setup_ensure($path, hst_setup_title($dir . '/' . str_replace('/', '__', $path) . '.php', basename($path)), $made);
    }
    $wp_rewrite->init();
    flush_rewrite_rules();
    return ["Pages: $made created, $kept already there. Home page set."];
}
function hst_setup_title($file, $fallback) {
    $h = file_get_contents($file);
    if (preg_match('~<title>(.*?)</title>~s', $h, $m)) {
        $t = html_entity_decode(trim(preg_replace('~\s*[—|-]\s*HST Medical.*$~u', '', $m[1])), ENT_QUOTES, 'UTF-8');
        if ($t !== '') return $t;
    }
    return ucwords(str_replace('-', ' ', $fallback));
}
function hst_setup_ensure($path, $title, &$made) {
    $p = get_page_by_path($path, OBJECT, 'page');
    if ($p) return $p->ID;
    $parts = explode('/', $path);
    $slug = array_pop($parts);
    $parent = $parts ? hst_setup_ensure(implode('/', $parts), ucwords(str_replace('-', ' ', end($parts))), $made) : 0;
    $made++;
    return wp_insert_post(['post_type' => 'page', 'post_status' => 'publish', 'post_title' => $title, 'post_name' => $slug, 'post_parent' => $parent, 'post_content' => '']);
}

/* 2. store: products, brands, shelves, currency, Singapore delivery, shipping, cart page */
function hst_setup_store() {
    global $wpdb;
    $kb = json_decode(file_get_contents(get_template_directory() . '/assets/data/chat-kb.json'), true);
    $T = get_template_directory_uri() . '/';

    update_option('ec_option_currency', 'S$');
    update_option('ec_option_base_currency', 'SGD');

    $wpdb->query("UPDATE ec_setting SET shipping_method = 'price'");
    $wpdb->query('DELETE FROM ec_shippingrate WHERE is_price_based = 1');
    $wpdb->insert('ec_shippingrate', ['is_price_based' => 1, 'trigger_rate' => 30.01, 'shipping_rate' => 0, 'shipping_label' => 'Free delivery']);
    $wpdb->insert('ec_shippingrate', ['is_price_based' => 1, 'trigger_rate' => 0, 'shipping_rate' => 1.99, 'shipping_label' => 'Standard delivery']);

    update_option('ec_option_default_country', 'SG');
    $wpdb->query("UPDATE ec_country SET ship_to_active = CASE WHEN iso2_cnt = 'SG' THEN 1 ELSE 0 END");

    if (!get_option('hst_setup_payment_set')) {   /* only the first time: later changes in EasyCart > Settings > Payment are kept */
        update_option('ec_option_use_direct_deposit', '1');
        update_option('ec_option_direct_deposit_message', 'Pay by bank transfer or PayNow. We email the payment details with your order number, and send your order once payment is received.');
        update_option('hst_setup_payment_set', 1);
    }

    $cart = get_page_by_path('cart');
    if ($cart) {
        wp_update_post(['ID' => $cart->ID, 'post_content' => '[ec_cart]']);
        $old = (int) get_option('ec_option_cartpage');
        if ($old && $old !== $cart->ID && get_post($old) && strpos(get_post($old)->post_content, '[ec_cart]') !== false) wp_delete_post($old, true);
        update_option('ec_option_cartpage', $cart->ID);
    }

    $man = [];
    foreach ($kb['products'] as $p) {
        $b = trim(str_replace('®', '', $p['b']));
        if (isset($man[$b])) continue;
        $id = $wpdb->get_var($wpdb->prepare('SELECT manufacturer_id FROM ec_manufacturer WHERE name = %s', $b));
        if (!$id) { $wpdb->insert('ec_manufacturer', ['name' => $b]); $id = $wpdb->insert_id; }
        $man[$b] = (int) $id;
    }
    $cat = [];
    foreach ($kb['cats'] as $c) {
        $id = $wpdb->get_var($wpdb->prepare('SELECT category_id FROM ec_category WHERE category_name = %s', $c['n']));
        if (!$id) { $wpdb->insert('ec_category', ['category_name' => $c['n'], 'is_active' => 1, 'short_description' => $c['b'] ?? '']); $id = $wpdb->insert_id; }
        foreach ($c['slugs'] as $s) $cat[$s][] = (int) $id;
    }

    $made = 0; $updated = 0; $skipped = 0;
    foreach ($kb['products'] as $p) {
        $multi = count($p['v']) > 1;
        foreach ($p['v'] as $i => $v) {
            if (empty($v['p'])) { $skipped++; continue; }
            $sku = hst_sku($p, $i);
            $title = html_entity_decode($p['n'], ENT_QUOTES, 'UTF-8') . ($multi ? ' (' . $v['l'] . ')' : '');
            $row = [
                'activate_in_store' => 1, 'show_on_startup' => 1, 'title' => $title, 'model_number' => $sku,
                'manufacturer_id' => $man[trim(str_replace('®', '', $p['b']))], 'price' => (float) $v['p'], 'list_price' => 0,
                'description' => '<p>' . esc_html($p['d']) . '</p>', 'short_description' => esc_html($p['f']),
                'image1' => $T . $p['img'], 'is_shippable' => 1, 'is_taxable' => 0, 'weight' => 0.2,
                'show_stock_quantity' => 0, 'stock_quantity' => 0, 'use_optionitem_images' => 0,
            ];
            $pid = $wpdb->get_var($wpdb->prepare('SELECT product_id FROM ec_product WHERE model_number = %s', $sku));
            if ($pid) { $wpdb->update('ec_product', $row, ['product_id' => $pid]); $updated++; continue; }
            $post_id = wp_insert_post(['post_type' => 'ec_store', 'post_status' => 'publish', 'post_title' => $title,
                'post_name' => sanitize_title($title), 'post_content' => '[ec_store modelnumber="' . $sku . '"]', 'comment_status' => 'closed']);
            $row['post_id'] = $post_id;
            $wpdb->insert('ec_product', $row);
            $pid = $wpdb->insert_id;
            foreach ($cat[$p['id']] ?? [] as $cid) $wpdb->insert('ec_categoryitem', ['category_id' => $cid, 'product_id' => $pid]);
            $made++;
        }
    }
    if (class_exists('wp_easycart_cache')) wp_easycart_cache::cart_changed();
    return [
        'Products: ' . $made . ' added, ' . $updated . ' updated' . ($skipped ? ', ' . $skipped . ' pack sizes left out (price on request)' : '') . '.',
        'Brands: ' . count($man) . '. Shelves: ' . count($kb['cats']) . '.',
        'Store: Singapore dollars, Singapore delivery only, S$1.99 delivery (free above S$30).',
    ];
}
