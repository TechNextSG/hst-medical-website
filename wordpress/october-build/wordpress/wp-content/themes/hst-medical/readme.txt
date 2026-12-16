=== HST Medical ===
Contributors: technext
Requires at least: 6.4
Tested up to: 7.1
Requires PHP: 8.0
Stable tag: 0.3.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A classic GeneratePress child theme for the HST Medical web store: search-first header, category bar, uniform product cards, Classic Editor and Classic Widgets only.

== Description ==

HST Medical is a classic (non-block) child theme of GeneratePress built for a pharmacy-style web store running WP EasyCart.

* Classic templates only: header.php, footer.php, index.php, page.php, single.php, sidebar.php, comments.php, searchform.php, 404.php, front-page.php and two page templates (Store, Shelf).
* Menus: Category bar (header), Utility links (top bar), Footer: Shop, Footer: HST Medical, Footer: Help.
* Widget areas: Below content, Footer 1 to 4. Each footer area falls back to a built-in column when empty.
* Self-hosted Noto Sans; one small script (assets/js/site.js), no jQuery.
* Site functionality (product catalogue, SEO fields, structured data, llms.txt, Classic Editor enforcement, EasyCart asset loading) lives in the companion plugin "HST Medical Core", as the WordPress.org theme guidelines require. Without the plugin the theme still renders every page; product blocks are omitted.

== Installation ==

1. Install and activate the parent theme GeneratePress.
2. Upload the hst-medical folder to wp-content/themes and activate "HST Medical".
3. Install and activate the "HST Medical Core" plugin.
4. Appearance > Customize > Site Identity: upload the logo.
5. Appearance > Menus: assign the five menu locations. Appearance > Widgets: optional footer and below-content widgets.

See docs/widgets-and-menus.md for the full editor guide.

== Frequently Asked Questions ==

= Does the theme support the block editor? =

No. The theme is classic by design (client requirement). The HST Medical Core plugin switches the editor to the Classic Editor.

== Changelog ==

= 0.3.0 =
* WP EasyCart integration: EasyCart page template (store, cart, account, product pages), assets/css/easycart.css overrides, product breadcrumbs, header cart count and subtotal.
* Pharmacy-chain store redesign: utility bar, search-first masthead, category bar, product cards, sort, mobile-first CSS.
* Self-hosted Noto Sans.
* Site functionality moved to the HST Medical Core plugin.

== Copyright ==

HST Medical WordPress Theme, Copyright 2026 TechNext.
HST Medical is distributed under the terms of the GNU GPL.

This program is free software: you can redistribute it and/or modify
it under the terms of the GNU General Public License as published by
the Free Software Foundation, either version 2 of the License, or
(at your option) any later version.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
GNU General Public License for more details.

HST Medical is a child theme of GeneratePress, Copyright 2014-2026 Tom Usborne.
GeneratePress is distributed under the terms of the GNU GPL v2 or later.

== Resources ==

* Noto Sans, Copyright 2022 The Noto Project Authors (https://github.com/notofonts/latin-greek-cyrillic)
  License: SIL Open Font License, Version 1.1, assets/fonts/OFL.txt
  Source: https://fonts.google.com/noto/specimen/Noto+Sans
* Icons (assets drawn inline in inc/template-tags.php), Copyright 2026 TechNext
  License: GPLv2 or later
* screenshot.png, Copyright 2026 TechNext. Product packshots shown in the screenshot belong to HST Medical Pte Ltd and are not part of the theme package's licensed assets.
