"""Submits the contact and trade forms on the local site (valid, missing field, bot) and reports the outcome
the visitor would see. Locally there is no mail server, so a valid message ends in "failed" with the
email-us fallback; on a host with working mail it ends in "sent"."""
import http.cookiejar
import re
import time
import urllib.parse
import urllib.request

B = "http://localhost:3974"


class NoRedirect(urllib.request.HTTPRedirectHandler):
    def redirect_request(self, *a, **k):
        return None


def submit(page, form, fields, bot=False):
    jar = http.cookiejar.CookieJar()
    op = urllib.request.build_opener(urllib.request.HTTPCookieProcessor(jar), NoRedirect)
    op.addheaders = [("User-Agent", "Mozilla/5.0 Chrome/130")]
    html = op.open(B + page).read().decode("utf-8", "replace")
    nonce = re.search(r'name="_hstnonce" value="([^"]+)"', html).group(1)
    data = {"action": "hst_form", "hst_form": form, "hst_back": B + page, "_hstnonce": nonce, "hst_website": "spam" if bot else ""}
    data.update({"hst[%s]" % k: v for k, v in fields.items()})
    try:
        op.open(B + "/wp-admin/admin-post.php", urllib.parse.urlencode(data).encode())
        return "no redirect?"
    except urllib.error.HTTPError as e:
        loc = e.headers.get("Location", "")
        return re.search(r"hst_status=([a-z]+)", loc).group(1) if "hst_status" in loc else loc


ok = {"name": "Test Visitor", "email": "test@example.com", "topic": "Feedback", "message": "Local test message, please ignore."}
print("contact, valid        ->", submit("/contact/", "contact", ok))
time.sleep(31)
print("contact, no message   ->", submit("/contact/", "contact", {**ok, "message": ""}))
print("contact, bot          ->", submit("/contact/", "contact", ok, bot=True))
time.sleep(31)
print("trade, valid          ->", submit("/resellers/", "trade", {"company": "Test Pharmacy", "type": "Pharmacy", "name": "Test", "email": "t@example.com", "message": "Test"}))
