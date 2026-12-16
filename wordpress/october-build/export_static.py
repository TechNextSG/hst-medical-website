"""Static snapshot of the local WordPress build for a temporary GitHub Pages showcase.

    python export_static.py <output_dir> <base_path>
    e.g. python export_static.py C:/Users/leuss/ClaudeWork/tn-preview-oct26/site /tn-preview-oct26/site

Crawls http://localhost:3974 (every internal link from the home page, plus all pages, posts, categories and
products), saves each page as <path>/index.html, downloads every local asset the pages and stylesheets use,
and rewrites localhost / root-relative URLs to the base path. The chat assistant gets a static copy of its
data. Shop cart, checkout, chat buying and forms need PHP, so a banner says they only work on the full site.
"""
import json
import os
import re
import sys
import urllib.error
import urllib.parse
import urllib.request
from collections import deque

SRC = "http://localhost:3974"
OUT = os.path.abspath(sys.argv[1])
BASE = sys.argv[2].rstrip("/")
UA = {"User-Agent": "Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/130 Safari/537.36"}
SKIP = re.compile(r"^/(wp-admin|wp-login|wp-json|xmlrpc|feed|comments|wp-cron|author)|/feed/?$|/embed/?$|^/store/?$|^/cart/.+|^/account/.+|/trackback/?$")
ASSET_EXT = r"(?:webp|png|jpe?g|gif|svg|ico|css|js|woff2?|ttf|json|mp4)"


class NoRedirect(urllib.request.HTTPRedirectHandler):
    def redirect_request(self, *a, **k):
        return None


opener = urllib.request.build_opener(NoRedirect)


def fetch(url):
    req = urllib.request.Request(url, headers=UA)
    try:
        with opener.open(req, timeout=120) as r:
            return r.status, r.headers.get("Content-Type", ""), r.read()
    except urllib.error.HTTPError as e:
        return e.code, e.headers.get("Content-Type", ""), e.read()


def norm(path):
    path = urllib.parse.urlsplit(path).path or "/"
    if not path.startswith("/"):
        path = "/" + path
    return path


def out_file(path, is_html):
    p = urllib.parse.unquote(path).lstrip("/")
    if is_html:
        return os.path.join(OUT, p, "index.html") if p else os.path.join(OUT, "index.html")
    return os.path.join(OUT, p)


BANNER = ('<p class="staging">Static preview for internal review. The shop cart, checkout, buying in the chat and the '
          'contact forms only work on the full WordPress site.</p>')


HEAD_LINKS = re.compile(r"<link[^>]+(?:wp-json|/feed/|xmlrpc\.php|oembed|rel=['\"]shortlink)[^>]*>\s*")


def rewrite(text):
    text = HEAD_LINKS.sub('', text)  # API, feed and oEmbed links in <head>: they need PHP
    text = text.replace("http:\\/\\/localhost:3974\\/wp-json\\/hst\\/v1\\/finder", "http:\\/\\/localhost:3974\\/finder.json")
    text = text.replace("http://localhost:3974/wp-json/hst/v1/finder", "http://localhost:3974/finder.json")
    text = text.replace("http:\\/\\/localhost:3974", BASE.replace("/", "\\/"))
    text = text.replace("http://localhost:3974", BASE)
    text = text.replace("//localhost:3974", BASE)
    # root-relative links and sources written in page content (href="/shipping/")
    text = re.sub(r'((?:href|src|action|data-img)=["\'])/(?!/)(?!%s/)' % re.escape(BASE.strip("/").split("/")[0]), r"\1%s/" % BASE, text)
    text = re.sub(r"url\((['\"]?)/(?!/)(?!%s/)" % re.escape(BASE.strip("/").split("/")[0]), r"url(\1%s/" % BASE, text)
    return text


def assets_in(text, base_path):
    found = set()
    for m in re.finditer(r"(?:https?:)?(?:\\?/\\?/)localhost:3974((?:\\?/[^\s\"'()<>?#]+?)\.%s)" % ASSET_EXT, text):
        found.add(m.group(1).replace("\\/", "/"))
    for m in re.finditer(r'(?:src|href|data-img|data-src|content)=["\'](/[^"\'?#]+\.%s)' % ASSET_EXT, text):
        found.add(m.group(1))
    for m in re.finditer(r"srcset=[\"']([^\"']+)[\"']", text):
        for part in m.group(1).split(","):
            u = part.strip().split(" ")[0]
            if u.startswith("http://localhost:3974"):
                found.add(norm(u))
            elif u.startswith("/"):
                found.add(u.split("?")[0])
    for m in re.finditer(r"url\(\s*['\"]?([^'\")]+)['\"]?\s*\)", text):
        u = m.group(1)
        if u.startswith("data:") or u.startswith("http") and "localhost:3974" not in u:
            continue
        if u.startswith("http"):
            found.add(norm(u))
        elif u.startswith("/"):
            found.add(u.split("?")[0].split("#")[0])
        else:  # relative to the stylesheet
            found.add(norm(urllib.parse.urljoin(base_path, u)).split("?")[0])
    return {f for f in found if re.search(r"\.%s$" % ASSET_EXT, f)}


