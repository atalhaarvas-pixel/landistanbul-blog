<?php
/**
 * Turkey property tax & buying-costs calculator: /turkey-property-tax-calculator/ (+ /ar/, /ru/).
 * Targets the Search Console query "property tax calculator turkey" (505 impressions, Nov 2026).
 * 2027 figures (checked 1 Jan 2027; check every January):
 *  - Annual property tax (Emlak Vergisi Kanunu 1319, rates unchanged; doubled inside metropolitan municipalities):
 *    residential 0.1% / 0.2%, other buildings 0.2% / 0.4%, land plot (arsa) 0.3% / 0.6%, field (arazi) 0.1% / 0.2%.
 *    Base = the municipal tax value, not the market price. Two instalments (May, Nov).
 *  - Tax values 2027 = 2026 value x 1.2783, the FULL revaluation rate; the part under ₺1,000 is dropped (91 Seri No.lu EVK
 *    Genel Tebliği, RG 31.12.2026 No. 33477, 5th repeat; its example 1: 3,200,000 -> 4,090,000). pt_up() does this.
 *  - Valuable housing tax 2027 (same communiqué, Arts. 5-6): limit ₺20,175,000 (+13.915%); 0.3% up to ₺30,263,000, then
 *    ₺30,264 + 0.6% up to ₺40,354,000, then ₺90,810 + 1%. 2026 (No. 88): 17,711,000 / 26,567,000 / 35,425,000.
 *    A home that passed the 2026 limit in 2026 is declared in February 2027 (GİB calendar: return by 22 Feb, instalments by
 *    1 March and 31 August 2027). Exempt: an only home; the lowest-valued of several homes above the limit.
 *  - Cap on 2026 tax values (EVK Geçici 23): "2025 değerinin iki kat fazlasını geçemez" = at most 3 × 2025 (No. 91, example 3:
 *    986,000 -> 2,958,000 confirms it).
 *  - Title deed fee (Harçlar Kanunu 492): 2% buyer + 2% seller on the declared price (not below the tax value).
 *  - TKGM revolving-fund fee: STILL THE 2026 TARIFF here: indicator ₺2,227 × local coefficient (+₺307 per extra unit); ₺6,681 at 3;
 *    + a fixed ₺20,868 per property when a foreigner is a party. For 2027 HesapKurdu (1 Jan 2027) gives an indicator of ₺2,847 and
 *    links TKGM's 2027 tariff PDF, which could not be opened; the 2027 foreigner extra was not found. Update both together.
 *  - Cultural heritage contribution: 10% of the assessed property tax, collected with it by the municipality
 *    (Law 2863 Art. 12; regulation RG 22.08.2015 No. 29453).
 */
const PT_DATA = [
    'year' => 2027,
    'rates' => ['res' => 0.001, 'com' => 0.002, 'plot' => 0.003, 'field' => 0.001], // doubled in metropolitan areas
    'dkv' => [20175000, 30263000, 40354000], 'dkv_rates' => [0.003, 0.006, 0.01],
    'dkv_prev' => [17711000, 26567000, 35425000], // 2026 limits: they decide who files in February 2027
    'deed' => 0.02, 'tkgm' => 2227, 'coef' => 3, // TKGM 2026 tariff, see above
    'tkgm_f' => 20868, // fixed extra per property when a foreigner is the buyer or the seller (TKGM 2026 tariff)
    'reval' => 0.2783, // 2027 revaluation rate, applied in full to the 2026 tax values on 1 January 2027
    'ck' => 0.10, // cultural heritage contribution, share of the property tax
];

/** 2027 tax value from the 2026 one: full revaluation rate, part under ₺1,000 dropped. */
function pt_up($v) { return floor(round($v * (1 + PT_DATA['reval'])) / 1000) * 1000; }

function pt_url($lang) { return SITE_URL . '/turkey-property-tax-calculator/' . ($lang === 'en' ? '' : $lang . '/'); }

