# Afternoon SEO routine — make landistanbul.com rank (no new articles)

Since 28 Nov 2026 the afternoon run does NOT publish a new article (the morning run publishes one article on Monday, Wednesday and Friday since 15 Dec 2026, owner decision: a young domain indexes a few strong pages faster than many).
A young domain that publishes 6 new pages a day risks being crawled slowly or treated as mass-produced content.
The afternoon run makes existing pages stronger instead. Owner's goal: foreign buyers/sellers find us on Google
(EN/AR/RU) and contact us. Quality, accuracy and usefulness beat volume.

**Method: follow `seo/PLAYBOOK.md` (claude-seo + claude-blog, adopted 3 Dec 2026) in every run.** It holds the audit
findings, the SERP/intent check, the 100-point quality rubric (publish ≥ 90), the decay/cannibalization rules, the
Monday technical check with claude-seo `page_checks.py`, and the off-site drafts we prepare for the owner (GBP post).
Each run also drafts this week's Google Business Profile post text into `seo/gbp-posts.md` (one per week, owner posts it).


## PRIORITY from 28 Dec 2026 (owner: "clicks are very bad") — do these before any rotating job

Search Console export of 28 Dec (last 3 months, web): 104 clicks (57 brand), 3,081 impressions. Weekly impressions
~60 (Nov) → ~750 (Dec), average position ~35 → 12.9 in the week of 21 Dec. AI features report: 783 impressions, 9 clicks.
The problem is clicks, not indexing. Three jobs, in this order, until done (log each in seo/log.md):

1. **CTR on page-1 pages with 0 clicks** (end the watches early for these; owner asked for action). Rewrite
   `seo_title` and `description` (EN, and AR/RU where the AR/RU page has impressions) so the snippet promises the
   concrete answer the searcher wants (number, year, who pays, yes/no) and differs from the competitors on the SERP
   (open it first). Make the first two sentences under the H1 the direct answer. Never change slugs or bump `updated`.
   Pages (position / impressions / clicks): saudis-buying-property-in-istanbul 5.8/101/0 · canal-istanbul-land 4.5/28/0 ·
   closed-areas EN 9.2/78/1, AR 11.0/175/4 · urban-transformation 7.6/66/2 · earthquake-resistant 12.7/53/0 ·
   build-a-house 10.4/18/0 · renew-residence 12.0/32/0 · title-deed-fee 11.6/165/4 · citizenship-2026 18.0/256/0.
2. **Two money pages from page 3–6 to page 1**: `/tax-calculator/` ("turkey capital gains tax" 244 impr, pos 64;
   page 594 impr, pos 34) and `/blog/sell-property-in-turkey-as-a-foreigner/` ("selling property in turkey" 154 impr,
   pos 42; "sell property in turkey" 97, pos 38). For each: SERP check of the top 5, then add what they lack (worked
   examples in lira, a who-pays table, the 5-year rule and exemptions with GİB sources, step list, visible FAQ from
   People Also Ask), answer-first intro, and contextual links from every related post (anchors with the exact phrase
   variants). Title for the calculator must lead with "Turkey Capital Gains Tax on Property (2026)".
3. **AI answers (783 impressions, 9 clicks)**: on the pages above, add one short self-contained "In short" box under
   the H1 with the key figure and its source, so AI Overviews quote us and the link earns the click.

**Status (28 Dec 2026, afternoon run):** job 1 DONE on all nine pages (new `seo_title` + `description` in EN; AR/RU where the
page had impressions; "In short" box in EN/AR/RU). Job 3 DONE on the same nine pages. Leave them alone until ~20 Jan 2027, then
compare clicks and position with the start values above.
**Status (29 Dec 2026, afternoon run):** job 2 DONE (content and links): `/tax-calculator/` EN/AR (title, H1, box, who-pays table, start of the five
years with GİB's examples, four more lira examples, 2 FAQ) and the sell guide EN/AR/RU (title EN, box, how-long table, who-pays table,
₺16,000,000 example, tax at home, 2 FAQ), links from eight more guides. `/tax-calculator/ru/` (pos 4.6) untouched on purpose. Leave both
until ~26 Jan 2027 except the January figures. What is left for page 1 is authority (roadmap phase 3: links, mentions), not text.
**Status (30 Dec 2026, afternoon run):** Secure Payment System guide rewritten around "is it mandatory?" (EN/AR/RU, box, title, comparison with
TapuTakas, paying from abroad); eligibility tool: seven checks table. Leave both until ~27 Jan 2027, except a ministry notice on the mandatory phase.
**Status (31 Dec 2026, afternoon run):** off-plan citizenship guide (what counts and what does not, deadline corrected to the contract date) and tax number
guide (form fields, petition text, tax residence) refreshed in EN/AR/RU with new titles and boxes. Leave both until ~28 Jan 2027.
**Status (1 Jan 2027, afternoon run):** `/turkey-property-tax-calculator/` is a 2027 page now (EN/AR/RU: title, H1, new valuable housing tax section, 2026 → 2027
converter). Leave it until ~29 Jan 2027 except for the TKGM 2027 tariff. Start values: pos 40.4, 126 impressions (20 Dec export); AR pos 7.9 / 12, RU pos 9.4 / 7.
How the box works: field `in_short` in each translation (inline HTML, only strong/em/a; bold direct answer first, key figure,
source link, 40–75 words; in all three languages or in none). It replaces the excerpt under the H1; the excerpt stays on the
blog cards. `tools/validate.py` checks it.