def page_seeds():
    seeds = {"/"}
    for kind in ("pages", "posts", "categories"):
        page = 1
        while True:
            st, _, body = fetch("%s/wp-json/wp/v2/%s?per_page=100&page=%d&_fields=link" % (SRC, kind, page))
            if st != 200:
                break
            items = json.loads(body)
            seeds |= {norm(i["link"]) for i in items}
            if len(items) < 100:
                break
            page += 1
    st, _, body = fetch(SRC + "/wp-json/hst/v1/finder")
    if st == 200:
        for p in json.loads(body).get("products", []):
            if p.get("url"):
                seeds.add(norm(p["url"]))
    return seeds


os.makedirs(OUT, exist_ok=True)
queue = deque(sorted(page_seeds()))
seen, assets, saved, skipped = set(), set(), 0, 0
while queue:
    path = queue.popleft()
    if path in seen or SKIP.search(path):
        continue
    seen.add(path)
    st, ctype, body = fetch(SRC + path)
    if st != 200 or "text/html" not in ctype:
        skipped += 1
        continue
    html = body.decode("utf-8", "replace")
    for m in re.finditer(r'href=["\'](?:http://localhost:3974)?(/[^"\'#?]*)["\']', html):
        link = m.group(1)
        if not re.search(r"\.%s$" % ASSET_EXT, link) and link not in seen and not SKIP.search(link):
            queue.append(link)
    assets |= assets_in(html, path)
    html = re.sub(r'<p class="staging">.*?</p>', BANNER, html, flags=re.S)
    f = out_file(path, True)
    os.makedirs(os.path.dirname(f), exist_ok=True)
    with open(f, "w", encoding="utf-8", newline="\n") as fh:
        fh.write(rewrite(html))
    saved += 1
print("pages saved:", saved, "| skipped (redirects, non-HTML):", skipped)

# assets, following url() inside stylesheets
todo, done, total = deque(sorted(assets)), set(), 0
while todo:
    a = todo.popleft()
    if a in done:
        continue
    done.add(a)
    st, ctype, body = fetch(SRC + urllib.parse.quote(a))
    if st != 200:
        continue
    if a.endswith(".css"):
        css = body.decode("utf-8", "replace")
        for x in assets_in(css, a):
            if x not in done:
                todo.append(x)
        body = rewrite(css).encode("utf-8")
    elif a.endswith(".js"):
        body = rewrite(body.decode("utf-8", "replace")).encode("utf-8")
    f = out_file(a, False)
    os.makedirs(os.path.dirname(f), exist_ok=True)
    with open(f, "wb") as fh:
        fh.write(body)
    total += len(body)
print("assets saved: %d (%.1f MB)" % (len(done), total / 1048576))

# chat assistant data (it is fetched at run time) and the not-found page
st, _, body = fetch(SRC + "/wp-json/hst/v1/finder")
with open(os.path.join(OUT, "finder.json"), "wb") as fh:
    fh.write(rewrite(body.decode("utf-8", "replace")).encode("utf-8"))
st, _, body = fetch(SRC + "/this-page-does-not-exist/")
html = re.sub(r'<p class="staging">.*?</p>', BANNER, body.decode("utf-8", "replace"), flags=re.S)
with open(os.path.join(OUT, "404.html"), "w", encoding="utf-8", newline="\n") as fh:
    fh.write(rewrite(html))
print("finder.json and 404.html written")

# Old addresses linked from migrated posts redirect on WordPress; a static host cannot, so each one gets a
# tiny forwarding page (meta refresh + canonical) pointing at the new address.
linked = set()
for dirpath, _, files in os.walk(OUT):
    for fn in files:
        if fn.endswith(".html"):
            t = open(os.path.join(dirpath, fn), encoding="utf-8", errors="replace").read()
            linked |= {m[len(BASE):] or "/" for m in re.findall(r'href=["\'](%s/[^"\'#?]*)' % re.escape(BASE), t)}
stubs = 0
for path in sorted(linked):
    path = urllib.parse.unquote(path)
    if re.search(r"\.%s$" % ASSET_EXT, path) or os.path.exists(out_file(path, True)) or SKIP.search(path):
        continue
    st, _, _ = fetch(SRC + urllib.parse.quote(path))
    if st not in (301, 302):
        continue
    req = urllib.request.Request(SRC + urllib.parse.quote(path), headers=UA)
    try:
        opener.open(req, timeout=60)
        continue
    except urllib.error.HTTPError as e:
        loc = e.headers.get("Location", "")
    if "localhost:3974" not in loc:
        continue
    target = rewrite(loc)
    f = out_file(path, True)
    os.makedirs(os.path.dirname(f), exist_ok=True)
    with open(f, "w", encoding="utf-8", newline="\n") as fh:
        fh.write('<!doctype html><meta charset="utf-8"><meta name="robots" content="noindex">'
                 '<link rel="canonical" href="%s"><meta http-equiv="refresh" content="0; url=%s">'
                 '<title>Moved</title><p>This page has moved: <a href="%s">%s</a></p>' % (target, target, target, target))
    stubs += 1
# the bare EasyCart store address forwards to the designed catalogue
f = out_file("/store/", True)
if not os.path.exists(f):
    os.makedirs(os.path.dirname(f), exist_ok=True)
    with open(f, "w", encoding="utf-8", newline="\n") as fh:
        t = BASE + "/shop/"
        fh.write('<!doctype html><meta charset="utf-8"><meta name="robots" content="noindex"><link rel="canonical" href="%s">'
                 '<meta http-equiv="refresh" content="0; url=%s"><title>Moved</title><p>This page has moved: <a href="%s">%s</a></p>' % (t, t, t, t))
    stubs += 1
print("forwarding pages for old addresses:", stubs)
