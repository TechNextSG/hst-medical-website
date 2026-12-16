"""Page content carried over from the live hstmedical.com (read 3 Oct 2026): About, Where to buy, Shipping.

import_content.py uses these instead of the prototype's versions. Facts (stores, delivery) come from the
plugin's data/site.json so the pages, the chat assistant and the header never disagree.
"""
import html
import json
import os

SITE = json.load(open(os.path.join(os.path.dirname(os.path.abspath(__file__)), "..", "wordpress", "wp-content", "plugins",
                                   "hst-medical-core", "data", "site.json"), encoding="utf-8"))
e = html.escape


def tel(n):
    return "+" + "".join(ch for ch in n if ch.isdigit())


def phones(s):
    return " / ".join(f'<a href="tel:{tel(p)}">{e(p.strip())}</a>' for p in s.split("/"))


def anchor(chain):
    return chain.split()[0].lower()


# ---------------- Where to buy ----------------
def where_to_buy():
    chains = SITE["stockists"]
    jump = "".join(f'<li><a href="#{anchor(c["chain"])}">{e(c["chain"])}</a></li>' for c in chains)
    out = [
        '<div class="wtb-top">',
        '<section class="wtb-online" aria-labelledby="h-online"><h2 id="h-online">Buy online from HST Medical</h2>',
        '<ol class="wtb-steps"><li>Find your product and choose a pack size on its page.</li><li>Add it to your cart and check out. '
        'You can create an account to track orders, or check out as a guest.</li><li>We deliver across Singapore '
        f'(free above S$30, otherwise S$1.99) and ship overseas. See <a href="/shipping/">shipping and delivery</a>.</li></ol>',
        f'<p class="small">A problem with an order? Email <a href="mailto:{SITE["order_email"]}">{SITE["order_email"]}</a> with your order number.</p></section>',
        '<aside class="callout" aria-labelledby="h-fakes"><h2 id="h-fakes">Beware of fakes</h2><p>Buy only from hstmedical.com or the '
        'stores below, and check the web address before you pay. Everything sold here is 100% genuine HST Medical product, sent direct from us.</p></aside>',
        '</div>',
        '<h2 class="wtb-h">Pharmacies and stores in Singapore</h2>',
        f'<nav class="wtb-jump" aria-label="Stockists"><ul>{jump}</ul></nav>',
    ]
    for c in chains:
        host = c["online"].split("//")[1].split("/")[0].replace("www.", "")
        head = (f'<div class="wtb-head"><h3>{e(c["chain"])}</h3>'
                f'<a href="{e(c["online"])}" rel="noopener">{"Shop online" if "Online" in c["chain"] else e(c["chain"].split(" 益")[0]) + " online"} <span class="small">({e(host)})</span></a></div>')
        extra = ""
        if c.get("hotline"):
            extra = f'<p class="small">Hotline <a href="tel:{tel(c["hotline"])}">{e(c["hotline"])}</a>, {e(c["hotline_hours"])}.</p>'
        items = []
        for s in c["stores"]:
            bits = [f'<b>{e(s["name"])}</b>', f'<address>{e(s["address"])}</address>']
            if s.get("tel"):
                bits.append(f'<span>{phones(s["tel"])}</span>')
            if s.get("hours"):
                bits.append(f'<span class="small">{e(s["hours"])}</span>')
            items.append("<li>" + "".join(bits) + "</li>")
        lst = f'<ul class="wtb-stores">{"".join(items)}</ul>' if items else '<p class="small">Online only.</p>'
        out.append(f'<section class="wtb-chain" id="{anchor(c["chain"])}">{head}{extra}{lst}</section>')
    out.append('<div class="wtb-trade"><div><h2>Stock HST Medical</h2><p class="small">Pharmacies, clinics, TCM halls and distributors '
               'order direct. Be an entrepreneur: join us as a reseller.</p></div><a class="btn" href="/resellers/">Trade enquiries</a></div>')
    return "\n".join(out)


