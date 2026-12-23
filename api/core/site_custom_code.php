<?php
/**
 * MithraAds.com - Custom Header, Footer & Meta Code Store & HTML Injector
 * Persists in MySQL `system_settings` + fast JSON mirror `api/data/site_custom_code.json`.
 */

if (!defined('SITE_CUSTOM_DATA_DIR')) {
    define('SITE_CUSTOM_DATA_DIR', defined('DATA_DIR') ? DATA_DIR : dirname(__DIR__) . '/data');
}

function getDefaultSiteCustomCode(): array {
    return [
        'seo_title' => '',
        'seo_description' => '',
        'seo_keywords' => '',
        'google_site_verification' => '',
        'custom_head_code' => '',
        'header_announcement_text' => '',
        'header_announcement_link' => '',
        'header_announcement_bg' => '#002F34',
        'header_announcement_color' => '#FFCE32',
        'header_brand_title' => '',
        'header_brand_subtitle' => '',
        'header_custom_mode' => 'append_top', // append_top | append_bottom | replace
        'custom_header_code' => '',
        'footer_about_title' => 'mithraads.com (Buy & Sell)',
        'footer_about_desc' => 'Trusted local classifieds marketplace to buy & sell Cars, Bikes, Mobiles, Electronics, Furniture, Properties & Jobs near you.',
        'footer_phone' => '+91 99421 01990',
        'footer_whatsapp' => '+91 99421 01990',
        'footer_email' => 'info@mithraads.com',
        'footer_locations_csv' => 'Tenkasi, Courtallam, Surandai, Shenkottai, Sankarankovil, Tirunelveli',
        'footer_copyright' => 'All rights reserved © 2026 mithraads.com',
        'footer_custom_mode' => 'append', // append | replace
        'custom_footer_code' => '',
        'custom_body_end_code' => '',
        'updated_at' => '',
    ];
}