function pt_t($lang) {
    $en = [
        'seo_title' => 'Turkey Property Tax Calculator 2027: Annual Tax & Deed Fees',
        'description' => 'Property tax in Turkey rose 27.83% on 1 January 2027. Free calculator: yearly tax (0.2% for a home in Istanbul), valuable housing tax and title deed fees.',
        'tag' => 'Free calculator · 2027 rates', 'crumb' => 'Property tax calculator',
        'h1' => 'Turkey property tax calculator 2027',
        'lead' => 'In Istanbul and the other metropolitan cities a home pays 0.2% of its municipal tax value in property tax every year, and on 1 January 2027 those tax values rose by 27.83%. Buying costs a 4% title deed fee on the declared price (2% buyer, 2% seller by law) plus land registry service fees, which are higher when a foreigner buys or sells. Work out both for your property below, in Turkish lira.',
        'ex_h' => 'Worked examples with 2027 rates',
        'ex_p' => 'Illustrative figures, not market data, calculated with the same rates as the calculator above: 2027 for the taxes, the 2026 tariff for the land registry service fee.',
        'ex_a' => 'Annual tax: a home in Istanbul with a tax value of {tv}', 'ex_b' => 'Buying costs: a property bought for a declared price of {p}',
        'ex_rows_a' => ['Municipal tax value', 'Rate for a home in a metropolitan city', 'Property tax per year', 'Cultural heritage contribution (10% of the tax)', 'First instalment (1 March–31 May)', 'Second instalment (1–30 November)', 'Total paid per year'],
        'ex_rows_b' => ['Title deed fee, 4% in total', 'Buyer\'s 2% share', 'Seller\'s 2% share', 'Land registry service fee (₺{i} × coefficient {c}, 2026 tariff)', 'Fixed extra when a foreigner is a party (2026 tariff)', 'Buyer pays if the fee is split 2% + 2%', 'Buyer pays if the buyer covers all 4%'],
        'ex_dkv' => 'A more expensive home: with a tax value of {tv}, the yearly property tax is {tax}, and the valuable housing tax adds about {dkv} ({r} on the {ex} above the {th} limit), unless the home is exempt.',
        'rel_h' => 'Related guides',
        'rel' => [['/blog/title-deed-fee-turkey/', 'Title deed fee in Turkey: the 4% tapu fee, the declared price and who pays'], ['/blog/turkish-citizenship-by-investment-2026/', 'Turkish citizenship by investment in 2026: the real costs beyond USD 400,000'], ['/blog/buy-land-in-istanbul/', 'Buying land in Istanbul: zoning, title types and red flags'], ['/blog/turkey-secure-payment-system-property-sales/', 'Turkey\'s Secure Payment System for property sales (from 1 December 2026)'], ['/blog/tax-on-selling-property-in-turkey-non-resident/', 'Selling from abroad: tax on selling property in Turkey as a non-resident']],
        'tab_a' => 'Annual property tax', 'tab_b' => 'Buying costs (title deed)',
        'type' => 'Property type', 'types' => ['res' => 'Home (apartment, villa)', 'com' => 'Shop, office, other building', 'plot' => 'Building plot (arsa)', 'field' => 'Field (arazi)'],
        'where' => 'Where is it?', 'metro' => 'Istanbul or another metropolitan city', 'other' => 'Other city or town',
        'tv' => 'Tax value of the property (₺)', 'tv_hint' => 'The municipal tax value (emlak vergi değeri), usually well below the market price. Ask the municipality or check your title deed fee receipt. Not sure? Enter the price to see the maximum.',
        'yr_q' => 'Which year is this value from?', 'yr_a' => '2027', 'yr_b' => '2026 (we add the 27.83% increase)', 'yr_out' => 'Tax value in 2027: {v}',
        'annual' => 'Annual property tax', 'inst' => 'Paid in two instalments: by 31 May and by 30 November', 'each' => 'each',
        'ck' => 'Plus the cultural heritage contribution, 10% of the tax, collected with it: {ck}. Total per year: {tot}.',
        'dkv_h' => 'Valuable housing tax', 'dkv_none' => 'Not due: the tax value is under ₺20,175,000 (2027 limit).', 'dkv_yes' => 'May be due: the tax value is over ₺20,175,000. An only home in Turkey is exempt, and so is the lowest-valued of several homes above the limit. Declared in February, paid in two instalments.',
        'price' => 'Sale price written on the title deed (₺)', 'price_hint' => 'Must not be lower than the property\'s tax value; under-declaring brings fines.',
        'who' => 'Who pays the title deed fee?', 'split' => 'Split by law: 2% buyer + 2% seller', 'buyer_all' => 'Buyer pays all 4% (common in practice)',
        'coef' => 'Local coefficient for the land registry fee', 'coef_hint' => 'Set by TKGM for each registry office, from 1 to 3; it is 3 in every district of Istanbul (HesapKurdu, 1 January 2027). The exact fee is shown at your appointment.',
        'buyer' => 'Buyer pays', 'seller' => 'Seller pays', 'deed_fee' => 'Title deed fee', 'rf' => 'Land registry service fee (2026 tariff)',
        'extra_h' => 'Also budget for (foreign buyers)', 'extras' => ['Official valuation report (only for a citizenship purchase)', 'Sworn translator at the title deed office', 'Compulsory earthquake insurance (DASK)', 'Notary power of attorney, if you buy from abroad', 'VAT on new-build sales by developers (exemptions may apply)'],
        'cta_h' => 'Want the exact costs for a property?', 'cta_p' => 'Send the property or your budget. We check the tax value, title deed and zoning and send you a full cost list, free.',
        'interest' => 'Buying an apartment',
        'faq_h' => 'Questions foreigners ask',
        'faq' => [
            ['How much is property tax in Turkey?', 'Property tax is charged every year on the municipal tax value: 0.2% for homes inside metropolitan cities such as Istanbul (0.1% elsewhere), 0.4% for shops and offices, 0.6% for building plots and 0.2% for fields. It is paid in two instalments, in May and November. The municipality also collects a cultural heritage contribution of 10% of the tax together with it.'],
            ['Is the property tax based on the price I paid?', 'No. It is based on the tax value set by the municipality, which is usually lower than the market price. When values were reassessed for 2026, the new value was capped at three times the 2025 value; since then it rises every January by the revaluation rate, 27.83% for 2027.'],
            ['Did property tax in Turkey go up in 2027?', 'Yes. The rates stayed the same, but on 1 January 2027 every municipal tax value rose by 27.83%, the full revaluation rate (General Communiqué No. 91, Official Gazette, 31 December 2026). A home in Istanbul with a 2026 tax value of ₺5,000,000 now has a value of ₺6,391,000 and pays ₺12,782 a year instead of ₺10,000, plus the 10% contribution. The President can lower the increase, but we found no such decision on 1 January 2027.'],
            ['How much is the title deed fee in Turkey in 2027?', '4% of the declared sale price, the same as in 2026: by law 2% is paid by the buyer and 2% by the seller, but in many sales the buyer pays all of it. A land registry service fee is added. In the 2026 tariff it is ₺2,227 × the local coefficient, plus a fixed ₺20,868 per property when a foreigner is the buyer or the seller. For 2027, HesapKurdu gives a base of ₺2,847 (1 January 2027); we had not found the new foreigner amount on that date.'],
            ['What are the total costs of buying property in Turkey as a foreigner?', 'For one property at the start of 2027, count on 2% to 4% of the declared price for the title deed fee and at least ₺27,549 in land registry service fees (2026 tariff, local coefficient of 3). On a ₺10,000,000 flat that is ₺227,549 if the 4% is split and ₺427,549 if the buyer pays all of it. Earthquake insurance, a sworn translator, the agent\'s fee and, for citizenship, a valuation report come on top; VAT applies only when a developer or another business sells.'],
            ['What is the valuable housing tax?', 'An extra yearly tax on homes with a tax value above ₺20,175,000 in 2027 (₺17,711,000 in 2026): 0.3%, 0.6% or 1% on the part above the limit. An only home in Turkey is exempt, and an owner of several homes above the limit does not pay for the cheapest of them. A home that passed the 2026 limit in 2026 is declared by 22 February 2027.'],
            ['Do foreigners pay the same property tax?', 'Yes. Foreign owners pay the same annual property tax and the same 4% title deed fee as Turkish owners. One charge is higher: the land registry adds a fixed ₺20,868 per property to its service fee when a foreigner is a party to the transfer (TKGM tariff for 2026). Since 9 December 2024 a foreign buyer needs an official valuation report only for a citizenship purchase (TKGM Circular 2024/4).'],
            ['When is property tax due in Turkey, and can I pay it from abroad?', 'In two instalments: the first between 1 March and 31 May, the second between 1 and 30 November. In 2027 both last days, Monday 31 May and Tuesday 30 November, are working days. You can pay at the municipality where the property is, on the municipality\'s website, through e-Devlet or at contracted banks, including internet banking, so owners abroad usually pay online. Late payment adds monthly late-payment interest.'],
            ['I bought or sold a property this year: who pays this year\'s property tax?', 'The seller pays the tax for the whole year of the sale; the buyer pays from the following year and should notify the municipality of the purchase within the same year, or within three months if the purchase was in October, November or December. Before the title deed transfer, ask for proof that the seller has no property tax debt: under Article 30 of the Property Tax Law, buyer and seller are jointly liable for tax left unpaid up to the transfer.'],
        ],
        'other_tool' => 'Selling? Calculate capital gains tax →',
        'name' => 'Your name', 'phone' => 'Phone / WhatsApp', 'email' => 'Email', 'send' => 'Send me the cost list',
        'ok' => 'Thank you! We will contact you within one business day.', 'err' => 'Something went wrong. Please try WhatsApp.', 'need' => 'Please add a phone number or email.', 'sending' => 'Sending…',
        'privacy' => 'We use your details only to answer you.', 'wa_text' => 'Hello Land Istanbul, I would like the full cost list for buying a property.',
    ];
    $ar = [
        'seo_title' => 'الضرائب العقارية في تركيا 2027: حاسبة الضريبة ورسوم الطابو',
        'description' => 'ارتفعت ضريبة العقار في تركيا 27.83% في 1 يناير 2027. احسب مجاناً الضريبة السنوية (0.2% للمسكن في إسطنبول) وضريبة المساكن الفاخرة ورسوم الطابو بالليرة.',
        'tag' => 'حاسبة مجانية · أسعار 2027', 'crumb' => 'حاسبة ضريبة العقار',
        'h1' => 'حاسبة الضرائب العقارية في تركيا 2027',
        'lead' => 'في إسطنبول وبقية المدن الكبرى يدفع المسكن سنوياً ضريبة عقار قدرها 0.2% من قيمته الضريبية لدى البلدية، وقد ارتفعت هذه القيم بنسبة 27.83% في 1 يناير 2027. أما الشراء فيكلّف رسوم طابو بنسبة 4% من السعر المصرّح به (قانونياً 2% على المشتري و2% على البائع) إضافةً إلى رسوم خدمة السجل العقاري، وهي أعلى إذا كان المشتري أو البائع أجنبياً. احسب الاثنين لعقارك أدناه بالليرة التركية.',
        'ex_h' => 'أمثلة محسوبة بأسعار 2027',
        'ex_p' => 'أرقام توضيحية وليست بيانات سوق، محسوبة بالأسعار المستخدمة في الحاسبة أعلاه: أسعار 2027 للضرائب، وتعرفة 2026 لرسوم خدمة السجل العقاري.',
        'ex_a' => 'الضريبة السنوية: مسكن في إسطنبول قيمته الضريبية {tv}', 'ex_b' => 'تكاليف الشراء: عقار بسعر مصرّح به قدره {p}',
        'ex_rows_a' => ['القيمة الضريبية لدى البلدية', 'نسبة المسكن في مدينة كبرى', 'ضريبة العقار السنوية', 'مساهمة حماية التراث الثقافي (10% من الضريبة)', 'القسط الأول (1 مارس–31 مايو)', 'القسط الثاني (1–30 نوفمبر)', 'المجموع المدفوع سنوياً'],
        'ex_rows_b' => ['رسوم الطابو، 4% إجمالاً', 'حصة المشتري 2%', 'حصة البائع 2%', 'رسوم خدمة السجل العقاري ({i} ليرة × المعامل {c}، تعرفة 2026)', 'مبلغ إضافي ثابت لوجود طرف أجنبي (تعرفة 2026)', 'يدفع المشتري إذا قُسّمت الرسوم 2% + 2%', 'يدفع المشتري إذا تحمّل 4% كاملة'],
        'ex_dkv' => 'مسكن أغلى: إذا كانت قيمته الضريبية {tv} فضريبة العقار السنوية {tax}، وتضيف ضريبة المساكن عالية القيمة نحو {dkv} ({r} على مبلغ {ex} الزائد عن حد {th})، ما لم يكن المسكن معفى.',
        'rel_h' => 'أدلة ذات صلة',
        'rel' => [['/blog/ar/title-deed-fee-turkey/', 'رسوم الطابو في تركيا: نسبة 4% والسعر المصرّح به ومن يدفع'], ['/blog/ar/turkish-citizenship-by-investment-2026/', 'الجنسية التركية عن طريق الاستثمار في 2026: التكاليف الحقيقية بعد 400 ألف دولار'], ['/blog/ar/buy-land-in-istanbul/', 'شراء أرض في إسطنبول: الوضع التنظيمي وأنواع السندات والعلامات التحذيرية'], ['/blog/ar/turkey-secure-payment-system-property-sales/', 'نظام الدفع الآمن لبيع العقارات في تركيا (من 1 ديسمبر 2026)'], ['/blog/ar/tax-on-selling-property-in-turkey-non-resident/', 'تبيع من الخارج؟ ضريبة بيع العقار في تركيا لغير المقيم']],
        'tab_a' => 'ضريبة العقار السنوية', 'tab_b' => 'تكاليف الشراء (الطابو)',
        'type' => 'نوع العقار', 'types' => ['res' => 'مسكن (شقة، فيلا)', 'com' => 'محل، مكتب، مبنى آخر', 'plot' => 'أرض للبناء (Arsa)', 'field' => 'أرض زراعية (Arazi)'],
        'where' => 'أين يقع العقار؟', 'metro' => 'إسطنبول أو مدينة كبرى أخرى', 'other' => 'مدينة أو بلدة أخرى',
        'tv' => 'القيمة الضريبية للعقار (₺)', 'tv_hint' => 'القيمة الضريبية لدى البلدية (emlak vergi değeri)، وهي عادة أقل بكثير من سعر السوق. اسأل البلدية أو راجع إيصال رسوم الطابو. غير متأكد؟ أدخل السعر لترى الحد الأقصى.',
        'yr_q' => 'لأي سنة هذه القيمة؟', 'yr_a' => '2027', 'yr_b' => '2026 (نضيف زيادة 27.83%)', 'yr_out' => 'القيمة الضريبية في 2027: {v}',
        'annual' => 'ضريبة العقار السنوية', 'inst' => 'تُدفع على قسطين: حتى 31 مايو وحتى 30 نوفمبر', 'each' => 'لكل قسط',
        'ck' => 'تُضاف مساهمة حماية التراث الثقافي، 10% من الضريبة، وتُحصَّل معها: {ck}. المجموع السنوي: {tot}.',
        'dkv_h' => 'ضريبة المساكن عالية القيمة', 'dkv_none' => 'غير مستحقة: القيمة الضريبية أقل من 20,175,000 ليرة (حد 2027).', 'dkv_yes' => 'قد تكون مستحقة: القيمة الضريبية تتجاوز 20,175,000 ليرة. ويُعفى المسكن الوحيد لمالكه في تركيا، وكذلك أقل المساكن قيمة لمن يملك عدة مساكن فوق الحد. يُقدَّم الإقرار في فبراير وتُدفع على قسطين.',
        'price' => 'سعر البيع المكتوب في سند الطابو (₺)', 'price_hint' => 'يجب ألا يقل عن القيمة الضريبية للعقار؛ التصريح بأقل من ذلك يترتب عليه غرامات.',
        'who' => 'من يدفع رسوم الطابو؟', 'split' => 'حسب القانون: 2% المشتري + 2% البائع', 'buyer_all' => 'المشتري يدفع 4% كاملة (شائع عملياً)',
        'coef' => 'المعامل المحلي لرسوم السجل العقاري', 'coef_hint' => 'تحدده المديرية العامة للطابو (TKGM) لكل مكتب بين 1 و3، وهو 3 في جميع مناطق إسطنبول (HesapKurdu، 1 يناير 2027). يظهر المبلغ الدقيق يوم الموعد.',
        'buyer' => 'يدفع المشتري', 'seller' => 'يدفع البائع', 'deed_fee' => 'رسوم الطابو', 'rf' => 'رسوم خدمة السجل العقاري (تعرفة 2026)',
        'extra_h' => 'ضع في ميزانيتك أيضاً (للمشترين الأجانب)', 'extras' => ['تقرير تقييم رسمي (للشراء بهدف الجنسية فقط)', 'مترجم محلّف في مكتب الطابو', 'تأمين الزلازل الإلزامي (DASK)', 'وكالة لدى كاتب العدل إذا كنت تشتري من الخارج', 'ضريبة القيمة المضافة على المشاريع الجديدة من المطوّرين (قد توجد إعفاءات)'],
        'cta_h' => 'تريد التكاليف الدقيقة لعقار معيّن؟', 'cta_p' => 'أرسل لنا العقار أو ميزانيتك. نتحقق من القيمة الضريبية والطابو والتنظيم العمراني ونرسل لك قائمة تكاليف كاملة مجاناً.',
        'interest' => 'Buying an apartment',
        'faq_h' => 'أسئلة يطرحها الأجانب',
        'faq' => [
            ['كم تبلغ ضريبة العقار في تركيا؟', 'تُفرض سنوياً على القيمة الضريبية لدى البلدية: 0.2% للمساكن داخل المدن الكبرى مثل إسطنبول (0.1% في غيرها)، و0.4% للمحلات والمكاتب، و0.6% لأراضي البناء، و0.2% للأراضي الزراعية. وتُدفع على قسطين في مايو ونوفمبر. وتُحصّل البلدية معها مساهمة لحماية التراث الثقافي بنسبة 10% من مبلغ الضريبة.'],
            ['هل تُحسب الضريبة على السعر الذي دفعته؟', 'لا. تُحسب على القيمة الضريبية التي تحددها البلدية، وهي عادة أقل من سعر السوق. وعند إعادة تقييم القيم لعام 2026 وُضع سقف للقيمة الجديدة هو ثلاثة أضعاف قيمة 2025، ومنذ ذلك الحين ترتفع القيمة في يناير من كل عام بمعدل إعادة التقييم، وهو 27.83% لعام 2027.'],
            ['هل ارتفعت ضريبة العقار في تركيا في 2027؟', 'نعم. بقيت النسب كما هي، لكن كل قيمة ضريبية لدى البلديات ارتفعت في 1 يناير 2027 بنسبة 27.83%، أي بكامل معدل إعادة التقييم (البلاغ العام رقم 91، الجريدة الرسمية، 31 ديسمبر 2026). فالمسكن في إسطنبول الذي كانت قيمته الضريبية 5,000,000 ليرة في 2026 أصبحت قيمته 6,391,000 ليرة، ويدفع 12,782 ليرة سنوياً بدلاً من 10,000 ليرة، إضافةً إلى مساهمة الـ10%. ويحق لرئيس الجمهورية خفض هذه الزيادة، لكننا لم نجد قراراً كهذا في 1 يناير 2027.'],
            ['كم رسوم الطابو في تركيا عام 2027؟', '4% من سعر البيع المصرّح به كما في 2026: قانونياً 2% على المشتري و2% على البائع، لكن في كثير من الصفقات يدفعها المشتري كاملة. وتضاف رسوم خدمة السجل العقاري، وهي في تعرفة 2026 مبلغ 2,227 ليرة × المعامل المحلي، ومعه مبلغ ثابت قدره 20,868 ليرة لكل عقار إذا كان المشتري أو البائع أجنبياً. ولعام 2027 يذكر موقع HesapKurdu مبلغاً أساسياً قدره 2,847 ليرة (1 يناير 2027)، ولم نجد في ذلك التاريخ المبلغ الجديد الخاص بالأجانب.'],
            ['كم تبلغ التكاليف الإجمالية لشراء عقار في تركيا للأجانب؟', 'لعقار واحد في بداية 2027 احسب من 2% إلى 4% من السعر المصرّح به لرسوم الطابو، و27,549 ليرة على الأقل لرسوم خدمة السجل العقاري (تعرفة 2026، عند معامل محلي 3). فلشقة بسعر 10,000,000 ليرة يكون المجموع 227,549 ليرة إذا قُسّمت الـ4%، و427,549 ليرة إذا دفعها المشتري كاملة. ويُضاف إلى ذلك تأمين الزلازل والمترجم المحلّف وعمولة الوسيط، وتقرير التقييم عند الشراء بهدف الجنسية. أما ضريبة القيمة المضافة فلا تُفرض إلا إذا كان البائع مطوّراً أو منشأة تجارية.'],
            ['ما ضريبة المساكن عالية القيمة؟', 'ضريبة سنوية إضافية على المساكن التي تتجاوز قيمتها الضريبية 20,175,000 ليرة في 2027 (17,711,000 ليرة في 2026): 0.3% أو 0.6% أو 1% على الجزء الزائد عن الحد. ويُعفى المسكن الوحيد لمالكه في تركيا، ومن يملك عدة مساكن فوق الحد لا يدفع عن أقلها قيمة. والمسكن الذي تجاوز حد 2026 خلال 2026 يُصرَّح به حتى 22 فبراير 2027.'],
            ['هل يدفع الأجانب الضريبة نفسها؟', 'نعم. يدفع المالك الأجنبي ضريبة العقار السنوية ونسبة رسوم الطابو نفسها (4%) كالمالك التركي. لكن هناك بنداً واحداً أعلى: تضيف دائرة الطابو إلى رسوم الخدمة مبلغاً ثابتاً قدره 20,868 ليرة لكل عقار إذا كان أحد طرفي النقل أجنبياً (تعرفة TKGM لعام 2026). ومنذ 9 ديسمبر 2024 لا يحتاج المشتري الأجنبي إلى تقرير تقييم رسمي إلا في الشراء بهدف الجنسية (تعميم TKGM رقم 2024/4).'],
            ['متى تُدفع ضريبة العقار في تركيا، وهل يمكن دفعها من الخارج؟', 'على قسطين: الأول بين 1 مارس و31 مايو، والثاني بين 1 و30 نوفمبر. وفي 2027 يصادف آخر يومين، الإثنين 31 مايو والثلاثاء 30 نوفمبر، يومي عمل. يمكنك الدفع لدى البلدية التي يقع فيها العقار، أو عبر موقع البلدية الإلكتروني، أو بوابة e-Devlet، أو البنوك المتعاقدة بما فيها الخدمات المصرفية عبر الإنترنت، لذلك يدفع المالكون المقيمون في الخارج عادةً عبر الإنترنت. ويُضاف إلى التأخر في الدفع فائدة تأخير شهرية.'],
            ['اشتريت عقاراً أو بعته هذا العام: من يدفع ضريبة هذا العام؟', 'يدفع البائع ضريبة سنة البيع كاملة، ويبدأ المشتري الدفع من السنة التالية، وعليه إبلاغ البلدية بالشراء خلال السنة نفسها، أو خلال ثلاثة أشهر إذا تم الشراء في أكتوبر أو نوفمبر أو ديسمبر. وقبل نقل الطابو اطلب ما يثبت أن البائع ليس عليه دين لضريبة العقار، لأن المادة 30 من قانون ضريبة العقار تجعل البائع والمشتري مسؤولَين بالتضامن عن الضريبة غير المدفوعة حتى تاريخ النقل.'],
        ],
        'other_tool' => 'تبيع؟ احسب ضريبة أرباح البيع ←',
        'name' => 'الاسم', 'phone' => 'الهاتف / واتساب', 'email' => 'البريد الإلكتروني', 'send' => 'أرسلوا لي قائمة التكاليف',
        'ok' => 'شكراً لك! سنتواصل معك خلال يوم عمل واحد.', 'err' => 'حدث خطأ. يرجى التواصل عبر واتساب.', 'need' => 'يرجى إضافة رقم هاتف أو بريد إلكتروني.', 'sending' => 'جارٍ الإرسال…',
        'privacy' => 'نستخدم بياناتك فقط للرد عليك.', 'wa_text' => 'مرحباً Land Istanbul، أرغب في قائمة التكاليف الكاملة لشراء عقار.',
    ];
    $ru = [
        'seo_title' => 'Налог на недвижимость в Турции 2027: калькулятор и ТАПУ',
        'description' => 'Налог на недвижимость в Турции с января 2027 года выше на 27,83%. Калькулятор: 0,2% в год для жилья в Стамбуле и сбор за ТАПУ 4%.',
        'tag' => 'Бесплатный калькулятор · ставки 2027', 'crumb' => 'Калькулятор налога на недвижимость',
        'h1' => 'Калькулятор налога на недвижимость в Турции 2027',
        'lead' => 'В Стамбуле и других мегаполисах жильё ежегодно облагается налогом 0,2% от налоговой стоимости в муниципалитете, а 1 января 2027 года эта стоимость выросла на 27,83%. При покупке платится сбор за ТАПУ 4% от заявленной цены (по закону 2% покупатель и 2% продавец) и сборы за услуги реестра: если покупает или продаёт иностранец, они выше. Рассчитайте оба платежа для своего объекта ниже, в турецких лирах.',
        'ex_h' => 'Примеры расчёта по ставкам 2027 года',
        'ex_p' => 'Условные цифры, не рыночные данные; расчёт по тем же ставкам, что и в калькуляторе выше: 2027 год для налогов, тариф 2026 года для сбора за услуги реестра.',
        'ex_a' => 'Ежегодный налог: квартира в Стамбуле с налоговой стоимостью {tv}', 'ex_b' => 'Расходы при покупке: объект по заявленной цене {p}',
        'ex_rows_a' => ['Налоговая стоимость в муниципалитете', 'Ставка для жилья в мегаполисе', 'Налог на недвижимость за год', 'Взнос на охрану культурного наследия (10% от налога)', 'Первый платёж (1 марта–31 мая)', 'Второй платёж (1–30 ноября)', 'Итого за год'],
        'ex_rows_b' => ['Сбор ТАПУ, всего 4%', 'Доля покупателя 2%', 'Доля продавца 2%', 'Сбор за услуги реестра (₺{i} × коэффициент {c}, тариф 2026)', 'Фиксированная доплата, если участвует иностранец (тариф 2026)', 'Покупатель платит при делении 2% + 2%', 'Покупатель платит, если берёт на себя все 4%'],
        'ex_dkv' => 'Дорогое жильё: при налоговой стоимости {tv} ежегодный налог составит {tax}, а налог на дорогое жильё добавит около {dkv} ({r} с суммы {ex} сверх порога {th}), если жильё не освобождено.',
        'rel_h' => 'Полезные материалы',
        'rel' => [['/blog/ru/title-deed-fee-turkey/', 'Сбор за тапу в Турции: 4%, заявленная цена и кто платит'], ['/blog/ru/turkish-citizenship-by-investment-2026/', 'Гражданство Турции за инвестиции в 2026 году: реальные расходы сверх $400 000'], ['/blog/ru/buy-land-in-istanbul/', 'Как купить землю в Стамбуле: зонирование, виды тапу и тревожные признаки'], ['/blog/ru/turkey-secure-payment-system-property-sales/', 'Система безопасных платежей при продаже недвижимости в Турции (с 1 декабря 2026 года)'], ['/blog/ru/tax-on-selling-property-in-turkey-non-resident/', 'Продаёте из-за рубежа? Налог при продаже недвижимости в Турции нерезидентом']],
        'tab_a' => 'Ежегодный налог', 'tab_b' => 'Расходы при покупке (ТАПУ)',
        'type' => 'Тип объекта', 'types' => ['res' => 'Жильё (квартира, вилла)', 'com' => 'Магазин, офис, другое здание', 'plot' => 'Участок под застройку (arsa)', 'field' => 'Сельхозземля (arazi)'],
        'where' => 'Где находится объект?', 'metro' => 'Стамбул или другой мегаполис', 'other' => 'Другой город',
        'tv' => 'Налоговая стоимость объекта (₺)', 'tv_hint' => 'Налоговая стоимость в муниципалитете (emlak vergi değeri), обычно значительно ниже рыночной цены. Узнайте в муниципалитете или по квитанции сбора ТАПУ. Не знаете? Введите цену, чтобы увидеть максимум.',
        'yr_q' => 'За какой год эта стоимость?', 'yr_a' => '2027', 'yr_b' => '2026 (прибавим рост 27,83%)', 'yr_out' => 'Налоговая стоимость в 2027 году: {v}',
        'annual' => 'Ежегодный налог на недвижимость', 'inst' => 'Платится двумя частями: до 31 мая и до 30 ноября', 'each' => 'каждая',
        'ck' => 'Плюс взнос на охрану культурного наследия — 10% от налога, взимается вместе с ним: {ck}. Итого за год: {tot}.',
        'dkv_h' => 'Налог на дорогое жильё', 'dkv_none' => 'Не начисляется: налоговая стоимость ниже ₺20 175 000 (порог 2027).', 'dkv_yes' => 'Может начисляться: налоговая стоимость выше ₺20 175 000. Освобождены единственное жильё в Турции и самое дешёвое из нескольких объектов выше порога. Декларация в феврале, оплата двумя частями.',
        'price' => 'Цена продажи в документе ТАПУ (₺)', 'price_hint' => 'Не может быть ниже налоговой стоимости объекта; занижение цены грозит штрафами.',
        'who' => 'Кто платит сбор ТАПУ?', 'split' => 'По закону: 2% покупатель + 2% продавец', 'buyer_all' => 'Покупатель платит все 4% (часто на практике)',
        'coef' => 'Местный коэффициент сбора реестра', 'coef_hint' => 'Устанавливается TKGM для каждого отделения, от 1 до 3; во всех районах Стамбула — 3 (HesapKurdu, 1 января 2027). Точная сумма — в день сделки.',
        'buyer' => 'Платит покупатель', 'seller' => 'Платит продавец', 'deed_fee' => 'Сбор ТАПУ', 'rf' => 'Сбор за услуги реестра (тариф 2026)',
        'extra_h' => 'Заложите также (для иностранцев)', 'extras' => ['Официальный отчёт об оценке (только при покупке ради гражданства)', 'Присяжный переводчик в отделении ТАПУ', 'Обязательная страховка от землетрясений (DASK)', 'Нотариальная доверенность, если покупаете из-за рубежа', 'НДС при покупке новостройки у застройщика (возможны льготы)'],
        'cta_h' => 'Нужны точные расходы по конкретному объекту?', 'cta_p' => 'Пришлите объект или бюджет. Мы проверим налоговую стоимость, ТАПУ и зонирование и бесплатно пришлём полный список расходов.',
        'interest' => 'Buying an apartment',
        'faq_h' => 'Частые вопросы иностранцев',
        'faq' => [
            ['Какой налог на недвижимость в Турции?', 'Налог платится ежегодно с налоговой стоимости в муниципалитете: 0,2% для жилья в мегаполисах, например в Стамбуле (0,1% в других местах), 0,4% для магазинов и офисов, 0,6% для участков под застройку и 0,2% для сельхозземли. Платится двумя частями — в мае и ноябре. Вместе с налогом муниципалитет взимает взнос на охрану культурного наследия — 10% от суммы налога.'],
            ['Налог считается от цены покупки?', 'Нет. Он считается от налоговой стоимости, которую устанавливает муниципалитет; обычно она ниже рыночной цены. При переоценке на 2026 год новая стоимость не могла превысить трёхкратную стоимость 2025 года, а с тех пор она растёт каждый январь на коэффициент переоценки: на 2027 год — 27,83%.'],
            ['Вырос ли налог на недвижимость в Турции в 2027 году?', 'Да. Ставки прежние, но 1 января 2027 года каждая налоговая стоимость выросла на 27,83%, то есть на полный коэффициент переоценки (Общее сообщение № 91, Официальная газета, 31 декабря 2026 года). Квартира в Стамбуле с налоговой стоимостью ₺5 000 000 в 2026 году теперь оценивается в ₺6 391 000, и налог составляет ₺12 782 в год вместо ₺10 000, плюс взнос 10%. Президент вправе снизить этот рост, но на 1 января 2027 года такого решения мы не нашли.'],
            ['Сколько стоит сбор ТАПУ в Турции в 2027 году?', '4% от заявленной цены, как и в 2026 году: по закону 2% платит покупатель и 2% продавец, но во многих сделках всё платит покупатель. Добавляется сбор за услуги реестра: по тарифу 2026 года это ₺2 227 × местный коэффициент плюс фиксированные ₺20 868 за объект, если покупатель или продавец — иностранец. На 2027 год HesapKurdu указывает базу ₺2 847 (1 января 2027 года); новую сумму доплаты для иностранцев на эту дату мы не нашли.'],
            ['Сколько всего стоит оформление покупки недвижимости в Турции для иностранца?', 'За один объект в начале 2027 года рассчитывайте на 2–4% от заявленной цены за сбор ТАПУ и не менее ₺27 549 сборов за услуги реестра (тариф 2026 года, местный коэффициент 3). Для квартиры за ₺10 000 000 это ₺227 549, если 4% делятся пополам, и ₺427 549, если всё платит покупатель. Отдельно — страховка от землетрясений, присяжный переводчик, комиссия агентства и отчёт об оценке при покупке ради гражданства; НДС возникает, только если продаёт застройщик или другая компания.'],
            ['Что такое налог на дорогое жильё?', 'Дополнительный ежегодный налог на жильё с налоговой стоимостью выше ₺20 175 000 в 2027 году (₺17 711 000 в 2026 году): 0,3%, 0,6% или 1% с части выше порога. Единственное жильё в Турции освобождено, а владелец нескольких объектов выше порога не платит за самый дешёвый из них. Жильё, превысившее порог в 2026 году, декларируют до 22 февраля 2027 года.'],
            ['Иностранцы платят такой же налог?', 'Да. Иностранные владельцы платят тот же ежегодный налог и тот же сбор ТАПУ 4%, что и граждане Турции. Выше только один платёж: если одна из сторон сделки — иностранец, кадастр прибавляет к сбору за услуги фиксированные ₺20 868 за объект (тариф TKGM на 2026 год). С 9 декабря 2024 года официальный отчёт об оценке нужен иностранцу только при покупке ради гражданства (циркуляр TKGM 2024/4).'],
            ['Когда платить налог на недвижимость в Турции и можно ли заплатить из-за рубежа?', 'Двумя частями: первая — с 1 марта по 31 мая, вторая — с 1 по 30 ноября. В 2027 году оба последних дня, понедельник 31 мая и вторник 30 ноября, рабочие. Платить можно в муниципалитете по месту объекта, на сайте муниципалитета, через e-Devlet или в банках-партнёрах, в том числе в интернет-банке, поэтому владельцы за границей обычно платят онлайн. За просрочку начисляются ежемесячные пени.'],
            ['Я купил или продал недвижимость в этом году: кто платит налог за этот год?', 'Налог за весь год продажи платит продавец; покупатель платит со следующего года и должен уведомить муниципалитет о покупке в том же году, а при покупке в октябре, ноябре или декабре — в течение трёх месяцев. Перед переоформлением тапу попросите подтверждение, что у продавца нет долга по налогу на недвижимость: по статье 30 Закона о налоге на недвижимость покупатель и продавец солидарно отвечают за налог, не уплаченный до даты передачи.'],
        ],
        'other_tool' => 'Продаёте? Рассчитайте налог с продажи →',
        'name' => 'Ваше имя', 'phone' => 'Телефон / WhatsApp', 'email' => 'Эл. почта', 'send' => 'Пришлите список расходов',
        'ok' => 'Спасибо! Мы свяжемся с вами в течение рабочего дня.', 'err' => 'Что-то пошло не так. Напишите нам в WhatsApp.', 'need' => 'Укажите телефон или e-mail.', 'sending' => 'Отправка…',
        'privacy' => 'Мы используем ваши данные только для ответа вам.', 'wa_text' => 'Здравствуйте, Land Istanbul! Хочу получить полный список расходов на покупку недвижимости.',
    ];
    $all = ['en' => $en, 'ar' => $ar, 'ru' => $ru];
    return $all[$lang] ?? $en;
}

