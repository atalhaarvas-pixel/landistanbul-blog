# SEO + blog playbook for landistanbul.com

Distilled on 3 Dec 2026 from two open-source methodologies the owner asked us to apply
(both MIT licensed, by AgriciDaniel):
- **claude-seo** v2.7 (github.com/AgriciDaniel/claude-seo): audits, technical, E-E-A-T, schema, local SEO, GEO/AI search, backlinks, clustering, SXO.
- **claude-blog** (github.com/AgriciDaniel/claude-blog): research → brief → outline → write → 100-point review → schema → distribution, plus cannibalization and content-decay checks.

Section 9 adds the useful rules of two more repos the owner asked us to read on 11 Dec 2026: marketingskills
(`ai-seo`, `content-strategy`, `seo-audit`) and geo-seo-claude (`geo-citability`).

Every scheduled run (AUTOPILOT.md morning, SEO.md afternoon, SOCIAL.md daily post) follows this file.
Only the parts that fit a licensed estate agency with an English/Arabic/Russian site are kept here.
The repos' scripts are not installed on the server. `page_checks.py` (claude-seo) can be run on the local mock build,
see "Weekly technical check".

---

## 1. Where the site stands (audit, 3 Dec 2026)

Data: Search Console export for the last 3 months (2 Sep–1 Dec 2026), plus the local mock build checked with claude-seo `page_checks.py` (79 pages).

**Traffic.** Google clicks were 1 in the 30 days before 24 Nov, then 36 in the week of 24–30 Nov. Almost all of them come from the brand query "land istanbul". Non-brand rankings:

| Query / page | Position |
|---|---|
| "buy land in istanbul" | 29–40 |
| "turkey capital gains tax" | 68 |
| "property tax calculator turkey" | ~10, 505 impressions, 0 clicks |

The 0 clicks on "property tax calculator turkey" were a page-type mismatch: Google showed `/tax-calculator/`, which calculates capital gains tax. `/turkey-property-tax-calculator/` (live 1 Dec) now targets that query.

**Content.** Only 6 of the 15 new posts had any impressions yet; the oldest post was 9 days old.

**Google updates.** The November 2026 core update ran 10–24 Nov. Average positions were 30–60 during that window. Do not read causes into it. A December 2026 core update has been announced.

**Technical.** No Critical or High page-check findings. robots.txt, canonicals, hreflang and the sitemap are fine.

Fixed on 3 Dec:
- `www.` served duplicate pages; it now 301-redirects to the apex domain.
- 56 titles were over 60 characters; the brand suffix is now auto-dropped.
- Images had no width/height; dimensions are now set (CLS).
- The first blog card image was lazy-loaded; it is now eager.
- The homepage H1 was the hero slogan "Premium Land Investments". It is now "Istanbul Real Estate Agency Since 2001", and the hero slides are H2.
- There was no About page and no editorial policy. Added `/about-us/` with the licence and how to verify it on TTBS, company history, office, how we work, and an editorial policy (AI-assisted, source-checked, corrections).
- Every byline and the footer now link to `/about-us/`.
- One entity `@id` (`https://landistanbul.com/#agency`) is shared by the homepage, `/about-us/` and the article author.

**Main gap: authority and off-site signals**, not on-page.
- No backlinks or brand mentions, no Bing Places, no Apple Business, no citations.
- Google Business Profile has 22 reviews (5.0) but no posting rhythm.

The SERPs for transactional queries such as "property for sale Beylikdüzü" are owned by listing portals (propertyturkey, rightmove, tekce). We cannot outrank them without real listings.

**Open items for the owner:**
- The three admin-panel posts (Makkah agreement, 2026 trends, choosing an agent) were rewritten on 3 Dec 2026 at the owner's request into sourced real-estate guides, same URLs: `data/legacy-posts.py` → `data/legacy-posts.json`, applied once per `version` by the installer (backup in `_private/backups/`). To change them again, edit the .py, bump `version`, rebuild the .json. (The earlier "~250 words" reading came from placeholder data in the local mock; the live posts were 700–1,100 words but had no headings or sources.)
- Thin tool pages: `/turkish-citizenship-eligibility/` (227 words) and the country guides (~400 words).

