# Prototype → Classic WordPress theme mapping

The prototype is static HTML so the client can review design, structure, copy, SEO and GEO before any
WordPress work. Every template below maps 1:1 to a classic theme file (GeneratePress child theme or
standalone), with no blocks, no FSE and no theme.json layout dependency, as the RFP requires.

| Prototype | Classic WordPress file | Notes |
|---|---|---|
| `_src/parts/head.html` | `header.php` | `wp_head()`, `wp_nav_menu('primary')`, bag link to the EasyCart cart page with EasyCart's cart count. Header search is the only search: a plain GET form to the store page, so it works without JS; the live filter on the store page is JS on top. Confirm the query parameter EasyCart's store search reads and use it as the field name |
| `_src/parts/footer.html` | `footer.php` | Four Classic Widget areas (`register_sidebar`) + legal bar; `wp_footer()` |
| `index.html` (home) | `front-page.php` | Hero, two featured ranges (EasyCart category shortcodes), shop-by-need grid, brands, best sellers, where-to-buy, journal (latest 3 posts via `WP_Query`) |
| `shop/` | EasyCart store page (`[ec_store]`) wrapped by `page-store.php` | Category chips = EasyCart category links; CSS overrides target `.ec_product_type1` etc. Product cards: one row of price + button. A product with more than one pack size shows **Choose** (opens its page) instead of a quick add, matching EasyCart's "select options" listing; single-pack products keep **Add** |
| `shop/<category>/` | EasyCart category view (`/store/<category>/`) + `page.php` guide blocks | "How to choose" table and FAQ live in the Classic Editor as HTML; FAQ schema via a tiny shortcode |
| `products/<slug>/` | EasyCart single product (`/store/<slug>/`) | One page per product with a pack-size picker = one EasyCart product with an option set for pack size. Today hstmedical.com has one EasyCart product per pack (85 URLs); `WP-REDIRECTS.csv` maps all 85 to the 51 grouped pages (5 rows marked REVIEW). Layout = CSS overrides on EasyCart's product wrapper; Benefits/Usage/Ingredients = EasyCart product tabs or native `<details>`. The prototype shows no breadcrumb trail: hide EasyCart's product breadcrumbs with the same CSS override file; BreadcrumbList JSON-LD stays in `inc/schema.php` |
| `cart/`, `checkout/` | EasyCart cart & checkout pages | Styled through `wp-easycart` CSS override file only; no template forking |
| `about/`, `brands/`, `resellers/`, `contact/`, `privacy/` | `page.php` | Classic Editor (TinyMCE) content; forms via the client's preferred classic form plugin |
| `where-to-buy/` | `page-where-to-buy.php` | Store finder (tabs, search, map) rendered server-side from one editable file, `_src/where_data.json` → theme `data/where.json` (stockists, outlets, hours, head office). Editors update that file, or a small classic options page writes it; the store filter in `site.js` only filters what PHP printed, so the page works without JS |
| `blog/` | `index.php` / `archive.php` | Standard loop |
| `blog/<slug>/` | `single.php` | Article schema via `wp_head` hook |
| `404.html` | `404.php` | |
| `assets/css/hst.css` (generated) | child theme `style.css` | One shared stylesheet, built from `style, header, intro, footer, sections, components, chat, calm` in that order. `home.css`, `about.css`, `where.css` are enqueued only on their templates (`is_front_page()`, about, where-to-buy), after `style.css`. `:root` tokens → GeneratePress Customizer colours and typography |
| `assets/js/site.js` | `assets/js/site.js` enqueued with `wp_enqueue_script(..., [], ver, true)` | 24 KB unminified, no jQuery; mobile nav, header search, reveal, demo bag (the demo bag is removed in production; EasyCart handles the cart) |
| `assets/js/hero.js`, `glint.js` | front page only | 18 KB + 5 KB, vanilla JS: hero highlights with a visible pause button, stops under `prefers-reduced-motion` |
| `assets/js/chat.js` + `assets/data/chat-kb.json` | theme script + JSON built from EasyCart data | Ask HST assistant: rule-based, runs in the browser, no API or backend. 197 KB script (minify for production) loaded deferred; the 184 KB knowledge file loads only when the chat opens. In WordPress a small WP-CLI command or nightly cron writes `chat-kb.json` from EasyCart products. Its add-to-bag must call EasyCart's add-to-cart instead of the demo bag |
| `sitemap.xml`, `robots.txt`, `llms.txt` | WordPress core sitemap + `robots.txt` filter; `llms.txt` served from the theme root via a rewrite rule | GEO: plain-text entity map for AI crawlers |
| JSON-LD (Organization, WebSite, Product+Offer, BreadcrumbList, CollectionPage/ItemList, FAQPage, Article) | `inc/schema.php` hooked to `wp_head` | Pulls product data from EasyCart tables, no SEO plugin lock-in |

## Performance budget carried into the theme
- Two web fonts: Plus Jakarta Sans (500–800, headings) and Inter (400–700, body), `display=swap`; self-host both in the theme for production.
- No animation libraries, no jQuery. Two auto-moving pieces on the front page only (hero highlights, "Explore the range" strip), both vanilla JS with a visible Pause control and stopped under `prefers-reduced-motion`. Reveal effect is CSS + a small IntersectionObserver.
- Images as WebP with explicit `width`/`height` (CLS ≈ 0), `loading="lazy"` below the fold, `fetchpriority="high"` on the single hero/product image.
- Target: PageSpeed mobile ≥ 90 on a throttled 4G profile, total page weight < 400 KB on product pages.

## Editorial model (Classic Editor only)
- Menus: Primary (header), Footer Shop, Footer Company, Footer Help.
- Widget areas: Footer 1–4, Shop sidebar (optional), Product below-content.
- Product data stays in EasyCart; category guide and FAQ content is ordinary page HTML editable in TinyMCE.
