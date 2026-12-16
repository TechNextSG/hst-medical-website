<?php
/**
 * Header: utility bar, masthead (logo, search, cart), category bar. Pharmacy-chain store conventions.
 *
 * @package HST_Medical
 */

defined( 'ABSPATH' ) || exit;
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#main"><?php esc_html_e( 'Skip to content', 'hst-medical' ); ?></a>
<div class="live" id="live" aria-live="polite" aria-atomic="true"></div>
<?php if ( ! get_option( 'blog_public' ) ) : ?>
<p class="staging"><?php esc_html_e( 'Staging site: not indexed, orders are not fulfilled.', 'hst-medical' ); ?></p>
<?php endif; ?>

<div class="topbar">
  <div class="wrap topbar-in">
    <ul class="usp">
      <?php
      // Appearance > Customize > Home page > Top bar messages
      foreach ( array( 1 => 'truck', 2 => 'shield', 3 => 'store' ) as $hst_n => $hst_ic ) {
          $hst_msg = trim( (string) hst_mod( 'hst_topbar_' . $hst_n ) );
          if ( '' !== $hst_msg ) {
              echo '<li>' . hst_icon( $hst_ic ) . esc_html( $hst_msg ) . '</li>'; // phpcs:ignore WordPress.Security.EscapeOutput -- static icon
          }
      }
      ?>
    </ul>
    <nav class="toplinks" aria-label="<?php esc_attr_e( 'Company', 'hst-medical' ); ?>"><?php hst_plain_links( 'utility' ); ?></nav>
  </div>
</div>

<header class="masthead">
  <div class="wrap masthead-in">
    <button class="nav-toggle" type="button" aria-label="<?php esc_attr_e( 'Open categories menu', 'hst-medical' ); ?>" aria-expanded="false" aria-controls="site-nav"><?php echo hst_icon( 'menu' ); // phpcs:ignore ?></button>
    <a class="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" aria-label="<?php /* translators: %s: site name */ echo esc_attr( sprintf( __( '%s home', 'hst-medical' ), get_bloginfo( 'name' ) ) ); ?>"><?php echo hst_logo( 'header' ); // phpcs:ignore WordPress.Security.EscapeOutput -- core image markup ?></a>
    <?php get_search_form( array( 'hst' => 'header' ) ); ?>
    <?php
    $hst_cart  = function_exists( 'hst_cart_summary' ) ? hst_cart_summary() : null;
    $hst_items = $hst_cart ? (int) $hst_cart['items'] : 0;
    /* translators: %d: number of items in the cart */
    $hst_cart_label = sprintf( _n( 'Cart, %d item', 'Cart, %d items', $hst_items, 'hst-medical' ), $hst_items );
    ?>
    <div class="actions">
      <?php $hst_acct = (int) get_option( 'ec_option_accountpage' ); if ( $hst_acct ) : ?>
      <a class="action" href="<?php echo esc_url( get_permalink( $hst_acct ) ); ?>"><?php echo hst_icon( 'user' ); // phpcs:ignore ?><span><?php esc_html_e( 'Account', 'hst-medical' ); ?></span></a>
      <?php endif; ?>
      <a class="action bag" href="<?php echo esc_url( hst_cart_url() ); ?>" aria-label="<?php echo esc_attr( $hst_cart_label ); ?>"><?php echo hst_icon( 'bag' ); // phpcs:ignore ?><span><?php esc_html_e( 'Cart', 'hst-medical' ); ?></span><span class="count"<?php echo $hst_items ? '' : ' hidden'; ?>><?php echo (int) $hst_items; ?></span><span class="sub"<?php echo $hst_items ? '' : ' hidden'; ?>><?php echo esc_html( hst_money( $hst_cart ? $hst_cart['subtotal'] : 0 ) ); ?></span></a>
    </div>
  </div>
  <nav class="catbar" id="site-nav" aria-label="<?php esc_attr_e( 'Product categories', 'hst-medical' ); ?>">
    <div class="wrap">
      <ul class="catbar-list"><?php hst_nav_items( 'primary' ); ?></ul>
      <ul class="catbar-extra"><?php hst_nav_items( 'utility' ); ?></ul>
    </div>
  </nav>
</header>
