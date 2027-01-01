<?php
/**
 * Capital gains tax calculator pages: /tax-calculator/ (+ /ar/, /ru/). All amounts in Turkish lira.
 * Built by system/install.php from data/tax-data.json (Yİ-ÜFE, exemptions, non-wage brackets).
 */
if (!function_exists('li_fonts_head')) require_once __DIR__ . '/fonts.php';

function tc_logo() { return '<span class="li-logo-main">LAND ISTANBUL</span><span class="li-logo-by">by Math Investment</span>'; }
function tc_footer_line() {
    return '<p class="li-foot-line">© ' . date('Y') . ' Land Istanbul (landistanbul.com) by Math Investment (Mat Yatırım) · Licence No. 3408945 · Tax ID 0850564655<br><a href="https://www.google.com/maps/place//data=!4m2!3m1!1s0x14caa181dce03687:0xc7290e74b462666c" target="_blank" rel="noopener">Kavaklı, Olimpiyat Cd. No:58, 34520 Beylikdüzü / İstanbul</a></p>';
}
function tc_trust($lang) {
    $all = [
        'en' => ['Licensed real estate broker', 'Real estate trade licence (Taşınmaz Ticareti Yetki Belgesi) No. 3408945, Turkish Ministry of Trade', 'Registered company', 'Math Investment (Mat Yatırım) · Tax ID 0850564655', 'Office in Istanbul'],
        'ar' => ['وسيط عقاري مرخّص', 'رخصة تجارة العقارات (Taşınmaz Ticareti Yetki Belgesi) رقم 3408945، وزارة التجارة التركية', 'شركة مسجّلة', 'Math Investment (Mat Yatırım) · الرقم الضريبي 0850564655', 'مكتبنا في إسطنبول'],
        'ru' => ['Лицензированный агент по недвижимости', 'Лицензия на торговлю недвижимостью (Taşınmaz Ticareti Yetki Belgesi) № 3408945, Министерство торговли Турции', 'Зарегистрированная компания', 'Math Investment (Mat Yatırım) · налоговый номер 0850564655', 'Офис в Стамбуле'],
    ];
    $t = $all[$lang] ?? $all['en'];
    $h = function ($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); };
    return '<section class="li-trust" aria-label="' . $h($t[0]) . '"><div class="li-trust-in">'
        . '<div class="li-trust-item"><i><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l7 3v6c0 4.5-3 7.5-7 9-4-1.5-7-4.5-7-9V6z"/><path d="M9 12l2 2 4-4"/></svg></i><div><b>' . $h($t[0]) . '</b><span>' . $h($t[1]) . '</span></div></div>'
        . '<div class="li-trust-item"><i><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 3h7l5 5v13H7z"/><path d="M14 3v5h5"/><path d="M10 13h6M10 17h6"/></svg></i><div><b>' . $h($t[2]) . '</b><span>' . $h($t[3]) . '</span></div></div>'
        . '<div class="li-trust-item"><i><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21s-7-6.2-7-12a7 7 0 0 1 14 0c0 5.8-7 12-7 12z"/><circle cx="12" cy="9" r="2.5"/></svg></i><div><b>' . $h($t[4]) . '</b><span><a href="https://www.google.com/maps/place//data=!4m2!3m1!1s0x14caa181dce03687:0xc7290e74b462666c" target="_blank" rel="noopener">Kavaklı, Olimpiyat Cd. No:58, 34520 Beylikdüzü / İstanbul</a></span></div></div>'
        . '</div></section>';
}
function tc_asset($name) {
    $f = __DIR__ . '/' . $name;
    return '/' . $name . (is_file($f) ? '?v=' . substr(md5_file($f), 0, 10) : '');
}
function tc_path($lang) { return '/tax-calculator/' . ($lang === 'en' ? '' : $lang . '/'); }
function tc_url($lang) { return 'https://landistanbul.com' . tc_path($lang); }
function tc_loc($base, $lang) { return $base . ($lang === 'en' ? '' : $lang . '/'); }

