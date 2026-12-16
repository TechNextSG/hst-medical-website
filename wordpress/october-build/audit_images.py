"""Crawl every page of the local site (pages, ranges, health notes, all EasyCart products, cart) and verify every <img>:
HTTP 200 + image content type + decodable size, width/height attributes, alt attribute, and no duplicate broken src.
Also checks og:image and the chat finder's product image URLs."""
import json, re, urllib.error, urllib.parse, urllib.request

BASE = "http://localhost:3974"
ua = {"User-Agent": "Mozilla/5.0 Chrome/130"}


def get(url):
    with urllib.request.urlopen(urllib.request.Request(url, headers=ua), timeout=60) as r:
        return r.status, r.headers.get("Content-Type", ""), r.read()


pages = ["/", "/shop/", "/about/", "/brands/", "/where-to-buy/", "/resellers/", "/contact/", "/privacy/", "/blog/", "/cart/", "/account/", "/nope/"]
pages += [p for p in json.loads(get(BASE + "/wp-json/wp/v2/pages?per_page=100&_fields=link")[2]) and
          [urllib.parse.urlparse(x["link"]).path for x in json.loads(get(BASE + "/wp-json/wp/v2/pages?per_page=100&_fields=link")[2])]]
pages += [urllib.parse.urlparse(x["link"]).path for x in json.loads(get(BASE + "/wp-json/wp/v2/posts?per_page=100&_fields=link")[2])]
finder = json.loads(get(BASE + "/wp-json/hst/v1/finder")[2])
pages += [urllib.parse.urlparse(p["url"]).path for p in finder["products"]]
pages = sorted(set(pages))

checked, problems, img_ok = {}, [], 0
for path in pages:
    try:
        st, ct, body = get(BASE + path)
    except urllib.error.HTTPError as e:
        st, body = e.code, e.read()
        if path != "/nope/" and st != 404:
            problems.append(f"PAGE {path} -> {st}")
    h = body.decode("utf-8", "replace")
    h_noscript = re.sub(r"<script.*?</script>", "", h, flags=re.S)
    imgs = re.findall(r"<img\b[^>]*>", h_noscript)
    for tag in imgs:
        m = re.search(r'\ssrc=["\']([^"\']+)["\']', tag)
        if not m:
            problems.append(f"{path}: <img> without src"); continue
        src = urllib.parse.urljoin(BASE + path, m.group(1).replace("&#038;", "&"))
        if not re.search(r"\swidth=", tag) or not re.search(r"\sheight=", tag):
            problems.append(f"{path}: no width/height -> {src.split('/')[-1]}")
        if not re.search(r"\salt=", tag):
            problems.append(f"{path}: no alt -> {src.split('/')[-1]}")
        if src.startswith("data:"):
            continue
        if src not in checked:
            try:
                s2, c2, b2 = get(src)
                checked[src] = (s2 == 200 and c2.startswith("image/") and len(b2) > 200, f"{s2} {c2} {len(b2)}B")
            except Exception as e:  # noqa
                checked[src] = (False, str(e)[:60])
        if not checked[src][0]:
            problems.append(f"{path}: BROKEN {src} ({checked[src][1]})")
        else:
            img_ok += 1
    og = re.search(r'property="og:image" content="([^"]+)"', h)
    if og:
      if og.group(1) not in checked:
        try:
            s2, c2, b2 = get(og.group(1)); checked[og.group(1)] = (s2 == 200 and c2.startswith("image/"), f"{s2} {c2}")
        except Exception as e:  # noqa
            checked[og.group(1)] = (False, str(e)[:60])
      if not checked[og.group(1)][0]:
            problems.append(f"{path}: og:image broken {og.group(1)}")
for p in finder["products"]:
    if p["img"] not in checked:
        try:
            s2, c2, b2 = get(p["img"]); checked[p["img"]] = (s2 == 200 and c2.startswith("image/"), "")
        except Exception as e:  # noqa
            checked[p["img"]] = (False, str(e)[:60])
        if not checked[p["img"]][0]:
            problems.append(f"finder image broken: {p['img']}")
print(f"pages crawled: {len(pages)}  image tags OK: {img_ok}  unique image URLs: {len(checked)}")
print(f"problems: {len(problems)}")
for x in sorted(set(problems))[:60]:
    print("  ", x)