/**
 * Static sections under the calculator (rate table, total buying costs, payment calendar, 2027 revaluation, sources).
 * Figures come from PT_DATA through the {placeholders}; every rule is in the sources list. Added 21 Dec 2026.
 */
function pt_s($lang) {
    $en = [
        'rates_h' => 'Property tax rates in Turkey in 2027',
        'rates_p' => 'In 2027 a home in Istanbul or another metropolitan city pays property tax of 0.2% of its municipal tax value, the same rate as in 2026; in the other provinces the rate is half of that, 0.1%. Building plots pay the most: 0.6% in metropolitan cities and 0.3% elsewhere. Foreign and Turkish owners pay the same rates.',
        'rates_cols' => ['Property type', 'Istanbul and other metropolitan cities', 'Other provinces', 'Example: yearly tax in Istanbul on a tax value of {tv}'],
        'rates_note' => 'The municipality adds a cultural heritage contribution of 10% of the tax. Yalova, for example, is not a metropolitan municipality, so a property there pays half of what the same tax value pays in Istanbul or Bursa; see our <a href="/blog/buy-property-in-yalova-as-a-foreigner/">guide to buying in Yalova</a>. Municipalities set new tax values for 2026, and Law No. 7566 capped them at three times the 2025 value, so ₺900,000 in 2025 could become ₺2,700,000 at most. The 2027 value is that 2026 value plus 27.83%.',
        'cost_h' => 'What does a foreign buyer pay in total? (2027)',
        'cost_p' => 'For a flat declared at {p}, a foreign buyer pays {split} at the land registry if the title deed fee is split 2% + 2%, and {all} if the buyer covers all 4%. Both totals include {rft} in service fees by the 2026 tariff; expect a little more in 2027. Insurance, the translator, the agent and, for citizenship, the valuation report come on top, and a new home from a developer can carry VAT.',
        'cost_cols' => ['Cost', 'Amount (1 January 2027)', 'Who pays, and when'],
        'cost_rows' => [
            ['Title deed fee (tapu harcı)', '4% of the declared price', 'By law 2% buyer and 2% seller; in many sales the buyer pays all 4%. Paid before signing.'],
            ['Land registry service fee (döner sermaye)', '2026 tariff: ₺2,227 × the local coefficient, ₺6,681 in Istanbul. Reported for 2027: ₺2,847, so ₺8,541 in Istanbul', 'Collected with the application. Agree in the contract who pays it.'],
            ['Fixed extra when a foreigner is a party', '₺20,868 per property in the 2026 tariff; 2027 amount not found yet on 1 January', 'Added to the service fee when the buyer or the seller is a foreigner.'],
            ['Compulsory earthquake insurance (DASK)', '₺924–₺3,569 a year for a 100 m² reinforced-concrete flat, depending on the risk group (January 2027 values, before discounts)', 'The buyer takes out a new policy.'],
            ['Valuation report', 'From ₺21,450 for a home of up to 149 m² (2027 minimum tariff, before VAT)', 'Only for a Turkish citizenship purchase.'],
            ['VAT on a new home', 'Usually 10% up to 150 m² net and 20% on the area above that', 'Only when a developer or another business sells. A non-resident foreign buyer can be exempt on the first sale.'],
            ['Agent\'s fee', 'At most 4% of the price plus VAT, in total', 'Shared equally between buyer and seller unless the contracts say otherwise.'],
            ['Sworn translator, power of attorney', 'Quoted case by case', 'If you do not speak Turkish, or buy from abroad through a representative.'],
            ['Property tax for the year of purchase', '₺0 for the buyer', 'The seller owes the whole year; you pay from the next year.'],
        ],
        'cost_note' => 'Some guides count the ₺20,868 twice when both sides are foreigners. The tariff sets it per property, so ask the land registry office for the exact amount before the appointment. The <a href="/blog/title-deed-fee-turkey/">title deed fee guide</a> explains the declared price and the penalty for declaring less, and the <a href="/blog/buy-apartment-in-istanbul-as-a-foreigner/">guide to buying an apartment in Istanbul</a> lists the VAT exemption conditions.',
        'cal_h' => 'When to pay property tax: 2027 calendar',
        'cal_p' => 'Property tax in Turkey is paid in two instalments a year: the first between 1 March and 31 May, the second between 1 and 30 November. If the last day falls on a weekend, payment stays open until the next working day. The dates below come from the tax calendar for 2027.',
        'cal_cols' => ['Date', 'What happens'],
        'cal_rows' => [
            ['1 January 2027', 'Tax values rose by 27.83%. Whoever bought during 2026 is now the taxpayer.'],
            ['By 22 February', 'Return for the valuable housing tax, only for homes whose tax value was above {th} in 2026 and that are not exempt (20 February is a Saturday).'],
            ['By 1 March', 'First instalment of the valuable housing tax.'],
            ['1–31 March', 'Yearly income tax return for rent collected in 2026, if it is above the exemption.'],
            ['1 March–31 May', 'First instalment of the property tax and the 10% contribution.'],
            ['By 31 August', 'Second instalment of the valuable housing tax.'],
            ['1–30 November', 'Second instalment of the property tax.'],
            ['After you buy', 'Notify the municipality within the year of purchase, or within three months if you bought in October, November or December.'],
        ],
        'cal_note' => 'Property tax goes to the municipality where the property is: at its cash desk, on its website, through e-Devlet or with your bank\'s app, so owners abroad can pay online. If you let the home, our guide to <a href="/blog/rental-income-tax-turkey-non-resident/">rental income tax for owners abroad</a> explains the March return.',
        'rev_h' => 'How much did property tax rise on 1 January 2027?',
        'rev_p' => 'On 1 January 2027 every municipal tax value in Turkey rose by {rv}, the full revaluation rate, so the property tax on the same home is about 28% higher than in 2026. The tax rates did not change. General Communiqué No. 91 (Official Gazette, 31 December 2026) confirms the increase and drops the part of a value under ₺1,000: in its own example ₺3,200,000 becomes ₺4,090,000.',
        'rev_cols' => ['Home in Istanbul, tax value in 2026', 'Tax value in 2027', 'Paid per year in 2026', 'Paid per year in 2027'],
        'rev_note' => 'Yearly amounts include the 10% contribution. Before Law No. 7566 (December 2025) only half of the revaluation rate was applied. The President can lower the increase; we found no such decision on 1 January 2027. The tax value is also the lowest base for the title deed fee: a sale in 2027 of a home valued at {tv} in 2026 cannot be charged on less than {tv27}.',
        'dv_h' => 'Valuable housing tax in 2027: limits, rates and who files in February',
        'dv_p' => 'In 2027 Turkey\'s valuable housing tax (değerli konut vergisi) applies to homes with a municipal tax value above {th}, up from {thp} in 2026. Only the part above the limit is taxed, at 0.3%, 0.6% or 1%. The limit rose by 13.915%, half as much as the tax values themselves, so more homes come above it each year.',
        'dv_cols' => ['Tax value in 2027', 'Tax per year', 'Same band in 2026'],
        'dv_w' => ['up' => 'Up to {a}', 'rng' => '{a} to {b}', 'ab' => 'Above {a}', 'none' => 'None', 'one' => '{r} of the part above {a}', 'more' => '{c} + {r} of the part above {a}'],
        'dv_note' => '<strong>Who files in February 2027?</strong> The first return comes in the year after a home passes the limit. Homes above {thp} in 2026 are declared to the tax office by Monday 22 February 2027, and the tax is paid in two equal instalments, by 1 March and 31 August. A home that passes the limit for the first time in 2027 follows in February 2028.</p><p class="pt-note"><strong>Who does not pay?</strong> An owner whose only home in Turkey it is, and an owner of several homes for the cheapest one above the limit, so the tax really starts with a second home above it. Owners of several homes notify the tax office by the same date.</p><p class="pt-note"><strong>Example:</strong> you own two homes above the limit. The cheaper one is exempt; the other had a tax value of {x26} in 2026, so {x27} in 2027, and pays about {xt}: 0.3% of the {xd} above the limit. We apply the method advisers described for the 2026 return, so confirm your own case with the tax office or an accountant.',
        'for_q' => 'Is the buyer or the seller a foreigner?', 'for_y' => 'Yes: adds a fixed ₺20,868 per property (2026 tariff)', 'for_n' => 'No, both are Turkish citizens',
        'src_h' => 'Sources', 'src_note' => 'General information, not tax advice. Rates checked on 1 January 2027.',
        'src' => [
            'law' => 'Property Tax Law No. 1319: rates, instalments, yearly increase of tax values (Lexpera, consolidated text)',
            'pwc' => 'PwC Türkiye: property tax rates for 2026',
            'k89' => 'General Communiqué No. 89: cap on the 2026 tax values (Official Gazette, 31 December 2025)',
            'k91' => 'General Communiqué No. 91: 2027 tax values and valuable housing tax limits (Official Gazette, 31 December 2026, No. 33477)',
            'k88' => 'General Communiqué No. 88: valuable housing tax limits for 2026 (Official Gazette, 31 December 2025)',
            'cal' => 'Tax calendar for 2027: returns and instalments (Alomaliye, PDF)',
            'bb' => 'Valuable housing tax: who files, exemptions and method for the 2026 return (Boğaziçi Bağımsız Denetim, 18 February 2026)',
            'dny' => 'Who files for the first time in February 2027 (Dünya, 13 August 2026)',
            'gib' => 'Revenue Administration notice on the valuable housing tax return and instalments (February 2026)',
            'katki' => 'Regulation on the 10% cultural heritage contribution (Official Gazette, 22 August 2015)',
            'vuk' => 'Tax Procedure General Communiqué No. 599: revaluation rate of 27.83%, applied in full to tax values (Hukukçular Evi, 24 November 2026)',
            'tkgm' => 'TKGM service fee tariff for 2026, VAT included (official PDF)',
            'hk' => 'Land registry base fee reported for 2027 and the coefficient in Istanbul (HesapKurdu, 1 January 2027)',
            'c244' => 'TKGM Circular 2024/4: valuation report only for citizenship purchases (official PDF)',
            'dask' => 'DASK: earthquake insurance tariff and unit values',
            'dask27' => 'Earthquake insurance premiums from 1 January 2027 by risk group (Endeks24, 27 December 2026)',
            'spk' => 'Minimum valuation fee tariff for 2027 (Official Gazette, 31 December 2026, via Alomaliye)',
            'i2' => 'Payment channels for the property tax (Milliyet Uzmanpara, 3 November 2026)',
            'vat' => 'VAT rates on home sales (Tahancı law office, 11 October 2026)',
        ],
    ];
    $ar = [
        'rates_h' => 'نسب الضرائب العقارية في تركيا 2027',
        'rates_p' => 'في عام 2027 يدفع المسكن في إسطنبول أو أي مدينة كبرى أخرى ضريبة عقار قدرها 0.2% من قيمته الضريبية لدى البلدية، وهي نسبة 2026 نفسها، أما في بقية الولايات فالنسبة نصف ذلك، أي 0.1%. وأعلى نسبة هي على أراضي البناء: 0.6% في المدن الكبرى و0.3% في غيرها. ويدفع المالك الأجنبي والمالك التركي النسب نفسها.',
        'rates_cols' => ['نوع العقار', 'إسطنبول والمدن الكبرى الأخرى', 'بقية الولايات', 'مثال: الضريبة السنوية في إسطنبول على قيمة ضريبية قدرها {tv}'],
        'rates_note' => 'تضيف البلدية مساهمة لحماية التراث الثقافي بنسبة 10% من الضريبة. ويالوفا مثلاً ليست ضمن بلديات المدن الكبرى، لذلك يدفع العقار فيها نصف ما يدفعه عقار بالقيمة الضريبية نفسها في إسطنبول أو بورصة؛ راجع <a href="/blog/ar/buy-property-in-yalova-as-a-foreigner/">دليل الشراء في يالوفا</a>. وقد حددت البلديات قيماً ضريبية جديدة لعام 2026، ووضع لها القانون رقم 7566 سقفاً هو ثلاثة أضعاف قيمة 2025، فالقيمة التي كانت 900,000 ليرة في 2025 تصل إلى 2,700,000 ليرة كحد أقصى. وقيمة 2027 هي قيمة 2026 مضافاً إليها 27.83%.',
        'cost_h' => 'كم يدفع المشتري الأجنبي إجمالاً؟ (2027)',
        'cost_p' => 'عند شراء شقة بسعر مصرّح به قدره {p} يدفع المشتري الأجنبي في دائرة الطابو {split} إذا قُسّمت رسوم الطابو 2% + 2%، و{all} إذا تحمّل الـ4% كاملة. ويشمل المبلغان {rft} رسوم خدمة بتعرفة 2026، وتوقّع مبلغاً أعلى قليلاً في 2027. ويُضاف إليهما التأمين والمترجم وعمولة الوسيط، وتقرير التقييم عند الشراء بهدف الجنسية، وقد تُفرض ضريبة القيمة المضافة على المسكن الجديد من المطوّر.',
        'cost_cols' => ['البند', 'المبلغ (1 يناير 2027)', 'من يدفع ومتى'],
        'cost_rows' => [
            ['رسوم الطابو (tapu harcı)', '4% من السعر المصرّح به', 'قانوناً 2% على المشتري و2% على البائع، وفي كثير من الصفقات يدفع المشتري الـ4% كاملة. تُدفع قبل التوقيع.'],
            ['رسوم خدمة السجل العقاري (döner sermaye)', 'تعرفة 2026: 2,227 ليرة × المعامل المحلي، أي 6,681 ليرة في إسطنبول. والمبلغ المذكور لعام 2027: 2,847 ليرة، أي 8,541 ليرة في إسطنبول', 'تُحصَّل مع الطلب. اتفقا في العقد على من يدفعها.'],
            ['مبلغ إضافي ثابت إذا كان أحد الطرفين أجنبياً', '20,868 ليرة لكل عقار في تعرفة 2026؛ ولم نجد مبلغ 2027 حتى 1 يناير', 'يُضاف إلى رسوم الخدمة سواء كان الأجنبي هو المشتري أو البائع.'],
            ['تأمين الزلازل الإلزامي (DASK)', 'من 924 إلى 3,569 ليرة سنوياً لشقة خرسانية مساحتها 100 م² بحسب مجموعة الخطر (قيم يناير 2027 قبل الخصومات)', 'يستخرج المشتري وثيقة جديدة باسمه.'],
            ['تقرير التقييم', 'ابتداءً من 21,450 ليرة لمسكن حتى 149 م² (الحد الأدنى لتعرفة 2027، قبل ضريبة القيمة المضافة)', 'فقط عند الشراء بهدف الجنسية التركية.'],
            ['ضريبة القيمة المضافة على المسكن الجديد', 'عادةً 10% حتى 150 م² صافية و20% على المساحة الزائدة عنها', 'فقط إذا كان البائع مطوّراً أو منشأة تجارية. ويمكن إعفاء المشتري الأجنبي غير المقيم في أول بيع.'],
            ['عمولة الوسيط العقاري', '4% من السعر كحد أقصى للطرفين معاً، تُضاف إليها ضريبة القيمة المضافة', 'تُقسم بالتساوي بين المشتري والبائع ما لم تنص العقود على غير ذلك.'],
            ['المترجم المحلّف والوكالة', 'بحسب كل حالة', 'إذا كنت لا تتحدث التركية، أو تشتري من الخارج عبر وكيل.'],
            ['ضريبة العقار عن سنة الشراء', '0 ليرة على المشتري', 'يدفع البائع ضريبة السنة كاملة، وتبدأ أنت من السنة التالية.'],
        ],
        'cost_note' => 'تحتسب بعض الأدلة مبلغ 20,868 ليرة مرتين إذا كان الطرفان أجنبيين، بينما تحدده التعرفة لكل عقار، لذلك اسأل دائرة الطابو عن المبلغ الدقيق قبل الموعد. ويشرح <a href="/blog/ar/title-deed-fee-turkey/">دليل رسوم الطابو</a> السعر المصرّح به وغرامة التصريح بأقل منه، ويذكر <a href="/blog/ar/buy-apartment-in-istanbul-as-a-foreigner/">دليل شراء شقة في إسطنبول</a> شروط الإعفاء من ضريبة القيمة المضافة.',
        'cal_h' => 'متى تُدفع ضريبة العقار؟ مواعيد 2027',
        'cal_p' => 'تُدفع ضريبة العقار في تركيا على قسطين كل عام: الأول بين 1 مارس و31 مايو، والثاني بين 1 و30 نوفمبر. وإذا صادف آخر يوم عطلة نهاية الأسبوع امتد الدفع إلى يوم العمل التالي. والتواريخ أدناه مأخوذة من التقويم الضريبي لعام 2027.',
        'cal_cols' => ['التاريخ', 'ما الذي يحدث'],
        'cal_rows' => [
            ['1 يناير 2027', 'ارتفعت القيم الضريبية بنسبة 27.83%، وأصبح من اشترى خلال 2026 هو المكلّف بالضريبة.'],
            ['حتى 22 فبراير', 'إقرار ضريبة المساكن عالية القيمة، فقط للمساكن غير المعفاة التي تجاوزت قيمتها الضريبية {th} في 2026 (20 فبراير يوم سبت).'],
            ['حتى 1 مارس', 'القسط الأول من ضريبة المساكن عالية القيمة.'],
            ['1–31 مارس', 'إقرار ضريبة الدخل السنوي عن الإيجارات المحصّلة في 2026 إذا تجاوزت حد الإعفاء.'],
            ['1 مارس–31 مايو', 'القسط الأول من ضريبة العقار ومساهمة الـ10%.'],
            ['حتى 31 أغسطس', 'القسط الثاني من ضريبة المساكن عالية القيمة.'],
            ['1–30 نوفمبر', 'القسط الثاني من ضريبة العقار.'],
            ['بعد الشراء', 'أبلغ البلدية خلال سنة الشراء، أو خلال ثلاثة أشهر إذا اشتريت في أكتوبر أو نوفمبر أو ديسمبر.'],
        ],
        'cal_note' => 'تُدفع ضريبة العقار للبلدية التي يقع فيها العقار: في صندوقها أو عبر موقعها أو بوابة e-Devlet أو تطبيق البنك، لذلك يستطيع المالك المقيم في الخارج الدفع عبر الإنترنت. وإذا كنت تؤجّر المسكن فدليلنا عن <a href="/blog/ar/rental-income-tax-turkey-non-resident/">ضريبة دخل الإيجار لغير المقيمين</a> يشرح إقرار مارس.',
        'rev_h' => 'كم ارتفعت ضريبة العقار في 1 يناير 2027؟',
        'rev_p' => 'في 1 يناير 2027 ارتفعت كل قيمة ضريبية لدى البلديات في تركيا بنسبة {rv}، أي بكامل معدل إعادة التقييم، فأصبحت ضريبة المسكن نفسه أعلى بنحو 28% من 2026. أما نسب الضريبة فلم تتغير. ويؤكد البلاغ العام رقم 91 (الجريدة الرسمية، 31 ديسمبر 2026) هذه الزيادة ويُسقط من القيمة ما يقل عن 1,000 ليرة: ففي المثال الوارد فيه تصبح 3,200,000 ليرة 4,090,000 ليرة.',
        'rev_cols' => ['مسكن في إسطنبول، القيمة الضريبية في 2026', 'القيمة الضريبية في 2027', 'المدفوع سنوياً في 2026', 'المدفوع سنوياً في 2027'],
        'rev_note' => 'المبالغ السنوية تشمل مساهمة الـ10%. وقبل القانون رقم 7566 (ديسمبر 2025) كان يُطبّق نصف المعدل فقط. ويحق لرئيس الجمهورية خفض هذه الزيادة، لكننا لم نجد قراراً كهذا في 1 يناير 2027. والقيمة الضريبية هي أيضاً أدنى أساس لرسوم الطابو: فإذا بيع في 2027 مسكن كانت قيمته {tv} في 2026، لا تُحسب الرسوم على أقل من {tv27}.',
        'dv_h' => 'ضريبة المساكن عالية القيمة في 2027: الحد والنسب ومن يقدّم الإقرار في فبراير',
        'dv_p' => 'في 2027 تُفرض ضريبة المساكن عالية القيمة في تركيا (değerli konut vergisi) على المساكن التي تتجاوز قيمتها الضريبية لدى البلدية {th}، بعد أن كان الحد {thp} في 2026. ولا يخضع للضريبة إلا الجزء الزائد عن الحد، بنسبة 0.3% أو 0.6% أو 1%. وقد ارتفع الحد بنسبة 13.915%، أي نصف ارتفاع القيم الضريبية نفسها، لذلك يتجاوزه عدد أكبر من المساكن كل عام.',
        'dv_cols' => ['القيمة الضريبية في 2027', 'الضريبة السنوية', 'الشريحة نفسها في 2026'],
        'dv_w' => ['up' => 'حتى {a}', 'rng' => 'من {a} إلى {b}', 'ab' => 'أكثر من {a}', 'none' => 'لا ضريبة', 'one' => '{r} على الجزء الزائد عن {a}', 'more' => '{c} + {r} على الجزء الزائد عن {a}'],
        'dv_note' => '<strong>من يقدّم الإقرار في فبراير 2027؟</strong> يُقدَّم أول إقرار في السنة التالية لتجاوز المسكن الحد. فالمساكن التي تجاوزت قيمتها {thp} في 2026 يُصرَّح بها لدى دائرة الضرائب حتى الإثنين 22 فبراير 2027، وتُدفع الضريبة على قسطين متساويين، حتى 1 مارس وحتى 31 أغسطس. أما المسكن الذي يتجاوز الحد لأول مرة في 2027 فيأتي دوره في فبراير 2028.</p><p class="pt-note"><strong>من لا يدفع؟</strong> من كان هذا مسكنه الوحيد في تركيا، ومن يملك عدة مساكن لا يدفع عن أقلها قيمة بين المساكن التي تتجاوز الحد، أي أن الضريبة تبدأ عملياً من المسكن الثاني فوق الحد. ويُبلغ من يملك عدة مساكن دائرة الضرائب في الموعد نفسه.</p><p class="pt-note"><strong>مثال:</strong> تملك مسكنين فوق الحد. الأقل قيمة معفى، والآخر كانت قيمته الضريبية {x26} في 2026 فأصبحت {x27} في 2027، فيدفع نحو {xt}: أي 0.3% من مبلغ {xd} الزائد عن الحد. وقد طبّقنا الطريقة التي شرحها المستشارون لإقرار 2026، لذلك تأكد من حالتك لدى دائرة الضرائب أو محاسب.',
        'for_q' => 'هل المشتري أو البائع أجنبي؟', 'for_y' => 'نعم: يُضاف مبلغ ثابت 20,868 ليرة لكل عقار (تعرفة 2026)', 'for_n' => 'لا، الطرفان مواطنان تركيان',
        'src_h' => 'المصادر', 'src_note' => 'معلومات عامة وليست استشارة ضريبية. روجعت الأسعار في 1 يناير 2027.',
        'src' => [
            'law' => 'قانون ضريبة العقار رقم 1319: النسب والأقساط والزيادة السنوية للقيم الضريبية (Lexpera، النص الموحّد)',
            'pwc' => 'PwC Türkiye: نسب ضريبة العقار لعام 2026',
            'k89' => 'البلاغ العام رقم 89: سقف القيم الضريبية لعام 2026 (الجريدة الرسمية، 31 ديسمبر 2025)',
            'k91' => 'البلاغ العام رقم 91: القيم الضريبية وحدود ضريبة المساكن عالية القيمة لعام 2027 (الجريدة الرسمية، 31 ديسمبر 2026، العدد 33477)',
            'k88' => 'البلاغ العام رقم 88: حدود ضريبة المساكن عالية القيمة لعام 2026 (الجريدة الرسمية، 31 ديسمبر 2025)',
            'gib' => 'إعلان إدارة الإيرادات عن إقرار ضريبة المساكن عالية القيمة وأقساطها (فبراير 2026)',
            'katki' => 'لائحة مساهمة حماية التراث الثقافي بنسبة 10% (الجريدة الرسمية، 22 أغسطس 2015)',
            'vuk' => 'البلاغ العام رقم 599: معدل إعادة التقييم 27.83% ويُطبّق كاملاً على القيم الضريبية (Hukukçular Evi، 24 نوفمبر 2026)',
            'cal' => 'التقويم الضريبي لعام 2027: مواعيد الإقرارات والأقساط (Alomaliye، ملف PDF)',
            'bb' => 'ضريبة المساكن عالية القيمة: من يقدّم الإقرار والإعفاءات وطريقة حساب إقرار 2026 (Boğaziçi Bağımsız Denetim، 18 فبراير 2026)',
            'dny' => 'من يقدّم الإقرار لأول مرة في فبراير 2027 (Dünya، 13 أغسطس 2026)',
            'tkgm' => 'تعرفة رسوم الخدمة لدى TKGM لعام 2026 شاملة ضريبة القيمة المضافة (ملف PDF رسمي)',
            'hk' => 'المبلغ الأساسي المذكور لعام 2027 ومعامل إسطنبول (HesapKurdu، 1 يناير 2027)',
            'c244' => 'تعميم TKGM رقم 2024/4: تقرير التقييم لشراء الجنسية فقط (ملف PDF رسمي)',
            'dask' => 'DASK: تعرفة تأمين الزلازل وقيم المتر المربع',
            'dask27' => 'أقساط تأمين الزلازل من 1 يناير 2027 بحسب مجموعة الخطر (Endeks24، 27 ديسمبر 2026)',
            'spk' => 'الحد الأدنى لتعرفة أتعاب التقييم لعام 2027 (الجريدة الرسمية، 31 ديسمبر 2026، عبر Alomaliye)',
            'i2' => 'طرق دفع ضريبة العقار (Milliyet Uzmanpara، 3 نوفمبر 2026)',
            'vat' => 'نسب ضريبة القيمة المضافة على بيع المساكن (مكتب Tahancı للمحاماة، 11 أكتوبر 2026)',
        ],
    ];
    $ru = [
        'rates_h' => 'Ставки налога на недвижимость в Турции в 2027 году',
        'rates_p' => 'В 2027 году жильё в Стамбуле и других мегаполисах облагается ежегодным налогом 0,2% от налоговой стоимости в муниципалитете, как и в 2026 году, в остальных провинциях ставка вдвое ниже — 0,1%. Самая высокая ставка у участков под застройку: 0,6% в мегаполисах и 0,3% в других местах. Иностранцы и граждане Турции платят по одинаковым ставкам.',
        'rates_cols' => ['Тип объекта', 'Стамбул и другие мегаполисы', 'Остальные провинции', 'Пример: налог в год в Стамбуле при налоговой стоимости {tv}'],
        'rates_note' => 'К налогу муниципалитет добавляет взнос на охрану культурного наследия — 10% от его суммы. Ялова, например, не относится к мегаполисам, поэтому объект там платит вдвое меньше, чем объект с той же налоговой стоимостью в Стамбуле или Бурсе; подробнее — в нашем <a href="/blog/ru/buy-property-in-yalova-as-a-foreigner/">гиде по покупке в Ялове</a>. На 2026 год муниципалитеты установили новые налоговые стоимости, а Закон № 7566 ограничил их трёхкратной стоимостью 2025 года, то есть ₺900 000 в 2025 году могли стать максимум ₺2 700 000. Стоимость 2027 года — это стоимость 2026 года плюс 27,83%.',
        'cost_h' => 'Сколько всего платит покупатель-иностранец? (2027)',
        'cost_p' => 'При заявленной цене квартиры {p} покупатель-иностранец платит в кадастре {split}, если сбор за ТАПУ делится 2% + 2%, и {all}, если берёт на себя все 4%. В обе суммы входят {rft} сборов за услуги реестра по тарифу 2026 года; в 2027 году ожидайте немного больше. Отдельно оплачиваются страховка, переводчик, агентство и, при покупке ради гражданства, отчёт об оценке; при покупке новостройки у застройщика может добавиться НДС.',
        'cost_cols' => ['Расход', 'Сумма (1 января 2027 года)', 'Кто и когда платит'],
        'cost_rows' => [
            ['Сбор за ТАПУ (tapu harcı)', '4% от заявленной цены', 'По закону 2% покупатель и 2% продавец; во многих сделках все 4% платит покупатель. Оплачивается до подписания.'],
            ['Сбор за услуги реестра (döner sermaye)', 'Тариф 2026 года: ₺2 227 × местный коэффициент, ₺6 681 в Стамбуле. На 2027 год указывают ₺2 847, то есть ₺8 541 в Стамбуле', 'Взимается при подаче заявки. Укажите в договоре, кто его платит.'],
            ['Фиксированная доплата, если одна из сторон — иностранец', '₺20 868 за каждый объект по тарифу 2026 года; сумму на 2027 год на 1 января мы не нашли', 'Прибавляется к сбору за услуги, когда иностранец покупает или продаёт.'],
            ['Обязательная страховка от землетрясений (DASK)', '₺924–₺3 569 в год за квартиру 100 м² в железобетонном доме, в зависимости от группы риска (значения января 2027 года, без скидок)', 'Покупатель оформляет новый полис на себя.'],
            ['Отчёт об оценке', 'От ₺21 450 за жильё до 149 м² (минимальный тариф 2027 года, без НДС)', 'Только при покупке ради гражданства Турции.'],
            ['НДС на новое жильё', 'Обычно 10% до 150 м² чистой площади и 20% с площади сверх этого', 'Только если продаёт застройщик или другая компания. Иностранец-нерезидент может быть освобождён при первой продаже.'],
            ['Комиссия агентства', 'Не более 4% от цены плюс НДС на обе стороны вместе', 'Делится поровну между покупателем и продавцом, если договоры не предусматривают иное.'],
            ['Присяжный переводчик, доверенность', 'По запросу', 'Если вы не говорите по-турецки или покупаете из-за рубежа через представителя.'],
            ['Налог на недвижимость за год покупки', '₺0 для покупателя', 'За весь год платит продавец; вы платите со следующего года.'],
        ],
        'cost_note' => 'Некоторые гиды считают ₺20 868 дважды, если иностранцы — обе стороны. В тарифе сумма указана за объект, поэтому уточните точный размер в отделении кадастра до назначенной даты. О заявленной цене и штрафе за её занижение — в <a href="/blog/ru/title-deed-fee-turkey/">гиде по сбору за тапу</a>, об условиях освобождения от НДС — в <a href="/blog/ru/buy-apartment-in-istanbul-as-a-foreigner/">гиде по покупке квартиры в Стамбуле</a>.',
        'cal_h' => 'Когда платить налог на недвижимость: календарь 2027 года',
        'cal_p' => 'Налог на недвижимость в Турции платят двумя частями в год: первую с 1 марта по 31 мая, вторую с 1 по 30 ноября. Если последний день выпадает на выходной, срок продлевается до следующего рабочего дня. Даты ниже — из налогового календаря на 2027 год.',
        'cal_cols' => ['Дата', 'Что происходит'],
        'cal_rows' => [
            ['1 января 2027', 'Налоговые стоимости выросли на 27,83%. Плательщиком стал тот, кто купил объект в 2026 году.'],
            ['До 22 февраля', 'Декларация по налогу на дорогое жильё — только для неосвобождённого жилья, стоимость которого в 2026 году была выше {th} (20 февраля — суббота).'],
            ['До 1 марта', 'Первая часть налога на дорогое жильё.'],
            ['1–31 марта', 'Годовая декларация о доходах за аренду, полученную в 2026 году, если она выше необлагаемой суммы.'],
            ['1 марта–31 мая', 'Первая часть налога на недвижимость и взноса 10%.'],
            ['До 31 августа', 'Вторая часть налога на дорогое жильё.'],
            ['1–30 ноября', 'Вторая часть налога на недвижимость.'],
            ['После покупки', 'Уведомите муниципалитет в течение года покупки, а при покупке в октябре, ноябре или декабре — в течение трёх месяцев.'],
        ],
        'cal_note' => 'Налог на недвижимость платят в муниципалитет, где находится объект: в кассе, на его сайте, через e-Devlet или приложение банка, поэтому владельцы за границей могут платить онлайн. Если вы сдаёте жильё, мартовскую декларацию объясняет наш гид о <a href="/blog/ru/rental-income-tax-turkey-non-resident/">налоге с аренды для нерезидентов</a>.',
        'rev_h' => 'Насколько вырос налог на недвижимость 1 января 2027 года?',
        'rev_p' => '1 января 2027 года каждая налоговая стоимость в Турции выросла на {rv} — на полный коэффициент переоценки, поэтому налог на то же жильё примерно на 28% выше, чем в 2026 году. Сами ставки не изменились. Общее сообщение № 91 (Официальная газета, 31 декабря 2026 года) подтверждает рост и отбрасывает часть стоимости меньше ₺1 000: в его собственном примере ₺3 200 000 превращаются в ₺4 090 000.',
        'rev_cols' => ['Жильё в Стамбуле, налоговая стоимость в 2026', 'Налоговая стоимость в 2027', 'К оплате за 2026 год', 'К оплате за 2027 год'],
        'rev_note' => 'Годовые суммы включают взнос 10%. До Закона № 7566 (декабрь 2025) применялась лишь половина коэффициента. Президент вправе снизить этот рост; на 1 января 2027 года такого решения мы не нашли. Налоговая стоимость — ещё и минимальная база для сбора за ТАПУ: при продаже в 2027 году жилья со стоимостью {tv} в 2026 году сбор не могут посчитать с суммы меньше {tv27}.',
        'dv_h' => 'Налог на дорогое жильё в 2027 году: порог, ставки и кто подаёт декларацию в феврале',
        'dv_p' => 'В 2027 году налог на дорогое жильё в Турции (değerli konut vergisi) касается жилья с налоговой стоимостью в муниципалитете выше {th}; в 2026 году порог был {thp}. Облагается только часть выше порога: 0,3%, 0,6% или 1%. Порог вырос на 13,915%, вдвое меньше, чем сами налоговые стоимости, поэтому с каждым годом его превышает больше домов и квартир.',
        'dv_cols' => ['Налоговая стоимость в 2027', 'Налог в год', 'Та же ступень в 2026'],
        'dv_w' => ['up' => 'До {a}', 'rng' => '{a} – {b}', 'ab' => 'Выше {a}', 'none' => 'Нет', 'one' => '{r} с части выше {a}', 'more' => '{c} + {r} с части выше {a}'],
        'dv_note' => '<strong>Кто подаёт декларацию в феврале 2027 года?</strong> Первую декларацию подают в году, следующем за превышением порога. Жильё, стоимость которого в 2026 году была выше {thp}, декларируют в налоговой инспекции до понедельника, 22 февраля 2027 года, а налог платят двумя равными частями: до 1 марта и до 31 августа. Если порог впервые превышен в 2027 году, декларация подаётся в феврале 2028 года.</p><p class="pt-note"><strong>Кто не платит?</strong> Владелец единственного жилья в Турции, а также владелец нескольких объектов — за самый дешёвый из тех, что выше порога; то есть на деле налог начинается со второго объекта выше порога. Владельцы нескольких объектов уведомляют налоговую инспекцию в тот же срок.</p><p class="pt-note"><strong>Пример:</strong> у вас два объекта выше порога. Более дешёвый освобождён; налоговая стоимость второго была {x26} в 2026 году и стала {x27} в 2027 году, налог — около {xt}: 0,3% с {xd} выше порога. Мы применили порядок, который консультанты описали для декларации 2026 года, поэтому уточните свой случай в налоговой инспекции или у бухгалтера.',
        'for_q' => 'Покупатель или продавец — иностранец?', 'for_y' => 'Да: фиксированная доплата ₺20 868 за объект (тариф 2026)', 'for_n' => 'Нет, обе стороны — граждане Турции',
        'src_h' => 'Источники', 'src_note' => 'Общая информация, не налоговая консультация. Ставки проверены 1 января 2027 года.',
        'src' => [
            'law' => 'Закон о налоге на недвижимость № 1319: ставки, сроки оплаты, ежегодный рост налоговой стоимости (Lexpera, сводный текст)',
            'pwc' => 'PwC Türkiye: ставки налога на недвижимость на 2026 год',
            'k89' => 'Общее сообщение № 89: предел налоговой стоимости на 2026 год (Официальная газета, 31 декабря 2025)',
            'k91' => 'Общее сообщение № 91: налоговая стоимость и пороги налога на дорогое жильё на 2027 год (Официальная газета, 31 декабря 2026, № 33477)',
            'k88' => 'Общее сообщение № 88: пороги налога на дорогое жильё на 2026 год (Официальная газета, 31 декабря 2025)',
            'gib' => 'Объявление налогового управления о декларации и сроках уплаты налога на дорогое жильё (февраль 2026)',
            'katki' => 'Положение о взносе 10% на охрану культурного наследия (Официальная газета, 22 августа 2015)',
            'vuk' => 'Общее сообщение № 599: коэффициент переоценки 27,83%, для налоговой стоимости применяется полностью (Hukukçular Evi, 24 ноября 2026)',
            'cal' => 'Налоговый календарь на 2027 год: сроки деклараций и платежей (Alomaliye, PDF)',
            'bb' => 'Налог на дорогое жильё: кто подаёт декларацию, льготы и расчёт за 2026 год (Boğaziçi Bağımsız Denetim, 18 февраля 2026)',
            'dny' => 'Кто впервые подаёт декларацию в феврале 2027 года (Dünya, 13 августа 2026)',
            'tkgm' => 'Тариф TKGM на услуги реестра на 2026 год, с НДС (официальный PDF)',
            'hk' => 'База сбора реестра, указанная на 2027 год, и коэффициент для Стамбула (HesapKurdu, 1 января 2027)',
            'c244' => 'Циркуляр TKGM 2024/4: отчёт об оценке только для гражданства (официальный PDF)',
            'dask' => 'DASK: тариф страхования от землетрясений и стоимость квадратного метра',
            'dask27' => 'Страховые премии DASK с 1 января 2027 года по группам риска (Endeks24, 27 декабря 2026)',
            'spk' => 'Минимальный тариф на оценку в 2027 году (Официальная газета, 31 декабря 2026, через Alomaliye)',
            'i2' => 'Способы оплаты налога на недвижимость (Milliyet Uzmanpara, 3 ноября 2026)',
            'vat' => 'Ставки НДС при продаже жилья (юридическое бюро Tahancı, 11 октября 2026)',
        ],
    ];
    $all = ['en' => $en, 'ar' => $ar, 'ru' => $ru];
    return $all[$lang] ?? $en;
}

