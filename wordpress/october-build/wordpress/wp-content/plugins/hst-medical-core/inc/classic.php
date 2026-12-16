<?php
/**
 * Classic Editor (TinyMCE) and Classic Widgets only, as the RFP requires (section 2.1).
 * Lives in a plugin because themes may not switch off the block editor (WordPress.org theme guidelines).
 *
 * @package HST_Medical_Core
 */

defined( 'ABSPATH' ) || exit;

add_filter( 'use_block_editor_for_post', '__return_false', 100 );
add_filter( 'use_block_editor_for_post_type', '__return_false', 100 );
add_filter( 'use_widgets_block_editor', '__return_false' );
add_filter( 'gutenberg_use_widgets_block_editor', '__return_false' );

// Pages and posts keep WordPress's automatic paragraphs, so text typed in the Visual tab displays as written.
// Page content is plain editor HTML (headings, paragraphs, lists, links) plus shortcodes for the components.
