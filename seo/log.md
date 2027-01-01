# SEO log

- 2026-11-28 (main session): homepage title -> 'Land Istanbul | Real Estate Agency in Istanbul for Foreign Buyers', one H1 only; byline with licence no. on every article; 'Free tools' internal-link block under every article; new /turkey-property-tax-calculator/ (27 Nov); afternoon run switched from new articles to SEO improvements (SEO.md).
- 2026-11-28 (afternoon run, commit e7dc623, deployed, status ok): jobs 3 + 2 + 4.
  - Tool page `/tax-calculator/` (EN/AR/RU; 991 impressions, pos 23 in GSC): static worked example computed from
    data/tax-data.json (bought 15 Mar 2023 ₺4.75M, sold 16 Nov 2026 ₺16M → indexed cost ₺13.33M, tax ₺653,823;
    without indexing ₺3.93M; tax-free from 15 Mar 2028); FAQ "I live outside Turkey: when/where to declare"
    (münferit beyanname, 15 days, tax office of the property) and "off-plan: when does the 5-year period start"
    (land-registry date; cooperative/TOKİ exceptions) from GİB guides Yayın 548 (Feb 2025) and 591 (Feb 2026);
    "When to declare" rule card now covers non-residents; meta description ≤160 chars with "5-year rule";
    related-guides links to /turkey-property-tax-calculator/, Esenyurt selling guide, Secure Payment guide.
  - Internal links (EN/AR/RU, no `updated` bump — links only): citizenship-2026 → secure payment, revoked, $150k permit;
    buy-land → agricultural land; secure payment → Esenyurt selling; Başakşehir → secure payment, Iraqi + Saudi guides;
    residence $150k → revoked, Başakşehir (closed addresses). All internal hrefs in posts checked: 0 broken.
  - Fact check: Secure Payment System start still 1 Dec 2026 (Karar, 19 Nov 2026; postponed from 1 Oct on 28 Sep 2026) — posts unchanged.
  - plan/topics.md: cluster map per money page, rule 5 (articles must not compete with tool pages), capital-gains topic
    re-targeted to non-residents, + title deed fee 2026, tax number, citizenship valuation report, closed neighbourhoods.
  - Next runs: refresh oldest posts against sources (citizenship-2026, Başakşehir); proptax page worked example;
    Monday 30 Nov: technical check.
- 2026-11-29 (afternoon run, commit f57e279, deployed, status ok, IndexNow 66 URLs): jobs 1 + 3 + 2.
  - Refresh `/blog/turkish-citizenship-by-investment-2026/` (EN/AR/RU, `updated` → 2026-11-29: real changes):
    excerpt now answers "is it still available in 2026" in the first sentence; primary phrase added to all three meta
    descriptions; new FAQ "Is Turkish citizenship by investment still available in 2026?"; cost example corrected to the
    CBRT USD *buying* rate of 23 Oct 2026 (49.5647 → USD 400k ≈ ₺19.83M, 2% ≈ ₺396,500; old text used 49.654);
    links to eligibility check, property tax calculator, buy-land guide, non-resident tax guide. Re-checked: USD 400k
    unchanged (Serka Law 11 Nov 2026, Mondaq 22 Sep 2026); valuation by any SPK firm + 12-month validity from
    28 Sep 2026 (Serka; Turkish Riviera Homes 23 Oct 2026); Secure Payment still 1 Dec 2026 (Karar 19 Nov, Mynet 18 Nov).
  - `/turkey-property-tax-calculator/` (EN/AR/RU): intro gives the 0.2% / 4% answer; static worked examples computed
    from PT_DATA (tax value ₺5M → ₺10,000/yr; price ₺10M → deed fee ₺400k + ₺6,681 TKGM fee; ₺20M home → DKV ≈ ₺6,867);
    2 FAQ: instalment periods 1 Mar–31 May / 1–30 Nov and paying from abroad (Akbank 10 Feb 2026, Timeturk 27 Oct 2026);
    seller pays the year of sale, buyer from next year + notifies municipality, Art. 30 joint liability (Akbank;
    GİB özelge 14 Aug 2012 via Muhasebenews); related-guides block (citizenship, buy land, secure payment, non-resident tax).
  - Internal links: non-resident tax guide (had 0 incoming) now linked from `/tax-calculator/` related guides, Esenyurt
    guide, Secure Payment guide and citizenship-2026; tax-calculator anchor no longer claims a VAT calculation.
  - Mock installer run outside the repo: ok, 0 broken internal links (only server-side assets / 2 old posts, which exist live).
  - Next runs: Monday 30 Nov technical check; then refresh residence-permit-$150k and Başakşehir posts; inbound links for
    Iraqi/Saudi guides (1 each); 1 Dec: confirm Secure Payment actually started and update posts if postponed again;
    3 Dec: November Yİ-ÜFE for the capital gains tool.
- 2026-11-30 (afternoon run, commit 81f12da, deployed, status ok, IndexNow 28 URLs): jobs 6 + 1 + 2.
  - Technical check (Monday) on a mock installer run outside the repo (IndexNow disabled in the copy): 69 pages,
    70 sitemap URLs, 0 issues — every page has title, description, one canonical (self), one H1, valid JSON-LD;
    hreflang self-referencing, reciprocal, with x-default; 0 broken internal links; all /blog-images/auto images
    exist, largest 109 KB (7.2 MB / 87 files). Live robots.txt allows all + sitemap line. Warnings only: many titles
    run 66–85 chars with the " | Land Istanbul" suffix (keyword part first, so truncation cuts the brand);
    `/turkey-property-tax-calculator/ru/` description 166 chars. Candidate for a later run: shorter tool-page titles.
  - Refresh `/blog/turkey-residence-permit-150000-investor-2026/` (EN/AR/RU, `updated` → 2026-11-30: real changes):
    first sentence now answers the query; Decision 11994 dated 17 Nov 2026, published 18 Nov; legal basis Law 6458
    Art. 31(1)(j) (up to 5 years); new H2 "Does the investor permit count towards citizenship or long-term residence?"
    (Art. 4 excludes Art. 12 of Law 5901; Art. 11 and the 8-year long-term permit not settled — Türkiye Today
    18 Nov, Hukukçular Evi 18 Nov); procedure still unpublished when checked on 30 Nov (Hukuk Desteği 23 Nov says
    left to the Interior Ministry; no later news found); steps on foreign currency (no lira amount) and renewal
    (60-day window, early unwinding risk); FAQ "Can I use a Turkish lira deposit?"; AR description 169 → 148 chars.
  - Internal links: title-deed-fee guide (had 0 incoming) now linked from citizenship-2026, Esenyurt selling,
    buy-land (links only, no `updated` bump), the residence permit post, `/turkey-property-tax-calculator/` related
    guides (EN/AR/RU) and every country guide. Country pages (8 EN + 5 AR) got a "Guides to read before you buy"
    block (citizenship, $150k permit, title deed fee, Secure Payment); Iraq and Saudi pages link to their full blog
    guides (each had 1 incoming link); residence post (EN/AR) links to both.
  - Fact check: Secure Payment System still starts 1 Dec 2026 (Habertürk/AA 30 Nov 2026: "yarın"; may start as a
    pilot; Ziraat 70 TL per party, Takasbank 200 TL) — posts unchanged today.
  - Next runs: 1 Dec confirm Secure Payment actually started (pilot? fees?) and update the Secure Payment post;
    3 Dec November Yİ-ÜFE for the capital gains tool; refresh Başakşehir post; watch for the Interior Ministry
    procedure for Decision 11994 and update the residence post + eligibility texts the same day; consider shorter
    titles for the tool pages.
- 2026-11-30 (owner sent the Search Console page-indexing screenshot, data of 27 Nov): 7 indexed, 34 "Discovered –
  currently not indexed", 0 "Crawled – not indexed"; facts recorded in SEO.md. Homepage FAQ block (static HTML,
  `system/home-process.html`) now links to the citizenship guide, the country guides hub and the title deed fee
  guide, so Google finds them in the plain HTML of the indexed homepage. Owner asked to request indexing for the
  money pages (URL inspection, ~10 a day).
