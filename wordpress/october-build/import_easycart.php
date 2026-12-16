<?php
/**
 * Import the 51-product HST catalogue into WP EasyCart, the way EasyCart's own admin writes it
 * (admin/inc/wp_easycart_admin_products.php save_new_quick_product / save_product_details_basic):
 *  - Store (/store/, [ec_store]), Cart (/cart/, [ec_cart]), Account (/account/, [ec_account]) pages + options
 *  - SGD currency, Singapore default country
 *  - manufacturers = brands; ec_category = the 11 ranges (data only, no public category posts: the theme's
 *    /shop/<range>/ pages are the category pages, so no duplicate URLs)
 *  - per product: ec_store post (post_name = catalogue slug -> /store/<slug>/), ec_product row, packshot in
 *    wp-easycart-data/products/pics1/, a basic-combo "Pack size" option with +/- price per pack and the item code
 * Idempotent: removes what a previous run created (tracked by post meta _hst_import) before importing.
 * Prices are GST-inclusive as on the live store; tax and shipping rules are configured separately.
 */
$_SERVER['HTTP_HOST'] = 'localhost:3974';
require __DIR__ . '/wordpress/wp-load.php';
global $wpdb;

$data = json_decode( file_get_contents( __DIR__ . '/_import/easycart_products.json' ), true );
$src  = WP_PLUGIN_DIR . '/hst-medical-core/assets/img/products/';
$pics = WP_PLUGIN_DIR . '/wp-easycart-data/products/pics1/';
wp_mkdir_p( $pics );

/* ---- clean a previous run ---- */
$old = $wpdb->get_col( "SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key = '_hst_import'" );
foreach ( $old as $pid ) {
	wp_delete_post( (int) $pid, true );
}
foreach ( array( 'ec_optionitem', 'ec_option', 'ec_categoryitem', 'ec_category', 'ec_product', 'ec_manufacturer' ) as $t ) {
	$wpdb->query( "DELETE FROM {$t}" ); // phpcs:ignore
}

/* ---- pages ---- */
$pages = array(
	'store'   => array( 'Store', '[ec_store]', 'ec_option_storepage' ),
	'cart'    => array( 'Cart', '[ec_cart]', 'ec_option_cartpage' ),
	'account' => array( 'Account', '[ec_account]', 'ec_option_accountpage' ),
);
foreach ( $pages as $slug => $p ) {
	$page = get_page_by_path( $slug );
	$id   = $page ? $page->ID : wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => $p[0], 'post_name' => $slug, 'post_content' => $p[1], 'comment_status' => 'closed' ) );
	update_post_meta( $id, '_wp_page_template', 'page-templates/easycart.php' );
	update_option( $p[2], $id );
	echo "page /$slug/ id=$id\n";
}

/* ---- store settings ---- */
foreach ( array(
	'ec_option_base_currency'               => 'SGD',
	'ec_option_currency'                    => 'S$',
	'ec_option_currency_symbol_location'    => '1',
	'ec_option_currency_decimal_symbol'     => '.',
	'ec_option_currency_decimal_places'     => '2',
	'ec_option_currency_thousands_seperator' => ',',
	'ec_option_show_currency_code'          => '0',
	'ec_option_default_country'             => 'SG',
) as $k => $v ) {
	update_option( $k, $v );
}

/* ---- manufacturers (brands) ---- */
$brands = array();
foreach ( $data['products'] as $p ) {
	$b = trim( str_replace( '®', '', $p['brand'] ) );
	if ( ! isset( $brands[ $b ] ) ) {
		$wpdb->insert( 'ec_manufacturer', array( 'name' => $b, 'post_id' => 0 ) );
		$brands[ $b ] = (int) $wpdb->insert_id;
	}
}
update_option( 'ec_option_default_manufacturer', reset( $brands ) );

/* ---- categories (ranges) ---- */
$cats = array();
foreach ( $data['categories'] as $i => $c ) {
	$wpdb->insert( 'ec_category', array( 'is_active' => 1, 'category_name' => $c['name'], 'post_id' => 0, 'parent_id' => 0, 'short_description' => $c['blurb'], 'image' => '', 'featured_category' => 0, 'priority' => 100 - $i ) );
	$cats[ $c['id'] ] = (int) $wpdb->insert_id;
}

