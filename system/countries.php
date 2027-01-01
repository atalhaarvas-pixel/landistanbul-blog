<?php
/**
 * Country landing pages for international buyers:
 *   /buy-property-in-turkey/                 hub (EN)      /buy-property-in-turkey/ar/   hub (AR)
 *   /buy-property-in-turkey/<country>/       guide (EN)    .../<country>/ar/             guide (AR, Arab countries)
 * Facts checked in November 2026; every country page lists its sources. Update lc_countries() when rules change.
 */

function lc_base() { return SITE_URL . '/buy-property-in-turkey/'; }
function lc_url($slug, $lang) {
    return lc_base() . ($slug ? $slug . '/' : '') . ($lang === 'en' ? '' : $lang . '/');
}
function lc_sfx($lang) { return $lang === 'en' ? '' : $lang . '/'; }

function lc_t($lang) {
    $en = [
        'hub_title' => 'Buying Property in Turkey From Abroad: Country Guides 2026',
        'hub_desc' => 'Visa, property rights, dual citizenship and money transfers for buyers from Pakistan, Saudi Arabia, the UAE, Qatar, Kuwait, Iraq, Germany and the UK.',
        'hub_tag' => 'International buyers',
        'hub_h1' => 'Buying property in Turkey from your country',
        'hub_lead' => 'The rules that matter most depend on your passport: whether you need a visa, whether your country lets you keep a second nationality, and how you can send money. Pick your country for a guide written for you.',
        'hub_other_h' => 'Your country is not listed?',
        'hub_other_p' => 'We work with buyers from many countries. Send us your nationality and plans, and we will check the rules for you.',
        'hub_nat' => ['/blog/buy-apartment-in-istanbul-as-a-foreigner/#nationalities', 'Which nationalities can and cannot buy property in Turkey', 'Citizens of most countries can buy in their own name; a few, Syria above all, cannot. See the list and its sources:'],
        'title' => 'Buying Property in Turkey From %s: 2026 Guide',
        'desc' => 'Visa, property rights, dual citizenship, residence, citizenship and money transfers for %s buyers of property in Turkey, updated %s.',
        'tag' => 'Guide for buyers from %s',
        'h1' => 'Buying property in Turkey from %s',
        'glance' => 'At a glance for buyers from %s',
        'lead' => 'What a buyer from %s needs to check before buying in Turkey: the visa, your right to buy, dual citizenship, the residence and citizenship routes, and how to send the money. Checked in %s.',
        'rows' => ['visa' => 'Visiting Turkey', 'buy' => 'Can you buy property?', 'dual' => 'Dual citizenship at home', 'routes' => 'Residence and citizenship', 'money' => 'Sending the money'],
        'routes' => 'Residence permit with a home worth $200,000; investor residence from $150,000 in deposits, bonds or funds; citizenship with $400,000 of qualifying property.',
        'fit_h' => 'What usually makes sense for you',
        'steps_h' => 'How buying works when you live abroad',
        'steps' => [
            ['Shortlist and view remotely', 'We send verified options and run live video viewings, so your first trip is to decide, not to search.'],
            ['Tax number and bank account', 'You need a Turkish tax number and a Turkish bank account. Both can be arranged with a power of attorney.', ['/blog/turkish-tax-number-for-foreigners/', 'How to get a Turkish tax number']],
            ['Power of attorney', 'Sign it at a Turkish consulate or before a notary in your country (legalised or apostilled as required) if you will not be in Turkey for the deed.'],
            ['Checks before you pay', 'Title type, debts and liens on the deed, building and occupancy permits, earthquake-safety record and the price against the market.'],
            ['Payment', 'Payment through the bank. Since 9 December 2024 a valuation report is needed only for a citizenship purchase (TKGM Circular 2024/4). Since 1 December 2026 the price can be paid through the bank-held Secure Payment System, optional in its first phase.'],
            ['Title deed and handover', 'The deed is issued in your name at the land registry; then earthquake insurance (DASK), utilities and, if you need it, the residence permit file.'],
        ],
        'tools_h' => 'Free tools',
        'tools' => [['Citizenship & residence check', 'See in 60 seconds which route fits your budget.', 'elig'], ['Free property valuation', 'Already own in Turkey? Get a realistic price range.', 'val'], ['Capital gains tax calculator', 'Selling? Check the tax in Turkish lira.', 'tax']],
        'faq_h' => 'Questions buyers from %s ask',
        'sources_h' => 'Sources (checked %s)',
        'disclaimer' => 'General information, not legal or tax advice. Visa, nationality and banking rules change; confirm your case with the authorities of your country and with a lawyer in Turkey before you pay.',
        'form_h' => 'Get a free consultation',
        'form_p' => 'Tell us your budget and plans. We reply in your language, usually the same day.',
        'f_country' => 'Country',
        'interests' => ['Buying an apartment' => 'Buying a home or investment property', 'Turkish citizenship by investment' => 'Turkish citizenship by investment', 'Residence permit by property' => 'Residence permit', 'Selling my property in Turkey' => 'Selling my property in Turkey', 'Buying land' => 'Buying land'],
        'wa_text' => 'Hello Land Istanbul, I am writing from %s about buying property in Turkey.',
        'all' => 'All country guides',
        'crumb' => 'International buyers',
        'read' => 'Read the guide →',
        'updated_label' => 'December 2026',
        'guides_h' => 'Guides to read before you buy',
        'guides' => [
            ['/blog/turkish-citizenship-by-investment-2026/', 'Turkish citizenship by investment in 2026: the $400,000 property route, step by step'],
            ['/blog/turkey-residence-permit-150000-investor-2026/', 'The $150,000 investor residence permit compared with buying a home'],
            ['/blog/title-deed-fee-turkey/', 'Title deed fee in Turkey: the 4% tapu fee and who pays it'],
            ['/blog/turkey-secure-payment-system-property-sales/', "Turkey's Secure Payment System for property sales (from 1 December 2026)"],
            ['/blog/renew-residence-permit-turkey-property/', 'Renewing a residence permit as a property owner: timing, days abroad and documents'],
        ],
        'stay_faq' => [
            'free' => ['Do I need a residence permit if I only come to Turkey for holidays?', 'No. Visa-free visits of up to 90 days cover most holiday stays. A residence permit is for living in Turkey, and a permit based on property needs a home you really use as your residence. Long absences are a grey area: the limit of 120 days abroad a year was repealed from Law No. 6458 in 2016, but Article 29 of the Implementing Regulation still names it as a ground for refusal. A holiday home needs no permit at all.'],
            'visa' => ['Can I keep a Turkish residence permit if I live mostly in %s?', 'It is risky. For a permit based on property, the home must be used as your residence. The limit of 120 days abroad a year was repealed from Law No. 6458 in 2016, but Article 29 of the Implementing Regulation still names it as a ground for refusal, cancellation or non-extension, except for compulsory public service, duty, education or health, and sources disagree on whether it is applied. Ask the provincial migration directorate before long absences. If you will mainly visit, plan your trips on visas and keep the permit for the years you live here.'],
        ],
        'stay_sources' => [
            ['Law No. 6458 on Foreigners and International Protection, Turkish text (Göç İdaresi): Art. 33(1)(c) on 120 days abroad repealed by Law No. 6735 (2016), Art. 33(2) leaves time abroad to a regulation (read 23 December 2026)', 'https://www.goc.gov.tr/kurumlar/goc.gov.tr/Kanunlar/YUKK/YUKK-TURKCE.pdf'],
            ['Implementing Regulation of Law No. 6458 (Lexpera, last amended 13 August 2022): Art. 29(1)(c) still names 120 days abroad in the last year, with exceptions for compulsory public service, duty, education and health', 'https://www.lexpera.com.tr/mevzuat/yonetmelikler/yabancilar-ve-uluslararasi-koruma-kanununun-uygulanmasina-iliskin-yonetmelik'],
        ],
    ];
    $ar = [
        'hub_title' => 'شراء عقار في تركيا من الخارج: أدلة حسب الدولة 2026',
        'hub_desc' => 'أدلة شراء عقار في تركيا من الخارج حسب الدولة: التأشيرة وحق التملك والجنسية المزدوجة والإقامة وتحويل الأموال للمشترين من السعودية والإمارات وقطر والكويت والعراق.',
        'hub_tag' => 'المشترون الدوليون',
        'hub_h1' => 'شراء عقار في تركيا من بلدك',
        'hub_lead' => 'القواعد الأهم تعتمد على جواز سفرك: هل تحتاج إلى تأشيرة، وهل يسمح بلدك بجنسية ثانية، وكيف تحوّل الأموال. اختر بلدك لتقرأ دليلاً كُتب لك.',
        'hub_other_h' => 'بلدك غير موجود في القائمة؟',
        'hub_other_p' => 'نعمل مع مشترين من دول كثيرة. أرسل لنا جنسيتك وخططك وسنتحقق من القواعد لك.',
        'hub_nat' => ['/blog/ar/buy-apartment-in-istanbul-as-a-foreigner/#nationalities', 'الجنسيات المسموح لها والممنوعة من التملك في تركيا', 'يحق لمواطني معظم الدول الشراء بأسمائهم، باستثناء جنسيات قليلة أبرزها السورية. اطّلع على القائمة ومصادرها:'],
        'title' => 'شراء عقار في تركيا من %s: دليل 2026',
        'desc' => 'التأشيرة وحق التملك والجنسية المزدوجة وخيارات الإقامة والجنسية وتحويل الأموال للمشترين من %s، محدَّث %s.',
        'tag' => 'دليل للمشترين من %s',
        'h1' => 'شراء عقار في تركيا من %s',
        'glance' => 'لمحة سريعة للمشترين من %s',
        'lead' => 'ما يحتاج المشتري من %s إلى التحقق منه قبل الشراء في تركيا: التأشيرة، وحقك في التملك، والجنسية المزدوجة، ومسارات الإقامة والجنسية، وطريقة تحويل الأموال. تم التحقق في %s.',
        'rows' => ['visa' => 'زيارة تركيا', 'buy' => 'هل يمكنك شراء عقار؟', 'dual' => 'الجنسية المزدوجة في بلدك', 'routes' => 'الإقامة والجنسية', 'money' => 'تحويل الأموال'],
        'routes' => 'إقامة بمنزل قيمته 200 ألف دولار؛ إقامة المستثمر من 150 ألف دولار في ودائع أو سندات أو صناديق؛ الجنسية بعقار مؤهل بقيمة 400 ألف دولار.',
        'fit_h' => 'ما الذي يناسبك عادةً',
        'steps_h' => 'كيف يتم الشراء وأنت تعيش في الخارج',
        'steps' => [
            ['قائمة مختارة ومعاينة عن بُعد', 'نرسل لك خيارات موثّقة ونجري معاينات مباشرة بالفيديو، فتكون رحلتك الأولى لاتخاذ القرار لا للبحث.'],
            ['الرقم الضريبي والحساب البنكي', 'تحتاج إلى رقم ضريبي تركي وحساب في بنك تركي، ويمكن ترتيبهما بوكالة.', ['/blog/ar/turkish-tax-number-for-foreigners/', 'كيف تحصل على الرقم الضريبي في تركيا']],
            ['الوكالة', 'وقّعها في قنصلية تركية أو لدى كاتب عدل في بلدك (مع التصديق أو الأبوستيل حسب الحاجة) إذا لم تكن في تركيا يوم نقل الطابو.'],
            ['التحقق قبل الدفع', 'نوع الطابو، والديون والرهون عليه، وتراخيص البناء والإسكان، وسجل السلامة الزلزالية، والسعر مقارنة بالسوق.'],
            ['الدفع', 'الدفع عبر البنك. ومنذ 9 ديسمبر 2024 لا يلزم تقرير التقييم إلا في الشراء بهدف الجنسية (تعميم TKGM رقم 2024/4). ومنذ 1 ديسمبر 2026 يمكن دفع الثمن عبر نظام الدفع الآمن لدى البنوك، واستخدامه اختياري في المرحلة الأولى.'],
            ['الطابو والاستلام', 'يصدر الطابو باسمك في دائرة الطابو، ثم تأمين الزلازل (DASK) والعدادات، وملف الإقامة إذا احتجت إليه.'],
        ],
        'tools_h' => 'أدوات مجانية',
        'tools' => [['اختبار الجنسية والإقامة', 'اعرف خلال 60 ثانية المسار المناسب لميزانيتك.', 'elig'], ['تقييم مجاني للعقار', 'تملك عقاراً في تركيا؟ احصل على نطاق سعر واقعي.', 'val'], ['حاسبة ضريبة الأرباح', 'تبيع؟ احسب الضريبة بالليرة التركية.', 'tax']],
        'faq_h' => 'أسئلة يطرحها المشترون من %s',
        'sources_h' => 'المصادر (تم التحقق في %s)',
        'disclaimer' => 'معلومات عامة وليست استشارة قانونية أو ضريبية. قواعد التأشيرة والجنسية والبنوك تتغير؛ تأكد من حالتك لدى سلطات بلدك ومع محامٍ في تركيا قبل الدفع.',
        'form_h' => 'احصل على استشارة مجانية',
        'form_p' => 'أخبرنا بميزانيتك وخططك، وسنرد عليك بلغتك، غالباً في اليوم نفسه.',
        'f_country' => 'الدولة',
        'interests' => ['Buying an apartment' => 'شراء منزل أو عقار استثماري', 'Turkish citizenship by investment' => 'الجنسية التركية عبر الاستثمار', 'Residence permit by property' => 'الإقامة', 'Selling my property in Turkey' => 'بيع عقاري في تركيا', 'Buying land' => 'شراء أرض'],
        'wa_text' => 'مرحباً لاند إسطنبول، أكتب لكم من %s بخصوص شراء عقار في تركيا.',
        'all' => 'كل أدلة الدول',
        'crumb' => 'المشترون الدوليون',
        'read' => 'اقرأ الدليل ←',
        'updated_label' => 'ديسمبر 2026',
        'guides_h' => 'أدلة تقرأها قبل الشراء',
        'guides' => [
            ['/blog/ar/turkish-citizenship-by-investment-2026/', 'الجنسية التركية عن طريق الاستثمار في 2026: مسار العقار بقيمة 400 ألف دولار خطوة بخطوة'],
            ['/blog/ar/turkey-residence-permit-150000-investor-2026/', 'إقامة المستثمر بـ150 ألف دولار مقارنةً بشراء منزل'],
            ['/blog/ar/title-deed-fee-turkey/', 'رسوم الطابو في تركيا: نسبة 4% ومن يدفعها'],
            ['/blog/ar/turkey-secure-payment-system-property-sales/', 'نظام الدفع الآمن لبيع العقارات في تركيا (من 1 ديسمبر 2026)'],
            ['/blog/ar/renew-residence-permit-turkey-property/', 'تجديد الإقامة العقارية في تركيا: المواعيد وأيام السفر والأوراق'],
        ],
        'stay_faq' => [
            'free' => ['هل أحتاج إلى إقامة إذا كنت أزور تركيا في العطلات فقط؟', 'لا. الزيارات دون تأشيرة لمدة تصل إلى 90 يوماً تغطي معظم إقامات العطلة. أما تصريح الإقامة فهو للعيش في تركيا، والإقامة القائمة على العقار تشترط منزلاً تسكنه فعلاً. والغياب الطويل مسألة غير محسومة: فقد أُلغي حدّ الـ120 يوماً خارج تركيا في السنة من القانون رقم 6458 عام 2016، لكن المادة 29 من اللائحة التنفيذية ما زالت تذكره سبباً للرفض. أما بيت العطلة فلا يحتاج إلى إقامة أصلاً.'],
            'visa' => ['هل يمكنني الاحتفاظ بالإقامة التركية إذا كنت أعيش معظم العام في %s؟', 'في ذلك مخاطرة. ففي الإقامة القائمة على العقار يجب أن يكون المنزل مسكنك الفعلي. وقد أُلغي حدّ الـ120 يوماً خارج تركيا في السنة من القانون رقم 6458 عام 2016، لكن المادة 29 من اللائحة التنفيذية ما زالت تذكره سبباً لرفض الإقامة أو إلغائها أو عدم تجديدها، باستثناء الخدمة العامة الإلزامية والمهام الرسمية والدراسة والعلاج، والمصادر مختلفة في تطبيقه. اسأل مديرية الهجرة في الولاية قبل أي غياب طويل. إذا كنت ستزور تركيا فقط، فخطط لرحلاتك بالتأشيرة واحتفظ بالإقامة للسنوات التي تعيش فيها هنا.'],
        ],
    ];
    return $lang === 'ar' ? $ar : $en;
}