- 2026-11-30 (owner sent Insights screenshot: 31 clicks +933%, 254 impressions −28%): impressions drop traced to
  `/tax-calculator/` losing "property tax calculator turkey" (capital-gains page, wrong intent; drop began Oct).
  `/tax-calculator/` (EN/AR/RU) now opens with a routing note to `/turkey-property-tax-calculator/`; homepage meta
  description rewritten to 159 chars (old one 214 chars and about a capital gains calculator), og:description and
  twitter:title/description aligned with the new title (twitter:title still said "LAND ISTANBUL — Premium Real
  Estate"). Mock-tested (idempotent), screenshots EN + AR mobile ok. Owner asked to request indexing for the
  homepage and `/turkey-property-tax-calculator/` first.
- 2026-12-01 (afternoon run, commit ecaf7d0, deployed, status ok, IndexNow 53 URLs): jobs 1 + 5 (fact consistency) + 2.
  - News check: the Secure Payment System went live on 1 Dec 2026 but is **optional in its first phase**
    (Ministry of Trade written statement, AA via Memurlar.net 30 Nov 2026; DHA via Haberler.com 1 Dec 2026,
    TKGM's Abdullah Ünlü). No date for mandatory use, no official fee tariff, no maximum blocking period published.
    Pool banks: Ziraat, VakıfBank, Halkbank; buyer banks: those + Albaraka Türk, İş Bankası, Yapı Kredi, Burgan,
    QNB, TEB, Vakıf Katılım (all banks later). Steps: seller applies on Web Tapu (bank, amount, IBAN) → TKGM SMS
    reference to both → buyer pays in bank app → blocked; registry completes only after the block → bank pays
    seller; cancelled sale → refund. Fee in the press: ₺70 per party at Ziraat (Milli Gazete 30 Nov, sector source).
  - Refresh `/blog/turkey-secure-payment-system-property-sales/` (EN/AR/RU, `updated` → 2026-12-01: real change):
    first paragraph, status table (live since / mandatory? / banks), H2 "Is the Secure Payment System mandatory…",
    new step list, seller section (cash still possible but risky, IBAN, buyer abroad needs an account at a
    participating bank), fee row, checklist; FAQ 1 now "Is it mandatory?", new FAQ "Which banks take part?",
    cash/fee/refund answers corrected; infographic regenerated; 3 sources added. Descriptions 155–156 chars.
  - Same correction (no `updated` bump, wording only) where 10 other posts and `system/countries.php` said
    "mandatory / must go through / a sale cannot be registered against cash": citizenship-2026, Iraqi, buy-land,
    Esenyurt selling, Saudi, citizenship-revoked, agricultural land, non-resident tax, title deed fee (EN/AR/RU).
  - Internal links: new closed-areas residence-permit guide (published this morning, 0 incoming) now linked from
    Başakşehir, residence $150k, Esenyurt selling and Saudi guides (EN/AR/RU) and from the homepage FAQ block.
  - Mock installer run outside the repo: ok, 0 new broken internal links (only server-side assets / 2 old posts).
  - Not touched (other task): the 27 Nov social carousel still says "mandatory from 1 December".
  - Next runs: 3 Dec November Yİ-ÜFE for the capital gains tool; watch for a mandatory date / fee tariff for the
    Secure Payment System and update the post the same day; refresh Başakşehir post; Interior Ministry procedure
    for Decision 11994; shorter tool-page titles.
- 2026-12-02 (main session): TODO for the afternoon run: the TKGM guide 'Taşınmaz Satışlarında Güvenli Ödeme Sistemi Nasıl Kullanılır?' (Nov 2026) states the system usage fee is 600 TL per reference number, deducted from the seller's payout and split equally between sellers; the buyer's bank app menu is 'Taşınmaz Güvenli Ödeme'; the seller starts on webtapu.tkgm.gov.tr. Update /blog/turkey-secure-payment-system-property-sales/ (EN/AR/RU), which still says the fee was not announced.
- 2026-12-02 (afternoon run, commit 5ac1563, deployed, status ok, IndexNow 21 URLs): jobs 1 (two refreshes) + 2.
  - Secure Payment post (EN/AR/RU, `updated` → 2026-12-02: real change, main-session TODO done): usage fee **₺600 per
    reference number**, charged once, deducted from the seller's payout, split equally between co-sellers (official
    guide, reported by Onedio 30 Nov 2026, Bursada Bugün 30 Nov, Yeni Alanya 1 Dec 2026); buyer pays in the
    "Taşınmaz Güvenli Ödeme" menu of mobile/internet banking; application only on Web Tapu (not at a branch or in a
    bank app); refund by 10:00 next working day if cancelled out of hours; guide's warning that no call/SMS step
    exists beyond the listed ones (fraud). Old ₺70-per-party press figure and the Milli Gazete source removed; FAQ
    "How much is the fee, and who pays it?"; meta descriptions mention the ₺600 fee (148–155 chars). Non-resident tax
    post: "minus a ₺600 usage fee" (wording only, no `updated` bump). Still unpublished: maximum blocking period,
    mandatory date.
  - Başakşehir guide (EN/AR/RU, `updated` → 2026-12-02: real changes): residence closure reported lifted since June
    2026 with no official list (excerpt, intro, table, address section, FAQ; matches the closed-areas guide);
    M7 Mahmutbey–Bahçeşehir–Esenyurt corrected: first stage (6.8 km to Kanuni Sultan Süleyman Hospital) 53% in
    April 2026, İBB target end-2027, Esenyurt section still in design (Karar 26 Apr 2026) — old text said "under
    construction" towards Bahçeşehir; population 536,797 at end-2025 (TÜİK ADNKS 2025 via Halk TV; was "half a
    million, 2022"); Secure Payment now "optional, ₺600 fee"; `/tax-calculator/` anchor said "property tax
    calculator" → "capital gains tax calculator" (EN/AR/RU); new bullet + FAQ on buying costs linking the title deed
    fee guide and `/turkey-property-tax-calculator/`. TÜİK October 2026 figures re-checked (Politikam/Hisse.net
    17 Nov 2026: 2,259, +0.9%, 1.7%, Russia 477, Iran 193, Iraq 159).
  - Internal links: urban transformation guide (published this morning, 0 incoming) now linked from Başakşehir
    (area table + risky-building step), Esenyurt selling (title-record step), Saudi and Iraqi guides (EN/AR/RU).
  - Mock installer run outside the repo: ok, 42 pages, 0 new broken internal links (only server-side assets / 2 old posts).
  - Next runs: 3 Dec November Yİ-ÜFE for the capital gains tool (TÜİK publishes 3 Dec 10:00); watch for a mandatory
    date / maximum blocking period for the Secure Payment System; Interior Ministry procedure for Decision 11994;
    shorter tool-page titles; refresh Iraqi guide (25 Nov) next; Saudi post still says "service fee" without the amount.
- 2026-12-03 (daily autopilot): new sell pillar *sell property in Turkey as a foreigner* (EN/AR/RU, cover facade/teal; keys/sage
  was rejected as a near-copy of the 25 Nov Secure Payment cover). New facts sourced today: EİDS listing authorisation
  mandatory for home sale listings since 15 Feb 2026 (Milliyet 6 Feb 2026; ministry 17 Sep 2024), Sözcü 26 Sep 2026 says a
  separate check for foreign-owned properties is being prepared (not in force); DASK rule RG 21 Aug 2026 No. 33347: seller's
  policy ends on the tapu registration date, buyer needs a new one, unused-premium refund on application (Gazete Vatan);
  consulate power of attorney valid without apostille (FFK Partner, May 2026). Not verified, so left out: the agent
  commission cap (Art. 20 of the regulation is paywalled), TKGM interpreter circular text.
  - Title deed fee post (EN/AR/RU, wording only): Secure Payment row and FAQ 7 said "small bank fee per party" → ₺600 per
    sale, deducted from the seller's payout.
  - Yİ-ÜFE November 2026: TÜİK published at 10:00 (+1.31% m/m, +28% y/y per Ekoturk), but no source with the index level
    (2003=100) was online by 11:00; next run must add `2026-11` to `data/tax-data.json` from two sources.
- 2026-12-03 (afternoon run, commit eabe77d, deployed, status ok, IndexNow 28 URLs): jobs 1 + 2 + 3.
  - Intent check: "Iraqis buying property in Turkey" / SERP = Shafaq News monthly news + agency guides, no tool /
    winnable yes / refresh `/blog/iraqis-buying-property-in-turkey-2026/` (no new URL).
  - Iraqi guide refresh (EN/AR/RU, `updated` → 2026-12-03: real changes): Central Bank of Iraq traveller allowance
    was "$2,000 monthly since July" → cut to $2,000 in July, once every two months from 18 Oct, back to $3,000 per
    application from 3 Nov 2026 (Shafaq News + 964media, 2 Nov), monthly up to 12 times a year since 27 Nov (The New
    Region, 27 Nov; Iraqi News headline agrees); new FAQ on the allowance; infographic regenerated. Residence-address
    section said districts are closed → now matches the closed-areas guide (reopening reported since June 2026, no
    official list, Fatih/Esenyurt disputed; Türkiye Today 6 Jun, CKAY Law upd. 19 Nov) and links it (EN/AR/RU).
    "Paying" row: Secure Payment optional, ₺600 per sale from the seller's payout. Source added for the 6,134
    cancelled-citizenship figure (Posta, 4 Aug 2026). Visa rules for Iraqis: no change found (search 3 Dec).
  - Sell pillar (published this morning, 0 incoming links) now linked from the Iraqi, Saudi, Esenyurt, non-resident
    tax and Secure Payment guides, `/tax-calculator/` related guides, the homepage FAQ (new question "Can I sell my
    property in Turkey from abroad?") and a new "Guides for sellers" block on `/free-property-valuation/` (EN/AR/RU;
    the valuation hub now links down to its 4 spokes). Mock build: 13–15 internal links per language version.
  - Fixes: valuation page AR/RU "capital gains tax" link pointed to the English calculator → language-specific URL.
    Saudi AR/RU said an unnamed "service fee", Esenyurt said "the buyer pays through" the Secure Payment System →
    optional + ₺600 fee (wording only, no `updated` bump); Onedio fee source added to 5 posts that quote ₺600.
  - Yİ-ÜFE November 2026: TÜİK released +1.31% m/m, +28.00% y/y on 3 Dec (Kocaeli Kent Gazetesi 10:02, Sultanhanı
    Gazetesi 12:27), but by the afternoon no source printed the 2003=100 index level (hakedis.org, ymm.net, parsekpro
    still end at Oct 5,998.51; TÜİK portal unreadable). Not added; the calculator falls back to October with its
    "not published yet" note. Haber Expres wrote "Yİ-ÜFE (2025=100)" with different annual figures (32.66%): check
    whether TÜİK still publishes the 2003=100 series before adding `2026-11`.
  - Mock installer run outside the repo: ok, 77 pages, 0 new broken internal links (only server-side assets / 2 old posts).
  - Next runs: add `2026-11` Yİ-ÜFE from two sources (and confirm the 2003=100 base); eligibility page is thin
    (227 words: worked example + FAQ); Interior Ministry procedure for Decision 11994; Secure Payment mandatory date;
    TÜİK November house sales (mid-Dec) for the Iraqi/Saudi guides; refresh buy-land guide (26 Nov) next.
- 2026-12-03 (owner request, commit a4f9c7a, deployed, status ok): 3D motion site-wide in `system/site-boost.css/js`
  (reference the owner liked: spacers.wannathis.one). Phones: page turns like a cube side between pages (View
  Transitions API, CSS only, header stays); desktop: light depth fade. Cards/sections rise and tilt in on scroll;
  reviews and homepage blog carousels snap to centre and turn in 3D on phones. SEO guard rails: transforms/opacity
  only (no CLS), on-screen elements shown at once (no LCP delay), nothing hidden without JS, same-site navigations
  only (visits from Google load as before), all off with prefers-reduced-motion. Owner approved after a phone demo.
- 2026-12-04 (daily autopilot): new apartment pillar *buy apartment in Istanbul as a foreigner* (EN/AR/RU, segment apartment;
  cover: new `floorplan` style in `tools/scenes.py`, teal — window/navy was a near-copy of the 27 Nov Saudi cover, skyline of the
  24 Nov citizenship cover, coast showed a Mediterranean resort). Intent check: "buy apartment in Istanbul as a foreigner" /
  SERP = generic agency and portal guides (globalpropertyguide, propertyturkey, law-firm blogs), no tool / winnable with
  current sourced rules / new URL (no existing page targeted the buyer process; it now links 10 spokes and tools).
  - New facts sourced today: VAT Law Art. 13/i exemption for non-resident foreign buyers of new homes (Law 7394 wording,
    in force 1 May 2022: price in FX, ≥50% before invoice and rest within a year per KDV GUT, 3-year resale rule; the March
    2026 omnibus-bill change to a partial exemption was withdrawn in committee, Yeni Şafak 6 Mar 2026); agent fee cap
    Regulation on Real Estate Trade Art. 20 (max 4% excl. VAT in total, equal split unless agreed, one fee if agency signs
    with both sides; Ministry of Trade Batman PDF + Lexpera); FX pricing: Tebliğ 2008-32/34 Art. 8(1)/(3) and HMB FAQ
    (non-residents not subject; Turkish citizens abroad count as residents); foreigner tax number via GİB Digital Tax Office
    (GİB FAQ) and foreigner ID number as tax number (TKGM Circular 2019/11). Not verified, so left out: that the tax number
    is free (only law-firm sources), consular route for a tax number, VAT rates, mortgage terms for foreigners.
  - Internal links back to the pillar from the Başakşehir guide and the title deed fee guide (EN/AR/RU, wording only).
  - Yİ-ÜFE November 2026 added to `data/tax-data.json`: 6,076.82 (2003=100). Sources: parsekpro.com (index table, 3 Dec 2026)
    and the TÜİK release figures reported by Kocaeli Kent Gazetesi (+1.31% m/m, +28.00% y/y), which with October 5,998.51
    and November 2025 4,747.63 (ymm.net, kikkararlari) bound the level to 6,076.79–6,077.20. All sources still label
    Yİ-ÜFE 2003=100 (the 2025=100 base is TÜFE only). ymm.net and kikkararlari had not yet filled November.
  - Mock installer run outside the repo: ok, 48 pages, 35 internal links in the new post, 0 missing.
  - No new site leads (leads.jsonl still 1 line, already in the sheet). Partner prospects: 3 added (Russia ×2, Kazakhstan).
  - Next runs: TÜİK November house sales (mid-Dec) for the pillar's market line; spokes *tax number Turkey foreigner*
    and *earthquake-safe apartment Istanbul*; Secure Payment mandatory date (Yeni Asır 30 Nov still calls it mandatory,
    the ministry says optional).
- 2026-12-04 (afternoon run, commit 4286d0a + log b65d300; deployed after the owner renewed the Hostinger sign-in (the
  connector had refused the connection during the run); status ok, commit b65d300, errors [], IndexNow 80 URLs; live
  `/turkish-citizenship-eligibility/` checked: rules table, examples, FAQ and FAQPage schema present): jobs 3 + 2 + 1 (fact fix).
  - `/turkish-citizenship-eligibility/` (EN/AR/RU; was ~227 words, now ~1,100): static rules table (route / minimum / holding
    period or term / legal basis), three labelled example results ($420k family, $250k home, $170k investor), 4 visible FAQ
    with FAQPage schema, related guides (citizenship, $150k permit, apartment pillar, closed areas, title deed fee, property
    tax calculator) and dated sources; lead now "rules in force on 4 December 2026". Table stacks into cards on phones
    (screenshots 390/1280 px, no horizontal page scroll). Facts: Decision 5554 (12 May 2022, RG 13 May 2022 No. 31834:
    Art. 20(2)(b) 250,000 → 400,000, in force one month later; new $500k private pension route; text via Alo Maliye);
    SPK page ($500k fund shares, 3 years); $200k residence for homes acquired since 16 Oct 2023, all cities, judged on the
    title deed sale price at the CBRT selling rate of the deed date, valuation report not accepted, 26 Apr 2022–15 Oct 2023
    purchases keep $75k/$50k (Göç İdaresi change via Cumhuriyet, Yeni Şafak, Politikam, all 30 Oct 2023, quoting Dr. Mustafa
    Koçak); Decision 11994 ($150k → 3 yrs, $200k → 5 yrs, half the term, spouse + minor children, Art. 4 excludes Art. 12 of
    Law 5901; Diken 18 Nov, Geçmez Hukuk 19 Nov 2026; Diken's headline says "dört yıl" but its body says five).
    Resmî Gazete PDF and TKGM citizenship guide could not be fetched today.
  - News checks: no Interior Ministry procedure for Decision 11994 found (Müşavirler Kulübü page updated 4 Dec still says
    "beklenmektedir"); no mandatory date for the Secure Payment System (only older "1 Aralık'ta zorunlu" articles).
  - Fact fix (wording only, no `updated` bump): Saudi guide (EN/AR/RU) said the valuation report evidences the $200,000
    residence threshold, and the closed-areas guide said "check the valuation" → the title deed sale price counts (sources
    above); Cumhuriyet added to both posts' sources.
  - Internal links to the 4 Dec apartment pillar (had 2 incoming): citizenship-2026 ("Choosing the right property"),
    $150k permit ("Which route fits you?"), Iraqi (money steps), Saudi (purchase steps) (EN/AR/RU, no `updated` bump),
    the eligibility page and the homepage FAQ "Can foreigners buy property in Turkey?". Mock build: 33 pages link to it.
  - Mock installer run outside the repo (IndexNow disabled in the copy): ok, 48 pages, 0 missing internal links on the
    eligibility pages, JSON-LD parses.
  - Next runs: Decision 11994 procedure; TÜİK November house sales (mid-Dec);
    shorter tool-page titles; refresh buy-land guide (26 Nov).
- 2026-12-04 (owner, Search Console): URL inspection first said "URL is not in property" (likely a www/http property was
  selected; the site is verified by the homepage meta tag, no DNS TXT, so properties are URL-prefix). Owner then got the
  sitemap read with **83 pages discovered**, which matches the live sitemap exactly (83 URLs, all https://landistanbul.com/).
  Advised: use the https://landistanbul.com/ property for URL inspection; request indexing ~10 money pages a day.
- 2026-12-05 (afternoon run, commit c2d257d, deployed, status ok, errors [], IndexNow 20 URLs (HTTP 200); live
  `/turkey-property-tax-calculator/` title checked): jobs 1 + 2 + 3 (titles).
  - Intent check: "buy land in Istanbul as a foreigner" / "can foreigners buy land in Turkey 2026" / SERP = generic
    guides (globalpropertyguide, Mondaq, Wise 31 Mar 2026, globalcitizensolutions, law-firm blogs, gov.uk), no tool /
    winnable yes with current sourced rules / refresh `/blog/buy-land-in-istanbul/` (no new URL). Wise covers land
    tax, financing, prices, building on your land; we added land tax (no prices: nothing sourced).
  - Buy-land refresh (EN/AR/RU, `updated` → 2026-12-05: real changes): costs table said the Secure Payment fee was
    "still to be announced" → ₺600 per sale under TKGM's guide, system optional in its first phase (Onedio 30 Nov,
    AA/Memurlar 30 Nov 2026); rules-table payment row said "through the Secure Payment System" → optional + fee;
    annual property tax on land 0.6% arsa / 0.2% arazi inside metropolitan municipalities, 0.3% / 0.1% elsewhere
    (PwC Türkiye "2026 Emlak Vergisi Oranları", released 18 Feb 2026) with link to `/turkey-property-tax-calculator/`
    (the post had no link to it) + note that a plot pays 3× a home's rate; new FAQ "How much property tax do you pay
    on land in Istanbul?"; residence paragraph: $200,000 title-deed-price rule for homes bought since 16 Oct 2023
    (Cumhuriyet 30 Oct 2023) and the $400,000 deed price / payments / valuation test for citizenship, linking the
    apartment pillar and the valuation report guide; link to the sell pillar; "as of November" → December;
    descriptions 152–157 chars. Not added (could not verify): which nationalities cannot buy, Zoning Law Art. 21
    building-permit wording (mevzuat.gov.tr not fetchable), any district where the 10% foreign cap is full.
  - Internal links to the 5 Dec valuation report guide (had 1 incoming, from citizenship-2026): title deed fee,
    citizenship revoked, apartment pillar (EN/AR/RU, wording only, no `updated` bump), buy-land, and the eligibility
    page related guides. Mock build: 33 pages link to it.
  - Tool-page titles ≤ 60 chars (were 65–71, brand or keywords cut in results): `/tax-calculator/` EN/RU dropped the
    " | Land Istanbul" suffix (taxcalc.php builds its own <title>, so page_head's auto-drop never applied);
    `/turkey-property-tax-calculator/` EN "…Annual Tax & Deed Fees", RU now leads with "Налог на недвижимость в Турции
    2026"; `/free-property-valuation/ru/` shortened. AR titles left (58–62 chars, narrow glyphs).
  - News checks: Secure Payment still optional (no ministry/TKGM date; Milli Gazete 1 Dec quotes a private expert
    calling it mandatory — not official, ignored); no Interior Ministry procedure for Decision 11994 found.
  - Mock installer run outside the repo (new mock in /home/claude/mock, IndexNow disabled in the copy): ok, 82 pages,
    0 new broken internal links (only the 2 old admin posts that exist live), all JSON-LD parses.
  - Next runs: Monday 7 Dec technical check + GBP post for the week of 7 Dec; refresh Esenyurt selling guide (26 Nov)
    and Saudi guide (27 Nov) next; TÜİK November house sales (mid-Dec); Decision 11994 procedure; Secure Payment
    mandatory date.
- 2026-12-06 (daily autopilot): new land spoke *emsal and zoning in Turkey* (`/blog/emsal-zoning-turkey/`, EN/AR/RU, segment
  land; cover isometric/navy — aerial_land/teal was a near-copy of the buy-land pillar cover). Intent check: "emsal zoning
  Turkey" / "what is emsal Turkey" / "check zoning status land Turkey" / SERP = deal-tr guide with calculator (30 Nov 2026,
  no legal citations, no exclusion cap, no lookup process), old Mondaq notes (2017–2018), academic PDFs, 2base glossary /
  winnable yes with article-level rules / new URL (narrower than the buy-land pillar, which links to it now).
  - Facts sourced today: PAİY Art. 4 KAKS=emsal and TAKS definitions, Art. 5(5) net parcel, 5(6) TAKS 40% default,
    5(8) excluded areas ≤30% of emsal-basis area, 5(12) no permit before parcellation is registered, 5(14) road frontage,
    Art. 23 setbacks 5/3/3 m (Alo Maliye consolidated PDF to 1 Jul 2026); July 2026 amendment (RG 1 Jul 2026: lifts 4+
    floors, pergolas/ornamental pools excluded up to 20% of garden, office→home within a year with 60% cap, re-permit after
    2 years; Evrensel); Jan 2026 amendment (fire escapes in setbacks 3.00/1.50 m, garage canopies; Hukuki Haber); DOP 45% cap
    kept, PARSİD, 30-day objections (CMS, RG 11 Sep 2025); e-Devlet district "İmar Durum Bilgisi Sorgulama" (Arnavutköy,
    Büyükçekmece, Esenyurt, Çekmeköy, Sancaktepe…), Büyükçekmece plan on display 26 Nov–25 Dec 2026; İBB E-Plan (1/5000,
    not official); invest.gov.tr 30 ha / 10% / 2-year project rule. Not used (could not verify verbatim): Art. 22 list of
    excluded spaces, the Jan 2026 parking/insulation wording, the RG text itself (resmigazete.gov.tr fetch not approved).
  - Internal link to the new guide from the buy-land pillar (EN/AR/RU, wording only, no `updated` bump).
  - News seen, not acted on (citizenship segment ran yesterday): Yeni Şafak 2 Dec 2026 "citizenship investors must sell
    forex to the Central Bank" — check against the TCMB instruction in the next citizenship run (eligibility texts quote
    only the USD thresholds, which are unchanged); imidaily: second sham-sale revocation operation (1,070 citizenships).
  - Next runs: sell segment (documents to sell / inherited property); TÜİK November house sales (mid-Dec).
  - Deployed commit b692b51: status ok, errors [], 54 pages from 18 files, images copied 7, IndexNow 15 URLs (HTTP 200).
  - No new site leads (leads.jsonl still 1 line, already in the sheet). Partner prospects: 3 added (Switzerland ×2, Malta);
    Azerbaijan candidates could not be verified on their own sites today (retry: villa.az, uniestate.az).
- 2026-12-06 (afternoon run, commit eaaf80b, deployed, status ok, errors [], `installed: /admin/includes/proptax.php`,
  54 pages, IndexNow 12 URLs (HTTP 200)): jobs 1 + 3 + 2.
  - Pick: title deed fee guide (GSC pos 7, SEO.md priority; never refreshed). News check found a real 2027 change.
  - Refresh `/blog/title-deed-fee-turkey/` (EN/AR/RU, `updated` → 2026-12-06: real change): on 1 Jan 2027 municipal
    tax values (the fee's minimum base) rise by the FULL revaluation rate 27.83%, not half — Law 7566 Art. 11 amended
    Property Tax Law Art. 29 (PwC bulletin 8 Dec 2025, Alomaliye/Mahmut Esen 21 Dec 2025, Hukukçular Evi 24 Nov 2026,
    Hisse.net 27 Nov 2026); rate confirmed by VUK General Communiqué No. 599, RG 24 Nov 2026 No. 33440 (AA via
    İstiklal and Hukukçular Evi, 24 Nov 2026). Example: 2026 tax value ₺5,000,000 → ₺6,391,500, 4% at the floor
    ₺255,660 instead of ₺200,000; President may lower the increase, no decision reported by 6 Dec. 4% rate itself
    unchanged ("as of 6 December 2026"). Annual-tax bullet now includes the 10% cultural heritage contribution.
    FAQ "Does the title deed fee change in 2027?" rewritten. 4 sources added.
  - `/turkey-property-tax-calculator/` (EN/AR/RU): result and worked example now show the 10% cultural heritage
    contribution collected with the property tax (Law 2863 Art. 12; regulation RG 22 Aug 2015 No. 29453) and the
    yearly total (₺5M tax value: ₺10,000 + ₺1,000 = ₺11,000, two instalments of ₺5,500); new FAQ "Will property tax
    in Turkey go up in 2027?" (+27.83%, ₺10,000 → ₺12,783 for the example); fixed the answer that said the value
    increase is "capped since 2026" (the 2×2025 cap was for the 2026 reassessment only); sources line updated.
    Calculator still uses 2026 figures (PT_DATA) — January job: 2027 TKGM fee, DKV threshold, confirm values.
  - Internal links to the emsal/zoning guide (published this morning, 1 incoming): agricultural land guide (zoning
    plan paragraph) and urban transformation guide (investor paragraph), EN/AR/RU, wording only, no `updated` bump.
    Mock build: 12 pages link to it.
  - Checked, not changed: no 2027 change to the 4% rate; 2027 TKGM service fee tariff not yet published; the
    "tapu harcı +88%" headlines are a 2027 budget revenue target, not a rate change.
  - Mock installer run outside the repo (new mock in /home/claude/mock, IndexNow disabled in the copy): ok, 54 posts,
    JSON-LD parses, calculator JS tested in Chromium (EN/AR/RU, 390 px, no errors, no horizontal scroll), 0 new
    broken internal links (only server-side assets and the 2 old admin posts that exist live).
  - Next runs: Monday 7 Dec technical check + GBP post for the week of 7 Dec (candidate: property tax 2027 / calculator);
    refresh Esenyurt selling guide (26 Nov) with TÜİK November data (mid-Dec) and Saudi guide (27 Nov); Yeni Şafak
    2 Dec "citizenship investors must sell forex to the CBRT" check; Decision 11994 procedure.
- 2026-12-07 (daily autopilot): new sell spoke *sell inherited property in Turkey* (`/blog/sell-inherited-property-in-turkey/`,
  EN/AR/RU, segment sell; cover keys/terracotta — make_cover picked chart via "tax", keys fits the topic and was not used in the
  last 4). Intent check: "sell inherited property in Turkey" / SERP = portal guides (propertyturkey, tekce, dda), law-firm notes
  (kulacoglu, IBA), globalpropertyguide; none combines 2026 tax figures, the court route for foreign heirs, co-heir options and
  the Law 7589 auction change / winnable yes / new URL (narrower than the sell pillar's one-bullet "Inherited" case).
  - Facts sourced today: notaries' regulation (RG 4 Oct 2011 No. 28074) Art. 5 — no notary certificate for foreigners/foreign
    element → sulh hukuk; foreign certificates need recognition (IBA 9 Jun 2026, Kulaçoğlu); MÖHUK Art. 20 Turkish law for
    immovables; TMK 495 children equal; 3-month rejection; VİVK Art. 1 scope, Art. 8 consulate filing, Art. 9 deadlines 4/6/8
    months, Art. 10(b) real estate at emlak vergisine esas değer (Lexpera); 2026 exemptions ₺2,907,136 / ₺5,817,845 and
    brackets 3M/7M/15M/30M/55M at 1/3/5/7/10% (Communiqué 57, RG 31 Dec 2025 No. 33124; KPMG, PwC); 6 instalments May/Nov
    and transfer only after full payment or guarantee (GİB heirs guide); no tapu harcı on intikal, service fee only, documents
    (Kazım Ceylan, FFK); Art. 35 limits/liquidation and 2-year registry rule (IBA); elbirliği unanimity, share transfer, conversion
    (Kulaçoğlu); mediation before partition since 1 Sep 2023 (Law 7445, HUAK 18/B); Law 7589 in force 31 Jul 2026: heirs-only
    first e-auction at 100% of appraised value, second auction from 50%, deposit, 5% fine, applies to auctions announced from
    31 Jul 2026, not if any share was bought/gifted (Milliyet 2 Aug, CNBC-e 14 Aug, Hukukçular Evi); GVK Mük. 80 inherited
    property not a capital gain (GİB guide 548, Example 2). Not used (unverified): TKGM 2026 intikal service fee amount
    (₺2,227 × coefficient per one law firm only), TMK 733 pre-emption time limits, typical court durations.
  - Internal links to the new guide from the sell pillar (special cases → Inherited) and the non-resident tax guide
    (inherited bullet), EN/AR/RU, wording only, no `updated` bump.
  - News check: no new rule for foreign sales/citizenship found today; Yeni Şafak 2 Dec "citizenship investors must sell forex
    to the CBRT" still pending a check in the next citizenship run.
  - Deployed commit 968ec7e: status ok, errors [], 57 pages from 19 files, images copied 7, IndexNow 18 URLs (HTTP 200).
  - Section 7: November Yİ-ÜFE already in tax-data (added 4 Dec). No lead-tool threshold changed.
  - No new site leads (leads.jsonl still 1 line, already in the sheet). Partner prospects: 4 added (Germany ×2 Turkish-inheritance
    law firms, Azerbaijan ×2 agencies; DMA Group marked weak). villa.az / uniestate.az still not verifiable on their own sites.
  - Next runs: apartment or citizenship segment (citizenship: check the CBRT forex rule); TÜİK November house sales (mid-Dec).
- 2026-12-07 (afternoon run, Monday, commit 665296f, deployed, status ok, errors [], IndexNow 88 URLs (HTTP 200: the
  blog-extra.css hash changed on every page); push first failed with GitHub 403 until the owner reconnected the Claude
  GitHub app; live sitemap now shows lastmod 2026-12-04 for / and 2026-12-05 for /tax-calculator/):
  jobs 6 (technical check) + 1 (refresh) + 2 (links) + GBP draft.
  - Technical check on a fresh mock outside the repo (/home/claude/mock, stub homepage + stub sitemap, IndexNow disabled
    in the copy): 89 pages, 89 sitemap URLs (every page listed, no loc without a page), 85 JSON-LD blocks all parse,
    0 Critical. claude-seo was not cloned (this session's GitHub access is limited to our repo), so the same checks ran
    with a local script: title/description/canonical/robots/viewport/one H1/heading levels/hreflang reciprocity +
    x-default/JSON-LD/HowTo+AggregateRating/img width+height+alt/lazy first image/internal links/sitemap coverage.
    Live homepage head checked through the connector (title, description, canonical, viewport, OG/Twitter ok); live
    robots.txt allows all + sitemap line. Only leftovers: the 2 old admin posts and 3 root images (exist live), 2 Unsplash
    legacy card images without dimensions (inside a fixed 4:3 box, no layout shift).
  - Fixed in templates: blog index EN/AR/RU jumped H1 → H3 (card titles) → cards are H2 now, same look via
    `.blog-list-grid .blog-card h2` in blog-extra.css (copy of the live `.blog-card h3` rule, Arabic rule extended);
    AR/RU blog index titles were "مدونة العقارات — Land Istanbul" / "Блог о недвижимости — Land Istanbul" → keyword titles
    like EN; all three index descriptions rewritten (EN one was generic "insights… market analysis"); property tax
    calculator descriptions EN 165 → 156, RU 166 → 156 chars; sitemap lastmod of the two static entries (/ and
    /tax-calculator/) was frozen at 2026-04-20 → installer now writes each file's real modification date (both files
    are only rewritten on a change, so no fake freshness). Mock re-run: idempotent, sitemap untouched on 2nd run.
  - Intent check: "Saudis buying property in Istanbul" / SERP = news (Hürriyet Daily News, Sabq, Daily Sabah 2023) and
    agency guides (deal-tr 2025, antalyahomes, emlakplatform, skylineholding) / winnable yes / refresh
    `/blog/saudis-buying-property-in-istanbul/` (no new URL).
  - Saudi guide refresh (EN/AR/RU, `updated` → 2026-12-07: real changes): holiday-let fines were the 2023 statutory
    amounts → 2026 amounts ₺180,617 per home, ₺903,088, then ₺1,806,177 (Alo Maliye 19 Dec 2025, 25.49% revaluation,
    VUK 585; Av. Mert Çelik 9 Aug 2026 for the per-home sequence; arithmetic checked: 100,000 × 1.4393 × 1.2549);
    new rule since 31 Dec 2025: online listings must show the permit number, platforms remove unpermitted ads within
    24 h of a warning (CNN Türk 31 Dec 2025); "not among the top nationalities" → "not in the top five" + September 2025
    Saudis 6th with 72 homes (Sabq 19 Oct 2025, TÜİK) + October 2026 leaders Russia 477 / Iran 193 / Iraq 159 (NTV
    17 Nov 2026); November 2025: 70,979 Saudi visitors, first among Arab countries (Sabq 11 Jan 2026); title deed step
    now says the fee base is never below the municipal tax value and that floor rises in January 2027 (link to the
    title deed fee guide; PwC bulletin 2025/35 added); running costs: two property-tax instalments (by 31 May / 30 Nov)
    + link to `/turkey-property-tax-calculator/`; selling: link to the non-resident tax guide; new FAQ "What does it
    cost each year to keep a home in Istanbul?"; holiday-let FAQ mentions the permit number; "as of November" →
    December. 6 sources added. Not used: PwC property-tax rate page (fetch not approved) → no rate restated in this
    post, the calculator link carries it; emlakkulisi "₺124 million fines" (page not readable).
  - Pending item closed: Yeni Şafak 2 Dec "citizenship investors must sell forex to the CBRT" — article not found;
    search results point to the existing rule (TCMB instruction on forex sales for citizenship; Medyascope 6 Jan 2022,
    not opened) and the citizenship guide already covers it (bank converts the currency, DAB certificate). No change.
  - GBP post drafted for the week of 7 Dec: title deed fee and the 1 January 2027 tax-value rise (seo/gbp-posts.md).
  - Next runs: TÜİK November house sales (mid-Dec) → Esenyurt selling guide + Iraqi/Saudi figures; refresh citizenship
    revoked (27 Nov) and agricultural land (28 Nov) guides; January: 2027 TKGM fee, DKV threshold, Law 7464 fines.
- 2026-12-08 (daily autopilot): new apartment spoke *Turkish tax number for foreigners* (`/blog/turkish-tax-number-for-foreigners/`,
  EN/AR/RU, segment apartment; cover passport/plum — make_cover would pick chart via "tax", passport fits the topic and was not
  used in the last 4). Intent check: "Turkish tax number for foreigners" / SERP = agency and law-firm guides (tekce updated
  7 Dec 2026, ikamet, Ongur/Mondaq, corpenza), university how-tos, the GİB form / winnable yes (none combines the online form's
  entry-record check, the 99-number rule, the June 2026 MASAK remote-onboarding rule and the Secure Payment bank link) / new URL
  (the buy-apartment pillar covers it in three sentences and now links down to it).
  - Facts sourced today: GİB FAQ (Digital Tax Office menu + query menu); Sabancı IRO (fill per passport, leave foreigner ID
    empty, dd.mm.yy, name as at entry, PDF; tax office desk); Uludağ (free, PDF letter, tax offices take applicants after
    a failed online check; passport + copy + petition); GİB KVDB (petition + notarised passport copy; no tax number needed
    with a foreigner ID); VKN Communiqué No. 4 (RG 22 May 2010 No. 27588) foreigner ID = tax number from 1 Jul 2010 (Alo
    Maliye, article body via summary); FFK (27 Jul 2026) many foreigners hold both numbers, banks may ask for either/both, YKN
    11 digits; Ongur (same day in person, free, proxy); MASAK Communiqué No. 32 (RG 27 Jun 2026 No. 33293): NFC passport +
    video, address within 3 months, no transfers/withdrawals before, own-name accounts in/out, risky countries refused
    (AA via Memurlar.net, Alo Maliye); Hukukçular Evi (19 Nov 2026) residence permit not a legal requirement, source-of-funds
    documents, DAB; Hesapkurdu (8 Oct 2026) documents incl. hotel booking address, remote opening not yet widespread.
    Not used (unverified): TKGM 2022 forex-conversion circular and Circular 2019/11 (fetch not approved) → DAB mentioned only
    for citizenship; consulates as a tax-number channel (konsolosluk.gov.tr FAQ silent); SPK Sept 2026 remote-ID rule
    (Resmî Gazete page unreadable; applies to brokers, not banks); "90-day" need threshold (no legal source).
  - Internal links to the new guide from the buy-apartment pillar (tax number step) and the Secure Payment guide (foreign
    buyers need an account), EN/AR/RU, wording only, no `updated` bump.
  - News check: no new rule for foreign buyers/citizenship found today; Milli Gazete 5 Dec: 2027 döner sermaye tariff not
    final yet (title deed fee rate unchanged at 4%) → January check.
  - Section 7: November Yİ-ÜFE already in tax-data (added 4 Dec). No lead-tool threshold changed.
  - Deployed commit be0d102: status ok, errors [], 60 pages from 20 files, images copied 7, IndexNow 27 URLs (HTTP 200);
    EN/AR/RU pages present on the server.
  - No new site leads (leads.jsonl still 1 line, already in the sheet). Partner prospects: 5 added (Qatar: International Law
    Chambers, Just Real Estate; Kuwait: North Immigration; Iraq: Roya IQ (Erbil), Chestertons Iraq (Baghdad)). Verified
    backups not added: Mirage International Property Consultants (Qatar), DM Consultant Kuwait.
  - Next runs: citizenship or land segment (land: Arnavutköy / airport corridor; citizenship: off-plan for citizenship);
    TÜİK November house sales (mid-Dec).
- 2026-12-08 (afternoon run, commit e03e6f1, deployed, status ok, errors [], 60 pages from 20 files, IndexNow 18 URLs
  (HTTP 200); live `/blog/turkish-citizenship-revoked/` checked: new description, modified_time 2026-12-08): jobs 1 + 2 + 5.
  - Intent check: "Turkish citizenship revoked" / SERP = news (Gulf News, Türkiye Today, IMI Daily, Daily Sabah), law-firm
    explainers (istanbullawyerfirm 12 Oct, Serka), Wikipedia, NVİ law PDF / winnable yes with dated legal detail none of the
    news pages give / refresh `/blog/turkish-citizenship-revoked/` (no new URL).
  - Citizenship-revoked refresh (EN/AR/RU, `updated` → 2026-12-08: real changes): new H2 + FAQ "Do you lose your property
    in Turkey if your citizenship is cancelled?" — Law 5901 Art. 33: liquidation within one year only if the decision orders
    it, otherwise Treasury sale with proceeds in the owner's name (not confiscation), a lawsuit postpones it (33/2), binds
    only the named person, no start date in the law; criminal seizures (1,045 + 2,011 properties) separate (Hukukçular Evi
    2 Nov 2026; Art. 33 text quoted in Hukuki Haber 23 Sep 2026). Law table: two decisions / two courts (Presidential
    decision → Danıştay; eligibility certificate → administrative court), 60 days from the day after written notice,
    filing does not stop the decision (İYUK 27), Regulation Art. 58 exceptions (child born later, spouse by marriage) as
    lawyers read it; new paragraph on Danıştay 10th Chamber 24 Sep 2025 (E. 2025/384, K. 2025/4034): spouse/children
    may sue against the investor's principal decision. Timeline: Babatak indictment 25 Feb 2026 (Sept 2025 operation,
    451 investors / 1,198 people, USD 181.2M, 105 defendants, Büyükçekmece 5th Criminal Court; Sabah); 21 Sep operation
    corrected to AA figures (13 provinces, 73 detained not 72, 263 investors + 807 family, USD 72.25M) + 33 remanded
    (NTV 25 Sep). "As of late November" → explicit check line "8 December: no new operation or ministry figure since
    21 September"; "no settled court practice" → "no published ruling on a 2026-operation buyer found". Descriptions
    mention property (146/147/153 chars). 6 sources added. Not used: "since 11 Feb 2026: 458 investors / 1,393 people"
    (law firms disagree: 443/1,358); NVİ law PDF (robots unreachable) → Art. 33 via two law-firm sources.
  - Internal links to the tax-number guide (published this morning, had 2 incoming): citizenship-2026 (tax number step),
    Iraqi and Saudi guides (tax number step), sell pillar (documents table: 99 ID may be the number on file), revoked
    checklist (payment row), EN/AR/RU, wording only, no `updated` bump. Mock: 30 pages link to it.
  - Quality pass on the agricultural land guide (EN/AR/RU, wording only, no `updated` bump: rules re-checked, nothing
    newer than the 4 Aug 2026 bağ evi amendment): unsourced "most guides were written before" claim → "guides written
    before 2026 do not reflect these changes"; EN comma splice in the zoning-plan paragraph fixed; step 7 now budgets
    the 4% title deed fee (link to the title deed fee guide); inherited-farmland paragraph links the inherited-property
    guide. Alt texts checked (cover + infographic describe the content).
  - Mock installer run outside the repo (new /home/claude/mock, stub homepage + sitemap, IndexNow disabled in the copy):
    ok, 60 pages, 1 H1 each, JSON-LD parses, heading order H1 → H2 on the revoked page, 0 new missing internal links
    (only server-side assets and the 2 old admin posts that exist live). GBP post for the week of 7 Dec already drafted.
  - Next runs: TÜİK November house sales (mid-Dec) → Esenyurt selling guide + Iraqi/Saudi figures; refresh non-resident
    tax guide (29 Nov, GSC pos 40) and urban transformation (2 Dec); Monday 14 Dec technical check + GBP post;
    January: 2027 TKGM fee, DKV threshold, Law 7464 fines.
- 2026-12-09 (daily autopilot): new citizenship spoke *off-plan property for Turkish citizenship*
  (`/blog/off-plan-property-turkish-citizenship/`, EN/AR/RU, segment citizenship; cover construction/terracotta, picked by
  make_cover via "off-plan", not in the last 4). Intent check: "off-plan property Turkish citizenship" / SERP = invest.gov.tr,
  law-firm and agency guides (istanbullawyerfirm Aug 2026, corpenza Aug 2026, Mondaq, antalyahomes, istanbulhomes,
  propertyturkey) / winnable yes (none quotes Art. 20(2)(b) with the two routes, the TKGM 2024/2 permit-age limits and the
  Law 6502 exit-rights vs 3-year-lock conflict) / new URL (citizenship-2026 and valuation-report cover off-plan in one line
  each; both now link down to it).
  - Facts sourced today: Citizenship Regulation Art. 20(2)(b) (Lexpera consolidated v8, last amended 12 Dec 2023, RG 32397):
    kat mülkiyeti/kat irtifakı, notarised sale promise, ≥ $400k paid "peşin", 3-year no transfer/terkin commitment annotated;
    NVİ Usul ve Esaslar Art. 8 (conditions kept for the period, else cancellation under Law Art. 31); TKGM 2024/2 (as in the
    valuation guide); Law 6502 (TSB text): Art. 40(2) info form 1 day, 40(3) permit first, 41 notary/registry, 43 14 days,
    45 24 months with 2/4/6/8% + fees, refund 180 days; Law 7392 (RG 1 Apr 2022 No. 31796) Art. 44(1) 48 months from
    1 Oct 2022 (was 36); Pre-paid Housing Regulation (Lexpera, 2022 version) Art. 6 (no payment before contract, void
    otherwise), Art. 12 (30+ homes: completion insurance or bank letter / hakediş / linked loan); single-contract rule via
    Corpenza (citing TKGM FAQ, 3 Aug 2026) and Mondaq/Paldimoglu (20 Aug 2026); 5-year annotation (Tapu Kanunu 26) and
    TMK 1009 via Av. Bilal Alyar (12 Nov 2026), attributed as "as lawyers summarise it".
    Not used: TKGM Kılavuz/SSS PDFs (fetch returned site shell); Tapu Kanunu 26 verbatim (PDF unreadable) → attributed;
    Yargıtay view that the annotation is not removed automatically (old, conflicting) → left out; "renewable annotation"
    (istanbullawyerfirm, unsupported); Hürriyet "1 extra year" (bill text, not enacted) → left out.
  - News check: no new citizenship/foreign-buyer rule found (TEMOBİR and Ekonomi Gazetesi items are old; IMI Daily June 2026:
    no CBI threshold change). Section 7: nothing due (November Yİ-ÜFE added 4 Dec). No lead-tool threshold changed.
  - Internal links to the new guide from the citizenship-2026 guide (off-plan bullet) and the valuation-report guide
    (off-plan promises bullet), EN/AR/RU, wording only, no `updated` bump.
  - Deployed commit 6ad165b: status ok, errors [], 63 pages from 21 files, images copied 7, IndexNow 21 URLs (HTTP 200);
    EN/AR/RU pages present on the server. Follow-up commit: Art. 6 regulation citation added to the "invalid" sentence.
  - No new site leads (leads.jsonl still 1 line, already in the sheet). Partner prospects: 5 added (UK: La Vida Golden Visas,
    Collyer Bristow Turkey practice, Spot Blue International Property; UAE/Abu Dhabi: CIC Creative Integrated Consultancy;
    Saudi Arabia/Jeddah: ISS Relocations). Verified but not added: Fly High Abroad (weak Turkey mention), Reportage
    (developer, competitor), Benham and Reeves Turkey Desk (London property only). Austria/Belgium/Sweden: none verifiable today.
  - Next runs: land segment (Arnavutköy / airport corridor) or sell (documents to sell property in Turkey); TÜİK November
    house sales (mid-Dec).
- 2026-12-09 (afternoon run, commit dfdf6a0, deployed, status ok, errors [], `installed: /admin/includes/eligibility.php`,
  images copied 3, 63 pages from 21 files, IndexNow 12 URLs (HTTP 200); live `/blog/tax-on-selling-property-in-turkey-non-resident/`
  checked: new description): jobs 1 + 2 + 4.
  - Intent check: "tax on selling property in Turkey non-resident" / SERP = guides (Wise ×2, propertyturkey 5-year rule EN/RU,
    globalpropertyguide, iworld, globalcitizensolutions, nomadcapitalist), no tool / winnable yes with dated GİB rules and 2027
    figures / refresh `/blog/tax-on-selling-property-in-turkey-non-resident/` (never refreshed; GSC pos 40), no new URL.
  - Non-resident tax refresh (EN/AR/RU, `updated` → 2026-12-09: real changes): new H2 "Selling around 1 January 2027": exemption
    per calendar year (GİB guide 591), 2027 amounts rise with the 27.83% revaluation rate (VUK Communiqué 599, RG 24 Nov 2026
    No. 33440; Hukukçular Evi), 2027 exemption ₺191,745 per news calculation (CNBC-e, Ekonomist, Timeturk, all 3 Nov 2026),
    official figure not published by 9 Dec (2026 figures came on 31 Dec 2025), title deed fee floor rises 27.83% (link to the
    title deed fee guide), five-year date in early 2027, calculator uses 2026 figures for a 2027 date and says so (checked in
    taxcalc.php `not_pub`); acquisition date for off-plan / notarised sale promise = title registration, exception for proven
    earlier actual use (GİB guide 591 Example 10 + p. 12–13); below-exemption filing: guide 548 p. 13 "no annual return",
    p. 14 15-day rule has no threshold → accountant confirms (was "guide does not spell out"); 2026 tariff now cites
    Communiqué No. 332 (PwC bulletin 2026/02, KPMG 2 Jan 2026); 2 FAQ (off-plan five-year date, 2027 exemption); descriptions
    mention 2027 (154/141/149 chars); infographic step 3 "goes through" → "can go through" the Secure Payment System (optional
    in its first phase), regenerated EN/AR/RU. 3 sources added. Not used: Bloomberg Tax 20 Feb 2026 on GİB Publication 583
    (paywalled); 2027 income tax brackets (only estimates found); penalty amounts for a late one-off return (not in the guides).
  - Internal links to the off-plan citizenship guide (2 incoming this morning): non-resident guide (five-year bullet), apartment
    pillar ("Put the deal in writing" step), `/turkish-citizenship-eligibility/` related guides (EN/AR/RU, wording only, no
    `updated` bump on the pillar); the off-plan guide now links the non-resident guide (sell-after-lock paragraph). Mock: 27 pages
    link to it.
  - plan/topics.md (job 4, last done 28 Nov): clusters header updated; SERP checks today: "documents needed to sell property in
    Turkey" → same general selling guides as the pillar (Wise, TKGM procedures guide, Mondaq) → no separate URL, improve the sell
    pillar's documents section; "sell property in Turkey from abroad power of attorney" → consulate POA templates + POA guides →
    merged "buy remotely" + "sell from abroad" into one POA topic; "can foreigners get a mortgage in Turkey" → guides + bank
    pages, winnable → added (apartment). Country sell pieces must stay country-specific and link the non-resident guide.
  - Mock installer run outside the repo (/home/claude/mock, stub homepage + sitemap, IndexNow disabled in the copy): ok, 63 pages,
    1 H1 each on the edited pages, heading order fine, JSON-LD parses, 0 new missing internal links (only server-side assets and
    the 2 old admin posts that exist live).
  - Open check for a later run: the apartment pillar says the foreigner valuation report is "valid for three months", the valuation
    report guide says 12 months (TKGM 2024/2 as updated 28 Sep 2026). Could not verify today (memurlar.net PDF fetch not approved);
    re-check the circular and align both posts.
  - Next runs: TÜİK November house sales (mid-Dec) → Esenyurt selling guide + Iraqi/Saudi figures; urban transformation refresh
    (2 Dec); valuation validity check above; Monday 14 Dec technical check + GBP post for the week of 14 Dec; late Dec / January:
    GVK communiqué with the official 2027 exemption and brackets → tax-data.json, `/tax-calculator/`, this guide; 2027 TKGM fee,
    DKV threshold.
- 2026-12-10 (daily autopilot): new land spoke *Canal Istanbul land* (`/blog/canal-istanbul-land/`, EN/AR/RU, segment land;
  cover aerial_land/sage, picked by make_cover via "land", not in the last 4). News-driven: the Ministry's Art. 18 land
  readjustment in the Yenişehir reserve building area (approved 14 Oct 2026, displayed 11 Nov 2026 for 15 days). Intent check:
  "Canal Istanbul land investment" / SERP = news only (Duvar, bianet, al-monitor, BirGün, National Geographic) + one tekce
  listing, no buyer guide / winnable yes / new URL (no post mentioned Kanal İstanbul). "Arnavutköy land for sale" SERP =
  listings only (rightmove, aplaceinthesun, tekce, emlakjet) → Arnavutköy topic narrowed in plan/topics.md. Rubric (EN):
  content 28, SEO 23, E-E-A-T 13, technical 15, AI citation 13 = 92, zero P0.
  - Facts sourced today: Uraloğlu "not a primary priority", built "when financing eases" (Karar 13 Mar 2026); "not on our
    agenda today… will definitely do it", $15–20 bn, foundation summer 2021 (Daily Sabah 1 May 2025); Sazlıdere bridge as the
    start (CNN Türk Sep 2023); stage-1 plans approved 15 Jul 2021, annulled by Istanbul 11th Adm. Court 14 Feb 2024 (İBB
    suit), final 1 Jul 2024 (bianet); 5th Adm. Court annulment of reserve-area decision + 1/100,000 change 23 Dec 2024, lifted
    on appeal 4 Feb 2025 (Nefes); 5th Adm. Court stay of the "European Side Reserve Building Area" decisions, ÇED case pending
    at Danıştay (Evrensel 23 Nov 2025); Art. 18 readjustment for stages 1–3 approved 10 Jan 2022 (Sözcü 17 Jan 2022), withdrawn
    Jul 2022 (Emlak Manşet); Feb 2026 plan changes Boyalık/Baklalı/Dursunköy (Karar 14 Feb 2026); Nov 2026 readjustment:
    12 neighbourhoods per Arnavutköy municipality (Yeniçağ, 12punto 14 Nov 2026), 15 neighbourhoods, ~10,800 ha, approval
    14 Oct 2026, local estimates on 45% and shared parcels, registration, Ministry warning 16 Nov (Emlak Manşet 21 Nov 2026);
    Kurum "only social housing" (12punto); reserve area under Law 6306: Presidency plans + readjusts, 15-day display, urgent
    expropriation, 30 days to sue (Kulaçoğlu Law 1 Nov 2026); 45% DOP cap (CMS 2025); foreigner rules (invest.gov.tr); İSKİ:
    water refused to "kaçak" TOKİ homes (BirGün 18 May 2025), projects fail basin regulation, dam = 14% of European side's
    water, 713 permits challenged at 9th Adm. Court per İBB sources (Karar 13 Aug 2026); Kuwaiti developer's 164,446 m² plot,
    forged board decision, assets frozen (IntelliNews 31 May 2025).
    Not used: istanbul.csb.gov.tr askı notice (fetch not approved in time) → news reports cited, directorate named without a
    link; parcel counts 14,374 → 8,083 (a local outlet's own calculation) → only "local estimates" wording; Kurum's "1.7 million
    homes" (implausible, unverified); İBB's $65 bn / 500 bn TL figures (claims); 2022–2023 TOKİ tender details (old); route
    length (no source opened).
  - Deployed commit d76ad5a: status ok, errors [], 66 pages from 22 files, images copied 7, IndexNow 18 URLs (HTTP 200);
    EN/AR/RU pages present on the server (titles checked).
  - Internal links to the new guide from the buy-land pillar ("future zoning" pricing bullet) and the emsal guide (45% example),
    EN/AR/RU, wording only, no `updated` bump.
  - News check: no new foreigner-purchase, citizenship or residence rule found today. Section 7: nothing due (November Yİ-ÜFE
    added 4 Dec; 2027 exemption/tariff not yet official). No lead-tool threshold changed.
  - No new site leads (leads.jsonl still 1 line, already in the sheet). Partner prospects: 3 added (Russia/Moscow: Mircare,
    Intermark Real Estate; Kazakhstan/Almaty office: REVERA law group). Checked but not added: iWorld (Istanbul office, partial
    competitor), Astons and Gurcan Partners (Istanbul offices), Terra Real Estate and RestProperty (Turkey-based), Migronis
    (conflicting thresholds, no contacts), Passportivity (Dubai only; candidate for a Gulf day), Kazakhstan Sotheby's (no Turkey).
    Continental Europe: none verifiable today; SUNSHINE HOMES s.r.o. (Prague) to re-check (own site did not open).
  - Next runs: TÜİK November house sales (mid-Dec); land: Silivri–Çatalca or Gulf investors buying land; re-check the
    November 2025 reserve-area stay and the readjustment's registration for a Canal Istanbul refresh.
- 2026-12-10 (afternoon run, commit 98f5192, deployed, status ok, errors [], 66 pages from 22 files, IndexNow 12 URLs
  (HTTP 200); live `/blog/urban-transformation-istanbul/` head checked): jobs 1 + 5 (fact consistency) + 2.
  - Intent check: "urban transformation Istanbul foreign owners" / SERP = academic papers and news (bianet, nextcity),
    no owner or buyer guide / winnable yes / refresh `/blog/urban-transformation-istanbul/` (never refreshed), no new URL.
  - Urban transformation refresh (EN/AR/RU, `updated` → 2026-12-10: real changes): amounts now cited to the consolidated
    text of Presidential Decision No. 8189 (Lexpera, last amended 27 Feb 2026) instead of law-firm summaries; added from the
    decision text: no income or credit-score check for the loan (Art. 3(10)); grant and loan paid to the contractor in three
    instalments by construction stage (Art. 3(7)); contracts only for buildings approved as risky under Law 6306
    (Art. 3(13)); the ₺125,000 tahliye support goes to whoever lives in or uses the unit, owners, tenants or limited-right
    holders (Art. 3(6)). Foreign-owner note rewritten: the beneficiary is the owner (Art. 2(g)), natural or legal persons
    (Art. 3(1)), no nationality or T.C. ID condition in the text, no official statement either way → ask in writing; new FAQ
    "Can foreign owners get Yarısı Bizden support in Istanbul?"; "as of" date → 10 December. Extension to 31 Dec 2027 by
    Decision No. 11902 (RG 20 Oct 2026) re-confirmed by Medya Hattı (20 Oct 2026) and devrimbozkurt.av.tr (Yeniçağ says
    "September", outlier). News check: no new Law 6306 change after 20 Oct 2026 (Şantiye, Doğayı Dinle 16 Nov 2026 still
    show the same amounts; the Oct 2025 tax bill's special-account item is old). 2 sources added.
    Not used: Feb 2026 amending decision number/RG issue (10960 / 33181 read from Lexpera tags only, unverified);
    Doğayı Dinle 30/30/30/10 payment split (conflicts with the decision's three stages); mevzuat.gov.tr PDF (robots block).
  - Valuation report fact fix (open check from 9 Dec), apartment pillar + sell pillar, EN/AR/RU, wording only, no `updated`
    bump: "valid for three months" (2019 rule) → usable in land registry transactions for 12 months under TKGM circular
    2024/2 as updated 28 Sep 2026 (III.1 "kullanım süresi 12 aydır"); "the buyer usually orders it" → the owner/seller
    applies on Web Tapu (circular III.1), buyer and seller agree who pays; "declared price cannot be lower" → "should not be
    lower" (circular III.2.k: market value is the basis; the explicit rule is only in the 2019 reports). Circular 2024/2 added
    as a source to both posts; the sell pillar now links the valuation report guide. Both pillars now match the valuation
    and citizenship guides.
  - Internal links: urban transformation guide → Canal Istanbul land guide (reserve building areas under the same law) and
    back (Law 6306 anchor in the reserve-area section), EN/AR/RU. Mock: Canal Istanbul guide linked from 7 pages, urban
    transformation from 13.
  - Mock installer run outside the repo (fresh /home/claude/mock, stub homepage + sitemap, IndexNow disabled in the copy):
    ok, 66 pages, 1 H1 each on the edited pages, no heading jumps, JSON-LD parses (8 FAQ questions on the urban page), 0 new
    missing internal links (only server-side favicon/CSS assets that exist live). GBP post for the week of 7 Dec already drafted.
  - Next runs: TÜİK November house sales (mid-Dec) → Esenyurt selling guide + Iraqi/Saudi figures; closed-areas guide refresh
    (1 Dec, never refreshed); Monday 14 Dec technical check + GBP post for the week of 14 Dec; late Dec / January: official
    2027 exemption and brackets, 2027 TKGM fee, DKV threshold.
- 2026-12-11 (daily autopilot): new sell spoke *Selling property after Turkish citizenship*
  (`/blog/sell-property-after-turkish-citizenship/`, EN/AR/RU, segment sell; rotation: last sell post 7 Dec, land yesterday).
  Cover appraisal/navy (make_cover first picked chart/navy; switched to appraisal because the valuation-report scene matches the
  "price against comparables" advice and the valuation CTA; not in the last 4). Intent check: "sell property after Turkish
  citizenship" / SERP = law-firm and consultancy guides (istanbullawyerfirm, deal-tr, emlakplatform, IMI Daily, uglobal Q&A),
  no tool / winnable yes / new URL (pillars only mentioned the lock in one line each). Rubric (EN): content 27, SEO 23,
  E-E-A-T 14, technical 14, AI citation 14 = 92, zero P0. EN 2,127 words, 7 H2, 7 FAQ, 8 outbound links.
  - Facts sourced today: TKGM guide to the citizenship regulation (Lexpera text, "geçerli 01/02/2024"): annotation wording
    "3 yıl içerisinde satılmayacağı yönünde taahhüdü vardır"; terkin "üç yıllık sürenin dolması halinde malikin talebi üzerine";
    early terkin on request after the certificate, population directorate informed "ivedilikle"; transfer back to the previous
    owner after the period reported for review (item 8); "Bir taşınmaz sadece bir kez vatandaşlık edinimine konu edilebilir"
    (item 7); properties registered to TVK 12(1)(b) citizens excluded (item 4) and second-hand ones transferred by them or any
    foreigner to a Turkish citizen/company in the last 3 years (item 3). ER&GUN&ER (12 Oct 2026): 3 years from registration or
    later commitment date, identity update to T.C. ID before lifting/selling, documents, service fee only. Hukukçular Evi
    (2 Nov 2026) vs ER&GUN&ER on early-sale consequences (shown as a disagreement). IMI Daily (25 Nov 2026): citizenship does
    not expire because the investor sells. NVİ name-equivalence instruction (18 May 2022, no expiry). Reused from siblings:
    GİB 591 (₺150,000, 5 years, Yİ-ÜFE ≥10%), CNBC-e ₺191,745 for 2027 (pending official), PwC 15–40%, Treasury FAQ on Decree 32,
    VAT 13/i 3-year rule, Sabah Oct 2026 TÜİK 2,259/131,072, Secure Payment optional + ₺600, EİDS 15 Feb 2026, Law 7566 penalty,
    $200,000 deed-price residence rule.
    Not used: TKGM PDFs on tkgm.gov.tr (served as HTML, no text) → Lexpera copy of the guide; Regulation Art. 20 on Lexpera
    (fetch not approved in time) → quoted only through the guide; any claim on how many citizenship buyers' locks end in 2026
    (no source) → "owners who bought in late 2023" only; a dollar/lira worked example (rates not sourced) → explained in words.
  - Deployed commit 60ded9d: status ok, errors [], 69 pages from 23 files, images copied 7, IndexNow 24 URLs (HTTP 200);
    EN/AR/RU pages present on the server (head checked), 7 images in blog-images/auto.
  - Internal links to the new guide from the sell pillar (citizenship special case) and the citizenship pillar ("sell after
    three years"), EN/AR/RU, wording only, no `updated` bump.
  - News check: no new foreigner-purchase, citizenship, residence or seller-tax rule today (NTV "tapuları 31 Aralık'a kadar
    alın" item is from Dec 2025; 2027 exemption still a press calculation). Section 7: nothing due (November Yİ-ÜFE added 4 Dec).
    No lead-tool threshold changed.
  - No new site leads (leads.jsonl still 1 line, already in the sheet). Partner prospects: 4 added (Gulf: Reach Immigration,
    Riyadh/Jeddah/Khobar/Kuwait, note: also a Başakşehir branch; Europe: Guard Advokater AB Stockholm, Advokat Wien Vienna,
    M & S Molina Abogados Málaga — inheritance/Turkish-desk law firms that suit the sell segment). Checked but not added:
    Uinvest Group (Muscat, but sells Turkish property with its own Istanbul office: competitor), Marg Holding (Bahrain, 2023 page,
    Şişli office), Alhuda / Baytak (Istanbul HQ), Migrate World (Dubai HQ; backup for a UAE day), Top Real Estate Group Kuwait
    and bestcitizens (sites not checked), ECE Zerey Abogados (no contact data). No Belgian/Danish/Italian firm verifiable today.
  - Next runs: TÜİK November house sales (mid-Dec) → update the Oct 2026 figures in the sell spokes; apartment or citizenship
    tomorrow (rotation); POA topic (merged buy/sell) and sell mortgaged property still open in the sell queue.
- 2026-12-11 (owner's request: rules from other SEO skills, from the owner's PDF patch): PLAYBOOK section 9 added
  (information-gain gate, topic scoring by lead impact, launch checklist with 3+ links in and 10 title options,
  striking-distance push for Search Console data, quotable passages, facts ledger, per-language reporting, monthly AI
  search check, link-earning data pages). Clashing rules (HowTo/AggregateRating, invented quotes, llms.txt/pricing.md,
  paid tools) not adopted. New `seo/facts.md` (11 shared facts, incl. the 12-month valuation report rule fixed 10 Dec)
  and `tools/facts.py` (lists every post/language/tool page stating each fact; first run: 7–60 places per fact).
  AUTOPILOT.md and SEO.md (jobs 7 and 8) point to the new rules. No page content changed, so no deploy.
- 2026-12-11 (afternoon run, commit 7d193d7, deployed, status ok, errors [], `installed: /admin/includes/valuation.php`,
  69 pages from 23 files, IndexNow 21 URLs (HTTP 200); live `/free-property-valuation/` checked: 7 seller guides, 8 FAQ in
  FAQPage schema): jobs 1 + 3 + 2 (+ fact consistency).
  - Intent check: "closed areas residence permit Istanbul" / SERP = guides and news (turk.estate, canaydin, mbany, emlakplatform,
    Türkiye Today, restproperty, homesoverseas, ikamet.com, HDN 2023, Daily Sabah 2022) + one unofficial lookup tool / winnable
    yes with dated official steps / refresh `/blog/closed-areas-residence-permit-istanbul/` (1 Dec, never refreshed), no new URL.
  - Closed-areas refresh (EN/AR/RU, `updated` → 2026-12-11: real changes): "as of" → 11 December 2026; timeline now has exact
    dates: Fatih/Esenyurt from 15 Jan 2021 with that notice's exceptions (short-term investment permits, students of local
    universities, and in Esenyurt owners of property in Esenyurt; Posta 26 Jan 2021 quoting the migration authority), ten
    districts from 20 Oct 2022; "no published decision" bullet: JS Vural Danışmanlık (29/30 Oct 2026) checked goc.gov.tr, the
    Istanbul directorate and the Interior Ministry on 27 Oct 2026 and found no lifting text, our searches on 11 Dec found none
    later; renewals section: the Oct 2022 notice excepted extensions and type changes by valid permit holders (per JS Vural's
    review of the notices); address-check step 3: YİMER 157, five languages incl. Arabic and Russian, weekdays 08:00–18:00,
    most calls about residence permits (Yeni Asır 21 Aug 2026), phone answer ≠ written confirmation; new FAQ "Is there an
    official list of closed neighbourhoods in Istanbul for 2026?"; 5 sources added (Posta, HDN 17 Jul 2023, Homesoverseas
    15 Jun 2026, JS Vural, Yeni Asır). Not used: Reptur 18 Jun 2026 and Atasa ("fully lifted", no official source; agency
    pages), Karar 13 Feb 2021 (in-person filing, not closures), goc.gov.tr brochure and erdalnuhbasa/grupdegerleme pages
    (fetch refused) → address-registration 20-working-day rule not added.
  - `/free-property-valuation/` (job 3, EN/AR/RU; the sell hub): "Guides for sellers" now links all sell spokes (+ inherited,
    + after-citizenship) and the valuation report guide; 2 FAQ: "Do I need an official valuation report to sell to a foreign
    buyer?" (TKGM 2024/2 as updated 28 Sep 2026: owner applies on Web Tapu, 12 months, fee agreed; facts ledger, checked 10 Dec)
    and "I bought for Turkish citizenship. When can I sell?" (3-year annotation lifted on request, once-only rule, 5-year tax,
    as in the 11 Dec guide); "official report" answer now names sales to foreign buyers.
  - Internal links to the sell-after-citizenship guide (PLAYBOOK 9.3: had 2 incoming): non-resident tax guide (3-vs-5-year
    paragraph), citizenship revoked ("free to sell"), off-plan citizenship guide ("once the three years have passed"), EN/AR/RU,
    wording only, no `updated` bump, + the valuation hub. Mock: 30 pages link to it.
  - Fact consistency (wording only, no `updated` bump): valuation-report table rows in the buy-apartment and sell pillars still
    said "declared price cannot be lower" and "normally the buyer's cost" → now match their own body text fixed on 10 Dec
    (seller applies on Web Tapu, "should not be lower", fee agreed between the parties), EN/AR/RU.
  - Open check: the title deed fee guide (5 places) and the inherited-property guide (1 place) still say the declared price
    "cannot be lower" than the valuation report for foreign buyers, while the pillars say "should not". Circular 2024/2 text
    (memurlar.net PDF) could not be fetched today, so neither side was changed. Next run that can open the circular: settle
    III.2.k wording, align all pages and add the wording to seo/facts.md.
  - Mock installer run outside the repo (/home/claude/mock, stub homepage + sitemap, IndexNow disabled in the copy): ok,
    69 post pages / 101 pages, 1 H1 and no heading jumps on all edited pages, JSON-LD parses (closed-areas 8 FAQ, valuation
    8 FAQ), 0 new missing internal links (only server-side assets and the 2 old admin posts that exist live). GBP post for the
    week of 7 Dec already drafted.
  - Next runs: Monday 14 Dec technical check + GBP post for the week of 14 Dec; TÜİK November house sales (mid-Dec) → Esenyurt
    selling guide + Iraqi/Saudi figures; valuation-report price wording (open check above); late Dec / January: official 2027
    exemption and brackets, 2027 TKGM fee, DKV threshold.
- 2026-12-11 (owner sent Search Console exports: Performance + Generative AI features, 10 Sep–9 Dec 2026; commit ade6bda,
  deployed, status ok, errors [], IndexNow 10 URLs (HTTP 200)): job 7 (9.4 striking-distance push) + 9.8 (first AI report).
  - Facts recorded in SEO.md "Update 11 Dec 2026" (totals, weekly trend, brand pos 6.7, striking-distance pages, per language
    EN/AR/RU 1,762/102/31 impressions, countries, AI features 334 impressions incl. closed areas AR 22).
  - 9.4 start values (10 Sep–9 Dec export; leave both pages alone until ~5 Jan 2027, compare whole weeks):
    `/blog/title-deed-fee-turkey/` EN 30 impr, 2 clicks (CTR 6.7%), pos 19.3; `/blog/ar/closed-areas-residence-permit-istanbul/`
    30 impr, 0 clicks, pos 9.7 (+ 22 AI-feature impressions).
  - Title deed fee: SERP "title deed fee turkey 2026" (US results) = Chambers practice guide (authority), RestProperty news
    on fee changes (freshness: 8 Dec 2025 "3×" piece and 14 May 2026 "progressive TAPU fee" draft, no source), GİB FAQ
    (official), tekce purchase costs (cost table + example, updated 11 Dec 2026). Gap we could close: nobody states the status
    of the rate-change talk. Added FAQ (EN/AR/RU) "Is Turkey cutting the 4% title deed fee or making it progressive?": TBMM bill
    2/3511 (6 Feb 2026, Murat Çan, CHP) would cut 2% → 0.5% per side, submitted/referred, not adopted (bill PDF read); 4% total
    unchanged unless a new law, revaluation raises the base not the rate (Milli Gazete 5 Dec 2026); the May 2026 "progressive"
    report named no bill. 2 sources. No `updated` bump (no fact changed). Not used: TÜGEM's "360k → 460k" example (Hisse.net,
    Dünya 27 Nov 2026; does not match 4%), Milli Gazete's 2027 döner sermaye estimate ₺2,846.78 (TKGM has not published it).
  - Closed areas AR: SERP "المناطق المغلقة للأجانب في اسطنبول 2026" = emlakplatform AR ×2 ("المناطق المغلقة في إسطنبول",
    "المناطق المحظورة…"), Enab Baladi 2023 news, skylineholding, turk.estate. They win on wording (للأجانب, المحظورة) in the title.
    Changed only: AR title "…أمام إقامة الأجانب…", seo_title "المناطق المغلقة للأجانب في إسطنبول 2026: الإقامة وما فُتح" (57),
    description with "(المحظورة)" (145), one intro sentence naming the terms people use («المناطق المحظورة» / «المغلقة على
    النفوس»). EN/RU unchanged.
  - Not acted on: top-5 pages with weak CTR (`/tax-calculator/ru/` 13 impr, Saudi AR guide 9 impr): too few impressions to judge.
    Brand query pos 6.7: off-site (GBP posts, reviews, Bing Places/Apple Business, NAP), owner's side.
  - Mock installer run outside the repo: ok, 69 post pages, title deed EN/AR/RU 8 FAQ in schema, AR closed-areas title live.
- 2026-12-12 (daily autopilot): new apartment spoke *Earthquake-resistant apartments in Istanbul: how to check a building*
  (`/blog/earthquake-resistant-apartment-istanbul/`, EN/AR/RU, segment apartment; rotation: last apartment post 8 Dec, sell
  yesterday). News check (Resmî Gazete, Göç İdaresi, citizenship, TÜİK, foreign sales): nothing new since the 18 Nov investor
  residence decision; Yeni Şafak "forex to central bank" item is from 7 Jan 2022, not news; TÜİK November house sales not out yet;
  November Yİ-ÜFE already in `data/tax-data.json`. Intent check: "earthquake resistant apartment Istanbul" / "how to check if a
  building is earthquake safe in Istanbul" / SERP = agency guides (istanbulproperty Oct 2026, deal-tr Sep 2026, restproperty Sep
  2026, turkeyhomes, skylineholding), uglobal Q&A, no tool / winnable yes / new URL (only the Başakşehir guide had a district
  section). Information gain: none of the top three names the official checks in order (title-deed riskli yapı annotation, İBB
  rapid scan, e-Devlet Riskli Yapı Tespiti, AFAD map, municipality file), says what each does NOT prove, maps permit dates to code
  eras (Law 4708 13 Jul 2001, 2007 regulation, TBDY 2018 in force 1 Jan 2019) or gives contract clauses. Rubric (EN): content 27,
  SEO 23, E-E-A-T 13, technical 15, AI citation 14 = 92, zero P0. EN 1,787 words, 7 H2, 2 tables, 6 steps, 7 FAQ, 12 sources.
  - Facts sourced today: TBDY RG 18.03.2018 No. 30364 Mükerrer, Art. 5 in force 1/1/2019, repeals the 6/3/2007 regulation No.
    26454, scope includes assessing/strengthening existing buildings (aile.gov.tr text); Law 4708 RG 13 Jul 2001 (Alomaliye);
    Karar 11 Sep 2026 (İBB data): ~40,000 buildings inspected Jul 2020–Jul 2026, 10,432 high + 8,368 very high risk (article's
    "20 bin" total does not match its own parts, so the parts are quoted), most risky built before 1999, Avcılar/Zeytinburnu top,
    Şile/Beykoz/Çekmeköy/Başakşehir/Sarıyer bottom (district percentages left out: the article's two lists disagree and the
    measure is unclear); Milli Gazete 8 Oct 2026: e-Devlet query is not a soundness test, no annotation ≠ safe, rapid scan ≠
    formal decision, karot = concrete strength only, Law 6306 assessment ordered by owners from licensed institutions, one owner
    can be enough, no fixed fee; Türkiye Gazetesi 24 Apr 2025: İBB scan free for owners and tenants; Sözcü 24 Feb 2023: scan
    method + earthquake safety ratio; Bloomberg HT 20 Mar 2018: tdth.afad.gov.tr hazard by address, soil considered; NTV/AA
    31 Dec 2025: DASK max ₺2,095,462 from 1 Jan 2026, raised monthly; Habertürk 30 Oct 2020: DASK covers structure, not contents.
    Not used: DASK page tariff table (stored copy with placeholder text), Gazete Oksijen "79 bin bina" (not fetched).
  - New cover style `seismic` (frame building with a braced bay on soil layers, seismograph trace, lens on a column section with
    rebar) added to `tools/scenes.py` and the `earthquake/seismic/deprem` keyword in `make_cover.py`; this post: seismic/slate.
  - Links to the new post (EN/AR/RU, wording only, no `updated` bump): buy-apartment pillar ("Check the flat and the title" step),
    Başakşehir guide (engineer step), urban transformation guide (after the risky-building steps).
- 2026-12-12 (afternoon run, commit 9d77a2e, deployed, status ok, errors [], `installed: /admin/includes/eligibility.php`,
  images copied 3, 72 pages from 24 files, IndexNow 18 URLs (HTTP 200); live citizenship-2026 head checked): jobs 1 + 5
  (fact consistency) + 2.
  - Intent check: "turkish citizenship by investment 2026" / SERP = adviser guides (Global Citizen Solutions, updated 2 Oct
    2026; Immigrant Invest fast-track 1 Apr 2026; Property Turkey 6 Sep 2026), Legal 500 / Kurucuk, IMI Daily, citizenx;
    no tool / winnable with dated status + sourced timeline / refresh `/blog/turkish-citizenship-by-investment-2026/`
    (GSC 11 Dec: EN 55 impr pos 26.1, AR 26 pos 24.1, query pos 20.9; just outside 9.4 range). What they win on: GCS has
    fee lists, a document checklist and a 12-month timeline; Property Turkey answers "is the $400k route ending"; none
    states the threshold status after the 18 Nov decision. Not copied: their non-official fee figures ($400 application,
    $500 passport, $700 health), the "VIP same-day" claim (unverified), Property Turkey's "district restrictions lifted
    10 June 2026" (no official text; see closed-areas log 11 Dec).
  - Citizenship-2026 refresh (EN/AR/RU, `updated` → 2026-12-12: real changes): "as of" → 12 December 2026; timeline
    section rewritten answer-first: about 8–12 months, from Immigrant Invest 1 Apr 2026 ("The processing time for a
    passport is 8 months") and Global Citizen Solutions 2 Oct 2026 ("takes an average of 12 months"); NVİ citizenship FAQ
    gives no processing time for investor files (read today); the old unsourced "3–4 months in 2019–2021 / batches" claim
    removed; table row, FAQ and facts infographic (regenerated with tools/make_infographic.py) changed 6–12 → 8–12 months.
    New FAQ "Is Turkey raising the $400,000 citizenship threshold?": no increase announced as of 12 Dec; Decision 11994
    (RG 33434, 18 Nov 2026) Art. 4: investor permits not assessed under Art. 12; Property Turkey 19 Nov 2026 forecast of
    a rise/closure before 2028 shown as opinion. $150k sentence notes the permit does not count towards citizenship.
    New paragraph after the steps: dual nationality check, links to the Iraqi and Saudi guides. "earthquake-resistant
    construction" links the 12 Dec earthquake guide. 5 sources added. 9 FAQ in schema (mock + live).
    Not used: NVİ document list (official pages are 2014–2018 and list only the general file), NVİ FAQ item 32 (POA for
    all steps; undated, conflicts with in-person biometrics), Property Turkey "3–12 months" (only in the fetch summary,
    not verbatim), Mondaq 2026 (redirects to Legal 500).
  - Fact consistency: revoked guide (body + FAQ, EN/AR/RU, `updated` → 2026-12-12: figure changed; "slower processing" /
    "сроки выросли" unsourced comparison removed) and `system/eligibility.php` result text now say about 8–12 months.
  - Valuation-report price wording (open check from 11 Dec, settled): circular 2024/2 as updated 28 Sep 2026 (memurlar.net
    PDF + Lexpera, read today) has no "cannot be lower" sentence; III.2.k: "Tapu ve Kadastro işlemlerinde Piyasa Değeri
    esas alınır"; III.1: owner applies on Web Tapu, 12 months. "Cannot be lower / higher price recorded as declared" is
    only Bloomberg HT / Timeturk 25 Feb 2019 press wording. Title deed fee guide (intro, Floor 2 paragraph, under-declaring
    paragraph, FAQ 1/3/6, cost table payer row "Usually the buyer" → agreed between the parties, owner applies on Web Tapu)
    and inherited guide (fees bullet), EN/AR/RU, now say "should not be lower than the report's market value"; the 2019
    rule is shown as what the press reported then. Wording only, no `updated` bump; title deed fee page otherwise left
    alone (9.4 window until ~5 Jan 2027). Circular added to both pages' sources.
  - seo/facts.md: 2 new rows (declared price vs valuation report wording; citizenship time from purchase to passport
    8–12 months). facts.py: 0 pages still state "cannot be lower" for the report; timeline listed on 7 places, all 8–12.
  - Internal links (incoming-link audit, EN post bodies): Iraqi and Saudi guides had 2 each (lowest). Added from the
    citizenship pillar (dual nationality) and the tax-number guide (source of money / moving the money), EN/AR/RU, links
    only, no `updated` bump on the tax-number guide. Now 4 each. Next lowest: agricultural land (3), Canal Istanbul (3),
    inherited (3).
  - Mock installer run outside the repo (fresh /home/claude/mock, stub homepage + sitemap, IndexNow disabled in the copy):
    ok, errors [], 72 post pages; 1 H1 and no heading jumps on all edited pages; JSON-LD parses (citizenship 9 FAQ, title
    deed 8, revoked 8); earthquake guide now linked from 13 generated pages; 0 new missing internal links (only server-side
    assets and the 2 old admin posts that exist live). GBP post for the week of 7 Dec already drafted.
  - Next runs: Monday 14 Dec technical check + GBP post for the week of 14 Dec; TÜİK November house sales (mid-Dec) →
    Esenyurt selling guide (oldest, never refreshed) + Iraqi/Saudi figures; inbound links for agricultural land and Canal
    Istanbul guides; late Dec / January: official 2027 exemption and brackets, 2027 TKGM fee, DKV threshold.
- 2026-12-13 (daily autopilot): new citizenship/residence spoke *Renewing a Turkish residence permit as a property owner*
  (`/blog/renew-residence-permit-turkey-property/`, EN/AR/RU, segment citizenship; rotation: apartment yesterday, last
  citizenship post 9 Dec). News check (citizenship by investment, Resmî Gazete Dec 2026, Göç İdaresi residence rules, yabancıya
  konut satışı, TÜİK): nothing new since Decision 11994 (18 Nov); GPPS proposals to update the citizenship policy are proposals
  only; KKTC (Northern Cyprus) foreigner-property news is not Türkiye; TÜİK November house sales not out yet. Intent check: "renew
  residence permit Turkey property" / SERP = invest.gov.tr general page, generic guides (Global Citizen Solutions, tekce,
  antalyahomes, summerhomes, istanbulhomes, Mondaq) / winnable yes / new URL (the $150k post only had a "Renewal" bullet for the
  investor permit). Information gain: none of the top results states the three renewal tests that sink property permits with
  the official text — 120 days abroad (Law 6458 Art. 33(1)(c), exceptions Reg. Art. 29(1)(c)), "used as a home" (Reg. Art.
  28(3)) and the value judged at the acquisition date (USD 200k from 16 Oct 2023, $75k/$50k from 26 Apr 2022) — or the
  extension timing from Art. 24 (60 days, stay until decision, new permit starts at old expiry). Rubric (EN): content 27, SEO 23,
  E-E-A-T 13, technical 15, AI citation 14 = 92, zero P0. EN 1,968 words, 8 H2, 3 tables, 7 steps, 7 FAQ, 9 sources.
  - Facts sourced today: Law 6458 consolidated (Lexpera, last amended 16 May 2025): Art. 24(1)–(3), 31(1)(b), 31(2) up to two
    years, 31(5) (j)/(k) up to five years, 31(6) property type and value set by the Ministry (marker: Law 7533, 21/11/2024),
    32(1), 33(1)(a)–(ç) incl. (c) >120 days abroad in the last year, 42(1) eight years; Implementing Regulation (Lexpera, last
    amended 13 Aug 2022): Art. 21(5)/(9), 22(13)–(14) insurance, 28(1) "birer yıllık" (conflicts with Law 31(2); the post says
    the length is decided file by file), 28(3) residence used as one + family co-owners, 29(1)(c) exceptions; e-ikamet tur=0
    list (extension: yerleşim yeri belgesi enough; insurance covers requested period) and document explanations (item 17 owners
    show the home still belongs to them; item 29 extension files by registered mail/courier within 5 business days). Law firms:
    Batın Yılmaz (updated 12 Dec 2026), Mertcan Turan (4 Oct 2026: tapu devam belgesi at extension; valuation only for
    inheritance/gift), FFK Partner (20 Aug 2026: no extension after expiry, decision ≤90 days), SettleIn Türkiye (13 Jul 2026).
    Not used: hukukcularevi renewal page (fetch refused), e-ikamet item 13 "90 days legal stay" (conflicts with Law Art. 24(2)),
    the undated Göç İdaresi brochure (travel on the application document; old fees), card fee ₺964 (no official page read),
    SEDDK insurance minimums (single source), zarsanglobal "6 months of bank activity" (unsourced).
  - Cover: make_cover picked passport/teal, but the passport scene was used on 4 posts (latest 8 Dec, same layout), so
    window/navy instead (a lived-in living room: fits "used as a home"); validator ok.
  - Links to the new post (EN/AR/RU, wording only, no `updated` bump): closed-areas guide (family/renewal paragraph), $150k
    investor permit guide (property-route paragraph), Saudi guide (residence bullets: new bullet on the 120-day rule for
    summer-only stays).
- 2026-12-13 (afternoon run, Sunday, commit 139ccad, deployed, status ok, errors [], `installed: /admin/includes/countries.php`,
  75 pages from 25 files, IndexNow 32 URLs (HTTP 200); live `/buy-property-in-turkey/iraq/ar/` checked: 5 FAQ in schema, renewal
  link and Law 6458 sources present): jobs 3 (country guides) + 2 + GBP draft.
  - Intent check: country guides `/buy-property-in-turkey/<country>/` (8 EN + 5 AR; audit 3 Dec called them thin) / page type =
    buyer-country landing pages, no competing post of ours except the Iraqi and Saudi blog guides (they are linked first on those
    pages, different depth) / improve in place, no new URL. Information gain: Gulf and Iraqi owners often think a home means a
    permit they can keep while living at home; none of our country pages said the 120-day rule ends that.
  - Country guides (system/countries.php, EN/AR): visa rows re-checked on the MFA visa page (read 13 Dec; no update date shown):
    Pakistan visa + one-month single-entry e-Visa with Schengen/US/UK/Ireland visa or permit; Iraq 15–50 visa, under 15/over 50
    90/180; Saudi, UAE 90/180; Qatar "up to 90 days within six months, starting from the first entry date" and Kuwait "90 days
    within last 180 days" now stated in the visa row and FAQ (pages said only "visa-free since 2016/2017"); Germany "up to 90 days"
    (was "short stays"); MFA cited on Pakistan, Qatar, Kuwait, Germany. Pakistan dual nationality: Express Tribune 25 Apr 2025 and
    Gulf News 26 Apr 2025 describe the Citizenship (Amendment) Bill 2024 approved by a National Assembly committee (22 countries,
    final approval pending) with Türkiye only under discussion; page said "22 after the 2024 amendment" → now "22 in Pakistani press
    reports of April 2025", no announced agreement found on 13 Dec 2026; DGIP list and MOFA Ankara page could not be fetched.
    New FAQ on 12 of 13 pages (Saudi AR left alone: 9.4 note "do not touch yet"): visa-free countries "Do I need a residence permit
    if I only come for holidays?", Pakistan/Iraq "Can I keep a Turkish residence permit if I live mostly in <country>?" — Law 6458
    Art. 33(1)(c) "Son bir yıl içinde toplamda yüz yirmi günden fazla süreyle yurt dışında kalınması" (refused / cancelled / not
    extended), Reg. Art. 29(1)(c) exceptions (zorunlu kamu hizmeti, görev, eğitim, sağlık), both read today on Lexpera (law last
    amended 16 May 2025, regulation 13 Aug 2022); both added as sources. Renewal guide added to "Guides to read before you buy"
    (EN/AR, all 13 pages). Kuwait fit text: permit renewable "while you keep it and live in it". `updated_label` left at November
    2026 (dual-nationality rows of the other 7 countries not re-checked today).
  - Internal links (EN/AR/RU, wording only, no `updated` bump; the three guides had 3 incoming each): agricultural land guide from
    citizenship-2026 ("Choosing land without a building") and the inherited guide (partition paragraph: farmland cannot be divided
    or split into new shares below the minimum parcel sizes, as the agri guide's table states); Canal Istanbul guide from the
    Başakşehir guide (new paragraph after the price factors: parts of Başakşehir lie in Yenişehir, per the canal guide's 11 Nov
    2026 readjustment item) and the agricultural land guide (zoning step); inherited guide from the Esenyurt selling guide (tax
    step) and the Secure Payment guide (tax paragraph). Each now has 5 incoming post links per language.
  - GBP post for the week of 14 Dec drafted in seo/gbp-posts.md (earthquake checks guide, 1,068 characters; İBB 18,800 of ~40,000
    buildings inspected at residents' request, Karar 11 Sep 2026, labelled as not a citywide sample).
  - Mock installer run outside the repo (fresh /home/claude/mock, stub homepage + sitemap, IndexNow disabled in the copy): ok,
    errors [], 75 post pages / 107 pages; country pages 1 H1, FAQ schema = visible FAQ (Saudi AR still 4); edited posts 1 H1;
    0 new missing internal links (only server-side assets and the 2 old admin posts that exist live).
  - Next runs: Monday 14 Dec technical check (GBP post already drafted); TÜİK November house sales (mid-Dec) → Esenyurt selling
    guide + sell pillar + Iraqi/Saudi figures; country guides: re-check the dual-nationality rows of the other 7 countries, then
    move `updated_label` to December; late Dec / January: official 2027 exemption and brackets, 2027 TKGM fee, DKV threshold.
- 2026-12-14 (daily autopilot, Monday): new land spoke *How to Build a House in Turkey as a Foreigner (2026): Permits, Costs and
  the Two-Year Rule* (`/blog/build-a-house-in-turkey-as-a-foreigner/`, EN/AR/RU, segment land; rotation: apartment 12 Dec,
  citizenship 13 Dec). News check (yabancılara arsa satışı Aralık 2026, Resmî Gazete imar/arsa/tapu Aralık 2026, foreigners buying
  land, TÜİK November sales): no new foreigner land rule; items found were old (citizenship plot rule 12 Dec 2023, regulation
  technical fix 13 Dec 2025), a 2025 plan to cap foreign holdings (no bill), 2B equivalent-land communiqué (May 2026, domestic);
  draft ministry regulation for 5-yearly inspection of buildings completed after June 2021 (Oksijen 24 Nov 2026) is a draft only,
  not used; TÜİK November sales not out yet. Intent check: "build a house in Turkey as a foreigner" / SERP = generic guides
  (realestateallturkey Jun 2026 no figures, Skyline 2024 with 2021-era prices, Terra 2023 unit costs, deal-tr AR/RU in USD, a law
  firm boilerplate page, expat.com forum) / winnable yes / new URL (land pillar only had the two-year bullet). Information gain:
  none of the top results gives the 2026 official unit costs (RG 33157) by house class, ties the foreigner two-year project rule to
  the permit's own clocks (Art. 29 start 2 / finish 5, renewal max twice, iskan 30-day deemed approval), or says what a self-build
  does for residence and citizenship (12 Dec 2023 amendment). Titles considered: 10 (incl. "Can a foreigner build a house in
  Turkey?", "Building a villa in Istanbul as a foreigner"); picked the one with the full phrase. Rubric (EN): content 27, SEO 23,
  E-E-A-T 14, technical 15, AI citation 14 = 93, zero P0. EN 2,174 words, 8 H2 (+2 H3), 2 tables, 8 steps, 7 FAQ, 9 sources.
  - Facts sourced today: alomaliye RG 33157 (3 Feb 2026, valid 1 Jan 2026; classes II-C 15,100, III-A 19,800, III-B 21,050,
    III-C 23,400, IV-B 33,900 TL/m², excl. VAT, incl. 15% overhead + 10% profit, excl. land/landscaping/off-site infrastructure,
    purpose: architect/engineer fees); Planlı Alanlar İmar Yönetmeliği consolidated 1 Jul 2026 (Art. 5(6) TAKS 40% as amended
    RG 1/7/2026-33297, 6(2)(a)(1) width = side setbacks + 6 m, 8(5) ayrık default, 23(1) 5/3/3 m, 54(3) renewal 5 yrs max twice,
    55(4) 2/5 working days, 57 projects + chamber registration, 57(12) inspection firm review); Zoning Law Art. 29/30 statute text
    (Muhasebenews from mevzuat); Art. 22 30 days / 15-day deficiency notice (Kulaçoğlu, updated 1 Nov 2026; hukukcularevi agrees);
    iskan consequences (hukukcularevi, updated 11 Dec 2026); invest.gov.tr (two-year rule, no residence permit needed); Konya
    Investment Office guide (municipality / agriculture directorate, tasfiye); Mynet + Bloomberg HT 12 Dec 2023 (citizenship plot
    wording, in force on publication); NTV/AA 13 Jun 2025 (≤500 m² outside electronic assignment, 1.75–3.50% rate, 15-year
    sanction; RG 12 Jun 2025 No. 32924 per Alo Maliye). Not used: contractor-exemption rule for owner-builders (regulation text not
    read), yapı denetim fee base (not confirmed), TKGM foreigner guide and Resmî Gazete pages (fetch refused).
  - Cover: make_cover picked chart/terracotta (a chart does not fit a building guide), so floorplan/sand instead (house plan,
    magnifier, checklist, key); differs from the previous post (window/navy); validator ok.
  - Links to the new post (EN/AR/RU, wording only, no `updated` bump): land pillar (two-year rule bullet), emsal guide (foreigner
    rules aside), Canal Istanbul guide (two-year paragraph).
- 2026-12-14 (afternoon run, Monday, commit a846929, deployed, status ok, errors [], `installed: /admin/includes/generator.php`
  + `countries.php`, 78 pages from 26 files, IndexNow 14 URLs (HTTP 200); live sitemap checked: the 3 rewritten admin posts now
  show lastmod 2026-12-03): jobs 6 (technical check) + 1 (refresh) + 2 (links). GBP post for the week of 14 Dec already drafted.
  - Technical check on a fresh mock outside the repo (/home/claude/mock, stub homepage + sitemap, IndexNow disabled in the copy):
    claude-seo cloned this time (/home/claude/ext/claude-seo, commit ab9fe9f) and `page_checks.py` run on all 110 pages:
    0 Critical, 0 High. Medium: Saudi country page description 164 chars (template) → fixed; titles 61–62 chars on AR/RU
    citizenship-2026, RU valuation, AR property-tax calculator (1–2 chars over a display heuristic, left: AR proptax title
    changes anyway with the January 2027 rates; citizenship-2026 changed 12 Dec, not touched); homepage title 65 chars (owner's
    title, left); /blog/ 6 legacy card images without width/height (stub-only for the 3 root images, which exist live; the 2
    Unsplash cards sit in a fixed box, no real height known → left). Local script: 110 pages = 110 sitemap URLs, no dupes,
    hreflang reciprocal with x-default, JSON-LD parses (no HowTo/AggregateRating), 1 H1 each, canonical self, first image not
    lazy, 0 missing internal targets except server-side assets and the 2 old admin posts (exist live); largest image 117 KB.
    Live robots.txt allows all + sitemap line; live .htaccess keeps the www → apex 301 and the 2 slug redirects.
  - Fixed in templates: sitemap lastmod of admin-panel posts used the original date (Sep 2026) although the 3 rewritten posts
    carry `updated` 2026-12-03 and their pages say dateModified 3 Dec → `update_sitemap()` now uses `updated` when set
    (tested in a second mock with a stub admin post); country description template "residence and citizenship options and"
    → "residence, citizenship and" (all 8 EN country pages now 145–153 chars).
  - Intent check: "sell apartment in Esenyurt" / SERP not re-run (same URL, refresh of our own seller page; no competing page of ours) /
    refresh `/blog/sell-apartment-in-esenyurt-beylikduzu/` (oldest never-refreshed post).
  - Esenyurt selling guide refresh (EN/AR/RU, `updated` → 2026-12-14: real changes): Endeksa/Emlakjet figures October →
    November 2026 (Esenyurt ₺37,124/m², +38.4%, avg listing ₺3,972,268, Battalgazi ₺25,768 to Esenkent ₺56,068; Beylikdüzü
    ₺51,938/m², +30.5%, avg ₺7,011,630, Yakuplu ₺41,722 to Marmara ₺68,651, OSB ₺19,765 left out as industrial); Q3 2026
    district sales (Mynet 21 Oct 2026 from Türkiye Gazetesi: Esenyurt 7,668 first, Beylikdüzü 2,473 fifth, Istanbul 65,232;
    7,668/65,232 = 11.8%) replace the Q1 line; residence paragraph aligned with the closed-areas guide: 15 Jan 2021 closure
    exempted short-term permits based on property in Esenyurt (Posta 26 Jan 2021, quoting the migration authority:
    "taşınmazın Esenyurt ilçesinde olması koşuluyla"), June 2026 reopening reports name Fatih and Esenyurt as exceptions
    (Türkiye Today 6 Jun 2026), Turk.Estate (updated 11 Nov 2026) calls Esenyurt unconfirmed; summary table + FAQ updated.
    New H2 + FAQ "Selling an apartment with a tenant in it": TBK 310 (buyer becomes landlord), 351/1 (written notice reaching
    the tenant within 1 month of acquisition, suit no earlier than 6 months), 351/2 (suit within 1 month of the lease end),
    347 (>10 years, 3 months' notice before the extension year ends), tahliye taahhüdü usable by the new owner (start within
    1 month of the promised date), need genuine and continuing, compulsory mediation, 355 three-year re-letting bar
    (Kulaçoğlu updated 1 Nov 2026, Öner updated 12 Oct 2026 quoting Art. 351); Milliyet 26 Sep 2025 Ataşehir case (suit
    before 6 months dismissed as premature). 7 sources added; descriptions mention tenants (EN 159, AR 144, RU 151 chars).
    Not used: Öner's "notice must give 6 months" (single source), TBK 353 extension and co-owner notice points (disputed),
    TÜİK November 2026 sales (not out yet on 14 Dec; search showed only November 2025), steelradar/emlakkulisi district
    pages (fetch failed).
  - Internal links (EN/AR/RU): Esenyurt guide → earthquake building-check guide (after the documents list) and selling-after-
    citizenship guide (three-year annotation paragraph). Closed-areas guide (wording only, no `updated` bump): the sellers
    paragraph listed Esenyurt among districts closed "from 2022"; now names the October 2022 districts and says Esenyurt's
    status is disputed, with the 2021 property-owner exception (consistent with its own timeline section).
  - Mock re-run after the edits: ok, edited pages 1 H1, no heading skips, 0 page_checks findings; FAQ schema 8 = visible 8;
    sitemap lastmod 2026-12-14 for the Esenyurt guide.
  - Next runs: TÜİK November 2026 house sales (expected mid-Dec) → Esenyurt guide national/foreign lines + sell pillar +
    Iraqi/Saudi figures; country guides: dual-nationality rows of the other 7 countries, then `updated_label` December;
    late Dec / January: 2027 exemption and brackets, 2027 TKGM fee, DKV threshold, title years on the tool pages
    (AR proptax title is 62 chars: shorten when "2026" changes).
- 2026-12-15 (owner's live requests in the 14 Dec session + his "Sorun Tespit Raporu" PDF of 14 Dec; commit e3bca73, deployed,
  status ok, errors [], homepage patched, 3 tax-calculator pages rewritten, IndexNow 113 URLs (HTTP 200); live homepage checked:
  WebSite schema with @id/alternateName, ticker with one real copy, 2024 cards gone):
  - Brand query "landistanbul" (one word): a US web search for it shows generic "land in Istanbul" results (istanbulhomes,
    antalyahomes, travel guides): the one-word form is read as "land istanbul". GSC 11 Dec: "landistanbul" pos 3.9.
    Fix: homepage WebSite schema `@id #website`, `alternateName` ["LandIstanbul", "landistanbul.com", "Land Istanbul by Math
    Investment"], `inLanguage` en/ar/ru (Google site-name markup); agency alternateName array (homepage + About); the domain
    written out in every footer ("Land Istanbul (landistanbul.com) by Math Investment") and the About intro. Owner to do:
    landistanbul.com in Instagram/TikTok/YouTube bios and the GBP website field; request indexing of the homepage once.
  - Languages by country (owner chose the browser-language bar over new country pages): site-boost.js shows a fixed, closable
    bar when the browser's first language is ar/ru/en (kk/ky/be → ru) and differs from the page; link = the page's hreflang
    alternate (homepage: Arabic hub / Russian blog). No redirect (Googlebot and all visitors reach every version), skipped for
    bots/headless, closing remembered in localStorage (try/catch), GA4 event `language_switch`. Tested in a mock with
    Playwright: ar-IQ on an EN post → Arabic bar to /blog/ar/…; en-GB on RU → English; kk-KZ on EN → Russian; same-language → none.
  - Breadcrumbs: new `li_crumbs_ld()` / `li_crumbs_html()` in generator.php; one list feeds the visible trail and the
    BreadcrumbList. Added to the blog indexes (EN/AR/RU, + CollectionPage) and the country hubs (EN/AR), which had none;
    visible trail on posts (replaces "← All articles"), tools, country pages (replaces "← All country guides"), About. Country
    crumb = page H1 (was "the UAE"); calculator root crumb "Land Istanbul" (was "Home"/"الرئيسية"/"Главная"). Mock: 109 of
    110 pages carry a BreadcrumbList (homepage none, correct), visible names = JSON-LD names on all; CSS resets the global
    `nav` rule of blog-style.css and the RTL `nav { direction: ltr }` rule for the trail (screenshots EN desktop, AR mobile).
  - Report items checked: hreflang reciprocal + x-default, canonicals self, AR pages dir=rtl, robots.txt open, sitemap = 110
    pages, www → apex 301 in .htaccess, JSON-LD parses (all already fine). Fixed: ticker repeated "Land Istanbul / Premium Real
    Estate / Strategic Investments" 4× in the text → one copy, repeats drawn from data-t by CSS (aria-hidden, same animation);
    3 cards dated 2024 (Trends 2024, citizenship guide June 2024, land ROI July 2024) removed from the homepage grid and the
    /blog/ index (original homepage in _private/backups); "See Land Opportunities" jumped to the form on the same page →
    "Request Land Options" (AR/RU too); /tax-calculator/ EN title/H1/og "Turkey Property Capital Gains Tax Calculator 2026"
    → "Turkey Capital Gains Tax Calculator for Property Sales 2026" (its 505 "property tax calculator turkey" impressions
    with 0 clicks were the wrong intent; that query belongs to /turkey-property-tax-calculator/). Left for the owner: named
    author/reviewer (needs a real person who agrees), proof for "50+ projects / 1,200 flats" (project names), a listings
    catalogue (needs real listings), GBP/backlink/CWV data. page_checks after the change: 0 Critical/High, same Mediums.
- 2026-12-15 (owner: "full crawl, fix errors"; commit 00ae50d, deployed, status ok, errors [], homepage patched, IndexNow
  113 URLs): full mock crawl of 110 pages + live homepage read through the connector. Clean: 0 Critical/High in claude-seo
  page_checks, no duplicate titles or descriptions, no missing alt texts, no broken internal links (only server-side assets
  and the 2 old admin posts, which exist live), hreflang/canonical/sitemap/schema all valid, content_quality 87–9x for every
  post (no filler/AI-pattern flags). Fixed: Germany and UK country pages had 1 incoming link (the hub), the Gulf pages 2 →
  every country page now ends with "Guides for buyers from other countries" (EN/AR, same-language pages only; 6–8 incoming
  each); homepage service cards only opened JS pop-ups → one crawlable link per card to the matching guide/tool (installer
  patch, idempotent, stopPropagation keeps the pop-up); below-the-fold Unsplash About image now loading="lazy". Left: AR
  descriptions of 103–119 chars (Arabic script is narrower, no truncation risk); blog hubs are list pages (300–500 words);
  homepage copy claims ("our legal team", "before they hit the open market") are the owner's: flagged, not changed.
- 2026-12-15 (afternoon run, Tuesday, commit cb5c9a7, deployed, status ok, errors [], `installed: /admin/includes/countries.php`,
  78 pages from 26 files, IndexNow 24 URLs (HTTP 200); live agricultural guide checked: ruling row, new H3 and dateModified
  2026-12-15; live Saudi AR country page still says نوفمبر 2026): jobs 1 (refresh) + 2 (links) + 3 (country guides).
  GBP post for the week of 14 Dec already drafted.
  - Intent check: "can foreigners buy agricultural land in Turkey" / SERP = guides (Wise UK 31 Mar 2026, istanbullawyerfirm updated
    24 Oct 2026, antalyahomes updated 27 Nov 2026, expat.com forum, invest.gov.tr, Wikipedia) / winnable yes / refresh
    `/blog/buy-agricultural-land-in-turkey/` (oldest never-refreshed post, 28 Nov), no new URL. Information gain: none of the three
    guides read mentions any 2026 farmland change (Law 7584, April regulation, bağ evi 2 ha) or the 1 Dec 2026 court ruling.
  - Agricultural land guide (EN/AR/RU, `updated` → 2026-12-15: real change): Constitutional Court E.2025/254, K.2026/178, decided
    unanimously 28 Jul 2026, published RG 1 Dec 2026 No. 33447, in force on publication (Dünya, Hukuki Haber, Memurlar, Yeniçağ,
    Hukukçular Evi, all 1 Dec 2026): annulled only "elbirliği mülkiyetinin paylı mülkiyete dönüştürülmesi" in Law 5403 Art. 8/B(3)
    (paragraph added by Law 7255, 2020); ifraz, hisselendirme, pay temliki, elbirliği devri, paylı mülkiyet olarak intikal, taksim
    and vasıf değişikliği still need ministry permission. Added: summary-table row, 4th row in "What changed in 2026" (H2 now
    "four rules"), H3 "The December court ruling: inherited fields", paragraph that buying any share needs ministry permission
    (8/B(3)), sell-section sentence (registry if all heirs agree, civil court of peace if not; share transfer still needs
    permission), new FAQ "Can heirs split an inherited field in Turkey into shares?" (7 FAQ = 7 in schema), two FAQ answers
    extended, table headers/intro/excerpt November → December 2026. Minimum sizes 2/0.5/0.3 ha re-confirmed in the transfer
    regulation (RG 8 Dec 2021 No. 31683 Art. 6(4), FAOLEX copy); Art. 8 fourth paragraph (inherited non-divisible land: shares
    "üçüncü şahıslara satılamaz, devredilemez veya rehnedilemez") per Hukukçular Evi (updated 1 Dec 2026). 4 sources added.
    Not used: Türkiye Gazetesi 21 Jun 2026 "mevcut yapıları kapsamıyor" (headline only, law text not read; utility ban already
    worded as "may be opened"); 8/B one-year transfer rule (context not confirmed); Lexpera, TKGM 5403 circular No. 17 and the RG PDF
    (fetch refused or empty).
  - Inherited property guide (EN/AR/RU, `updated` → 2026-12-15): one sentence on the ruling in the partition paragraph + Dünya source.
  - Internal links (EN/AR/RU): agricultural guide → build-a-house guide (zoning paragraph: "If what you really want is a family
    home"); build-a-house guide now has 5 incoming post links per language. RU 150k guide has no Iraqi/Saudi sentence (EN/AR do):
    left, audience fit.
  - Country guides (system/countries.php): dual-nationality rows of the 7 countries not checked on 13 Dec re-checked on primary
    texts; `updated_label` → December 2026 / ديسمبر 2026. UAE: Federal Law 17/1972 Art. 15 (national who willingly naturalises
    abroad loses nationality, MoJ elaws) + u.ae (updated 29 Oct 2026: 2021 rule lets nominated investors/specialists keep their
    original nationality); old text "allowed only in limited cases" was misleading → rewritten EN/AR. Qatar: Law 38/2005 Art. 18
    (no other nationality save by Emiri decision) and Art. 11(5) (removal on acquiring another), Refworld/Al Meezan text.
    Kuwait: "bans dual nationality" → nationality can be lost on voluntary acquisition (Gulf News 13 Apr 2026) + Decree-Law
    No. 52 of 2026 in force 13 Apr 2026 (KPMG 23 Apr 2026: naturalised citizens renounce within 3 months); later Decree-Law 79/2026
    (Kuwait Times 23 Aug 2026) has nothing on dual nationality. Saudi EN: Art. 11 prior government permission (Saudipedia
    27 Feb 2023; Arab News 29 Oct 2014 spokesman, Arts. 11/13; sources disagree on which authority, so none named). Iraq:
    Constitution Art. 18 Fourth "senior, security or sovereign position" (was "senior state posts"), EN/AR. Germany: Foreign
    Office FAQ 27 Jun 2024 (no loss, retention permit abolished). UK: GOV.UK dual citizenship (updated 24 Sep 2026). Weak sources
    replaced: The New Arab, The National, Seven Seas, Wego, Naharnet. Saudi AR page held unchanged (9.4 watch from 11 Dec):
    template now takes a per-language `updated_label` and `sources`; Saudi AR keeps نوفمبر 2026 and its old source list (mock
    diff: Saudi AR HTML identical before/after).
  - Mock outside the repo (fresh /home/claude/mock + HEAD build in /home/claude/mock2, stub homepage + sitemap, IndexNow disabled
    in the copies): ok, errors []; changed pages = the 6 post pages, 3 blog indexes, 13 country pages + 2 hubs, sitemap (lastmod
    2026-12-15 for the 6 posts); claude-seo page_checks (commit dd517e7) on 20 changed pages: 0 findings; 1 H1, no heading
    skips, FAQ schema = visible FAQ; no missing internal targets except server-side assets.
  - Next runs: TÜİK November 2026 house sales (not out on 15 Dec) → Esenyurt guide + sell pillar + Iraqi/Saudi figures; Saudi AR
    country page: end the watch around 8 Jan 2027, then align its dual row/sources/label with EN; late Dec / January: 2027
    exemption and brackets, 2027 TKGM fee, DKV threshold, tool-page titles.
- 2026-12-15 (owner sent PageSpeed screenshots, 20:59: homepage mobile TBT 2,750 ms, Speed Index 17.4 s, FCP/LCP 1.7 s,
  CLS 0.001; desktop performance 60; accessibility 90/92: <select> without label, contrast; "improve image delivery" 4,445 KiB,
  cache lifetimes 458 KiB, render-blocking 690 ms; field data "Veri yok" = no CrUX data yet). Commits c5d7ca2 + 4fb0992,
  deployed, status ok, errors [], IndexNow 113 URLs (HTTP 200); live homepage checked: no three.js tag, WebP images, font
  preload, contact-form aria-labels.
  - Cause: three.js (deferred page script) + the whole 3D scene (2,600 buildings, land mesh, passport texture) built and
    rendered from the first second, and a continuously animating canvas (Speed Index never settles).
  - Fix (system/hero-3d.js, hero-3d.css, install.php, generator.php, site-boost.css, blog-extra.css): slides first on a CSS
    background; three.js loads on the first tap/key/wheel or ~3.5 s after load (not on scroll: page scripts scroll on load), the
    three scenes are built in separate idle tasks, canvas fades in, phones ≤ ~30 fps, reduced-motion/save-data stay 2D; Google
    Fonts CSS preloaded, Inter stylesheet dropped; 1200 px WebP copies of the 5 homepage images (2,481→237, 572→89, 937→141,
    457→246, 310→171 KB; 4 of the 5 ".png" files were not PNG inside, so GD detects the format) used + lazy; legacy blog cards
    use them; contact-form aria-labels; .htaccess LI-CACHE (images 30 d, CSS/JS 7 d, woff2 1 y); contrast fixes (kicker
    #c50000, WhatsApp button #137a3e, review note #666, homepage footer #a3a3a3); blank line no longer added above the
    inquiry card each run.
  - Local Lighthouse on a copy of the live homepage (three.js served locally, swiftshader GL, fonts/GA/Unsplash blocked):
    mobile 61 → 96 (TBT 7.6 s → 0.1 s, SI 7.0 s → 1.8 s), desktop 58 → 100, accessibility 87 → 100. Playwright: 3D starts
    after 3.5 s and on an early tap, all three scenes render on 390 px and 1366 px, no console errors.
  - Owner to do: re-run PageSpeed (mobile + desktop) and send the screenshots; Core Web Vitals field data will appear only once
    Chrome has enough real visits.
- 2026-12-16 (daily autopilot, Wednesday): new sell spoke *Power of Attorney for Property in Turkey (2026): How to Sell From
  Abroad Safely* (`/blog/power-of-attorney-turkey-property/`, EN/AR/RU, segment sell; rotation: citizenship 13 Dec, land 14 Dec,
  no post 15 Dec). News check (TÜİK yabancılara konut satışı Kasım 2026, tapu harcı/değerli konut 2027, Resmî Gazete satış/ipotek
  Aralık 2026, foreigners property rule December 2026): nothing new to publish — 2027 revaluation 27.83% and full-rate emlak vergisi
  değeri (Law 7566, Dünya/Hisse.net 27 Nov 2026) already in the ledger and posts; TÜİK November 2026 sales not found yet (results
  were Oct 2026 and Nov 2025); Türkiye Today 24 Sep 2026 "new rules" are proposals without dates; Daily Sabah hit was 2021.
  Intent check: "power of attorney to sell property in Turkey" / SERP = agency and law-firm guides (propertyturkey 2021, tekce
  updated 14 Dec 2026, istanbullawyerfirm Aug 2026, avukatmertcelik Jul 2026, antalyahomes, ffkpartner May 2026, hukukcularevi
  4 Dec 2026) + consulate templates / winnable yes / new URL (sell pillar has one short POA section). Information gain: none of the
  top results covers TKGM circular 2025/6 (online revocation, Türkiye Azil Sistemi), the Secure Payment seller steps for a sale by
  attorney, the seller's 15-day tax return, or the 2010/7 rules that a sale power includes receiving the price and that a POA is
  used even 10+ years later. Titles considered: 10; picked the one with the full phrase. Rubric (EN): content 27, SEO 23, E-E-A-T 14,
  technical 14, AI citation 13 = 91, zero P0. EN 2,265 words incl. tables, 8 H2, 3 tables, 6 steps, 7 FAQ, 12 sources.
  - Facts sourced today: TKGM 2015/5 (1767, 11 Aug 2015, Lexpera): three forms, photo, identity documents (own state's passport/ID
    or Blue Card after 12 Apr 2013; not travel document/residence card/licence), notarised Turkish translation, apostille not
    verifiable (Hague Art. 5), 2010/7 Art. 2 repealed; TKGM letter 2 May 2016 (photo attested by seal or embossed stamp; Noterlik
    Yönetmeliği 93(a)); TKGM 2010/7 (21 Apr 2010, amended 17 Apr 2024): photo glued + sealed, no staple/plastic seal, sale power
    includes registration and receiving the price unless excluded, "adıma kayıtlı" = only property owned on the POA date,
    third-party mortgage express, POA used even 10+ years later; TKGM 2025/6 (5 Dec 2025, Hukuki Haber full text 10 Dec 2025):
    revocation on Web Tapu (all earlier POAs, land registry only), any office, notary/consulate; no fax/e-mail/post; "not without
    me" is not revocation; consulate sheets: New York 2025 ($40.94 first page, $14.20 extra, foreigners with sworn translator,
    property/lawyer POAs only), Chicago (QR copy at any Turkish notary), London (£30–40/page average, new-type TC card for property
    POAs, foreigners with passport + sworn translator); Ministry of Trade Secure Payment guide (Web Tapu start, pool bank, IBANs,
    ₺600 per reference split between sellers, refund by 10:00 next working day; silent on attorneys).
    Not used: TKGM 2015/5 supplementary guide PDF (31 Mar 2022, not read), Web Tapu foreigner portal 2021 (valuation pilot only).
  - Cover: route/terracotta (property card, flight path, suitcase); differs from floorplan/sand of 14 Dec; validator ok.
  - Links to the new post (EN/AR/RU): sell pillar (POA section; revocation sentence now names Web Tapu, any land registry office and
    the central record since Dec 2025 → pillar `updated` 2026-12-16), inherited guide ("From abroad" bullet), after-citizenship
    guide (POA paragraph, pillar link kept). Wording only on the last two, no `updated` bump.
- 2026-12-16 (afternoon run, Wednesday, commit 2e6643b, deployed, status ok, errors [], 81 pages from 27 files, IndexNow 9 URLs
  (HTTP 200); live apartment pillar checked: POA link present): jobs 4 (topic scores) + 2 (links) + 1 (re-check, no `updated` bump).
  GBP post for the week of 14 Dec already drafted.
  - News checks: TÜİK November 2026 house sales not out (Indigo Dergisi 14 Dec 2026: release on 17 Dec; the "141,100 / 1,943
    foreigners" articles are November 2025). Secure Payment System: nothing new after 2 Dec (Alomaliye, Finansopia, Sözcü 1 Dec:
    optional first phase, 3 pool banks, 10 buyer banks; Ajans Türk 1 Dec "mandatory" quotes YAPİDER, not the ministry) → guide
    unchanged. Investor permit (Decision 11994): application procedure still unpublished (Chambers/G&K 4 Dec 2026; Mizan 3 Dec only
    republishes the decision; Müşavirler Kulübü 16 Dec describes an unsourced procedure under another ministry: not used).
  - Job 4: plan/topics.md "Next picks" table, every open topic scored with PLAYBOOK 9.2 (lead ×0.4, fit ×0.3, search ×0.2, effort
    ×0.1). SERP checks today: "sell mortgaged property in Turkey" = no dedicated guide (Wise, law-firm enforcement notes, Chambers,
    TKGM guide) → top sell pick 7.9; "buy apartment in Beylikdüzü as a foreigner" = listings only, "living in Beylikdüzü" = area
    guides → Beylikdüzü area guide 7.5 for the guide phrase only; "selling property in Turkey from Germany" = no Germany-specific
    guide → 7.4; "buy land in Silivri" = listings only → Silivri/Çatalca 7.1 only for a guide phrase; "kat irtifakı vs kat
    mülkiyeti" = guides → 7.0; Pakistani citizenship = crowded CBI-agency guides → 6.9; "Turkey 20 year tax exemption" = tax-firm
    alerts + IMI/Mondaq (Law No. 7582, one sentence in our citizenship pillar) → 6.7; "Turkish citizenship bank deposit" =
    propertyturkey in 6 languages + Mondaq → 6.3. Rotation note: Fri 18 Dec = apartment.
  - Job 2 (EN/AR/RU, links only, no `updated` bump): Secure Payment guide "Selling through a power of attorney" bullet → POA guide;
    apartment pillar sign/pay/register step → POA guide ("which power of attorney forms the Turkish land registry accepts"; the POA
    guide already links back); apartment pillar residence bullet → renewal guide. POA guide now has 5 incoming post links per
    language.
  - Job 1 ($150k investor permit, EN/AR/RU): check date of the pending procedure 30 Nov → 16 Dec 2026 in the table, the checklist
    and two FAQ answers; Chambers 4 Dec 2026 source added. Facts and advice unchanged, so `updated` stays 2026-11-30 (live
    dateModified 2026-11-30). Not changed: the 120-day rule in the renewal guide (IMI Daily / PropertyTurkey say "abolished in
    2016"; our guide cites the consolidated Law 6458 Art. 33(1)(c), last amended 16 May 2025, which we read on 13 Dec).
  - Mock outside the repo (/home/claude/mock, IndexNow disabled in the copy): ok, errors [], 81 pages; edited pages 1 H1, all
    internal blog links resolve.
  - Next runs: TÜİK November 2026 sales (17 Dec) → Esenyurt guide + sell pillar + Iraqi/Saudi figures + after-citizenship buyer
    pool line; GBP post for the week of 21 Dec; late Dec / January: 2027 exemption and brackets, 2027 TKGM fee, DKV threshold,
    tool-page titles; Saudi AR country page watch ends ~8 Jan 2027.
- 2026-12-16 (owner's live requests after the afternoon run; commits 95dec27, 3f1a9fa, d3fe225 (plan), 07e318b + 59d18b9
  (site), deployed, status ok, errors [], IndexNow 21 URLs (HTTP 200); live homepage and titles read back through the connector):
  - Plan: owner asked for a Bursa article (Fri 18 Dec) and a Yalova article (Mon 21 Dec); then refined Bursa to homes and
    quality of life (Numbeo 2026: Bursa first among the Turkish cities listed, Ekonomi Gazetesi / Karar 2 Dec 2026; user-
    contributed data, say so) with Uludağ and Mudanya, land only as a short section; and asked not to run down Istanbul in
    either article. All in plan/topics.md "Owner requests"; AUTOPILOT section 2 now puts owner requests before news.
  - Homepage hero (system/home-hero-3d.html): apartments "From $65,000", "Sea view" chip removed; land "From $60,000";
    "Explore land" opens the Inquiry Form with interest "Land Investment" and keeps its crawlable link to the land guide.
    The 3D scene labels (Esenyurt from $50,000, plots $30,000/$42,000/$58,000, "Sea view" on Plot A-04) left as they are:
    owner's choice.
  - Owner's SEO rules for titles and descriptions (PLAYBOOK section 4 "Metadata"): audit of all 112 built pages + the live
    homepage and the 3 legacy posts. Before: 0 missing or duplicate titles/descriptions, 0 English titles too long; 13
    Russian titles over ~580 px (Cyrillic is wider), 2 Arabic titles over 60 characters, homepage title 65 characters,
    8 country guides sharing one templated description ("for Pakistan buyers", "for the UK buyers"), short Arabic hub,
    country and eligibility descriptions (647–736 px). Fixed: 10 Russian + 2 Arabic titles shortened (posts and tool
    pages), 3 Russian titles drop the brand suffix automatically; homepage title "Istanbul Real Estate Agency for
    Foreigners | Land Istanbul" (58); every country page has its own description (`'meta'`, Saudi AR kept on its watch);
    Arabic hub/country/eligibility descriptions lengthened; emsal, canal and About descriptions trimmed to fit.
    After: tools/check_titles.py on the mock = 0 errors. Keyword check: every post's primary phrase (or its natural
    variant) is in its title; tool and country titles lead with their query.
  - Tooling: system/serp-widths.json (Arial metrics via Liberation Sans; Arabic from DejaVu, scaled 0.729 to joined text)
    used by the generator (drops " | Land Istanbul" when a title would be too wide), tools/validate.py (errors: title over
    60 characters or ~580 px, duplicate title or description; warnings: description outside 140–160 characters, Arabic
    outside 760–985 px) and the new tools/check_titles.py (whole built site, part of the Monday check). First deploy
    measured every character at the default width because the generator runs from admin/includes: the table is now
    copied there too (59d18b9) and brand suffixes came back where they fit.
  - Left (SEO.md task): Russian descriptions are 140–160 characters but ~1,000–1,130 px, so desktop results may cut the
    last words; shorten a few per run to 125–145 characters. Title deed fee guide and Saudi AR country page stay on
    their watch until ~8 Jan 2027.
- 2026-12-17 (afternoon run, Thursday, commit 96e70ac, deployed, status ok, errors [], 81 pages from 27 files; the status log
  holds only the posts/regenerate lines (looks like a second, no-op installer run), so the IndexNow count is not shown; legacy
  v2 confirmed in `_private/legacy-overrides.json` and `blog-data.json`; live Esenyurt guide read back with the November
  figures): jobs 1 (refresh: TÜİK November 2026 data, released today) + metadata (Russian descriptions, SEO.md open task).
  - Facts (TÜİK Konut ve İş Yeri Satış İstatistikleri, Kasım 2026, 17 Dec 2026): 130,167 homes (−11.4%), first-hand 48,716
    (−0.9%), second-hand 81,451 (−16.7%), mortgaged 23,454 (~18%); foreigners 2,000 (−2.2%, 1.5%), Jan–Nov 19,567 (−3.5%, vs
    20,275); Istanbul 887 (44.4%), Antalya 627, Mersin 119; Russia 394, Iran 165, Ukraine 135, Iraq 124, China 120, Germany 106.
    Read: Forbes Türkiye 17 Dec 2026 (totals), Haberler.com 17 Dec 2026 (provinces, nationalities, Jan–Nov), cross-checked with
    Alanya Postası 17 Dec (first/second-hand, foreigners, Jan–Nov) and Yeni Alanya 17 Dec (Istanbul 887, Antalya 627, Mersin 119,
    the six nationalities). Note: the year-on-year rates imply revised 2025 bases (Nov 2025 was first published as 141,100 /
    1,943 foreigners, CNN Türk/Hisse.net 16 Dec 2025); we quote TÜİK's rates as published, not our own. Aksam Haberleri and
    Çağdaş Kocaeli did not load; the TÜİK bulletin itself was not found in search.
  - Updated (EN/AR/RU): Esenyurt selling guide (market paragraph, Jan–Nov foreigners, mortgage share ~18%, FAQ 1; `updated`
    2026-12-17), Iraqi guide (Iraq 124 in November, 4th; Jan–Nov ≈ 1,250 by adding monthly figures; `updated` 2026-12-17),
    Saudi guide (Jan–Nov 19,567, November leaders), Başakşehir guide (Istanbul 887, 44.4%), apartment pillar (2,000 / 887), sell
    pillar (130,167 / 2,000, 1.5%), after-citizenship guide (inline source now Forbes Türkiye). Figure swaps only on the last five,
    so no `updated` bump there. October sources replaced where the October figure left the text (Iraqi guide keeps Hisse.net for
    October's 159).
  - Legacy posts (data/legacy-posts.py, v2; live text was still v1, read through the connector before the bump): trends post
    (table now Jan–Nov, November, October as the year's highest month, November share and Istanbul; context and "who is
    buying" paragraphs and 3 FAQ answers; excerpt/description "to November"; `updated` 2026-12-17; NTV and Alo Maliye sources
    out, Forbes Türkiye and Haberler.com in) and Makkah post (numbers paragraph, Haberler.com source; date unchanged).
  - seo/facts.md: new row "TÜİK house sales, latest month" with a pattern that finds all 20 page versions + the legacy file.
  - Russian descriptions (≤ 985 px): citizenship 2026 (1,107 → 958 px), closed areas (1,105 → 977), emsal (1,096 → 970),
    revoked (1,076 → 982), each 138–140 characters and still naming the page's specifics. validate.py and check_titles.py now
    judge Russian descriptions at 125–145 characters and ≤ 985 px (PLAYBOOK 4), so their warnings list the backlog: 23 post
    descriptions + 4 tool pages (valuation, tax calculator, property-tax calculator, eligibility; tax-calculator RU is in the
    "top-5, do not touch yet" group).
  - Mock outside the repo (/home/claude/mock, stub homepage + sitemap + v1 blog-data.json, IndexNow disabled in the copy): ok,
    errors [], legacy v2 applied; check_titles 116 pages, exit 0; claude-seo page_checks (commit f599db7) on 17 edited pages:
    0 findings except the two legacy pages (image dimensions = stub images only; url-too-long = the owner's original URL).
  - Lead sheet: checked (count only here; no lead data in this repo).
  - Next runs: GBP post for the week of 21 Dec (Monday technical check); more Russian descriptions (secure payment, Iraqi,
    Saudi, Başakşehir…, skip title deed fee and tax-calculator RU); TÜİK December 2026 data mid-January (use the facts.md
    pattern; trends post → v3); late Dec / January: 2027 exemption and brackets, 2027 TKGM fee, DKV threshold, tool-page
    titles; Saudi AR country page watch ends ~8 Jan 2027.
- 2026-12-18 (daily autopilot, Friday): owner request (plan/topics.md, 16 Dec) — new apartment spoke *Buying Property in Bursa as
  a Foreigner (2026): Living Between Uludağ and the Sea* (`/blog/buy-property-in-bursa-as-a-foreigner/`, EN/AR/RU, segment
  apartment; rotation: sell 16 Dec, no post 17 Dec). News check (Resmî Gazete Aralık 2026 yabancı/ikamet, citizenship by
  investment December 2026, 2027 tapu harcı/değerli konut): nothing to publish — Yeni Şafak "sell forex to central bank" is a
  7 Jan 2022 article; the 2027 exemption ₺191,745 (yenibakishaber 24 Nov 2026) is a projection from the 27.83% rate, not the
  official Gelir Vergisi tebliği, so tax-data.json waits for January (AUTOPILOT 7).
  Intent check: "buy property in Bursa as a foreigner" / SERP = general Turkey guides (Global Property Guide 2026, Wise,
  expat.com), investropa Bursa blog posts, turkeyhomes "why Bursa", tekce, homesoverseas / winnable yes / new URL (no Bursa page on
  the site). "living in Bursa" = expat.com guide + forums, expatarrivals, Global Citizen Solutions "best places" → secondary phrase.
  Information gain: none of the top results has dated official Bursa figures — TÜİK Jan–Sep 2026 permits/iskan, the municipality's
  July 2026 JICA risk list, AFAD's 14 active faults, the BUDO winter timetable, KGM road times, the minister's 27 Nov 2026 rail
  statement — or the closed-neighbourhood status for Bursa. Titles considered: 10; picked the one with the phrase and the owner's
  "place to live" angle. Rubric (EN): content 27, SEO 23, E-E-A-T 14, technical 14, AI citation 13 = 91, zero P0.
  EN 1,830 words incl. tables, 8 H2, 2 tables, 6 steps, 7 FAQ, 14 sources.
  - Owner's rules kept: Numbeo line in the owner's wording (first among the Turkish cities, 116th in the world; health care 77.5,
    safety 70.6, cost of living 40.4; Ekonomi Gazetesi + Karar/İHA 2 Dec 2026), user-contributed and five Turkish cities only;
    no other Turkish city ranks, no Istanbul rank or comparison, Istanbul only as the easy neighbour; no TÜİK foreign-sales line;
    "How Land Istanbul helps" says Beylikdüzü office, no office or listings in Bursa; no prices.
  - Facts sourced today: Numbeo's own Bursa page loaded only as a July 2024 copy (QoL 162.91), so not used. Bursa Hakimiyet
    16 Dec 2026 (TÜİK + HGM): Osmangazi 886,111, Yıldırım 654,589, Nilüfer 578,059, Mudanya 112,225, 17 districts 3,263,011,
    central three 64.93%, densities 1,427 / 5,951 / 1,047 per km². Bursadabugun 24 Nov 2026 (TÜİK): Jan–Sep 2026 permits 17,140
    dwellings (+28.1% vs 13,384), iskan 10,120 (−4.7%). Not used: the yearly Bursa permit series (BTSO Ekonomi / Bursadabugun May
    2026 give ~15k for 2025, the Nov article 21,978: they disagree, probably permit vs iskan mixed up). KTB Uludağ page (Kara Tepe
    2,543 m, national park, 36 km, late Dec–late Mar, cable car ~25 min to Sarıalan). UNESCO 1452 (2014, eight components).
    Bursa Hakimiyet 14 Jul 2026 (BBB–JICA: M7.6 İznik–Gemlik scenario; top-10 risk neighbourhoods 8 Osmangazi, 1 Yıldırım,
    1 Nilüfer; most buildings pre-1980 or 1980–2000). Posta/İHA 22 Apr 2023 (AFAD İRAP: 14 active faults; 1999: 286 deaths in
    Bursa, damage in Mudanya and Güzelyalı). FeribotSeferleri (updated 17 Nov 2026): BUDO Mudanya–Kabataş 1 h 50 min, winter
    14 Sep 2026–31 May 2027, 4/5 departures; BUDO's own site did not load. KGM: Osmangazi Bridge completed 1 Jul 2016, motorway
    open 4 Aug 2019, Istanbul–Bursa 3 h → 1 h. Milliyet Uzmanpara 27 Nov 2026: Osmaneli–Bursa construction complete, tests,
    services "2027 ilk yarısı", no date → one sentence, no travel-time projection (owner: rail only with an official date).
    Closed neighbourhoods: no Bursa-specific list or reopening report found (turk.estate 11 Nov 2026 and Uludağ University's
    notice of 16 Dec 2025 say nothing about Bursa) → the article says so and sends readers to the closed-areas guide.
  - Cover: new style `mountain_city` in tools/scenes.py (snow-capped mountain, forested slope with a red cable car, white houses
    with terracotta roofs, generic domed mosque with two minarets, sea bus by a pier), cream palette; registered in make_cover.py
    (keywords bursa/uludag/mountain, apartment list) and AUTOPILOT 5. Differs from route/terracotta (16 Dec); validator ok.
  - Links to the new post (EN/AR/RU, wording only, no `updated` bump): apartment pillar (where-to-buy paragraph), earthquake guide
    (official-figures section, after the Başakşehir link), closed-areas guide (buyers paragraph).
  - Lead sheet: leads file and partner tab checked (count only here; no lead data in this repo).
  - Next: Yalova article Mon 21 Dec (owner request; link this Bursa guide); TÜİK December data mid-January; January 2027
    exemption and brackets once the Gelir Vergisi tebliği is in the Resmî Gazete.
- 2026-12-18 (afternoon run, Friday, commit 6e013ba, deployed, status ok, errors [], 84 pages from 28 files; status log shows only
  the posts/regenerate lines again (second, no-op installer run), legacy trends post v3 confirmed in `_private/legacy-overrides.json`;
  live title deed fee guide has the new H3, live `/free-property-valuation/` FAQ schema has the corrected answer): jobs 1 (refresh of
  the valuation report guide, which turned into a site-wide fact correction, PLAYBOOK 9.6) + metadata (Russian descriptions) + 2 (one
  link). GBP post for the week of 21 Dec not drafted yet (Sunday/Monday run, tie it to the Yalova guide or this correction).
  - Intent check: "Turkish citizenship valuation report" / SERP = agency and law-firm guides (propertyturkey 1 Oct 2026, emlakplatform
    updated 10 Nov 2026, realestateallturkey 21 Aug 2026, restproperty 30 Sep 2026, Mondaq, globallawexperts) / winnable yes / refresh
    `/blog/turkish-citizenship-valuation-report/` (5 Dec, never refreshed), no new URL. Gaps vs the results: emlakplatform still says
    6 months and realestateallturkey "GEDAŞ only"; none gives the 2026 fee floor; realestateallturkey answers "do all foreign buyers
    need a report?" (no), which we did not. No change after 5 Dec found (Batın Yılmaz updated 16 Dec 2026: nothing new identified).
  - Finding (official text): TKGM Circular 2024/4, version in force 9 Dec 2024 (tkgm.gov.tr PDF "Değişik-1"): "yabancıların taraf olduğu
    vatandaşlık kazanımı içeren işlemler dışındaki diğer işlemlerde taşınmaz değerleme raporu aranılmayacak"; citizenship purchases are
    confirmed by the TTB; the TTB amount has no binding effect on the title deed fee. Delil Hukuk (updated 31 Oct 2026): unchanged by the
    28 Sep 2026 amendment; Veryansın column 18 Mar 2025 and realestateallturkey Aug 2026 agree. Circular 2024/2 (memurlar PDF) itself is
    scoped to citizenship determinations "ve diğer bazı tapu işlemleri" and has no declared-price rule. Our pages said since 3–10 Dec that
    a report is "required for every sale to a foreigner since 4 March 2019" and that the declared price "should not be lower" than it:
    both wrong since Dec 2024. Not read: TKGM news/announcement pages and cms-api 2024/4 text (server error / fetch refused), Lexology,
    çelik taş, cinashukuk.
  - Corrected (EN/AR/RU): apartment pillar (intro, rules row, step, costs row, help, 2 FAQ), sell pillar (intro, table, step, costs row,
    help, FAQ), title deed fee guide (intro; H2 "its floor"; H3 "The floor: the municipal tax value"; old "Floor 2" H3 → "The valuation
    report: only for citizenship purchases" with the 2024/4 history and the TTB-not-binding rule; under-declaration paragraph; costs
    row; step; other-costs bullet; help; FAQ 0/2/5), land guide (2 rows, 2 bullets, help, FAQ; a licensed valuation is now "optional"
    advice), agricultural guide, Saudi guide, inherited guide, sell-after-citizenship guide (bullet + 2 table rows), Bursa guide (step,
    price paragraph, FAQ), Başakşehir FAQ, Secure Payment bullet, Esenyurt paragraph, non-resident tax bullet, POA guide (2 bullets).
    `updated` → 2026-12-18 on the posts where a section, table or FAQ answer changed (apartment, sell, title deed fee, land, agricultural,
    Saudi, sell-after-citizenship, valuation guide); one-clause fixes left their dates. Sources added: TKGM 2024/4 PDF (+ Delil Hukuk on
    the pillars, land and valuation guides). Infographics regenerated: title deed fee, apartment pillar, Bursa, land.
  - Tool pages: valuation.php (FAQ "Do I need an official valuation report to sell to a foreign buyer?" → only for a citizenship buyer;
    "sales to foreign buyers" removed from the official-report FAQ; guide anchors EN/AR/RU), proptax.php (extras + FAQ + sources, 3
    languages), countries.php (shared step "Valuation and payment" → "Payment", EN + AR: this also changes the Saudi AR country page on
    its 9.4 watch — a fact correction, logged here). Legacy trends post: costs bullet, `version` 3 (date kept 17 Dec).
  - Left on purpose (watch until ~8 Jan 2027): closed-areas guide "How we help" still says "we coordinate the valuation report" (not a
    legal claim). Tax-number guide's name-matching sentence and the residence-renewal guide's inheritance/gift remark are correct as is.
  - Valuation guide (EN/AR/RU, `updated` 2026-12-18): new H2 "Do foreigners need a valuation report if they are not applying for
    citizenship?" after the CTA (2024/4 link, link to the apartment pillar), FAQ 7 replaced (GYO question → this question; GYO stays in
    the table, the changes list and the off-plan section); fee paragraph + FAQ: SPK 2026 minimum fee tariff ₺17,622 up to 250 m², ₺20,217
    for 251–500 m² (Resmî Gazete 1 Jan 2026 via Ekonomi Gazetesi and AA/Uzmanpara, 1 Jan 2026; alomaliye's KDV/Birlik/GBM add-ons not
    confirmed, not used).
  - seo/facts.md: valuation rows rewritten (when a foreigner needs a report; no valuation floor on the declared price, with patterns that
    catch the old wording: 0 hits now) and new row "Valuation fee: SPK minimum tariff" (re-check in January).
  - Russian descriptions (≤ 985 px, 131–136 characters): valuation guide (1,129 → 942 px), apartment pillar (no longer lists "оценка"),
    sell pillar, Secure Payment, Saudi, land guide. Backlog: 17 posts + 4 tool pages (validate/check_titles notes).
  - Mock outside the repo (/home/claude/mock, stub homepage + sitemap + stub blog-data from legacy-posts, IndexNow disabled in the copy):
    ok, errors [], legacy v3 applied, 84 pages; check_titles 119 pages, only error = stub homepage without meta description; 23 edited
    pages: 1 H1 each, FAQ schema present, no missing internal targets. claude-seo page_checks not run (Monday job).
  - Lead sheet: checked (count only here; no lead data in this repo).
  - Next runs: GBP post for the week of 21 Dec; Yalova article Mon 21 Dec (morning: write the valuation rule as corrected today);
    Monday technical check; TÜİK December data mid-January; January 2027: exemption and brackets, TKGM fee, DKV threshold, SPK 2027
    valuation tariff (facts.md row); closed-areas and Saudi AR watches end ~8 Jan 2027.
- 2026-12-19 (afternoon run, Saturday, commit 6d56266, deployed, status ok, errors [], 84 pages from 28 files, IndexNow 16 URLs
  (HTTP 200); live POA guide checked: new Esenyurt link present): jobs 2 (internal links) + 5 (quality pass, Esenyurt selling
  guide) + metadata (Russian descriptions) + GBP draft for the week of 21 Dec. No `updated` bumps (wording, links and metadata only).
  - News checks, nothing to publish: investor permit (Decision 11994) procedure still not found (searches today return only the
    18 Nov decision coverage); Secure Payment System: no change after 2 Dec in today's results; 2027 figures: no official 2027
    valuable-housing threshold, TKGM fee, capital gains exemption or income tax brackets yet — Milli Gazete 4 Nov 2026 gives a
    projected DKV threshold (~₺22.6m from 17,711,000 × 1.2783, "kesin tutar Resmî Gazete'de yayımlanmasıyla netleşecek"),
    Hisse.net 27 Nov 2026 only the 27.83% revaluation (already on the site) and an adviser's estimate; Habermeydan/İnegöl Online
    (6 Aug 2026) are building cost tables, not the threshold. Wait for the end-December / January Resmî Gazete (AUTOPILOT 7).
  - Job 2 (incoming-link audit, EN/AR/RU post bodies): lowest were Bursa 3 (new, launch minimum met), Esenyurt selling guide 4,
    Iraqi 4/4/3 and Saudi 4/4/3 (RU 3: the investor-permit RU version leaves out the Iraq/Saudi sentence on purpose, Russian
    audience, left as is). Esenyurt guide is a sell money page next to our office, so it got 3 contextual links, EN/AR/RU: POA guide
    ("How Land Istanbul helps", flats near our office: who buys, prices by neighbourhood, selling with a tenant), inherited guide
    ("The sale itself" intro), urban transformation guide (option "Sell your flat before the process": the building documents buyers
    in western Istanbul ask for first). Now 7 per language. Not linked from the sell-after-citizenship guide ($400k flats; the
    Esenyurt guide does not fit that reader).
  - Job 5 (Esenyurt selling guide, wording only): EN "a 38% rise in lira … is not a 37% gain" → "38% gain" (AR/RU already said 38%);
    table row "Rail" / "النقل السككي" / "Рельсовый транспорт" → "Public transport" / "النقل العام" / "Общественный транспорт" (the
    row lists the metrobus, which is not rail). Figures re-read against the sources: 7,668 / 65,232 = 11.8% correct; alt texts in
    all three languages describe the images.
  - Russian descriptions (≤ 985 px, 130–140 characters): Esenyurt (1,055 → 940 px), Iraqi (1,077 → 917), Başakşehir (1,099 → 932;
    no longer says "closed addresses"), investor permit (990 → 944), non-resident tax (1,039 → 977), POA (1,070 → 950), urban
    transformation (1,070 → 977), inherited (1,106 → 950). Backlog now 9 posts (agricultural, title deed fee [watch until ~8 Jan],
    tax number, off-plan, Canal, sell after citizenship, earthquake, renewal, build a house) + 4 tool pages.
  - GBP draft for the week of 21 Dec in seo/gbp-posts.md: selling a flat in Esenyurt or Beylikdüzü (Q3 2026 district sales from
    the guide's sources, the documents buyers ask for, Secure Payment System), button → the Esenyurt guide, photo = its steps image.
  - Mock outside the repo (fresh /home/claude/mock, stub homepage + sitemap + empty blog-data, IndexNow pointed at 127.0.0.1 in the
    copy): ok, errors [], 84 pages; 16 edited pages: 1 H1 each, new descriptions in the head, 0 missing /blog/ targets;
    check_titles 116 pages, only error = stub homepage without meta description.
  - Lead sheet: checked (count only here; no lead data in this repo).
  - Next runs: Monday 21 Dec technical check (claude-seo page_checks on the mock) + Yalova article in the morning; more Russian
    descriptions (tool pages: valuation, property-tax calculator, eligibility; tax-calculator RU stays in the "do not touch" group);
    January 2027: exemption and brackets, TKGM fee, DKV threshold, SPK valuation tariff; closed-areas and Saudi AR watches ~8 Jan.
- 2026-12-20 (owner's live request): the owner confirmed we have a team in Bursa (and Yalova) and asked that "How Land
  Istanbul helps" say so and that we guide buyers to the project and location they want. Bursa guide (EN/AR/RU): closing
  section rewritten (head office Beylikdüzü + team on the ground in Bursa; projects/neighbourhoods, viewings, document checks,
  valuation, land registry, residence/citizenship file; no promised outcomes). Wording only, no `updated` bump. plan/topics.md
  owner-request note updated so the Yalova article (21 Dec) does the same.
- 2026-12-20 (owner): made the "our team in that city" rule permanent in AUTOPILOT section 4 (teams confirmed: Istanbul,
  Bursa, Yalova; other cities only after the owner confirms).
- 2026-12-20 (afternoon run, Sunday, commit 7400d3b, deployed, status ok, errors [], 84 pages from 28 files, IndexNow 9 URLs
  (HTTP 200); live emsal guide checked: new 60% paragraph and July bullet present): jobs 1 (refresh, emsal guide) + 3 (tool pages:
  Russian descriptions, valuation hub links) + 2 (links). GBP post for the week of 21 Dec already drafted (19 Dec).
  - Intent check: "emsal Turkey" / "what does emsal mean" / SERP = dictionary pages, deal-tr's emsal/KAKS/TAKS calculator guide,
    Wikipedia, TKGM procedures guide / winnable yes / refresh `/blog/emsal-zoning-turkey/` (6 Dec, never refreshed), no new URL.
  - News check (zoning rules after 1 July 2026): no new Planned Areas Zoning Regulation amendment found. 7 Nov 2026 Resmî Gazete =
    ÇED regulation; 12 Nov 2026 = post-disaster damage-assessment regulation; Mekânsal Planlar Yapım Yönetmeliği change 22 Jan 2026
    (RG 33145, annexes only, per alomaliye); Aydınlık "imar hakkı aktarımı" piece is 12 Sep 2025 (the Sept 2025 land readjustment
    amendment already in the guide). Resmî Gazete archive page and the alomaliye consolidated PDF did not load today.
  - Finding (Hukuki Haber, Av. Gökhan Bilgin, 4 Jul 2026, analysis of the 1 July 2026 amendment): Art. 5(6) rewritten — TAKS 40%
    default for detached/block layouts kept; parcels with no KAKS, or KAKS but no TAKS, follow the setback distances with TAKS ≤ 60%,
    "mutlak bir hak" değil; 30% cap on emsal exclusions unchanged. The guide described only the old no-emsal rule.
  - Emsal guide (EN/AR/RU, `updated` 2026-12-20: a rule was missing): no-emsal paragraph rewritten (setbacks × floors, the 60% ceiling,
    the 40% default still applies, ask the municipality); new July 2026 bullet on the 60% rule; e-Devlet display example now says
    "when we checked on 6 December 2026" (the 26 Nov–25 Dec display ends this week) + check again before signing. Source added.
    Build-a-house guide's 40% sentence (Art. 8(5) + 5(6)) is consistent, left as is.
  - Russian descriptions (≤ 985 px): property-tax calculator (1,079 → 964 px), valuation (1,079 → 918), eligibility (998 → 893),
    blog index /blog/ru/ (1,061 → 929, generator.php). Backlog: 9 posts (agricultural, title deed fee [watch until ~8 Jan], tax
    number, off-plan, Canal, sell after citizenship, earthquake, renewal, build a house); tax-calculator RU stays untouched.
  - Valuation hub (sell hub, PLAYBOOK 2.2: hub links to all spokes), EN/AR/RU "Guides for sellers": + POA guide (16 Dec spoke, was
    missing) and + emsal guide for land sellers (the form offers "Land / plot").
  - Mock outside the repo (fresh /home/claude/mock, stub homepage + sitemap + empty blog-data, IndexNow pointed at 127.0.0.1 in the
    copy): ok, errors [], 84 pages; edited pages 1 H1 each, 0 missing internal targets; check_titles 116 pages, only error = stub
    homepage without meta description.
  - Lead sheet: checked (count only here; no lead data in this repo).
  - Next runs: Monday 21 Dec technical check (claude-seo page_checks) + Yalova article in the morning; Russian description backlog;
    January 2027: exemption and brackets, TKGM fee, DKV threshold, SPK valuation tariff, property-tax tool to 2027 values;
    closed-areas and Saudi AR watches end ~8 Jan 2027.
- 2026-12-20 (owner sent a Search Console Performance export, web, 19 Sep–18 Dec 2026; commit 21052a5, deployed, status ok,
  errors [], IndexNow 3 URLs (HTTP 200)): facts recorded in SEO.md "Update 20 Dec 2026" (totals, last 28 days 88 clicks / 1,400
  impr vs 1 / 206, weekly trend, per language EN/AR/RU, queries, page start values, countries, devices).
  - 9.4 decisions: closed areas EN (39 impr, pos 12.4) / SERP = turk.estate (12 Jun, updated 11 Nov 2026), Türkiye Today (6 Jun
    2026), RestProperty (16 Jan 2026, district tables, pre-June) / no gap we can name (our page has the timeline, district table,
    address check and FAQ; no new official text: NTV's Göç İdaresi statement is 16 Jul 2023) → no change. Inherited guide: new
    FAQ 2 "Can foreigners inherit property in Turkey?" (EN/AR/RU) for "inheritance of foreigners in turkey" (8 impr, pos 10.9),
    built from the page's Article 35 paragraph (IBA/Ülken 9 Jun 2026, Kulaçoğlu); no `updated` bump. Sell pillar (158 impr,
    pos 37.9) and property-tax calculator (126, pos 40.4) are outside 8–20 and already linked from the strongest pages: no change.
    Canal EN pos 5.0 with 22 impr: too few to judge CTR. Watches (closed areas AR, title deed fee, Saudi AR) untouched.
  - Mock outside the repo: ok, errors [], new FAQ visible + in FAQPage schema in all three languages, 1 H1 each.
  - Ask the owner for the Generative AI features export next time (not in this file).
- 2026-12-20 (owner sent the Generative AI features export, 19 Sep–18 Dec 2026): recorded in SEO.md "Update 20 Dec 2026"
  (495 impr / 5 clicks vs 334 / 1 on 11 Dec; weekly 64 → 104 → 110; closed areas AR 55 impr, 2 clicks; AR share 20% of AI vs 9%
  of web impressions). No page change from this report (monitoring, PLAYBOOK 9.8); no deploy needed.
- 2026-12-20 (owner sent his PDF "landistanbul.com SEO yol haritası", 20 Dec 2026): adopted as `seo/roadmap.md` (90 days,
  Site vs Owner tasks, measures with 28-day start values); SEO.md now has every afternoon run do one open Site task of the
  current phase first; plan/topics.md notes that the roadmap confirms the morning order (mortgaged → Beylikdüzü living →
  selling from Germany). Roadmap claims checked against the repo: GA4 (G-168L11FS04) + `generate_lead` events already exist
  (lead measurement = an owner-side GA4 setting); the homepage nav linked only "Tax Calculator" → `/tax-calculator/`.
  - Phase 1 task done: "Calculators" menu (desktop dropdown, mobile = two links) on the homepage (install.php, bounded regex,
    re-run safe: second installer run left the homepage unchanged), generated pages (generator.php) and the tax calculator
    (taxcalc.php, also `/tax-calculator/ru/`: nav only, no title/content change); EN/AR/RU labels; fourth homepage band tile for
    the property-tax calculator (site-boost.js v3, 4 columns / 2×2 under 1,180 px); homepage site-boost assets hashed.
  - Checks on the mock (stub homepage with the live nav markup + live nav CSS): dropdown opens on hover/focus at 1,280 px (EN,
    AR RTL, RU), mobile menus readable at 375 px (RU long labels wrap), footer "Tax Calculator" link elsewhere untouched;
    validate 0 errors; check_titles 116 pages, only the stub-homepage error; every checked page has 1 H1 and both calculator links.
- 2026-12-21 (morning run, owner request: Yalova article, segment land): phrase "buy property in Yalova as a foreigner" / SERP = generic
  agency guides (tekce 14 Dec and 7 Dec 2026, deal-tr 13 Dec 2026), listings and national guides / winnable yes / new URL
  `/blog/buy-property-in-yalova-as-a-foreigner/`. Information gain (9.1): none of the ranking pages names the zoning plan in force, the
  half-rate property tax outside metropolitan municipalities, the closed neighbourhoods, a dated earthquake figure, timeshare cases or a
  dated ferry timetable; deal-tr still quotes the old $75,000 residence minimum.
  - Sources opened: Yalova 2025 environmental status report (Nov 2026), 2021 amendment report of the 1/50,000 plan, Çınarcık Şenköy
    1/1000 plan report (Feb 2026), PwC 2026 property tax rates, Yalova Municipality (population, 1999 deaths), FeribotSeferleri, Gazete
    Gebze, Yalova Gazetesi, JS Vural, AA reports. The 2015 1/25,000 plan notes still online are superseded by the 1/50,000 plan: not used.
  - Not used: Yalova total house sales for November (Yalova Hayat gives both 1,160 and 1,201 in one article).
  - 10 titles written, self-score 93/100, 0 P0. Links to it: Bursa, land pillar, build-a-house, agricultural land (EN/AR/RU, no `updated`
    bump). New cover style `forest_coast` (tools/scenes.py).
- 2026-12-21 (afternoon run, Monday, commit 37ce83e, deployed, status ok, errors [], 87 pages from 29 files, IndexNow HTTP 200):
  roadmap Phase 1 task (property-tax calculator page) + job 1 (cost facts on 4 guides) + job 6 (Monday technical check).
  - SERP "property tax in Turkey" / "buying costs Turkey foreigners" = guides with rate tables (Global Citizen Solutions 2 Oct 2026, tekce
    purchase costs 14 Dec 2026, RestProperty 28 Apr 2026, Wise Dec 2025, Emlak Platform 10 Nov 2026). Gaps we fill: none links its
    official sources, none explains the 2027 full revaluation or the February–August valuable housing instalments, and their fee and
    VAT figures contradict each other. Same URL, no new page.
  - `/turkey-property-tax-calculator/` (EN/AR/RU): rate table, total buying-cost table (nine items), 2027 payment calendar, 2027 revaluation
    table, linked source list, FAQ "total costs of buying property in Turkey as a foreigner", link to the new Yalova guide. Lead form
    now follows the cost examples. Title, description and slug unchanged (start values: pos 40.4, 126 impressions, 20 Dec export).
  - ERRORS OF OURS found and fixed: (1) the land registry service fee was given as ₺2,227 × coefficient only; TKGM's 2026 tariff adds a
    fixed ₺20,868 per property when a foreigner is a party (₺27,549 in total at coefficient 3), so the calculator understated every foreign
    buyer's cost. Fixed in the calculator, the title deed fee guide, and new rows in the apartment, citizenship and sell guides.
    (2) "the 2026 tax value was capped at twice the 2025 value" → three times ("iki kat fazlasını geçemez", communiqué 89 example
    900,000 → 2,700,000). (3) Valuable housing tax: return by 20 February, two instalments in February and August, only home exempt
    (page said "paid in February"). (4) Threshold source is communiqué 88, not 89. (5) Buyer's notification: three months for October–
    December purchases. Three new ledger rows in seo/facts.md.
  - `updated` 2026-12-21 on the four guides (a cost fact was missing). The title deed fee guide was on watch until ~8 Jan: corrected
    anyway because a wrong cost outweighs the test; read its January numbers with that in mind.
  - 2027 increase: Treasury minister says increases will follow inflation targets (BD Turkey column, 21 Dec 2026), no presidential decision
    published (Sabır Gazetesi, 16 Dec 2026). Watch the Resmî Gazete at the end of December: a decision would change the 27.83% on the
    property-tax page, the title deed fee guide and `PT_DATA['reval_next']`.
  - Technical check (mock outside the repo, 119 pages, claude-seo page_checks): 0 Critical, 0 High; 1 Medium = a legacy card image that
    exists only on the live server. check_titles: no errors except the stub homepage; sitemap = built pages; no missing internal targets
    except the live-only legacy posts; every page has a breadcrumb; live homepage title, H1 and alternateName correct; www → apex 301
    rule in place. RTL: FAQ accent line now on the reading side. No mobile overflow on the edited page (390 px).
  - IndexNow: a CSS edit changed the `?v=` suffix in every page and sent 118 URLs as "changed". install.php now compares pages without
    those suffixes (tested: old state converted silently, CSS-only change 0 URLs, one edited page 1 URL).
  - Not used: DASK 2026 example labelled 08.01.2026 on dask.gov.tr (its unit value is the August one); we computed from the September
    unit value and the published rates. VAT 1%/8% figures on some guides are outdated.
  - Lead sheet: checked (count only here; no lead data in this repo).
  - Next runs: roadmap Phase 1 "tax calculator intro + rules in one table" (EN/AR); Russian description backlog (9 posts); January 2027
    figures (exemption, brackets, TKGM fees incl. the foreigner extra, valuable housing threshold, SPK tariff); watches end ~8 Jan.
- 2026-12-22 (afternoon run, Tuesday, commit 31b0488, deployed, status ok, errors [], 87 pages from 29 files, tax calculator pages
  updated: 2 (EN/AR), IndexNow 7 URLs (HTTP 200); live EN/AR pages checked: new section and lead present): roadmap Phase 1 task
  (tax calculator intro + rules table) + metadata (Russian descriptions) + January-figures news check. No `updated` bumps.
  - SERP "turkey capital gains tax" / "capital gains tax property sale 5 years" = guides (Property Turkey 18 Apr 2026, RestProperty
    3 and 5 Sep 2026, Wise 8 Dec 2025, Global Property Guide), Bloomberg Tax news / winnable: yes (tool + precise answer) / target
    `/tax-calculator/`, no new URL. Gaps: Property Turkey gives the 2026 exemption as ₺150,588 (unrounded; GİB guide: 150.000 TL),
    Wise still shows old 13,000/30,000/110,000 bands, RestProperty 5 Sep gives no figures, only RestProperty 3 Sep has the 2026
    bracket table; none links an official source and none gives the non-resident 15-day return.
  - Sources opened: GİB "Diğer Kazanç ve İratlar" guide (Şubat 2026, Yayın No 591: 5-year rule, "karşılıksız edinilenler dışında",
    Yİ-ÜFE "%10 veya üzerinde", months before purchase/sale, "2026 takvim yılı için istisna tutarı 150.000 TL", deductible
    "satıcının üzerinde kalan giderler ve ödenen vergi ve harçlar", March return + March/July instalments); GİB brochure
    "Gayrimenkullerin Elden Çıkarılması" (Şubat 2025, Yayın No 548: dar mükellefler not filing an annual return → münferit
    beyanname at the tax office where the property is, within 15 days, tax paid within the filing period; 5 years counted in
    calendar days); Communiqué 332 = RG 31 Dec 2025 no. 33124 (5th repeat) via alomaliye.
  - `/tax-calculator/` (EN/AR): hero lead rewritten answer-first (EN "Turkey's capital gains tax on property applies only when you
    sell within five years of acquiring it: after five years, and for inherited or gifted property, the gain is tax-free. Within
    five years, the inflation-indexed gain above ₺150,000 a year (2026) is taxed at 15% to 40%, for foreigners and Turkish
    citizens alike."); new section under the calculator "Turkey capital gains tax on property: the rules in one table (2026)":
    which sales, inherited/gift, foreign sellers, cost + Yİ-ÜFE, deductible costs, exemption, rates, residents, non-residents,
    each row with linked official source. Mobile: rows stack under 700 px (checked at 390 px EN/AR, no overflow; desktop 1,280 px).
    Title, description, H1 and slug unchanged. RU page byte-identical (watch). Leave the page alone 3–4 weeks except the January
    figures.
  - Russian descriptions (≤ 985 px): tax number (1,063 → 947 px), off-plan (1,031 → 939), sell after citizenship (1,060 → 977),
    renewal (1,080 → 972), earthquake (1,074 → 981). Backlog: agricultural, Canal, build a house, title deed fee [watch until
    ~8 Jan]; `/tax-calculator/ru/` stays untouched.
  - January figures: not published yet. News (CNBC-e and Finanshatti 3 Nov 2026, Milliyet Uzmanpara 24 Nov 2026) give the 2027
    exemption as ₺191,745 = 150,000 × 1.2783, framed as "bekleniyor"; no communiqué number or RG date; no 2027 brackets anywhere.
    Note for January: past exemptions were rounded down to the full thousand (2023 55,000 from 25,000 × 2.2293; 2024 87,000; 2026
    150,000 from 120,000 × 1.2549 = 150,588), so the official 2027 amount may be ₺191,000, not ₺191,745. Our non-resident and
    sell-after-citizenship guides quote ₺191,745 as "news calculations": replace with the communiqué figure when it is out
    (facts.md row, tax-data.json, tax calculator strings). The RG item of 18 Dec 2026 could not be opened (robots).
  - Mock outside the repo (fresh /home/claude/mock, stub homepage + sitemap, IndexNow pointed at 127.0.0.1 in the copy): ok,
    errors [], 87 pages; tax calculator EN/AR 1 H1 each; check_titles 119 pages, only error = stub homepage without description.
  - Lead sheet: checked, no new leads (count only here; no lead data in this repo).
  - Next runs: Phase 1 left: January 2027 figures (≤ 3 days after the RG), PageSpeed check (Site or Owner); GBP post for the week
    of 28 Dec; Russian description backlog; watches end ~8 Jan 2027.
- 2026-12-23 (morning run, segment sell, roadmap phase 2 page): phrase "sell mortgaged property in Turkey" / SERP = one buyer-side guide
  (RestProperty 22 Jul 2026), a glossary page (2base), general selling guides (Wise Dec 2025, tekce), foreclosure notes, bank and mortgage
  pages / winnable yes / new URL `/blog/sell-mortgaged-property-in-turkey/`. Information gain (9.1): none of them gives the official
  same-day e-release rule (TKGM 9 Aug 2017), the bank-fee limits in the version of 18 Dec 2026 (RG 33464), the 1%/2% cap with a lira
  example, Civil Code Art. 888, the difference between haciz, kamu haczi and ihtiyati tedbir, or what TKGM's citizenship guide says about
  mortgaged property. RestProperty writes that every haciz blocks registration: our page corrects that with sources.
  - News check: no new decision on foreigners, residence or citizenship found; Secure Payment System still optional (Hukukçular Evi,
    updated 16 Dec 2026). New on 18 Dec: CBRT Communiqué 2026/15 (consumer fee rules), used in the article.
  - Not used: a tapu release duty of ₺504.80 quoted by one law office (KPMG's 2026 table shows that amount as an enforcement-office fee);
    HesapKurdu's claim that the Secure Payment System pays the seller's loan first (not in the ministry's announcement).
  - Not opened today: the Civil Code and Enforcement Law on mevzuat.gov.tr (robots), so Arts. 883, 884, 888 and İİK 106, 110, 153 are cited from law-office
    pages that carry the text; the ministry's Secure Payment guide PDF (announcement text used instead).
  - 10 titles written, self-score 93/100, 0 P0. Links to it: sell pillar (wording corrected: a mortgage does not forbid a sale; `updated`
    2026-12-23), POA, Esenyurt/Beylikdüzü, after-citizenship, Secure Payment (EN/AR/RU, links only) and the valuation hub. New cover style
    `unlock`. Two new ledger rows in seo/facts.md. Mock outside the repo: ok, errors [], 90 pages, 1 H1 each, no missing targets.
- 2026-12-23 (afternoon run, Wednesday, commit b7700a5, deployed, status ok, errors [], 90 pages from 30 files, IndexNow 43 URLs
  (HTTP 200)): roadmap Phase 1 task (mobile speed) + job 1 (legal error corrected on the residence pages) + metadata (3 Russian
  descriptions) + GBP draft (week of 28 Dec) + January-figures news check.
  - ERROR OF OURS found and fixed: the renewal guide, the $150k investor guide, the Saudi guide and 12 country pages said that Law
    No. 6458 Art. 33(1)(c) bars renewal after more than 120 days abroad in a year "as in force in December 2026". The clause was
    repealed by Law No. 6735 Art. 27(10)(d), in force 13 Aug 2016. Göç İdaresi's own copy of the law (YUKK-TURKCE.pdf) shows
    "c) (Mülga: 28/7/2016-6735/27 md.)" and Art. 33(2) "İkamet izninin yurt dışında kalış süresi bakımından iptaline ilişkin usul ve
    esaslar yönetmelikle düzenlenir". Cause: on 13 Dec we read Lexpera, which prints the old text beside its Mülga note; on 16 Dec
    we noted that IMI Daily / Property Turkey said "abolished in 2016" and kept ours. Rule added to PLAYBOOK section 4.
  - What is still open, stated on the pages: the Implementing Regulation (17 Mar 2016) Art. 29(1)(c) still names 120 days. IMI Daily
    (18 Nov 2026) reports Göç İdaresi saying the limit was abolished; SKF Vision Law (law as of 17 Nov 2026) and Nil Hukuk (26 Sep
    2026) still list it as a ground for cancellation; Yayla Law (22 Dec 2026), Av. Çetin Sazak (2 Jul 2026) and BAL (Sep 2016) say the
    statutory limit is gone. We call 120 days a warning line and send readers to the directorate. Added the rule that does apply:
    Art. 28 (more than 6 months abroad in one year, or 1 year in five, interrupts residence).
  - Renewal guide (EN/AR/RU, `updated` 2026-12-23): title, description, excerpt, intro, table row, section rewritten under the question
    people search ("Is the 120-day rule still in force..."), FAQ, step infographic, five linked sources, visible correction note.
    Also dropped our unsourced claim that time abroad "sinks more renewals than the property value". Investor guide (`updated`
    2026-12-23): new FAQ "Is there a minimum stay in Turkey for the investor permit?" (Decision 11994 sets none). Saudi guide
    (`updated` 2026-12-23): bullet corrected. Closed areas: link wording only, no bump (AR on watch). Country pages EN/AR: two FAQ
    answers and two sources; the Saudi AR page only changed one link label (watch). Ledger row rewritten in seo/facts.md.
  - Not touched, for the social task: the 15 Dec post and spec (social/specs/2026-12-15-residence-permit-renewal-rules.json) say more
    than 120 days abroad "can cost you a short-term permit", without saying the law clause was repealed.
  - Investor permit procedure: six pages read (Property Turkey, IMI, IDEAL, Hukukçular Evi, Mizan, Müşavirler Kulübü updated 21 Dec): none
    reports a published Interior Ministry procedure. Müşavirler Kulübü contradicts the decision text (company routes, conformity
    certificate, Gazette number): not used. "Checked on 16 December" wording left as it is.
  - Speed (generated pages; homepage done 15 Dec): the Google Fonts stylesheet blocked the first paint and the font swap moved the page.
    New system/fonts.php + system/fonts/ (Roboto Condensed and Cairo, OFL, subset to our characters: 34 + 4 KB EN, +21 KB RU, 45 KB
    AR), @font-face inline, metric-matched fallback fonts so lines wrap the same before and after the swap; preload only for Arabic
    (for EN/RU it delayed the cover image). Blog and related cards use 720 px WebP copies (/blog-images/cards/, made by the
    installer from auto/*-hero.jpg). Breadcrumb stays on one line on phones. Menu contact button: white text (contrast 3.75 → 4.78).
    Median of 5 throttled runs, before → after: title deed guide FCP 0.94 → 0.64 s, LCP 0.98 → 0.96, CLS 0.21 → 0.00; AR closed areas
    CLS 0.21 → 0.00 but LCP 1.07 → 1.42 s; /tax-calculator/ FCP 0.95 → 0.50, CLS 0.14 → 0.00; AR 0.17 → 0.00; /blog/ LCP 1.08 → 0.63.
    The "before" runs simulate Google's servers with fixed delays, so read them as a comparison, not as field data. Local
    Lighthouse mobile: 100 on /tax-calculator/, the renewal guide and /blog/. `/tax-calculator/ru/` changed only in its font tags.
  - IndexNow compares pages with the old font and card tags, so 43 really changed URLs were sent, not 120.
  - January figures: still not published. 27.83% is official (Communiqué 599, RG 24 Nov 2026). News of 21–22 Dec 2026 (Bursa Hakimiyet,
    Gerçek Gündem, Millî Gazete, all from Türkiye Gazetesi) expect a presidential decision by year-end cutting the increase to about
    21% for MTV, passport, notary and TITLE DEED fees: expectation only, nothing in the Resmî Gazete, so nothing on our pages. Check
    daily from 29 Dec: it would change the TKGM service fee and maybe the property-tax page, the title deed guide and `reval_next`.
  - Russian descriptions (≤ 985 px): agricultural (1,124 → 924 px), Canal (1,115 → 926), build a house (1,117 → 924). Backlog: title deed fee
    [watch until ~8 Jan]; `/tax-calculator/ru/` stays untouched.
  - Mocks outside the repo (/home/claude/mock0 = old, /home/claude/mock = new): ok, errors [], 1 H1 on every generated page, missing
    targets only for live-only files; no mobile overflow at 412 px (EN, AR), 1,280 px checked (RU blog index, tax calculator).
  - Live check: status file, server file list (fonts, 30 card images) and the live HTML of the renewal guide and tax calculator read through
    the connector. Not checked: the HTTP response of the font files (the fetch tool was not allowed to open them today). If one failed, the
    matched system font would show instead.
  - Lead sheet: checked, no new leads (count only here; no lead data in this repo).
  - Next runs: last Phase 1 site task = January 2027 figures (≤ 3 days after the RG); then Phase 2 (eligibility tool and country guides to
    800+ words, data page of thresholds); watches end ~8 Jan 2027; homepage could use the same self-hosted fonts.
- 2026-12-24 (afternoon run, Thursday, commit 23ba969, deployed, status ok, errors [], 90 pages from 30 files, IndexNow 20 URLs
  (HTTP 200)): roadmap Phase 2 task (Arabic and Russian local wording) + job 1 (apartment guide refreshed) + job 2 (links) + GBP
  draft (week of 4 Jan) + January-figures news check.
  - SERP "شروط شراء عقار في تركيا للأجانب 2026" = guides by agencies (Ramzy, Akarat Istanbul, Dalil Arab TR, Emlak Platform, Lale Group
    on "الجنسيات الممنوعة") / winnable: yes / target: AR apartment guide, no new URL. Gap (9.4): the results above us answer "who may
    not buy" and "which papers"; our guide only said "most countries". Three of them still call the valuation report compulsory for every
    foreign buyer (wrong since 9 Dec 2024). None links the official document list or says the sources disagree on Turks of Syrian origin.
  - Apartment guide (EN/AR/RU, `updated` 2026-12-24): new sections "Which nationalities can buy property in Turkey?" (table by passport,
    each row with its basis) and "What documents does a foreigner need...", one new FAQ, 7 new sources. AR also: title, H1, description,
    excerpt and a section "شروط شراء عقار في تركيا للأجانب في 2026" above the rules table.
  - Sources opened: TKGM procedures guide in English (December 2020: 184 countries p. 12, Art. 35 p. 20, documents p. 24); invest.gov.tr
    (updated 11 Aug 2026: document list, no residence permit needed); Sayıştay Dergisi 95 (2014: reciprocity abolished 2012); Lexpera Blog
    21 Mar 2023 and Çitil 2021 (Syria: decree 6/7104, Law 1062); AEK 22 Dec 2026, Bayraktar 14 Dec 2026, Emir Law 22 Feb 2026; Ayaturk
    30 Sep 2026. No 2025–2026 decision changing the rule for Syrians found. Only law firms name Armenia, Cyprus, Cuba and North Korea:
    the page says so.
  - Corrected before publishing: a first reading said Palestinian passports need a residence certificate; the full sentence covers only
    refugee and travel documents issued by other countries. Ask for the complete sentence, not a cut quote.
  - Not used: Emir Law's "foreigners cannot buy agricultural land" (contradicts TKGM); Konya guide (old USD 1 million threshold);
    Emlak Platform's tax-clearance and 3-month report claims. Not opened: yourkeyturkiye.gov.tr FAQ, Arıkan Salim (site refused).
  - Wording only, no `updated` bump: AR property-tax calculator title, H1, description ("الضرائب العقارية في تركيا 2026"); AR citizenship
    lead ("جواز السفر التركي"); RU land guide title, H1, description, lead ("купить участок в Стамбуле").
  - Links to #nationalities from the land, Bursa and inheritance guides (EN/AR/RU) and the country hub (EN/AR). Anchored H2s now stop
    below the fixed menu (scroll-margin in blog-extra.css).
  - Start values (20 Dec export, 9 Dec for the AR guide): AR apartment guide 7 impr pos 22.9; AR property-tax calculator 12 / 7.9; AR
    citizenship 26 / 24.1. Leave these pages alone until ~21 Jan except January figures.
  - January figures: still not published. Kamudanhaber and Haber3 (21 Dec 2026) and Demokrat Gündem (22 Dec) say the presidential decision
    (about 21% instead of 27.83% for MTV and fees) is expected by 31 Dec; nothing in the Resmî Gazete by then. No official 2027
    brackets, capital gains exemption or valuable-housing threshold yet.
  - Roadmap item "eligibility tool and country guides to 800+ words": measured on the mock, all are 869–1,233 words (eligibility
    1,091–1,147) except Saudi AR (728, on watch) and the two hub pages. What is still missing is country-specific content: tax treaty,
    tax at home, consulate POA. Start with Germany and the UK.
  - Mock outside the repo (/home/claude/mock0 = before, /home/claude/mock = after): ok, errors [], 1 H1 on every page, new anchors resolve;
    missing targets only for live-only files. 20 page files changed, all intended (cards and related lists included).
  - `hosting_files_website-content` answered "File does not exist" for both _private files today; `hosting_files_read` with the same path
    works. Use it first.
  - Lead sheet: checked, no new leads (count only here; no lead data in this repo).
  - Next runs: January 2027 figures (check the Resmî Gazete daily from 29 Dec); Germany and UK country guides (tax treaty, tax at home,
    POA); watches end ~8 Jan 2027 (then RU closed-areas title, RU title deed fee description).
- 2026-12-25 (morning run, Friday): new post `/blog/turkey-20-year-tax-exemption/` (EN/AR/RU, citizenship segment, cover skyline/dawn).
  - NOT DEPLOYED in this run: the Hostinger connector refused the connection (sign-in expired). The status file and `leads.jsonl` could not
    be read either. After the owner signs in again: deploy, check the status file, then add any new leads to the sheet.
  - Rotation: last posts were sell (23), land (21), apartment (18); citizenship was last on 13 Dec. Top open citizenship topic by score was
    Pakistani dual nationality (6.9); the 20-year exemption (6.7) went first because its certificate deadline is 31 December 2026 and it
    matters to Arabic and Russian readers too.
  - SERP "Turkey 20 year tax exemption" = tax-firm alerts and agency guides (Property Turkey, Real Estate All Turkey, Antalya Homes, tekce) /
    winnable: yes for the home-buyer angle / no page of ours targets it (one bullet in the citizenship pillar). Information gain: one table of what
    each step with a Turkish home (buy, let before, let after, sell) does to the exemption, by communiqué example, plus the conflict
    between a property residence permit (home used as residence) and "no domicile in Turkey".
  - Sources opened: Communiqué 333 (TÜRMOB archive, Lexpera), Income Tax Law (Lexpera), Nişancı, Rödl, Narcon, Grant Thornton, BDTurkey,
    vergi.org, OZM, EY, Wolters Kluwer. Not opened: resmigazete.gov.tr and gib.gov.tr copies (the fetch tool could not read them).
  - Not used: "183 days" (the law says more than six months), "100% exemption on global wealth" (Antalya Homes, wrong), GİB guide details known
    only second-hand.
  - Links added (no `updated` bump) from the $150k permit, renewal and non-resident tax guides (EN/AR/RU) and the citizenship pillar (EN, RU;
    AR left alone until ~21 Jan).
  - Self-review score 93/100, no P0. Mock installer: ok, 93 pages from 31 files, all new internal links resolve.
- 2026-12-25 (owner request with a phone screenshot, commit eada1d5, deployed, status ok, errors [], 93 pages from 31 files, IndexNow 31
  URLs (HTTP 200)): homepage on phones + Blogs and International buyers swapped.
  - ERROR OF OURS: the tools band showed four crushed columns on phones and tablets from 20 to 25 Dec. The rule for the fourth tile
    (`.lb-band-in.lb-4`) was more specific than the phone rule (`.lb-band-in`). Missed because the mock used a stub homepage; PLAYBOOK
    section 6 now asks for the live homepage and screenshots at 390, 820, 844×390 and 1,280 px.
  - Also fixed: 769–1,000 px (tablets, phones on their side) the menu ran over the logo and "Contact Us" left the screen, on every page:
    the menu button now shows up to 1,000 px; the full-screen menu started under the top bar on short screens; FAQ "+" on its own line;
    default-blue licence link; the floating "Free valuation" button hides over the band, the process CTA, the contact form, the open menu
    and the hero on short screens; tighter service cards on phones.
  - Homepage order now: hero, reviews, calculator teaser, licence strip, tools band, Blogs, About, International buyers, Services, How we
    work + FAQ, Contact. The country strip is plain HTML (system/home-countries.html), no longer built by site-boost.js.
  - Checked on a local copy of the live homepage and all 124 sitemap URLs at 390 and 820 px: no sideways scroll. Not checked on a real iPhone.
- 2026-12-25 (afternoon run, Friday, commit c09592d, deployed, status ok, errors [], 93 pages from 31 files, IndexNow 8 URLs (HTTP 200)):
  roadmap Phase 2 task (country guides, part 1: Germany and the UK) + job 2 (links) + GBP draft (week of 11 Jan) + January-figures news check.
  - Germany guide: new sections on tax at home (treaty Article 22(2): exempt, counted for the rate), the Bundesbank report above €50,000 and the
    power of attorney from Germany; 1 new FAQ, 2 rewritten, 10 new sources; 1,047 → about 2,000 words. UK guide: tax at home (credit under Article 23, CGT
    still due after Turkey's five years), power of attorney with the FCDO apostille; 2 new FAQ, 9 new sources; 982 → about 1,800 words.
    English only: these two pages have no other language. New renderer hook `lc_country_sections()` for the next countries.
  - Information gain: one table per country showing what letting, selling before and selling after five years does in BOTH countries.
  - Non-resident tax guide and POA guide (EN/AR/RU, `updated` 2026-12-25): UK/Germany tax examples; Berlin consulate's ID rule for land registry
    powers (its sheet asks for a Turkish ID card and does not say what foreigners do: the page tells readers to ask first). Both link to the two
    country guides, which until now were linked only from the hub, each other and the homepage strip.
  - Sources opened: NWB (treaty Art. 22), Bundestag 17/8841 (Art. 6, memorandum), § 23 EStG, § 67 AWV, Bundesbank, Lohnsteuer kompakt, Haufe,
    taxout, SI 1988/932, HS263 and SA106 notes 2026, GOV.UK (CGT rates, overseas property, reporting, legalisation), consulates in London and
    Berlin, Tahancı. Not opened: the finance ministry's treaty PDF, gov.uk/tax-foreign-income, and gov.uk dual-citizenship and entry-requirements
    (those two rows of the UK page were NOT re-checked today).
  - Not used: taxout's "no court has decided" (it is about EU homes), the FCDO buying guide's military-permission step (page of 15 Feb 2024),
    Tahancı's TKGM/foreign ministry conflict on foreign notary powers (second-hand).
  - January figures: still not published in anything we opened. Milli Gazete (22 Dec 2026): the presidential decision (about 21%, title deed fees
    among them) is expected by 31 Dec. The Resmî Gazete itself was not opened.
  - Mock outside the repo (before and after): ok, errors [], 9 files changed, all intended, new anchors resolve, no sideways scroll at 390 and 1,280 px
    (without the live blog-style.css).
  - Lead sheet: checked, no new leads (count only here; no lead data in this repo).
  - Next runs: January 2027 figures (check the Resmî Gazete daily from 29 Dec); Monday 28 Dec technical check; Pakistan and Iraq country guides
    (tax at home, POA, treaty); Russia–Turkey treaty line for the RU non-resident tax guide; watches end ~8 Jan 2027. Leave Germany/UK alone until ~22 Jan.
- 2026-12-26 (afternoon run, Saturday, commit 275aea5, deployed, status ok, errors [], 93 pages from 31 files, IndexNow 13 URLs (HTTP 200)):
  roadmap Phase 2 task (country guides, part 2: Pakistan and Iraq) + job 2 (links) + GBP draft (week of 18 Jan) + January-figures news check.
  - Pakistan guide (EN; the page has no other language): tax at home (worldwide income, treaty credit, still taxable after Turkey's five years),
    FBR foreign-assets statement (section 116A; 1% Capital Value Tax abolished), State Bank rules for sending the price, power of attorney
    (missions, apostille). 3 new FAQ, 2 rows updated, 16 new sources; 1,243 → 2,633 words. Iraq guide (EN/AR): tax by Law No. 113 of 1982,
    tax treaty signed but not in force, Central Bank transfers for homes abroad, power of attorney without an apostille. 2 new FAQ, 9 new
    sources; 1,202 → 2,310 (EN), 1,051 → 2,045 (AR).
  - SERP: agency handbooks for Pakistani and Iraqi buyers (deal-tr, antalyahomes, besthouseturkey, emlakplatform). Judged from titles, the pages
    were not opened. Information gain: Turkey against home-country table, the FBR and State Bank texts, Article 21 of the 1989
    Turkey–Iraq agreement (officially sealed documents need no certification), Iraq outside the Apostille Convention.
  - POA guide and non-resident tax guide (EN/AR/RU, `updated` 2026-12-26): one paragraph each on Iraq and Pakistan, new sources. Iraqi buyers guide
    (EN/AR/RU): 2 links each, no `updated` bump.
  - Always say both sides: PwC reads Iraq's tax on foreign income more narrowly than the law; the 1989 agreement does not name powers of
    attorney, so the reader must ask the land registry office in writing.
  - Not confirmed: first tax year without Pakistan's Capital Value Tax; whether the State Bank's 2016 draft ban on homes abroad was ever adopted
    (not on the page); power-of-attorney document lists of the Turkish missions in Pakistan and Iraq (Baghdad and Erbil sites did not
    open; the Iraq list comes from a law office checked 30 Sep 2026); GİB treaty list, DGIP dual-nationality page and TKGM circular 2015/5
    (not opened today). Visa rows NOT re-checked today. Practice in the Kurdistan Region not covered.
  - Reading note: summaries of long PDFs were wrong several times (said an article was missing when it was there). Ask for verbatim text and
    the second part of the document.
  - January figures: still not published in anything we opened. Milli Gazete (22 Dec 2026): the presidential decision (about 21%, title deed fees
    among them) is expected by 31 Dec. The Resmî Gazete itself was not opened.
  - Mock outside the repo (before and after): ok, errors [], 13 pages changed, all intended; 1 H1, new anchors resolve, no sideways scroll at 390 and
    1,280 px (without the live blog-style.css). The web-call limit of the run (100) was used up: plan fewer, longer fetches.
  - Lead sheet: checked, no new leads (count only here; no lead data in this repo).
  - Next runs: January 2027 figures (check the Resmî Gazete daily from 29 Dec); Monday 28 Dec technical check; UAE, Qatar, Kuwait country guides (tax at
    home, treaty, apostille status of each); Russia–Turkey treaty line for the RU non-resident tax guide; first run of January: AI search check
    (PLAYBOOK 9.8) and ask for both Search Console exports; watches end ~8 Jan. Leave Pakistan/Iraq alone until ~23 Jan.
- 2026-12-27 (afternoon run, Sunday, commit 75ccf1b, deployed, status ok, errors [], 93 pages from 31 files, IndexNow 12 URLs (HTTP 200)):
  roadmap Phase 2 task (country guides, part 3: UAE, Qatar, Kuwait, EN/AR) + job 2 (links) + GBP draft (week of 25 Jan) + January-figures news check.
  - UAE: tax at home (no personal income tax, corporate tax only above AED 1 million of business turnover), "Rent from Istanbul or Dubai" with a line-by-line
    example (₺600,000 → ₺86,889), power of attorney without an apostille; 1,161 → 2,304 (EN), 982 → 2,001 (AR) words. Qatar: only Qatar-source income taxed,
    2016 treaty replaced the 2001 one, embassy's land limits; 1,089 → 1,917, 926 → 1,671. Kuwait: 1997 tax agreement, Article 7 of the 1997 judicial
    agreement ("without further legalization"); 1,126 → 1,913, 951 → 1,692. Two new FAQ and 6–8 new sources each, new descriptions.
  - SERP: "buying property in Turkey from Dubai" = generic buyer guides (globalpropertyguide, Global Citizen Solutions, propertyturkey "after Dubai"); Arabic
    Kuwait query = emlakplatform (opened, updated 16 Nov 2026: no power of attorney, no rent or sale tax, no sources). Information gain: rent after tax
    in lira, passport and not Emirates ID / Qatar ID for the power of attorney, Kuwait's Article 7.
  - POA guide and non-resident tax guide (EN/AR/RU, `updated` 2026-12-27): one paragraph each on the three countries. RU tax guide also: Russian five-year
    (inheritance or gift: three-year) holding period for property abroad, credit for the Turkish tax, 1997 treaty. Links to the new sections in all three languages.
  - Always say both sides: Article 7 (Kuwait) does not name powers of attorney, so the reader asks the land registry in writing; the UAE decision on real
    estate income speaks of property "in the State", only a law firm reads it as covering homes abroad.
  - Not confirmed: text of the 2016 Qatar treaty (GİB copy did not open; nothing on its gains article is on the page); whether the 2023 Turkey–UAE judicial
    agreement is in force; notary services and interpreter lists of the embassies in Doha and Kuwait (Kuwait handbook is from March 2016); 2026 total-income
    limit for the rent exemption; whether Kuwait plans a tax on individuals. HCCH table: read through summaries, twice, plus two guides that quote it.
    Visa and nationality rows NOT re-checked today.
  - New topic scored 7.4: rental income tax in Turkey for owners abroad (plan/topics.md); publish in January, before the March 2027 return.
  - January figures: still not published. Alomaliye (23 Dec 2026): 2027 tariff not yet published. Only the 27.83% rate is official (24 Nov); press expects a
    presidential decision (about 21%) by 31 Dec. ₺191,745 and ₺74,141 are calculations, not official. The Resmî Gazete itself was not opened.
  - Mock outside the repo (before and after): ok, errors [], 12 pages changed, all intended (Saudi AR unchanged); 1 H1, no heading skips, new links and anchors
    resolve, no sideways scroll at 390 and 1,280 px (without the live blog-style.css). 94 web calls used of 100.
  - `git pull` failed at the start because the clone had a detached HEAD: `git checkout main && git merge --ff-only origin/main` fixes it.
  - Lead sheet: checked, no new leads (count only here; no lead data in this repo).
  - Next runs: Monday 28 Dec technical check (PLAYBOOK 6); January 2027 figures (Resmî Gazete daily from 29 Dec); first run of January: AI search check
    (PLAYBOOK 9.8) and ask for both Search Console exports; watches end ~8 Jan (then Saudi EN/AR guide, RU closed-areas title, RU title deed fee description);
    eligibility tool. Leave UAE, Qatar and Kuwait alone until ~24 Jan except January figures.
- 2026-12-28 (morning run, Monday, commit db62fd0, deployed, status ok, errors [], 96 pages from 32 files, IndexNow 36 URLs (HTTP 200)): new post
  `/blog/living-in-beylikduzu/` (EN/AR/RU, apartment segment, new cover style marina/navy).
  - Decision: *living in Beylikdüzü* / area guide / winnable yes / new URL (score 7.5, roadmap phase 3). News check first: no new rule for foreign buyers or
    sellers found. Title deed fee: bill 2/3758 (first-time buyers) sits in committee since 2 July 2026, the 0.5% proposal is press only (24 Sep 2026): not used.
  - SERP: deal-tr, istanbulproperty, skylineholding 2025, emlakplatform opened: none links an official source, none covers earthquakes in depth, their metro and
    price claims contradict each other. AR = propertyturkey, emlakplatform, deal-tr; RU = aviasales, kupibilet, deal-tr, astons (titles only).
  - Information gain: İBB damage scenario per neighbourhood, the municipality's own list of what is missing (state hospital, university, rail link), Beylikdüzü State
    Hospital's address in Büyükçekmece, metro status dated 23 Oct 2026, the title-history trap for citizenship buyers.
  - Title options weighed (10): Living in Beylikdüzü, Istanbul (2026): Neighbourhoods, Transport and What to Check Before You Buy (chosen); ...: A Local Guide for
    Foreign Buyers; Is Beylikdüzü a Good Place to Live?; Beylikdüzü Area Guide 2026; Beylikdüzü, Istanbul: Ten Neighbourhoods Compared; Living in Beylikdüzü: Pros,
    Cons and Checks; Moving to Beylikdüzü; What Living in Beylikdüzü Is Really Like; Beylikdüzü for Foreigners; Beylikdüzü Before You Buy. Rubric (EN): 92, no P0.
  - Links to it: Esenyurt/Beylikdüzü selling, apartment pillar, earthquake, Başakşehir guides (EN/AR/RU, no `updated` bump). Closed-areas guide on watch: add a link after 8 Jan.
  - Not opened: İBB's own Beylikdüzü booklet (robots.txt unreachable; figures via ZeminPuan, cross-checked with AA and Artı Gerçek), Emlakjet's December
    prices (November figures used, as on the selling guide), Beylikdüzü 2025 activity report (4xx), istairport.com. About 89 of 100 web calls used.
  - January figures: nothing official for 2027 found in the results; only the 27.83% rate. Check the Resmî Gazete from 29 Dec.
  - Lead sheet: no new leads; 4 partner prospects added (Germany 1, Germany–Istanbul 1, UAE 1, UK 1). No lead data in this repo.
- 2026-12-28 (afternoon run, Monday, commit be92e56, deployed, status ok, errors [], 96 pages from 32 files, IndexNow 30 URLs (HTTP 200)):
  owner priority job 1 (CTR on nine page-1 pages) + job 3 ("In short" box on the same pages) + Monday technical check + refresh of the
  urban transformation guide + job 2 (links) + GBP draft (week of 1 Feb).
  - Start values (Search Console, 28 Dec export, last 3 months; position / impressions / clicks) and old → new EN title:
    saudis 5.8/101/0 "Saudis Buying Property in Istanbul: 2026 Guide" → "Can Saudis Buy Property in Istanbul? Yes: 2026 Rules";
    canal 4.5/28/0 "Canal Istanbul Land in 2026: Facts, Plans and Risks" → "Canal Istanbul Land in 2026: No Canal Yet, 7 Risks to Check";
    closed areas EN 9.2/78/1 "Closed Areas for Residence Permit in Istanbul (2026)" → "Closed Areas for Residence Permit Istanbul 2026: Now Open?";
    closed areas AR 11.0/175/4 → "المناطق المغلقة والمفتوحة للأجانب في إسطنبول 2026" (covers "ما هي المناطق المفتوحة في اسطنبول");
    urban 7.6/66/2 "Urban Transformation in Istanbul: 2026 Guide" → "Urban Transformation Istanbul 2026: 50%+1 Rule and Grants";
    earthquake 12.7/53/0 "Earthquake-Resistant Apartments in Istanbul: 2026 Checks" → "Is an Istanbul Apartment Earthquake-Resistant? 5 Checks";
    build 10.4/18/0 "Build a House in Turkey as a Foreigner: 2026 Guide" → "... 2026 Cost per m²";
    renew 12.0/32/0 "Renew a Turkish Residence Permit as a Property Owner (2026)" → "Turkey Residence Permit Renewal 2026: Property Owner Rules";
    title deed fee 11.6/165/4 "Title Deed Fee in Turkey 2026–2027: 4% and Who Pays" → "... 4%, Buyer or Seller?";
    citizenship 18.0/256/0 "Turkish Citizenship by Investment 2026: Rules & Steps" → "Turkey Citizenship by Investment 2026: $400,000 Rules".
    New descriptions on all nine (EN); AR titles/descriptions also on citizenship and urban, RU on closed areas and urban, RU description on
    title deed fee. The other AR/RU titles stay (no impressions data for them). H1s and slugs unchanged. Compare after ~20 Jan 2027.
  - SERP: the pages above ours open with a general sentence and no figure (Antalya Homes, Emlak Platform, Istanbul Property, Skyline, iWorld,
    TEKCE, Gurcan Partners); only Global Citizen Solutions gives the amount at once. None but Istanbul Property (DASK) links an official source.
  - "In short" box: new field `in_short` (SEO.md, AUTOPILOT 4), 27 boxes, replaces the excerpt under the H1. `updated` NOT bumped for box/title changes.
  - Urban transformation (EN/AR/RU, `updated` 2026-12-28): İBB council's own grant, December 2026, up to ₺1,300,000 per home in eight districts
    incl. Beylikdüzü: new section, table row, FAQ, 4 sources. Press only; İBB's own text not opened; nationality is not mentioned in any report.
    Gözlem alone calls it non-repayable; gdh says nothing about combining it with Yarısı Bizden, Doviz.com and Gözlem exclude it.
  - Closed areas (EN/AR/RU, `updated` 2026-12-28): status re-checked, still no official text; new point that online lists contradict each other
    (turk.estate against Gars and Mikato on Avcılar and Küçükçekmece). Link to the Beylikdüzü guide added; the watch ended early on the owner's priority.
  - Links: Beylikdüzü guide → urban transformation guide (EN/AR/RU).
  - Error avoided: a draft box said the sale price "must go through" the Secure Payment System; our guide says it is optional in its first phase. Read the
    page before summarising it.
  - Monday technical check: live canonicals and sitemap compared by eye (same pages, 131 URLs in the mock); .htaccess www redirect and robots.txt read. Mock:
    131 pages, `page_checks.py` 0 Critical, 0 High; no broken internal links or anchors, no heading skips, hreflang returns, JSON-LD valid, breadcrumbs on
    every page; `check_titles.py` 0 errors (3 length notes). Homepage: stub only (homepage code not changed today). 28 changed pages at 390 and 1,280 px: no
    sideways scroll.
  - Not opened: CKAY Law, the e-ikamet explanations page and NVİ FAQ (address needed an approval nobody could give), Evrensel (error), Mondaq (redirect).
    The MFA line on Saudi visas was read through a summary (agrees with Bloomberg HT, 23 Dec 2023). About 56 of 100 web calls used.
  - January figures: still only the 27.83% rate. Endeks24 (12 Dec) and Milli Gazete (22 Dec): a presidential decision is possible, not published. The
    Resmî Gazete itself was not opened.
  - Lead sheet: checked, no new leads (count only here; no lead data in this repo).
  - Next runs: job 2 of the owner's priority (`/tax-calculator/` and the sell guide: SERP top 5, worked examples, who-pays table, box); January 2027 figures
    (Resmî Gazete daily from 29 Dec); first run of January: AI search check (PLAYBOOK 9.8) and ask for both Search Console exports. Leave today's nine pages
    alone until ~20 Jan except January figures.
- 2026-12-29 (afternoon run, Tuesday, commit 52b378d, deployed, status ok, errors [], 96 pages from 32 files, IndexNow 31 URLs (HTTP 200)):
  owner priority job 2 (the two money pages) + job 3 ("In short" box on both) + job 2 of the rotation (links) + January-figures news check.
  - Start values (Search Console, 28 Dec export, last 3 months): "turkey capital gains tax" 244 impr pos 64, `/tax-calculator/` 594 impr pos 34;
    "selling property in turkey" 154 impr pos 42, "sell property in turkey" 97 pos 38. Compare after ~26 Jan 2027.
  - Titles old → new (EN): "Turkey Capital Gains Tax Calculator for Property Sales 2026" → "Turkey Capital Gains Tax on Property (2026): Calculator" (H1
    "... (2026): Calculator and Rules"); "Sell Property in Turkey as a Foreigner: 2026 Guide" → "Selling Property in Turkey as a Foreigner: 2026 Steps & Tax".
    AR/RU titles unchanged; new descriptions for the selling guide in all three languages.
  - `/tax-calculator/` (EN/AR): box, who-pays table (6 costs), "when do the five years start" table with GİB's own examples 6–13 (cooperative, TOKİ,
    land for flats, building plot, inherited building), four more sales in lira (one is GİB's example 14: our method gives the same ₺2,933,784),
    FAQ on tax at home and on becoming a trader. `/tax-calculator/ru/` byte-identical on purpose (pos 4.6, roadmap).
  - Selling guide (EN/AR/RU, `updated` 2026-12-29): box, "how long does it take" table, costs table with who pays, legal cap on commission (4% plus VAT for
    both sides, Art. 20; the page only said "as agreed"), example of what a seller keeps from ₺16,000,000 (₺14,758,280 within five years, ₺15,267,851
    after; checked with the live calculator script), tax at home with links to the country guides, 2 FAQ, 6 sources.
  - SERP: capital gains = propertyturkey (rates of an old tariff shown as 2024; its April 2026 article gives an exemption of 150,588 TL, ours is the official
    150,000), globalpropertyguide (right brackets, no exemption amount), Wise (old brackets). Selling = Wise, TEKCE (commission "4–6%", above the legal cap),
    Advocate Abroad (says a valuation report is compulsory: out of date since Dec 2024). None links GİB or the Resmî Gazete, none has a calculator.
  - Links: eight guides now link to the selling guide (Başakşehir, apartment pillar, tax number, Bursa, Yalova, 20-year exemption, Beylikdüzü, valuation
    report; EN/AR/RU); Bursa also to the calculator; "Turkey capital gains tax calculator" as anchor in two more EN posts. No `updated` bump. The nine pages of 28 Dec untouched.
  - Not opened: Resmî Gazete (address needed an approval nobody could give), GİB's 2026 selling brochure and infographic (robots.txt unreachable; the table still
    cites the 2025 brochure), TKGM service standards (page without content). GİB guide read in full by a reader agent, examples 7–14 quoted twice.
  - January figures: still only the 27.83% rate (Communiqué 599, RG 24 Nov 2026, No. 33440). Milli Gazete (22 Dec): presidential decision expected, not published.
    When the new tariff comes: title, H1 and all texts of `/tax-calculator/` say 2026 (see facts.md), and the ₺16,000,000 example stays a 2026 sale.
  - Mock outside the repo (before and after): ok, errors [], 32 pages changed, all intended; 1 H1, no heading skips, links and anchors resolve, titles 0 errors, no
    sideways scroll at 390 and 1,280 px. Found and fixed before the push: narrow first column on phones in the two new calculator tables.
  - Tooling: `hosting_files_website-content` answers "File does not exist" for `public_html/_private/...` although the file is there. Use `hosting_files_read` with
    the same path, and list `_private` before writing "no leads file".
  - Lead sheet: 1 new lead added (count only here; no lead data in this repo). It arrived during the run: read the leads file again at the end.
  - Next runs: January 2027 figures (Resmî Gazete, 30 Dec–3 Jan); first run of January: AI search check (PLAYBOOK 9.8) and ask for both Search Console exports; GBP
    drafts are written up to the week of 1 Feb; after 8 Jan Saudi EN/AR guide, RU closed-areas title. Leave both money pages alone until ~26 Jan except January figures.
- 2026-12-30 (morning run, Wednesday, commit 0dfaab5, deployed, status ok, errors [], 99 pages from 33 files, IndexNow 30 URLs (HTTP 200)): new post
  "Shared Title Deed in Turkey (Hisseli Tapu): Buying or Selling a Share in 2026" (`/blog/shared-title-deed-turkey/`, EN/AR/RU, segment land, cover style
  shared_plot, new).
  - SERP: *shared title deed Turkey / hisseli tapu* = guide type, winnable yes (ER&GUN&ER law firm, updated Oct 2026: no article links, nothing on citizenship,
    residence or farmland shares; 2base glossary; Emlak Platform RU: no deadlines). The scored pick Silivri–Çatalca was checked again: listings and project
    pages only. Score 7.7 (lead 8, fit 8, search 7, effort 7).
  - Information gain: the one-year limit and market-value price since 25 Dec 2025, its annulment from 6 Aug 2027, the ruling of 17 Dec 2026 on Zoning Law
    Art. 18/14, no citizenship through a share (TKGM guide 9 Dec 2024), five ways to sell a share. Self-score 93, no P0.
  - Our own error fixed: the land guide said co-owners buy "at the same price" within "two years", the inherited guide "on the same terms". Both
    corrected in EN/AR/RU (`updated` 2026-12-30). Three new lines in seo/facts.md.
  - Links to the post: land pillar, inherited, agricultural land, emsal, Yalova (EN/AR/RU). The nine pages of 28 Dec and the two money pages untouched.
  - January figures: the 2027 income tax tariff, exemptions and fees are still not official as far as the press shows; the Resmî Gazete itself could not be
    opened (robots.txt). ₺191,745 (capital gains) and ₺74,141 (rent) in the press are calculations with 27.83%: do not publish them as official.
  - For the afternoon run (after the watch, or with the January figures): several Turkish sites say a ₺5 million flat will cost ₺255,000 in title deed fee in
    2027 (they multiply the fee by the revaluation rate; seen in search result titles only, pages not opened). The 4% rate is proportional and is not
    revalued: check, and answer it in the title deed fee guide.
  - Next morning run (Fri 1 Jan 2027): sell segment, rental income tax for owners abroad (score 7.4), with the 2027 communiqué if it is out.
  - Not opened: Resmî Gazete, Mondaq (redirect), TKGM FAQ PDF (site shell), the Constitutional Court's own texts. About 95 of 100 web calls used.
  - Lead sheet: no new leads; 4 partner prospects added.
- 2026-12-30 (afternoon run, Wednesday, commit d8dbdc8, deployed, status ok, errors [], 99 pages from 33 files, IndexNow 12 URLs (HTTP 200)):
  job 1 (refresh: Secure Payment System guide, untouched since 2 Dec) + roadmap phase 2 (eligibility tool) + job 1 on one 2027 question in the title deed fee guide.
  - Secure Payment System guide (EN/AR/RU, `updated` 2026-12-30). SERP *turkey secure payment system property sales*: guide type, winnable yes. Türkiye Today (29 Nov),
    Tekce (updated 28 Dec), Property Turkey (Apr, 30 Sep), RestProperty (Aug), Antalya Homes (Apr) all still say "mandatory" from 1 July, 1 October or 1 December.
    Information gain: optional on 30 Dec (ministry's own announcement of 30 Nov, opened today, now the first source), table of the three old dates, paying from abroad
    (account at one of ten banks, foreign bank does not seem possible, DAB and receipt for a citizenship file, open point with the pool account), comparison with
    TapuTakas / transfer / cash, possible fine once mandatory (one legal site, attributed). Box added; 2 new FAQ; 8 sources.
    Titles old → new (EN): "Turkey Secure Payment System for Property Sales (2026)" → "Turkey's Secure Payment System for Property: Mandatory?"; AR and RU likewise. No Search
    Console start value: the page is not in the 28 Dec notes. Self-score 92, no P0.
  - Eligibility tool (EN/AR/RU): new section "Seven checks that decide whether a purchase counts" with a link to the matching guide in each row; 2 FAQ (two buyers, one home;
    language and stay); 5 sources (TKGM guide, NVİ directive Art. 8, Bener 22 Dec 2026, Ongur, full text of Decision 11994). Error fixed: the tool said the investor permit
    covers "children under 18"; the decision says minor or dependent children (the permit guide had it right).
  - Title deed fee guide (EN/AR/RU, `updated` 2026-12-30): "Will a ₺5 million home cost ₺255,660 in 2027?" (only at the tax value) + FAQ. The press articles raise the base, not the
    fee, so this morning's reading ("they multiply the fee") was wrong for the ones opened. Title, description and box unchanged (CTR watch until ~20 Jan).
  - January figures: Alo Maliye's 2027 page (23 Dec, copy read today) and Sporx (28 Dec): 2027 tariff, exemptions and TKGM service fee not published. Look again on 31 Dec–3 Jan.
  - Not opened: ministry's PDF guide (needed an approval nobody could give; the ₺600 fee still rests on press reports of it), Law 5901 on mevzuat.gov.tr (robots.txt), Alo Maliye's copy of
    the law, Emlak Kulisi, AEK Hukuk, Marmaris Manşet, netadam. TapuTakas' own FAQ gave no answers, so its rules come from its general manager in the press (Nov 2024). About 58 of 100 web calls.
  - Mock outside the repo (before and after): ok, errors [], 9 target pages + indexes and sitemap changed; 1 H1, no heading skips, links resolve, FAQ schema = visible FAQ, no sideways
    scroll at 390 and 1,280 px. Tooling: the mock needs the live `blog-style.css` (hosting_files_read) or every guide seems to scroll sideways.
  - Tooling: the clone started on a detached HEAD; `git checkout main && git merge --ff-only origin/main` before working.
  - Lead sheet: checked, no new leads (count only here; no lead data in this repo).
  - Next runs: January 2027 figures (daily look); first run of January: AI search check (PLAYBOOK 9.8) and ask for both Search Console exports; refresh the tax number guide (8 Dec) or the
    off-plan guide (9 Dec); after 8 Jan Saudi EN/AR guide, RU closed-areas title. Leave the Secure Payment guide and the eligibility tool alone until ~27 Jan.
- 2026-12-31 (afternoon run, Thursday, commit 7145dde, deployed, status ok, errors [], 99 pages from 33 files, IndexNow 60 URLs (HTTP 200)):
  job 1 twice (refresh: off-plan citizenship guide of 9 Dec, tax number guide of 8 Dec), job 2 (links), roadmap phase 1 "January figures" checked (not published).
  - Off-plan guide (EN/AR/RU, `updated` 2026-12-31). SERP *off-plan property Turkish citizenship 2026*: guides (CCT, Liman, SimplyTR, Bosphorus Brokers, Gars, Turkey Daily News,
    Property Istanbul), winnable yes: three say "the full price" must be paid up front, one that a building permit is enough, one that each unit needs its own contract; none gives
    the consumer-law side. Information gain: table of nine situations (counts / does not count) from TKGM's own guide with page numbers, why the signing day matters (consumer
    law bars money before the contract, the land registry ignores money after it: marked as our reading), remaining period at transfer, 2027 fines on developers.
    Our own error fixed: "paid when the investment is confirmed" → by the date of the notarised contract, DAB included. The adviser source for the one-contract rule (Corpenza)
    was replaced by the guide. Titles old → new (EN): "... 2026 Rules" → "Off-Plan Property for Turkish Citizenship: What Counts?"; AR and RU likewise. Self-score 94, no P0.
  - Tax number guide (EN/AR/RU, `updated` 2026-12-31). SERP *Turkish tax number for foreigners*: guide type, nine 2026 guides (law firms, agencies), winnable yes but crowded.
    Information gain: a petition text to copy (our own wording, labelled so; the only competitor with one is a Turkish text), form fields in one table with the point on which
    guides disagree (photo upload), applying from abroad with both views, tax residence, new passport, separate numbers for family. Bank part re-checked: no
    change to the MASAK rule of 27 June found. Titles old → new (EN): "... 2026 Buyer's Guide" → "Turkish Tax Number for Foreigners: 3 Free Ways to Get It". Self-score 91, no P0.
  - No Search Console start values: neither page is in the 28 Dec notes. Leave both until ~28 Jan.
  - Links: buying steps on 12 country pages (EN/AR) → tax number guide (`system/countries.php`, optional third element of a step; the Saudi AR page is excepted until 8 Jan,
    remove the exception then); inherited and Esenyurt guides → tax number guide; Iraqi guide → off-plan guide. No `updated` bump there.
  - January figures: at about 16:00 Istanbul on 31 Dec the 2027 tariff, exemptions, valuable-housing threshold and TKGM fee were not out. ₺240,000 (first bracket), ₺191,745 and
    ₺74,141 in the press are estimates. Headlines "2027 tarifesi belli oldu" (Hisse.net, Karar, both November) carry only the 27.83% rate.
  - Not opened: GİB pages (robots.txt unreachable), Göç İdaresi Istanbul tax-number page (same), Your Key Türkiye FAQ (error), TKGM guide of 9 Dec 2024 (needed an approval nobody could give), so
    the off-plan rules rest on the edition of 1 Feb 2024 plus an adviser page of 17 Dec 2026; the page says so. About 88 of 100 web calls.
  - Mock outside the repo (before and after): ok, errors [], 60 pages changed (3 + 3 refreshed, 12 country, 9 linked guides, the rest only through the new titles in "related guides" and
    indexes); 1 H1, no heading skips, links and anchors resolve, FAQ schema = visible FAQ, titles 0 errors, no sideways scroll at 390 and 1,280 px.
  - Tooling: `WebFetch` opens only addresses that a search returned in the same session: search the site first (`allowed_domains`), then fetch.
  - Lead sheet: checked, no new leads (count only here; no lead data in this repo).
  - Next runs: Fri 1 Jan: January figures first (exemption, brackets, rent exemption, valuable-housing threshold, TKGM fee, SPK tariff; places in seo/facts.md), then the AI search check
    (PLAYBOOK 9.8) and ask for both Search Console exports; Mon 4 Jan technical check; after 8 Jan Saudi EN/AR guide, Saudi AR country page link, RU closed-areas title; try the TKGM guide
    of 9 Dec 2024 again and re-check the off-plan table against it.
- 2027-01-01 (morning run, Friday, commits 5544adb + 1c2baea, deployed, status ok, errors [], 102 pages from 34 files, IndexNow 62 URLs (HTTP 200)): new post
  "Rental Income Tax in Turkey for Non-Residents: March 2027 Return and New 2027 Figures" (`/blog/rental-income-tax-turkey-non-resident/`, EN/AR/RU, segment sell, cover chart/navy) + January figures.
  - SERP *rental income tax Turkey non-resident*: guide type, winnable yes. RestProperty (4 Sept 2026: 2026 brackets in the table, 2025 brackets in its example), RealEstateAllTurkey (26 Aug 2026: no tax
    calculation), Global Property Guide (Sept 2026: USD examples). None links a communiqué, none has 2027 figures. AR and RU: no specific guide for owners abroad found.
  - Information gain: Communiqué No. 337 one day after publication, side by side with 2026; the income limits (₺1,500,000 / ₺1,900,000); mortgage interest on homes gone since 2025 income; the 5% rule with
    GİB's formula; file and pay from abroad; keep or sell. Self-score 93, no P0.
  - January figures: gains exemption ₺190,000 and 2027 brackets in the capital gains calculator (EN/AR/RU, titles and H1 now 2027; the RU page too), 10 guides, 11 country pages; rent exemption ₺74,000; SPK
    valuation tariff 2027 (new bands: ₺21,450 / ₺22,909 / ₺26,282). The press estimate ₺191,745 is gone from two guides. Worked examples stay sales of 16 Nov 2026.
  - Left for the afternoon run: TKGM 2027 service fee (not found), valuable-housing 2027 brackets (Emlak Vergisi Kanunu communiqué of 31 Dec) and the 2027 year in `system/proptax.php`; "© 2026" in the footers;
    AI search check (PLAYBOOK 9.8). Around 4 January: December Yİ-ÜFE (a January sale uses the November index until then, and the calculator says so).
  - Links to the post: sell pillar, non-resident tax, Esenyurt/Beylikdüzü, 20-year exemption, tax calculator, UAE, Qatar, Kuwait, Germany, UK, Pakistan, Iraq pages (EN/AR/RU where they exist).
  - Other news, not used yet: regulation of 30 Dec 2026 sends every valuation report to TKGM's Value Information Centre (six months to connect); no change to the title deed fee base. Candidate for the
    valuation report guide.
  - Not opened: Resmî Gazete PDF (needed an approval nobody could give; figures read in two full-text copies), the last chapters of GİB's guides No. 554 and 594 (only as a summary). About 84 of 100 web calls.
  - Mock outside the repo (before and after): ok, errors [], intended pages changed only; links and anchors resolve, titles 0 errors, no sideways scroll at 390 and 1,280 px; calculator tested with a sale on 1 Jan 2027.
  - Lead sheet: checked before and after, no new leads; 5 partner prospects added (no lead data in this repo).
  - Next morning run (Mon 4 Jan): citizenship or apartment segment; highest open scores: kat mülkiyeti vs kat irtifakı (7.0), Pakistani families (6.9); selling from Germany (7.4) after that.
- 2027-01-01 (afternoon run, Friday, commit 4f63ebd, deployed, status ok, errors [], 102 pages from 34 files, IndexNow 113 URLs (HTTP 200)):
  roadmap phase 1 "January figures" (all but the TKGM service fee) + job 3 (property tax calculator) + job 1 (title deed fee, apartment pillar, valuation report, rental tax guides) + job 8 (AI search check)
  + GBP draft (week of 8 Feb).
  - `/turkey-property-tax-calculator/` (EN/AR/RU) is a 2027 page: title, H1, description, lead, FAQ, rate table. New: section "Valuable housing tax in 2027" (bands of both years, who files by 22 February,
    who is exempt, example in lira), a switch that turns a 2026 tax value into the 2027 one with the communiqué's rounding, 2027 payment calendar, DASK premiums for January, 7 new sources. Start values
    (20 Dec export): EN pos 40.4 / 126 impr, AR 7.9 / 12, RU 9.4 / 7. Compare after ~29 Jan.
  - SERP *property tax calculator Turkey 2027*: one Turkish-made calculator with "2026" in its title, guides (Global Property Guide Sept 2026, Global Citizen Solutions, Wise, RestProperty 19 Aug 2026).
    Of the three opened (Ekolsoft, Global Property Guide, RestProperty) none has the 27.83% rise, the 2027 limits or the February return, and none links an official text. Winnable: yes, the limit is authority.
  - Our own errors fixed: "an only home is exempt" left out that the lowest-valued of several homes above the limit is exempt too; the source of the 2027 valuation fee was still the 2026 article; ₺6,391,500 is
    ₺6,391,000 after rounding. A reader agent summed up the 2026 cap as "twice the 2025 value": the communiqué's example (986,000 → 2,958,000) confirms our "three times".
  - Title deed fee guide (watch until ~20 Jan): only January facts changed (box, 2027 section, one FAQ, tense; the December "should I rush" paragraph replaced by two checks for early 2027). Title unchanged.
  - Valuation report guide: regulation of 30 Dec 2026 (RG No. 33476, data to TKGM within seven days): no step changes for buyers. Rental tax guide: second instalment is due on 2 August 2027, not in July.
  - TKGM 2027 service fee: HesapKurdu (1 Jan) gives a base of ₺2,847 and links the official PDF, which the reader could not open (approval needed); no source has the 2027 foreigner extra. All pages keep the
    2026 tariff, labelled as such. First thing next run: search again, then change every page in facts.md together.
  - AI search check (first one, 11 searches with our search tool, which is not Google's AI Overviews): landistanbul.com did not appear for any phrase, not even for the brand search. Cited instead: EN property tax =
    Global Property Guide, Global Citizen Solutions, Wise; capital gains = Global Property Guide, RestProperty, Property Turkey; selling = Wise, TEKCE, Advocate Abroad; title deed fee = GİB, TEKCE, Chambers, CMS;
    closed areas = turk.estate, Türkiye Today, RestProperty; citizenship = Mondaq, Legal 500, Global Citizen Solutions, Property Turkey; Saudis = Antalya Homes, Emlak Platform; AR closed areas and AR taxes = Emlak
    Platform, Property Turkey; RU property tax = internationalinvestment.biz, iWorld, Emlak Platform. Reading: third-party mentions decide here (Mondaq, Legal 500, portals), our pages are not yet in that index. Repeat in February.
  - Templates: footer year now follows the calendar (IndexNow ignores it); calculator tiles say 2027.
  - Mock outside the repo (before and after): ok, errors []; 1 H1, no heading skips, anchors resolve, FAQ schema = visible FAQ, titles 0 errors, calculator tested in three languages, no sideways scroll at 390 and 1,280 px.
  - Not opened: Alomaliye's copy of Communiqué No. 91 (error; MuhasebeTR and Tepe YMM agree), the TKGM PDF, DASK's own tariff page (approval), the Resmî Gazete itself. About 56 of 100 web calls.
  - Lead sheet: checked before and after, no new leads (no lead data in this repo).
  - Next runs: Mon 4 Jan technical check + December Yİ-ÜFE (TÜİK, around 4 Jan) for the capital gains calculator + TKGM 2027 tariff; ask the owner for both Search Console exports (Performance + Generative AI); after 8 Jan Saudi
    EN/AR guide, Saudi AR country page link, RU closed-areas title. Leave the property tax calculator alone until ~29 Jan except the TKGM tariff.
