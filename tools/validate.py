#!/usr/bin/env python3
"""
Checks every post before it is pushed. Exit code 1 on errors.

    python3 tools/validate.py            # all posts
    python3 tools/validate.py posts/x.json
"""
import json
import re
import subprocess
import sys
from html.parser import HTMLParser
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent
LANGS = ["en", "ar", "ru"]
SEGMENTS = {"sell", "citizenship", "apartment", "land", "general"}
VOID = {"img", "br", "hr", "input", "meta", "link", "source", "wbr"}
_SERP = json.loads((ROOT / "system" / "serp-widths.json").read_text(encoding="utf-8"))


def serp_px(text, scale=1.0):
    """Estimated width in Google results: 20 px Arial for titles; descriptions are 14 px (scale 0.7)."""
    return round(sum(_SERP["w"].get(ch, _SERP["default"]) for ch in text) * scale)


class TagChecker(HTMLParser):
    def __init__(self):
        super().__init__()
        self.stack, self.errors = [], []

    def handle_starttag(self, tag, attrs):
        if tag not in VOID:
            self.stack.append(tag)
        if tag == "img":
            a = dict(attrs)
            if not a.get("alt"):
                self.errors.append("img without alt")
        if tag in ("script", "iframe", "style"):
            self.errors.append(f"<{tag}> not allowed in body_html")

    def handle_endtag(self, tag):
        if tag in VOID:
            return
        if not self.stack or self.stack[-1] != tag:
            self.errors.append(f"unbalanced </{tag}> (open: {self.stack[-3:]})")
            if tag in self.stack:
                while self.stack and self.stack.pop() != tag:
                    pass
        else:
            self.stack.pop()


def cover_of(d):
    c = d.get("cover") or {}
    return c.get("style"), c.get("palette")


def check(path, all_slugs, covers=None):
    errs, warns = [], []
    d = json.loads(path.read_text(encoding="utf-8"))
    st, pal = cover_of(d)
    if not st:
        errs.append("missing cover (run tools/make_cover.py)")
    elif covers is not None:
        others = sorted((v for k, v in covers.items() if k != path.name), reverse=True)
        if any((o[1], o[2]) == (st, pal) for o in others):
            errs.append(f"cover {st}/{pal} already used by another post: pick a different style or palette")
        mine = d.get("published", "")
        older = [o for o in others if o[0] <= mine][:2]
        if any(o[1] == st for o in older):
            errs.append(f"cover style '{st}' was used by one of the 2 previous posts: run make_cover.py with another --style")
    for k in ("group", "segment", "published", "translations", "sources"):
        if k not in d:
            errs.append(f"missing {k}")
    if d.get("segment") not in SEGMENTS:
        errs.append(f"segment must be one of {sorted(SEGMENTS)}")
    if not re.fullmatch(r"\d{4}-\d{2}-\d{2}", d.get("published", "")):
        errs.append("published must be YYYY-MM-DD")
    if len(d.get("sources", [])) < 3:
        warns.append("fewer than 3 sources")
    for lang in LANGS:
        t = d.get("translations", {}).get(lang)
        if not t:
            errs.append(f"[{lang}] missing translation")
            continue
        p = f"[{lang}]"
        slug = t.get("slug", "")
        if not re.fullmatch(r"[a-z0-9]+(?:-[a-z0-9]+)*", slug):
            errs.append(f"{p} bad slug")
        key = (lang, slug)
        if key in all_slugs and all_slugs[key] != path.name:
            errs.append(f"{p} slug already used in {all_slugs[key]}")
        all_slugs[key] = path.name
        for k in ("title", "seo_title", "description", "excerpt", "body_html", "image_alt"):
            if not t.get(k):
                errs.append(f"{p} missing {k}")
        # Owner's rules (16 Dec 2026): title 50-60 chars and not cut by width; description 140-160 chars (Arabic script
        # is narrower: judged by width instead); every title and description unique (checked in main()).
        st = t.get("seo_title", "")
        if len(st) > 60:
            errs.append(f"{p} seo_title is {len(st)} chars (max 60)")
        if serp_px(st) > 580:
            errs.append(f"{p} seo_title is ~{serp_px(st)} px wide (max 580, Google cuts at ~600)")
        desc = t.get("description", "")
        dl, dpx = len(desc), serp_px(desc, 0.7)
        if lang == "ar":
            if not 760 <= dpx <= 985:
                warns.append(f"{p} description is ~{dpx} px (aim 760-985 px for Arabic)")
        elif lang == "ru":
            # Cyrillic is wider: 140-160 characters is ~1,000-1,130 px, so Russian aims at 125-145 (PLAYBOOK 4).
            if not 125 <= dl <= 145 or dpx > 985:
                warns.append(f"{p} description is {dl} chars, ~{dpx} px (aim 125-145 chars, max ~985 px for Russian)")
        elif not 140 <= dl <= 160:
            warns.append(f"{p} description is {dl} chars (aim 140-160)")
        # "In short" box (28 Dec 2026): inline HTML only, 35-85 words, a bold direct answer first and at least one source link.
        short = t.get("in_short", "")
        if short:
            tcs = TagChecker()
            tcs.feed(short)
            errs += [f"{p} in_short: {e}" for e in tcs.errors + ([f"unclosed {tcs.stack}"] if tcs.stack else [])]
            if re.findall(r"<(?!/?(?:strong|em|a)\b)", short):
                errs.append(f"{p} in_short may only contain strong, em and a")
            if not short.startswith("<strong>") or 'href="https://' not in short:
                errs.append(f"{p} in_short needs a bold answer first and a source link")
            sw = len(re.sub(r"<[^>]+>", "", short).split())
            if not 35 <= sw <= 85:
                warns.append(f"{p} in_short is {sw} words (aim 40-75)")
        elif any(x.get("in_short") for x in d["translations"].values()):
            errs.append(f"{p} in_short missing (another language has it)")
        body = t.get("body_html", "")
        if body.count("<h2") < 4:
            errs.append(f"{p} needs at least 4 <h2> sections")
        if "<!--CTA-->" not in body:
            errs.append(f"{p} missing <!--CTA--> marker")
        words = len(re.sub(r"<[^>]+>", " ", body).split())
        if words < (900 if lang == "en" else 700):
            warns.append(f"{p} body only {words} words")
        tc = TagChecker()
        tc.feed(body)
        if tc.stack:
            errs.append(f"{p} unclosed tags: {tc.stack}")
        errs += [f"{p} {e}" for e in tc.errors]
        for src in re.findall(r'src="(/blog-images/auto/[^"]+)"', body):
            if not (ROOT / "images" / Path(src).name).exists():
                errs.append(f"{p} image not found in images/: {Path(src).name}")
        if len(t.get("faq", [])) < 4:
            warns.append(f"{p} fewer than 4 FAQ items")
    for kind in ("images", "og_images"):
        for lang in LANGS:
            rel = d.get(kind, {}).get(lang)
            if not rel or not (ROOT / rel).exists():
                errs.append(f"{kind}[{lang}] missing (run tools/make_cover.py)")
    return errs, warns


