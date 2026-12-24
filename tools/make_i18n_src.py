"""Split products_en.json into per-product translation sources (data/i18n/src/<slug>.json)."""
import json
import os

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
d = json.load(open(os.path.join(ROOT, "data", "products_en.json"), encoding="utf-8"))
src = os.path.join(ROOT, "data", "i18n", "src")
os.makedirs(src, exist_ok=True)
os.makedirs(os.path.join(ROOT, "data", "i18n", "vi"), exist_ok=True)
for p in d["products"]:
    t = {
        "slug": p["slug"],
        "name": p["name"],
        "cate": p.get("cate", ""),
        "intro_desc": p.get("intro_desc", ""),
        "icons_title": p.get("icons_title", ""),
        "icons": [i["label"] for i in p.get("icons", [])],
        "blocks": [
            {
                "cate": b["cate"],
                "title": b["title"],
                "subtitle": b["subtitle"],
                "desc": b["desc"],
                "stat_keys": [s["key"] for s in b["stats"]],
                "captions": [i["caption"] for i in b["images"]],
            }
            for b in p.get("blocks", [])
        ],
        "key_features": [{"cate": k["cate"], "title": k["title"], "desc": k["desc"]} for k in p.get("key_features", [])],
    }
    json.dump(t, open(os.path.join(src, p["slug"] + ".json"), "w", encoding="utf-8"), ensure_ascii=False, indent=1)
print(len(d["products"]), [p["slug"] for p in d["products"]])
