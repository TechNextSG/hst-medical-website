<?php
/**
 * WP EasyCart product page additions, through EasyCart's own action hooks (no template forking):
 * pack-size tiles, delivery/GST assurance row, "How to use" + "Ingredients" tabs, "Also in this range",
 * and a sticky add-to-cart bar for phones. Data comes from the HST Medical Core plugin; every block is
 * skipped when that plugin is off. Behaviour lives in assets/js/easycart.js (progressive enhancement:
 * without JS, EasyCart's own pack-size select and button still work).
 *
 * @package HST_Medical
 */

defined( 'ABSPATH' ) || exit;

/** Catalogue entry for an EasyCart product id, or null. */
function hst_ec_catalogue_product( $product_id ) {
	if ( ! function_exists( 'hst_ec_post_id' ) || ! function_exists( 'hst_product_for_post' ) ) {
		return null;
	}
	$post_id = hst_ec_post_id( $product_id );
	return $post_id ? hst_product_for_post( $post_id ) : null;
}

/* Pack-size tiles, shown above EasyCart's option select (which they drive and which stays as the no-JS fallback). */
add_action( 'wp_easycart_product_details_after_description', function ( $product_id ) {
	if ( ! function_exists( 'hst_ec_packs' ) ) {
		return;
	}
	$packs = hst_ec_packs( $product_id );
	if ( count( $packs ) < 2 ) {
		return;
	}
	// Pack photo per tile (live store photos, matched to the pack by price; data/site.json pack_images).
	$cp     = hst_ec_catalogue_product( $product_id );
	$pimgs  = ( $cp && function_exists( 'hst_site' ) ) ? (array) ( hst_site( 'pack_images' )[ $cp['slug'] ] ?? array() ) : array();
	$img_of = function ( $price ) use ( $cp, $pimgs ) {
		foreach ( (array) ( $cp['variants'] ?? array() ) as $n => $v ) {
			if ( isset( $pimgs[ (string) $n ] ) && abs( (float) $v['price'] - (float) $price ) < 0.006 ) {
				return HSTC_URI . '/assets/img/products/' . $pimgs[ (string) $n ];
			}
		}
		return '';
	};
	echo '<fieldset class="hst-packs" data-product="' . (int) $product_id . '"><legend>' . esc_html__( 'Choose a pack size', 'hst-medical' ) . '</legend><div class="hst-packs-grid">';
	foreach ( $packs as $i => $p ) {
		printf(
			'<label class="hst-pack"><input type="radio" name="hst_pack_%1$d" value="%2$d" data-price="%3$s"%8$s%4$s><span class="hst-pack-label">%5$s</span><span class="hst-pack-price">%6$s</span>%7$s</label>',
			(int) $product_id,
			(int) $p['id'],
			esc_attr( number_format( $p['price'], 2, '.', '' ) ),
			0 === $i ? ' checked' : '',
			esc_html( $p['label'] ),
			esc_html( hst_money( $p['price'] ) ),
			$p['code'] ? '<span class="hst-pack-code">' . esc_html( sprintf( /* translators: %s: item code */ __( 'Item %s', 'hst-medical' ), $p['code'] ) ) . '</span>' : '',
			$img_of( $p['price'] ) ? ' data-img="' . esc_url( $img_of( $p['price'] ) ) . '"' : ''
		);
	}
	echo '</div></fieldset>';
} );

/* Assurance row under the add-to-cart button. */
add_action( 'wp_easycart_product_details_post_add_to_cart', function () {
	$items = array(
		array( 'truck', function_exists( 'hst_delivery' ) ? hst_delivery( 'short' ) : __( 'Free Singapore delivery above S$30', 'hst-medical' ), ( function_exists( 'hst_delivery' ) ? hst_delivery( 'detail' ) : '' ) . ' · ' . __( 'we ship overseas', 'hst-medical' ) ),
		array( 'shield', __( '100% genuine, direct from HST Medical', 'hst-medical' ), __( 'Prices in SGD, 9% GST included', 'hst-medical' ) ),
		array( 'store', __( 'Also in pharmacies', 'hst-medical' ), __( 'Guardian, Watsons and NHGP', 'hst-medical' ) ),
	);
	echo '<ul class="hst-assure">';
	foreach ( $items as $i ) {
		echo '<li>' . hst_icon( $i[0] ) . '<span><b>' . esc_html( $i[1] ) . '</b>' . esc_html( $i[2] ) . '</span></li>'; // phpcs:ignore WordPress.Security.EscapeOutput -- icon is static SVG
	}
	echo '</ul>';
} );

