<?php
/**
 * Template helpers: icons, menus, logo, breadcrumbs, store links.
 *
 * @package HST_Medical
 */

defined( 'ABSPATH' ) || exit;

/** One stroke-icon family (24px grid, 1.6px stroke, currentColor). */
function hst_icon( $name ) {
	static $paths = array(
		'tick'    => '<path d="M20 6 9 17l-5-5"/>',
		'plus'    => '<path d="M12 5v14M5 12h14"/>',
		'arrow'   => '<path d="M5 12h14M13 6l6 6-6 6"/>',
		'chevron' => '<path d="m9 6 6 6-6 6"/>',
		'bag'     => '<path d="M5 8h14l-1 12H6z"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/>',
		'search'  => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
		'menu'    => '<path d="M4 7h16M4 12h16M4 17h16"/>',
		'close'   => '<path d="M6 6l12 12M18 6 6 18"/>',
		'user'    => '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>',
		'truck'   => '<path d="M3 6h11v10H3zM14 10h4l3 3v3h-7"/><circle cx="7" cy="17.5" r="1.8"/><circle cx="17" cy="17.5" r="1.8"/>',
		'shield'  => '<path d="M12 3 5 6v5c0 4.5 3 8 7 10 4-2 7-5.5 7-10V6z"/><path d="m9 12 2 2 4-4"/>',
		'store'   => '<path d="M4 10v10h16V10M3 6l2-3h14l2 3v2a3 3 0 0 1-6 0 3 3 0 0 1-6 0 3 3 0 0 1-6 0z"/><path d="M10 20v-5h4v5"/>',
		'leaf'    => '<path d="M5 19c0-8 5-13 14-14 0 9-5 14-13 14z"/><path d="M5 19 13 11"/>',
		'flask'   => '<path d="M9 3h6M10 3v6l-5 9a2 2 0 0 0 2 3h10a2 2 0 0 0 2-3l-5-9V3"/><path d="M7.5 15h9"/>',
		'pin'     => '<path d="M12 21s-7-6.2-7-11a7 7 0 0 1 14 0c0 4.8-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/>',
		'mail'    => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
		'award'   => '<circle cx="12" cy="9" r="5.5"/><path d="m8.6 13.4-1.6 7.6 5-2.6 5 2.6-1.6-7.6"/>',
		'send'    => '<path d="M21 3 3 10.4l7.2 2.4L12.6 20z"/><path d="m10.2 12.8 4.6-4.6"/>',
		'play'    => '<path d="M8 5.5v13l10.5-6.5z"/>',
	);
	return isset( $paths[ $name ] ) ? '<svg class="ic ic-' . esc_attr( $name ) . '" viewBox="0 0 24 24" aria-hidden="true" focusable="false">' . $paths[ $name ] . '</svg>' : '';
}

if ( ! function_exists( 'hst_money' ) ) {
	function hst_money( $v ) {
		return $v ? sprintf( 'S$%.2f', $v ) : __( 'Price on request', 'hst-medical' );
	}
}

if ( ! function_exists( 'hst_url' ) ) {
	/** Site URL for a path, e.g. hst_url( 'shop/pain-relief/' ). */
	function hst_url( $path = '' ) {
		return home_url( '/' . ltrim( $path, '/' ) );
	}
}

/** Is the catalogue (HST Medical Core plugin) available? */
function hst_has_catalogue() {
	return function_exists( 'hst_catalogue' ) && ! empty( hst_catalogue()['products'] );
}

/* Store URLs: the plugin owns them (EasyCart repoint); plain page URLs otherwise. */
function hst_link_store() {
	return function_exists( 'hst_store_url' ) ? hst_store_url() : hst_url( 'shop/' );
}
function hst_link_shelf( $cid ) {
	return function_exists( 'hst_shelf_url' ) ? hst_shelf_url( $cid ) : hst_url( $cid ? 'shop/' . $cid . '/' : 'shop/' );
}

function hst_cart_url() {
	$id = (int) get_option( 'ec_option_cartpage' );
	return $id ? get_permalink( $id ) : hst_url( 'cart/' );
}

/** Site logo: the Customizer logo, else the site title as text. */
function hst_logo( $context = 'header' ) {
	$id = (int) get_theme_mod( 'custom_logo' );
	if ( $id ) {
		$img = wp_get_attachment_image( $id, 'full', false, array(
			'class'    => 'custom-logo',
			'alt'      => get_bloginfo( 'name' ),
			'loading'  => 'header' === $context ? false : 'lazy',
			'decoding' => 'async',
		) );
		if ( $img ) {
			return $img;
		}
	}
	return '<span class="site-title">' . esc_html( get_bloginfo( 'name' ) ) . '</span>';
}

