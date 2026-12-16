"""Downloads the live hstmedical.com assets the client approved (3 Oct 2026) into _import/live/:
  - product photos (one per store listing; listing slug, price and photo URL in live/products.json)
  - award graphics, promotion banner, Telegram badge (live/brand/)
Blog posts are fetched separately by import_live_blog.py. Re-running skips files already downloaded.
"""
import html
import json
import os
import re
import time
import urllib.request

LIVE = "https://hstmedical.com"
OUT = os.path.join(os.path.dirname(os.path.abspath(__file__)), "live")
UA = {"User-Agent": "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130 Safari/537.36"}


def get(url):
    for attempt in range(4):
        try:
            with urllib.request.urlopen(urllib.request.Request(url, headers=UA), timeout=60) as r:
                return r.read()
        except Exception as e:  # noqa: BLE001
            if attempt == 3:
                raise
            print("  retry", url, e)
            time.sleep(2 + attempt * 2)


def save(url, path):
    if os.path.exists(path) and os.path.getsize(path) > 0:
        return os.path.getsize(path)
    data = get(url)
    os.makedirs(os.path.dirname(path), exist_ok=True)
    with open(path, "wb") as f:
        f.write(data)
    return len(data)


def full_size(src):
    """WordPress thumbnails end in -WxH before the extension; the listing already uses large files, keep as-is."""
    return src


page = get(LIVE + "/").decode("utf-8", "replace")
items = []
for li in re.findall(r'<li[^>]*class="[^"]*ec_product_li[^"]*".*?</li>\s*(?=<li|</ul>)', page, re.S):
    link = re.search(r'href="https://hstmedical\.com/store/([^"/]+)/?"', li)
    img = re.search(r'<img[^>]+(?:data-src|src)="(https://hstmedical\.com/wp-content/uploads/[^"]+)"', li)
    price = re.search(r'SGD \$([\d.,]+)', li)
    title = re.search(r'<h3[^>]*>(.*?)</h3>', li, re.S)
    if link and img:
        items.append({"slug": urllib.request.unquote(link.group(1)).lower(), "img": img.group(1),
                      "price": float(price.group(1).replace(",", "")) if price else None,
                      "title": html.unescape(re.sub(r"<[^>]+>", "", title.group(1))).strip() if title else ""})
seen, uniq = set(), []
for it in items:
    if it["slug"] not in seen:
        seen.add(it["slug"])
        uniq.append(it)
print("listings found:", len(uniq))

total = 0
for it in uniq:
    name = it["img"].rsplit("/", 1)[1]
    it["file"] = "products/" + name
    total += save(it["img"], os.path.join(OUT, "products", name))
print("product photos: %d files, %.1f MB" % (len(uniq), total / 1048576))

BRAND = {
    "award-beauty-insider-2024-shou-wu-hair-plus.png": "/wp-content/uploads/2024/10/2024_BAaward_SHOUWUHAIRPLUS_sm-300x300.png",
    "award-beauty-insider-2024-sleep-aid.png": "/wp-content/uploads/2024/10/2024_BAaward_SLEEPAID_sm-300x300.png",
    "award-guardian-2024.jpeg": "/wp-content/uploads/2025/03/hstguardianaward.001.jpeg",
    "promo-20-off-storewide.jpg": "/wp-content/uploads/2025/10/Brown-and-White-Simple-Fashion-Sale-Banner-2-1024x512.jpg",
    "follow-telegram.png": "/wp-content/uploads/2026/02/hst-follow-telegram.png",
}
for name, path in BRAND.items():
    n = save(LIVE + path, os.path.join(OUT, "brand", name))
    print("  brand", name, n // 1024, "KB")

json.dump(uniq, open(os.path.join(OUT, "products.json"), "w", encoding="utf-8"), ensure_ascii=False, indent=1)
print("wrote live/products.json")