function tc_t($lang) {
    $en = [
        'locale' => 'en_US', 'date_locale' => 'en-GB', 'num_locale' => 'en-US', 'lang_name' => 'English',
        'title' => 'Turkey Capital Gains Tax on Property (2027): Calculator',
        'desc' => 'Selling property in Turkey in 2027? No capital gains tax after five years; before that, 15–40% of the indexed gain above ₺190,000. With lira examples.',
        'og_title' => 'Turkey Capital Gains Tax on Property (2027): Calculator and Rules',
        'og_desc' => 'Selling property in Turkey? See in 30 seconds whether you owe capital gains tax, how much, and when your sale becomes tax-free.',
        'app' => 'Turkey Capital Gains Tax Calculator for Property Sales',
        'nav' => ['Home', 'Services', 'Free Valuation', 'Calculators', 'Blog', 'Contact Us'], 'nav_calc' => ['Property tax calculator', 'Capital gains tax calculator'],
        'crumb_home' => 'Land Istanbul', 'crumb' => 'Tax Calculator',
        'h1' => 'Turkey Capital Gains Tax on Property (2027): Calculator and Rules',
        // Owner's priority of 28 Dec 2026: "In short" box, who pays what, start of the five years, more lira examples (EN/AR; the RU page is in the top 5 and stays as it is).
        'short_h' => 'In short',
        'short' => "<strong>Turkey's capital gains tax on property is due only if you sell within five years of the title deed date. After five years, and on inherited or gifted property, the gain is tax-free</strong> (<a href=\"https://intvrg.gib.gov.tr/hazirbeyan/assets/pdf/DUYURU_UNIVERSAL_2026_Diger_Kazanc_ve_Iratlar_2026.pdf\" target=\"_blank\" rel=\"noopener\">Revenue Administration guide, February 2026</a>). Within five years, the inflation-indexed gain above ₺190,000 (sales in 2027; ₺150,000 for 2026) is taxed at 15% to 40%. The rules are the same for foreigners and Turkish citizens.",
        'lead' => 'Enter your prices in Turkish lira, as written on your title deed and sale contract, to see what you owe and the date your sale becomes tax-free.',
        'who_h' => 'Who pays what when property is sold in Turkey? (2027)',
        'who_p' => "The seller owes Turkey's capital gains tax; the buyer does not. The 4% title deed fee is split by law, 2% each, but the two sides may agree otherwise, so write every item into the sales contract. The table lists the usual costs of a sale in January 2027.",
        'who_cols' => ['Cost of the sale', 'Amount', 'Who pays', 'Source'],
        'who' => [
            ['Capital gains tax', '15% to 40% of the indexed gain above ₺190,000 (sales in 2027), only if the seller owned the property for less than five years', 'The seller', '337', 'Income Tax Communiqué No. 337 (31 December 2026)'],
            ['Title deed fee (tapu harcı)', '4% of the declared price', 'By law 2% the seller and 2% the buyer; in many resales the buyer agrees to pay all of it', '/blog/title-deed-fee-turkey/', 'Our title deed fee guide'],
            ['Land registry service fee', '2026 tariff: ₺2,227 × the local coefficient (₺6,681 at 3), plus a fixed ₺20,868 per property if the seller or the buyer is a foreigner. We found no 2027 tariff on 1 January 2027; ask the land registry for the current amount', 'As agreed in the contract', 'tkgm', 'TKGM tariff 2026'],
            ["Estate agent's commission", 'At most 4% of the sale price plus VAT, for both sides together', 'Shared equally by seller and buyer unless they agree otherwise', 'a20', 'Regulation on Real Estate Trade, Article 20'],
            ['Secure Payment System', '₺600 per sale, if you use it', 'The seller: it is deducted from the payout', 'sps', "Ministry of Trade's guide"],
            ['Property tax for the year of the sale', "The full year's tax", 'The seller; the buyer pays from the following year', '/turkey-property-tax-calculator/', 'Our property tax calculator'],
        ],
        'st_h' => 'When do the five years start? Purchase, off-plan, cooperative and land-for-flats',
        'st_p' => "The five years behind Turkey's capital gains tax start on the day the property was registered in your name at the land registry, not on the day you signed a contract or paid. The Revenue Administration's guide of February 2026 works through the special cases below; the dates are its own examples.",
        'st_cols' => ['How you got the property', 'The five years start on', "Example in the guide"],
        'st' => [
            ['Bought with a completed title deed', 'The registration date at the land registry', 'Bought 10 April 2023, sold 21 October 2025: inside the five years (example 6)'],
            ['Bought with a sales promise or off-plan contract', 'The registration date, not the contract date', 'Land: contract 11 December 2023, registered 17 November 2025. Counts from 17 November 2025 (example 10)'],
            ['Through a cooperative', 'The date you actually started using it, if that was before registration and you can prove it (handover record, utility bills)', 'Used from 16 June 2025, registered 10 September 2025. Counts from 16 June 2025 (example 8)'],
            ['From the state housing agency TOKİ', "In the guide's example, the date of the occupancy permit, which came before registration", 'Permit 12 February 2024, registered 26 May 2025. Counts from 12 February 2024 (example 9)'],
            ['Flats received from a contractor for your land (kat karşılığı)', 'The registration date of the new flats, or the date you started using them if earlier: they count as a new acquisition', 'Land bought 12 January 2022, flats registered 15 December 2025. Counts from 15 December 2025 (example 11)'],
            ['Land re-registered as a building plot (cins tashihi)', 'The date it was registered as a building plot, not the purchase date', 'Bought 16 March 2022, registered as a plot 3 November 2025. Counts from 3 November 2025 (example 12)'],
            ['Inherited building given to a contractor', 'No tax on the gain: the new flat still counts as property received free of charge', 'Inherited wooden house rebuilt by a contractor, the flat sold in the year it was received (example 13)'],
        ],
        'st_note' => 'Landowners should check this date before accepting an offer: under these examples, land you bought more than five years ago can still be taxable if it was recently re-registered as a building plot or exchanged for flats.',
        'st_src' => 'Source: GİB guide on other income, February 2026',
        'mx_h' => 'Four more sales: no gain after inflation, a quick resale, more than five years, and the official example',
        'mx_p' => "The same calculation, with the official price indices and the rates of the year of sale. The first three sales are illustrative figures, not market data. The last one is the Revenue Administration's own example (example 14 of its February 2026 guide): our method gives the same tax, ₺2,933,784.",
        'mx_cols' => ['Sale', 'Bought', 'Sold', 'Indexed purchase cost', 'Taxable base', 'Tax'],
        'mx' => [
            'loss' => ['Price rose more slowly than producer prices', 'The price went up by half, but the indexed cost is higher than the sale price: no tax.'],
            'quick' => ['Resale after four months', 'The index rose by less than 10%, so the purchase price is not indexed.'],
            'held' => ['Owned for more than five years', 'No tax, whatever the gain.'],
            'gib' => ["The Revenue Administration's example", 'A 2025 sale: 2025 rates, ₺120,000 exemption, no selling costs deducted.'],
        ],
        'mx_na' => 'Not needed',
        // Owner's roadmap (20 Dec 2026), Phase 1: "the rules in one table" for the query "turkey capital gains tax" (EN/AR; RU after its watch).
        'tbl_h' => 'Turkey capital gains tax on property: the rules in one table (2027)',
        'tbl_p' => "Turkey's capital gains tax on property (değer artış kazancı) is income tax on the gain from a sale within five years of acquisition. For sales in 2027 the first ₺190,000 of gains a year is exempt and the rest is taxed at 15% to 40%. The rules are the same for foreign and Turkish sellers; a non-resident declares the gain within 15 days of the sale.",
        'tbl_cols' => ['Question', 'Rule for sales in 2027', 'Official source'],
        'tbl_src' => ['gib' => 'GİB guide on other income (February 2026)', 'bro' => 'GİB brochure on selling real estate (February 2025)', '332' => 'Income Tax Communiqué No. 332 (Resmî Gazete, 31 December 2025)', '337' => 'Income Tax Communiqué No. 337 (Resmî Gazete, 31 December 2026)'],
        'tbl' => [
            ['Which sales are taxed?', 'A property sold within five years of its acquisition date, the date it was registered in your name at the land registry, counted in calendar days. Sold five years or more after that date, the gain is not taxed, whatever the amount.', ['gib', 'bro']],
            ['Inherited or gifted property', 'Not taxed as a capital gain, even if sold within five years: the rule covers only property acquired for a price.', ['gib', 'bro']],
            ['Foreign sellers', 'The same rules as for Turkish citizens. What matters is tax residence, which decides how the gain is declared (last two rows).', ['bro']],
            ['Purchase cost and inflation', 'The purchase price in lira is raised by the rise in the domestic producer price index (Yİ-ÜFE) from the month before the purchase to the month before the sale, but only if that rise is 10% or more.', ['gib', 'bro']],
            ['Costs you can deduct', "Selling costs borne by the seller and the taxes and fees paid, such as the seller's 2% title deed fee and a documented agent's commission.", ['gib']],
            ['Annual exemption', '₺190,000 of all your property gains in the calendar year 2027 (₺150,000 in 2026). A new amount applies every January.', ['337', '332']],
            ['Tax rates', 'Non-wage income tariff 2027: 15% up to ₺240,000, 20% up to ₺500,000, 27% up to ₺1,270,000, 35% up to ₺6,700,000 and 40% above.', ['337']],
            ['Residents: when to declare and pay', 'On the annual income tax return in March of the year after the sale (gains from 2026: March 2027; gains from 2027: March 2028); the tax is paid in two equal instalments, in March and July.', ['gib']],
            ['Non-residents: when to declare and pay', 'If you do not file an annual Turkish return: a one-off return (münferit beyanname) at the tax office where the property is located, within 15 days, with the tax paid within the same 15 days.', ['bro']],
        ],
        'badges' => ['Official GİB method', 'PPI data to <b id="ppi-latest"></b>', '2027 exemption <b>₺190,000</b>', 'All figures in Turkish lira'],
        'your_sale' => 'Your sale', 'example' => 'Example figures: replace them with yours', 'yours' => 'Your figures',
        'how' => 'How did you get the property?', 'bought' => 'I bought it', 'gift' => 'Inherited or gift',
        'd1' => 'Purchase date (title deed)', 'd2' => 'Sale date', 'buy' => 'Purchase price (₺)', 'sell' => 'Sale price (₺)',
        'fx_hint' => "Paid in dollars or euros? Convert at the rate on that date (your bank's exchange receipt, DAB, shows it), not at today's rate.",
        'more' => '+ Add deductible costs (optional)', 'exp' => 'Other documented selling costs (₺)',
        'exp_hint' => "Agent commission, notary and legal fees for the sale, and invoiced improvements. The seller's 2% title deed fee is added automatically.",
        'res_label' => 'Estimated capital gains tax', 'enter' => 'Enter your figures.', 'rule5' => '5-year rule',
        'deed' => "Seller's title deed fee (2%)", 'keep' => 'You keep after tax and fee',
        'btn_val' => 'Get a free valuation', 'btn_send' => 'Email me this result', 'btn_copy' => 'Copy result', 'copied' => 'Copied',
        'lead_h' => 'Get this calculation checked',
        'lead_p' => 'We will review your figures, send you a free valuation of the property and explain the cheapest time to sell.',
        'ok' => 'Thank you! We will be in touch shortly.', 'err' => 'Something went wrong. Please try again or message us on WhatsApp.',
        'need' => 'Please enter your name and an email or phone number.', 'sending' => 'Sending…',
        'name' => 'Full name', 'email' => 'Email', 'phone' => 'Phone / WhatsApp', 'send' => 'Send',
        'privacy' => 'We use your details only to respond to your request.',
        'show_calc' => 'Show the full calculation',
        'note' => 'Estimate for information only, not tax advice. Your tax office or accountant confirms the final figure.',
        'how_h' => 'How the tax is calculated',
        'how_p' => 'Turkey taxes the gain on a property sold within five years of acquisition (Income Tax Law, repeated Article 80). The calculation is always in Turkish lira, with the purchase cost adjusted for inflation:',
        'steps' => [
            ['Convert to lira at the right dates', 'Purchase price at the purchase-date rate, sale price at the sale-date rate.'],
            ['Index the purchase cost', 'Multiply by Yİ-ÜFE of the month before the sale ÷ Yİ-ÜFE of the month before the purchase, if the increase is 10% or more.'],
            ['Deduct selling costs', "The seller's 2% title deed fee and other documented costs of the sale."],
            ['Net gain', 'Sale price minus indexed cost minus costs. Zero or less means no tax.'],
            ['Annual exemption', '₺190,000 for sales in 2027 (₺150,000 in 2026), once per calendar year for all your property gains.'],
            ['Progressive tax', 'The non-wage income tariff of the year of sale, from 15% to 40%.'],
        ],
        'rates_h' => '2027 rates', 'th_gain' => 'Taxable gain, 2027 (₺)', 'th_rate' => 'Rate', 'upto' => 'Up to', 'above' => 'Above',
        'tariff_src' => "Non-wage income tariff for 2027 (General Communiqué No. 337). Property gains are not wage income, so the wage tariff's wider 27% band does not apply.",
        'th_year' => 'Year of sale', 'th_ex' => 'Annual exemption',
        'rules' => [
            ['5 years = no tax', 'Sell five years or more after the date on your title deed and the gain is not taxed, whatever the amount.'],
            ['Inherited or gift', 'Property received free of charge (inheritance or gift) is outside this tax, even if sold within five years.'],
            ['When to declare', 'Residents declare a taxable gain on the income tax return in March of the year after the sale and pay it in March and July. Non-residents file a one-off return within 15 days of the sale.'],
        ],
        'faq_h' => 'Questions sellers ask',
        'faq' => [
            ['Do foreigners pay capital gains tax when selling property in Turkey?', 'Yes, if the property is sold within 5 years of acquisition and the inflation-indexed gain is above the annual exemption (₺190,000 for sales in 2027, ₺150,000 for 2026). The rules are the same for Turkish citizens and foreigners. Property held 5 years or more, and property received by inheritance or as a gift, is not taxed on the gain.'],
            ['I live outside Turkey. When and where do I declare the gain?', "If you are not resident in Turkey for tax purposes, the Revenue Administration's guide says a taxable gain from selling property is declared on a one-off return (münferit beyanname) at the tax office where the property is located, within 15 days, and the tax is paid within the same period. Residents (your home is in Turkey, or you stay in Turkey continuously for more than six months in a calendar year) use the annual return in March of the following year and pay in March and July. If you have already left Turkey, an accountant can file the return for you."],
            ['Which tax rates apply to property gains in 2027?', 'Gains from selling property are non-wage income, so the non-wage tariff of the year of sale applies. For a sale in 2027: 15% up to ₺240,000, 20% up to ₺500,000, 27% up to ₺1,270,000, 35% up to ₺6,700,000 and 40% above that. For a sale in 2026: 15% up to ₺190,000, 20% up to ₺400,000, 27% up to ₺1,000,000, 35% up to ₺5,300,000 and 40% above.'],
            ['I paid in dollars or euros. What do I enter?', "Enter both prices in Turkish lira. Convert the purchase price at the rate on the purchase date (the rate on your bank's foreign-exchange purchase certificate, DAB, is the best figure) and the sale price at the rate on the sale date. Converting both at today's rate gives a wrong result."],
            ['How is the purchase price indexed for inflation?', 'The purchase cost is multiplied by the ratio of the domestic producer price index (Yİ-ÜFE) of the month before the sale to that of the month before the purchase, provided the increase is at least 10%.'],
            ['I got citizenship with this property. Can I sell after 3 years tax-free?', 'The 3-year citizenship lock and the 5-year tax rule are separate. Selling in years 3 to 5 is allowed, but the indexed gain above the exemption is taxed. Use the calculator to compare selling now with waiting until the 5-year date.'],
            ['I bought off-plan. When does the 5-year period start?', "From the date the property is registered in your name at the land registry, not the date of the sales contract. The Revenue Administration's 2026 guide gives the example of a notarised sales promise signed in 2023 and registered in 2025: the 2025 registration date counts. Exceptions apply where you received the home before the title deed, such as cooperative or TOKİ homes: then the date it was actually handed over to you can count, if documents prove it (handover record, utility bills). The five years are counted in calendar days."],
            ['Is the title deed fee affected by the 5-year rule?', "No. The title deed fee (4% of the declared price, 2% paid by the seller and 2% by the buyer) is a transaction fee paid on every sale. The seller's share can be deducted as an expense when the gain is taxable."],
            ['Do I also pay tax at home when I sell property in Turkey?', "That depends on where you are tax resident, not on your passport. A UK resident, for example, owes UK capital gains tax on a home in Turkey even after Turkey's five years, with the Turkish tax credited. In Germany the gain is exempt under the tax treaty and only counts towards the tax rate on other income, if you sell within ten years of buying. The UAE and Kuwait have no personal income tax. Ask a tax adviser in your country before you fix the sale date.", ['/blog/tax-on-selling-property-in-turkey-non-resident/', 'Selling as a non-resident: the 15-day return and tax at home']],
            ['How many sales a year make me a property trader?', "Turkish law sets no fixed number. The Revenue Administration's 2026 guide looks at three things: whether you sell repeatedly in one year or in consecutive years, whether you buy and sell for profit or to meet a personal need, and whether there is a business set-up such as an office, employees or a trade-register entry. If the sales count as a business, the gain is taxed as commercial income (ticari kazanç), not under the rules on this page."],
        ],
        'sources' => 'Sources: Revenue Administration (GİB) General Communiqués No. 337 (2027) and No. 332 (2026) for the tariffs and exemptions; GİB guide on other income (Diğer Kazanç ve İratlar, February 2026) for filing deadlines and acquisition dates; TÜİK Yİ-ÜFE (2003=100). Last updated {upd}.',
        'ex_h' => 'Worked example: selling in 2026, before the 5-year date',
        'ex_p' => 'Illustrative figures, not market data: an apartment bought on {d1} for {buy} and sold on {d2} for {sell}, with no other costs. The official price indices and 2026 rates give this result:',
        'ex_ratio' => 'Index ratio', 'ex_noidx' => 'Without inflation indexing, the same sale would show a gain of {g} and a tax of about {x}. This is why the purchase month matters.',
        'ex_5y' => 'Selling on or after {d}, five years after the title deed date, would make the tax zero.',
        'route_q' => 'Looking for the yearly property tax (emlak vergisi) or the 4% title deed fee when you buy?',
        'route_a' => 'Use our property tax and title deed fee calculator →',
        'rel_h' => 'Related guides',
        'rel' => [['/blog/sell-property-in-turkey-as-a-foreigner/', 'How to sell property in Turkey as a foreigner: steps, documents, taxes and getting your money out'], ['/turkey-property-tax-calculator/', 'Buying property? Title deed fee and annual property tax calculator'], ['/blog/tax-on-selling-property-in-turkey-non-resident/', 'Tax on selling property in Turkey as a non-resident: the 15-day return and paying from abroad'], ['/blog/rental-income-tax-turkey-non-resident/', 'Rental income tax in Turkey for non-residents: the March 2027 return and the 2027 figures'], ['/blog/sell-apartment-in-esenyurt-beylikduzu/', 'How to sell an apartment in Esenyurt or Beylikdüzü in 2026'], ['/blog/turkey-secure-payment-system-property-sales/', "Turkey's Secure Payment System for property sales (from 1 December 2026)"]],
        'cta_h' => 'Thinking of selling?',
        'cta_p' => "Know your property's real market value before you decide. Our free valuation covers any city in Turkey.",
        'cta_wa' => 'WhatsApp us', 'wa_text' => 'Hello Land Istanbul, I used your tax calculator and would like advice on selling.',
        'js' => [
            'months' => ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'],
            'enter_all' => 'Enter the dates and both prices.', 'order' => 'The sale date must be after the purchase date.', 'no_ppi' => 'No price index for those dates.',
            'held' => 'Held {y} yr {m} mo', 'held0' => 'Held {m} mo', 'free' => 'Tax-free from {d}',
            'r_gift' => 'Inherited or gifted property is not taxed on the gain.', 'r_5' => 'Held 5 years or more: the gain is exempt.',
            'r_nogain' => 'No taxable gain after inflation indexing and costs.', 'r_below' => 'The gain is below the {y} exemption of {x}.',
            'not_pub' => '{y} rates are not published yet; {b} figures are used.', 'ppi_fb' => 'Yİ-ÜFE for {m} is not published yet; the latest month was used.',
            'bd_buy' => 'Purchase price', 'bd_sell' => 'Sale price', 'bd_ppi' => 'Yİ-ÜFE {a} → {b}', 'bd_na' => ' (under 10%: not applied)',
            'bd_idx' => 'Indexed purchase cost', 'bd_deed' => "Seller's title deed fee (2%)", 'bd_other' => 'Other selling costs',
            'bd_net' => 'Net gain', 'bd_ex' => 'Annual exemption ({y})', 'bd_base' => 'Taxable base', 'bd_on' => 'Tax on {s} at {r}%', 'bd_tax' => 'Estimated tax',
            'eff' => 'Effective rate {p}% of your net gain',
            'save' => 'Selling on or after <b>{d}</b>{w} would make this tax <b>zero</b>: a saving of about <b>{x}</b>.',
            'wait1' => ' (1 month later)', 'waitN' => ' ({n} months later)',
            'no_tax' => 'No tax', 'no_due' => 'No tax is due.',
            'sum_h' => 'Capital gains tax estimate', 'sum_buy' => 'Purchase', 'sum_sell' => 'Sale', 'sum_tax' => 'Estimated tax',
            'sum_deed' => "Seller's title deed fee", 'sum_free' => 'Tax-free from', 'sum_gift' => ' (inherited/gift)',
        ],
    ];
    $ar = [
        'locale' => 'ar_AR', 'date_locale' => 'ar-u-nu-latn', 'num_locale' => 'en-US', 'lang_name' => 'العربية',
        'title' => 'حاسبة ضريبة أرباح بيع العقار في تركيا 2027 | Land Istanbul',
        'desc' => 'حاسبة مجانية لعام 2027 لضريبة أرباح بيع العقار في تركيا: قاعدة السنوات الخمس، وتعديل التكلفة وفق التضخم، وإعفاء 190,000 ليرة، ونسب من 15% إلى 40%.',
        'og_title' => 'حاسبة ضريبة بيع العقار في تركيا 2027',
        'og_desc' => 'تبيع عقاراً في تركيا؟ اعرف خلال 30 ثانية هل عليك ضريبة، وكم تبلغ، ومتى يصبح البيع معفى منها.',
        'app' => 'حاسبة ضريبة أرباح بيع العقار في تركيا',
        'nav' => ['الرئيسية', 'الخدمات', 'تقييم مجاني', 'الحاسبات', 'المدونة', 'تواصل معنا'], 'nav_calc' => ['حاسبة ضريبة العقار ورسوم الطابو', 'حاسبة ضريبة أرباح بيع العقار'],
        'crumb_home' => 'Land Istanbul', 'crumb' => 'حاسبة الضريبة',
        'h1' => 'حاسبة ضريبة أرباح بيع العقار في تركيا 2027',
        'short_h' => 'باختصار',
        'short' => '<strong>لا تُستحق ضريبة أرباح بيع العقار في تركيا إلا إذا بعت خلال خمس سنوات من تاريخ الطابو. وبعد خمس سنوات، أو إذا كان العقار موروثاً أو هبة، فالربح معفى</strong> (<a href="https://intvrg.gib.gov.tr/hazirbeyan/assets/pdf/DUYURU_UNIVERSAL_2026_Diger_Kazanc_ve_Iratlar_2026.pdf" target="_blank" rel="noopener">دليل إدارة الإيرادات التركية، فبراير 2026</a>). وخلال السنوات الخمس يخضع الربح المعدَّل وفق التضخم، فيما يتجاوز 190,000 ليرة (لمبيعات 2027، و150,000 ليرة لمبيعات 2026)، لضريبة من 15% إلى 40%. والقواعد واحدة للأجانب والمواطنين الأتراك.',
        'lead' => 'أدخل الأسعار بالليرة التركية كما هي مكتوبة في سند الطابو وعقد البيع لتعرف المبلغ المستحق وتاريخ إعفاء البيع.',
        'who_h' => 'من يدفع ماذا عند بيع عقار في تركيا؟ (2027)',
        'who_p' => 'ضريبة أرباح بيع العقار في تركيا على البائع لا على المشتري. أما رسوم الطابو البالغة 4% فيقسمها القانون بنسبة 2% على كل طرف، ويجوز للطرفين الاتفاق على غير ذلك، فاكتبا كل بند في عقد البيع. يعرض الجدول التكاليف المعتادة للبيع في يناير 2027.',
        'who_cols' => ['بند التكلفة', 'المبلغ', 'من يدفع', 'المصدر'],
        'who' => [
            ['ضريبة أرباح البيع', 'من 15% إلى 40% على الربح المعدَّل الذي يتجاوز 190,000 ليرة (لمبيعات 2027)، فقط إذا امتلك البائع العقار أقل من خمس سنوات', 'البائع', '337', 'البيان العام لضريبة الدخل رقم 337 (31 ديسمبر 2026)'],
            ['رسوم الطابو (tapu harcı)', '4% من السعر المصرّح به', 'قانوناً 2% على البائع و2% على المشتري؛ وفي كثير من عمليات إعادة البيع يوافق المشتري على دفعها كاملة', '/blog/ar/title-deed-fee-turkey/', 'دليلنا لرسوم الطابو'],
            ['رسوم خدمة السجل العقاري', 'تعرفة 2026: 2,227 ليرة × المعامل المحلي (6,681 ليرة عند معامل 3)، ومعها 20,868 ليرة ثابتة لكل عقار إذا كان البائع أو المشتري أجنبياً. ولم نجد تعرفة 2027 منشورة في 1 يناير 2027، فاسأل مديرية الطابو عن المبلغ الحالي', 'بحسب الاتفاق في العقد', 'tkgm', 'تعرفة TKGM لعام 2026'],
            ['عمولة الوسيط العقاري', '4% من ثمن البيع كحد أقصى للطرفين معاً، مضافاً إليها ضريبة القيمة المضافة', 'تُقسم بالتساوي بين البائع والمشتري ما لم يتفقا على غير ذلك', 'a20', 'لائحة تجارة العقارات، المادة 20'],
            ['نظام الدفع الآمن', '600 ليرة للبيعة الواحدة عند استخدامه', 'البائع: تُخصم من المبلغ المحوَّل إليه', 'sps', 'دليل وزارة التجارة'],
            ['ضريبة الأملاك عن سنة البيع', 'ضريبة السنة كاملة', 'البائع؛ ويدفع المشتري ابتداءً من السنة التالية', '/turkey-property-tax-calculator/ar/', 'حاسبتنا لضريبة العقار'],
        ],
        'st_h' => 'متى تبدأ مدة السنوات الخمس؟ الشراء العادي، وعلى المخطط، والتعاونيات، والأرض مقابل الشقق',
        'st_p' => 'تبدأ مدة السنوات الخمس في ضريبة أرباح بيع العقار في تركيا من يوم تسجيل العقار باسمك في الطابو، لا من يوم توقيع العقد أو الدفع. ويشرح دليل إدارة الإيرادات الصادر في فبراير 2026 الحالات الخاصة التالية، والتواريخ أدناه من أمثلته.',
        'st_cols' => ['كيف حصلت على العقار', 'تبدأ السنوات الخمس من', 'المثال في الدليل'],
        'st' => [
            ['شراء بسند طابو مكتمل', 'تاريخ التسجيل في دائرة الطابو', 'شراء في 10 أبريل 2023 وبيع في 21 أكتوبر 2025: ضمن السنوات الخمس (المثال 6)'],
            ['شراء بعقد وعد بالبيع أو على المخطط', 'تاريخ التسجيل، لا تاريخ العقد', 'أرض: العقد في 11 ديسمبر 2023 والتسجيل في 17 نوفمبر 2025. تُحسب من 17 نوفمبر 2025 (المثال 10)'],
            ['عبر جمعية تعاونية', 'تاريخ بدء الاستخدام الفعلي إذا سبق التسجيل وأمكن إثباته (محضر التسليم، فواتير الخدمات)', 'الاستخدام منذ 16 يونيو 2025 والتسجيل في 10 سبتمبر 2025. تُحسب من 16 يونيو 2025 (المثال 8)'],
            ['من إدارة الإسكان الحكومية توكي (TOKİ)', 'في مثال الدليل: تاريخ رخصة السكن التي سبقت التسجيل', 'الرخصة في 12 فبراير 2024 والتسجيل في 26 مايو 2025. تُحسب من 12 فبراير 2024 (المثال 9)'],
            ['شقق من المقاول مقابل أرضك (kat karşılığı)', 'تاريخ تسجيل الشقق الجديدة، أو تاريخ بدء استخدامها إن كان أسبق، لأنها تُعد تملّكاً جديداً', 'شراء الأرض في 12 يناير 2022 وتسجيل الشقق في 15 ديسمبر 2025. تُحسب من 15 ديسمبر 2025 (المثال 11)'],
            ['أرض أُعيد تسجيلها كأرض بناء (cins tashihi)', 'تاريخ تسجيلها كأرض بناء، لا تاريخ شرائها', 'شراء في 16 مارس 2022 وتسجيلها أرض بناء في 3 نوفمبر 2025. تُحسب من 3 نوفمبر 2025 (المثال 12)'],
            ['مبنى موروث سُلِّم إلى مقاول', 'لا ضريبة على الربح: تبقى الشقة الجديدة في حكم العقار المكتسب دون مقابل', 'بيت خشبي موروث أعاد المقاول بناءه، وبيعت الشقة في سنة استلامها (المثال 13)'],
        ],
        'st_note' => 'على مالك الأرض أن يتحقق من هذا التاريخ قبل قبول أي عرض: فبحسب هذه الأمثلة قد تبقى الأرض التي اشتريتها قبل أكثر من خمس سنوات خاضعة للضريبة إذا أُعيد تسجيلها مؤخراً كأرض بناء أو بودلت بشقق.',
        'st_src' => 'المصدر: دليل إدارة الإيرادات للدخول الأخرى، فبراير 2026',
        'mx_h' => 'أربع عمليات بيع أخرى: لا ربح بعد التضخم، وبيع سريع، وتملّك لأكثر من خمس سنوات، والمثال الرسمي',
        'mx_p' => 'الحساب نفسه وفق المؤشرات الرسمية ونسب سنة البيع. العمليات الثلاث الأولى أرقام توضيحية وليست بيانات سوق، أما الأخيرة فهي مثال إدارة الإيرادات نفسها (المثال 14 في دليل فبراير 2026)، وتعطي طريقتنا الضريبة ذاتها: 2,933,784 ليرة.',
        'mx_cols' => ['عملية البيع', 'الشراء', 'البيع', 'تكلفة الشراء المعدّلة', 'الوعاء الخاضع للضريبة', 'الضريبة'],
        'mx' => [
            'loss' => ['ارتفع السعر أبطأ من أسعار المنتجين', 'زاد السعر بمقدار النصف، لكن التكلفة المعدّلة أعلى من سعر البيع، فلا ضريبة.'],
            'quick' => ['إعادة بيع بعد أربعة أشهر', 'ارتفع المؤشر أقل من 10%، فلا يُعدَّل سعر الشراء.'],
            'held' => ['تملّك لأكثر من خمس سنوات', 'لا ضريبة مهما بلغ الربح.'],
            'gib' => ['مثال إدارة الإيرادات', 'بيع في 2025: نسب 2025 وإعفاء 120,000 ليرة، دون خصم تكاليف بيع.'],
        ],
        'mx_na' => 'غير لازمة',
        'tbl_h' => 'ضريبة أرباح بيع العقار في تركيا: القواعد في جدول واحد (2027)',
        'tbl_p' => 'ضريبة أرباح بيع العقار في تركيا (değer artış kazancı) هي ضريبة دخل على الربح من بيع عقار خلال خمس سنوات من تملّكه. في مبيعات 2027 تُعفى أول 190,000 ليرة من الأرباح في السنة، ويخضع الباقي لنسب من 15% إلى 40%. القواعد واحدة للبائع الأجنبي والتركي، لكن غير المقيم يصرّح بالربح خلال 15 يوماً من البيع.',
        'tbl_cols' => ['السؤال', 'القاعدة لمبيعات 2027', 'المصدر الرسمي'],
        'tbl_src' => ['gib' => 'دليل إدارة الإيرادات للدخول الأخرى (فبراير 2026)', 'bro' => 'نشرة إدارة الإيرادات عن بيع العقار (فبراير 2025)', '332' => 'البيان العام لضريبة الدخل رقم 332 (الجريدة الرسمية، 31 ديسمبر 2025)', '337' => 'البيان العام لضريبة الدخل رقم 337 (الجريدة الرسمية، 31 ديسمبر 2026)'],
        'tbl' => [
            ['أي البيوع تخضع للضريبة؟', 'العقار الذي يُباع خلال خمس سنوات من تاريخ تملّكه، أي تاريخ تسجيله باسمك في دائرة الطابو، وتُحسب المدة بالأيام. إذا بِيع بعد خمس سنوات أو أكثر من ذلك التاريخ فلا ضريبة على الربح مهما بلغ.', ['gib', 'bro']],
            ['العقار الموروث أو الموهوب', 'لا يخضع لضريبة أرباح البيع حتى لو بِيع خلال خمس سنوات، لأن القاعدة تشمل فقط العقار الذي اشتُري بمقابل.', ['gib', 'bro']],
            ['البائع الأجنبي', 'تنطبق عليه القواعد نفسها المطبقة على المواطن التركي. المهم هو الإقامة الضريبية، وهي التي تحدد طريقة التصريح بالربح (الصفان الأخيران).', ['bro']],
            ['تكلفة الشراء والتضخم', 'يُرفع سعر الشراء بالليرة بنسبة ارتفاع مؤشر أسعار المنتجين المحلي (Yİ-ÜFE) من الشهر السابق للشراء إلى الشهر السابق للبيع، بشرط أن يبلغ الارتفاع 10% أو أكثر.', ['gib', 'bro']],
            ['التكاليف القابلة للخصم', 'تكاليف البيع التي يتحملها البائع والضرائب والرسوم المدفوعة، مثل رسوم الطابو على البائع (2%) وعمولة الوسيط الموثقة.', ['gib']],
            ['الإعفاء السنوي', '190,000 ليرة من مجموع أرباحك العقارية في سنة 2027 (150,000 ليرة في 2026)، ويتغير المبلغ كل يناير.', ['337', '332']],
            ['نسب الضريبة', 'جدول ضريبة الدخل لغير الأجور لعام 2027: 15% حتى 240,000 ليرة، و20% حتى 500,000، و27% حتى 1,270,000، و35% حتى 6,700,000، و40% لما يزيد على ذلك.', ['337']],
            ['المقيم: متى يصرّح ويدفع؟', 'في إقرار ضريبة الدخل السنوي في مارس من السنة التالية للبيع (أرباح 2026: مارس 2027، وأرباح 2027: مارس 2028)، وتُدفع الضريبة على قسطين متساويين في مارس ويوليو.', ['gib']],
            ['غير المقيم: متى يصرّح ويدفع؟', 'إذا كنت لا تقدّم إقراراً سنوياً في تركيا: إقرار منفرد (münferit beyanname) لدى مكتب الضرائب التابع لمكان العقار خلال 15 يوماً، وتُدفع الضريبة خلال المدة نفسها.', ['bro']],
        ],
        'badges' => ['الطريقة الرسمية لإدارة الإيرادات (GİB)', 'بيانات المؤشر حتى <b id="ppi-latest"></b>', 'إعفاء 2027: <b dir="ltr">₺190,000</b>', 'كل المبالغ بالليرة التركية'],
        'your_sale' => 'بيانات البيع', 'example' => 'أرقام توضيحية: استبدلها بأرقامك', 'yours' => 'أرقامك',
        'how' => 'كيف حصلت على العقار؟', 'bought' => 'اشتريته', 'gift' => 'ميراث أو هبة',
        'd1' => 'تاريخ الشراء (في الطابو)', 'd2' => 'تاريخ البيع', 'buy' => 'سعر الشراء (₺)', 'sell' => 'سعر البيع (₺)',
        'fx_hint' => 'دفعت بالدولار أو اليورو؟ حوّل المبلغ بسعر الصرف في ذلك التاريخ (يظهر في إيصال صرف العملة من البنك DAB)، وليس بسعر اليوم.',
        'more' => '+ أضف تكاليف قابلة للخصم (اختياري)', 'exp' => 'تكاليف بيع أخرى موثقة (₺)',
        'exp_hint' => 'عمولة الوسيط، ورسوم الكاتب العدل والمحامي الخاصة بالبيع، والتحسينات الموثقة بفواتير. تُضاف رسوم الطابو على البائع (2%) تلقائياً.',
        'res_label' => 'الضريبة المقدّرة على الأرباح', 'enter' => 'أدخل أرقامك.', 'rule5' => 'قاعدة السنوات الخمس',
        'deed' => 'رسوم الطابو على البائع (2%)', 'keep' => 'ما يبقى لك بعد الضريبة والرسوم',
        'btn_val' => 'احصل على تقييم مجاني', 'btn_send' => 'أرسلوا لي هذه النتيجة', 'btn_copy' => 'انسخ النتيجة', 'copied' => 'تم النسخ',
        'lead_h' => 'دعنا نراجع هذا الحساب',
        'lead_p' => 'سنراجع أرقامك ونرسل لك تقييماً مجانياً للعقار ونوضح لك أنسب وقت للبيع من حيث التكلفة.',
        'ok' => 'شكراً لك! سنتواصل معك قريباً.', 'err' => 'حدث خطأ. يرجى المحاولة مرة أخرى أو مراسلتنا عبر واتساب.',
        'need' => 'يرجى إدخال اسمك وبريدك الإلكتروني أو رقم هاتفك.', 'sending' => 'جارٍ الإرسال…',
        'name' => 'الاسم الكامل', 'email' => 'البريد الإلكتروني', 'phone' => 'الهاتف / واتساب', 'send' => 'إرسال',
        'privacy' => 'نستخدم بياناتك فقط للرد على طلبك.',
        'show_calc' => 'اعرض الحساب كاملاً',
        'note' => 'تقدير للمعلومات فقط وليس استشارة ضريبية. يؤكد مكتب الضرائب أو المحاسب المبلغ النهائي.',
        'how_h' => 'كيف تُحسب الضريبة',
        'how_p' => 'تفرض تركيا ضريبة على الربح من بيع عقار خلال خمس سنوات من تملّكه (قانون ضريبة الدخل، المادة 80 المكررة). يُجرى الحساب دائماً بالليرة التركية، مع تعديل تكلفة الشراء وفق التضخم:',
        'steps' => [
            ['التحويل إلى الليرة بالتواريخ الصحيحة', 'سعر الشراء بسعر صرف يوم الشراء، وسعر البيع بسعر صرف يوم البيع.'],
            ['تعديل تكلفة الشراء', 'تُضرب في نسبة مؤشر Yİ-ÜFE للشهر السابق للبيع إلى مؤشر الشهر السابق للشراء، إذا بلغت الزيادة 10% أو أكثر.'],
            ['خصم تكاليف البيع', 'رسوم الطابو على البائع (2%) وتكاليف البيع الأخرى الموثقة.'],
            ['صافي الربح', 'سعر البيع ناقص التكلفة المعدّلة ناقص التكاليف. إذا كان صفراً أو أقل فلا ضريبة.'],
            ['الإعفاء السنوي', '190,000 ليرة للمبيعات في 2027 (150,000 ليرة في 2026)، مرة واحدة في السنة لكل أرباحك العقارية.'],
            ['الضريبة التصاعدية', 'جدول ضريبة الدخل لغير الأجور لسنة البيع، من 15% إلى 40%.'],
        ],
        'rates_h' => 'شرائح 2027', 'th_gain' => 'الربح الخاضع للضريبة، 2027 (₺)', 'th_rate' => 'النسبة', 'upto' => 'حتى', 'above' => 'أكثر من',
        'tariff_src' => 'جدول ضريبة الدخل لغير الأجور لعام 2027 (البيان العام رقم 337). أرباح بيع العقار ليست دخل أجور، لذا لا تنطبق عليها شريحة 27% الأوسع الخاصة بالأجور.',
        'th_year' => 'سنة البيع', 'th_ex' => 'الإعفاء السنوي',
        'rules' => [
            ['5 سنوات = لا ضريبة', 'إذا بعت بعد خمس سنوات أو أكثر من التاريخ المسجل في الطابو فلا ضريبة على الربح مهما بلغ.'],
            ['ميراث أو هبة', 'العقار الذي حصلت عليه دون مقابل (بالميراث أو الهبة) لا يخضع لهذه الضريبة حتى لو بِيع خلال خمس سنوات.'],
            ['متى تُصرّح بالربح؟', 'المقيم يصرّح بالربح الخاضع للضريبة في إقرار ضريبة الدخل في مارس من السنة التالية للبيع ويدفعه في مارس ويوليو. أما غير المقيم فيقدّم إقراراً منفرداً خلال 15 يوماً من البيع.'],
        ],
        'faq_h' => 'أسئلة يطرحها البائعون',
        'faq' => [
            ['هل يدفع الأجانب ضريبة على أرباح بيع العقار في تركيا؟', 'نعم، إذا بيع العقار خلال 5 سنوات من تملّكه وكان الربح بعد تعديله وفق التضخم أعلى من الإعفاء السنوي (190,000 ليرة للمبيعات في 2027، و150,000 ليرة في 2026). القواعد نفسها تنطبق على المواطنين الأتراك والأجانب. أما العقار المملوك 5 سنوات أو أكثر، والعقار الموروث أو الموهوب، فلا ضريبة على ربحه.'],
            ['أعيش خارج تركيا. متى وأين أصرّح بالربح؟', 'إذا لم تكن مقيماً في تركيا لأغراض الضريبة، فبحسب دليل إدارة الإيرادات يُصرَّح بالربح الخاضع للضريبة من بيع العقار بإقرار منفرد (münferit beyanname) لدى مكتب الضرائب التابع لمكان العقار خلال 15 يوماً، وتُدفع الضريبة خلال المدة نفسها. أما المقيم (سكنك الدائم في تركيا، أو بقيت فيها أكثر من ستة أشهر متواصلة خلال السنة الميلادية) فيصرّح في الإقرار السنوي في مارس من السنة التالية ويدفع في مارس ويوليو. وإذا كنت قد غادرت تركيا، يمكن لمحاسب أن يقدّم الإقرار نيابة عنك.'],
            ['ما نسب الضريبة على أرباح العقار في 2027؟', 'أرباح بيع العقار دخل من غير الأجور، لذا يُطبق جدول سنة البيع لغير الأجور. للبيع في 2027: 15% حتى 240,000 ليرة، و20% حتى 500,000، و27% حتى 1,270,000، و35% حتى 6,700,000، و40% لما يزيد على ذلك. وللبيع في 2026: 15% حتى 190,000 ليرة، و20% حتى 400,000، و27% حتى 1,000,000، و35% حتى 5,300,000، و40% لما يزيد على ذلك.'],
            ['دفعت بالدولار أو اليورو. ماذا أُدخل؟', 'أدخل السعرين بالليرة التركية. حوّل سعر الشراء بسعر الصرف في تاريخ الشراء (أفضل رقم هو السعر المذكور في شهادة شراء العملة من البنك DAB)، وسعر البيع بسعر الصرف في تاريخ البيع. تحويل السعرين بسعر اليوم يعطي نتيجة خاطئة.'],
            ['كيف تُعدَّل تكلفة الشراء وفق التضخم؟', 'تُضرب تكلفة الشراء في نسبة مؤشر أسعار المنتجين المحلي (Yİ-ÜFE) للشهر السابق للبيع إلى مؤشر الشهر السابق للشراء، بشرط أن تبلغ الزيادة 10% على الأقل.'],
            ['حصلت على الجنسية بهذا العقار. هل أبيع بعد 3 سنوات دون ضريبة؟', 'شرط الاحتفاظ 3 سنوات للجنسية وقاعدة السنوات الخمس للضريبة أمران منفصلان. يُسمح بالبيع بين السنة الثالثة والخامسة، لكن الربح المعدّل الذي يتجاوز الإعفاء يخضع للضريبة. استخدم الحاسبة لمقارنة البيع الآن بالانتظار حتى تاريخ السنوات الخمس.'],
            ['اشتريت على المخطط. متى تبدأ مدة السنوات الخمس؟', 'من تاريخ تسجيل العقار باسمك في الطابو، لا من تاريخ عقد البيع. يذكر دليل إدارة الإيرادات لعام 2026 مثال عقد وعد بالبيع موثّق لدى الكاتب العدل وُقّع في 2023 وسُجّل في الطابو في 2025: العبرة بتاريخ التسجيل في 2025. وهناك استثناءات إذا استلمت المسكن قبل سند الطابو، مثل مساكن التعاونيات أو توكي (TOKİ): عندها قد يُعتمد تاريخ الاستلام الفعلي إذا أثبتته المستندات (محضر التسليم، فواتير الماء والكهرباء). وتُحسب السنوات الخمس بالأيام التقويمية.'],
            ['هل تتأثر رسوم الطابو بقاعدة السنوات الخمس؟', 'لا. رسوم الطابو (4% من السعر المصرّح به: 2% على البائع و2% على المشتري) رسوم معاملة تُدفع في كل بيع. ويمكن خصم حصة البائع كمصروف عندما يكون الربح خاضعاً للضريبة.'],
            ['هل أدفع ضريبة في بلدي أيضاً عند بيع عقار في تركيا؟', 'يتوقف ذلك على بلد إقامتك الضريبية لا على جواز سفرك. فالإمارات والكويت لا تفرضان ضريبة دخل على الأفراد، وقطر تفرض الضريبة على الدخل الناشئ فيها فقط. أما المقيم في بريطانيا فيدفع ضريبة أرباح رأسمالية بريطانية على بيته في تركيا حتى بعد السنوات الخمس التركية، مع خصم الضريبة المدفوعة في تركيا. اسأل مستشاراً ضريبياً في بلدك قبل تحديد موعد البيع.', ['/blog/ar/tax-on-selling-property-in-turkey-non-resident/', 'البيع لغير المقيم: إقرار الـ15 يوماً والضريبة في بلدك']],
            ['كم عملية بيع في السنة تجعلني تاجر عقارات؟', 'لا يحدد القانون التركي عدداً ثابتاً. ينظر دليل إدارة الإيرادات لعام 2026 إلى ثلاثة أمور: هل تبيع مراراً في السنة نفسها أو في سنوات متتالية، وهل تشتري وتبيع بقصد الربح أم لسد حاجة شخصية، وهل لديك تنظيم تجاري مثل مكتب أو موظفين أو قيد في السجل التجاري. فإذا عُدّت المبيعات نشاطاً تجارياً خضع الربح للضريبة بوصفه دخلاً تجارياً (ticari kazanç) لا وفق قواعد هذه الصفحة.'],
        ],
        'sources' => 'المصادر: البيانان العامان لإدارة الإيرادات (GİB) رقم 337 (لعام 2027) ورقم 332 (لعام 2026) للجداول والإعفاءات؛ دليل إدارة الإيرادات للدخول الأخرى (Diğer Kazanç ve İratlar، فبراير 2026) لمواعيد التصريح وتاريخ التملك؛ مؤشر Yİ-ÜFE من معهد الإحصاء التركي (TÜİK، أساس 2003=100). آخر تحديث: {upd}.',
        'ex_h' => 'مثال محسوب: البيع في 2026 قبل مرور خمس سنوات',
        'ex_p' => 'أرقام توضيحية وليست بيانات سوق: شقة اشتُريت في {d1} بمبلغ {buy} وبيعت في {d2} بمبلغ {sell}، دون تكاليف أخرى. وفق المؤشرات الرسمية ونسب 2026 تكون النتيجة:',
        'ex_ratio' => 'نسبة المؤشر', 'ex_noidx' => 'لولا تعديل التكلفة وفق التضخم لظهر للبيع نفسه ربح قدره {g} وضريبة تقارب {x}. لهذا يهم شهر الشراء الصحيح.',
        'ex_5y' => 'البيع في {d} أو بعده، أي بعد خمس سنوات من تاريخ الطابو، يجعل الضريبة صفراً.',
        'route_q' => 'تبحث عن ضريبة العقار السنوية (emlak vergisi) أو رسوم الطابو البالغة 4% عند الشراء؟',
        'route_a' => 'استخدم حاسبة ضريبة العقار ورسوم الطابو ←',
        'rel_h' => 'أدلة ذات صلة',
        'rel' => [['/blog/ar/sell-property-in-turkey-as-a-foreigner/', 'كيف تبيع عقارك في تركيا كأجنبي: الخطوات والأوراق والضرائب وتحويل الأموال'], ['/turkey-property-tax-calculator/ar/', 'تشتري عقاراً؟ حاسبة رسوم الطابو وضريبة العقار السنوية'], ['/blog/ar/tax-on-selling-property-in-turkey-non-resident/', 'ضريبة بيع العقار في تركيا لغير المقيم: إقرار الـ15 يوماً والدفع من الخارج'], ['/blog/ar/rental-income-tax-turkey-non-resident/', 'ضريبة دخل الإيجار في تركيا لغير المقيمين: إقرار مارس 2027 وأرقام 2027'], ['/blog/ar/sell-apartment-in-esenyurt-beylikduzu/', 'كيف تبيع شقة في إسنيورت أو بيليك دوزو في 2026'], ['/blog/ar/turkey-secure-payment-system-property-sales/', 'نظام الدفع الآمن لبيع العقارات في تركيا (من 1 ديسمبر 2026)']],
        'cta_h' => 'تفكر في البيع؟',
        'cta_p' => 'اعرف القيمة السوقية الحقيقية لعقارك قبل أن تقرر. تقييمنا المجاني يشمل أي مدينة في تركيا.',
        'cta_wa' => 'راسلنا عبر واتساب', 'wa_text' => 'مرحباً لاند إسطنبول، استخدمت حاسبة الضريبة وأرغب في استشارة حول بيع عقاري.',
        'js' => [
            'months' => ['يناير', 'فبراير', 'مارس', 'أبريل', 'مايو', 'يونيو', 'يوليو', 'أغسطس', 'سبتمبر', 'أكتوبر', 'نوفمبر', 'ديسمبر'],
            'enter_all' => 'أدخل التاريخين والسعرين.', 'order' => 'يجب أن يكون تاريخ البيع بعد تاريخ الشراء.', 'no_ppi' => 'لا يتوفر مؤشر أسعار لهذين التاريخين.',
            'held' => 'مدة التملك: {y} سنة و{m} شهر', 'held0' => 'مدة التملك: {m} شهر', 'free' => 'معفى من {d}',
            'r_gift' => 'العقار الموروث أو الموهوب لا تُفرض ضريبة على ربحه.', 'r_5' => 'مملوك 5 سنوات أو أكثر: الربح معفى.',
            'r_nogain' => 'لا ربح خاضع للضريبة بعد تعديل التضخم وخصم التكاليف.', 'r_below' => 'الربح أقل من إعفاء عام {y} البالغ {x}.',
            'not_pub' => 'نسب عام {y} لم تُنشر بعد؛ استُخدمت أرقام عام {b}.', 'ppi_fb' => 'مؤشر Yİ-ÜFE لشهر {m} لم يُنشر بعد؛ استُخدم آخر شهر متاح.',
            'bd_buy' => 'سعر الشراء', 'bd_sell' => 'سعر البيع', 'bd_ppi' => 'Yİ-ÜFE من {a} إلى {b}', 'bd_na' => ' (أقل من 10%: لا يُطبق)',
            'bd_idx' => 'تكلفة الشراء المعدّلة', 'bd_deed' => 'رسوم الطابو على البائع (2%)', 'bd_other' => 'تكاليف بيع أخرى',
            'bd_net' => 'صافي الربح', 'bd_ex' => 'الإعفاء السنوي ({y})', 'bd_base' => 'الوعاء الخاضع للضريبة', 'bd_on' => 'ضريبة على {s} بنسبة {r}%', 'bd_tax' => 'الضريبة المقدّرة',
            'eff' => 'النسبة الفعلية {p}% من صافي ربحك',
            'save' => 'إذا بعت في <b>{d}</b> أو بعده{w} تصبح هذه الضريبة <b>صفراً</b>: توفير يقارب <b>{x}</b>.',
            'wait1' => '', 'waitN' => '',
            'no_tax' => 'لا ضريبة', 'no_due' => 'لا ضريبة مستحقة.',
            'sum_h' => 'تقدير ضريبة أرباح بيع العقار', 'sum_buy' => 'الشراء', 'sum_sell' => 'البيع', 'sum_tax' => 'الضريبة المقدّرة',
            'sum_deed' => 'رسوم الطابو على البائع', 'sum_free' => 'معفى من', 'sum_gift' => ' (ميراث/هبة)',
        ],
    ];
    $ru = [
        'locale' => 'ru_RU', 'date_locale' => 'ru-RU', 'num_locale' => 'ru-RU', 'lang_name' => 'Русский',
        'title' => 'Калькулятор налога с продажи недвижимости в Турции 2027',
        'desc' => 'Бесплатный калькулятор 2027: налог с продажи недвижимости в Турции. Правило 5 лет, индексация по Yİ-ÜFE, льгота ₺190 000 и ставки 15–40%, всё в лирах.',
        'og_title' => 'Калькулятор налога с продажи недвижимости в Турции 2027',
        'og_desc' => 'Продаёте недвижимость в Турции? За 30 секунд узнайте, нужно ли платить налог, сколько и с какой даты продажа освобождается от налога.',
        'app' => 'Калькулятор налога с продажи недвижимости в Турции',
        'nav' => ['Главная', 'Услуги', 'Бесплатная оценка', 'Калькуляторы', 'Блог', 'Связаться'], 'nav_calc' => ['Калькулятор налога на недвижимость', 'Калькулятор налога с продажи'],
        'crumb_home' => 'Land Istanbul', 'crumb' => 'Налоговый калькулятор',
        'h1' => 'Калькулятор налога с продажи недвижимости в Турции 2027',
        'lead' => 'Продаёте квартиру, виллу или землю в Турции? За 30 секунд узнайте, нужно ли платить налог, сколько и с какой даты продажа освобождается от налога. Вводите цены в турецких лирах, как они указаны в тапу и договоре купли-продажи.',
        'badges' => ['Официальный метод GİB', 'Индекс Yİ-ÜFE: <b id="ppi-latest"></b>', 'Льгота 2027: <b>₺190 000</b>', 'Все суммы в турецких лирах'],
        'your_sale' => 'Ваша продажа', 'example' => 'Пример: замените цифры на свои', 'yours' => 'Ваши данные',
        'how' => 'Как вы получили объект?', 'bought' => 'Купил(а)', 'gift' => 'Наследство или дарение',
        'd1' => 'Дата покупки (по тапу)', 'd2' => 'Дата продажи', 'buy' => 'Цена покупки (₺)', 'sell' => 'Цена продажи (₺)',
        'fx_hint' => 'Платили в долларах или евро? Пересчитайте по курсу на ту дату (он указан в банковской справке об обмене валюты, DAB), а не по сегодняшнему курсу.',
        'more' => '+ Добавить вычитаемые расходы (необязательно)', 'exp' => 'Другие подтверждённые расходы на продажу (₺)',
        'exp_hint' => 'Комиссия агента, услуги нотариуса и юриста по сделке, улучшения по счетам. Сбор продавца за тапу (2%) учитывается автоматически.',
        'res_label' => 'Расчётный налог на прирост капитала', 'enter' => 'Введите свои данные.', 'rule5' => 'Правило 5 лет',
        'deed' => 'Сбор продавца за тапу (2%)', 'keep' => 'Остаётся вам после налога и сбора',
        'btn_val' => 'Бесплатная оценка', 'btn_send' => 'Отправить мне результат', 'btn_copy' => 'Скопировать', 'copied' => 'Скопировано',
        'lead_h' => 'Проверим этот расчёт',
        'lead_p' => 'Мы проверим ваши цифры, бесплатно оценим объект и подскажем, когда продавать выгоднее всего.',
        'ok' => 'Спасибо! Мы скоро свяжемся с вами.', 'err' => 'Произошла ошибка. Попробуйте ещё раз или напишите нам в WhatsApp.',
        'need' => 'Укажите имя и email или телефон.', 'sending' => 'Отправка…',
        'name' => 'Имя и фамилия', 'email' => 'Эл. почта', 'phone' => 'Телефон / WhatsApp', 'send' => 'Отправить',
        'privacy' => 'Ваши данные используются только для ответа на ваш запрос.',
        'show_calc' => 'Показать полный расчёт',
        'note' => 'Ориентировочный расчёт, не налоговая консультация. Окончательную сумму подтверждает налоговая инспекция или бухгалтер.',
        'how_h' => 'Как рассчитывается налог',
        'how_p' => 'Турция облагает налогом доход от продажи недвижимости, проданной в течение пяти лет после приобретения (Закон о подоходном налоге, повторная статья 80). Расчёт всегда ведётся в турецких лирах, а стоимость покупки индексируется с учётом инфляции:',
        'steps' => [
            ['Пересчёт в лиры на нужные даты', 'Цена покупки по курсу на дату покупки, цена продажи по курсу на дату продажи.'],
            ['Индексация стоимости покупки', 'Умножается на отношение индекса Yİ-ÜFE за месяц перед продажей к индексу за месяц перед покупкой, если рост составил 10% и более.'],
            ['Вычет расходов на продажу', 'Сбор продавца за тапу (2%) и другие подтверждённые расходы на сделку.'],
            ['Чистый доход', 'Цена продажи минус индексированная стоимость минус расходы. Ноль или меньше означает, что налога нет.'],
            ['Годовая льгота', '₺190 000 для продаж в 2027 году (₺150 000 в 2026-м), один раз в календарный год на все доходы от недвижимости.'],
            ['Прогрессивный налог', 'Шкала налога на доходы, не являющиеся заработной платой, за год продажи: от 15% до 40%.'],
        ],
        'rates_h' => 'Ставки 2027 года', 'th_gain' => 'Облагаемый доход, 2027 (₺)', 'th_rate' => 'Ставка', 'upto' => 'До', 'above' => 'Свыше',
        'tariff_src' => 'Шкала налога на доходы, не являющиеся заработной платой, на 2027 год (Общее сообщение № 337). Доход от продажи недвижимости не является зарплатой, поэтому более широкая зарплатная ступень 27% к нему не применяется.',
        'th_year' => 'Год продажи', 'th_ex' => 'Годовая льгота',
        'rules' => [
            ['5 лет = без налога', 'Если продать через пять лет или позже после даты в тапу, доход не облагается налогом независимо от суммы.'],
            ['Наследство или дарение', 'Недвижимость, полученная безвозмездно (по наследству или в дар), этим налогом не облагается, даже если продана в течение пяти лет.'],
            ['Когда декларировать', 'Резиденты декларируют облагаемый доход в марте следующего года после продажи и платят налог в марте и июле. Нерезиденты подают разовую декларацию в течение 15 дней после продажи.'],
        ],
        'faq_h' => 'Частые вопросы продавцов',
        'faq' => [
            ['Платят ли иностранцы налог при продаже недвижимости в Турции?', 'Да, если объект продан в течение 5 лет после приобретения и доход с учётом индексации превышает годовую льготу (₺190 000 для продаж в 2027 году, ₺150 000 — в 2026-м). Правила одинаковы для граждан Турции и иностранцев. Доход от объекта, которым владели 5 лет и дольше, а также от полученного по наследству или в дар, налогом не облагается.'],
            ['Я живу не в Турции. Когда и где декларировать доход?', 'Если вы не являетесь налоговым резидентом Турции, то, согласно руководству Налогового управления, облагаемый доход от продажи недвижимости декларируется разовой декларацией (münferit beyanname) в налоговой инспекции по месту нахождения объекта в течение 15 дней, и налог уплачивается в тот же срок. Резиденты (постоянное место жительства в Турции или непрерывное пребывание в стране более шести месяцев в календарном году) подают годовую декларацию в марте следующего года и платят в марте и июле. Если вы уже уехали из Турции, декларацию за вас может подать бухгалтер.'],
            ['Какие ставки действуют в 2027 году?', 'Доход от продажи недвижимости не является заработной платой, поэтому применяется шкала для таких доходов за год продажи. Для продажи в 2027 году: 15% до ₺240 000, 20% до ₺500 000, 27% до ₺1 270 000, 35% до ₺6 700 000 и 40% свыше. Для продажи в 2026 году: 15% до ₺190 000, 20% до ₺400 000, 27% до ₺1 000 000, 35% до ₺5 300 000 и 40% свыше.'],
            ['Я платил(а) в долларах или евро. Что вводить?', 'Введите обе цены в турецких лирах. Цену покупки пересчитайте по курсу на дату покупки (лучше всего взять курс из банковской справки об обмене валюты, DAB), а цену продажи по курсу на дату продажи. Пересчёт обеих сумм по сегодняшнему курсу даёт неверный результат.'],
            ['Как индексируется цена покупки?', 'Стоимость покупки умножается на отношение индекса цен производителей (Yİ-ÜFE) за месяц перед продажей к индексу за месяц перед покупкой, если рост составил не менее 10%.'],
            ['Я получил(а) гражданство с этим объектом. Можно продать через 3 года без налога?', 'Трёхлетний запрет на продажу для гражданства и пятилетнее налоговое правило не связаны. Продавать на 3–5 году можно, но индексированный доход сверх льготы облагается налогом. Сравните в калькуляторе продажу сейчас и после пятилетней даты.'],
            ['Я купил(а) квартиру на этапе строительства. С какой даты считаются 5 лет?', 'С даты регистрации объекта на ваше имя в земельном кадастре (тапу), а не с даты договора. В руководстве Налогового управления за 2026 год приводится пример: нотариальный договор обещания продажи подписан в 2023 году, регистрация в тапу — в 2025-м; учитывается дата регистрации в 2025 году. Исключения возможны, если жильё передано вам до получения тапу, например в кооперативах или домах TOKİ: тогда может учитываться дата фактической передачи, если она подтверждена документами (акт приёма-передачи, счета за коммунальные услуги). Пять лет считаются в календарных днях.'],
            ['Зависит ли сбор за тапу от правила 5 лет?', 'Нет. Сбор за тапу (4% от заявленной цены: 2% платит продавец и 2% покупатель) уплачивается при каждой сделке. Долю продавца можно вычесть как расход, если доход облагается налогом.'],
        ],
        'sources' => 'Источники: Общие сообщения Налогового управления Турции (GİB) № 337 (2027 год) и № 332 (2026 год) — шкалы и льготы; руководство GİB по прочим доходам (Diğer Kazanç ve İratlar, февраль 2026) — сроки декларирования и дата приобретения; индекс Yİ-ÜFE Турецкого статистического института (TÜİK, 2003=100). Обновлено: {upd}.',
        'ex_h' => 'Пример расчёта: продажа в 2026 году до истечения пяти лет',
        'ex_p' => 'Условные цифры, не рыночные данные: квартира куплена {d1} за {buy} и продана {d2} за {sell}, других расходов нет. По официальным индексам и ставкам 2026 года получается:',
        'ex_ratio' => 'Коэффициент индексации', 'ex_noidx' => 'Без индексации на инфляцию та же сделка дала бы доход {g} и налог около {x}. Поэтому так важен правильный месяц покупки.',
        'ex_5y' => 'Продажа {d} или позже, то есть через пять лет после даты в тапу, обнулила бы налог.',
        'gen_months' => ['января', 'февраля', 'марта', 'апреля', 'мая', 'июня', 'июля', 'августа', 'сентября', 'октября', 'ноября', 'декабря'],
        'route_q' => 'Ищете ежегодный налог на недвижимость (emlak vergisi) или сбор за тапу 4% при покупке?',
        'route_a' => 'Откройте калькулятор налога на недвижимость и сбора за тапу →',
        'rel_h' => 'Полезные материалы',
        'rel' => [['/blog/ru/sell-property-in-turkey-as-a-foreigner/', 'Как продать недвижимость в Турции иностранцу: шаги, документы, налоги и вывод денег'], ['/turkey-property-tax-calculator/ru/', 'Покупаете недвижимость? Калькулятор сбора за тапу и ежегодного налога на недвижимость'], ['/blog/ru/tax-on-selling-property-in-turkey-non-resident/', 'Налог при продаже недвижимости в Турции нерезидентом: декларация за 15 дней и оплата из-за рубежа'], ['/blog/ru/rental-income-tax-turkey-non-resident/', 'Налог на аренду в Турции для нерезидентов: декларация в марте 2027 года'], ['/blog/ru/sell-apartment-in-esenyurt-beylikduzu/', 'Как продать квартиру в Эсеньюрте или Бейликдюзю в 2026 году'], ['/blog/ru/turkey-secure-payment-system-property-sales/', 'Система безопасных платежей при продаже недвижимости в Турции (с 1 декабря 2026 года)']],
        'cta_h' => 'Думаете о продаже?',
        'cta_p' => 'Узнайте реальную рыночную стоимость объекта до принятия решения. Бесплатно оцениваем недвижимость в любом городе Турции.',
        'cta_wa' => 'Написать в WhatsApp', 'wa_text' => 'Здравствуйте, Land Istanbul! Я воспользовался(ась) налоговым калькулятором и хочу получить консультацию по продаже.',
        'js' => [
            'months' => ['январь', 'февраль', 'март', 'апрель', 'май', 'июнь', 'июль', 'август', 'сентябрь', 'октябрь', 'ноябрь', 'декабрь'],
            'enter_all' => 'Введите даты и обе цены.', 'order' => 'Дата продажи должна быть позже даты покупки.', 'no_ppi' => 'Нет индекса цен для этих дат.',
            'held' => 'Владение: {y} г. {m} мес.', 'held0' => 'Владение: {m} мес.', 'free' => 'Без налога с {d}',
            'r_gift' => 'Доход от унаследованной или подаренной недвижимости налогом не облагается.', 'r_5' => 'Владение 5 лет и более: доход освобождён от налога.',
            'r_nogain' => 'После индексации и вычета расходов облагаемого дохода нет.', 'r_below' => 'Доход ниже льготы {y} года ({x}).',
            'not_pub' => 'Ставки на {y} год ещё не опубликованы; использованы данные {b} года.', 'ppi_fb' => 'Индекс Yİ-ÜFE за {m} ещё не опубликован; использован последний доступный месяц.',
            'bd_buy' => 'Цена покупки', 'bd_sell' => 'Цена продажи', 'bd_ppi' => 'Yİ-ÜFE: {a} → {b}', 'bd_na' => ' (меньше 10%: не применяется)',
            'bd_idx' => 'Индексированная стоимость покупки', 'bd_deed' => 'Сбор продавца за тапу (2%)', 'bd_other' => 'Другие расходы на продажу',
            'bd_net' => 'Чистый доход', 'bd_ex' => 'Годовая льгота ({y})', 'bd_base' => 'Налоговая база', 'bd_on' => 'Налог с {s} по ставке {r}%', 'bd_tax' => 'Расчётный налог',
            'eff' => 'Эффективная ставка {p}% от чистого дохода',
            'save' => 'Если продать <b>{d}</b> или позже{w}, налог будет <b>нулевым</b>: экономия около <b>{x}</b>.',
            'wait1' => ' (через {n} мес.)', 'waitN' => ' (через {n} мес.)',
            'no_tax' => 'Налога нет', 'no_due' => 'Налог не начисляется.',
            'sum_h' => 'Расчёт налога с продажи недвижимости', 'sum_buy' => 'Покупка', 'sum_sell' => 'Продажа', 'sum_tax' => 'Расчётный налог',
            'sum_deed' => 'Сбор продавца за тапу', 'sum_free' => 'Без налога с', 'sum_gift' => ' (наследство/дарение)',
        ],
    ];
    $all = ['en' => $en, 'ar' => $ar, 'ru' => $ru];
    return $all[$lang] ?? $en;
}

