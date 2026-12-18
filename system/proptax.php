<?php
/**
 * Turkey property tax & buying-costs calculator: /turkey-property-tax-calculator/ (+ /ar/, /ru/).
 * Targets the Search Console query "property tax calculator turkey" (505 impressions, Nov 2026).
 * 2026 figures (check every January):
 *  - Annual property tax (Emlak Vergisi Kanunu 1319, rates unchanged for 2026; doubled inside metropolitan
 *    municipalities): residential 0.1% / 0.2%, other buildings 0.2% / 0.4%, land plot (arsa) 0.3% / 0.6%,
 *    field (arazi) 0.1% / 0.2%. Base = the municipal tax value, not the market price. Two instalments (May, Nov).
 *  - Valuable housing tax 2026 (89 Seri No.lu EVK Genel Tebliği, Resmî Gazete 31.12.2025): threshold
 *    ₺17,711,000; 0.3% up to ₺26,567,000, 0.6% up to ₺35,425,000, 1% above (on the part above the threshold).
 *  - Title deed fee (Harçlar Kanunu 492): 2% buyer + 2% seller on the declared price (not below the tax value).
 *  - TKGM revolving-fund fee 2026: indicator ₺2,227 × local coefficient (+₺307 per extra unit); e.g. ₺6,681 at 3.
 *  - Cultural heritage contribution: 10% of the assessed property tax, collected with it by the municipality
 *    (Law 2863 Art. 12; regulation RG 22.08.2015 No. 29453).
 *  - 2027: tax values rise by the FULL revaluation rate, 27.83% (EVK Art. 29 as amended by Law 7566 Art. 11;
 *    VUK General Communiqué No. 599, RG 24.11.2026). Update PT_DATA/texts in January when 2027 figures are final.
 */
const PT_DATA = [
    'year' => 2026,
    'rates' => ['res' => 0.001, 'com' => 0.002, 'plot' => 0.003, 'field' => 0.001], // doubled in metropolitan areas
    'dkv' => [17711000, 26567000, 35425000], 'dkv_rates' => [0.003, 0.006, 0.01],
    'deed' => 0.02, 'tkgm' => 2227, 'coef' => 3,
    'ck' => 0.10, // cultural heritage contribution, share of the property tax
];

function pt_url($lang) { return SITE_URL . '/turkey-property-tax-calculator/' . ($lang === 'en' ? '' : $lang . '/'); }

