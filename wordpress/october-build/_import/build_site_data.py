"""Writes the HST Medical Core plugin's data/site.json: content carried over from the live hstmedical.com
(read 3 Oct 2026 from /, /availability/, /about/, /shipping/ and the Kowa news post).

Holds what the catalogue PDF did not: stockist directory, awards, Google rating, store labels
(Popular / New), Chinese product names, delivery terms, the current promotion, Telegram, and the
301 map from live URLs to this build's URLs. Run again after editing; the plugin reads the file directly.
"""
import json
import os

OUT = os.path.join(os.path.dirname(os.path.abspath(__file__)), "..", "wordpress", "wp-content", "plugins",
                   "hst-medical-core", "data", "site.json")

SG = "Singapore"


def store(name, address, tel="", hours="", note=""):
    return {k: v for k, v in {"name": name, "address": address, "tel": tel, "hours": hours, "note": note}.items() if v}


stockists = [
    {
        "chain": "Guardian",
        "online": "https://www.guardian.com.sg",
        "stores": [
            store("Changi Airport T1 (Departure Lounge East)", "80 Airport Boulevard #02-69, Changi Airport Terminal 1, Singapore 819642", "+65 6449 8049"),
            store("Changi Airport T2 (Departure Lounge South)", "60 Airport Boulevard #026-115-01, Changi Airport Terminal 2, Singapore 819643", "+65 6243 1050"),
            store("Changi Airport T2 (Departure Lounge North)", "60 Airport Boulevard #026-095A, Changi Airport Terminal 2, Singapore 819643", "+65 6546 1787"),
            store("Changi Airport T2 (Check-in Hall North)", "60 Airport Boulevard #026-012, Changi Airport Terminal 2, Singapore 819643", "+65 6214 9231"),
            store("Jewel Changi Airport", "78 Airport Boulevard #B1-291, Jewel, Singapore 819666", "+65 6290 6417"),
            store("Causeway Point", "1 Woodlands Square #B1-28/29/30, Causeway Point, Singapore 738099", "+65 6894 3014"),
            store("IMM", "2 Jurong East Street 21 #01-57, IMM Building, Singapore 609601", "+65 6566 7660"),
            store("ION Orchard", "2 Orchard Turn #B4-02, ION Orchard, Singapore 238801", "+65 6884 5956"),
            store("Jurong Point", "63 Jurong West Central 3 #B1-27/28, Jurong Point Shopping Centre, Singapore 648331", "+65 6794 0501"),
            store("Marina Bay Sands", "2 Bayfront Avenue #B2-49, The Shoppes at Marina Bay Sands, Singapore 018972", "+65 6834 3598"),
            store("Takashimaya Shopping Centre", "391 Orchard Road #B2-15/23, Takashimaya Shopping Centre, Singapore 238872", "+65 6836 9382"),
            store("Northpoint", "930 Yishun Avenue 2 #B1-01/02, Northpoint Shopping Centre, Singapore 769098", "+65 6754 6574"),
            store("Paragon", "290 Orchard Road #B1-20/24, Paragon, Singapore 238859", "+65 6737 6282 / +65 6732 6762"),
            store("Parkway Parade", "80 Marine Parade Road #B1-147/149, Parkway Parade, Singapore 449269", "+65 6344 2102"),
            store("NEX", "23 Serangoon Central #B1-62/63, NEX, Singapore 556083", "+65 6634 2715"),
            store("VivoCity", "1 HarbourFront Walk #01-23, VivoCity, Singapore 098585", "+65 6376 9947"),
        ],
    },
    {
        "chain": "Watsons",
        "online": "https://www.watsons.com.sg",
        "stores": [
            store("Changi Airport T3 (Departure Lounge North)", "65 Airport Boulevard #02-66, Changi Airport Terminal 3, Singapore 819633", "+65 6546 5347"),
            store("Changi Airport T3 (Departure Lounge East)", "65 Airport Boulevard #B2-24, Changi Airport Terminal 3, Singapore 819663", "+65 6582 1512"),
            store("Jewel Changi Airport", "78 Airport Boulevard #B1-291, Jewel, Singapore 819666", "+65 6290 6417"),
            store("Raffles City", "252 North Bridge Road #B1-42, Singapore 179103", "+65 6994 2834"),
            store("Ngee Ann City", "391 Orchard Road #B2-06/09, Ngee Ann City, Singapore 238872", "+65 6735 4936"),
            store("VivoCity", "1 HarbourFront Walk #B2-15/16/17, VivoCity, Singapore 098585", "+65 6994 2834"),
        ],
    },
    {
        "chain": "NHGP pharmacies",
        "online": "https://www.pharmacy.nhg.com.sg/",
        "hotline": "+65 6340 2300",
        "hotline_hours": "Monday to Friday, 8.30 am to 5.30 pm",
        "stores": [
            store("Ang Mo Kio Polyclinic", "21 Ang Mo Kio Central 2, Singapore 569666"),
            store("Hougang Polyclinic", "89 Hougang Avenue 4, Singapore 538829"),
            store("Kallang Polyclinic", "701 Serangoon Road, Singapore 328263"),
            store("Sembawang Polyclinic", "21 Canberra Link #01-03, Singapore 756973"),
            store("Toa Payoh Polyclinic", "2003 Lorong 8 Toa Payoh, Singapore 319260"),
            store("Woodlands Polyclinic", "10 Woodlands Street 31, Singapore 738579"),
            store("Yishun Polyclinic", "2 Yishun Avenue 9, Singapore 768898"),
        ],
    },
    {
        "chain": "Essentials Pharmacy 益生药房",
        "online": "https://shopee.sg/essentialspharmacy",
        "stores": [
            store("People's Park Centre", "101 Upper Cross Street #01-23, People's Park Centre, Singapore 058357",
                  "+65 6538 3801 / +65 6532 5175", "Mon to Sat 10 am to 8.30 pm · Sun and public holidays 11 am to 5 pm"),
        ],
    },
    {"chain": "FairPrice Online", "online": "https://www.fairprice.com.sg", "stores": []},
]

