#!/usr/bin/env python3
"""Word-by-word caption data for a motion video.

Input: the `words` array from Speko audio_transcribe (word_timestamps=true) saved as JSON, transcribed from the
ORIGINAL TTS audio. Times are divided by --tempo (the atempo factor used on the voice, default 1.08).
--fix 'wrong=>right' (repeatable) corrects transcription spelling (e.g. 'evaluation=>valuation', '10=>₺10').
Captions use the SCRIPT spelling, never the transcriber's when they differ: check the result.

Usage: python3 captions.py words.json out.json [--tempo 1.08] [--fix 'a=>b' ...] [--max 4]
Output: {"words":[{"t","s","e"}], "groups":[[word indexes]]}; a group ends at . , ? : or after --max words.
"""
import argparse, json
ap = argparse.ArgumentParser()
ap.add_argument("words"); ap.add_argument("out")
ap.add_argument("--tempo", type=float, default=1.08)
ap.add_argument("--fix", action="append", default=[])
ap.add_argument("--max", type=int, default=4)
a = ap.parse_args()
src = json.load(open(a.words))
src = src.get("words", src) if isinstance(src, dict) else src
fixes = dict(f.split("=>", 1) for f in a.fix)
words = []
for w in src:
    t = w.get("text") or w.get("t")
    t = fixes.get(t, t)
    words.append({"t": t, "s": round(w["start_ms"] / 1000 / a.tempo, 3), "e": round(w["end_ms"] / 1000 / a.tempo, 3)})
groups, cur = [], []
for i, w in enumerate(words):
    cur.append(i)
    if w["t"][-1] in ".,?:!" or len(cur) >= a.max:
        groups.append(cur); cur = []
if cur: groups.append(cur)
json.dump({"words": words, "groups": groups}, open(a.out, "w"), ensure_ascii=False)
print(f"{len(words)} words, {len(groups)} caption groups, last word ends {words[-1]['e']} s")
