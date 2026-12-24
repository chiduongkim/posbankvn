#!/usr/bin/env python3
"""
Export the live local WordPress POSBANK Vietnam site (http://127.0.0.1:8088)
into a self-contained static website in ./docs/ ready for GitHub Pages
(works at both root '/' and any project subpath '/<repo-name>/').
"""

import json
import os
import posixpath
import re
import shutil
import sys
import urllib.parse
from collections import deque
from pathlib import Path

import requests
from bs4 import BeautifulSoup

ROOT = Path(__file__).resolve().parent.parent
WP_DIR = ROOT / "wordpress"
DOCS_DIR = ROOT / "docs"
BASE_URL = "http://127.0.0.1:8088"
LOCAL_HOSTS = {"localhost:8088", "127.0.0.1:8088", "localhost", "127.0.0.1"}

SEED_PATHS = [
    "/",
    "/tat-ca-san-pham/",
    "/tin-tuc/",
    "/du-an/",
    "/gioi-thieu/",
    "/chung-nhan/",
    "/nang-luc-san-xuat/",
    "/phan-phoi-tai-viet-nam/",
    "/giai-phap-iot/",
    "/oem-odm/",
    "/giai-phap-mdm/",
    "/trung-tam-tai-ve/",
    "/ho-tro-ky-thuat/",
    "/cau-hoi-thuong-gap/",
    "/lien-he/",
    "/lien-he-ky-thuat/",
]

SKIP_PREFIXES = (
    "/wp-admin",
    "/wp-login",
    "/wp-json",
    "/xmlrpc.php",
    "/wp-cron.php",
    "/feed",
    "/comments/feed",
)

ASSET_EXTS = {
    ".png", ".jpg", ".jpeg", ".gif", ".webp", ".svg", ".ico",
    ".css", ".js", ".map",
    ".woff", ".woff2", ".ttf", ".eot", ".otf",
    ".mp4", ".webm", ".ogg", ".mov",
    ".pdf", ".zip",
}

UNWANTED_LINK_RELS = {
    "pingback", "EditURI", "wlwmanifest", "https://api.w.org/",
    "alternate", "shortlink", "oembed", "canonical", "prev", "next",
}

