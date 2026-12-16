<?php
/* Local test only: load the HST catalogue into WP EasyCart (one EasyCart product per pack size, as on hstmedical.com),
   brands as manufacturers, the 11 shelves as categories, S$ currency, and the store / cart / account pages.
   Re-running updates rows by model number instead of duplicating them. Delete this file after use. */
require __DIR__ . '/wp-load.php';
header('Content-Type: text/plain; charset=utf-8');
global $wpdb;

$kb = json_decode(file_get_contents(get_template_directory() . '/assets/data/chat-kb.json'), true);
$T = get_template_directory_uri() . '/';

/* store settings: Singapore dollars, prices already include GST */
update_option('ec_option_currency', 'S$');
update_option('ec_option_base_currency', 'SGD');

/* shipping, as on hstmedical.com: S$1.99 up to S$30, free above */
$wpdb->query("UPDATE ec_setting SET shipping_method = 'price'");
$wpdb->query('DELETE FROM ec_shippingrate WHERE is_price_based = 1');
$wpdb->insert('ec_shippingrate', ['is_price_based' => 1, 'trigger_rate' => 30.01, 'shipping_rate' => 0, 'shipping_label' => 'Free delivery']);
$wpdb->insert('ec_shippingrate', ['is_price_based' => 1, 'trigger_rate' => 0, 'shipping_rate' => 1.99, 'shipping_label' => 'Standard delivery']);

/* Singapore delivery only, as on hstmedical.com: Singapore preselected and the only ship-to country */
update_option('ec_option_default_country', 'SG');
$wpdb->query("UPDATE ec_country SET ship_to_active = CASE WHEN iso2_cnt = 'SG' THEN 1 ELSE 0 END");

/* payment, for local testing only: manual payment (bank transfer / PayNow instructions on the order).
   On the real site HST connects its own gateway (Stripe, PayPal or HitPay) in EasyCart > Settings > Payment. */
update_option('ec_option_use_direct_deposit', '1');
update_option('ec_option_direct_deposit_message', 'Pay by bank transfer or PayNow. We email the payment details with your order number, and send your order once payment is received.');

/* pages: the theme's existing /cart/ page becomes the EasyCart cart; store and account keep EasyCart's own pages */
$cart = get_page_by_path('cart');
if ($cart) {
    wp_update_post(['ID' => $cart->ID, 'post_content' => '[ec_cart]']);
    $old = (int) get_option('ec_option_cartpage');
    if ($old && $old !== $cart->ID && get_post($old) && strpos(get_post($old)->post_content, '[ec_cart]') !== false) wp_delete_post($old, true);
    update_option('ec_option_cartpage', $cart->ID);
}

/* brands */
$man = [];
foreach ($kb['products'] as $p) {
    $b = trim(str_replace('®', '', $p['b']));
    if (isset($man[$b])) continue;
    $id = $wpdb->get_var($wpdb->prepare('SELECT manufacturer_id FROM ec_manufacturer WHERE name = %s', $b));
    if (!$id) { $wpdb->insert('ec_manufacturer', ['name' => $b]); $id = $wpdb->insert_id; }
    $man[$b] = (int) $id;
}
/* shelves */
$cat = [];
foreach ($kb['cats'] as $c) {
    $id = $wpdb->get_var($wpdb->prepare('SELECT category_id FROM ec_category WHERE category_name = %s', $c['n']));
    if (!$id) { $wpdb->insert('ec_category', ['category_name' => $c['n'], 'is_active' => 1, 'short_description' => $c['b'] ?? '']); $id = $wpdb->insert_id; }
    foreach ($c['slugs'] as $s) $cat[$s][] = (int) $id;
}

$made = 0; $updated = 0; $skipped = [];
foreach ($kb['products'] as $p) {
    $multi = count($p['v']) > 1;
    foreach ($p['v'] as $i => $v) {
        $sku = hst_sku($p, $i);
        if (empty($v['p'])) { $skipped[] = $p['n'] . ' / ' . $v['l']; continue; }
        $title = html_entity_decode($p['n'], ENT_QUOTES, 'UTF-8') . ($multi ? ' (' . $v['l'] . ')' : '');
        $img = $T . $p['img'];
        $row = [
            'activate_in_store' => 1, 'show_on_startup' => 1, 'title' => $title, 'model_number' => $sku,
            'manufacturer_id' => $man[trim(str_replace('®', '', $p['b']))], 'price' => (float) $v['p'], 'list_price' => 0,
            'description' => '<p>' . esc_html($p['d']) . '</p>', 'short_description' => esc_html($p['f']),
            'image1' => $img, 'is_shippable' => 1, 'is_taxable' => 0, 'weight' => 0.2,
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
if (class_exists('wp_easycart_cache')) { wp_easycart_cache::cart_changed(); }
echo "manufacturers: " . count($man) . "\ncategories: " . count($kb['cats']) . "\nproducts made: $made, updated: $updated\n";
echo "skipped (price on request): " . count($skipped) . "\n" . implode("\n", $skipped) . "\n";
echo "store/cart/account pages: " . get_option('ec_option_storepage') . '/' . get_option('ec_option_cartpage') . '/' . get_option('ec_option_accountpage') . "\n";
