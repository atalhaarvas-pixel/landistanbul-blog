"""Builds data/legacy-posts.json: rewritten versions of the three posts the owner wrote in the admin panel
(blog-data.json), turned into real-estate guides on 3 Dec 2026 at the owner's request ("emlak konusuna çevir").
Same URLs (ids) and original publication dates; original images kept. The installer applies a post once per
`version` and backs up blog-data.json first. Run: python3 data/legacy-posts.py
"""
import json, pathlib

UPDATED = "2026-12-03"

def img(src, cap=""):
    return {"type": "image", "src": src, "caption": cap}

def html(s):
    return {"type": "html", "content": s.strip()}

# ───────────────────────── 1. Makkah agreement → Gulf & Pakistani buyers ─────────────────────────
MK = "makkah-agreement-2026-turkiye-emerges-as-a-stronger-regional-power"
makkah = {
    "id": MK,
    "version": 2,
    "title": "Makkah Agreement 2026: What It Means for Gulf and Pakistani Property Buyers in Istanbul",
    "seo_title": "Makkah Agreement 2026 and Istanbul Property for Gulf Buyers",
    "excerpt": "The Makkah Joint Defence Agreement signed by Türkiye, Saudi Arabia and Pakistan on 7 August 2026 is a defence pact: it does not change who can buy property in Türkiye or on what terms. What changed for Saudi, Gulf and Pakistani buyers in 2026 are the residence, payment and neighbourhood rules explained below.",
    "description": "The 2026 Makkah agreement changes no property rules. What Saudi, Gulf and Pakistani buyers in Istanbul need to know in 2026: residence, payment and checks.",
    "updated": UPDATED,
    "segment": "apartment",
    "blocks": [
        html("""
<h2>Does the Makkah agreement change the rules for buying property in Türkiye?</h2>
<p>No. The Makkah Joint Defence Agreement is a collective defence pact between Türkiye, Saudi Arabia and Pakistan, and none of the official statements about it mention property, residence permits or citizenship. Saudi and Pakistani citizens buy property in Türkiye under exactly the same rules as other foreigners. What did change for foreign buyers in 2026 came from separate Turkish decisions: a new investor residence permit from $150,000, the Secure Payment System at the land registry and the reopening of most Istanbul neighbourhoods to residence permits.</p>
<h2>What the Makkah Joint Defence Agreement is</h2>
<p>The agreement was signed in Makkah on 7 August 2026 by Saudi Crown Prince and Prime Minister Mohammed bin Salman, President Recep Tayyip Erdoğan and Prime Minister Shehbaz Sharif. Its core principle is collective defence: an armed attack on one of the three countries is treated as an attack on all three, and the signatories committed to expand defence cooperation (<a href="https://saudigazette.com.sa/article/663556/saudi-arabia/saudi-arabia-turkiye-and-pakistan-sign-makkah-joint-defense-agreement" target="_blank" rel="noopener">Saudi Gazette, 7 Aug 2026</a>; <a href="https://mofa.gov.pk/press-releases/makkah-al-mukarramah-summit-for-joint-defence" target="_blank" rel="noopener">Pakistan Ministry of Foreign Affairs</a>).</p>
<p>The first meeting of the Strategic Political and Defence Committee set up under the agreement took place in Istanbul on 31 August 2026, with the foreign and defence ministers and chiefs of general staff of the three countries (<a href="https://www.mfa.gov.tr/strategic-political-and-defence-committee-of-the-makkah-agreement-for-joint-defence--joint-statement--31-august-2026.en.mfa" target="_blank" rel="noopener">Turkish Ministry of Foreign Affairs, joint statement</a>). The three countries agreed there to host the agreement's secretariat in Saudi Arabia (<a href="https://saudigazette.com.sa/article/664199/saudi-arabia/saudi-arabia-to-host-makkah-joint-defense-agreement-secretariat" target="_blank" rel="noopener">Saudi Gazette, 31 Aug 2026</a>). A Saudi official said the pact does not replace the three countries' existing bilateral or multilateral agreements (<a href="https://saudigazette.com.sa/article/663557/saudi-arabia/makkah-defense-pact-not-a-military-axis-or-sectarian-bloc-saudi-official-says" target="_blank" rel="noopener">Saudi Gazette</a>).</p>
"""),
        img("/blog-images/makkah-agreement-2026-turkiye-emerges-as-a-stronger-regional-power-08798332.png", "The Makkah Joint Defence Agreement was signed on 7 August 2026 by the leaders of Saudi Arabia, Türkiye and Pakistan."),
        html("""
<h2>Economic ties that already exist</h2>
<p>Alongside the defence pact, Saudi investment in Türkiye has concrete projects behind it. In February 2026 the two governments signed an energy agreement under which Saudi firm ACWA Power will build two solar plants in Sivas and Karaman with a combined 2,000 MW in the first phase, an investment of about $2 billion, within a framework of up to 5,000 MW of solar and wind capacity (<a href="https://www.invest.gov.tr/en/news/news-from-turkey/pages/turkiye-and-saudi-arabias-acwa-sign-agreement-for-major-renewable-energy-investment.aspx" target="_blank" rel="noopener">Invest in Türkiye, 20 Feb 2026</a>; <a href="https://enerji.gov.tr/news-detail?id=31750" target="_blank" rel="noopener">Ministry of Energy</a>).</p>
<p>For a property buyer, these ties are background, not a reason to buy. A home is judged on its title deed, location, building quality and price, which is what the rest of this guide covers.</p>
<h2>Gulf and Pakistani buyers in the market: the numbers</h2>
<p>Foreign demand for Turkish homes was steady but not rising in 2026. According to TÜİK, 19,567 homes were sold to foreigners in January–November 2026, 3.5% fewer than a year earlier. October was the strongest month of the year with 2,259 sales (<a href="https://www.ntv.com.tr/ntvpara/konut-satislarinda-dusus-suruyor-1751231" target="_blank" rel="noopener">NTV, TÜİK data, 17 Nov 2026</a>); in November 2,000 homes were sold to foreigners, and the top buyers were citizens of Russia (394), Iran (165), Ukraine (135) and Iraq (124). Istanbul was the first city for foreign buyers in November, with 887 homes (<a href="https://www.haberler.com/ekonomi/yabancilara-konut-satisi-11-ayda-yuzde-3-5-20533932-haberi/" target="_blank" rel="noopener">Haberler.com, TÜİK data, 17 Dec 2026</a>).</p>
<p>Buyers from the Gulf are a large share of this market: a valuation firm's analysis reported by Hürriyet Daily News found that about one-third of foreign property sales in Türkiye go to Gulf buyers (<a href="https://www.hurriyetdailynews.com/one-third-of-foreign-property-sales-in-turkiye-go-to-gulf-buyers-224697" target="_blank" rel="noopener">Hürriyet Daily News</a>). Our <a href="/blog/saudis-buying-property-in-istanbul/">guide for Saudis buying a home in Istanbul</a> covers that market in detail.</p>
<!--CTA-->
<h2>What Saudi and Pakistani buyers need to know before buying</h2>
<div class="li-table-wrap"><table>
<thead><tr><th scope="col"></th><th scope="col">Saudi Arabia</th><th scope="col">Pakistan</th></tr></thead>
<tbody>
<tr><th scope="row">Visa for viewing trips</th><td>Not needed for ordinary passports: up to 90 days in any 180</td><td>Visa required; e-Visa only with a valid US, UK, Ireland or Schengen visa or residence permit</td></tr>
<tr><th scope="row">Right to buy</th><td>Yes, within the limits for all foreigners</td><td>Yes, within the limits for all foreigners</td></tr>
<tr><th scope="row">Dual nationality at home</th><td>Not generally recognised: check before applying for Turkish citizenship</td><td>Only with listed countries; Türkiye is not on the list yet</td></tr>
<tr><th scope="row">Residence or citizenship</th><td colspan="2">Residence with a home worth $200,000; investor residence from $150,000 in deposits, bonds or funds; citizenship with $400,000 of qualifying property</td></tr>
</tbody></table></div>
<p>The details and sources for each row are in our country guides for <a href="/buy-property-in-turkey/saudi-arabia/">buyers from Saudi Arabia</a> and <a href="/buy-property-in-turkey/pakistan/">buyers from Pakistan</a>; the guides for <a href="/buy-property-in-turkey/uae/">the UAE</a>, <a href="/buy-property-in-turkey/qatar/">Qatar</a> and <a href="/buy-property-in-turkey/kuwait/">Kuwait</a> follow the same format.</p>
<h2>What actually changed for foreign buyers in 2026</h2>
<ol class="li-steps">
<li><strong>Investor residence from $150,000.</strong> Since November 2026 foreign investors can get a 3-year residence permit with $150,000 placed in a Turkish bank deposit, government bonds, an approved fund or a private pension, as an alternative to buying a $200,000 home. See <a href="/blog/turkey-residence-permit-150000-investor-2026/">the $150,000 investor residence permit</a>.</li>
<li><strong>Secure Payment System at the land registry.</strong> From 1 December 2026 the buyer's money can wait in a bank pool account until the title deed changes hands. See <a href="/blog/turkey-secure-payment-system-property-sales/">how the Secure Payment System works</a>.</li>
<li><strong>Closed neighbourhoods reopened.</strong> Most Istanbul neighbourhoods that had been closed to new residence permits are open again; check the exact address before you buy for residence. See <a href="/blog/closed-areas-residence-permit-istanbul/">closed areas for residence permits in Istanbul</a>.</li>
<li><strong>Citizenship under closer scrutiny.</strong> The $400,000 property route remains, with stricter valuation checks. See <a href="/blog/turkish-citizenship-by-investment-2026/">Turkish citizenship by investment in 2026</a>.</li>
</ol>
<h2>Checks that protect you, whatever your nationality</h2>
<ul>
<li>Work only with a licensed agent and check the licence on the Ministry of Trade's TTBS system (<a href="/about-us/">how to verify ours</a>).</li>
<li>Have the title deed, debts, mortgages and zoning checked before you pay anything.</li>
<li>Know the costs at the land registry: the 4% title deed fee and yearly property tax. Use our <a href="/turkey-property-tax-calculator/">property tax and title deed fee calculator</a>.</li>
<li>Send money bank to bank and keep the documents showing where it came from; Turkish banks ask for them.</li>
</ul>
<h2>How Land Istanbul helps</h2>
<p>We are a licensed broker in Beylikdüzü, Istanbul, working with foreign buyers from shortlist to title deed: viewings in person or by video call, title deed and zoning checks before you commit, and help with the residence or citizenship application afterwards. Tell us your budget and goal on WhatsApp; we work in English and Turkish and usually reply the same day.</p>
"""),
        img("/blog-images/makkah-agreement-2026-turkiye-emerges-as-a-stronger-regional-power-03577257.png", ""),
    ],
    "faq": [
        {"q": "Does the Makkah agreement give Saudi or Pakistani citizens special rights to buy property in Türkiye?", "a": "No. It is a defence agreement. Saudi and Pakistani citizens buy property under the same rules as other foreigners."},
        {"q": "Can Saudi citizens buy property in Istanbul?", "a": "Yes. Saudi citizens can buy homes, commercial units and land in Türkiye within the limits that apply to all foreigners, such as military and security zones."},
        {"q": "How much do I need for Turkish citizenship through property?", "a": "Property worth at least $400,000, kept for three years, with a valuation report. Check the dual-nationality rules of your own country first."},
        {"q": "Can I get a residence permit without buying a home?", "a": "Yes. Since November 2026 investors can get a 3-year residence permit with $150,000 in a Turkish bank deposit, government bonds, an approved fund or a private pension."},
    ],
    "sources": [
        {"title": "Saudi Gazette (7 Aug 2026): Saudi Arabia, Türkiye and Pakistan sign Makkah Joint Defense Agreement", "url": "https://saudigazette.com.sa/article/663556/saudi-arabia/saudi-arabia-turkiye-and-pakistan-sign-makkah-joint-defense-agreement"},
        {"title": "Pakistan Ministry of Foreign Affairs (7 Aug 2026): Makkah Al-Mukarramah Summit for Joint Defence", "url": "https://mofa.gov.pk/press-releases/makkah-al-mukarramah-summit-for-joint-defence"},
        {"title": "Turkish Ministry of Foreign Affairs: Strategic Political and Defence Committee, joint statement, 31 Aug 2026", "url": "https://www.mfa.gov.tr/strategic-political-and-defence-committee-of-the-makkah-agreement-for-joint-defence--joint-statement--31-august-2026.en.mfa"},
        {"title": "Saudi Gazette (31 Aug 2026): Saudi Arabia to host the secretariat of the Makkah Joint Defense Agreement", "url": "https://saudigazette.com.sa/article/664199/saudi-arabia/saudi-arabia-to-host-makkah-joint-defense-agreement-secretariat"},
        {"title": "Invest in Türkiye (20 Feb 2026): Türkiye and Saudi Arabia's ACWA sign renewable energy agreement", "url": "https://www.invest.gov.tr/en/news/news-from-turkey/pages/turkiye-and-saudi-arabias-acwa-sign-agreement-for-major-renewable-energy-investment.aspx"},
        {"title": "NTV (17 Nov 2026): TÜİK house sales, October 2026", "url": "https://www.ntv.com.tr/ntvpara/konut-satislarinda-dusus-suruyor-1751231"},
        {"title": "Haberler.com (17 Dec 2026): TÜİK sales to foreigners, November 2026 — 19,567 in January–November; Istanbul 887; Russia 394, Iran 165, Ukraine 135, Iraq 124", "url": "https://www.haberler.com/ekonomi/yabancilara-konut-satisi-11-ayda-yuzde-3-5-20533932-haberi/"},
        {"title": "Hürriyet Daily News: One-third of foreign property sales in Türkiye go to Gulf buyers", "url": "https://www.hurriyetdailynews.com/one-third-of-foreign-property-sales-in-turkiye-go-to-gulf-buyers-224697"},
    ],
}