# ---------------- About ----------------
ABOUT = """<div class="grid12" style="align-items:start">
  <div class="article" style="grid-column:1 / span 7">
    <h2>Higher, Stronger, Together</h2>
    <p>HST Medical (博诚药业) is a Singapore health supplements and pain relief company, best known for Rheuma-Salve® Pain Relief Balm, one of Singapore’s iconic balms. Over the years the name has come to stand for <b>Higher, Stronger, Together</b>: the aspiration to go higher, be stronger and get together to do great things for the world, and it all starts with one’s holistic health.</p>
    <h2>A heritage that began in 1930</h2>
    <p>The name is a tribute to Heng Say Tong, the medical hall established by the family of the company’s co-founders. HST Medical Pte Ltd was incorporated in 1994 and draws on nearly a century of heritage in healthcare.</p>
    <h2>The best of East and West</h2>
    <p>HST Medical brings together professionals from Traditional Chinese Medicine (TCM) and Western pharmacological backgrounds, who formulate supplements that are easy to take and affordable for everyone. The range covers pain relief, kids’ vitamins, immunity support for colds and flu, joint support, beauty and much more.</p>
    <h2>Quality and safety first</h2>
    <p>From research and development to packaging and manufacturing, HST Medical follows authority guidelines, approved procedures and inspected premises. Ingredients are tested for authenticity, finished products are verified for safety, and third-party manufacturing is audited.</p>
    <h2>Part of Kowa Pharmaceutical Asia</h2>
    <p>On 29 May 2026 HST Medical became a wholly-owned subsidiary of Kowa Pharmaceutical Asia Pte. Ltd., part of Japan’s Kowa group. The HST Medical name and the existing leadership team stay: Ellis Tan continues as General Manager, and co-founder Simone Tan serves as Director and Head of Business Development, supporting President Nikhil Kapur. With Kowa, HST Medical is preparing to take Rheuma-Salve®, Heritage®, HST Medical® and Zoo-Vite® across ASEAN and beyond.</p>
    <h2>Home of Rheuma-Salve® and Zoo-Vite®</h2>
    <p>For backache, muscle sprains or strains, arthritis, rheumatism and other joint pains there is the Rheuma-Salve® range: balm, liniment, patch, crème and Medi-Stick, with travel packs too. For children, the Zoo-Vite® vitamins range was featured by Sassy Mama in “Picky Eaters? Why Multivitamins Can Help Fill Your Kid’s Nutrient Gap”.</p>
  </div>
  <div style="grid-column:8 / span 5" class="stack">
    <div class="label"><div class="facts" style="grid-template-columns:1fr"><div><b>1930</b><p>Heng Say Tong medical hall, the family business behind the name.</p></div><div><b>1994</b><p>HST Medical Pte Ltd incorporated in Singapore.</p></div><div><b>2026</b><p>Joined Kowa Pharmaceutical Asia, part of the Kowa group.</p></div></div></div>
    <div class="label"><div class="label-body"><h3>Awards and ratings</h3><ul class="checks" style="margin-top:.5rem">
      <li><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg><span><b>Best Hair Supplements</b>, Beauty Insiders’ Choice Award: Shou Wu Hair Plus (Beauty Insider Health &amp; Wellness Awards 2024)</span></li>
      <li><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg><span><b>Best Wellness Supplement</b>, Readers’ Choice Award: Sleep Aid (Beauty Insider Health &amp; Wellness Awards 2024)</span></li>
      <li><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg><span><b>Guardian Awards 2024</b> winner: Rheuma-Salve® Pain Relief Balm</span></li>
      <li><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg><span><b>5.0 on Google</b>, Top Rated, verified by Trustindex</span></li>
    </ul></div></div>
    <div class="label"><div class="label-body trade"><div><h3>Be an entrepreneur</h3><p class="small" style="margin-top:.25rem">Sell HST Medical products: buy from us in bulk and join us as a reseller.</p></div><a class="btn" href="/resellers/">Join as a reseller</a></div></div>
  </div>
</div>"""


# ---------------- Shipping ----------------
SHIPPING = """<div class="article">
<p>We aim to make shopping with us easy. Countries have different import and tax rules, so please read the terms below before you order.</p>
<h2>Singapore delivery</h2>
<p><b>Free on orders above S$30.</b> Orders of S$30.00 and below pay S$1.99 delivery.</p>
<p>We cannot deliver to P.O. Box addresses or restricted areas, for example Changi Airport, the Cargo Complex, Alps Avenue, PSA terminals, army camps (CMPB, Gombak Base, air bases, naval bases), Police HQ, the Prison Complex, Police Coast Guard bases, Woodlands and Tuas Checkpoints, Jurong Island, and island areas such as Pulau Ubin, Pulau Tekong, the Southern Islands and Lazarus Island.</p>
<p>Please key in your 6-digit postal code correctly: the delivery charge is worked out from it.</p>
<h2>Overseas delivery</h2>
<ul><li><b>Express shipping</b>: most countries outside Singapore, 3 to 7 working days.</li><li><b>Standard shipping</b>: selected countries only, including Malaysia, the Philippines and Vietnam, up to 21 working days.</li></ul>
<p>A valid contact number is required for every order, local and overseas: our shipping partners need it to deliver.</p>
<h2>Prices, taxes and duties</h2>
<p>All prices include Singapore GST at the prevailing rate of 9%. Overseas orders may be subject to import policies, import taxes, customs duties and fees in the destination country. These are not included in your order total and are paid by the recipient; please check with your local customs office before ordering.</p>
<p>The gross weight of a product is the product with its box, if any. It does not include the carton or packing used for international delivery.</p>
<h2>Refunds and returns</h2>
<p>We cannot accept refund or return requests, and the products are considered sold, when the recipient refuses to pay customs duties, VAT or consumption tax, or does not hold the documents, certificates or licences their local customs require for import. For any other problem with an order, email <a href="mailto:order@hstmedical.com">order@hstmedical.com</a>.</p>
<h2>Country notes</h2>
<p class="small">Customs requirements and restrictions, with effect from 10 March 2026. Delivery depends on each courier’s coverage.</p>
<ul>
<li><b>Middle East</b>: deliveries are suspended because of carrier disruptions. Orders with a Middle East address are cancelled and refunded in full to the original payment method within 3 to 5 business days.</li>
<li><b>Australia</b>: duties and taxes apply when the order total exceeds AUD 1,000.</li>
<li><b>China (PRC)</b>: an order with more than one item must not exceed CNY 1,000 in total.</li>
<li><b>European Union</b>: the recipient must hold the sanitary licence required by local or EU law. If customs return a parcel for a missing licence, the return shipping is charged.</li>
<li><b>Indonesia</b>: the tax ID number (NPWP) is required for all import shipments, business and personal.</li>
<li><b>Malaysia</b>: Rheuma-Salve products cannot be shipped to Malaysia. Local rules may limit personal imports to 2 bottles of supplements; check duties on supplements and external products such as balm and liniment.</li>
<li><b>United Kingdom</b>: duties and taxes apply when the order total exceeds EUR 150; notify your local authorities in advance about incoming parcels.</li>
<li><b>United States</b>: duties and taxes apply when the order total exceeds US$800, and import tariffs may apply, including higher tariffs on some products labelled Made in China. Tariffs are paid by the buyer to the US government; check with your tax authorities.</li>
<li><b>Vietnam</b>: duties and taxes apply when the order total exceeds VND 1,000,000.</li>
</ul>
</div>"""

