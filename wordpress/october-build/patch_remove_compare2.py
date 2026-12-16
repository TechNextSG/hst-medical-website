"""Finish removing the comparison table: plugin shortcode + comments, theme file header, editor guide."""
import re, sys

T = r"C:\Users\leuss\ClaudeWork\hst-wp\wordpress\wp-content\themes\hst-medical"
P = r"C:\Users\leuss\ClaudeWork\hst-wp\wordpress\wp-content\plugins\hst-medical-core"


def edit(path, pairs, regex=()):
    s = open(path, encoding="utf-8").read()
    for old, new in pairs:
        if old not in s:
            sys.exit(f"{path}: missing {old[:70]!r}")
        s = s.replace(old, new)
    for pat, new in regex:
        s2 = re.sub(pat, new, s, flags=re.S)
        if s2 == s:
            sys.exit(f"{path}: regex no match {pat[:60]!r}")
        s = s2
    open(path, "w", encoding="utf-8", newline="\n").write(s)
    print("edited", path.split("\\")[-1])


edit(P + r"\inc\catalogue.php",
     [(" * Catalogue access + the two product renderers (label card, compare table).", " * Catalogue access, URL helpers and the [hst_products] shortcode (markup comes from the theme)."),
      (" * hst_compare_table() / hst_product_card(); without them a plain linked list is returned.", " * hst_product_card(); without it a plain linked list is returned.")],
     [(r"add_shortcode\( 'hst_compare', function \( \$atts \) \{.*?\n\} \);\n", "")])
edit(T + r"\inc\product-parts.php",
     [(" * Product presentation: card, compare table, category tiles, store sidebar.", " * Product presentation: card, grid, category tiles, store sidebar, sort.")])
edit(T + r"\docs\widgets-and-menus.md",
     [('Content above the **More** tag (`<!--more-->`) is the "Which one do I need?" guide; content below it is the FAQ.',
       "Content above the **More** tag (`<!--more-->`) is an optional short intro; content below it is the FAQ."),
      ('[hst_compare shelf="pain-relief"]\n', ""),
      ('| `[hst_compare shelf="pain-relief"]` | The "Which one do I need?" table for a range (it becomes stacked cards on phones). |\n', "")])
open(r"C:\Users\leuss\ClaudeWork\hst-wp\deliverables\widgets-and-menus-guide.md", "w", encoding="utf-8", newline="\n").write(
    open(T + r"\docs\widgets-and-menus.md", encoding="utf-8").read())
print("done")
