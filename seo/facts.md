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
