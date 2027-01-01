# Owner's SEO roadmap (20 Dec 2026 → 20 Mar 2027)

Source: the owner's PDF "landistanbul.com SEO yol haritası" (Ahmet, 20 Dec 2026), built on the Search Console exports of
19 Sep–18 Dec 2026 (see SEO.md "Update 20 Dec 2026"). The owner adopted it on 20 Dec 2026. Every afternoon run (SEO.md) does
at least one open **Site** task of the current phase before its other jobs, and ticks it here with the date and commit.
Morning runs (AUTOPILOT.md) take their new pages from the "New pages" list below through plan/topics.md.
**Owner** tasks need his accounts, approval or personal contact: we never do them; we prepare drafts when asked and remind him in
the report when one is due.

Rules that still apply (PLAYBOOK, SEO.md "Never"): sourced figures only, no fake dates, no slug changes, no doorway pages, no
Turkish pages, no lead data in the repo. Pages on watch stay untouched until ~8 Jan 2027: closed areas AR, title deed fee guide,
Saudi AR country page. `/tax-calculator/ru/` (pos 4.6) stays untouched until its own data says otherwise.

## Diagnosis in one line
Content and technical base are better than most competitors; the limit is off-site trust (links, mentions, GBP) and a young
domain. 94 clicks in 3 months, at least 57 of them brand. Non-brand demand sits in selling and capital-gains tax (seller leads),
property tax, and Arabic pages (20% of AI-feature impressions vs 9% of web impressions).

## One intent → one URL (no merging; clearer internal signals)
| Intent | Main queries | Target URL | Now | To do |
|---|---|---|---|---|
| Annual property tax + buying costs | property tax calculator turkey, property tax in turkey | `/turkey-property-tax-calculator/` | pos 40 | rate table, payment calendar, full buying-cost table, 2027 revaluation meaning; menu link |
| Capital gains tax on a sale | turkey capital gains tax, capital gains tax turkey property | `/tax-calculator/` | pos 65 | first two sentences state the rule; "the rules in one table" section |
| Selling as a foreigner | selling property in turkey, sell property in turkey | `/blog/sell-property-in-turkey-as-a-foreigner/` | pos 38–48 | hub of the seller cluster; every seller post links to it; first target of link earning |
| Non-resident seller's return | tax on selling property in turkey non resident | `/blog/tax-on-selling-property-in-turkey-non-resident/` | pos 53 | stays separate (15-day return); links to the calculator instead of repeating rates |
| Citizenship | turkey citizenship by investment 2026 | `/blog/turkish-citizenship-by-investment-2026/` | pos 25–28 | keep official figures current; strengthen the eligibility tool |
| Inheritance | inheritance of foreigners in turkey | `/blog/sell-inherited-property-in-turkey/` | pos 11 | FAQ added 20 Dec 2026; wait 3–4 weeks |

## Phase 1: 0–30 days (to 20 Jan 2027)
- [x] **Site** — Menu: split "Tax Calculator" so both calculators are linked site-wide (Property tax calculator / Capital gains
  tax calculator); a property-tax tile in the homepage tools band. Measure: property-tax calculator pos 40 → 25.
  Done 20 Dec 2026: "Calculators" dropdown (desktop) + two links (mobile) on the homepage (install.php patch), every generated
  page (generator.php `li_calc_links`) and the tax calculator (taxcalc.php), EN/AR/RU; fourth homepage band tile → property-tax
  calculator (site-boost.js); homepage site-boost.css/js now cache-busted by content hash.
- [x] **Site** — `/turkey-property-tax-calculator/`: 2026 rate table (home, other building, plot, field; metropolitan vs other),
  payment calendar (May and November instalments), one table of a foreign buyer's total purchase costs, what the 2027
  revaluation means; every figure linked to its official source. Measure: page 1,200+ words, all figures sourced.
  Done 21 Dec 2026 (commit 37ce83e, EN/AR/RU, ~1,500–1,700 words): rate table, total buying-cost table, 2027 payment calendar, 2027
  revaluation table, 15 linked sources, new FAQ on total buying costs, calculator option for the fixed ₺20,868 foreigner extra.
- [x] **Site** — `/tax-calculator/` intro answers "Turkey capital gains tax" in its first two sentences + "the rules in one
  table" section (EN/AR; RU only after its watch). Measure: "turkey capital gains tax" 65 → 40.
  Done 22 Dec 2026 (commit 31b0488): hero lead now states the rule (5 years, inheritance/gift, ₺150,000, 15–40%, foreigners
  alike); new section "the rules in one table (2026)" right under the calculator, 9 rows, each linked to GİB's February 2026
  guide, GİB's selling-real-estate brochure or Communiqué 332. RU page byte-identical (table CSS only where the table is).
  Start values (20 Dec export): query pos 65.7 / 222 impr; `/tax-calculator/` 4 clicks / 1,035 impr / pos 23.2; AR 7 impr pos 14.7.