function lc_countries() {
    return [
        'pakistan' => [
            'code' => 'PK', 'langs' => ['en'], 'stay' => 'visa',
            'en' => [
                'name' => 'Pakistan', 'from' => 'Pakistan', 'buyers' => 'Pakistan',
                'meta' => 'Buying property in Turkey from Pakistan in 2026: visa, dual nationality, tax in Pakistan on Turkish rent and gains, State Bank rules, power of attorney.',
                'visa' => 'A visa is required. A single-entry e-Visa for up to 30 days is available if you hold a valid US, UK, Ireland or Schengen visa or residence permit; otherwise apply for a sticker visa at a Turkish mission.',
                'buy' => 'Yes. Pakistani citizens can buy homes, commercial units and land, within the limits that apply to all foreigners (no military or security zones, area caps per person and per district).',
                'dual' => 'Pakistan allows dual nationality only with the countries on its official list (22 in Pakistani press reports of April 2025). Türkiye is not on it: the same reports said work on an arrangement with Türkiye had only begun, and we found no announced agreement when we checked on 26 December 2026. Check with the Directorate General of Immigration & Passports before applying for Turkish citizenship.',
                'money' => 'If you live in Pakistan, ask your bank in writing before you sign: the State Bank\'s general permission for individuals covers listed foreign shares up to $25,000 a year, not homes. Overseas Pakistanis usually pay from accounts abroad.',
                'fit' => [
                    'For many Pakistani families the first question is not the property but the passport: until Türkiye is added to Pakistan\'s dual-nationality list, taking Turkish citizenship may mean giving up Pakistani nationality. We check this with you before anything else.',
                    'Because of that, many buyers start with residence: a home worth at least $200,000 gives a residence permit for the family, and since 18 November 2026 a $150,000 investment in Turkish deposits, bonds or funds gives a 3-year investor permit.',
                    'Families who are ready for citizenship use the $400,000 property route, which covers the spouse and children under 18 in one file.',
                ],
                'faq' => [
                    ['Can Pakistani nationals get Turkish citizenship by investment?', 'Yes. The $400,000 property route is open to Pakistani nationals. The open question is on the Pakistani side: Türkiye is not yet on Pakistan\'s dual-nationality list, so confirm with the Directorate General of Immigration & Passports whether you would need to give up Pakistani nationality.'],
                    ['Do I have to travel to Turkey to buy?', 'No. You can view properties by video and give a power of attorney at a Turkish mission in Pakistan, or before a Pakistani notary with an apostille from the Ministry of Foreign Affairs, so that a lawyer completes the tax number, bank account and title deed for you.'],
                    ['Can I get a residence permit if I buy a home?', 'Yes, if the home is worth at least $200,000 at purchase, is residential and you use it as your home. The permit is issued for up to two years at a time and renewed while the conditions are met.'],
                    ['How do I enter Turkey to view properties?', 'With a Turkish visa. If you hold a valid US, UK, Ireland or Schengen visa or residence permit, you can apply online for a conditional e-Visa; otherwise apply at a Turkish mission.'],
                    ['Do I pay tax in Pakistan on a property in Turkey?', 'Yes, if you are tax resident in Pakistan. Rent and sale gains from abroad are part of your taxable income there, and Turkish tax paid on the same income is credited under Article 22 of the Turkey–Pakistan tax treaty. After five years of ownership Turkey no longer taxes the gain, but Pakistan still does.'],
                    ['Do I have to declare a home in Turkey to the FBR?', 'Yes, if you are resident in Pakistan and your foreign assets are worth $100,000 or more, or your foreign income is $10,000 or more a year. The statement under section 116A of the Income Tax Ordinance is filed with your yearly return.'],
                    ['Can I send money from Pakistan to buy a home in Turkey?', 'Not without asking first. The State Bank\'s manual gives individuals a general permission for listed foreign shares up to $25,000 a year and says nothing about homes; other private transfers need an application on Form M. Ask your bank in writing before you pay a deposit.'],
                ],
                'sources' => [
                    ['Gulf News (26 April 2025): Pakistan expands dual nationality to 22 countries; work begun on Türkiye', 'https://gulfnews.com/world/asia/pakistan/new-citizenship-law-pakistan-expands-dual-nationality-to-22-additional-countries-1.500107051'],
                    ['Express Tribune (25 April 2025): Citizenship (Amendment) Bill 2024 approved in committee; 22 countries, draft proposal on Türkiye under review', 'https://tribune.com.pk/story/2542032/new-law-lets-pakistanis-hold-dual-nationality-with-22-countries'],
                    ['DGIP Pakistan: Dual nationality', 'https://dgip.gov.pk/immigration/dual_nationality.php'],
                    ['Turkish Ministry of Foreign Affairs: Visa information for foreigners (Pakistan: ordinary passports need a visa; one-month single-entry e-Visa with a valid Schengen, US, UK or Ireland visa or residence permit; read 13 December 2026)', 'https://www.mfa.gov.tr/visa-information-for-foreigners.en.mfa?level=1'],
                    ['My Turkey Adventure: Turkey visa for Pakistani citizens 2026', 'https://myturkeyadventure.com/s/turkey-visa-for-pakistan'],
                    ['ilmpoints: dual nationality of Pakistan, 22 countries without Türkiye, draft under review (updated 26 November 2026)', 'https://ilmpoints.com/dual-nationality-pakistan-2026/'],
                    ['Turkey–Pakistan tax treaty of 14 November 1985, Articles 6, 13 and 22 (Law No. 3457, Official Gazette 1 June 1988, in Turkish; read 26 December 2026)', 'https://www5.tbmm.gov.tr/tutanaklar/KANUNLAR_KARARLAR/kanuntbmmc071/kanuntbmmc071/kanuntbmmc07103457.pdf'],
                    ['PwC Pakistan: taxes on personal income, worldwide income of residents (24 August 2026)', 'https://taxsummaries.pwc.com/pakistan/individual/taxes-on-personal-income'],
                    ['PwC Pakistan: residence test (24 August 2026)', 'https://taxsummaries.pwc.com/pakistan/individual/residence'],
                    ['PwC Pakistan: income determination, gains on property outside Pakistan (24 August 2026)', 'https://taxsummaries.pwc.com/pakistan/individual/income-determination'],
                    ['PwC Pakistan: foreign tax relief and treaties (24 August 2026)', 'https://taxsummaries.pwc.com/pakistan/individual/foreign-tax-relief-and-tax-treaties'],
                    ['PwC Pakistan: tax administration, 30 September return and foreign assets statement (24 August 2026)', 'https://taxsummaries.pwc.com/pakistan/individual/tax-administration'],
                    ['PwC Pakistan: significant developments, Capital Value Tax on foreign assets abolished (24 August 2026)', 'https://taxsummaries.pwc.com/pakistan/individual/significant-developments'],
                    ['Federal Board of Revenue: section 116A, foreign income and assets statement', 'https://www.fbr.gov.pk/section-116A/152720'],
                    ['ProPakistani: Pakistani-owned homes in Turkey and the tax authorities (31 October 2022)', 'https://propakistani.pk/2022/10/31/fbr-to-tax-pakistani-owned-properties-in-turkey/'],
                    ['State Bank of Pakistan: Foreign Exchange Manual, Chapter 16, private remittances (read 26 December 2026)', 'https://www.sbp.org.pk/assets/document/Chapter-16-foreign-exchange-manual.pdf'],
                    ['State Bank of Pakistan: Foreign Exchange Manual, Chapter 20, investment abroad by residents (read 26 December 2026)', 'https://www.sbp.org.pk/assets/document/Chapter-20-foreign-exchange-manual.pdf'],
                    ['Turkish Consulate General in Karachi: Apostille Convention (20 October 2025)', 'https://karachi-cg.mfa.gov.tr/Mission/ShowInfoNote/415170'],
                    ['Turkish Consulate General in Karachi: sworn translators (20 October 2025)', 'https://karachi-cg.mfa.gov.tr/Mission/ShowInfoNote/415171'],
                    ['Turkish Embassy in Islamabad: area of responsibility, consulates in Pakistan', 'https://islamabad-emb.mfa.gov.tr/Mission/About'],
                    ['Ministry of Foreign Affairs of Pakistan: apostille offices, fees and online registration (read 26 December 2026)', 'https://mofa.gov.pk/consular-service-attestation-of-documents'],
                ],
            ],
        ],
        'saudi-arabia' => [
            'code' => 'SA', 'langs' => ['en', 'ar'], 'stay' => 'free', 'stay_skip' => ['ar'],
            'en' => [
                'name' => 'Saudi Arabia', 'from' => 'Saudi Arabia', 'buyers' => 'Saudi Arabia',
                'meta' => 'Buying property in Turkey from Saudi Arabia in 2026: 90 visa-free days, property rights, Saudi nationality rules, residence with a $200,000 home, transfers.',
                'visa' => 'No visa needed: Saudi citizens with ordinary passports can stay up to 90 days in any 180-day period. Longer stays need a residence permit.',
                'buy' => 'Yes. Saudi citizens can buy homes, commercial units and land, within the limits that apply to all foreigners.',
                'dual' => 'Under Article 11 of the Saudi Nationality Law, a Saudi may not take a foreign nationality without prior government permission, and one acquired without it can lead to loss of Saudi nationality. Most Saudi buyers therefore do not apply for Turkish citizenship; check with the Saudi authorities first.',
                'money' => 'Transfers go bank to bank. Turkish banks ask for documents showing the source of the funds, so keep them ready.',
                'fit' => [
                    'With 90 visa-free days in every 180, most Saudi families buy for the home itself: a summer base, a city apartment near hospitals, schools and shopping, or a property that earns rent while you are away.',
                    'For longer stays, a home worth at least $200,000 that you live in supports a residence permit for the family; the new investor permit from $150,000 is an option if you prefer to keep part of your money in deposits or funds.',
                    'Because Saudi law does not generally allow a second nationality, we plan Saudi purchases around value, location and rental demand, not around citizenship.',
                ],
                'faq' => [
                    ['Do Saudi citizens need a visa to view property in Turkey?', 'No. Ordinary passport holders can stay up to 90 days in any 180-day period without a visa.'],
                    ['Can I rent out my apartment while I am in Saudi Arabia?', 'Yes. Long-term rentals are allowed; short-term holiday letting needs a licence. Rental income is declared in Turkey.'],
                    ['Can my family stay longer than 90 days?', 'Yes, with a short-term residence permit. Owning a home worth at least $200,000 that you use as your residence is one basis for it.'],
                    ['Can a Saudi citizen apply for Turkish citizenship?', 'The Turkish route is open, but under Article 11 of the Saudi Nationality Law a Saudi needs prior government permission to take another nationality. Confirm with the Saudi authorities before applying.'],
                ],
                'sources' => [
                    ['Arab News: Saudi tourists get visa exemption to visit Türkiye', 'https://www.arabnews.pk/node/2431051/business-economy'],
                    ['Wego: Türkiye and Saudi Arabia visa agreement (May 2026)', 'https://blog.wego.com/turkiye-and-saudi-arabia-visa-agreement/'],
                    ['Saudipedia: Saudi Nationality Law, Article 11 (no foreign nationality without prior permission) and revocation for acquiring one in breach of it (27 February 2023)', 'https://saudipedia.com/en/saudi-nationality-law'],
                    ['Arab News (29 October 2014): Civil Status spokesman, "The Kingdom does not allow dual nationality" under Articles 11 and 13', 'https://arabnews.com/node/651851'],
                ],
            ],
            'ar' => [
                'name' => 'السعودية', 'from' => 'السعودية', 'buyers' => 'السعودية',
                // Held unchanged while its top-5 Arabic result is watched (seo/log.md, 11 Dec 2026): own label and sources.
                'updated_label' => 'نوفمبر 2026',
                'sources' => [
                    ['Arab News: Saudi tourists get visa exemption to visit Türkiye', 'https://www.arabnews.pk/node/2431051/business-economy'],
                    ['Wego: Türkiye and Saudi Arabia visa agreement (May 2026)', 'https://blog.wego.com/turkiye-and-saudi-arabia-visa-agreement/'],
                    ['The New Arab: Saudi citizenship rules on dual nationality', 'https://english.alaraby.co.uk/news/saudi-arabia-allow-mothers-pass-citizenship'],
                ],
                'visa' => 'لا حاجة إلى تأشيرة: يمكن لحاملي الجوازات العادية من المواطنين السعوديين البقاء حتى 90 يوماً خلال كل 180 يوماً. الإقامة الأطول تتطلب تصريح إقامة.',
                'buy' => 'نعم. يمكن للمواطنين السعوديين شراء المنازل والوحدات التجارية والأراضي ضمن القيود التي تسري على جميع الأجانب.',
                'dual' => 'قانون الجنسية السعودي لا يعترف عموماً بالجنسية المزدوجة، لذا لا يتقدم معظم المشترين السعوديين للجنسية التركية. تأكد من السلطات السعودية قبل اكتساب جنسية أخرى.',
                'money' => 'التحويل يتم من بنك إلى بنك، وتطلب البنوك التركية مستندات تثبت مصدر الأموال، فاحرص على تجهيزها.',
                'fit' => [
                    'مع 90 يوماً دون تأشيرة في كل 180 يوماً، تشتري معظم العائلات السعودية من أجل المنزل نفسه: مصيف، أو شقة في المدينة قرب المستشفيات والمدارس والأسواق، أو عقار يدرّ دخلاً من الإيجار في غيابك.',
                    'للإقامة الأطول، المنزل الذي لا تقل قيمته عن 200 ألف دولار وتسكنه يدعم إقامة العائلة، وإقامة المستثمر الجديدة من 150 ألف دولار خيار إذا فضّلت إبقاء جزء من أموالك في ودائع أو صناديق.',
                    'ولأن القانون السعودي لا يسمح عموماً بجنسية ثانية، نخطط لمشتريات العملاء السعوديين حول القيمة والموقع والطلب على الإيجار، لا حول الجنسية.',
                ],
                'faq' => [
                    ['هل يحتاج المواطن السعودي إلى تأشيرة لمعاينة العقارات في تركيا؟', 'لا. يمكن لحاملي الجوازات العادية البقاء حتى 90 يوماً خلال كل 180 يوماً دون تأشيرة.'],
                    ['هل يمكنني تأجير شقتي وأنا في السعودية؟', 'نعم. الإيجار طويل الأمد مسموح، أما الإيجار السياحي قصير الأمد فيحتاج إلى ترخيص. ويُصرَّح بدخل الإيجار في تركيا.'],
                    ['هل يمكن لعائلتي البقاء أكثر من 90 يوماً؟', 'نعم، بتصريح إقامة قصيرة الأمد. وامتلاك منزل لا تقل قيمته عن 200 ألف دولار تستخدمه للسكن أحد أسسه.'],
                    ['هل يمكن للمواطن السعودي التقدم للجنسية التركية؟', 'المسار التركي متاح، لكن قانون الجنسية السعودي لا يعترف عموماً بالجنسية المزدوجة. تأكد من السلطات السعودية قبل التقديم.'],
                ],
            ],
        ],
        'uae' => [
            'code' => 'AE', 'langs' => ['en', 'ar'], 'stay' => 'free',
            'en' => [
                'name' => 'the UAE', 'from' => 'the UAE', 'buyers' => 'the UAE', 'title_name' => 'the UAE',
                'meta' => 'Buying property in Turkey from the UAE in 2026: 90 visa-free days, second nationality, Turkish tax on rent and sale, power of attorney without an apostille.',
                'visa' => 'No visa needed for UAE citizens: up to 90 days in any 180-day period. If you live in the UAE on another passport, the visa rules of your own nationality apply.',
                'buy' => 'Yes. UAE citizens can buy homes, commercial units and land, within the limits that apply to all foreigners.',
                'dual' => 'Under Article 15 of Federal Law No. 17 of 1972, an Emirati who willingly takes a foreign nationality can lose UAE nationality; the 2021 rule that lets some naturalised citizens keep their original nationality covers foreigners nominated for Emirati citizenship (investors, specialists and other talents). Confirm with the UAE authorities before applying for another citizenship. UAE residents of other nationalities follow their own country\'s rules.',
                'money' => 'Transfers go bank to bank from the UAE. Turkish banks ask for documents showing the source of the funds.',
                'fit' => [
                    'Many people who live in the UAE compare Dubai with Istanbul: Dubai for tax-free income, Istanbul for a large, year-round local housing market and a different lifestyle a short flight away.',
                    'Emirati families mostly buy for use and rent: visa-free stays cover holidays, and a home worth $200,000 or more supports a residence permit for longer stays.',
                    'Expat residents of the UAE should look at their own passport first. For nationalities whose home country allows dual citizenship, the $400,000 property route to a Turkish passport can be the reason to buy.',
                ],
                'faq' => [
                    ['I live in the UAE but hold another passport. Which rules apply to me?', 'Turkish visa and citizenship rules follow your nationality, not your country of residence. Tell us your passport and we will check the rules that apply.'],
                    ['Do UAE citizens need a visa for Turkey?', 'No. Ordinary passport holders can stay up to 90 days in any 180-day period without a visa.'],
                    ['Can I rent out my Istanbul apartment while I live in Dubai?', 'Yes. Long-term rentals are allowed; short-term holiday letting needs a licence. Rental income is declared in Turkey.'],
                    ['Can I buy for citizenship from the UAE?', 'Yes, if your own nationality allows a second passport. The property must be worth at least $400,000, qualify under the 2026 rules and be kept for three years.'],
                    ['Do I pay tax in the UAE on rent from a home in Turkey?', 'No personal income tax: the UAE has none. You do pay Turkish income tax on the rent above ₺58,000 (collected in 2026; ₺74,000 in 2027), because the tax treaty lets Turkey tax a home that stands in Turkey. The return is due in March of the following year.'],
                    ['Is a power of attorney from a Dubai notary valid in Turkey?', 'Yes, if the UAE Ministry of Foreign Affairs attests it and the Turkish mission confirms it, because the UAE is outside the Apostille Convention. A power of attorney made at the Turkish consulate in Dubai or the embassy in Abu Dhabi avoids both steps and the translation.'],
                ],
                'sources' => [
                    ['Gulf News: Turkey offers visa-free entry for UAE, Saudi and 4 other countries', 'https://gulfnews.com/world/europe/turkey-offers-visa-free-entry-for-uae-saudi-and-citizens-of-4-other-countries-to-boost-tourism-1.100094817'],
                    ['UAE Government portal (u.ae): Emirati nationality, the 2021 amendment letting nominated investors and professionals keep their original nationality (updated 29 October 2026)', 'https://u.ae/en/information-and-services/Passport-and-travel/The-UAE-Passport/Emirati-nationality'],
                    ['UAE Ministry of Justice: Federal Law No. 17 of 1972 on Nationality and Passports, Article 15 (loss of nationality on willingly acquiring a foreign one)', 'https://elaws.moj.gov.ae/UAE-MOJ_LC-En/00_NATIONALITY/UAE-LC-En_1972-11-18_00017_Kait.html?val=EL1'],
                    ['PwC, United Arab Emirates: taxes on personal income (9 September 2026)', 'https://taxsummaries.pwc.com/united-arab-emirates/individual/taxes-on-personal-income'],
                    ['Turkey–UAE tax agreement, 29 January 1993, Articles 6 and 13 (English text via CottGroup)', 'https://cottgroup.com/images/ikili-anlasmalar/VERGI/bae-EN.pdf'],
                    ['UAE Ministry of Finance: Cabinet Decision No. 49 of 2023 on natural persons and corporate tax', 'https://mof.gov.ae/wp-content/uploads/2023/05/Cabinet-Decision-No.-49-of-2023.pdf?fm=pdf'],
                    ['Turkish Revenue Administration (GİB): rental income guide for people not resident in Turkey, No. 594, February 2026 (₺58,000 exemption for 2026, 15% lump-sum expenses, March return; in Turkish, via Alomaliye)', 'https://www.alomaliye.com/wp-content/uploads/2026/02/dar-mukellef-kira-gelir-rehb.pdf'],
                    ['HCCH: Apostille Convention status table (UAE not listed; read 27 December 2026)', 'https://www.hcch.net/en/instruments/conventions/status-table/print?cid=41'],
                    ['Turkish Consulate General in Dubai: online appointments and translators for powers of attorney (28 February 2026)', 'https://dubai-cg.mfa.gov.tr/Mission/ShowAnnouncement/416751'],
                    ['UAE Ministry of Foreign Affairs: attestation, documents issued in the UAE are attested by the Ministry first', 'https://www.mofa.gov.ae/en/Missions/Doha/Services/Services-for-Individuals/Attestation-Information'],
                    ['TKGM circular 2015/5 (11 August 2015): powers of attorney made abroad, accepted forms and identity documents (in Turkish, via Lexpera)', 'https://www.lexpera.com.tr/resmi-gazete/metin/2015-5-sayili-kurum-genelgesi-20150811-2015-5-1'],
                ],
            ],
            'ar' => [
                'name' => 'الإمارات', 'from' => 'الإمارات', 'buyers' => 'الإمارات',
                'meta' => 'شراء عقار في تركيا من الإمارات 2026: 90 يوماً دون تأشيرة، والجنسية الثانية في القانون الإماراتي، وضريبة الإيجار والبيع في تركيا، والوكالة من دبي وأبوظبي.',
                'visa' => 'لا حاجة إلى تأشيرة لمواطني الإمارات: حتى 90 يوماً خلال كل 180 يوماً. إذا كنت تقيم في الإمارات بجواز آخر فتسري عليك قواعد جنسيتك.',
                'buy' => 'نعم. يمكن لمواطني الإمارات شراء المنازل والوحدات التجارية والأراضي ضمن القيود التي تسري على جميع الأجانب.',
                'dual' => 'بموجب المادة 15 من القانون الاتحادي رقم 17 لسنة 1972، قد يفقد المواطن الإماراتي جنسيته إذا تجنّس مختاراً بجنسية دولة أجنبية؛ أما قاعدة 2021 التي تسمح لبعض المتجنسين بالاحتفاظ بجنسيتهم الأصلية فتخص الأجانب المرشحين للجنسية الإماراتية من المستثمرين والمختصين وأصحاب المواهب. تأكد من السلطات الإماراتية قبل التقدم لجنسية أخرى. أما المقيمون من جنسيات أخرى فتسري عليهم قواعد بلدانهم.',
                'money' => 'التحويل يتم من بنك إلى بنك من الإمارات، وتطلب البنوك التركية مستندات تثبت مصدر الأموال.',
                'fit' => [
                    'كثير من المقيمين في الإمارات يقارنون دبي بإسطنبول: دبي للدخل المعفى من الضرائب، وإسطنبول لسوق إسكان محلي كبير على مدار العام ونمط حياة مختلف على بُعد رحلة قصيرة.',
                    'تشتري العائلات الإماراتية غالباً للاستخدام والتأجير: الإقامة دون تأشيرة تغطي العطلات، والمنزل الذي تبلغ قيمته 200 ألف دولار أو أكثر يدعم الإقامة للفترات الأطول.',
                    'على المقيمين الأجانب في الإمارات النظر إلى جوازهم أولاً. فإذا كان بلدهم يسمح بالجنسية المزدوجة، قد يكون مسار العقار بقيمة 400 ألف دولار نحو الجواز التركي سبب الشراء.',
                ],
                'faq' => [
                    ['أعيش في الإمارات وأحمل جوازاً آخر. أي القواعد تنطبق عليّ؟', 'قواعد التأشيرة والجنسية التركية تتبع جنسيتك لا بلد إقامتك. أخبرنا بجوازك وسنتحقق من القواعد المنطبقة.'],
                    ['هل يحتاج مواطنو الإمارات إلى تأشيرة لتركيا؟', 'لا. يمكن لحاملي الجوازات العادية البقاء حتى 90 يوماً خلال كل 180 يوماً دون تأشيرة.'],
                    ['هل يمكنني تأجير شقتي في إسطنبول وأنا أعيش في دبي؟', 'نعم. الإيجار طويل الأمد مسموح، والإيجار السياحي قصير الأمد يحتاج إلى ترخيص. ويُصرَّح بدخل الإيجار في تركيا.'],
                    ['هل يمكنني الشراء للجنسية من الإمارات؟', 'نعم، إذا كانت جنسيتك تسمح بجواز ثانٍ. يجب ألا تقل قيمة العقار عن 400 ألف دولار وأن يكون مؤهلاً وفق قواعد 2026 وأن يُحتفظ به ثلاث سنوات.'],
                    ['هل أدفع ضريبة في الإمارات على إيجار منزل في تركيا؟', 'لا، فلا توجد في الإمارات ضريبة على دخل الأفراد. لكنك تدفع ضريبة الدخل التركية على ما يزيد على 58,000 ليرة من إيجار 2026 (74,000 ليرة لإيجار 2027)، لأن الاتفاقية الضريبية تجيز لتركيا فرض الضريبة على منزل يقع فيها. ويُقدَّم الإقرار في مارس من السنة التالية.'],
                    ['هل تُقبل في تركيا وكالة من كاتب عدل في دبي؟', 'نعم، إذا صدّقتها وزارة الخارجية الإماراتية ثم صادقت عليها البعثة التركية، لأن الإمارات ليست طرفاً في اتفاقية الأبوستيل. أما الوكالة المنظَّمة في القنصلية التركية في دبي أو السفارة في أبوظبي فتغنيك عن الخطوتين وعن الترجمة.'],
                ],
            ],
        ],
        'qatar' => [
            'code' => 'QA', 'langs' => ['en', 'ar'], 'stay' => 'free',
            'en' => [
                'name' => 'Qatar', 'from' => 'Qatar', 'buyers' => 'Qatar',
                'meta' => 'Buying property in Turkey from Qatar in 2026: visa-free stays, Qatar\'s dual-nationality ban, tax on rent and sale, power of attorney from Doha, land limits.',
                'visa' => 'No visa needed: Qatari citizens have had visa-free entry to Turkey since 2016, for up to 90 days within six months from the first entry. Longer stays need a residence permit.',
                'buy' => 'Yes. Qatari citizens can buy homes, commercial units and land, within the limits that apply to all foreigners.',
                'dual' => 'Qatar does not allow dual nationality: Article 18 of Law No. 38 of 2005 bars holding another nationality except by an Emiri decision, and under Article 11 a Qatari who acquires another nationality can lose Qatari nationality. Qatari buyers therefore buy for use, rent and long-term value.',
                'money' => 'Transfers go bank to bank. Turkish banks ask for documents showing the source of the funds.',
                'fit' => [
                    'Qatari families mostly buy a second home they will actually use: an Istanbul apartment with a view and good services, or a quieter home for the summer months.',
                    'Visa-free visits cover most holiday stays; a home worth $200,000 or more that you live in supports a residence permit if you want to stay longer.',
                    'Because citizenship is not on the table for Qatari nationals, we focus on what protects value: legal title, earthquake-safe buildings, location and resale demand.',
                ],
                'faq' => [
                    ['Do Qatari citizens need a visa for Turkey?', 'No. Qatari citizens have been visa-exempt since 2016 and can stay up to 90 days within six months from the first entry.'],
                    ['Can I buy for Turkish citizenship as a Qatari?', 'Qatar does not allow dual nationality, so taking Turkish citizenship could cost you Qatari nationality. Qatari buyers use property for living, renting and investment instead.'],
                    ['Can my family stay longer than a holiday?', 'Yes, with a short-term residence permit. A residential property worth at least $200,000 that you use as your home is one basis for it.'],
                    ['Will I pay tax in Qatar if I sell or rent out my home in Turkey?', 'No. Qatar taxes income that arises in Qatar, and this income arises in Turkey. Turkey taxes the rent above ₺58,000 (collected in 2026; ₺74,000 in 2027) and the gain on a sale within five years; after five years there is no Turkish income tax on the gain.'],
                    ['Can I sign a power of attorney for Turkey in Doha?', 'Yes, at the Turkish Embassy in Doha, or before a Qatari notary with the certification of the Qatari authorities and the Turkish embassy. An apostille is not possible because Qatar is outside the Apostille Convention.'],
                ],
                'sources' => [
                    ['Turkish Ministry of Foreign Affairs: Visa information for foreigners (Qatar: ordinary passports visa-free up to 90 days within six months from the first entry; read 13 December 2026)', 'https://www.mfa.gov.tr/visa-information-for-foreigners.en.mfa?level=1'],
                    ['Shafaq News: Turkey visa waivers; Qatar (2016) and Kuwait (2017) already exempt', 'https://shafaq.com/en/World/Ignoring-Iraq-Turkey-issues-visa-waivers-to-six-states-including-US-KSA'],
                    ['Qatar: Law No. 38 of 2005 on the Acquisition of Qatari Nationality, Articles 11 and 18 (Refworld, UNHCR legal database)', 'https://www.refworld.org/legal/legislation/natlegbod/2005/101711'],
                    ['PwC, Qatar: taxes on personal income, territorial system (17 September 2026)', 'https://taxsummaries.pwc.com/qatar/individual/taxes-on-personal-income'],
                    ['Orbitax: tax treaty between Qatar and Turkey signed 18 December 2016, in force 31 December 2018, replaces the 2001 treaty', 'https://orbitax.com/news/country/article/Tax-Treaty-between-Qatar-and-T-37496'],
                    ['CottGroup: Turkey–Qatar double taxation treaty, summary (17 January 2019)', 'https://cottgroup.com/en/legislation/item/turkiye-katar-cifte-vergilemeyi-onleme-anlasmasi'],
                    ['Turkish Revenue Administration (GİB): rental income guide for people not resident in Turkey, No. 594, February 2026 (₺58,000 exemption for 2026, 15% lump-sum expenses, March return; in Turkish, via Alomaliye)', 'https://www.alomaliye.com/wp-content/uploads/2026/02/dar-mukellef-kira-gelir-rehb.pdf'],
                    ['HCCH: Apostille Convention status table (Qatar not listed; read 27 December 2026)', 'https://www.hcch.net/en/instruments/conventions/status-table/print?cid=41'],
                    ['Turkish Embassy in Doha: guidance for Qataris who wish to purchase real estate in Turkey (7 April 2014)', 'https://doha-emb.mfa.gov.tr/Mission/ShowInfoNote/207266'],
                    ['TKGM circular 2015/5 (11 August 2015): powers of attorney made abroad, accepted forms and identity documents (in Turkish, via Lexpera)', 'https://www.lexpera.com.tr/resmi-gazete/metin/2015-5-sayili-kurum-genelgesi-20150811-2015-5-1'],
                ],
            ],
            'ar' => [
                'name' => 'قطر', 'from' => 'قطر', 'buyers' => 'قطر',
                'meta' => 'شراء عقار في تركيا من قطر 2026: الدخول دون تأشيرة، وحظر الجنسية المزدوجة في قطر، وضريبة الإيجار والبيع في تركيا، والوكالة من الدوحة، وحدود المساحة.',
                'visa' => 'لا حاجة إلى تأشيرة: يدخل المواطنون القطريون تركيا دون تأشيرة منذ 2016، لمدة تصل إلى 90 يوماً خلال ستة أشهر من تاريخ الدخول الأول. الإقامة الأطول تتطلب تصريح إقامة.',
                'buy' => 'نعم. يمكن للمواطنين القطريين شراء المنازل والوحدات التجارية والأراضي ضمن القيود التي تسري على جميع الأجانب.',
                'dual' => 'لا تسمح قطر بالجنسية المزدوجة: فالمادة 18 من القانون رقم 38 لسنة 2005 تحظر الجمع بين الجنسية القطرية وجنسية أخرى إلا بقرار أميري، وبموجب المادة 11 قد يفقد القطري جنسيته إذا اكتسب جنسية دولة أخرى. لذلك يشتري القطريون للاستخدام والتأجير والقيمة طويلة الأمد.',
                'money' => 'التحويل يتم من بنك إلى بنك، وتطلب البنوك التركية مستندات تثبت مصدر الأموال.',
                'fit' => [
                    'تشتري العائلات القطرية غالباً منزلاً ثانياً تستخدمه فعلاً: شقة في إسطنبول بإطلالة وخدمات جيدة، أو منزلاً هادئاً لأشهر الصيف.',
                    'الزيارات دون تأشيرة تغطي معظم العطلات، والمنزل الذي تبلغ قيمته 200 ألف دولار أو أكثر وتسكنه يدعم الإقامة إذا أردت البقاء أطول.',
                    'ولأن الجنسية ليست خياراً للمواطنين القطريين، نركز على ما يحمي القيمة: سند ملكية سليم، ومبانٍ آمنة زلزالياً، والموقع، والطلب عند إعادة البيع.',
                ],
                'faq' => [
                    ['هل يحتاج المواطن القطري إلى تأشيرة لتركيا؟', 'لا. المواطنون القطريون معفون من التأشيرة منذ 2016، ويمكنهم البقاء حتى 90 يوماً خلال ستة أشهر من تاريخ الدخول الأول.'],
                    ['هل يمكنني الشراء للجنسية التركية بصفتي قطرياً؟', 'قطر لا تسمح بالجنسية المزدوجة، لذا قد يكلفك اكتساب الجنسية التركية جنسيتك القطرية. يستخدم المشترون القطريون العقار للسكن والتأجير والاستثمار.'],
                    ['هل يمكن لعائلتي البقاء أطول من عطلة؟', 'نعم، بتصريح إقامة قصيرة الأمد. والعقار السكني الذي لا تقل قيمته عن 200 ألف دولار وتستخدمه للسكن أحد أسسه.'],
                    ['هل أدفع ضريبة في قطر إذا بعت منزلي في تركيا أو أجّرته؟', 'لا. تفرض قطر الضريبة على الدخل الناشئ فيها، وهذا الدخل ينشأ في تركيا. وتفرض تركيا الضريبة على ما يزيد على 58,000 ليرة من إيجار 2026 (74,000 ليرة لإيجار 2027) وعلى ربح البيع خلال خمس سنوات، ولا تفرض ضريبة دخل على الربح بعد خمس سنوات.'],
                    ['هل يمكنني توقيع وكالة لتركيا في الدوحة؟', 'نعم، في السفارة التركية في الدوحة، أو لدى كاتب عدل في قطر مع تصديق الجهات القطرية ومصادقة السفارة التركية. ولا يمكن الحصول على أبوستيل لأن قطر ليست طرفاً في اتفاقيته.'],
                ],
            ],
        ],
        'kuwait' => [
            'code' => 'KW', 'langs' => ['en', 'ar'], 'stay' => 'free',
            'en' => [
                'name' => 'Kuwait', 'from' => 'Kuwait', 'buyers' => 'Kuwait',
                'meta' => 'Buying property in Turkey from Kuwait in 2026: 90 visa-free days, the 2026 nationality decree, tax on rent and sale, power of attorney and the 1997 agreement.',
                'visa' => 'No visa needed: Kuwaiti citizens have had visa-free entry to Turkey since 2017, for up to 90 days in any 180-day period. Longer stays need a residence permit.',
                'buy' => 'Yes. Kuwaiti citizens can buy homes, commercial units and land, within the limits that apply to all foreigners.',
                'dual' => 'Kuwait\'s nationality law allows Kuwaiti nationality to be lost when a citizen voluntarily takes a foreign one, and Decree-Law No. 52 of 2026 (in force 13 April 2026) tightened the rules, including a three-month deadline for naturalised citizens to give up any other nationality. Kuwaiti buyers should not plan on Turkish citizenship.',
                'money' => 'Transfers go bank to bank. Turkish banks ask for documents showing the source of the funds.',
                'fit' => [
                    'Kuwaiti families typically buy a home for holidays and family visits, or an apartment in Istanbul that is rented out for the rest of the year.',
                    'For longer stays, a residential property worth $200,000 or more that you live in supports a short-term residence permit, renewable while you keep it and live in it.',
                    'With citizenship ruled out by Kuwaiti law, the purchase has to make sense on its own: we check the title, the building and the rent the area really achieves.',
                ],
                'faq' => [
                    ['Do Kuwaiti citizens need a visa for Turkey?', 'No. Kuwaiti citizens have been visa-exempt since 2017 and can stay up to 90 days in any 180-day period.'],
                    ['Can a Kuwaiti citizen take Turkish citizenship?', 'Kuwaiti nationality can be lost when a citizen voluntarily takes a foreign one, and Decree-Law No. 52 of 2026 tightened the rules, so Kuwaiti buyers should not plan on a Turkish passport.'],
                    ['Can I rent the apartment out while I am in Kuwait?', 'Yes. Long-term rentals are allowed; short-term holiday letting needs a licence. Rental income is declared in Turkey. Ask us how owners abroad usually organise tenants and payments.'],
                    ['Does a Kuwaiti power of attorney need an apostille for Turkey?', 'It cannot have one, because Kuwait is outside the Apostille Convention. Use the Turkish Embassy in Kuwait, or a Kuwaiti notary with the embassy\'s confirmation. A 1997 agreement between the two countries drops legalisation for certified documents, but it does not name powers of attorney, so ask the land registry office first.'],
                    ['Is the rent from my home in Turkey taxed twice?', 'No. Kuwait has no personal income tax. Turkey taxes the rent above ₺58,000 (collected in 2026; ₺74,000 in 2027) after expenses, and you declare it in March of the following year.'],
                ],
                'sources' => [
                    ['Turkish Ministry of Foreign Affairs: Visa information for foreigners (Kuwait: ordinary passports visa-free up to 90 days within the last 180 days; read 13 December 2026)', 'https://www.mfa.gov.tr/visa-information-for-foreigners.en.mfa?level=1'],
                    ['Shafaq News: Qatar (2016) and Kuwait (2017) visa exemptions', 'https://shafaq.com/en/World/Ignoring-Iraq-Turkey-issues-visa-waivers-to-six-states-including-US-KSA'],
                    ['Gulf News (13 April 2026): Decree-Law No. 52 of 2026 published in Kuwait Al-Youm; nationality may be lost on voluntary acquisition of a foreign citizenship', 'https://gulfnews.com/world/gulf/kuwait/kuwait-issues-major-amendments-to-citizenship-law-under-new-decree-1.500504946'],
                    ['KPMG Flash Alert 2026-111 (23 April 2026): Kuwait Decree-Law No. 52 of 2026, naturalised citizens must renounce other nationalities within three months', 'https://kpmg.com/xx/en/our-insights/gms-flash-alert/2026/flash-alert-2026-111.html'],
                    ['PwC, Kuwait: overview, no personal income tax (22 July 2026)', 'https://taxsummaries.pwc.com/kuwait'],
                    ['Turkey–Kuwait tax agreement, 6 October 1997, Articles 6 and 13 (English text via CottGroup)', 'https://cottgroup.com/images/ikili-anlasmalar/VERGI/kuveyt-EN.pdf'],
                    ['Turkish Revenue Administration (GİB): rental income guide for people not resident in Turkey, No. 594, February 2026 (₺58,000 exemption for 2026, 15% lump-sum expenses, March return; in Turkish, via Alomaliye)', 'https://www.alomaliye.com/wp-content/uploads/2026/02/dar-mukellef-kira-gelir-rehb.pdf'],
                    ['HCCH: Apostille Convention status table (Kuwait not listed; read 27 December 2026)', 'https://www.hcch.net/en/instruments/conventions/status-table/print?cid=41'],
                    ['Turkey–Kuwait agreement on legal and judicial cooperation in civil, commercial and penal matters, 24 March 1997, Article 7 (Turkish Ministry of Justice)', 'https://diabgm.adalet.gov.tr/arsiv/adli_yardimlasma/adli_isbirligi_ceza/suclularin_iadesi_ek/ikili_anlasmalar/KUVEYT.pdf'],
                    ['Turkish Ministry of Justice: collection of agreements on judicial cooperation in civil matters, Kuwait listed (June 2020, in Turkish)', 'https://diabgm.adalet.gov.tr/Resimler/SayfaDokuman/2462021114637HUKUK%C3%8E%20KONULARDA%20ULUSLARARASI%20ADL%C4%B0%20%C4%B0%C5%9E%20B%C4%B0RL%C4%B0%C4%9E%C4%B0%20MEVZUATI.pdf'],
                    ['Turkish Embassy in Kuwait: consular handbook (March 2016, in Turkish)', 'https://kuveyt-be.mfa.gov.tr/Content/assets/consulate/images/localCache/1/ef866f94-8d9e-4a41-8356-4b8c778374e9.pdf'],
                    ['TKGM circular 2015/5 (11 August 2015): powers of attorney made abroad, accepted forms and identity documents (in Turkish, via Lexpera)', 'https://www.lexpera.com.tr/resmi-gazete/metin/2015-5-sayili-kurum-genelgesi-20150811-2015-5-1'],
                ],
            ],
            'ar' => [
                'name' => 'الكويت', 'from' => 'الكويت', 'buyers' => 'الكويت',
                'meta' => 'شراء عقار في تركيا من الكويت 2026: 90 يوماً دون تأشيرة، ومرسوم الجنسية الكويتي لعام 2026، وضريبة الإيجار والبيع في تركيا، والوكالة من الكويت دون أبوستيل.',
                'visa' => 'لا حاجة إلى تأشيرة: يدخل المواطنون الكويتيون تركيا دون تأشيرة منذ 2017، لمدة تصل إلى 90 يوماً خلال كل 180 يوماً. الإقامة الأطول تتطلب تصريح إقامة.',
                'buy' => 'نعم. يمكن للمواطنين الكويتيين شراء المنازل والوحدات التجارية والأراضي ضمن القيود التي تسري على جميع الأجانب.',
                'dual' => 'يجيز قانون الجنسية الكويتي سحب الجنسية ممن يكتسب جنسية أجنبية باختياره، وقد شدّد المرسوم بقانون رقم 52 لسنة 2026 (النافذ منذ 13 أبريل 2026) القواعد، ومنها مهلة ثلاثة أشهر للمتجنسين للتخلي عن أي جنسية أخرى. لا ينبغي للمشترين الكويتيين التخطيط للجنسية التركية.',
                'money' => 'التحويل يتم من بنك إلى بنك، وتطلب البنوك التركية مستندات تثبت مصدر الأموال.',
                'fit' => [
                    'تشتري العائلات الكويتية عادةً منزلاً للعطلات والزيارات العائلية، أو شقة في إسطنبول تُؤجَّر بقية العام.',
                    'للإقامة الأطول، العقار السكني الذي تبلغ قيمته 200 ألف دولار أو أكثر وتسكنه يدعم إقامة قصيرة الأمد قابلة للتجديد ما دمت تملكه وتسكنه.',
                    'ومع استبعاد الجنسية بموجب القانون الكويتي، يجب أن يكون الشراء مجدياً بحد ذاته: نتحقق من الطابو والمبنى والإيجار الذي تحققه المنطقة فعلاً.',
                ],
                'faq' => [
                    ['هل يحتاج المواطن الكويتي إلى تأشيرة لتركيا؟', 'لا. المواطنون الكويتيون معفون من التأشيرة منذ 2017، ويمكنهم البقاء حتى 90 يوماً خلال كل 180 يوماً.'],
                    ['هل يمكن للمواطن الكويتي اكتساب الجنسية التركية؟', 'قد تُسحب الجنسية الكويتية ممن يكتسب جنسية أجنبية باختياره، وقد شدّد المرسوم بقانون رقم 52 لسنة 2026 القواعد، لذا لا ينبغي للمشترين الكويتيين التخطيط لجواز تركي.'],
                    ['هل يمكنني تأجير الشقة وأنا في الكويت؟', 'نعم. الإيجار طويل الأمد مسموح، والإيجار السياحي قصير الأمد يحتاج إلى ترخيص، ويُصرَّح بدخل الإيجار في تركيا. اسألنا كيف ينظّم الملّاك في الخارج عادةً المستأجرين والمدفوعات.'],
                    ['هل تحتاج الوكالة الكويتية إلى أبوستيل لاستخدامها في تركيا؟', 'لا يمكن أن تحمله، لأن الكويت ليست طرفاً في اتفاقية الأبوستيل. نظّم الوكالة في السفارة التركية في الكويت، أو لدى كاتب عدل كويتي مع مصادقة السفارة. وتُسقط اتفاقية عام 1997 بين البلدين شرط التصديق عن الوثائق المصدَّقة، لكنها لا تذكر الوكالات بالاسم، فاسأل دائرة الطابو أولاً.'],
                    ['هل يخضع إيجار منزلي في تركيا للضريبة مرتين؟', 'لا. لا توجد في الكويت ضريبة على دخل الأفراد. وتفرض تركيا الضريبة على ما يزيد على 58,000 ليرة من إيجار 2026 (74,000 ليرة لإيجار 2027) بعد خصم المصاريف، وتصرّح به في مارس من السنة التالية.'],
                ],
            ],
        ],
        'iraq' => [
            'code' => 'IQ', 'langs' => ['en', 'ar'], 'stay' => 'visa',
            'en' => [
                'name' => 'Iraq', 'from' => 'Iraq', 'buyers' => 'Iraq',
                'meta' => 'Buying property in Turkey from Iraq in 2026: visa rules by age, keeping Iraqi nationality, tax in Iraq, paying by bank transfer, power of attorney rules.',
                'visa' => 'It depends on age. With an ordinary passport, Iraqis under 15 and over 50 need no visa for up to 90 days in any 180-day period (since 1 September 2024). Ages 15 to 50 need a visa: a one-month, single-entry e-Visa if you hold a valid Schengen, US, UK or Irish visa or residence permit, otherwise a visa from a Turkish embassy or consulate.',
                'buy' => 'Yes. Iraqi citizens can buy homes, commercial units and land, within the limits that apply to all foreigners.',
                'dual' => 'Iraq recognises dual nationality (Constitution, Article 18), although anyone who takes a senior, security or sovereign position must give up any other acquired citizenship. Turkish citizenship by investment is therefore a realistic option for most Iraqi families.',
                'money' => 'Payments for citizenship must arrive through a bank as foreign currency with a foreign-exchange certificate (DAB). Cash is not accepted, so plan the transfer route with your bank early.',
                'fit' => [
                    'Iraqis are the largest group of Arab visitors to Turkey, and for many families a home in Istanbul is about education, healthcare and stability as much as investment.',
                    'Because Iraq allows dual nationality, the $400,000 property route can give the whole family Turkish passports while you keep Iraqi citizenship. The property must qualify under the 2026 rules and be kept for three years.',
                    'With a smaller budget, a home worth $200,000 supports a residence permit, and the new $150,000 investor permit is another way to live in Turkey legally.',
                ],
                'faq' => [
                    ['Can Iraqis keep Iraqi citizenship after becoming Turkish citizens?', 'Iraq recognises dual nationality, so most Iraqis can hold both. People who take senior, security or sovereign positions must give up the other citizenship under the constitution.'],
                    ['Do Iraqis need a visa to view property?', 'Iraqis aged 15 to 50 do. Children under 15 and adults over 50 with ordinary passports can visit visa-free for up to 90 days in any 180-day period. If you hold a valid Schengen, US, UK or Irish visa or residence permit you can apply for an e-Visa; otherwise apply at a Turkish mission. You can also buy without travelling, through a power of attorney.'],
                    ['Can I pay in cash?', 'No. Payments must go through a bank; for citizenship the currency is converted at a Turkish bank and documented with a DAB certificate.'],
                    ['Which areas do Iraqi families choose in Istanbul?', 'It depends on schools, budget and whether you want to live there or rent it out. Tell us your plans and we will shortlist areas with the reasons.'],
                    ['Do I pay tax in Iraq on rent from a home in Turkey?', 'By the wording of Article 5(1) of Income Tax Law No. 113 of 1982, yes: a resident Iraqi is taxed on income from inside and outside Iraq, and the Turkish tax can be deducted under Article 5(4). PwC\'s 2026 summary reads the rule more narrowly, and the tax treaty signed in 2020 was not in force in the latest Turkish government note, so ask the tax office in Iraq.'],
                    ['Is a power of attorney from an Iraqi notary valid in Turkey?', 'It can be, but not through an apostille, because Iraq is outside the Apostille Convention. The Turkish consulate confirms the notary\'s signature and seal, and a Turkish notary certifies the translation. A power of attorney made at a Turkish mission in Iraq avoids both steps.'],
                ],
                'sources' => [
                    ['Turkish Ministry of Foreign Affairs: Visa information for foreigners (Iraq: under 15 and over 50 visa-free; e-Visa conditions)', 'https://www.mfa.gov.tr/visa-information-for-foreigners.en.mfa?level=1'],
                    ['Shafaq News: Iraqis remain subject to visa procedures; top Arab visitors to Turkey', 'https://shafaq.com/en/World/Ignoring-Iraq-Turkey-issues-visa-waivers-to-six-states-including-US-KSA'],
                    ['Constitution of the Republic of Iraq 2005, Article 18 (UN Women)', 'https://constitutions.unwomen.org/en/countries/asia/iraq'],
                    ['Constitute Project: Constitution of Iraq 2005, Article 18 Fourth ("An Iraqi may have multiple citizenships"; senior, security or sovereign positions excepted)', 'https://www.constituteproject.org/constitution/Iraq_2005'],
                    ['General Commission for Taxes, Iraq: Income Tax Law No. 113 of 1982, Article 5 (in Arabic; read 26 December 2026)', 'https://tax.mof.gov.iq/%D9%82%D8%A7%D9%86%D9%88%D9%86-%D8%B6%D8%B1%D9%8A%D8%A8%D8%A9-%D8%A7%D9%84%D8%AF%D8%AE%D9%84-%D8%B1%D9%82%D9%85-113-%D9%84%D8%B3%D9%86%D8%A9-1982-%D9%88%D8%AA%D8%B9%D8%AF%D9%8A%D9%84%D8%A7%D8%AA%D9%87/'],
                    ['General Commission for Taxes, Iraq: Resolution No. 120 of 2002, tax on property transfers (in Arabic)', 'https://tax.mof.gov.iq/%D9%82%D8%B1%D8%A7%D8%B1-120-%D9%84%D8%B3%D9%86%D8%A9-2002-%D8%B6%D8%B1%D9%8A%D8%A8%D8%A9-%D9%86%D9%82%D9%84-%D9%85%D9%84%D9%83%D9%8A%D8%A9-%D8%A7%D9%84%D8%B9%D9%82%D8%A7%D8%B1/'],
                    ['PwC Iraq: taxes on personal income (24 June 2026)', 'https://taxsummaries.pwc.com/iraq/individual/taxes-on-personal-income'],
                    ['Turkish Ministry of Trade: Iraq market information 2026, tax treaty signed 17 December 2020 and not yet in force (in Turkish, p. 9)', 'https://ticaret.gov.tr/data/5f5b64a413b876dbfc5d2770/IRAK%20pazar%20bilgileri%202026.pdf'],
                    ['Central Bank of Iraq: statement of 3 February 2023, transfers for buying real estate abroad (in Arabic)', 'https://cbi.iq/news/print_news/2219'],
                    ['HCCH: Apostille Convention status table (read 26 December 2026)', 'https://www.hcch.net/en/instruments/conventions/status-table/print?cid=41'],
                    ['Turkey–Iraq agreement on legal and judicial cooperation, 19 September 1989, Article 21 (Law No. 3638, in Turkish)', 'https://www5.tbmm.gov.tr/tutanaklar/KANUNLAR_KARARLAR/kanuntbmmc073/kanuntbmmc073/kanuntbmmc07303638.pdf'],
                    ['Bakırcı & Keskin law office: Turkish missions in Iraq and powers of attorney (updated 11 October 2026, in Turkish)', 'https://halilbakirci.av.tr/irak-turk-konsolosluklari-vekaletname/'],
                    ['Turkish Consulate General in Karachi: purchasing property in Turkey, powers of attorney from countries outside the Hague Convention (15 July 2014)', 'https://karachi-cg.mfa.gov.tr/Mission/ShowInfoNote/214499'],
                ],
            ],
            'ar' => [
                'name' => 'العراق', 'from' => 'العراق', 'buyers' => 'العراق',
                'meta' => 'شراء عقار في تركيا من العراق 2026: التأشيرة حسب العمر، والاحتفاظ بالجنسية العراقية، والضريبة في العراق، والتحويل المصرفي، والوكالة من العراق دون أبوستيل.',
                'visa' => 'يعتمد ذلك على العمر. حاملو الجوازات العادية من العراقيين دون 15 عاماً وفوق 50 عاماً لا يحتاجون إلى تأشيرة لإقامة حتى 90 يوماً خلال كل 180 يوماً (منذ 1 سبتمبر 2024). أما من تتراوح أعمارهم بين 15 و50 عاماً فيحتاجون إلى تأشيرة: تأشيرة إلكترونية لدخول واحد مدتها شهر إذا كنت تحمل تأشيرة أو إقامة سارية من دول شنغن أو الولايات المتحدة أو بريطانيا أو أيرلندا، وإلا فتأشيرة من سفارة أو قنصلية تركية.',
                'buy' => 'نعم. يمكن للمواطنين العراقيين شراء المنازل والوحدات التجارية والأراضي ضمن القيود التي تسري على جميع الأجانب.',
                'dual' => 'يعترف العراق بالجنسية المزدوجة (الدستور، المادة 18)، باستثناء من يتولى منصباً رفيعاً أو أمنياً أو سيادياً، إذ عليه التخلي عن أي جنسية أخرى مكتسبة. لذا فالجنسية التركية عبر الاستثمار خيار واقعي لمعظم العائلات العراقية.',
                'money' => 'يجب أن تصل مدفوعات الجنسية عبر بنك بالعملة الأجنبية مع شهادة صرف العملة (DAB). لا يُقبل الدفع نقداً، فخطّط لمسار التحويل مع بنكك مبكراً.',
                'fit' => [
                    'العراقيون أكبر مجموعة من الزوار العرب إلى تركيا، وبالنسبة لكثير من العائلات فإن المنزل في إسطنبول يتعلق بالتعليم والرعاية الصحية والاستقرار بقدر ما يتعلق بالاستثمار.',
                    'ولأن العراق يسمح بالجنسية المزدوجة، يمكن لمسار العقار بقيمة 400 ألف دولار أن يمنح العائلة كلها الجواز التركي مع الاحتفاظ بالجنسية العراقية. يجب أن يكون العقار مؤهلاً وفق قواعد 2026 وأن يُحتفظ به ثلاث سنوات.',
                    'وبميزانية أصغر، المنزل الذي تبلغ قيمته 200 ألف دولار يدعم الإقامة، وإقامة المستثمر الجديدة من 150 ألف دولار طريق آخر للعيش في تركيا بشكل قانوني.',
                ],
                'faq' => [
                    ['هل يحتفظ العراقي بجنسيته بعد الحصول على الجنسية التركية؟', 'يعترف العراق بالجنسية المزدوجة، لذا يمكن لمعظم العراقيين حمل الجنسيتين. ويُستثنى من يتولى منصباً رفيعاً أو أمنياً أو سيادياً، إذ يلزمه الدستور بالتخلي عن الجنسية الأخرى.'],
                    ['هل يحتاج العراقيون إلى تأشيرة لمعاينة العقارات؟', 'من تتراوح أعمارهم بين 15 و50 عاماً نعم. أما الأطفال دون 15 عاماً والبالغون فوق 50 عاماً بجوازات عادية فيمكنهم الزيارة دون تأشيرة حتى 90 يوماً خلال كل 180 يوماً. إذا كنت تحمل تأشيرة أو إقامة سارية من شنغن أو الولايات المتحدة أو بريطانيا أو أيرلندا فيمكنك طلب تأشيرة إلكترونية، وإلا فقدّم طلبك لدى بعثة تركية. ويمكنك أيضاً الشراء دون سفر عبر وكالة رسمية.'],
                    ['هل يمكنني الدفع نقداً؟', 'لا. يجب أن تمر المدفوعات عبر بنك؛ وفي حالة الجنسية تُحوَّل العملة في بنك تركي وتُوثَّق بشهادة DAB.'],
                    ['ما المناطق التي تختارها العائلات العراقية في إسطنبول؟', 'يعتمد ذلك على المدارس والميزانية وهل تريد السكن أم التأجير. أخبرنا بخططك وسنرشح لك مناطق مع الأسباب.'],
                    ['هل أدفع ضريبة في العراق على إيجار منزل في تركيا؟', 'بحسب نص المادة 5(1) من قانون ضريبة الدخل رقم 113 لسنة 1982، نعم: يخضع العراقي المقيم للضريبة على دخله داخل العراق وخارجه، ويمكن خصم الضريبة التركية بموجب المادة 5(4). لكن ملخص PwC لعام 2026 يفسّر القاعدة تفسيراً أضيق، والاتفاقية الضريبية الموقّعة عام 2020 لم تكن نافذة بحسب أحدث نشرة حكومية تركية، لذلك اسأل دائرة الضرائب في العراق.'],
                    ['هل الوكالة من كاتب عدل عراقي مقبولة في تركيا؟', 'يمكن أن تُقبل، لكن ليس عن طريق الأبوستيل، لأن العراق ليس طرفاً في اتفاقيته. تصادق القنصلية التركية على توقيع كاتب العدل وختمه، ثم يصدّق كاتب عدل تركي على الترجمة. أما الوكالة المنظَّمة في بعثة تركية في العراق فتغنيك عن الخطوتين.'],
                ],
            ],
        ],
        'germany' => [
            'code' => 'DE', 'langs' => ['en'], 'stay' => 'free',
            'en' => [
                'name' => 'Germany', 'from' => 'Germany', 'buyers' => 'Germany',
                'meta' => 'Buying property in Turkey from Germany in 2026: dual citizenship, how Germany treats Turkish rent and sale gains, the Bundesbank report, power of attorney.',
                'visa' => 'German citizens can visit Turkey without a visa for up to 90 days. Longer stays need a residence permit.',
                'buy' => 'Yes. German citizens can buy homes, commercial units and land, within the limits that apply to all foreigners.',
                'dual' => 'Since 27 June 2024 Germans who acquire another nationality no longer lose German citizenship and no longer need permission to keep it, so Turkish citizenship by investment no longer forces a choice.',
                'money' => 'Transfers go bank to bank, and Turkish banks ask for documents showing the source of the funds. If you live in Germany, report payments above €50,000 to the Bundesbank.',
                'fit' => [
                    'Most German buyers look for a home they will use for part of the year, on the coast or in Istanbul, or for a rental apartment in a city with strong year-round demand.',
                    'Germany\'s 2024 nationality reform changed the picture: a German can now take Turkish citizenship through the $400,000 property route and keep the German passport.',
                    'If you plan to live in Turkey for longer periods, a home worth $200,000 or more that you use supports a residence permit. Check where you will be tax resident before you move, with a tax adviser in both countries.',
                ],
                'faq' => [
                    ['Can Germans keep German citizenship if they become Turkish citizens?', 'Yes, for acquisitions on or after 27 June 2024, when Germany\'s new nationality law took effect.'],
                    ['Do I need to be in Turkey to complete the purchase?', 'No. A power of attorney made at a Turkish consulate, or as a full notarial deed before a German notary with an apostille, lets a lawyer complete the tax number, bank account and title deed for you.'],
                    ['Can I rent the apartment out when I am in Germany?', 'Yes. Long-term rentals are allowed; short-term holiday letting needs a licence. The rent is declared in Turkey. Under Article 22(2) of the tax treaty Germany exempts it but counts it when it sets the tax rate on your other income.'],
                    ['Do I pay German tax when I sell my property in Turkey?', 'The gain on a privately held home is exempt in Germany under Article 22(2)(a) of the Germany–Turkey tax treaty, because Turkey may tax it. If you sell within ten years of buying, the gain can still raise the rate on your other income. Turkey taxes the gain only if you sell within five years of the title deed date.'],
                ],
                'sources' => [
                    ['Turkish Ministry of Foreign Affairs: Visa information for foreigners (Germany: ordinary passports visa-free up to 90 days; read 13 December 2026)', 'https://www.mfa.gov.tr/visa-information-for-foreigners.en.mfa?level=1'],
                    ['German Federal Foreign Office: Germany\'s nationality law, significant changes (27 June 2024)', 'https://www.auswaertiges-amt.de/en/-/2664574'],
                    ['Federal Ministry of the Interior: New law on nationality takes effect', 'https://bmi.bund.de/SharedDocs/kurzmeldungen/EN/2024/06/mod-staatsangehoerigkeitsrecht.html'],
                    ['German Federal Foreign Office FAQ (27 June 2024): Germans acquiring a foreign nationality no longer have to give up German nationality; retention permit abolished', 'https://www.auswaertiges-amt.de/en/-/2664476'],
                    ['Germany–Turkey tax treaty of 19 September 2011, Article 22: exemption with progression for income Turkey may tax (NWB; read 25 December 2026)', 'https://datenbank.nwb.de/Dokument/95096_22/'],
                    ['Bundestag paper 17/8841: treaty text and explanatory memorandum (Articles 6 and 13, applied from 1 January 2011)', 'https://dserver.bundestag.de/btd/17/088/1708841.pdf'],
                    ['§ 23 EStG: private sales of real estate within ten years, own-use exception', 'https://www.gesetze-im-internet.de/estg/__23.html'],
                    ['Haufe: gains on foreign real estate and § 32b EStG', 'https://www.haufe.de/id/beitrag/internationales-steuerrecht-grundbesitz-und-grundstuecks-8-behandlung-von-veraeusserungsgewinnen-HI9217599.html'],
                    ['Lohnsteuer kompakt: rent from outside the EU and EEA counts fully for the tax rate (Anlage AUS)', 'https://www.lohnsteuer-kompakt.de/fag/2024/2841/was_gilt_fuer_vermietungseinkuenfte_aus_dem_ausland'],
                    ['taxout: German tax on property abroad, table with Turkey (10 September 2026)', 'https://taxout.ag/auslandsimmobilie-deutsche-steuer'],
                    ['§ 67 AWV: reporting payments above €50,000', 'https://www.gesetze-im-internet.de/awv_2013/__67.html'],
                    ['Deutsche Bundesbank: payment reports by private individuals (limit since 1 January 2025)', 'https://www.bundesbank.de/de/service/meldewesen/aussenwirtschaft/erlaeuterungen-zum-meldewesen/zahlungsmeldungen-von-privatpersonen-991092'],
                    ['Turkish Consulate General in Berlin: notary services and powers of attorney (19 June 2025)', 'https://berlin-bk.mfa.gov.tr/Mission/ShowInfoNote/413739'],
                    ['Tahancı law office: power of attorney from Germany, notary and apostille route (30 September 2026)', 'https://www.tahanci.av.tr/almanyadan-turkiyedeki-avukata-vekalet/'],
                ],
            ],
        ],
        'united-kingdom' => [
            'code' => 'GB', 'langs' => ['en'], 'stay' => 'free',
            'en' => [
                'name' => 'the UK', 'from' => 'the UK', 'buyers' => 'the UK', 'title_name' => 'the UK',
                'meta' => 'Buying property in Turkey from the UK in 2026: 90 visa-free days, dual nationality, UK tax on Turkish rent and gains, power of attorney and FCDO apostille.',
                'visa' => 'British citizens can visit Turkey without a visa for up to 90 days in any 180-day period. Longer stays need a residence permit.',
                'buy' => 'Yes. British citizens can buy homes, commercial units and land, within the limits that apply to all foreigners.',
                'dual' => 'The UK allows dual nationality, so British buyers can take Turkish citizenship through investment and keep their British passport.',
                'money' => 'Transfers go bank to bank. Turkish banks ask for documents showing the source of the funds; for citizenship the currency must be converted at a Turkish bank with a DAB certificate.',
                'fit' => [
                    'British buyers have a long history in Turkey, mostly on the coast. In Istanbul the focus is different: apartments with strong rental demand, or a city base for part of the year.',
                    'With 90 visa-free days in every 180, a holiday home needs no permit; if you want to spend longer, a home worth $200,000 or more that you live in supports a residence permit.',
                    'Because the UK allows dual nationality, the $400,000 property route to Turkish citizenship is open to British families who want a second passport.',
                ],
                'faq' => [
                    ['How long can I stay in Turkey without a residence permit?', 'Up to 90 days in any 180-day period. Beyond that you need a short-term residence permit before your 90 days end.'],
                    ['Can I keep my British passport if I become a Turkish citizen?', 'Yes. The UK allows dual nationality.'],
                    ['Do I need a Turkish bank account to buy?', 'Yes. You need a Turkish tax number and bank account; both can be arranged with a power of attorney.'],
                    ['Do I pay UK tax when I sell a property in Turkey?', 'Yes, if you are UK resident. The gain falls under Capital Gains Tax at 18% or 24% above the £3,000 allowance (2026 to 2027), and Turkish tax paid on the same gain is credited under Article 23 of the UK–Turkey tax treaty. After five years of ownership Turkey no longer taxes the gain, but the UK still does.'],
                    ['Do I have to declare Turkish rent in the UK?', 'Yes. HMRC taxes UK residents on overseas rent even if the money stays in Turkey. Up to £1,000 of property income a year is exempt, and Turkish tax on the same rent can be credited.'],
                ],
                'sources' => [
                    ['GOV.UK: Turkey travel advice, entry requirements', 'https://gov.uk/foreign-travel-advice/turkey/entry-requirements'],
                    ['GOV.UK: Living in Turkey', 'https://gov.uk/living-in-turkey'],
                    ['GOV.UK: Dual citizenship ("Dual citizenship (also known as dual nationality) is allowed in the UK")', 'https://www.gov.uk/dual-citizenship'],
                    ['UK–Turkey Double Taxation Agreement, SI 1988/932: Articles 6, 13 and 23 (read 25 December 2026)', 'https://www.legislation.gov.uk/uksi/1988/932/pdfs/uksi_19880932_en.pdf'],
                    ['GOV.UK: Turkey tax treaties (in force since 26 October 1988)', 'https://www.gov.uk/government/publications/turkey-tax-treaties'],
                    ['HMRC helpsheet HS263 (2026): relief for foreign tax paid', 'https://www.gov.uk/government/publications/calculating-foreign-tax-credit-relief-on-income-hs263-self-assessment-helpsheet/relief-for-foreign-tax-paid-2026-hs263'],
                    ['HMRC SA106 notes 2026: income from land and property abroad, £1,000 allowance', 'https://assets.publishing.service.gov.uk/media/69bbd6144c478213a823ce14/SA106_Notes_2026.pdf'],
                    ['GOV.UK: Capital Gains Tax rates and allowances (2026 to 2027)', 'https://www.gov.uk/guidance/capital-gains-tax-rates-and-allowances'],
                    ['GOV.UK: selling overseas property', 'https://www.gov.uk/tax-sell-property/selling-overseas-property'],
                    ['GOV.UK: reporting other capital gains (updated 14 December 2026)', 'https://www.gov.uk/report-and-pay-your-capital-gains-tax/if-you-have-other-capital-gains-to-report'],
                    ['GOV.UK: get your document legalised (updated 15 December 2026)', 'https://www.gov.uk/get-document-legalised'],
                    ['Turkish Consulate General in London: notary services', 'https://londra-bk.mfa.gov.tr/Content/assets/consulate/images/localCache/1/0f9e091f-e301-498f-b3fd-b5720b46691c.pdf'],
                ],
            ],
        ],
    ];
}