function tc_num($n, $lang) {
    return $lang === 'ru' ? number_format($n, 0, ',', ' ') : number_format($n, 0, '.', ',');
}

/** Tax on a base under a progressive tariff [[upper, rate], ...]. */
function tc_progressive($base, array $br) {
    $tax = 0; $lower = 0;
    foreach ($br as $b) {
        $top = $b[0] === null ? INF : $b[0];
        if ($base <= $lower) break;
        $tax += (min($base, $top) - $lower) * $b[1];
        $lower = $top;
    }
    return $tax;
}

/** Worked example (same method as the JS calculator), computed from data/tax-data.json. */
function tc_example(array $data, $d1 = '2023-03-15', $d2 = '2026-11-16', $buy = 4750000, $sell = 16000000, $deedRate = 0.02) {
    $pm = function ($d) { return date('Y-m', strtotime(substr($d, 0, 7) . '-01 -1 month')); };
    $k1 = $pm($d1); $k2 = $pm($d2); $y = (int)substr($d2, 0, 4);
    if (!isset($data['yiufe'][$k1], $data['yiufe'][$k2], $data['brackets'][$y], $data['exemptions'][$y])) return null;
    $ratio = $data['yiufe'][$k2] / $data['yiufe'][$k1];
    $adj = $ratio - 1 >= 0.10 ? $buy * $ratio : $buy;
    $deed = $sell * $deedRate;
    $net = $sell - $adj - $deed;
    $ex = $data['exemptions'][$y];
    $base = max(0, $net - $ex);
    $raw = $sell - $buy - $deed;
    return ['d1' => $d1, 'd2' => $d2, 'buy' => $buy, 'sell' => $sell, 'k1' => $k1, 'k2' => $k2, 'year' => $y, 'ratio' => $ratio, 'adj' => $adj,
        'deed' => $deed, 'net' => $net, 'ex' => $ex, 'base' => $base, 'tax' => tc_progressive($base, $data['brackets'][$y]),
        'raw' => $raw, 'raw_tax' => tc_progressive(max(0, $raw - $ex), $data['brackets'][$y]), 'free' => (string)((int)substr($d1, 0, 4) + 5) . substr($d1, 4)];
}

