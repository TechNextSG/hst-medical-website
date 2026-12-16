<?php
/**
 * "Ask HST" shop assistant: a rule-based chat helper (no external AI service, no API key).
 *
 * - GET /wp-json/hst/v1/finder returns everything the assistant answers from: full product details (what it
 *   is, benefits, how to use, ingredients, origin, every pack size with price), ranges, FAQs, company pages,
 *   health notes and store facts. The widget fetches it only when a visitor opens the chat.
 * - Buying in chat (pack size, quantity, add to cart, checkout hand-off) uses inc/chat-cart.php.
 * - assets/finder.js + finder.css render the floating button and chat panel on every page.
 *
 * @package HST_Medical_Core
 */

defined( 'ABSPATH' ) || exit;

add_action( 'rest_api_init', function () {
	register_rest_route( 'hst/v1', '/finder', array(
		'methods'             => 'GET',
		'permission_callback' => '__return_true', // public catalogue and page content only
		'callback'            => 'hstc_finder_data',
	) );
} );

/** Short plain-text summary of a published page (its excerpt, else its first ~60 words). */
function hstc_page_summary( $slug ) {
	$page = get_page_by_path( $slug );
	if ( ! $page || 'publish' !== $page->post_status ) {
		return null;
	}
	$text = $page->post_excerpt ? $page->post_excerpt : wp_trim_words( wp_strip_all_tags( strip_shortcodes( $page->post_content ) ), 60, '…' );
	return array( 'title' => get_the_title( $page ), 'text' => $text, 'url' => get_permalink( $page ) );
}

function hstc_finder_data() {
	$c     = hst_catalogue();
	$items = array();
	foreach ( $c['products'] as $p ) {
		$packs = array();
		foreach ( $p['variants'] as $v ) {
			$packs[] = array( 'label' => $v['label'], 'price' => $v['price'] ? hst_money( $v['price'] ) : '', 'code' => (string) $v['code'] );
		}
		$items[] = array(
			's'      => $p['slug'],
			'name'   => $p['name'],
			'brand'  => $p['brand_label'],
			'size'   => trim( preg_replace( '/\s*\(.*\)\s*$/', '', (string) $p['size'] ) ),
			'price'  => $p['price'] ? hst_money( $p['price'] ) : '',
			'buy'    => (bool) $p['price'],
			'packs'  => $packs,
			'for'    => $p['for'],
			'tag'    => $p['tagline'],
			'desc'   => isset( $p['description'] ) ? $p['description'] : '',
			'ben'    => isset( $p['benefits'] ) ? $p['benefits'] : array(),
			'use'    => isset( $p['usage'] ) ? $p['usage'] : array(),
			'ing'    => isset( $p['ingredients'] ) ? $p['ingredients'] : array(),
			'origin' => isset( $p['country'] ) ? $p['country'] : '',
			'halal'  => ! empty( $p['halal'] ),
			'ext'    => ! empty( $p['external'] ),
			'cat'    => $p['category'],
			'url'    => hst_product_url( $p['slug'] ),
			'img'    => hst_product_img( $p['image'] ),
		);
	}
	$cats = array();
	foreach ( $c['cat_order'] as $cid ) {
		$cats[ $cid ] = array( 'name' => $c['categories'][ $cid ]['name'], 'blurb' => $c['categories'][ $cid ]['blurb'], 'url' => hst_shelf_url( $cid ) );
	}
	$faqs = array();
	foreach ( $c['guides'] as $cid => $g ) {
		foreach ( $g['faq'] as $f ) {
			$faqs[] = array( 'q' => $f['q'], 'a' => $f['a'], 'cat' => $cid );
		}
	}
	$pages = array();
	foreach ( array( 'about', 'brands', 'where-to-buy', 'resellers', 'contact', 'privacy' ) as $slug ) {
		$s = hstc_page_summary( $slug );
		if ( $s ) {
			$pages[ $slug ] = $s;
		}
	}
	$notes = array();
	foreach ( get_posts( array( 'numberposts' => 20, 'post_status' => 'publish' ) ) as $post ) {
		$notes[] = array( 'title' => get_the_title( $post ), 'text' => wp_strip_all_tags( get_the_excerpt( $post ) ), 'url' => get_permalink( $post ) );
	}
	$resp = rest_ensure_response( array(
		'products' => $items,
		'cats'     => $cats,
		'faqs'     => $faqs,
		'pages'    => $pages,
		'notes'    => $notes,
		'links'    => array(
			'store'   => hst_store_url(),
			'where'   => hst_url( 'where-to-buy/' ),
			'trade'   => hst_url( 'resellers/' ),
			'contact' => hst_url( 'contact/' ),
			'privacy' => hst_url( 'privacy/' ),
			'blog'    => get_option( 'page_for_posts' ) ? get_permalink( get_option( 'page_for_posts' ) ) : home_url( '/' ),
			'cart'    => function_exists( 'hst_cart_url' ) ? hst_cart_url() : hst_url( 'cart/' ),
			'shipping' => hst_url( 'shipping/' ),
			'telegram' => ( hst_site( 'telegram' ) ? hst_site( 'telegram' )['url'] : '' ),
		),
		'facts'    => hst_finder_facts(),
	) );
	$resp->header( 'Cache-Control', 'public, max-age=600' );
	return $resp;
}