STATIC_DEMO_JS = r"""(function ($) {
  'use strict';

  function normalizeVN(str) {
    return (str || '')
      .toString()
      .normalize('NFD')
      .replace(/[\u0300-\u036f]/g, '')
      .replace(/đ/g, 'd')
      .replace(/Đ/g, 'D')
      .toLowerCase()
      .trim();
  }

  function makeMathCaptcha() {
    var a = Math.floor(Math.random() * 14) + 2;
    var b = Math.floor(Math.random() * 9) + 1;
    var op = Math.random() < 0.5 ? '+' : '-';
    if (op === '-' && a < b) {
      var tmp = a; a = b; b = tmp;
    }
    return {
      question: a + ' ' + op + ' ' + b + ' = ?',
      answer: String(op === '+' ? (a + b) : (a - b))
    };
  }

  function initStaticCaptcha($form) {
    var cap = makeMathCaptcha();
    $form.data('pbStaticAnswer', cap.answer);
    $form.find('[data-captcha-question]').text(cap.question);
    $form.find('input[name="captcha_answer"]').val('');
  }

  $(document).ready(function () {
    // 1. Admin login notice on static demo
    $(document).on('click', '[data-static-admin="1"]', function (e) {
      e.preventDefault();
      alert('Trang quản trị (WP Admin) chỉ hoạt động trên bản WordPress chạy PHP/MySQL, không khả dụng trên bản xem trước tĩnh GitHub Pages.');
    });

    // 2. Replace AJAX CAPTCHA & inquiry form submit with client-side demo handling
    $('form.pb-ajax-inquiry').each(function () {
      var $form = $(this);
      initStaticCaptcha($form);

      $form.find('[data-refresh-captcha]').off('click').on('click', function (e) {
        e.preventDefault();
        e.stopImmediatePropagation();
        initStaticCaptcha($form);
      });

      $form.off('submit').on('submit', function (e) {
        e.preventDefault();
        e.stopImmediatePropagation();

        var $alert = $form.find('.pb-form-alert');
        var expected = String($form.data('pbStaticAnswer') || '');
        var entered = $.trim($form.find('input[name="captcha_answer"]').val() || '');

        if (!entered || entered !== expected) {
          $alert
            .attr('class', 'pb-form-alert error')
            .text('Mã xác nhận (CAPTCHA) chưa đúng. Vui lòng nhập lại.');
          initStaticCaptcha($form);
          return;
        }

        $alert
          .attr('class', 'pb-form-alert success')
          .text('Bản demo tĩnh (GitHub Pages): Biểu mẫu hợp lệ! Trên website chính thức, yêu cầu sẽ được lưu vào hệ thống CRM và gửi email trực tiếp tới Multimex Việt Nam.');
        $form[0].reset();
        initStaticCaptcha($form);
      });
    });

    // 3. Newsletter demo submit
    $('#subscribeBtn').off('click').on('click', function (e) {
      e.preventDefault();
      e.stopImmediatePropagation();
      var email = $.trim($('#subscribeEmail').val() || '');
      if (!email || email.indexOf('@') === -1) {
        alert('Vui lòng nhập địa chỉ Email hợp lệ.');
        return;
      }
      alert('Bản demo tĩnh (GitHub Pages): Đã ghi nhận email ' + email + '. Trên website chính thức, thông tin sẽ được lưu vào danh sách bản tin Multimex Việt Nam.');
      $('#subscribeEmail').val('');
    });

    // 4. Certificates ?no=2 support on static page
    var params = new URLSearchParams(window.location.search);
    if (params.get('no') === '2' && $('#page-tab02').length) {
      $('.page-tabs a').removeClass('on');
      $('.page-tabs a[data-id="page-tab02"]').addClass('on');
      $('.page-area').removeClass('on');
      $('#page-tab02').addClass('on');
    }

    // 5. Static client-side Search page renderer
    var $searchRoot = $('#pb-static-search-results');
    if ($searchRoot.length) {
      var q = $.trim(params.get('s') || '');
      document.title = (q ? ('Tìm kiếm: “' + q + '” – ') : 'Tìm kiếm – ') + 'POSBANK Việt Nam';
      $('#pb-static-search-title').text(q ? ('Tìm kiếm: “' + q + '”') : 'Tìm kiếm sản phẩm POSBANK');
      $('input[name="s"]').val(q);

      var indexUrl = $searchRoot.attr('data-index-url') || '../search-index.json';
      var basePrefix = $searchRoot.attr('data-base-prefix') || '../';

      fetch(indexUrl)
        .then(function (r) { return r.json(); })
        .then(function (items) {
          var qNorm = normalizeVN(q);
          var terms = qNorm ? qNorm.split(/\s+/).filter(Boolean) : [];
          var matched = items.filter(function (it) {
            if (!terms.length) return it.type === 'product';
            var hay = normalizeVN(it.title + ' ' + it.desc + ' ' + it.url + ' ' + it.type);
            return terms.every(function (t) { return hay.indexOf(t) !== -1; });
          });

          $('#pb-static-search-count').text('Tìm thấy ' + matched.length + ' kết quả phù hợp.');

          if (!matched.length) {
            $searchRoot.html('<p class="pb-dl-empty">Không tìm thấy kết quả phù hợp với từ khóa “' + $('<div/>').text(q).html() + '”. Vui lòng thử lại với tên dòng sản phẩm như APEXA, FORGED, MAZIC, KDS, BIGPOS…</p>');
            return;
          }

          var $ul = $('<ul/>');
          matched.forEach(function (it) {
            var href = basePrefix + it.url;
            var imgSrc = it.image ? (basePrefix + it.image) : '';
            var $li = $('<li/>');
            var $pic = $('<div class="pic"/>').append(
              $('<a/>').attr('href', href).append(
                imgSrc ? $('<img/>').attr({ src: imgSrc, alt: it.title, loading: 'lazy' }) : ''
              )
            );
            var $cont = $('<div class="cont"/>').append(
              $('<div class="tit"/>').append($('<a/>').attr('href', href).text(it.title)),
              $('<div class="desc"/>').text(it.desc || ''),
              $('<div class="etc"/>').append(
                $('<button type="button"/>').attr('data-href', href).text('Xem thêm')
              )
            );
            $li.append($pic, $cont);
            $ul.append($li);
          });
          $searchRoot.empty().append($ul);
        })
        .catch(function () {
          $('#pb-static-search-count').text('Không thể tải dữ liệu tìm kiếm.');
        });
    }
  });
})(jQuery);
"""


