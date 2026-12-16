<?php
/**
 * Search forms, all through get_search_form() so plugins can filter them.
 *
 * Variants (pass array( 'hst' => '…' ) as get_search_form() args):
 * - 'header'   product search in the masthead (submits ?q= to the store page), with popular terms.
 * - 'large'    the same product search, standalone (404 page).
 * - default    WordPress site search (?s=), e.g. empty archives.
 *
 * @package HST_Medical
 */

defined( 'ABSPATH' ) || exit;

$hst_variant = isset( $args['hst'] ) ? $args['hst'] : '';
$hst_sid     = wp_unique_id( 'search-' );

if ( 'header' === $hst_variant || 'large' === $hst_variant ) :
	?>
<form class="hsearch<?php echo 'large' === $hst_variant ? ' hsearch-lg' : ''; ?>" role="search" action="<?php echo esc_url( hst_link_store() ); ?>" method="get">
  <label class="screen-reader-text" for="<?php echo esc_attr( $hst_sid ); ?>"><?php esc_html_e( 'Search products', 'hst-medical' ); ?></label>
  <input id="<?php echo esc_attr( $hst_sid ); ?>" type="search" name="q" placeholder="<?php esc_attr_e( 'Search products', 'hst-medical' ); ?>" autocomplete="off">
  <button type="submit"><?php echo hst_icon( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span class="screen-reader-text"><?php esc_html_e( 'Search', 'hst-medical' ); ?></span></button>
	<?php if ( 'header' === $hst_variant ) : ?>
  <p class="hints"><span><?php esc_html_e( 'Popular:', 'hst-medical' ); ?></span>
		<?php
		$hst_terms = array( __( 'Rheuma-Salve', 'hst-medical' ), __( 'cough syrup', 'hst-medical' ), __( 'melatonin', 'hst-medical' ), __( 'kids vitamins', 'hst-medical' ), __( 'ginseng', 'hst-medical' ) );
		foreach ( $hst_terms as $hst_term ) {
			printf( '<a href="%s">%s</a>', esc_url( add_query_arg( 'q', rawurlencode( $hst_term ), hst_link_store() ) ), esc_html( $hst_term ) );
		}
		?>
  </p>
	<?php endif; ?>
</form>
	<?php
else :
	?>
<form class="search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $hst_sid ); ?>"><?php esc_html_e( 'Search the site', 'hst-medical' ); ?></label>
	<input id="<?php echo esc_attr( $hst_sid ); ?>" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search health notes and pages', 'hst-medical' ); ?>">
	<button class="btn" type="submit" aria-label="<?php esc_attr_e( 'Search', 'hst-medical' ); ?>"><?php echo hst_icon( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
</form>
	<?php
endif;
