<?php
/**
 * Turkish citizenship / residence eligibility check: /turkish-citizenship-eligibility/ (+ /ar/, /ru/).
 * Rules checked 30 December 2026: citizenship by property USD 400,000 (3-year hold, qualifying title, Turkish seller);
 * residence permit by property USD 200,000 for purchases since 16 Oct 2023 (residential, own use);
 * investor residence decision of Nov 2026: USD 150,000 (3 yrs) / 200,000 (5 yrs) in deposits, bonds, funds.
 * Static rules table, worked examples, FAQ (with FAQPage schema), related guides and sources below the quiz (4 Dec 2026).
 */

function le_url($lang) {
    return SITE_URL . '/turkish-citizenship-eligibility/' . ($lang === 'en' ? '' : $lang . '/');
}

function le_t($lang) {
    $en = [
        'seo_title' => 'Turkish Citizenship Eligibility Check 2026: Do You Qualify?',
        'description' => 'Answer 4 questions and see in 60 seconds whether you qualify for Turkish citizenship or a residence permit through property under the 2026 rules.',
        'tag' => 'Free check · 60 seconds',
        'h1' => 'Do you qualify for Turkish citizenship?',
        'lead' => 'Answer four quick questions. You will see which route fits your budget (citizenship, residence permit or investment only) and what to check before you buy. Based on the rules in force on 30 December 2026.',
        'q' => [
            ['budget', 'What is your budget?', [['lt150', 'Under $150,000'], ['150', '$150,000 – $199,999'], ['200', '$200,000 – $399,999'], ['400', '$400,000 – $499,999'], ['500', '$500,000 or more']]],
            ['buy', 'What do you plan to buy?', [['ready', 'A ready apartment or villa'], ['offplan', 'An off-plan (under construction) unit'], ['land', 'Land'], ['commercial', 'A shop or office'], ['unsure', 'Not sure yet']]],
            ['family', 'Who should be included?', [['me', 'Just me'], ['spouse', 'Me and my spouse'], ['kids', 'Me, my spouse and children under 18'], ['adult', 'Also adult children']]],
            ['when', 'When do you want to apply?', [['3', 'Within 3 months'], ['6', 'In 3–6 months'], ['12', 'Later this year or next year'], ['res', 'Just researching']]],
        ],
        'see' => 'See my result', 'restart' => 'Start again', 'step' => 'Question',
        'r' => [
            'cit_h' => 'Yes: your budget qualifies for Turkish citizenship through property.',
            'res_h' => 'Not enough for citizenship, but you can get a residence permit through property.',
            'inv_h' => 'Yes, a residence permit is possible: the new $150,000 investor route fits your budget.',
            'buy_h' => 'Your budget fits an investment purchase, without residency or citizenship.',
            'ready' => 'A ready apartment or villa with full condominium title (kat mülkiyeti) qualifies. Buy it from a Turkish owner or company: a unit registered to a foreigner does not qualify.',
            'offplan' => 'Off-plan qualifies only if at least $400,000 is paid upfront under one notarised sales contract and a 3-year no-transfer commitment is annotated on the register.',
            'land' => 'Empty land and fields do not qualify for citizenship. Land with a licensed building does; otherwise choose an apartment, villa or commercial unit.',
            'commercial' => 'Shops and offices with full or construction title qualify, and often bring rental income.',
            'unsure' => 'Ready apartments and villas are the simplest route. Off-plan works only with $400,000 paid upfront; empty land does not qualify.',
            'rule400' => 'The declared price, the official valuation and every bank transfer must each reach $400,000, and the property is kept for 3 years.',
            'deposit' => 'With $500,000 or more you could also use a bank deposit or an approved fund, but property is the only route where your money sits in an asset you can live in or rent out.',
            'fam_me' => 'You can add your spouse and children under 18 to the same file at no extra investment.',
            'fam_spouse' => 'Your spouse is included in the same file at no extra investment.',
            'fam_kids' => 'Your spouse and children under 18 are included in the same file at no extra investment.',
            'fam_adult' => 'Adult children are included only if they are dependent on you; otherwise they need their own route.',
            'time' => 'Plan for about 8 to 12 months from purchase to passport in 2026.',
            'res1' => 'Since 16 October 2023 a residence permit through property needs a home whose sale price on the title deed is at least $200,000, in any city.',
            'res2' => 'The home must be residential and used by you; a property you rent out does not support the permit.',
            'res3' => 'The permit is short-term and renewable, and your family can apply with you. Citizenship through property starts at $400,000.',
            'inv1' => 'Buying property gives residency only from $200,000, so at this budget the investor route comes first; a home can be added later.',
            'inv2' => 'Since 18 November 2026, $150,000 placed in a Turkish bank deposit, government bonds, real estate or venture capital fund shares, or a private pension gives a 3-year residence permit; $200,000 gives 5 years. Your foreign spouse and your minor or dependent foreign children are included.',
            'inv3' => 'The investment must stay in place for at least half of the permit term (18 months for a 3-year permit). The Interior Ministry is setting the application procedure, so check before you transfer money.',
            'res4' => 'Prefer not to buy yet? The same $200,000 in a bank deposit, bonds or approved funds now gives a 5-year investor residence permit.',
            'buy1' => 'Below $200,000 a property purchase does not lead to a residence permit, but it can still be a good investment for rental income and long-term growth.',
            'buy2' => 'Tourist, family or work permits are separate routes and do not depend on property.',
            'cta_cit' => 'Get a shortlist of eligible properties', 'cta_other' => 'Get properties that fit your budget', 'cta_inv' => 'Get a free consultation on your residence route',
            'form_p' => 'Tell us how to reach you. We will send suitable properties and the next steps in your language.',
            'disclaimer' => 'General information, not legal advice. Rules change; every file is checked by our lawyers before you pay.',
        ],
        'ok' => 'Thank you! We will send you a shortlist and the next steps shortly.',
        'err' => 'Something went wrong. Please try again or message us on WhatsApp.',
        'need' => 'Please enter your name and a phone number or email.',
        'sending' => 'Sending…', 'name' => 'Full name', 'phone' => 'Phone / WhatsApp', 'email' => 'Email', 'send' => 'Send me the shortlist',
        'privacy' => 'We use your details only to respond to your request.',
        'facts_h' => 'The 2026 thresholds at a glance',
        'facts' => [['$400,000', 'Citizenship through property, kept 3 years'], ['$500,000', 'Citizenship through deposit, bonds or funds'], ['$200,000', 'Residence permit through property'], ['$150,000', 'New investor residence (deposits, bonds, funds)']],
        'read' => 'Read the full guide', 'guide_url' => '/blog/turkish-citizenship-by-investment-2026/',
        'rules_h' => 'The rules behind your result',
        'rules_p' => 'Every result above applies these four rules. Amounts are in US dollars or the equivalent in another foreign currency, as of 30 December 2026.',
        'rules_cols' => ['Route', 'Minimum', 'Holding period or permit term', 'Legal basis'],
        'rules' => [
            ['Turkish citizenship through property', '$400,000, in one property or several combined', '3 years, recorded as a no-sale annotation on the title deed', 'Citizenship Regulation, Art. 20; raised from $250,000 by Presidential Decision No. 5554 (Official Gazette, 13 May 2022), in force since 13 June 2022'],
            ['Turkish citizenship through a bank deposit, government bonds, fund shares or a private pension', '$500,000', '3 years', 'Citizenship Regulation, Art. 20; fund shares under Capital Markets Board (SPK) rules; private pension route added by Decision No. 5554'],
            ['Residence permit through a home', '$200,000, measured by the sale price written on the title deed', 'Short-term permit; extensions are checked against the same $200,000 rule', 'Law No. 6458, Art. 31(1)(j); $200,000 for homes acquired since 16 October 2023 (migration authority change, reported 30 October 2023)'],
            ['Investor residence permit, without buying property', '$150,000 for a 3-year permit; $200,000 for a 5-year permit', 'At least half the permit term: 18 or 30 months', 'Presidential Decision No. 11994 of 17 November 2026 (Official Gazette, 18 November 2026)'],
        ],
        'checks_h' => 'Seven checks that decide whether a purchase counts',
        'checks_p' => 'A budget of $400,000 is not enough on its own. A purchase supports a Turkish citizenship file only when the seller, the title, the price, the payment and the applicant all pass. Conditions as we checked them on 30 December 2026.',
        'checks_cols' => ['Check', 'Passes', 'Does not pass', 'Read more'],
        'checks' => [
            ['The seller', 'A Turkish citizen or a Turkish company', 'A home registered to a foreigner, a home a foreigner passed to a Turkish owner within the last three years, or a purchase from your own Turkish first-degree relatives or their company', ['/blog/turkish-citizenship-by-investment-2026/', 'Citizenship by investment']],
            ['Earlier use', 'A property never used in a citizenship file', 'A property already used for another citizenship application', ['/blog/sell-property-after-turkish-citizenship/', 'Selling after citizenship']],
            ['The title', 'Condominium title (kat mülkiyeti), construction servitude (kat irtifakı), or land with a licensed building on it', 'Empty plots and fields', ['/blog/buy-land-in-istanbul/', 'Buying land in Istanbul']],
            ['The whole property', 'One foreign buyer acquires the whole property; several whole properties can be added together', 'A share, or one home bought by two or more foreigners together, even if a single share is worth $400,000', ['/blog/shared-title-deed-turkey/', 'Shared title deeds']],
            ['The three amounts', 'The declared price, the licensed valuation and the currency converted at the bank (DAB) each reach $400,000', 'One of the three is lower: the lowest figure counts', ['/blog/turkish-citizenship-valuation-report/', 'The valuation report']],
            ['The payment', 'Currency sold to a bank in Turkey before the title transfer, and a certified bank receipt showing that the seller was paid', 'Cash, or money that does not reach the seller through a bank', ['/blog/turkey-secure-payment-system-property-sales/', 'Secure Payment System']],
            ['The applicant', 'No obstacle found in the archive check on national security and public order', 'A negative result: the application is refused, whatever the property (NVİ directive, Article 8)', ['/blog/turkish-citizenship-revoked/', 'Why citizenship is revoked']],
        ],
        'checks_note' => ['A residence permit through property follows other rules: the home must be residential, used by you, worth at least $200,000 on the title deed and at an address open to new applications.', '/blog/closed-areas-residence-permit-istanbul/', 'How to check an address'],
        'ex_h' => 'Three example results',
        'ex_p' => 'Illustrative cases, not client stories: what the check shows for three typical budgets, and why.',
        'ex' => [
            ['Example 1: $420,000, a ready apartment, a family of four', 'Result: the citizenship route. A ready apartment bought from a Turkish owner or company qualifies if the declared price, the valuation and the currency converted at the bank (the DAB certificate) each reach $400,000. Both parents and the two children under 18 go into one file, and the title deed carries a 3-year no-sale annotation. The title deed fee adds 4% of the declared price, $16,800 at $420,000, split by law 2% buyer and 2% seller.'],
            ['Example 2: $250,000, planning to live in Istanbul', 'Result: a residence permit through property, not citizenship. A home acquired since 16 October 2023 qualifies if the sale price written on the title deed is worth at least $200,000 at the Central Bank selling rate of the deed date. A valuation report does not replace that price, so declare the real one. Check first that the address is open to new residence applications. The alternative: $200,000 in deposits, bonds, fund shares or a private pension gives a 5-year investor permit without buying.'],
            ['Example 3: $170,000, no plan to buy yet', 'Result: the investor residence permit. $150,000 in a Turkish bank deposit, government bonds, real estate or venture capital fund shares, or a private pension gives a 3-year permit, and the money must stay in place for at least 18 months. A home at this budget gives no residence permit, because the property route starts at $200,000. On 30 December 2026 we still found no published application procedure from the Interior Ministry, so wait for it before you transfer money.'],
        ],
        'faq_h' => 'Questions about eligibility',
        'faq' => [
            ['What is the minimum investment for Turkish citizenship in 2026?', '$400,000 in property, kept for 3 years with a no-sale annotation on the title deed, or $500,000 in a Turkish bank deposit, government bonds, real estate or venture capital fund shares or a private pension, also kept for 3 years. The property threshold rose from $250,000 to $400,000 on 13 June 2022 (Presidential Decision No. 5554) and has not changed since.'],
            ['Does buying a $200,000 home give me a residence permit?', 'Yes, for homes acquired since 16 October 2023, in every city: the sale price on the title deed must be worth at least $200,000 at the Central Bank selling rate of the deed date. Homes bought between 26 April 2022 and 15 October 2023 are still judged by the old limits of $75,000 in metropolitan cities and $50,000 elsewhere. The address must also be open to new residence applications.'],
            ['Can the $150,000 investor residence permit lead to Turkish citizenship?', 'No. Article 4 of Decision No. 11994 says permits issued under it are not assessed under Article 12 of the Turkish Citizenship Law, the article that covers citizenship by investment. For a passport through investment you still need $400,000 in property or $500,000 in deposits, bonds, fund shares or a private pension.'],
            ['Is my family included?', 'For citizenship by investment, your spouse and children under 18 go into the same file at no extra investment. The investor residence permit covers your foreign spouse and the minor or dependent foreign children of you or your spouse (Decision No. 11994, Article 1). For citizenship, adult children are included only if they are dependent on you.'],
            ['Can two people buy one home together and both use it for citizenship?', 'No. The land registry guide of December 2024 requires one foreigner to acquire the whole property, and a jointly bought home does not count even if one share is worth $400,000 (Bener Law Office, 22 December 2026). A married couple can register the home in the name of the main applicant: the spouse and children under 18 join the same file.'],
            ['Do I have to speak Turkish or live in Turkey first?', 'No. Citizenship by investment has no Turkish language test and no minimum stay (Ongur & Partners, 22 September 2026). You do attend in person for fingerprints, and every applicant goes through an archive check on national security and public order.'],
        ],
        'rel_h' => 'Related guides',
        'rel' => [
            ['/blog/turkish-citizenship-by-investment-2026/', 'Turkish citizenship by investment in 2026: the $400,000 property route step by step'],
            ['/blog/turkish-citizenship-valuation-report/', 'The citizenship valuation report: who prepares it, the $400,000 test and 12-month validity'],
            ['/blog/off-plan-property-turkish-citizenship/', 'Off-plan property for Turkish citizenship: the two legal routes and checks before you pay'],
            ['/blog/turkey-residence-permit-150000-investor-2026/', 'The $150,000 investor residence permit compared with buying a home'],
            ['/blog/buy-apartment-in-istanbul-as-a-foreigner/', 'How to buy an apartment in Istanbul as a foreigner: steps, costs and rules'],
            ['/blog/closed-areas-residence-permit-istanbul/', 'Closed areas for residence permits in Istanbul: how to check an address'],
            ['/blog/title-deed-fee-turkey/', 'Title deed fee in Turkey: the 4% fee and who pays it'],
            ['/turkey-property-tax-calculator/', 'Property tax and title deed fee calculator'],
        ],
        'src_h' => 'Sources',
        'src' => [
            ['https://www.alomaliye.com/2022/05/13/turk-vatandasligi-kanunu-degisiklik-karar-sayisi-5554/', 'Presidential Decision No. 5554, Official Gazette No. 31834, 13 May 2022 (Turkish text via Alo Maliye)'],
            ['https://spk.gov.tr/yatirimcilar/yabancilarin-yatirim-yapmak-suretiyle-istisnai-turk-vatandasligi-kazanimi', 'Capital Markets Board (SPK): citizenship through real estate or venture capital fund shares (in Turkish)'],
            ['https://www.cumhuriyet.com.tr/ekonomi/yabanciya-konut-satisinda-bir-sinirlama-daha-2135461', 'Cumhuriyet, 30 October 2023: $200,000 residence threshold for homes acquired from 16 October 2023 (in Turkish)'],
            ['https://www.diken.com.tr/yabanciya-yatirim-karsiligi-ikamet-150-bin-dolara-uc-200-bin-dolara-dort-yil/', 'Diken, 18 November 2026: Decision No. 11994 on investor residence permits (in Turkish)'],
            ['https://www.gecmezhukuk.com/yabanci-yatirimci-ikamet-izni-11994/', 'Geçmez Hukuk, 19 November 2026: Decision No. 11994, Articles 3 to 5 (in Turkish)'],
            ['https://www.mizan.com.tr/2026/12/03/yabanci-yatirimcilara-duzenlenecek-ikamet-izinlerine-dair-karar-karar-sayisi-11994/', 'Mizan, 3 December 2026: full text of Decision No. 11994, Articles 1 to 6 (in Turkish)'],
            ['https://www.tkgm.gov.tr/sites/default/files/2024-12/Kilavuz-2.pdf', 'Land Registry (TKGM), guide of December 2024: property acquisition for citizenship, one foreigner must acquire the whole property (in Turkish)'],
            ['https://www.legal500.com/intelligence/turkey/immigration/citizenship-by-real-estate-pitfalls-in-t%C3%BCrkiye', 'Bener Law Office via Legal 500, 22 December 2026: citizenship by real estate, title types, earlier use and joint ownership'],
            ['https://nvi.gov.tr/kurumlar/nvi.gov.tr/mevzuat/nufusmevzuat/talimat/yabanci-yatirimcilarin-istisnai-olarak-turk-vatandasligini-kazanmalarina-iliskin-usul-ve-esaslar.pdf', 'Population and Citizenship Directorate (NVİ): directive on investor citizenship, Article 8 on the archive check (in Turkish)'],
            ['https://www.legal500.com/intelligence/turkey/immigration/how-to-get-turkish-citizenship-by-investment-in-turkey-(2026)', 'Ongur & Partners via Legal 500, 22 September 2026: no language or residence requirement'],
        ],
        'src_note' => 'Rules checked on 30 December 2026. General information, not legal advice.',
        'crumb' => 'Citizenship check',
        'wa_text' => 'Hello Land Istanbul, I checked my eligibility for Turkish citizenship and would like advice.',
    ];
    $ar = [
        'seo_title' => 'اختبار أهلية الجنسية التركية 2026: هل أنت مؤهل؟',
        'description' => 'أجب عن 4 أسئلة واعرف خلال 60 ثانية هل أنت مؤهل للجنسية التركية بعقار قيمته 400 ألف دولار أو للإقامة عبر شراء منزل بقيمة 200 ألف دولار وفق قواعد 2026.',
        'tag' => 'اختبار مجاني · 60 ثانية',
        'h1' => 'هل أنت مؤهل للجنسية التركية؟',
        'lead' => 'أجب عن أربعة أسئلة سريعة، وسترى المسار المناسب لميزانيتك (الجنسية أو الإقامة أو الاستثمار فقط) وما يجب التحقق منه قبل الشراء. وفق القواعد السارية في 30 ديسمبر 2026.',
        'q' => [
            ['budget', 'ما ميزانيتك؟', [['lt150', 'أقل من 150,000 دولار'], ['150', '150,000 – 199,999 دولار'], ['200', '200,000 – 399,999 دولار'], ['400', '400,000 – 499,999 دولار'], ['500', '500,000 دولار أو أكثر']]],
            ['buy', 'ماذا تخطط أن تشتري؟', [['ready', 'شقة أو فيلا جاهزة'], ['offplan', 'وحدة قيد الإنشاء'], ['land', 'أرض'], ['commercial', 'محل أو مكتب'], ['unsure', 'لم أقرر بعد']]],
            ['family', 'من يجب أن يشمله الطلب؟', [['me', 'أنا فقط'], ['spouse', 'أنا وزوجي/زوجتي'], ['kids', 'أنا والزوج والأبناء دون 18 عاماً'], ['adult', 'ومعنا أبناء بالغون']]],
            ['when', 'متى تريد التقديم؟', [['3', 'خلال 3 أشهر'], ['6', 'خلال 3–6 أشهر'], ['12', 'لاحقاً هذا العام أو العام المقبل'], ['res', 'أجمع المعلومات فقط']]],
        ],
        'see' => 'اعرض النتيجة', 'restart' => 'ابدأ من جديد', 'step' => 'السؤال',
        'r' => [
            'cit_h' => 'نعم: ميزانيتك تؤهلك للجنسية التركية عبر شراء عقار.',
            'res_h' => 'الميزانية لا تكفي للجنسية، لكن يمكنك الحصول على إقامة عبر شراء عقار.',
            'inv_h' => 'نعم، الإقامة ممكنة: مسار المستثمر الجديد بقيمة 150 ألف دولار يناسب ميزانيتك.',
            'buy_h' => 'ميزانيتك تناسب شراءً استثمارياً، دون إقامة أو جنسية.',
            'ready' => 'الشقة أو الفيلا الجاهزة ذات الطابو الكامل (kat mülkiyeti) مؤهلة. اشترِها من مالك أو شركة تركية، فالوحدة المسجلة باسم أجنبي غير مؤهلة.',
            'offplan' => 'الوحدة قيد الإنشاء مؤهلة فقط إذا دُفع 400 ألف دولار على الأقل مقدماً بموجب عقد بيع واحد موثّق، مع تسجيل التزام بعدم النقل لمدة 3 سنوات.',
            'land' => 'الأراضي الفارغة والحقول غير مؤهلة للجنسية. الأرض المقام عليها مبنى مرخّص مؤهلة، وإلا فاختر شقة أو فيلا أو وحدة تجارية.',
            'commercial' => 'المحلات والمكاتب ذات الطابو الكامل أو الإنشائي مؤهلة، وغالباً ما تحقق دخلاً من الإيجار.',
            'unsure' => 'الشقق والفلل الجاهزة هي المسار الأبسط. الوحدة قيد الإنشاء تصلح فقط مع دفع 400 ألف دولار مقدماً، والأرض الفارغة غير مؤهلة.',
            'rule400' => 'يجب أن يبلغ كل من السعر المصرّح به والتقييم الرسمي وكل تحويل بنكي 400 ألف دولار، وأن يُحتفظ بالعقار 3 سنوات.',
            'deposit' => 'بمبلغ 500 ألف دولار أو أكثر يمكنك أيضاً استخدام وديعة بنكية أو صندوق معتمد، لكن العقار هو المسار الوحيد الذي تبقى فيه أموالك في أصل يمكنك السكن فيه أو تأجيره.',
            'fam_me' => 'يمكنك إضافة الزوج/الزوجة والأبناء دون 18 عاماً إلى الملف نفسه دون استثمار إضافي.',
            'fam_spouse' => 'يُدرج الزوج/الزوجة في الملف نفسه دون استثمار إضافي.',
            'fam_kids' => 'يُدرج الزوج/الزوجة والأبناء دون 18 عاماً في الملف نفسه دون استثمار إضافي.',
            'fam_adult' => 'لا يُدرج الأبناء البالغون إلا إذا كانوا معالين، وإلا فيحتاجون إلى مسار خاص بهم.',
            'time' => 'خطّط لفترة من 8 إلى 12 شهراً تقريباً من الشراء حتى الجواز في 2026.',
            'res1' => 'منذ 16 أكتوبر 2023 تتطلب الإقامة عبر العقار منزلاً لا يقل سعر بيعه المسجّل في الطابو عن 200 ألف دولار، في أي مدينة.',
            'res2' => 'يجب أن يكون العقار سكنياً وأن تستخدمه بنفسك؛ العقار المؤجَّر لا يصلح أساساً للإقامة.',
            'res3' => 'الإقامة قصيرة الأمد وقابلة للتجديد، ويمكن لعائلتك التقديم معك. أما الجنسية عبر العقار فتبدأ من 400 ألف دولار.',
            'inv1' => 'شراء العقار يمنح الإقامة ابتداءً من 200 ألف دولار فقط، لذا يأتي مسار المستثمر أولاً بهذه الميزانية، ويمكن شراء منزل لاحقاً.',
            'inv2' => 'منذ 18 نوفمبر 2026، يمنح إيداع 150 ألف دولار في بنك تركي أو في سندات حكومية أو حصص صناديق الاستثمار العقاري أو رأس المال المخاطر أو نظام التقاعد الخاص إقامةً لمدة 3 سنوات، و200 ألف دولار إقامةً لمدة 5 سنوات. ويشمل ذلك الزوج/الزوجة الأجنبي والأبناء الأجانب القاصرين أو المعالين.',
            'inv3' => 'يجب الإبقاء على الاستثمار نصف مدة الإقامة على الأقل (18 شهراً لإقامة 3 سنوات). وتحدد وزارة الداخلية إجراءات التقديم، فتحقق منها قبل تحويل الأموال.',
            'res4' => 'لا تريد الشراء الآن؟ المبلغ نفسه (200 ألف دولار) في وديعة بنكية أو سندات أو صناديق معتمدة يمنح الآن إقامة مستثمر لمدة 5 سنوات.',
            'buy1' => 'دون 200 ألف دولار لا يؤدي شراء العقار إلى إقامة، لكنه قد يكون استثماراً جيداً لدخل الإيجار والنمو على المدى الطويل.',
            'buy2' => 'الإقامة السياحية أو العائلية أو إقامة العمل مسارات منفصلة لا تعتمد على العقار.',
            'cta_cit' => 'احصل على قائمة بالعقارات المؤهلة', 'cta_other' => 'احصل على عقارات تناسب ميزانيتك', 'cta_inv' => 'احصل على استشارة مجانية حول مسار إقامتك',
            'form_p' => 'أخبرنا كيف نتواصل معك، وسنرسل لك عقارات مناسبة والخطوات التالية بلغتك.',
            'disclaimer' => 'معلومات عامة وليست استشارة قانونية. القواعد قد تتغير، ويراجع محامونا كل ملف قبل أن تدفع.',
        ],
        'ok' => 'شكراً لك! سنرسل لك القائمة والخطوات التالية قريباً.',
        'err' => 'حدث خطأ. يرجى المحاولة مرة أخرى أو مراسلتنا عبر واتساب.',
        'need' => 'يرجى إدخال اسمك ورقم هاتفك أو بريدك الإلكتروني.',
        'sending' => 'جارٍ الإرسال…', 'name' => 'الاسم الكامل', 'phone' => 'الهاتف / واتساب', 'email' => 'البريد الإلكتروني', 'send' => 'أرسلوا لي القائمة',
        'privacy' => 'نستخدم بياناتك فقط للرد على طلبك.',
        'facts_h' => 'حدود 2026 في لمحة',
        'facts' => [['400,000 $', 'الجنسية عبر العقار مع الاحتفاظ 3 سنوات'], ['500,000 $', 'الجنسية عبر وديعة أو سندات أو صناديق'], ['200,000 $', 'الإقامة عبر شراء عقار'], ['150,000 $', 'إقامة المستثمر الجديدة (ودائع، سندات، صناديق)']],
        'read' => 'اقرأ الدليل الكامل', 'guide_url' => '/blog/ar/turkish-citizenship-by-investment-2026/',
        'rules_h' => 'القواعد التي تستند إليها نتيجتك',
        'rules_p' => 'تطبّق كل نتيجة أعلاه هذه القواعد الأربع. المبالغ بالدولار الأمريكي أو ما يعادلها بعملة أجنبية أخرى، وفق الوضع في 30 ديسمبر 2026.',
        'rules_cols' => ['المسار', 'الحد الأدنى', 'مدة الاحتفاظ أو مدة الإقامة', 'الأساس القانوني'],
        'rules' => [
            ['الجنسية التركية عبر العقار', '400,000 دولار، في عقار واحد أو عدة عقارات مجتمعة', '3 سنوات، مع شرح بعدم البيع على سند الملكية (الطابو)', 'المادة 20 من لائحة قانون الجنسية؛ رُفع المبلغ من 250,000 دولار بالقرار الرئاسي رقم 5554 (الجريدة الرسمية، 13 مايو 2022)، وهو ساري منذ 13 يونيو 2022'],
            ['الجنسية التركية عبر وديعة بنكية أو سندات حكومية أو حصص صناديق أو نظام التقاعد الخاص', '500,000 دولار', '3 سنوات', 'المادة 20 من لائحة قانون الجنسية؛ حصص الصناديق وفق قواعد هيئة أسواق المال (SPK)؛ أُضيف مسار التقاعد الخاص بالقرار رقم 5554'],
            ['الإقامة عبر شراء منزل', '200,000 دولار، تُحسب بسعر البيع المسجّل في الطابو', 'إقامة قصيرة الأمد؛ ويُطبَّق شرط 200,000 دولار نفسه عند التمديد', 'القانون رقم 6458، المادة 31(1)(j)؛ 200,000 دولار للمنازل المكتسبة منذ 16 أكتوبر 2023 (تعديل إدارة الهجرة، نُشر خبره في 30 أكتوبر 2023)'],
            ['إقامة المستثمر دون شراء عقار', '150,000 دولار لإقامة 3 سنوات؛ 200,000 دولار لإقامة 5 سنوات', 'نصف مدة الإقامة على الأقل: 18 أو 30 شهراً', 'القرار الرئاسي رقم 11994 بتاريخ 17 نوفمبر 2026 (الجريدة الرسمية، 18 نوفمبر 2026)'],
        ],
        'checks_h' => 'سبعة شروط تحدد هل يُحتسب الشراء للجنسية',
        'checks_p' => 'ميزانية 400,000 دولار لا تكفي وحدها. لا يدعم الشراء ملف الجنسية التركية إلا إذا استوفى البائع والسند والسعر والدفع ومقدّم الطلب الشروط جميعها. الشروط كما راجعناها في 30 ديسمبر 2026.',
        'checks_cols' => ['الشرط', 'مقبول', 'غير مقبول', 'اقرأ المزيد'],
        'checks' => [
            ['البائع', 'مواطن تركي أو شركة تركية', 'منزل مسجل باسم أجنبي، أو منزل نقله أجنبي إلى مالك تركي خلال السنوات الثلاث الأخيرة، أو الشراء من أقاربك الأتراك من الدرجة الأولى أو من شركاتهم', ['/blog/ar/turkish-citizenship-by-investment-2026/', 'الجنسية عن طريق الاستثمار']],
            ['الاستخدام السابق', 'عقار لم يُستخدم من قبل في ملف جنسية', 'عقار سبق استخدامه في طلب جنسية آخر', ['/blog/ar/sell-property-after-turkish-citizenship/', 'البيع بعد الجنسية']],
            ['السند', 'ملكية طابقية كاملة (kat mülkiyeti) أو حق ارتفاق إنشائي (kat irtifakı) أو أرض عليها مبنى مرخّص', 'الأراضي الفارغة والحقول الزراعية', ['/blog/ar/buy-land-in-istanbul/', 'شراء أرض في إسطنبول']],
            ['العقار كاملاً', 'يشتري أجنبي واحد العقار كله، ويمكن جمع عدة عقارات كاملة معاً', 'حصة في عقار، أو منزل واحد يشتريه أجنبيان أو أكثر معاً، حتى لو بلغت قيمة الحصة الواحدة 400,000 دولار', ['/blog/ar/shared-title-deed-turkey/', 'الطابو المشترك']],
            ['المبالغ الثلاثة', 'يبلغ كلٌّ من السعر المصرّح به والتقييم المرخّص والعملة المحوَّلة في البنك (DAB) مبلغ 400,000 دولار', 'أحد المبالغ الثلاثة أقل: يُحتسب الرقم الأدنى', ['/blog/ar/turkish-citizenship-valuation-report/', 'تقرير التقييم']],
            ['الدفع', 'بيع العملة لبنك في تركيا قبل نقل الملكية، وإيصال بنكي مصدَّق يثبت وصول المال إلى البائع', 'النقد، أو مال لا يصل إلى البائع عبر البنك', ['/blog/ar/turkey-secure-payment-system-property-sales/', 'نظام الدفع الآمن']],
            ['مقدّم الطلب', 'لا يظهر البحث الأرشيفي مانعاً يتعلق بالأمن القومي والنظام العام', 'نتيجة سلبية: يُرفض الطلب أياً كان العقار (تعليمات مديرية النفوس NVİ، المادة 8)', ['/blog/ar/turkish-citizenship-revoked/', 'لماذا تُسحب الجنسية']],
        ],
        'checks_note' => ['للإقامة عبر العقار شروط أخرى: يجب أن يكون المنزل سكنياً وتستخدمه بنفسك، وألا يقل سعره في الطابو عن 200,000 دولار، وأن يكون عنوانه مفتوحاً للطلبات الجديدة.', '/blog/ar/closed-areas-residence-permit-istanbul/', 'كيف تتحقق من العنوان'],
        'ex_h' => 'ثلاث نتائج على سبيل المثال',
        'ex_p' => 'حالات توضيحية وليست قصص عملاء: ما يظهره الاختبار لثلاث ميزانيات شائعة، ولماذا.',
        'ex' => [
            ['مثال 1: 420,000 دولار، شقة جاهزة، عائلة من أربعة أفراد', 'النتيجة: مسار الجنسية. الشقة الجاهزة المشتراة من مالك أو شركة تركية مؤهلة إذا بلغ كلٌّ من السعر المصرّح به والتقييم والمبلغ المحوَّل إلى الليرة في البنك (شهادة DAB) 400,000 دولار. يدخل الوالدان والطفلان دون 18 عاماً في ملف واحد، ويحمل سند الملكية شرحاً بعدم البيع لمدة 3 سنوات. وتُضاف رسوم الطابو بنسبة 4% من السعر المصرّح به، أي 16,800 دولار على 420,000 دولار، يدفع المشتري نصفها (2%) والبائع نصفها (2%) بحسب القانون.'],
            ['مثال 2: 250,000 دولار، والرغبة في السكن في إسطنبول', 'النتيجة: إقامة عبر العقار، وليس الجنسية. المنزل المكتسب منذ 16 أكتوبر 2023 مؤهل إذا كان سعر البيع المسجّل في الطابو يعادل 200,000 دولار على الأقل بسعر صرف البيع لدى البنك المركزي في يوم التسجيل. تقرير التقييم لا يحل محل هذا السعر، لذا صرّح بالسعر الحقيقي. وتحقق أولاً من أن العنوان مفتوح لطلبات الإقامة الجديدة. البديل: 200,000 دولار في ودائع أو سندات أو حصص صناديق أو نظام التقاعد الخاص تمنحك إقامة مستثمر لمدة 5 سنوات دون شراء.'],
            ['مثال 3: 170,000 دولار، ولا نية للشراء الآن', 'النتيجة: إقامة المستثمر. إيداع 150,000 دولار في بنك تركي أو في سندات حكومية أو حصص صناديق الاستثمار العقاري أو رأس المال المخاطر أو نظام التقاعد الخاص يمنح إقامة لمدة 3 سنوات، ويجب أن يبقى المبلغ 18 شهراً على الأقل. شراء منزل بهذه الميزانية لا يمنح إقامة، لأن مسار العقار يبدأ من 200,000 دولار. وفي 30 ديسمبر 2026 لم نجد بعدُ إجراءات تقديم منشورة من وزارة الداخلية، فانتظرها قبل تحويل الأموال.'],
        ],
        'faq_h' => 'أسئلة حول الأهلية',
        'faq' => [
            ['ما الحد الأدنى للاستثمار للحصول على الجنسية التركية في 2026؟', '400,000 دولار في عقار يُحتفظ به 3 سنوات مع شرح بعدم البيع على سند الملكية، أو 500,000 دولار في وديعة لدى بنك تركي أو سندات حكومية أو حصص صناديق الاستثمار العقاري أو رأس المال المخاطر أو نظام التقاعد الخاص، يُحتفظ بها 3 سنوات أيضاً. ارتفع حد العقار من 250,000 إلى 400,000 دولار في 13 يونيو 2022 (القرار الرئاسي رقم 5554) ولم يتغير منذ ذلك الحين.'],
            ['هل يمنحني شراء منزل بـ200,000 دولار إقامة في تركيا؟', 'نعم، للمنازل المكتسبة منذ 16 أكتوبر 2023 في جميع المدن: يجب أن يعادل سعر البيع المسجّل في الطابو 200,000 دولار على الأقل بسعر صرف البيع لدى البنك المركزي في يوم التسجيل. أما المنازل المشتراة بين 26 أبريل 2022 و15 أكتوبر 2023 فما زالت تُقيَّم بالحدود القديمة: 75,000 دولار في المدن الكبرى و50,000 دولار في غيرها. ويجب أيضاً أن يكون العنوان مفتوحاً لطلبات الإقامة الجديدة.'],
            ['هل تؤدي إقامة المستثمر بـ150,000 دولار إلى الجنسية التركية؟', 'لا. تنص المادة 4 من القرار رقم 11994 على أن الإقامات الممنوحة بموجبه لا تُقيَّم في إطار المادة 12 من قانون الجنسية التركية، وهي المادة الخاصة بالجنسية عن طريق الاستثمار. وللحصول على الجواز عبر الاستثمار ما زلت بحاجة إلى 400,000 دولار في عقار أو 500,000 دولار في ودائع أو سندات أو حصص صناديق أو نظام التقاعد الخاص.'],
            ['هل تُشمل عائلتي؟', 'في الجنسية عن طريق الاستثمار يدخل الزوج أو الزوجة والأبناء دون 18 عاماً في الملف نفسه دون استثمار إضافي. وتشمل إقامة المستثمر الزوج أو الزوجة الأجنبي والأبناء الأجانب القاصرين أو المعالين لك أو لزوجك (القرار رقم 11994، المادة 1). أما في ملف الجنسية فلا يُشمل الأبناء البالغون إلا إذا كانوا معالين.'],
            ['هل يستطيع شخصان شراء منزل واحد معاً واستخدامه لجنسيتهما؟', 'لا. يشترط دليل مديرية الطابو الصادر في ديسمبر 2024 أن يشتري أجنبي واحد العقار كاملاً، ولا يُحتسب المنزل المشترى معاً حتى لو بلغت قيمة الحصة الواحدة 400,000 دولار (مكتب Bener، 22 ديسمبر 2026). ويمكن للزوجين تسجيل المنزل باسم مقدّم الطلب الرئيسي، فيدخل الزوج أو الزوجة والأبناء دون 18 عاماً في الملف نفسه.'],
            ['هل يجب أن أتحدث التركية أو أن أعيش في تركيا أولاً؟', 'لا. لا يتطلب مسار الجنسية عن طريق الاستثمار اختبار لغة تركية ولا مدة إقامة دنيا (Ongur & Partners، 22 سبتمبر 2026). لكنك تحضر شخصياً لأخذ البصمات، ويخضع كل مقدّم طلب لبحث أرشيفي يتعلق بالأمن القومي والنظام العام.'],
        ],
        'rel_h' => 'أدلة ذات صلة',
        'rel' => [
            ['/blog/ar/turkish-citizenship-by-investment-2026/', 'الجنسية التركية عن طريق الاستثمار في 2026: مسار العقار بقيمة 400 ألف دولار خطوة بخطوة'],
            ['/blog/ar/turkish-citizenship-valuation-report/', 'تقرير التقييم العقاري للجنسية: من يعدّه وشرط 400 ألف دولار وصلاحية 12 شهراً'],
            ['/blog/ar/off-plan-property-turkish-citizenship/', 'شراء عقار على المخطط للحصول على الجنسية: المساران القانونيان وما يجب فحصه قبل الدفع'],
            ['/blog/ar/turkey-residence-permit-150000-investor-2026/', 'إقامة المستثمر بـ150 ألف دولار مقارنةً بشراء منزل'],
            ['/blog/ar/buy-apartment-in-istanbul-as-a-foreigner/', 'شراء شقة في إسطنبول للأجانب: الخطوات والتكاليف والقواعد'],
            ['/blog/ar/closed-areas-residence-permit-istanbul/', 'المناطق المغلقة أمام الإقامة في إسطنبول: كيف تتحقق من العنوان'],
            ['/blog/ar/title-deed-fee-turkey/', 'رسوم الطابو في تركيا: نسبة 4% ومن يدفعها'],
            ['/turkey-property-tax-calculator/ar/', 'حاسبة ضريبة العقار ورسوم الطابو'],
        ],
        'src_h' => 'المصادر',
        'src' => [
            ['https://www.alomaliye.com/2022/05/13/turk-vatandasligi-kanunu-degisiklik-karar-sayisi-5554/', 'القرار الرئاسي رقم 5554، الجريدة الرسمية العدد 31834، 13 مايو 2022 (النص عبر موقع Alo Maliye، بالتركية)'],
            ['https://spk.gov.tr/yatirimcilar/yabancilarin-yatirim-yapmak-suretiyle-istisnai-turk-vatandasligi-kazanimi', 'هيئة أسواق المال (SPK): الجنسية عبر حصص صناديق الاستثمار العقاري أو رأس المال المخاطر (بالتركية)'],
            ['https://www.cumhuriyet.com.tr/ekonomi/yabanciya-konut-satisinda-bir-sinirlama-daha-2135461', 'جمهوريت، 30 أكتوبر 2023: حد 200,000 دولار للإقامة للمنازل المكتسبة منذ 16 أكتوبر 2023 (بالتركية)'],
            ['https://www.diken.com.tr/yabanciya-yatirim-karsiligi-ikamet-150-bin-dolara-uc-200-bin-dolara-dort-yil/', 'ديكن، 18 نوفمبر 2026: القرار رقم 11994 بشأن إقامة المستثمرين (بالتركية)'],
            ['https://www.gecmezhukuk.com/yabanci-yatirimci-ikamet-izni-11994/', 'مكتب Geçmez Hukuk، 19 نوفمبر 2026: القرار رقم 11994، المواد 3 إلى 5 (بالتركية)'],
            ['https://www.mizan.com.tr/2026/12/03/yabanci-yatirimcilara-duzenlenecek-ikamet-izinlerine-dair-karar-karar-sayisi-11994/', 'موقع Mizan، 3 ديسمبر 2026: النص الكامل للقرار رقم 11994، المواد 1 إلى 6 (بالتركية)'],
            ['https://www.tkgm.gov.tr/sites/default/files/2024-12/Kilavuz-2.pdf', 'المديرية العامة للطابو (TKGM)، دليل ديسمبر 2024: التملك من أجل الجنسية، ويجب أن يشتري أجنبي واحد العقار كاملاً (بالتركية)'],
            ['https://www.legal500.com/intelligence/turkey/immigration/citizenship-by-real-estate-pitfalls-in-t%C3%BCrkiye', 'مكتب Bener للمحاماة عبر Legal 500، 22 ديسمبر 2026: الجنسية عبر العقار، أنواع السند والاستخدام السابق والملكية المشتركة (بالإنجليزية)'],
            ['https://nvi.gov.tr/kurumlar/nvi.gov.tr/mevzuat/nufusmevzuat/talimat/yabanci-yatirimcilarin-istisnai-olarak-turk-vatandasligini-kazanmalarina-iliskin-usul-ve-esaslar.pdf', 'المديرية العامة للنفوس والجنسية (NVİ): تعليمات جنسية المستثمرين، المادة 8 عن البحث الأرشيفي (بالتركية)'],
            ['https://www.legal500.com/intelligence/turkey/immigration/how-to-get-turkish-citizenship-by-investment-in-turkey-(2026)', 'Ongur & Partners عبر Legal 500، 22 سبتمبر 2026: لا يُشترط اختبار لغة ولا إقامة (بالإنجليزية)'],
        ],
        'src_note' => 'رُوجعت القواعد في 30 ديسمبر 2026. معلومات عامة وليست استشارة قانونية.',
        'crumb' => 'اختبار الأهلية',
        'wa_text' => 'مرحباً لاند إسطنبول، أجريت اختبار أهلية الجنسية التركية وأرغب في استشارة.',
    ];
    $ru = [
        'seo_title' => 'Подходите ли вы для гражданства Турции? Проверка 2026',
        'description' => '4 вопроса, 60 секунд: узнайте, подходите ли вы для гражданства Турции или ВНЖ через покупку недвижимости по правилам 2026 года.',
        'tag' => 'Бесплатная проверка · 60 секунд',
        'h1' => 'Подходите ли вы для гражданства Турции?',
        'lead' => 'Ответьте на четыре коротких вопроса и узнайте, какой путь подходит вашему бюджету (гражданство, ВНЖ или только инвестиция) и что проверить до покупки. По правилам, действующим на 30 декабря 2026 года.',
        'q' => [
            ['budget', 'Какой у вас бюджет?', [['lt150', 'До $150 000'], ['150', '$150 000 – $199 999'], ['200', '$200 000 – $399 999'], ['400', '$400 000 – $499 999'], ['500', '$500 000 и больше']]],
            ['buy', 'Что вы планируете купить?', [['ready', 'Готовую квартиру или виллу'], ['offplan', 'Объект на стадии строительства'], ['land', 'Землю'], ['commercial', 'Магазин или офис'], ['unsure', 'Ещё не решил(а)']]],
            ['family', 'Кого нужно включить?', [['me', 'Только меня'], ['spouse', 'Меня и супруга(у)'], ['kids', 'Меня, супруга(у) и детей до 18 лет'], ['adult', 'Также взрослых детей']]],
            ['when', 'Когда вы хотите подать документы?', [['3', 'В ближайшие 3 месяца'], ['6', 'Через 3–6 месяцев'], ['12', 'Позже в этом или в следующем году'], ['res', 'Пока изучаю']]],
        ],
        'see' => 'Показать результат', 'restart' => 'Начать заново', 'step' => 'Вопрос',
        'r' => [
            'cit_h' => 'Да: ваш бюджет позволяет получить гражданство Турции через недвижимость.',
            'res_h' => 'Для гражданства недостаточно, но вы можете получить ВНЖ через покупку недвижимости.',
            'inv_h' => 'Да, ВНЖ возможен: вам подходит новый путь для инвесторов от $150 000.',
            'buy_h' => 'Ваш бюджет подходит для инвестиционной покупки без ВНЖ и гражданства.',
            'ready' => 'Готовая квартира или вилла с полным тапу (kat mülkiyeti) подходит. Покупайте у турецкого собственника или компании: объект, оформленный на иностранца, не подходит.',
            'offplan' => 'Строящийся объект подходит, только если не менее $400 000 оплачено вперёд по одному нотариальному договору и в реестр внесено обязательство не передавать объект 3 года.',
            'land' => 'Пустая земля и поля для гражданства не подходят. Подходит участок с законно построенным зданием; иначе выберите квартиру, виллу или коммерческое помещение.',
            'commercial' => 'Магазины и офисы с полным тапу или тапу на стадии строительства подходят и часто приносят арендный доход.',
            'unsure' => 'Проще всего с готовыми квартирами и виллами. Строящийся объект подходит только при оплате $400 000 вперёд; пустая земля не подходит.',
            'rule400' => 'Цена в договоре, официальная оценка и каждый банковский перевод должны отдельно достигать $400 000, а объект нужно держать 3 года.',
            'deposit' => 'С $500 000 и больше можно также использовать депозит или одобренный фонд, но только недвижимость оставляет ваши деньги в активе, где можно жить или который можно сдавать.',
            'fam_me' => 'В то же досье можно включить супруга(у) и детей до 18 лет без дополнительных инвестиций.',
            'fam_spouse' => 'Супруг(а) включается в то же досье без дополнительных инвестиций.',
            'fam_kids' => 'Супруг(а) и дети до 18 лет включаются в то же досье без дополнительных инвестиций.',
            'fam_adult' => 'Взрослые дети включаются, только если находятся на вашем иждивении; иначе им нужен свой путь.',
            'time' => 'Закладывайте около 8–12 месяцев от покупки до паспорта в 2026 году.',
            'res1' => 'С 16 октября 2023 года для ВНЖ через недвижимость нужно жильё с ценой продажи в тапу не менее $200 000, в любом городе.',
            'res2' => 'Объект должен быть жилым и использоваться вами; сдаваемая в аренду недвижимость для ВНЖ не подходит.',
            'res3' => 'Это краткосрочный ВНЖ с продлением, семья может подать документы вместе с вами. Гражданство через недвижимость начинается с $400 000.',
            'inv1' => 'Покупка недвижимости даёт ВНЖ только от $200 000, поэтому при таком бюджете на первом месте путь инвестора; жильё можно купить позже.',
            'inv2' => 'С 18 ноября 2026 года $150 000 на депозите в турецком банке, в гособлигациях, паях фондов недвижимости или венчурных фондов либо в частной пенсионной системе дают ВНЖ на 3 года, $200 000 — на 5 лет. Включаются супруг(а)-иностранец и несовершеннолетние или находящиеся на иждивении дети-иностранцы.',
            'inv3' => 'Инвестицию нужно сохранять не меньше половины срока ВНЖ (18 месяцев для ВНЖ на 3 года). Порядок подачи определяет МВД, поэтому уточните его до перевода денег.',
            'res4' => 'Пока не хотите покупать? Те же $200 000 на депозите, в облигациях или одобренных фондах теперь дают ВНЖ инвестора на 5 лет.',
            'buy1' => 'При покупке до $200 000 ВНЖ не выдаётся, но объект может быть хорошей инвестицией ради аренды и долгосрочного роста.',
            'buy2' => 'Туристический, семейный и рабочий ВНЖ оформляются отдельно и не зависят от недвижимости.',
            'cta_cit' => 'Получить подборку подходящих объектов', 'cta_other' => 'Получить объекты под ваш бюджет', 'cta_inv' => 'Бесплатная консультация по вашему ВНЖ',
            'form_p' => 'Оставьте контакты: мы пришлём подходящие объекты и следующие шаги на вашем языке.',
            'disclaimer' => 'Общая информация, а не юридическая консультация. Правила меняются; наши юристы проверяют каждое досье до оплаты.',
        ],
        'ok' => 'Спасибо! Скоро пришлём подборку и следующие шаги.',
        'err' => 'Произошла ошибка. Попробуйте ещё раз или напишите нам в WhatsApp.',
        'need' => 'Укажите имя и телефон или email.',
        'sending' => 'Отправка…', 'name' => 'Имя и фамилия', 'phone' => 'Телефон / WhatsApp', 'email' => 'Эл. почта', 'send' => 'Прислать подборку',
        'privacy' => 'Ваши данные используются только для ответа на ваш запрос.',
        'facts_h' => 'Пороги 2026 года коротко',
        'facts' => [['$400 000', 'Гражданство через недвижимость, владение 3 года'], ['$500 000', 'Гражданство через депозит, облигации или фонды'], ['$200 000', 'ВНЖ через недвижимость'], ['$150 000', 'Новый ВНЖ инвестора (депозиты, облигации, фонды)']],
        'read' => 'Читать полное руководство', 'guide_url' => '/blog/ru/turkish-citizenship-by-investment-2026/',
        'rules_h' => 'Правила, на которых основан результат',
        'rules_p' => 'Каждый результат выше опирается на эти четыре правила. Суммы указаны в долларах США или эквиваленте в другой иностранной валюте, по состоянию на 30 декабря 2026 года.',
        'rules_cols' => ['Путь', 'Минимум', 'Срок владения или срок ВНЖ', 'Правовая основа'],
        'rules' => [
            ['Гражданство Турции через недвижимость', '$400 000 — один объект или несколько вместе', '3 года, запрет продажи отмечается в тапу', 'Регламент к Закону о гражданстве, ст. 20; порог повышен с $250 000 Указом президента № 5554 (Официальная газета от 13 мая 2022 г.), действует с 13 июня 2022 г.'],
            ['Гражданство Турции через банковский депозит, гособлигации, паи фондов или частную пенсионную систему', '$500 000', '3 года', 'Регламент к Закону о гражданстве, ст. 20; паи фондов — по правилам Совета по рынкам капитала (SPK); пенсионный путь добавлен Указом № 5554'],
            ['ВНЖ через покупку жилья', '$200 000 — считается по цене продажи, указанной в тапу', 'Краткосрочный ВНЖ; при продлении действует то же правило $200 000', 'Закон № 6458, ст. 31(1)(j); $200 000 для жилья, приобретённого с 16 октября 2023 г. (изменение Миграционной службы, сообщено 30 октября 2023 г.)'],
            ['ВНЖ инвестора без покупки недвижимости', '$150 000 — ВНЖ на 3 года; $200 000 — на 5 лет', 'Не меньше половины срока ВНЖ: 18 или 30 месяцев', 'Указ президента № 11994 от 17 ноября 2026 г. (Официальная газета от 18 ноября 2026 г.)'],
        ],
        'checks_h' => 'Семь условий, при которых покупка засчитывается',
        'checks_p' => 'Одного бюджета $400 000 мало. Покупка подходит для гражданства Турции, только если условиям отвечают продавец, титул, цена, оплата и сам заявитель. Условия проверены 30 декабря 2026 года.',
        'checks_cols' => ['Условие', 'Подходит', 'Не подходит', 'Подробнее'],
        'checks' => [
            ['Продавец', 'Гражданин Турции или турецкая компания', 'Жильё, записанное на иностранца; жильё, которое иностранец передал турецкому владельцу за последние три года; покупка у ваших турецких родственников первой степени или их компании', ['/blog/ru/turkish-citizenship-by-investment-2026/', 'Гражданство за инвестиции']],
            ['Прежнее использование', 'Объект, который не использовали для гражданства', 'Объект, уже использованный в другом заявлении на гражданство', ['/blog/ru/sell-property-after-turkish-citizenship/', 'Продажа после гражданства']],
            ['Титул', 'Полная собственность (kat mülkiyeti), строительный сервитут (kat irtifakı) или земля с законно построенным зданием', 'Пустые участки и поля', ['/blog/ru/buy-land-in-istanbul/', 'Покупка земли в Стамбуле']],
            ['Объект целиком', 'Один иностранец покупает весь объект; несколько целых объектов можно сложить', 'Доля или одно жильё, которое покупают вместе двое и больше иностранцев, даже если одна доля стоит $400 000', ['/blog/ru/shared-title-deed-turkey/', 'Долевое тапу']],
            ['Три суммы', 'Заявленная цена, лицензированная оценка и валюта, проданная банку (DAB), — каждая не меньше $400 000', 'Одна из трёх сумм ниже: в расчёт идёт наименьшая', ['/blog/ru/turkish-citizenship-valuation-report/', 'Отчёт об оценке']],
            ['Оплата', 'Валюта продана банку в Турции до переоформления, есть заверенная квитанция о том, что деньги дошли до продавца', 'Наличные или деньги, которые дошли до продавца не через банк', ['/blog/ru/turkey-secure-payment-system-property-sales/', 'Система безопасных платежей']],
            ['Заявитель', 'Архивная проверка не выявила препятствий по национальной безопасности и общественному порядку', 'Отрицательный результат: в гражданстве отказывают при любом объекте (инструкция NVİ, статья 8)', ['/blog/ru/turkish-citizenship-revoked/', 'Почему отзывают гражданство']],
        ],
        'checks_note' => ['Для ВНЖ через недвижимость правила другие: жильё должно быть жилым, использоваться вами, стоить в тапу не меньше $200 000 и находиться по адресу, открытому для новых заявлений.', '/blog/ru/closed-areas-residence-permit-istanbul/', 'Как проверить адрес'],
        'ex_h' => 'Три примера результата',
        'ex_p' => 'Условные случаи, а не истории клиентов: что покажет проверка для трёх типичных бюджетов и почему.',
        'ex' => [
            ['Пример 1: $420 000, готовая квартира, семья из четырёх человек', 'Результат: путь к гражданству. Готовая квартира, купленная у турецкого собственника или компании, подходит, если заявленная цена, оценка и сумма, конвертированная в банке (справка DAB), каждая достигает $400 000. Оба родителя и двое детей до 18 лет входят в одно досье, а в тапу вносится запрет продажи на 3 года. К этому добавляется сбор за тапу — 4% от заявленной цены, то есть $16 800 при $420 000; по закону 2% платит покупатель и 2% продавец.'],
            ['Пример 2: $250 000, планы жить в Стамбуле', 'Результат: ВНЖ через недвижимость, но не гражданство. Жильё, приобретённое с 16 октября 2023 года, подходит, если цена продажи в тапу составляет не меньше $200 000 по курсу продажи Центробанка на дату регистрации. Отчёт об оценке эту цену не заменяет, поэтому указывайте реальную цену. Сначала проверьте, открыт ли адрес для новых заявлений на ВНЖ. Альтернатива: $200 000 на депозите, в облигациях, паях фондов или в частной пенсионной системе дают ВНЖ инвестора на 5 лет без покупки.'],
            ['Пример 3: $170 000, покупать пока не планируете', 'Результат: ВНЖ инвестора. $150 000 на депозите в турецком банке, в гособлигациях, паях фондов недвижимости или венчурных фондов либо в частной пенсионной системе дают ВНЖ на 3 года; деньги должны оставаться на месте не меньше 18 месяцев. Покупка жилья с таким бюджетом ВНЖ не даёт: путь через недвижимость начинается с $200 000. На 30 декабря 2026 года опубликованного порядка подачи заявлений от МВД мы всё ещё не нашли, поэтому дождитесь его до перевода денег.'],
        ],
        'faq_h' => 'Вопросы о праве на гражданство и ВНЖ',
        'faq' => [
            ['Какова минимальная инвестиция для гражданства Турции в 2026 году?', '$400 000 в недвижимость с владением 3 года и отметкой о запрете продажи в тапу либо $500 000 на депозите в турецком банке, в гособлигациях, паях фондов недвижимости или венчурных фондов или в частной пенсионной системе — тоже на 3 года. Порог для недвижимости вырос с $250 000 до $400 000 13 июня 2022 года (Указ президента № 5554) и с тех пор не менялся.'],
            ['Даёт ли покупка жилья за $200 000 право на ВНЖ в Турции?', 'Да, для жилья, приобретённого с 16 октября 2023 года, в любом городе: цена продажи в тапу должна составлять не меньше $200 000 по курсу продажи Центробанка на дату регистрации. Жильё, купленное с 26 апреля 2022 по 15 октября 2023 года, по-прежнему оценивается по старым порогам: $75 000 в мегаполисах и $50 000 в остальных городах. Кроме того, адрес должен быть открыт для новых заявлений на ВНЖ.'],
            ['Ведёт ли ВНЖ инвестора за $150 000 к гражданству Турции?', 'Нет. Статья 4 Указа № 11994 устанавливает, что выданные по нему ВНЖ не рассматриваются по статье 12 Закона о гражданстве Турции — статье о гражданстве за инвестиции. Для паспорта через инвестиции по-прежнему нужны $400 000 в недвижимость или $500 000 в депозиты, облигации, паи фондов или частную пенсионную систему.'],
            ['Включается ли моя семья?', 'При гражданстве за инвестиции супруг(а) и дети до 18 лет входят в то же досье без дополнительных вложений. ВНЖ инвестора распространяется на супруга(у)-иностранца и на несовершеннолетних или находящихся на иждивении детей-иностранцев — ваших или супруга (Указ № 11994, статья 1). В досье на гражданство взрослые дети включаются, только если находятся на вашем иждивении.'],
            ['Могут ли двое купить одно жильё вместе и оба получить по нему гражданство?', 'Нет. Руководство кадастра (декабрь 2024 года) требует, чтобы один иностранец приобрёл весь объект; совместно купленное жильё не засчитывают, даже если одна доля стоит $400 000 (Bener Law Office, 22 декабря 2026 года). Супруги могут оформить жильё на основного заявителя: муж или жена и дети до 18 лет входят в то же досье.'],
            ['Нужно ли сначала выучить турецкий или пожить в Турции?', 'Нет. При гражданстве за инвестиции нет ни экзамена по турецкому, ни минимального срока проживания (Ongur & Partners, 22 сентября 2026 года). Но для сдачи отпечатков нужно приехать лично, и каждого заявителя проверяют по архивам на предмет национальной безопасности и общественного порядка.'],
        ],
        'rel_h' => 'Полезные материалы',
        'rel' => [
            ['/blog/ru/turkish-citizenship-by-investment-2026/', 'Гражданство Турции за инвестиции в 2026 году: путь через недвижимость за $400 000 шаг за шагом'],
            ['/blog/ru/turkish-citizenship-valuation-report/', 'Оценка недвижимости для гражданства: кто её делает, порог $400 000 и срок 12 месяцев'],
            ['/blog/ru/off-plan-property-turkish-citizenship/', 'Строящаяся недвижимость для гражданства: два законных пути и проверки до оплаты'],
            ['/blog/ru/turkey-residence-permit-150000-investor-2026/', 'ВНЖ инвестора от $150 000 в сравнении с покупкой жилья'],
            ['/blog/ru/buy-apartment-in-istanbul-as-a-foreigner/', 'Как купить квартиру в Стамбуле иностранцу: шаги, расходы и правила'],
            ['/blog/ru/closed-areas-residence-permit-istanbul/', 'Закрытые районы для ВНЖ в Стамбуле: как проверить адрес'],
            ['/blog/ru/title-deed-fee-turkey/', 'Сбор за ТАПУ в Турции: 4% и кто платит'],
            ['/turkey-property-tax-calculator/ru/', 'Калькулятор налога на недвижимость и сбора за ТАПУ'],
        ],
        'src_h' => 'Источники',
        'src' => [
            ['https://www.alomaliye.com/2022/05/13/turk-vatandasligi-kanunu-degisiklik-karar-sayisi-5554/', 'Указ президента № 5554, Официальная газета № 31834 от 13 мая 2022 г. (текст на сайте Alo Maliye, на турецком)'],
            ['https://spk.gov.tr/yatirimcilar/yabancilarin-yatirim-yapmak-suretiyle-istisnai-turk-vatandasligi-kazanimi', 'Совет по рынкам капитала (SPK): гражданство через паи фондов недвижимости или венчурных фондов (на турецком)'],
            ['https://www.cumhuriyet.com.tr/ekonomi/yabanciya-konut-satisinda-bir-sinirlama-daha-2135461', 'Cumhuriyet, 30 октября 2023 г.: порог $200 000 для ВНЖ по жилью, приобретённому с 16 октября 2023 г. (на турецком)'],
            ['https://www.diken.com.tr/yabanciya-yatirim-karsiligi-ikamet-150-bin-dolara-uc-200-bin-dolara-dort-yil/', 'Diken, 18 ноября 2026 г.: Указ № 11994 о ВНЖ для инвесторов (на турецком)'],
            ['https://www.gecmezhukuk.com/yabanci-yatirimci-ikamet-izni-11994/', 'Geçmez Hukuk, 19 ноября 2026 г.: Указ № 11994, статьи 3–5 (на турецком)'],
            ['https://www.mizan.com.tr/2026/12/03/yabanci-yatirimcilara-duzenlenecek-ikamet-izinlerine-dair-karar-karar-sayisi-11994/', 'Mizan, 3 декабря 2026 г.: полный текст Указа № 11994, статьи 1–6 (на турецком)'],
            ['https://www.tkgm.gov.tr/sites/default/files/2024-12/Kilavuz-2.pdf', 'Кадастр (TKGM), руководство, декабрь 2024 г.: покупка ради гражданства, весь объект приобретает один иностранец (на турецком)'],
            ['https://www.legal500.com/intelligence/turkey/immigration/citizenship-by-real-estate-pitfalls-in-t%C3%BCrkiye', 'Bener Law Office на Legal 500, 22 декабря 2026 г.: гражданство через недвижимость, виды титула, прежнее использование, совместная собственность (на английском)'],
            ['https://nvi.gov.tr/kurumlar/nvi.gov.tr/mevzuat/nufusmevzuat/talimat/yabanci-yatirimcilarin-istisnai-olarak-turk-vatandasligini-kazanmalarina-iliskin-usul-ve-esaslar.pdf', 'Управление по делам населения и гражданства (NVİ): инструкция о гражданстве инвесторов, статья 8 об архивной проверке (на турецком)'],
            ['https://www.legal500.com/intelligence/turkey/immigration/how-to-get-turkish-citizenship-by-investment-in-turkey-(2026)', 'Ongur & Partners на Legal 500, 22 сентября 2026 г.: ни экзамена по языку, ни срока проживания (на английском)'],
        ],
        'src_note' => 'Правила проверены 30 декабря 2026 года. Общая информация, а не юридическая консультация.',
        'crumb' => 'Проверка права',
        'wa_text' => 'Здравствуйте, Land Istanbul! Я прошёл(ла) проверку права на гражданство Турции и хочу получить консультацию.',
    ];
    $all = ['en' => $en, 'ar' => $ar, 'ru' => $ru];
    return $all[$lang] ?? $en;
}

