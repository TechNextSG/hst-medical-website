"""Upload the HST/Kowa logo to the media library via REST and set it as the Site Logo (custom_logo)."""
import base64, json, os, urllib.request

env = dict(l.split("=", 1) for l in open(os.path.expanduser(r"~\.wp\hst-local.env"), encoding="utf-8").read().splitlines() if "=" in l)
API = env["WP_URL"] + "/wp-json/wp/v2"
AUTH = "Basic " + base64.b64encode(f'{env["WP_USER"]}:{env["WP_APP_PASSWORD"]}'.encode()).decode()
LOGO = r"C:\Users\leuss\ClaudeWork\hst-wp\wordpress\wp-content\plugins\hst-medical-core\assets\img\logo-hst-kowa-360.png"


def call(method, path, data=None, headers=None):
    h = {"Authorization": AUTH, **(headers or {"Content-Type": "application/json"})}
    body = data if isinstance(data, bytes) else (json.dumps(data).encode() if data is not None else None)
    with urllib.request.urlopen(urllib.request.Request(API + path, data=body, method=method, headers=h)) as r:
        return json.load(r)


hits = call("GET", "/media?search=hst-kowa-logo&context=edit")
media = hits[0] if hits else call("POST", "/media", open(LOGO, "rb").read(),
                                  {"Content-Type": "image/png", "Content-Disposition": 'attachment; filename="hst-kowa-logo.png"'})
call("POST", f"/media/{media['id']}", {"alt_text": "HST Medical, a Kowa subsidiary", "title": "hst-kowa-logo"})
s = call("POST", "/settings", {"site_logo": media["id"]})
print("logo media id", media["id"], "site_logo =", s.get("site_logo"))