- [ ] **Site** — January 2027 figures (exemption, brackets, TKGM fee, valuable-housing threshold, SPK tariff) on every page that
  states them, at most 3 days after the Resmî Gazete publishes them (facts.md, AUTOPILOT 7).
  Checked 31 Dec 2026, about 16:00 Istanbul: not published yet (Türkgün 12:17 and Balıkesir politikam 10:38 say so; last year's tariff came out in the
  31 December issue). Done early: the 2027 fines for pre-paid home sales (RG 25 Dec 2026) in the off-plan guide. Look first thing on 1 January.
  Mostly done 1 Jan 2027 (morning run): gains exemption ₺190,000, 2027 brackets, rent exemption ₺74,000 and SPK tariff on all pages that state them. Left: TKGM
  service fee (2027 tariff not found on 1 Jan), valuable-housing threshold and brackets in `system/proptax.php` (press figure ₺20,175,000), the 2027 property tax year there.
  Afternoon run, 1 Jan 2027: property tax calculator moved to 2027 (EN/AR/RU: values +27.83%, new valuable-housing bands from Communiqué No. 91, 2026 values converted by the
  tool, 2027 calendar), title deed fee guide and apartment pillar updated. ONLY ONE ITEM LEFT: the TKGM 2027 service fee with the foreigner extra (facts.md).
