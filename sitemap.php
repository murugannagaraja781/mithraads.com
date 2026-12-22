<?php
/**
 * mithraads.com - Dynamic XML Sitemap for Google Search & SEO Crawlers
 */
require_once __DIR__ . '/api/catalog_helpers.php';
header('Content-Type: application/xml; charset=utf-8');

$allAds = getPropertiesData(false);
$todayIso = date('Y-m-d');

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

$staticPages = [
    ['loc' => 'https://mithraads.com/', 'priority' => '1.0', 'freq' => 'daily'],
    ['loc' => 'https://mithraads.com/terms.html', 'priority' => '0.4', 'freq' => 'monthly'],
    ['loc' => 'https://mithraads.com/privacy.html', 'priority' => '0.4', 'freq' => 'monthly'],
    ['loc' => 'https://mithraads.com/refund.html', 'priority' => '0.4', 'freq' => 'monthly'],
];

$categoryIds = ['cars', 'properties', 'mobiles', 'jobs', 'bikes', 'electronics', 'commercial', 'furniture', 'fashion', 'hobbies', 'pets', 'services'];
foreach ($categoryIds as $cid) {
    $staticPages[] = ['loc' => 'https://mithraads.com/index.html?category=' . $cid, 'priority' => '0.8', 'freq' => 'daily'];
}

foreach ($staticPages as $sp) {
    echo "  <url>\n";
    echo '    <loc>' . htmlspecialchars($sp['loc'], ENT_XML1, 'UTF-8') . "</loc>\n";
    echo "    <lastmod>{$todayIso}</lastmod>\n";
    echo "    <changefreq>{$sp['freq']}</changefreq>\n";
    echo "    <priority>{$sp['priority']}</priority>\n";
    echo "  </url>\n";
}

foreach ($allAds as $item) {
    if (strtolower((string)($item['status'] ?? 'active')) !== 'active') continue;
    $adUrl = mithraBuildAdUrl($item, true);
    $ts = strtotime((string)($item['postedDate'] ?? 'now'));
    $lastmod = $ts ? date('Y-m-d', $ts) : $todayIso;
    echo "  <url>\n";
    echo '    <loc>' . htmlspecialchars($adUrl, ENT_XML1, 'UTF-8') . "</loc>\n";
    echo "    <lastmod>{$lastmod}</lastmod>\n";
    echo "    <changefreq>weekly</changefreq>\n";
    echo "    <priority>0.9</priority>\n";
    echo "  </url>\n";
}

echo '</urlset>';
