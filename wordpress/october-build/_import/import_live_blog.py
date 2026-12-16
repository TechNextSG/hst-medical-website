"""Migrates the live hstmedical.com blog (95 posts, approved by the client contact 3 Oct 2026) into the local WordPress.

    python _import/import_live_blog.py            # all posts
    python _import/import_live_blog.py --limit 3  # first 3 (test)

For every post: same slug (so /<slug>/ keeps working), date, title, content, excerpt, categories, featured image.
Images (featured + inline) are downloaded once to _import/live/blog/img/, converted to WebP (max 1200px) and uploaded
to the Media Library; content <img> tags get the new URL and a wp-image-<id> class so WordPress adds srcset, lazy
loading and dimensions. Links to hstmedical.com become root-relative (the 301 map covers old store URLs).
Idempotent: posts upsert by slug, uploaded media are remembered in _import/live/blog/media_map.json.
Credentials come from ~/.wp/hst-local.env (never printed).
"""
import base64
import html
import io
import json
import os
import re
import sys
import time
import urllib.error
import urllib.parse
import urllib.request

from PIL import Image

HERE = os.path.dirname(os.path.abspath(__file__))
CACHE = os.path.join(HERE, "live", "blog")
IMGDIR = os.path.join(CACHE, "img")
MAPFILE = os.path.join(CACHE, "media_map.json")
LIVE = "https://hstmedical.com"
UA = {"User-Agent": "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130 Safari/537.36"}
env = dict(l.split("=", 1) for l in open(os.path.expanduser(r"~\.wp\hst-local.env"), encoding="utf-8").read().splitlines() if "=" in l)
API = env["WP_URL"] + "/wp-json/wp/v2"
AUTH = "Basic " + base64.b64encode(f'{env["WP_USER"]}:{env["WP_APP_PASSWORD"]}'.encode()).decode()
LIMIT = int(sys.argv[sys.argv.index("--limit") + 1]) if "--limit" in sys.argv else None
os.makedirs(IMGDIR, exist_ok=True)


def live_json(path):
    for attempt in range(4):
        try:
            with urllib.request.urlopen(urllib.request.Request(LIVE + path, headers=UA), timeout=120) as r:
                return json.load(r)
        except Exception as e:  # noqa: BLE001
            if attempt == 3:
                raise
            print("  retry", path, e)
            time.sleep(3 + attempt * 3)


def call(method, path, body=None, raw=None, headers=None):
    h = {"Authorization": AUTH}
    if raw is None:
        h["Content-Type"] = "application/json"
    h.update(headers or {})
    req = urllib.request.Request(API + path, method=method, headers=h,
                                 data=raw if raw is not None else (json.dumps(body).encode() if body is not None else None))
    for attempt in range(3):
        try:
            with urllib.request.urlopen(req, timeout=300) as r:
                return json.load(r)
        except urllib.error.HTTPError as e:
            raise SystemExit(f"{method} {path} -> {e.code} {e.read()[:400]!r}")
        except Exception as e:  # noqa: BLE001
            if attempt == 2:
                raise
            print("  local retry", path, e)
            time.sleep(3)


media_map = json.load(open(MAPFILE, encoding="utf-8")) if os.path.exists(MAPFILE) else {}


def save_map():
    with open(MAPFILE, "w", encoding="utf-8") as f:
        json.dump(media_map, f, indent=1)


def local_media(url, alt=""):
    """Live image URL -> {id, url, w, h} in the local Media Library (downloaded, WebP, uploaded once)."""
    url = html.unescape(url).split("?")[0]
    if url in media_map:
        return media_map[url]
    name = urllib.parse.unquote(url.rsplit("/", 1)[1])
    path = os.path.join(IMGDIR, name)
    if not os.path.exists(path):
        for attempt in range(4):
            try:
                with urllib.request.urlopen(urllib.request.Request(urllib.parse.quote(url, safe=":/%"), headers=UA), timeout=120) as r:
                    data = r.read()
                break
            except urllib.error.HTTPError as e:
                if e.code == 404:
                    print("  missing on live:", url)
                    media_map[url] = None
                    return None
                if attempt == 3:
                    raise
                time.sleep(3)
            except Exception:  # noqa: BLE001
                if attempt == 3:
                    raise
                time.sleep(3)
        with open(path, "wb") as f:
            f.write(data)
    im = Image.open(path)
    im = im.convert("RGBA") if im.mode in ("RGBA", "LA", "P") else im.convert("RGB")
    im.thumbnail((1200, 1200), Image.LANCZOS)
    buf = io.BytesIO()
    im.save(buf, "WEBP", quality=78, method=6)
    stem = re.sub(r"[^A-Za-z0-9_-]+", "-", os.path.splitext(name)[0]).strip("-")[:80] or "image"
    up = call("POST", "/media", raw=buf.getvalue(), headers={"Content-Type": "image/webp", "Content-Disposition": f'attachment; filename="{stem}.webp"'})
    if alt:
        call("POST", f"/media/{up['id']}", {"alt_text": alt})
    rec = {"id": up["id"], "url": up["source_url"], "w": im.width, "h": im.height}
    media_map[url] = rec
    save_map()
    return rec


def attr(tag, name):
    m = re.search(r'\s%s\s*=\s*"([^"]*)"' % name, tag) or re.search(r"\s%s\s*=\s*'([^']*)'" % name, tag)
    return html.unescape(m.group(1)) if m else None


