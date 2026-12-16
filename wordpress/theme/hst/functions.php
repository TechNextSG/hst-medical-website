<?php
/* HST Medical classic theme. Page markup lives in pages/*.php (built from the prototype by build_theme.py). */
add_action('after_setup_theme', function () {
    register_nav_menus(['primary' => 'Primary', 'footer' => 'Footer']);
    add_theme_support('post-thumbnails');
});
function hst_consts() {
    if (!defined('HST_T')) define('HST_T', get_template_directory_uri());
    if (!defined('HST_H')) define('HST_H', trailingslashit(home_url('/')));
}
add_action('init', 'hst_consts', 1);
/* Ask HST: tell the script where the site and its data live (otherwise it would resolve links inside the theme folder) */
add_action('wp_head', function () {
    hst_consts();
    $cfg = ['home' => HST_H, 'kb' => HST_T . '/assets/data/chat-kb.json', 'assets' => HST_T . '/assets/'];
    echo '<script>window.HST_CHAT=' . wp_json_encode($cfg) . ';</script>' . "\n";
}, 1);
/* the prototype documents carry their own <title>, meta and stylesheet links */
remove_action('wp_head', '_wp_render_title_tag', 1);
function hst_page_file($uri) {
    $f = get_template_directory() . '/pages/' . str_replace('/', '__', $uri) . '.php';
    return ($uri !== '' && file_exists($f)) ? $f : get_template_directory() . '/pages/_shell.php';
}

/* ---------- WP EasyCart bridge ---------- */
/* EasyCart model number for a product's pack: the catalogue item code, or HST-<slug>-<n> where the catalogue has none.
   hst-import.php uses the same rule, so the theme's Add buttons and EasyCart always agree. */
function hst_kb() {
    static $kb = null;
    if ($kb === null) $kb = json_decode(file_get_contents(get_template_directory() . '/assets/data/chat-kb.json'), true);
    return $kb;
}
function hst_sku($p, $i) {
    $c = trim((string) ($p['v'][$i]['c'] ?? ''));
    return $c !== '' ? $c : strtoupper('HST-' . $p['id'] . '-' . ($i + 1));
}
function hst_find_sku($slug, $variant) {
    foreach (hst_kb()['products'] as $p) {
        if ($p['id'] !== $slug) continue;
        foreach ($p['v'] as $i => $v) if ($variant === '' || $v['l'] === $variant) return hst_sku($p, $i);
    }
    return '';
}
/* Add to bag from the theme's buttons: resolve the pack to its EasyCart product, then hand over to EasyCart's own add-to-cart. */
function hst_ajax_add() {
    global $wpdb;
    $slug = sanitize_text_field(wp_unslash($_POST['id'] ?? ''));
    $variant = sanitize_text_field(wp_unslash($_POST['variant'] ?? ''));
    $sku = hst_find_sku($slug, $variant);
    $pid = $sku ? (int) $wpdb->get_var($wpdb->prepare('SELECT product_id FROM ec_product WHERE model_number = %s AND activate_in_store = 1', $sku)) : 0;
    if (!$pid || !function_exists('ec_ajax_add_to_cart')) wp_send_json([['added' => false, 'reason' => 'not-found']]);
    $_POST['product_id'] = $pid;
    $_POST['model_number'] = $sku;
    $_POST['quantity'] = max(1, min(99, (int) ($_POST['qty'] ?? 1)));
    $_POST['nonce'] = wp_create_nonce('wp-easycart-add-to-cart-' . $pid);
    ec_ajax_add_to_cart(); /* echoes EasyCart's JSON (items, total_items, total_price) and exits */
}
add_action('wp_ajax_hst_add', 'hst_ajax_add');
add_action('wp_ajax_nopriv_hst_add', 'hst_ajax_add');
/* bag count for the header and phone bar */
function hst_cart_count() {
    global $wpdb;
    if (!function_exists('wpeasycart_session') || empty($GLOBALS['ec_cart_data'])) return 0;
    return (int) $wpdb->get_var($wpdb->prepare('SELECT SUM(quantity) FROM ec_tempcart WHERE session_id = %s', $GLOBALS['ec_cart_data']->ec_cart_id));
}
add_action('wp_head', function () {
    echo '<script>window.HST_WP=' . wp_json_encode(['ajax' => admin_url('admin-ajax.php'), 'cart' => get_permalink((int) get_option('ec_option_cartpage')), 'count' => hst_cart_count()]) . ';</script>' . "\n";
}, 2);
/* EasyCart's own pages (store, cart, account) render inside the site shell, not the prototype's demo cart */
function hst_is_ec_page($id) {
    return in_array((int) $id, array_map('intval', [get_option('ec_option_storepage'), get_option('ec_option_cartpage'), get_option('ec_option_accountpage')]), true);
}
/* /checkout/ is EasyCart's checkout step on the cart page */
add_action('template_redirect', function () {
    if (is_page('checkout')) { wp_safe_redirect(add_query_arg('ec_page', 'checkout_info', get_permalink((int) get_option('ec_option_cartpage')))); exit; }
});

