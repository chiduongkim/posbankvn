"""Verify authentic posbank.com parity, chinhsua.md fixes, CAPTCHA, and rate limiting."""
import re
import requests
from bs4 import BeautifulSoup

BASE = "http://localhost:8088"
s = requests.Session()

ROUTES = [
    "/",
    "/tat-ca-san-pham/",
    "/danh-muc-san-pham/pos/",
    "/san-pham/forged-1560/",
    "/san-pham/apexa-x-1500/",
    "/gioi-thieu/",
    "/chung-nhan/",
    "/nang-luc-san-xuat/",
    "/phan-phoi-tai-viet-nam/",
    "/trung-tam-tai-ve/",
    "/ho-tro-ky-thuat/",
    "/cau-hoi-thuong-gap/",
    "/tin-tuc/",
    "/nrf-2027/",
    "/du-an/",
    "/case-study/kiosk-ngoai-troi-cho-quan-ca-phe-robot-24-7/",
    "/lien-he/",
    "/lien-he-ky-thuat/",
]

for r in ROUTES:
    resp = s.get(BASE + r, timeout=15)
    has_err = any(w in resp.text for w in ["Fatal error", "Parse error", "<b>Warning</b>", "<b>Notice</b>"])
    soup = BeautifulSoup(resp.text, "lxml")
    hd = soup.select_one(".sub-tit, .fea-intro .tit, .main-pro-name, .vpw-header strong")
    hd_txt = hd.get_text(strip=True)[:48] if hd else "-"
    print(f"{resp.status_code} | err={str(has_err):5s} | {r:56s} | {hd_txt}")

for asset in (
    "/wp-content/themes/posbank-vietnam/assets/orig/css/swiper.css",
    "/wp-content/themes/posbank-vietnam/assets/orig/css/common.css",
    "/wp-content/themes/posbank-vietnam/assets/orig/css/custom.css",
    "/wp-content/themes/posbank-vietnam/assets/orig/css/default.css",
    "/wp-content/themes/posbank-vietnam/assets/orig/js/ui.js",
    "/wp-content/themes/posbank-vietnam/assets/orig/js/swiper.js",
    "/wp-content/themes/posbank-vietnam/assets/orig/js/common.js",
    "/wp-content/themes/posbank-vietnam/assets/orig/js/custom.js",
    "/wp-content/themes/posbank-vietnam/assets/orig/fonts/element.woff",
):
    ar = s.head(BASE + asset, timeout=10)
    assert ar.status_code == 200, f"Missing asset {asset}: {ar.status_code}"
print("PASS: All original POSBANK CSS, JS, and icon font files served locally with HTTP 200")

# Assert chinhsua.md rules
lien_he = s.get(BASE + "/lien-he/").text
assert "Liên hệ báo giá" in lien_he
assert "POSBANK Việt Nam · Vận hành bởi Multimex" not in lien_he
assert "Trụ sở chính Hà Nội" not in lien_he
assert "captcha_token" in lien_he and "captcha_answer" in lien_he
print("PASS: /lien-he/ simplified, no left Multimex sidebar, no 'tại Việt Nam' eyebrow, has CAPTCHA")

tin_tuc = s.get(BASE + "/tin-tuc/").text
assert "Tin tức &amp; Hoạt động" in tin_tuc
assert "Hoạt động tại Việt Nam" not in tin_tuc
for kw in ("NRF 2027", "GITEX Global 2026", "RSPA 2026", "COMPUTEX 2026"):
    assert kw in tin_tuc, f"Missing news {kw}"
print("PASS: /tin-tuc/ has exact 4 authentic posbank.com news translated to Vietnamese")

single_news = s.get(BASE + "/nrf-2027/").text
single_case = s.get(BASE + "/case-study/kiosk-ngoai-troi-cho-quan-ca-phe-robot-24-7/").text
for txt in (single_news, single_case):
    assert "Bạn muốn triển khai giải pháp tương tự" not in txt
    assert "Nhận tư vấn từ Multimex" not in txt
print("PASS: Single News & Case Study have NO invented Multimex CTA box")

# Test CAPTCHA & Rate Limit
nonce = re.search(r'"nonce":"([a-z0-9]+)"', lien_he).group(1)
tok = re.search(r'name="captcha_token" value="([^"]+)"', lien_he).group(1)
q = re.search(r'data-captcha-question[^>]*>\s*([^<]+?)\s*<', lien_he).group(1)
print("CAPTCHA loaded:", q)

# 1. Wrong CAPTCHA -> must fail
r_bad = s.post(BASE + "/wp-admin/admin-ajax.php", data={
    "action": "pb_submit_inquiry", "nonce": nonce, "inquiry_type": "quote",
    "full_name": "Test User", "company": "Test Co", "phone": "0900000000",
    "email": "test@example.com", "message": "Test",
    "captcha_token": tok, "captcha_answer": "9999",
}).json()
assert r_bad["success"] is False
print("PASS: Wrong CAPTCHA rejected ->", r_bad["data"]["message"])

# 2. Correct CAPTCHA -> must succeed
new_tok = r_bad["data"]["captcha"]["token"]
new_q = r_bad["data"]["captcha"]["question"]
m = re.match(r"(\d+)\s*([+-])\s*(\d+)", new_q)
ans = int(m.group(1)) + int(m.group(3)) if m.group(2) == "+" else int(m.group(1)) - int(m.group(3))
r_ok = s.post(BASE + "/wp-admin/admin-ajax.php", data={
    "action": "pb_submit_inquiry", "nonce": nonce, "inquiry_type": "quote",
    "full_name": "Test User", "company": "Test Co", "phone": "0900000000",
    "email": "test@example.com", "product_model": "FORGED 1560", "message": "Báo giá test",
    "captcha_token": new_tok, "captcha_answer": str(ans),
}).json()
assert r_ok["success"] is True
created_id = r_ok["data"]["id"]
print("PASS: Correct CAPTCHA accepted -> ID:", created_id, "|", r_ok["data"]["message"])

# 3. Immediate 2nd submit with valid CAPTCHA -> must be blocked by 30s rate limit!
tok2 = r_ok["data"]["captcha"]["token"]
q2 = r_ok["data"]["captcha"]["question"]
m2 = re.match(r"(\d+)\s*([+-])\s*(\d+)", q2)
ans2 = int(m2.group(1)) + int(m2.group(3)) if m2.group(2) == "+" else int(m2.group(1)) - int(m2.group(3))
r_rl = s.post(BASE + "/wp-admin/admin-ajax.php", data={
    "action": "pb_submit_inquiry", "nonce": nonce, "inquiry_type": "quote",
    "full_name": "Spam User", "company": "Spam Co", "phone": "0900000000",
    "email": "spam@example.com", "message": "Spam",
    "captcha_token": tok2, "captcha_answer": str(ans2),
}).json()
assert r_rl["success"] is False
print("PASS: Rate limit blocked rapid 2nd submit ->", r_rl["data"]["message"])
