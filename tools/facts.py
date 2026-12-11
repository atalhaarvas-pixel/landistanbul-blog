"""List every post (en/ar/ru), tool page and legacy post that states each fact in seo/facts.md, so a changed fact is
fixed everywhere in the same run. Usage: python3 tools/facts.py"""
import glob, json, os, re
ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
docs = {}
for f in sorted(glob.glob(os.path.join(ROOT, 'posts', '*.json'))):
    d = json.load(open(f, encoding='utf-8'))
    tr = d.get('translations', {})
    for lang, t in (tr.items() if isinstance(tr, dict) else []):
        docs[f"{d.get('group', os.path.basename(f))} [{lang}]"] = json.dumps(t, ensure_ascii=False)
for f in sorted(glob.glob(os.path.join(ROOT, 'system', '*.php')) + glob.glob(os.path.join(ROOT, 'system', '*.html'))
                + [os.path.join(ROOT, 'data', 'legacy-posts.json')]):
    if os.path.exists(f): docs[os.path.relpath(f, ROOT)] = open(f, encoding='utf-8').read()
for line in open(os.path.join(ROOT, 'seo', 'facts.md'), encoding='utf-8'):
    m = re.match(r'\|\s*([^|]+?)\s*\|.*\|\s*`(.+)`\s*\|\s*$', line)
    if not m: continue
    fact, pat = m.group(1), m.group(2)
    hits = [k for k, t in docs.items() if re.search(pat, t)]
    print(f'== {fact} ({len(hits)})')
    for h in hits: print('    ' + h)
