"""Theme Check fixes: search forms via get_search_form(), store filter is not a site search, LF line endings everywhere."""
import glob, os, re, sys

T = r"C:\Users\leuss\ClaudeWork\hst-wp\wordpress\wp-content\themes\hst-medical"


def sub(path, pattern, repl, flags=re.S):
    s = open(path, encoding="utf-8").read()
    n = len(re.findall(pattern, s, flags))
    if n != 1:
        sys.exit(f"{os.path.basename(path)}: expected 1 match, got {n}: {pattern[:60]}")
    open(path, "w", encoding="utf-8", newline="\n").write(re.sub(pattern, repl, s, flags=flags))


# header: masthead product search -> searchform.php variant
sub(os.path.join(T, "header.php"), r'    <form class="hsearch" role="search".*?</form>\n',
    "    <?php get_search_form( array( 'hst' => 'header' ) ); ?>\n")
# 404: large product search
sub(os.path.join(T, "404.php"), r'  <form class="hsearch hsearch-lg" role="search".*?</form>\n',
    "  <?php get_search_form( array( 'hst' => 'large' ) ); ?>\n")
# store toolbar: an in-page filter, not a site search
sub(os.path.join(T, "page-templates", "store.php"), r'<form class="tsearch" role="search" action="" onsubmit="return false">',
    '<form class="tsearch" action="" onsubmit="return false">')

# accessibility-ready tag requires a formal WP.org accessibility review; not claimed until that review is done
sub(os.path.join(T, "style.css"), r"footer-widgets, translation-ready, accessibility-ready", "footer-widgets, translation-ready")

fixed = 0
for f in glob.glob(os.path.join(T, "**", "*.*"), recursive=True):
    if f.endswith((".php", ".css", ".js", ".txt", ".md")):
        b = open(f, "rb").read()
        nb = b.replace(b"\r\n", b"\n")
        if nb.startswith(b"\xef\xbb\xbf"):
            nb = nb[3:]
        if nb != b:
            open(f, "wb").write(nb)
            fixed += 1
print("search forms + tag patched; files normalised to LF/no BOM:", fixed)
