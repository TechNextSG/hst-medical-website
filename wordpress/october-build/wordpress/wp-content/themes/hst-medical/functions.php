<?php
/**
 * HST Medical: classic GeneratePress child theme ("The Dispensing Counter").
 *
 * Presentation only. Site functionality (catalogue, SEO meta, schema, llms.txt, Classic Editor enforcement,
 * EasyCart asset loading) lives in the HST Medical Core plugin, per the WordPress.org theme guidelines.
 * Without the plugin the theme still renders every page; the product blocks are simply omitted.
 *
 * @package HST_Medical
 */

defined( 'ABSPATH' ) || exit;

define( 'HST_VER', '0.3.0' );
define( 'HST_DIR', get_stylesheet_directory() );
define( 'HST_URI', get_stylesheet_directory_uri() );

if ( ! isset( $content_width ) ) {
	$content_width = 760; // px: the 68ch reading measure at the body size
}

require HST_DIR . '/inc/template-tags.php';
require HST_DIR . '/inc/product-parts.php';
require HST_DIR . '/inc/easycart-parts.php';
require HST_DIR . '/inc/customizer.php';

/* ------------------------------------------------------------------ setup */
add_action( 'after_setup_theme', function () {
	load_child_theme_textdomain( 'hst-medical', HST_DIR . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo', array( 'height' => 80, 'width' => 148, 'flex-height' => true, 'flex-width' => true ) );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support( 'responsive-embeds' );
	add_post_type_support( 'page', 'excerpt' ); // page excerpt = the lead paragraph under the H1
	add_editor_style( 'editor-style.css' );

	register_nav_menus( array(
		'primary'        => __( 'Category bar (header)', 'hst-medical' ),
		'utility'        => __( 'Utility links (top bar)', 'hst-medical' ),
		'footer-shop'    => __( 'Footer: Shop', 'hst-medical' ),
		'footer-company' => __( 'Footer: HST Medical', 'hst-medical' ),
		'footer-help'    => __( 'Footer: Help', 'hst-medical' ),
	) );
}, 20 );

add_action( 'widgets_init', function () {
	register_sidebar( array(
		'id'            => 'sidebar-1',
		'name'          => __( 'Below content', 'hst-medical' ),
		'description'   => __( 'Shown under page and post content when it has widgets.', 'hst-medical' ),
		'before_widget' => '<section id="%1$s" class="widget label %2$s"><div class="label-body">',
		'after_widget'  => '</div></section>',
		'before_title'  => '<h2 class="widget-title">',
		'after_title'   => '</h2>',
	) );
	$names = array( __( 'Footer 1 (about)', 'hst-medical' ), __( 'Footer 2', 'hst-medical' ), __( 'Footer 3', 'hst-medical' ), __( 'Footer 4', 'hst-medical' ) );
	foreach ( $names as $i => $name ) {
		register_sidebar( array(
			'id'            => 'footer-' . ( $i + 1 ),
			'name'          => $name,
			'description'   => __( 'Leave empty to use the built-in column.', 'hst-medical' ),
			'before_widget' => '<div id="%1$s" class="widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<p class="ft-h">',
			'after_title'   => '</p>',
		) );
	}
} );

/* ------------------------------------------------------------------ assets */
add_action( 'wp_enqueue_scripts', function () {
	// The child theme carries the whole design system; GeneratePress's front-end CSS/JS would fight it.
	foreach ( array( 'generate-style', 'generate-main', 'generate-mobile-style', 'generate-font-icons', 'generate-child', 'generate-widget-areas', 'generate-comments' ) as $h ) {
		wp_dequeue_style( $h );
	}
	foreach ( array( 'generate-menu', 'generate-a11y', 'generate-classlist', 'generate-dropdown-click', 'generate-back-to-top' ) as $h ) {
		wp_dequeue_script( $h );
	}

	wp_enqueue_style( 'hst-style', get_stylesheet_uri(), array(), HST_VER . '.' . filemtime( HST_DIR . '/style.css' ) );
	wp_enqueue_script( 'hst-site', HST_URI . '/assets/js/site.js', array(), HST_VER . '.' . filemtime( HST_DIR . '/assets/js/site.js' ), array( 'in_footer' => true, 'strategy' => 'defer' ) );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}, 100 );

// Self-hosted Noto Sans (SIL OFL 1.1, assets/fonts/OFL.txt): preload the Latin subset used on every page.
add_action( 'wp_head', function () {
	echo '<link rel="preload" href="' . esc_url( HST_URI . '/assets/fonts/noto-sans-latin.woff2' ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
}, 1 );

/* ------------------------------------------------------------------ WP EasyCart */
// EasyCart renders its product posts (post type ec_store) as pages; give them the EasyCart wrapper template.
add_filter( 'template_include', function ( $template ) {
	if ( hst_ec_is_product() ) {
		$t = locate_template( 'page-templates/easycart.php' );
		return $t ? $t : $template;
	}
	return $template;
}, 99 );

/** Is this request an EasyCart screen (product, store, cart, account)? */
/** EasyCart product request? (EasyCart rewrites these to look like pages, so check the original query var.) */
function hst_ec_is_product() {
	global $wp;
	return isset( $wp->query_vars['post_type'] ) && 'ec_store' === $wp->query_vars['post_type'];
}

function hst_is_easycart() {
	if ( hst_ec_is_product() ) {
		return true;
	}
	return is_page() && 'page-templates/easycart.php' === get_page_template_slug( get_queried_object_id() );
}

add_action( 'wp_enqueue_scripts', function () {
	if ( hst_is_easycart() ) {
		wp_enqueue_style( 'hst-easycart', HST_URI . '/assets/css/easycart.css', array( 'hst-style' ), HST_VER . '.' . filemtime( HST_DIR . '/assets/css/easycart.css' ) );
		wp_enqueue_script( 'hst-easycart', HST_URI . '/assets/js/easycart.js', array(), HST_VER . '.' . filemtime( HST_DIR . '/assets/js/easycart.js' ), array( 'in_footer' => true, 'strategy' => 'defer' ) );
	}
}, 1000 );

// Progressive-enhancement flag before first paint (CSS hides JS-only affordances without it).
add_action( 'wp_head', function () {
	wp_print_inline_script_tag( "document.documentElement.classList.add('js');" );
}, 1 );
