"""Export the prototype's computed catalogue (products + live-store variant prices + guides) for the WP theme.

    python export_catalogue.py

Reads the prototype's _src/build.py as a module (its page builders only run under __main__) and writes
wp-content/plugins/hst-medical-core/data/catalogue.json. This snapshot feeds the front page until products live
in WP EasyCart; inc/catalogue.php then reads EasyCart instead.
"""
import importlib.util, json, os, re

BENEFITS = ["Free Singapore delivery above S$30", "100% genuine, direct from HST Medical", "Halal-certified options", "Formulated by pharmacists and TCM physicians", "On the shelf at Guardian, Watsons and NHGP", "Part of Kowa Pharmaceutical Asia since 2026"]

PROTO = r"G:\Shared drives\Marketing\00. Client Folder\28. HST Medical Website (prototype)\_src\build.py"
OUT = os.path.join(os.path.dirname(os.path.abspath(__file__)), r"wordpress\wp-content\plugins\hst-medical-core\data\catalogue.json")

spec = importlib.util.spec_from_file_location("proto_build", PROTO)
b = importlib.util.module_from_spec(spec)
spec.loader.exec_module(b)


def first_use(p):
    u = (p["usage"][0] if p["usage"] else "Use as directed on the label").split(". ")[0].rstrip(".")
    return re.sub(r"^(How To Use|Caution|Storage):\s*", "", u)


products = []
for cid in b.CAT_ORDER:
    for p in b.cat_products(cid):
        products.append({
            "slug": p["slug"], "name": p["name"], "brand": p["brand"], "brand_label": b.brand_label(p["brand"]),
            "brand_class": b.brand_class(p["brand"]), "size": p["size"], "category": p["category"], "tagline": p["tagline"],
            "for": p["for"], "use": first_use(p), "price": p["price"], "image": p["image"], "focus": bool(p.get("focus")),
            "variants": [{"label": v["label"], "price": v["price"], "code": v["code"]} for v in p["variants"]],
            "description": p["description"], "benefits": p["benefits"], "usage": p["usage"], "ingredients": p["ingredients"],
            "country": p["country"], "halal": p["slug"] == "alievaid-herbal-drops", "external": p["category"] in ("pain-relief", "traditional-pain-relief"),
        })

data = {
    "categories": {cid: {"name": b.CATS[cid]["name"], "blurb": b.CATS[cid]["blurb"]} for cid in b.CAT_ORDER},
    "cat_order": b.CAT_ORDER,
    "counters": [{"cat": c, "name": n, "sub": s, "image": i} for c, n, s, i in b.COUNTERS],
    "benefits": BENEFITS,  # corrected against live hstmedical.com, 3 Oct 2026 (prototype said S$60, Kowa since 2024)
    "retailers": b.RETAILERS_CONFIRMED,
    "retailers_tbc": b.RETAILERS_TBC,
    "best_sellers": ["rheuma-salve-balm", "alievaid-herbal-drops", "deep-sea-squalene", "pearl-powder", "crocodile-pure-skin-oil",
                     "zoo-vite-multivitamin-gummies", "flu-gard", "melatonin-5mg"],
    "guides": {cid: {"intro": g["intro"], "faq": [{"q": q, "a": a} for q, a in g["faq"]]} for cid, g in b.GUIDES.items()},
    "products": products,
}
os.makedirs(os.path.dirname(OUT), exist_ok=True)
with open(OUT, "w", encoding="utf-8", newline="\n") as f:
    json.dump(data, f, ensure_ascii=False, indent=1)
print("wrote %d products, %d categories -> %s" % (len(products), len(data["categories"]), OUT))
