"""Download posbank.com core CSS, JS, and webfont assets locally and inspect inline JS."""
import os
import re
from urllib.parse import urljoin, urlparse
import requests
from bs4 import BeautifulSoup

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
OUT = os.path.join(ROOT, "wordpress", "wp-content", "themes", "posbank-vietnam", "assets", "orig")
os.makedirs(os.path.join(OUT, "css"), exist_ok=True)
os.makedirs(os.path.join(OUT, "js"), exist_ok=True)
os.makedirs(os.path.join(OUT, "fonts"), exist_ok=True)

S = requests.Session()
S.headers["User-Agent"] = "Mozilla/5.0 PosbankVN"

CORE_FILES = [
    ("css/swiper.css", "https://posbank.com/style/css/swiper.css"),
    ("css/common.css", "https://posbank.com/style/css/common.css"),
    ("css/custom.css", "https://posbank.com/style/css/custom.css"),
    ("js/ui.js", "https://posbank.com/script/js/ui.js"),
    ("js/swiper.js", "https://posbank.com/script/js/lib/swiper.js"),
    ("js/common.js", "https://posbank.com/script/js/common.js"),
    ("js/custom.js", "https://posbank.com/script/js/custom.js"),
    ("css/fullpage.css", "https://cdnjs.cloudflare.com/ajax/libs/fullPage.js/4.0.17/fullpage.min.css"),
    ("js/fullpage.js", "https://cdnjs.cloudflare.com/ajax/libs/fullPage.js/4.0.17/fullpage.min.js"),
]

for rel, url in CORE_FILES:
    r = S.get(url, timeout=30)
    dest = os.path.join(OUT, *rel.split("/"))
    open(dest, "wb").write(r.content)
    print(rel, r.status_code, len(r.content))

# Extract the full 491KB inline <style> from page_inquiry.html (most complete default.css)
inq = open(os.path.join(ROOT, "data", "cache", "page_inquiry.html"), encoding="utf-8").read()
soup = BeautifulSoup(inq, "lxml")
big_style = max((st.string or "" for st in soup.find_all("style")), key=len)
open(os.path.join(OUT, "css", "default.css"), "w", encoding="utf-8").write(big_style)
print("css/default.css extracted:", len(big_style))

# Inspect @import and @font-face urls in common.css + default.css + custom.css
for fn in ("common.css", "custom.css", "default.css"):
    txt = open(os.path.join(OUT, "css", fn), encoding="utf-8", errors="ignore").read()
    imports = re.findall(r"@import\s+url\(([^)]+)\)", txt)
    urls = re.findall(r"url\(([^)]+)\)", txt)
    rel_urls = sorted(set(u.strip("'\" ") for u in urls if not u.strip("'\" ").startswith(("http", "data:"))))
    print(f"--- {fn}: imports={imports}, relative_urls={rel_urls[:25]} (total {len(rel_urls)})")