def set_attr(tag, name, value):
    tag = re.sub(r'\s%s\s*=\s*("[^"]*"|\'[^\']*\')' % name, "", tag)
    if value is None:
        return tag
    return tag[:-2] + f' {name}="{html.escape(str(value), quote=True)}" />' if tag.endswith("/>") else tag[:-1] + f' {name}="{html.escape(str(value), quote=True)}">'


def rewrite_img(m):
    tag = m.group(0)
    src = attr(tag, "src") or ""
    if "hstmedical.com/wp-content/uploads/" not in src:
        return tag
    rec = local_media(src, attr(tag, "alt") or "")
    if not rec:
        return ""
    w, h = attr(tag, "width"), attr(tag, "height")
    if not (w and h and w.isdigit() and h.isdigit()):
        w, h = rec["w"], rec["h"]
    for a in ("srcset", "sizes", "data-src", "data-srcset", "loading", "decoding", "fetchpriority"):
        tag = set_attr(tag, a, None)
    cls = re.sub(r"\bwp-image-\d+\b", "", attr(tag, "class") or "").strip()
    tag = set_attr(tag, "class", (cls + " wp-image-%d" % rec["id"]).strip())
    tag = set_attr(tag, "src", rec["url"])
    tag = set_attr(tag, "width", w)
    tag = set_attr(tag, "height", h)
    return tag


def transform(content):
    content = re.sub(r"<img\b[^>]*>", rewrite_img, content)
    # links to full-size uploads (lightbox links) -> the local copy
    def link_upload(m):
        rec = local_media(m.group(1))
        return 'href="%s"' % (rec["url"] if rec else "#")
    content = re.sub(r'href="(https?://(?:www\.)?hstmedical\.com/wp-content/uploads/[^"]+\.(?:jpe?g|png|gif|webp))"', link_upload, content, flags=re.I)
    content = re.sub(r'(href|src)="https?://(?:www\.)?hstmedical\.com(/[^"]*)?"', lambda m: '%s="%s"' % (m.group(1), m.group(2) or "/"), content)
    content = re.sub(r"<p>\s*<!--more-->\s*</p>", "<!--more-->", content)
    return content.strip()


def plain(text):
    text = html.unescape(re.sub(r"<[^>]+>", " ", text))
    text = re.sub(r"\s*\[(?:…|&hellip;|\.\.\.)\]\s*$", "…", re.sub(r"\s+", " ", text).strip())
    return text


def meta_desc(text):
    text = plain(text).rstrip("…").strip()
    if len(text) <= 155:
        return text
    return text[:152].rsplit(" ", 1)[0].rstrip(",.;:") + "…"


# ---------------- run ----------------
os.makedirs(CACHE, exist_ok=True)
posts = live_json("/wp-json/wp/v2/posts?per_page=100&_fields=id,slug,date,title,content,excerpt,categories,featured_media")
json.dump(posts, open(os.path.join(CACHE, "posts.json"), "w", encoding="utf-8"), ensure_ascii=False)
cats = live_json("/wp-json/wp/v2/categories?per_page=100&_fields=id,name,slug,description")
media_ids = sorted({p["featured_media"] for p in posts if p["featured_media"]})
featured = {}
for i in range(0, len(media_ids), 100):
    for m in live_json("/wp-json/wp/v2/media?per_page=100&include=" + ",".join(map(str, media_ids[i:i + 100])) + "&_fields=id,source_url,media_details,alt_text"):
        sizes = (m.get("media_details") or {}).get("sizes") or {}
        best = sizes.get("large") or sizes.get("full") or {}
        featured[m["id"]] = {"url": best.get("source_url") or m["source_url"], "alt": m.get("alt_text") or ""}
print(f"live: {len(posts)} posts, {len(cats)} categories, {len(featured)} featured images")

# categories (same names and slugs)
local_cats = {c["slug"]: c["id"] for c in call("GET", "/categories?per_page=100")}
cat_id = {}
for c in cats:
    slug = urllib.parse.unquote(c["slug"])
    if slug not in local_cats:
        local_cats[slug] = call("POST", "/categories", {"name": html.unescape(c["name"]), "slug": slug, "description": c.get("description") or ""})["id"]
    cat_id[c["id"]] = local_cats[slug]

done = 0
for p in posts[:LIMIT] if LIMIT else posts:
    slug = urllib.parse.unquote(p["slug"])
    fm = featured.get(p["featured_media"])
    fm_rec = local_media(fm["url"], fm["alt"] or plain(p["title"]["rendered"])) if fm else None
    data = {
        "slug": slug, "status": "publish", "date": p["date"],
        "title": html.unescape(p["title"]["rendered"]),
        "content": transform(p["content"]["rendered"]),
        "excerpt": plain(p["excerpt"]["rendered"]),
        "categories": [cat_id[c] for c in p["categories"] if c in cat_id],
        "comment_status": "closed", "ping_status": "closed",
        "meta": {"_hst_desc": meta_desc(p["excerpt"]["rendered"] or p["content"]["rendered"])},
    }
    if fm_rec:
        data["featured_media"] = fm_rec["id"]
    hit = call("GET", "/posts?slug=" + urllib.parse.quote(slug) + "&status=any&context=edit")
    out = call("POST", f"/posts/{hit[0]['id']}" if hit else "/posts", data)
    done += 1
    print(f"  {'updated' if hit else 'created'} {done:3d} /{slug}/ id={out['id']} imgs={data['content'].count('<img')}", flush=True)
print("done:", done, "posts;", sum(1 for v in media_map.values() if v), "media in library")
