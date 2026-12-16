<?php
/**
 * WP EasyCart is the one place products are edited. This layer reads EasyCart's own tables and overlays them on
 * the catalogue file, so product cards, range pages, the home page, search and the chat assistant always show
 * what the shop manager set under WP EasyCart > Products:
 *
 *   EasyCart field                      -> used for
 *   Title                               -> product name
 *   Price, catalog mode                 -> price ("Enquire" when in catalog mode)
 *   Pack-size option items              -> pack sizes and their prices (same order the shop uses)
 *   Image 1                             -> product photo
 *   Short description ("For: ...")      -> the "for" line on cards
 *   Tag text (tag type set)             -> the label on cards ("Popular", "New")
 *   Category                            -> range (for products added in EasyCart later)
 *   Manufacturer                        -> brand line (for products added in EasyCart later)
 *   Activate in store (off)             -> hidden everywhere
 *
 * The catalogue file still supplies what EasyCart has no field for (how to use, ingredients, origin, Halal),
 * and is the fallback when EasyCart is not active.
 *
 * @package HST_Medical_Core
 */

defined( 'ABSPATH' ) || exit;

/** Image overrides by catalogue image id (set when the EasyCart photo differs from the catalogue's). */
function hst_image_overrides( $set = null ) {
	static $map = array();
	if ( is_array( $set ) ) {
		$map = $set;
	}
	return $map;
}

/** URL of an EasyCart Image 1 value (a file in wp-easycart-data/products/pics1/ or a full URL). */
function hst_ec_image_url( $value ) {
	$value = trim( (string) $value );
	if ( '' === $value ) {
		return '';
	}
	if ( preg_match( '#^https?://#i', $value ) ) {
		return $value;
	}
	return plugins_url( 'wp-easycart-data/products/pics1/' . rawurlencode( basename( $value ) ) );
}

add_filter( 'hst_catalogue', 'hst_catalogue_from_easycart', 5 );