/** Built-in menu contents, used until an editor assigns a menu to the location. */
function hst_default_menu( $location ) {
	$menus = array(
		'primary'        => array(
			array( __( 'All products', 'hst-medical' ), 'shop/' ),
			array( __( 'Pain relief', 'hst-medical' ), 'shop/pain-relief/' ),
			array( __( 'Cough & cold', 'hst-medical' ), 'shop/cough-cold-flu/' ),
			array( __( 'Bones & joints', 'hst-medical' ), 'shop/bones-joints/' ),
			array( __( 'Immunity', 'hst-medical' ), 'shop/immunity-allergy/' ),
			array( __( 'Tonics', 'hst-medical' ), 'shop/immunity-energy/' ),
			array( __( 'Sleep', 'hst-medical' ), 'shop/stress-sleep/' ),
			array( __( 'Kids', 'hst-medical' ), 'shop/kids/' ),
			array( __( 'Beauty', 'hst-medical' ), 'shop/beauty-wellness/' ),
			array( __( 'Health notes', 'hst-medical' ), 'blog/' ),
		),
		'utility'        => array( array( __( 'Where to buy', 'hst-medical' ), 'where-to-buy/' ), array( __( 'Trade enquiries', 'hst-medical' ), 'resellers/' ), array( __( 'About us', 'hst-medical' ), 'about/' ), array( __( 'Contact', 'hst-medical' ), 'contact/' ) ),
		'footer-shop'    => array( array( __( 'Pain relief', 'hst-medical' ), 'shop/pain-relief/' ), array( __( 'Cough, cold & flu', 'hst-medical' ), 'shop/cough-cold-flu/' ), array( __( 'Kids', 'hst-medical' ), 'shop/kids/' ), array( __( 'Sleep', 'hst-medical' ), 'shop/stress-sleep/' ), array( __( 'Tonics', 'hst-medical' ), 'shop/immunity-energy/' ), array( __( 'All products', 'hst-medical' ), 'shop/' ) ),
		'footer-company' => array( array( __( 'About us', 'hst-medical' ), 'about/' ), array( __( 'Our brands', 'hst-medical' ), 'brands/' ), array( __( 'Where to buy', 'hst-medical' ), 'where-to-buy/' ), array( __( 'Trade and resellers', 'hst-medical' ), 'resellers/' ), array( __( 'Health notes', 'hst-medical' ), 'blog/' ) ),
		'footer-help'    => array( array( __( 'Contact us', 'hst-medical' ), 'contact/' ), array( __( 'Your cart', 'hst-medical' ), 'cart/' ), array( __( 'Privacy', 'hst-medical' ), 'privacy/' ) ),
	);
	$out = array();
	foreach ( isset( $menus[ $location ] ) ? $menus[ $location ] : array() as $m ) {
		$out[] = array( 'title' => $m[0], 'url' => 0 === strpos( $m[1], 'mailto:' ) ? $m[1] : hst_url( $m[1] ) );
	}
	return $out;
}

/** Menu items for a location as [title, url], falling back to the built-in set. */
function hst_menu_items( $location ) {
	$locations = get_nav_menu_locations();
	if ( ! empty( $locations[ $location ] ) ) {
		$items = wp_get_nav_menu_items( $locations[ $location ] );
		if ( $items ) {
			return array_map( function ( $i ) {
				return array( 'title' => $i->title, 'url' => $i->url );
			}, $items );
		}
	}
	return hst_default_menu( $location );
}

/** Is this URL the current page, or the section that owns it? */
function hst_is_current( $url ) {
	$here = trailingslashit( strtok( home_url( add_query_arg( array() ) ), '?' ) );
	$url  = trailingslashit( $url );
	if ( trailingslashit( home_url( '/' ) ) === $url ) {
		return false;
	}
	if ( $here === $url ) {
		return true;
	}
	$blog = (int) get_option( 'page_for_posts' );
	if ( ( is_singular( 'post' ) || is_home() ) && $blog ) {
		return trailingslashit( get_permalink( $blog ) ) === $url;
	}
	return false;
}

/** Menu as <li><a> items (category bar). */
function hst_nav_items( $location ) {
	foreach ( hst_menu_items( $location ) as $item ) {
		$cur = hst_is_current( $item['url'] );
		printf( '<li><a href="%s"%s>%s</a></li>', esc_url( $item['url'] ), $cur ? ' class="is-current" aria-current="page"' : '', esc_html( $item['title'] ) );
	}
}

