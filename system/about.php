<?php
/**
 * About us + editorial policy page: /about-us/
 *
 * E-E-A-T trust page (claude-seo / claude-blog methodology): who is behind the site, the licence and how to
 * verify it, office, contact, how we work, and how our guides are researched, dated, corrected and disclosed.
 * Linked from the byline of every article, the footer line and the homepage. Facts only: nothing here may be
 * invented (no staff names, no client numbers, no awards) until the owner supplies them.
 */

function la_url() { return SITE_URL . '/about-us/'; }

function build_about_page_html() {
    $h = function ($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); };
    $url = la_url();
    $title = 'About Land Istanbul: Licensed Real Estate Broker';
    $desc = 'Who we are: Land Istanbul by Math Investment, licensed real estate broker (licence 3408945) in Beylikdüzü, Istanbul. How we work and how we write our guides.';

    $graph = [
        ['@type' => 'AboutPage', '@id' => $url . '#page', 'url' => $url, 'name' => $title, 'description' => $desc,
         'inLanguage' => 'en', 'about' => ['@id' => SITE_URL . '/#agency'], 'isPartOf' => ['@type' => 'WebSite', 'url' => SITE_URL . '/', 'name' => 'Land Istanbul']],
        ['@type' => 'RealEstateAgent', '@id' => SITE_URL . '/#agency', 'name' => 'Land Istanbul', 'alternateName' => 'Land Istanbul by Math Investment',
         'url' => SITE_URL . '/', 'logo' => SITE_URL . '/logo.png', 'image' => SITE_URL . '/og-image.png',
         'telephone' => '+905468916349', 'email' => 'info@landistanbul.com', 'foundingDate' => '2001',
         'address' => ['@type' => 'PostalAddress', 'streetAddress' => 'Kavaklı, Olimpiyat Cd. No:58', 'addressLocality' => 'Beylikdüzü', 'addressRegion' => 'İstanbul', 'postalCode' => '34520', 'addressCountry' => 'TR'],
         'hasMap' => LI_MAPS_URL, 'areaServed' => ['@type' => 'City', 'name' => 'Istanbul'], 'taxID' => LI_TAX_ID,
         'knowsLanguage' => ['en', 'tr'],
         'hasCredential' => ['@type' => 'EducationalOccupationalCredential', 'credentialCategory' => 'license',
             'name' => 'Taşınmaz Ticareti Yetki Belgesi (real estate trade licence) No. ' . LI_LICENCE_NO,
             'recognizedBy' => ['@type' => 'GovernmentOrganization', 'name' => 'Republic of Türkiye Ministry of Trade', 'url' => 'https://ticaret.gov.tr/']],
         'parentOrganization' => ['@type' => 'Organization', 'name' => 'Math Investment', 'alternateName' => 'Mat Yatırım', 'taxID' => LI_TAX_ID],
         'sameAs' => ['https://www.instagram.com/mathinvestment/', 'https://www.tiktok.com/@land.istanbul', 'https://www.youtube.com/channel/UCVakVBqWVqEAEUuf-Dw5VUg']],
        ['@type' => 'BreadcrumbList', 'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Land Istanbul', 'item' => SITE_URL . '/'],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'About us', 'item' => $url]]],
    ];
    $schema = json_encode(['@context' => 'https://schema.org', '@graph' => $graph], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

    $GLOBALS['LI_PAGE_LANG'] = 'en';
    $o = page_head($title, $desc, $url, SITE_URL . '/og-image.png', ['lang' => 'en', 'type' => 'website']);
    $o .= '<script type="application/ld+json">' . $schema . '</script>';
    $o .= '<main class="la-wrap"><article class="blog-content-wrap la">';
    $o .= '<span class="section-tag">About us</span><h1>About Land Istanbul</h1>';
    $o .= '<p class="blog-excerpt">Land Istanbul is the real estate brand of Math Investment (Mat Yatırım), a licensed real estate broker with an office in Beylikdüzü, on the European side of Istanbul. We help foreign buyers and sellers with apartments, land, Turkish citizenship and residence permits by property investment, and free property valuations.</p>';

    $o .= '<h2>Our history</h2>';
    $o .= '<p>We entered real estate consultancy in Istanbul in 2001. Since 2005 we have consulted on more than 50 construction projects, and in 2013 we led the construction and marketing of a 1,200-flat housing project. Today we work with foreign and Turkish investors on construction, marketing and consultancy, with an office in Beylikdüzü.</p>';
    $o .= '<h2>Our licence and how to check it</h2>';
    $o .= '<p>In Türkiye only businesses holding a real estate trade licence (<i>Taşınmaz Ticareti Yetki Belgesi</i>) issued by the Ministry of Trade may act as estate agents. Ours is:</p>';
    $o .= '<table class="la-facts"><tbody>'
        . '<tr><th scope="row">Company</th><td>Math Investment (Mat Yatırım), trading as Land Istanbul</td></tr>'
        . '<tr><th scope="row">Real estate trade licence</th><td>No. ' . $h(LI_LICENCE_NO) . ', Ministry of Trade</td></tr>'
        . '<tr><th scope="row">Tax ID</th><td>' . $h(LI_TAX_ID) . '</td></tr>'
        . '<tr><th scope="row">Office</th><td><a href="' . $h(LI_MAPS_URL) . '" target="_blank" rel="noopener">' . $h(LI_ADDRESS) . '</a></td></tr>'
        . '<tr><th scope="row">Phone / WhatsApp</th><td><a href="https://wa.me/' . WHATSAPP_NUMBER . '">+90 546 891 63 49</a></td></tr>'
        . '<tr><th scope="row">Email</th><td><a href="mailto:info@landistanbul.com">info@landistanbul.com</a></td></tr>'
        . '</tbody></table>';
    $o .= '<p>You can verify any estate agent\'s licence yourself on the Ministry of Trade\'s Real Estate Trade Information System (TTBS): <a href="https://ttbs.gtb.gov.tr/Home/BelgeSorgula" target="_blank" rel="noopener">ttbs.gtb.gov.tr, licence check</a>. We recommend doing this before you work with any agent in Türkiye, including us. Since 2024, property listings on Turkish portals can only be published by licensed businesses authorised by the owner through the Ministry\'s electronic listing verification system (EİDS).</p>';

    $o .= '<h2>What we do</h2><ul>'
        . '<li><b>Buying for foreigners:</b> apartments, land and commercial property in Istanbul, from shortlist to title deed.</li>'
        . '<li><b>Citizenship and residence:</b> property that qualifies for Turkish citizenship by investment, and the residence permit routes for investors.</li>'
        . '<li><b>Selling:</b> pricing, marketing and the sale of property owned by foreigners, including the tax side. <a href="/free-property-valuation/">Free property valuation</a>.</li>'
        . '<li><b>Free tools:</b> the <a href="/turkey-property-tax-calculator/">property tax and title deed fee calculator</a>, the <a href="/tax-calculator/">capital gains tax calculator</a> and the <a href="/turkish-citizenship-eligibility/">citizenship and residence eligibility check</a>.</li>'
        . '</ul>';

    $o .= '<h2>How we work</h2><ol>'
        . '<li><b>Free consultation</b> on WhatsApp, by phone or at our office: budget, area and goal.</li>'
        . '<li><b>Shortlist and viewings</b> in person, or by live video call if you are abroad.</li>'
        . '<li><b>Checks and negotiation:</b> before you pay anything we check the title deed (tapu), debts and zoning, and negotiate the price.</li>'
        . '<li><b>Title deed and after:</b> we accompany you to the land registry and help with residence or citizenship, utilities and rental.</li>'
        . '</ol>';
    $o .= '<p>Clients rate us 5.0 on Google. <a href="' . $h(LI_MAPS_URL) . '" target="_blank" rel="noopener">Read our Google reviews</a>.</p>';

    $o .= '<h2 id="editorial-policy">How we write our guides</h2>';
    $o .= '<p>Our <a href="/blog/">guides</a> are written for foreign buyers and sellers who need to understand Turkish rules before they act. Every guide follows the same rules:</p><ul>'
        . '<li><b>Primary sources first.</b> Figures, rates and legal rules come from official sources: the Official Gazette (Resmî Gazete), the Revenue Administration (GİB), the Land Registry (TKGM), the Presidency of Migration Management, the Ministry of Trade and TÜİK. Each guide links the sources it relies on.</li>'
        . '<li><b>Dated and updated.</b> Every guide shows its publication date. When a rule or figure changes we update the guide and show an "Updated" date; we never change a date without changing the content.</li>'
        . '<li><b>No invented numbers.</b> We do not publish prices, returns, testimonials or guarantees we cannot source. Worked examples are labelled as examples.</li>'
        . '<li><b>AI-assisted, source-checked.</b> We use AI tools to help research and draft our guides. The facts in each guide are checked against the official sources it links to before it is published.</li>'
        . '<li><b>Not legal or tax advice.</b> Our guides are general information. For a decision about your own case, ask a lawyer or a certified accountant (SMMM); we can introduce you to one.</li>'
        . '<li><b>Corrections.</b> If you spot an error, email <a href="mailto:info@landistanbul.com">info@landistanbul.com</a> and we will correct it and update the date.</li>'
        . '</ul>';

    $o .= '<div class="la-cta"><a class="lp-wa" href="https://wa.me/' . WHATSAPP_NUMBER . '?text=' . rawurlencode('Hello Land Istanbul, I would like a free consultation.') . '" target="_blank" rel="noopener" data-track="whatsapp">Chat on WhatsApp</a> <a class="lp-val" href="/free-property-valuation/">Free valuation</a></div>';
    $o .= '</article></main>';
    $o .= page_footer();
    return $o;
}

function write_about_page() {
    $dir = SITE_ROOT . '/about-us';
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    file_put_contents($dir . '/index.html', build_about_page_html());
}
