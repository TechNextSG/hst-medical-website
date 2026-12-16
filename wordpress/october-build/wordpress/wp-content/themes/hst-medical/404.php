<?php
/**
 * Not found.
 *
 * @package HST_Medical
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main"><div class="wrap">
<section class="notfound">
  <h1><?php esc_html_e( 'We could not find that page', 'hst-medical' ); ?></h1>
  <p class="lead"><?php esc_html_e( 'The link may be old, or the product has moved. Search the store or start from a category.', 'hst-medical' ); ?></p>
  <?php get_search_form( array( 'hst' => 'large' ) ); ?>
  <ul class="chips">
    <li><a href="<?php echo esc_url( hst_link_shelf( 'pain-relief' ) ); ?>"><?php esc_html_e( 'Pain relief', 'hst-medical' ); ?></a></li>
    <li><a href="<?php echo esc_url( hst_link_shelf( 'cough-cold-flu' ) ); ?>"><?php esc_html_e( 'Cough & cold', 'hst-medical' ); ?></a></li>
    <li><a href="<?php echo esc_url( hst_link_shelf( 'kids' ) ); ?>"><?php esc_html_e( 'Kids', 'hst-medical' ); ?></a></li>
    <li><a href="<?php echo esc_url( hst_link_store() ); ?>"><?php esc_html_e( 'All products', 'hst-medical' ); ?></a></li>
    <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'hst-medical' ); ?></a></li>
  </ul>
</section>
</div></main>
<?php
get_footer();