/**
 * Longer sections that only make sense for one country: tax at home, reporting rules, the power of attorney route.
 * Checked on 25 December 2026 (Germany, UK), 26 December 2026 (Pakistan, Iraq) and 27 December 2026 (UAE, Qatar, Kuwait). Never copy a section to another country with the name swapped: every rule needs its own source.
 */
function lc_country_sections($slug, $lang) {
    $s = [];
    $s['germany']['en'] = [
        [
            'id' => 'tax-in-germany',
            'h' => 'How Germany taxes a home in Turkey',
            'html' => <<<'HTML'
<p>If you live in Germany, rent and sale gains from your private home in Turkey are taxed in Turkey and exempt in Germany, but Germany counts them when it sets the tax rate on your other income. Article 22(2) of the Germany–Turkey tax treaty of 19 September 2011, applied since 1 January 2011, says so: letter a exempts income that Turkey may tax, and letter d keeps Germany's right to use it for your rate, the <em>Progressionsvorbehalt</em> (<a href="https://datenbank.nwb.de/Dokument/95096_22/" target="_blank" rel="noopener">Article 22, treaty text at NWB</a>; <a href="https://dserver.bundestag.de/btd/17/088/1708841.pdf" target="_blank" rel="noopener">Bundestag paper 17/8841</a>).</p>
<div class="li-table-wrap"><table>
<thead><tr><th>What you do</th><th>In Turkey</th><th>In Germany</th></tr></thead>
<tbody>
<tr><td>Let the home</td><td data-l="In Turkey">The rent is declared in Turkey in March: see <a href="/blog/rental-income-tax-turkey-non-resident/">rental income tax for non-residents</a>.</td><td data-l="In Germany">Exempt, but it can raise the rate on your other income. The exception for rent from EU and EEA countries does not cover Turkey. You enter it in <em>Anlage AUS</em> (<a href="https://www.lohnsteuer-kompakt.de/fag/2024/2841/was_gilt_fuer_vermietungseinkuenfte_aus_dem_ausland" target="_blank" rel="noopener">Lohnsteuer kompakt</a>; <a href="https://taxout.ag/auslandsimmobilie-deutsche-steuer" target="_blank" rel="noopener">taxout on Turkey, 10 September 2026</a>).</td></tr>
<tr><td>Sell within five years of the title deed date</td><td data-l="In Turkey">The gain above ₺190,000 a year (sales in 2027; ₺150,000 in 2026) is taxed after indexing the purchase price for inflation. A non-resident files within 15 days of the sale.</td><td data-l="In Germany">Exempt. A sale within ten years of buying falls under <a href="https://www.gesetze-im-internet.de/estg/__23.html" target="_blank" rel="noopener">§ 23 EStG</a>, so the gain can raise your rate, unless you used the home only to live in it yourself.</td></tr>
<tr><td>Sell after five years</td><td data-l="In Turkey">No income tax on the gain.</td><td data-l="In Germany">Exempt. Until the ten years are over, the gain can still raise your rate.</td></tr>
</tbody></table></div>
<p>The table covers a home you own privately; property that belongs to a business in Turkey follows Article 22(2)(c). Keep the Turkish tax return and the payment receipt, because your <em>Steuerberater</em> will ask for both. Our guide to <a href="/blog/tax-on-selling-property-in-turkey-non-resident/">tax on selling property in Turkey as a non-resident</a> explains the 15-day return, and the <a href="/tax-calculator/">capital gains tax calculator</a> shows the Turkish side in lira.</p>
HTML
        ],
        [
            'id' => 'bundesbank-report',
            'h' => 'Paying from Germany: report transfers above €50,000',
            'html' => <<<'HTML'
<p>Anyone resident in Germany who pays more than €50,000 to a seller in Turkey must report the payment to the Bundesbank. This is a reporting duty for statistics, not a tax. It applies whatever your nationality, and the exceptions in § 67 of the Foreign Trade and Payments Ordinance (AWV), such as payments for imported goods, do not include a property purchase (<a href="https://www.gesetze-im-internet.de/awv_2013/__67.html" target="_blank" rel="noopener">§ 67 AWV</a>).</p>
<p>The €50,000 limit has applied since 1 January 2025. Private individuals can report a single payment by phone, and transfers between your own accounts are not reported (<a href="https://www.bundesbank.de/de/service/meldewesen/aussenwirtschaft/erlaeuterungen-zum-meldewesen/zahlungsmeldungen-von-privatpersonen-991092" target="_blank" rel="noopener">Bundesbank, payment reports by private individuals</a>). If you first move the money to your own account in Turkey and pay the seller from there, ask the Bundesbank how to report the second step. The price is only one part of the budget: our <a href="/turkey-property-tax-calculator/">property tax calculator</a> lists what a foreign buyer pays on top of it.</p>
HTML
        ],
        [
            'id' => 'power-of-attorney-germany',
            'h' => 'Power of attorney from Germany: consulate or notary',
            'html' => <<<'HTML'
<p>You can buy or sell without travelling if someone you trust signs for you under a power of attorney. From Germany there are two routes, and the Turkish land registry refuses a document that is only a certified signature.</p>
<ul>
<li><strong>Turkish consulate:</strong> the deed is drawn up in Turkish, so it needs no apostille. The Berlin consulate works by appointment through konsolosluk.gov.tr and in person. For land registry matters it asks for two colour photos from the last six months, the title deed details, and your attorney's full name, Turkish ID number and date of birth. German citizens show a German ID card or passport with a Turkish translation by a sworn translator registered with the consulate, and bring such a translator if they do not speak Turkish (<a href="https://berlin-bk.mfa.gov.tr/Mission/ShowInfoNote/413739" target="_blank" rel="noopener">Turkish Consulate General in Berlin, 19 June 2025</a>).</li>
<li><strong>Ask before you book:</strong> the same Berlin sheet says powers of attorney for land registry transactions are made only with a Turkish identity card. It does not say what this means for people who are not Turkish citizens, so get the consulate's answer in writing first.</li>
<li><strong>German notary and apostille:</strong> ask for a full notarial deed (<em>Beurkundung</em>), not a certified signature (<em>Unterschriftsbeglaubigung</em>), with your photo sealed on the document. The president of the regional court (<em>Landgericht</em>) adds the apostille, and a Turkish notary certifies the translation (<a href="https://www.tahanci.av.tr/almanyadan-turkiyedeki-avukata-vekalet/" target="_blank" rel="noopener">Tahancı law office, 30 September 2026</a>).</li>
</ul>
<p>What the document must say, and how to keep control of the money, is in our guide to a <a href="/blog/power-of-attorney-turkey-property/">power of attorney for property in Turkey</a>.</p>
HTML
        ],
    ];
    $s['united-kingdom']['en'] = [
        [
            'id' => 'tax-in-the-uk',
            'h' => 'How the UK taxes a home in Turkey',
            'html' => <<<'HTML'
<p>If you are tax resident in the UK, you pay UK tax on the rent and the sale gain from a home in Turkey, and the Turkish tax you paid on the same income is deducted. Article 23 of the UK–Turkey tax treaty, in force since 26 October 1988, allows Turkish tax "as credit against any United Kingdom tax" on the same income or gain (<a href="https://www.legislation.gov.uk/uksi/1988/932/pdfs/uksi_19880932_en.pdf" target="_blank" rel="noopener">treaty text, SI 1988/932</a>). The credit is the lower of the Turkish tax and the UK tax on that income (<a href="https://www.gov.uk/government/publications/calculating-foreign-tax-credit-relief-on-income-hs263-self-assessment-helpsheet/relief-for-foreign-tax-paid-2026-hs263" target="_blank" rel="noopener">HMRC helpsheet HS263, 2026</a>).</p>
<div class="li-table-wrap"><table>
<thead><tr><th>What you do</th><th>In Turkey</th><th>In the UK</th></tr></thead>
<tbody>
<tr><td>Let the home</td><td data-l="In Turkey">The rent is declared in Turkey in March: see <a href="/blog/rental-income-tax-turkey-non-resident/">rental income tax for non-residents</a>.</td><td data-l="In the UK">Taxable "even if you do not bring that income to the UK". Up to £1,000 of property income a year, UK and overseas together, is exempt (<a href="https://assets.publishing.service.gov.uk/media/69bbd6144c478213a823ce14/SA106_Notes_2026.pdf" target="_blank" rel="noopener">HMRC, SA106 notes 2026</a>).</td></tr>
<tr><td>Sell within five years of the title deed date</td><td data-l="In Turkey">The gain above ₺190,000 a year (sales in 2027; ₺150,000 in 2026) is taxed after indexing the purchase price for inflation. A non-resident files within 15 days of the sale.</td><td data-l="In the UK">Capital Gains Tax at 18% or 24% on gains above £3,000 (2026 to 2027), minus the credit for Turkish tax (<a href="https://www.gov.uk/guidance/capital-gains-tax-rates-and-allowances" target="_blank" rel="noopener">GOV.UK, rates and allowances</a>).</td></tr>
<tr><td>Sell after five years</td><td data-l="In Turkey">No income tax on the gain.</td><td data-l="In the UK">Capital Gains Tax is still due (<a href="https://www.gov.uk/tax-sell-property/selling-overseas-property" target="_blank" rel="noopener">GOV.UK, selling overseas property</a>). With no Turkish tax on the gain, there is nothing to credit.</td></tr>
</tbody></table></div>
<p>The last row is easy to miss: Turkey's five-year rule ends the Turkish tax, not the British one. Report the sale in a Self Assessment return if you claim the credit, because HMRC's faster "real time" service cannot be used for foreign tax credit relief on overseas property (<a href="https://www.gov.uk/report-and-pay-your-capital-gains-tax/if-you-have-other-capital-gains-to-report" target="_blank" rel="noopener">GOV.UK, 14 December 2026</a>). If you moved to the UK in the last four years after at least ten tax years abroad, ask an adviser about the relief for new residents before you file.</p>
<p>Keep the Turkish return and the payment receipt as proof of the tax paid. Our guide to <a href="/blog/tax-on-selling-property-in-turkey-non-resident/">tax on selling property in Turkey as a non-resident</a> explains the 15-day return, and the <a href="/tax-calculator/">capital gains tax calculator</a> shows the Turkish side in lira.</p>
HTML
        ],
        [
            'id' => 'power-of-attorney-uk',
            'h' => 'Power of attorney from the UK: consulate or apostille',
            'html' => <<<'HTML'
<p>You can buy or sell without travelling if someone you trust signs for you under a power of attorney. From the UK there are two routes: the Turkish consulate, or a UK notary with an apostille from the Foreign, Commonwealth & Development Office (FCDO).</p>
<ul>
<li><strong>Turkish consulate:</strong> the deed is drawn up in Turkish, so it needs no apostille. The London consulate sees people by online appointment only. Foreign nationals come in person with their original passport and a sworn Turkish translator, and bring the title deed details. One of its sheets also asks for two recent photos, and it puts the average cost at £30–40 per A4 page (<a href="https://londra-bk.mfa.gov.tr/Content/assets/consulate/images/localCache/1/0f9e091f-e301-498f-b3fd-b5720b46691c.pdf" target="_blank" rel="noopener">Turkish Consulate General in London, notary services</a>).</li>
<li><strong>UK notary and apostille:</strong> a UK notary prepares a full notarial deed with your photo sealed on it, the FCDO adds the apostille, and a Turkish notary certifies the translation. The paper apostille costs £45 plus courier and usually takes up to 25 working days (<a href="https://www.gov.uk/get-document-legalised" target="_blank" rel="noopener">GOV.UK, 15 December 2026</a>).</li>
<li><strong>Before you choose the e-Apostille:</strong> it is cheaper (£35) and faster (up to two working days), but it is issued on a PDF, while the Turkish land registry wants your photo sealed on the document. Ask the land registry office or your lawyer whether they will accept it.</li>
</ul>
<p>What the document must say, and how to keep control of the money, is in our guide to a <a href="/blog/power-of-attorney-turkey-property/">power of attorney for property in Turkey</a>. The costs a foreign buyer pays on top of the price are listed under our <a href="/turkey-property-tax-calculator/">property tax calculator</a>.</p>
HTML
        ],
    ];
    $s['pakistan']['en'] = [
        [
            'id' => 'tax-in-pakistan',
            'h' => 'How Pakistan taxes a home in Turkey',
            'html' => <<<'HTML'
<p>If you are tax resident in Pakistan, rent and sale gains from a home in Turkey are taxed in Pakistan as well as in Turkey, and the Turkish tax is credited. "Pakistan levies tax on its residents on their worldwide income" (<a href="https://taxsummaries.pwc.com/pakistan/individual/taxes-on-personal-income" target="_blank" rel="noopener">PwC, 24 August 2026</a>). Article 22(2) of the Turkey–Pakistan tax treaty, signed on 14 November 1985, lets you deduct the Turkish tax, up to the Pakistani tax on the same income (<a href="https://www5.tbmm.gov.tr/tutanaklar/KANUNLAR_KARARLAR/kanuntbmmc071/kanuntbmmc071/kanuntbmmc07103457.pdf" target="_blank" rel="noopener">treaty text in Turkish, Law No. 3457</a>).</p>
<div class="li-table-wrap"><table>
<thead><tr><th>What you do</th><th>In Turkey</th><th>In Pakistan</th></tr></thead>
<tbody>
<tr><td>Let the home</td><td data-l="In Turkey">The rent is declared in Turkey in March: see <a href="/blog/rental-income-tax-turkey-non-resident/">rental income tax for non-residents</a>.</td><td data-l="In Pakistan">Taxable as part of your worldwide income. The credit is the lower of the Turkish tax paid and the Pakistani tax on that income (<a href="https://taxsummaries.pwc.com/pakistan/individual/foreign-tax-relief-and-tax-treaties" target="_blank" rel="noopener">PwC, foreign tax relief</a>).</td></tr>
<tr><td>Sell within five years of the title deed date</td><td data-l="In Turkey">The gain above ₺190,000 a year (sales in 2027; ₺150,000 in 2026) is taxed after indexing the purchase price for inflation. A non-resident files within 15 days of the sale.</td><td data-l="In Pakistan">A gain on property outside Pakistan is taxed at the normal slab rates "irrespective of holding period" (<a href="https://taxsummaries.pwc.com/pakistan/individual/income-determination" target="_blank" rel="noopener">PwC, income determination</a>), minus the credit for Turkish tax.</td></tr>
<tr><td>Sell after five years</td><td data-l="In Turkey">No income tax on the gain.</td><td data-l="In Pakistan">Still taxable. With no Turkish tax on the gain, there is nothing to credit.</td></tr>
</tbody></table></div>
<p>Check first whether Pakistan treats you as resident. You are resident if you spend 183 days or more there in a tax year (1 July to 30 June). A Pakistani citizen can also count as resident without those days, for example by not being a resident taxpayer of any other country (<a href="https://taxsummaries.pwc.com/pakistan/individual/residence" target="_blank" rel="noopener">PwC, residence</a>). If you live abroad, keep proof of your tax residence there.</p>
<p>Keep the Turkish return and the payment receipt for the credit. Our guide to <a href="/blog/tax-on-selling-property-in-turkey-non-resident/">tax on selling property in Turkey as a non-resident</a> explains the 15-day return, and the <a href="/tax-calculator/">capital gains tax calculator</a> shows the Turkish side in lira.</p>
HTML
        ],
        [
            'id' => 'fbr-foreign-assets',
            'h' => 'Declaring a Turkish home to the FBR',
            'html' => <<<'HTML'
<p>A resident of Pakistan who owns foreign assets worth $100,000 or more, or has foreign income of $10,000 or more a year, must file a foreign income and assets statement. The duty is in <a href="https://www.fbr.gov.pk/section-116A/152720" target="_blank" rel="noopener">section 116A of the Income Tax Ordinance</a>, and the assets are counted as they stand on the last day of the tax year. A home bought for the $200,000 residence route or the $400,000 citizenship route is always above that line.</p>
<ul>
<li><strong>When:</strong> with your yearly tax return. Individuals file by 30 September for the year that ended on 30 June (<a href="https://taxsummaries.pwc.com/pakistan/individual/tax-administration" target="_blank" rel="noopener">PwC, tax administration</a>).</li>
<li><strong>The 1% Capital Value Tax is gone:</strong> older guides still warn about 1% a year on foreign assets above Rs 100 million. PwC lists that tax as abolished among the changes made by the Finance Act 2026 (<a href="https://taxsummaries.pwc.com/pakistan/individual/significant-developments" target="_blank" rel="noopener">PwC, 24 August 2026</a>). Ask your adviser which tax year is the first without it.</li>
<li><strong>Do not count on nobody asking:</strong> in October 2022 a Pakistani finance ministry official said the tax authorities had approached the Turkish Revenue Administration about homes owned by residents of Pakistan (<a href="https://propakistani.pk/2022/10/31/fbr-to-tax-pakistani-owned-properties-in-turkey/" target="_blank" rel="noopener">ProPakistani</a>). The report does not say whether Turkey shared any data.</li>
</ul>
HTML
        ],
        [
            'id' => 'money-from-pakistan',
            'h' => 'Sending the price from Pakistan: get permission first',
            'html' => <<<'HTML'
<p>We found no State Bank of Pakistan rule that lets a resident send the price of a home abroad without permission, so ask your bank in writing before you pay a deposit. We read two chapters of the State Bank's Foreign Exchange Manual on 26 December 2026:</p>
<ul>
<li><strong>Private transfers:</strong> for purposes the chapter does not list, individuals apply to the SBP Banking Services Corporation on Form M. Buying a home abroad is not among the listed purposes (<a href="https://www.sbp.org.pk/assets/document/Chapter-16-foreign-exchange-manual.pdf" target="_blank" rel="noopener">Chapter 16, paragraph 19</a>).</li>
<li><strong>Investment abroad:</strong> the general permission for resident individuals covers shares in listed foreign companies, up to $25,000 in a calendar year. The investment rules do not mention real estate at all (<a href="https://www.sbp.org.pk/assets/document/Chapter-20-foreign-exchange-manual.pdf" target="_blank" rel="noopener">Chapter 20, paragraph 13</a>).</li>
</ul>
<p>Overseas Pakistanis are in a simpler position when they pay from income earned and banked outside Pakistan. Whoever pays, avoid hundi or hawala: it leaves no bank record, and a Turkish citizenship file needs the foreign currency sold to a Turkish bank with a certificate (DAB). The price is only one part of the budget: our <a href="/turkey-property-tax-calculator/">property tax calculator</a> lists what a foreign buyer pays on top of it.</p>
HTML
        ],
        [
            'id' => 'power-of-attorney-pakistan',
            'h' => 'Power of attorney from Pakistan: Turkish mission or apostille',
            'html' => <<<'HTML'
<p>You can buy or sell without travelling if someone you trust signs for you under a power of attorney. From Pakistan there are two routes, because the Apostille Convention has been in force for Pakistan since 9 March 2023 (<a href="https://karachi-cg.mfa.gov.tr/Mission/ShowInfoNote/415170" target="_blank" rel="noopener">Turkish Consulate General in Karachi, 20 October 2025</a>).</p>
<ul>
<li><strong>Turkish mission:</strong> the deed is drawn up in Turkish, so it needs no apostille. The Consulate General in Karachi covers Sindh and Balochistan and the Embassy in Islamabad covers the rest of the country; the embassy also lists a consulate general in Lahore (<a href="https://islamabad-emb.mfa.gov.tr/Mission/About" target="_blank" rel="noopener">Turkish Embassy in Islamabad</a>). Karachi publishes <a href="https://karachi-cg.mfa.gov.tr/Mission/ShowInfoNote/415171" target="_blank" rel="noopener">its sworn translators</a>. We found no document list for property powers on these sites, so ask for it before you book.</li>
<li><strong>Pakistani notary and apostille:</strong> the Ministry of Foreign Affairs adds the apostille in Islamabad or at its offices in Lahore, Karachi, Peshawar, Quetta and Gujrat. A legal document costs Rs 4,500, and since 27 July 2026 you must register online first (<a href="https://mofa.gov.pk/consular-service-attestation-of-documents" target="_blank" rel="noopener">Ministry of Foreign Affairs of Pakistan</a>). A Turkish notary then certifies the Turkish translation.</li>
<li><strong>The usual reason for refusal:</strong> the Turkish land registry wants a full notarial deed with your photo sealed on it. A paper that only attests your signature is not enough, even with an apostille.</li>
</ul>
<p>What the document must say, and how to keep control of the money, is in our guide to a <a href="/blog/power-of-attorney-turkey-property/">power of attorney for property in Turkey</a>.</p>
HTML
        ],
    ];
    $s['iraq']['en'] = [
        [
            'id' => 'tax-in-iraq',
            'h' => 'Does Iraq tax a home in Turkey?',
            'html' => <<<'HTML'
<p>By the wording of the law, yes for rent: Article 5(1) of Iraq's Income Tax Law No. 113 of 1982 taxes a resident Iraqi on income obtained "in Iraq or outside it", wherever it is received (<a href="https://tax.mof.gov.iq/%D9%82%D8%A7%D9%86%D9%88%D9%86-%D8%B6%D8%B1%D9%8A%D8%A8%D8%A9-%D8%A7%D9%84%D8%AF%D8%AE%D9%84-%D8%B1%D9%82%D9%85-113-%D9%84%D8%B3%D9%86%D8%A9-1982-%D9%88%D8%AA%D8%B9%D8%AF%D9%8A%D9%84%D8%A7%D8%AA%D9%87/" target="_blank" rel="noopener">General Commission for Taxes, Arabic text</a>). Article 5(4) lets you deduct the tax paid abroad on that income, up to the Iraqi tax on it.</p>
<p>Sources do not agree on how far this goes. PwC's summary of 24 June 2026 is narrower: it describes foreign income as taxable when it comes from funds and deposits held in Iraq (<a href="https://taxsummaries.pwc.com/iraq/individual/taxes-on-personal-income" target="_blank" rel="noopener">PwC, Iraq</a>). Neither text mentions a home abroad, so ask the tax office or an accountant in Iraq before you let the property.</p>
<div class="li-table-wrap"><table>
<thead><tr><th>What you do</th><th>In Turkey</th><th>In Iraq</th></tr></thead>
<tbody>
<tr><td>Let the home</td><td data-l="In Turkey">The rent is declared in Turkey in March: see <a href="/blog/rental-income-tax-turkey-non-resident/">rental income tax for non-residents</a>.</td><td data-l="In Iraq">Covered by the wording of Article 5(1) if you are an Iraqi resident in Iraq; Turkish tax is deductible under Article 5(4). Residents who are not Iraqi are not taxed on income from abroad (Article 5(3)).</td></tr>
<tr><td>Sell within five years of the title deed date</td><td data-l="In Turkey">The gain above ₺190,000 a year (sales in 2027; ₺150,000 in 2026) is taxed after indexing the purchase price for inflation. A non-resident files within 15 days of the sale.</td><td data-l="In Iraq">Not addressed in the texts we read. Iraq's own tax on property transfers (<a href="https://tax.mof.gov.iq/%D9%82%D8%B1%D8%A7%D8%B1-120-%D9%84%D8%B3%D9%86%D8%A9-2002-%D8%B6%D8%B1%D9%8A%D8%A8%D8%A9-%D9%86%D9%82%D9%84-%D9%85%D9%84%D9%83%D9%8A%D8%A9-%D8%A7%D9%84%D8%B9%D9%82%D8%A7%D8%B1/" target="_blank" rel="noopener">Resolution No. 120 of 2002</a>) works through Iraqi land registration offices.</td></tr>
<tr><td>Sell after five years</td><td data-l="In Turkey">No income tax on the gain.</td><td data-l="In Iraq">The same open question: ask before you sell.</td></tr>
</tbody></table></div>
<p>There is no tax treaty to rely on yet. Turkey and Iraq signed one on 17 December 2020 and Turkey has completed its approval, but Iraq had not when Turkey's Ministry of Trade published its 2026 note on the Iraqi market (<a href="https://ticaret.gov.tr/data/5f5b64a413b876dbfc5d2770/IRAK%20pazar%20bilgileri%202026.pdf" target="_blank" rel="noopener">Ministry of Trade, in Turkish, page 9</a>). Keep the Turkish return and receipt: they are your proof for the deduction in Iraq. Our guide to <a href="/blog/tax-on-selling-property-in-turkey-non-resident/">tax on selling property in Turkey as a non-resident</a> explains the 15-day return, and the <a href="/tax-calculator/">capital gains tax calculator</a> shows the Turkish side in lira.</p>
HTML
        ],
        [
            'id' => 'paying-from-iraq',
            'h' => 'Paying from Iraq: a bank transfer, not the travel allowance',
            'html' => <<<'HTML'
<p>Buying property abroad is one of the purposes the Central Bank of Iraq named for foreign-currency transfers in its statement of 3 February 2023: "transfers for legitimate transactions to buy real estate abroad" (<a href="https://cbi.iq/news/print_news/2219" target="_blank" rel="noopener">Central Bank of Iraq, in Arabic</a>). The statement gives no limit and no list of documents for such a transfer, and Iraq's dollar rules changed several times in 2026.</p>
<p>Ask your bank in Iraq two questions before you sign or pay a deposit: which documents it needs for a home abroad, and how long the transfer takes. The cash-dollar allowance for travellers is a separate thing and is not meant for a purchase. Our full guide covers <a href="/blog/iraqis-buying-property-in-turkey-2026/">moving money from Iraq, the DAB certificate and the Secure Payment System</a>, and the <a href="/turkey-property-tax-calculator/">property tax calculator</a> lists what a foreign buyer pays on top of the price.</p>
HTML
        ],
        [
            'id' => 'power-of-attorney-iraq',
            'h' => 'Power of attorney from Iraq: there is no apostille',
            'html' => <<<'HTML'
<p>Iraq is not a party to the Apostille Convention (<a href="https://www.hcch.net/en/instruments/conventions/status-table/print?cid=41" target="_blank" rel="noopener">HCCH status table</a>, read 26 December 2026), so advice that says "just get an apostille" does not work for Iraqi papers. You can still buy or sell without travelling, by one of two routes.</p>
<ul>
<li><strong>Turkish mission in Iraq, the simpler route:</strong> the deed is drawn up in Turkish and needs no translation or further certification. A Turkish law office that checked the official pages on 30 September 2026 lists notary services at the embassy in Baghdad and the consulates general in Erbil, Mosul and Basra; it could not confirm them for Najaf (<a href="https://halilbakirci.av.tr/irak-turk-konsolosluklari-vekaletname/" target="_blank" rel="noopener">Bakırcı & Keskin, in Turkish</a>). Book with the mission itself and ask for its document list.</li>
<li><strong>Iraqi notary (<em>katib al-adl</em>):</strong> the Turkish land registry accepts a foreign notary's deed without an apostille if the Turkish consulate confirms the notary's signature and seal. For countries outside the Convention, the competent authority of that country certifies the notary's signature first (<a href="https://karachi-cg.mfa.gov.tr/Mission/ShowInfoNote/214499" target="_blank" rel="noopener">Turkish consulate guidance on buying property, 2014</a>). A Turkish notary then certifies the translation.</li>
</ul>
<p>A treaty may shorten the second route. Article 21 of the 1989 Turkey–Iraq agreement on legal and judicial cooperation exempts documents issued by a competent authority and bearing an official seal from certification in the other country (<a href="https://www5.tbmm.gov.tr/tutanaklar/KANUNLAR_KARARLAR/kanuntbmmc073/kanuntbmmc073/kanuntbmmc07303638.pdf" target="_blank" rel="noopener">Law No. 3638, in Turkish</a>). It does not name powers of attorney, so do not rely on it alone: ask the land registry office that will handle the deed, in writing, whether it accepts your document without the consulate's confirmation.</p>
<p>Whichever route you take, the document must be a full notarial deed with your photo sealed on it, not just a certified signature. The wording, and how to keep control of the money, are in our guide to a <a href="/blog/power-of-attorney-turkey-property/">power of attorney for property in Turkey</a>.</p>
HTML
        ],
    ];
    $s['iraq']['ar'] = [
        [
            'id' => 'tax-in-iraq',
            'h' => 'هل يفرض العراق ضريبة على منزلك في تركيا؟',
            'html' => <<<'HTML'
<p>بحسب نص القانون، نعم في حالة الإيجار: فالمادة 5(1) من قانون ضريبة الدخل العراقي رقم 113 لسنة 1982 تفرض الضريبة على دخل العراقي المقيم «الذي يحصل عليه في العراق أو خارجه بصرف النظر عن محل تسلمه» (<a href="https://tax.mof.gov.iq/%D9%82%D8%A7%D9%86%D9%88%D9%86-%D8%B6%D8%B1%D9%8A%D8%A8%D8%A9-%D8%A7%D9%84%D8%AF%D8%AE%D9%84-%D8%B1%D9%82%D9%85-113-%D9%84%D8%B3%D9%86%D8%A9-1982-%D9%88%D8%AA%D8%B9%D8%AF%D9%8A%D9%84%D8%A7%D8%AA%D9%87/" target="_blank" rel="noopener">الهيئة العامة للضرائب، نص القانون</a>). وتجيز المادة 5(4) خصم الضريبة المدفوعة لبلد أجنبي عن ذلك الدخل، على ألا يتجاوز الخصم مقدار الضريبة العراقية عليه.</p>
<p>غير أن المصادر لا تتفق على مدى تطبيق ذلك. فملخص PwC المراجَع في 24 يونيو 2026 أضيق نطاقاً، إذ يذكر أن الدخل الأجنبي يخضع للضريبة إذا نشأ عن أموال وودائع موجودة في العراق (<a href="https://taxsummaries.pwc.com/iraq/individual/taxes-on-personal-income" target="_blank" rel="noopener">PwC عن العراق، بالإنجليزية</a>). ولا يذكر أيٌّ من النصين العقار الموجود خارج العراق، لذلك اسأل دائرة الضرائب أو محاسباً في العراق قبل أن تؤجّر العقار.</p>
<div class="li-table-wrap"><table>
<thead><tr><th>ما تفعله</th><th>في تركيا</th><th>في العراق</th></tr></thead>
<tbody>
<tr><td>تأجير المنزل</td><td data-l="في تركيا">يُصرَّح بالإيجار في تركيا في مارس: راجع <a href="/blog/ar/rental-income-tax-turkey-non-resident/">ضريبة دخل الإيجار لغير المقيمين</a>.</td><td data-l="في العراق">يشمله نص المادة 5(1) إذا كنت عراقياً مقيماً في العراق، ويمكن خصم الضريبة التركية بموجب المادة 5(4). أما المقيمون في العراق من غير العراقيين فلا يخضع دخلهم الناجم خارج العراق للضريبة (المادة 5(3)).</td></tr>
<tr><td>البيع خلال خمس سنوات من تاريخ الطابو</td><td data-l="في تركيا">تُفرض الضريبة على الربح الذي يتجاوز 190,000 ليرة في السنة (لمبيعات 2027، و150,000 ليرة لمبيعات 2026) بعد تعديل سعر الشراء حسب التضخم، ويقدّم غير المقيم الإقرار خلال 15 يوماً من البيع.</td><td data-l="في العراق">لا تتناوله النصوص التي قرأناها. أما ضريبة نقل ملكية العقار العراقية (<a href="https://tax.mof.gov.iq/%D9%82%D8%B1%D8%A7%D8%B1-120-%D9%84%D8%B3%D9%86%D8%A9-2002-%D8%B6%D8%B1%D9%8A%D8%A8%D8%A9-%D9%86%D9%82%D9%84-%D9%85%D9%84%D9%83%D9%8A%D8%A9-%D8%A7%D9%84%D8%B9%D9%82%D8%A7%D8%B1/" target="_blank" rel="noopener">القرار 120 لسنة 2002</a>) فتُستوفى عبر دوائر التسجيل العقاري العراقية.</td></tr>
<tr><td>البيع بعد خمس سنوات</td><td data-l="في تركيا">لا ضريبة دخل على الربح.</td><td data-l="في العراق">السؤال نفسه ما زال مفتوحاً: اسأل قبل أن تبيع.</td></tr>
</tbody></table></div>
<p>ولا توجد حتى الآن اتفاقية ضريبية نافذة يمكن الاعتماد عليها. فقد وقّعت تركيا والعراق اتفاقية لمنع الازدواج الضريبي في 17 ديسمبر 2020، وأتمّت تركيا إجراءات المصادقة عليها، لكن العراق لم يكن قد أتمّها عند صدور نشرة وزارة التجارة التركية عن السوق العراقية لعام 2026 (<a href="https://ticaret.gov.tr/data/5f5b64a413b876dbfc5d2770/IRAK%20pazar%20bilgileri%202026.pdf" target="_blank" rel="noopener">وزارة التجارة التركية، بالتركية، الصفحة 9</a>). احتفظ بالإقرار الضريبي التركي وإيصال الدفع، فهما دليلك عند طلب الخصم في العراق. يشرح دليلنا عن <a href="/blog/ar/tax-on-selling-property-in-turkey-non-resident/">ضريبة بيع العقار في تركيا لغير المقيمين</a> إقرار الـ15 يوماً، وتحسب لك <a href="/tax-calculator/ar/">حاسبة ضريبة أرباح بيع العقار</a> الجانب التركي بالليرة.</p>
HTML
        ],
        [
            'id' => 'paying-from-iraq',
            'h' => 'الدفع من العراق: حوالة مصرفية لا دولار المسافرين',
            'html' => <<<'HTML'
<p>شراء العقار في الخارج من الأغراض التي ذكرها البنك المركزي العراقي للتحويل بالعملة الأجنبية في بيانه بتاريخ 3 فبراير 2023: «التحويلات عن المعاملات الأصولية لشراء العقارات في الخارج» (<a href="https://cbi.iq/news/print_news/2219" target="_blank" rel="noopener">البنك المركزي العراقي</a>). ولا يحدد البيان سقفاً لهذه الحوالات ولا قائمة بالمستندات المطلوبة، كما تغيّرت تعليمات الدولار في العراق أكثر من مرة خلال 2026.</p>
<p>اسأل مصرفك في العراق سؤالين قبل أن توقّع أو تدفع عربوناً: ما المستندات التي يطلبها لتحويل ثمن عقار في الخارج، وكم يستغرق التحويل؟ أما حصة المسافر من الدولار النقدي فأمر مختلف وليست مخصصة لشراء عقار. يشرح دليلنا الكامل <a href="/blog/ar/iraqis-buying-property-in-turkey-2026/">تحويل الأموال من العراق وشهادة DAB ونظام الدفع الآمن</a>، وتعرض <a href="/turkey-property-tax-calculator/ar/">حاسبة الضرائب العقارية في تركيا</a> ما يدفعه المشتري الأجنبي فوق الثمن.</p>
HTML
        ],
        [
            'id' => 'power-of-attorney-iraq',
            'h' => 'الوكالة من العراق: لا يوجد أبوستيل',
            'html' => <<<'HTML'
<p>العراق ليس طرفاً في اتفاقية الأبوستيل (<a href="https://www.hcch.net/en/instruments/conventions/status-table/print?cid=41" target="_blank" rel="noopener">جدول الدول الأطراف لدى مؤتمر لاهاي</a>، قُرئ في 26 ديسمبر 2026)، ولذلك لا تنطبق على الأوراق العراقية نصيحة «احصل على الأبوستيل فقط». ومع ذلك يمكنك الشراء أو البيع دون سفر بإحدى طريقتين.</p>
<ul>
<li><strong>البعثة التركية في العراق، وهي الطريقة الأبسط:</strong> تُنظَّم الوكالة باللغة التركية فلا تحتاج إلى ترجمة ولا إلى تصديق إضافي. ويذكر مكتب محاماة تركي راجع الصفحات الرسمية في 30 سبتمبر 2026 أن خدمات كاتب العدل متاحة في السفارة في بغداد والقنصليات العامة في أربيل والموصل والبصرة، ولم يتمكن من تأكيدها في النجف (<a href="https://halilbakirci.av.tr/irak-turk-konsolosluklari-vekaletname/" target="_blank" rel="noopener">مكتب Bakırcı & Keskin، بالتركية</a>). احجز الموعد لدى البعثة نفسها واطلب منها قائمة المستندات.</li>
<li><strong>كاتب العدل في العراق:</strong> تقبل دائرة الطابو التركية وكالة كاتب عدل أجنبي من دون أبوستيل إذا صادقت القنصلية التركية على توقيعه وختمه. وفي الدول غير الأطراف في الاتفاقية تصدّق الجهة المختصة في ذلك البلد على توقيع كاتب العدل أولاً (<a href="https://karachi-cg.mfa.gov.tr/Mission/ShowInfoNote/214499" target="_blank" rel="noopener">إرشادات قنصلية تركية عن شراء العقار، 2014، بالإنجليزية</a>)، ثم يصدّق كاتب عدل تركي (نوتر) على الترجمة.</li>
</ul>
<p>وقد تختصر اتفاقيةٌ ثنائية الطريقة الثانية. فالمادة 21 من اتفاقية التعاون القانوني والقضائي بين تركيا والعراق لعام 1989 تعفي الوثائق الصادرة عن جهة مختصة والحاملة ختماً رسمياً من التصديق في البلد الآخر (<a href="https://www5.tbmm.gov.tr/tutanaklar/KANUNLAR_KARARLAR/kanuntbmmc073/kanuntbmmc073/kanuntbmmc07303638.pdf" target="_blank" rel="noopener">القانون التركي رقم 3638، بالتركية</a>). لكنها لا تذكر الوكالات بالاسم، فلا تعتمد عليها وحدها: اسأل دائرة الطابو التي ستُجري المعاملة، كتابةً، هل تقبل وكالتك دون مصادقة القنصلية.</p>
<p>وفي الحالتين يجب أن تكون الوكالة سنداً منظَّماً بالكامل لدى كاتب العدل وعليها صورتك مختومة، لا مجرد تصديق على التوقيع. الصياغة المطلوبة وكيفية إبقاء المال تحت سيطرتك في دليلنا عن <a href="/blog/ar/power-of-attorney-turkey-property/">الوكالة لبيع وشراء عقار في تركيا</a>.</p>
HTML
        ],
    ];
    $s['uae']['en'] = [
        [
            'id' => 'tax-in-the-uae',
            'h' => 'Tax: nothing in the UAE, but Turkey still taxes the rent',
            'html' => <<<'HTML'
<p>The UAE has no personal income tax (<a href="https://taxsummaries.pwc.com/united-arab-emirates/individual/taxes-on-personal-income" target="_blank" rel="noopener">PwC, 9 September 2026</a>), so the Turkish tax on a home in Turkey is usually the only income tax you pay. The tax treaty does not remove it. Articles 6 and 13 of the Turkey–UAE agreement of 29 January 1993 let the country where the home stands tax both the rent and the sale gain (<a href="https://cottgroup.com/images/ikili-anlasmalar/VERGI/bae-EN.pdf" target="_blank" rel="noopener">treaty text</a>; <a href="https://www.pwc.com.tr/tr/hizmetlerimiz/vergi/vergi-portali/pratik-bilgiler/hadler-ve-tutarlar/yururlukte-bulunan-cifte-vergilemeyi-onleme-anlasmalari.html" target="_blank" rel="noopener">in force since 26 December 1994</a>).</p>
<div class="li-table-wrap"><table>
<thead><tr><th>What you do</th><th>In Turkey</th><th>In the UAE</th></tr></thead>
<tbody>
<tr><td>Let the home</td><td data-l="In Turkey">Rent above ₺58,000 (collected in 2026; ₺74,000 in 2027) is taxed at 15% to 40% after expenses and declared in March of the next year: see <a href="/blog/rental-income-tax-turkey-non-resident/">rental income tax for non-residents</a>.</td><td data-l="In the UAE">No personal income tax and no return for an individual.</td></tr>
<tr><td>Sell within five years of the title deed date</td><td data-l="In Turkey">The gain above ₺190,000 a year (sales in 2027; ₺150,000 in 2026) is taxed after indexing the purchase price for inflation. A non-resident files within 15 days of the sale.</td><td data-l="In the UAE">No personal income tax on the gain.</td></tr>
<tr><td>Sell after five years</td><td data-l="In Turkey">No income tax on the gain.</td><td data-l="In the UAE">No personal income tax on the gain.</td></tr>
</tbody></table></div>
<p>UAE corporate tax is a separate question. It reaches an individual only when business turnover passes AED 1 million a year, and Cabinet Decision No. 49 of 2023 leaves out personal investment and real estate investment income that needs no licence (<a href="https://mof.gov.ae/wp-content/uploads/2023/05/Cabinet-Decision-No.-49-of-2023.pdf?fm=pdf" target="_blank" rel="noopener">Ministry of Finance</a>). The decision speaks of property "in the State"; one UAE law firm reads that as covering property inside or outside the country (<a href="https://hadefpartners.com/news-insights/insights/federal-tax-authority-releases-guide-on-real-estate-investment-for-natural-persons-issued-october-2024/" target="_blank" rel="noopener">Hadef & Partners, 1 November 2024</a>). Ask a UAE tax adviser if you own several homes or buy through a company.</p>
<p>Living in the UAE does not always end your tax ties elsewhere. If another country still treats you as its tax resident, or you plan to move back, that country can tax the Turkish home too: see how <a href="/buy-property-in-turkey/united-kingdom/#tax-in-the-uk">the UK</a>, <a href="/buy-property-in-turkey/germany/#tax-in-germany">Germany</a> and <a href="/buy-property-in-turkey/pakistan/#tax-in-pakistan">Pakistan</a> do it.</p>
HTML
        ],
        [
            'id' => 'rent-istanbul-or-dubai',
            'h' => 'Rent from Istanbul or Dubai: what is left after tax',
            'html' => <<<'HTML'
<p>Compare the two cities on rent after tax, not on the advertised yield. Example, not a forecast: an Istanbul home let long-term for ₺50,000 a month brings ₺600,000 in 2026, and the Turkish income tax on it is about ₺86,900, or 14.5% of the rent. An individual pays no income tax on the same rent from a home in Dubai.</p>
<div class="li-table-wrap"><table>
<thead><tr><th>Step (rent of 2026, one home, no other income in Turkey)</th><th>Amount</th></tr></thead>
<tbody>
<tr><td>Rent received</td><td data-l="Amount">₺600,000</td></tr>
<tr><td>Residential rent exemption for 2026</td><td data-l="Amount">− ₺58,000</td></tr>
<tr><td>Lump-sum expenses, 15% of the remaining ₺542,000</td><td data-l="Amount">− ₺81,300</td></tr>
<tr><td>Taxable rent</td><td data-l="Amount">₺460,700</td></tr>
<tr><td>Tax: 15% up to ₺190,000, 20% up to ₺400,000, 27% on the rest</td><td data-l="Amount">₺86,889</td></tr>
</tbody></table></div>
<p>The exemption, the 15% and the rules for owners who live abroad come from the Turkish Revenue Administration's guide of February 2026 (<a href="https://www.alomaliye.com/wp-content/uploads/2026/02/dar-mukellef-kira-gelir-rehb.pdf" target="_blank" rel="noopener">guide No. 594, in Turkish</a>); the brackets are the 2026 tariff in <a href="https://www.alomaliye.com/2025/12/31/gelir-vergisi-genel-tebligi-seri-no-332-gvk-332/" target="_blank" rel="noopener">Communiqué No. 332</a>. You may deduct your real expenses instead of the 15%, and the exemption is lost when your total income passes a yearly limit (₺1,200,000 for 2025 income, rent included). The return goes in during March of the following year, to the tax office where the home is or online in the <em>Hazır Beyan</em> system with a foreigner identity number (<a href="https://intvrg.gib.gov.tr/hazirbeyan/assets/pdf/2025THEGUIDEBOOKTAXPAYERS.pdf" target="_blank" rel="noopener">guidebook for non-residents, No. 554, in English</a>). Rent below the exemption needs no return. Expect service charges and the yearly <a href="/turkey-property-tax-calculator/">property tax</a> on top.</p>
<p>Holding for five years changes the picture at the sale, not for the rent: the <a href="/tax-calculator/">capital gains tax calculator</a> shows what an earlier sale would cost in lira.</p>
HTML
        ],
        [
            'id' => 'power-of-attorney-uae',
            'h' => 'Power of attorney from the UAE: there is no apostille',
            'html' => <<<'HTML'
<p>The UAE is not a party to the Apostille Convention (<a href="https://www.hcch.net/en/instruments/conventions/status-table/print?cid=41" target="_blank" rel="noopener">HCCH status table</a>, checked 27 December 2026), so an apostille cannot be placed on a power of attorney signed in Dubai or Abu Dhabi. Two routes remain, and you do not need to travel to Turkey for either.</p>
<ul>
<li><strong>Turkish Consulate General in Dubai or Turkish Embassy in Abu Dhabi, the shorter route:</strong> the deed is drawn up in Turkish and needs no further certification. The consulate in Dubai works only with online appointments and names the translation firms it uses for powers of attorney (<a href="https://dubai-cg.mfa.gov.tr/Mission/ShowAnnouncement/416751" target="_blank" rel="noopener">notice of 28 February 2026</a>).</li>
<li><strong>UAE notary:</strong> the notary's deed goes to the UAE Ministry of Foreign Affairs for attestation, then the Turkish mission confirms it, and a Turkish notary certifies the translation. For countries outside the Convention the competent authority of the country certifies the notary's signature first (<a href="https://karachi-cg.mfa.gov.tr/Mission/ShowInfoNote/214499" target="_blank" rel="noopener">Turkish consulate guidance on buying property, 2014</a>).</li>
</ul>
<p>If you live in the UAE on another passport, have the deed made out on that passport and not on your Emirates ID. Turkey's land registry accepts a passport or the identity card of your own state, but not a power of attorney based on a residence card (<a href="https://www.lexpera.com.tr/resmi-gazete/metin/2015-5-sayili-kurum-genelgesi-20150811-2015-5-1" target="_blank" rel="noopener">TKGM circular 2015/5</a>).</p>
<p>A shorter path may come later. Turkey and the UAE signed an agreement on legal assistance in civil and commercial matters on 19 July 2023 that also deals with the validity of documents. It was still before the Turkish parliament in May 2025 (<a href="https://cdn.tbmm.gov.tr/KKBSPublicFile/D28/Y3/T2/DosyaKomisyonRaporunuVerdi/21edf386-bbe7-4dd1-b342-d19d049be914.pdf" target="_blank" rel="noopener">committee report, in Turkish</a>), and we found no notice that it is in force. The wording that protects your money is in our guide to a <a href="/blog/power-of-attorney-turkey-property/">power of attorney for property in Turkey</a>.</p>
HTML
        ],
    ];
    $s['uae']['ar'] = [
        [
            'id' => 'tax-in-the-uae',
            'h' => 'الضريبة: لا شيء في الإمارات، لكن تركيا تفرضها على الإيجار',
            'html' => <<<'HTML'
<p>لا تفرض الإمارات ضريبة على دخل الأفراد (<a href="https://taxsummaries.pwc.com/united-arab-emirates/individual/taxes-on-personal-income" target="_blank" rel="noopener">PwC، 9 سبتمبر 2026، بالإنجليزية</a>)، ولذلك تكون الضريبة التركية على منزلك في تركيا هي ضريبة الدخل الوحيدة عادةً. والاتفاقية الضريبية بين البلدين لا تلغيها: فالمادتان 6 و13 من اتفاقية 29 يناير 1993 تجيزان للبلد الذي يقع فيه المنزل فرض الضريبة على الإيجار وعلى ربح البيع (<a href="https://cottgroup.com/images/ikili-anlasmalar/VERGI/bae-EN.pdf" target="_blank" rel="noopener">نص الاتفاقية بالإنجليزية</a>؛ <a href="https://www.pwc.com.tr/tr/hizmetlerimiz/vergi/vergi-portali/pratik-bilgiler/hadler-ve-tutarlar/yururlukte-bulunan-cifte-vergilemeyi-onleme-anlasmalari.html" target="_blank" rel="noopener">نافذة منذ 26 ديسمبر 1994</a>).</p>
<div class="li-table-wrap"><table>
<thead><tr><th>ما تفعله</th><th>في تركيا</th><th>في الإمارات</th></tr></thead>
<tbody>
<tr><td>تأجير المنزل</td><td data-l="في تركيا">يخضع ما يزيد على 58,000 ليرة من إيجار 2026 (74,000 ليرة لإيجار 2027) لضريبة بين 15% و40% بعد خصم المصاريف، ويُصرَّح به في مارس من السنة التالية: راجع <a href="/blog/ar/rental-income-tax-turkey-non-resident/">ضريبة دخل الإيجار لغير المقيمين</a>.</td><td data-l="في الإمارات">لا ضريبة على دخل الأفراد ولا إقرار.</td></tr>
<tr><td>البيع خلال خمس سنوات من تاريخ الطابو</td><td data-l="في تركيا">تُفرض الضريبة على الربح الذي يتجاوز 190,000 ليرة في السنة (لمبيعات 2027، و150,000 ليرة لمبيعات 2026) بعد تعديل سعر الشراء حسب التضخم، ويقدّم غير المقيم الإقرار خلال 15 يوماً من البيع.</td><td data-l="في الإمارات">لا ضريبة دخل على ربح الفرد.</td></tr>
<tr><td>البيع بعد خمس سنوات</td><td data-l="في تركيا">لا ضريبة دخل على الربح.</td><td data-l="في الإمارات">لا ضريبة دخل على ربح الفرد.</td></tr>
</tbody></table></div>
<p>أما ضريبة الشركات الإماراتية فمسألة منفصلة. فهي لا تطال الفرد إلا إذا تجاوزت إيرادات أعماله مليون درهم في السنة، ويستثني قرار مجلس الوزراء رقم 49 لسنة 2023 دخل الاستثمار الشخصي ودخل الاستثمار العقاري الذي لا يحتاج إلى رخصة (<a href="https://mof.gov.ae/wp-content/uploads/2023/05/Cabinet-Decision-No.-49-of-2023.pdf?fm=pdf" target="_blank" rel="noopener">وزارة المالية، بالإنجليزية</a>). ويتحدث القرار عن العقار «في الدولة»، ويفسّر مكتب محاماة إماراتي ذلك بأنه يشمل العقار داخل الدولة وخارجها (<a href="https://hadefpartners.com/news-insights/insights/federal-tax-authority-releases-guide-on-real-estate-investment-for-natural-persons-issued-october-2024/" target="_blank" rel="noopener">Hadef & Partners، 1 نوفمبر 2024</a>). اسأل مستشاراً ضريبياً في الإمارات إذا كنت تملك عدة منازل أو تشتري عن طريق شركة.</p>
<p>والإقامة في الإمارات لا تنهي دائماً ارتباطك الضريبي ببلد آخر. فإذا كان بلدك ما زال يعدّك مقيماً ضريبياً فيه، أو كنت تنوي العودة إليه، فقد يفرض هو أيضاً ضريبة على منزلك في تركيا. اقرأ مثلاً <a href="/buy-property-in-turkey/iraq/ar/#tax-in-iraq">ما يقوله القانون العراقي</a>، أو <a href="/buy-property-in-turkey/united-kingdom/#tax-in-the-uk">كيف تتعامل بريطانيا مع ذلك (بالإنجليزية)</a>.</p>
HTML
        ],
        [
            'id' => 'rent-istanbul-or-dubai',
            'h' => 'الإيجار في إسطنبول أم دبي: ما الذي يبقى بعد الضريبة',
            'html' => <<<'HTML'
<p>قارن بين المدينتين بالإيجار بعد الضريبة لا بالعائد المعلن. مثال للتوضيح وليس توقعاً: منزل في إسطنبول مؤجَّر لمدة طويلة بمبلغ 50,000 ليرة شهرياً يحقق 600,000 ليرة في 2026، وتبلغ ضريبة الدخل التركية عليه نحو 86,900 ليرة، أي 14.5% من الإيجار. أما الإيجار نفسه من منزل في دبي فلا يدفع عنه الفرد ضريبة دخل.</p>
<div class="li-table-wrap"><table>
<thead><tr><th>الخطوة (إيجار 2026، منزل واحد، دون دخل آخر في تركيا)</th><th>المبلغ</th></tr></thead>
<tbody>
<tr><td>الإيجار المقبوض</td><td data-l="المبلغ">600,000 ليرة</td></tr>
<tr><td>إعفاء إيجار المساكن لعام 2026</td><td data-l="المبلغ">يُخصم 58,000 ليرة</td></tr>
<tr><td>مصاريف مقطوعة بنسبة 15% من الباقي (542,000 ليرة)</td><td data-l="المبلغ">يُخصم 81,300 ليرة</td></tr>
<tr><td>الإيجار الخاضع للضريبة</td><td data-l="المبلغ">460,700 ليرة</td></tr>
<tr><td>الضريبة: 15% حتى 190,000 ليرة، ثم 20% حتى 400,000، ثم 27% على الباقي</td><td data-l="المبلغ">86,889 ليرة</td></tr>
</tbody></table></div>
<p>الإعفاء ونسبة 15% وقواعد المالكين المقيمين في الخارج مأخوذة من دليل إدارة الإيرادات التركية الصادر في فبراير 2026 (<a href="https://www.alomaliye.com/wp-content/uploads/2026/02/dar-mukellef-kira-gelir-rehb.pdf" target="_blank" rel="noopener">الدليل رقم 594، بالتركية</a>)، والشرائح من تعرفة 2026 في <a href="https://www.alomaliye.com/2025/12/31/gelir-vergisi-genel-tebligi-seri-no-332-gvk-332/" target="_blank" rel="noopener">البلاغ رقم 332</a>. ويمكنك خصم مصاريفك الفعلية بدلاً من نسبة 15%، ويسقط الإعفاء إذا تجاوز مجموع دخلك حداً سنوياً (1,200,000 ليرة لدخل 2025، بما فيه الإيجار). يُقدَّم الإقرار خلال شهر مارس من السنة التالية إلى دائرة الضرائب التي يتبعها موقع المنزل، أو إلكترونياً عبر نظام Hazır Beyan برقم هوية الأجنبي (<a href="https://intvrg.gib.gov.tr/hazirbeyan/assets/pdf/2025THEGUIDEBOOKTAXPAYERS.pdf" target="_blank" rel="noopener">دليل غير المقيمين رقم 554، بالإنجليزية</a>). ولا يلزم إقرار إذا كان الإيجار أقل من الإعفاء. وتُضاف إلى ذلك رسوم خدمات المبنى و<a href="/turkey-property-tax-calculator/ar/">ضريبة العقار السنوية</a>.</p>
<p>الاحتفاظ بالمنزل خمس سنوات يغيّر الحساب عند البيع لا عند التأجير، وتعرض لك <a href="/tax-calculator/ar/">حاسبة ضريبة أرباح بيع العقار</a> كلفة البيع المبكر بالليرة.</p>
HTML
        ],
        [
            'id' => 'power-of-attorney-uae',
            'h' => 'الوكالة من الإمارات: لا يوجد أبوستيل',
            'html' => <<<'HTML'
<p>الإمارات ليست طرفاً في اتفاقية الأبوستيل (<a href="https://www.hcch.net/en/instruments/conventions/status-table/print?cid=41" target="_blank" rel="noopener">جدول الدول الأطراف لدى مؤتمر لاهاي</a>، رُوجع في 27 ديسمبر 2026)، فلا يمكن وضع ختم الأبوستيل على وكالة موقّعة في دبي أو أبوظبي. وتبقى أمامك طريقتان، ولا تحتاج في أيٍّ منهما إلى السفر إلى تركيا.</p>
<ul>
<li><strong>القنصلية التركية العامة في دبي أو السفارة التركية في أبوظبي، وهي الطريقة الأقصر:</strong> تُنظَّم الوكالة باللغة التركية ولا تحتاج إلى تصديق إضافي. وتعمل قنصلية دبي بالمواعيد الإلكترونية فقط، وتحدد مكاتب الترجمة المعتمدة لديها للوكالات (<a href="https://dubai-cg.mfa.gov.tr/Mission/ShowAnnouncement/416751" target="_blank" rel="noopener">إعلان 28 فبراير 2026</a>).</li>
<li><strong>كاتب العدل في الإمارات:</strong> تُصدَّق الوكالة لدى وزارة الخارجية الإماراتية، ثم تصادق عليها البعثة التركية، ثم يصدّق كاتب عدل تركي (نوتر) على الترجمة. ففي الدول غير الأطراف في الاتفاقية تصدّق الجهة المختصة في البلد على توقيع كاتب العدل أولاً (<a href="https://karachi-cg.mfa.gov.tr/Mission/ShowInfoNote/214499" target="_blank" rel="noopener">إرشادات قنصلية تركية عن شراء العقار، 2014، بالإنجليزية</a>).</li>
</ul>
<p>إذا كنت تقيم في الإمارات بجواز دولة أخرى فاطلب تنظيم الوكالة بناءً على جوازك لا على الهوية الإماراتية. فدائرة الطابو التركية تقبل جواز السفر أو بطاقة هوية دولتك، ولا تقبل وكالة منظَّمة بناءً على بطاقة إقامة (<a href="https://www.lexpera.com.tr/resmi-gazete/metin/2015-5-sayili-kurum-genelgesi-20150811-2015-5-1" target="_blank" rel="noopener">تعميم TKGM رقم 2015/5، بالتركية</a>).</p>
<p>وقد تصبح الطريق أقصر لاحقاً. فقد وقّعت تركيا والإمارات في 19 يوليو 2023 اتفاقية للمساعدة القضائية في المسائل القانونية والتجارية تتناول أيضاً حجية الوثائق. وكانت لا تزال أمام البرلمان التركي في مايو 2025 (<a href="https://cdn.tbmm.gov.tr/KKBSPublicFile/D28/Y3/T2/DosyaKomisyonRaporunuVerdi/21edf386-bbe7-4dd1-b342-d19d049be914.pdf" target="_blank" rel="noopener">تقرير اللجنة، بالتركية</a>)، ولم نجد ما يفيد بأنها أصبحت نافذة. أما الصياغة التي تحمي أموالك فتجدها في دليلنا عن <a href="/blog/ar/power-of-attorney-turkey-property/">الوكالة لبيع وشراء عقار في تركيا</a>.</p>
HTML
        ],
    ];
    $s['qatar']['en'] = [
        [
            'id' => 'tax-in-qatar',
            'h' => 'Does Qatar tax a home in Turkey?',
            'html' => <<<'HTML'
<p>No, on the rules published today. Qatar taxes income that arises in Qatar, whoever earns it, so rent and sale gains from a home in Turkey fall outside its income tax (<a href="https://taxsummaries.pwc.com/qatar/individual/taxes-on-personal-income" target="_blank" rel="noopener">PwC, 17 September 2026</a>). Turkey does tax them, because the home is there, and that bill is normally final.</p>
<div class="li-table-wrap"><table>
<thead><tr><th>What you do</th><th>In Turkey</th><th>In Qatar</th></tr></thead>
<tbody>
<tr><td>Keep it as a holiday home</td><td data-l="In Turkey">No income tax. You pay the yearly <a href="/turkey-property-tax-calculator/">property tax</a> and the building's service charges; an expensive second home can also owe the <a href="/turkey-property-tax-calculator/#valuable-housing-tax">valuable housing tax</a>.</td><td data-l="In Qatar">No income, so no tax.</td></tr>
<tr><td>Let the home</td><td data-l="In Turkey">Rent above ₺58,000 (collected in 2026; ₺74,000 in 2027) is taxed at 15% to 40% after expenses and declared in March of the next year: see <a href="/blog/rental-income-tax-turkey-non-resident/">rental income tax for non-residents</a>. Example: ₺40,000 a month is ₺480,000 a year, and the tax on it about ₺62,200.</td><td data-l="In Qatar">Not Qatar-source income.</td></tr>
<tr><td>Sell within five years of the title deed date</td><td data-l="In Turkey">The gain above ₺190,000 a year (sales in 2027; ₺150,000 in 2026) is taxed after indexing the purchase price for inflation. A non-resident files within 15 days of the sale.</td><td data-l="In Qatar">Not Qatar-source income.</td></tr>
<tr><td>Sell after five years</td><td data-l="In Turkey">No income tax on the gain.</td><td data-l="In Qatar">Not Qatar-source income.</td></tr>
</tbody></table></div>
<p>The example uses the ₺58,000 rent exemption and the 15% lump-sum deduction from the Turkish Revenue Administration's guide for owners abroad (<a href="https://www.alomaliye.com/wp-content/uploads/2026/02/dar-mukellef-kira-gelir-rehb.pdf" target="_blank" rel="noopener">guide No. 594, February 2026, in Turkish</a>) and the 2026 brackets; it assumes one home and no other income in Turkey. The steps are set out line by line in our <a href="/buy-property-in-turkey/uae/#rent-istanbul-or-dubai">worked rent example</a>.</p>
<p>Older articles still quote the 2001 tax treaty. A new one signed on 18 December 2016 replaced it on 31 December 2018 (<a href="https://orbitax.com/news/country/article/Tax-Treaty-between-Qatar-and-T-37496" target="_blank" rel="noopener">Orbitax, quoting the Turkish Revenue Administration</a>), and it too leaves income from real estate to the country where the property is (<a href="https://cottgroup.com/en/legislation/item/turkiye-katar-cifte-vergilemeyi-onleme-anlasmasi" target="_blank" rel="noopener">CottGroup summary, 17 January 2019</a>). For a sale, see our guide to <a href="/blog/tax-on-selling-property-in-turkey-non-resident/">tax on selling property in Turkey as a non-resident</a>.</p>
HTML
        ],
        [
            'id' => 'power-of-attorney-qatar',
            'h' => 'Buying from Doha: the power of attorney and the land limits',
            'html' => <<<'HTML'
<p>Qatar is not a party to the Apostille Convention (<a href="https://www.hcch.net/en/instruments/conventions/status-table/print?cid=41" target="_blank" rel="noopener">HCCH status table</a>, checked 27 December 2026), so a power of attorney signed in Doha cannot carry an apostille. Two forms are left for the Turkish land registry.</p>
<ul>
<li><strong>Turkish Embassy in Doha:</strong> a consular deed is drawn up in Turkish and needs no translation or further certification. Ask the embassy for an appointment and for the interpreter it accepts.</li>
<li><strong>Qatari notary:</strong> the deed is certified by the competent Qatari authority, then by the Turkish embassy, and a Turkish notary certifies the translation. The land registry accepts a foreign notary's deed without an apostille only if the Turkish mission confirms the notary's signature and seal (<a href="https://www.lexpera.com.tr/resmi-gazete/metin/2015-5-sayili-kurum-genelgesi-20150811-2015-5-1" target="_blank" rel="noopener">TKGM circular 2015/5</a>).</li>
</ul>
<p>The embassy's own guidance for Qatari buyers says there is no difference between Turkish and Qatari citizens in the documents they need. It also lists the limits: up to 300,000 square metres of land in all of Turkey, a cap of 10% of the area of the district, and a building project within two years for bare land (<a href="https://doha-emb.mfa.gov.tr/Mission/ShowInfoNote/207266" target="_blank" rel="noopener">Turkish Embassy in Doha, 7 April 2014</a>). A flat in Istanbul is nowhere near these limits; a farm or a large plot can be, so read <a href="/blog/buy-land-in-istanbul/">what foreigners should check before buying land in Istanbul</a> first.</p>
<p>If you live in Qatar on another passport, use that passport for the deed, not your Qatar ID: circular 2015/5 does not accept a power of attorney based on a residence card. Our guide to a <a href="/blog/power-of-attorney-turkey-property/">power of attorney for property in Turkey</a> gives the wording and shows how to keep the money in your own account.</p>
HTML
        ],
    ];
    $s['qatar']['ar'] = [
        [
            'id' => 'tax-in-qatar',
            'h' => 'هل تفرض قطر ضريبة على منزلك في تركيا؟',
            'html' => <<<'HTML'
<p>لا، وفق القواعد المنشورة اليوم. فقطر تفرض الضريبة على الدخل الناشئ في قطر أياً كان صاحبه، ولذلك يقع إيجار منزلك في تركيا وربح بيعه خارج نطاق ضريبة الدخل القطرية (<a href="https://taxsummaries.pwc.com/qatar/individual/taxes-on-personal-income" target="_blank" rel="noopener">PwC، 17 سبتمبر 2026، بالإنجليزية</a>). أما تركيا فتفرض الضريبة لأن المنزل يقع فيها، وتكون هذه الضريبة نهائية في العادة.</p>
<div class="li-table-wrap"><table>
<thead><tr><th>ما تفعله</th><th>في تركيا</th><th>في قطر</th></tr></thead>
<tbody>
<tr><td>تحتفظ به بيتاً للعطلات</td><td data-l="في تركيا">لا ضريبة دخل. تدفع <a href="/turkey-property-tax-calculator/ar/">ضريبة العقار السنوية</a> ورسوم خدمات المبنى، وقد تُفرض <a href="/turkey-property-tax-calculator/ar/#valuable-housing-tax">ضريبة المساكن عالية القيمة</a> على منزل ثانٍ مرتفع القيمة.</td><td data-l="في قطر">لا دخل، فلا ضريبة.</td></tr>
<tr><td>تأجير المنزل</td><td data-l="في تركيا">يخضع ما يزيد على 58,000 ليرة من إيجار 2026 (74,000 ليرة لإيجار 2027) لضريبة بين 15% و40% بعد خصم المصاريف، ويُصرَّح به في مارس من السنة التالية: راجع <a href="/blog/ar/rental-income-tax-turkey-non-resident/">ضريبة دخل الإيجار لغير المقيمين</a>. مثال: 40,000 ليرة شهرياً تعني 480,000 ليرة في السنة، وضريبتها نحو 62,200 ليرة.</td><td data-l="في قطر">ليس دخلاً ناشئاً في قطر.</td></tr>
<tr><td>البيع خلال خمس سنوات من تاريخ الطابو</td><td data-l="في تركيا">تُفرض الضريبة على الربح الذي يتجاوز 190,000 ليرة في السنة (لمبيعات 2027، و150,000 ليرة لمبيعات 2026) بعد تعديل سعر الشراء حسب التضخم، ويقدّم غير المقيم الإقرار خلال 15 يوماً من البيع.</td><td data-l="في قطر">ليس دخلاً ناشئاً في قطر.</td></tr>
<tr><td>البيع بعد خمس سنوات</td><td data-l="في تركيا">لا ضريبة دخل على الربح.</td><td data-l="في قطر">ليس دخلاً ناشئاً في قطر.</td></tr>
</tbody></table></div>
<p>يعتمد المثال على إعفاء 58,000 ليرة ونسبة المصاريف المقطوعة 15% من دليل إدارة الإيرادات التركية للمالكين المقيمين في الخارج (<a href="https://www.alomaliye.com/wp-content/uploads/2026/02/dar-mukellef-kira-gelir-rehb.pdf" target="_blank" rel="noopener">الدليل رقم 594، فبراير 2026، بالتركية</a>) وعلى شرائح 2026، ويفترض منزلاً واحداً دون دخل آخر في تركيا. تجد الخطوات سطراً بسطر في <a href="/buy-property-in-turkey/uae/ar/#rent-istanbul-or-dubai">مثال حساب ضريبة الإيجار</a>.</p>
<p>ما زالت مقالات قديمة تستشهد باتفاقية 2001 الضريبية. وقد حلّت محلها في 31 ديسمبر 2018 اتفاقية جديدة وُقّعت في 18 ديسمبر 2016 (<a href="https://orbitax.com/news/country/article/Tax-Treaty-between-Qatar-and-T-37496" target="_blank" rel="noopener">Orbitax نقلاً عن إدارة الإيرادات التركية، بالإنجليزية</a>)، وهي أيضاً تترك دخل العقار للبلد الذي يقع فيه (<a href="https://cottgroup.com/en/legislation/item/turkiye-katar-cifte-vergilemeyi-onleme-anlasmasi" target="_blank" rel="noopener">ملخص CottGroup، 17 يناير 2019، بالإنجليزية</a>). وإذا كنت تنوي البيع فاقرأ دليلنا عن <a href="/blog/ar/tax-on-selling-property-in-turkey-non-resident/">ضريبة بيع العقار في تركيا لغير المقيمين</a>.</p>
HTML
        ],
        [
            'id' => 'power-of-attorney-qatar',
            'h' => 'الشراء من الدوحة: الوكالة وحدود المساحة',
            'html' => <<<'HTML'
<p>قطر ليست طرفاً في اتفاقية الأبوستيل (<a href="https://www.hcch.net/en/instruments/conventions/status-table/print?cid=41" target="_blank" rel="noopener">جدول الدول الأطراف لدى مؤتمر لاهاي</a>، رُوجع في 27 ديسمبر 2026)، فلا يمكن أن تحمل الوكالة الموقّعة في الدوحة ختم الأبوستيل. ويبقى أمامك شكلان تقبلهما دائرة الطابو التركية.</p>
<ul>
<li><strong>السفارة التركية في الدوحة:</strong> تُنظَّم الوكالة القنصلية باللغة التركية فلا تحتاج إلى ترجمة ولا إلى تصديق إضافي. اطلب من السفارة موعداً واسأل عن المترجم الذي تعتمده.</li>
<li><strong>كاتب العدل في قطر:</strong> تصدّق الجهة القطرية المختصة على الوكالة، ثم السفارة التركية، ثم يصدّق كاتب عدل تركي (نوتر) على الترجمة. ولا تقبل دائرة الطابو وكالة كاتب عدل أجنبي من دون أبوستيل إلا إذا صادقت البعثة التركية على توقيعه وختمه (<a href="https://www.lexpera.com.tr/resmi-gazete/metin/2015-5-sayili-kurum-genelgesi-20150811-2015-5-1" target="_blank" rel="noopener">تعميم TKGM رقم 2015/5، بالتركية</a>).</li>
</ul>
<p>وتقول إرشادات السفارة للمشترين القطريين إنه لا فرق بين المواطن التركي والمواطن القطري في المستندات المطلوبة. وتذكر الحدود أيضاً: 300,000 متر مربع كحد أقصى في تركيا كلها، وسقف 10% من مساحة القضاء (ilçe)، ومشروع بناء خلال سنتين للأرض الخالية (<a href="https://doha-emb.mfa.gov.tr/Mission/ShowInfoNote/207266" target="_blank" rel="noopener">السفارة التركية في الدوحة، 7 أبريل 2014، بالإنجليزية</a>). الشقة في إسطنبول بعيدة جداً عن هذه الحدود، أما المزرعة أو الأرض الكبيرة فقد تقترب منها، فاقرأ أولاً <a href="/blog/ar/buy-land-in-istanbul/">ما يجب أن يتحقق منه الأجنبي قبل شراء أرض في إسطنبول</a>.</p>
<p>إذا كنت تقيم في قطر بجواز دولة أخرى فاستخدم جوازك في الوكالة لا البطاقة الشخصية القطرية، لأن التعميم 2015/5 لا يقبل وكالة منظَّمة بناءً على بطاقة إقامة. ويقدّم دليلنا عن <a href="/blog/ar/power-of-attorney-turkey-property/">الوكالة لبيع وشراء عقار في تركيا</a> الصياغة المطلوبة وكيف يبقى الثمن في حسابك أنت.</p>
HTML
        ],
    ];
    $s['kuwait']['en'] = [
        [
            'id' => 'tax-in-kuwait',
            'h' => 'Tax on a home in Turkey when you live in Kuwait',
            'html' => <<<'HTML'
<p>Kuwait has no personal income tax (<a href="https://taxsummaries.pwc.com/kuwait" target="_blank" rel="noopener">PwC, 22 July 2026</a>), so what you owe on a home in Turkey is decided in Turkey. The Turkey–Kuwait tax agreement of 6 October 1997 says so directly: rent (Article 6) and gains on a sale (Article 13) may be taxed where the property is (<a href="https://cottgroup.com/images/ikili-anlasmalar/VERGI/kuveyt-EN.pdf" target="_blank" rel="noopener">treaty text</a>).</p>
<div class="li-table-wrap"><table>
<thead><tr><th>What you do</th><th>In Turkey</th><th>In Kuwait</th></tr></thead>
<tbody>
<tr><td>Let the home</td><td data-l="In Turkey">Rent above ₺58,000 (collected in 2026; ₺74,000 in 2027) is taxed at 15% to 40% after expenses and declared in March of the next year: see <a href="/blog/rental-income-tax-turkey-non-resident/">rental income tax for non-residents</a>. Example: ₺30,000 a month is ₺360,000 a year, and the tax on it about ₺41,800.</td><td data-l="In Kuwait">No personal income tax.</td></tr>
<tr><td>Sell within five years of the title deed date</td><td data-l="In Turkey">The gain above ₺190,000 a year (sales in 2027; ₺150,000 in 2026) is taxed after indexing the purchase price for inflation. A non-resident files within 15 days of the sale.</td><td data-l="In Kuwait">No personal income tax.</td></tr>
<tr><td>Sell after five years</td><td data-l="In Turkey">No income tax on the gain.</td><td data-l="In Kuwait">No personal income tax.</td></tr>
</tbody></table></div>
<p>The rent example follows the Turkish Revenue Administration's guide for owners who live abroad: ₺58,000 exempt, 15% lump-sum expenses, then the 2026 brackets (<a href="https://www.alomaliye.com/wp-content/uploads/2026/02/dar-mukellef-kira-gelir-rehb.pdf" target="_blank" rel="noopener">guide No. 594, February 2026, in Turkish</a>). It assumes one home and no other income in Turkey; the same sum is shown <a href="/buy-property-in-turkey/uae/#rent-istanbul-or-dubai">step by step for a larger rent</a>. If you have owned your home for more than five years, a sale is free of Turkish income tax, and the <a href="/free-property-valuation/">free valuation</a> tells you what it could sell for today.</p>
HTML
        ],
        [
            'id' => 'power-of-attorney-kuwait',
            'h' => 'Power of attorney from Kuwait: no apostille, but a 1997 agreement',
            'html' => <<<'HTML'
<p>Kuwait is not a party to the Apostille Convention (<a href="https://www.hcch.net/en/instruments/conventions/status-table/print?cid=41" target="_blank" rel="noopener">HCCH status table</a>, checked 27 December 2026). It does have an agreement on legal and judicial cooperation with Turkey, signed in Ankara on 24 March 1997, that drops legalisation between the two countries. Article 7 says a document issued in one country, or certified there by the competent authority, "shall be recognized on the territory of the other Party without further legalization" (<a href="https://diabgm.adalet.gov.tr/arsiv/adli_yardimlasma/adli_isbirligi_ceza/suclularin_iadesi_ek/ikili_anlasmalar/KUVEYT.pdf" target="_blank" rel="noopener">text at the Turkish Ministry of Justice, Official Gazette 30 May 2000</a>).</p>
<p>Do not rely on Article 7 alone. It does not name powers of attorney, and the land registry's own circular still asks for an apostille or the confirmation of a Turkish mission on a foreign notary's deed. That leaves this order:</p>
<ul>
<li><strong>Turkish Embassy in Kuwait, the safest route:</strong> the deed is drawn up in Turkish and needs no further certification. The embassy's handbook of March 2016 said there was no sworn Turkish translator in Kuwait, so ask about interpreting when you book (<a href="https://kuveyt-be.mfa.gov.tr/Content/assets/consulate/images/localCache/1/ef866f94-8d9e-4a41-8356-4b8c778374e9.pdf" target="_blank" rel="noopener">embassy handbook, in Turkish</a>).</li>
<li><strong>Kuwaiti notary with the embassy's confirmation:</strong> the form that circular 2015/5 accepts from any country (<a href="https://www.lexpera.com.tr/resmi-gazete/metin/2015-5-sayili-kurum-genelgesi-20150811-2015-5-1" target="_blank" rel="noopener">TKGM circular 2015/5</a>). A Turkish notary certifies the translation.</li>
<li><strong>Kuwaiti notary under the 1997 agreement:</strong> possible only if the land registry office that will handle the deed agrees. Send it Article 7 and ask for the answer in writing before you pay for the documents.</li>
</ul>
<p>In every case the document must be a full notarial deed with your photo sealed on it, not a certified signature. The clauses to include, and how to cancel a power of attorney later, are in our guide to a <a href="/blog/power-of-attorney-turkey-property/">power of attorney for property in Turkey</a>.</p>
HTML
        ],
    ];
    $s['kuwait']['ar'] = [
        [
            'id' => 'tax-in-kuwait',
            'h' => 'الضريبة على منزلك في تركيا وأنت مقيم في الكويت',
            'html' => <<<'HTML'
<p>لا توجد في الكويت ضريبة على دخل الأفراد (<a href="https://taxsummaries.pwc.com/kuwait" target="_blank" rel="noopener">PwC، 22 يوليو 2026، بالإنجليزية</a>)، ولذلك يتحدد ما تدفعه عن منزلك في تركيا وفق القانون التركي وحده. وهذا ما تنص عليه الاتفاقية الضريبية بين تركيا والكويت المؤرخة 6 أكتوبر 1997: يجوز فرض الضريبة على الإيجار (المادة 6) وعلى ربح البيع (المادة 13) في البلد الذي يقع فيه العقار (<a href="https://cottgroup.com/images/ikili-anlasmalar/VERGI/kuveyt-EN.pdf" target="_blank" rel="noopener">نص الاتفاقية بالإنجليزية</a>).</p>
<div class="li-table-wrap"><table>
<thead><tr><th>ما تفعله</th><th>في تركيا</th><th>في الكويت</th></tr></thead>
<tbody>
<tr><td>تأجير المنزل</td><td data-l="في تركيا">يخضع ما يزيد على 58,000 ليرة من إيجار 2026 (74,000 ليرة لإيجار 2027) لضريبة بين 15% و40% بعد خصم المصاريف، ويُصرَّح به في مارس من السنة التالية: راجع <a href="/blog/ar/rental-income-tax-turkey-non-resident/">ضريبة دخل الإيجار لغير المقيمين</a>. مثال: 30,000 ليرة شهرياً تعني 360,000 ليرة في السنة، وضريبتها نحو 41,800 ليرة.</td><td data-l="في الكويت">لا ضريبة على دخل الأفراد.</td></tr>
<tr><td>البيع خلال خمس سنوات من تاريخ الطابو</td><td data-l="في تركيا">تُفرض الضريبة على الربح الذي يتجاوز 190,000 ليرة في السنة (لمبيعات 2027، و150,000 ليرة لمبيعات 2026) بعد تعديل سعر الشراء حسب التضخم، ويقدّم غير المقيم الإقرار خلال 15 يوماً من البيع.</td><td data-l="في الكويت">لا ضريبة على دخل الأفراد.</td></tr>
<tr><td>البيع بعد خمس سنوات</td><td data-l="في تركيا">لا ضريبة دخل على الربح.</td><td data-l="في الكويت">لا ضريبة على دخل الأفراد.</td></tr>
</tbody></table></div>
<p>يتبع مثال الإيجار دليل إدارة الإيرادات التركية للمالكين المقيمين في الخارج: إعفاء 58,000 ليرة، ثم مصاريف مقطوعة بنسبة 15%، ثم شرائح 2026 (<a href="https://www.alomaliye.com/wp-content/uploads/2026/02/dar-mukellef-kira-gelir-rehb.pdf" target="_blank" rel="noopener">الدليل رقم 594، فبراير 2026، بالتركية</a>). وهو يفترض منزلاً واحداً دون دخل آخر في تركيا، وتجد الحساب نفسه <a href="/buy-property-in-turkey/uae/ar/#rent-istanbul-or-dubai">خطوة بخطوة لإيجار أعلى</a>. وإذا مضت على تملّكك أكثر من خمس سنوات كان البيع معفى من ضريبة الدخل التركية، ويخبرك <a href="/free-property-valuation/ar/">التقييم المجاني</a> بالسعر الذي يمكن أن تبيع به اليوم.</p>
HTML
        ],
        [
            'id' => 'power-of-attorney-kuwait',
            'h' => 'الوكالة من الكويت: لا أبوستيل، لكن توجد اتفاقية منذ 1997',
            'html' => <<<'HTML'
<p>الكويت ليست طرفاً في اتفاقية الأبوستيل (<a href="https://www.hcch.net/en/instruments/conventions/status-table/print?cid=41" target="_blank" rel="noopener">جدول الدول الأطراف لدى مؤتمر لاهاي</a>، رُوجع في 27 ديسمبر 2026). لكن بينها وبين تركيا اتفاقية للتعاون القانوني والقضائي وُقّعت في أنقرة في 24 مارس 1997 وتُسقط شرط التصديق بين البلدين. فالمادة 7 تنص على أن الوثيقة الصادرة في أحد البلدين، أو المصدَّقة فيه من جهة مختصة، يُعترف بها في البلد الآخر دون أي تصديق إضافي (<a href="https://diabgm.adalet.gov.tr/arsiv/adli_yardimlasma/adli_isbirligi_ceza/suclularin_iadesi_ek/ikili_anlasmalar/KUVEYT.pdf" target="_blank" rel="noopener">النص لدى وزارة العدل التركية، الجريدة الرسمية 30 مايو 2000</a>).</p>
<p>لا تعتمد على المادة 7 وحدها. فهي لا تذكر الوكالات بالاسم، وما زال تعميم الطابو يطلب في وكالة كاتب العدل الأجنبي ختم الأبوستيل أو مصادقة البعثة التركية. ولذلك نرتّب الطرق على النحو الآتي:</p>
<ul>
<li><strong>السفارة التركية في الكويت، وهي الطريقة الأكثر أماناً:</strong> تُنظَّم الوكالة باللغة التركية ولا تحتاج إلى تصديق إضافي. وقد ذكر دليل السفارة الصادر في مارس 2016 أنه لا يوجد في الكويت مترجم محلّف إلى التركية، فاسأل عن الترجمة عند حجز الموعد (<a href="https://kuveyt-be.mfa.gov.tr/Content/assets/consulate/images/localCache/1/ef866f94-8d9e-4a41-8356-4b8c778374e9.pdf" target="_blank" rel="noopener">دليل السفارة، بالتركية</a>).</li>
<li><strong>كاتب العدل في الكويت مع مصادقة السفارة:</strong> وهو الشكل الذي يقبله التعميم 2015/5 من أي بلد (<a href="https://www.lexpera.com.tr/resmi-gazete/metin/2015-5-sayili-kurum-genelgesi-20150811-2015-5-1" target="_blank" rel="noopener">تعميم TKGM رقم 2015/5، بالتركية</a>)، ثم يصدّق كاتب عدل تركي (نوتر) على الترجمة.</li>
<li><strong>كاتب العدل في الكويت استناداً إلى اتفاقية 1997:</strong> لا يصلح هذا الطريق إلا إذا وافقت دائرة الطابو التي ستُجري المعاملة. أرسل إليها نص المادة 7 واطلب الجواب كتابةً قبل أن تدفع رسوم الأوراق.</li>
</ul>
<p>وفي كل الأحوال يجب أن تكون الوكالة سنداً منظَّماً بالكامل لدى كاتب العدل وعليها صورتك مختومة، لا مجرد تصديق على التوقيع. البنود المطلوبة وكيفية عزل الوكيل لاحقاً في دليلنا عن <a href="/blog/ar/power-of-attorney-turkey-property/">الوكالة لبيع وشراء عقار في تركيا</a>.</p>
HTML
        ],
    ];
    return $s[$slug][$lang] ?? [];
}