add_action( 'wp_enqueue_scripts', function () {
	if ( is_admin() ) {
		return;
	}
	wp_enqueue_style( 'hstc-finder', HSTC_URI . '/assets/finder.css', array(), HSTC_VER . '.' . filemtime( HSTC_DIR . '/assets/finder.css' ) );
	wp_enqueue_script( 'hstc-finder', HSTC_URI . '/assets/finder.js', array(), HSTC_VER . '.' . filemtime( HSTC_DIR . '/assets/finder.js' ), array( 'in_footer' => true, 'strategy' => 'defer' ) );
	wp_localize_script( 'hstc-finder', 'HSTFinder', array(
		// versioned so browsers refetch whenever the catalogue or this module changes (the response is cached)
		'endpoint' => esc_url_raw( add_query_arg( 'v', ( function_exists( 'hst_catalogue_version' ) ? hst_catalogue_version() : filemtime( HSTC_DIR . '/data/catalogue.json' ) ) . '.' . filemtime( HSTC_DIR . '/data/site.json' ) . '.' . filemtime( __FILE__ ) . '.' . get_option( 'hst_site_options_rev', 0 ), rest_url( 'hst/v1/finder' ) ) ),
		'cart'     => esc_url_raw( rest_url( 'hst/v1/cart' ) ),
		'nonce'    => wp_create_nonce( 'hst_chat_cart' ),
		// WordPress cookie auth: without this a logged-in visitor's REST call runs as a guest and the
		// user-bound chat nonce above fails ("not allowed"). Guests get a valid user-0 token.
		'rest'     => wp_create_nonce( 'wp_rest' ),
	) );
}, 20 );

