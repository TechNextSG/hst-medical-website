"""Import the prototype's pages, shelves, health notes and menus into the local WordPress via the REST API.

    python import_content.py

Idempotent: upserts by slug. Page bodies are lifted from the prototype's built HTML (the part after the page
head), with relative links rewritten to root-relative. Credentials come from ~/.wp/hst-local.env (never printed).
"""
import base64, html, importlib.util, json, os, re, sys, urllib.error, urllib.parse, urllib.request

PROTO = r"G:\Shared drives\Marketing\00. Client Folder\28. HST Medical Website (prototype)"
env = dict(l.split("=", 1) for l in open(os.path.expanduser(r"~\.wp\hst-local.env"), encoding="utf-8").read().splitlines() if "=" in l)
API = env["WP_URL"] + "/wp-json/wp/v2"
AUTH = "Basic " + base64.b64encode(f'{env["WP_USER"]}:{env["WP_APP_PASSWORD"]}'.encode()).decode()

spec = importlib.util.spec_from_file_location("proto_build", os.path.join(PROTO, "_src", "build.py"))
b = importlib.util.module_from_spec(spec)
spec.loader.exec_module(b)


def call(method, path, body=None):
    req = urllib.request.Request(API + path, method=method, headers={"Authorization": AUTH, "Content-Type": "application/json"},
                                 data=json.dumps(body).encode() if body is not None else None)
    try:
        with urllib.request.urlopen(req) as r:
            return json.load(r)
    except urllib.error.HTTPError as e:
        raise SystemExit(f"{method} {path} -> {e.code} {e.read()[:400]!r}")


sys.path.insert(0, os.path.join(os.path.dirname(os.path.abspath(__file__)), "_import"))
import live_pages as LP  # noqa: E402


def proto(rel):
    src = open(os.path.join(PROTO, rel, "index.html"), encoding="utf-8").read()
    title = html.unescape(re.search(r"<title>(.*?)</title>", src, re.S).group(1))
    desc = html.unescape(re.search(r'<meta name="description" content="(.*?)">', src, re.S).group(1))
    lead = re.search(r'<header class="page-head">.*?<p class="lead">(.*?)</p>', src, re.S)
    inner = re.search(r'<header class="page-head">.*?</header>(.*?)</div></main>', src, re.S)
    body = inner.group(1).strip() if inner else ""
    body = re.sub(r'(href|src)="(?:\.\./)+', r'\1="/', body)
    return {"title": title, "desc": desc, "lead": html.unescape(lead.group(1)) if lead else "", "body": body}


def upsert(kind, slug, data):
    hit = call("GET", f"/{kind}?slug={urllib.parse.quote(slug)}&status=any&context=edit")
    data = LP.fix_data({"slug": slug, "status": "publish", **data})  # live-site corrections (_import/live_pages.py)
    if hit:
        out = call("POST", f"/{kind}/{hit[0]['id']}", data)
        print(f"  updated {kind[:-1]:4} /{slug}/ id={out['id']}")
    else:
        out = call("POST", f"/{kind}", data)
        print(f"  created {kind[:-1]:4} /{slug}/ id={out['id']}")
    return out["id"]


def meta(p):
    return {"_hst_title": p["title"], "_hst_desc": p["desc"]}


ids = {}
print("pages")
src =open(os.path.join(PROTO, "index.html"), encoding="utf-8").read()
ids["home"] = upsert("pages", "home", {"title": "Home", "content": "", "menu_order": 0, "meta": {
    "_hst_title": html.unescape(re.search(r"<title>(.*?)</title>", src).group(1)),
    "_hst_desc": html.unescape(re.search(r'<meta name="description" content="(.*?)">', src).group(1))}})

shop = proto("shop")
ids["shop"] = upsert("pages", "shop", {"title": "All products", "excerpt": shop["lead"], "content": "", "template": "page-templates/store.php", "menu_order": 1, "meta": meta(shop)})

for i, cid in enumerate(b.CAT_ORDER):
    p = proto(f"shop/{cid}")
    content = ""
    if cid in b.GUIDES:
        g = b.GUIDES[cid]
        content = "<!--more-->\n" + LP.SHELF_STORY.get(cid, "") + "\n" + "\n".join(f'[hst_faq q="{html.escape(q)}"]{html.escape(a, quote=False)}[/hst_faq]' for q, a in g["faq"])
    elif cid in LP.SHELF_STORY:
        content = "<!--more-->\n" + LP.SHELF_STORY[cid]

    ids[cid] = upsert("pages", cid, {"title": b.CATS[cid]["name"], "parent": ids["shop"], "excerpt": b.CATS[cid]["blurb"], "content": content,
                                      "template": "page-templates/shelf.php", "menu_order": i, "meta": meta(p)})