def normalize_internal_url(raw: str):
    """
    If `raw` points to our local WordPress site (absolute local URL or root-relative '/...'),
    return (path, query, fragment). Otherwise return None.
    """
    if not raw:
        return None
    s = raw.strip()
    if not s or s.startswith(("#", "javascript:", "mailto:", "tel:", "data:")):
        return None
    if s.startswith("//"):
        return None

    parsed = urllib.parse.urlsplit(s)
    if parsed.scheme in ("http", "https"):
        if parsed.netloc.lower() not in LOCAL_HOSTS:
            return None
        path = parsed.path or "/"
        return (path, parsed.query, parsed.fragment)
    if parsed.scheme:
        return None
    if s.startswith("/"):
        return (parsed.path or "/", parsed.query, parsed.fragment)
    return None


def is_asset_path(path: str) -> bool:
    if path.startswith(("/wp-content/", "/wp-includes/")):
        return True
    ext = posixpath.splitext(path)[1].lower()
    return ext in ASSET_EXTS


def route_to_output_rel(path: str) -> str:
    """Convert a WP route like '/san-pham/forged-1560/' to 'san-pham/forged-1560/index.html'."""
    clean = urllib.parse.unquote(path).strip("/")
    if not clean:
        return "index.html"
    if clean.endswith(".html"):
        return clean
    return f"{clean}/index.html"


def prefix_for_depth(output_rel: str) -> str:
    depth = output_rel.count("/")
    return "../" * depth


def copy_wp_asset(url_path: str, copied_assets: set, missing_assets: set) -> None:
    rel = urllib.parse.unquote(url_path).lstrip("/")
    if not rel or rel in copied_assets:
        return
    src = WP_DIR / Path(rel)
    if not src.is_file():
        missing_assets.add(url_path)
        return
    dst = DOCS_DIR / Path(rel)
    dst.parent.mkdir(parents=True, exist_ok=True)
    shutil.copy2(src, dst)
    copied_assets.add(rel)


def copy_css_referenced_assets(css_rel: str, copied_assets: set, missing_assets: set) -> None:
    """Parse a copied CSS file in DOCS_DIR and copy all url(...) assets it references."""
    css_file = DOCS_DIR / Path(css_rel)
    if not css_file.is_file():
        return
    text = css_file.read_text(encoding="utf-8", errors="ignore")
    css_dir_posix = posixpath.dirname("/" + css_rel.replace("\\", "/"))
    changed = False

    def repl(match):
        nonlocal changed
        raw_u = match.group(1).strip().strip("'\"")
        if not raw_u or raw_u.startswith(("data:", "http://", "https://", "//", "#")):
            return match.group(0)
        # Split off ?query or #hash
        base_u = re.split(r"[?#]", raw_u, maxsplit=1)[0]
        if not base_u:
            return match.group(0)
        if base_u.startswith("/"):
            resolved = posixpath.normpath(base_u)
            # Rewrite root-relative CSS url to relative path so subpaths work on GitHub Pages
            rel_from_css = posixpath.relpath(resolved, css_dir_posix)
            suffix = raw_u[len(base_u):]
            copy_wp_asset(resolved, copied_assets, missing_assets)
            changed = True
            return f"url({rel_from_css}{suffix})"
        else:
            resolved = posixpath.normpath(posixpath.join(css_dir_posix, base_u))
            if resolved.startswith(("/wp-content/", "/wp-includes/")):
                copy_wp_asset(resolved, copied_assets, missing_assets)
            return match.group(0)

    new_text = re.sub(r"url\(\s*([^)]+?)\s*\)", repl, text)
    if changed:
        css_file.write_text(new_text, encoding="utf-8")


