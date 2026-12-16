<?php
/**
 * Puts the award artwork and the promotion banner into the Media Library and selects them in
 * Appearance > Customize > HST Medical: shop facts, so editors see the current images there and can swap them.
 * Idempotent: a field that already has an image is left alone.
 *
 *     php\php.exe setup_customizer_media.php
 */
$_SERVER['HTTP_HOST'] = 'localhost:3974';
require __DIR__ . '/wordpress/wp-load.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/image.php';

$dir  = WP_PLUGIN_DIR . '/hst-medical-core/assets/img/live/';
$jobs = array(
	'award_1_image' => array( 'award-beauty-insider-2024-shou-wu-hair-plus.webp', 'Beauty Insider Health & Wellness Awards 2024: Best Hair Supplements, Shou Wu Hair Plus' ),
	'award_2_image' => array( 'award-beauty-insider-2024-sleep-aid.webp', 'Beauty Insider Health & Wellness Awards 2024: Best Wellness Supplement, Sleep Aid' ),
	'award_3_image' => array( 'award-guardian-2024.webp', 'Guardian Awards 2024 winner: Rheuma-Salve Pain Relief Balm' ),
	'promo_image'   => array( 'promo-20-off-storewide.webp', 'Instant S$20 off storewide when you spend S$80 and above' ),
);
$opts = get_option( 'hst_site_options', array() );
$opts = is_array( $opts ) ? $opts : array();
foreach ( $jobs as $key => $job ) {
	if ( ! empty( $opts[ $key ] ) && wp_attachment_is_image( (int) $opts[ $key ] ) ) {
		echo "$key: already set (#{$opts[ $key ]})\n";
		continue;
	}
	$tmp = wp_tempnam( $job[0] );
	copy( $dir . $job[0], $tmp );
	$id = media_handle_sideload( array( 'name' => $job[0], 'tmp_name' => $tmp ), 0, $job[1] );
	if ( is_wp_error( $id ) ) {
		echo "$key: " . $id->get_error_message() . "\n";
		continue;
	}
	update_post_meta( $id, '_wp_attachment_image_alt', $job[1] );
	$opts[ $key ] = $id;
	echo "$key: media #$id\n";
}
update_option( 'hst_site_options', $opts );
update_option( 'hst_site_options_rev', (int) get_option( 'hst_site_options_rev', 0 ) + 1, false );