/* ---- products ---- */
$store_link = trailingslashit( get_permalink( get_option( 'ec_option_storepage' ) ) );
$used_models = array();
$n = 0;
$opts = 0;
foreach ( $data['products'] as $i => $p ) {
	$v0    = $p['variants'][0];
	$base  = (float) $v0['price'];
	$model = $v0['code'] ? $v0['code'] : strtoupper( substr( preg_replace( '/[^a-z0-9]/', '', $p['slug'] ), 0, 12 ) );
	while ( isset( $used_models[ $model ] ) ) {
		$model .= '-' . ( $i + 1 );
	}
	$used_models[ $model ] = true;

	$li = function ( $items ) {
		return $items ? '<ul><li>' . implode( '</li><li>', array_map( 'esc_html', $items ) ) . '</li></ul>' : '';
	};
	$desc  = '<p>' . esc_html( $p['description'] ) . '</p>';
	$desc .= $p['benefits'] ? '<h3>Benefits</h3>' . $li( $p['benefits'] ) : '';
	$desc .= '<h3>How to use</h3>' . ( $p['usage'] ? $li( $p['usage'] ) : '<p>Use as directed on the label.</p>' );
	$desc .= '<h3>Active ingredients</h3>' . ( $p['ingredients'] ? $li( $p['ingredients'] ) : '<p>See the pack for the full ingredient list.</p>' );
	$desc .= '<p><strong>Origin:</strong> ' . esc_html( $p['country'] ? $p['country'] : 'See pack' ) . ( $p['halal'] ? ' · Halal certified (Malaysia)' : '' ) . '</p>';
	$desc .= '<p class="caution">Always read the label and follow directions for use. ' . ( $p['external']
		? 'External use only. Not for broken skin; ask a pharmacist before use in pregnancy or for young children.'
		: 'A health supplement or herbal remedy, not a substitute for medical care. Ask a pharmacist if symptoms persist.' ) . '</p>';

	// 1. the ec_store post (EasyCart's permalink object): /store/<slug>/
	$post_id = wp_insert_post( array(
		'post_type'      => 'ec_store',
		'post_status'    => 'publish',
		'post_title'     => wp_strip_all_tags( $p['name'] ),
		'post_name'      => $p['slug'],
		'post_content'   => '[ec_store modelnumber="' . $model . '"]',
		'comment_status' => 'closed',
		'ping_status'    => 'closed',
	) );
	wp_set_post_tags( $post_id, array( 'product' ) );

	// 2. image
	$img = $p['image'] . '.webp';
	if ( is_readable( $src . $img ) ) {
		copy( $src . $img, $pics . $img );
	}

	// 3. pack-size option (basic combo: +/- on the base price; carries each pack's item code)
	$option_id = 0;
	if ( count( $p['variants'] ) > 1 && $base ) {
		$wpdb->insert( 'ec_option', array( 'option_name' => 'Pack size: ' . wp_strip_all_tags( $p['name'] ), 'option_label' => 'Pack size', 'option_type' => 'basic-combo', 'option_required' => 1, 'option_error_text' => 'Please choose a pack size.', 'option_meta' => '' ) );
		$option_id = (int) $wpdb->insert_id;
		foreach ( $p['variants'] as $k => $v ) {
			$delta = $v['price'] ? round( (float) $v['price'] - $base, 2 ) : 0;
			$wpdb->insert( 'ec_optionitem', array(
				'option_id'                     => $option_id,
				'optionitem_name'               => $v['label'],
				'optionitem_price'              => $delta,
				'optionitem_price_onetime'      => 0,
				'optionitem_price_override'     => -1,
				'optionitem_price_multiplier'   => 0,
				'optionitem_weight'             => 0,
				'optionitem_order'              => $k + 1,
				'optionitem_model_number'       => (string) $v['code'],
				'optionitem_initially_selected' => 0 === $k ? 1 : 0,
			) );
		}
		$opts++;
	}

	// 4. the product row
	$brand = trim( str_replace( '®', '', $p['brand'] ) );
	$row   = array(
		'model_number'            => $model,
		'post_id'                 => $post_id,
		'activate_in_store'       => 1,
		'show_on_startup'         => 1,
		'title'                   => wp_strip_all_tags( $p['name'] ),
		'description'             => $desc,
		'short_description'       => 'For: ' . $p['for'],
		'seo_description'         => mb_substr( $p['tagline'] . '. ' . $p['description'], 0, 155 ),
		'price'                   => $base,
		'list_price'              => 0,
		'manufacturer_id'         => $brands[ $brand ],
		'image1'                  => $img,
		'option_id_1'             => $option_id,
		'option_id_2'             => 0,
		'option_id_3'             => 0,
		'option_id_4'             => 0,
		'option_id_5'             => 0,
		'use_advanced_optionset'  => 0,
		'use_both_option_types'   => 1,
		'is_shippable'            => 1,
		'is_taxable'              => 0,
		'vat_rate'                => 0,
		'weight'                  => 0.2,
		'stock_quantity'          => 0,
		'show_stock_quantity'     => 0,
		'use_customer_reviews'    => 0,
		'use_optionitem_images'   => 0,
		'use_optionitem_quantity_tracking' => 0,
		'catalog_mode'            => $base ? 0 : 1,
		'catalog_mode_phrase'     => $base ? '' : 'Price on request: please contact us or ask at your pharmacy.',
		'added_to_db_date'        => current_time( 'mysql' ),
		'sort_position'           => $i + 1,
	);
	$wpdb->insert( 'ec_product', $row );
	$product_id = (int) $wpdb->insert_id;
	if ( ! $product_id ) {
		echo 'FAILED ', $p['slug'], ': ', $wpdb->last_error, "\n";
		continue;
	}
	$wpdb->insert( 'ec_categoryitem', array( 'category_id' => $cats[ $p['category'] ], 'product_id' => $product_id ) );
	update_post_meta( $post_id, '_wpec_entity_type', 'product' );
	update_post_meta( $post_id, '_wpec_entity_id', $product_id );
	update_post_meta( $post_id, '_hst_import', $p['slug'] );
	do_action( 'wpeasycart_product_added', $product_id, $model );
	$n++;
}
flush_rewrite_rules();
echo "imported $n products, $opts pack-size option sets, " . count( $cats ) . ' categories, ' . count( $brands ) . " brands\n";
echo 'sample URL: ', get_permalink( $wpdb->get_var( "SELECT post_id FROM ec_product WHERE model_number = '410323'" ) ), "\n";
