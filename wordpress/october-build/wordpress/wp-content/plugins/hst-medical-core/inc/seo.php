<?php
/**
 * Lightweight SEO: per-page title + meta description (editor fields _hst_title / _hst_desc), Open Graph,
 * llms.txt from the theme root. No SEO-plugin lock-in; noindex follows Settings > Reading (blog_public).
 *
 * @package HST_Medical_Core
 */

defined( 'ABSPATH' ) || exit;

/* Editor fields: SEO title + meta description (pages and posts; REST-writable for the import scripts). */
add_action( 'init', function () {
	foreach ( array( 'page', 'post' ) as $type ) {
		foreach ( array( '_hst_title', '_hst_desc' ) as $key ) {
			register_post_meta( $type, $key, array(
				'type'          => 'string',
				'single'        => true,
				'show_in_rest'  => true,
				'auth_callback' => function () {
					return current_user_can( 'edit_posts' );
				},
			) );
		}
	}
} );

add_action( 'add_meta_boxes', function () {
	foreach ( array( 'page', 'post' ) as $type ) {
		add_meta_box( 'hstc-seo', __( 'Search & sharing', 'hst-medical-core' ), 'hstc_seo_box', $type, 'normal', 'high' );
	}
} );

function hstc_seo_box( $post ) {
	wp_nonce_field( 'hstc_seo', 'hstc_seo_nonce' );
	printf(
		'<p><label for="hstc-title"><strong>%1$s</strong></label><br><input type="text" class="widefat" id="hstc-title" name="_hst_title" value="%2$s" maxlength="70"></p>'
		. '<p><label for="hstc-desc"><strong>%3$s</strong></label><br><textarea class="widefat" id="hstc-desc" name="_hst_desc" rows="3" maxlength="170">%4$s</textarea></p>',
		esc_html__( 'Title tag (leave empty for the page title)', 'hst-medical-core' ),
		esc_attr( get_post_meta( $post->ID, '_hst_title', true ) ),
		esc_html__( 'Meta description (leave empty for the excerpt)', 'hst-medical-core' ),
		esc_textarea( get_post_meta( $post->ID, '_hst_desc', true ) )
	);
}

