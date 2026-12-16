<?php
/**
 * Lists the Appearance > Customize panels, sections and fields that the HST Medical theme and core plugin add,
 * and checks every field has a sanitize callback (WordPress.org requirement). Runs only our own
 * customize_register callbacks (GeneratePress's need the full Customize screen).
 *
 *     php\php.exe check_customizer.php
 */
$_SERVER['HTTP_HOST'] = 'localhost:3974';
require __DIR__ . '/wordpress/wp-load.php';
require_once ABSPATH . WPINC . '/class-wp-customize-manager.php';
wp_set_current_user( 1 );
$m = new WP_Customize_Manager();
global $wp_filter;
foreach ( $wp_filter['customize_register']->callbacks as $prio => $cbs ) {
	foreach ( $cbs as $cb ) {
		if ( $cb['function'] instanceof Closure ) {
			$file = ( new ReflectionFunction( $cb['function'] ) )->getFileName();
			if ( false !== strpos( $file, 'hst-medical' ) ) {
				call_user_func( $cb['function'], $m );
			}
		}
	}
}
$bad = 0;
foreach ( array( 'hst_store', 'hst_home' ) as $panel ) {
	$p = $m->get_panel( $panel );
	echo "\n== " . $p->title . "\n";
	foreach ( $m->sections() as $s ) {
		if ( $s->panel !== $panel ) {
			continue;
		}
		$fields = array_filter( $m->controls(), function ( $c ) use ( $s ) {
			return $c->section === $s->id;
		} );
		echo '  ' . $s->title . ' (' . count( $fields ) . '): ' . implode( '; ', array_map( function ( $c ) {
			return $c->label;
		}, $fields ) ) . "\n";
		foreach ( $fields as $c ) {
			$set = $m->get_setting( $c->id );
			if ( ! $set || ! $set->sanitize_callback ) {
				$bad++;
				echo "    MISSING SANITIZE: {$c->id}\n";
			}
		}
	}
}
echo "\nfields without a sanitize callback: $bad\n";