## 2. What wins for this site (strategy)

1. **Tools + precise answers, not generic guides.** Winnable SERPs are the ones where the result type is a calculator or a precise answer and the competitors are generic guides. Examples: property tax calculator, title deed fee, capital gains tax on sale, the 150k residence permit, closed areas, the secure payment system. Each new piece must pass the SERP check in section 3.
2. **Topic clusters around money pages.** The hubs are:
   - Costs & taxes (`/turkey-property-tax-calculator/`, `/tax-calculator/`)
   - Citizenship & residence (`/turkish-citizenship-eligibility/`)
   - Selling (`/free-property-valuation/`)
   - Buying land
   - Buyer country guides (`/buy-property-in-turkey/`)

   Every spoke links up to its hub and to 2–4 sibling spokes. Every hub links down to all of its spokes.
3. **Entity and trust (E-E-A-T, YMYL).** Money and legal topics are YMYL, so Google needs to see who stands behind the content.
   - Keep the licence, address, about page, editorial policy, dated sources and a consistent name/address/phone (NAP) everywhere.
   - Named author bylines need a real person who agrees to it. Never invent a person, headshot or credential.
4. **Local pack for Beylikdüzü / Istanbul** (Whitespark 2026 study: GBP signals ~32%, reviews ~20%). This depends on the owner:
   - correct primary category ("Real estate agency");
   - a weekly GBP post (we draft it);
   - a steady flow of new Google reviews from real clients (asking is fine; gating or incentives are not);
   - Bing Places (feeds ChatGPT/Copilot) and Apple Business with the same NAP.
5. **Brand mentions and links (off-site), earned, never bought.**
   - Make each social video link back to the matching page.
   - Pitch the calculators and data posts to expat forums, newsletters and journalists. Only the owner sends these; we never contact anyone ourselves.
   - Directory and citation consistency.

   claude-seo GEO finding: brand mentions correlate with AI citations more than backlinks do.
6. **Patience with core updates.** Compare a full week after an update ends against a week before it. Never mass-delete or rewrite in panic.

## 3. Before writing anything: SERP and intent check (claude-seo SXO + cluster)

For the primary phrase, run 1–2 WebSearch queries and look at the top 10:
- **Page type:** what do they show — calculators/tools, guides, listing pages, news, government pages? Match that type. If it is listings or government only, pick another phrase.
- **Competitors:** who ranks? Big portals with listings (skip) or thin generic guides (beatable with precise, sourced, current figures)?
- **Questions:** what do People Also Ask and related searches ask? Use them as H2s and FAQ items if real searchers ask them.
- **Cannibalization:** does one of our pages already target this phrase or intent? Then improve that page instead of writing a new one. One intent maps to one URL. Check `posts/*.json` titles and keywords and the tool pages.

Record the decision in the run log in one line: phrase / page type / winnable yes-no / target URL.

## 4. Writing rules (claude-blog content rules + quality rubric)

**Answer first.** The first 2 sentences under the H1 and under each H2 answer the question directly. Then give the detail.
This "answer-first" structure is what Google's AI answers and other AI assistants quote; it is also called GEO (generative engine optimization).

**Self-contained sections.** Each H2 section makes sense quoted on its own:
- name the entity ("Turkey's title deed fee", not "it");
- give the figure, its date and its source.

**Evidence.**
- Every material number, rate or rule links to its source, official first: Resmî Gazete, GİB, TKGM, Göç İdaresi, Ticaret Bakanlığı, TÜİK, TCMB.
- Use 3–8 outbound links to tier-1–3 sources.
- Laws: check the amendment notes before citing an article. Lexpera prints a repealed clause next to a small "Mülga" note, and
  regulations can keep wording the law has dropped (our 120-day error, found 23 Dec 2026). The Göç İdaresi, GİB or TKGM copy shows
  "(Mülga: date-law no.)". If a competitor says a rule "was abolished", verify it the same day, do not dismiss it.
- No unsourced statistics, no invented examples presented as real cases. Worked examples are labelled "example".

**Structure.**
- H1 → H2 → H3, never skip a level.
- Use a table where you compare things, numbered steps for a process, and one infographic.
- Keep sections ≤ 300 words between headings.