def rewrite_url_for_page(raw: str, prefix: str, copied_assets: set, missing_assets: set, queue: deque, seen_routes: set):
    norm = normalize_internal_url(raw)
    if norm is None:
        return raw, False
    path, query, frag = norm

    # Handle WP admin links gracefully
    if path.startswith("/wp-admin") or path.startswith("/wp-login"):
        return "javascript:void(0)", True

    # Handle WordPress search links /?s=...
    qs = urllib.parse.parse_qs(query)
    if path in ("", "/") and "s" in qs:
        new_q = urllib.parse.urlencode({"s": qs["s"][0]})
        return f"{prefix}search/?{new_q}", False

    # Handle static assets
    if is_asset_path(path):
        copy_wp_asset(path, copied_assets, missing_assets)
        rel = path.lstrip("/")
        out = f"{prefix}{rel}"
        if query:
            out += f"?{query}"
        if frag:
            out += f"#{frag}"
        return out, False

    # Skip non-HTML WP endpoints
    if any(path.startswith(p) for p in SKIP_PREFIXES):
        return raw, False

    # Normalize trailing slash for page routes
    norm_route = "/" if path in ("", "/") else ("/" + path.strip("/") + "/")
    if norm_route not in seen_routes:
        seen_routes.add(norm_route)
        queue.append(norm_route)

    if norm_route == "/":
        out = prefix if prefix else "./"
    else:
        out = f"{prefix}{norm_route.lstrip('/')}"
    if query:
        out += f"?{query}"
    if frag:
        out += f"#{frag}"
    return out, False


def process_html(html: str, output_rel: str, copied_assets: set, missing_assets: set, queue: deque, seen_routes: set, is_search_template: bool = False) -> tuple[str, dict]:
    soup = BeautifulSoup(html, "html.parser")
    prefix = prefix_for_depth(output_rel)

    # Remove WP API / RSD / pingback / oEmbed / canonical links that point to localhost
    for link in list(soup.find_all("link")):
        rels = set(link.get("rel") or [])
        if rels & UNWANTED_LINK_RELS:
            link.decompose()

    # Remove emoji inline script & wp-embed / speculative rules if pointing to localhost
    for script in list(soup.find_all("script")):
        sid = script.get("id") or ""
        if sid == "pb-main-js-extra":
            script.string = (
                f'var POSBANK_VN = {{"ajaxUrl":"","nonce":"","homeUrl":"{prefix or "./"}",'
                f'"searchUrl":"{prefix}search/?s=","staticDemo":true}};'
            )
        elif sid == "wp-emoji-settings" or (script.string and ("wp-emoji-release" in script.string or "wp-emoji-loader" in script.string)):
            script.decompose()

    # Rewrite attributes across tags
    url_attrs = ["href", "src", "data-pc", "data-mobile", "data-tablet", "data-href", "data-open-url"]
    for tag in soup.find_all(True):
        for attr in url_attrs:
            val = tag.get(attr)
            if not val or not isinstance(val, str):
                continue
            new_val, is_admin = rewrite_url_for_page(val, prefix, copied_assets, missing_assets, queue, seen_routes)
            tag[attr] = new_val
            if is_admin:
                tag["data-static-admin"] = "1"

        # Rewrite search form action
        if tag.name == "form" and tag.get("role") == "search":
            tag["action"] = f"{prefix}search/"

        # Rewrite inline style url(...)
        style = tag.get("style")
        if style and "url(" in style:
            def style_repl(m):
                u = m.group(1).strip().strip("'\"")
                nu, _ = rewrite_url_for_page(u, prefix, copied_assets, missing_assets, queue, seen_routes)
                return f"url({nu})"
            tag["style"] = re.sub(r"url\(\s*([^)]+?)\s*\)", style_repl, style)

    # For search template page, replace search results container with dynamic JS mount point
    if is_search_template:
        sub_tit = soup.select_one("section.sub-header .sub-tit")
        if sub_tit:
            sub_tit["id"] = "pb-static-search-title"
            sub_tit.string = "Tìm kiếm sản phẩm POSBANK"
        sub_desc = soup.select_one("section.sub-header .sub-desc")
        if sub_desc:
            sub_desc["id"] = "pb-static-search-count"
            sub_desc.string = "Đang tải kết quả tìm kiếm..."
        wrap = soup.select_one(".news-list-wrap")
        if wrap:
            wrap["id"] = "pb-static-search-results"
            wrap["data-index-url"] = f"{prefix}search-index.json"
            wrap["data-base-prefix"] = prefix
            wrap.clear()

    # Inject static-demo.js right before </body>
    body = soup.find("body")
    if body:
        demo_tag = soup.new_tag("script", src=f"{prefix}static-demo.js")
        body.append(demo_tag)

    # Extract metadata for search index
    title_el = soup.select_one(".fea-intro .tit, .vpw-header strong, section.sub-header .sub-tit, section.cs-header-01 .cs-tit, title")
    desc_el = soup.select_one(".fea-intro .desc, .vpw-cont p, section.sub-header .sub-desc, section.cs-header-01 .cs-desc")
    meta = {
        "title": title_el.get_text(" ", strip=True) if title_el else "",
        "desc": " ".join(desc_el.get_text(" ", strip=True).split())[:220] if desc_el else "",
    }
    return str(soup), meta