const PT_SRC = [
    'law' => 'https://www.lexpera.com.tr/mevzuat/kanunlar/emlak-vergisi-kanunu-1319-2',
    'pwc' => 'https://www.pwc.com.tr/tr/hizmetlerimiz/vergi/vergi-portali/pratik-bilgiler/oranlar/emlak-vergisi-oranlari.html',
    'k89' => 'https://www.alomaliye.com/2025/12/31/emlak-vergisi-kanunu-genel-tebligi-seri-no-89/',
    'k91' => 'https://www.muhasebetr.com/guncelmevzuat/mevzuat_oku.php?mevzuat_id=7305',
    'k88' => 'https://www.alomaliye.com/2025/12/31/emlak-vergisi-kanunu-genel-tebligi-seri-no-88-2026-degerli-konut-vergisi/',
    'gib' => 'https://www.alomaliye.com/2026/02/04/degerli-konut-vergisi-beyannamesi-duyurusu/',
    'katki' => 'https://www.icisleri.gov.tr/kurumlar/icisleri.gov.tr/IcSite/strateji/yikob-panel/mevzuat/Atiflar/5-_-Tasinmaz-Kultur-Varliklarinin-Korunmasina-Ait-Katki-Payina-Dair-Yonetmelik.pdf',
    'vuk' => 'https://hukukcularevi.com/yeniden-degerleme-orani-27-83-neleri-artirir-2027-harc-damga-mtv-emlak-vergi-trafik-cezasi-vuk-298-b-414/',
    'cal' => 'https://www.alomaliye.com/wp-content/uploads/2026/12/2027-vergi-takvimi.pdf',
    'bb' => 'https://www.bbdas.com.tr/makaleler/2026-4-2026-yilinda-verilecek-degerli-konut-vergisi-beyani-hakkinda-soru-ve-cevaplar/',
    'dny' => 'https://www.dunya.com/kose-yazisi/2027de-degerli-konut-vergisi-surprizi-yasanabilir/835945',
    'tkgm' => 'https://www.tkgm.gov.tr/sites/default/files/2025-12/2026%20tarife%20ctv.pdf',
    'hk' => 'https://www.hesapkurdu.com/konut-kredisi/h/tapu-harci-hesaplama',
    'c244' => 'https://www.tkgm.gov.tr/sites/default/files/2024-12/2024-4%20Sayili%20Genelge_Degisik-1.pdf',
    'dask' => 'https://www.dask.gov.tr/en/tariffs-and-premiums',
    'dask27' => 'https://www.endeks24.com/dask-ta-ust-sinir-2-68-milyon-liraya-cikiyor-suren-policeye-ek-prim-yok',
    'spk' => 'https://www.alomaliye.com/2026/12/31/2027-yili-gayrimenkul-degerleme-asgari-ucret-tarifesi/',
    'i2' => 'https://uzmanpara.milliyet.com.tr/uzmanpara/galeri/emlak-vergisi-2-taksit-odemeleri-2026-emlak-vergisi-ikinci-taksitler-ne-zamana-kadar-odenir-son-tarih-ne-zaman-7693393',
    'vat' => 'https://www.tahanci.av.tr/emlak-alim-satim-vergisi/',
];

