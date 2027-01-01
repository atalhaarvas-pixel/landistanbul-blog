<?php
/**
 * Land Istanbul autoblog installer.
 *
 * Runs on the Hostinger server after every Git pull of this repository (Composer post-install hook)
 * and can also be run by cron:  php /home/<user>/domains/landistanbul.com/public_html/autoblog/system/install.php
 *
 * 1. Backs up the original site files once (to /_private/backups).
 * 2. Rebuilds the tax calculator pages (EN/AR/RU, Turkish lira only).
 * 3. Patches the homepage (assets for the valuation promos, small HTML fixes, blog feed).
 * 4. Installs the system files from this repo (generator, valuation pages, mail handler, CSS, JS) when they changed.
 * 5. Copies post images to /blog-images/auto/, flattens posts/*.json into /_private/blog-auto.json.
 * 6. Regenerates all blog pages, indexes, valuation pages and the sitemap.
 * 7. Shrinks oversized blog images (originals kept in /_private/backups/blog-images/).
 * 8. Writes /_private/autoblog-status.json so the result can be checked remotely.
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit;
}

$force = in_array('--force', $argv ?? [], true);
$repo = dirname(__DIR__);
$site = dirname($repo);
$priv = $site . '/_private';
$log = [];
$errors = [];

function li_log($msg) {
    global $log;
    $log[] = $msg;
    echo '[autoblog] ' . $msg . PHP_EOL;
}

function li_ensure_private($dir) {
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    $ht = $dir . '/.htaccess';
    if (!file_exists($ht)) {
        file_put_contents($ht, "<IfModule mod_authz_core.c>\n  Require all denied\n</IfModule>\n<IfModule !mod_authz_core.c>\n  Order allow,deny\n  Deny from all\n</IfModule>\n");
    }
}

function li_write_atomic($to, $content) {
    if (!is_dir(dirname($to))) mkdir(dirname($to), 0755, true);
    $tmp = $to . '.tmp-' . getmypid();
    if (file_put_contents($tmp, $content) === false) throw new RuntimeException("write failed: $to");
    if (!rename($tmp, $to)) throw new RuntimeException("rename failed: $to");
}

function li_copy_if_changed($from, $to) {
    if (!file_exists($from)) return false;
    if (file_exists($to) && md5_file($from) === md5_file($to)) return false;
    li_write_atomic($to, file_get_contents($from));
    return true;
}

function li_backup_once($src, $dst) {
    if (file_exists($src) && !file_exists($dst)) {
        if (!is_dir(dirname($dst))) mkdir(dirname($dst), 0755, true);
        copy($src, $dst);
        li_log('backup: ' . basename($dst));
    }
}

function li_git_head($repo) {
    $head = @file_get_contents($repo . '/.git/HEAD');
    if (!$head) return '';
    $head = trim($head);
    if (strpos($head, 'ref: ') === 0) {
        $ref = substr($head, 5);
        $sha = @file_get_contents($repo . '/.git/' . $ref);
        if ($sha) return trim($sha);
        $packed = @file_get_contents($repo . '/.git/packed-refs');
        if ($packed && preg_match('/^([0-9a-f]{40}) ' . preg_quote($ref, '/') . '$/m', $packed, $m)) return $m[1];
        return '';
    }
    return $head;
}

function li_inputs_hash($repo, $site) {
    $files = array_merge(glob($repo . '/posts/*.json') ?: [], glob($repo . '/images/*') ?: [], glob($repo . '/media/*') ?: [], glob($repo . '/system/*') ?: [],
        glob($repo . '/system/pages/*/*') ?: [], glob($repo . '/system/fonts/*') ?: [], glob($repo . '/data/*') ?: []);
    sort($files);
    $h = '';
    foreach ($files as $f) if (is_file($f)) $h .= basename($f) . md5_file($f);
    $bd = $site . '/blog-data.json';
    $h .= file_exists($bd) ? md5_file($bd) : '';
    return md5($h);
}

/** Cache-busting suffix for an image, from its content. */
function li_img_v($file) {
    return is_file($file) ? '?v=' . substr(md5_file($file), 0, 8) : '';
}

/** Validate one translation entry; returns list of problems. */
function li_validate_variant(array $v, $lang, $file) {
    $p = [];
    foreach (['slug', 'title', 'description', 'excerpt', 'body_html'] as $k) {
        if (empty($v[$k]) || !is_string($v[$k])) $p[] = "$file [$lang]: missing $k";
    }
    if (!empty($v['slug']) && !preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $v['slug'])) $p[] = "$file [$lang]: bad slug";
    return $p;
}

/** IndexNow: submit sitemap URLs whose page file is new or changed since the last successful submission. */
const LI_INDEXNOW_KEY = '04dd161ebc5840adb6f2346463302420';
function li_indexnow($site, $priv) {
    $keyFile = $site . '/' . LI_INDEXNOW_KEY . '.txt';
    if (!file_exists($keyFile)) file_put_contents($keyFile, LI_INDEXNOW_KEY);
    $sitemap = @file_get_contents($site . '/sitemap.xml');
    if (!$sitemap || !preg_match_all('~<loc>(https://landistanbul\.com/[^<]*)</loc>~', $sitemap, $m)) return;
    $stateFile = $priv . '/indexnow.json';
    $state = file_exists($stateFile) ? (json_decode(file_get_contents($stateFile), true) ?: []) : [];
    $changed = [];
    $now = [];
    $upgraded = false;
    foreach (array_unique($m[1]) as $url) {
        $path = parse_url($url, PHP_URL_PATH) ?: '/';
        $file = $site . $path . (substr($path, -1) === '/' ? 'index.html' : '');
        if (!is_file($file)) continue;
        // Compare without the ?v= cache-busting suffixes: a CSS/JS edit changed every page file and sent all 118 URLs as
        // "changed" (21 Dec 2026). Old state entries are plain file hashes; matching ones are converted without a resubmission.
        // Font tags are compared in their old form (li_fonts_head_old), so moving the fonts to our domain (23 Dec 2026) is no change.
        $fl = strpos($path, '/ar/') !== false ? 'ar' : (strpos($path, '/ru/') !== false ? 'ru' : 'en');
        // The same for the light card images: the old form of the card's <img> is compared.
        $cmp = str_replace([li_fonts_head($fl), "'LI Condensed','LI Condensed R',"], [li_fonts_head_old($fl, strpos($path, '/tax-calculator/') === 0 ? 'tax' : 'page'), ''], file_get_contents($file));
        $cmp = preg_replace('~/blog-images/cards/([A-Za-z0-9_-]+)\.webp(\?v=\w+)?(" alt="[^"]*") width="720" height="405"~', '/blog-images/auto/$1.jpg$3 width="1600" height="900"', $cmp);
        // The footer year follows the calendar (1 Jan 2027): a new year alone is not a page change.
        $cmp = preg_replace('~© \d{4} Land Istanbul~', '© 2026 Land Istanbul', $cmp);
        $h = 'n:' . md5(preg_replace('~\?v=[A-Za-z0-9]+~', '', $cmp));
        $now[$url] = $h;
        $old = $state[$url] ?? null;
        if ($old === $h) continue;
        if ($old === md5_file($file)) { $state[$url] = $h; $upgraded = true; continue; }
        $changed[] = $url;
    }
    if ($upgraded) file_put_contents($stateFile, json_encode($state, JSON_UNESCAPED_SLASHES));
    if (!$changed) return;
    $changed = array_slice($changed, 0, 1000);
    $body = json_encode(['host' => 'landistanbul.com', 'key' => LI_INDEXNOW_KEY, 'keyLocation' => 'https://landistanbul.com/' . LI_INDEXNOW_KEY . '.txt', 'urlList' => $changed], JSON_UNESCAPED_SLASHES);
    $code = 0;
    if (function_exists('curl_init')) {
        $ch = curl_init('https://api.indexnow.org/indexnow');
        curl_setopt_array($ch, [CURLOPT_POST => true, CURLOPT_POSTFIELDS => $body, CURLOPT_HTTPHEADER => ['Content-Type: application/json; charset=utf-8'], CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 15]);
        curl_exec($ch);
        $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
    } else {
        $ctx = stream_context_create(['http' => ['method' => 'POST', 'header' => "Content-Type: application/json; charset=utf-8\r\n", 'content' => $body, 'timeout' => 15, 'ignore_errors' => true]]);
        @file_get_contents('https://api.indexnow.org/indexnow', false, $ctx);
        if (isset($http_response_header[0]) && preg_match('~\s(\d{3})\s~', $http_response_header[0], $mm)) $code = (int) $mm[1];
    }
    if ($code === 200 || $code === 202) {
        foreach ($changed as $u) $state[$u] = $now[$u];
        file_put_contents($stateFile, json_encode($state, JSON_UNESCAPED_SLASHES));
        li_log('indexnow: submitted ' . count($changed) . ' URLs (HTTP ' . $code . ')');
    } else {
        li_log('indexnow: HTTP ' . $code . ' for ' . count($changed) . ' URLs, will retry next deploy');
    }
}