def build_search_image_map(session: requests.Session) -> dict:
    """Grab card thumbnails from /tat-ca-san-pham/, /tin-tuc/, /du-an/ for rich search cards."""
    img_map = {}
    for listing in ["/tat-ca-san-pham/", "/tin-tuc/", "/du-an/"]:
        r = session.get(BASE_URL + listing, timeout=20)
        if r.status_code != 200:
            continue
        soup = BeautifulSoup(r.text, "html.parser")
        # Product cards: each card has .pic img and model links
        for li in soup.select(".all-list-wrap li"):
            img = li.select_one(".pic img")
            if not img or not img.get("src"):
                continue
            norm_img = normalize_internal_url(img["src"])
            if not norm_img:
                continue
            img_rel = norm_img[0].lstrip("/")
            for a in li.select("a[href]"):
                n = normalize_internal_url(a["href"])
                if n and n[0].startswith("/san-pham/"):
                    img_map[n[0].strip("/") + "/"] = img_rel
        # News & case cards
        for li in soup.select(".news-list-wrap li, .case-list-wrap li"):
            a = li.select_one(".tit a[href]")
            img = li.select_one(".pic img")
            if a and img and img.get("src"):
                na = normalize_internal_url(a["href"])
                ni = normalize_internal_url(img["src"])
                if na and ni:
                    img_map[na[0].strip("/") + "/"] = ni[0].lstrip("/")
    return img_map


