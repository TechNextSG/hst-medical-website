<?php
/**
 * Template Name: Store (all products)
 *
 * Sidebar categories + toolbar (search, result count) + product grid. Search and category filters work
 * in place via site.js; every category is also a real URL. When EasyCart owns the catalogue, the grid is
 * replaced by [ec_store] inside the same wrapper.
 *
 * @package HST_Medical
 */

defined( 'ABSPATH' ) || exit;

get_header();
while ( have_posts() ) :
	the_post();
	?>
<main id="main"><div class="wrap">
	<?php hst_page_head(); ?>
	<?php if ( hst_has_catalogue() ) : $hst_n = hst_product_count(); ?>
<div class="store">
	<?php echo hst_store_sidebar(); // phpcs:ignore ?>
  <div class="store-main">
	<?php the_content(); ?>
    <div class="toolbar">
      <h2 class="result" id="result">
		<?php
		/* translators: 1: products shown, 2: total products */
		printf( esc_html__( 'Showing %1$d of %2$d products', 'hst-medical' ), (int) $hst_n, (int) $hst_n );
		?>
      </h2>
      <div class="toolbar-tools"><form class="tsearch" action="" onsubmit="return false"><label class="screen-reader-text" for="q"><?php esc_html_e( 'Search these products', 'hst-medical' ); ?></label><?php echo hst_icon( 'search' ); // phpcs:ignore ?><input id="q" type="search" name="q" placeholder="<?php esc_attr_e( 'Filter by name or need', 'hst-medical' ); ?>" autocomplete="off"></form><?php echo hst_sort_form(); // phpcs:ignore ?></div>
    </div>
    <div class="empty" id="shop-empty" hidden><b><?php esc_html_e( 'No match.', 'hst-medical' ); ?></b> <?php esc_html_e( 'Try a shorter word, or start from a category on the left.', 'hst-medical' ); ?></div>
	<?php echo hst_product_grid( hst_sort_items( hst_catalogue()['products'] ), 'shop-grid' ); // phpcs:ignore ?>
  </div>
</div>
	<?php else : ?>
		<?php the_content(); ?>
		<?php echo hst_catalogue_notice(); // phpcs:ignore ?>
	<?php endif; ?>
</div></main>
	<?php
endwhile;
get_footer();