/** 1200 px WebP copies of the large homepage PNGs (originals stay; the homepage and legacy cards point to the copies). */
function li_home_webp($site) {
    if (!function_exists('imagewebp') || !function_exists('imagecreatefromstring')) return 0;
    $n = 0;
    foreach (['istanbul-aerial-view', 'tax_turkey', 'dubai-vs-istanbul-real-estate', 'istanbul-sultanahmet-historic', 'istanbul-bosphorus-illustration'] as $nm) {
        $png = $site . '/' . $nm . '.png'; $webp = $site . '/' . $nm . '.webp';
        if (!is_file($png) || (is_file($webp) && filemtime($webp) >= filemtime($png))) continue;
        $info = @getimagesize($png);
        if (!$info || $info[0] * $info[1] > 40000000) continue;
        // Some of these ".png" files are really JPEG or WebP inside: let GD detect the format.
        $src = @imagecreatefromstring(file_get_contents($png));
        if (!$src) continue;
        list($w, $h) = $info;
        $nw = min(1200, $w); $nh = (int)round($h * $nw / $w);
        $dst = imagecreatetruecolor($nw, $nh);
        imagecopyresampled($dst, $src, 0, 0, 0, 0, $nw, $nh, $w, $h);
        $tmp = $webp . '.tmp-' . getmypid() . '.webp';
        $ok = @imagewebp($dst, $tmp, 80);
        imagedestroy($src); imagedestroy($dst);
        if ($ok && filesize($tmp) > 0) { rename($tmp, $webp); $n++; li_log('webp: ' . $nm . ' ' . round(filesize($png) / 1024) . 'KB → ' . round(filesize($webp) / 1024) . 'KB'); }
        else @unlink($tmp);
    }
    return $n;
}

/** 720 px WebP copies of the article covers for the blog cards (1600 px JPEG covers were sent for ~380 px cards). */
function li_card_images($site) {
    if (!function_exists('imagewebp') || !function_exists('imagecreatefromjpeg')) return 0;
    $dir = $site . '/blog-images/cards';
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    $n = 0;
    foreach (glob($site . '/blog-images/auto/*-hero*.jpg') ?: [] as $jpg) {
        $webp = $dir . '/' . basename($jpg, '.jpg') . '.webp';
        if (is_file($webp) && filemtime($webp) >= filemtime($jpg)) continue;
        $src = @imagecreatefromjpeg($jpg);
        if (!$src) continue;
        $w = imagesx($src); $h = imagesy($src);
        $nw = min(720, $w); $nh = (int)round($h * $nw / $w);
        $dst = imagecreatetruecolor($nw, $nh);
        imagecopyresampled($dst, $src, 0, 0, 0, 0, $nw, $nh, $w, $h);
        $tmp = $webp . '.tmp-' . getmypid();
        $ok = @imagewebp($dst, $tmp, 78);
        imagedestroy($src); imagedestroy($dst);
        if ($ok && filesize($tmp) > 0) { rename($tmp, $webp); $n++; } else @unlink($tmp);
    }
    if ($n) li_log("card images: $n");
    return $n;
}

