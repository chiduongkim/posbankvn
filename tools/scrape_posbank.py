"""Scrape product catalogue from posbank.com (English) into data/products_en.json.

Usage: python tools/scrape_posbank.py
"""
import json
import os
import re
import sys
import time
from urllib.parse import urljoin

import requests
from bs4 import BeautifulSoup

BASE = "https://posbank.com/trans_hardware/"
ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
DATA = os.path.join(ROOT, "data")
CACHE = os.path.join(DATA, "cache")
os.makedirs(CACHE, exist_ok=True)

CATEGORIES = [
    ("pos", "POS", "product_pos.php"),
    ("all-in-one-pos", "All-in-one POS", "product_aiopos.php"),
    ("kiosk", "Kiosk", "product_kiosk.php"),
    ("panel-pc", "Panel PC", "product_panelbox.php"),
    ("kds", "KDS", "product_kds.php"),
    ("tablet", "Tablet", "product_paitab.php"),
    ("table-ordering", "Table Ordering", "product_tableorder.php"),
    ("box-pc", "Box PC", "product_boxpc.php"),
    ("pos-monitor", "POS Monitor", "product_posmonitor.php"),
    ("pos-printer", "POS Printer", "product_posprint.php"),
    ("linerless-printer", "Linerless Printer", "linerless-printer.php"),
    ("peripherals", "Peripherals", "product_peripherals.php"),
]

S = requests.Session()
S.headers["User-Agent"] = "Mozilla/5.0 (Windows NT 10.0; Win64; x64) PosbankVN-builder"


def get(url):
    fn = os.path.join(CACHE, re.sub(r"[^a-zA-Z0-9]+", "_", url)[-150:] + ".html")
    if os.path.exists(fn):
        return open(fn, encoding="utf-8").read()
    for attempt in range(3):
        try:
            r = S.get(url, timeout=40)
            r.encoding = "utf-8"
            open(fn, "w", encoding="utf-8").write(r.text)
            time.sleep(0.3)
            return r.text
        except Exception as e:  # noqa
            print("retry", url, e, file=sys.stderr)
            time.sleep(2)
    return ""


def txt(el):
    if el is None:
        return ""
    for br in el.find_all("br"):
        br.replace_with("\n")
    t = el.get_text(" ")
    t = re.sub(r"[ \t\r\f\v]+", " ", t)
    t = re.sub(r" *\n *", "\n", t)
    return t.strip()


def slug_from_url(u):
    return re.sub(r"\.php.*$", "", u.split("/")[-1])


CSS = None


def css_bg(classes):
    """Find background url for .fea-intro.<cls> in default.css."""
    global CSS
    if CSS is None:
        CSS = get("https://posbank.com/style/css/default.php")
    for c in classes:
        if c in ("fea-intro", "type01", "type02", "type03"):
            continue
        m = re.search(r"\.fea-intro\." + re.escape(c) + r"\s*\{[^}]*url\(([^)]+)\)", CSS)
        if m:
            return m.group(1).strip("'\" ")
    return ""


def parse_category(key, label, page):
    html = get(BASE + page + "?trans=eng")
    soup = BeautifulSoup(html, "lxml")
    wrap = soup.select_one(".all-list-wrap")
    fams = []
    if not wrap:
        return fams, html
    current_series = ""
    for el in wrap.children:
        if getattr(el, "name", None) is None:
            continue
        if "product_title" in (el.get("class") or []):
            current_series = txt(el)
            continue
        lis = el.select(":scope > li") if el.name == "ul" else []
        for li in lis:
            pic = li.select_one(".pic img")
            cont = li.select_one(".cont")
            if not cont:
                continue
            models = []
            for a in cont.select("ul li"):
                links = a.find_all("a")
                if not links:
                    continue
                href = links[0].get("href", "")
                models.append({"name": txt(links[0]), "url": urljoin(BASE, href.split("?")[0])})
            if not models:
                # family card that links directly to a product page
                outer = li.find("a", recursive=False)
                if outer and outer.get("href"):
                    models.append({"name": txt(cont.select_one(".tit")),
                                   "url": urljoin(BASE, outer["href"].split("?")[0])})
            # posbank.com bug: L8 card on the linerless page links to the A400 page
            for m in models:
                if m["name"] == "L8":
                    m["url"] = BASE + "linerless-l8.php"
            fams.append({
                "series": current_series,
                "image": pic.get("src") if pic else "",
                "cate": txt(cont.select_one(".cate")),
                "family": txt(cont.select_one(".tit")),
                "models": models,
            })
    return fams, html


