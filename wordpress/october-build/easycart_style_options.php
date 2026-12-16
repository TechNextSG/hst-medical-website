<?php
// EasyCart look: theme font stack + HST magenta for its buttons/accents (feeds EasyCart's generated inline CSS).
$_SERVER['HTTP_HOST'] = 'localhost:3974';
require __DIR__ . '/wordpress/wp-load.php';
$stack = '"Noto Sans", system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif';
update_option( 'ec_option_font_replacements', "title_font={$stack}:::subtitle_font={$stack}:::content_font={$stack}" );
update_option( 'ec_option_details_main_color', '#c8175d' );
update_option( 'ec_option_details_second_color', '#a8114a' );
echo get_option( 'ec_option_details_main_color' ), ' ', get_option( 'ec_option_details_second_color' ), "\n", get_option( 'ec_option_font_replacements' ), "\n";