/** Blog guides linked from a country page: the country's own guide first (if any), then the general guides. */
function lc_guides($slug, $lang) {
    $own = [
        'iraq' => [
            'en' => ['/blog/iraqis-buying-property-in-turkey-2026/', 'Our full guide for Iraqi buyers: visas, dual nationality, moving money from Iraq and the right route'],
            'ar' => ['/blog/ar/iraqis-buying-property-in-turkey-2026/', 'دليلنا الكامل للمشترين العراقيين: التأشيرة والجنسية المزدوجة وتحويل الأموال من العراق والمسار المناسب'],
        ],
        'saudi-arabia' => [
            'en' => ['/blog/saudis-buying-property-in-istanbul/', 'Our full guide for Saudi buyers: summer homes, 90-day visits, residence and the nationality question'],
            'ar' => ['/blog/ar/saudis-buying-property-in-istanbul/', 'دليلنا الكامل للمشترين السعوديين: بيت الصيف و90 يوماً دون تأشيرة والإقامة وسؤال الجنسية'],
        ],
    ];
    $list = isset($own[$slug][$lang]) ? [$own[$slug][$lang]] : [];
    return array_merge($list, lc_t($lang)['guides'] ?? []);
}

function lc_field($c, $lang, $key) {
    return $c[$lang][$key] ?? $c['en'][$key] ?? '';
}