**Readability.** Plain English for non-native readers (Flesch ~60–70). Short sentences, defined terms (tapu, DASK, YİÜFE).

**No AI slop.** Delete filler openings ("In today's fast-paced world"), stacked adjectives, "delve", "navigate the complexities", "it's important to note", and empty conclusions. Repeat nothing.

**Self-promotion.** At most one soft "How Land Istanbul helps" section plus the CTA block. Never "best agency" claims.

**Internal links.** 3–10 contextual links with descriptive anchors: hub, siblings, matching tool. Then add a link back from 1–2 older related posts.

**Metadata.**
Owner's rules (16 Dec 2026), enforced by `tools/validate.py` (posts) and `tools/check_titles.py` (whole built site):
- `seo_title` about 50–60 characters, never over 60, and never wider than ~580 px in Google's 20 px Arial (Google cuts at
  ~600 px; Cyrillic is wider than Latin, so Russian titles often need fewer characters). Widths come from
  `system/serp-widths.json`; the generator drops the " | Land Istanbul" suffix when a title would be too wide.
- Primary phrase placed naturally, near the start. Unique: no two pages share a title or a description.
- `description` 140–160 characters (Arabic: judged by width, 760–985 px at 14 px), specific to the page, does not just
  restate the title. No stock CTA appended to every description. Russian: 140–160 characters is ~1,000–1,130 px, so
  aim for 125–145 characters to stay inside ~985 px.
- Google may rewrite titles and descriptions. The description is not a ranking factor, but it affects click-through.
- Templated pages (country guides, tools) get their own description per page (`'meta'` in `lc_countries()`), never a
  sentence with only the country name swapped.

**Dates.**
- `published` never changes.
- `updated` changes only after a substantive change to facts or advice. No fake freshness.
- Never put a year in an evergreen slug; never change a slug.

**Schema.**
- BlogPosting + BreadcrumbList + Organization author (`@id` `#agency`) is generated automatically.
- FAQPage markup is allowed when the FAQ is visible, but per claude-seo (citing Google) FAQ rich results were retired for all sites on 7 May 2026. Never promise or chase FAQ rich results, and never add FAQ only for markup.
- HowTo schema: never.

**Translations (AR/RU).** Native-quality adaptations with local keywords, not word-for-word. Only publish a language version when it is as good as the English one. Thin or mechanical translations at scale look like scaled content abuse.

**Pre-publish self-review (claude-blog 100-point rubric).** Score the English draft:

| Category | Points |
|---|---|
| Content quality | 30 |
| SEO | 25 |
| E-E-A-T | 15 |
| Technical | 15 |
| AI-citation readiness | 15 |

Publish only at **90 or above with zero P0 issues**. P0 issues are:
- a fabricated or unsourced statistic;
- a broken heading hierarchy;
- a material claim without a source;
- a missing byline;
- content blocked from crawlers.

If a draft is below 90, fix it or publish nothing that day. Skipping a day is better than a weak post.

## 5. Updating old content (claude-blog decay + cannibalization)

Each afternoon SEO run picks the page with the best mix of high impressions and position 5–20 (from the latest GSC data the owner sent), or the oldest page whose facts may have changed.
1. Re-check every figure against its source.
2. Answer the PAA questions it misses.
3. Tighten the first 2 sentences and the title/description for CTR.
4. Add internal links.
5. Set `updated` only if facts or advice changed.