function tc_date($ymd, $t) {
    $p = explode('-', $ymd);
    $m = $t['gen_months'] ?? $t['js']['months'];
    return (int)$p[2] . ' ' . $m[(int)$p[1] - 1] . ' ' . $p[0];
}

function build_taxcalc_page_html($lang, array $data) {
    $t = tc_t($lang);
    $h = function ($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); };
    $url = tc_url($lang);
    $rtl = $lang === 'ar';
    $val = tc_loc('/free-property-valuation/', $lang);
    $blog = tc_loc('/blog/', $lang);
    $wa = 'https://wa.me/905468916349?text=' . rawurlencode($t['wa_text']);
    $sub = ['data' => ['yiufe' => $data['yiufe'], 'exemptions' => $data['exemptions'], 'brackets' => $data['brackets'], 'updated' => $data['updated']]];

    $faqSchema = [];
    foreach ($t['faq'] as $f) $faqSchema[] = ['@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]]];
    $schema = ['@context' => 'https://schema.org', '@graph' => [
        ['@type' => 'WebApplication', 'name' => $t['app'], 'url' => $url, 'applicationCategory' => 'FinanceApplication', 'operatingSystem' => 'All',
         'isAccessibleForFree' => true, 'inLanguage' => $lang, 'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'TRY'],
         'publisher' => ['@type' => 'RealEstateAgent', 'name' => 'Land Istanbul', 'url' => 'https://landistanbul.com/', 'logo' => 'https://landistanbul.com/logo.png']],
        ['@type' => 'BreadcrumbList', 'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => $t['crumb_home'], 'item' => 'https://landistanbul.com/'],
            ['@type' => 'ListItem', 'position' => 2, 'name' => $t['crumb'], 'item' => $url]]],
        ['@type' => 'FAQPage', 'mainEntity' => $faqSchema],
    ]];
    $J = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG;

    $o = '<!doctype html>' . "\n" . '<html lang="' . $lang . '"' . ($rtl ? ' dir="rtl"' : '') . '>' . "\n<head>\n";
    $o .= '<script async src="https://www.googletagmanager.com/gtag/js?id=G-168L11FS04"></script>' . "\n";
    $o .= "<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','G-168L11FS04');</script>\n";
    $o .= '<meta charset="UTF-8" />' . "\n" . '<meta name="viewport" content="width=device-width, initial-scale=1.0" />' . "\n";
    $o .= '<title>' . $h($t['title']) . "</title>\n";
    $o .= '<meta name="description" content="' . $h($t['desc']) . '" />' . "\n";
    $o .= '<link rel="canonical" href="' . $url . '" />' . "\n";
    foreach (['en', 'ar', 'ru'] as $l) $o .= '<link rel="alternate" hreflang="' . $l . '" href="' . tc_url($l) . '" />' . "\n";
    $o .= '<link rel="alternate" hreflang="x-default" href="' . tc_url('en') . '" />' . "\n";
    $o .= '<meta name="robots" content="index, follow, max-image-preview:large" />' . "\n";
    $o .= '<link rel="icon" href="/favicon.ico" sizes="any"><link rel="icon" type="image/png" sizes="32x32" href="/favicon-32.png"><link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">' . "\n";
    $o .= '<meta property="og:type" content="website" /><meta property="og:site_name" content="Land Istanbul" />' . "\n";
    $o .= '<meta property="og:title" content="' . $h($t['og_title']) . '" /><meta property="og:description" content="' . $h($t['og_desc']) . '" />' . "\n";
    $o .= '<meta property="og:url" content="' . $url . '" /><meta property="og:image" content="https://landistanbul.com/og-image.png" /><meta property="og:locale" content="' . $t['locale'] . '" />' . "\n";
    $o .= '<meta name="twitter:card" content="summary_large_image" />' . "\n";
    $o .= '<script type="application/ld+json">' . json_encode($schema, $J) . "</script>\n";
    $o .= li_fonts_head($lang);
    $o .= '<link rel="stylesheet" href="' . tc_asset('site-boost.css') . '">' . "\n<style>" . tc_css() . (!empty($t['tbl']) ? tc_rt_css() : '') . "</style>\n</head>\n<body>\n";

    // navigation
    // Owner's roadmap (20 Dec 2026): a "Calculators" menu with both calculators, each under its own name.
    $calc = [[tc_loc('/turkey-property-tax-calculator/', $lang), $t['nav_calc'][0], ''], [tc_path($lang), $t['nav_calc'][1], 'active']];
    $links = [['/', $t['nav'][0], ''], ['/#services', $t['nav'][1], ''], [$val, $t['nav'][2], 'nav-val'], ['', $t['nav'][3], '', $calc], [$blog, $t['nav'][4], ''], ['/#contact', $t['nav'][5], 'nav-btn']];
    $o .= '<div id="mobile-menu">';
    foreach ($links as $l) foreach (isset($l[3]) ? $l[3] : [$l] as $m) $o .= '<a href="' . $h($m[0]) . '">' . $h($m[1]) . '</a>';
    $o .= "</div>\n<nav class=\"top\"><a class=\"logo\" href=\"/\" aria-label=\"Land Istanbul by Math Investment\">" . tc_logo() . "</a><div class=\"nav-links\">";
    foreach ($links as $l) {
        if (isset($l[3])) {
            $o .= '<span class="li-dd"><span class="li-dd-top" tabindex="0" aria-haspopup="true">' . $h($l[1]) . '</span><span class="li-dd-menu">';
            foreach ($l[3] as $m) $o .= '<a href="' . $h($m[0]) . '"' . ($m[2] ? ' class="' . $m[2] . '"' : '') . '>' . $h($m[1]) . '</a>';
            $o .= '</span></span>';
            continue;
        }
        $o .= '<a href="' . $h($l[0]) . '"' . ($l[2] ? ' class="' . $l[2] . '"' : '') . '>' . $h($l[1]) . '</a>';
    }
    $o .= "</div><button class=\"menu-toggle\" onclick=\"document.getElementById('mobile-menu').classList.toggle('open')\" aria-label=\"Menu\"><span></span><span></span><span></span></button></nav>\n";

    // hero
    $o .= '<header class="hero"><div class="wrap"><div class="top-row"><div class="crumbs"><a href="/">' . $h($t['crumb_home']) . '</a> / ' . $h($t['crumb']) . '</div><div class="langs">';
    foreach (['en', 'ar', 'ru'] as $l) {
        $name = tc_t($l)['lang_name'];
        $o .= $l === $lang ? '<span>' . $h($name) . '</span>' : '<a href="' . tc_path($l) . '" hreflang="' . $l . '">' . $h($name) . '</a>';
    }
    $o .= '</div></div><h1>' . $h($t['h1']) . '</h1>';
    if (!empty($t['short'])) $o .= '<section class="tc-short" aria-label="' . $h($t['short_h']) . '"><p class="tc-short-h">' . $h($t['short_h']) . '</p><p>' . $t['short'] . '</p></section>';
    $o .= '<p class="lead">' . $h($t['lead']) . '</p>';
    $o .= '<p class="route">' . $h($t['route_q']) . ' <a href="' . tc_loc('/turkey-property-tax-calculator/', $lang) . '">' . $h($t['route_a']) . '</a></p><div class="badges">';
    foreach ($t['badges'] as $b) $o .= '<span class="badge">' . $b . '</span>';
    $o .= "</div></div></header>\n";

    // calculator
    $o .= '<section class="calc" id="calculator"><div class="wrap calc-grid"><div class="panel">';
    $o .= '<div class="panel-h"><h2>' . $h($t['your_sale']) . '</h2><small id="example-flag">' . $h($t['example']) . '</small></div><div class="form">';
    $o .= '<div class="fgroup"><span class="lbl">' . $h($t['how']) . '</span><div class="seg" role="group"><button type="button" class="on" data-acq="buy">' . $h($t['bought']) . '</button><button type="button" data-acq="gift">' . $h($t['gift']) . '</button></div></div>';
    $o .= '<div class="row2"><div class="fgroup"><label for="d1">' . $h($t['d1']) . '</label><input type="date" id="d1"></div><div class="fgroup"><label for="d2">' . $h($t['d2']) . '</label><input type="date" id="d2"></div></div>';
    $o .= '<div class="fgroup"><label for="buy">' . $h($t['buy']) . '</label><div class="money"><span>₺</span><input id="buy" dir="ltr" inputmode="numeric" autocomplete="off"></div></div>';
    $o .= '<div class="fgroup"><label for="sell">' . $h($t['sell']) . '</label><div class="money"><span>₺</span><input id="sell" dir="ltr" inputmode="numeric" autocomplete="off"></div><div class="hint">' . $h($t['fx_hint']) . '</div></div>';
    $o .= '<details class="more"><summary>' . $h($t['more']) . '</summary><div class="fgroup"><label for="exp">' . $h($t['exp']) . '</label><div class="money"><span>₺</span><input id="exp" dir="ltr" inputmode="numeric" autocomplete="off" value="0"></div><div class="hint">' . $h($t['exp_hint']) . '</div></div></details>';
    $o .= '</div></div>';

    $o .= '<div class="panel result" aria-live="polite"><div class="res-top"><div class="res-label">' . $h($t['res_label']) . '</div><div class="res-big" id="res-big">—</div><div class="res-sub" id="res-sub">' . $h($t['enter']) . '</div></div>';
    $o .= '<div class="hold"><div class="res-label">' . $h($t['rule5']) . '</div><div class="bar" id="bar"><i id="bar-fill" style="width:0"></i></div><div class="bar-legend"><span id="held">—</span><span id="free-date">—</span></div><div class="save" id="save" hidden></div></div>';
    $o .= '<div class="net"><div><span>' . $h($t['deed']) . '</span><strong id="deed">—</strong></div><div><span>' . $h($t['keep']) . '</span><strong id="keep">—</strong></div></div>';
    $o .= '<div class="res-actions"><a class="btn btn-red" href="' . $val . '" data-track="calc_valuation">' . $h($t['btn_val']) . '</a><button class="btn btn-line" type="button" id="send-btn">' . $h($t['btn_send']) . '</button><button class="btn btn-line" type="button" id="copy-btn">' . $h($t['btn_copy']) . '</button></div>';
    $o .= '<div class="lead-box" id="lead-box"><h3>' . $h($t['lead_h']) . '</h3><p>' . $h($t['lead_p']) . '</p>';
    $o .= '<form class="li-lead-form" method="post" action="/mail.php" novalidate data-ok="' . $h($t['ok']) . '" data-err="' . $h($t['err']) . '" data-need="' . $h($t['need']) . '" data-sending="' . $h($t['sending']) . '">';
    $o .= '<input type="hidden" name="source" value="' . $url . '"><input type="hidden" name="lang" value="' . $lang . '"><input type="hidden" name="interest" value="Selling my property in Turkey"><input type="hidden" name="p_calculation" id="p-calc" value="">';
    $o .= '<div class="li-hp" aria-hidden="true"><input type="text" name="website" tabindex="-1" autocomplete="off"></div>';
    $o .= '<input type="text" name="name" placeholder="' . $h($t['name']) . '" aria-label="' . $h($t['name']) . '" autocomplete="name">';
    $o .= '<div class="row2"><input type="email" name="email" dir="ltr" placeholder="' . $h($t['email']) . '" aria-label="' . $h($t['email']) . '" autocomplete="email"><input type="tel" name="phone" dir="ltr" placeholder="' . $h($t['phone']) . '" aria-label="' . $h($t['phone']) . '" autocomplete="tel"></div>';
    $o .= '<button type="submit" class="li-submit">' . $h($t['send']) . '</button><p class="li-status" role="status"></p><p class="li-privacy">' . $h($t['privacy']) . '</p></form></div>';
    $o .= '<details class="breakdown"><summary>' . $h($t['show_calc']) . '</summary><div id="bd"></div></details><p class="note" id="note">' . $h($t['note']) . '</p></div>';
    $o .= "</div></section>\n";

    // the rules in one table (EN/AR; the RU page has no 'tbl' strings and stays as it was)
    if (!empty($t['tbl'])) {
        $srcUrl = [
            'gib' => 'https://intvrg.gib.gov.tr/hazirbeyan/assets/pdf/DUYURU_UNIVERSAL_2026_Diger_Kazanc_ve_Iratlar_2026.pdf',
            'bro' => 'https://intvrg.gib.gov.tr/hazirbeyan/assets/pdf/gayrimenkulEldenCikarilmasiBrosuru2025.pdf',
            '332' => 'https://www.alomaliye.com/2025/12/31/gelir-vergisi-genel-tebligi-seri-no-332-gvk-332/',
            '337' => 'https://www.mevzuatinyeri.com/2027-gelir-vergisi-dilimleri-belli-oldu',
        ];
        $o .= '<section class="band alt rt" id="rules"><div class="wrap"><h2>' . $h($t['tbl_h']) . '</h2><p>' . $h($t['tbl_p']) . '</p>';
        $o .= '<div class="rt-wrap"><table><thead><tr><th>' . $h($t['tbl_cols'][0]) . '</th><th>' . $h($t['tbl_cols'][1]) . '</th><th>' . $h($t['tbl_cols'][2]) . '</th></tr></thead><tbody>';
        foreach ($t['tbl'] as $r) {
            $src = [];
            foreach ($r[2] as $k) $src[] = '<a href="' . $h($srcUrl[$k]) . '" target="_blank" rel="noopener">' . $h($t['tbl_src'][$k]) . '</a>';
            $o .= '<tr><th scope="row">' . $h($r[0]) . '</th><td>' . $h($r[1]) . '</td><td class="rt-src">' . implode('<br>', $src) . '</td></tr>';
        }
        $o .= "</tbody></table></div></div></section>\n";
    }

    // who pays what, and when the five years start (EN/AR)
    if (!empty($t['who'])) {
        $src = [
            '337' => 'https://www.mevzuatinyeri.com/2027-gelir-vergisi-dilimleri-belli-oldu',
            'gib' => 'https://intvrg.gib.gov.tr/hazirbeyan/assets/pdf/DUYURU_UNIVERSAL_2026_Diger_Kazanc_ve_Iratlar_2026.pdf',
            'tkgm' => 'https://www.tkgm.gov.tr/sites/default/files/2025-12/2026%20tarife%20ctv.pdf',
            'a20' => 'https://batman.ticaret.gov.tr/data/695f60d413b8762ee8546a60/0f14a0ca0a802fd4976db06108eca4da.pdf',
            'sps' => 'https://ticaret.gov.tr/data/6b0d5ba6269de175dcc61f7f/Tasinmaz_Guvenli_Odeme_Sistemi_Rehberi.pdf',
        ];
        $head = function ($cols) use ($h) { return '<div class="rt-wrap"><table><thead><tr><th>' . implode('</th><th>', array_map($h, $cols)) . '</th></tr></thead><tbody>'; };
        $o .= '<section class="band rt rt4" id="who-pays"><div class="wrap"><h2>' . $h($t['who_h']) . '</h2><p>' . $h($t['who_p']) . '</p>' . $head($t['who_cols']);
        foreach ($t['who'] as $r) {
            $own = $r[3][0] === '/';
            $o .= '<tr><th scope="row">' . $h($r[0]) . '</th><td data-l="' . $h($t['who_cols'][1]) . '">' . $h($r[1]) . '</td><td data-l="' . $h($t['who_cols'][2]) . '">' . $h($r[2]) . '</td><td class="rt-src"><a href="' . $h($own ? $r[3] : $src[$r[3]]) . '"' . ($own ? '' : ' target="_blank" rel="noopener"') . '>' . $h($r[4]) . '</a></td></tr>';
        }
        $o .= "</tbody></table></div></div></section>\n";
        $o .= '<section class="band alt rt" id="five-years"><div class="wrap"><h2>' . $h($t['st_h']) . '</h2><p>' . $h($t['st_p']) . '</p>' . $head($t['st_cols']);
        foreach ($t['st'] as $r) $o .= '<tr><th scope="row">' . $h($r[0]) . '</th><td data-l="' . $h($t['st_cols'][1]) . '">' . $h($r[1]) . '</td><td data-l="' . $h($t['st_cols'][2]) . '">' . $h($r[2]) . '</td></tr>';
        $o .= '</tbody></table></div><p class="rt-note">' . $h($t['st_note']) . '</p><p class="src"><a href="' . $h($src['gib']) . '" target="_blank" rel="noopener">' . $h($t['st_src']) . "</a></p></div></section>\n";
    }

    // how it works
    $o .= '<section class="band"><div class="wrap"><h2>' . $h($t['how_h']) . '</h2><p>' . $h($t['how_p']) . '</p><ol class="steps">';
    foreach ($t['steps'] as $s) $o .= '<li><b>' . $h($s[0]) . '</b>' . $h($s[1]) . '</li>';
    $o .= "</ol></div></section>\n";

    // worked example (static, crawlable; same method as the calculator)
    $ex = tc_example($data);
    if ($ex) {
        $m = function ($v) use ($lang) { return '₺' . tc_num(round($v), $lang); };
        $mn = function ($k) use ($t) { $p = explode('-', $k); return $t['js']['months'][(int)$p[1] - 1] . ' ' . $p[0]; };
        $J2 = $t['js'];
        $rows = [
            [$J2['bd_buy'], $m($ex['buy'])],
            [str_replace(['{a}', '{b}'], [$mn($ex['k1']), $mn($ex['k2'])], $J2['bd_ppi']), number_format($ex['ratio'], 4, $lang === 'ru' ? ',' : '.', '')],
            [$J2['bd_idx'], $m($ex['adj'])],
            [$J2['bd_sell'], $m($ex['sell'])],
            [$J2['bd_deed'], '−' . $m($ex['deed'])],
            [$J2['bd_net'], $m($ex['net'])],
            [str_replace('{y}', $ex['year'], $J2['bd_ex']), '−' . $m($ex['ex'])],
            [$J2['bd_base'], $m($ex['base'])],
        ];
        $o .= '<section class="band alt ex" id="example"><div class="wrap"><h2>' . $h($t['ex_h']) . '</h2><p>'
            . str_replace(['{d1}', '{buy}', '{d2}', '{sell}'], ['<bdi>' . $h(tc_date($ex['d1'], $t)) . '</bdi>', '<bdi>' . $m($ex['buy']) . '</bdi>', '<bdi>' . $h(tc_date($ex['d2'], $t)) . '</bdi>', '<bdi>' . $m($ex['sell']) . '</bdi>'], $h($t['ex_p'])) . '</p>';
        $o .= '<div class="ex-table"><table><tbody>';
        foreach ($rows as $r) $o .= '<tr><td>' . $h($r[0]) . '</td><td class="n" dir="ltr">' . $h($r[1]) . '</td></tr>';
        $o .= '<tr class="total"><td>' . $h($J2['bd_tax']) . '</td><td class="n" dir="ltr">' . $h($m($ex['tax'])) . '</td></tr></tbody></table></div>';
        $o .= '<p>' . str_replace(['{g}', '{x}'], ['<bdi>' . $m($ex['raw']) . '</bdi>', '<bdi>' . $m($ex['raw_tax']) . '</bdi>'], $h($t['ex_noidx'])) . '</p>';
        $o .= '<p><strong>' . str_replace('{d}', '<bdi>' . $h(tc_date($ex['free'], $t)) . '</bdi>', $h($t['ex_5y'])) . '</strong></p>';
        // more sales side by side (EN/AR), same function, rates of the year of sale
        if (!empty($t['mx'])) {
            $cases = [
                'loss' => tc_example($data, '2024-03-20', '2026-11-16', 6000000, 9000000),
                'quick' => tc_example($data, '2026-07-15', '2026-11-16', 6000000, 7000000),
                'held' => ['d1' => '2020-06-10', 'd2' => '2026-11-16', 'buy' => 900000, 'sell' => 9000000, 'adj' => null, 'base' => 0, 'tax' => 0],
                'gib' => tc_example($data, '2022-09-12', '2025-04-21', 3000000, 15000000, 0),
            ];
            $c = $t['mx_cols'];
            $o .= '<h3 class="mx-h">' . $h($t['mx_h']) . '</h3><p>' . $h($t['mx_p']) . '</p><div class="rt rt-num"><div class="rt-wrap"><table><thead><tr><th>' . implode('</th><th>', array_map($h, $c)) . '</th></tr></thead><tbody>';
            foreach ($cases as $k => $x) {
                if (!$x) continue;
                $o .= '<tr><th scope="row">' . $h($t['mx'][$k][0]) . '<small>' . $h($t['mx'][$k][1]) . '</small></th>'
                    . '<td data-l="' . $h($c[1]) . '"><bdi>' . $h(tc_date($x['d1'], $t)) . '</bdi>, <bdi>' . $m($x['buy']) . '</bdi></td><td data-l="' . $h($c[2]) . '"><bdi>' . $h(tc_date($x['d2'], $t)) . '</bdi>, <bdi>' . $m($x['sell']) . '</bdi></td>'
                    . '<td data-l="' . $h($c[3]) . '">' . ($x['adj'] === null ? $h($t['mx_na']) : '<bdi>' . $m($x['adj']) . '</bdi>') . '</td><td data-l="' . $h($c[4]) . '"><bdi>' . $m($x['base']) . '</bdi></td><td data-l="' . $h($c[5]) . '"><strong><bdi>' . $m($x['tax']) . '</bdi></strong></td></tr>';
            }
            $o .= '</tbody></table></div></div>';
        }
        $o .= "</div></section>\n";
    }

    // rates
    $br = $data['brackets']['2027']; // year shown in rates_h / th_gain; change both every January
    $o .= '<section class="band"><div class="wrap"><h2>' . $h($t['rates_h']) . '</h2><div class="tables"><div><table><thead><tr><th>' . $h($t['th_gain']) . '</th><th>' . $h($t['th_rate']) . '</th></tr></thead><tbody>';
    $lower = 0;
    foreach ($br as $i => $b) {
        if ($i === 0) $label = $t['upto'] . ' ' . tc_num($b[0], $lang);
        elseif ($b[0] === null) $label = $t['above'] . ' ' . tc_num($lower, $lang);
        else $label = tc_num($lower + 1, $lang) . ' – ' . tc_num($b[0], $lang);
        $o .= '<tr><td><bdi>' . $h($label) . '</bdi></td><td class="n">' . round($b[1] * 100) . '%</td></tr>';
        if ($b[0] !== null) $lower = $b[0];
    }
    $o .= '</tbody></table><p class="src">' . $h($t['tariff_src']) . '</p></div><div><table><thead><tr><th>' . $h($t['th_year']) . '</th><th>' . $h($t['th_ex']) . '</th></tr></thead><tbody>';
    $years = array_keys($data['exemptions']);
    rsort($years);
    foreach (array_slice($years, 0, 5) as $y) $o .= '<tr><td>' . $y . '</td><td class="n" dir="ltr">₺' . tc_num($data['exemptions'][$y], $lang) . '</td></tr>';
    $o .= '</tbody></table></div></div><div class="rules">';
    foreach ($t['rules'] as $r) $o .= '<div class="rule"><h3>' . $h($r[0]) . '</h3><p>' . $h($r[1]) . '</p></div>';
    $o .= "</div></div></section>\n";

    // faq
    $o .= '<section class="band alt faq"><div class="wrap"><h2>' . $h($t['faq_h']) . '</h2>';
    foreach ($t['faq'] as $f) $o .= '<details><summary>' . $h($f[0]) . '</summary><p>' . $h($f[1]) . '</p>' . (isset($f[2]) ? '<p><a href="' . $h($f[2][0]) . '">' . $h($f[2][1]) . '</a></p>' : '') . '</details>';
    $o .= '<p class="src">' . str_replace('{upd}', '<span id="upd"></span>', $h($t['sources'])) . '</p>';
    $o .= '<div class="related"><h3>' . $h($t['rel_h']) . '</h3><ul>';
    foreach ($t['rel'] as $r) $o .= '<li><a href="' . $h($r[0]) . '">' . $h($r[1]) . '</a></li>';
    $o .= "</ul></div></div></section>\n";

    // cta
    $o .= '<section class="cta"><h2>' . $h($t['cta_h']) . '</h2><p>' . $h($t['cta_p']) . '</p><div class="btns"><a class="btn btn-red" href="' . $val . '">' . $h($t['btn_val']) . '</a><a class="btn btn-line btn-ghost" href="' . $h($wa) . '" target="_blank" rel="noopener" data-track="whatsapp">' . $h($t['cta_wa']) . "</a></div></section>\n";
    $o .= tc_trust($lang) . '<footer><a class="logo" href="/" aria-label="Land Istanbul by Math Investment">' . tc_logo() . '</a>' . tc_footer_line() . '</footer>' . "\n";

    $cfg = $sub + ['t' => $t['js'], 'dateLocale' => $t['date_locale'], 'numLocale' => $t['num_locale'], 'yours' => $t['yours'], 'copy' => $t['btn_copy'], 'copied' => $t['copied']];
    $o .= '<script>var TC=' . json_encode($cfg, $J) . ";</script>\n<script>" . tc_js() . "</script>\n";
    $o .= '<script src="' . tc_asset('blog-lead.js') . '" defer></script>' . "\n" . '<script src="' . tc_asset('site-boost.js') . '" defer></script>' . "\n</body>\n</html>\n";
    return $o;
}

