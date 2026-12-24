"""Inspect original posbank.com CSS, JS, and HTML templates across cached pages."""
import glob
import os
from bs4 import BeautifulSoup

SCRATCH = r"C:\Users\GIGABYTE\.gemini\antigravity\brain\a48eda17-78ea-4805-8075-c44cdbbb4114\scratch"
CACHE = r"C:\Users\GIGABYTE\posbank-test\data\cache"

for label, path in [
    ("HOME", os.path.join(SCRATCH, "home.html")),
    ("APEXA-X", os.path.join(SCRATCH, "pages", "apexa-x.html")),
    ("INQUIRY", os.path.join(CACHE, "page_inquiry.html")),
    ("NEWS", os.path.join(CACHE, "page_news.html")),
    ("CASE", os.path.join(CACHE, "page_case.html")),
]:
    h = open(path, encoding="utf-8").read()
    s = BeautifulSoup(h, "lxml")
    print(f"=== {label} ===")
    print("  CSS links:", [l.get("href") for l in s.select("link[rel=stylesheet]")])
    print("  Inline <style>:", [len(st.string or "") for st in s.find_all("style")])
    print("  JS srcs:", [sc.get("src") for sc in s.find_all("script") if sc.get("src")])

print("\n=== SUBPAGE #contents TOP SECTIONS ===")
for p in sorted(glob.glob(os.path.join(CACHE, "page_*.html"))):
    s = BeautifulSoup(open(p, encoding="utf-8").read(), "lxml")
    c = s.select_one("#contents")
    secs = [(el.name, el.get("class")) for el in (c.find_all(recursive=False) if c else [])]
    print(" ", os.path.basename(p), "->", secs)
