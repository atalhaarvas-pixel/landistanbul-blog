# SEO + blog playbook for landistanbul.com

Distilled on 3 Dec 2026 from two open-source methodologies the owner asked us to apply
(both MIT licensed, by AgriciDaniel):
- **claude-seo** v2.7 (github.com/AgriciDaniel/claude-seo): audits, technical, E-E-A-T, schema, local SEO, GEO/AI search, backlinks, clustering, SXO.
- **claude-blog** (github.com/AgriciDaniel/claude-blog): research → brief → outline → write → 100-point review → schema → distribution, plus cannibalization and content-decay checks.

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
- `seo_title` ≤ 60 characters, primary phrase near the start, unique.
- `description` 120–160 characters, specific to the page, does not just restate the title. No stock CTA appended to every description.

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
   - the sitemap lists every live URL, and only those;
   - no internal link points to a 404;
   - `www.` still 301-redirects;
   - images carry width/height;
   - the LCP image is not lazy-loaded.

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