/* EasyCart look: after EasyCart's own CSS */
add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('hst-easycart', get_template_directory_uri() . '/easycart.css', [], wp_get_theme()->get('Version'));
}, 100);

/* the cart page's heading follows EasyCart's step: Your bag, Checkout, Order received */
add_filter('the_title', function ($t, $id = 0) {
    if (is_admin() || !in_the_loop() || (int) $id !== (int) get_option('ec_option_cartpage')) return $t;
    $p = isset($_GET['ec_page']) ? sanitize_key($_GET['ec_page']) : '';
    if ($p === 'checkout_success') return 'Thank you';
    if (strpos($p, 'checkout') === 0) return 'Checkout';
    return $t;
}, 10, 2);
add_filter('pre_get_document_title', function ($t) {
    $p = isset($_GET['ec_page']) ? sanitize_key($_GET['ec_page']) : '';
    return (is_page((int) get_option('ec_option_cartpage')) && strpos($p, 'checkout') === 0) ? 'Checkout – HST Medical' : $t;
});

/* EasyCart's links lead to the theme's pages: a cart line opens the product's own page, "Continue shopping" opens /shop/ */
function hst_product_url_by_post($post_id) {
    global $wpdb;
    $sku = $wpdb->get_var($wpdb->prepare('SELECT model_number FROM ec_product WHERE post_id = %d', (int) $post_id));
    if (!$sku) return '';
    foreach (hst_kb()['products'] as $p) foreach ($p['v'] as $i => $v) if (hst_sku($p, $i) === $sku) return home_url('/' . $p['url']);
    return '';
}
add_filter('post_type_link', function ($url, $post) {
    if ($post->post_type !== 'ec_store') return $url;
    $u = hst_product_url_by_post($post->ID);
    return $u ?: $url;
}, 20, 2);
add_action('template_redirect', function () {
    if (is_singular('ec_store')) { $u = hst_product_url_by_post(get_queried_object_id()); if ($u) { wp_safe_redirect($u, 301); exit; } }
    $store = (int) get_option('ec_option_storepage');
    if ($store && is_page($store) && empty($_GET)) { wp_safe_redirect(home_url('/shop/'), 302); exit; }
}, 5);

/* WordPress body classes that clash with the theme's own class names: .search is the theme's search box */
add_filter('body_class', function ($c) { return array_values(array_diff($c, ['search'])); });

/* The theme brings all its own CSS. WordPress's block-editor styles (global styles, block library) reset
   body padding to 0 (which hid the footer behind the phone bar) and add their own link and spacing rules: leave them out. */
add_action('wp_enqueue_scripts', function () {
    foreach (['global-styles', 'classic-theme-styles', 'wp-block-library', 'wp-block-library-theme', 'core-block-supports'] as $h) {
        wp_dequeue_style($h);
        wp_deregister_style($h);
    }
}, 100);
remove_action('wp_enqueue_scripts', 'wp_enqueue_global_styles');
remove_action('wp_footer', 'wp_enqueue_global_styles', 1);
remove_action('wp_body_open', 'wp_global_styles_render_svg_filters');

/* EasyCart wording in the site's voice; the empty bag uses the prototype's own empty-bag design */
function hst_empty_bag_html() {
    $h = esc_url(home_url('/'));
    return '<div class="empty bag-empty"><svg class="ic bag-empty-ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M5.5 8.5h13l-1 11.5h-11z"/><path d="M9 8.5V7a3 3 0 0 1 6 0v1.5"/></svg>'
        . '<b>Your bag is empty.</b><span>Start with what you need today.</span>'
        . '<span class="bag-empty-ctas"><a class="btn btn-stamp" href="' . $h . 'shop/pain-relief/">Pain relief</a><a class="btn btn-quiet" href="' . $h . 'shop/cough-cold-flu/">Cough and cold</a><a class="btn btn-quiet" href="' . $h . 'shop/">All products</a></span>'
        . '<small class="bag-empty-note">Free delivery in Singapore on orders above S$30.</small></div>';
}
add_filter('wp_easycart_language_text', function ($text, $section, $var) {
    if ($section !== 'cart') return $text;
    if ($var === 'cart_empty_cart') return hst_empty_bag_html();
    if ($var === 'cart_return_to_store') return 'Continue shopping';
    return $text;
}, 10, 3);