# ───────────────────────── 2. Investment trends 2026 (data refreshed, unsourced claims removed) ─────────────────────────
TR = "istanbul-real-estate-investment-trends-2026-what-foreign-buyers-need-to-know"
TP = "/blog-images/istanbul-real-estate-investment-trends-2026-what-foreign-buyers-need-to-know"
trends = {
    "id": TR,
    "version": 3,
    "title": "Istanbul Real Estate Investment Trends 2026: What Foreign Buyers Need to Know",
    "seo_title": "Istanbul Real Estate Trends 2026 for Foreign Buyers",
    "excerpt": "Foreign buyers bought slightly fewer homes in Türkiye in 2026 but spent more per purchase, and Istanbul stayed the first city for foreign demand. Here are the official figures to November 2026 and the rule changes that matter more than any trend.",
    "description": "Official 2026 data: foreign home sales in Türkiye fell 3.5% to November while spending rose. Istanbul trends, new residence rules and 2027 tax changes.",
    "updated": "2026-12-17",
    "segment": "apartment",
    "blocks": [
        html("""
<h2>The short answer: fewer purchases, larger budgets</h2>
<p>In 2026 foreigners bought slightly fewer homes in Türkiye than a year earlier, but spent more money in total. TÜİK counted 19,567 home sales to foreigners in January–November 2026, down 3.5% (<a href="https://www.forbes.com.tr/ekonomi/konut-satislari-kasimda-yuzde-11-4-azaldi-is-yeri-satislari-yuzde-9-8-artti" target="_blank" rel="noopener">Forbes Türkiye, TÜİK data</a>), while the Central Bank recorded $983 million of property purchases by non-residents in January–May 2026, against $726 million a year earlier (<a href="https://www.haberturk.com/yabancilar-daha-az-konut-aldi-daha-cok-harcadi-3898088-ekonomi" target="_blank" rel="noopener">Habertürk, TCMB data</a>). In other words, the average foreign purchase got bigger.</p>
"""),
        img(TP + "-56586117.jpeg", ""),
        html("""
<h2>Foreign home sales in 2026, month by month</h2>
<div class="li-table-wrap"><table>
<thead><tr><th scope="col">Indicator</th><th scope="col">Figure</th><th scope="col">Source</th></tr></thead>
<tbody>
<tr><td>Homes sold to foreigners, Jan–Nov 2026</td><td>19,567 (−3.5% year on year)</td><td>TÜİK via Forbes Türkiye</td></tr>
<tr><td>Homes sold to foreigners, November 2026</td><td>2,000 (−2.2%)</td><td>TÜİK via Forbes Türkiye</td></tr>
<tr><td>Homes sold to foreigners, October 2026</td><td>2,259 (+0.9%), the highest month of 2026</td><td>TÜİK via Dünya</td></tr>
<tr><td>Foreigners' share of all home sales, November 2026</td><td>1.5%</td><td>TÜİK via Forbes Türkiye</td></tr>
<tr><td>Homes sold to foreigners in Istanbul, November 2026</td><td>887 (44.4%), first among all cities</td><td>TÜİK via Haberler.com</td></tr>
<tr><td>Non-residents' property purchases, Jan–May 2026</td><td>$983 million (vs $726 million)</td><td>TCMB via Habertürk</td></tr>
<tr><td>Non-residents' net property purchases, September 2026</td><td>$290 million</td><td>TCMB balance of payments</td></tr>
</tbody></table></div>
<p>Two facts put these numbers in context. First, foreign buyers are a small part of the market: all home sales in Türkiye fell 11.4% year on year in November 2026 to 130,167, while sales to foreigners fell 2.2% to 2,000, only 1.5% of the total (<a href="https://www.forbes.com.tr/ekonomi/konut-satislari-kasimda-yuzde-11-4-azaldi-is-yeri-satislari-yuzde-9-8-artti" target="_blank" rel="noopener">Forbes Türkiye, TÜİK data</a>). October's 2,259 foreign sales were the highest monthly figure of the year (<a href="https://www.dunya.com/ekonomi/yabanciya-konut-satisinda-yilin-rekoru-en-cok-hangi-ulke-vatandaslari-aldi-haberi-848563" target="_blank" rel="noopener">Dünya, TÜİK data</a>). Second, 2025 had been weak: 21,534 homes were sold to foreigners that year, the lowest in nine years (<a href="https://www.cnnturk.com/ekonomi/yabanciya-konut-satisinda-son-9-yilin-dususu-2025-rakamlari-aciklandi-2387891" target="_blank" rel="noopener">CNN Türk, TÜİK data</a>). The September figure comes from the Central Bank's <a href="https://www.tcmb.gov.tr/wps/wcm/connect/549c1316-4b5b-444a-b368-357963e576a6/%C3%96demelerDengesi_Eyl%C3%BCl2026.pdf?MOD=AJPERES" target="_blank" rel="noopener">balance of payments report for September 2026</a>.</p>
<h2>Who is buying</h2>
<p>Russian citizens remained the largest group: they bought 3,153 homes in the first ten months of 2026, up 6.9% (<a href="https://www.24saatgazetesi.com/yabancilar-turkiyede-en-cok-hangi-sehirlerden-konut-aldi" target="_blank" rel="noopener">24 Saat, TÜİK data</a>), and 394 of the 2,000 homes sold to foreigners in November, about one in five. In November they were followed by citizens of Iran (165), Ukraine (135), Iraq (124), China (120) and Germany (106) (<a href="https://www.haberler.com/ekonomi/yabancilara-konut-satisi-11-ayda-yuzde-3-5-20533932-haberi/" target="_blank" rel="noopener">Haberler.com, TÜİK data</a>). Our guides for buyers from <a href="/blog/iraqis-buying-property-in-turkey-2026/">Iraq</a> and <a href="/blog/saudis-buying-property-in-istanbul/">Saudi Arabia</a> and the <a href="/buy-property-in-turkey/">country guides</a> cover the rules for each nationality.</p>
<!--CTA-->
"""),
        img(TP + "-18251108.jpeg", ""),
        html("""
<h2>Five changes that matter more than the trend</h2>
<p>For a foreign buyer in 2026, rule changes affect the decision more than market averages do.</p>
<ol class="li-steps">
<li><strong>Residence without buying a home.</strong> Since November 2026 a 3-year investor residence permit is available with $150,000 in a Turkish bank deposit, bonds, an approved fund or a private pension. Buying a home for residence still needs $200,000. See <a href="/blog/turkey-residence-permit-150000-investor-2026/">the $150,000 investor residence permit</a>.</li>
<li><strong>Safer payments.</strong> From 1 December 2026 the Secure Payment System lets the buyer's money wait in a bank pool account until the title deed is signed. See <a href="/blog/turkey-secure-payment-system-property-sales/">how it works</a>.</li>
<li><strong>Neighbourhoods reopened.</strong> Most Istanbul neighbourhoods that were closed to new residence permits are open again; check the address first. See <a href="/blog/closed-areas-residence-permit-istanbul/">closed areas in Istanbul</a>.</li>
<li><strong>Earthquake-safe buildings.</strong> Urban transformation under Law 6306 is replacing risky buildings, and the building's age and structure now weigh heavily on price. See <a href="/blog/urban-transformation-istanbul/">urban transformation in Istanbul</a>.</li>
<li><strong>Higher property tax values in 2027.</strong> The 2027 revaluation rate was set at 27.83% (<a href="https://www.istiklal.com.tr/ekonomi/2027-yeniden-degerleme-orani-belli-oldu-1111512h" target="_blank" rel="noopener">İstiklal / AA, 24 Nov 2026</a>), and under Law 7566 property tax values now rise by the full rate instead of half (<a href="https://www.pwc.com.tr/tr/Hizmetlerimiz/vergi/vergi-bultenleri/2025/7566-sayili-kanunun-vergi-duzenlemeleri.pdf" target="_blank" rel="noopener">PwC Türkiye on Law 7566</a>), which raises yearly property tax and the minimum base for the title deed fee. Work out your costs with our <a href="/turkey-property-tax-calculator/">property tax and title deed fee calculator</a>.</li>
</ol>
<h2>What this means if you are buying in Istanbul</h2>
<ul>
<li><strong>Judge the building, not the headline.</strong> Construction year, earthquake regulation, title deed type and the building's legal status (iskân) decide resale value.</li>
<li><strong>Budget for all costs.</strong> The 4% title deed fee, the agent's fee (legally capped at 4% plus VAT in total), a valuation report only if you are buying for citizenship, and yearly property tax.</li>
<li><strong>Plan the exit.</strong> Selling within five years can mean capital gains tax; check it with our <a href="/tax-calculator/">capital gains tax calculator</a>.</li>
<li><strong>Use a licensed agent.</strong> Check the licence on the Ministry of Trade's system before you sign anything; our <a href="/blog/how-to-choose-a-reliable-real-estate-agent-in-istanbul-a-foreign-buyer-s-guide/">guide to choosing an agent in Istanbul</a> explains how.</li>
</ul>
"""),
        img(TP + "-16825369.jpeg", ""),
        html("""
<h2>How Land Istanbul helps</h2>
<p>We are a licensed broker in Beylikdüzü working with foreign buyers: we shortlist homes that fit your budget and goal, check the title deed, debts and zoning before you commit, and handle the land registry appointment. A <a href="/free-property-valuation/">free valuation</a> is available if you already own property in Türkiye.</p>
"""),
    ],
    "faq": [
        {"q": "How many homes did foreigners buy in Türkiye in 2026?", "a": "19,567 in January–November 2026 according to TÜİK, 3.5% fewer than in the same period of 2025."},
        {"q": "Which city do foreigners buy most in?", "a": "Istanbul. In November 2026, 887 of the 2,000 homes sold to foreigners in Türkiye were in Istanbul (44.4%), more than in any other city."},
        {"q": "Which nationalities buy the most property in Türkiye?", "a": "Russian citizens, with 3,153 homes in the first ten months of 2026 and 394 in November. In November they were followed by citizens of Iran, Ukraine, Iraq, China and Germany."},
        {"q": "Can foreigners still get Turkish citizenship by buying property?", "a": "Yes, with property worth at least $400,000 kept for three years. Judge the property on its own merits too, not only as a route to citizenship."},
    ],
    "sources": [
        {"title": "Forbes Türkiye (17 Dec 2026): TÜİK house sales November 2026 — 130,167 homes (−11.4%), 2,000 to foreigners (−2.2%, 1.5%), 19,567 to foreigners in January–November (−3.5%)", "url": "https://www.forbes.com.tr/ekonomi/konut-satislari-kasimda-yuzde-11-4-azaldi-is-yeri-satislari-yuzde-9-8-artti"},
        {"title": "Haberler.com (17 Dec 2026): TÜİK sales to foreigners, November 2026, by province and nationality (Istanbul 887; Russia 394, Iran 165, Ukraine 135, Iraq 124, China 120, Germany 106)", "url": "https://www.haberler.com/ekonomi/yabancilara-konut-satisi-11-ayda-yuzde-3-5-20533932-haberi/"},
        {"title": "Dünya: home sales to foreigners in October 2026 (2,259, +0.9%, share 1.7%, top nationalities)", "url": "https://www.dunya.com/ekonomi/yabanciya-konut-satisinda-yilin-rekoru-en-cok-hangi-ulke-vatandaslari-aldi-haberi-848563"},
        {"title": "24 Saat (TÜİK data, updated 25 Nov 2026): foreign purchases by nationality and city", "url": "https://www.24saatgazetesi.com/yabancilar-turkiyede-en-cok-hangi-sehirlerden-konut-aldi"},
        {"title": "Habertürk: foreigners bought fewer homes but spent more — TCMB, $983 million in January–May 2026", "url": "https://www.haberturk.com/yabancilar-daha-az-konut-aldi-daha-cok-harcadi-3898088-ekonomi"},
        {"title": "TCMB: Balance of Payments Developments, September 2026", "url": "https://www.tcmb.gov.tr/wps/wcm/connect/549c1316-4b5b-444a-b368-357963e576a6/%C3%96demelerDengesi_Eyl%C3%BCl2026.pdf?MOD=AJPERES"},
        {"title": "CNN Türk (22 Jan 2026): home sales to foreigners in 2025 the lowest in nine years", "url": "https://www.cnnturk.com/ekonomi/yabanciya-konut-satisinda-son-9-yilin-dususu-2025-rakamlari-aciklandi-2387891"},
        {"title": "İstiklal / AA (24 Nov 2026): 2027 revaluation rate 27.83%", "url": "https://www.istiklal.com.tr/ekonomi/2027-yeniden-degerleme-orani-belli-oldu-1111512h"},
        {"title": "PwC Türkiye (8 Dec 2025): Law No. 7566 — property tax values rise by the full revaluation rate", "url": "https://www.pwc.com.tr/tr/Hizmetlerimiz/vergi/vergi-bultenleri/2025/7566-sayili-kanunun-vergi-duzenlemeleri.pdf"},
    ],
}

