<?php
/**
 * Web fonts from our own domain (/fonts/, installed from system/fonts/), used by page_head() and the tax calculator.
 *
 * Why (23 Dec 2026, roadmap Phase 1 "Core Web Vitals"): the Google Fonts stylesheet blocked the first paint and the late font
 * swap moved the page: CLS 0.21 on guides and 0.14 on /tax-calculator/ on a simulated slow phone (target < 0.1). Now the
 * @font-face rules are inline and "LI Condensed" (Arial) / "LI Condensed R" (Android's Roboto) are system fonts resized to the
 * width of Roboto Condensed, measured on our own article text, so the swap no longer re-wraps lines. No preload for EN/RU: it
 * competed with the cover image (LCP +0.2 s). Arabic has no such fallback, so its fonts are preloaded.
 * Fonts: Roboto Condensed and Cairo, SIL Open Font License 1.1 (system/fonts/OFL-LICENSES.txt).
 * The font stacks that use them are in blog-extra.css (body) and tc_css() in taxcalc.php.
 * Subsets (tools: pyftsubset, weights 300-900 / 400-900, only the characters our languages use): 34 KB Latin, 4 KB Turkish letters
 * and the lira sign, 21 KB Cyrillic, 22 + 23 KB Cairo.
 * New font files need new names: browsers keep .woff2 files for a year (LI-CACHE in install.php).
 */
function li_fonts_head($lang = 'en') {
    $o = '';
    if ($lang === 'ar') foreach (['cairo-arabic', 'cairo-latin'] as $f) $o .= '<link rel="preload" href="/fonts/' . $f . '-1.woff2" as="font" type="font/woff2" crossorigin>' . "\n";
    $face = function ($family, $weights, $file, $range) {
        return "@font-face{font-family:'$family';font-style:normal;font-display:swap;font-weight:$weights;src:url(/fonts/$file-1.woff2) format('woff2');unicode-range:$range}";
    };
    $latin = 'U+0000-00FF,U+0131,U+0152-0153,U+02BB-02BC,U+02C6,U+02DA,U+02DC,U+0304,U+0308,U+0329,U+2000-206F,U+20AC,U+2122,U+2191,U+2193,U+2212,U+2215,U+FEFF,U+FFFD';
    $css = $face('Roboto Condensed', '300 900', 'roboto-condensed-latin', $latin)
        . $face('Roboto Condensed', '300 900', 'roboto-condensed-turkish', 'U+011E-011F,U+0130,U+015E-015F,U+20BA')
        . $face('Roboto Condensed', '300 900', 'roboto-condensed-cyrillic', 'U+0301,U+0400-045F,U+0490-0491,U+2116');
    if ($lang === 'ar') {
        $css .= $face('Cairo', '400 900', 'cairo-arabic', 'U+0600-06FF,U+0750-077F,U+08A0-08FF,U+200C-200E,U+FB50-FDFF,U+FE70-FEFC')
            . $face('Cairo', '400 900', 'cairo-latin', $latin);
    }
    // size-adjust = our text in Roboto Condensed / in the system font; the overrides keep the same line box.
    $fb = function ($family, $weights, $locals, $size) {
        return "@font-face{font-family:'$family';font-weight:$weights;src:" . implode(',', array_map(function ($l) { return "local('$l')"; }, $locals))
            . ";size-adjust:$size%;ascent-override:" . round(92.8 / $size * 100) . '%;descent-override:' . round(24.4 / $size * 100) . '%;line-gap-override:0%}';
    };
    $css .= $fb('LI Condensed', '100 599', ['Arial', 'ArialMT', 'Liberation Sans'], 90) . $fb('LI Condensed', '600 900', ['Arial Bold', 'Arial-BoldMT', 'Liberation Sans Bold'], $lang === 'ru' ? 84.5 : 83)
        . $fb('LI Condensed R', '100 599', ['Roboto', 'Roboto-Regular'], 90) . $fb('LI Condensed R', '600 900', ['Roboto Bold', 'Roboto-Bold'], 89);
    return $o . '<style>' . $css . "</style>\n";
}

/** The font tags used until 23 Dec 2026. IndexNow compares pages as if these were still there, so a font change alone does not
 *  resubmit every URL (li_indexnow in install.php). */
function li_fonts_head_old($lang, $page) {
    if ($page === 'tax') return '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\n"
        . '<link href="https://fonts.googleapis.com/css2?family=Roboto+Condensed:wght@300;400;500;700;900' . ($lang === 'ar' ? '&family=Cairo:wght@400;600;700;900' : '') . '&display=swap" rel="stylesheet">' . "\n";
    return '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\n"
        . '<link href="https://fonts.googleapis.com/css2?family=Roboto+Condensed:wght@300;400;700;900&display=swap" rel="stylesheet">' . "\n"
        . ($lang === 'ar' ? '<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap" rel="stylesheet">' . "\n" : '');
}