function write_taxcalc_pages($site, array $data) {
    $n = 0;
    foreach (['en', 'ar', 'ru'] as $lang) {
        $dir = $site . '/tax-calculator' . ($lang === 'en' ? '' : '/' . $lang);
        if (!is_dir($dir)) mkdir($dir, 0755, true);
        $file = $dir . '/index.html';
        $html = build_taxcalc_page_html($lang, $data);
        if (!file_exists($file) || md5_file($file) !== md5($html)) {
            $tmp = $file . '.tmp';
            file_put_contents($tmp, $html);
            rename($tmp, $file);
            $n++;
        }
    }
    return $n;
}

function tc_rt_css() {
    return '.rt-wrap{margin-top:14px}.rt table{font-size:.95rem}.rt tbody th{background:#fff;color:var(--ink);font-size:.95rem;letter-spacing:0;text-transform:none;font-weight:700;vertical-align:top;width:24%}.rt td{vertical-align:top}.rt td.rt-src{width:24%;font-size:.82rem;line-height:1.45}.rt td.rt-src a{color:var(--fourth)}@media(max-width:700px){.rt thead{display:none}.rt tr{display:block;border-bottom:1px solid #e3e3e3;background:#fff}.rt tbody th,.rt td,.rt td.rt-src{display:block;width:auto;border:0;padding:4px 14px}.rt tbody th{padding-top:14px}.rt td.rt-src{padding-bottom:14px}.rt td[data-l]::before{content:attr(data-l) ": ";font-weight:700;color:#666}.rt td:last-child{padding-bottom:14px}}'
        . '.tc-short{background:#fff;border-inline-start:4px solid var(--third);padding:18px 22px;margin-top:18px;max-width:860px}.tc-short p{font-size:1.1rem;line-height:1.55;color:var(--ink)}.tc-short p.tc-short-h{font-size:.78rem;font-weight:700;letter-spacing:.15em;text-transform:uppercase;color:var(--fourth);margin-bottom:6px}[dir=rtl] .tc-short p{line-height:1.8}[dir=rtl] .tc-short p.tc-short-h{letter-spacing:0;font-size:.95rem}.tc-short a,.faq details p a,.src a{color:var(--fourth);font-weight:600}'
        . '.rt-note{margin-top:16px;font-weight:700}.mx-h{font-size:1.25rem;font-weight:900;line-height:1.2;margin:28px 0 8px}.rt-num tbody th small{display:block;font-weight:400;font-size:.86rem;color:#555;margin-top:4px;line-height:1.4}@media(min-width:701px){.rt4 tbody th,.rt4 td.rt-src{width:20%}.rt-num tbody th{width:28%}}';
}

