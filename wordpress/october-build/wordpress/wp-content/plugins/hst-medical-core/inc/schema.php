<?php
/**
 * JSON-LD: Organization + WebSite (front page), BreadcrumbList (from hst_crumbs()), Article (posts),
 * FAQPage (from [hst_faq] shortcodes on the page). Printed in the footer so crumbs/FAQs are known.
 * Product + Offer is added when EasyCart owns the product pages.
 *
 * @package HST_Medical_Core
 */

defined( 'ABSPATH' ) || exit;

function hst_org() {
	return array(
		'@type'              => 'Organization',
		'@id'                => home_url( '/#org' ),
		'name'               => 'HST Medical Pte Ltd',
		'url'                => home_url( '/' ),
		'logo'               => HSTC_URI . '/assets/img/logo-hst-kowa.png',
		'alternateName'      => array( 'HST Medical', '博诚药业' ),
		'parentOrganization' => array( '@type' => 'Organization', 'name' => 'Kowa Pharmaceutical Asia Pte. Ltd.', 'parentOrganization' => array( '@type' => 'Organization', 'name' => 'Kowa Company, Ltd.' ) ),
		'slogan'             => 'Higher, Stronger, Together',
		'award'              => array( 'Beauty Insider Health & Wellness Awards 2024: Best Hair Supplements (Shou Wu Hair Plus)', 'Beauty Insider Health & Wellness Awards 2024: Best Wellness Supplement (Sleep Aid)', 'Guardian Awards 2024 winner (Rheuma-Salve Pain Relief Balm)' ),
		'foundingDate'       => '1994',
		'address'            => array( '@type' => 'PostalAddress', 'streetAddress' => '152 Paya Lebar Road, #02-06 Citipoint Industrial Complex', 'postalCode' => '409020', 'addressLocality' => 'Singapore', 'addressCountry' => 'SG' ),
		'telephone'          => '+65 6536 5108',
		'email'              => 'contact@hstmedical.com',
		'identifier'         => array( '@type' => 'PropertyValue', 'propertyID' => 'UEN', 'value' => '199405743E' ),
		'sameAs'             => array( 'https://hstmedical.com', 'https://t.me/hstmedical' ),
	);
}

function hst_jsonld( $obj ) {
	echo '<script type="application/ld+json">' . wp_json_encode( $obj, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
}

/* [hst_faq q="Question?"]Answer[/hst_faq] — renders the accordion and queues the FAQPage entry. */
add_shortcode( 'hst_faq', function ( $atts, $content = '' ) {
	$atts = shortcode_atts( array( 'q' => '' ), $atts );
	$a    = trim( $content );
	$GLOBALS['hst_faqs'][] = array( $atts['q'], wp_strip_all_tags( $a ) );
	return '<details class="acc"><summary>' . esc_html( $atts['q'] ) . ( function_exists( 'hst_icon' ) ? hst_icon( 'plus' ) : '' ) . '</summary><div class="body"><p>' . wp_kses_post( $a ) . '</p></div></details>';
} );

add_action( 'wp_footer', function () {
	if ( is_front_page() ) {
		hst_jsonld( array(
			'@context' => 'https://schema.org',
			'@graph'   => array(
				hst_org(),
				array(
					'@type'           => 'WebSite',
					'url'             => home_url( '/' ),
					'name'            => 'HST Medical',
					'publisher'       => array( '@id' => home_url( '/#org' ) ),
					'potentialAction' => array( '@type' => 'SearchAction', 'target' => hst_store_url() . '?q={search_term_string}', 'query-input' => 'required name=search_term_string' ),
				),
			),
		) );
	}

	if ( ! empty( $GLOBALS['hst_crumbs'] ) ) {
		$list = array( array( '@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => home_url( '/' ) ) );
		foreach ( $GLOBALS['hst_crumbs'] as $i => $c ) {
			$li = array( '@type' => 'ListItem', 'position' => $i + 2, 'name' => $c[0] );
			if ( $c[1] ) {
				$li['item'] = $c[1];
			}
			$list[] = $li;
		}
		hst_jsonld( array( '@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $list ) );
	}

	if ( is_singular( 'post' ) ) {
		hst_jsonld( array(
			'@context'         => 'https://schema.org',
			'@type'            => 'Article',
			'headline'         => get_the_title(),
			'description'      => hst_meta_desc(),
			'datePublished'    => get_the_date( 'c' ),
			'dateModified'     => get_the_modified_date( 'c' ),
			'author'           => array( '@type' => 'Organization', 'name' => 'HST Medical' ),
			'publisher'        => array( '@id' => home_url( '/#org' ) ),
			'mainEntityOfPage' => get_permalink(),
		) );
	}

	if ( ! empty( $GLOBALS['hst_faqs'] ) ) {
		hst_jsonld( array(
			'@context'   => 'https://schema.org',
			'@type'      => 'FAQPage',
			'mainEntity' => array_map( function ( $f ) {
				return array( '@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => array( '@type' => 'Answer', 'text' => $f[1] ) );
			}, $GLOBALS['hst_faqs'] ),
		) );
	}
}, 5 );