awards = [
    {"title": "Best Hair Supplements", "award": "Beauty Insiders' Choice Award", "event": "Beauty Insider Health & Wellness Awards 2024",
     "product": "shou-wu-hair-plus", "product_name": "Shou Wu Hair Plus", "image": "award-beauty-insider-2024-shou-wu-hair-plus.webp"},
    {"title": "Best Wellness Supplement", "award": "Readers' Choice Award", "event": "Beauty Insider Health & Wellness Awards 2024",
     "product": "sleep-aid-melatonin-10mg", "product_name": "Sleep Aid (Melatonin 10mg)", "image": "award-beauty-insider-2024-sleep-aid.webp"},
    {"title": "Winner", "award": "Guardian Awards 2024", "event": "Guardian Awards 2024",
     "product": "rheuma-salve-balm", "product_name": "Rheuma-Salve® Pain Relief Balm", "image": "award-guardian-2024.webp"},
]

# The live store's own labels ("Popular!", "NEW!", "Buy 1 Get 1 Free"), by this build's product slug.
badges = {
    "pearl-powder": "Popular", "deep-sea-squalene": "Popular", "shou-wu-hair-plus": "Popular",
    "fish-oil-minigels": "Popular", "deer-antler": "Popular",
    "rheuma-salve-medi-stick": "New", "algaomega": "Buy 1 get 1 free",
}

# Bestsellers row on the home page: the live store's top listings and "Popular" products.
best_sellers = ["rheuma-salve-balm", "rheuma-salve-creme", "pearl-powder", "deep-sea-squalene",
                "shou-wu-hair-plus", "fish-oil-minigels", "rheuma-salve-medi-stick", "deer-antler"]

# Chinese names exactly as the live store shows them (灵芝袍子粉 is the live spelling; 孢 is the usual character, ask the client).
zh = {
    "rheuma-salve-balm": "特强止痛膏", "rheuma-salve-creme": "舒解疼痛霜", "rheuma-salve-liniment": "止痛精油",
    "crocodile-pure-skin-oil": "纯鳄鱼油", "pearl-powder": "珍珠粉丸", "deep-sea-squalene": "深海鲛鱼油",
    "shou-wu-hair-plus": "首乌发之宝", "arthro-gard": "骨节康先进配方", "lingzhi-cracked-spores": "灵芝袍子粉",
    "melatonin-5mg": "褪黑素", "curqmax": "抗炎宝", "deer-antler": "血茸", "dha-600": "脑黄金600",
    "boost-immune": "免疫康泡腾片", "synbioten": "益肠宝", "liver-gard-forte": "养肝宝",
    "zoo-vite-multivitamin-gummies": "儿童综合维生素软糖", "age-defying-nmn": "焕颜逆龄",
    "zoo-vite-elderberry-gummies": "黑接骨木软糖", "sleep-aid-melatonin-10mg": "舒睡宝", "c-rosehips": "蔷薇果",
    "neuro-gard": "脑血通",
}