function lc_form_html($lang, $countryName, $url) {
    $t = lc_t($lang);
    $g = li_t($lang);
    $h = function ($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); };
    $o = '<form class="li-lead-form lc-form" method="post" action="/mail.php" novalidate data-ok="' . $h($g['f_ok']) . '" data-err="' . $h($g['f_err']) . '" data-need="' . $h($g['f_need']) . '" data-sending="' . $h($g['f_sending']) . '">';
    $o .= '<input type="hidden" name="source" value="' . $h($url) . '"><input type="hidden" name="lang" value="' . $lang . '">';
    $o .= '<div class="li-hp" aria-hidden="true"><input type="text" name="website" tabindex="-1" autocomplete="off"></div>';
    $o .= '<div class="lv-f"><input type="text" name="name" autocomplete="name" placeholder="' . $h($g['f_name']) . '" aria-label="' . $h($g['f_name']) . '"></div>';
    $o .= '<div class="lv-two"><div class="lv-f"><input type="tel" name="phone" dir="ltr" autocomplete="tel" placeholder="' . $h($g['f_phone']) . '" aria-label="' . $h($g['f_phone']) . '"></div>';
    $o .= '<div class="lv-f"><input type="email" name="email" dir="ltr" autocomplete="email" placeholder="' . $h($g['f_email']) . '" aria-label="' . $h($g['f_email']) . '"></div></div>';
    if ($countryName === null) {
        $o .= '<div class="lv-f"><input type="text" name="p_country" placeholder="' . $h($t['f_country']) . '" aria-label="' . $h($t['f_country']) . '"></div>';
    } else {
        $o .= '<input type="hidden" name="p_country" value="' . $h($countryName) . '">';
    }
    $o .= '<div class="lv-two"><div class="lv-f"><select name="interest" aria-label="' . $h($g['f_interest']) . '">';
    foreach ($t['interests'] as $v => $label) $o .= '<option value="' . $h($v) . '">' . $h($label) . '</option>';
    $o .= '</select></div><div class="lv-f"><select name="budget" aria-label="' . $h($g['f_budget']) . '"><option value="">' . $h($g['f_budget']) . '</option>';
    foreach ($g['budgets'] as $b) $o .= '<option>' . $h($b) . '</option>';
    $o .= '</select></div></div>';
    $o .= '<div class="lv-f"><textarea name="message" rows="3" placeholder="' . $h($g['f_message']) . '" aria-label="' . $h($g['f_message']) . '"></textarea></div>';
    $o .= '<button type="submit" class="li-submit">' . $h($g['f_submit']) . '</button><p class="li-status" role="status" aria-live="polite"></p><p class="li-privacy">' . $h($g['f_privacy']) . '</p></form>';
    return $o;
}