function tc_css() {
    return <<<'CSS'
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
:root{--first:#fffdef;--second:#f1f1f1;--third:#e70000;--fourth:#c50000;--ink:#171717;--muted:#666;--line:#e6e1d6;--ok:#11734b}
html{scroll-behavior:smooth;scroll-padding-top:90px}
body{font-family:'Roboto Condensed','LI Condensed','LI Condensed R',system-ui,sans-serif;background:var(--second);color:var(--ink);overflow-x:hidden;font-size:16px;line-height:1.55}
a{color:inherit}
nav.top{position:fixed;top:0;width:100%;z-index:100;background:rgba(241,241,241,.9);backdrop-filter:blur(12px);border-bottom:1px solid #e5e5e5;padding:16px 40px;display:flex;justify-content:space-between;align-items:center}
.logo{font-size:1.5rem;font-weight:900;letter-spacing:-.05em;color:var(--fourth);text-decoration:none}
.nav-links{display:flex;gap:26px;align-items:center}
.nav-links a{font-size:.78rem;font-weight:700;letter-spacing:.15em;text-transform:uppercase;text-decoration:none;color:var(--ink)}
.nav-links a:hover,.nav-links a.active{color:var(--third)}
.nav-btn{background:var(--third);color:#fff!important;padding:8px 22px}
.menu-toggle{display:none;background:none;border:none;cursor:pointer}
.menu-toggle span{display:block;width:26px;height:2px;background:var(--ink);margin:5px 0}
#mobile-menu{display:none;position:fixed;inset:0;z-index:90;background:var(--first);flex-direction:column;align-items:center;justify-content:center;gap:28px}
#mobile-menu.open{display:flex}
#mobile-menu a{font-size:1.6rem;font-weight:900;letter-spacing:.1em;text-transform:uppercase;text-decoration:none;color:var(--ink)}
@media(max-width:1020px){nav.top{padding:16px 20px}.nav-links{display:none}.menu-toggle{display:block}}
.hero{background:var(--first);padding:112px 40px 36px;border-bottom:1px solid var(--line)}
.wrap{max-width:1180px;margin:0 auto}
.top-row{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:18px}
.crumbs{font-size:.75rem;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:#888}
.crumbs a{text-decoration:none;color:#888}.crumbs a:hover{color:var(--third)}
.langs{display:flex;gap:6px}
.langs a,.langs span{font-size:.85rem;font-weight:700;padding:4px 10px;border:1.5px solid var(--ink);text-decoration:none}
.langs span{background:var(--ink);color:#fff}
.langs a:hover{background:var(--third);border-color:var(--third);color:#fff}
.hero h1{font-size:clamp(2rem,4.4vw,3.6rem);font-weight:900;text-transform:uppercase;letter-spacing:-.025em;line-height:1;max-width:980px}
.hero p.lead{font-size:1.12rem;color:#444;max-width:780px;margin-top:16px}
.hero p.route{max-width:780px;margin-top:14px;padding:12px 14px;background:#fff;border-inline-start:4px solid var(--fourth);font-size:.98rem;color:#333}
.hero p.route a{color:var(--fourth);font-weight:700}
.badges{display:flex;flex-wrap:wrap;gap:8px;margin-top:18px}
.badge{background:#fff;border:1px solid var(--line);padding:6px 12px;font-size:.82rem;font-weight:700}
.badge b{color:var(--third)}
.calc{padding:28px 40px 56px;background:var(--first)}
.calc-grid{display:grid;grid-template-columns:minmax(0,1.05fr) minmax(0,1fr);gap:24px;align-items:start}
.panel{background:#fff;border:1px solid var(--line);box-shadow:0 10px 30px rgba(0,0,0,.05)}
.panel-h{background:var(--ink);color:#fff;padding:14px 22px;display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap}
.panel-h h2{font-size:1.05rem;font-weight:900;text-transform:uppercase;letter-spacing:.04em}
.panel-h small{color:#bbb;font-size:.8rem}
.form{padding:20px 22px 24px}
.fgroup{margin-bottom:16px}
.fgroup>label,.lbl{display:block;font-size:.78rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:#555;margin-bottom:6px}
.seg{display:grid;grid-template-columns:1fr 1fr;border:1.5px solid var(--ink)}
.seg button{background:#fff;border:0;padding:11px 8px;font:inherit;font-weight:700;cursor:pointer;color:var(--ink)}
.seg button+button{border-inline-start:1.5px solid var(--ink)}
.seg button.on{background:var(--ink);color:#fff}
.row2{display:grid;grid-template-columns:1fr 1fr;gap:12px}
input{font:inherit;font-size:16px;color:var(--ink);background:#fbfaf6;border:1.5px solid var(--line);padding:11px 12px;width:100%;outline:none;border-radius:0}
input:focus{border-color:var(--fourth);box-shadow:0 0 0 3px rgba(197,0,0,.12)}
.money{display:grid;grid-template-columns:48px minmax(0,1fr)}
.money span{display:flex;align-items:center;justify-content:center;background:#f3f0e8;border:1.5px solid var(--line);border-inline-end:0;font-weight:900;font-size:1.15rem;color:var(--fourth)}
.money input{font-size:18px;font-weight:700}
.hint{font-size:.82rem;color:#777;margin-top:6px}
details.more{margin-top:4px}
details.more summary{cursor:pointer;font-weight:700;font-size:.9rem;color:var(--fourth)}
details.more[open] summary{margin-bottom:10px}
.result{position:sticky;top:86px}
.res-top{padding:22px;border-bottom:1px solid var(--line)}
.res-label{font-size:.78rem;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:#777}
.res-big{font-size:clamp(2.2rem,4.4vw,3.2rem);font-weight:900;line-height:1.05;margin-top:4px;color:var(--fourth);white-space:nowrap}
.res-big.zero{color:var(--ok)}
.res-sub{margin-top:6px;color:#444;font-size:1rem}
.hold{padding:18px 22px;border-bottom:1px solid var(--line)}
.bar{height:12px;background:#eee;position:relative;margin:10px 0 6px}
.bar i{position:absolute;inset-inline-start:0;top:0;bottom:0;background:var(--third);display:block}
.bar.done i{background:var(--ok)}
.bar-legend{display:flex;justify-content:space-between;gap:10px;font-size:.8rem;color:#777}
.save{margin-top:10px;background:#eaf7f0;border-inline-start:4px solid var(--ok);padding:10px 12px;font-size:.95rem}
.save b{color:var(--ok)}
.net{display:grid;grid-template-columns:1fr 1fr;gap:1px;background:var(--line);border-bottom:1px solid var(--line)}
.net div{background:#fff;padding:14px 22px}
.net span{display:block;font-size:.75rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:#777}
.net strong{font-size:1.25rem;white-space:nowrap}
.res-actions{padding:16px 22px;display:flex;gap:10px;flex-wrap:wrap}
.btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;min-height:44px;padding:11px 18px;font:inherit;font-weight:700;font-size:.85rem;letter-spacing:.08em;text-transform:uppercase;text-decoration:none;border:0;cursor:pointer}
.btn-red{background:var(--third);color:#fff}.btn-red:hover{background:var(--fourth)}
.btn-line{background:#fff;color:var(--ink);border:1.5px solid var(--ink)}
.btn-ghost{background:transparent;color:#fff;border-color:#fff}
.breakdown{padding:0 22px 18px}
.breakdown summary{cursor:pointer;font-weight:700;padding:12px 0;color:var(--ink)}
.bd-row{display:flex;justify-content:space-between;gap:12px;padding:8px 0;border-bottom:1px solid #f0ede5;font-size:.95rem}
.bd-row span:first-child{color:#555}
.bd-row span:last-child{font-weight:700;text-align:end;white-space:nowrap;direction:ltr;unicode-bidi:isolate}
.bd-row.total span{color:var(--fourth)!important;font-size:1.05rem}
.note{font-size:.82rem;color:#777;padding:0 22px 18px}
.lead-box{background:var(--fourth);color:#fff;padding:22px;display:none}
.lead-box.show{display:block}
.lead-box h3{font-size:1.3rem;font-weight:900;text-transform:uppercase;line-height:1.1}
.lead-box p{color:rgba(255,255,255,.85);margin:6px 0 14px;font-size:.98rem}
.lead-box input{background:#fff;border:0;margin-bottom:10px}
.lead-box .row2{gap:10px}
.lead-box .li-submit{background:var(--ink);color:#fff;border:0;min-height:46px;padding:12px 20px;font:inherit;font-weight:700;letter-spacing:.1em;text-transform:uppercase;cursor:pointer;width:100%}
.lead-box .li-status{margin-top:10px;font-weight:700}
.lead-box .li-status.is-ok{background:#11734b;padding:10px}
.lead-box .li-status.is-error{background:#222;padding:10px}
.lead-box .li-privacy{font-size:.78rem;color:rgba(255,255,255,.75);margin-top:8px}
.li-hp{position:absolute!important;width:1px!important;height:1px!important;overflow:hidden!important;clip:rect(0 0 0 0);opacity:0}
.band{padding:clamp(40px,5vw,72px) 40px;background:#fff;border-top:1px solid #ececec}
.band.alt{background:var(--second)}
.band h2{font-size:clamp(1.6rem,3vw,2.4rem);font-weight:900;text-transform:uppercase;letter-spacing:-.02em;line-height:1.05;margin-bottom:14px}
.band p{color:#444;max-width:820px;margin-bottom:12px}
.steps{list-style:none;counter-reset:s;display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px;margin-top:18px}
.steps li{counter-increment:s;background:var(--first);border-inline-start:4px solid var(--third);padding-block:14px;padding-inline:56px 16px;position:relative}
.steps li::before{content:counter(s);position:absolute;inset-inline-start:14px;top:14px;width:28px;height:28px;background:var(--third);color:#fff;font-weight:900;display:flex;align-items:center;justify-content:center}
.steps b{display:block}
.tables{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:24px;margin-top:10px}
table{width:100%;border-collapse:collapse;background:#fff;font-size:.98rem}
th,td{padding:11px 14px;border-bottom:1px solid #eee;text-align:start}
th{background:var(--ink);color:#fff;font-size:.78rem;letter-spacing:.1em;text-transform:uppercase}
td.n{text-align:end;font-weight:700;white-space:nowrap}
.rules{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px;margin-top:16px}
.rule{background:#fff;padding:18px;border-top:4px solid var(--third)}
.rule h3{font-size:1.1rem;font-weight:900;text-transform:uppercase;margin-bottom:6px}
.rule p{font-size:.95rem;margin:0}
.faq details{background:#fff;border-inline-start:4px solid var(--third);margin-bottom:10px}
.faq summary{cursor:pointer;padding:15px 18px;font-weight:700;font-size:1.02rem}
.faq details p{padding:0 18px 16px;margin:0}
.cta{background:var(--ink);color:#fff;text-align:center;padding:64px 24px}
.cta h2{font-size:clamp(1.7rem,3.4vw,2.6rem);font-weight:900;text-transform:uppercase;line-height:1.05}
.cta p{color:#bbb;max-width:640px;margin:12px auto 24px}
.cta .btns{display:flex;gap:12px;justify-content:center;flex-wrap:wrap}
footer{background:#0a0a0a;color:#fff;padding:40px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:16px}
footer p{color:#777;font-size:.85rem}
.src{font-size:.85rem;color:#777;margin-top:14px}
.ex-table{max-width:760px;margin:6px 0 16px}
.ex-table tr.total td{color:var(--fourth);font-weight:900;font-size:1.08rem;border-bottom:0}
.related{margin-top:22px;background:#fff;padding:18px 20px;border-top:4px solid var(--ink)}
.related h3{font-size:1rem;font-weight:900;text-transform:uppercase;letter-spacing:.04em;margin-bottom:8px}
.related ul{list-style:none;display:grid;gap:8px}
.related a{color:var(--fourth);font-weight:700}
[dir=rtl] .related h3{letter-spacing:0;text-transform:none}
[dir=rtl] body,[dir=rtl] input,[dir=rtl] button{font-family:'Cairo','Roboto Condensed',system-ui,sans-serif}
[dir=rtl] h1,[dir=rtl] h2,[dir=rtl] h3,[dir=rtl] .lbl,[dir=rtl] .fgroup>label,[dir=rtl] .res-label,[dir=rtl] .net span,[dir=rtl] .btn,[dir=rtl] th,[dir=rtl] .crumbs,[dir=rtl] .nav-links a,[dir=rtl] #mobile-menu a{letter-spacing:0;text-transform:none}
[dir=rtl] .hero h1{line-height:1.25}
[dir=rtl] .band h2,[dir=rtl] .cta h2{line-height:1.3}
@media(max-width:980px){.calc-grid{grid-template-columns:minmax(0,1fr)}.result{position:static}.rules{grid-template-columns:minmax(0,1fr)}}
@media(max-width:700px){.hero{padding:96px 18px 26px}.calc{padding:18px 12px 40px}.band{padding:40px 18px}.row2,.steps,.tables{grid-template-columns:minmax(0,1fr)}.net{grid-template-columns:1fr}footer{flex-direction:column;text-align:center}}
CSS;
}

function tc_js() {
    return <<<'JS'
(function(){
  var $ = function(id){ return document.getElementById(id); };
  var D = TC.data, T = TC.t;
  function fmt0(n){ return Math.round(n).toLocaleString(TC.numLocale); }
  function money(v){ return '₺' + fmt0(v); }
  function tr(s, o){ return s.replace(/\{(\w+)\}/g, function(m, k){ return o[k] !== undefined ? o[k] : m; }); }
  function parseAmt(s){ var n = parseFloat(String(s || '').replace(/[^\d]/g, '')); return isNaN(n) ? 0 : n; }
  function ym(d){ return d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0'); }
  function prevYm(d){ return ym(new Date(d.getFullYear(), d.getMonth() - 1, 1)); }
  function monthName(k){ var p = k.split('-'); return T.months[+p[1] - 1] + ' ' + p[0]; }
  function fmtDate(d){ try { return d.toLocaleDateString(TC.dateLocale, { day: 'numeric', month: 'long', year: 'numeric' }); } catch (e) { return d.toISOString().slice(0, 10); } }
  function bdi(s){ return '<bdi>' + s + '</bdi>'; }
  var acq = 'buy';
  var keys = Object.keys(D.yiufe).sort();
  $('ppi-latest').textContent = monthName(keys[keys.length - 1]);
  $('upd').textContent = monthName(D.updated.slice(0, 7));

  function ppi(k){
    if (D.yiufe[k] !== undefined) return { v: D.yiufe[k], k: k, fb: false };
    var p = k.split('-').map(Number), y = p[0], m = p[1];
    for (var i = 0; i < 24; i++) { m--; if (m < 1) { m = 12; y--; } var kk = y + '-' + String(m).padStart(2, '0'); if (D.yiufe[kk] !== undefined) return { v: D.yiufe[kk], k: kk, fb: true, want: k }; }
    return null;
  }
  function progressive(base, br){
    var tax = 0, lower = 0, parts = [];
    for (var i = 0; i < br.length; i++) {
      var top = br[i][0] === null ? Infinity : br[i][0], rate = br[i][1];
      if (base <= lower) break;
      var slice = Math.min(base, top) - lower;
      if (slice > 0) { tax += slice * rate; parts.push([slice, rate]); }
      lower = top;
    }
    return { tax: tax, parts: parts };
  }
  function addYears(d, n){ var x = new Date(d); x.setFullYear(x.getFullYear() + n); return x; }

  var lastSummary = '';
  function reset(msg){ var big = $('res-big'); big.textContent = '—'; big.className = 'res-big'; $('res-sub').textContent = msg; }
  function calc(){
    var d1 = new Date($('d1').value), d2 = new Date($('d2').value);
    var buy = parseAmt($('buy').value), sell = parseAmt($('sell').value), exp = parseAmt($('exp').value);
    var big = $('res-big'), sub = $('res-sub'), save = $('save');
    save.hidden = true;
    if (isNaN(d1) || isNaN(d2) || !buy || !sell) return reset(T.enter_all);
    if (d2 <= d1) return reset(T.order);

    var held = (d2 - d1) / (365.2425 * 864e5), freeDate = addYears(d1, 5);
    $('bar-fill').style.width = Math.min(100, held / 5 * 100) + '%';
    $('bar').classList.toggle('done', d2 >= freeDate);
    var yrs = Math.floor(held), mos = Math.floor((held - yrs) * 12);
    $('held').textContent = tr(yrs ? T.held : T.held0, { y: yrs, m: mos });
    $('free-date').textContent = tr(T.free, { d: fmtDate(freeDate) });

    var deed = sell * 0.02;
    $('deed').textContent = money(deed);
    var rows = [];
    function row(a, b, cls){ rows.push('<div class="bd-row' + (cls ? ' ' + cls : '') + '"><span>' + a + '</span><span>' + b + '</span></div>'); }
    row(T.bd_buy, money(buy));
    row(T.bd_sell, money(sell));

    var tax = 0, reason = '', net = 0, base = 0, effective = 0, notes = [];
    var saleYear = d2.getFullYear();
    if (acq === 'gift') reason = T.r_gift;
    else if (d2 >= freeDate) reason = T.r_5;
    else {
      var pb = ppi(prevYm(d1)), ps = ppi(prevYm(d2));
      if (!pb || !ps) return reset(T.no_ppi);
      var ratio = ps.v / pb.v, apply = ratio - 1 >= 0.10;
      var adj = apply ? buy * ratio : buy;
      net = sell - adj - deed - exp;
      var exYears = Object.keys(D.exemptions).map(Number), brYears = Object.keys(D.brackets).map(Number);
      var exY = D.exemptions[saleYear] ? saleYear : Math.max.apply(null, exYears);
      var brY = D.brackets[saleYear] ? saleYear : Math.max.apply(null, brYears);
      if (exY !== saleYear || brY !== saleYear) notes.push(tr(T.not_pub, { y: saleYear, b: brY }));
      var ex = D.exemptions[exY];
      base = Math.max(0, net - ex);
      var p = progressive(base, D.brackets[brY]);
      tax = p.tax;
      effective = net > 0 ? tax / net * 100 : 0;
      row(tr(T.bd_ppi, { a: monthName(pb.k), b: monthName(ps.k) }), ratio.toFixed(4) + (apply ? '' : T.bd_na));
      row(T.bd_idx, money(adj));
      row(T.bd_deed, money(deed));
      if (exp) row(T.bd_other, money(exp));
      row(T.bd_net, money(Math.max(0, net)));
      row(tr(T.bd_ex, { y: exY }), '−' + money(ex));
      row(T.bd_base, money(base));
      p.parts.forEach(function(x){ row(tr(T.bd_on, { s: bdi(money(x[0])), r: Math.round(x[1] * 100) }), money(x[0] * x[1])); });
      if (pb.fb || ps.fb) notes.push(tr(T.ppi_fb, { m: [pb, ps].filter(function(x){ return x.fb; }).map(function(x){ return monthName(x.want); }).join(', ') }));
      if (net <= 0) reason = T.r_nogain;
      else if (base <= 0) reason = tr(T.r_below, { y: exY, x: money(ex) });
    }
    row(T.bd_tax, money(tax), 'total');
    $('bd').innerHTML = rows.join('');

    $('keep').textContent = money(sell - tax - deed - exp);
    if (tax > 0) {
      big.className = 'res-big';
      big.textContent = money(tax);
      sub.textContent = tr(T.eff, { p: effective.toLocaleString(TC.numLocale, { minimumFractionDigits: 1, maximumFractionDigits: 1 }) });
      if (freeDate > d2) {
        var months = Math.max(1, Math.round((freeDate - d2) / (30.44 * 864e5)));
        save.hidden = false;
        save.innerHTML = tr(T.save, { d: fmtDate(freeDate), w: tr(months > 1 ? T.waitN : T.wait1, { n: months }), x: bdi(money(tax)) });
      }
    } else {
      big.className = 'res-big zero';
      big.textContent = T.no_tax;
      sub.textContent = reason || T.no_due;
    }
    $('note').textContent = (notes.length ? notes.join(' ') + ' ' : '') + $('note').dataset.base;

    lastSummary = T.sum_h + ' (' + location.href.split('#')[0] + ')\n' +
      T.sum_buy + ': ' + $('d1').value + ', ' + money(buy) + (acq === 'gift' ? T.sum_gift : '') + '\n' +
      T.sum_sell + ': ' + $('d2').value + ', ' + money(sell) + '\n' +
      T.sum_tax + ': ' + money(tax) + (reason && !tax ? ' (' + reason + ')' : '') + '\n' +
      T.sum_deed + ': ' + money(deed) + '\n' + T.sum_free + ': ' + fmtDate(freeDate);
    $('p-calc').value = lastSummary;
  }

  $('note').dataset.base = $('note').textContent;
  $('d2').value = new Date().toISOString().slice(0, 10);
  $('d1').value = '2023-03-15';
  $('buy').value = fmt0(4750000); $('sell').value = fmt0(16000000);
  function touched(){ $('example-flag').textContent = TC.yours; }
  document.querySelectorAll('.seg button').forEach(function(b){ b.addEventListener('click', function(){
    document.querySelectorAll('.seg button').forEach(function(x){ x.classList.toggle('on', x === b); });
    acq = b.dataset.acq; calc();
  }); });
  ['d1', 'd2'].forEach(function(id){ $(id).addEventListener('change', function(){ calc(); touched(); }); });
  ['buy', 'sell', 'exp'].forEach(function(id){
    $(id).addEventListener('input', function(){ calc(); touched(); });
    $(id).addEventListener('blur', function(){ var n = parseAmt($(id).value); $(id).value = n ? fmt0(n) : (id === 'exp' ? '0' : ''); });
  });
  $('send-btn').addEventListener('click', function(){ calc(); $('lead-box').classList.add('show'); $('lead-box').scrollIntoView({ behavior: 'smooth', block: 'center' }); try { gtag('event', 'form_start', { form: 'tax_calculator' }); } catch (e) {} });
  $('copy-btn').addEventListener('click', function(){
    calc();
    try { navigator.clipboard.writeText(lastSummary).then(function(){ $('copy-btn').textContent = TC.copied; setTimeout(function(){ $('copy-btn').textContent = TC.copy; }, 2000); }); } catch (e) {}
  });
  calc();
})();
JS;
}