/** Shrink oversized images in /blog-images (not the generated /auto ones). */
function li_optimize_images($site, $priv, $maxPerRun = 12) {
    if (!function_exists('imagecreatefromjpeg') || !function_exists('getimagesize')) return 0;
    $done = file_exists($priv . '/optimized-images.json') ? (json_decode(file_get_contents($priv . '/optimized-images.json'), true) ?: []) : [];
    $count = 0;
    foreach (glob($site . '/blog-images/*.{jpg,jpeg,png,JPG,JPEG,PNG}', GLOB_BRACE) ?: [] as $file) {
        if ($count >= $maxPerRun) break;
        $name = basename($file);
        $size = filesize($file);
        if ($size < 700 * 1024 || (isset($done[$name]) && $done[$name] === $size)) continue;
        $info = @getimagesize($file);
        if (!$info) continue;
        list($w, $h, $type) = $info;
        if ($w * $h > 40000000) continue; // too large for safe memory use
        $src = $type === IMAGETYPE_PNG ? @imagecreatefrompng($file) : ($type === IMAGETYPE_JPEG ? @imagecreatefromjpeg($file) : null);
        if (!$src) continue;
        $maxW = 1600;
        $nw = $w > $maxW ? $maxW : $w;
        $nh = (int)round($h * $nw / $w);
        $dst = imagecreatetruecolor($nw, $nh);
        if ($type === IMAGETYPE_PNG) { imagealphablending($dst, false); imagesavealpha($dst, true); }
        imagecopyresampled($dst, $src, 0, 0, 0, 0, $nw, $nh, $w, $h);
        $tmp = $file . '.opt-' . getmypid();
        $ok = $type === IMAGETYPE_PNG ? imagepng($dst, $tmp, 9) : imagejpeg($dst, $tmp, 82);
        imagedestroy($src); imagedestroy($dst);
        if ($ok && filesize($tmp) < $size * 0.9) {
            li_backup_once($file, $priv . '/backups/blog-images/' . $name);
            rename($tmp, $file);
            $done[$name] = filesize($file);
            $count++;
            li_log('image optimized: ' . $name . ' ' . round($size / 1024) . 'KB → ' . round($done[$name] / 1024) . 'KB');
        } else {
            @unlink($tmp);
            $done[$name] = $size;
        }
    }
    file_put_contents($priv . '/optimized-images.json', json_encode($done, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
    return $count;
}

$status = [
    'ran_at' => date('c'),
    'commit' => li_git_head($repo),
    'ok' => false,
];

try {
    li_ensure_private($priv);
    li_ensure_private($priv . '/backups');

    // 1) One-time backups of the original files.
    $backups = [
        $site . '/admin/includes/generator.php' => $priv . '/backups/generator.php.orig',
        $site . '/mail.php' => $priv . '/backups/mail.php.orig',
        $site . '/sitemap.xml' => $priv . '/backups/sitemap.xml.orig',
        $site . '/blog/index.html' => $priv . '/backups/blog-index.html.orig',
        $site . '/index.html' => $priv . '/backups/index.html.orig',
        $site . '/tax-calculator/index.html' => $priv . '/backups/tax-calculator.html.orig',
    ];
    foreach ($backups as $src => $dst) li_backup_once($src, $dst);

    // 1b) Web fonts on our own domain (system/fonts.php), before any page that preloads them is written.
    require_once $repo . '/system/fonts.php';
    foreach (glob($repo . '/system/fonts/*') ?: [] as $f) {
        if (li_copy_if_changed($f, $site . '/fonts/' . basename($f))) li_log('font: ' . basename($f));
    }

    // 2) Tax calculator pages, EN/AR/RU, all amounts in lira (cheap; runs on every install).
    $taxData = $repo . '/data/tax-data.json';
    if (file_exists($taxData) && file_exists($repo . '/system/taxcalc.php')) {
        $data = json_decode(file_get_contents($taxData), true);
        if (!$data || empty($data['yiufe']) || empty($data['brackets'])) throw new RuntimeException('data/tax-data.json is invalid');
        require_once $repo . '/system/taxcalc.php';
        $n = write_taxcalc_pages($site, $data);
        if ($n) li_log("tax calculator pages updated: $n");
    }
    if (file_exists($site . '/fx-rates.json')) @unlink($site . '/fx-rates.json');

    // Homepage PNGs (0.3-2.5 MB each, PageSpeed "improve image delivery" 4.4 MB): 1200 px WebP copies, originals kept.
    // Made before the homepage patches so the page can point to them in the same run.
    li_home_webp($site);

    // 3) Homepage patches (idempotent).
    $indexFile = $site . '/index.html';
    if (file_exists($indexFile)) {
        $html = file_get_contents($indexFile);
        $orig = $html;
        $origFetch = "fetch('/blog-data.json?v=' + Date.now())";
        $newFetch = "fetch('/blog-feed.json?v=' + Date.now()).then(function(r){ return r.ok ? r : fetch('/blog-data.json?v=' + Date.now()); })";
        if (strpos($html, $newFetch) === false && strpos($html, $origFetch) !== false) $html = str_replace($origFetch, $newFetch, $html);
        if (strpos($html, '/site-boost.css') === false && stripos($html, '</head>') !== false) {
            $html = preg_replace('~</head>~i', "<link rel=\"stylesheet\" href=\"/site-boost.css?v=1\">\n</head>", $html, 1);
        }
        if (strpos($html, '/site-boost.js') === false && stripos($html, '</body>') !== false) {
            $html = preg_replace('~</body>~i', "<script src=\"/site-boost.js?v=1\" defer></script>\n</body>", $html, 1);
        }
        // Cache-busting for the homepage too (generated pages already use content hashes).
        $html = preg_replace('~/site-boost\.css\?v=[A-Za-z0-9]+~', '/site-boost.css?v=' . substr(md5_file($repo . '/system/site-boost.css'), 0, 10), $html);
        $html = preg_replace('~/site-boost\.js\?v=[A-Za-z0-9]+~', '/site-boost.js?v=' . substr(md5_file($repo . '/system/site-boost.js'), 0, 10), $html);
        // Owner's roadmap (20 Dec 2026): the menu names both calculators ("Calculators" dropdown on desktop, two links in the
        // mobile menu) instead of one "Tax Calculator" link to the capital gains page. Re-run safe: the old link text is gone after.
        $calcDd = '<span class="li-dd"><span class="li-dd-top" tabindex="0" aria-haspopup="true">Calculators</span><span class="li-dd-menu">'
            . '<a href="/turkey-property-tax-calculator/">Property tax calculator</a><a href="/tax-calculator/">Capital gains tax calculator</a></span></span>';
        $html = preg_replace('~(<div class="nav-links">(?:(?!</div>).)*?)<a href="/tax-calculator/">Tax Calculator</a>~s', '$1' . $calcDd, $html, 1);
        $html = preg_replace('~(<div id="mobile-menu">(?:(?!</div>).)*?)<a href="/tax-calculator/">Tax Calculator</a>~s', '$1<a href="/turkey-property-tax-calculator/">Property tax calculator</a>' . "\n  " . '<a href="/tax-calculator/">Capital gains tax calculator</a>', $html, 1);
        $html = str_replace('<button id="contact-submit" type="submit" id="contact-submit" type="submit" class="send-btn">', '<button id="contact-submit" type="submit" class="send-btn">', $html);
        $html = str_replace('© 2024 LAND ISTANBUL', '© 2026 LAND ISTANBUL', $html);
        $sortJs = "grid.insertBefore(frag, grid.firstChild);\n      /*LI-SORT*/ var all = Array.prototype.slice.call(grid.children); var dt = function(c){ var e = c.querySelector('.blog-date'); var d = e ? Date.parse(e.textContent) : NaN; return isNaN(d) ? 0 : d; }; all.sort(function(x, y){ return dt(y) - dt(x); }); all.forEach(function(c){ grid.appendChild(c); }); grid.style.scrollBehavior = 'auto'; grid.scrollLeft = 0; requestAnimationFrame(function(){ grid.scrollLeft = 0; grid.style.scrollBehavior = ''; });";
        if (strpos($html, '/*LI-SORT*/') === false) $html = str_replace('grid.insertBefore(frag, grid.firstChild);', $sortJs, $html);
        $html = str_replace('>Tüm Yazılar →</a>', '>All Articles →</a>', $html);
        // Brand: Land Istanbul by Math Investment (logo lockup, address, schema).
        if (strpos($html, 'li-logo-by') === false) {
            $html = preg_replace('~(<a class="logo"[^>]*>)\s*LAND ISTANBUL\s*(</a>)~', '$1<span class="li-logo-main">LAND ISTANBUL</span><span class="li-logo-by">by Math Investment</span>$2', $html);
        }
        $html = preg_replace('~<span>Office</span>\s*<p>Istanbul, Turkey</p>~', '<span>Office</span> <a href="https://www.google.com/maps/place//data=!4m2!3m1!1s0x14caa181dce03687:0xc7290e74b462666c" target="_blank" rel="noopener">Kavaklı, Olimpiyat Cd. No:58<br>34520 Beylikdüzü / İstanbul</a>', $html);
        $footLine = '<p class="li-foot-line">© ' . date('Y') . ' Land Istanbul (landistanbul.com) by Math Investment (Mat Yatırım) · Licence No. 3408945 · Tax ID 0850564655<br><a href="https://www.google.com/maps/place//data=!4m2!3m1!1s0x14caa181dce03687:0xc7290e74b462666c" target="_blank" rel="noopener">Kavaklı, Olimpiyat Cd. No:58, 34520 Beylikdüzü / İstanbul</a> · <a href="/about-us/">About us &amp; editorial policy</a></p>';
        $html = str_replace('<p>© 2026 LAND ISTANBUL. ALL RIGHTS RESERVED.</p>', $footLine, $html);
        $html = preg_replace('~<p class="li-foot-line">.*?</p>~s', $footLine, $html);
        $html = str_replace('"parentOrganization": { "@type": "Organization", "name": "Math Investment" },', '"parentOrganization": { "@type": "Organization", "name": "Math Investment", "alternateName": "Mat Yatırım", "taxID": "0850564655" }, "taxID": "0850564655",', $html);
        $html = str_replace('"alternateName": "LAND ISTANBUL",', '"alternateName": "Land Istanbul by Math Investment",', $html);
        $html = preg_replace('~"address": \{\s*"@type": "PostalAddress",\s*"addressLocality": "Istanbul",\s*"addressCountry": "TR"\s*\},~', '"address": { "@type": "PostalAddress", "streetAddress": "Kavaklı, Olimpiyat Cd. No:58", "addressLocality": "Beylikdüzü", "addressRegion": "İstanbul", "postalCode": "34520", "addressCountry": "TR" }, "telephone": "+905468916349", "email": "info@landistanbul.com", "hasMap": "https://www.google.com/maps/place//data=!4m2!3m1!1s0x14caa181dce03687:0xc7290e74b462666c", "parentOrganization": { "@type": "Organization", "name": "Math Investment", "alternateName": "Mat Yatırım", "taxID": "0850564655" }, "taxID": "0850564655",', $html);
        // Real social profiles (footer + schema sameAs).
        $social = '<div class="social-links">'
            . '<a href="https://www.instagram.com/mathinvestment/" target="_blank" rel="noopener" aria-label="Instagram">IG</a>'
            . '<a href="https://www.tiktok.com/@land.istanbul" target="_blank" rel="noopener" aria-label="TikTok">TT</a>'
            . '<a href="https://www.youtube.com/channel/UCVakVBqWVqEAEUuf-Dw5VUg" target="_blank" rel="noopener" aria-label="YouTube">YT</a>'
            . '<a href="https://wa.me/905468916349" target="_blank" rel="noopener" aria-label="WhatsApp" data-track="whatsapp">WA</a></div>';
        $html = preg_replace('~<div class="social-links">.*?</div>~s', $social, $html);
        $html = preg_replace('~"sameAs":\s*\[[^\]]*\]~', '"sameAs": ["https://www.instagram.com/mathinvestment/", "https://www.tiktok.com/@land.istanbul", "https://www.youtube.com/channel/UCVakVBqWVqEAEUuf-Dw5VUg"]', $html);
        // Language switcher (EN homepage, Arabic buyers' hub, Russian blog).
        if (strpos($html, 'li-langs') === false) {
            $langs = '<span class="li-langs"><a class="on" href="/" hreflang="en">EN</a><a href="/buy-property-in-turkey/ar/" hreflang="ar" lang="ar">عربي</a><a href="/blog/ru/" hreflang="ru" lang="ru">RU</a></span>';
            $html = preg_replace('~(<div class="nav-links">.*?)(<a href="#contact" class="nav-btn")~s', '$1' . $langs . "\n    " . '$2', $html, 1);
            $html = preg_replace('~(<div id="mobile-menu">.*?)(</div>)~s', '$1  <div class="li-langs li-langs-m"><a href="/">EN</a><a href="/buy-property-in-turkey/ar/" lang="ar">عربي</a><a href="/blog/ru/" lang="ru">RU</a></div>' . "\n" . '$2', $html, 1);
        }
        // Homepage order: Google reviews take the old "Our Services" slot (right after the hero/ticker);
        // Our Services moves down, followed by How we work + FAQ, before the contact section.
        // Re-run safe: blocks are removed and rebuilt every time; <!--LI-SVC-SLOT--> remembers the slot.
        $rev  = @file_get_contents($repo . '/system/home-reviews.html');
        $proc = @file_get_contents($repo . '/system/home-process.html');
        $html = preg_replace('~<!--LI-REVIEWS-->.*?<!--/LI-REVIEWS-->\s*~s', '', $html);
        $html = preg_replace('~<!--LI-PROCESS-->.*?<!--/LI-PROCESS-->\s*~s', '', $html);
        // Owner, 25 Dec 2026: "International buyers" and "Blogs" swap places. The blog cards now come right under the tools band
        // (before About); the country strip takes the old blog slot (after About). The strip used to be built by site-boost.js;
        // it is plain HTML now, so its nine country links are in the page source for every crawler.
        $intl = @file_get_contents($repo . '/system/home-countries.html');
        $html = preg_replace('~<!--LI-INTL-->.*?<!--/LI-INTL-->\s*~s', '', $html);
        if (preg_match('~(?:<!-- BLOGS -->\s*)?<section id="blogs">.*?</section>\s*~s', $html, $bm, PREG_OFFSET_CAPTURE)
            && preg_match('~(?:<!-- ABOUT -->\s*)?<section id="about">~', $html, $am, PREG_OFFSET_CAPTURE) && $bm[0][1] > $am[0][1]) {
            $html = substr_replace($html, '', $bm[0][1], strlen($bm[0][0]));
            $html = substr_replace($html, trim($bm[0][0]) . "\n\n  ", $am[0][1], 0);
        }
        $svc = '';
        if (preg_match('~(?:<!-- SERVICES -->\s*)?<section id="services">.*?</section>\s*~s', $html, $m)) {
            $svc = trim($m[0]);
            $repl = strpos($html, '<!--LI-SVC-SLOT-->') === false ? "<!--LI-SVC-SLOT-->\n\n  " : '';
            $html = str_replace($m[0], $repl, $html);
        }
        if ($rev && strpos($html, '<!--LI-SVC-SLOT-->') !== false) {
            $html = str_replace('<!--LI-SVC-SLOT-->', "<!--LI-SVC-SLOT-->\n  " . trim($rev), $html);
        }
        $before = trim(($intl ? trim($intl) . "\n\n  " : '') . ($svc ? $svc . "\n\n  " : '') . ($proc ? trim($proc) : ''));
        if ($before !== '') {
            $html = preg_replace_callback('~(?:<!-- [^>]*-->\s*)?<section id="contact">~', function ($m) use ($before) { return $before . "\n\n  " . $m[0]; }, $html, 1);
        }
        // 3D hero (owner design, 14 Dec 2026): replaces the photo slider + inline Inquiry Form. The form moves into a
        // compact card (#li-inq) that "Contact Us" opens; same form id/fields, so mail.php and the page script still work.
        $h3 = @file_get_contents($repo . '/system/home-hero-3d.html');
        if ($h3 && strpos($h3, '<!-- INQUIRY CARD') !== false) {
            list($heroPart, $cardPart) = explode('  <!-- INQUIRY CARD', $h3, 2);
            $cardPart = '  <!-- INQUIRY CARD' . rtrim($cardPart) . "\n  <!-- /INQUIRY CARD -->\n";
            $heroDone = false;
            $html = preg_replace_callback('~  <!-- HERO(?: \(3D, LI-HERO3D\))? -->\s*<section [^>]*id="home".*?(?=\s*<!-- TICKER -->)~s', function () use ($heroPart, &$heroDone) { $heroDone = true; return rtrim($heroPart); }, $html, 1);
            if ($heroDone) {
                $html = preg_replace('~  <!-- INQUIRY CARD.*?<!-- /INQUIRY CARD -->\n~s', '', $html);
                $html = preg_replace_callback('~<!-- ═══ MAIN PAGE ═══ -->~u', function ($m) use ($cardPart) { return $cardPart . "\n" . $m[0]; }, $html, 1);
                // Re-inserting the card left one more empty line above it on every run: keep at most one.
                $html = preg_replace('~(?:\n[ \t]*){3,}(  <!-- INQUIRY CARD)~', "\n\n$1", $html);
                $v3c = substr(md5_file($repo . '/system/hero-3d.css'), 0, 10);
                $v3j = substr(md5_file($repo . '/system/hero-3d.js'), 0, 10);
                $html = preg_replace('~<link rel="stylesheet" href="/hero-3d\.css\?v=[A-Za-z0-9]+">\n?~', '', $html);
                $html = preg_replace('~<script src="https://cdnjs\.cloudflare\.com/ajax/libs/three\.js/r128/three\.min\.js"[^>]*></script>\n?~', '', $html);
                $html = preg_replace('~<script src="/hero-3d\.js\?v=[A-Za-z0-9]+" defer></script>\n?~', '', $html);
                $html = preg_replace('~(<link rel="stylesheet" href="/site-boost\.css)~', '<link rel="stylesheet" href="/hero-3d.css?v=' . $v3c . '">' . "\n" . '$1', $html, 1);
                // three.js is no longer a page script: hero-3d.js loads it after the first interaction or ~3.5 s after load
                // (PageSpeed mobile 15 Dec 2026: TBT 2.75 s, Speed Index 17 s came from parsing three.js + building the scene).
                $html = preg_replace('~(<script src="/site-boost\.js)~', '<script src="/hero-3d.js?v=' . $v3j . '" defer></script>' . "\n" . '$1', $html, 1);
                // The old slider script would throw every 12 s without slides.
                $html = str_replace('  setInterval(() => goSlide((currentSlide + 1) % slides.length), 12000);', '  if (slides.length) setInterval(() => goSlide((currentSlide + 1) % slides.length), 12000);', $html);
            }
        }
        // Speed (PageSpeed 15 Dec 2026): Google Fonts CSS no longer blocks the first paint (preload + swap); the Inter
        // stylesheet is dropped (only the language bar names Inter, with system-ui fallback).
        $html = preg_replace('~\s*<link href="https://fonts\.googleapis\.com/css2\?family=Inter:[^"]*" rel="stylesheet">~', '', $html);
        $fontHref = 'https://fonts.googleapis.com/css2?family=Roboto+Condensed:wght@300;400;700;900&display=swap';
        $html = str_replace('<link href="' . $fontHref . '" rel="stylesheet">',
            '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n  " .
            '<link rel="preload" as="style" href="' . $fontHref . '" onload="this.onload=null;this.rel=\'stylesheet\'">' . "\n  " .
            '<noscript><link rel="stylesheet" href="' . $fontHref . '"></noscript>', $html);
        // Light WebP copies of the homepage PNGs (made below), lazy-loaded: they sit below the fold or in the hidden article view.
        foreach (['istanbul-aerial-view', 'tax_turkey', 'dubai-vs-istanbul-real-estate', 'istanbul-sultanahmet-historic', 'istanbul-bosphorus-illustration'] as $nm) {
            if (!is_file($site . '/' . $nm . '.webp')) continue;
            $html = str_replace(["src=\"$nm.png\"", "src=\"/$nm.png\"", "image: '$nm.png'", "image: '/$nm.png'"],
                                ["src=\"$nm.webp\"", "src=\"/$nm.webp\"", "image: '$nm.webp'", "image: '/$nm.webp'"], $html);
        }
        $html = preg_replace_callback('~<img (src="[a-z_-]+\.webp"[^>]*?)(\s*/?)>~', function ($m) {
            if (strpos($m[1], 'loading=') !== false) return $m[0];
            return '<img ' . $m[1] . ' loading="lazy" decoding="async"' . $m[2] . '>';
        }, $html);
        // Accessibility: the contact form's fields only had placeholders (Lighthouse: <select> without a label).
        $html = preg_replace_callback('~<form id="contact-form">.*?</form>~s', function ($m) {
            $f = $m[0];
            $names = ['name' => 'First name', 'lastname' => 'Last name', 'email' => 'Email address', 'phone' => 'Phone number', 'budget' => 'Budget range (USD)', 'message' => 'Your message'];
            return preg_replace_callback('~<(?:input|select|textarea)\b[^>]*>~', function ($t) use ($names) {
                if (strpos($t[0], 'aria-label=') !== false || !preg_match('~ name="([a-z]+)"~', $t[0], $nm) || !isset($names[$nm[1]])) return $t[0];
                return str_replace($nm[0], $nm[0] . ' aria-label="' . $names[$nm[1]] . '"', $t[0]);
            }, $f);
        }, $html, 1);
        foreach (['css', 'js'] as $ext) {
            $v = substr(md5_file($repo . '/system/site-boost.' . $ext), 0, 10);
            $html = preg_replace('~/site-boost\.' . $ext . '\?v=[A-Za-z0-9]+~', '/site-boost.' . $ext . '?v=' . $v, $html);
        }
        // SEO: keyword title + exactly one H1 (hero slides 2-3 become H2, same class so the design is unchanged).
        $html = preg_replace('~<title>[^<]*</title>~', '<title>Istanbul Real Estate Agency for Foreigners | Land Istanbul</title>', $html, 1);
        $n = 0;
        $html = preg_replace_callback('~<h1 class="slide-title">(.*?)</h1>~s', function ($m) use (&$n) { $n++; return $n === 1 ? $m[0] : '<h2 class="slide-title">' . $m[1] . '</h2>'; }, $html);
        $html = str_replace('<h1 id="blog-title"></h1>', '<h2 id="blog-title"></h2>', $html);
        $html = preg_replace('~\.blog-hero-text h1 \{~', '.blog-hero-text h1, .blog-hero-text h2 {', $html);
        $html = preg_replace('~<meta property="og:title" content="[^"]*"~', '<meta property="og:title" content="Istanbul Real Estate Agency for Foreigners | Land Istanbul"', $html, 1);
        $html = preg_replace('~<meta name="twitter:title" content="[^"]*"~', '<meta name="twitter:title" content="Istanbul Real Estate Agency for Foreigners | Land Istanbul"', $html, 1);
        // Meta description <= 160 chars, about what the agency does for foreign buyers (search snippet).
        $homeDesc = 'Licensed real estate agency in Istanbul for foreign buyers: apartments, land, Turkish citizenship by investment and residence permits. Free property valuation.';
        $html = preg_replace('~<meta name="description" content="[^"]*"~', '<meta name="description" content="' . $homeDesc . '"', $html, 1);
        $html = preg_replace('~<meta property="og:description" content="[^"]*"~', '<meta property="og:description" content="' . $homeDesc . '"', $html, 1);
        $html = preg_replace('~<meta name="twitter:description" content="[^"]*"~', '<meta name="twitter:description" content="' . $homeDesc . '"', $html, 1);
        // SEO (claude-seo audit 2026-12-03): one keyword H1 in the About section, hero slides all H2 (class-styled, same look),
        // one entity @id shared with /about-us/, and a link to the licence + editorial policy page.
        $html = preg_replace('~<h1 class="slide-title">(.*?)</h1>~s', '<h2 class="slide-title">$1</h2>', $html);
        $html = str_replace('<h2 class="section-title">Pioneering Istanbul\'s Real Estate Since 2001</h2>', '<h1 class="section-title">Istanbul Real Estate Agency Since 2001</h1>', $html);
        if (strpos($html, '"@id": "https://landistanbul.com/#agency"') === false) {
            $html = preg_replace('~"@type": "RealEstateAgent",~', '"@type": "RealEstateAgent", "@id": "https://landistanbul.com/#agency",', $html, 1);
        }
        if (strpos($html, 'li-about-more') === false) {
            $html = preg_replace('~(enable them to turn their savings into profitable investments\.</p>)~', '$1' . "\n        " . '<p class="li-about-more"><a href="/about-us/">Our licence, how to verify it and how we work →</a></p>', $html, 1);
        }
        // Brand query "landistanbul" (one word, owner 15 Dec 2026): Google reads it as "land istanbul" (land in Istanbul).
        // Tell it the one-word form and the domain are this site's names: WebSite + agency alternateName (Google site names).
        $html = preg_replace('~"@type":\s*"WebSite",\s*"name":\s*"Land Istanbul",~', '"@type": "WebSite", "@id": "https://landistanbul.com/#website",' . "\n    " . '"name": "Land Istanbul",' . "\n    " . '"alternateName": ["LandIstanbul", "landistanbul.com", "Land Istanbul by Math Investment"],' . "\n    " . '"inLanguage": ["en", "ar", "ru"],', $html, 1);
        $html = str_replace('"alternateName": "Land Istanbul by Math Investment",', '"alternateName": ["Land Istanbul by Math Investment", "LandIstanbul", "landistanbul.com"],', $html);
        // Ticker repeated "Land Istanbul / Premium Real Estate / Strategic Investments" four times in the page text (report
        // 14 Dec 2026). Keep one real copy; the repeats are drawn by CSS from data-t (same animation, aria-hidden).
        if (strpos($html, 'class="li-tk"') === false && preg_match('~(<div class="ticker">\s*<div class="ticker-inner">)(.*?)(</div>\s*</div>)~s', $html, $tm)) {
            preg_match_all('~<span>\s*([^<]+?)\s*<span class="ticker-dot"></span>\s*</span>~', $tm[2], $tw);
            if (count($tw[1]) >= 6) {
                $seenW = [];
                $inner = '';
                foreach ($tw[1] as $w) {
                    if (empty($seenW[$w])) { $seenW[$w] = true; $inner .= "\n      <span>" . $w . ' <span class="ticker-dot"></span></span>'; }
                    else $inner .= "\n      " . '<span class="li-tk" data-t="' . htmlspecialchars($w, ENT_QUOTES) . '" aria-hidden="true"><span class="ticker-dot"></span></span>';
                }
                $html = str_replace($tm[0], $tm[1] . $inner . "\n    " . $tm[3], $html);
            }
        }
        // Three blog cards dated 2024 (2024 market trends, pre-2026 citizenship rules, generic land ROI) made the homepage look
        // out of date next to the 2026 guides (report 14 Dec 2026). Cards removed; the original file stays in _private/backups.
        $html = preg_replace('~\s*<article class="blog-card" onclick="openBlog\(\'(?:market-trends-2024|citizenship-guide|land-development-tips)\'\)">.*?</article>~s', '', $html);
        // Service cards only opened JS pop-ups (no crawlable links from the homepage to the matching guides; full-site audit
        // 15 Dec 2026). One real link per card; stopPropagation keeps the pop-up for clicks elsewhere on the card.
        if (strpos($html, 'li-svc-link') === false) {
            $svcLinks = [
                'citizenship' => ['/blog/turkish-citizenship-by-investment-2026/', 'Citizenship by investment guide 2026'],
                'land' => ['/blog/buy-land-in-istanbul/', 'How to buy land in Istanbul'],
                'consultancy' => ['/buy-property-in-turkey/', 'Buyer guides by country'],
                'legal' => ['/blog/turkey-secure-payment-system-property-sales/', 'Secure payment and title deed transfer'],
                'residential' => ['/blog/buy-apartment-in-istanbul-as-a-foreigner/', 'Buying an apartment in Istanbul'],
                'propmanage' => ['/free-property-valuation/', 'Free property valuation'],
            ];
            foreach ($svcLinks as $k => $lnk) {
                $html = preg_replace('~(onclick="openModal\(\'' . $k . '\'\)">.*?<div class="learn-more">[^<]*</div>)~s', '$1' . "\n        " . '<a class="li-svc-link" href="' . $lnk[0] . '" onclick="event.stopPropagation()">' . $lnk[1] . ' →</a>', $html, 1);
            }
        }
        $html = str_replace('alt="Istanbul Architecture" referrerpolicy="no-referrer">', 'alt="Istanbul Architecture" referrerpolicy="no-referrer" loading="lazy" decoding="async">', $html);
        if ($html !== $orig) { li_write_atomic($indexFile, $html); li_log('homepage patched'); }
    }

    // Sitemap: drop "#section" URLs (fragments are not separate pages for search engines).
    $sitemapFile = $site . '/sitemap.xml';
    if (file_exists($sitemapFile)) {
        $sm = file_get_contents($sitemapFile);
        $clean = preg_replace('~\s*<url>\s*<loc>[^<]*#[^<]*</loc>.*?</url>~s', '', $sm);
        if ($clean === null) $clean = $sm;
        // Static entries outside the generated block (homepage, capital gains calculator) kept lastmod 2026-04-20 although
        // both pages changed since. Use the page file's real modification date (both files are only rewritten on a change).
        foreach (['/' => '/index.html', '/tax-calculator/' => '/tax-calculator/index.html'] as $u => $f) {
            if (!is_file($site . $f)) continue;
            $d = date('Y-m-d', filemtime($site . $f));
            $re = '~(<loc>https://landistanbul\.com' . preg_quote($u, '~') . '</loc>\s*<lastmod>)[0-9-]+(</lastmod>)~';
            $next = preg_replace($re, '${1}' . $d . '${2}', $clean);
            if ($next !== null) $clean = $next;
        }
        if ($clean !== $sm) { li_write_atomic($sitemapFile, $clean); li_log('sitemap: static entries / #fragments updated'); }
    }

    $hash = li_inputs_hash($repo, $site);
    $prev = file_exists($priv . '/autoblog-status.json') ? json_decode(file_get_contents($priv . '/autoblog-status.json'), true) : null;
    if (!$force && $prev && ($prev['inputs_hash'] ?? '') === $hash && !empty($prev['ok'])) {
        li_log('nothing changed, skipping');
        $prev['checked_at'] = date('c');
        $prev['last_log'] = $log;
        file_put_contents($priv . '/autoblog-status.json', json_encode($prev, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
        exit(0);
    }

    // 3b) One canonical host: www.landistanbul.com served the same pages as landistanbul.com (duplicate host).
    //     301 www -> apex. Host-only rule, so it cannot loop behind a proxy or CDN. Managed block, rest of the file kept.
    $ht = $site . '/.htaccess';
    $redir = '';
    $rmap = is_file($repo . '/data/redirects.json') ? (json_decode(file_get_contents($repo . '/data/redirects.json'), true) ?: []) : [];
    foreach ($rmap as $from => $to) {
        if ($from[0] !== '/' || !is_string($to) || $to === '' || $to[0] !== '/') continue;
        $pat = preg_quote(trim($from, '/'), '~');
        $pat = str_replace(['~', ' '], ['', ''], $pat);
        $redir .= 'RewriteRule ^' . $pat . '/?$ https://landistanbul.com' . $to . " [R=301,L]\n";
    }
    $rule = "# BEGIN LI-CANONICAL-HOST\n<IfModule mod_rewrite.c>\nRewriteEngine On\nRewriteCond %{HTTP_HOST} ^www\\.landistanbul\\.com$ [NC]\nRewriteRule ^(.*)$ https://landistanbul.com/$1 [R=301,L]\n" . $redir . "</IfModule>\n# END LI-CANONICAL-HOST\n";
    $cur = is_file($ht) ? file_get_contents($ht) : '';
    $new = preg_replace('~# BEGIN LI-CANONICAL-HOST.*?# END LI-CANONICAL-HOST\n?~s', '', $cur);
    $new = $rule . ($new !== '' ? "\n" . ltrim($new) : '');
    if ($new !== $cur) { li_write_atomic($ht, $new); li_log('.htaccess: www -> apex 301'); }

    // 3d) Browser caching for static files (PageSpeed "use efficient cache lifetimes"). HTML is not cached.
    $cache = "# BEGIN LI-CACHE\n<IfModule mod_expires.c>\nExpiresActive On\nExpiresByType image/webp \"access plus 30 days\"\nExpiresByType image/png \"access plus 30 days\"\nExpiresByType image/jpeg \"access plus 30 days\"\nExpiresByType image/svg+xml \"access plus 30 days\"\nExpiresByType image/x-icon \"access plus 30 days\"\nExpiresByType image/vnd.microsoft.icon \"access plus 30 days\"\nExpiresByType font/woff2 \"access plus 1 year\"\nExpiresByType text/css \"access plus 7 days\"\nExpiresByType application/javascript \"access plus 7 days\"\nExpiresByType text/javascript \"access plus 7 days\"\n</IfModule>\n# END LI-CACHE\n";
    $cur = is_file($ht) ? file_get_contents($ht) : '';
    $new = preg_replace('~# BEGIN LI-CACHE.*?# END LI-CACHE\n?~s', '', $cur);
    $new = rtrim($new) . "\n\n" . $cache;
    if ($new !== $cur) { li_write_atomic($ht, $new); li_log('.htaccess: cache lifetimes for static files'); }

    // 4) System files.
    $systemFiles = [
        $repo . '/system/fonts.php' => $site . '/admin/includes/fonts.php',
        $repo . '/system/generator.php' => $site . '/admin/includes/generator.php',
        $repo . '/system/valuation.php' => $site . '/admin/includes/valuation.php',
        $repo . '/system/eligibility.php' => $site . '/admin/includes/eligibility.php',
        $repo . '/system/countries.php' => $site . '/admin/includes/countries.php',
        $repo . '/system/proptax.php' => $site . '/admin/includes/proptax.php',
        $repo . '/system/about.php' => $site . '/admin/includes/about.php',
        $repo . '/system/serp-widths.json' => $site . '/admin/includes/serp-widths.json',
        $repo . '/system/mail.php' => $site . '/mail.php',
        $repo . '/system/blog-extra.css' => $site . '/blog-extra.css',
        $repo . '/system/blog-lead.js' => $site . '/blog-lead.js',
        $repo . '/system/site-boost.css' => $site . '/site-boost.css',
        $repo . '/system/site-boost.js' => $site . '/site-boost.js',
        $repo . '/system/hero-3d.css' => $site . '/hero-3d.css',
        $repo . '/system/hero-3d.js' => $site . '/hero-3d.js',
    ];
    foreach ($systemFiles as $from => $to) {
        if (li_copy_if_changed($from, $to)) li_log('installed: ' . str_replace($site, '', $to));
    }

    // 5) Images.
    $imgDir = $site . '/blog-images/auto';
    if (!is_dir($imgDir)) mkdir($imgDir, 0755, true);
    $copied = 0;
    foreach (glob($repo . '/images/*.{jpg,jpeg,png,webp}', GLOB_BRACE) ?: [] as $img) {
        if (li_copy_if_changed($img, $imgDir . '/' . basename($img))) $copied++;
    }
    if ($copied) li_log("images copied: $copied");
    li_card_images($site);

    // 5b) Social videos (Reels) -> /media/ so Buffer can fetch them by URL.
    $mediaDir = $site . '/media';
    foreach (glob($repo . '/media/*.{mp4,jpg}', GLOB_BRACE) ?: [] as $vid) {
        if (!is_dir($mediaDir)) mkdir($mediaDir, 0755, true);
        if (li_copy_if_changed($vid, $mediaDir . '/' . basename($vid))) li_log('media: ' . basename($vid));
    }

    // Rewritten admin-panel posts (owner request 3 Dec 2026): data/legacy-posts.json. Each post is applied once per
    // `version` (recorded in _private/legacy-overrides.json), so a later edit by the owner in the admin panel is not
    // overwritten on the next deploy. blog-data.json is backed up before the first change. Same id = same URL.
    $legacyFile = $repo . '/data/legacy-posts.json';
    $bdFile = $site . '/blog-data.json';
    if (is_file($legacyFile) && is_file($bdFile)) {
        $legacy = json_decode(file_get_contents($legacyFile), true) ?: [];
        $applied = is_file($priv . '/legacy-overrides.json') ? (json_decode(file_get_contents($priv . '/legacy-overrides.json'), true) ?: []) : [];
        $bd = json_decode(file_get_contents($bdFile), true);
        $changed = false;
        if (is_array($bd)) {
            foreach ($legacy as $lp) {
                $v = (int)($lp['version'] ?? 1);
                if (($applied[$lp['id']] ?? 0) >= $v) continue;
                foreach ($bd as $i => $post) {
                    if (($post['id'] ?? '') !== $lp['id']) continue;
                    if (!$changed) {
                        li_ensure_private($priv . '/backups');
                        @copy($bdFile, $priv . '/backups/blog-data-' . date('Ymd-His') . '.json');
                    }
                    foreach (['title', 'seo_title', 'excerpt', 'description', 'updated', 'segment', 'blocks', 'faq', 'sources'] as $k) {
                        if (array_key_exists($k, $lp)) $bd[$i][$k] = $lp[$k];
                    }
                    $applied[$lp['id']] = $v;
                    $changed = true;
                    li_log('legacy post rewritten: ' . $lp['id'] . ' v' . $v);
                }
            }
            if ($changed) {
                li_write_atomic($bdFile, json_encode($bd, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
                file_put_contents($priv . '/legacy-overrides.json', json_encode($applied, JSON_PRETTY_PRINT));
            }
        }
    }

    // Posts.
    $blogData = file_exists($site . '/blog-data.json') ? (json_decode(file_get_contents($site . '/blog-data.json'), true) ?: []) : [];
    $adminIds = array_column($blogData, 'id');
    $flat = [];
    $seen = [];
    $files = glob($repo . '/posts/*.json') ?: [];
    sort($files);
    foreach ($files as $file) {
        $name = basename($file);
        $g = json_decode(file_get_contents($file), true);
        if (!is_array($g) || empty($g['translations']) || empty($g['published'])) {
            $errors[] = "$name: invalid JSON or missing fields";
            continue;
        }
        if (!empty($g['draft'])) continue;
        if ($g['published'] > date('Y-m-d')) continue; // scheduled for later
        foreach (['en', 'ar', 'ru'] as $lang) {
            if (empty($g['translations'][$lang])) continue;
            $v = $g['translations'][$lang];
            $problems = li_validate_variant($v, $lang, $name);
            if ($problems) { $errors = array_merge($errors, $problems); continue; }
            $id = ($lang === 'en' ? '' : $lang . '/') . $v['slug'];
            if (isset($seen[$id]) || in_array($id, $adminIds, true)) {
                $errors[] = "$name [$lang]: duplicate id $id";
                continue;
            }
            $seen[$id] = true;
            $cover = $g['images'][$lang] ?? ($g['images']['en'] ?? null);
            $og = $g['og_images'][$lang] ?? null;
            $flat[] = [
                'id' => $id,
                'group' => $g['group'],
                'lang' => $lang,
                'segment' => $g['segment'] ?? 'general',
                'title' => $v['title'],
                'seo_title' => $v['seo_title'] ?? $v['title'],
                'description' => $v['description'],
                'excerpt' => $v['excerpt'],
                'in_short' => $v['in_short'] ?? '',
                'image' => $cover ? '/blog-images/auto/' . basename($cover) . li_img_v($repo . '/' . $cover) : '/og-image.png',
                'og_image' => $og ? '/blog-images/auto/' . basename($og) . li_img_v($repo . '/' . $og) : null,
                'imageAlt' => $v['image_alt'] ?? $v['title'],
                'published' => $g['published'],
                'updated' => $g['updated'] ?? $g['published'],
                'date' => date('F j, Y', strtotime($g['published'])),
                'keywords' => $v['keywords'] ?? [],
                'body_html' => $v['body_html'],
                'faq' => $v['faq'] ?? [],
                'sources' => $g['sources'] ?? [],
            ];
        }
    }
    file_put_contents($priv . '/blog-auto.json', json_encode($flat, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    li_log('posts: ' . count($flat) . ' pages from ' . count($files) . ' files');

    // 6) Regenerate everything with the installed generator.
    require_once $site . '/admin/includes/generator.php';
    regenerate_all($blogData);
    li_log('regenerated blog pages, indexes, valuation pages and sitemap');

    // 7) Tell search engines (Bing, Yandex, Seznam, Naver via IndexNow) about new or changed pages.
    try { li_indexnow($site, $priv); } catch (Throwable $e) { li_log('indexnow skipped: ' . $e->getMessage()); }

    // 8) Oversized images.
    try { li_optimize_images($site, $priv); } catch (Throwable $e) { li_log('image optimization skipped: ' . $e->getMessage()); }

    $status['ok'] = true;
    $status['inputs_hash'] = $hash;
    $status['pages'] = array_map(function ($p) { return $p['id']; }, $flat);
} catch (Throwable $e) {
    $errors[] = get_class($e) . ': ' . $e->getMessage();
    li_log('ERROR ' . $e->getMessage());
}

$status['errors'] = $errors;
$status['log'] = $log;
@file_put_contents($priv . '/autoblog-status.json', json_encode($status, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
exit($status['ok'] ? 0 : 1);