# About, Where to buy and Shipping carry the live hstmedical.com content (_import/live_pages.py); the rest come from the prototype.
for order, slug in enumerate(["about", "brands", "where-to-buy", "shipping", "resellers", "contact", "privacy", "promos", "jobs", "resources", "medical-disclaimer"], start=2):
    if slug in LP.PAGES:
        lp = LP.PAGES[slug]
        ids[slug] = upsert("pages", slug, {"title": lp["title"], "excerpt": lp["excerpt"], "content": lp["content"], "menu_order": order, "meta": lp["meta"]})
        continue
    p = proto(slug)
    h1 = re.search(r'<header class="page-head"><h1>(.*?)</h1>', open(os.path.join(PROTO, slug, "index.html"), encoding="utf-8").read()).group(1)
    body = LP.PROTO_EDITS[slug](p["body"]) if slug in LP.PROTO_EDITS else p["body"]
    ids[slug] = upsert("pages", slug, {"title": html.unescape(h1), "excerpt": p["lead"], "content": body, "menu_order": order, "meta": meta(p)})

blog = proto("blog")
ids["blog"] = upsert("pages", "blog", {"title": "Health notes", "excerpt": blog["lead"], "content": "", "menu_order": 9, "meta": meta(blog)})

print("posts")
for slug, title, date, excerpt, body in b.POSTS:
    p = proto(f"blog/{slug}")
    # prototype sample notes stay as drafts: the blog now carries the 95 posts migrated from hstmedical.com
    upsert("posts", slug, {"title": title, "date": date + "T09:00:00", "excerpt": excerpt, "content": body, "meta": meta(p), "status": "draft"})

print("cleanup")
for kind, slug in [("posts", "hello-world"), ("pages", "sample-page"), ("pages", "privacy-policy")]:
    for item in call("GET", f"/{kind}?slug={slug}&status=any&context=edit"):
        call("DELETE", f"/{kind}/{item['id']}?force=true")
        print(f"  deleted {kind[:-1]} /{slug}/")

print("menus")
MENUS = {
    "Primary": ("primary", [("All products", "shop"), ("Pain relief", "pain-relief"), ("Cough & cold", "cough-cold-flu"), ("Bones & joints", "bones-joints"),
                            ("Immunity", "immunity-allergy"), ("Tonics", "immunity-energy"), ("Sleep", "stress-sleep"), ("Kids", "kids"),
                            ("Beauty", "beauty-wellness"), ("Health notes", "blog")]),
    "Utility": ("utility", [("Where to buy", "where-to-buy"), ("Trade enquiries", "resellers"), ("About us", "about"), ("Contact", "contact")]),
    "Footer: Shop": ("footer-shop", [("Pain relief", "pain-relief"), ("Cough, cold & flu", "cough-cold-flu"), ("Kids", "kids"), ("Sleep", "stress-sleep"),
                                     ("Tonics", "immunity-energy"), ("All products", "shop")]),
    "Footer: HST Medical": ("footer-company", [("About us", "about"), ("Our brands", "brands"), ("Where to buy", "where-to-buy"),
                                               ("Trade and resellers", "resellers"), ("Health notes", "blog"), ("Health resources", "resources"), ("Jobs", "jobs")]),
    "Footer: Help": ("footer-help", [("Shipping and delivery", "shipping"), ("Promotions", "promos"), ("Contact us", "contact"), ("Order help", "mailto:order@hstmedical.com"),
                                     ("Deals on Telegram", "https://t.me/hstmedical"), ("Medical disclaimer", "medical-disclaimer"), ("Privacy and terms", "privacy")]),
}
existing = {m["name"]: m["id"] for m in call("GET", "/menus?context=edit&per_page=100")}
for name, (loc, items) in MENUS.items():
    if name in existing:
        mid = existing[name]
        for it in call("GET", f"/menu-items?menus={mid}&per_page=100&context=edit"):
            call("DELETE", f"/menu-items/{it['id']}?force=true")
        call("POST", f"/menus/{mid}", {"locations": [loc]})
    else:
        mid = call("POST", "/menus", {"name": name, "locations": [loc]})["id"]
    for order, (label, target) in enumerate(items, start=1):
        item = {"title": label, "menus": mid, "menu_order": order, "status": "publish"}
        if target.startswith(("mailto:", "http")):
            item.update(type="custom", url=target)
        else:
            item.update(type="post_type", object="page", object_id=ids[target])
        call("POST", "/menu-items", item)
    print(f"  {name}: {len(items)} items -> {loc}")

print("settings")
try:
    s = call("POST", "/settings", {"show_on_front": "page", "page_on_front": ids["home"], "page_for_posts": ids["blog"]})
    print("  front page / posts page set via REST:", s.get("show_on_front"), s.get("page_on_front"), s.get("page_for_posts"))
except SystemExit as e:
    print("  settings via REST not available:", e)
json.dump(ids, open(os.path.join(os.path.dirname(os.path.abspath(__file__)), "page_ids.json"), "w"), indent=1)