PAGES = {
    "about": {
        "title": "About HST Medical",
        "excerpt": "Singapore’s health supplements and pain relief company since 1994, with roots in a family medical hall founded in 1930, and part of Kowa Pharmaceutical Asia since 2026.",
        "content": ABOUT,
        "meta": {"_hst_title": "About HST Medical (Kowa subsidiary) | Singapore health supplements",
                 "_hst_desc": "HST Medical (博诚药业): Singapore health supplements and pain relief since 1994, home of Rheuma-Salve and Zoo-Vite, part of Kowa Pharmaceutical Asia since 2026."},
    },
    "where-to-buy": {
        "title": "Where to buy",
        "excerpt": "Buy right here with free Singapore delivery above S$30, or find HST Medical at Guardian, Watsons, NHGP pharmacies, Essentials Pharmacy and FairPrice Online.",
        "content": where_to_buy(),
        "meta": {"_hst_title": "Where to buy HST Medical products in Singapore",
                 "_hst_desc": "HST Medical online store plus Guardian, Watsons, NHGP pharmacies, Essentials Pharmacy and FairPrice Online: every Singapore stockist with address and phone."},
    },
    "shipping": {
        "title": "Shipping and delivery",
        "excerpt": "Free Singapore delivery above S$30 (S$1.99 otherwise), express and standard shipping overseas, and the customs rules to know before you order.",
        "content": SHIPPING,
        "meta": {"_hst_title": "Shipping and delivery | HST Medical Singapore",
                 "_hst_desc": "Free Singapore delivery above S$30, S$1.99 otherwise. Overseas express (3 to 7 working days) and standard shipping, GST, duties and country rules."},
    },
}


# Corrections to prototype-derived copy that the live site contradicts (applied to every page the importer writes).
FIXES = [
    ("Free island-wide delivery on orders over S$60.", "Free Singapore delivery on orders above S$30."),
    ("Free island-wide delivery over S$60", "Free Singapore delivery above S$30"),
    ("free over S$60", "free above S$30"),
    ("Kowa Company, Ltd. (Nagoya, est. 1894) owns consumer brands such as Vantelin topical pain relief and Three Dimension Mask. HST Medical joined the group in 2024. Whether Kowa's Singapore range is listed here is still to be decided with the client.",
     "Since 29 May 2026 HST Medical has been part of Kowa Pharmaceutical Asia, the Singapore-based pharmaceutical arm of Japan’s Kowa group (founded 1894). Kowa’s product line is set to join HST Medical’s distribution; which Kowa products this store lists is still to be decided with the client."),
    ("made in Singapore since 1994. A Kowa subsidiary.", "from a Singapore company founded in 1994, now part of Kowa Pharmaceutical Asia."),
    ("a Kowa company since 2024", "part of Kowa Pharmaceutical Asia since 2026"),
    ("part of Kowa since 2024", "part of Kowa Pharmaceutical Asia since 2026"),
    ("Thirty years on Singapore's pharmacy shelves", "A Singapore name since 1994"),
]


def fix(text):
    for old, new in FIXES:
        text = text.replace(old, new)
    return text


def fix_data(data):
    """Apply FIXES to every string in a REST payload (title, excerpt, content, meta values)."""
    if isinstance(data, str):
        return fix(data)
    if isinstance(data, dict):
        return {k: fix_data(v) for k, v in data.items()}
    if isinstance(data, list):
        return [fix_data(v) for v in data]
    return data