/* Extra tabs next to EasyCart's "Description": How to use, Ingredients. EasyCart's own tab script shows\n   .ec_details_{data-tab-id}_tab on click, so these work exactly like its built-in tabs. */
add_action( 'wpeasycart_addon_product_details_tab', function ( $product_id ) {
	$p = hst_ec_catalogue_product( $product_id );
	if ( ! $p ) {
		return;
	}
	echo '<li class="ec_details_tab hst-tab" data-tab-id="hst_use" data-hst-tab="use">' . esc_html__( 'How to use', 'hst-medical' ) . '</li>';
	echo '<li class="ec_details_tab hst-tab" data-tab-id="hst_ing" data-hst-tab="ing">' . esc_html__( 'Ingredients', 'hst-medical' ) . '</li>';
} );
add_action( 'wpeasycart_addon_product_details_tab_content', function ( $product_id ) {
	$p = hst_ec_catalogue_product( $product_id );
	if ( ! $p ) {
		return;
	}
	$list = function ( $items, $fallback ) {
		return $items ? '<ul><li>' . implode( '</li><li>', array_map( 'esc_html', $items ) ) . '</li></ul>' : '<p>' . esc_html( $fallback ) . '</p>';
	};
	$caution = ! empty( $p['external'] )
		? __( 'External use only. Not for broken skin; ask a pharmacist before use in pregnancy or for young children.', 'hst-medical' )
		: __( 'A health supplement or herbal remedy, not a substitute for medical care. Ask a pharmacist if symptoms persist.', 'hst-medical' );
	echo '<div class="hst-tab-panel ec_details_hst_use_tab" data-hst-panel="use" style="display:none">' . $list( isset( $p['usage'] ) ? $p['usage'] : array(), __( 'Use as directed on the label.', 'hst-medical' ) )
		. '<p class="caution">' . esc_html__( 'Always read the label and follow directions for use.', 'hst-medical' ) . ' ' . esc_html( $caution ) . '</p></div>'; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in $list
	echo '<div class="hst-tab-panel ec_details_hst_ing_tab" data-hst-panel="ing" style="display:none">' . $list( isset( $p['ingredients'] ) ? $p['ingredients'] : array(), __( 'See the pack for the full ingredient list.', 'hst-medical' ) )
		. ( ! empty( $p['country'] ) ? '<p><b>' . esc_html__( 'Origin:', 'hst-medical' ) . '</b> ' . esc_html( $p['country'] ) . ( ! empty( $p['halal'] ) ? ' · ' . esc_html__( 'Halal certified (Malaysia)', 'hst-medical' ) : '' ) . '</p>' : '' ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput
} );

/* "Also in this range" + sticky mobile buy bar, after the product. */
add_action( 'wp_easycart_product_details_end', function ( $product ) {
	if ( ! function_exists( 'hst_product_for_post' ) || empty( $product->post_id ) ) {
		return;
	}
	$p = hst_product_for_post( $product->post_id );
	if ( ! $p ) {
		return;
	}
	$c       = hst_catalogue();
	$related = array_slice( array_values( array_filter( hst_cat_products( $p['category'] ), function ( $x ) use ( $p ) {
		return $x['slug'] !== $p['slug'];
	} ) ), 0, 4 );
	if ( $related ) {
		echo '<section class="sec hst-related" aria-labelledby="h-related"><div class="sec-head"><h2 id="h-related">' . esc_html__( 'Also in this range', 'hst-medical' ) . '</h2>'
			. '<a class="sec-link" href="' . esc_url( hst_link_shelf( $p['category'] ) ) . '">' . esc_html( sprintf( /* translators: %s: range name */ __( 'All %s', 'hst-medical' ), $c['categories'][ $p['category'] ]['name'] ) ) . ' ' . hst_icon( 'chevron' ) . '</a></div>' // phpcs:ignore WordPress.Security.EscapeOutput
			. hst_product_grid( $related ) . '</section>'; // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped parts
	}
	if ( $p['price'] ) {
		echo '<div class="hst-buybar" hidden><div class="hst-buybar-in"><span class="hst-buybar-name">' . esc_html( $p['name'] ) . '</span>'
			. '<span class="hst-buybar-price">' . esc_html( hst_money( $p['price'] ) ) . '</span>'
			. '<button type="button" class="btn btn-primary btn-sm hst-buybar-add">' . esc_html__( 'Add to cart', 'hst-medical' ) . '</button></div></div>';
	}
} );