def parse_product(url):
    html = get(url + "?trans=eng")
    soup = BeautifulSoup(html, "lxml")
    p = {"url": url, "slug": slug_from_url(url)}
    menu = soup.select_one(".pos-select-menu > a")
    p["series"] = txt(menu.select_one("strong")) if menu else ""
    p["name"] = txt(menu.select_one("span")) if menu else ""
    feat = soup.select_one("section#features") or soup
    intro = feat.select_one(".fea-intro")
    if intro:
        p["intro_title"] = txt(intro.select_one(".tit"))
        p["intro_desc"] = txt(intro.select_one(".desc"))
        p["hero"] = css_bg(intro.get("class") or [])
        btn = intro.select_one("button.datasheet")
        m = re.search(r"window\.open\('([^']+)'", btn.get("onclick", "")) if btn else None
        p["datasheet"] = m.group(1) if m else ""
    # icons
    vers = feat.select_one(".fea-versatile")
    p["icons_title"] = txt(vers.select_one(".tit")) if vers else ""
    p["icons"] = []
    if vers:
        for li in vers.select("ul li"):
            img = li.select_one(".ico img")
            p["icons"].append({"icon": img.get("src") if img else "", "label": txt(li.select_one(".sdesc"))})
    # generic feature blocks
    blocks = []
    for div in feat.find_all("div", recursive=False) if feat.name == "section" else []:
        cls = div.get("class") or []
        if not cls or cls[0] in ("fea-intro", "fea-versatile", "hw-spec-btn-box", "spec-rela", "fea-key"):
            continue
        if cls[0].startswith("spec") or cls[0].startswith("hw-"):
            continue
        b = {"type": cls[0]}
        b["cate"] = txt(div.select_one(".cate"))
        b["title"] = txt(div.select_one(".tit")) or txt(div.select_one(".stit"))
        etc = div.select_one(".etc")
        b["subtitle"] = txt(etc) if etc else ""
        d = div.select_one(".desc") or div.select_one(".sdesc")
        b["desc"] = txt(d)
        if not b["desc"]:
            lis = div.select(".rela > ul > li")
            if lis and not lis[0].select_one(".value"):
                b["desc"] = "\n".join(txt(x) for x in lis)
        b["stats"] = [{"value": txt(li.select_one(".value")), "key": txt(li.select_one(".key"))}
                      for li in div.select("li") if li.select_one(".value") and li.select_one(".key")]
        b["images"] = [{"src": im.get("src"), "caption": txt(im.find_parent("li").select_one(".txt")) if im.find_parent("li") else ""}
                       for im in div.select("img") if im.get("src")]
        bg = re.search(r"\." + re.escape(cls[0]) + r"\.(?:" + "|".join(re.escape(c) for c in cls[1:]) + r")\s*\{[^}]*url\(([^)]+)\)", CSS or "") if len(cls) > 1 else None
        b["bg"] = bg.group(1).strip("'\" ") if bg else ""
        if b["title"] or b["desc"]:
            blocks.append(b)
    p["blocks"] = blocks
    # key features
    p["key_features"] = []
    for k in feat.select(".fea-key .key-item"):
        img = k.select_one(".pic img")
        p["key_features"].append({
            "cate": txt(k.select_one(".cate")),
            "title": txt(k.select_one(".stit")),
            "desc": txt(k.select_one(".sdesc")),
            "image": img.get("src") if img else "",
        })
    # specs
    p["specs"] = []
    spec = soup.select_one("section#spec .spec-rela") or soup.select_one(".hw-spec-rela")
    if spec:
        dl = spec.select_one("dl")
        if dl:
            group = None
            for el in dl.children:
                if getattr(el, "name", None) == "dt":
                    group = {"group": txt(el), "rows": []}
                    p["specs"].append(group)
                elif getattr(el, "name", None) == "dd" and group is not None:
                    for li in el.select("li"):
                        k, v = li.select_one(".key"), li.select_one(".value")
                        if k is not None:
                            group["rows"].append({"key": txt(k), "value": txt(v)})
    # downloads
    p["downloads"] = []
    for tr in soup.select(".hw-datasheet tr"):
        a = tr.select_one("a.tit")
        if not a:
            continue
        btn = tr.select_one(".tbl-btn-wrap button")
        m = re.search(r"window\.open\('([^']*)'", btn.get("onclick", "")) if btn else None
        date = tr.select_one("li span")
        if m and m.group(1):
            p["downloads"].append({"title": txt(a), "date": txt(date), "url": m.group(1)})
    # fallback image for single pages
    og = soup.select_one('meta[property="og:image"]')
    p["og_image"] = og.get("content") if og else ""
    return p


def main():
    cats, models = [], {}
    for key, label, page in CATEGORIES:
        fams, html = parse_category(key, label, page)
        if not fams:
            # direct product page (e.g. linerless printer)
            fams = [{"series": label, "image": "", "cate": label, "family": label,
                     "models": [{"name": label, "url": BASE + page.replace(".php", "")}]}]
        cats.append({"key": key, "label": label, "families": fams})
        for f in fams:
            for m in f["models"]:
                u = m["url"].replace(".php", "")
                m["url"] = u
                rec = models.setdefault(u, {"name": m["name"], "categories": [], "family": f["family"],
                                            "family_image": f["image"], "cate": f["cate"], "series": f["series"]})
                if key not in rec["categories"]:
                    rec["categories"].append(key)
        print(key, len(fams), "families")
    products = []
    for u, rec in models.items():
        p = parse_product(u + ".php")
        p.update({k: v for k, v in rec.items() if k != "name"})
        p["name"] = p.get("name") or rec["name"]
        p["list_name"] = rec["name"]
        products.append(p)
        print("  ", p["slug"], "|", p["name"], "| specs:", sum(len(g["rows"]) for g in p["specs"]), "| kf:", len(p["key_features"]))
    json.dump({"categories": cats, "products": products}, open(os.path.join(DATA, "products_en.json"), "w", encoding="utf-8"),
              ensure_ascii=False, indent=1)
    print("total products", len(products))


if __name__ == "__main__":
    main()