**Overlap.** If two of our URLs compete for one query, merge the weaker into the stronger. Use a 301 redirect (an Apache rule in the installer's managed `.htaccess` block), never a redirect chain, and keep the stronger URL.

**Deleting** is a last resort, and only with the owner's approval.

## 6. Weekly technical check (Mondays, in the afternoon run)

1. Build the local mock:
   ```
   cd /home/claude/mock/public_html && rm -rf autoblog && mkdir autoblog && cp -r /home/claude/landistanbul-blog/. autoblog/ && rm -rf autoblog/.git && php autoblog/system/install.php
   ```
2. Clone `AgriciDaniel/claude-seo` into `/home/claude/ext/` (read-only use).
3. Run `python3 /home/claude/ext/claude-seo/scripts/page_checks.py --file <page>/index.html --base-url https://landistanbul.com/<page>/` on every page and fix every Critical and High finding.
4. Fix Medium findings in templates (`system/*.php`), never by hand in the generated HTML.
5. Also check:
   - `python3 tools/check_titles.py /home/claude/mock/public_html`: 0 errors (title length/width, missing or duplicate
     titles and descriptions); the live homepage title is set in `system/install.php`, check it there;
   - the sitemap lists every live URL, and only those;
   - no internal link points to a 404;
   - `www.` still 301-redirects;
   - images carry width/height;
   - the LCP image is not lazy-loaded;
   - homepage on a phone: after any change to `system/site-boost.*`, `hero-3d.*` or the homepage patches in `install.php`, build the
     mock with the LIVE `index.html` (hosting_files_read; the answer stops near line 1,490, read the rest with `offset`), not the stub,
     and look at screenshots at 390, 820, 844×390 and 1,280 px. The stub homepage hid the crushed tools band of 20–25 Dec 2026;
   - every page except the homepage has a BreadcrumbList whose names equal its visible `li-crumbs` trail (build both from
     `li_crumbs_ld()` / `li_crumbs_html()` in any new template), and the homepage WebSite schema keeps its `alternateName`.

## 7. Off-site and local work (prepared by us, done by the owner)

We draft; the owner publishes, because we never post to GBP, directories or other sites ourselves.
- **Weekly Google Business Profile post:** 1 per week, tied to that week's guide or tool, with a link to the page.
- **Review requests:** a short WhatsApp message the team sends to real clients after a closing. No incentives, no filtering of who gets asked.
- **Citations with the exact same NAP:** "Land Istanbul by Math Investment · Kavaklı, Olimpiyat Cd. No:58, 34520 Beylikdüzü/İstanbul · +90 546 891 63 49". Targets: Bing Places, Apple Business, Yandex Maps, Facebook page, emlak portals' corporate profiles, and the chamber or association listing if the agency is a member.
- **Bing Webmaster Tools:** import from Search Console. IndexNow already pings Bing and Yandex on every deploy.
- **Link-worthy assets to pitch:** the calculators, the secure payment guide, monthly data posts (TÜİK foreign sales). Possible places: expat Facebook groups and forums the owner is a member of, and Turkish property journalists.

## 8. Never

- No invented facts, numbers, reviews, testimonials, people, credentials or client stories.
- No AggregateRating schema for our own reviews.
- No hidden text, cloaking, keyword stuffing, doorway pages (location pages with only the city name swapped), bought links, link exchanges, or posting on other sites in our name.
- No fake `updated` dates. No slug changes. No deleting the owner's content without asking.
- No lead data or private data in this public repo.

## 9. Additions from marketingskills and geo-seo-claude (read 11 Dec 2026)

Read at the owner's request: github.com/coreyhaines31/marketingskills (commit 0e8a518, 10 Dec 2026; skills `ai-seo`,
`content-strategy`, `seo-audit` with `references/rankings-push.md`, `link-building`) and
github.com/zubair-trabzada/geo-seo-claude (commit 989cae0, 5 Oct 2026; `geo-citability`). Clone read-only into
`/home/claude/ext/` when a job needs them. Only the rules below are adopted. Where they clash with sections 1–8
(HowTo or AggregateRating schema, expert quotes, llms.txt or pricing.md files, paid tools), sections 1–8 win.

**9.1 Information-gain gate (before writing any new post).** After the SERP check (section 3), write ONE sentence on
what our page adds that none of the top results has: a current official figure they lack, a worked lira example, a
tool, the land-registry step order, a trap foreign buyers or sellers miss. Put it in the run log line. If you cannot
write it, do not write the post: improve an existing page or take the next topic.

**9.2 Topic scoring (`plan/topics.md`).** Score each candidate 1–10 on four factors and sort by the weighted total;
write the score next to the topic (e.g. "score 7.8, 11 Dec"):
- Lead impact 40%: how likely a reader of this page is a real seller, citizenship investor or buyer who contacts us.
- Fit 30%: matches the segment rotation, a money page or tool we can link, and what the agency really knows.
- Search potential 20%: clear demand and a beatable top 10 (generic guides, not only listing portals or government).
- Effort 10%: official sources exist and the figures can be checked today.