## Owner's roadmap (adopted 20 Dec 2026): `seo/roadmap.md`
The owner's 90-day plan (20 Dec 2026 → 20 Mar 2027). **Every afternoon run does at least one open "Site" task of the current
phase first** (then 1–3 of the jobs below), ticks it in `seo/roadmap.md` with date and commit, and mentions in the Turkish report
any "Owner" task that is due. Owner tasks (GBP, reviews, Bing/Apple/Yandex, portals, outreach, author approval, brand name) are
never done by us.

## Update 20 Dec 2026 (GSC exports, web, 19 Sep–18 Dec: Performance + Generative AI features)
- Totals: 94 clicks, 2,495 impressions. Last 28 days (21 Nov–18 Dec) 88 clicks / 1,400 impressions / avg pos 27.3 vs
  1 / 206 / 33.5 the 28 days before. Weekly impressions 132 (23 Nov) → 336 → 526 (7 Dec) → 399 in the 5 days 14–18 Dec,
  weekly avg position 30.4 (7 Dec) → 18.1 (14 Dec); 17 Dec pos 15.2, 18 Dec pos 13.2 (117 impressions). Clicks still ~all
  brand: "land istanbul" 56 clicks, 161 impr, **pos 6.67** (unchanged, must be #1); "landistanbul" 29 impr, pos 4.0, 1 click
  (3.4% CTR on our own name: entity/GBP work, PLAYBOOK 7). Mobile 70 clicks / 1,189 impr pos 12.7; desktop 24 / 1,299 pos 31.8.
- Per language (9.7): EN 87 clicks / 2,284 impr (pos 23.3); AR 6 / 222 (pos 15.7, was 2 / 102); RU 1 / 64 (pos 9.6, was 0 / 31).
- Non-brand queries: "property tax calculator turkey" 479 impr pos 9.9 (September); "turkey capital gains tax" 222 pos 65.7;
  "selling property in turkey" 113 pos 47.8 + "sell property in turkey" 57 pos 43.0 (sell pillar 158 impr pos 37.9: already
  linked from the homepage FAQ block and `/tax-calculator/`, the limit is authority); "property tax in turkey" 41 pos 51.9
  (`/turkey-property-tax-calculator/` 126 impr pos 40.4); "istanbul land" 14 pos 9.1; "buy land in istanbul" 11 pos 21;
  "turkey citizenship by investment 2026" 11 pos 24.8; "inheritance of foreigners in turkey" 8 pos 10.9, "inheritance tax
  turkey 2026" 3 pos 11.7 (inherited guide EN 26 impr pos 26.2). AR: "سحب الجنسية التركية" 2 clicks, 5 impr, pos 4.2;
  "المناطق المغلقة للاجانب في اسطنبول" 5 pos 24.6; "الاماكن المغلقة في اسطنبول" 4 pos 26.5.
- Pages, start values for the watch list: closed areas AR 3 clicks / 98 impr / pos 12.2 (was 30 / 9.7 on 9 Dec; on watch since
  11 Dec, leave until ~8 Jan); title deed fee EN 2 / 57 / 20.3 (watch); closed areas EN 1 / 39 / 12.4; urban transformation EN
  1 / 42 / 7.1; citizenship 2026 EN 0 / 102 / 28.0, AR 0 / 26 / 24.1; non-resident tax 0 / 79 / 52.6; $150k permit 0 / 20 / 15.9;
  canal EN 0 / 22 / 5.0 (top 5, too few impressions to judge CTR); revoked AR 2 / 16 / 7.5, EN 0 / 9 / 13.7; `/tax-calculator/`
  4 / 1,035 / 23.2, `/ru/` 13 / 4.6, `/ar/` 9 / 13.1; property-tax calculator AR 12 / 7.9, RU 7 / 9.4; Saudi AR country 10 / 5.1
  (watch); emsal EN 5 / 14.2; renewal EN 6 / 12.0; `/about-us/` 4 clicks / 10 / 6.7.
- Countries: Türkiye 847 impr (86 clicks), US 339 (pos 39.5), UK 299 (pos 36.8), France 148 (pos 9.6), Spain 86, Germany 85,
  Netherlands 40 (4 clicks); Gulf/region: Saudi 37, Egypt 28, Iraq 20, Pakistan 17, UAE 15, Qatar 11 (1 click), Russia 20 (1 click).
- **Generative AI features report** (second export; first was 11 Dec): 495 impressions, 5 clicks (was 334 / 1). Last 28 days
  298 impr / 4 clicks. Weekly 20 (23 Nov) → 64 → 104 → 110 in the 5 days 14–18 Dec (4 clicks that week). Pages: `/tax-calculator/`
  183 (2 clicks), **closed areas AR 55 (2 clicks; was 22)**, homepage 48, citizenship-2026 EN 33 (was 17) / AR 15, canal EN 19,
  canal AR 5 (1 click), urban transformation EN 17, closed areas EN 15, sell pillar 11, property-tax calculator 10, $150k permit 9,
  `/tax-calculator/ru/` 7, title deed fee 5. By language EN 375 (2 clicks) / AR 99 (3 clicks) / RU 22: Arabic pages are 20% of AI
  impressions but 9% of web impressions, and the AR closed-areas page gets more than half as many AI impressions as web ones
  (55 vs 98). Countries: Türkiye 261 (4 clicks), Egypt 19, US 19, Saudi 17, UK 15, Germany 14, Syria 10, Iraq 8, Algeria 8,
  Russia 8, Qatar 1 (1 click). Mobile 366 (5 clicks), desktop 127.
  What follows: keep the Arabic versions as complete and current as the English ones (answer-first passages with a dated figure,
  PLAYBOOK 9.5), because Google's AI answers quote them; no page change from this report alone.
- Acted on 20 Dec (9.4): closed areas EN (pos 12.4) — top results (turk.estate 12 Jun/11 Nov 2026, Türkiye Today 6 Jun 2026,
  RestProperty 16 Jan 2026) have nothing our page lacks (timeline, district table, address check, FAQ) and no new official
  text exists, so no change (authority/freshness; AR sibling is on watch). Inherited guide: FAQ "Can foreigners inherit property
  in Turkey?" (EN/AR/RU) answering "inheritance of foreigners in turkey" (pos 10.9) from the Article 35 paragraph already on the
  page; no `updated` bump. Leave both 3–4 weeks.

## Update 11 Dec 2026 (GSC exports 10 Sep–9 Dec: Performance + Generative AI features)
- Totals: 68 clicks, 1,867 impressions. Last 28 days (12 Nov–9 Dec) 59 clicks / 755 impressions vs 1 / 328 the 28 days
  before. Weekly impressions 25 (16 Nov) → 132 → 336 → 233 in the 3 days 7–9 Dec. Clicks still ~all brand:
  "land istanbul" 40 clicks, 156 impr, **pos 6.7** (brand must be #1: entity/GBP work, PLAYBOOK 7), "landistanbul" pos 3.9.
- Non-brand: "property tax calculator turkey" 505 impr pos 9.9, 0 clicks (almost all in the week of 21 Sep, on
  `/tax-calculator/`); `/turkey-property-tax-calculator/` now 75 impr pos 43.8 (right page, no authority yet; 16 pages link
  to it). "turkey capital gains tax" 198 impr pos 66; "selling property in turkey" 50 impr pos 55; "istanbul land" 15 impr pos 9.5.
- Pages in striking distance (pos 8–20): title deed fee EN 30 impr pos 19.3 (2 clicks); **closed areas AR 30 impr pos 9.7**
  (queries "الاماكن المغلقة في اسطنبول" pos 14.5, "ما هي المناطق المفتوحة في اسطنبول" pos 12, "المناطق المحظورة من النفوس…" pos 31);
  closed areas EN 13 pos 13.3; citizenship revoked EN 7 pos 15; emsal 4 pos 16.5; `/tax-calculator/ar/` 7 pos 14.7.
  Just outside: citizenship-2026 EN 55 pos 26.1, AR 26 pos 24.1 ("turkey citizenship by investment 2026" pos 20.9);
  apartment pillar AR 7 pos 22.9. Top-5 with few impressions (too few to judge CTR, do not touch yet):
  `/tax-calculator/ru/` 13 pos 4.6, Saudi country guide AR 9 pos 5.3, AR revoked 5 pos 3.4 (2 clicks, "سحب الجنسية التركية").
- Per language (9.7): EN pages 66 clicks / 1,762 impr; AR 2 / 102; RU 0 / 31. No translation gaps behind the AR/RU numbers:
  all posts exist in 3 languages; AR/RU pages are young and mostly not indexed yet.
- Countries: Türkiye 653 impr (64 clicks); UK 198 (pos 37), US 197 (pos 41, "capital gains" noise), France 151 (pos 9.8),
  Spain 89, Germany 75, Netherlands 34 (3 clicks), Belgium 24; Gulf/region: Saudi 23, Iraq 13, Pakistan 12, Egypt 12, UAE 11.
- **Generative AI features report** (first export, 9.8): 334 impressions, 1 click. `/tax-calculator/` 176, homepage 47,
  **closed areas AR 22**, citizenship-2026 EN 17 / AR 15, $150k permit 7, `/tax-calculator/ru/` 7. By language EN 273 / AR 50 /
  RU 12: Arabic pages get a larger share of AI impressions (15%) than of web impressions (5%). Weekly 2 (16 Nov) → 20 → 64 → 51.
- Acted on 11 Dec (9.4, start values above; leave both 3–4 weeks): title deed fee guide + FAQ on the proposed rate cut /
  "progressive fee" reports (gap vs the results above us); closed areas AR: title, SEO title and description now use
  "المناطق المغلقة للأجانب" and "المحظورة", the words Arabic searchers use.

## Update 3 Dec 2026 (GSC export 2 Sep–1 Dec)
- Clicks: 1 in the 30 days before 24 Nov → 36 in 24–30 Nov; still ~all brand. Daily impressions 5 → 20–33.
- Pages with impressions: `/` (362, pos 8.2), `/tax-calculator/` (961, pos 21, 3 clicks), citizenship-2026 post (29, pos 25),
  `/turkey-property-tax-calculator/` (23, pos 47, new), AR citizenship (8), non-resident tax (8, pos 40),
  150k residence (5, pos 11), title deed fee (3, pos 7). Priority for refresh/links: the last two (page 1–2 already).
- November core update ran 10–24 Nov (positions 30–60 in that window); December core update announced. Compare
  whole weeks, no panic changes.
- Owner said: the site stays English (+AR/RU). No Turkish pages.

## What we know (Search Console export, 28 Nov 2026, last 3 months)
- 31 clicks, 30 of them from Türkiye, almost all for the brand ("land istanbul", avg position 6.8 — must become #1).
- Only 4 URLs had impressions: `/`, `/tax-calculator/` (991 impressions, 3 clicks, avg pos 23),
  `/blog/turkish-citizenship-by-investment-2026/` (12, pos 30), `/blog/turkey-residence-permit-150000-investor-2026/` (3, pos 8).
- All blog posts are from 24 Nov 2026 onwards, so they had no time to rank yet. Not a technical block:
  robots.txt allows all, pages are index,follow, canonicals and hreflang are correct, sitemap lists everything.
- "property tax calculator turkey" (505 impressions, pos ~10 in Sep–Oct, then dropped): answered by the new page
  `/turkey-property-tax-calculator/` (27 Nov). US "capital gains" queries are noise — ignore.
- Page indexing report (screenshot from the owner on 30 Nov 2026, data as of 27 Nov 2026): 41 known pages,
  **7 indexed, 34 "Discovered – currently not indexed"** (Google knows the URLs from the sitemap/links but has not
  crawled them yet), 0 "Crawled – currently not indexed" (so no quality rejection so far). Known pages jumped from
  ~13 to ~41 around 24–27 Nov (new posts, AR/RU versions, tools, country guides). Validation for the "Discovered"
  issue was started by the owner. Pages added after 27 Nov are not in this report yet.
  What follows for these runs: do not add volume; give unindexed pages plain-HTML links from pages Google already
  indexed (homepage FAQ block `system/home-process.html`, `/tax-calculator/`, `/blog/`); keep the sitemap clean.
  The owner requests indexing by hand (URL inspection, ~10 URLs a day, money pages first).
- Insights, last 28 days (screenshot 30 Nov 2026): 31 clicks (+933%), 254 impressions (−28%), >99% of clicks
  from Türkiye, top queries "land istanbul" (14) and "land ida premium" (1). The impressions drop comes from
  `/tax-calculator/` losing the "property tax calculator turkey" query in Oct–Nov (wrong intent: that page is
  for capital gains). Fix in place: `/turkey-property-tax-calculator/` (needs indexing) + a routing note at the
  top of `/tax-calculator/` (30 Nov). Google still showed the old homepage title "LAND ISTANBUL — Premium Real
  Estate" on 30 Nov (title changed 28 Nov; homepage meta description/og/twitter tags aligned on 30 Nov).
- If the owner drops new Search Console exports or screenshots, the main session records the new facts here.

## Open task from the 16 Dec 2026 title audit (owner's SEO rules, PLAYBOOK section 4 "Metadata")
- All 112 built pages + the homepage now pass: titles ≤ 60 characters and ≤ ~580 px, no missing or duplicate titles or
  descriptions, every country page has its own description. Left: the Russian descriptions are 140–160 characters but
  ~1,000–1,130 px, so Google may cut the last words on desktop. Shorten them to 125–145 characters (≤ 985 px, check with
  `tools/check_titles.py`) a few per run, pages with impressions first, keeping each one specific. Not before ~8 Jan 2027:
  the Saudi AR country page (watch) and the title deed fee guide (watch from 11 Dec).

## Each run: do 2–4 of these jobs (rotate; log what you did in `seo/log.md`)

1. **Refresh one article** (oldest first, or one that is out of date): re-check every number and rule against
   current official sources; fix anything outdated; add a missing question searchers ask; tighten the intro so the
   first 2 sentences answer the query; make sure title/seo_title/description contain the primary phrase.
   Set `updated` to today ONLY when the content really changed. Edit all three languages. Run `python3 tools/facts.py`
   and fix every page that states a changed figure (PLAYBOOK 9.6).
2. **Internal links**: every article links to 2–4 related articles (same topic cluster) and to the matching tool
   (valuation, eligibility, property tax calculator, capital gains calculator) with descriptive anchor text in the
   article's language. Add links from older posts to newer ones and back. No link stuffing.
3. **Tool pages** (`system/taxcalc.php`, `system/proptax.php`, `system/eligibility.php`): add a worked example,
   1–2 FAQ that real searchers ask, clearer intro text. Keep rates current (January: new tariffs, DKV threshold,
   TKGM fee; first days of each month: Yİ-ÜFE for the capital gains tool — see AUTOPILOT section 7).
4. **Topic clusters**: score topics with PLAYBOOK 9.2 and update `plan/topics.md` so the morning run fills gaps around our money pages
   (citizenship, residence permits, buying costs/taxes, selling, land, districts, country guides). Prefer
   long-tail questions foreigners really type ("can foreigners buy land in Turkey", "title deed fee Turkey 2026").
5. **Quality pass** on one article: remove filler, repeated sentences and generic AI phrasing; make sure each H2
   answers a real question; check Arabic and Russian read naturally (not word-for-word); check image alt texts.
6. **Technical check** (weekly, Mondays): sitemap has all live URLs; no page is missing a title, description,
   canonical or hreflang; no broken internal links (scan the generated HTML in a local mock run of the installer
   copy, never in the repo folder); page weight of images is reasonable.
7. **Search Console data** (whenever the owner sends it): striking-distance push, PLAYBOOK 9.4, first.
8. **AI search check** (first SEO run of each month): PLAYBOOK 9.8.

## Never
- Never invent facts, prices, yields, statistics, reviews or client stories. Every figure has a dated source.
- Never create doorway pages, keyword-stuffed text, hidden text, fake dates (no `updated` bump without a real
  change), or links on other sites. Never delete posts or change slugs (URLs must stay stable).
- Never put lead data or private data in this public repo.

## Finish
Validate (`python3 tools/validate.py` → 0 errors), commit, push, deploy (Hostinger connector, directory
`autoblog`), check `_private/autoblog-status.json` (new commit, ok true, no errors), append to `seo/log.md`,
report in Turkish in 2–4 lines: what was improved and why.