# ---------------- pages ported from the live site's own HTML (saved by fetch_live_pages.py) ----------------
import re as _re

LIVEPAGES = os.path.join(os.path.dirname(os.path.abspath(__file__)), "live", "pages")
KEEP = {"p", "h2", "h3", "h4", "ul", "ol", "li", "a", "strong", "b", "em", "i", "br", "table", "tr", "td", "th", "thead", "tbody"}


def live_page(slug):
    return json.load(open(os.path.join(LIVEPAGES, slug + ".json"), encoding="utf-8"))


def clean_live(raw, cut_at_store=False):
    """Live page HTML -> plain Classic Editor HTML: allowed tags only, no attributes except href, internal links
    root-relative, h4 -> h3, no images, embeds, scripts or EasyCart widgets."""
    raw = _re.sub(r"<(script|style|iframe|form|noscript)\b.*?</\1>", "", raw, flags=_re.S | _re.I)
    if cut_at_store:  # range landing pages: keep the editorial copy before the first EasyCart product widget
        i = raw.find('<div class="ec_')
        raw = raw[:i] if i > -1 else raw

    def tag(m):
        closing, name, attrs = m.group(1), m.group(2).lower(), m.group(3) or ""
        if name not in KEEP:
            return ""
        name = "h3" if name == "h4" else name
        if closing:
            return "</%s>" % name
        if name == "a":
            href = _re.search(r'href="([^"]*)"', attrs)
            href = href.group(1) if href else ""
            href = _re.sub(r"^https?://(?:www\.)?hstmedical\.com", "", href) or "/"
            ext = href.startswith("http")
            return '<a href="%s"%s>' % (href, ' rel="noopener"' if ext else "")
        return "<%s>" % name

    out = _re.sub(r"<(/?)([a-zA-Z0-9]+)([^>]*)>", tag, raw)
    out = out.replace("&nbsp;", " ").replace("\xa0", " ")
    out = _re.sub(r"<(p|h2|h3|li)>\s*(<br>\s*)*</\1>", "", out)
    out = _re.sub(r"<a href=\"[^\"]*\">\s*</a>", "", out)
    out = _re.sub(r"\n\s*\n+", "\n", out)
    return out.strip()


PRIVACY = clean_live(live_page("privacy-policy")["content"]["rendered"])
DISCLAIMER = clean_live(live_page("medical-disclaimer")["content"]["rendered"])
RESOURCES = clean_live(live_page("resources")["content"]["rendered"])

CONTACT_FACTS = """<div style="grid-column:1 / span 5" class="label"><div class="facts" style="grid-template-columns:1fr">
    <div><b>General enquiries</b><p>Feedback, collaborations, events, sponsorships and product questions.<br><a href="mailto:contact@hstmedical.com">contact@hstmedical.com</a></p></div>
    <div><b>Orders</b><p>A problem with an online order? Email <a href="mailto:order@hstmedical.com">order@hstmedical.com</a> with your order number.</p></div>
    <div><b>Distributors and resellers</b><p>Stockists in ASEAN, Asia Pacific, the EU, the Middle East and Africa, Latin America and the Americas are welcome.<br><a href="mailto:resellercontact@hstmedical.com">resellercontact@hstmedical.com</a> · <a href="/resellers/">Trade enquiries</a></p></div>
    <div><b>Looking for a job?</b><p>See <a href="/jobs/">jobs at HST Medical</a>.</p></div>
    <div><b>HST Medical Pte Ltd</b><p>A Kowa subsidiary · Business Registration 199405743E<br>152 Paya Lebar Road, #02-06 Citipoint Industrial Complex, Singapore 409020<br>Telephone <a href="tel:+6565365108">+65 6536 5108</a> ext. 816<br><a href="https://maps.google.com/?q=HST+Medical+Pte+Ltd+152+Paya+Lebar+Road+Singapore+409020" rel="noopener">Open in Google Maps</a></p></div>
  </div></div>"""

