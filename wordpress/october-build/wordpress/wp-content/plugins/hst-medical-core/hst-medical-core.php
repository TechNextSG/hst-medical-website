<?php
/**
 * Plugin Name:       HST Medical Core
 * Description:       Site functionality for hstmedical.com, kept out of the theme per the WordPress.org theme guidelines: product catalogue + shortcodes, SEO meta, JSON-LD schema, llms.txt, Classic Editor enforcement, and WP EasyCart asset loading only where the store needs it.
 * Version:           0.1.0
 * Requires at least: 6.4
 * Requires PHP:      8.0
 * Author:            TechNext
 * Author URI:        https://technext.asia
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       hst-medical-core
 *
 * @package HST_Medical_Core
 */

defined( 'ABSPATH' ) || exit;

define( 'HSTC_VER', '0.1.0' );
define( 'HSTC_DIR', __DIR__ );
define( 'HSTC_URI', plugins_url( '', __FILE__ ) );

require HSTC_DIR . '/inc/helpers.php';
require HSTC_DIR . '/inc/classic.php';
require HSTC_DIR . '/inc/performance.php';
require HSTC_DIR . '/inc/catalogue.php';
require HSTC_DIR . '/inc/live-catalogue.php';
require HSTC_DIR . '/inc/site.php';
require HSTC_DIR . '/inc/customizer.php';
require HSTC_DIR . '/inc/forms.php';
require HSTC_DIR . '/inc/seo.php';
require HSTC_DIR . '/inc/schema.php';
require HSTC_DIR . '/inc/finder.php';
require HSTC_DIR . '/inc/chat-cart.php';

register_activation_hook( __FILE__, function () {
	add_rewrite_rule( '^llms\.txt$', 'index.php?hst_llms=1', 'top' );
	flush_rewrite_rules();
} );
register_deactivation_hook( __FILE__, 'flush_rewrite_rules' );
