# Prototype → Classic WordPress theme mapping

The prototype is static HTML so the client can review design, structure, copy, SEO and GEO before any
WordPress work. Every template below maps 1:1 to a classic theme file, with no blocks, no FSE and no theme.json layout dependency,
as the RFP requires. **Build it as a standalone classic theme.** As a GeneratePress child, GeneratePress's own
`.site-header`, `.site-footer` and container styles would also apply to this markup and have to be dequeued; if
the client insists on GeneratePress, add `Template: generatepress` to the style.css header and dequeue `generate-style`.

| Prototype | Classic WordPress file | Notes |
|---|---|---|
| `_src/parts/head.html` | `header.php` | `wp_head()`, `wp_nav_menu('primary')`, bag link to the EasyCart cart page with EasyCart's cart count. Header search is the only search: a plain GET form to the store page, so it works without JS; the live filter on the store page is JS on top. Confirm the query parameter EasyCart's store search reads and use it as the field name |
| `_src/parts/footer.html` | `footer.php` | Logo + one-line blurb, one **Footer** menu (`wp_nav_menu('footer')`, 6 links), contact row (phone, email, Telegram from a small options page or Customizer), legal bar; `wp_footer()`. Phone bottom bar (`.mbar`) is static markup with the EasyCart cart count in its Bag link |
| `index.html` (home) | `front-page.php` | Hero, two featured ranges (EasyCart category shortcodes), shop-by-need grid, brands, best sellers, where-to-buy, journal (latest 3 posts via `WP_Query`) |
| `shop/` | EasyCart store page (`[ec_store]`) wrapped by `page-store.php` | Category chips = EasyCart category links; CSS overrides target `.ec_product_type1` etc. Product cards: one row of price + button. A product with more than one pack size shows **Choose** (opens its page) instead of a quick add, matching EasyCart's "select options" listing; single-pack products keep **Add** |
| `shop/<category>/` | EasyCart category view (`/store/<category>/`) + `page.php` guide blocks | "How to choose" table and FAQ live in the Classic Editor as HTML; FAQ schema via a tiny shortcode |
| `products/<slug>/` | EasyCart single product (`/store/<slug>/`) | One page per product with a pack-size picker = one EasyCart product with an option set for pack size. Today hstmedical.com has one EasyCart product per pack (85 URLs); `WP-REDIRECTS.csv` maps all 85 to the 51 grouped pages (5 rows marked REVIEW). Layout = CSS overrides on EasyCart's product wrapper; Benefits/Usage/Ingredients = EasyCart product tabs or native `<details>`. The prototype shows no breadcrumb trail: hide EasyCart's product breadcrumbs with the same CSS override file; BreadcrumbList JSON-LD stays in `inc/schema.php` |
| `cart/`, `checkout/` | EasyCart cart & checkout pages | Styled through a CSS override file only, no template forking. The prototype's row classes (`.line`, `.qty`, `.summary`, `#bag-lines`; `calm.css` section 14 has the compact cart row and the short checkout summary row) are retargeted to EasyCart's own cart-item and checkout-summary wrappers when the theme is built. Enqueue the override after EasyCart's stylesheet so it wins. Prices: set EasyCart's currency symbol to `S$`. Delivery: EasyCart price-based shipping, S$1.99 up to S$30, free above |
| `about/`, `brands/`, `resellers/`, `contact/`, `privacy/` | `page.php` | Classic Editor (TinyMCE) content; forms via the client's preferred classic form plugin |
| `where-to-buy/` | `page-where-to-buy.php` | Store finder (tabs, search, map) rendered server-side from one editable file, `_src/where_data.json` → theme `data/where.json` (stockists, outlets, hours, head office). Editors update that file, or a small classic options page writes it; the store filter in `site.js` only filters what PHP printed, so the page works without JS |
| `blog/` | `index.php` / `archive.php` | Standard loop |
| `blog/<slug>/` | `single.php` | Article schema via `wp_head` hook |
| `404.html` | `404.php` | The static 404 uses `/hst-medical-website/` paths because GitHub Pages serves it at any depth; in WordPress use `get_template_directory_uri()` and `home_url()` like every other template |
| `assets/css/hst.css` (generated) | child theme `style.css` | One shared stylesheet, built from `style, header, intro, footer, sections, components, chat, calm` in that order. `home.css`, `about.css`, `where.css` are enqueued only on their templates (`is_front_page()`, about, where-to-buy), after `style.css`. `:root` tokens → GeneratePress Customizer colours and typography |
| `assets/js/site.js` | `assets/js/site.js` enqueued with `wp_enqueue_script(..., [], ver, true)` | 24 KB unminified, no jQuery; mobile nav, header search, reveal, demo bag (the demo bag is removed in production; EasyCart handles the cart) |
| `assets/js/hero.js`, `glint.js` | front page only | 18 KB + 5 KB, vanilla JS: hero highlights with a visible pause button, stops under `prefers-reduced-motion` |
| `assets/js/chat.js` + `assets/data/chat-kb.json` | theme script + JSON built from EasyCart data | Ask HST assistant: rule-based, runs in the browser, no API or backend. 197 KB script (minify for production) loaded deferred; the 184 KB knowledge file loads only when the chat opens. In WordPress a small WP-CLI command or nightly cron writes `chat-kb.json` from EasyCart products. The theme tells the script the site home and the file's URL with `wp_add_inline_script('hst-chat', 'window.HST_CHAT={home:"…",kb:"…"}', 'before')`; without it, links would point inside the theme folder. Absolute image and product URLs from EasyCart are used as they are. Its add-to-bag must call EasyCart's add-to-cart instead of the demo bag |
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