RESELLER_INTRO = """<div class="article reseller-intro">
<p class="langs"><span lang="zh-Hans">欢迎</span> welcome <span lang="hi">स्वागत</span> selamat datang <span lang="ja">いらっしゃいませ</span> <span lang="ko">환영</span> <span lang="ru">добро пожаловать</span> mabuhay <span lang="th">ยินดีต้อนรับ</span> <span lang="vi">chào mừng</span>!</p>
<p>We are glad you found this page, meant for passionate and dedicated professionals and partners who want to build a trustworthy health supplements business with us. We hope you grow with us and succeed with us.</p>
<h2>Higher, Stronger, Together</h2>
<p>Singapore brand HST Medical is a trusted, established health supplements company that has grown through the decades, bringing affordable supplements rooted in traditional heritage and contemporary science. Some of our most popular products for consumers and trade partners alike:</p>
<ul>
<li><a href="/store/rheuma-salve-balm/">Rheuma-Salve® Pain Relief Balm</a> and the rest of the Rheuma-Salve® range</li>
<li><a href="/store/pearl-powder/">Pearl Powder</a>, a classic for beauty and skincare</li>
<li><a href="/store/shou-wu-hair-plus/">Shou Wu Hair Plus</a>, a time-honoured hair tonic supplement</li>
<li><a href="/store/boost-immune/">Boost Immune</a>, great-tasting effervescent vitamin C tablets</li>
<li><a href="/shop/kids/">Zoo-Vite® kids’ vitamins</a>: immunity support, DHA and calcium in tasty jelly sticks and gummies</li>
<li>Joint health supplements such as <a href="/store/arthro-gard/">Arthro Gard</a>, Shark Cartilage and <a href="/store/maxi-cal/">Maxi-Cal</a></li>
</ul>
<h2>Be a partner today</h2>
<p>We welcome you to be part of our extended family. Tell us about your business below, or email <a href="mailto:resellercontact@hstmedical.com">resellercontact@hstmedical.com</a>.</p>
</div>"""

JOBS = """<div class="article">
<p><b>We are hiring!</b> If you are passionate about working in sales and enjoy talking to customers, this could be the right opportunity for you.</p>
<h2>Positions available</h2>
<ul><li>Sales Advisors</li><li>Production Operator</li></ul>
<p>Tell us why you qualify: email <a href="mailto:hr@hstmedical.com?subject=Jobs">hr@hstmedical.com</a>.</p>
</div>"""

PROMOS = """<div class="article">
<h2>Instant S$20 off storewide</h2>
<p>Spend S$80 and above and S$20 comes off your order automatically in the cart. Limited time, while stocks last; terms and conditions apply.</p>
<h2>Free delivery in Singapore</h2>
<p>Orders above S$30 with a Singapore address are delivered free (S$1.99 for orders of S$30 and below). Addresses must not be P.O. boxes or in restricted areas; see <a href="/shipping/">shipping and delivery</a>. There are no shipping discounts for deliveries outside Singapore at the moment.</p>
<h2>Never miss a promotion</h2>
<p>Subscribe to our Telegram channel <a href="https://t.me/hstmedical" rel="noopener">@hstmedical</a> for new promotions as they go live.</p>
</div>"""

PAGES.update({
    "privacy": {
        "title": "Privacy policy, terms and conditions",
        "excerpt": "Terms and conditions of sale, returns, international shipping, cookies and how HST Medical handles your personal data under Singapore’s PDPA.",
        "content": '<div class="article">' + PRIVACY + "</div>",
        "meta": {"_hst_title": "Privacy policy, terms and conditions | HST Medical",
                 "_hst_desc": "HST Medical terms and conditions, returns policy, international shipping, cookies and privacy statement (PDPA)."},
    },
    "medical-disclaimer": {
        "title": "Medical disclaimer",
        "excerpt": "Information on this website is for general education only and is not a substitute for advice from a doctor or pharmacist.",
        "content": '<div class="article">' + DISCLAIMER + "</div>",
        "meta": {"_hst_title": "Medical disclaimer | HST Medical",
                 "_hst_desc": "HST Medical's medical disclaimer: website content is general information, not medical advice. Consult a doctor or pharmacist."},
    },
    "resources": {
        "title": "Useful health resources",
        "excerpt": "Trusted online references on health, medicines and mental well-being, from HealthHub Singapore and the World Health Organization.",
        "content": '<div class="article">' + RESOURCES + "</div>",
        "meta": {"_hst_title": "Useful health resources | HST Medical",
                 "_hst_desc": "Trusted health references chosen by HST Medical: HealthHub SG, WHO Q&A, MedlinePlus and WHO mental health resources."},
    },
    "jobs": {
        "title": "Jobs at HST Medical",
        "excerpt": "Join HST Medical, part of Kowa Pharmaceutical Asia. We are hiring Sales Advisors and a Production Operator.",
        "content": JOBS,
        "meta": {"_hst_title": "Jobs at HST Medical (Kowa subsidiary) | Singapore",
                 "_hst_desc": "HST Medical is hiring Sales Advisors and a Production Operator in Singapore. Email hr@hstmedical.com."},
    },
    "promos": {
        "title": "Online store promotions",
        "excerpt": "Current offers on hstmedical.com: S$20 off when you spend S$80, free Singapore delivery above S$30, and deals first on Telegram.",
        "content": PROMOS,
        "meta": {"_hst_title": "Promotions | HST Medical online store",
                 "_hst_desc": "S$20 off storewide when you spend S$80, free Singapore delivery above S$30. Follow @hstmedical on Telegram for new deals."},
    },
})

# Prototype pages that keep their form but take the live content.
PROTO_EDITS = {
    "contact": lambda body: _re.sub(r'<div style="grid-column:1 / span 5" class="label">.*?</div></div>', lambda m: CONTACT_FACTS, body, count=1, flags=_re.S),
    "resellers": lambda body: RESELLER_INTRO + "\n" + body,
}


