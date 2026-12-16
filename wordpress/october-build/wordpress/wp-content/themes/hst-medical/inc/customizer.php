<?php
/**
 * Appearance > Customize > "Home page": the words on the home page and in the top bar, with live preview.
 * Facts shared across the site (delivery terms, contact details, promotion, awards, rating, Bestsellers,
 * TV commercial) are in the HST Medical Core plugin's "HST Medical: shop facts" panel, and products in
 * WP EasyCart > Products. Also: the "Home page: extra section" widget area, page-name body classes and
 * the automatic "On this page" links on long pages.
 *
 * @package HST_Medical
 */

defined( 'ABSPATH' ) || exit;

/** Default text for each home page setting. */
function hst_mod_defaults() {
	$delivery = function_exists( 'hst_delivery' ) && hst_delivery( 'short' ) ? hst_delivery( 'short' ) : __( 'Free Singapore delivery above S$30', 'hst-medical' );
	return array(
		'hst_topbar_1'      => $delivery,
		'hst_topbar_2'      => __( '100% genuine, direct from HST Medical', 'hst-medical' ),
		'hst_topbar_3'      => __( 'A Kowa group company', 'hst-medical' ),
		'hst_banner_heading' => __( 'Pain, cough or cold? Find the right remedy.', 'hst-medical' ),
		'hst_banner_text'   => __( 'Singapore remedies you know from the Guardian, Watsons and NHGP shelf, 100% genuine and direct from HST Medical.', 'hst-medical' ),
		'hst_banner_button' => __( 'Shop pain relief', 'hst-medical' ),
		'hst_banner_range'  => 'pain-relief',
		'hst_banner_product' => 'rheuma-salve-balm',
		'hst_trust_heading' => __( '100% genuine HST Medical products', 'hst-medical' ),
		'hst_trust_langs'   => '',
		'hst_kowa_heading'  => __( 'Now part of Kowa', 'hst-medical' ),
		'hst_kowa_text'     => __( 'HST Medical has joined Kowa Pharmaceutical Asia', 'hst-medical' ),
		'hst_goals_heading' => __( 'Shop by health goal', 'hst-medical' ),
		'hst_goals_zh'      => '按健康目标购物',
		'hst_goals_intro'   => __( 'We want to be free from pain, look good and feel young, care for the young and take care of loved ones. HST Medical is here for you.', 'hst-medical' ),
		'hst_best_heading'  => __( 'Bestsellers', 'hst-medical' ),
		'hst_best_zh'       => '畅销产品',
		'hst_awards_heading' => __( 'Award-winning', 'hst-medical' ),
		'hst_awards_intro'  => __( 'Chosen by readers, beauty insiders and Singapore’s pharmacy chain.', 'hst-medical' ),
		'hst_co_heading'    => __( 'Higher, Stronger, Together', 'hst-medical' ),
		'hst_co_text'       => __( 'HST Medical (博诚药业) began with Heng Say Tong, a family medical hall founded in 1930, and was incorporated in Singapore in 1994. Our TCM and Western-trained professionals formulate every product, and since May 2026 we have been part of Kowa Pharmaceutical Asia.', 'hst-medical' ),
		'hst_co_fact_1_big' => '1930',
		'hst_co_fact_1'     => __( 'Family medical hall', 'hst-medical' ),
		'hst_co_fact_2_big' => '1994',
		'hst_co_fact_2'     => __( 'Incorporated', 'hst-medical' ),
		'hst_co_fact_3_big' => '2026',
		'hst_co_fact_3'     => __( 'Joined Kowa', 'hst-medical' ),
		'hst_notes_heading' => __( 'Health notes', 'hst-medical' ),
	);
}

/** A home page setting (Customizer value or its default). */
function hst_mod( $key ) {
	$d = hst_mod_defaults();
	return get_theme_mod( $key, isset( $d[ $key ] ) ? $d[ $key ] : '' );
}

function hst_sanitize_range( $v ) {
	$v = sanitize_key( $v );
	return ( function_exists( 'hst_catalogue' ) && isset( hst_catalogue()['categories'][ $v ] ) ) ? $v : 'pain-relief';
}

function hst_sanitize_product_slug( $v ) {
	$v = sanitize_title( $v );
	return ( '' === $v || ( function_exists( 'hst_product' ) && hst_product( $v ) ) ) ? $v : '';
}

