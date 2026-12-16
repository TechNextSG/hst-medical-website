# HST Medical website: performance audit report (Core Web Vitals, mobile 4G)

**Build:** HST Medical classic child theme v0.3 on GeneratePress, HST Medical Core plugin, WP EasyCart (51 products), WordPress 7.1.2, PHP 8.3, MariaDB 11.4.
**Date:** 2 October 2026, updated 3 October 2026 · **Environment:** local staging build (`localhost:3974`).

## Method

PageSpeed Insights needs a publicly reachable URL, and the staging site is not public yet. So these are **lab measurements taken with PageSpeed Insights' own mobile test profile**, driven through the Chrome DevTools Protocol (`qa/cdp_vitals.py`):

| Setting | Value (same as Lighthouse / PageSpeed mobile) |
|---|---|
| Network | "Slow 4G": 150 ms round trip, 1.6 Mbps down, 750 kbps up |
| CPU | 4× slowdown |
| Device | 412 × 823 px phone viewport, 1.75× pixel ratio, touch |
| Cache | Disabled (every run is a first visit) |
| Runs | 3 per page; the median is reported |

The local server compresses text (gzip) and sets cache headers the way any production web server does. **The PageSpeed Insights run on the public staging URL is still to do**, once the client's host is available.

## Results

Google's "good" thresholds: LCP ≤ 2.5 s, CLS ≤ 0.1, TBT ≤ 200 ms (lab stand-in for INP), FCP ≤ 1.8 s.

| Page | FCP | LCP | CLS | TBT | Requests | Transferred |
|---|---|---|---|---|---|---|
| Home `/` | 1.5 s | 1.5 s | 0.000 | 0 ms | 22 | 327 KB |
| All products `/shop/` | 1.1 s | 1.1 s | 0.000 | 0 ms | 16 | 186 KB |
| Range page `/shop/pain-relief/` | 1.1 s | 1.1 s | 0.000 | 0 ms | 13 | 157 KB |
| Product page `/store/rheuma-salve-balm/` (EasyCart) | 2.2 s | 2.2 s | 0.000 | 0 ms | 22 | 341 KB |
| Cart `/cart/` (EasyCart) | 1.8 s | 2.3 s | 0.000* | 0 ms | 24 | 323 KB |
| Content page `/about/` | 0.9 s | 0.9 s | 0.000 | 0 ms | 9 | 139 KB |
| Contact `/contact/` (working form) | 1.0 s | 1.0 s | 0.000 | 0 ms | 8 | 108 KB |
| Where to buy `/where-to-buy/` (30 stores, 5 retailers) | 1.1 s | 1.1 s | 0.000 | 0 ms | 8 | 108 KB |
| Health notes `/blog/` (95 migrated posts) | 1.0 s | 1.0 s | 0.000 | 0 ms | 11 | 256 KB |
| Heaviest migrated post (60 inline images) | 1.5 s | 1.5 s | 0.000 | 0 ms | 10 | 207 KB |

\* Median of 5 runs. One earlier 3-run series measured 0.103 on the cart page (one-off variance while EasyCart's cart renders); repeat runs and traced runs recorded no shift. Re-check on the public staging URL.

Measured 3 October 2026, after adding the "Ask HST" shop assistant (about 9 KB gzipped script and styles on every page; its product data loads only when the chat is opened). Product and cart rows re-measured the same day after the product-page and checkout redesign (pack-size tiles, extra tabs, related products, sticky phone buy bar: about 2 KB more script, no new libraries). Home re-measured after the live-site content was added (trust strip, promotion, awards, TV commercial as a click-to-load YouTube link so no third-party request until played).

**Verdict:** every page is in Google's "good" range for LCP, CLS and TBT on throttled mobile 4G. One value misses "good" on FCP only: the EasyCart product page (2.2 s with the real product photos and EasyCart's promotion notice), just over the 1.8 s line (the cart is now exactly on it at 1.8 s), because of EasyCart's own JavaScript; it stays green on LCP, the metric PageSpeed weights most.

## What makes it fast

**Theme (all pages)**
- One stylesheet, 40 KB raw / about 9 KB gzipped.
- One script, `site.js`, about 5 KB, with no jQuery.
- One font file: self-hosted Noto Sans, Latin subset, 35 KB variable WOFF2, preloaded. Latin Extended (164 KB) downloads only on pages that use those characters.
- No carousels and no animation libraries.
- Every image carries `width`/`height` (so CLS is 0). Below-the-fold images use `loading="lazy"`. The single hero image uses `fetchpriority="high"`.
- Server-rendered HTML: content, prices and structured data are readable without JavaScript.

**HST Medical Core plugin**
- WP EasyCart normally loads about 1.1 MB of assets on every page: jQuery, jQuery UI, a carousel, dashicons, its own Google Fonts and about 34 KB of inline CSS. The plugin loads those only on EasyCart screens (product, cart, checkout, account).
- On those screens it also turns on EasyCart's minified files. It drops the reviews scripts (reviews are off), the subscription script (except on the account page), the jQuery UI theme, the carousel and EasyCart's Google Fonts.
- Core block-editor CSS, global styles, the emoji script and other `<head>` extras are removed (the site is Classic Editor only).

**Before and after (home page, critical bytes before images)**
- 1,255 KB with the default EasyCart / WordPress asset loading.
- About 150 KB raw, or about 75 KB compressed, after the changes.

## Remaining opportunities (production)

1. **EasyCart product and cart pages** carry EasyCart's own JavaScript: `ec-store.min.js`, 257 KB, plus jQuery. Writing a lighter product template (an EasyCart custom layout) could bring product-page FCP under 1.8 s; it needs the EasyCart PRO licence decision.
2. **Image CDN / AVIF.** Packshots are WebP from the catalogue PDF. Originals from the client plus AVIF variants would cut image bytes by about 30% more.
3. **Page caching** on the host (LiteSpeed Cache, WP Super Cache or the host's own cache) for HTML time-to-first-byte. EasyCart's cart and checkout pages must be excluded from the cache.
4. **Re-run on the public staging URL** with PageSpeed Insights (mobile and desktop), and record field data from the Chrome UX Report once the site has traffic.

## Related checks run on the same build

- **WordPress Theme Check:** PASS, 0 REQUIRED findings. The 2 remaining WARNINGs come from the GeneratePress parent theme's own files: its text domain and its search modal.
- **Accessibility spot checks:** 0 WCAG AA contrast failures across 9 page types; heading order correct on every page; no horizontal overflow at 390 px.