function pt_t($lang) {
    $en = [
        'seo_title' => 'Turkey Property Tax Calculator 2026: Annual Tax & Deed Fees',
        'description' => 'Free 2026 calculator: annual property tax (emlak vergisi), valuable housing tax and title deed fees for property in Turkey. Official rates, in Turkish lira.',
        'tag' => 'Free calculator · 2026 rates', 'crumb' => 'Property tax calculator',
        'h1' => 'Turkey property tax calculator 2026',
        'lead' => 'In Istanbul and the other metropolitan cities a home pays 0.2% of its municipal tax value in property tax every year, and buying it costs a 4% title deed fee on the declared price (2% buyer, 2% seller by law). Work out both for your property below with the official 2026 rates, in Turkish lira.',
        'ex_h' => 'Worked examples with 2026 rates',
        'ex_p' => 'Illustrative figures, not market data, calculated with the same 2026 rates as the calculator above.',
        'ex_a' => 'Annual tax: a home in Istanbul with a tax value of {tv}', 'ex_b' => 'Buying costs: a property bought for a declared price of {p}',
        'ex_rows_a' => ['Municipal tax value', 'Rate for a home in a metropolitan city', 'Property tax per year', 'Cultural heritage contribution (10% of the tax)', 'First instalment (1 March–31 May)', 'Second instalment (1–30 November)', 'Total paid per year'],
        'ex_rows_b' => ['Title deed fee, 4% in total', 'Buyer\'s 2% share', 'Seller\'s 2% share', 'Land registry service fee (₺{i} × coefficient {c})', 'Buyer pays if the fee is split 2% + 2%', 'Buyer pays if the buyer covers all 4%'],
        'ex_dkv' => 'A more expensive home: with a tax value of {tv}, the yearly property tax is {tax}, and the valuable housing tax adds about {dkv} ({r} on the {ex} above the {th} threshold).',
        'rel_h' => 'Related guides',
        'rel' => [['/blog/title-deed-fee-turkey/', 'Title deed fee in Turkey: the 4% tapu fee, the declared price and who pays'], ['/blog/turkish-citizenship-by-investment-2026/', 'Turkish citizenship by investment in 2026: the real costs beyond USD 400,000'], ['/blog/buy-land-in-istanbul/', 'Buying land in Istanbul: zoning, title types and red flags'], ['/blog/turkey-secure-payment-system-property-sales/', 'Turkey\'s Secure Payment System for property sales (from 1 December 2026)'], ['/blog/tax-on-selling-property-in-turkey-non-resident/', 'Selling from abroad: tax on selling property in Turkey as a non-resident']],
        'tab_a' => 'Annual property tax', 'tab_b' => 'Buying costs (title deed)',
        'type' => 'Property type', 'types' => ['res' => 'Home (apartment, villa)', 'com' => 'Shop, office, other building', 'plot' => 'Building plot (arsa)', 'field' => 'Field (arazi)'],
        'where' => 'Where is it?', 'metro' => 'Istanbul or another metropolitan city', 'other' => 'Other city or town',
        'tv' => 'Tax value of the property (₺)', 'tv_hint' => 'The municipal tax value (emlak vergi değeri), usually well below the market price. Ask the municipality or check your title deed fee receipt. Not sure? Enter the price to see the maximum.',
        'annual' => 'Annual property tax', 'inst' => 'Paid in two instalments: by 31 May and by 30 November', 'each' => 'each',
        'ck' => 'Plus the cultural heritage contribution, 10% of the tax, collected with it: {ck}. Total per year: {tot}.',
        'dkv_h' => 'Valuable housing tax', 'dkv_none' => 'Not due: tax value is under ₺17,711,000 (2026 threshold).', 'dkv_yes' => 'May be due: homes with a tax value over ₺17,711,000. Declared and paid in February of the next year; exemptions exist.',
        'price' => 'Sale price written on the title deed (₺)', 'price_hint' => 'Must not be lower than the property\'s tax value; under-declaring brings fines.',
        'who' => 'Who pays the title deed fee?', 'split' => 'Split by law: 2% buyer + 2% seller', 'buyer_all' => 'Buyer pays all 4% (common in practice)',
        'coef' => 'Local coefficient for the land registry fee', 'coef_hint' => 'Set by TKGM for each registry office; 3 is used as an example. The exact fee is shown at your appointment.',
        'buyer' => 'Buyer pays', 'seller' => 'Seller pays', 'deed_fee' => 'Title deed fee', 'rf' => 'Land registry service fee',
        'extra_h' => 'Also budget for (foreign buyers)', 'extras' => ['Official valuation report (only for a citizenship purchase)', 'Sworn translator at the title deed office', 'Compulsory earthquake insurance (DASK)', 'Notary power of attorney, if you buy from abroad', 'VAT on new-build sales by developers (exemptions may apply)'],
        'cta_h' => 'Want the exact costs for a property?', 'cta_p' => 'Send the property or your budget. We check the tax value, title deed and zoning and send you a full cost list, free.',
        'interest' => 'Buying an apartment',
        'faq_h' => 'Questions foreigners ask',
        'faq' => [
            ['How much is property tax in Turkey?', 'Property tax is charged every year on the municipal tax value: 0.2% for homes inside metropolitan cities such as Istanbul (0.1% elsewhere), 0.4% for shops and offices, 0.6% for building plots and 0.2% for fields. It is paid in two instalments, in May and November. The municipality also collects a cultural heritage contribution of 10% of the tax together with it.'],
            ['Is the property tax based on the price I paid?', 'No. It is based on the tax value set by the municipality, which is usually lower than the market price. When values were reassessed for 2026, the increase was capped at twice the 2025 value; from 2027 the value rises each year by the revaluation rate.'],
            ['Will property tax in Turkey go up in 2027?', 'Yes, for most owners, although the rates stay the same. On 1 January 2027 every tax value rises by the 2027 revaluation rate of 27.83%: Law No. 7566 replaced the old rule that applied only half of the rate. A home in Istanbul with a 2026 tax value of ₺5,000,000 would have a value of ₺6,391,500 and pay ₺12,783 a year instead of ₺10,000, plus the 10% contribution, unless a presidential decision lowers the increase. This calculator uses the 2026 figures until the 2027 ones are confirmed in January.'],
            ['How much is the title deed fee in Turkey in 2026?', '4% of the declared sale price: by law 2% is paid by the buyer and 2% by the seller, but in many sales the buyer pays all of it. A land registry service fee is added (₺2,227 × the local coefficient in 2026).'],
            ['What is the valuable housing tax?', 'An extra yearly tax on homes with a tax value above ₺17,711,000 in 2026: 0.3%, 0.6% or 1% on the part above the threshold, declared and paid in February of the following year. Some owners are exempt.'],
            ['Do foreigners pay the same property tax?', 'Yes. Foreign owners pay the same annual property tax and title deed fee as Turkish owners. Since 9 December 2024 a foreign buyer needs an official valuation report only for a citizenship purchase (TKGM Circular 2024/4).'],
            ['When is property tax due in Turkey, and can I pay it from abroad?', 'In two instalments: the first between 1 March and 31 May, the second between 1 and 30 November (in 2026 the last day is 30 November). You can pay at the municipality where the property is, on the municipality\'s website, through e-Devlet or at contracted banks, including internet banking, so owners abroad usually pay online. Late payment adds monthly late-payment interest.'],
            ['I bought or sold a property this year: who pays this year\'s property tax?', 'The seller pays the tax for the whole year of the sale; the buyer pays from the following year and should notify the municipality of the purchase by the end of the year of purchase. Before the title deed transfer, ask for proof that the seller has no property tax debt: under Article 30 of the Property Tax Law, buyer and seller are jointly liable for tax left unpaid up to the transfer.'],
        ],
        'sources' => 'Sources: Property Tax Law 1319 (incl. Art. 29 as amended by Law 7566, and Art. 30) and General Communiqué No. 89 (Official Gazette, 31 Dec 2025); Tax Procedure General Communiqué No. 599 (2027 revaluation rate 27.83%, Official Gazette, 24 Nov 2026); Law 2863 Art. 12 (10% cultural heritage contribution); Fees Law 492; TKGM 2026 fee tariff; TKGM Circular 2024/4 (valuation report only for citizenship purchases, from 9 Dec 2024); 2026 instalment periods 1 Mar–31 May and 1–30 Nov. General information, not tax advice; rates as of December 2026.',
        'other_tool' => 'Selling? Calculate capital gains tax →',
        'name' => 'Your name', 'phone' => 'Phone / WhatsApp', 'email' => 'Email', 'send' => 'Send me the cost list',
        'ok' => 'Thank you! We will contact you within one business day.', 'err' => 'Something went wrong. Please try WhatsApp.', 'need' => 'Please add a phone number or email.', 'sending' => 'Sending…',
        'privacy' => 'We use your details only to answer you.', 'wa_text' => 'Hello Land Istanbul, I would like the full cost list for buying a property.',
    ];
    $ar = [
        'seo_title' => 'حاسبة ضريبة العقار في تركيا 2026: الضريبة ورسوم الطابو',
        'description' => 'حاسبة مجانية لعام 2026: ضريبة العقار السنوية (Emlak Vergisi) وضريبة المساكن الفاخرة ورسوم الطابو عند شراء عقار في تركيا. أسعار رسمية، بالليرة التركية.',
        'tag' => 'حاسبة مجانية · أسعار 2026', 'crumb' => 'حاسبة ضريبة العقار',
        'h1' => 'حاسبة ضريبة العقار في تركيا 2026',
        'lead' => 'في إسطنبول وبقية المدن الكبرى يدفع المسكن سنوياً ضريبة عقار قدرها 0.2% من قيمته الضريبية لدى البلدية، ويكلّف شراؤه رسوم طابو بنسبة 4% من السعر المصرّح به (قانونياً 2% على المشتري و2% على البائع). احسب الاثنين لعقارك أدناه بأسعار 2026 الرسمية، بالليرة التركية.',
        'ex_h' => 'أمثلة محسوبة بأسعار 2026',
        'ex_p' => 'أرقام توضيحية وليست بيانات سوق، محسوبة بأسعار 2026 نفسها المستخدمة في الحاسبة أعلاه.',
        'ex_a' => 'الضريبة السنوية: مسكن في إسطنبول قيمته الضريبية {tv}', 'ex_b' => 'تكاليف الشراء: عقار بسعر مصرّح به قدره {p}',
        'ex_rows_a' => ['القيمة الضريبية لدى البلدية', 'نسبة المسكن في مدينة كبرى', 'ضريبة العقار السنوية', 'مساهمة حماية التراث الثقافي (10% من الضريبة)', 'القسط الأول (1 مارس–31 مايو)', 'القسط الثاني (1–30 نوفمبر)', 'المجموع المدفوع سنوياً'],
        'ex_rows_b' => ['رسوم الطابو، 4% إجمالاً', 'حصة المشتري 2%', 'حصة البائع 2%', 'رسوم خدمة السجل العقاري ({i} ليرة × المعامل {c})', 'يدفع المشتري إذا قُسّمت الرسوم 2% + 2%', 'يدفع المشتري إذا تحمّل 4% كاملة'],
        'ex_dkv' => 'مسكن أغلى: إذا كانت قيمته الضريبية {tv} فضريبة العقار السنوية {tax}، وتضيف ضريبة المساكن عالية القيمة نحو {dkv} ({r} على مبلغ {ex} الزائد عن حد {th}).',
        'rel_h' => 'أدلة ذات صلة',
        'rel' => [['/blog/ar/title-deed-fee-turkey/', 'رسوم الطابو في تركيا: نسبة 4% والسعر المصرّح به ومن يدفع'], ['/blog/ar/turkish-citizenship-by-investment-2026/', 'الجنسية التركية عن طريق الاستثمار في 2026: التكاليف الحقيقية بعد 400 ألف دولار'], ['/blog/ar/buy-land-in-istanbul/', 'شراء أرض في إسطنبول: الوضع التنظيمي وأنواع السندات والعلامات التحذيرية'], ['/blog/ar/turkey-secure-payment-system-property-sales/', 'نظام الدفع الآمن لبيع العقارات في تركيا (من 1 ديسمبر 2026)'], ['/blog/ar/tax-on-selling-property-in-turkey-non-resident/', 'تبيع من الخارج؟ ضريبة بيع العقار في تركيا لغير المقيم']],
        'tab_a' => 'ضريبة العقار السنوية', 'tab_b' => 'تكاليف الشراء (الطابو)',
        'type' => 'نوع العقار', 'types' => ['res' => 'مسكن (شقة، فيلا)', 'com' => 'محل، مكتب، مبنى آخر', 'plot' => 'أرض للبناء (Arsa)', 'field' => 'أرض زراعية (Arazi)'],
        'where' => 'أين يقع العقار؟', 'metro' => 'إسطنبول أو مدينة كبرى أخرى', 'other' => 'مدينة أو بلدة أخرى',
        'tv' => 'القيمة الضريبية للعقار (₺)', 'tv_hint' => 'القيمة الضريبية لدى البلدية (emlak vergi değeri)، وهي عادة أقل بكثير من سعر السوق. اسأل البلدية أو راجع إيصال رسوم الطابو. غير متأكد؟ أدخل السعر لترى الحد الأقصى.',
        'annual' => 'ضريبة العقار السنوية', 'inst' => 'تُدفع على قسطين: حتى 31 مايو وحتى 30 نوفمبر', 'each' => 'لكل قسط',
        'ck' => 'تُضاف مساهمة حماية التراث الثقافي، 10% من الضريبة، وتُحصَّل معها: {ck}. المجموع السنوي: {tot}.',
        'dkv_h' => 'ضريبة المساكن عالية القيمة', 'dkv_none' => 'غير مستحقة: القيمة الضريبية أقل من 17,711,000 ليرة (حد 2026).', 'dkv_yes' => 'قد تكون مستحقة: للمساكن التي تتجاوز قيمتها الضريبية 17,711,000 ليرة. يُصرَّح بها وتُدفع في فبراير من العام التالي، وتوجد إعفاءات.',
        'price' => 'سعر البيع المكتوب في سند الطابو (₺)', 'price_hint' => 'يجب ألا يقل عن القيمة الضريبية للعقار؛ التصريح بأقل من ذلك يترتب عليه غرامات.',
        'who' => 'من يدفع رسوم الطابو؟', 'split' => 'حسب القانون: 2% المشتري + 2% البائع', 'buyer_all' => 'المشتري يدفع 4% كاملة (شائع عملياً)',
        'coef' => 'المعامل المحلي لرسوم السجل العقاري', 'coef_hint' => 'تحدده المديرية العامة للطابو (TKGM) لكل مكتب؛ استخدمنا 3 كمثال. يظهر المبلغ الدقيق يوم الموعد.',
        'buyer' => 'يدفع المشتري', 'seller' => 'يدفع البائع', 'deed_fee' => 'رسوم الطابو', 'rf' => 'رسوم خدمة السجل العقاري',
        'extra_h' => 'ضع في ميزانيتك أيضاً (للمشترين الأجانب)', 'extras' => ['تقرير تقييم رسمي (للشراء بهدف الجنسية فقط)', 'مترجم محلّف في مكتب الطابو', 'تأمين الزلازل الإلزامي (DASK)', 'وكالة لدى كاتب العدل إذا كنت تشتري من الخارج', 'ضريبة القيمة المضافة على المشاريع الجديدة من المطوّرين (قد توجد إعفاءات)'],
        'cta_h' => 'تريد التكاليف الدقيقة لعقار معيّن؟', 'cta_p' => 'أرسل لنا العقار أو ميزانيتك. نتحقق من القيمة الضريبية والطابو والتنظيم العمراني ونرسل لك قائمة تكاليف كاملة مجاناً.',
        'interest' => 'Buying an apartment',
        'faq_h' => 'أسئلة يطرحها الأجانب',
        'faq' => [
            ['كم تبلغ ضريبة العقار في تركيا؟', 'تُفرض سنوياً على القيمة الضريبية لدى البلدية: 0.2% للمساكن داخل المدن الكبرى مثل إسطنبول (0.1% في غيرها)، و0.4% للمحلات والمكاتب، و0.6% لأراضي البناء، و0.2% للأراضي الزراعية. وتُدفع على قسطين في مايو ونوفمبر. وتُحصّل البلدية معها مساهمة لحماية التراث الثقافي بنسبة 10% من مبلغ الضريبة.'],
            ['هل تُحسب الضريبة على السعر الذي دفعته؟', 'لا. تُحسب على القيمة الضريبية التي تحددها البلدية، وهي عادة أقل من سعر السوق. وعند إعادة تقييم القيم لعام 2026 حُدّدت الزيادة بحيث لا تتجاوز ضعف قيمة 2025، ومنذ 2027 ترتفع القيمة كل عام بمعدل إعادة التقييم.'],
            ['هل ترتفع ضريبة العقار في تركيا في 2027؟', 'نعم لمعظم المالكين، مع أن النسب لا تتغير. ففي 1 يناير 2027 ترتفع كل قيمة ضريبية بمعدل إعادة التقييم لعام 2027 البالغ 27.83%، إذ استبدل القانون رقم 7566 القاعدة القديمة التي كانت تطبّق نصف المعدل فقط. فالمسكن في إسطنبول الذي قيمته الضريبية 5,000,000 ليرة في 2026 تصبح قيمته 6,391,500 ليرة ويدفع 12,783 ليرة سنوياً بدلاً من 10,000 ليرة، إضافةً إلى مساهمة الـ10%، ما لم يخفّض قرار رئاسي هذه الزيادة. وتستخدم هذه الحاسبة أرقام 2026 إلى أن تُؤكَّد أرقام 2027 في يناير.'],
            ['كم رسوم الطابو في تركيا عام 2026؟', '4% من سعر البيع المصرّح به: قانونياً 2% على المشتري و2% على البائع، لكن في كثير من الصفقات يدفعها المشتري كاملة. وتضاف رسوم خدمة السجل العقاري (2,227 ليرة × المعامل المحلي في 2026).'],
            ['ما ضريبة المساكن عالية القيمة؟', 'ضريبة سنوية إضافية على المساكن التي تتجاوز قيمتها الضريبية 17,711,000 ليرة في 2026: 0.3% أو 0.6% أو 1% على الجزء الزائد عن الحد، ويُصرَّح بها وتُدفع في فبراير من العام التالي. بعض المالكين معفون.'],
            ['هل يدفع الأجانب الضريبة نفسها؟', 'نعم. يدفع المالك الأجنبي ضريبة العقار السنوية ورسوم الطابو نفسها كالمالك التركي، ومنذ 9 ديسمبر 2024 لا يحتاج المشتري الأجنبي إلى تقرير تقييم رسمي إلا في الشراء بهدف الجنسية (تعميم TKGM رقم 2024/4).'],
            ['متى تُدفع ضريبة العقار في تركيا، وهل يمكن دفعها من الخارج؟', 'على قسطين: الأول بين 1 مارس و31 مايو، والثاني بين 1 و30 نوفمبر (آخر يوم في 2026 هو 30 نوفمبر). يمكنك الدفع لدى البلدية التي يقع فيها العقار، أو عبر موقع البلدية الإلكتروني، أو بوابة e-Devlet، أو البنوك المتعاقدة بما فيها الخدمات المصرفية عبر الإنترنت، لذلك يدفع المالكون المقيمون في الخارج عادةً عبر الإنترنت. ويُضاف إلى التأخر في الدفع فائدة تأخير شهرية.'],
            ['اشتريت عقاراً أو بعته هذا العام: من يدفع ضريبة هذا العام؟', 'يدفع البائع ضريبة سنة البيع كاملة، ويبدأ المشتري الدفع من السنة التالية، وعليه إبلاغ البلدية بالشراء قبل نهاية سنة الشراء. وقبل نقل الطابو اطلب ما يثبت أن البائع ليس عليه دين لضريبة العقار، لأن المادة 30 من قانون ضريبة العقار تجعل البائع والمشتري مسؤولَين بالتضامن عن الضريبة غير المدفوعة حتى تاريخ النقل.'],
        ],
        'sources' => 'المصادر: قانون ضريبة العقار 1319 (ومنه المادة 29 بعد تعديلها بالقانون 7566، والمادة 30) والبلاغ العام رقم 89 (الجريدة الرسمية، 31 ديسمبر 2025)؛ البلاغ العام لقانون الإجراءات الضريبية رقم 599 (معدل إعادة التقييم 27.83%، الجريدة الرسمية، 24 نوفمبر 2026)؛ المادة 12 من القانون 2863 (مساهمة التراث الثقافي 10%)؛ قانون الرسوم 492؛ تعرفة TKGM لعام 2026؛ تعميم TKGM رقم 2024/4 (تقرير التقييم لشراء الجنسية فقط منذ 9 ديسمبر 2024)؛ فترتا التقسيط في 2026: 1 مارس–31 مايو و1–30 نوفمبر. معلومات عامة وليست استشارة ضريبية؛ الأسعار حتى ديسمبر 2026.',
        'other_tool' => 'تبيع؟ احسب ضريبة أرباح البيع ←',
        'name' => 'الاسم', 'phone' => 'الهاتف / واتساب', 'email' => 'البريد الإلكتروني', 'send' => 'أرسلوا لي قائمة التكاليف',
        'ok' => 'شكراً لك! سنتواصل معك خلال يوم عمل واحد.', 'err' => 'حدث خطأ. يرجى التواصل عبر واتساب.', 'need' => 'يرجى إضافة رقم هاتف أو بريد إلكتروني.', 'sending' => 'جارٍ الإرسال…',
        'privacy' => 'نستخدم بياناتك فقط للرد عليك.', 'wa_text' => 'مرحباً Land Istanbul، أرغب في قائمة التكاليف الكاملة لشراء عقار.',
    ];
    $ru = [
        'seo_title' => 'Налог на недвижимость в Турции 2026: калькулятор и ТАПУ',
        'description' => 'Бесплатный калькулятор 2026: налог на недвижимость (emlak vergisi), налог на дорогое жильё и сбор за ТАПУ при покупке в Турции. Официальные ставки, в лирах.',
        'tag' => 'Бесплатный калькулятор · ставки 2026', 'crumb' => 'Калькулятор налога на недвижимость',
        'h1' => 'Калькулятор налога на недвижимость в Турции 2026',
        'lead' => 'В Стамбуле и других мегаполисах жильё ежегодно облагается налогом 0,2% от налоговой стоимости в муниципалитете, а при покупке платится сбор за ТАПУ 4% от заявленной цены (по закону 2% покупатель и 2% продавец). Рассчитайте оба платежа для своего объекта ниже по официальным ставкам 2026 года, в турецких лирах.',
        'ex_h' => 'Примеры расчёта по ставкам 2026 года',
        'ex_p' => 'Условные цифры, не рыночные данные; расчёт по тем же ставкам 2026 года, что и в калькуляторе выше.',
        'ex_a' => 'Ежегодный налог: квартира в Стамбуле с налоговой стоимостью {tv}', 'ex_b' => 'Расходы при покупке: объект по заявленной цене {p}',
        'ex_rows_a' => ['Налоговая стоимость в муниципалитете', 'Ставка для жилья в мегаполисе', 'Налог на недвижимость за год', 'Взнос на охрану культурного наследия (10% от налога)', 'Первый платёж (1 марта–31 мая)', 'Второй платёж (1–30 ноября)', 'Итого за год'],
        'ex_rows_b' => ['Сбор ТАПУ, всего 4%', 'Доля покупателя 2%', 'Доля продавца 2%', 'Сбор за услуги реестра (₺{i} × коэффициент {c})', 'Покупатель платит при делении 2% + 2%', 'Покупатель платит, если берёт на себя все 4%'],
        'ex_dkv' => 'Дорогое жильё: при налоговой стоимости {tv} ежегодный налог составит {tax}, а налог на дорогое жильё добавит около {dkv} ({r} с суммы {ex} сверх порога {th}).',
        'rel_h' => 'Полезные материалы',
        'rel' => [['/blog/ru/title-deed-fee-turkey/', 'Сбор за тапу в Турции: 4%, заявленная цена и кто платит'], ['/blog/ru/turkish-citizenship-by-investment-2026/', 'Гражданство Турции за инвестиции в 2026 году: реальные расходы сверх $400 000'], ['/blog/ru/buy-land-in-istanbul/', 'Как купить землю в Стамбуле: зонирование, виды тапу и тревожные признаки'], ['/blog/ru/turkey-secure-payment-system-property-sales/', 'Система безопасных платежей при продаже недвижимости в Турции (с 1 декабря 2026 года)'], ['/blog/ru/tax-on-selling-property-in-turkey-non-resident/', 'Продаёте из-за рубежа? Налог при продаже недвижимости в Турции нерезидентом']],
        'tab_a' => 'Ежегодный налог', 'tab_b' => 'Расходы при покупке (ТАПУ)',
        'type' => 'Тип объекта', 'types' => ['res' => 'Жильё (квартира, вилла)', 'com' => 'Магазин, офис, другое здание', 'plot' => 'Участок под застройку (arsa)', 'field' => 'Сельхозземля (arazi)'],
        'where' => 'Где находится объект?', 'metro' => 'Стамбул или другой мегаполис', 'other' => 'Другой город',
        'tv' => 'Налоговая стоимость объекта (₺)', 'tv_hint' => 'Налоговая стоимость в муниципалитете (emlak vergi değeri), обычно значительно ниже рыночной цены. Узнайте в муниципалитете или по квитанции сбора ТАПУ. Не знаете? Введите цену, чтобы увидеть максимум.',
        'annual' => 'Ежегодный налог на недвижимость', 'inst' => 'Платится двумя частями: до 31 мая и до 30 ноября', 'each' => 'каждая',
        'ck' => 'Плюс взнос на охрану культурного наследия — 10% от налога, взимается вместе с ним: {ck}. Итого за год: {tot}.',
        'dkv_h' => 'Налог на дорогое жильё', 'dkv_none' => 'Не начисляется: налоговая стоимость ниже ₺17 711 000 (порог 2026).', 'dkv_yes' => 'Может начисляться: жильё с налоговой стоимостью выше ₺17 711 000. Декларируется и платится в феврале следующего года; есть льготы.',
        'price' => 'Цена продажи в документе ТАПУ (₺)', 'price_hint' => 'Не может быть ниже налоговой стоимости объекта; занижение цены грозит штрафами.',
        'who' => 'Кто платит сбор ТАПУ?', 'split' => 'По закону: 2% покупатель + 2% продавец', 'buyer_all' => 'Покупатель платит все 4% (часто на практике)',
        'coef' => 'Местный коэффициент сбора реестра', 'coef_hint' => 'Устанавливается TKGM для каждого отделения; для примера взят 3. Точная сумма — в день сделки.',
        'buyer' => 'Платит покупатель', 'seller' => 'Платит продавец', 'deed_fee' => 'Сбор ТАПУ', 'rf' => 'Сбор за услуги реестра',
        'extra_h' => 'Заложите также (для иностранцев)', 'extras' => ['Официальный отчёт об оценке (только при покупке ради гражданства)', 'Присяжный переводчик в отделении ТАПУ', 'Обязательная страховка от землетрясений (DASK)', 'Нотариальная доверенность, если покупаете из-за рубежа', 'НДС при покупке новостройки у застройщика (возможны льготы)'],
        'cta_h' => 'Нужны точные расходы по конкретному объекту?', 'cta_p' => 'Пришлите объект или бюджет. Мы проверим налоговую стоимость, ТАПУ и зонирование и бесплатно пришлём полный список расходов.',
        'interest' => 'Buying an apartment',
        'faq_h' => 'Частые вопросы иностранцев',
        'faq' => [
            ['Какой налог на недвижимость в Турции?', 'Налог платится ежегодно с налоговой стоимости в муниципалитете: 0,2% для жилья в мегаполисах, например в Стамбуле (0,1% в других местах), 0,4% для магазинов и офисов, 0,6% для участков под застройку и 0,2% для сельхозземли. Платится двумя частями — в мае и ноябре. Вместе с налогом муниципалитет взимает взнос на охрану культурного наследия — 10% от суммы налога.'],
            ['Налог считается от цены покупки?', 'Нет. Он считается от налоговой стоимости, которую устанавливает муниципалитет; обычно она ниже рыночной цены. При переоценке на 2026 год рост был ограничен двукратной стоимостью 2025 года, а с 2027 года стоимость ежегодно растёт на коэффициент переоценки.'],
            ['Вырастет ли налог на недвижимость в Турции в 2027 году?', 'Да, для большинства владельцев, хотя ставки не меняются. 1 января 2027 года каждая налоговая стоимость вырастет на коэффициент переоценки 27,83%: Закон № 7566 заменил прежнее правило, по которому применялась лишь половина коэффициента. Квартира в Стамбуле с налоговой стоимостью ₺5 000 000 в 2026 году получит стоимость ₺6 391 500 и будет платить ₺12 783 в год вместо ₺10 000, плюс взнос 10%, если решение президента не снизит этот рост. Калькулятор использует данные 2026 года, пока цифры на 2027 год не подтвердятся в январе.'],
            ['Сколько стоит сбор ТАПУ в Турции в 2026 году?', '4% от заявленной цены: по закону 2% платит покупатель и 2% продавец, но во многих сделках всё платит покупатель. Добавляется сбор за услуги реестра (₺2 227 × местный коэффициент в 2026 году).'],
            ['Что такое налог на дорогое жильё?', 'Дополнительный ежегодный налог на жильё с налоговой стоимостью выше ₺17 711 000 в 2026 году: 0,3%, 0,6% или 1% с части выше порога; декларируется и платится в феврале следующего года. Некоторые владельцы освобождены.'],
            ['Иностранцы платят такой же налог?', 'Да. Иностранные владельцы платят тот же ежегодный налог и сбор ТАПУ, что и граждане Турции. С 9 декабря 2024 года официальный отчёт об оценке нужен иностранцу только при покупке ради гражданства (циркуляр TKGM 2024/4).'],
            ['Когда платить налог на недвижимость в Турции и можно ли заплатить из-за рубежа?', 'Двумя частями: первая — с 1 марта по 31 мая, вторая — с 1 по 30 ноября (в 2026 году последний день — 30 ноября). Платить можно в муниципалитете по месту объекта, на сайте муниципалитета, через e-Devlet или в банках-партнёрах, в том числе в интернет-банке, поэтому владельцы за границей обычно платят онлайн. За просрочку начисляются ежемесячные пени.'],
            ['Я купил или продал недвижимость в этом году: кто платит налог за этот год?', 'Налог за весь год продажи платит продавец; покупатель платит со следующего года и должен уведомить муниципалитет о покупке до конца года покупки. Перед переоформлением тапу попросите подтверждение, что у продавца нет долга по налогу на недвижимость: по статье 30 Закона о налоге на недвижимость покупатель и продавец солидарно отвечают за налог, не уплаченный до даты передачи.'],
        ],
        'sources' => 'Источники: Закон о налоге на недвижимость 1319 (в т. ч. ст. 29 в редакции Закона 7566 и ст. 30) и Общее сообщение № 89 (Официальная газета, 31.12.2025); Общее сообщение по Налоговому процессуальному кодексу № 599 (коэффициент переоценки 27,83%, Официальная газета, 24.11.2026); ст. 12 Закона 2863 (взнос на охрану культурного наследия 10%); Закон о сборах 492; тариф TKGM на 2026 год; циркуляр TKGM 2024/4 (отчёт об оценке только для гражданства, с 09.12.2024); сроки оплаты в 2026 году: 1 марта–31 мая и 1–30 ноября. Общая информация, не налоговая консультация; ставки на декабрь 2026.',
        'other_tool' => 'Продаёте? Рассчитайте налог с продажи →',
        'name' => 'Ваше имя', 'phone' => 'Телефон / WhatsApp', 'email' => 'Эл. почта', 'send' => 'Пришлите список расходов',
        'ok' => 'Спасибо! Мы свяжемся с вами в течение рабочего дня.', 'err' => 'Что-то пошло не так. Напишите нам в WhatsApp.', 'need' => 'Укажите телефон или e-mail.', 'sending' => 'Отправка…',
        'privacy' => 'Мы используем ваши данные только для ответа вам.', 'wa_text' => 'Здравствуйте, Land Istanbul! Хочу получить полный список расходов на покупку недвижимости.',
    ];
    $all = ['en' => $en, 'ar' => $ar, 'ru' => $ru];
    return $all[$lang] ?? $en;
}