- [x] **Site or Owner** — PageSpeed Insights (mobile) for `/`, `/tax-calculator/` and one blog post; targets LCP < 2.5 s,
  INP < 200 ms, CLS < 0.1; if the 3D hero hurts mobile, show a static image on mobile.
  Done 23 Dec 2026 (commit b7700a5; homepage 15 Dec): measured on a local copy with a throttled phone (150 ms, 1.6 Mbps, CPU 4x),
  because the PageSpeed API is not reachable from here. CLS was over the target: guides 0.21, `/tax-calculator/` 0.14, AR 0.17;
  now 0.00 on all. First paint 0.94 → 0.64 s (guide), 0.95 → 0.50 s (tax calculator); `/blog/` cards 2.7 MB → 0.4 MB in total.
  Owner: run PageSpeed Insights once for these three URLs and send the screenshots (real network + Google's own numbers).
- [ ] **Owner** — Google Business Profile complete (primary category "Real estate agency", website, hours, service areas
  Istanbul/Bursa/Yalova only where there is a real team, 20+ real photos, services) and the weekly post from seo/gbp-posts.md.
- [ ] **Owner** — Review request after every title transfer (WhatsApp + link; no gifts, no picking only happy clients):
  22 → 26+ reviews.
- [ ] **Owner** — Bing Webmaster Tools (import from Search Console), Bing Places, Apple Business Connect, Yandex Business, with
  the exact NAP: "Land Istanbul by Math Investment · Kavaklı, Olimpiyat Cd. No:58, 34520 Beylikdüzü/İstanbul · +90 546 891 63 49".
- [ ] **Owner** — Search Console "Pages" report: list important URLs in "Crawled/Discovered – currently not indexed" (AR/RU
  first) and request indexing once.
- [ ] **Owner** — One brand name everywhere (Math Investment vs Mat Investment / Mat Yatırım; Instagram handle "mathinvestment"
  vs "landistanbul"). Site follows once he decides.
- [ ] **Owner → Site** — Send the Google Maps / GBP profile URL (and Facebook / Bing Places once they exist) so the site adds
  them to the schema `sameAs` list.

## Phase 2: 31–60 days (to 20 Feb 2027)
- [ ] **Site** — Data page "Turkey property costs and thresholds 2026/2027" (EN/AR/RU) fed by seo/facts.md, every figure with
  official source and check date (PLAYBOOK 9.9). Targets "turkey property costs 2026", "turkey real estate fees". Must not
  duplicate the property-tax calculator: costs live on the calculator, the data page lists thresholds and links to it.
- [ ] **Site** — Monthly TÜİK foreign home sales page, one URL updated on release day (Istanbul + nationalities).
  (These two data pages are owner-approved exceptions to the afternoon run's no-new-pages rule; one URL each, updated in place.)
- [ ] **Owner approves, Site builds** — Author page for a real person (name, photo, years of experience, licence number) and
  bylines on posts. Only with that person's consent and real facts.
- [ ] **Owner** — Agency profiles with a website link on A Place in the Sun, Rightmove Overseas, Kyero, JamesEdition, Realting,
  Homesoverseas (5 profiles); website link on sahibinden / hepsiemlak / emlakjet store pages, chamber or association listing.
- [ ] **Site** — Arabic local wording: AR apartment pillar title + intro with "شروط شراء عقار في تركيا للأجانب" and a
  requirements table; AR property-tax calculator title with "الضرائب العقارية في تركيا 2026"; AR citizenship page uses
  "جواز السفر التركي" in the title or first paragraph. RU: "купить участок в стамбуле" in the RU land guide title, "закрытые
  районы для внж" in the RU closed-areas title (after 8 Jan). Measure: Arabic impressions 400+ per 28 days.
  Partly done 24 Dec 2026: AR apartment pillar (title, H1, excerpt, conditions section, nationalities and documents), AR property-tax
  calculator (title, H1, description), AR citizenship lead ("جواز السفر التركي"), RU land guide (title, H1, description, first sentence).
  Left: RU closed-areas title after 8 Jan. Start values (20 Dec export): AR pillar 7 impr pos 22.9 (9 Dec), AR calculator 12 / 7.9,
  AR citizenship 26 / 24.1.
- [ ] **Site** — Eligibility tool and country guides to 800+ words each with country-specific facts (consulate POA, tax treaty,
  money transfer, dual nationality). Country pages that cannot be made genuinely different: merge or remove only with the
  owner's approval.
  Partly done 25 Dec 2026: Germany (tax treaty, Progressionsvorbehalt, Bundesbank report above €50,000, POA from Germany) and the UK
  (treaty credit, Capital Gains Tax after Turkey's five years, POA with FCDO apostille); 1,047 → about 2,000 and 982 → about 1,800
  words. Word counts of all pages already pass 800 (24 Dec) except Saudi AR (watch).
  Partly done 26 Dec 2026: Pakistan (EN: treaty credit, FBR foreign-assets statement, State Bank rules, apostille) and Iraq (EN/AR: Income
  Tax Law Art. 5, treaty not in force, Central Bank transfers, no apostille + 1989 agreement); 1,243 → 2,633, 1,202 → 2,310, 1,051 → 2,045 words
  (sources and form texts counted).
  Partly done 27 Dec 2026: UAE (no personal income tax, corporate tax limit, Istanbul or Dubai rent example, no apostille), Qatar (Qatar-source
  income only, 2016 treaty, land limits from the embassy) and Kuwait (1997 tax and judicial agreements), all EN/AR: 1,161 → 2,304 / 982 → 2,001,
  1,089 → 1,917 / 926 → 1,671, 1,126 → 1,913 / 951 → 1,692 words. Next: Saudi EN and AR after 8 Jan.
  Partly done 30 Dec 2026: eligibility tool (EN/AR/RU), "Seven checks that decide whether a purchase counts" (seller, earlier use, title, whole
  property, three amounts, payment, applicant), 2 FAQ, 5 sources; EN about 1,700 words with sources. Left: Saudi EN and AR.
- [x] **Site (morning run)** — Selling a mortgaged property in Turkey guide (plan/topics.md, score 7.9). Done 23 Dec 2026:
  `/blog/sell-mortgaged-property-in-turkey/` (EN/AR/RU).

## Phase 3: 61–90 days (to 20 Mar 2027)
- [ ] **Owner** — Pitch the data pages and calculators to journalists and communities (Daily Sabah, Hürriyet Daily News,
  Türkiye Today; Qwoted / Featured; expat forums and groups he belongs to; partner lawyers, translators, valuers; Arabic
  media). We draft the texts on request. Never paid links, link swaps or PBNs. Target 10–15 linking domains.
- [ ] **Owner** — Expert answers on journalist-request platforms, about 2 published quotes a month.
- [ ] **Site + Owner** — Seller guide as the main link-earning target: "selling property in turkey" 48 → 20.
- [ ] **Site (morning run)** — Living in Beylikdüzü guide (score 7.5) and selling from Germany guide (score 7.4).
  Partly done 28 Dec 2026: `/blog/living-in-beylikduzu/` (EN/AR/RU). Left: selling from Germany.
- [ ] **Site** — Short Arabic and Russian landing pages (services, office, WhatsApp, the most-read guides) instead of the
  Arabic link going to the country hub and the Russian one to the blog list. Not doorway pages: real, distinct content.
- [ ] **Owner** — Decide on a "Projects / Land" section with real listings (only way into listing-dominated SERPs such as
  "buy land in istanbul", "land istanbul").

## Measures (28-day values; start = 21 Nov–18 Dec 2026; targets are the roadmap's estimates)
| Measure | Start | Day 30 | Day 60 | Day 90 |
|---|---|---|---|---|
| Impressions | 1,400 | 2,000 | 3,000 | 4,500 |
| Clicks | 88 | 110 | 150 | 220 |
| Non-brand clicks | ~0 | 10 | 30 | 75 |
| Non-brand queries in the top 10 | 3–4 | 5 | 10 | 20 |
| AI-feature impressions | 298 | 400 | 500 | 600 |
| Linking domains | ~0 | 3 | 8 | 15 |
| Google reviews | 22 | 26 | 30 | 34 |
| Organic leads (form + WhatsApp, by source page) | not measured | measurement set up | tracked | tracked |

Lead measurement: GA4 (G-168L11FS04) is on the homepage and every generated page, and blog-lead.js already sends a
`generate_lead` event for each form submission and WhatsApp click, with the page path. The owner marks `generate_lead` as a key
event in GA4 and reads it by landing page and session source (Organic Search). We never put lead data in this repo.

## Monthly
First SEO run of each month: 10 primary queries (EN + 2–3 AR and RU) checked for AI answers (PLAYBOOK 9.8); ask the owner for
both Search Console exports (Performance + Generative AI features) and compare with the measures above.
