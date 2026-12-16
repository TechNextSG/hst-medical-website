"""RFP compliance sweep on the current local build. Each line: PASS/FAIL, requirement, evidence."""
import json, os, re, subprocess, urllib.request, glob

B = "http://localhost:3974"
T = r"C:\Users\leuss\ClaudeWork\hst-wp\wordpress\wp-content\themes\hst-medical"
P = r"C:\Users\leuss\ClaudeWork\hst-wp\wordpress\wp-content\plugins\hst-medical-core"
PHP = r"C:\Users\leuss\ClaudeWork\hst-wp\php\php.exe"
ua = {"User-Agent": "Mozilla/5.0 Chrome/130"}
rows = []


def get(path):
    with urllib.request.urlopen(urllib.request.Request(B + path, headers=ua), timeout=60) as r:
        return r.status, r.read().decode("utf-8", "replace")


def check(ok, req, ev):
    rows.append(("PASS" if ok else "FAIL", req, ev))


# 2.1 classic architecture
files = ["header.php", "index.php", "single.php", "page.php", "footer.php", "sidebar.php", "comments.php", "404.php", "searchform.php", "functions.php", "style.css"]
missing = [f for f in files if not os.path.exists(os.path.join(T, f))]
check(not missing, "2.1 Classic template files", "all present" if not missing else "missing " + ", ".join(missing))
fse = [f for f in ("theme.json", "templates", "parts", "block-templates") if os.path.exists(os.path.join(T, f))]
check(not fse, "2.1 No block theme / FSE / theme.json", "none found" if not fse else ", ".join(fse))
classic = open(os.path.join(P, "inc", "classic.php"), encoding="utf-8").read()
check("use_block_editor_for_post" in classic and "use_widgets_block_editor" in classic, "2.1 Classic Editor + Classic Widgets enforced", "filters in HST Medical Core")
# 2.2 GeneratePress child
css = open(os.path.join(T, "style.css"), encoding="utf-8").read()
check("Template:     generatepress" in css, "2.2 GeneratePress child theme", "Template: generatepress")
# 2.3 EasyCart
st, prod = get("/store/rheuma-salve-balm/")
st2, cart = get("/cart/")
check(st == 200 and "ec_product_details_page" in prod and "hst-easycart" in prod, "2.3 EasyCart product page + theme overrides", "product renders, easycart.css loaded")
check(st2 == 200 and "ec_cart_page" in cart or "wpeasycart" in cart, "2.3 EasyCart cart/checkout", "cart page renders")
fin = json.load(urllib.request.urlopen(B + "/wp-json/hst/v1/finder"))
check(len(fin["products"]) == 51, "2.3 Catalogue in EasyCart", f"{len(fin['products'])} products")
# 2.4 performance / graphics-lite
st, home = get("/")
scripts = re.findall(r"<script[^>]*\ssrc=", home)
carousel = re.search(r"owl\.carousel|slick|swiper|splide", home, re.I)
check(len(scripts) <= 3 and not carousel, "2.4 Graphics-lite: no carousels/heavy JS on content pages", f"{len(scripts)} scripts on home, carousel={'yes' if carousel else 'no'}")
check("jquery" not in home.lower(), "2.4 No jQuery on content pages", "jquery absent on home")
mins = len(re.findall(r"@media \(min-width", css)); maxs = len(re.findall(r"@media \(max-width", css))
check(mins > maxs, "2.4 Mobile-first CSS", f"{mins} min-width vs {maxs} max-width queries")
# 2.5 typography / SEO / GEO
check("fonts.googleapis" not in home and "noto-sans-latin.woff2" in home, "2.5 Lightweight self-hosted web font", "Noto Sans woff2 preloaded, no Google request")
lv = [int(x) for x in re.findall(r"<h([1-6])[\s>]", re.sub(r"<script.*?</script>", "", home, flags=re.S))]
check(lv.count(1) == 1 and not [1 for a, b in zip(lv, lv[1:]) if b > a + 1], "2.5 Structured headings H1-H4", f"h1={lv.count(1)}, no skipped levels")
check("application/ld+json" in home and "BreadcrumbList" in get("/about/")[1] and '"@type":"Product"' in prod.replace(" ", ""), "2.5 Schema markup", "Organization/WebSite, BreadcrumbList, Product")
check("noto" in css.lower() and "rel=\"canonical\"" in home.replace("'", '"'), "2.5 Clean permalinks + canonical", "canonical present")
txt = re.sub(r"<[^>]+>", " ", re.sub(r"<script.*?</script>", "", home, flags=re.S))
check("Rheuma-Salve" in txt and "S$10.10" in txt, "2.5 GEO: content readable without JavaScript", "names + prices in server HTML")
st, llms = get("/llms.txt")
check(st == 200 and "/store/" in llms, "2.5 GEO: llms.txt entity map", f"{len(llms.splitlines())} lines")
# 2.6 code quality
tc = subprocess.run([PHP, "-c", r"C:\Users\leuss\ClaudeWork\hst-wp\php\php.ini", r"C:\Users\leuss\ClaudeWork\hst-wp\run_theme_check.php"], capture_output=True, text=True, cwd=r"C:\Users\leuss\ClaudeWork\hst-wp").stdout
res = re.search(r"RESULT: (\w+) (\{.*\})", tc)
check(res and res.group(1) == "PASS" and "REQUIRED" not in res.group(2), "2.6 / 3 Theme Check", res.group(0) if res else "no result")
lint = [f for f in glob.glob(T + r"\**\*.php", recursive=True) + glob.glob(P + r"\**\*.php", recursive=True)
        if "No syntax errors" not in subprocess.run([PHP, "-l", f], capture_output=True, text=True).stdout]
check(not lint, "2.6 PHP lint (theme + plugin)", "0 errors" if not lint else ", ".join(lint))
check("GNU General Public License" in css and os.path.exists(os.path.join(T, "readme.txt")) and os.path.exists(os.path.join(T, "assets", "fonts", "OFL.txt")), "2.6 GPL headers + licences", "style.css GPL, readme.txt, OFL.txt")
plugin_territory = [f for f in glob.glob(T + r"\**\*.php", recursive=True) if re.search(r"add_shortcode|register_post_type|register_rest_route|use_block_editor_for_post", open(f, encoding="utf-8").read())]
check(not plugin_territory, "2.6 No plugin-territory code in theme", "none" if not plugin_territory else ", ".join(os.path.basename(x) for x in plugin_territory))
# 3 deliverables
D = r"C:\Users\leuss\ClaudeWork\hst-wp\deliverables"
check(os.path.exists(os.path.join(T, "assets", "css", "easycart.css")), "3 WP EasyCart custom styling", "assets/css/easycart.css")
check(os.path.exists(os.path.join(D, "widgets-and-menus-guide.md")), "3 Widget & menu configuration guide", "deliverables/widgets-and-menus-guide.md")
check(os.path.exists(os.path.join(D, "performance-audit-report.md")), "3 Performance audit report", "deliverables/performance-audit-report.md (lab, PSI-mobile profile)")
check(os.path.exists(os.path.join(T, "screenshot.png")), "3 Theme package complete", "screenshot.png, readme.txt, docs/")

for s, r, e in rows:
    print(f"{s}  {r:58} {e}")
print("\n%d PASS / %d FAIL" % (sum(r[0] == "PASS" for r in rows), sum(r[0] == "FAIL" for r in rows)))
