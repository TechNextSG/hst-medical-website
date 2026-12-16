"""Connection test: authenticate, create a draft, read it back, delete it. Never prints secrets."""
import base64, json, os, urllib.request

env = dict(l.split("=", 1) for l in open(os.path.expanduser(r"~\.wp\hst-local.env"), encoding="utf-8").read().splitlines() if "=" in l)
base = env["WP_URL"] + "/wp-json/wp/v2"
auth = "Basic " + base64.b64encode(f'{env["WP_USER"]}:{env["WP_APP_PASSWORD"]}'.encode()).decode()


def call(method, path, body=None):
    req = urllib.request.Request(base + path, method=method, headers={"Authorization": auth, "Content-Type": "application/json"},
                                 data=json.dumps(body).encode() if body else None)
    with urllib.request.urlopen(req) as r:
        return r.status, json.load(r)


s, me = call("GET", "/users/me?context=edit")
print(f"auth      {s}  user={me['slug']} roles={me['roles']}")
s, post = call("POST", "/posts", {"title": "Claude connection test", "content": "Created via REST API.", "status": "draft"})
print(f"create    {s}  id={post['id']} status={post['status']}")
s, got = call("GET", f"/posts/{post['id']}?context=edit")
print(f"read      {s}  title={got['title']['raw']!r}")
s, gone = call("DELETE", f"/posts/{post['id']}?force=true")
print(f"delete    {s}  deleted={gone['deleted']}")
s, pages = call("GET", "/pages?context=edit&status=any")
print(f"pages     {s}  {[p['title']['raw'] for p in pages]}")
