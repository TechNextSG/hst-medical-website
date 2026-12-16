"""Remove the comparison table feature everywhere (user, 2026-10-03): template fn, shortcode, CSS, docs, comments."""
import re, sys

T = r"C:\Users\leuss\ClaudeWork\hst-wp\wordpress\wp-content\themes\hst-medical"
P = r"C:\Users\leuss\ClaudeWork\hst-wp\wordpress\wp-content\plugins\hst-medical-core"


def edit(path, fn):
    s = open(path, encoding="utf-8").read()
    n = fn(s)
    if n == s:
        sys.exit("no change in " + path)
    open(path, "w", encoding="utf-8", newline="\n").write(n)
    print("edited", path.split("\\")[-1])


# theme: compare table function
edit(T + r"\inc\product-parts.php", lambda s: re.sub(
    r'/\*\* "Which one do I need\?" table: format, best for, how to use, price\. \*/\nfunction hst_compare_table\( \$cid \) \{.*?\n\}\n\n', "", s, flags=re.S))
# theme: CSS block (from its banner comment up to the next banner)
edit(T + r"\style.css", lambda s: re.sub(
    r'/\* =+\n   Compare table \("Which one do I need\?"\).*?\n   =+ \*/\n.*?(?=/\* =+\n   Store \+ shelf)', "", s, flags=re.S))
# theme: shelf template doc comment
edit(T + r"\page-templates\shelf.php", lambda s: s.replace(
    ' * Editor content above <!--more--> = the\n * "Which one do I need?" guide (may use [hst_compare]); below <!--more--> = the FAQ',
    ' * Editor content above <!--more--> = an optional short intro; below <!--more--> = the FAQ'))
# plugin: shortcode
edit(P + r"\inc\catalogue.php", lambda s: re.sub(
    r"add_shortcode\( 'hst_compare', function \( \$atts \) \{.*?\n\} \);\n", "", s, flags=re.S).replace(
    " * hst_compare_table() / hst_product_card(); without them a plain linked list is returned.",
    " * hst_product_card(); without it a plain linked list is returned."))
# docs: editor guide
def docs(s):
    s = s.replace('Content above the **More** tag (`<!--more-->`) is the "Which one do I need?" guide; content below it is the FAQ.',
                  "Content above the **More** tag (`<!--more-->`) is an optional short intro; content below it is the FAQ.")
    s = s.replace('<p>Five formats, one formula. The right pick depends on where it hurts.</p>\n[hst_compare shelf="pain-relief"]\n', "<p>Five formats, one formula. The right pick depends on where it hurts.</p>\n")
    s = s.replace('| `[hst_compare shelf="pain-relief"]` | The "Which one do I need?" table for a range (it becomes stacked cards on phones). |\n', "")
    return s
edit(T + r"\docs\widgets-and-menus.md", docs)
open(r"C:\Users\leuss\ClaudeWork\hst-wp\deliverables\widgets-and-menus-guide.md", "w", encoding="utf-8", newline="\n").write(open(T + r"\docs\widgets-and-menus.md", encoding="utf-8").read())
print("compare table removed")