/** Money and percentage formatting shared by the static tables. */
function pt_fmt($lang) {
    $sep = $lang === 'ru' ? "\u{00A0}" : ',';
    return [
        function ($n) use ($sep) { return '₺' . number_format(round($n), 0, '.', $sep); },
        function ($x) use ($lang) { $s = rtrim(rtrim(number_format($x * 100, 2, '.', ''), '0'), '.') . '%'; return $lang === 'ru' ? str_replace('.', ',', $s) : $s; },
    ];
}

/** Table in the le-table markup (row headers; stacks on phones). Column 0 is the row header. */
function pt_table(array $cols, array $rows, $num = false) {
    $h = function ($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); };
    $o = '<div class="le-table"><table><thead><tr>';
    foreach ($cols as $c) $o .= '<th scope="col">' . $h($c) . '</th>';
    $o .= '</tr></thead><tbody>';
    foreach ($rows as $r) {
        $o .= '<tr><th scope="row">' . ($num === 'all' ? '<bdi dir="ltr">' . $h($r[0]) . '</bdi>' : $h($r[0])) . '</th>';
        for ($k = 1; $k < count($r); $k++) $o .= '<td data-label="' . $h($cols[$k]) . '">' . ($num ? '<bdi dir="ltr">' . $h($r[$k]) . '</bdi>' : $h($r[$k])) . '</td>';
        $o .= '</tr>';
    }
    return $o . '</tbody></table></div>';
}

