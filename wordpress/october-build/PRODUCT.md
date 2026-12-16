# Product

<!-- impeccable:product-schema 1 -->

## Platform

web

## Users

Primary: Singapore shoppers (many 45+, mostly on phones) who know Rheuma-Salve®, Heritage®, HST Medical® or Zoo-Vite® from a Guardian, Watsons or NHGP shelf and arrive with a need: pain or stiffness, a cough or cold, sleep, immunity, kids' vitamins, beauty. Job: find the right product and pack size quickly, trust it, and buy it with Singapore delivery.

Secondary: trade buyers (pharmacies, clinics, TCM halls, overseas distributors) who need product facts and an enquiry path, and the people judging the bid (HST Medical / Kowa and their agency, McGallen & Bolden).

## Product Purpose

hstmedical.com is the brand home and direct online store of HST Medical Pte Ltd (Singapore, incorporated 1994, family medical-hall roots from 1930, part of Kowa Pharmaceutical Asia since 29 May 2026). Success: a visitor names their need, sees the matching products with real prices and pack sizes, adds to cart without friction and checks out; trade visitors reach the right contact.

## Positioning

A Singapore health brand that spans both traditional Asian remedies prepared to modern standards (Heritage®, Rheuma-Salve®) and pharmaceutical-grade supplements (HST Medical®, Zoo-Vite®), formulated by TCM and Western-trained professionals, sold direct and in the national pharmacy chains, now inside Japan's Kowa group.

## Operating Context

- Built on WordPress (classic theme + HST Medical Core plugin) with WP EasyCart as the shop: 51 products, pack sizes as EasyCart option items, Singapore checkout, S$1.99 delivery / free above S$30, current S$20-off-S$80 promotion. Products, prices and labels are edited in WP EasyCart; site facts in Appearance > Customize; pages in the Classic Editor.
- 95 migrated health-note posts, 30 stockist stores, awards and Google rating from the live site, "Ask HST" rule-based shop assistant with real add-to-cart (REST `/wp-json/hst/v1/cart`).
- Local build http://localhost:3974 (repo `C:\Users\leuss\ClaudeWork\hst-wp`, git tag `client-style-v0.3` = previous client-style look). Showcase copies are pushed as static snapshots to GitHub Pages.

## Capabilities and Constraints

- Direction set by TechNext's owner on 2026-10-04/05: "don't follow HST Medical, follow how TechNext works; use any means to provide a better website than what is in their requirements." The RFP's graphics-lite / no-heavy-animation limits no longer bind the design; the site should exceed them. Still required: WordPress + EasyCart keep working (cart, checkout, editing), content stays readable without JavaScript, reduced-motion respected, phones first-class.
- Health claims limited to the products' own label statements; "Always read the label and follow directions for use."

## Brand Commitments

- Visual language: TechNext's own design system (binding, owner's words "follow how TechNext works"): see the technext-website-v2 site (brand blue #3167CA, Plus Jakarta Sans + Inter, TechNext motion grammar). The HST Medical logo and product brand names (with ®) stay because it is HST's shop.
- Voice: plain, direct, no medical overreach, no invented claims.

## Evidence on Hand

- Real product photos (live store, white background), per-pack photos, 3 award artworks (Beauty Insider 2024 x2, Guardian Awards 2024), Google 5.0 rating (Trustindex), promo banner, TV commercial (YouTube novxlXblkCk), 30 stores, 95 posts, delivery and shipping terms, contact details (UEN 199405743E).
- Absent, must not be fabricated: customer testimonials/reviews text, clinical studies, sales figures, star ratings per product, stock counts, lifestyle photography of people.

## Product Principles

1. Need first: the visitor's problem leads, the catalogue follows.
2. Honest commerce: the pack you pick is the price you pay; no invented urgency or reviews.
3. Every interaction moves the visitor toward the right product or the cart.
4. Delight with purpose: motion explains state (added, selected, loading), never just decorates.
5. Editors keep control: anything on the page stays editable in WordPress.

## Accessibility & Inclusion

Many shoppers are 45+: body text 16-17 px or larger, 44 px touch targets, AA contrast, keyboard-operable pickers and cart, prefers-reduced-motion gives a calm version with every state change still visible.