def main():
    files = [Path(a) for a in sys.argv[1:]] or sorted((ROOT / "posts").glob("*.json"))
    all_slugs, covers = {}, {}
    for f in sorted((ROOT / "posts").glob("*.json")):
        try:
            d = json.loads(f.read_text(encoding="utf-8"))
        except Exception:
            continue
        covers[f.name] = (d.get("published", ""),) + cover_of(d)
        if f.resolve() not in [x.resolve() for x in files]:
            for lang, t in d.get("translations", {}).items():
                all_slugs[(lang, t.get("slug"))] = f.name
    bad = False
    # Every seo_title and description must be unique across all posts and languages (owner's rules, 16 Dec 2026).
    seen = {}
    for f in sorted((ROOT / "posts").glob("*.json")):
        try:
            d = json.loads(f.read_text(encoding="utf-8"))
        except Exception:
            continue
        for lang, t in d.get("translations", {}).items():
            for k in ("seo_title", "description"):
                v = (t.get(k) or "").strip().lower()
                if v and (k, v) in seen and seen[(k, v)] != f.name:
                    print(f"  ERROR {f.name} [{lang}] {k} duplicates {seen[(k, v)]}")
                    bad = True
                seen.setdefault((k, v), f.name)
    for f in files:
        errs, warns = check(f, all_slugs, covers)
        print(f"{f.name}: {len(errs)} error(s), {len(warns)} warning(s)")
        for e in errs:
            print("  ERROR", e)
        for w in warns:
            print("  warn ", w)
        bad = bad or bool(errs)
    for php in (ROOT / "system").glob("*.php"):
        r = subprocess.run(["php", "-l", str(php)], capture_output=True, text=True)
        if r.returncode != 0:
            print("  ERROR php lint", php.name, r.stdout.strip())
            bad = True
    sys.exit(1 if bad else 0)


if __name__ == "__main__":
    main()
