"""Page weight per page: bytes of HTML + every CSS/JS/font it references + eager images (critical) and all images (full).
Uncompressed bytes (the local PHP server does no gzip), so a gzip estimate is printed for text assets."""
import gzip, re, sys, urllib.parse, urllib.request

BASE = "http://localhost:3974"
PAGES = sys.argv[1:] or ["/", "/shop/", "/shop/pain-relief/", "/about/", "/balm-creme-liniment-or-patch/"]
cache = {}


def get(url):
    if url not in cache:
        req = urllib.request.Request(url, headers={"User-Agent": "Mozilla/5.0 Chrome/130"})
        cache[url] = urllib.request.urlopen(req).read()
    return cache[url]


for p in PAGES:
    html = get(BASE + p)
    h = html.decode("utf-8")
    js = [urllib.parse.urljoin(BASE + p, u) for u in re.findall(r"<script[^>]*\ssrc=['\"]([^'\"]+)", h)]
    css = [urllib.parse.urljoin(BASE + p, u.replace("&#038;", "&")) for u in re.findall(r"<link[^>]*rel=['\"]stylesheet['\"][^>]*href=['\"]([^'\"]+)", h)]
    fonts = []
    for c in css:
        if "fonts.googleapis" in c:
            body = get(c).decode("utf-8")
            fonts += re.findall(r"url\((https://fonts\.gstatic\.com[^)]+)\)", body)
    # Google serves one woff2 per unicode-range subset; a Latin page downloads only the latin subset per weight
    fonts = [f for f in fonts if f.endswith(".woff2")]
    imgs = re.findall(r"<img\b[^>]*>", re.sub(r"<script.*?</script>", "", h, flags=re.S))
    eager = [re.search(r'src="([^"]+)"', i).group(1) for i in imgs if "loading=\"lazy\"" not in i]
    lazy = [re.search(r'src="([^"]+)"', i).group(1) for i in imgs if "loading=\"lazy\"" in i]
    sz = lambda us: sum(len(get(u)) for u in set(us))
    gz = lambda us: sum(len(gzip.compress(get(u))) for u in set(us))
    text = [BASE + p] + js + css
    crit = len(html) + sz(js) + sz(css) + sz(eager)
    print(f"{p:32} html={len(html)//1024}KB js={len(set(js))} files {sz(js)//1024}KB  css={len(set(css))} files {sz(css)//1024}KB  "
          f"eager-img={sz(eager)//1024}KB lazy-img={sz(lazy)//1024}KB  | critical={crit//1024}KB (text gzipped≈{(gz(text) + sz(eager))//1024}KB) "
          f"full={(crit + sz(lazy))//1024}KB  woff2 subsets listed={len(fonts)}")
