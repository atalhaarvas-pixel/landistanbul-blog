#!/usr/bin/env python3
"""
Title and meta-description check for every page of a built site (owner's rules, 16 Dec 2026).

    python3 tools/check_titles.py /home/claude/mock/public_html

Checks every index.html outside autoblog/ and admin/:
- <title> present, 50-60 characters as a guide, at most 60 characters and ~580 px wide (Google cuts at ~600 px);
- meta description present, 140-160 characters (Arabic is judged by width: 760-985 px at 14 px; Russian 125-145
  characters and at most ~985 px, because Cyrillic is wider);
- no two pages share a title or a description.
Widths come from system/serp-widths.json (Arial metrics), the same table the generator and validate.py use.
Exit code 1 if a title is too long or anything is missing or duplicated.
"""
import html
import json
import os
import re
import sys
from collections import defaultdict
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent
_SERP = json.loads((ROOT / "system" / "serp-widths.json").read_text(encoding="utf-8"))


def serp_px(text, scale=1.0):
    return round(sum(_SERP["w"].get(ch, _SERP["default"]) for ch in text) * scale)


def main():
    if len(sys.argv) < 2:
        sys.exit(__doc__)
    site = Path(sys.argv[1])
    pages = []
    for dp, _, files in os.walk(site):
        rel = os.path.relpath(dp, site)
        if rel.split(os.sep)[0] in ("autoblog", "admin", "_private") or "index.html" not in files:
            continue
        h = Path(dp, "index.html").read_text(encoding="utf-8", errors="ignore")
        robots = re.search(r'<meta name="robots" content="([^"]*)"', h)
        if robots and "noindex" in robots.group(1):
            continue
        t = re.search(r"<title>(.*?)</title>", h, re.S)
        d = re.search(r'<meta name="description" content="([^"]*)"', h)
        url = "/" if rel == "." else "/" + rel.replace(os.sep, "/") + "/"
        lang = "ar" if "/ar/" in url else "ru" if "/ru/" in url else "en"
        pages.append((url, lang, html.unescape(t.group(1).strip()) if t else "", html.unescape(d.group(1).strip()) if d else ""))
    bad, notes = [], []
    by_title, by_desc = defaultdict(list), defaultdict(list)
    for url, lang, title, desc in sorted(pages):
        by_title[title.lower()].append(url)
        by_desc[desc.lower()].append(url)
        if not title:
            bad.append(f"{url}: no <title>")
        else:
            px = serp_px(title)
            if len(title) > 60 or px > 580:
                bad.append(f"{url}: title {len(title)} chars, ~{px} px: {title}")
            elif len(title) < 30:
                notes.append(f"{url}: short title ({len(title)} chars): {title}")
        if not desc:
            bad.append(f"{url}: no meta description")
        else:
            dpx = serp_px(desc, 0.7)
            if lang == "ar":
                if not 760 <= dpx <= 985:
                    notes.append(f"{url}: Arabic description ~{dpx} px (aim 760-985)")
            elif lang == "ru":
                if not 125 <= len(desc) <= 145 or dpx > 985:
                    notes.append(f"{url}: Russian description {len(desc)} chars, ~{dpx} px (aim 125-145, max ~985)")
            elif not 140 <= len(desc) <= 160:
                notes.append(f"{url}: description {len(desc)} chars (aim 140-160)")
            elif dpx > 985:
                notes.append(f"{url}: description ~{dpx} px, may be cut on desktop")
    for k, urls in list(by_title.items()) + list(by_desc.items()):
        if k and len(urls) > 1:
            bad.append("duplicate title or description on: " + ", ".join(urls))
    print(f"{len(pages)} pages checked")
    for b in bad:
        print("  ERROR", b)
    for n in notes:
        print("  note ", n)
    sys.exit(1 if bad else 0)


if __name__ == "__main__":
    main()