/** Answers to store questions. Numbers and names come from data/site.json (the live hstmedical.com). */
function hst_finder_facts() {
	$free  = hst_money( hst_free_delivery_above() );
	$fee   = hst_money( (float) hst_delivery( 'fee' ) );
	$promo = hst_site( 'promo' );
	$tg    = hst_site( 'telegram' );
	$facts = array(
		'delivery' => sprintf( /* translators: 1: threshold, 2: fee */ __( 'Singapore delivery is free on orders above %1$s, and %2$s for orders of %1$s and below. We cannot deliver to P.O. boxes or restricted areas such as Changi Airport, army camps, checkpoints, Jurong Island and the outlying islands.', 'hst-medical-core' ), $free, $fee ),
		'where'    => __( 'Besides this online store, HST Medical products are sold at Guardian, Watsons and NHGP pharmacies (including Changi Airport and Jewel), at Essentials Pharmacy in People\'s Park Centre, and online at FairPrice, Guardian, Watsons and NHGP.', 'hst-medical-core' ),
		'trade'    => __( 'Pharmacies, clinics, TCM halls and distributors can open a trade account. Email resellercontact@hstmedical.com or use the trade enquiry form, and a territory manager will reply within two working days.', 'hst-medical-core' ),
		'quality'  => __( 'HST Medical products are made under GMP (Good Manufacturing Practice). Halal-certified and vegan options are available; Alievaid Herbal Drops carry Halal (Malaysia) certification.', 'hst-medical-core' ),
		'about'    => __( 'HST Medical (博诚药业) is a Singapore health supplements and pain relief company. It began with Heng Say Tong, a family medical hall founded in 1930, and was incorporated as HST Medical Pte Ltd in 1994. Since 29 May 2026 it has been part of Kowa Pharmaceutical Asia, in Japan\'s Kowa group. Its brands are Rheuma-Salve®, Heritage®, HST Medical® and Zoo-Vite®. HST stands for Higher, Stronger, Together.', 'hst-medical-core' ),
		'payment'  => __( 'Payment is taken on the secure checkout page after you enter your delivery details. The payment options shown there (for example cards or PayNow) depend on the payment provider set up for the store. Card details are never typed into this chat.', 'hst-medical-core' ),
		'overseas' => __( 'Yes, we ship overseas. Express shipping reaches most countries in 3 to 7 working days; standard shipping goes to selected countries, including Malaysia, the Philippines and Vietnam, in up to 21 working days. Import duties and taxes are paid by the buyer, and some countries limit health supplements. Rheuma-Salve products cannot be shipped to Malaysia, and Middle East deliveries are suspended for now.', 'hst-medical-core' ),
		'gst'      => __( 'All prices are in Singapore dollars and include GST at 9%.', 'hst-medical-core' ),
		/* translators: %s: order email */
		'returns'  => sprintf( __( 'For order problems, a damaged parcel or a wrong item, email %s with your order number. Overseas parcels refused at customs (unpaid duties or missing import licences) cannot be refunded.', 'hst-medical-core' ), hst_opt( 'order_email' ) ),
		'contact'  => hst_contact_sentence(),
		'awards'   => hst_awards_sentence(),
		'genuine'  => __( 'Everything sold on hstmedical.com is 100% genuine HST Medical product, sent direct from us. Beware of fakes: buy only here or from the stores on our Where to buy page, and check the web address before you pay.', 'hst-medical-core' ),
		'telegram' => $tg ? sprintf( /* translators: %s: Telegram handle */ __( 'Follow %s on Telegram for our latest deals and news.', 'hst-medical-core' ), $tg['handle'] ) : '',
		'promo'    => ( $promo && ! empty( $promo['active'] ) )
			? sprintf( /* translators: 1: discount, 2: minimum spend */ __( 'Right now: %1$s off storewide when you spend %2$s and above. The discount is taken off automatically in your cart. Limited time, while stocks last; terms and conditions apply.', 'hst-medical-core' ), hst_money( (float) $promo['discount'] ), hst_money( (float) $promo['min_spend'] ) )
			: __( 'There is no storewide promotion running right now. Follow us on Telegram to hear about the next one.', 'hst-medical-core' ),
	);
	return $facts;
}

/** Chat answer with the contact details from Appearance > Customize. */
function hst_contact_sentence() {
	$c = (array) hst_site( 'contact' );
	$t = array();
	if ( ! empty( $c['email'] ) ) {
		/* translators: %s: email */
		$t[] = sprintf( __( 'General enquiries: %s.', 'hst-medical-core' ), $c['email'] );
	}
	if ( ! empty( $c['order'] ) ) {
		/* translators: %s: email */
		$t[] = sprintf( __( 'Orders: %s.', 'hst-medical-core' ), $c['order'] );
	}
	if ( ! empty( $c['trade'] ) ) {
		/* translators: %s: email */
		$t[] = sprintf( __( 'Trade: %s.', 'hst-medical-core' ), $c['trade'] );
	}
	if ( ! empty( $c['phone'] ) ) {
		/* translators: %s: phone */
		$t[] = sprintf( __( 'Phone %s.', 'hst-medical-core' ), $c['phone'] . ( ! empty( $c['phone_ext'] ) ? ' ext. ' . $c['phone_ext'] : '' ) );
	}
	if ( ! empty( $c['address'] ) ) {
		$t[] = 'HST Medical Pte Ltd, ' . $c['address'] . '.';
	}
	return implode( ' ', $t );
}

/** Chat answer listing the awards and rating from Appearance > Customize. */
function hst_awards_sentence() {
	$t = array();
	foreach ( (array) hst_site( 'awards' ) as $a ) {
		$what = trim( $a['title'] . ( $a['award'] ? ' (' . $a['award'] . ')' : '' ) );
		/* translators: 1: product, 2: award title, 3: event */
		$t[] = $a['product_name'] ? sprintf( __( '%1$s: %2$s, %3$s.', 'hst-medical-core' ), $a['product_name'], $what, $a['event'] ) : $what . ', ' . $a['event'] . '.';
	}
	$r = hst_site( 'rating' );
	if ( $r ) {
		/* translators: 1: score, 2: source, 3: label, 4: verifier */
		$t[] = sprintf( __( 'HST Medical is rated %1$s on %2$s (%3$s, verified by %4$s).', 'hst-medical-core' ), $r['score'], $r['source'], $r['label'], $r['verified_by'] );
	}
	return implode( ' ', $t );
}