def _story(slug):
    html_ = clean_live(live_page(slug)["content"]["rendered"], cut_at_store=True)
    html_ = _re.sub(r"<h2>\s*As seen on national TV!?\s*</h2>", "", html_)  # the TV commercial lives on the home page
    html_ = _re.sub(r"\s*<br>\s*", " ", html_)  # the live layout forced line breaks mid-sentence
    return '<div class="shelf-story-body">' + html_ + "</div>"


# Range landing copy from the live site, shown under the products on these ranges.
SHELF_STORY = {"pain-relief": _story("pain-relief"), "beauty-wellness": _story("look-good-feel-young"), "kids": _story("zoo-vite-vitamins-kids")}


# ======================================================================================================
# Editor-friendly versions (3 Oct 2026): every page is stored the way the Classic Editor saves it, so it opens
# cleanly in the Visual tab and WordPress adds the paragraphs: plain paragraphs separated by a blank line,
# headings, lists, links, bold, line breaks, and shortcodes for the components ([hst_contact_form],
# [hst_trade_form], [hst_awards], [hst_faq]). No layout <div>s, inline styles, icons or classes. Page layouts
# (two columns, store tiles, chips) come from the theme's CSS, keyed on the page name.
# ======================================================================================================

def to_editor(html_):
    """HTML with <p> tags -> Classic Editor storage: no <p>, a blank line between blocks."""
    t = _re.sub(r"</?div[^>]*>", "\n", html_)
    t = _re.sub(r"<p[^>]*>\s*", "\n\n", t)
    t = _re.sub(r"\s*</p>", "\n\n", t)
    t = _re.sub(r"\s*(<(?:h2|h3|ul|ol)>)", r"\n\n\1", t)
    t = _re.sub(r"(</(?:h2|h3|ul|ol)>)\s*", r"\1\n\n", t)
    t = _re.sub(r"\s*(<li>)", r"\n\1", t)
    t = _re.sub(r"\s*(</ul>|</ol>)", r"\n\1", t)
    t = _re.sub(r"[ \t]+\n", "\n", t)
    t = _re.sub(r"\n{3,}", "\n\n", t)
    return t.strip()


def tel_link(n):
    return '<a href="tel:%s">%s</a>' % (tel(n), e(n.strip()))


def where_to_buy_editor():
    out = [
        "<h2>Buy online from HST Medical</h2>",
        "<ol>\n<li>Find your product and choose a pack size on its page.</li>\n<li>Add it to your cart and check out. You can create an account to track orders, or check out as a guest.</li>\n<li>We deliver across Singapore and ship overseas. See <a href=\"/shipping/\">shipping and delivery</a>.</li>\n</ol>",
        "A problem with an order? Email <a href=\"mailto:%s\">%s</a> with your order number." % (SITE["order_email"], SITE["order_email"]),
        "<h2>Beware of fakes</h2>",
        "Buy only from hstmedical.com or the stores below, and check the web address before you pay. Everything sold here is 100% genuine HST Medical product, sent direct from us.",
    ]
    for c in SITE["stockists"]:
        host = c["online"].split("//")[1].split("/")[0].replace("www.", "")
        out.append("<h2>%s</h2>" % e(c["chain"]))
        line = 'Shop online: <a href="%s">%s</a>' % (e(c["online"]), e(host))
        if c.get("hotline"):
            line += "\nHotline %s, %s." % (tel_link(c["hotline"]), e(c["hotline_hours"]))
        out.append(line.replace("\n", "<br>\n"))
        if c["stores"]:
            items = []
            for st in c["stores"]:
                bits = ["<strong>%s</strong>" % e(st["name"]), e(st["address"])]
                if st.get("tel"):
                    bits.append(" / ".join(tel_link(x) for x in st["tel"].split("/")))
                if st.get("hours"):
                    bits.append(e(st["hours"]))
                items.append("<li>" + "<br>".join(bits) + "</li>")
            out.append("<ul>\n" + "\n".join(items) + "\n</ul>")
    out.append("<h2>Stock HST Medical</h2>")
    out.append('Pharmacies, clinics, TCM halls and distributors order direct. Be an entrepreneur and join us as a reseller: see <a href="/resellers/">trade enquiries</a>.')
    return "\n\n".join(out)