def main():
    session = requests.Session()
    try:
        ping = session.get(BASE_URL + "/", timeout=10)
        if ping.status_code != 200:
            print(f"ERROR: Local WordPress returned HTTP {ping.status_code}", file=sys.stderr)
            sys.exit(1)
    except Exception as exc:
        print(f"ERROR: Cannot reach {BASE_URL} ({exc}). Start MariaDB + PHP server first.", file=sys.stderr)
        sys.exit(1)

    if DOCS_DIR.exists():
        shutil.rmtree(DOCS_DIR)
    DOCS_DIR.mkdir(parents=True, exist_ok=True)
    (DOCS_DIR / ".nojekyll").write_text("", encoding="utf-8")
    (DOCS_DIR / "static-demo.js").write_text(STATIC_DEMO_JS, encoding="utf-8")

    copied_assets: set[str] = set()
    missing_assets: set[str] = set()
    seen_routes: set[str] = set(SEED_PATHS)
    queue: deque[str] = deque(SEED_PATHS)
    search_items: list[dict] = []
    img_map = build_search_image_map(session)
    exported_pages = 0

    while queue:
        route = queue.popleft()
        url = BASE_URL + route
        resp = session.get(url, timeout=25)
        if resp.status_code != 200:
            print(f"  WARN: {route} -> HTTP {resp.status_code}")
            continue
        ctype = resp.headers.get("Content-Type", "")
        if "text/html" not in ctype:
            continue

        out_rel = route_to_output_rel(route)
        rewritten_html, meta = process_html(
            resp.text, out_rel, copied_assets, missing_assets, queue, seen_routes
        )

        out_path = DOCS_DIR / Path(out_rel)
        out_path.parent.mkdir(parents=True, exist_ok=True)
        out_path.write_text(rewritten_html, encoding="utf-8")
        exported_pages += 1

        # Add to static search index
        clean_url = "" if route == "/" else route.lstrip("/")
        if clean_url.startswith("san-pham/"):
            item_type = "product"
        elif clean_url.startswith("case-study/"):
            item_type = "case"
        elif re.match(r"^\d{4}/\d{2}/", clean_url) or clean_url in (
            "nrf-2027/", "gitex-global-2026/", "rspa-2026/", "computex-2026/"
        ):
            item_type = "news"
        elif clean_url and not clean_url.startswith(("danh-muc-san-pham/", "dong-san-pham/")):
            item_type = "page"
        else:
            item_type = ""

        if item_type and meta["title"]:
            search_items.append({
                "title": meta["title"],
                "url": clean_url,
                "type": item_type,
                "desc": meta["desc"],
                "image": img_map.get(clean_url, ""),
            })

    # Export static 404.html
    r404 = session.get(BASE_URL + "/trang-khong-ton-tai-404-static/", timeout=15)
    html_404, _ = process_html(
        r404.text, "404.html", copied_assets, missing_assets, deque(), set(seen_routes)
    )
    (DOCS_DIR / "404.html").write_text(html_404, encoding="utf-8")

    # Export static search/index.html
    r_search = session.get(BASE_URL + "/?s=APEXA", timeout=15)
    html_search, _ = process_html(
        r_search.text, "search/index.html", copied_assets, missing_assets, deque(), set(seen_routes),
        is_search_template=True,
    )
    (DOCS_DIR / "search").mkdir(parents=True, exist_ok=True)
    (DOCS_DIR / "search" / "index.html").write_text(html_search, encoding="utf-8")

    # Save search-index.json
    (DOCS_DIR / "search-index.json").write_text(
        json.dumps(search_items, ensure_ascii=False, indent=2), encoding="utf-8"
    )

    # Copy all CSS-referenced assets (fonts, backgrounds, icons)
    css_files = [rel for rel in list(copied_assets) if rel.lower().endswith(".css")]
    for css_rel in css_files:
        copy_css_referenced_assets(css_rel, copied_assets, missing_assets)

    # Calculate final stats
    total_bytes = sum(p.stat().st_size for p in DOCS_DIR.rglob("*") if p.is_file())
    largest = max(
        ((p.stat().st_size, p.relative_to(DOCS_DIR)) for p in DOCS_DIR.rglob("*") if p.is_file()),
        default=(0, ""),
    )

    print(f"Exported {exported_pages} HTML pages + 404.html + search/index.html")
    print(f"Search index entries: {len(search_items)}")
    print(f"Copied static assets: {len(copied_assets)} | Missing: {len(missing_assets)}")
    for ma in sorted(missing_assets):
        print("  MISSING ASSET:", ma)
    print(f"Total docs/ size: {total_bytes / (1024 * 1024):.2f} MB")
    print(f"Largest file in docs/: {largest[0] / (1024 * 1024):.2f} MB ({largest[1]})")


if __name__ == "__main__":
    main()
