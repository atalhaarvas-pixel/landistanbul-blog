# Daily social autopilot — Land Istanbul (Instagram · TikTok · YouTube)

Goal: every day at **12:00 Istanbul** publish ONE informative, current, share-worthy **motion video** in **English** on
Instagram (Reel), TikTok (video) and YouTube (Short), so that foreign buyers and
investors **trust** Land Istanbul and **contact** us (DM, WhatsApp +90 546 891 63 49, landistanbul.com forms).
Brand line: **Land Istanbul by Math Investment** · licensed broker, licence no. 3408945 · Beylikdüzü, Istanbul.

Accounts (Buffer organisation "My organization", id `6b06b9b200cbe49a8cdb39c9`):
- Instagram `mathinvestment` — channel `6b06bb3b8541f09ecb9b332f`
- TikTok `land.istanbul` — channel `6b06c4898541f09ecb9ba0bb`
- YouTube `LAND ISTANBUL` — channel `6b06c22f8541f09ecb9b8648`

## 1. Topic — stay on our subjects

Only topics a foreign buyer/investor in Türkiye (mainly Istanbul) cares about. Weekday pillar:

| Day | Pillar | Examples |
|---|---|---|
| Mon | **Market data** | latest TÜİK sales to foreigners (by country/city), price indices (TCMB KFE), mortgage/interest news |
| Tue | **Rules** | citizenship, residence permits ($150K investor permit, $200K property), title deed process, new Resmî Gazete decisions |
| Wed | **District spotlight** | Beylikdüzü, Başakşehir, Esenyurt, Büyükçekmece, Kağıthane, Kartal… (transport, who it suits, what to check) |
| Thu | **Costs & taxes** | title deed fee, valuation report, DASK, property tax, capital-gains tax (link our calculator), rental income tax |
| Fri | **Safety & myths** | scams, fake valuations, cash-backs, shared title (hisseli tapu), zoning, off-plan risks, "myth vs fact" |
| Sat | **Country guide** | buyers from the Gulf, Iraq, Pakistan, Germany, UK… (visa, dual citizenship, money transfer) — link our country pages |
| Sun | **Smart buyer** | land vs apartment, rent vs buy, checklist before viewing, how to buy from abroad, FAQ round-up |