function pt_section($id, $h2, $p, $table, $noteHtml) {
    $h = function ($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); };
    return '<section class="pt-ex le-rules" id="' . $id . '"><div class="lv-wrap"><h2>' . $h($h2) . '</h2><p>' . $p . '</p>' . $table
        . '<p class="pt-note">' . $noteHtml . '</p></div></section>';
}

function pt_rates_html($lang, array $t) {
    $s = pt_s($lang); [$m, $pc] = pt_fmt($lang); $D = PT_DATA; $tv = 5000000;
    $cols = $s['rates_cols']; $cols[3] = str_replace('{tv}', $m($tv), $cols[3]);
    $rows = [];
    foreach ($t['types'] as $k => $name) $rows[] = [$name, $pc($D['rates'][$k] * 2), $pc($D['rates'][$k]), $m($tv * $D['rates'][$k] * 2)];
    return pt_section('rates', $s['rates_h'], htmlspecialchars($s['rates_p'], ENT_QUOTES, 'UTF-8'), pt_table($cols, $rows, true), $s['rates_note']);
}

function pt_costs_html($lang) {
    $s = pt_s($lang); [$m] = pt_fmt($lang); $v = pt_example_values(); $rf = $v['rf'] + $v['rff'];
    $bd = function ($x) { return '<bdi dir="ltr">' . $x . '</bdi>'; };
    $p = str_replace(['{p}', '{split}', '{all}', '{rft}'], [$bd($m($v['price'])), $bd($m($v['deed'] + $rf)), $bd($m($v['deed'] * 2 + $rf)), $bd($m($rf))], htmlspecialchars($s['cost_p'], ENT_QUOTES, 'UTF-8'));
    return pt_section('buying-costs', $s['cost_h'], $p, pt_table($s['cost_cols'], $s['cost_rows']), $s['cost_note']);
}

