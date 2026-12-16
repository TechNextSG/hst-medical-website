<?php
/**
 * Below-content widget area ("Below content" in Appearance > Widgets). Prints nothing when empty.
 *
 * @package HST_Medical
 */

defined( 'ABSPATH' ) || exit;

if ( ! is_active_sidebar( 'sidebar-1' ) ) {
	return;
}
?>
<aside class="widget-area" aria-label="<?php esc_attr_e( 'More from HST Medical', 'hst-medical' ); ?>">
	<?php dynamic_sidebar( 'sidebar-1' ); ?>
</aside>
