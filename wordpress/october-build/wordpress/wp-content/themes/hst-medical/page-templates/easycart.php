<?php
/**
 * Template Name: EasyCart (store, cart, account)
 *
 * Wrapper for WP EasyCart output. EasyCart renders its product posts with the store page's template, so
 * product pages use this too: no theme H1 there (EasyCart prints the product title). Cart and Account
 * pages get the standard crumbs + H1.
 *
 * @package HST_Medical
 */

defined( 'ABSPATH' ) || exit;

get_header();
$hst_is_product = function_exists( 'hst_ec_is_product' ) && hst_ec_is_product();
while ( have_posts() ) :
	the_post();
	?>
<main id="main"><div class="wrap ec-wrap<?php echo $hst_is_product ? ' ec-wrap-product' : ''; ?>">
	<?php
	if ( $hst_is_product ) {
		if ( function_exists( 'hst_product_crumbs' ) ) {
			echo hst_product_crumbs( get_queried_object_id() ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in hst_crumbs()
		}
	} else {
		hst_page_head();
	}
	the_content();
	?>
</div></main>
	<?php
endwhile;
get_footer();
