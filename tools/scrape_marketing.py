"""Scrape REAL Newsroom articles and Case Studies (list + full detail pages) from posbank.com."""
import json
import os
import re
from urllib.parse import urljoin

import requests
from bs4 import BeautifulSoup

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
DATA = os.path.join(ROOT, "data")

S = requests.Session()
S.headers["User-Agent"] = "Mozilla/5.0 (Windows NT 10.0; Win64; x64) PosbankVN-sync"


def fetch(url):
    r = S.get(url, timeout=30)
    r.encoding = "utf-8"
    return r.text


def clean_html(el):
    if not el:
        return "", []
    imgs = []
    for t in el.select("script,style,iframe"):
        t.decompose()
    for im in el.select("img"):
        src = im.get("src", "").strip()
        if src:
            full = urljoin("https://posbank.com/", src)
            imgs.append(full)
            im["src"] = full
    # keep clean paragraphs / images / headings / lists
    text = re.sub(r"\s+", " ", el.get_text("\n")).strip()
    return str(el), imgs, text


def scrape_news():
    base = "https://posbank.com/marketing/news-list.php"
    html = fetch(base)
    soup = BeautifulSoup(html, "lxml")
    items = []
    seen = set()
    for li in soup.select(".news-list-wrap > ul > li"):
        a = li.select_one(".tit a") or li.select_one(".pic a")
        if not a:
            continue
        href = a.get("href", "").strip()
        full_url = urljoin(base, href)
        if full_url in seen:
            continue
        seen.add(full_url)
        img_el = li.select_one(".pic img")
        thumb = urljoin("https://posbank.com/", img_el["src"]) if img_el and img_el.get("src") else ""
        title = a.get_text(" ", strip=True)
        desc_el = li.select_one(".desc")
        excerpt = desc_el.get_text(" ", strip=True) if desc_el else ""
        date_el = li.select_one(".date") or li.select_one(".etc span")
        date = date_el.get_text(" ", strip=True) if date_el else ""

        # Fetch detail page
        dhtml = fetch(full_url)
        dsoup = BeautifulSoup(dhtml, "lxml")
        view = (
            dsoup.select_one(".board-view-cont")
            or dsoup.select_one(".news-view-cont")
            or dsoup.select_one(".view-cont")
            or dsoup.select_one(".board-view")
            or dsoup.select_one("#contents")
        )
        detail_imgs = []
        detail_text = ""
        if view:
            for t in view.select("script,style,header,footer,.btn-wrap,.view-nav"):
                t.decompose()
            for im in view.select("img"):
                src = im.get("src", "").strip()
                if src:
                    detail_imgs.append(urljoin("https://posbank.com/", src))
            detail_text = re.sub(r"\n\s*\n+", "\n", view.get_text("\n")).strip()
        m_no = re.search(r"no=(\d+)", full_url)
        no = m_no.group(1) if m_no else str(len(items) + 1)
        items.append({
            "no": no,
            "url": full_url,
            "title": title,
            "date": date,
            "thumb": thumb,
            "excerpt": excerpt,
            "detail_text": detail_text[:6000],
            "detail_imgs": detail_imgs,
        })
        print("NEWS", no, "|", title[:50], "| imgs:", len(detail_imgs))
        if len(items) >= 9:
            break
    return items


def scrape_cases():
    base = "https://posbank.com/marketing/case.php"
    html = fetch(base)
    soup = BeautifulSoup(html, "lxml")
    items = []
    seen = set()
    # find links to case-view or similar
    for li in soup.select(".case-list-wrap li, .news-list-wrap li, #contents ul > li"):
        a = li.select_one("a[href*='case']") or li.select_one(".tit a") or li.select_one("a[href*='view']")
        btn = li.select_one("button[onclick]")
        href = ""
        if a and a.get("href") and "javascript" not in a.get("href"):
            href = a["href"]
        elif btn:
            m = re.search(r"location\.href\s*=\s*['\"]([^'\"]+)['\"]", btn.get("onclick", ""))
            if m:
                href = m.group(1)
        if not href or ("case" not in href and "view" not in href):
            continue
        full_url = urljoin(base, href)
        if full_url in seen:
            continue
        seen.add(full_url)
        img_el = li.select_one("img")
        thumb = urljoin("https://posbank.com/", img_el["src"]) if img_el and img_el.get("src") else ""
        tit_el = li.select_one(".tit") or a
        title = tit_el.get_text(" ", strip=True) if tit_el else ""
        desc_el = li.select_one(".desc") or li.select_one(".cont")
        excerpt = desc_el.get_text(" ", strip=True) if desc_el else ""
        date_el = li.select_one(".date") or li.select_one(".etc span")
        date = date_el.get_text(" ", strip=True) if date_el else ""

        dhtml = fetch(full_url)
        dsoup = BeautifulSoup(dhtml, "lxml")
        view = (
            dsoup.select_one(".board-view-cont")
            or dsoup.select_one(".case-view-cont")
            or dsoup.select_one(".view-cont")
            or dsoup.select_one(".board-view")
            or dsoup.select_one("#contents")
        )
        detail_imgs = []
        detail_text = ""
        if view:
            for t in view.select("script,style,header,footer,.btn-wrap,.view-nav"):
                t.decompose()
            for im in view.select("img"):
                src = im.get("src", "").strip()
                if src:
                    detail_imgs.append(urljoin("https://posbank.com/", src))
            detail_text = re.sub(r"\n\s*\n+", "\n", view.get_text("\n")).strip()
        m_no = re.search(r"no=(\d+)", full_url)
        no = m_no.group(1) if m_no else str(len(items) + 1)
        items.append({
            "no": no,
            "url": full_url,
            "title": title,
            "date": date,
            "thumb": thumb,
            "excerpt": excerpt,
            "detail_text": detail_text[:6000],
            "detail_imgs": detail_imgs,
        })
        print("CASE", no, "|", title[:50], "| imgs:", len(detail_imgs))
        if len(items) >= 6:
            break
    return items


def main():
    news = scrape_news()
    cases = scrape_cases()
    out = {"news": news, "cases": cases}
    json.dump(out, open(os.path.join(DATA, "marketing_en.json"), "w", encoding="utf-8"), ensure_ascii=False, indent=1)
    print("Saved marketing_en.json:", len(news), "news,", len(cases), "cases")


if __name__ == "__main__":
    main()