ABOUT_EDITOR = """HST Medical (博诚药业) is a Singapore health supplements and pain relief company, best known for Rheuma-Salve® Pain Relief Balm, one of Singapore’s iconic balms. Over the years the name has come to stand for <strong>Higher, Stronger, Together</strong>: the aspiration to go higher, be stronger and get together to do great things for the world, and it all starts with one’s holistic health.

<h2>A heritage that began in 1930</h2>

The name is a tribute to Heng Say Tong, the medical hall established by the family of the company’s co-founders. HST Medical Pte Ltd was incorporated in 1994 and draws on nearly a century of heritage in healthcare.

<ul>
<li><strong>1930</strong>: Heng Say Tong medical hall, the family business behind the name</li>
<li><strong>1994</strong>: HST Medical Pte Ltd incorporated in Singapore</li>
<li><strong>2026</strong>: joined Kowa Pharmaceutical Asia, part of the Kowa group</li>
</ul>

<h2>The best of East and West</h2>

HST Medical brings together professionals from Traditional Chinese Medicine (TCM) and Western pharmacological backgrounds, who formulate supplements that are easy to take and affordable for everyone. The range covers pain relief, kids’ vitamins, immunity support for colds and flu, joint support, beauty and much more.

<h2>Quality and safety first</h2>

From research and development to packaging and manufacturing, HST Medical follows authority guidelines, approved procedures and inspected premises. Ingredients are tested for authenticity, finished products are verified for safety, and third-party manufacturing is audited.

<h2>Part of Kowa Pharmaceutical Asia</h2>

On 29 May 2026 HST Medical became a wholly-owned subsidiary of Kowa Pharmaceutical Asia Pte. Ltd., part of Japan’s Kowa group. The HST Medical name and the existing leadership team stay: Ellis Tan continues as General Manager, and co-founder Simone Tan serves as Director and Head of Business Development, supporting President Nikhil Kapur. With Kowa, HST Medical is preparing to take Rheuma-Salve®, Heritage®, HST Medical® and Zoo-Vite® across ASEAN and beyond.

<h2>Home of Rheuma-Salve® and Zoo-Vite®</h2>

For backache, muscle sprains or strains, arthritis, rheumatism and other joint pains there is the <a href="/shop/pain-relief/">Rheuma-Salve® range</a>: balm, liniment, patch, crème and Medi-Stick, with travel packs too. For children, the <a href="/shop/kids/">Zoo-Vite® vitamins range</a> was featured by Sassy Mama in “Picky Eaters? Why Multivitamins Can Help Fill Your Kid’s Nutrient Gap”.

<h2>Awards and ratings</h2>

[hst_awards]

<h2>Be an entrepreneur</h2>

Sell HST Medical products: buy from us in bulk and <a href="/resellers/">join us as a reseller</a>."""

BRANDS_EDITOR = """<h2>Rheuma-Salve®</h2>

Singapore’s extra-strength pain relief since 1994: balm, crème, liniment, patch and Medi-Stick.

<ul>
<li><a href="/shop/pain-relief/">Premium Pain Relief</a></li>
</ul>

<h2>Heritage®</h2>

Premium traditional tonics in easy-to-take capsules, plus medicated oils: ginseng, cordyceps, lingzhi, deer antler, pearl powder, squalene and crocodile oil.

<ul>
<li><a href="/shop/immunity-energy/">Immunity &amp; Energy</a></li>
<li><a href="/shop/beauty-wellness/">Beauty &amp; Wellness</a></li>
<li><a href="/shop/traditional-pain-relief/">Traditional Pain Relief</a></li>
</ul>

<h2>HST Medical®</h2>

Supplements and herbal remedies for daily needs: cough and cold, bones and joints, sleep, eyes, heart, liver and vitality.

<ul>
<li><a href="/shop/cough-cold-flu/">Cough, Cold &amp; Flu</a></li>
<li><a href="/shop/bones-joints/">Bones &amp; Joints</a></li>
<li><a href="/shop/alertness-memory-vision/">Alertness, Memory &amp; Vision</a></li>
<li><a href="/shop/stress-sleep/">Stress, Anxiety &amp; Sleep</a></li>
<li><a href="/shop/immunity-allergy/">Immunity &amp; Allergy</a></li>
<li><a href="/shop/heart-liver-vitality/">Heart, Liver, Urinary &amp; Vitality</a></li>
</ul>

<h2>Zoo-Vite®</h2>

Kids’ gummies and jelly sticks with characters children remember: Perky Penguin, Inspector Charley, Safari Buddies, Super Panda and Professor Skippy. No preservatives.

<ul>
<li><a href="/shop/kids/">Kids Supplements</a></li>
</ul>

<h2>Part of the Kowa group</h2>

Since 29 May 2026 HST Medical has been part of Kowa Pharmaceutical Asia, the Singapore-based pharmaceutical arm of Japan’s Kowa group, founded in 1894. <a href="/about/">Read our story</a>."""

CONTACT_EDITOR = """<h2>General enquiries</h2>

Feedback, collaborations, events, sponsorships and product questions: <a href="mailto:contact@hstmedical.com">contact@hstmedical.com</a>, or use the form.

<h2>Orders</h2>

A problem with an online order? Email <a href="mailto:order@hstmedical.com">order@hstmedical.com</a> with your order number.

<h2>Distributors and resellers</h2>

Stockists in ASEAN, Asia Pacific, the EU, the Middle East and Africa, Latin America and the Americas are welcome: <a href="mailto:resellercontact@hstmedical.com">resellercontact@hstmedical.com</a> or the <a href="/resellers/">trade enquiry form</a>.

<h2>Jobs</h2>

See <a href="/jobs/">jobs at HST Medical</a>.

<h2>HST Medical Pte Ltd</h2>

A Kowa subsidiary. Business Registration 199405743E.
152 Paya Lebar Road, #02-06 Citipoint Industrial Complex, Singapore 409020
Telephone <a href="tel:+6565365108">+65 6536 5108</a> ext. 816
<a href="https://maps.google.com/?q=HST+Medical+Pte+Ltd+152+Paya+Lebar+Road+Singapore+409020">Open in Google Maps</a>

[hst_contact_form]"""

