#!/usr/bin/env python3
"""Check that every landistanbul.com link in social specs points to a real page.

Known pages = blog post slugs from posts/*.json (all languages) + fixed site pages + country guides.
Usage: python3 tools/check_social_links.py [spec.json ...]   (default: all social/specs/*.json)
Exit code 1 if any link is unknown. Run it before scheduling any post (SOCIAL.md §6).
"""
import glob, json, re, sys, pathlib

ROOT = pathlib.Path(__file__).resolve().parent.parent
known = {"/", "/blog/", "/about-us/", "/tax-calculator/", "/turkey-property-tax-calculator/",
         "/turkish-citizenship-eligibility/", "/free-property-valuation/", "/buy-property-in-turkey/"}
for f in glob.glob(str(ROOT / "posts" / "*.json")):
    d = json.load(open(f))
    for lang, t in d.get("translations", {}).items():
        known.add(("/blog/" if lang == "en" else f"/blog/{lang}/") + t["slug"] + "/")
cp = ROOT / "system" / "countries.php"
if cp.exists():
    for k in re.findall(r"^\s{8}'([a-z\-]+)' => \[", cp.read_text(), re.M):
        known.update({f"/buy-property-in-turkey/{k}/", f"/buy-property-in-turkey/{k}/ar/", f"/buy-property-in-turkey/ar/{k}/"})
redirects = json.load(open(ROOT / "data" / "redirects.json")) if (ROOT / "data" / "redirects.json").exists() else {}

files = sys.argv[1:] or sorted(glob.glob(str(ROOT / "social" / "specs" / "*.json")))
bad = 0
for f in files:
    for u in re.findall(r"landistanbul\.com(/[A-Za-z0-9\-_/]*)", open(f).read()):
        if u.startswith(("/media/", "/blog-images/")):
            continue
        u = u if u.endswith("/") else u + "/"
        if u in known:
            continue
        note = f" (redirects to {redirects[u]}: use that URL)" if u in redirects else ""
        print(f"UNKNOWN {u} in {pathlib.Path(f).name}{note}")
        bad += 1
print("ok" if not bad else f"{bad} unknown link(s)")
sys.exit(1 if bad else 0)
