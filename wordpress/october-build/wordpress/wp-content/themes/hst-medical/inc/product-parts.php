<?php
/**
 * Product presentation: card, grid, category tiles, store sidebar, sort. Data comes from the
 * HST Medical Core plugin (hst_catalogue()); every function here is only called when it is active.
 *
 * @package HST_Medical
 */

defined( 'ABSPATH' ) || exit;

/** Short pack size for cards: '50g (also 20g, value & travel packs)' -> '50g'. */
function hst_short_size( $size ) {
	return trim( preg_replace( '/\s*\(.*\)\s*$/', '', (string) $size ) );
}

/** Card action: products are bought on their page, where the pack size (EasyCart option) is chosen. */
function hst_card_action( $p, $cls = 'btn btn-primary btn-sm' ) {
	if ( ! $p['price'] ) {
		return '<a class="btn btn-outline btn-sm" href="' . esc_url( hst_url( 'contact/' ) ) . '">' . esc_html__( 'Enquire', 'hst-medical' ) . '<span class="screen-reader-text"> ' . esc_html( $p['name'] ) . '</span></a>';
	}
	$label = count( $p['variants'] ) > 1 ? __( 'Choose pack', 'hst-medical' ) : __( 'View product', 'hst-medical' );
	return '<a class="' . esc_attr( $cls ) . '" href="' . esc_url( hst_product_url( $p['slug'] ) ) . '">' . esc_html( $label ) . '<span class="screen-reader-text"> ' . esc_html( $p['name'] ) . '</span>' . hst_icon( 'arrow' ) . '</a>';
}

/** Product card (store grids, home rows). Keeps .plabel + data-* for site.js search/filter. */
function hst_product_card( $p ) {
	$c      = hst_catalogue();
	$url    = hst_product_url( $p['slug'] );
	$cat    = isset( $c['categories'][ $p['category'] ] ) ? $c['categories'][ $p['category'] ]['name'] : '';
	$zh     = function_exists( 'hst_zh' ) ? hst_zh( $p['slug'] ) : '';
	$badge  = function_exists( 'hst_badge' ) ? hst_badge( $p['slug'] ) : '';
	$search = strtolower( implode( ' ', array( $p['name'], $p['brand'], $cat, $p['tagline'], $p['for'], $zh ) ) );
	$packs  = count( $p['variants'] );
	ob_start();
	?>
<article class="pcard plabel" data-cat="<?php echo esc_attr( $p['category'] ); ?>" data-search="<?php echo esc_attr( $search ); ?>">
  <a class="pcard-img" href="<?php echo esc_url( $url ); ?>" tabindex="-1" aria-hidden="true"><img src="<?php echo esc_url( hst_product_img( $p['image'] ) ); ?>" alt="" width="360" height="360" loading="lazy" decoding="async"></a>
  <?php if ( $badge ) : ?><span class="pcard-badge<?php echo 'New' === $badge ? ' is-new' : ''; ?>"><?php echo esc_html( $badge ); ?></span><?php endif; ?>
  <div class="pcard-body">
    <h3 class="pcard-name"><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $p['name'] ); ?><?php if ( $zh ) : ?> <span class="pcard-zh" lang="zh-Hans"><?php echo esc_html( $zh ); ?></span><?php endif; ?></a></h3>
    <p class="pcard-meta"><?php echo esc_html( $p['brand_label'] . ' · ' . hst_short_size( $p['size'] ) ); ?></p>
    <p class="pcard-for"><?php echo esc_html( $p['for'] ); ?></p>
    <p class="pcard-price">
      <b><?php echo esc_html( hst_money( $p['price'] ) ); ?></b>
      <span><?php echo $p['price'] ? ( $packs > 1 ? esc_html( sprintf( /* translators: %d: number of pack sizes */ _n( '%d pack size', '%d pack sizes', $packs, 'hst-medical' ), $packs ) ) : esc_html__( 'incl. GST', 'hst-medical' ) ) : esc_html__( 'Ask in store', 'hst-medical' ); ?></span>
    </p>
  </div>
  <?php echo hst_card_action( $p ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped parts ?>
</article>
	<?php
	return ob_get_clean();
}

/** Product grid. */
function hst_product_grid( $items, $id = '' ) {
	return '<div class="pgrid"' . ( $id ? ' id="' . esc_attr( $id ) . '"' : '' ) . '>' . implode( "\n", array_map( 'hst_product_card', $items ) ) . '</div>';
}