add_action( 'customize_register', function ( $wpc ) {
	$d = hst_mod_defaults();
	$wpc->add_panel( 'hst_home', array(
		'title'       => __( 'Home page', 'hst-medical' ),
		'description' => __( 'Words on the home page and in the top bar. Products are edited in WP EasyCart > Products; delivery, contact, promotion, awards and Bestsellers in "HST Medical: shop facts".', 'hst-medical' ),
		'priority'    => 24,
	) );
	$add = function ( $section, $key, $label, $type = 'text', $extra = array() ) use ( $wpc, $d ) {
		$sanitize = 'textarea' === $type ? 'sanitize_textarea_field' : 'sanitize_text_field';
		if ( 'range' === $type ) {
			$sanitize = 'hst_sanitize_range';
			$type     = 'select';
		} elseif ( 'product' === $type ) {
			$sanitize = 'hst_sanitize_product_slug';
			$type     = 'select';
		}
		$wpc->add_setting( $key, array( 'default' => $d[ $key ], 'sanitize_callback' => $sanitize ) );
		$wpc->add_control( $key, array_merge( array( 'section' => $section, 'label' => $label, 'type' => $type ), $extra ) );
	};
	$ranges = array();
	$prods  = array( '' => __( '(none)', 'hst-medical' ) );
	if ( function_exists( 'hst_catalogue' ) ) {
		foreach ( hst_catalogue()['categories'] as $cid => $c ) {
			$ranges[ $cid ] = $c['name'];
		}
		foreach ( hst_catalogue()['products'] as $p ) {
			$prods[ $p['slug'] ] = $p['name'];
		}
	}

	$wpc->add_section( 'hst_topbar', array( 'panel' => 'hst_home', 'title' => __( 'Top bar messages', 'hst-medical' ), 'description' => __( 'The three short messages in the dark bar at the very top of every page. Leave one empty to hide it.', 'hst-medical' ) ) );
	$add( 'hst_topbar', 'hst_topbar_1', __( 'Message 1 (delivery)', 'hst-medical' ) );
	$add( 'hst_topbar', 'hst_topbar_2', __( 'Message 2', 'hst-medical' ) );
	$add( 'hst_topbar', 'hst_topbar_3', __( 'Message 3', 'hst-medical' ) );

	$wpc->add_section( 'hst_banner', array( 'panel' => 'hst_home', 'title' => __( 'Banner', 'hst-medical' ) ) );
	$add( 'hst_banner', 'hst_banner_heading', __( 'Main heading', 'hst-medical' ) );
	$add( 'hst_banner', 'hst_banner_text', __( 'Text under the heading', 'hst-medical' ), 'textarea' );
	$add( 'hst_banner', 'hst_banner_button', __( 'Button text', 'hst-medical' ) );
	$add( 'hst_banner', 'hst_banner_range', __( 'Button goes to this range', 'hst-medical' ), 'range', array( 'choices' => $ranges ) );
	$add( 'hst_banner', 'hst_banner_product', __( 'Featured product (large photo)', 'hst-medical' ), 'product', array( 'choices' => $prods ) );

	$wpc->add_section( 'hst_trust', array( 'panel' => 'hst_home', 'title' => __( 'Trust strip', 'hst-medical' ), 'description' => __( 'The row under the banner. The Google rating is set in "HST Medical: shop facts" > Awards and rating.', 'hst-medical' ) ) );
	$add( 'hst_trust', 'hst_trust_heading', __( 'Genuine products: heading', 'hst-medical' ) );
	$add( 'hst_trust', 'hst_trust_langs', __( '"Authentic! Buy direct!" in other languages', 'hst-medical' ), 'textarea', array( 'description' => __( 'One phrase per line. Leave empty to use the built-in ten languages.', 'hst-medical' ) ) );
	$add( 'hst_trust', 'hst_kowa_heading', __( 'Third item: heading', 'hst-medical' ) );
	$add( 'hst_trust', 'hst_kowa_text', __( 'Third item: text', 'hst-medical' ) );

	$wpc->add_section( 'hst_headings', array( 'panel' => 'hst_home', 'title' => __( 'Section headings', 'hst-medical' ) ) );
	$add( 'hst_headings', 'hst_goals_heading', __( 'Health goals: heading', 'hst-medical' ) );
	$add( 'hst_headings', 'hst_goals_zh', __( 'Health goals: Chinese heading (optional)', 'hst-medical' ) );
	$add( 'hst_headings', 'hst_goals_intro', __( 'Health goals: intro', 'hst-medical' ), 'textarea' );
	$add( 'hst_headings', 'hst_best_heading', __( 'Bestsellers: heading', 'hst-medical' ) );
	$add( 'hst_headings', 'hst_best_zh', __( 'Bestsellers: Chinese heading (optional)', 'hst-medical' ) );
	$add( 'hst_headings', 'hst_awards_heading', __( 'Awards: heading', 'hst-medical' ) );
	$add( 'hst_headings', 'hst_awards_intro', __( 'Awards: intro', 'hst-medical' ) );
	$add( 'hst_headings', 'hst_notes_heading', __( 'Health notes: heading', 'hst-medical' ) );

	$wpc->add_section( 'hst_company', array( 'panel' => 'hst_home', 'title' => __( 'Company band', 'hst-medical' ), 'description' => __( 'The dark section near the bottom of the home page.', 'hst-medical' ) ) );
	$add( 'hst_company', 'hst_co_heading', __( 'Heading', 'hst-medical' ) );
	$add( 'hst_company', 'hst_co_text', __( 'Text', 'hst-medical' ), 'textarea' );
	for ( $n = 1; $n <= 3; $n++ ) {
		/* translators: %d: fact number */
		$add( 'hst_company', "hst_co_fact_{$n}_big", sprintf( __( 'Fact %d: number or short word', 'hst-medical' ), $n ) );
		/* translators: %d: fact number */
		$add( 'hst_company', "hst_co_fact_{$n}", sprintf( __( 'Fact %d: label', 'hst-medical' ), $n ) );
	}
} );