# Live product URL slug -> this build's product slug (pack listings fold into one product with pack sizes).
product_map = {
    "rheuma-salve-pain-relief-balm-50g": "rheuma-salve-balm",
    "rheuma-salve-pain-relief-balm-50g-six-value-pack": "rheuma-salve-balm",
    "rheuma-salve-pain-relief-balm-travel-20g-twin-pack": "rheuma-salve-balm",
    "rheuma-salve-pain-relief-balm-travel-20g-eight-pack": "rheuma-salve-balm",
    "rheuma-salve-creme-twin-pack": "rheuma-salve-creme",
    "rheuma-salve-creme-travel-pack-10-sachets": "rheuma-salve-creme",
    "rheuma-salve-liniment-10ml-single-bottle": "rheuma-salve-liniment",
    "rheuma-salve-liniment-box-10ml-six": "rheuma-salve-liniment",
    "rheuma-salve-liniment-10ml-triple-pack": "rheuma-salve-liniment",
    "rheuma-salve-on-the-go-medi-stick-value-pack": "rheuma-salve-medi-stick",
    "crocodile-pure-skin-oil-50ml": "crocodile-pure-skin-oil",
    "crocodile-pure-skin-oil-50ml-triple-pack": "crocodile-pure-skin-oil",
    "pure-medicinal-pearl-powder": "pearl-powder",
    "pure-medicinal-pearl-powder-twin-pack": "pearl-powder",
    "korean-red-ginseng-twin-pack": "korean-red-ginseng",
    "cough-alievaid": "cough-alievaid-herbal-lintus",
    "deep-sea-squalene-twin-pack": "deep-sea-squalene",
    "shou-wu-hair-plus-twin-pack": "shou-wu-hair-plus",
    "hst-medical-arthro-gard-single-pack-joint-health-supplement-骨节康先进配方": "arthro-gard",
    "hst-medical-arthro-gard-twin-pack-joint-health-supplement-骨节康先进配方": "arthro-gard",
    "lingzhi-cracked-spores-plus": "lingzhi-cracked-spores",
    "lingzhi-cracked-spores-plus-twin-pack": "lingzhi-cracked-spores",
    "cordyceps-cs4": "cordyceps-cs-4",
    "cordyceps-cs4-twin-pack": "cordyceps-cs-4",
    "zoo-vite-immune-jelly-sticks": "zoo-vite-immune-jelly",
    "zoo-vite-dha-jelly-sticks": "zoo-vite-dha-jelly",
    "zoo-vite-lutein-jelly-sticks": "zoo-vite-lutein-jelly",
    "zoo-vite-safari-buddies-gummies": "zoo-vite-multivitamin-gummies",
    "zoo-vite-safari-buddies-gummies-twin-pack": "zoo-vite-multivitamin-gummies",
    "zoo-vite-perky-penguin-gummies": "zoo-vite-elderberry-gummies",
    "zoo-vite-perky-penguin-gummies-twin-pack": "zoo-vite-elderberry-gummies",
    "curqmax-twin-pack": "curqmax",
    "deer-antler-twin-pack": "deer-antler",
    "american-ginseng-twin-pack": "american-ginseng",
    "gold-lion-rheumatic-oil-triple-pack": "gold-lion-rheumatic-oil",
    "qian-li-zhui-feng-oil-triple-pack": "qian-li-zhui-feng-oil",
    "safflower-red-flower-oil-triple-pack": "safflower-red-flower-oil",
    "boost-immune-effervescent-tablets": "boost-immune",
    "boost-immune-48-effervescent-tablets": "boost-immune",
    "boost-immune-96-effervescent-tablets": "boost-immune",
    "max-omega-twin-pack": "max-omega",
    "dha-600-twin-pack": "dha-600",
    "synbioten-twin-pack": "synbioten",
    "therra-m-multi-vitamins": "therra-m",
    "liver-gard-forte-twin-pack": "liver-gard-forte",
    "nmn-age-defying": "age-defying-nmn",
    "vitamin-d3-1000iu": "vitamin-d3-k2",
    "sleep-aid-melatonin-10mg-twin-pack": "sleep-aid-melatonin-10mg",
    "vitamin-c-rosehips": "c-rosehips",
    "vitamin-c-rosehips-twin-pack": "c-rosehips",
    "clear-eye-plus": "clear-eyes-plus",
    "clear-eye-plus-twin-pack": "clear-eyes-plus",
    "neuro-gard-twin-pack": "neuro-gard",
    "2-in-1-sinus-clear": "sinus-clear-2-in-1",
    "algaomega-twin-pack": "algaomega",
    "zoo-vite-dha-jelly-sticks-for-kids": "zoo-vite-dha-jelly",
    "sleep-fast-melatonin-gummies-5mg": "sleep-fast-melatonin-gummies",
    "alievaid-herbal-drops-bundle-5-packs": "alievaid-herbal-drops",
}
# Live products not in the catalogue PDF yet: send to the matching range until they are added.
missing_products = {"shark-cartilage": "bones-joints", "cardio-q-plus-e": "heart-liver-vitality"}
# Old EasyCart category / promotion URLs under /store/ (linked from blog posts) -> a range, or "" for All products.
store_categories = {
    "beauty-supplements": "beauty-wellness", "energy-well-being": "immunity-energy", "eye-neuro-health": "alertness-memory-vision",
    "heritage": "immunity-energy", "heritage-single-pack": "immunity-energy", "immunity": "immunity-allergy",
    "pain-relief": "pain-relief", "rheuma-salve-pain-relief": "pain-relief", "sleep": "stress-sleep",
    "zoo-vite-for-kids": "kids", "zoo-vite-kids": "kids",
    "bestsellers": "", "halal": "", "vegan": "", "hst-medical-products": "", "hstall": "",
    "hst-supplements-single-pack": "", "hst-supplements-twin-pack": "",
    "50hstsuper": "", "daddy2025jelly": "", "hstmc30end032025": "", "pcny2025": "",
}