A real, recent change (last ~14 days) beats the pillar: check news first (WebSearch, e.g. "Resmi Gazete yabancı
gayrimenkul", "yatırım yoluyla vatandaşlık yeni", "TÜİK yabancılara konut satışı", "Turkey property foreigners news").
Never repeat a topic or angle from `social/log.json` in the last 30 days.

## 2. Research — truth first (this is how we earn trust)

- 4–10 searches; WebFetch the pages you take numbers from. Prefer official sources (resmigazete.gov.tr, tuik.gov.tr,
  tkgm.gov.tr, goc.gov.tr, gib.gov.tr, icisleri.gov.tr, invest.gov.tr, tcmb.gov.tr), then major outlets / law firms.
- **Every number on a slide must be sourced and dated.** No invented prices, yields, "X% growth", rankings,
  testimonials, client stories, guarantees or "best agency" claims. If a figure can't be confirmed, drop it.
- Rules and taxes: state the condition precisely (e.g. "held 3 years", "spouse + children under 18").
- The video's small source line names 1–3 sources; the captions carry "Source: …".

## 3–4. Motion video format (owner decision 10 Dec 2026 — replaces carousels and slide Shorts)

One 30–45 s vertical video (1080×1920, 30 fps) in the HyperFrames style: HTML scenes animated frame by frame,
voice-over, word-by-word captions. The reference is `tools/social/motion/example-buying-costs.html`
(10 Dec 2026, "the price is not the bill"; the owner liked it). Look at its stills before designing.

**a. Spec** `social/specs/<YYYY-MM-DD>-<slug>.json` (for the log and the link check): `date`, `slug`, `pillar`,
`topic` (with sources and dates), `script`, `sources` [{title,url}], `caption_instagram`, `caption_tiktok`,
`youtube_title`, `youtube_description`, `page_url` (the matching landistanbul.com page).

**b. Script** 70–110 words (≈ 32–42 s after tempo). Structure: hook (2–3 s, a true surprising fact or question) →
3–5 beats, one fact each, every number sourced → one practical takeaway → CTA: only "Message us for details" (e.g.
"Want the numbers for your home? Send us a message for details."). Owner rule 10 Dec 2026: no Land Istanbul / Math
Investment promotion at the end, no website, no phone number in the video. Numbers in words ("two hundred thousand lira"). Examples are said as examples.

**c. Voice** — Speko `audio_synthesize`:
`{"text": <script>, "intent": {"language": "en-GB", "optimizeFor": "accuracy"}, "speed": 1.15,
"instructions": "Energetic, clear social-media narrator. Fast pace, confident, short pauses. Same single voice."}`
Copy the WAV from the tool-result path to `build/motion/speech.wav`, then
`ffmpeg -y -v error -i build/motion/speech.wav -af "atempo=1.08,apad=pad_dur=1.2" -ar 48000 build/motion/voice.wav`.
Word timings: `audio_transcribe` on the synthesis download URL with `word_timestamps: true`; save its `words`
array as `build/motion/words.json`; then
`python3 tools/social/motion/captions.py build/motion/words.json build/motion/cap.json --fix 'wrong=>right' ...`
(captions must match the script spelling: ₺ amounts, "valuation", "agent's", "landistanbul.com").
If Speko fails, stop and report: a motion video without voice is not posted.

**d. Scenes** — copy the example to `tools/social/motion/<date>-<slug>.html` and redesign the scenes for today's
topic. Keep the system: brand-red cover scene (Anton headline, Inter/Inter Display text), dark scenes with the red
glow + grid, white Math logo top right, pill tag top left, captions block lower third, small source line, red CTA
end scene that only says "Message us for details 📩" (no brand name, website, licence or phone: owner rule 10 Dec 2026; the small corner logo stays). Vary the centrepiece per topic: a bill/receipt that fills up, counters
that count, bars, a checklist that ticks, a map pin, a timeline, a myth→fact flip, a document with stamps. Everything is
driven by `render(t)` (no CSS transitions, timers or Date.now). Scene boundaries follow the word timings in cap.json.

**e. Look before rendering** (mandatory):
`python3 tools/social/motion/render.py tools/social/motion/<file>.html build/motion/cap.json build/motion/voice.wav media/<slug>-video.mp4 --stills 1.5,<one time per scene>`
Open every still with Read: no overflow, no overlap with captions, numbers correct, counters finished when the voice
says the number. Fix and repeat. Then the full render (same command without `--stills`, ~2 min). Check 3 stills of
the final MP4 (`ffmpeg -ss <t> -i ... -frames:v 1`) and the duration.

## 5. Publish the files

Add a line to `social/log.json` (date, slug, pillar, topic, hook, sources, post ids — filled after step 6),
then `git add media/<slug>-video.mp4 tools/social/motion/ social/ && git commit && git pull --rebase && git push`, then deploy with the Hostinger
connector `hosting_git_deploy-website-repository` (username `u786344181`, domain `landistanbul.com`,
repository `https://github.com/atalhaarvas-pixel/landistanbul-blog.git`, branch `main`, directory `autoblog`).
Confirm with `hosting_files_list-website-and-directories` (directory `media`) that the files exist.
Never commit leads, emails, phone numbers of people or anything private — the repo is public.

### Distribution rule (seo/PLAYBOOK.md §2.5)
Every post points to the matching page on landistanbul.com (the guide or tool it is based on): YouTube description
gets the full URL; Instagram/TikTok captions say "Full guide: landistanbul.com" + the page name (links in captions are
not clickable there). Pick topics that have a page; brand searches after a video are how the site gains clicks.

### Link check (mandatory)
Copy page URLs from the post's `translations.<lang>.slug` — never type a slug from memory. Before scheduling run
`python3 tools/check_social_links.py social/specs/<today>.json`; it must print `ok`. (On 5 Dec a guessed URL,
/blog/turkey-investor-residence-permit-150000/, went out in a YouTube description and showed up in Search Console as a 404.)

## 6. Schedule in Buffer — 12:00 Istanbul

`create_post`, `schedulingType: "automatic"`, `mode: "customScheduled"`, `dueAt: "<today>T12:00:00+03:00"`.
(If it is already after 11:50, use the next free quarter hour today, e.g. 12:15.)

All three use the same asset `{"video": {"url": "https://landistanbul.com/media/<slug>-video.mp4", "metadata": {"thumbnailOffset": 1500}}}`
(thumbnail at 1.5 s = the red cover):
- **Instagram**: `metadata.instagram = {"type": "reel", "shouldShareToFeed": true, "isAiGenerated": true}`.
- **TikTok**: `metadata.tiktok = {"title": <≤ 60 chars hook>, "isAiGenerated": true}`.
- **YouTube**: `metadata.youtube = {"type": "short", "title": <hook ≤ 90 chars, ends with #Shorts>, "categoryId": "19",
  "privacy": "public", "madeForKids": false, "isAiGenerated": true, "notifySubscribers": true}`.

Captions (English, honest, viral but never clickbait-false). Owner rule 10 Dec 2026: end with "Message us for details 📩"
(Instagram/TikTok: "DM us for details 📩"); no phone number anywhere in captions or descriptions, no "Land Istanbul /
Math Investment / licensed broker" promo lines. The YouTube description may still give the matching page URL as
"Full guide: <url>" (distribution rule), nothing more.
- Line 1 = the hook (number/question + 1–2 emoji). Then 3–5 ✅/⚠️ bullet facts. Then "Save this 📌 / Send it to
  someone who…". Then "DM us for details 📩" (YouTube: "Message us for details 📩" + "Full guide: <page url>").
  Then "Source: …". Then "General information, not legal advice." when it is about law/tax.
- Hashtags: Instagram 10–15, TikTok 5–8 (+ #fyp), YouTube 4–7 (+ #Shorts). Only relevant ones; mix broad
  (#Istanbul #MoveToTurkey #InvestInTurkey #ExpatLife #RealEstate) with niche (#TurkishCitizenship
  #TurkeyResidencePermit #IstanbulRealEstate #BuyPropertyInTurkey #SecondPassport…). Never unrelated trending tags.

YouTube limit: a new/unverified YouTube channel accepts only a few API uploads per 24 h. Never schedule more than
one YouTube Short per day. At the start of every run, `list_posts` with status `error` for the last 2 days: if a
YouTube post failed with "daily posting limit", re-send it with `edit_post` `mode: "customScheduled"` at least 24 h
after the previous YouTube upload (and today's Short 24 h after that), then mention it in the report.

Then `get_post` each post id once to confirm status `scheduled`; write the ids into `social/log.json` and push again.

## 7. Report

Short Turkish summary: topic, why it was chosen, the hook, sources, and the three scheduled post ids/times.
If something failed (Speko, deploy, Buffer), say exactly what and what was done instead.
Remind (only when relevant): YouTube "Altered content → Yes" must be set by hand in YouTube Studio.
