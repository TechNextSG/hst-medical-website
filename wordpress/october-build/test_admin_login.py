"""Tries the wp-admin login with the local admin credentials from ~/.wp/hst-local.env (never printed) and reports
what happens: login page status, cookies set, redirect target, and any login error message shown."""
import http.cookiejar
import os
import re
import urllib.parse
import urllib.request

env = dict(l.split("=", 1) for l in open(os.path.expanduser(r"~\.wp\hst-local.env"), encoding="utf-8").read().splitlines() if "=" in l)
B = env["WP_URL"].rstrip("/")
user, pw = env.get("WP_USER", ""), env.get("WP_ADMIN_PASSWORD", "")
print("WP_URL:", B, "| user:", user, "| admin password present:", bool(pw), "length", len(pw),
      "| leading/trailing spaces:", pw != pw.strip())

jar = http.cookiejar.CookieJar()
op = urllib.request.build_opener(urllib.request.HTTPCookieProcessor(jar))
op.addheaders = [("User-Agent", "Mozilla/5.0 Chrome/130")]
r = op.open(B + "/wp-login.php")
page = r.read().decode("utf-8", "replace")
print("login page:", r.status, "| test cookie set:", any(c.name == "wordpress_test_cookie" for c in jar))

data = urllib.parse.urlencode({"log": user, "pwd": pw, "wp-submit": "Log In", "redirect_to": B + "/wp-admin/", "testcookie": "1"}).encode()


class NoRedirect(urllib.request.HTTPRedirectHandler):
    def redirect_request(self, *a, **k):
        return None


op2 = urllib.request.build_opener(urllib.request.HTTPCookieProcessor(jar), NoRedirect)
op2.addheaders = [("User-Agent", "Mozilla/5.0 Chrome/130")]
try:
    r2 = op2.open(B + "/wp-login.php", data)
    body = r2.read().decode("utf-8", "replace")
    err = re.search(r'id="login_error"[^>]*>(.*?)</div>', body, re.S)
    print("POST status:", r2.status, "| login error:", re.sub(r"<[^>]+>", " ", err.group(1)).strip() if err else None)
except urllib.error.HTTPError as e:
    print("POST status:", e.code, "| redirect to:", e.headers.get("Location"))
print("auth cookies:", sorted(c.name.split("_")[0] + "_" + c.name.split("_")[1] for c in jar if c.name.startswith("wordpress_")))