function lc_badge($code) {
    return '<span class="lc-code">' . htmlspecialchars($code) . '</span>';
}

function build_country_page_html($slug, $lang) {
    $all = lc_countries();
    $c = $all[$slug];
    $t = lc_t($lang);
    $h = function ($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); };
    $name = lc_field($c, $lang, 'name');
    $from = lc_field($c, $lang, 'from');
    $url = lc_url($slug, $lang);
    $alternates = [];
    foreach ($c['langs'] as $l) $alternates[$l] = lc_url($slug, $l);
    $title = sprintf($t['title'], $lang === 'en' ? ucfirst($from) : $from);
    // A page may keep its own check date (e.g. a page held unchanged while its search results are watched).
    $upd = $c[$lang]['updated_label'] ?? $t['updated_label'];
    // Each page has its own description ('meta'); the template is only a fallback, so no two pages share one.
    $desc = $c[$lang]['meta'] ?? sprintf($t['desc'], $from, $upd);
    $faq = lc_field($c, $lang, 'faq');
    $sources = $c[$lang]['sources'] ?? $c['en']['sources'] ?? [];
    if (!empty($c['stay']) && !in_array($lang, $c['stay_skip'] ?? [], true)) {
        $sf = $t['stay_faq'][$c['stay']];
        $faq[] = [sprintf($sf[0], $from), $sf[1]];
        $sources = array_merge($sources, lc_t('en')['stay_sources']);
    }
    $wa = 'https://wa.me/' . WHATSAPP_NUMBER . '?text=' . rawurlencode(sprintf($t['wa_text'], $from));

    $faqSchema = [];
    foreach ($faq as $f) $faqSchema[] = ['@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]]];
    $schema = ['@context' => 'https://schema.org', '@graph' => [
        ['@type' => 'Service', 'name' => $title, 'serviceType' => 'Real estate consultancy for international buyers', 'url' => $url, 'inLanguage' => $lang,
         'areaServed' => ['@type' => 'Country', 'name' => $c['en']['name'] === 'the UAE' ? 'United Arab Emirates' : ($c['en']['name'] === 'the UK' ? 'United Kingdom' : $c['en']['name'])],
         'provider' => ['@type' => 'RealEstateAgent', 'name' => 'Land Istanbul', 'url' => SITE_URL . '/', 'telephone' => '+905468916349', 'email' => 'info@landistanbul.com', 'parentOrganization' => ['@type' => 'Organization', 'name' => 'Math Investment', 'alternateName' => 'Mat Yatırım', 'taxID' => '0850564655'], 'address' => ['@type' => 'PostalAddress', 'streetAddress' => 'Kavaklı, Olimpiyat Cd. No:58', 'addressLocality' => 'Beylikdüzü', 'addressRegion' => 'İstanbul', 'postalCode' => '34520', 'addressCountry' => 'TR']]],
        ['@type' => 'FAQPage', 'mainEntity' => $faqSchema],
        li_crumbs_ld($crumbs = [['Land Istanbul', '/'], [$t['crumb'], lc_url('', $lang === 'ar' ? 'ar' : 'en')], [sprintf($t['h1'], $from), $url]]),
    ]];

    $o = page_head($title . ' | Land Istanbul', $desc, $url, SITE_URL . '/og-image.png', ['lang' => $lang, 'alternates' => count($alternates) > 1 ? $alternates : [], 'type' => 'website']);
    $o .= '<script type="application/ld+json">' . json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>';
    $o .= '<main class="lv lc"><section class="lv-hero"><div class="lv-wrap lv-hero-grid"><div class="lv-intro">';
    if (count($alternates) > 1) {
        $o .= '<div class="li-lang-switch">';
        foreach ($alternates as $l => $u) {
            $nm = li_t($l)['lang_name'];
            $o .= $l === $lang ? '<span class="is-current">' . $h($nm) . '</span>' : '<a href="' . $h(str_replace(SITE_URL, '', $u)) . '" hreflang="' . $l . '">' . $h($nm) . '</a>';
        }
        $o .= '</div>';
    }
    $o .= li_crumbs_html($crumbs, $lang);
    $o .= '<span class="lv-tag">' . lc_badge($c['code']) . ' ' . $h(sprintf($t['tag'], $from)) . '</span>';
    $o .= '<h1>' . $h(sprintf($t['h1'], $from)) . '</h1>';
    $o .= '<p class="lv-lead">' . $h(sprintf($t['lead'], $from, $upd)) . '</p>';
    $o .= '<div class="lc-glance"><h2>' . $h(sprintf($t['glance'], $from)) . '</h2><dl>';
    foreach (['visa', 'buy', 'dual', 'routes', 'money'] as $k) {
        $val = $k === 'routes' ? $t['routes'] : lc_field($c, $lang, $k);
        $o .= '<div class="lc-row lc-' . $k . '"><dt>' . $h($t['rows'][$k]) . '</dt><dd>' . $h($val) . '</dd></div>';
    }
    $o .= '</dl></div></div>';
    $o .= '<div class="lv-card" id="get-offer"><h2>' . $h($t['form_h']) . '</h2><p class="lc-form-p">' . $h($t['form_p']) . '</p>' . lc_form_html($lang, $c['en']['name'], $url);
    $o .= '<a class="lv-wa" href="' . $h($wa) . '" target="_blank" rel="noopener" data-track="whatsapp">WhatsApp</a></div>';
    $o .= '</div></section>';

    $o .= '<section class="lv-band"><div class="lv-wrap"><h2>' . $h($t['fit_h']) . '</h2><div class="lc-fit">';
    foreach (lc_field($c, $lang, 'fit') as $i => $p) $o .= '<p' . ($i === 0 ? ' class="lc-first"' : '') . '>' . $h($p) . '</p>';
    $o .= '</div>';
    $o .= '<div class="pt-rel lc-guides"><h3>' . $h($t['guides_h']) . '</h3><ul>';
    foreach (lc_guides($slug, $lang) as $g) $o .= '<li><a href="' . $h($g[0]) . '">' . $h($g[1]) . '</a></li>';
    $o .= '</ul></div></div></section>';

    // Country-specific sections (tax at home, payments, power of attorney): own HTML from lc_country_sections(), not escaped.
    $sections = lc_country_sections($slug, $lang);
    if ($sections) {
        $o .= '<section class="lv-band lv-alt lc-sec"><div class="lv-wrap">';
        foreach ($sections as $sec) $o .= '<h2 id="' . $h($sec['id']) . '">' . $h($sec['h']) . '</h2>' . $sec['html'];
        $o .= '</div></section>';
    }

    $o .= '<section class="lv-band lv-dark"><div class="lv-wrap"><h2>' . $h($t['steps_h']) . '</h2><ol class="lv-how">';
    foreach ($t['steps'] as $s) {
        // Optional link to the full guide. The Saudi AR page is on watch until 8 Jan 2027 (seo/roadmap.md): drop that exception afterwards.
        $more = isset($s[2]) && !($slug === 'saudi-arabia' && $lang === 'ar') ? ' <a class="lc-step-link" href="' . $h($s[2][0]) . '">' . $h($s[2][1]) . '</a>.' : '';
        $o .= '<li><h3>' . $h($s[0]) . '</h3><p>' . $h($s[1]) . $more . '</p></li>';
    }
    $o .= '</ol></div></section>';

    $links = ['elig' => '/turkish-citizenship-eligibility/' . lc_sfx($lang), 'val' => '/free-property-valuation/' . lc_sfx($lang), 'tax' => '/tax-calculator/' . lc_sfx($lang)];
    $o .= '<section class="lv-band lv-alt"><div class="lv-wrap"><h2>' . $h($t['tools_h']) . '</h2><div class="lc-tools">';
    foreach ($t['tools'] as $tool) $o .= '<a class="lc-tool" href="' . $links[$tool[2]] . '"><b>' . $h($tool[0]) . '</b><span>' . $h($tool[1]) . '</span></a>';
    $o .= '</div></div></section>';

    $o .= '<section class="lv-band"><div class="lv-wrap"><h2>' . $h(sprintf($t['faq_h'], $from)) . '</h2><div class="li-faq">';
    foreach ($faq as $f) $o .= '<details><summary>' . $h($f[0]) . '</summary><p>' . $h($f[1]) . '</p></details>';
    $o .= '</div>';
    if ($sources) {
        $o .= '<div class="lc-sources"><h3>' . $h(sprintf($t['sources_h'], $upd)) . '</h3><ul>';
        foreach ($sources as $s) $o .= '<li><a href="' . $h($s[1]) . '" target="_blank" rel="noopener nofollow">' . $h($s[0]) . '</a></li>';
        $o .= '</ul></div>';
    }
    $o .= '<p class="lc-disc">' . $h($t['disclaimer']) . '</p></div></section>';
    // Links to the other country guides in this language (Germany and UK pages had a single incoming link: the hub).
    $others = '';
    foreach ($all as $os => $oc) {
        if ($os === $slug || ($lang === 'ar' && !in_array('ar', $oc['langs'], true))) continue;
        $others .= '<a class="lc-card" href="' . $h(str_replace(SITE_URL, '', lc_url($os, $lang))) . '">' . lc_badge($oc['code']) . '<b>' . $h(sprintf($t['h1'], lc_field($oc, $lang, 'from'))) . '</b></a>';
    }
    if ($others !== '') {
        $oh = ['en' => 'Guides for buyers from other countries', 'ar' => 'أدلة للمشترين من دول أخرى'][$lang] ?? 'Guides for buyers from other countries';
        $o .= '<section class="lv-band"><div class="lv-wrap"><h2>' . $h($oh) . '</h2><div class="lc-grid">' . $others . '</div></div></section>';
    }
    $o .= '<section class="lv-cta"><h2>' . $h($t['form_h']) . '</h2><p>' . $h($t['form_p']) . '</p><a class="lv-cta-btn" href="#get-offer">' . $h(li_t($lang)['f_submit']) . '</a></section>';
    $o .= '</main>' . page_footer();
    return $o;
}

