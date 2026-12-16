<?php
/**
 * Footer: assurance row, four Classic Widget columns (each falls back to a built-in column), legal bar.
 *
 * @package HST_Medical
 */

defined( 'ABSPATH' ) || exit;

$hst_site = function_exists( 'hst_site' ) ? hst_site() : array();
$hst_c    = isset( $hst_site['contact'] ) ? $hst_site['contact'] : array();
$hst_free = function_exists( 'hst_money_short' ) && ! empty( $hst_site['delivery']['free_above'] ) ? hst_money_short( $hst_site['delivery']['free_above'] ) : 'S$30';
$hst_cols = array(
	'footer-2' => array( __( 'Shop', 'hst-medical' ), 'footer-shop' ),
	'footer-3' => array( __( 'HST Medical', 'hst-medical' ), 'footer-company' ),
	'footer-4' => array( __( 'Help', 'hst-medical' ), 'footer-help' ),
);
?>
<section class="assure" aria-label="<?php esc_attr_e( 'Why buy from HST Medical', 'hst-medical' ); ?>">
  <div class="wrap assure-in">
    <div><?php echo hst_icon( 'truck' ); // phpcs:ignore ?><p><b><?php esc_html_e( 'Free Singapore delivery', 'hst-medical' ); ?></b><?php /* translators: %s: amount */ echo esc_html( sprintf( __( 'On orders above %s; we ship overseas too', 'hst-medical' ), $hst_free ) ); ?></p></div>
    <div><?php echo hst_icon( 'shield' ); // phpcs:ignore ?><p><b><?php esc_html_e( '100% genuine', 'hst-medical' ); ?></b><?php esc_html_e( 'Direct from HST Medical, a Singapore name since 1994', 'hst-medical' ); ?></p></div>
    <div><?php echo hst_icon( 'flask' ); // phpcs:ignore ?><p><b><?php esc_html_e( 'East meets West', 'hst-medical' ); ?></b><?php esc_html_e( 'Formulated by TCM and Western-trained professionals', 'hst-medical' ); ?></p></div>
    <div><?php echo hst_icon( 'store' ); // phpcs:ignore ?><p><b><?php esc_html_e( 'Also in pharmacies', 'hst-medical' ); ?></b><?php esc_html_e( 'Guardian, Watsons and NHGP', 'hst-medical' ); ?></p></div>
  </div>
</section>
<footer class="site-footer">
  <div class="wrap">
    <div class="footer-grid">
      <div class="footer-brand">
        <?php if ( is_active_sidebar( 'footer-1' ) ) : ?>
            <?php dynamic_sidebar( 'footer-1' ); ?>
        <?php else : ?>
        <span class="footer-logo"><?php echo hst_logo( 'footer' ); // phpcs:ignore WordPress.Security.EscapeOutput -- core image markup ?></span>
        <p><?php bloginfo( 'description' ); ?></p>
        <?php if ( ! empty( $hst_c['address'] ) ) : ?>
        <p class="footer-addr">HST Medical Pte Ltd<?php echo ! empty( $hst_c['uen'] ) ? ' (UEN ' . esc_html( $hst_c['uen'] ) . ')' : ''; ?><br><?php echo esc_html( $hst_c['address'] ); ?><?php if ( ! empty( $hst_c['phone'] ) ) : ?><br><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $hst_c['phone'] ) ); ?>"><?php echo esc_html( $hst_c['phone'] ); ?></a><?php endif; ?></p>
        <?php endif; ?>
        <?php foreach ( array_unique( array_filter( array( $hst_c['email'] ?? '', $hst_c['order'] ?? '', $hst_c['trade'] ?? '' ) ) ) as $hst_mail ) : ?>
        <p><a class="footer-mail" href="mailto:<?php echo esc_attr( $hst_mail ); ?>"><?php echo hst_icon( 'mail' ); // phpcs:ignore ?><?php echo esc_html( $hst_mail ); ?></a></p>
        <?php endforeach; ?>
        <?php if ( ! empty( $hst_site['telegram']['url'] ) ) : ?>
        <p><a class="footer-tg" href="<?php echo esc_url( $hst_site['telegram']['url'] ); ?>" rel="noopener"><img src="<?php echo esc_url( HSTC_URI . '/assets/img/live/follow-telegram.webp' ); ?>" alt="<?php echo esc_attr( sprintf( /* translators: %s: Telegram name */ __( 'Follow %s on Telegram', 'hst-medical' ), $hst_site['telegram']['handle'] ) ); ?>" width="150" height="48" loading="lazy" decoding="async"></a></p>
        <?php endif; ?>
        <?php endif; ?>
      </div>
      <?php foreach ( $hst_cols as $hst_sidebar => $hst_col ) : ?>
      <div>
        <?php
        if ( is_active_sidebar( $hst_sidebar ) ) {
            dynamic_sidebar( $hst_sidebar );
        } else {
            echo '<p class="ft-h">' . esc_html( $hst_col[0] ) . '</p>';
            hst_footer_list( $hst_col[1] );
        }
        ?>
      </div>
      <?php endforeach; ?>
    </div>
    <div class="legal">
      <p>&copy; <?php echo esc_html( gmdate( 'Y' ) . ' ' . get_bloginfo( 'name' ) ); ?>. <?php esc_html_e( 'Prices in SGD include 9% GST. Always read the label and follow directions for use.', 'hst-medical' ); ?></p>
      <p>
        <?php
        /* translators: %s: theme author link */
        printf( esc_html__( 'Theme by %s', 'hst-medical' ), '<a href="' . esc_url( 'https://technext.asia' ) . '">TechNext</a>' );
        ?>
      </p>
    </div>
  </div>
</footer>
<div class="toast" id="toast" hidden role="status"><span></span><button type="button"><?php esc_html_e( 'Undo', 'hst-medical' ); ?></button></div>
<?php wp_footer(); ?>
</body>
</html>