function pt_calendar_html($lang) {
    $s = pt_s($lang); [$m] = pt_fmt($lang);
    $rows = array_map(function ($r) use ($m) { $r[1] = str_replace('{th}', $m(PT_DATA['dkv_prev'][0]), $r[1]); return $r; }, $s['cal_rows']);
    return pt_section('payment-dates', $s['cal_h'], htmlspecialchars($s['cal_p'], ENT_QUOTES, 'UTF-8'), pt_table($s['cal_cols'], $rows), $s['cal_note']);
}

function pt_reval_html($lang) {
    $s = pt_s($lang); [$m, $pc] = pt_fmt($lang); $D = PT_DATA; $r = $D['rates']['res'] * 2 * (1 + $D['ck']);
    $rows = [];
    foreach ([2000000, 5000000, 10000000] as $tv) $rows[] = [$m($tv), $m(pt_up($tv)), $m($tv * $r), $m(pt_up($tv) * $r)];
    $bd = function ($x) { return '<bdi dir="ltr">' . $x . '</bdi>'; };
    $p = str_replace('{rv}', $bd($pc($D['reval'])), htmlspecialchars($s['rev_p'], ENT_QUOTES, 'UTF-8'));
    $note = str_replace(['{tv27}', '{tv}'], [$bd($m(pt_up(5000000))), $bd($m(5000000))], $s['rev_note']);
    return pt_section('property-tax-2027', $s['rev_h'], $p, pt_table($s['rev_cols'], $rows, 'all'), $note);
}

/** Valuable housing tax: bands of this year and last year, who files in February, worked example. */
function pt_dkv_html($lang) {
    $s = pt_s($lang); [$m, $pc] = pt_fmt($lang); $D = PT_DATA; $b = $D['dkv']; $q = $D['dkv_prev']; $r = $D['dkv_rates']; $w = $s['dv_w'];
    $c1 = ($b[1] - $b[0]) * $r[0]; $c2 = $c1 + ($b[2] - $b[1]) * $r[1];
    $f = function ($k, array $v) use ($w) { return str_replace(array_keys($v), array_values($v), $w[$k]); };
    $rows = [
        [$f('up', ['{a}' => $m($b[0])]), $w['none'], $f('up', ['{a}' => $m($q[0])])],
        [$f('rng', ['{a}' => $m($b[0]), '{b}' => $m($b[1])]), $f('one', ['{r}' => $pc($r[0]), '{a}' => $m($b[0])]), $f('rng', ['{a}' => $m($q[0]), '{b}' => $m($q[1])])],
        [$f('rng', ['{a}' => $m($b[1]), '{b}' => $m($b[2])]), $f('more', ['{c}' => $m($c1), '{r}' => $pc($r[1]), '{a}' => $m($b[1])]), $f('rng', ['{a}' => $m($q[1]), '{b}' => $m($q[2])])],
        [$f('ab', ['{a}' => $m($b[2])]), $f('more', ['{c}' => $m($c2), '{r}' => $pc($r[2]), '{a}' => $m($b[2])]), $f('ab', ['{a}' => $m($q[2])])],
    ];
    $bd = function ($x) { return '<bdi dir="ltr">' . $x . '</bdi>'; };
    $x26 = 18000000; $x27 = pt_up($x26); $xd = $x27 - $b[0];
    $vals = ['{thp}' => $bd($m($q[0])), '{th}' => $bd($m($b[0])), '{x26}' => $bd($m($x26)), '{x27}' => $bd($m($x27)), '{xd}' => $bd($m($xd)), '{xt}' => $bd($m($xd * $r[0]))];
    return pt_section('valuable-housing-tax', $s['dv_h'], strtr(htmlspecialchars($s['dv_p'], ENT_QUOTES, 'UTF-8'), $vals), pt_table($s['dv_cols'], $rows), strtr($s['dv_note'], $vals));
}

function pt_sources_html($lang) {
    $s = pt_s($lang); $h = function ($x) { return htmlspecialchars($x, ENT_QUOTES, 'UTF-8'); };
    $o = '<div class="pt-src le-src"><b>' . $h($s['src_h']) . '</b><ul>';
    foreach (PT_SRC as $k => $u) $o .= '<li><a href="' . $h($u) . '" target="_blank" rel="noopener">' . $h($s['src'][$k]) . '</a></li>';
    return $o . '</ul><p>' . $h($s['src_note']) . '</p></div>';
}