/** Menu as bare links (utility bar). */
function hst_plain_links( $location ) {
	foreach ( hst_menu_items( $location ) as $item ) {
		printf( '<a href="%s">%s</a>', esc_url( $item['url'] ), esc_html( $item['title'] ) );
	}
}

/** Footer list: <ul><li><a>. */
function hst_footer_list( $location ) {
	echo '<ul>';
	foreach ( hst_menu_items( $location ) as $item ) {
		printf( '<li><a href="%s">%s</a></li>', esc_url( $item['url'] ), esc_html( $item['title'] ) );
	}
	echo '</ul>';
}

/**
 * Breadcrumbs. $items = [ [label, url|null], ... ] after Home. Queues the BreadcrumbList for the core plugin's schema.
 */
function hst_crumbs( $items ) {
	$GLOBALS['hst_crumbs'] = $items;
	$out = '<nav class="crumbs" aria-label="' . esc_attr__( 'Breadcrumb', 'hst-medical' ) . '"><ol><li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'hst-medical' ) . '</a></li>';
	foreach ( $items as $c ) {
		$out .= $c[1]
			? '<li><a href="' . esc_url( $c[1] ) . '">' . esc_html( $c[0] ) . '</a></li>'
			: '<li aria-current="page">' . esc_html( $c[0] ) . '</li>';
	}
	return $out . '</ol></nav>';
}

/** Default crumb trail for the current request (pages, posts, blog index). */
function hst_auto_crumbs() {
	$blog  = (int) get_option( 'page_for_posts' );
	$notes = array( $blog ? get_the_title( $blog ) : __( 'Health notes', 'hst-medical' ), $blog ? get_permalink( $blog ) : home_url( '/' ) );
	if ( is_singular( 'post' ) ) {
		return hst_crumbs( array( $notes, array( get_the_title(), null ) ) );
	}
	if ( is_home() ) {
		return hst_crumbs( array( array( $notes[0], null ) ) );
	}
	if ( is_page() ) {
		$trail = array();
		foreach ( array_reverse( get_post_ancestors( get_the_ID() ) ) as $a ) {
			$trail[] = array( get_the_title( $a ), get_permalink( $a ) );
		}
		$trail[] = array( get_the_title(), null );
		return hst_crumbs( $trail );
	}
	return '';
}

/** Shown on store templates when the HST Medical Core plugin (product catalogue) is not active. */
function hst_catalogue_notice() {
	if ( current_user_can( 'activate_plugins' ) ) {
		return '<div class="empty"><b>' . esc_html__( 'Products are not available.', 'hst-medical' ) . '</b> ' . esc_html__( 'Activate the HST Medical Core plugin to show the product catalogue here.', 'hst-medical' ) . '</div>';
	}
	return '';
}

/** Standard page heading block: crumbs, H1, optional lead. */
function hst_page_head( $title = null, $lead = null ) {
	$title = null === $title ? get_the_title() : $title;
	$lead  = null === $lead ? ( has_excerpt() ? get_the_excerpt() : '' ) : $lead;
	echo hst_auto_crumbs(); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in hst_crumbs()
	echo '<header class="page-head"><h1>' . esc_html( $title ) . '</h1>';
	if ( $lead ) {
		echo '<p class="lead">' . esc_html( $lead ) . '</p>';
	}
	echo '</header>';
}

/** Breadcrumbs for an EasyCart product page: Home > All products > Range > Product. */
function hst_product_crumbs( $post_id ) {
	$trail = array( array( __( 'All products', 'hst-medical' ), hst_link_store() ) );
	$p     = function_exists( 'hst_product_for_post' ) ? hst_product_for_post( $post_id ) : null;
	if ( $p && function_exists( 'hst_catalogue' ) ) {
		$c = hst_catalogue();
		if ( isset( $c['categories'][ $p['category'] ] ) ) {
			$trail[] = array( $c['categories'][ $p['category'] ]['name'], hst_link_shelf( $p['category'] ) );
		}
	}
	$trail[] = array( get_the_title( $post_id ), null );
	return hst_crumbs( $trail );
}

/** True when the post content already shows its featured image (migrated posts often do), so it is not printed twice. */
function hst_content_has_thumbnail() {
	$id = get_post_thumbnail_id();
	return $id && false !== strpos( (string) get_post_field( 'post_content' ), 'wp-image-' . $id . '"' );
}