# ───────────────────────── 3. Choosing an agent (licence check, legal fee cap, contract) ─────────────────────────
AG = "how-to-choose-a-reliable-real-estate-agent-in-istanbul-a-foreign-buyer-s-guide"
AP = "/blog-images/how-to-choose-a-reliable-real-estate-agent-in-istanbul-a-foreign-buyer-s-guide"
agent = {
    "id": AG,
    "version": 1,
    "title": "How to Choose a Reliable Real Estate Agent in Istanbul: A Foreign Buyer's Guide",
    "seo_title": "How to Choose a Real Estate Agent in Istanbul (2026)",
    "excerpt": "In Türkiye only licensed agents may broker property sales, the agent's fee is capped by law and the agreement must be in writing. This guide shows how to check an agent's licence in two minutes, what a fair fee looks like and the questions to ask before you sign.",
    "description": "Check an Istanbul agent's licence on TTBS, know the legal fee cap (4% + VAT in total) and the written contract rules. A 2026 checklist for foreign buyers.",
    "updated": UPDATED,
    "segment": "apartment",
    "blocks": [
        html("""
<h2>The three checks that matter most</h2>
<p>A reliable agent in Istanbul is one that holds a Ministry of Trade licence, puts the deal and its fee in a written contract, and lets you verify the property independently before you pay. You can check the licence yourself in two minutes, and the legal fee cap and contract rules below tell you what a fair agreement looks like.</p>
<h2>1. Check the licence on the Ministry of Trade's system</h2>
<p>Since 31 August 2020 no business may work as an estate agent in Türkiye without a real estate trade licence (<i>Taşınmaz Ticareti Yetki Belgesi</i>), and agencies without one cannot advertise on listing sites (<a href="https://ticaret.gov.tr/haberler/emlakcilik-faaliyetlerinde-yeni-duzen" target="_blank" rel="noopener">Ministry of Trade</a>). Licences are issued and recorded in the Real Estate Trade Information System (TTBS), where anyone can look a business up: <a href="https://ttbs.gtb.gov.tr/Home/BelgeSorgula" target="_blank" rel="noopener">ttbs.gtb.gov.tr, licence check</a> (<a href="https://ticaret.gov.tr/kurumsal-haberler/elektronik-ilan-dogrulama-sistemi-eids-yetki-dogrulama-uygulamasi-hayata-gecirildi" target="_blank" rel="noopener">Ministry of Trade, EİDS announcement</a>).</p>
<p>Ask the agent for the licence number and the company's tax ID, then check that the name and address on TTBS match the office you are dealing with. Ours are on our <a href="/about-us/">About us page</a>.</p>
<h2>2. Check that the listing is authorised</h2>
<p>Since 15 September 2024 property listings on Turkish portals go through the Ministry's Electronic Listing Verification System (EİDS): a listing can only be published by the owner or by a licensed agency the owner has authorised for that property (<a href="https://ticaret.gov.tr/kurumsal-haberler/elektronik-ilan-dogrulama-sistemi-eids-yetki-dogrulama-uygulamasi-hayata-gecirildi" target="_blank" rel="noopener">Ministry of Trade</a>; <a href="https://www.tesk.org.tr/resimler/2024085.pdf" target="_blank" rel="noopener">TESK circular</a>). An agent who shows you a listing should be able to say whether they hold that authorisation or are working with the agency that does.</p>
"""),
        img(AP + "-97971740.png", ""),
        html("""
<h2>3. Know the legal fee cap before you negotiate</h2>
<p>The Regulation on Real Estate Trade caps the agent's fee for a sale at 4% of the sale price, excluding VAT, and for a rental at one month's rent (<a href="https://ticaret.gov.tr/haberler/emlakcilik-faaliyetlerinde-yeni-duzen" target="_blank" rel="noopener">Ministry of Trade</a>). Unless the contract says otherwise the fee is split equally, so in practice the buyer pays up to 2% plus VAT and the seller up to 2% plus VAT; no separate fee may be charged for showing a property, and related extra services do not justify a second fee (<a href="https://www.turkiyesigorta.com.tr/hesaplama-araclari/emlakci-komisyonu-hesaplama" target="_blank" rel="noopener">Türkiye Sigorta, summary of the Regulation</a>).</p>
<div class="li-table-wrap"><table>
<thead><tr><th scope="col">Sale price (example)</th><th scope="col">Buyer's share at the cap (2% + 20% VAT)</th><th scope="col">Seller's share at the cap (2% + 20% VAT)</th></tr></thead>
<tbody>
<tr><td>₺5,000,000</td><td>₺120,000</td><td>₺120,000</td></tr>
<tr><td>₺10,000,000</td><td>₺240,000</td><td>₺240,000</td></tr>
<tr><td>₺20,000,000</td><td>₺480,000</td><td>₺480,000</td></tr>
</tbody></table></div>
<p>These are worked examples at the legal maximum; fees can be lower by agreement. Anyone asking for more than the cap, or for a "viewing fee", is a reason to walk away.</p>
<h2>4. Get the agreement in writing</h2>
<p>The Regulation requires a written brokerage contract between the agency and the buyer and seller, which states the property, the sale price and the agent's fee (<a href="https://www.alomaliye.com/2026/09/01/emlak-alim-satim-sozlesmelerinde-damga-vergisi-ve-tapu-sorgusu/" target="_blank" rel="noopener">Alo Maliye, Article 16 of the Regulation</a>). Read it before you sign: who pays the fee and how much, how long it binds you, what happens if the sale does not go ahead, and which services are included. Ask for a translation if you do not read Turkish.</p>
<!--CTA-->
<h2>5. Verify the property independently</h2>
<p>A good agent welcomes independent checks. Before you pay anything:</p>
<ul>
<li><strong>Title deed:</strong> owner, share, mortgages, liens and annotations on the land registry record.</li>
<li><strong>Zoning and building status:</strong> occupancy permit (iskân), building permit and any <a href="/blog/urban-transformation-istanbul/">urban transformation</a> risk.</li>
<li><strong>Debts:</strong> property tax, building management dues and utilities.</li>
<li><strong>Valuation:</strong> a report from a licensed valuation expert is required for <a href="/blog/turkish-citizenship-by-investment-2026/">citizenship</a> and residence applications.</li>
<li><strong>Payment:</strong> since 1 December 2026 you can pay through the <a href="/blog/turkey-secure-payment-system-property-sales/">Secure Payment System</a>, so the money waits in a bank pool account until the title deed is signed.</li>
</ul>
<p>A lawyer who works for you, not for the seller, can carry out these checks and, with a notarised power of attorney, complete the purchase if you are abroad.</p>
"""),
        img(AP + "-23381307.jpeg", ""),
        html("""
<h2>6. Questions to ask every agent you interview</h2>
<ol class="li-steps">
<li>What is your licence number and which office is it registered to?</li>
<li>Are you authorised to market this property, or are you working with the agency that is?</li>
<li>How many sales to foreign buyers have you completed in this district, and can I speak to one of those clients?</li>
<li>What exactly is your fee, who pays it, and is VAT included?</li>
<li>Who checks the title deed, debts and zoning, and will I see the documents?</li>
<li>How will you communicate with me, in which language, and how quickly do you reply?</li>
</ol>
<h2>Red flags</h2>
<ul>
<li>No licence number, or a name on TTBS that does not match the office.</li>
<li>Pressure to pay a deposit before you have seen the title deed record.</li>
<li>Requests to declare a lower price at the land registry (see <a href="/blog/title-deed-fee-turkey/">the title deed fee guide</a>): under-declaring the price has a penalty equal to the missing fee, and the declared value cannot be below the property tax value.</li>
<li>Fees above the legal cap, or extra charges for viewings.</li>
<li>Payment to a personal account instead of the seller's account or the Secure Payment System.</li>
</ul>
"""),
        img(AP + "-15136404.jpeg", ""),
        html("""
<h2>How Land Istanbul works</h2>
<p>We are a licensed broker (licence no. 3408945, Ministry of Trade) with an office in Beylikdüzü. We put the fee in a written contract within the legal cap, check the title deed, debts and zoning before you commit, and you can bring your own lawyer at every step. Use our <a href="/turkey-property-tax-calculator/">property tax and title deed fee calculator</a> to see the buying costs, or message us on WhatsApp for a free consultation.</p>
"""),
    ],
    "faq": [
        {"q": "How do I check if a real estate agent in Türkiye is licensed?", "a": "Ask for the licence (yetki belgesi) number and look the business up on the Ministry of Trade's TTBS system at ttbs.gtb.gov.tr. The name and address should match the office you deal with."},
        {"q": "How much commission do estate agents charge in Türkiye?", "a": "For a sale the legal maximum is 4% of the sale price plus VAT in total, split equally between buyer and seller unless agreed otherwise. For a rental it is one month's rent plus VAT."},
        {"q": "Can an agent charge me for showing a property?", "a": "No. The Regulation on Real Estate Trade does not allow a separate fee for viewings."},
        {"q": "Do I need a written contract with the agent?", "a": "Yes. The Regulation requires a written brokerage contract that states the property, the sale price and the agent's fee."},
        {"q": "Can I buy property in Istanbul without travelling to Türkiye?", "a": "Yes. A lawyer can complete the purchase for you with a notarised power of attorney, and viewings can be done by live video call."},
    ],
    "sources": [
        {"title": "Ministry of Trade: New rules for estate agency activities (licence required, 4% fee cap, one month's rent)", "url": "https://ticaret.gov.tr/haberler/emlakcilik-faaliyetlerinde-yeni-duzen"},
        {"title": "Ministry of Trade (17 Sep 2024): EİDS listing authorisation launched; licence lookup on TTBS", "url": "https://ticaret.gov.tr/kurumsal-haberler/elektronik-ilan-dogrulama-sistemi-eids-yetki-dogrulama-uygulamasi-hayata-gecirildi"},
        {"title": "TTBS: real estate trade licence check", "url": "https://ttbs.gtb.gov.tr/Home/BelgeSorgula"},
        {"title": "TESK circular (2024): EİDS listing verification from 15 September 2024", "url": "https://www.tesk.org.tr/resimler/2024085.pdf"},
        {"title": "Türkiye Sigorta: estate agent fee rules under the Regulation on Real Estate Trade (equal split, no viewing fee, single fee)", "url": "https://www.turkiyesigorta.com.tr/hesaplama-araclari/emlakci-komisyonu-hesaplama"},
        {"title": "Alo Maliye (1 Sep 2026): brokerage contract under Article 16 of the Regulation on Real Estate Trade", "url": "https://www.alomaliye.com/2026/09/01/emlak-alim-satim-sozlesmelerinde-damga-vergisi-ve-tapu-sorgusu/"},
        {"title": "PwC Türkiye (8 Dec 2025): Law No. 7566 — title deed fee base and under-declaration penalty", "url": "https://www.pwc.com.tr/tr/Hizmetlerimiz/vergi/vergi-bultenleri/2025/7566-sayili-kanunun-vergi-duzenlemeleri.pdf"},
    ],
}

out = pathlib.Path(__file__).with_name("legacy-posts.json")
out.write_text(json.dumps([makkah, trends, agent], ensure_ascii=False, indent=1), encoding="utf-8")
print("written", out)
