"""Reproduce: fresh visitor adds via the chat endpoint, then opens /cart/. Shows cookies at each step."""
import http.cookiejar, json, re, urllib.request

B = "http://localhost:3974"
jar = http.cookiejar.CookieJar()
op = urllib.request.build_opener(urllib.request.HTTPCookieProcessor(jar))
op.addheaders = [("User-Agent", "Mozilla/5.0 Chrome/130")]


def cookies():
    return {c.name: c.value[:12] for c in jar}


home = op.open(B + "/").read().decode()
nonce = re.search(r'"nonce":"([0-9a-f]+)"', home).group(1)
print("1. after home      cookies:", cookies())
req = urllib.request.Request(B + "/wp-json/hst/v1/cart/add", data=json.dumps({"slug": "flu-gard", "pack": 0, "qty": 2}).encode(),
                             headers={"Content-Type": "application/json", "X-HST-Nonce": nonce}, method="POST")
r = op.open(req)
print("2. add response    ", json.loads(r.read())["items"], "items; Set-Cookie:", r.headers.get_all("Set-Cookie"))
print("   cookies now:", cookies())
cart = op.open(B + "/cart/").read().decode()
titles = re.findall(r'class="ec_cartitem_title"[^>]*>(?:<a[^>]*>)?([^<]+)', cart)
print("3. /cart/ items:", titles or "NONE", "| empty-cart text:", bool(re.search(r"(?i)cart is empty|no items", cart)))
print("   cookies after cart:", cookies())