function build_country_hub_html($lang) {
    $t = lc_t($lang);
    $h = function ($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); };
    $url = lc_url('', $lang);
    $countries = lc_countries();
    $list = [];
    foreach ($countries as $slug => $c) {
        if ($lang === 'ar' && !in_array('ar', $c['langs'], true)) continue;
        $list[$slug] = $c;
    }
    $items = [];
    $i = 1;
    foreach ($list as $slug => $c) $items[] = ['@type' => 'ListItem', 'position' => $i++, 'url' => lc_url($slug, $lang), 'name' => sprintf($t['h1'], lc_field($c, $lang, 'from'))];
    $schema = ['@context' => 'https://schema.org', '@graph' => [
        ['@type' => 'CollectionPage', 'name' => $t['hub_title'], 'url' => $url, 'inLanguage' => $lang, 'description' => $t['hub_desc']],
        ['@type' => 'ItemList', 'itemListElement' => $items],
        li_crumbs_ld($crumbs = [['Land Istanbul', '/'], [$t['crumb'], $url]]),
    ]];
    $o = page_head($t['hub_title'] . ' | Land Istanbul', $t['hub_desc'], $url, SITE_URL . '/og-image.png', ['lang' => $lang, 'alternates' => ['en' => lc_url('', 'en'), 'ar' => lc_url('', 'ar')], 'type' => 'website']);
    $o .= '<script type="application/ld+json">' . json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>';
    $o .= '<main class="lv lc"><section class="lv-hero lc-hub-hero"><div class="lv-wrap">' . li_crumbs_html($crumbs, $lang) . '<div class="li-lang-switch">';
    foreach (['en', 'ar'] as $l) {
        $nm = li_t($l)['lang_name'];
        $o .= $l === $lang ? '<span class="is-current">' . $h($nm) . '</span>' : '<a href="' . $h(str_replace(SITE_URL, '', lc_url('', $l))) . '" hreflang="' . $l . '">' . $h($nm) . '</a>';
    }
    $o .= '</div><span class="lv-tag">' . $h($t['hub_tag']) . '</span><h1>' . $h($t['hub_h1']) . '</h1><p class="lv-lead">' . $h($t['hub_lead']) . '</p>';
    $o .= '<div class="lc-grid">';
    foreach ($list as $slug => $c) {
        $o .= '<a class="lc-card" href="' . $h(str_replace(SITE_URL, '', lc_url($slug, $lang))) . '">' . lc_badge($c['code']) . '<b>' . $h($c[$lang]['title_name'] ?? $c[$lang]['name'] ?? $c['en']['name']) . '</b>';
        $o .= '<p>' . $h(lc_field($c, $lang, 'dual')) . '</p><em>' . $h($t['read']) . '</em></a>';
    }
    $o .= '</div></div></section>';
    $o .= '<section class="lv-band lv-alt"><div class="lv-wrap lc-other"><div><h2>' . $h($t['hub_other_h']) . '</h2><p class="lv-p">' . $h($t['hub_other_p']) . '</p><p class="lv-p">' . $h($t['hub_nat'][2]) . ' <a href="' . $h($t['hub_nat'][0]) . '">' . $h($t['hub_nat'][1]) . '</a></p></div>';
    $o .= '<div class="lv-card" id="get-offer">' . lc_form_html($lang, null, $url) . '</div></div></section>';
    $o .= '</main>' . page_footer();
    return $o;
}

function lc_all_urls() {
    $urls = [lc_url('', 'en'), lc_url('', 'ar')];
    foreach (lc_countries() as $slug => $c) foreach ($c['langs'] as $l) $urls[] = lc_url($slug, $l);
    return $urls;
}

function write_country_pages() {
    $base = SITE_ROOT . '/buy-property-in-turkey';
    foreach (['en', 'ar'] as $lang) {
        $dir = $base . ($lang === 'en' ? '' : '/ar');
        if (!is_dir($dir)) mkdir($dir, 0755, true);
        file_put_contents($dir . '/index.html', build_country_hub_html($lang));
    }
    foreach (lc_countries() as $slug => $c) {
        foreach ($c['langs'] as $lang) {
            $dir = $base . '/' . $slug . ($lang === 'en' ? '' : '/' . $lang);
            if (!is_dir($dir)) mkdir($dir, 0755, true);
            file_put_contents($dir . '/index.html', build_country_page_html($slug, $lang));
        }
    }
}
