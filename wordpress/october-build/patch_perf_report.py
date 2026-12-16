"""Refresh the results table in the performance audit report with the 2026-10-03 measurements (incl. Ask HST chat)."""
import re

F = r"C:\Users\leuss\ClaudeWork\hst-wp\deliverables\performance-audit-report.md"
s = open(F, encoding="utf-8").read()
table = """| Page | FCP | LCP | CLS | TBT | Requests | Transferred |
|---|---|---|---|---|---|---|
| Home `/` | 1.1 s | 1.1 s | 0.000 | 0 ms | 22 | 270 KB |
| All products `/shop/` | 1.1 s | 1.1 s | 0.000 | 0 ms | 16 | 186 KB |
| Range page `/shop/pain-relief/` | 1.1 s | 1.5 s | 0.000 | 0 ms | 13 | 146 KB |
| Product page `/store/rheuma-salve-balm/` (EasyCart) | 2.2 s | 2.2 s | 0.000 | 1 ms | 20 | 298 KB |
| Cart `/cart/` (EasyCart) | 2.0 s | 2.4 s | 0.000* | 0 ms | 23 | 319 KB |
| Content page `/about/` | 0.9 s | 0.9 s | 0.000 | 0 ms | 9 | 139 KB |

\\* Median of 5 runs. One earlier 3-run series measured 0.103 on the cart page (one-off variance while EasyCart's cart renders); repeat runs and traced runs recorded no shift. Re-check on the public staging URL.

Measured 3 October 2026, after adding the "Ask HST" shop assistant (about 9 KB gzipped script and styles on every page; its product data loads only when the chat is opened)."""
s = re.sub(r"\| Page \| FCP \|.*?\| Health note \(article\) \|[^\n]*\n", table + "\n", s, flags=re.S)
s = s.replace("**Date:** 2 October 2026", "**Date:** 2 October 2026, updated 3 October 2026")
s = s.replace("**Verdict:** every page is in Google's \"good\" range for LCP, CLS and TBT on throttled mobile 4G. One value misses \"good\": the EasyCart product page's FCP is 2.0 s, just over the 1.8 s line. That is still green on LCP, the metric PageSpeed weights most.",
              "**Verdict:** every page is in Google's \"good\" range for LCP, CLS and TBT on throttled mobile 4G. Two values miss \"good\" on FCP only: the EasyCart product page (2.2 s) and cart (2.0 s), just over the 1.8 s line, because of EasyCart's own JavaScript; both stay green on LCP, the metric PageSpeed weights most.")
open(F, "w", encoding="utf-8", newline="\n").write(s)
print("report updated" if "Measured 3 October 2026" in s else "TABLE NOT REPLACED")
