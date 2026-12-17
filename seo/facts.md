# Facts ledger (one source of truth per fact)

Rules, thresholds and rates that appear on many pages and in three languages. When one changes, update EVERY post,
tool page and language that `python3 tools/facts.py` lists, in the same run, and set `updated` on each post whose
facts changed. (marketingskills ai-seo `fact-consistency.md`: when two of our pages state a fact differently, Google
and AI assistants can quote the stale one; on a YMYL money site that is the worst error.) Values below are as the site
states them on 11 Dec 2026; re-check each against its source of truth before relying on it. Patterns are Python regexes
in backticks (numbers match in every language; check worded facts in Arabic and Russian by hand).

| Fact | Value on the site | Source of truth | Last checked | Pattern |
|---|---|---|---|---|
| Citizenship by property: minimum | USD 400,000 (3-year hold) | Resmî Gazete (Citizenship Regulation), invest.gov.tr | Nov 2026 | `400[,.\s]?000|\$400k` |
| Citizenship by deposit/funds: minimum | USD 500,000 | Resmî Gazete, invest.gov.tr | Nov 2026 | `500[,.\s]?000|\$500k` |
| Residence permit by property (Istanbul) | USD 200,000 | Göç İdaresi | Nov 2026 | `200[,.\s]?000|\$200k` |
| Investor residence permit (Decision 11994, 18 Nov 2026) | USD 150,000 = 3 years, USD 200,000 = 5 years | Resmî Gazete 18 Nov 2026 | Nov 2026 | `150[,.\s]?000|\$150k|11994` |
| Capital gains annual exemption (2026) | ₺150,000 (changes every January) | Gelir Vergisi Genel Tebliği, `data/tax-data.json` | Dec 2026 | `₺ ?150[,.\s]?000|150[,.\s]?000 (TL|TRY)` |
| Title deed fee | 4% of the declared price (not below the tax value) | Harçlar Kanunu tariff 4, Law 7566 | 6 Dec 2026 | `\b4 ?%` |
| Property tax, homes in metropolitan cities | 0.2% of the tax value (+ cultural heritage contribution) | Emlak Vergisi Kanunu | 6 Dec 2026 | `0[.,]2 ?%` |
| Valuable housing tax threshold (2026) | ₺17,711,000 (changes every January) | Resmî Gazete / GİB | 4 Nov 2026 | `17[,.\s]?711[,.\s]?000` |
| Revaluation rate 2027 | 27.83% | GİB / Resmî Gazete | 3 Nov 2026 | `27[.,]83` |
| Secure Payment System at the land registry | in force from 1 December 2026 | TKGM | 29 Nov 2026 | `Secure Payment|Güvenli Ödeme` |
| Valuation report for foreign buyers: usable period | 12 months; the owner (seller) applies on Web Tapu | TKGM Circular 2024/2, updated 28 Sep 2026 | 10 Dec 2026 | `12 months|12 شهر|12 месяц|three months|ثلاثة أشهر|три месяца` |
| Valuation report for foreign buyers: declared price | should not be lower than the report's market value ("Tapu ve Kadastro işlemlerinde Piyasa Değeri esas alınır", Circular 2024/2 III.2.k); "cannot be lower" is only the Feb 2019 press wording (Bloomberg HT 25 Feb 2019), so never state it as current law | TKGM Circular 2024/2, updated 28 Sep 2026 | 12 Dec 2026 | `cannot be lower than the value in|cannot be below the valuation|cannot go below the valuation|لا يجوز أن يقل .{0,40}تقرير|النزول عن تقرير التقييم|не может .{0,30}ниже .{0,40}отч[её]т` |
| Citizenship by property: time from purchase to passport | about 8–12 months (planning range) | No official figure (NVİ citizenship FAQ gives none); advisers: Immigrant Invest 1 Apr 2026 "8 months", Global Citizen Solutions 2 Oct 2026 "average of 12 months" | 12 Dec 2026 | `[68][–-]12 (months|мес|شهر)|[68] to 12 months from|بنحو [68] إلى 12 شهر|[68] إلى 12 شهراً? (تقريباً )?من الشراء` |
| Residence permit by property: value test by acquisition date | USD 200,000 for homes acquired from 16 Oct 2023; USD 75,000 (metropolitan provinces) / USD 50,000 (elsewhere) for 26 Apr 2022–15 Oct 2023; no published minimum before; at extension a current title record, not a new valuation (except inheritance/gift) | Göç İdaresi e-ikamet document list as quoted by Istanbul law firms (Batın Yılmaz 12 Dec 2026, Mertcan Turan 4 Oct 2026); Law 6458 Art. 31(6) | 13 Dec 2026 | `75[,.\s]?000|16 Oct(ober)? 2023|26 Apr(il)? 2022` |
| Short-term residence permit: time abroad | not granted / cancelled / not extended after more than 120 days abroad in total in the last year; compulsory public service, duty, education and health excepted | Law 6458 Art. 33(1)(c); Implementing Regulation Art. 29(1)(c) | 13 Dec 2026 | `120 days|120 يوم|120 дн` |
| TÜİK house sales, latest month (changes mid-month; December 2026 data due mid-January 2027) | November 2026: 130,167 homes (−11.4%), second-hand 81,451 (−16.7%), mortgaged ~18%; foreigners 2,000 (−2.2%, 1.5%), Jan–Nov 19,567 (−3.5%); Istanbul 887 (44.4%), Antalya 627, Mersin 119; Russia 394, Iran 165, Ukraine 135, Iraq 124 (Iraq Jan–Nov ≈ 1,250 by adding monthly figures). Also the legacy trends and Makkah posts (`data/legacy-posts.py`, bump `version`) | TÜİK bulletin via Forbes Türkiye and Haberler.com, 17 Dec 2026 (cross-checked with Alanya Postası and Yeni Alanya) | 17 Dec 2026 | `130[,.\s]?167|19[,.\s]?567|(?<!\d)887(?!\d)|1[,.\s]?250 (homes|منزل|объект)` |
