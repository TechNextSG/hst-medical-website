"""Swaps the catalogue-PDF packshots for the live store's product photos (downloaded by fetch_live_assets.py).

Each live listing is one product + pack; it is matched to this build's product (site.json product_map) and to
the pack size by price. Writes, keeping the existing file names so nothing else changes:
  hst-medical-core/assets/img/products/<img>.webp (720px) and <img>-thumb.webp (360px)
  wp-easycart-data/products/pics1/<img>.webp (EasyCart product page)
  hst-medical-core/assets/img/products/packs/<slug>-<n>.webp (one per pack size, for the pack tiles)
and data/site.json "pack_images". Originals are backed up once to _backup/pdf-product-images/.
Products with no live listing (Maxi-Cal, Sleep Fast, Libi-Max) keep their catalogue images.
"""
import json
import os
import shutil

from PIL import Image, ImageChops

HERE = os.path.dirname(os.path.abspath(__file__))
ROOT = os.path.normpath(os.path.join(HERE, ".."))
CORE = os.path.join(ROOT, "wordpress", "wp-content", "plugins", "hst-medical-core")
IMG = os.path.join(CORE, "assets", "img", "products")
PACKS = os.path.join(IMG, "packs")
PICS = os.path.join(ROOT, "wordpress", "wp-content", "plugins", "wp-easycart-data", "products", "pics1")
BACKUP = os.path.join(ROOT, "_backup", "pdf-product-images")
LIVE = os.path.join(HERE, "live")

cat = json.load(open(os.path.join(CORE, "data", "catalogue.json"), encoding="utf-8"))
site_path = os.path.join(CORE, "data", "site.json")
site = json.load(open(site_path, encoding="utf-8"))
listings = json.load(open(os.path.join(LIVE, "products.json"), encoding="utf-8"))
products = {p["slug"]: p for p in cat["products"]}
pmap = site["product_map"]


def prepare(path, max_side):
    """Trim the white margin, add a small even margin back, fit inside max_side, flatten on white."""
    im = Image.open(path).convert("RGB")
    bg = Image.new("RGB", im.size, (255, 255, 255))
    diff = ImageChops.difference(im, bg).convert("L").point(lambda v: 255 if v > 12 else 0)
    box = diff.getbbox()
    if box:
        im = im.crop(box)
    w, h = im.size
    pad = int(max(w, h) * 0.04)
    canvas = Image.new("RGB", (w + 2 * pad, h + 2 * pad), (255, 255, 255))
    canvas.paste(im, (pad, pad))
    canvas.thumbnail((max_side, max_side), Image.LANCZOS)
    return canvas


def write(im, path, q):
    os.makedirs(os.path.dirname(path), exist_ok=True)
    im.save(path, "WEBP", quality=q, method=6)
    return os.path.getsize(path)


# group live listings by our product
by_product = {}
for it in listings:
    ours = pmap.get(it["slug"], it["slug"] if it["slug"] in products else None)
    if ours:
        by_product.setdefault(ours, []).append(it)

if not os.path.isdir(BACKUP):
    os.makedirs(BACKUP)
    for f in os.listdir(IMG):
        if f.endswith(".webp"):
            shutil.copy2(os.path.join(IMG, f), BACKUP)
    print("backed up", len(os.listdir(BACKUP)), "catalogue images")

pack_images, report, bytes_full = {}, [], 0
PACKWORDS = ("twin", "triple", "six", "eight", "value", "bundle", "box", "sachet", "48", "96")
for slug, p in products.items():
    lst = by_product.get(slug, [])
    if not lst:
        report.append((slug, "kept catalogue image"))
        continue
    base = p["price"]
    main = next((x for x in lst if base and x["price"] is not None and abs(x["price"] - base) < 0.006), None)
    if not main:
        main = sorted(lst, key=lambda x: any(w in x["slug"] for w in PACKWORDS))[0]
    src = os.path.join(LIVE, main["file"])
    full = prepare(src, 720)
    bytes_full += write(full, os.path.join(IMG, p["image"] + ".webp"), 82)
    write(prepare(src, 360), os.path.join(IMG, p["image"] + "-thumb.webp"), 80)
    os.makedirs(PICS, exist_ok=True)
    shutil.copy2(os.path.join(IMG, p["image"] + ".webp"), os.path.join(PICS, p["image"] + ".webp"))
    # one photo per pack size, matched by price
    variants = p.get("variants") or []
    if len(variants) > 1:
        imgs = {}
        for n, v in enumerate(variants):
            hit = next((x for x in lst if x["price"] is not None and v.get("price") and abs(x["price"] - v["price"]) < 0.006), None)
            if hit:
                name = "%s-%d.webp" % (slug, n)
                write(prepare(os.path.join(LIVE, hit["file"]), 720), os.path.join(PACKS, name), 82)
                imgs[str(n)] = "packs/" + name
        if imgs:
            pack_images[slug] = imgs
    report.append((slug, main["slug"] + " @ " + str(main["price"]) + (" | packs " + ",".join(pack_images.get(slug, {}).keys()) if slug in pack_images else "")))

site["pack_images"] = pack_images
with open(site_path, "w", encoding="utf-8", newline="\n") as f:
    json.dump(site, f, ensure_ascii=False, indent=1)
    f.write("\n")
for r in report:
    print("  %-38s %s" % r)
print("main photos: %d, average %.0f KB; products with pack photos: %d"
      % (sum(1 for r in report if "kept" not in r[1]), bytes_full / max(1, sum(1 for r in report if "kept" not in r[1])) / 1024, len(pack_images)))