function loadSiteCustomCode(?PDO $pdo = null): array {
    $defaults = getDefaultSiteCustomCode();
    $cacheFile = SITE_CUSTOM_DATA_DIR . '/site_custom_code.json';

    if (file_exists($cacheFile)) {
        $raw = json_decode((string)file_get_contents($cacheFile), true);
        if (is_array($raw)) {
            return array_merge($defaults, $raw);
        }
    }

    if ($pdo) {
        try {
            $stmt = $pdo->prepare("SELECT `setting_value` FROM `system_settings` WHERE `setting_key` = 'site_custom_code_json' LIMIT 1");
            $stmt->execute();
            $val = $stmt->fetchColumn();
            if ($val) {
                $decoded = json_decode((string)$val, true);
                if (is_array($decoded)) {
                    $merged = array_merge($defaults, $decoded);
                    @file_put_contents($cacheFile, json_encode($merged, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
                    return $merged;
                }
            }
        } catch (Exception $e) {}
    }

    return $defaults;
}

function saveSiteCustomCode(?PDO $pdo, array $cfg, string $actorId = 'admin'): array {
    $defaults = getDefaultSiteCustomCode();
    $clean = [];
    foreach ($defaults as $k => $defVal) {
        $clean[$k] = array_key_exists($k, $cfg) ? (string)$cfg[$k] : $defVal;
    }
    if (!in_array($clean['header_custom_mode'], ['append_top', 'append_bottom', 'replace'], true)) {
        $clean['header_custom_mode'] = 'append_top';
    }
    if (!in_array($clean['footer_custom_mode'], ['append', 'replace'], true)) {
        $clean['footer_custom_mode'] = 'append';
    }
    $clean['updated_at'] = gmdate('Y-m-d H:i:s');

    $json = json_encode($clean, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    @file_put_contents(SITE_CUSTOM_DATA_DIR . '/site_custom_code.json', $json);

    if ($pdo) {
        try {
            $stmt = $pdo->prepare("INSERT INTO `system_settings` (`setting_key`, `setting_value`, `updated_by`) VALUES ('site_custom_code_json', ?, ?) ON DUPLICATE KEY UPDATE `setting_value` = VALUES(`setting_value`), `updated_by` = VALUES(`updated_by`)");
            $stmt->execute([$json, $actorId]);
        } catch (Exception $e) {}
    }

    return $clean;
}

function injectCustomCodeIntoHtml(string $html, ?PDO $pdo = null, bool $isHome = true): string {
    if ($html === '' || str_contains($html, 'window.__MITHRA_CUSTOM_CODE_APPLIED')) {
        return $html;
    }

    $cfg = loadSiteCustomCode($pdo);
    $esc = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

    // 1. Homepage SEO Meta overrides (keep ad.php dynamic product SEO intact when $isHome=false)
    if ($isHome) {
        if (trim($cfg['seo_title']) !== '') {
            $newTitle = '<title>' . $esc(trim($cfg['seo_title'])) . '</title>';
            $html = preg_replace('/<title>.*?<\/title>/is', $newTitle, $html, 1) ?? $html;
        }
        if (trim($cfg['seo_description']) !== '') {
            $newDesc = '<meta name="description" content="' . $esc(trim($cfg['seo_description'])) . '">';
            if (preg_match('/<meta\s+name=["\']description["\'][^>]*>/i', $html)) {
                $html = preg_replace('/<meta\s+name=["\']description["\'][^>]*>/i', $newDesc, $html, 1) ?? $html;
            } else {
                $html = str_ireplace('</head>', "  {$newDesc}\n</head>", $html);
            }
        }
    }

    // 2. Head meta tags, verification & custom <head> code
    $headInject = "\n<!-- Custom Admin Head Meta & Code -->\n";
    if ($isHome && trim($cfg['seo_keywords']) !== '') {
        $headInject .= '<meta name="keywords" content="' . $esc(trim($cfg['seo_keywords'])) . '">' . "\n";
    }
    if (trim($cfg['google_site_verification']) !== '') {
        $ver = trim($cfg['google_site_verification']);
        if (stripos($ver, '<meta') !== false) {
            $headInject .= $ver . "\n";
        } else {
            $headInject .= '<meta name="google-site-verification" content="' . $esc($ver) . '">' . "\n";
        }
    }
    if (trim($cfg['custom_head_code']) !== '') {
        $headInject .= $cfg['custom_head_code'] . "\n";
    }
    $headInject .= "<script>window.__MITHRA_CUSTOM_CODE_APPLIED = true;</script>\n";
    $posHead = stripos($html, '</head>');
    if ($posHead !== false) {
        $html = substr_replace($html, $headInject . '</head>', $posHead, 7);
    }

    // 3. Header Announcement Bar & Custom Header Code
    $topStrip = '';
    if (trim($cfg['header_announcement_text']) !== '') {
        $bg = $esc(trim($cfg['header_announcement_bg']) ?: '#002F34');
        $fg = $esc(trim($cfg['header_announcement_color']) ?: '#FFCE32');
        $txtHtml = $esc(trim($cfg['header_announcement_text']));
        $lnk = trim($cfg['header_announcement_link']);
        $inner = $lnk !== '' ? "<a href=\"{$esc($lnk)}\" style=\"color:inherit;text-decoration:underline;font-weight:800;\">{$txtHtml}</a>" : $txtHtml;
        $topStrip = "<div id=\"siteCustomHeaderBanner\" style=\"background:{$bg};color:{$fg};text-align:center;padding:7px 14px;font-size:12.5px;font-weight:700;letter-spacing:0.2px;\">{$inner}</div>\n";
    }

    if (trim($cfg['header_brand_title']) !== '') {
        $html = str_replace('<span class="brand-title">mithraads.com</span>', '<span class="brand-title">' . $esc(trim($cfg['header_brand_title'])) . '</span>', $html);
    }
    if (trim($cfg['header_brand_subtitle']) !== '') {
        $html = str_replace('<span class="brand-subtitle">BUY &amp; SELL MARKETPLACE</span>', '<span class="brand-subtitle">' . $esc(trim($cfg['header_brand_subtitle'])) . '</span>', $html);
    }

    $customHeader = $cfg['custom_header_code'];
    $hMode = $cfg['header_custom_mode'];
    if ($hMode === 'replace' && trim($customHeader) !== '') {
        $html = preg_replace('/<header\s+class="site-header"[^>]*>.*?<\/header>/is', $topStrip . "<header class=\"site-header\">\n" . $customHeader . "\n</header>", $html, 1) ?? $html;
    } else {
        if ($topStrip !== '') {
            $html = preg_replace('/(<header\s+class="site-header"[^>]*>)/i', "$1\n" . $topStrip, $html, 1) ?? $html;
        }
        if (trim($customHeader) !== '') {
            if ($hMode === 'append_top') {
                $html = preg_replace('/(<header\s+class="site-header"[^>]*>)/i', "$1\n<div id=\"siteCustomHeaderSlot\">" . $customHeader . "</div>\n", $html, 1) ?? $html;
            } else {
                $posHdrEnd = stripos($html, '</header>');
                if ($posHdrEnd !== false) {
                    $html = substr_replace($html, "<div id=\"siteCustomHeaderSlot\">" . $customHeader . "</div>\n</header>", $posHdrEnd, 9);
                }
            }
        }
    }

    // 4. Footer Customizations & Custom Footer HTML
    if (trim($cfg['footer_about_title']) !== '') {
        $html = str_replace('<div class="footer-col-title">mithraads.com (Buy & Sell)</div>', '<div class="footer-col-title">' . $esc(trim($cfg['footer_about_title'])) . '</div>', $html);
        $html = str_replace('<div class="footer-col-title">mithraads.com (Buy &amp; Sell)</div>', '<div class="footer-col-title">' . $esc(trim($cfg['footer_about_title'])) . '</div>', $html);
    }
    if (trim($cfg['footer_about_desc']) !== '') {
        $descEsc = $esc(trim($cfg['footer_about_desc']));
        $html = preg_replace('/(<p[^>]*data-i18n="footer_about_desc"[^>]*>).*?(<\/p>)/is', "$1{$descEsc}$2", $html, 1) ?? $html;
    }
    if (trim($cfg['footer_phone']) !== '') {
        $ph = trim($cfg['footer_phone']);
        $phClean = preg_replace('/[^0-9+]/', '', $ph);
        $html = preg_replace('/📞 Phone:\s*<a\s+href="tel:[^"]*"([^>]*)>.*?<\/a>/i', '📞 Phone: <a href="tel:' . $esc($phClean) . '"$1>' . $esc($ph) . '</a>', $html);
    }
    if (trim($cfg['footer_whatsapp']) !== '') {
        $wa = trim($cfg['footer_whatsapp']);
        $waDigits = preg_replace('/[^0-9]/', '', $wa);
        $html = preg_replace('/💬 WhatsApp:\s*<a\s+href="https:\/\/wa\.me\/[^"]*"([^>]*)>.*?<\/a>/i', '💬 WhatsApp: <a href="https://wa.me/' . $esc($waDigits) . '"$1>' . $esc($wa) . '</a>', $html);
    }
    if (trim($cfg['footer_email']) !== '') {
        $em = trim($cfg['footer_email']);
        $html = preg_replace('/✉️ Email:\s*<a\s+href="mailto:[^"]*"([^>]*)>.*?<\/a>/i', '✉️ Email: <a href="mailto:' . $esc($em) . '"$1>' . $esc($em) . '</a>', $html);
    }
    if (trim($cfg['footer_locations_csv']) !== '') {
        $locs = array_values(array_filter(array_map('trim', explode(',', $cfg['footer_locations_csv']))));
        if (!empty($locs)) {
            $locLis = implode("\n              ", array_map(static function (string $loc) use ($esc, $isHome): string {
                $e = $esc($loc);
                if ($isHome) {
                    return "<li><a onclick=\"filterByLocation('{$e}')\">{$e}</a></li>";
                }
                return "<li><a href=\"index.html?location=" . rawurlencode($loc) . "\">{$e}</a></li>";
            }, $locs));
            $html = preg_replace('/(<ul\s+class="footer-links-list"\s+id="footerLocationsList"[^>]*>).*?(<\/ul>)/is', "$1\n              {$locLis}\n            $2", $html, 1) ?? $html;
        }
    }
    if (trim($cfg['footer_copyright']) !== '') {
        $copy = $esc(trim($cfg['footer_copyright']));
        $html = str_replace('<div>All rights reserved © 2026 mithraads.com</div>', '<div>' . $copy . '</div>', $html);
        $html = str_replace('<div>© 2026 <strong>mithraads.com</strong> • All Rights Reserved</div>', '<div>' . $copy . '</div>', $html);
    }

    $customFooter = $cfg['custom_footer_code'];
    $fMode = $cfg['footer_custom_mode'];
    if ($fMode === 'replace' && trim($customFooter) !== '') {
        $html = preg_replace('/<footer\s+class="site-footer"[^>]*>.*?<\/footer>/is', "<footer class=\"site-footer\">\n" . $customFooter . "\n</footer>", $html, 1) ?? $html;
    } elseif (trim($customFooter) !== '') {
        $posFootEnd = stripos($html, '</footer>');
        if ($posFootEnd !== false) {
            $html = substr_replace($html, "<div id=\"siteCustomFooterSlot\" class=\"container-xl\" style=\"padding-top:12px;\">" . $customFooter . "</div>\n</footer>", $posFootEnd, 9);
        }
    }

    // 5. Custom Body-End Scripts / Widgets right before </body>
    if (trim($cfg['custom_body_end_code']) !== '') {
        $posBodyEnd = strripos($html, '</body>');
        if ($posBodyEnd !== false) {
            $html = substr_replace($html, "\n<!-- Custom Admin Footer/Body-End Code -->\n" . $cfg['custom_body_end_code'] . "\n</body>", $posBodyEnd, 7);
        }
    }

    return $html;
}
