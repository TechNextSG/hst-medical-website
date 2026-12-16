"""Export the full catalogue for the EasyCart import: every field the product page needs (copy, benefits,
usage, ingredients, origin, live-store variant prices + item codes), from the prototype's build.py module
(so its copy overrides and variant pricing apply). Writes _import/easycart_products.json."""
import importlib.util, json, os

PROTO = r"G:\Shared drives\Marketing\00. Client Folder\28. HST Medical Website (prototype)\_src\build.py"
OUT = os.path.join(os.path.dirname(os.path.abspath(__file__)), "_import", "easycart_products.json")
spec = importlib.util.spec_from_file_location("proto_build", PROTO)
b = importlib.util.module_from_spec(spec)
spec.loader.exec_module(b)

products = []
for cid in b.CAT_ORDER:
    for p in b.cat_products(cid):
        products.append({
            "slug": p["slug"], "name": p["name"], "brand": b.brand_label(p["brand"]), "category": cid,
            "category_name": b.CATS[cid]["name"], "size": p["size"], "tagline": p["tagline"], "for": p["for"],
            "description": p["description"], "benefits": p["benefits"], "usage": p["usage"], "ingredients": p["ingredients"],
            "country": p["country"], "image": p["image"], "focus": bool(p.get("focus")),
            "halal": p["slug"] == "alievaid-herbal-drops",
            "external": p["category"] in ("pain-relief", "traditional-pain-relief"),
            "variants": [{"label": v["label"], "price": v["price"], "code": v["code"]} for v in p["variants"]],
        })
os.makedirs(os.path.dirname(OUT), exist_ok=True)
json.dump({"categories": [{"id": c, "name": b.CATS[c]["name"], "blurb": b.CATS[c]["blurb"]} for c in b.CAT_ORDER], "products": products},
          open(OUT, "w", encoding="utf-8"), ensure_ascii=False, indent=1)
print("exported", len(products), "products ->", OUT)
print("variants >1:", sum(len(p["variants"]) > 1 for p in products), " no price:", [p["slug"] for p in products if not p["variants"][0]["price"]])
