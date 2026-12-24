"""Download all POSBANK + Multimex media assets locally into wordpress/wp-content/uploads/posbank
and write data/asset_map.json mapping remote URL -> relative path under /wp-content/uploads/posbank/...
"""
import concurrent.futures
import hashlib
import json
import os
import re
from urllib.parse import urlparse, unquote

import requests

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
DATA = os.path.join(ROOT, "data")
DEST_ROOT = os.path.join(ROOT, "wordpress", "wp-content", "uploads", "posbank")
os.makedirs(DEST_ROOT, exist_ok=True)

EXTRA_URLS = [
    # Brand logos & favicons
    "https://cdn.posbank.com/assets/image/etc/etc-logo.png",
    "https://cdn.posbank.com/assets/image/etc/etc-ci-logo-wh.png",
    "https://posbank.com/favicon/apple-touch-icon.png",
    "https://posbank.com/favicon/favicon-32x32.png",
    "https://posbank.com/favicon/favicon-16x16.png",
    "https://posbank.com/assets/image/common/og_img.png",
    # Header / Footer / Homepage UI icons & backgrounds
    "https://cdn.posbank.com/assets/image/ico/ico-mem-list01.png",
    "https://cdn.posbank.com/assets/image/ico/ico-mem-list03.png",
    "https://cdn.posbank.com/assets/image/ico/arrow-right-ico.png",
    "https://cdn.posbank.com/assets/image/ico/swiper-button-next.png",
    "https://cdn.posbank.com/assets/image/ico/swiper-button-prev.png",
    "https://cdn.posbank.com/assets/image/etc/etc-provider-bg.jpg",
    "https://cdn.posbank.com/assets/image/ico/kosdaq-ico.png",
    "https://cdn.posbank.com/assets/image/ico/peo-ico.png",
    "https://cdn.posbank.com/assets/image/ico/fac-ico.png",
    "https://cdn.posbank.com/assets/image/ico/ship_ico.png",
    "https://cdn.posbank.com/assets/image/ico/ico-ft-sns-list05.png",
    "https://cdn.posbank.com/assets/image/ico/ico-ft-sns-list06.png",
    "https://cdn.posbank.com/assets/image/ico/ico-ft-sns-list07.png",
    "https://cdn.posbank.com/assets/image/ico/ico-ft-sns-list08.png",
    "https://cdn.posbank.com/assets/image/ico/ico-hardware-list03.png",
    # Homepage banners & videos & featured product PNGs
    "https://cdn.posbank.com/uploads/home_short_POSBANK.mp4",
    "https://cdn.posbank.com/uploads/MAZIC_K-2150_cut.mp4",
    "https://cdn.posbank.com/uploads/bg-main-banner-kds-left.jpg",
    "https://cdn.posbank.com/uploads/main-kds-mo.jpg",
    "https://cdn.posbank.com/uploads/forged-3.png",
    "https://cdn.posbank.com/uploads/etc-slide-product-kds.png",
    "https://cdn.posbank.com/uploads/etc-product-pai2.png",
    # News thumbnails for reference / visual parity
    "https://cdn.posbank.com/uploads/news_th/Newsroom_NRF%202027.jpg",
    "https://cdn.posbank.com/uploads/news_th/Newsroom_GITEX%202026.jpg",
    "https://cdn.posbank.com/uploads/news_th/Newsroom_RSPA%202026.jpg",
    "https://cdn.posbank.com/uploads/news_th/newsroom_Computex2026.jpg",
    # Mobile category icons
    "https://cdn.posbank.com/assets/image/ico/ico-mob-hardware-list02.png",
    "https://cdn.posbank.com/assets/image/ico/ico-mob-hardware-list09.png",
    "https://cdn.posbank.com/assets/image/ico/ico-mob-hardware-list11.png",
    "https://cdn.posbank.com/assets/image/ico/ico-mob-hardware-list12.png",
    "https://cdn.posbank.com/assets/image/ico/ico-mob-hardware-list13.png",
    "https://cdn.posbank.com/assets/image/ico/ico-mob-hardware-list14.png",
    "https://cdn.posbank.com/assets/image/ico/ico-mob-hardware-list15.png",
    "https://cdn.posbank.com/assets/image/ico/ico-mob-hardware-list17.png",
    "https://cdn.posbank.com/assets/image/ico/ico-mob-hardware-list18.png",
    "https://cdn.posbank.com/assets/image/ico/ico-mob-hardware-list20.png",
    # Default backgrounds used in CSS
    "https://cdn.posbank.com/assets/image/bg/bg-fea-intro-bigpos.jpg",
    "https://cdn.posbank.com/assets/image/bg/bg-fea-performence-bigpos2700.jpg",
    # Multimex official logo & favicon
    "https://multimex.com.vn/datafiles/25125/upload/images/Customer/Logo%20Multimex%20new.png",
    "https://multimex.com.vn/datafiles/25125/upload/images/Customer/Website%20Favicon.png",
]


