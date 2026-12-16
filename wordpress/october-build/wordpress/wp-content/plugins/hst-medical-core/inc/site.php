<?php
/**
 * Site facts carried over from the live hstmedical.com (data/site.json, built by _import/build_site_data.py):
 * delivery terms, stockists, awards, rating, store labels, Chinese product names, the current promotion,
 * Telegram, and 301 redirects from the live site's URLs so links and search results keep working after launch.
 *
 * @package HST_Medical_Core
 */

defined( 'ABSPATH' ) || exit;

/** Decoded data/site.json: the defaults (empty array if missing). */
function hst_site_file() {
	static $data = null;
	if ( null === $data ) {
		$file = HSTC_DIR . '/data/site.json';
		$data = is_readable( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : array(); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- local file
		$data = is_array( $data ) ? $data : array();
	}
	return $data;
}

/** S$30 / S$1.99: whole amounts without decimals. */
function hst_money_short( $v ) {
	$v = (float) $v;
	return 'S$' . ( floor( $v ) === $v ? number_format( $v, 0 ) : number_format( $v, 2 ) );
}

/**
 * Site facts: data/site.json overlaid with what editors saved in Appearance > Customize > HST Medical: shop facts.
 * One set of values for the header, footer, home page, product pages and the chat assistant.
 */
function hst_site( $key = null ) {
	static $data = null;
	if ( null === $data || is_customize_preview() ) {
		$data = hst_site_file();
		if ( function_exists( 'hst_opt' ) ) {
			$free             = (float) hst_opt( 'free_above' );
			$fee              = (float) hst_opt( 'delivery_fee' );
			$data['delivery'] = array(
				'free_above' => $free,
				'fee'        => $fee,
				/* translators: %s: amount, e.g. S$30 */
				'short'      => sprintf( __( 'Free Singapore delivery above %s', 'hst-medical-core' ), hst_money_short( $free ) ),
				/* translators: 1: fee, 2: threshold */
				'detail'     => sprintf( __( '%1$s for orders of %2$s and below', 'hst-medical-core' ), hst_money_short( $fee ), hst_money_short( $free ) ),
				'overseas'   => hst_opt( 'overseas' ),
			);
			$data['order_email'] = hst_opt( 'order_email' );
			$data['contact']     = array(
				'email'     => hst_opt( 'contact_email' ),
				'trade'     => hst_opt( 'trade_email' ),
				'order'     => hst_opt( 'order_email' ),
				'phone'     => hst_opt( 'phone' ),
				'phone_ext' => hst_opt( 'phone_ext' ),
				'address'   => hst_opt( 'address' ),
				'uen'       => hst_opt( 'uen' ),
			);
			$file_tg          = isset( $data['telegram'] ) ? $data['telegram'] : array();
			$data['telegram'] = hst_opt( 'telegram_url' ) ? array( 'url' => hst_opt( 'telegram_url' ), 'handle' => hst_opt( 'telegram_handle' ), 'badge' => $file_tg['badge'] ?? '' ) : null;
			$file_promo       = isset( $data['promo'] ) ? $data['promo'] : array();
			$data['promo']    = array(
				'active'    => (bool) hst_opt( 'promo_active' ),
				'headline'  => hst_opt( 'promo_headline' ),
				'detail'    => hst_opt( 'promo_detail' ),
				'terms'     => hst_opt( 'promo_terms' ),
				'discount'  => (float) hst_opt( 'promo_discount' ),
				'min_spend' => (float) hst_opt( 'promo_min' ),
				'image_id'  => (int) hst_opt( 'promo_image' ),
				'banner'    => $file_promo['banner'] ?? '',
				'banner_sm' => $file_promo['banner_sm'] ?? '',
			);
			$data['rating'] = hst_opt( 'rating_score' ) ? array(
				'score'       => hst_opt( 'rating_score' ),
				'source'      => hst_opt( 'rating_source' ),
				'label'       => hst_opt( 'rating_label' ),
				'verified_by' => hst_opt( 'rating_by' ),
				'url'         => hst_opt( 'rating_url' ),
			) : null;
			$file_awards = isset( $data['awards'] ) ? $data['awards'] : array();
			$awards      = array();
			for ( $n = 1; $n <= 3; $n++ ) {
				$event = hst_opt( "award_{$n}_event" );
				$title = hst_opt( "award_{$n}_title" );
				if ( '' === trim( $event . $title ) ) {
					continue;
				}
				$slug     = hst_opt( "award_{$n}_product" );
				$prod     = ( $slug && function_exists( 'hst_product' ) ) ? hst_product( $slug ) : null;
				$awards[] = array(
					'event'        => $event,
					'title'        => $title,
					'award'        => hst_opt( "award_{$n}_award" ),
					'product'      => $prod ? $slug : '',
					'product_name' => $prod ? $prod['name'] : '',
					'image_id'     => (int) hst_opt( "award_{$n}_image" ),
					'image'        => $file_awards[ $n - 1 ]['image'] ?? '',
				);
			}
			$data['awards']       = $awards;
			$data['best_sellers'] = array_values( array_filter( array_map( function ( $n ) {
				return hst_opt( "best_{$n}" );
			}, range( 1, 8 ) ) ) );
			$yt          = hst_youtube_id( hst_opt( 'tvc_url' ) );
			$data['tvc'] = $yt ? array( 'youtube' => $yt, 'title' => hst_opt( 'tvc_title' ), 'text' => hst_opt( 'tvc_text' ), 'product' => hst_opt( 'tvc_product' ) ) : null;
		}
	}
	if ( null === $key ) {
		return $data;
	}
	return isset( $data[ $key ] ) ? $data[ $key ] : null;
}

/** Image markup for a Media Library attachment, or the bundled default file in assets/img/live/. */
function hst_site_image( $id, $file, $size, $attr ) {
	if ( $id && wp_attachment_is_image( $id ) ) {
		return wp_get_attachment_image( $id, $size, false, $attr );
	}
	if ( ! $file ) {
		return '';
	}
	$html = '<img src="' . esc_url( HSTC_URI . '/assets/img/live/' . $file ) . '"';
	foreach ( $attr as $k => $v ) {
		$html .= ' ' . esc_attr( $k ) . '="' . esc_attr( $v ) . '"';
	}
	return $html . '>';
}

/** Store label for a product ("Popular", "New", "Buy 1 get 1 free"), or ''. */
function hst_badge( $slug ) {
	$p = function_exists( 'hst_product' ) ? hst_product( $slug ) : null;
	if ( $p && isset( $p['badge'] ) ) {
		return $p['badge']; // EasyCart product tag (WP EasyCart > Products > Tag text)
	}
	$b = hst_site( 'badges' );
	return isset( $b[ $slug ] ) ? $b[ $slug ] : '';
}

/** Chinese product name as shown on the live store, or ''. */
function hst_zh( $slug ) {
	$z = hst_site( 'zh' );
	return isset( $z[ $slug ] ) ? $z[ $slug ] : '';
}

/** Delivery fact by key: free_above, fee, short, detail, overseas. */
function hst_delivery( $key ) {
	$d = hst_site( 'delivery' );
	return isset( $d[ $key ] ) ? $d[ $key ] : '';
}

/** Free-delivery threshold (orders above this amount ship free in Singapore). */
function hst_free_delivery_above() {
	$v = hst_delivery( 'free_above' );
	return $v ? (float) $v : 30.0;
}

/* 301s from the live site's URLs. Only runs on would-be 404s, so it never shadows a real page. */
add_action( 'template_redirect', function () {
	if ( ! is_404() ) {
		return;
	}
	$path  = trim( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? rawurldecode( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '', PHP_URL_PATH ), '/' ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- only compared against fixed keys
	$path  = strtolower( $path );
	$to    = '';
	$parts = explode( '/', $path );
	// /store/<x>/ plus the live site's older product paths /store-2/<x>/ and /product/<x>/
	if ( 2 === count( $parts ) && in_array( $parts[0], array( 'store', 'store-2', 'product' ), true ) && function_exists( 'hst_product_url' ) ) {
		$map     = (array) hst_site( 'product_map' );
		$missing = (array) hst_site( 'missing_products' );
		$cats    = (array) hst_site( 'store_categories' );
		$own     = function_exists( 'hst_product' ) && hst_product( $parts[1] );
		if ( isset( $map[ $parts[1] ] ) ) {
			$to = hst_product_url( $map[ $parts[1] ] );
		} elseif ( 'store' !== $parts[0] && $own ) {
			$to = hst_product_url( $parts[1] );
		} elseif ( isset( $missing[ $parts[1] ] ) ) {
			$to = hst_shelf_url( $missing[ $parts[1] ] );
		} elseif ( isset( $cats[ $parts[1] ] ) ) {
			$to = $cats[ $parts[1] ] ? hst_shelf_url( $cats[ $parts[1] ] ) : hst_store_url();
		}
	} else {
		$pages = (array) hst_site( 'page_map' );
		if ( isset( $pages[ $path ] ) ) {
			$to = home_url( '/' . $pages[ $path ] );
		}
	}
	if ( $to ) {
		wp_safe_redirect( $to, 301, 'HST Medical Core' );
		exit;
	}
} );

/* [hst_awards]: the awards and rating from Appearance > Customize > HST Medical: shop facts, as a list for page content. */
add_shortcode( 'hst_awards', function () {
	$items = array();
	foreach ( (array) hst_site( 'awards' ) as $a ) {
		$text = '<b>' . esc_html( $a['title'] ) . '</b>' . ( $a['award'] ? ', ' . esc_html( $a['award'] ) : '' );
		if ( $a['product_name'] ) {
			$text .= ': <a href="' . esc_url( hst_product_url( $a['product'] ) ) . '">' . esc_html( $a['product_name'] ) . '</a>';
		}
		$items[] = '<li>' . $text . ' <span>(' . esc_html( $a['event'] ) . ')</span></li>';
	}
	$r = hst_site( 'rating' );
	if ( $r ) {
		/* translators: 1: score, 2: source, 3: label, 4: verifier */
		$items[] = '<li>' . sprintf( esc_html__( '%1$s on %2$s: %3$s, verified by %4$s', 'hst-medical-core' ), '<b>' . esc_html( $r['score'] ) . '</b>', esc_html( $r['source'] ), esc_html( $r['label'] ), esc_html( $r['verified_by'] ) ) . '</li>';
	}
	return $items ? '<ul class="awards-list">' . implode( '', $items ) . '</ul>' : '';
} );