**9.3 Launch checklist for a new post** (adds to AUTOPILOT section 4): at least 3 links to it from related existing
posts or tool pages (not 1–2), descriptive anchors in each language; link up to its hub (section 2.2); unique title and
description; in the sitemap. Before drafting, write 10 title options and pick the clearest one with the primary phrase.
Edit in passes: structure, clarity, evidence, line edit, title and description. The owner requests indexing once
(asking again does not speed it up).

**9.4 Striking-distance push (whenever new Search Console data arrives).** Query + page, last 28 days:
- Position 8–20 with impressions: content and links. Open the 3 results above us and name the concrete reason each wins
  (intent match, a missing section, fresher figures, a table or a tool, more links). Make the smallest change that
  closes the gap: answer the query in the first two sentences, add the missing section (never rewrite a page that
  already ranks), put the query in the title/H1 if it reads naturally, add internal links from our strongest pages
  (homepage FAQ block, `/tax-calculator/`, hubs), refresh stale figures.
- Position 1–5 with weak click-through: change only `seo_title` and `description`, nothing else.
- Check cannibalization first (section 5). Record the start (position, impressions, CTR, date) in `seo/log.md` and
  leave the page alone for 3–4 weeks. If two rounds move nothing, stop editing: the limit is intent or authority.
  If we cannot name why a result beats us, do not guess with a rewrite.

**9.5 Passages AI search can quote (geo-citability, ai-seo).** Adds to section 4 "Self-contained sections":
- The first 40–60 words of each H2 answer its heading on their own and contain one specific, dated figure.
- Do not start a section with "But", "However" or "And". Paragraphs of 2–4 sentences, one idea each.
- Tables for comparisons of 3+ items, numbered steps for processes.
- Never write separate "AI versions", never chop pages into fragments, never stuff keywords (measured as harmful in the
  Princeton GEO study). Quotations help only when real: quote the Resmî Gazete, an official statement or the owner's own
  words; never invent a quote, an expert or a client.

**9.6 Facts ledger.** Thresholds, rates and fees used on many pages (citizenship USD 400,000, residence USD 200,000,
investor residence USD 150,000/200,000, title deed fee 4%, capital gains exemption, valuable housing tax threshold...)
are listed in `seo/facts.md` with their source of truth. `python3 tools/facts.py` lists every post, language, tool page
and legacy post that states each one. When a figure changes (news, January tariffs, a new decision), fix every listed
place in the same run, including `le_t()` / `tc_t()` texts and `data/tax-data.json`, then update the ledger.

**9.7 Languages.** Report Search Console and SERP findings per language (EN, AR, RU) separately. Name the gap type:
translation gap (the page exists only in some languages), information gap (nobody answers the question in that market:
a topic idea), entity gap (our name, address or figures differ between languages or profiles: fix with the ledger and
the NAP in section 7).

**9.8 AI search visibility (cheap checks, no paid tools).**
- First SEO run of each month: WebSearch 10 of our primary phrases (EN, plus 2–3 AR and RU), note whether
  landistanbul.com appears and which sites are cited, and log it in `seo/log.md`. Compare month to month.
- Ask the owner for Search Console's Generative AI report (AI Overviews / AI Mode impressions and clicks, added
  1 Dec 2026) together with the normal Performance data.
- Bing Webmaster Tools and Bing Places (section 7) matter for ChatGPT and Copilot, which draw on Bing's index.
- Assistants recommend agencies by third-party consensus (reviews, directories, press), not only our own pages: keep
  the same name, licence, address and description everywhere (section 7).

**9.9 Link-earning data pages.** Curated, regularly updated data pages earn the most links (a vendor study measured
statistics pages at about 4x their share of links). Our candidates: the monthly TÜİK foreign-sales data post and a
maintained "Turkey property costs and thresholds" page fed by `seo/facts.md`, each with official sources and a check
date. Pitch them through the owner only (section 7).