def collect_urls():
    urls = set(EXTRA_URLS)
    # Homepage raw HTML product slides
    home_cache = r"C:\Users\GIGABYTE\.gemini\antigravity\brain\a48eda17-78ea-4805-8075-c44cdbbb4114\scratch\home.html"
    if os.path.exists(home_cache):
        h = open(home_cache, encoding="utf-8", errors="ignore").read()
        for m in re.findall(r'https://cdn\.posbank\.com/[^"\')\s>]+', h):
            urls.add(m)

    prod_path = os.path.join(DATA, "products_en.json")
    if os.path.exists(prod_path):
        d = json.load(open(prod_path, encoding="utf-8"))
        for c in d["categories"]:
            for f in c["families"]:
                if f.get("image"):
                    urls.add(f["image"])
        for p in d["products"]:
            for k in ("hero", "family_image", "og_image"):
                if p.get(k):
                    urls.add(p[k])
            for ic in p.get("icons", []):
                if ic.get("icon"):
                    urls.add(ic["icon"])
            for b in p.get("blocks", []):
                if b.get("bg"):
                    urls.add(b["bg"])
                for im in b.get("images", []):
                    if im.get("src"):
                        urls.add(im["src"])
            for kf in p.get("key_features", []):
                if kf.get("image"):
                    urls.add(kf["image"])

    pages_path = os.path.join(DATA, "pages_en.json")
    if os.path.exists(pages_path):
        d = json.load(open(pages_path, encoding="utf-8"))
        for pg in d.values():
            for im in pg.get("images", []):
                if im:
                    urls.add(im)

    cleaned = []
    for u in sorted(urls):
        u = u.strip()
        if not u:
            continue
        if u.startswith("//"):
            u = "https:" + u
        elif u.startswith("/"):
            u = "https://posbank.com" + u
        if u.startswith("http"):
            cleaned.append(u)
    return sorted(set(cleaned))


def local_rel_for(url: str) -> str:
    parsed = urlparse(url)
    raw_path = unquote(parsed.path)
    base = os.path.basename(raw_path) or "asset"
    name, ext = os.path.splitext(base)
    safe_name = re.sub(r"[^a-zA-Z0-9._-]+", "-", name).strip("-") or "img"
    safe_ext = re.sub(r"[^a-zA-Z0-9.]+", "", ext.lower())[:8] or ".bin"
    # Group into subfolders
    if "multimex" in parsed.netloc:
        sub = "multimex"
    elif "/ico/" in raw_path:
        sub = "icons"
    elif "/bg/" in raw_path:
        sub = "backgrounds"
    elif "/cert/" in raw_path:
        sub = "certificates"
    elif "/case_study/" in raw_path or "/news_th/" in raw_path:
        sub = "marketing"
    elif safe_ext == ".mp4":
        sub = "videos"
    else:
        sub = "products"
    short_hash = hashlib.md5(url.encode("utf-8")).hexdigest()[:6]
    fname = f"{safe_name[:60]}-{short_hash}{safe_ext}"
    return f"{sub}/{fname}"


def download_one(url: str):
    rel = local_rel_for(url)
    dest = os.path.join(DEST_ROOT, *rel.split("/"))
    os.makedirs(os.path.dirname(dest), exist_ok=True)
    if os.path.exists(dest) and os.path.getsize(dest) > 64:
        return url, "/wp-content/uploads/posbank/" + rel, "cached"
    for _ in range(3):
        try:
            r = requests.get(
                url,
                headers={"User-Agent": "Mozilla/5.0 PosbankVN-builder"},
                timeout=45,
                stream=True,
            )
            if r.status_code == 200:
                with open(dest, "wb") as f:
                    for ch in r.iter_content(65536):
                        if ch:
                            f.write(ch)
                if os.path.getsize(dest) > 0:
                    return url, "/wp-content/uploads/posbank/" + rel, "ok"
            else:
                return url, url, f"http_{r.status_code}"
        except Exception as e:
            err = str(e)
    return url, url, "err"


def main():
    urls = collect_urls()
    print(f"Total unique asset URLs collected: {len(urls)}")
    mapping = {}
    stats = {}
    with concurrent.futures.ThreadPoolExecutor(max_workers=16) as ex:
        for url, local_url, st in ex.map(download_one, urls):
            mapping[url] = local_url
            stats[st] = stats.get(st, 0) + 1
    out_file = os.path.join(DATA, "asset_map.json")
    json.dump(mapping, open(out_file, "w", encoding="utf-8"), ensure_ascii=False, indent=1)
    print("Download stats:", stats)


if __name__ == "__main__":
    main()