function hst_catalogue_from_easycart( $data ) {
	global $wpdb;
	if ( ! class_exists( 'ec_db' ) && ! defined( 'EC_PLUGIN_DIRECTORY' ) ) {
		return $data; // EasyCart not active: keep the catalogue file
	}
	$shown = $wpdb->suppress_errors( true );
	// phpcs:disable WordPress.DB.DirectDatabaseQuery -- EasyCart's own tables, read-only, once per request
	$rows = $wpdb->get_results(
		"SELECT e.product_id, e.title, e.price, e.image1, e.activate_in_store, e.catalog_mode, e.short_description,
		        e.tag_type, e.tag_text, e.option_id_1, e.manufacturer_id, p.post_name AS slug
		   FROM ec_product e INNER JOIN {$wpdb->posts} p ON p.ID = e.post_id
		  WHERE e.is_demo_item = 0 ORDER BY e.product_id"
	);
	if ( ! $rows ) {
		$wpdb->suppress_errors( $shown );
		return $data;
	}
	$brands = array();
	foreach ( (array) $wpdb->get_results( 'SELECT manufacturer_id, name FROM ec_manufacturer' ) as $m ) {
		$brands[ (int) $m->manufacturer_id ] = $m->name;
	}
	$ec_cats = array();
	foreach ( (array) $wpdb->get_results( 'SELECT ci.product_id, c.category_name FROM ec_categoryitem ci INNER JOIN ec_category c ON c.category_id = ci.category_id' ) as $c ) {
		$ec_cats[ (int) $c->product_id ][] = $c->category_name;
	}
	$option_ids = array_filter( array_map( function ( $r ) {
		return (int) $r->option_id_1;
	}, $rows ) );
	$packs = array();
	if ( $option_ids ) {
		$in = implode( ',', array_map( 'intval', array_unique( $option_ids ) ) );
		foreach ( (array) $wpdb->get_results( "SELECT option_id, optionitem_name, optionitem_price, optionitem_model_number FROM ec_optionitem WHERE option_id IN ($in) ORDER BY option_id, optionitem_order, optionitem_id" ) as $i ) { // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- integers only
			$packs[ (int) $i->option_id ][] = $i;
		}
	}
	// phpcs:enable
	$wpdb->suppress_errors( $shown );

	$by_slug = array();
	foreach ( (array) $data['products'] as $p ) {
		$by_slug[ $p['slug'] ] = $p;
	}
	$cat_by_name = array();
	foreach ( (array) $data['categories'] as $cid => $c ) {
		$cat_by_name[ strtolower( html_entity_decode( $c['name'] ) ) ] = $cid;
	}

	$overrides = array();
	$products  = array();
	$order     = array_flip( array_keys( $by_slug ) );
	foreach ( $rows as $r ) {
		if ( ! (int) $r->activate_in_store ) {
			continue;
		}
		$slug = $r->slug;
		$base = isset( $by_slug[ $slug ] ) ? $by_slug[ $slug ] : array(
			'slug' => $slug, 'brand' => '', 'brand_label' => '', 'brand_class' => '', 'size' => '', 'tagline' => '', 'use' => '',
			'image' => 'ec' . (int) $r->product_id, 'focus' => false, 'description' => '', 'benefits' => array(), 'usage' => array(),
			'ingredients' => array(), 'country' => '', 'halal' => false, 'external' => false, 'category' => '',
		);
		$p          = $base;
		$p['name']  = wp_strip_all_tags( html_entity_decode( (string) $r->title ) );
		$p['price'] = (int) $r->catalog_mode ? null : round( (float) $r->price, 2 );
		$for        = trim( wp_strip_all_tags( html_entity_decode( (string) $r->short_description ) ) );
		$for        = trim( preg_replace( '/^for\s*:\s*/i', '', $for ) );
		if ( '' !== $for ) {
			$p['for'] = $for;
		} elseif ( ! isset( $p['for'] ) ) {
			$p['for'] = '';
		}
		// pack sizes exactly as the shop sells them
		$items = isset( $packs[ (int) $r->option_id_1 ] ) ? $packs[ (int) $r->option_id_1 ] : array();
		if ( $items && null !== $p['price'] ) {
			$p['variants'] = array();
			foreach ( $items as $i ) {
				$p['variants'][] = array( 'label' => $i->optionitem_name, 'price' => round( (float) $r->price + (float) $i->optionitem_price, 2 ), 'code' => $i->optionitem_model_number );
			}
		} else {
			$label         = ! empty( $base['variants'][0]['label'] ) ? $base['variants'][0]['label'] : __( 'Single pack', 'hst-medical-core' );
			$code          = ! empty( $base['variants'][0]['code'] ) ? $base['variants'][0]['code'] : '';
			$p['variants'] = array( array( 'label' => $label, 'price' => $p['price'], 'code' => $code ) );
		}
		// photo: EasyCart's Image 1 wins when it is not the catalogue's own packshot
		$img = basename( (string) $r->image1 );
		if ( '' !== $img && $img !== $p['image'] . '.webp' ) {
			$overrides[ $p['image'] ] = hst_ec_image_url( $r->image1 );
		}
		// label from EasyCart's product tag
		$p['badge'] = ( (int) $r->tag_type && '' !== trim( (string) $r->tag_text ) ) ? trim( wp_strip_all_tags( $r->tag_text ) ) : '';
		// products added in EasyCart: range and brand from EasyCart
		if ( ! $p['category'] && ! empty( $ec_cats[ (int) $r->product_id ] ) ) {
			foreach ( $ec_cats[ (int) $r->product_id ] as $name ) {
				$key = strtolower( html_entity_decode( $name ) );
				if ( isset( $cat_by_name[ $key ] ) ) {
					$p['category'] = $cat_by_name[ $key ];
					break;
				}
			}
		}
		if ( ! $p['brand_label'] && isset( $brands[ (int) $r->manufacturer_id ] ) ) {
			$p['brand_label'] = $brands[ (int) $r->manufacturer_id ];
			$p['brand']       = $brands[ (int) $r->manufacturer_id ];
		}
		$p['ec_product_id'] = (int) $r->product_id;
		$products[]         = $p;
	}
	// keep the catalogue's curated order; products new in EasyCart follow
	usort( $products, function ( $a, $b ) use ( $order ) {
		$x = isset( $order[ $a['slug'] ] ) ? $order[ $a['slug'] ] : PHP_INT_MAX - 100000 + $a['ec_product_id'];
		$y = isset( $order[ $b['slug'] ] ) ? $order[ $b['slug'] ] : PHP_INT_MAX - 100000 + $b['ec_product_id'];
		return $x <=> $y;
	} );
	$products         = array_values( array_filter( $products, function ( $p ) {
		return '' !== $p['category']; // a product needs a range to be listed
	} ) );
	$data['products'] = $products;
	$data['source']   = 'easycart';
	hst_image_overrides( $overrides );
	return $data;
}

/** Short fingerprint of what customers see (names, prices, photos, labels): busts the chat assistant's cache when the shop changes. */
function hst_catalogue_version() {
	$c = hst_catalogue();
	$s = '';
	foreach ( $c['products'] as $p ) {
		$s .= $p['slug'] . '|' . $p['name'] . '|' . $p['price'] . '|' . ( isset( $p['badge'] ) ? $p['badge'] : '' ) . '|' . $p['for'] . '|' . count( $p['variants'] ) . ';';
	}
	return substr( md5( $s . wp_json_encode( hst_image_overrides() ) ), 0, 10 );
}