RESELLERS_EDITOR = """<span lang="zh-Hans">欢迎</span> welcome <span lang="hi">स्वागत</span> selamat datang <span lang="ja">いらっしゃいませ</span> <span lang="ko">환영</span> <span lang="ru">добро пожаловать</span> mabuhay <span lang="th">ยินดีต้อนรับ</span> <span lang="vi">chào mừng</span>!

We are glad you found this page, meant for passionate and dedicated professionals and partners who want to build a trustworthy health supplements business with us. We hope you grow with us and succeed with us.

<h2>Higher, Stronger, Together</h2>

Singapore brand HST Medical is a trusted, established health supplements company that has grown through the decades, bringing affordable supplements rooted in traditional heritage and contemporary science. Some of our most popular products for consumers and trade partners alike:

<ul>
<li><a href="/store/rheuma-salve-balm/">Rheuma-Salve® Pain Relief Balm</a> and the rest of the Rheuma-Salve® range</li>
<li><a href="/store/pearl-powder/">Pearl Powder</a>, a classic for beauty and skincare</li>
<li><a href="/store/shou-wu-hair-plus/">Shou Wu Hair Plus</a>, a time-honoured hair tonic supplement</li>
<li><a href="/store/boost-immune/">Boost Immune</a>, great-tasting effervescent vitamin C tablets</li>
<li><a href="/shop/kids/">Zoo-Vite® kids’ vitamins</a>: immunity support, DHA and calcium in tasty jelly sticks and gummies</li>
<li>Joint health supplements such as <a href="/store/arthro-gard/">Arthro Gard</a> and <a href="/store/maxi-cal/">Maxi-Cal</a></li>
</ul>

<h2>What a trade account includes</h2>

<ul>
<li><strong>A territory manager</strong>: one contact for orders, re-orders and promotions.</li>
<li><strong>Product sheets</strong>: benefits, usage, active ingredients, item codes and pack configurations.</li>
<li><strong>Trade pricing</strong>: single, twin, triple, value and travel packs.</li>
<li><strong>Shelf support</strong>: point-of-sale material, product training and seasonal campaigns.</li>
</ul>

<h2>Be a partner today</h2>

Tell us about your business with the form, or email <a href="mailto:resellercontact@hstmedical.com">resellercontact@hstmedical.com</a>.

[hst_trade_form]"""

PAGES["about"]["content"] = ABOUT_EDITOR
PAGES["where-to-buy"]["content"] = where_to_buy_editor()
PAGES["brands"] = {
    "title": "Our brands",
    "excerpt": "Rheuma-Salve®, Heritage®, HST Medical® and Zoo-Vite®: four brands from one Singapore company, now part of the Kowa group.",
    "content": BRANDS_EDITOR,
    "meta": {"_hst_title": "Our brands: Rheuma-Salve, Heritage, HST Medical, Zoo-Vite | HST Medical",
             "_hst_desc": "HST Medical's four brands: Rheuma-Salve pain relief, Heritage tonics, HST Medical supplements and Zoo-Vite kids' vitamins."},
}
PAGES["contact"] = {
    "title": "Contact us",
    "excerpt": "Questions about an order, a product or a trade account? Email us or send the form and we will reply by email.",
    "content": CONTACT_EDITOR,
    "meta": {"_hst_title": "Contact HST Medical (Kowa subsidiary) | Singapore",
             "_hst_desc": "Contact HST Medical: contact@hstmedical.com, order@hstmedical.com, +65 6536 5108. 152 Paya Lebar Road, Singapore 409020."},
}
PAGES["resellers"] = {
    "title": "Trade and resellers",
    "excerpt": "Pharmacies, clinics, TCM halls and distributors: join HST Medical as a reseller and grow with a trusted Singapore brand.",
    "content": RESELLERS_EDITOR,
    "meta": {"_hst_title": "Join HST Medical as a reseller | Trade enquiries",
             "_hst_desc": "Become an HST Medical reseller: trade pricing, a territory manager and shelf support for pharmacies, clinics, TCM halls and distributors."},
}
for _k in ("shipping", "privacy", "medical-disclaimer", "resources", "jobs", "promos", "about", "where-to-buy", "brands", "contact", "resellers"):
    PAGES[_k]["content"] = to_editor(PAGES[_k]["content"])
PROTO_EDITS = {}
SHELF_STORY = {k: to_editor(v) for k, v in SHELF_STORY.items()}