# Live page URLs -> this build (paths relative to the site root).
page_map = {
    "availability": "where-to-buy/",
    "blog-results": "blog/",
    "chat": "contact/",
    "look-good-feel-young": "shop/beauty-wellness/",
    "zoo-vite-vitamins-kids": "shop/kids/",
    "pain-relief": "shop/pain-relief/",
    "privacy-policy": "privacy/",
    "reseller": "resellers/",
    "joinhst": "jobs/",
}

data = {
    "_source": "hstmedical.com, read 3 October 2026. Edit _import/build_site_data.py, not this file.",
    "delivery": {
        "free_above": 30.0, "fee": 1.99,
        "short": "Free Singapore delivery above S$30",
        "detail": "S$1.99 for orders of S$30 and below",
        "overseas": "Express shipping to most countries (3 to 7 working days); standard shipping to selected countries including Malaysia, the Philippines and Vietnam (up to 21 working days).",
    },
    "gst": "All prices include Singapore GST at 9%.",
    "order_email": "order@hstmedical.com",
    "telegram": {"handle": "@hstmedical", "url": "https://t.me/hstmedical", "badge": "follow-telegram.webp"},
    "rating": {"score": "5.0", "source": "Google", "label": "Top rated provider", "verified_by": "Trustindex",
               "url": "https://www.trustindex.io/?a=sys&c=wp-top-rated-badge&url=/the-trustindex-verified-badge/"},
    "promo": {"active": True, "headline": "Instant S$20 off storewide", "detail": "When you spend S$80 and above. Limited time, while stocks last.",
              "terms": "Terms and conditions apply.", "discount": 20.0, "min_spend": 80.0,
              "banner": "promo-20-off-storewide.webp", "banner_sm": "promo-20-off-storewide-640.webp"},
    "tvc": {"youtube": "novxlXblkCk", "title": "Rheuma-Salve® Pain Relief Balm TV commercial (English)", "product": "rheuma-salve-balm"},
    "authentic": [
        ["en", "Authentic! Buy direct!"], ["zh-Hans", "正品！直购！"], ["fr", "Authentique ! Achetez directement !"],
        ["de", "Authentisch! Direkt kaufen!"], ["id", "Otentik! Beli langsung!"], ["ja", "本物！直接購入！"],
        ["ko", "정품! 직접 구매!"], ["ru", "Подлинность! Покупайте напрямую!"], ["th", "ของแท้! ซื้อตรง!"],
        ["vi", "Chính hãng! Mua trực tiếp!"],
    ],
    "stockists": stockists,
    "awards": awards,
    "badges": badges,
    "best_sellers": best_sellers,
    "zh": zh,
    "product_map": product_map,
    "missing_products": missing_products,
    "store_categories": store_categories,
    "page_map": page_map,
}

# keep the pack photo map written by apply_live_photos.py
if os.path.exists(OUT):
    data["pack_images"] = json.load(open(OUT, encoding="utf-8")).get("pack_images", {})
with open(OUT, "w", encoding="utf-8", newline="\n") as f:
    json.dump(data, f, ensure_ascii=False, indent=1)
    f.write("\n")
print("wrote", os.path.normpath(OUT), sum(len(s["stores"]) for s in stockists), "stores,", len(product_map), "product redirects")
