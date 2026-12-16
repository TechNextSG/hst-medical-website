"""Build the classic WordPress theme 'hst' from the static prototype.

usage: python wordpress/build_theme.py            (repo root -> wordpress/theme/hst)
       python build_theme.py <prototype_dir> <theme_out_dir>

Every built prototype page becomes theme/pages/<path>.php, a full document whose relative URLs are rewritten:
  assets/...  -> HST_T/assets/...   (theme folder URL)
  page links  -> HST_H<path>/       (site home URL)
page.php / front-page.php / 404.php include the matching file; pages with no prototype file (EasyCart store, cart,
account) use pages/_shell.php, which wraps the_content() in the site header and footer.
"""
import os, posixpath, re, shutil, sys

HERE = os.path.dirname(os.path.abspath(__file__))
SRC = sys.argv[1] if len(sys.argv) > 1 else os.path.dirname(HERE)
OUT = sys.argv[2] if len(sys.argv) > 2 else os.path.join(HERE, "theme", "hst")
GH = "https://technextsg.github.io/hst-medical-website/"

def pages():
    for dp, dn, fn in os.walk(SRC):
        rel = os.path.relpath(dp, SRC).replace("\\", "/")
        if rel != "." and (rel.startswith(("_", ".", "assets", "node_modules", "wordpress")) or "/." in rel):
            continue
        if "index.html" in fn:
            yield ("" if rel == "." else rel), os.path.join(dp, "index.html")
    yield "404", os.path.join(SRC, "404.html")

ATTR = re.compile(r'\b(href|src|action|data-root|data-img|data-url|content|poster)="([^"]*)"')

def convert(path, html):
    base = "/" + (path + "/" if path and path != "404" else "")
    html = html.replace("<?", "<?php echo '<?'; ?>")
    # the theme is the client's real site: no test-link noindex (WordPress' own "search engine visibility" setting
    # decides) and no prototype credit in the footer
    html = re.sub(r'<meta name="robots" content="noindex,nofollow">\n?', "", html)
    html = html.replace(" Prototype by TechNext.", "")
    html = html.replace(GH, "{{H}}").replace('"/hst-medical-website/assets/', '"{{T}}/assets/').replace('"/hst-medical-website/', '"{{H}}')

    def fix(u):
        if not u or re.match(r"^(#|[a-z]+:|//|\{\{)", u):
            return u
        if "'" in u:   # a value built by an inline script ('+P+n+'.webp): its parts are rewritten on their own
            return u
        if u.startswith("/"):
            return u
        absu = posixpath.normpath(posixpath.join(base, u)) + ("/" if u.endswith("/") or u in ("", ".", "./") else "")
        absu = absu.replace("//", "/")
        if absu.startswith("/assets/"):
            return "{{T}}" + absu
        return "{{H}}" + absu.lstrip("/")

    def attr(m):
        name, val = m.group(1), m.group(2)
        if name == "content" and not re.match(r"^(\.\./|assets/)", val):
            return m.group(0)
        if name == "data-root":
            return 'data-root="{{H}}"'
        return '%s="%s"' % (name, fix(val))

    html = ATTR.sub(attr, html)
    html = re.sub(r'srcset="([^"]*)"', lambda m: 'srcset="%s"' % ", ".join(
        " ".join([fix(p.strip().split(" ")[0])] + p.strip().split(" ")[1:]) for p in m.group(1).split(",")), html)
    # quoted asset paths inside inline scripts, JSON and style url()
    html = re.sub(r"""(["'(])((?:\.\./)*)(assets/)""", r"\1{{T}}/\3", html)
    html = html.replace("{{T}}", "<?php echo HST_T; ?>").replace("{{H}}", "<?php echo HST_H; ?>")
    html = html.replace("</head>", "<?php wp_head(); ?>\n</head>", 1)
    html = html.replace("<body>", "<body <?php body_class(); ?>>", 1)
    html = html.replace("</body>", "<?php wp_footer(); ?>\n</body>", 1)
    return html

def main():
    if os.path.isdir(OUT):
        shutil.rmtree(OUT)
    os.makedirs(os.path.join(OUT, "pages"))
    shutil.copytree(os.path.join(SRC, "assets"), os.path.join(OUT, "assets"))
    n = 0
    for path, f in pages():
        html = open(f, encoding="utf-8").read()
        name = (path or "index").replace("/", "__")
        open(os.path.join(OUT, "pages", name + ".php"), "w", encoding="utf-8", newline="\n").write(convert(path, html))
        n += 1
    # shell for WordPress-rendered pages (EasyCart): the privacy page's chrome with the_content() in <main>
    priv = open(os.path.join(OUT, "pages", "privacy.php"), encoding="utf-8").read()
    shell = re.sub(r"<main\b[^>]*>.*</main>", '<main id="main" class="wp-main"><div class="counter wp-content"><?php while (have_posts()) { the_post(); ?><header class="page-head"><h1 class="wp-title"><?php the_title(); ?></h1></header><?php the_content(); } ?></div></main>', priv, flags=re.S)
    shell = re.sub(r"<title>.*?</title>", "<title><?php echo esc_html(wp_get_document_title()); ?></title>", shell, flags=re.S)
    open(os.path.join(OUT, "pages", "_shell.php"), "w", encoding="utf-8", newline="\n").write(shell)
    shutil.copy(os.path.join(SRC, "assets", "css", "hst.css"), os.path.join(OUT, "style.css"))
    for fn in os.listdir(os.path.join(os.path.dirname(os.path.abspath(__file__)), "theme-php")):
        shutil.copy(os.path.join(os.path.dirname(os.path.abspath(__file__)), "theme-php", fn), os.path.join(OUT, fn))
    print("pages", n)

main()
