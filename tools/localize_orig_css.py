"""Download all relative fonts/css referenced by common.css and map/download all bg urls in default.css."""
import concurrent.futures
import hashlib
import json
import os
import re
from urllib.parse import urljoin, urlparse, unquote
import requests

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
ORIG = os.path.join(ROOT, "wordpress", "wp-content", "themes", "posbank-vietnam", "assets", "orig")
UPLOADS = os.path.join(ROOT, "wordpress", "wp-content", "uploads", "posbank")
AM_PATH = os.path.join(ROOT, "data", "asset_map.json")
am = json.load(open(AM_PATH, encoding="utf-8"))

S = requests.Session()
S.headers["User-Agent"] = "Mozilla/5.0 PosbankVN"

# 1. Download all relative files from https://posbank.com/style/css/common.css
common_txt = open(os.path.join(ORIG, "css", "common.css"), encoding="utf-8", errors="ignore").read()
rel_urls = sorted(set(
    u.strip("'\" ").split("?")[0].split("#")[0]
    for u in re.findall(r"url\(([^)]+)\)", common_txt)
    if not u.strip("'\" ").startswith(("http", "data:"))
))

for rel in rel_urls:
    remote = urljoin("https://posbank.com/style/css/", rel)
    local_path = os.path.normpath(os.path.join(ORIG, "css", *rel.split("/")))
    os.makedirs(os.path.dirname(local_path), exist_ok=True)
    if not os.path.exists(local_path):
        r = S.get(remote, timeout=20)
        if r.status_code == 200:
            open(local_path, "wb").write(r.content)
            print("orig asset:", rel, len(r.content))
        else:
            print("MISS orig:", rel, r.status_code)

# Also check fontawesome.min.css relative webfonts if downloaded
fa_path = os.path.join(ORIG, "css", "fontawesome.min.css")
if os.path.exists(fa_path):
    fa_txt = open(fa_path, encoding="utf-8", errors="ignore").read()
    fa_rels = sorted(set(
        u.strip("'\" ").split("?")[0].split("#")[0]
        for u in re.findall(r"url\(([^)]+)\)", fa_txt)
        if not u.strip("'\" ").startswith(("http", "data:"))
    ))
    for rel in fa_rels:
        remote = urljoin("https://posbank.com/style/css/", rel)
        local_path = os.path.normpath(os.path.join(ORIG, "css", *rel.split("/")))
        os.makedirs(os.path.dirname(local_path), exist_ok=True)
        if not os.path.exists(local_path):
            r = S.get(remote, timeout=20)
            if r.status_code == 200:
                open(local_path, "wb").write(r.content)
                print("fa font:", rel, len(r.content))

# 2. Collect all https://cdn.posbank.com/... urls across common.css, custom.css, default.css
css_cdn_urls = set()
for fn in ("common.css", "custom.css", "default.css"):
    t = open(os.path.join(ORIG, "css", fn), encoding="utf-8", errors="ignore").read()
    for m in re.findall(r"https?://cdn\.posbank\.com/[^'\")\s]+", t):
        css_cdn_urls.add(m)

missing_cdn = [u for u in sorted(css_cdn_urls) if u not in am or not am[u].startswith("/wp-content/")]
print(f"CSS CDN URLs: total={len(css_cdn_urls)}, need_download={len(missing_cdn)}")


def dl_bg(url):
    base = os.path.basename(unquote(urlparse(url).path)) or "bg.jpg"
    name, ext = os.path.splitext(base)
    safe_name = re.sub(r"[^a-zA-Z0-9._-]+", "-", name).strip("-") or "bg"
    safe_ext = re.sub(r"[^a-zA-Z0-9.]+", "", ext.lower())[:8] or ".jpg"
    h = hashlib.md5(url.encode()).hexdigest()[:6]
    rel = f"backgrounds/{safe_name[:60]}-{h}{safe_ext}"
    dest = os.path.join(UPLOADS, *rel.split("/"))
    os.makedirs(os.path.dirname(dest), exist_ok=True)
    if os.path.exists(dest) and os.path.getsize(dest) > 64:
        return url, "/wp-content/uploads/posbank/" + rel, True
    try:
        r = requests.get(url, headers={"User-Agent": "Mozilla/5.0"}, timeout=25)
        if r.status_code == 200 and len(r.content) > 64:
            open(dest, "wb").write(r.content)
            return url, "/wp-content/uploads/posbank/" + rel, True
    except Exception:
        pass
    return url, url, False


ok_cnt = 0
with concurrent.futures.ThreadPoolExecutor(max_workers=16) as ex:
    for u, loc, ok in ex.map(dl_bg, missing_cdn):
        if ok:
            am[u] = loc
            ok_cnt += 1
print("Newly downloaded CSS background assets:", ok_cnt)
json.dump(am, open(AM_PATH, "w", encoding="utf-8"), ensure_ascii=False, indent=1)
json.dump(am, open(os.path.join(ROOT, "wordpress", "wp-content", "themes", "posbank-vietnam", "asset_map.json"), "w", encoding="utf-8"), ensure_ascii=False, indent=1)

# 3. Rewrite CDN urls inside common.css, custom.css, default.css to relative ../../../uploads/posbank/...
# From /wp-content/themes/posbank-vietnam/assets/orig/css/*.css -> ../../../../../uploads/posbank/...
for fn in ("common.css", "custom.css", "default.css"):
    p = os.path.join(ORIG, "css", fn)
    txt = open(p, encoding="utf-8", errors="ignore").read()
    rep = 0
    for u, loc in am.items():
        if loc.startswith("/wp-content/uploads/posbank/") and u in txt:
            rel_from_css = "../../../../.." + loc[len("/wp-content"):]
            txt = txt.replace(u, rel_from_css)
            rep += 1
    open(p, "w", encoding="utf-8").write(txt)
    print(f"Rewrote {rep} CDN URLs to relative local paths in {fn}")