/** Round category tiles (home icon strip). */
function hst_category_strip() {
	$c     = hst_catalogue();
	$thumb = array();
	foreach ( $c['cat_order'] as $cid ) {
		$items         = hst_cat_products( $cid );
		$thumb[ $cid ] = $items ? $items[0]['image'] : '';
	}
	foreach ( $c['counters'] as $ct ) {
		if ( $ct['cat'] ) {
			$thumb[ $ct['cat'] ] = $ct['image']; // the curated packshot for the six need counters
		}
	}
	$out = '<ul class="catstrip">';
	foreach ( $c['cat_order'] as $cid ) {
		$out .= '<li><a href="' . esc_url( hst_link_shelf( $cid ) ) . '"><span class="catstrip-img"><img src="' . esc_url( hst_product_img( $thumb[ $cid ] ) ) . '" alt="" width="200" height="200" loading="lazy" decoding="async"></span><span class="catstrip-name">' . esc_html( $c['categories'][ $cid ]['name'] ) . '</span></a></li>';
	}
	return $out . '</ul>';
}

/** Store sidebar: shelves with counts. Links carry data-cat so site.js can filter in place on the store page. */
function hst_store_sidebar( $active = null ) {
	$c   = hst_catalogue();
	$out = '<aside class="store-side"><h2 class="side-h">' . esc_html__( 'Categories', 'hst-medical' ) . '</h2><nav class="filters side-list" aria-label="' . esc_attr__( 'Categories', 'hst-medical' ) . '">';
	$out .= '<a href="' . esc_url( hst_link_store() ) . '" data-cat="all" aria-pressed="' . ( null === $active ? 'true' : 'false' ) . '">' . esc_html__( 'All products', 'hst-medical' ) . '<span>' . (int) hst_product_count() . '</span></a>';
	foreach ( $c['cat_order'] as $cid ) {
		$out .= '<a href="' . esc_url( hst_link_shelf( $cid ) ) . '" data-cat="' . esc_attr( $cid ) . '" aria-pressed="' . ( $cid === $active ? 'true' : 'false' ) . '">' . esc_html( $c['categories'][ $cid ]['name'] ) . '<span>' . count( hst_cat_products( $cid ) ) . '</span></a>';
	}
	$out .= '</nav><div class="side-help"><p class="side-h">' . esc_html__( 'Need advice?', 'hst-medical' ) . '</p><p>' . esc_html__( 'Ask a pharmacist at Guardian, Watsons or NHGP, or send us a question.', 'hst-medical' ) . '</p><a class="btn btn-outline btn-sm" href="' . esc_url( hst_url( 'contact/' ) ) . '">' . esc_html__( 'Contact us', 'hst-medical' ) . '</a></div></aside>';
	return $out;
}

/** Sort options for store toolbars (server-side via ?orderby=, so it works without JavaScript). */
function hst_sort_options() {
	return array(
		''           => __( 'Recommended', 'hst-medical' ),
		'price-asc'  => __( 'Price: low to high', 'hst-medical' ),
		'price-desc' => __( 'Price: high to low', 'hst-medical' ),
		'name'       => __( 'Name: A to Z', 'hst-medical' ),
	);
}

function hst_current_sort() {
	$o = isset( $_GET['orderby'] ) ? sanitize_key( wp_unslash( $_GET['orderby'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification -- read-only view option
	return array_key_exists( $o, hst_sort_options() ) ? $o : '';
}

/** Apply the current sort; products without a price go last on price sorts. */
function hst_sort_items( $items ) {
	$o = hst_current_sort();
	if ( 'name' === $o ) {
		usort( $items, fn( $a, $b ) => strcasecmp( $a['name'], $b['name'] ) );
	} elseif ( 'price-asc' === $o || 'price-desc' === $o ) {
		$dir = 'price-asc' === $o ? 1 : -1;
		usort( $items, function ( $a, $b ) use ( $dir ) {
			if ( ! $a['price'] || ! $b['price'] ) {
				return $a['price'] ? -1 : ( $b['price'] ? 1 : 0 );
			}
			return $dir * ( $a['price'] <=> $b['price'] );
		} );
	}
	return $items;
}

function hst_sort_form() {
	$cur = hst_current_sort();
	$out = '<form class="sort" method="get" action=""><label for="hst-sort">' . esc_html__( 'Sort by', 'hst-medical' ) . '</label><select id="hst-sort" name="orderby" data-autosubmit>';
	foreach ( hst_sort_options() as $k => $label ) {
		$out .= '<option value="' . esc_attr( $k ) . '"' . selected( $cur, $k, false ) . '>' . esc_html( $label ) . '</option>';
	}
	return $out . '</select><noscript><button class="btn btn-outline btn-sm" type="submit">' . esc_html__( 'Apply', 'hst-medical' ) . '</button></noscript></form>';
}