function build_proptax_page_html($lang) {
    $t = pt_t($lang);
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
    $o .= '<label>' . $h($t['tv']) . '<div class="pt-money"><b>₺</b><input id="pt-tv" dir="ltr" inputmode="numeric" value="5.000.000"></div><small>' . $h($t['tv_hint']) . '</small></label></div>';
    $o .= '<div class="pt-res"><span>' . $h($t['annual']) . '</span><strong id="pt-annual">—</strong><em id="pt-ck"></em><em id="pt-inst"></em><div class="pt-dkv"><b>' . $h($t['dkv_h']) . '</b><p id="pt-dkv"></p></div></div></div>';
    // panel B
    $o .= '<div class="pt-grid" data-panel="b" hidden><div class="pt-form">';
    $o .= '<label>' . $h($t['price']) . '<div class="pt-money"><b>₺</b><input id="pt-price" dir="ltr" inputmode="numeric" value="10.000.000"></div><small>' . $h($t['price_hint']) . '</small></label>';
    $o .= '<div class="pt-seg"><span>' . $h($t['who']) . '</span><label><input type="radio" name="pt-who" value="split" checked> ' . $h($t['split']) . '</label><label><input type="radio" name="pt-who" value="buyer"> ' . $h($t['buyer_all']) . '</label></div>';
    $o .= '<label>' . $h($t['coef']) . '<input id="pt-coef" dir="ltr" inputmode="decimal" value="3"><small>' . $h($t['coef_hint']) . '</small></label></div>';
    $o .= '<div class="pt-res"><div class="pt-two"><div><span>' . $h($t['buyer']) . '</span><strong id="pt-buyer">—</strong></div><div><span>' . $h($t['seller']) . '</span><strong id="pt-seller">—</strong></div></div>';
    $o .= '<ul class="pt-lines"><li><span>' . $h($t['deed_fee']) . '</span><b id="pt-deed">—</b></li><li><span>' . $h($t['rf']) . '</span><b id="pt-rf">—</b></li></ul>';
    $o .= '<div class="pt-extra"><b>' . $h($t['extra_h']) . '</b><ul>';
    foreach ($t['extras'] as $x) $o .= '<li>' . $h($x) . '</li>';
    $o .= '</ul></div></div></div>';
    $o .= '<p class="pt-src">' . $h($t['sources']) . '</p><a class="lv-taxlink" href="' . $h(str_replace(SITE_URL, '', SITE_URL . '/tax-calculator/' . ($lang === 'en' ? '' : $lang . '/'))) . '">' . $h($t['other_tool']) . '</a></div></section>';

    // worked examples (static, crawlable; same rates as the calculator)
    $o .= pt_example_html($lang, $t);

    // lead form
    $o .= '<section class="lv-band"><div class="lv-wrap pt-cta"><div><h2>' . $h($t['cta_h']) . '</h2><p>' . $h($t['cta_p']) . '</p><a class="lv-wa" href="' . $h($wa) . '" target="_blank" rel="noopener" data-track="whatsapp">WhatsApp</a></div>';
    $o .= '<form class="li-lead-form" method="post" action="/mail.php" novalidate data-ok="' . $h($t['ok']) . '" data-err="' . $h($t['err']) . '" data-need="' . $h($t['need']) . '" data-sending="' . $h($t['sending']) . '">';
    $o .= '<input type="hidden" name="source" value="' . $h($url) . '"><input type="hidden" name="lang" value="' . $lang . '"><input type="hidden" name="interest" value="' . $h($t['interest']) . '"><input type="hidden" name="p_calculation" id="pt-calc" value="">';
    $o .= '<div class="li-hp" aria-hidden="true"><input type="text" name="website" tabindex="-1" autocomplete="off"></div>';
    $o .= '<input type="text" name="name" placeholder="' . $h($t['name']) . '" aria-label="' . $h($t['name']) . '" autocomplete="name">';
    $o .= '<div class="lv-two"><input type="tel" name="phone" dir="ltr" placeholder="' . $h($t['phone']) . '" aria-label="' . $h($t['phone']) . '" autocomplete="tel"><input type="email" name="email" placeholder="' . $h($t['email']) . '" aria-label="' . $h($t['email']) . '" autocomplete="email"></div>';
    $o .= '<button type="submit" class="li-submit">' . $h($t['send']) . '</button><p class="li-status" role="status" aria-live="polite"></p><p class="li-privacy">' . $h($t['privacy']) . '</p></form></div></section>';

    // FAQ (visible, matches schema)
    $o .= '<section class="pt-faq"><div class="lv-wrap"><h2>' . $h($t['faq_h']) . '</h2>';
    foreach ($t['faq'] as $f) $o .= '<details><summary>' . $h($f[0]) . '</summary><p>' . $h($f[1]) . '</p></details>';
    $o .= '<div class="pt-rel"><h3>' . $h($t['rel_h']) . '</h3><ul>';
    foreach ($t['rel'] as $r) $o .= '<li><a href="' . $h($r[0]) . '">' . $h($r[1]) . '</a></li>';
    $o .= '</ul></div></div></section></main>';
    $o .= '<script>window.PT=' . json_encode(['d' => PT_DATA, 'each' => $t['each'], 'inst' => $t['inst'], 'ck' => $t['ck'], 'dkv_none' => $t['dkv_none'], 'dkv_yes' => $t['dkv_yes']], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . ';</script>';
    $o .= '<script>' . pt_js() . '</script>';
    $o .= page_footer();
    return $o;
}

/** Fixed worked examples, computed from PT_DATA with the same method as pt_js(). */
function pt_example_values() {
    $D = PT_DATA;
    $tv = 5000000; $rate = $D['rates']['res'] * 2; $tax = $tv * $rate; $ck = $tax * $D['ck'];
    $price = 10000000; $deed = $price * $D['deed']; $rf = $D['tkgm'] * $D['coef'];
    $tv2 = 20000000; $b = $D['dkv']; $r = $D['dkv_rates'];
    $dkv = (min($tv2, $b[1]) - $b[0]) * $r[0] + max(0, min($tv2, $b[2]) - $b[1]) * $r[1] + max(0, $tv2 - $b[2]) * $r[2];
    return ['tv' => $tv, 'rate' => $rate, 'tax' => $tax, 'ck' => $ck, 'price' => $price, 'deed' => $deed, 'rf' => $rf,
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
              [str_replace(['{i}', '{c}'], [number_format(PT_DATA['tkgm'], 0, '.', $sep), PT_DATA['coef']], $B[3]), $m($v['rf'])], [$B[4], $m($v['deed'] + $v['rf'])]];
    $totB = [$B[5], $m($v['deed'] * 2 + $v['rf'])];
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
    var tv = num($('pt-tv').value), rate = D.rates[type] * (metro ? 2 : 1), tax = tv * rate;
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
    var deed = price * D.deed, rf = D.tkgm * coef, all = root.querySelector('[name=pt-who]:checked').value === 'buyer';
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