function build_proptax_page_html($lang) {
    $t = pt_t($lang);
    $S = pt_s($lang);
    $h = function ($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); };
    $url = pt_url($lang);
    $alternates = ['en' => pt_url('en'), 'ar' => pt_url('ar'), 'ru' => pt_url('ru')];
    $wa = 'https://wa.me/' . WHATSAPP_NUMBER . '?text=' . rawurlencode($t['wa_text']);
    $faq = [];
    foreach ($t['faq'] as $f) $faq[] = ['@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]]];
    $schema = json_encode(['@context' => 'https://schema.org', '@graph' => [
        ['@type' => 'WebApplication', 'name' => $t['h1'], 'description' => $t['description'], 'url' => $url, 'inLanguage' => $lang,
         'applicationCategory' => 'FinanceApplication', 'operatingSystem' => 'All', 'isAccessibleForFree' => true,
         'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'TRY'],
         'publisher' => ['@type' => 'RealEstateAgent', 'name' => 'Land Istanbul', 'url' => SITE_URL . '/']],
        li_crumbs_ld($crumbs = [['Land Istanbul', '/'], [$t['crumb'], $url]]),
        ['@type' => 'FAQPage', 'mainEntity' => $faq],
    ]], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG);

    $o = page_head($t['seo_title'] . ' | Land Istanbul', $t['description'], $url, SITE_URL . '/og-image.png', [
        'lang' => $lang, 'alternates' => $alternates, 'type' => 'website',
    ]);
    $o .= '<script type="application/ld+json">' . $schema . '</script>';
    $o .= '<main class="le pt" id="pt" data-lang="' . $lang . '"><section class="le-hero"><div class="lv-wrap">' . li_crumbs_html($crumbs, $lang) . '<div class="li-lang-switch">';
    foreach ($alternates as $l => $u) {
        $name = li_t($l)['lang_name'];
        $o .= $l === $lang ? '<span class="is-current">' . $h($name) . '</span>' : '<a href="' . $h(str_replace(SITE_URL, '', $u)) . '" hreflang="' . $l . '">' . $h($name) . '</a>';
    }
    $o .= '</div><span class="lv-tag">' . $h($t['tag']) . '</span><h1>' . $h($t['h1']) . '</h1><p class="lv-lead">' . $h($t['lead']) . '</p></div></section>';

    $o .= '<section class="pt-calc"><div class="lv-wrap"><div class="pt-tabs" role="tablist"><button type="button" class="on" data-tab="a">' . $h($t['tab_a']) . '</button><button type="button" data-tab="b">' . $h($t['tab_b']) . '</button></div>';
    // panel A
    $o .= '<div class="pt-grid" data-panel="a"><div class="pt-form">';
    $o .= '<label>' . $h($t['type']) . '<select id="pt-type">';
    foreach ($t['types'] as $k => $v) $o .= '<option value="' . $k . '">' . $h($v) . '</option>';
    $o .= '</select></label><div class="pt-seg"><span>' . $h($t['where']) . '</span><label><input type="radio" name="pt-loc" value="metro" checked> ' . $h($t['metro']) . '</label><label><input type="radio" name="pt-loc" value="other"> ' . $h($t['other']) . '</label></div>';
    $o .= '<label>' . $h($t['tv']) . '<div class="pt-money"><b>₺</b><input id="pt-tv" dir="ltr" inputmode="numeric" value="5.000.000"></div><small>' . $h($t['tv_hint']) . '</small></label>';
    $o .= '<div class="pt-seg"><span>' . $h($t['yr_q']) . '</span><label><input type="radio" name="pt-yr" value="2027" checked> ' . $h($t['yr_a']) . '</label><label><input type="radio" name="pt-yr" value="2026"> ' . $h($t['yr_b']) . '</label></div></div>';
    $o .= '<div class="pt-res"><span>' . $h($t['annual']) . '</span><strong id="pt-annual">—</strong><em id="pt-v27" hidden></em><em id="pt-ck"></em><em id="pt-inst"></em><div class="pt-dkv"><b>' . $h($t['dkv_h']) . '</b><p id="pt-dkv"></p></div></div></div>';
    // panel B
    $o .= '<div class="pt-grid" data-panel="b" hidden><div class="pt-form">';
    $o .= '<label>' . $h($t['price']) . '<div class="pt-money"><b>₺</b><input id="pt-price" dir="ltr" inputmode="numeric" value="10.000.000"></div><small>' . $h($t['price_hint']) . '</small></label>';
    $o .= '<div class="pt-seg"><span>' . $h($t['who']) . '</span><label><input type="radio" name="pt-who" value="split" checked> ' . $h($t['split']) . '</label><label><input type="radio" name="pt-who" value="buyer"> ' . $h($t['buyer_all']) . '</label></div>';
    $o .= '<div class="pt-seg"><span>' . $h($S['for_q']) . '</span><label><input type="radio" name="pt-for" value="1" checked> ' . $h($S['for_y']) . '</label><label><input type="radio" name="pt-for" value="0"> ' . $h($S['for_n']) . '</label></div>';
    $o .= '<label>' . $h($t['coef']) . '<input id="pt-coef" dir="ltr" inputmode="decimal" value="3"><small>' . $h($t['coef_hint']) . '</small></label></div>';
    $o .= '<div class="pt-res"><div class="pt-two"><div><span>' . $h($t['buyer']) . '</span><strong id="pt-buyer">—</strong></div><div><span>' . $h($t['seller']) . '</span><strong id="pt-seller">—</strong></div></div>';
    $o .= '<ul class="pt-lines"><li><span>' . $h($t['deed_fee']) . '</span><b id="pt-deed">—</b></li><li><span>' . $h($t['rf']) . '</span><b id="pt-rf">—</b></li></ul>';
    $o .= '<div class="pt-extra"><b>' . $h($t['extra_h']) . '</b><ul>';
    foreach ($t['extras'] as $x) $o .= '<li>' . $h($x) . '</li>';
    $o .= '</ul></div></div></div>';
    $o .= '<a class="lv-taxlink" href="' . $h(str_replace(SITE_URL, '', SITE_URL . '/tax-calculator/' . ($lang === 'en' ? '' : $lang . '/'))) . '">' . $h($t['other_tool']) . '</a></div></section>';

    // rates, total buying costs and worked examples (static, crawlable; same figures as the calculator)
    $o .= pt_rates_html($lang, $t) . pt_costs_html($lang) . pt_example_html($lang, $t);

    // lead form
    $o .= '<section class="lv-band"><div class="lv-wrap pt-cta"><div><h2>' . $h($t['cta_h']) . '</h2><p>' . $h($t['cta_p']) . '</p><a class="lv-wa" href="' . $h($wa) . '" target="_blank" rel="noopener" data-track="whatsapp">WhatsApp</a></div>';
    $o .= '<form class="li-lead-form" method="post" action="/mail.php" novalidate data-ok="' . $h($t['ok']) . '" data-err="' . $h($t['err']) . '" data-need="' . $h($t['need']) . '" data-sending="' . $h($t['sending']) . '">';
    $o .= '<input type="hidden" name="source" value="' . $h($url) . '"><input type="hidden" name="lang" value="' . $lang . '"><input type="hidden" name="interest" value="' . $h($t['interest']) . '"><input type="hidden" name="p_calculation" id="pt-calc" value="">';
    $o .= '<div class="li-hp" aria-hidden="true"><input type="text" name="website" tabindex="-1" autocomplete="off"></div>';
    $o .= '<input type="text" name="name" placeholder="' . $h($t['name']) . '" aria-label="' . $h($t['name']) . '" autocomplete="name">';
    $o .= '<div class="lv-two"><input type="tel" name="phone" dir="ltr" placeholder="' . $h($t['phone']) . '" aria-label="' . $h($t['phone']) . '" autocomplete="tel"><input type="email" name="email" placeholder="' . $h($t['email']) . '" aria-label="' . $h($t['email']) . '" autocomplete="email"></div>';
    $o .= '<button type="submit" class="li-submit">' . $h($t['send']) . '</button><p class="li-status" role="status" aria-live="polite"></p><p class="li-privacy">' . $h($t['privacy']) . '</p></form></div></section>';

    // the 2027 increase, the payment calendar and the valuable housing tax
    $o .= pt_reval_html($lang) . pt_calendar_html($lang) . pt_dkv_html($lang);

    // FAQ (visible, matches schema), related guides, sources
    $o .= '<section class="pt-faq"><div class="lv-wrap"><h2>' . $h($t['faq_h']) . '</h2>';
    foreach ($t['faq'] as $f) $o .= '<details><summary>' . $h($f[0]) . '</summary><p>' . $h($f[1]) . '</p></details>';
    $o .= '<div class="pt-rel"><h3>' . $h($t['rel_h']) . '</h3><ul>';
    foreach ($t['rel'] as $r) $o .= '<li><a href="' . $h($r[0]) . '">' . $h($r[1]) . '</a></li>';
    $o .= '</ul></div>' . pt_sources_html($lang) . '</div></section></main>';
    $o .= '<script>window.PT=' . json_encode(['d' => PT_DATA, 'each' => $t['each'], 'inst' => $t['inst'], 'ck' => $t['ck'], 'dkv_none' => $t['dkv_none'], 'dkv_yes' => $t['dkv_yes'], 'yr_out' => $t['yr_out']], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . ';</script>';
    $o .= '<script>' . pt_js() . '</script>';
    $o .= page_footer();
    return $o;
}

/** Fixed worked examples, computed from PT_DATA with the same method as pt_js(). */
function pt_example_values() {
    $D = PT_DATA;
    $tv = 5000000; $rate = $D['rates']['res'] * 2; $tax = $tv * $rate; $ck = $tax * $D['ck'];
    $price = 10000000; $deed = $price * $D['deed']; $rf = $D['tkgm'] * $D['coef'];
    $tv2 = 25000000; $b = $D['dkv']; $r = $D['dkv_rates'];
    $dkv = (min($tv2, $b[1]) - $b[0]) * $r[0] + max(0, min($tv2, $b[2]) - $b[1]) * $r[1] + max(0, $tv2 - $b[2]) * $r[2];
    return ['tv' => $tv, 'rate' => $rate, 'tax' => $tax, 'ck' => $ck, 'price' => $price, 'deed' => $deed, 'rf' => $rf, 'rff' => $D['tkgm_f'],
            'tv2' => $tv2, 'tax2' => $tv2 * $rate, 'dkv' => $dkv, 'dkv_r' => $r[0], 'dkv_ex' => $tv2 - $b[0], 'dkv_th' => $b[0]];
}

function pt_example_html($lang, array $t) {
    $h = function ($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); };
    $sep = $lang === 'ru' ? "\u{00A0}" : ',';
    $m = function ($n) use ($sep) { return '₺' . number_format(round($n), 0, '.', $sep); };
    $pc = function ($x) use ($lang) { $s = rtrim(rtrim(number_format($x * 100, 2, '.', ''), '0'), '.') . '%'; return $lang === 'ru' ? str_replace('.', ',', $s) : $s; };
    $v = pt_example_values();
    $A = $t['ex_rows_a']; $B = $t['ex_rows_b'];
    $yr = $v['tax'] + $v['ck'];
    $rowsA = [[$A[0], $m($v['tv'])], [$A[1], $pc($v['rate'])], [$A[2], $m($v['tax'])], [$A[3], $m($v['ck'])], [$A[4], $m($yr / 2)], [$A[5], $m($yr / 2)]];
    $totA = [$A[6], $m($yr)];
    $rowsB = [[$B[0], $m($v['deed'] * 2)], [$B[1], $m($v['deed'])], [$B[2], $m($v['deed'])],
              [str_replace(['{i}', '{c}'], [number_format(PT_DATA['tkgm'], 0, '.', $sep), PT_DATA['coef']], $B[3]), $m($v['rf'])],
              [$B[4], $m($v['rff'])], [$B[5], $m($v['deed'] + $v['rf'] + $v['rff'])]];
    $totB = [$B[6], $m($v['deed'] * 2 + $v['rf'] + $v['rff'])];
    $bd = function ($x) use ($h) { return '<bdi dir="ltr">' . $h($x) . '</bdi>'; };
    $table = function ($cap, $rows, $tot) use ($h) {
        $o = '<table><caption>' . $cap . '</caption><tbody>';
        foreach ($rows as $r) $o .= '<tr><td>' . $h($r[0]) . '</td><td class="n" dir="ltr">' . $h($r[1]) . '</td></tr>';
        return $o . '<tr class="total"><td>' . $h($tot[0]) . '</td><td class="n" dir="ltr">' . $h($tot[1]) . '</td></tr></tbody></table>';
    };
    $o = '<section class="pt-ex" id="example"><div class="lv-wrap"><h2>' . $h($t['ex_h']) . '</h2><p>' . $h($t['ex_p']) . '</p><div class="pt-ex-grid">';
    $o .= $table(str_replace('{tv}', $bd($m($v['tv'])), $h($t['ex_a'])), $rowsA, $totA);
    $o .= $table(str_replace('{p}', $bd($m($v['price'])), $h($t['ex_b'])), $rowsB, $totB);
    $o .= '</div><p class="pt-ex-dkv">' . str_replace(['{tv}', '{tax}', '{dkv}', '{r}', '{ex}', '{th}'],
        [$bd($m($v['tv2'])), $bd($m($v['tax2'])), $bd($m($v['dkv'])), $bd($pc($v['dkv_r'])), $bd($m($v['dkv_ex'])), $bd($m($v['dkv_th']))], $h($t['ex_dkv'])) . '</p></div></section>';
    return $o;
}

function pt_js() {
    return <<<'JS'
(function(){
  var P = window.PT, D = P.d, root = document.getElementById('pt'); if (!root) return;
  var lang = root.dataset.lang, loc = lang === 'ar' ? 'ar-EG' : lang === 'ru' ? 'ru-RU' : 'en-GB';
  function $(id){ return document.getElementById(id); }
  function num(v){ v = String(v || '').replace(/[^\d]/g, ''); return v ? parseInt(v, 10) : 0; }
  function tl(n){ return '₺' + Math.round(n).toLocaleString('en-GB'); }
  function fmt(el){ var n = num(el.value); el.value = n ? n.toLocaleString('de-DE') : ''; }
  function track(n, p){ try { if (typeof gtag === 'function') gtag('event', n, p || {}); } catch (e) {} }
  var used = false;
  function calc(){
    var type = $('pt-type').value, metro = root.querySelector('[name=pt-loc]:checked').value === 'metro';
    var tv = num($('pt-tv').value), old = root.querySelector('[name=pt-yr]:checked').value === '2026';
    if (old) tv = Math.floor(Math.round(tv * (1 + D.reval)) / 1000) * 1000;
    $('pt-v27').hidden = !(old && tv); $('pt-v27').textContent = old && tv ? P.yr_out.replace('{v}', tl(tv)) : '';
    var rate = D.rates[type] * (metro ? 2 : 1), tax = tv * rate;
    var ck = tax * D.ck;
    $('pt-annual').textContent = tv ? tl(tax) : '—';
    $('pt-ck').textContent = tv ? P.ck.replace('{ck}', tl(ck)).replace('{tot}', tl(tax + ck)) : '';
    $('pt-inst').textContent = tv ? P.inst + ' · ' + tl((tax + ck) / 2) + ' ' + P.each + ' · ' + (rate * 100).toFixed(1).replace('.0', '') + '%' : '';
    var dk = 0;
    if (type === 'res' && tv > D.dkv[0]) {
      var b = D.dkv, r = D.dkv_rates;
      dk = (Math.min(tv, b[1]) - b[0]) * r[0] + Math.max(0, Math.min(tv, b[2]) - b[1]) * r[1] + Math.max(0, tv - b[2]) * r[2];
      $('pt-dkv').textContent = P.dkv_yes + ' ≈ ' + tl(dk);
    } else $('pt-dkv').textContent = P.dkv_none;
    var price = num($('pt-price').value), coef = parseFloat(String($('pt-coef').value).replace(',', '.')) || 1;
    var deed = price * D.deed, rf = D.tkgm * coef + (root.querySelector('[name=pt-for]:checked').value === '1' ? D.tkgm_f : 0), all = root.querySelector('[name=pt-who]:checked').value === 'buyer';
    $('pt-deed').textContent = price ? tl(deed * 2) : '—';
    $('pt-rf').textContent = tl(rf);
    $('pt-buyer').textContent = price ? tl((all ? deed * 2 : deed) + rf) : '—';
    $('pt-seller').textContent = price ? tl(all ? 0 : deed) : '—';
    $('pt-calc').value = 'Annual tax: type ' + type + (metro ? ' metro' : '') + ', tax value ' + tl(tv) + ' -> ' + tl(tax) + ' (+10% contribution ' + tl(ck) + ')' + (dk ? ' (+DKV ~' + tl(dk) + ')' : '') + ' | Purchase: price ' + tl(price) + ', ' + (all ? 'buyer pays 4%' : 'split 2+2') + ', buyer ~' + $('pt-buyer').textContent;
    if (!used) { used = true; } else track('proptax_calc', { language: lang });
  }
  root.querySelectorAll('.pt-tabs button').forEach(function(b){ b.addEventListener('click', function(){
    root.querySelectorAll('.pt-tabs button').forEach(function(x){ x.classList.toggle('on', x === b); });
    root.querySelectorAll('[data-panel]').forEach(function(p){ p.hidden = p.dataset.panel !== b.dataset.tab; });
  }); });
  ['pt-tv', 'pt-price'].forEach(function(id){ $(id).addEventListener('input', function(){ fmt(this); calc(); }); });
  root.querySelectorAll('select, input[type=radio], #pt-coef').forEach(function(el){ el.addEventListener('input', calc); el.addEventListener('change', calc); });
  calc();
})();
JS;
}

function write_proptax_pages() {
    foreach (['en', 'ar', 'ru'] as $lang) {
        $dir = SITE_ROOT . '/turkey-property-tax-calculator' . ($lang === 'en' ? '' : '/' . $lang);
        if (!is_dir($dir)) mkdir($dir, 0755, true);
        file_put_contents($dir . '/index.html', build_proptax_page_html($lang));
    }
}
