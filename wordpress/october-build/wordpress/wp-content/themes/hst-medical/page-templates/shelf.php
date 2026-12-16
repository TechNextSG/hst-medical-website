<?php
/**
 * Template Name: Shelf (category)
 *
 * The page slug is the shelf id (e.g. pain-relief). Editor content above <!--more--> = an optional
 * short intro; below <!--more--> = the FAQ
 * ([hst_faq q="..."]answer[/hst_faq]).
 *
 * @package HST_Medical
 */

defined( 'ABSPATH' ) || exit;

get_header();
while ( have_posts() ) :
	the_post();
	$hst_cid   = get_post_field( 'post_name' );
	$hst_parts = get_extended( get_post_field( 'post_content' ) );
	$hst_guide = trim( $hst_parts['main'] );
	// below <!--more-->: [hst_faq] shortcodes, plus optional range copy (from the live site's landing pages)
	$hst_ext   = trim( $hst_parts['extended'] );
	$hst_faq   = preg_match_all( '/\[hst_faq\b.*?\[\/hst_faq\]/s', $hst_ext, $hst_m ) ? implode( "\n", $hst_m[0] ) : '';
	$hst_story = trim( preg_replace( '/\[hst_faq\b.*?\[\/hst_faq\]/s', '', $hst_ext ) );
	?>
<main id="main"><div class="wrap">
	<?php hst_page_head(); ?>
	<?php if ( hst_has_catalogue() ) : $hst_items = hst_cat_products( $hst_cid ); ?>
<div class="store">
	<?php echo hst_store_sidebar( $hst_cid ); // phpcs:ignore ?>
  <div class="store-main">
		<?php if ( $hst_guide ) : ?>
    <div class="shelf-intro"><?php echo apply_filters( 'the_content', $hst_guide ); // phpcs:ignore -- core content filter ?></div>
		<?php endif; ?>
    <div class="toolbar"><h2 class="result">
		<?php
		/* translators: %d: number of products in this category */
		printf( esc_html( _n( '%d product', '%d products', count( $hst_items ), 'hst-medical' ) ), count( $hst_items ) );
		?>
    </h2><?php echo hst_sort_form(); // phpcs:ignore ?></div>
		<?php echo hst_product_grid( hst_sort_items( $hst_items ) ); // phpcs:ignore ?>
		<?php if ( $hst_story ) : ?>
    <section class="shelf-story article-body" aria-label="<?php esc_attr_e( 'About this range', 'hst-medical' ); ?>"><?php echo apply_filters( 'the_content', $hst_story ); // phpcs:ignore -- core content filter ?></section>
		<?php endif; ?>
		<?php if ( $hst_faq ) : ?>
    <section class="faq" aria-labelledby="h-faq">
      <h2 id="h-faq"><?php esc_html_e( 'Questions about this range', 'hst-medical' ); ?></h2>
      <div class="faq-list"><?php echo do_shortcode( $hst_faq ); // phpcs:ignore ?></div>
      <p class="caution"><?php esc_html_e( 'General guidance only. Always read the label and follow directions for use. See a pharmacist or doctor if symptoms persist.', 'hst-medical' ); ?></p>
    </section>
		<?php endif; ?>
  </div>
</div>
	<?php else : ?>
		<?php echo hst_catalogue_notice(); // phpcs:ignore ?>
	<?php endif; ?>
</div></main>
	<?php
endwhile;
get_footer();
