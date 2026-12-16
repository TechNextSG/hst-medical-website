# HST Medical website: editor guide (widgets, menus and editing)

For editors of hstmedical.com. Everything is done in **WP Admin** with WordPress's own screens: the Classic Editor, Classic Widgets, **Appearance → Customize** (with live preview) and the **WP EasyCart** product screens. No block editor is used anywhere, and no code or files need to be changed for day-to-day edits.

Theme: **HST Medical** (child of GeneratePress), with the **HST Medical Core** plugin and **WP EasyCart** active.

---

## 0. Where do I edit...?

| I want to change... | Go to |
|---|---|
| A product's name, price, pack sizes, photo, "For:" line, description | **WP EasyCart → Products** (see section 2) |
| A "Popular" / "New" label on a product card | **WP EasyCart → Products** → the product → **Tag text** |
| Hide a product everywhere | **WP EasyCart → Products** → untick **Activate in store** |
| The words on the home page (banner, headings, company band) or the top bar | **Appearance → Customize → Home page** |
| Free-delivery amount, delivery fee, emails, phone, address | **Appearance → Customize → HST Medical: shop facts → Delivery and contact** |
| The promotion band (and the chat's answer about offers) | **Customize → HST Medical: shop facts → Promotion** |
| The discount actually taken off at checkout | **WP EasyCart → Marketing → Promotions** |
| Awards, award artwork, Google rating | **Customize → HST Medical: shop facts → Awards and rating** |
| The 8 Bestsellers on the home page | **Customize → HST Medical: shop facts → Bestsellers** |
| The TV commercial | **Customize → HST Medical: shop facts → TV commercial** |
| About, Where to buy (stores), Shipping, Contact, Privacy and other pages | **Pages** (Classic Editor) |
| Health notes (blog) | **Posts** |
| Header and footer links | **Appearance → Menus** |
| Extra content on the home page, footer columns | **Appearance → Widgets** |
| Delivery rates charged at checkout | **WP EasyCart → Settings → Shipping** |

---

## 1. Site identity

**Appearance → Customize → Site Identity**

| Setting | What it controls |
|---|---|
| Logo | Header (46px tall on desktop, 38px on phones) and footer (on a white plate). Upload the HST Medical / Kowa lock-up as a transparent PNG at least 360px wide. |
| Site Title | Browser tab, copyright line, and the logo's alt text. Example: `HST Medical`. |
| Tagline | Shown under the footer logo. One sentence. |
| Site Icon | Browser tab icon. Leave it empty to use the built-in HST favicon. |

---

## 2. Products: WP EasyCart is the one place to edit them

Product cards on the home page, range pages, search results and in the Ask HST chat all read the product straight from WP EasyCart, so a change made there shows everywhere at once.

| EasyCart field (WP EasyCart → Products → edit) | Shown as |
|---|---|
| **Title** | Product name on cards, product page, cart |
| **Price** | Price on cards and product page. **Catalog mode** shows "Enquire" instead of a price |
| **Option set "Pack size"** (option items with their price adjustment and item code) | The pack-size tiles on the product page, "4 pack sizes" on cards, the pack choices in the chat. The order of the option items is the order shown |
| **Image 1** | Product photo everywhere. Use a white background, square or near-square, at least 720px |
| **Short description** | The one-line "For: ..." on cards (write it as `For: Deep joint and muscle pain`) |
| **Description** | "What it is" and **Benefits** on the product page |
| **Tag type + Tag text** | The label on cards, e.g. `Popular`, `New`, `Buy 1 get 1 free`. Clear the text to remove the label |
| **Categories** | The range a product is listed in (needed for products added later) |
| **Activate in store** | Untick to hide the product everywhere |

"How to use", "Ingredients", origin and Halal details on the product page tabs come from the product catalogue supplied with the site; ask the developer to update those.

---

## 3. Home page words: Appearance → Customize → Home page

Each change previews live on the right before you click **Publish**.

| Section | Fields |
|---|---|
| **Top bar messages** | The three short messages in the dark bar at the top of every page. Message 1 follows the free-delivery amount automatically unless you type your own. Leave one empty to hide it |
| **Banner** | Main heading, text, button text, which range the button opens, and the featured product shown large |
| **Trust strip** | "100% genuine" heading, the "Authentic! Buy direct!" line in other languages (one phrase per line; leave empty for the built-in ten languages), the third item's heading and text |
| **Section headings** | Headings and intros for Health goals, Bestsellers, Awards and Health notes, including the optional Chinese headings |
| **Company band** | The dark section near the bottom: heading, text and three facts (e.g. `1930` / `Family medical hall`) |

---

## 4. Shop facts: Appearance → Customize → HST Medical: shop facts

Facts the whole site repeats. Change them here once and the top bar, footer, product pages, home page and the Ask HST chat all follow.

| Section | Fields | Also check |
|---|---|---|
| **Delivery and contact** | Free-delivery amount, delivery fee, overseas sentence, order / general / reseller emails, phone and extension, address, UEN, Telegram link and name | The rate actually charged is in **WP EasyCart → Settings → Shipping**: keep both the same |
| **Promotion** | Show/hide, headline, details, small print, the amounts the chat quotes, campaign banner image (2:1, e.g. 1024 × 512) | Switch the EasyCart promotion on or off at the same time |
| **Awards and rating** | Up to 3 awards (event, title, award name, product, square artwork) and the Google rating with its link | The About page shows the same list through `[hst_awards]` |
| **Bestsellers** | The 8 products in the home page Bestsellers row, in order | Labels come from each product's **Tag text** |
| **TV commercial** | YouTube link (leave empty to hide the block), video title, text beside the video, product it promotes | The video loads only when a visitor presses play |

---

## 5. Pages: Classic Editor

Pages are written as plain text, headings, lists and links, so they open cleanly in the **Visual** tab. Type normally: press Enter for a new paragraph, use the Paragraph / Heading 2 menu for headings, and the list buttons for lists. WordPress adds the paragraph formatting when the page is shown.

The layout of each page is automatic, based on the page itself. Never add colours, columns or code to the editor:

| Page | What the theme does with your text |
|---|---|
| **Where to buy** | Each retailer is a **Heading 2**, then a line with its online shop, then a **bulleted list** of stores. Each store bullet is shown as a tile. Write a store as: **Name** (bold), Shift+Enter, address, Shift+Enter, phone. Add or remove stores by adding or removing bullets |
| **Contact**, **Trade and resellers** | Your text on the left, the form on the right (stacked on phones) |
| **Our brands** | The bulleted links under each brand show as buttons |
| Long pages (6 or more Heading 2s), e.g. **About**, **Where to buy** | "On this page" links to each heading appear at the top automatically |

The **Excerpt** box (Screen Options → Excerpt) is the grey lead paragraph under the page title, and the summary the chat uses.

---

## 6. Menus

**Appearance → Menus**. Create a menu, add items (pages, product categories, custom links), then tick its **Display location**. If no menu is assigned to a location, the theme shows a built-in default, so the site never has an empty header.

| Location | Where it appears | Current items | Notes |
|---|---|---|---|
| **Category bar (header)** | The white bar under the search, on every page. On phones it is inside the ☰ menu. | All products, Pain relief, Cough & cold, Bones & joints, Immunity, Tonics, Sleep, Kids, Beauty, Health notes | Keep labels short (1–2 words). 8–10 items fit at 1280px. |
| **Utility links (top bar)** | The navy strip at the very top (desktop), and the bottom of the phone menu. | Where to buy, Trade enquiries, About us, Contact | Company links only. |
| **Footer: Shop** | Footer column 2 | Pain relief, Cough, cold & flu, Kids, Sleep, Tonics, All products | |
| **Footer: HST Medical** | Footer column 3 | About us, Our brands, Where to buy, Trade and resellers, Health notes, Health resources, Jobs | |
| **Footer: Help** | Footer column 4 | Shipping and delivery, Promotions, Contact us, Order help (email), Deals on Telegram, Medical disclaimer, Privacy and terms | The privacy, terms, disclaimer and shipping wording is the current hstmedical.com text; have it reviewed before launch. |

**Tips**
- Use **Pages** or **Custom Links** (for example `/shop/kids/`) rather than full web addresses, so links keep working when the site moves from staging to the live domain.
- Drag items to reorder them. There are no dropdown menus by design, which keeps the site fast and readable on phones.

---

## 7. Widget areas

**Appearance → Widgets** (classic screen).

| Widget area | Where it appears | If left empty |
|---|---|---|
| **Home page: extra section** | Home page, above Health notes. For a seasonal message, a new product announcement or an image | Nothing is shown |
| **Footer 1 (about)** | Footer, first (wide) column | Shows the logo, tagline, address, emails and the Telegram badge from **Shop facts** |
| **Footer 2** | Footer column 2 | Shows the **Footer: Shop** menu |
| **Footer 3** | Footer column 3 | Shows the **Footer: HST Medical** menu |
| **Footer 4** | Footer column 4 | Shows the **Footer: Help** menu |
| **Below content** | Under normal pages and health notes (not the home page or store) | Nothing is shown |

Good widgets: **Text**, **Image**, **Navigation Menu**, **Recent Posts**. Keep each footer column to 6 links or fewer.

---

## 8. Page templates

Set under **Page Attributes → Template** when editing a page.

| Template | Use for | Layout |
|---|---|---|
| Default template | About, Brands, Where to buy, Shipping, Promotions, Trade, Contact, Jobs, Resources, Medical disclaimer, Privacy and terms | Title becomes the H1, the **Excerpt** the lead paragraph, then the editor content |
| **Store (all products)** | The `/shop/` page only | Range sidebar, search filter, sort and the product grid, automatically |
| **Shelf (category)** | Each product range, as a child page of Store (e.g. `/shop/pain-relief/`) | The **page slug must match the range** (e.g. `pain-relief`, `kids`). Above the **More** tag: a short intro at the top. Below it: any normal text is shown under the products as the range story, and the `[hst_faq]` items become the questions list |

**Shelf page example (Text tab):**

```
Five formats, one formula. The right pick depends on where it hurts.
<!--more-->
<h2>Aching muscles? Joint pain?</h2>
Our balm targets external bodily pain: arthritis, muscle aches and more.
[hst_faq q="What is the difference between the balm and the crème?"]The balm is stronger and warming; the crème is lighter.[/hst_faq]
```

---

## 9. Shortcodes (type them on their own line)

| Shortcode | Output |
|---|---|
| `[hst_contact_form]` | The working contact form (messages go to the general enquiries email in **Shop facts**) |
| `[hst_trade_form]` | The working trade enquiry form (messages go to the reseller email) |
| `[hst_awards]` | The awards and rating list from **Shop facts** |
| `[hst_products shelf="kids"]` | A product-card grid for a range |
| `[hst_products slugs="rheuma-salve-balm,flu-gard"]` | A grid of hand-picked products |
| `[hst_faq q="Question?"]Answer[/hst_faq]` | One FAQ item; the page automatically gets FAQ data for Google |

---

## 10. Forms and email

The contact and trade forms email each message to the address set in **Shop facts → Delivery and contact**, with the visitor's email as the reply-to address. Nothing is stored in the database. They are protected by a hidden spam trap and a 30-second limit per visitor.

On the live host, make sure WordPress can send email (the host's mail service or an SMTP plugin). If sending fails, the visitor is shown your email address instead, so no message is lost silently.

---

## 11. Health notes (blog)

**Posts**: 95 articles carried over from hstmedical.com at their original addresses.
- **Featured image**: shown on the article and on the article cards. Use a landscape image (16:9), at least 1200px wide.
- **Categories**: the first category other than "Blog" is shown on the card, and the most-used categories appear as topic buttons on the Health notes page.
- **Excerpt**: the summary on the card and in Google.

---

## 12. Search and sharing fields

Every page and health note has a **Search & sharing** box under the editor.
- **Title tag**: the title shown in Google and on the browser tab (about 60 characters). Leave it empty to use the page title.
- **Meta description**: the summary shown in Google (about 155 characters). Leave it empty to use the excerpt.

The site stays hidden from search engines while **Settings → Reading → Discourage search engines** is ticked (staging). Untick it at launch; that also removes the yellow "Staging site" line at the top.

---

## 13. Ask HST shop assistant (chat)

The chat button at the bottom right comes from the **HST Medical Core** plugin. It needs no setup and no AI key.
- It answers from the products (WP EasyCart), the range FAQs, the page excerpts, the latest health notes and the **Shop facts** (delivery, promotion, awards, contact details). Change those and the chat's answers change with them.
- Visitors can buy in the chat: product, pack size and quantity go into the real cart. Checkout and payment always happen on the normal secure checkout page.
- Urgent symptoms (for example chest pain or breathing difficulty) get a "call 995 / see a doctor" reply instead of product suggestions.

---

## 14. Things the theme deliberately does not do

- **No block editor, block widgets or full-site editing.** A client requirement, enforced by the HST Medical Core plugin.
- **No carousels, sliders or pop-ups.** Required by the 4G/mobile performance budget.
- **No dropdown mega-menus.** The category bar is flat for readability.
- **No made-up claims.** Labels, awards and ratings come only from HST Medical's own data (EasyCart tags and **Shop facts**).