add_action( 'save_post', function ( $post_id ) {
	if ( ! isset( $_POST['hstc_seo_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['hstc_seo_nonce'] ), 'hstc_seo' ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	foreach ( array( '_hst_title', '_hst_desc' ) as $key ) {
		if ( isset( $_POST[ $key ] ) ) {
			update_post_meta( $post_id, $key, sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) );
		}
	}
} );

function hst_meta_desc() {
	if ( is_front_page() ) {
		$id = (int) get_option( 'page_on_front' );
	} elseif ( is_home() ) {
		$id = (int) get_option( 'page_for_posts' );
	} elseif ( is_singular() ) {
		$id = get_queried_object_id();
	} else {
		return get_bloginfo( 'description' );
	}
	$d = $id ? get_post_meta( $id, '_hst_desc', true ) : '';
	if ( ! $d && $id ) {
		$d = wp_strip_all_tags( get_the_excerpt( $id ) );
	}
	return $d ? $d : get_bloginfo( 'description' );
}

add_filter( 'pre_get_document_title', function ( $title ) {
	$id = is_front_page() ? (int) get_option( 'page_on_front' ) : ( is_home() ? (int) get_option( 'page_for_posts' ) : ( is_singular() ? get_queried_object_id() : 0 ) );
	$t  = $id ? get_post_meta( $id, '_hst_title', true ) : '';
	return $t ? $t : $title;
} );

add_action( 'wp_head', function () {
	global $wp;
	if ( isset( $wp->query_vars['post_type'] ) && 'ec_store' === $wp->query_vars['post_type'] ) {
		return; // EasyCart prints its own description, Open Graph and Product schema on product pages
	}
	$title = wp_get_document_title();
	$desc  = hst_meta_desc();
	$url   = is_singular() ? get_permalink() : ( is_front_page() ? home_url( '/' ) : home_url( add_query_arg( array() ) ) );
	$img   = HSTC_URI . '/assets/img/og-cover.png';
	if ( is_singular() && has_post_thumbnail() ) {
		$img = get_the_post_thumbnail_url( null, 'large' );
	}
	printf( '<meta name="description" content="%s">' . "\n", esc_attr( $desc ) );
	printf( '<meta property="og:title" content="%s">' . "\n", esc_attr( $title ) );
	printf( '<meta property="og:description" content="%s">' . "\n", esc_attr( $desc ) );
	printf( '<meta property="og:type" content="%s">' . "\n", is_singular( 'post' ) ? 'article' : 'website' );
	printf( '<meta property="og:url" content="%s">' . "\n", esc_url( $url ) );
	echo '<meta property="og:site_name" content="HST Medical">' . "\n";
	printf( '<meta property="og:image" content="%s">' . "\n", esc_url( $img ) );
	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
}, 3 );

/* llms.txt (GEO): plain-text entity map for AI crawlers, generated from the catalogue + published pages. */
add_action( 'init', function () {
	add_rewrite_rule( '^llms\.txt$', 'index.php?hst_llms=1', 'top' );
} );
add_filter( 'query_vars', function ( $v ) {
	$v[] = 'hst_llms';
	return $v;
} );
add_filter( 'redirect_canonical', function ( $redirect ) {
	return get_query_var( 'hst_llms' ) ? false : $redirect; // keep /llms.txt, no trailing slash
} );
add_action( 'template_redirect', function () {
	if ( ! get_query_var( 'hst_llms' ) ) {
		return;
	}
	$c = hst_catalogue();
	$l = array( '# HST Medical', '', '> HST Medical Pte Ltd (博诚药业; Singapore, incorporated 1994, rooted in the Heng Say Tong medical hall founded 1930; part of Kowa Pharmaceutical Asia since 29 May 2026) formulates and supplies health supplements and pain-relief remedies under the HST Medical®, Heritage®, Rheuma-Salve® and Zoo-Vite® brands. Products are sold at Guardian, Watsons, NHGP pharmacies, Essentials Pharmacy and FairPrice Online, and shipped from this store in SGD (prices include 9% GST; free Singapore delivery above S$30, S$1.99 otherwise; overseas express and standard shipping). Awards: Beauty Insider Health & Wellness Awards 2024 (Shou Wu Hair Plus, Sleep Aid), Guardian Awards 2024 (Rheuma-Salve Pain Relief Balm). Rated 5.0 on Google (Trustindex).', '', '## Ranges' );
	foreach ( $c['cat_order'] as $cid ) {
		$l[] = sprintf( '- [%s](%s): %s', $c['categories'][ $cid ]['name'], hst_shelf_url( $cid ), $c['categories'][ $cid ]['blurb'] );
	}
	$l[] = '';
	$l[] = '## Featured products (Premium Pain Relief; Cough, Cold & Flu)';
	foreach ( $c['products'] as $p ) {
		if ( $p['focus'] ) {
			$l[] = sprintf( '- [%s](%s): for %s. %s. %s.', $p['name'], hst_product_url( $p['slug'] ), strtolower( $p['for'] ), $p['size'], hst_money( $p['price'] ) );
		}
	}
	$l[] = '';
	$l[] = '## All products';
	foreach ( $c['products'] as $p ) {
		if ( ! $p['focus'] ) {
			$l[] = sprintf( '- [%s](%s): %s, %s, %s', $p['name'], hst_product_url( $p['slug'] ), $p['brand_label'], $p['size'], hst_money( $p['price'] ) );
		}
	}
	$l[] = '';
	$l[] = '## Company';
	foreach ( get_pages( array( 'sort_column' => 'menu_order,post_title', 'parent' => 0 ) ) as $pg ) {
		if ( (int) get_option( 'page_on_front' ) === $pg->ID ) {
			continue;
		}
		$l[] = sprintf( '- [%s](%s)', $pg->post_title, get_permalink( $pg ) );
	}
	header( 'Content-Type: text/plain; charset=utf-8' );
	echo implode( "\n", $l ) . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput -- plain text
	exit;
} );

/*
 * WP EasyCart bug: on product pages its og:image is built with plugin_dir_url(), which returns the folder and
 * drops the file name (".../products/pics1/"). Social shares then have no image. On EasyCart product requests
 * only, buffer <head> and complete the URL with the product's packshot.
 */
add_action( 'wp_head', function () {
	global $wp;
	if ( isset( $wp->query_vars['post_type'] ) && 'ec_store' === $wp->query_vars['post_type'] ) {
		ob_start( 'hstc_fix_easycart_og_image' );
		add_action( 'wp_head', function () {
			if ( ob_get_level() ) {
				ob_end_flush();
			}
		}, PHP_INT_MAX );
	}
}, -1000 );

function hstc_fix_easycart_og_image( $head ) {
	if ( false === strpos( $head, '/products/pics1/"' ) ) {
		return $head;
	}
	global $wpdb;
	$post = get_post( get_queried_object_id() );
	if ( ! $post || ! preg_match( '/\[ec_store modelnumber="([^"]+)"\]/', $post->post_content, $m ) ) {
		return $head;
	}
	$image = $wpdb->get_var( $wpdb->prepare( 'SELECT image1 FROM ec_product WHERE model_number = %s', $m[1] ) );
	if ( ! $image ) {
		return $head;
	}
	return str_replace( '/wp-easycart-data/products/pics1/"', '/wp-easycart-data/products/pics1/' . rawurlencode( $image ) . '"', $head );
}
