"""Put one item in a fresh cart (via the chat endpoint), then list the checkout form's field names and key wrappers."""
import http.cookiejar, json, re, urllib.request

B = "http://localhost:3974"
jar = http.cookiejar.CookieJar()
op = urllib.request.build_opener(urllib.request.HTTPCookieProcessor(jar))
op.addheaders = [("User-Agent", "Mozilla/5.0 Chrome/130")]
h = op.open(B + "/").read().decode()
nonce = re.search(r'"nonce":"([0-9a-f]+)"', h).group(1)
rest = re.search(r'"rest":"([0-9a-f]+)"', h).group(1)
op.open(urllib.request.Request(B + "/wp-json/hst/v1/cart/add", data=json.dumps({"slug": "flu-gard", "qty": 1}).encode(),
                               headers={"Content-Type": "application/json", "X-HST-Nonce": nonce, "X-WP-Nonce": rest}, method="POST"))
c = op.open(B + "/cart/?ec_page=checkout_info").read().decode()
m = re.search(r"<main.*?</main>", c, re.S).group(0)
open(r"C:\Users\leuss\ClaudeWork\hst-wp\_review\checkout_info.html", "w", encoding="utf-8").write(m)
print("fields:", sorted(set(re.findall(r'<(?:input|select|textarea)[^>]*\sname="([^"]+)"', m))))
print("ids with state/zip/country:", sorted(set(re.findall(r'id="([^"]*(?:state|zip|country|company)[^"]*)"', m)))[:30])
print("country options (first 3):", re.findall(r'<option value="([^"]*)"[^>]*>([^<]+)</option>', m)[:3])
print("selected options:", re.findall(r'<option value="([^"]*)"[^>]*selected[^>]*>([^<]+)</option>', m)[:6])
