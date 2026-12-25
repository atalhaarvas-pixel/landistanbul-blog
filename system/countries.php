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
            ['Tax number and bank account', 'You need a Turkish tax number and a Turkish bank account. Both can be arranged with a power of attorney.'],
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
            ['الرقم الضريبي والحساب البنكي', 'تحتاج إلى رقم ضريبي تركي وحساب في بنك تركي، ويمكن ترتيبهما بوكالة.'],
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
                'meta' => 'Buying property in Turkey from Pakistan in 2026: visa and e-Visa rules, property rights, the dual-nationality question, residence first and money transfers.',
                'visa' => 'A visa is required. A single-entry e-Visa for up to 30 days is available if you hold a valid US, UK, Ireland or Schengen visa or residence permit; otherwise apply for a sticker visa at a Turkish mission.',
                'buy' => 'Yes. Pakistani citizens can buy homes, commercial units and land, within the limits that apply to all foreigners (no military or security zones, area caps per person and per district).',
                'dual' => 'Pakistan allows dual nationality only with the countries on its official list (22 in Pakistani press reports of April 2025). Türkiye is not on it: the same reports said work on an arrangement with Türkiye had only begun, and we found no announced agreement when we checked on 13 December 2026. Check with the Directorate General of Immigration & Passports before applying for Turkish citizenship.',
                'money' => 'Residents of Pakistan must follow State Bank of Pakistan foreign-exchange rules for sending money abroad, so speak to your bank first. Overseas Pakistanis usually pay from accounts abroad.',
                'fit' => [
                    'For many Pakistani families the first question is not the property but the passport: until Türkiye is added to Pakistan\'s dual-nationality list, taking Turkish citizenship may mean giving up Pakistani nationality. We check this with you before anything else.',
                    'Because of that, many buyers start with residence: a home worth at least $200,000 gives a residence permit for the family, and since 18 November 2026 a $150,000 investment in Turkish deposits, bonds or funds gives a 3-year investor permit.',
                    'Families who are ready for citizenship use the $400,000 property route, which covers the spouse and children under 18 in one file.',
                ],
                'faq' => [
                    ['Can Pakistani nationals get Turkish citizenship by investment?', 'Yes. The $400,000 property route is open to Pakistani nationals. The open question is on the Pakistani side: Türkiye is not yet on Pakistan\'s dual-nationality list, so confirm with the Directorate General of Immigration & Passports whether you would need to give up Pakistani nationality.'],
                    ['Do I have to travel to Turkey to buy?', 'No. You can view properties by video and sign a power of attorney at a Turkish consulate or before a notary, so that a lawyer completes the tax number, bank account and title deed for you.'],
                    ['Can I get a residence permit if I buy a home?', 'Yes, if the home is worth at least $200,000 at purchase, is residential and you use it as your home. The permit is issued for up to two years at a time and renewed while the conditions are met.'],
                    ['How do I enter Turkey to view properties?', 'With a Turkish visa. If you hold a valid US, UK, Ireland or Schengen visa or residence permit, you can apply online for a conditional e-Visa; otherwise apply at a Turkish mission.'],
                ],
                'sources' => [
                    ['Gulf News (26 April 2025): Pakistan expands dual nationality to 22 countries; work begun on Türkiye', 'https://gulfnews.com/world/asia/pakistan/new-citizenship-law-pakistan-expands-dual-nationality-to-22-additional-countries-1.500107051'],
                    ['Express Tribune (25 April 2025): Citizenship (Amendment) Bill 2024 approved in committee; 22 countries, draft proposal on Türkiye under review', 'https://tribune.com.pk/story/2542032/new-law-lets-pakistanis-hold-dual-nationality-with-22-countries'],
                    ['DGIP Pakistan: Dual nationality', 'https://dgip.gov.pk/immigration/dual_nationality.php'],
                    ['Turkish Ministry of Foreign Affairs: Visa information for foreigners (Pakistan: ordinary passports need a visa; one-month single-entry e-Visa with a valid Schengen, US, UK or Ireland visa or residence permit; read 13 December 2026)', 'https://www.mfa.gov.tr/visa-information-for-foreigners.en.mfa?level=1'],
                    ['My Turkey Adventure: Turkey visa for Pakistani citizens 2026', 'https://myturkeyadventure.com/s/turkey-visa-for-pakistan'],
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
                'meta' => 'Buying property in Turkey from the UAE in 2026: 90 visa-free days, property rights, what UAE law says on a second nationality, residence and money transfers.',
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
                ],
                'sources' => [
                    ['Gulf News: Turkey offers visa-free entry for UAE, Saudi and 4 other countries', 'https://gulfnews.com/world/europe/turkey-offers-visa-free-entry-for-uae-saudi-and-citizens-of-4-other-countries-to-boost-tourism-1.100094817'],
                    ['UAE Government portal (u.ae): Emirati nationality, the 2021 amendment letting nominated investors and professionals keep their original nationality (updated 29 October 2026)', 'https://u.ae/en/information-and-services/Passport-and-travel/The-UAE-Passport/Emirati-nationality'],
                    ['UAE Ministry of Justice: Federal Law No. 17 of 1972 on Nationality and Passports, Article 15 (loss of nationality on willingly acquiring a foreign one)', 'https://elaws.moj.gov.ae/UAE-MOJ_LC-En/00_NATIONALITY/UAE-LC-En_1972-11-18_00017_Kait.html?val=EL1'],
                ],
            ],
            'ar' => [
                'name' => 'الإمارات', 'from' => 'الإمارات', 'buyers' => 'الإمارات',
                'meta' => 'شراء عقار في تركيا من الإمارات 2026: 90 يوماً دون تأشيرة، وحق التملك، وموقف القانون الإماراتي من الجنسية الثانية، وخيارات الإقامة، وتحويل الأموال.',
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
                ],
            ],
        ],
        'qatar' => [
            'code' => 'QA', 'langs' => ['en', 'ar'], 'stay' => 'free',
            'en' => [
                'name' => 'Qatar', 'from' => 'Qatar', 'buyers' => 'Qatar',
                'meta' => 'Buying property in Turkey from Qatar in 2026: visa-free stays, property rights, Qatar\'s dual-nationality ban, residence options and bank transfers explained.',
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
                ],
                'sources' => [
                    ['Turkish Ministry of Foreign Affairs: Visa information for foreigners (Qatar: ordinary passports visa-free up to 90 days within six months from the first entry; read 13 December 2026)', 'https://www.mfa.gov.tr/visa-information-for-foreigners.en.mfa?level=1'],
                    ['Shafaq News: Turkey visa waivers; Qatar (2016) and Kuwait (2017) already exempt', 'https://shafaq.com/en/World/Ignoring-Iraq-Turkey-issues-visa-waivers-to-six-states-including-US-KSA'],
                    ['Qatar: Law No. 38 of 2005 on the Acquisition of Qatari Nationality, Articles 11 and 18 (Refworld, UNHCR legal database)', 'https://www.refworld.org/legal/legislation/natlegbod/2005/101711'],
                ],
            ],
            'ar' => [
                'name' => 'قطر', 'from' => 'قطر', 'buyers' => 'قطر',
                'meta' => 'شراء عقار في تركيا من قطر 2026: الدخول دون تأشيرة، وحق التملك، وحظر الجنسية المزدوجة في القانون القطري، وخيارات الإقامة، وتحويل الأموال عبر البنوك.',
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
                ],
            ],
        ],
        'kuwait' => [
            'code' => 'KW', 'langs' => ['en', 'ar'], 'stay' => 'free',
            'en' => [
                'name' => 'Kuwait', 'from' => 'Kuwait', 'buyers' => 'Kuwait',
                'meta' => 'Buying property in Turkey from Kuwait in 2026: 90 visa-free days, property rights, Kuwait\'s 2026 nationality decree, residence options and money transfers.',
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
                ],
                'sources' => [
                    ['Turkish Ministry of Foreign Affairs: Visa information for foreigners (Kuwait: ordinary passports visa-free up to 90 days within the last 180 days; read 13 December 2026)', 'https://www.mfa.gov.tr/visa-information-for-foreigners.en.mfa?level=1'],
                    ['Shafaq News: Qatar (2016) and Kuwait (2017) visa exemptions', 'https://shafaq.com/en/World/Ignoring-Iraq-Turkey-issues-visa-waivers-to-six-states-including-US-KSA'],
                    ['Gulf News (13 April 2026): Decree-Law No. 52 of 2026 published in Kuwait Al-Youm; nationality may be lost on voluntary acquisition of a foreign citizenship', 'https://gulfnews.com/world/gulf/kuwait/kuwait-issues-major-amendments-to-citizenship-law-under-new-decree-1.500504946'],
                    ['KPMG Flash Alert 2026-111 (23 April 2026): Kuwait Decree-Law No. 52 of 2026, naturalised citizens must renounce other nationalities within three months', 'https://kpmg.com/xx/en/our-insights/gms-flash-alert/2026/flash-alert-2026-111.html'],
                ],
            ],
            'ar' => [
                'name' => 'الكويت', 'from' => 'الكويت', 'buyers' => 'الكويت',
                'meta' => 'شراء عقار في تركيا من الكويت 2026: 90 يوماً دون تأشيرة، وحق التملك، ومرسوم الجنسية الكويتي لعام 2026، وخيارات الإقامة، وتحويل الأموال عبر البنوك.',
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
                ],
            ],
        ],
        'iraq' => [
            'code' => 'IQ', 'langs' => ['en', 'ar'], 'stay' => 'visa',
            'en' => [
                'name' => 'Iraq', 'from' => 'Iraq', 'buyers' => 'Iraq',
                'meta' => 'Buying property in Turkey from Iraq in 2026: visa rules by age, keeping Iraqi nationality, residence or citizenship by investment and paying with a DAB.',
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
                ],
                'sources' => [
                    ['Turkish Ministry of Foreign Affairs: Visa information for foreigners (Iraq: under 15 and over 50 visa-free; e-Visa conditions)', 'https://www.mfa.gov.tr/visa-information-for-foreigners.en.mfa?level=1'],
                    ['Shafaq News: Iraqis remain subject to visa procedures; top Arab visitors to Turkey', 'https://shafaq.com/en/World/Ignoring-Iraq-Turkey-issues-visa-waivers-to-six-states-including-US-KSA'],
                    ['Constitution of the Republic of Iraq 2005, Article 18 (UN Women)', 'https://constitutions.unwomen.org/en/countries/asia/iraq'],
                    ['Constitute Project: Constitution of Iraq 2005, Article 18 Fourth ("An Iraqi may have multiple citizenships"; senior, security or sovereign positions excepted)', 'https://www.constituteproject.org/constitution/Iraq_2005'],
                ],
            ],
            'ar' => [
                'name' => 'العراق', 'from' => 'العراق', 'buyers' => 'العراق',
                'meta' => 'شراء عقار في تركيا من العراق 2026: التأشيرة حسب العمر، والاحتفاظ بالجنسية العراقية، والإقامة أو الجنسية التركية بالاستثمار، والدفع عبر البنك بشهادة DAB.',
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
 * Checked on 25 December 2026. Never copy a section to another country with the name swapped: every rule needs its own source.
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
<tr><td>Let the home</td><td data-l="In Turkey">The rent is declared in Turkey.</td><td data-l="In Germany">Exempt, but it can raise the rate on your other income. The exception for rent from EU and EEA countries does not cover Turkey. You enter it in <em>Anlage AUS</em> (<a href="https://www.lohnsteuer-kompakt.de/fag/2024/2841/was_gilt_fuer_vermietungseinkuenfte_aus_dem_ausland" target="_blank" rel="noopener">Lohnsteuer kompakt</a>; <a href="https://taxout.ag/auslandsimmobilie-deutsche-steuer" target="_blank" rel="noopener">taxout on Turkey, 10 September 2026</a>).</td></tr>
<tr><td>Sell within five years of the title deed date</td><td data-l="In Turkey">The gain above ₺150,000 a year (2026) is taxed after indexing the purchase price for inflation. A non-resident files within 15 days of the sale.</td><td data-l="In Germany">Exempt. A sale within ten years of buying falls under <a href="https://www.gesetze-im-internet.de/estg/__23.html" target="_blank" rel="noopener">§ 23 EStG</a>, so the gain can raise your rate, unless you used the home only to live in it yourself.</td></tr>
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
<tr><td>Let the home</td><td data-l="In Turkey">The rent is declared in Turkey.</td><td data-l="In the UK">Taxable "even if you do not bring that income to the UK". Up to £1,000 of property income a year, UK and overseas together, is exempt (<a href="https://assets.publishing.service.gov.uk/media/69bbd6144c478213a823ce14/SA106_Notes_2026.pdf" target="_blank" rel="noopener">HMRC, SA106 notes 2026</a>).</td></tr>
<tr><td>Sell within five years of the title deed date</td><td data-l="In Turkey">The gain above ₺150,000 a year (2026) is taxed after indexing the purchase price for inflation. A non-resident files within 15 days of the sale.</td><td data-l="In the UK">Capital Gains Tax at 18% or 24% on gains above £3,000 (2026 to 2027), minus the credit for Turkish tax (<a href="https://www.gov.uk/guidance/capital-gains-tax-rates-and-allowances" target="_blank" rel="noopener">GOV.UK, rates and allowances</a>).</td></tr>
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
    foreach ($t['steps'] as $s) $o .= '<li><h3>' . $h($s[0]) . '</h3><p>' . $h($s[1]) . '</p></li>';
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