/* "Home page: extra section" widget area: optional content (Text, Image, Custom HTML widgets) before Health notes. */
add_action( 'widgets_init', function () {
	register_sidebar( array(
		'id'            => 'home-extra',
		'name'          => __( 'Home page: extra section', 'hst-medical' ),
		'description'   => __( 'Optional. Widgets added here appear on the home page above Health notes, for example a seasonal message or a new product announcement.', 'hst-medical' ),
		'before_widget' => '<div id="%1$s" class="widget home-widget %2$s">',
		'after_widget'  => '</div>',
		'before_title'  => '<h2 class="widget-title">',
		'after_title'   => '</h2>',
	) );
}, 20 );

/* Page-name class on <body> (page-contact, page-where-to-buy...) so page layouts need no classes inside the editor. */
add_filter( 'body_class', function ( $classes ) {
	if ( is_page() ) {
		$classes[] = 'page-' . sanitize_html_class( get_post_field( 'post_name', get_queried_object_id() ) );
	}
	return $classes;
} );

/* Long pages: anchors on each H2 written in the editor, plus "On this page" links when there are six or more (not on form pages). */
add_filter( 'the_content', function ( $html ) {
	if ( ! is_page() || ! in_the_loop() || ! is_main_query() || is_front_page() ) {
		return $html;
	}
	$links = array();
	$used  = array();
	$html  = preg_replace_callback( '#<h2>(.*?)</h2>#s', function ( $m ) use ( &$links, &$used ) {
		$text = trim( wp_strip_all_tags( $m[1] ) );
		$id   = sanitize_title( $text );
		if ( '' === $id ) {
			return $m[0];
		}
		$base = $id;
		$i    = 2;
		while ( isset( $used[ $id ] ) ) {
			$id = $base . '-' . $i++;
		}
		$used[ $id ] = true;
		$links[]     = '<li><a href="#' . esc_attr( $id ) . '">' . esc_html( $text ) . '</a></li>';
		return '<h2 id="' . esc_attr( $id ) . '">' . $m[1] . '</h2>';
	}, $html );
	if ( count( $links ) >= 6 && false === strpos( $html, 'hst-form-wrap' ) ) {
		$html = '<nav class="onpage" aria-label="' . esc_attr__( 'On this page', 'hst-medical' ) . '"><ul class="chips">' . implode( '', $links ) . '</ul></nav>' . $html;
	}
	return $html;
}, 20 );