function build_eligibility_page_html($lang) {
    $t = le_t($lang);
    $url = le_url($lang);
    $alternates = ['en' => le_url('en'), 'ar' => le_url('ar'), 'ru' => le_url('ru')];
    $wa = 'https://wa.me/' . WHATSAPP_NUMBER . '?text=' . rawurlencode($t['wa_text']);
    $h = function ($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); };
    $faq = [];
    foreach ($t['faq'] as $f) $faq[] = ['@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]]];
    $schema = json_encode(['@context' => 'https://schema.org', '@graph' => [
        ['@type' => 'WebApplication', 'name' => $t['h1'], 'description' => $t['description'], 'url' => $url, 'inLanguage' => $lang,
         'applicationCategory' => 'UtilitiesApplication', 'operatingSystem' => 'All', 'isAccessibleForFree' => true,
         'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'USD'],
         'publisher' => ['@type' => 'RealEstateAgent', 'name' => 'Land Istanbul', 'url' => SITE_URL . '/']],
        li_crumbs_ld($crumbs = [['Land Istanbul', '/'], [$t['crumb'], $url]]),
        ['@type' => 'FAQPage', 'mainEntity' => $faq],
    ]], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG);

    $html = page_head($t['seo_title'] . ' | Land Istanbul', $t['description'], $url, SITE_URL . '/og-image.png', [
        'lang' => $lang, 'alternates' => $alternates, 'type' => 'website',
    ]);
    $html .= '<script type="application/ld+json">' . $schema . '</script>';
    $html .= '<main class="le"><section class="le-hero"><div class="lv-wrap">';
    $html .= li_crumbs_html($crumbs, $lang) . '<div class="li-lang-switch">';
    foreach ($alternates as $l => $u) {
        $name = li_t($l)['lang_name'];
        $html .= $l === $lang ? '<span class="is-current">' . htmlspecialchars($name) . '</span>' : '<a href="' . htmlspecialchars(str_replace(SITE_URL, '', $u)) . '" hreflang="' . $l . '">' . htmlspecialchars($name) . '</a>';
    }
    $html .= '</div><span class="lv-tag">' . htmlspecialchars($t['tag']) . '</span><h1>' . htmlspecialchars($t['h1']) . '</h1><p class="lv-lead">' . htmlspecialchars($t['lead']) . '</p></div></section>';

    // quiz
    $html .= '<section class="le-quiz-wrap"><div class="lv-wrap"><div class="le-quiz" id="le-quiz" data-lang="' . $lang . '">';
    $html .= '<div class="le-bar"><i></i></div>';
    foreach ($t['q'] as $i => $q) {
        $html .= '<fieldset class="le-q" data-key="' . $q[0] . '"' . ($i ? ' hidden' : '') . '><legend><small>' . htmlspecialchars($t['step']) . ' ' . ($i + 1) . '/' . count($t['q']) . '</small>' . htmlspecialchars($q[1]) . '</legend><div class="le-opts">';
        foreach ($q[2] as $opt) {
            $html .= '<button type="button" class="le-opt" data-v="' . $opt[0] . '">' . htmlspecialchars($opt[1]) . '</button>';
        }
        $html .= '</div></fieldset>';
    }
    $html .= '<div class="le-result" hidden><div class="le-verdict"><span class="le-badge"></span><h2></h2></div><ul class="le-points"></ul>';
    $html .= '<p class="le-disc">' . htmlspecialchars($t['r']['disclaimer']) . '</p>';
    $html .= '<div class="le-form"><h3></h3><p>' . htmlspecialchars($t['r']['form_p']) . '</p>';
    $html .= '<form class="li-lead-form" method="post" action="/mail.php" novalidate data-ok="' . htmlspecialchars($t['ok']) . '" data-err="' . htmlspecialchars($t['err']) . '" data-need="' . htmlspecialchars($t['need']) . '" data-sending="' . htmlspecialchars($t['sending']) . '">';
    $html .= '<input type="hidden" name="source" value="' . htmlspecialchars($url) . '"><input type="hidden" name="lang" value="' . $lang . '"><input type="hidden" name="interest" value="Turkish citizenship by investment">';
    foreach ($t['q'] as $q) $html .= '<input type="hidden" name="p_' . $q[0] . '" value="">';
    $html .= '<input type="hidden" name="p_result" value="">';
    $html .= '<div class="li-hp" aria-hidden="true"><input type="text" name="website" tabindex="-1" autocomplete="off"></div>';
    $html .= '<input type="text" name="name" placeholder="' . htmlspecialchars($t['name']) . '" aria-label="' . htmlspecialchars($t['name']) . '" autocomplete="name">';
    $html .= '<div class="lv-two"><input type="tel" name="phone" dir="ltr" placeholder="' . htmlspecialchars($t['phone']) . '" aria-label="' . htmlspecialchars($t['phone']) . '" autocomplete="tel"><input type="email" name="email" placeholder="' . htmlspecialchars($t['email']) . '" aria-label="' . htmlspecialchars($t['email']) . '" autocomplete="email"></div>';
    $html .= '<button type="submit" class="li-submit">' . htmlspecialchars($t['send']) . '</button><p class="li-status" role="status" aria-live="polite"></p><p class="li-privacy">' . htmlspecialchars($t['privacy']) . '</p></form>';
    $html .= '<a class="lv-wa" href="' . htmlspecialchars($wa) . '" target="_blank" rel="noopener" data-track="whatsapp">WhatsApp</a></div>';
    $html .= '<button type="button" class="le-restart">' . htmlspecialchars($t['restart']) . '</button></div>';
    $html .= '</div></div></section>';

    // facts
    $html .= '<section class="lv-band"><div class="lv-wrap"><h2>' . htmlspecialchars($t['facts_h']) . '</h2><div class="le-facts">';
    foreach ($t['facts'] as $f) $html .= '<div><b dir="ltr">' . htmlspecialchars($f[0]) . '</b><span>' . htmlspecialchars($f[1]) . '</span></div>';
    $html .= '</div><a class="lv-taxlink" href="' . htmlspecialchars($t['guide_url']) . '">' . htmlspecialchars($t['read']) . ' →</a></div></section>';

    // rules behind the result (static, crawlable, sourced)
    $html .= '<section class="pt-ex le-rules" id="rules"><div class="lv-wrap"><h2>' . $h($t['rules_h']) . '</h2><p>' . $h($t['rules_p']) . '</p><div class="le-table"><table><thead><tr>';
    foreach ($t['rules_cols'] as $c) $html .= '<th scope="col">' . $h($c) . '</th>';
    $html .= '</tr></thead><tbody>';
    foreach ($t['rules'] as $r) {
        $html .= '<tr><th scope="row">' . $h($r[0]) . '</th>';
        for ($k = 1; $k < count($r); $k++) $html .= '<td data-label="' . $h($t['rules_cols'][$k]) . '">' . $h($r[$k]) . '</td>';
        $html .= '</tr>';
    }
    $html .= '</tbody></table></div></div></section>';

    // checks that decide whether a purchase counts (30 Dec 2026); last column links to the matching guide
    $html .= '<section class="pt-ex le-rules" id="checks"><div class="lv-wrap"><h2>' . $h($t['checks_h']) . '</h2><p>' . $h($t['checks_p']) . '</p><div class="le-table"><table><thead><tr>';
    foreach ($t['checks_cols'] as $c) $html .= '<th scope="col">' . $h($c) . '</th>';
    $html .= '</tr></thead><tbody>';
    foreach ($t['checks'] as $r) {
        $html .= '<tr><th scope="row">' . $h($r[0]) . '</th>';
        for ($k = 1; $k < 3; $k++) $html .= '<td data-label="' . $h($t['checks_cols'][$k]) . '">' . $h($r[$k]) . '</td>';
        $html .= '<td data-label="' . $h($t['checks_cols'][3]) . '"><a href="' . $h($r[3][0]) . '">' . $h($r[3][1]) . '</a></td></tr>';
    }
    $html .= '</tbody></table></div><p class="pt-note">' . $h($t['checks_note'][0]) . ' <a href="' . $h($t['checks_note'][1]) . '">' . $h($t['checks_note'][2]) . '</a></p></div></section>';

    // worked examples (illustrative, labelled as examples)
    $html .= '<section class="pt-ex le-ex" id="examples"><div class="lv-wrap"><h2>' . $h($t['ex_h']) . '</h2><p>' . $h($t['ex_p']) . '</p>';
    foreach ($t['ex'] as $e) $html .= '<div class="pt-ex-dkv"><h3>' . $h($e[0]) . '</h3><p>' . $h($e[1]) . '</p></div>';
    $html .= '</div></section>';

    // FAQ (visible, matches schema), related guides, sources
    $html .= '<section class="pt-faq"><div class="lv-wrap"><h2>' . $h($t['faq_h']) . '</h2>';
    foreach ($t['faq'] as $f) $html .= '<details><summary>' . $h($f[0]) . '</summary><p>' . $h($f[1]) . '</p></details>';
    $html .= '<div class="pt-rel"><h3>' . $h($t['rel_h']) . '</h3><ul>';
    foreach ($t['rel'] as $r) $html .= '<li><a href="' . $h($r[0]) . '">' . $h($r[1]) . '</a></li>';
    $html .= '</ul></div><div class="pt-src le-src"><b>' . $h($t['src_h']) . '</b><ul>';
    foreach ($t['src'] as $s) $html .= '<li><a href="' . $h($s[0]) . '" target="_blank" rel="noopener">' . $h($s[1]) . '</a></li>';
    $html .= '</ul><p>' . $h($t['src_note']) . '</p></div></div></section>';
    $html .= '</main>';
    $html .= '<script>window.LE_T=' . json_encode($t['r'] + ['q' => $t['q']], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . ';</script>';
    $html .= '<script>' . le_js() . '</script>';
    $html .= page_footer();
    return $html;
}

function le_js() {
    return <<<'JS'
(function(){
  var T = window.LE_T, quiz = document.getElementById('le-quiz'); if (!quiz) return;
  var qs = quiz.querySelectorAll('.le-q'), res = quiz.querySelector('.le-result'), bar = quiz.querySelector('.le-bar i');
  var a = {}, i = 0;
  function track(n, p){ try { if (typeof gtag === 'function') gtag('event', n, p || {}); } catch (e) {} }
  function label(key, v){ for (var k = 0; k < T.q.length; k++) if (T.q[k][0] === key) for (var j = 0; j < T.q[k][2].length; j++) if (T.q[k][2][j][0] === v) return T.q[k][2][j][1]; return v; }
  function go(n){ qs.forEach(function(q, k){ q.hidden = k !== n; }); bar.style.width = (n / qs.length * 100) + '%'; i = n; }
  function li(text){ var el = document.createElement('li'); el.textContent = text; return el; }
  function result(){
    qs.forEach(function(q){ q.hidden = true; }); bar.style.width = '100%';
    var b = a.budget, route = (b === '400' || b === '500') ? 'cit' : b === '200' ? 'res' : b === '150' ? 'inv' : 'buy';
    var ul = res.querySelector('.le-points'); ul.innerHTML = '';
    var badge = res.querySelector('.le-badge');
    badge.className = 'le-badge le-' + route; badge.textContent = route === 'cit' ? '✓' : route === 'res' ? '≈' : 'i';
    res.querySelector('h2').textContent = T[route + '_h'];
    if (route === 'cit') {
      ul.appendChild(li(T[a.buy] || T.unsure)); ul.appendChild(li(T.rule400));
      if (b === '500') ul.appendChild(li(T.deposit));
      ul.appendChild(li(T['fam_' + (a.family || 'me')] || T.fam_me));
      ul.appendChild(li(T.time));
    } else if (route === 'res') { [T.res1, T.res2, T.res3, T.res4].forEach(function(x){ ul.appendChild(li(x)); }); }
    else if (route === 'inv') { [T.inv2, T.inv3, T.inv1].forEach(function(x){ ul.appendChild(li(x)); }); }
    else { [T.buy1, T.buy2].forEach(function(x){ ul.appendChild(li(x)); }); }
    res.querySelector('.le-form h3').textContent = route === 'cit' ? T.cta_cit : route === 'inv' ? T.cta_inv : T.cta_other;
    var f = res.querySelector('form');
    f.querySelector('[name=interest]').value = { cit: 'Turkish citizenship by investment', res: 'Residence permit by property', inv: 'Investor residence permit', buy: 'Buying an apartment' }[route];
    Object.keys(a).forEach(function(k){ var h = f.querySelector('[name=p_' + k + ']'); if (h) h.value = label(k, a[k]); });
    f.querySelector('[name=p_result]').value = route;
    res.hidden = false;
    track('eligibility_result', { route: route, language: quiz.dataset.lang });
    res.scrollIntoView({ behavior: 'smooth', block: 'start' });
  }
  quiz.querySelectorAll('.le-opt').forEach(function(btn){
    btn.addEventListener('click', function(){
      var q = btn.closest('.le-q'); a[q.dataset.key] = btn.dataset.v;
      q.querySelectorAll('.le-opt').forEach(function(o){ o.classList.toggle('on', o === btn); });
      if (i === 0) track('eligibility_start', { language: quiz.dataset.lang });
      setTimeout(function(){ if (i < qs.length - 1) go(i + 1); else result(); }, 180);
    });
  });
  quiz.querySelector('.le-restart').addEventListener('click', function(){ a = {}; res.hidden = true; quiz.querySelectorAll('.le-opt').forEach(function(o){ o.classList.remove('on'); }); go(0); });
  go(0);
})();
JS;
}

function write_eligibility_pages() {
    foreach (['en', 'ar', 'ru'] as $lang) {
        $dir = SITE_ROOT . '/turkish-citizenship-eligibility' . ($lang === 'en' ? '' : '/' . $lang);
        if (!is_dir($dir)) mkdir($dir, 0755, true);
        file_put_contents($dir . '/index.html', build_eligibility_page_html($lang));
    }
}
