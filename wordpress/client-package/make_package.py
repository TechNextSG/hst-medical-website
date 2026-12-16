"""Build the client's WordPress package: the theme zip, the setup plugin zip and the install guide PDF, in one folder
and one zip.

usage: python wordpress/client-package/make_package.py <out_dir>

<out_dir>/HST Medical - WordPress Website Package/
    HST Medical - WordPress Install Guide.pdf
    hst-medical-theme.zip
    hst-medical-setup.zip
<out_dir>/HST Medical - WordPress Website Package.zip
Run python _src/build.py first, so wordpress/theme/hst is current. Build on local disk, then copy (Drive sync can
corrupt large binaries).
"""
import datetime, json, os, re, shutil, subprocess, sys, tempfile, zipfile

HERE = os.path.dirname(os.path.abspath(__file__))
WP = os.path.dirname(HERE)
OUT = os.path.abspath(sys.argv[1] if len(sys.argv) > 1 else os.path.join(HERE, "dist"))
NAME = "HST Medical - WordPress Website Package"
CHROME = r"C:\Program Files\Google\Chrome\Application\chrome.exe"


def zip_dir(src_parent, folder, dest):
    with zipfile.ZipFile(dest, "w", zipfile.ZIP_DEFLATED) as z:
        for dp, dn, fn in os.walk(os.path.join(src_parent, folder)):
            for f in sorted(fn):
                full = os.path.join(dp, f)
                z.write(full, os.path.relpath(full, src_parent).replace("\\", "/"))


def main():
    theme = os.path.join(WP, "theme", "hst")
    version = re.search(r"Version:\s*(\S+)", open(os.path.join(theme, "style.css"), encoding="utf-8").read()).group(1)
    kb = json.load(open(os.path.join(theme, "assets", "data", "chat-kb.json"), encoding="utf-8"))
    products = sum(1 for p in kb["products"] for v in p["v"] if v.get("p"))
    skipped = sum(1 for p in kb["products"] for v in p["v"] if not v.get("p"))

    pack = os.path.join(OUT, NAME)
    if os.path.isdir(pack):
        shutil.rmtree(pack)
    os.makedirs(pack)
    zip_dir(os.path.join(WP, "theme"), "hst", os.path.join(pack, "hst-medical-theme.zip"))
    zip_dir(os.path.join(WP, "setup-plugin"), "hst-medical-setup", os.path.join(pack, "hst-medical-setup.zip"))
    theme_mb = os.path.getsize(os.path.join(pack, "hst-medical-theme.zip")) / 1048576

    # guide: fill the numbers, render to PDF with headless Chrome
    tmp = tempfile.mkdtemp()
    html = open(os.path.join(HERE, "guide.html"), encoding="utf-8").read()
    html = (html.replace("{{VERSION}}", version).replace("{{DATE}}", datetime.date.today().strftime("%d %b %Y"))
            .replace("{{PRODUCTS}}", str(products)).replace("{{SKIPPED}}", str(skipped))
            .replace("{{THEME_MB}}", "%.1f" % theme_mb))
    open(os.path.join(tmp, "guide.html"), "w", encoding="utf-8").write(html)
    shutil.copy(os.path.join(theme, "assets", "img", "logo-hst.png"), os.path.join(tmp, "logo.png"))
    shutil.copy(os.path.join(HERE, "setup-screen.png"), os.path.join(tmp, "setup-screen.png"))
    pdf = os.path.join(pack, "HST Medical - WordPress Install Guide.pdf")
    subprocess.run([CHROME, "--headless=new", "--disable-gpu", "--no-pdf-header-footer", "--virtual-time-budget=8000",
                    "--user-data-dir=" + os.path.join(tmp, "prof"), "--print-to-pdf=" + pdf,
                    "file:///" + os.path.join(tmp, "guide.html").replace("\\", "/")], check=True,
                   stdout=subprocess.DEVNULL, stderr=subprocess.DEVNULL)
    shutil.rmtree(tmp, ignore_errors=True)

    zip_dir(OUT, NAME, os.path.join(OUT, NAME + ".zip"))
    for f in sorted(os.listdir(pack)):
        print("%-45s %8.1f KB" % (f, os.path.getsize(os.path.join(pack, f)) / 1024))
    print("theme version", version, "| products", products, "| on request", skipped)


if __name__ == "__main__":
    main()