## WordPress core classes already styled
`.screen-reader-text` (skip links, menus), `.alignleft/.alignright/.aligncenter/.alignnone`, `.wp-caption`, `.gallery`
(Classic Editor images in posts and pages), `.admin-bar` (sticky header sits below the admin bar for logged-in editors),
and the `home` body class from `body_class()`. Section scripts in templates find their elements by class, so cache or
minify plugins that move or delay inline scripts do not break them.

## Launch checklist (prototype → production)
| Item | Prototype | Production |
|---|---|---|
| Indexing | `noindex,nofollow` on every page, GA off | Remove the meta; turn GA4 on with consent |
| URLs | canonical, Open Graph and JSON-LD point at the GitHub test link | Built from `home_url()` / `get_permalink()` |
| Product catalogue (flipbook) | Hosted on TechNext's GitHub Pages | Move to the client's domain (e.g. `/catalogue/`) and update the links |
| Header search | `?q=` to the store page | Use the parameter EasyCart's store search reads (or WordPress `?s=` with `post_type` filter) |
| Forms (contact, trade, checkout demo) | `data-demo`, nothing is sent | Contact and trade: the client's classic form plugin. Checkout: EasyCart's own form |
| Bag | localStorage demo in `site.js` | Remove the demo bag code; EasyCart cart and its count |
| Old product URLs | — | Load `WP-REDIRECTS.csv` (85 rows, 5 marked REVIEW) into the redirect plugin |
| `sitemap.xml`, `robots.txt` | Static files | Do not copy; WordPress core sitemap and robots filter |
| Fonts | Google Fonts | Self-host in the theme |


## Tested in a local WordPress (16 Dec 2026)

The whole site was built as a classic theme and run in a local WordPress 6 + WP EasyCart 6.0.9 test site (WordPress Playground, `C:/Users/leuss/ClaudeWork/hst-wp`). What it proved:

| Part | How it works in WordPress |
|---|---|
| Pages | 76 pages, one WordPress page each, same URLs. Theme `hst` renders each from `pages/<path>.php`. |
| Products | 80 EasyCart products, one per pack size (item code = model number; packs with no code get `HST-<slug>-<n>`). 3 price-on-request packs stay off sale. Brands = manufacturers, 11 shelves = categories. |
| Add to bag | Site buttons and Ask HST call the theme's `hst_add` AJAX, which hands over to EasyCart's own add-to-cart. `site.js` switches to this when `window.HST_WP` is set; the static prototype keeps its demo bag. |
| Cart and checkout | EasyCart's cart on `/cart/`; `/checkout/` opens EasyCart's checkout step. Styled by the theme's `easycart.css`. Singapore only, S$, S$1.99 delivery up to S$30, free above. |
| Payment | Test site used EasyCart's manual "bank transfer / PayNow" option. Live site: connect HST's own Stripe, PayPal or HitPay account in EasyCart settings. |
| Test order | Order #1 placed end to end: product page, cart, details, delivery, payment, receipt. |
