"""Dump readable text + images of posbank.com content pages into data/pages_en.json."""
import json
import os
import re

import requests
from bs4 import BeautifulSoup

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
PAGES = {
    "overview": "https://posbank.com/company/overview.php",
    "certificates": "https://posbank.com/company/certificates.php",
    "business": "https://posbank.com/company/business.php",
    "network": "https://posbank.com/company/network.php",
    "iot": "https://posbank.com/custom/iot.php",
    "oem": "https://posbank.com/custom/custom.php",
    "mdm": "https://posbank.com/custom/mdm.php",
    "support": "https://posbank.com/support/support.php",
    "faq": "https://posbank.com/support/faq.php?cate_no=1",
    "download": "https://posbank.com/support/download-list.php",
    "case": "https://posbank.com/marketing/case.php",
    "news": "https://posbank.com/marketing/news-list.php",
    "inquiry": "https://posbank.com/contact/inquiry-gen.php",
}
out = {}
S = requests.Session()
S.headers["User-Agent"] = "Mozilla/5.0 PosbankVN-builder"
for k, u in PAGES.items():
    r = S.get(u, timeout=40)
    r.encoding = "utf-8"
    open(os.path.join(ROOT, "data", "cache", f"page_{k}.html"), "w", encoding="utf-8").write(r.text)
    soup = BeautifulSoup(r.text, "lxml")
    c = soup.select_one("#contents") or soup.body
    for t in c.select("script,style,footer,noscript"):
        t.decompose()
    text = re.sub(r"\n\s*\n+", "\n", c.get_text("\n")).strip()
    imgs = [i.get("src") for i in c.select("img") if i.get("src")]
    out[k] = {"url": u, "text": text[:12000], "images": imgs}
    print(k, len(text), len(imgs))
json.dump(out, open(os.path.join(ROOT, "data", "pages_en.json"), "w", encoding="utf-8"), ensure_ascii=False, indent=1)
