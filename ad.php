<?php
/**
 * mithraads.com - Dedicated SEO Classified Ad Page + Related Ads
 */
require_once __DIR__ . '/api/catalog_helpers.php';
header('Content-Type: text/html; charset=UTF-8');

function h($str) {
    return htmlspecialchars((string)($str ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$adId = trim((string)($_GET['id'] ?? ''));
$allAds = getPropertiesData(true);
$ad = null;

if ($adId !== '') {
    foreach ($allAds as $item) {
        if ((string)($item['id'] ?? '') === $adId) {
            $ad = $item;
            break;
        }
    }
}

$isFound = ($ad !== null);
if ($isFound) {
    $ua = strtolower((string)($_SERVER['HTTP_USER_AGENT'] ?? ''));
    if ($ua === '' || (!str_contains($ua, 'bot') && !str_contains($ua, 'spider') && !str_contains($ua, 'crawl'))) {
        mithraIncrementAdViews($ad['id']);
        $ad['views'] = (int)($ad['views'] ?? 0) + 1;
    }

    $cat = mithraNormalizeCategoryGroup($ad['propertyType'] ?? '');
    $images = mithraResolveAdImages($ad);
    if (!empty($ad['customImageBase64']) && empty($ad['imageUrls'])) {
        array_unshift($images, $ad['customImageBase64']);
    }
    $canonicalUrl = mithraBuildAdUrl($ad, true);
    $seo = mithraBuildSeoMeta($ad, $canonicalUrl, $images);
    $relatedAds = mithraGetRelatedAds($ad, $allAds, 8);
    $specsRows = mithraGetSpecsRows($ad);
    $isMonthly = mithraIsMonthlyListing($ad);
    $priceDisplay = mithraFormatPrice($ad['price'] ?? 0, $isMonthly);
    $sellerName = trim((string)($ad['agent']['name'] ?? $ad['sellerName'] ?? 'Verified Seller'));
    $sellerPhone = trim((string)($ad['agent']['phone'] ?? $ad['contactPhone'] ?? $ad['sellerPhone'] ?? '+91 99421 01990'));
    $cleanPhone = preg_replace('/[^0-9]/', '', $sellerPhone);
    $features = is_array($ad['landFeatures'] ?? null) ? array_values(array_filter($ad['landFeatures'])) : [];
    $amenities = is_array($ad['amenities'] ?? null) ? array_values(array_filter($ad['amenities'])) : [];
    $allHighlights = array_values(array_unique(array_merge($features, $amenities)));
} else {
    http_response_code(404);
    $cat = ['id' => 'all', 'en' => 'Marketplace', 'ta' => 'அனைத்து பிரிவுகள்', 'img' => 'assets/images/rec_house.png'];
    $images = ['/assets/images/icon_512.png'];
    $canonicalUrl = 'https://mithraads.com/';
    $seo = [
        'title' => 'Listing Not Found | mithraads.com',
        'description' => 'Browse local classifieds in Tenkasi & Tamil Nadu on mithraads.com — Cars, Bikes, Mobiles, Electronics, Furniture, Properties & Jobs.',
        'keywords' => 'mithraads.com, classifieds, Tenkasi',
        'og_image' => 'https://mithraads.com/assets/images/icon_512.png',
        'schema_json' => ''
    ];
    $relatedAds = array_slice(array_values(array_filter($allAds, function ($p) {
        return strtolower((string)($p['status'] ?? 'active')) === 'active';
    })), 0, 8);
    $specsRows = [];
    $priceDisplay = '';
    $sellerName = '';
    $sellerPhone = '+91 99421 01990';
    $cleanPhone = '919942101990';
    $allHighlights = [];
}

$jsSafeAd = $isFound ? json_encode($ad, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) : 'null';
$jsSafeImages = json_encode(array_values($images), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE);
$jsSafeUrl = json_encode($canonicalUrl, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE);
$jsSafeTitle = json_encode($isFound ? ($ad['title'] ?? '') : 'mithraads.com', JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE);
require_once __DIR__ . '/api/core/site_custom_code.php';
ob_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
  <title><?= h($seo['title']) ?></title>
  <meta name="title" content="<?= h($seo['title']) ?>">
  <meta name="description" content="<?= h($seo['description']) ?>">
  <meta name="keywords" content="<?= h($seo['keywords']) ?>">
  <meta name="robots" content="<?= $isFound ? 'index, follow' : 'noindex, follow' ?>">
  <link rel="canonical" href="<?= h($canonicalUrl) ?>">

  <!-- Open Graph / Social SEO -->
  <meta property="og:type" content="<?= $isFound ? 'product' : 'website' ?>">
  <meta property="og:locale" content="en_IN">
  <meta property="og:site_name" content="mithraads.com">
  <meta property="og:title" content="<?= h($seo['title']) ?>">
  <meta property="og:description" content="<?= h($seo['description']) ?>">
  <meta property="og:url" content="<?= h($canonicalUrl) ?>">
  <meta property="og:image" content="<?= h($seo['og_image']) ?>">
  <meta property="og:image:alt" content="<?= h($seo['title']) ?>">
  <?php if ($isFound && (float)($ad['price'] ?? 0) > 0): ?>
  <meta property="product:price:amount" content="<?= h((string)round((float)$ad['price'])) ?>">
  <meta property="product:price:currency" content="INR">
  <?php endif; ?>

  <!-- Twitter Card -->
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?= h($seo['title']) ?>">
  <meta name="twitter:description" content="<?= h($seo['description']) ?>">
  <meta name="twitter:image" content="<?= h($seo['og_image']) ?>">

  <?php if (!empty($seo['schema_json'])): ?>
  <script type="application/ld+json"><?= $seo['schema_json'] ?></script>
  <?php endif; ?>

  <link rel="icon" type="image/png" href="assets/images/icon_192.png?v=20261223_logo">
  <link rel="apple-touch-icon" href="assets/images/icon_192.png?v=20261223_logo">
  <link rel="manifest" href="manifest.json">
  <meta name="theme-color" content="#002F34">
  <link rel="stylesheet" href="css/style.css?v=20261223_logo">
</head>
<body>

  <div class="site-wrapper" id="adDetailPageRoot">

    <!-- 1. DESKTOP & MOBILE HEADER -->
    <header class="site-header">
      <div class="container-xl">
        <div class="header-main-row">

          <div class="header-top-mobile-group">
            <a href="index.html" class="header-brand">
              <img id="headerLogoImg" src="assets/images/app_logo.png?v=20261223_logo" alt="mithraads.com Logo" class="header-logo-img" onerror="this.style.display='none'; document.getElementById('brandFallback').style.display='flex';">
              <div id="brandFallback" class="brand-text-block" style="display: none;">
                <span class="brand-title">mithraads.com</span>
                <span class="brand-subtitle">BUY &amp; SELL MARKETPLACE</span>
              </div>
            </a>

            <div class="header-top-right-mob">
              <div class="header-location-box" onclick="openLocationPickerModal()" title="Select Location / GPS">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 21s-7-5.686-7-11a7 7 0 1 1 14 0c0 5.314-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/></svg>
                <span id="headerLocation" class="header-location-text">Tenkasi</span>
                <span class="location-arrow">▾</span>
              </div>
            </div>
          </div>

          <div class="header-search-group">
            <div class="header-search-bar">
              <button type="button" class="header-search-btn" onclick="submitHeaderSearch()" title="Search" aria-label="Search">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="11" cy="11" r="7.5"></circle><line x1="20" y1="20" x2="16.5" y2="16.5"></line></svg>
              </button>
              <input type="text" class="header-search-input" id="searchInput" placeholder='Search "Cars"' autocomplete="off">
              <span class="header-search-divider"></span>
              <button type="button" class="header-voice-btn" id="voiceSearchBtn" onclick="startVoiceSearch()" title="Voice Search" aria-label="Voice Search">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2a3 3 0 0 0-3 3v6a3 3 0 0 0 6 0V5a3 3 0 0 0-3-3z"/><path d="M19 10v1a7 7 0 0 1-14 0v-1"/><line x1="12" y1="18" x2="12" y2="22"/><line x1="8" y1="22" x2="16" y2="22"/></svg>
              </button>
            </div>

            <div class="header-quick-icons">
              <button type="button" class="header-icon-btn" id="headerFavBtn" onclick="window.location.href='index.html?favs=1'" title="Favorites" aria-label="Favorites">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
              </button>
              <button type="button" class="header-icon-btn" onclick="openChatListModal()" title="Chats &amp; Notifications" aria-label="Chats &amp; Notifications">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                <span class="header-notify-dot" id="headerChatDot"></span>
              </button>
            </div>
          </div>

          <div class="header-right-actions">
            <button class="google-login-btn" id="headerLoginBtn" onclick="openGoogleLoginModal()">
              <svg class="google-g-icon" viewBox="0 0 24 24">
                <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z"/>
                <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z"/>
              </svg>
              <span id="userLoginText">Login</span>
            </button>
            <a href="https://mithraads.com/Ads_2026-12-22_15-15.apk" download="Ads_2026-12-22_15-15.apk" class="admin-nav-btn" title="Download Android App (2026-12-22 15:15)">
              <span>📲</span>
              <span class="admin-btn-text">App APK</span>
            </a>
            <button class="btn-post-ad-mp" onclick="openPostAdModal()">
              <span style="font-size: 16px; line-height: 1;">+</span>
              <span data-i18n="post_ad_title">SELL</span>
            </button>
          </div>

        </div>
      </div>

      <!-- 2. CATEGORIES RIBBON BAR + MEGA MENU -->
      <nav class="categories-ribbon">
        <div class="container-xl">
          <div class="categories-ribbon-inner">
            <button class="ribbon-all-btn" onclick="toggleMegaMenu(event)">
              <span data-i18n="sec_all">ALL CATEGORIES</span>
              <span>▼</span>
            </button>
            <a class="ribbon-link" data-cat="cars" href="index.html?category=cars">🚗 <span data-i18n="cat_cars">Cars</span></a>
            <a class="ribbon-link" data-cat="bikes" href="index.html?category=bikes">🏍️ <span data-i18n="cat_bikes">Bikes</span></a>
            <a class="ribbon-link" data-cat="mobiles" href="index.html?category=mobiles">📱 <span data-i18n="cat_mobiles">Mobiles</span></a>
            <a class="ribbon-link" data-cat="properties" href="index.html?category=properties">🏠 <span data-i18n="cat_properties">Properties</span></a>
            <a class="ribbon-link" data-cat="electronics" href="index.html?category=electronics">💻 <span data-i18n="cat_electronics">Electronics</span></a>
            <a class="ribbon-link" data-cat="furniture" href="index.html?category=furniture">🛋️ <span data-i18n="cat_furniture">Furniture</span></a>
            <a class="ribbon-link" data-cat="jobs" href="index.html?category=jobs">💼 <span data-i18n="cat_jobs">Jobs</span></a>
            <a class="ribbon-link" data-cat="commercial" href="index.html?category=commercial">🚚 <span data-i18n="cat_commercial">Commercial Vehicles</span></a>
            <a class="ribbon-link" data-cat="services" href="index.html?category=services">🛠️ <span data-i18n="cat_services">Services</span></a>
          </div>
        </div>
      </nav>

      <div class="mp-mega-menu" id="categoryMegaMenu">
        <div class="container-xl">
          <div class="mega-menu-grid" id="categoryMegaMenuGrid"></div>
        </div>
      </div>
    </header>

    <!-- 3. DEDICATED SEO AD DETAIL PAGE BODY -->
    <main class="ad-page-bg">
      <div class="container-xl">

        <div class="ad-breadcrumb-bar">
          <button type="button" class="ad-back-btn" onclick="navigateBackToAds()">
            <span>←</span>
            <span data-i18n="ad_back_btn">Back to Listings</span>
          </button>

          <nav class="ad-breadcrumb-trail" aria-label="Breadcrumb">
            <a href="index.html">Home</a>
            <span>›</span>
            <a href="index.html?category=<?= h(urlencode($cat['id'])) ?>"><?= h($cat['en']) ?></a>
            <?php if ($isFound): ?>
              <span>›</span>
              <a href="index.html?location=<?= h(urlencode($ad['city'] ?? 'Tenkasi')) ?>"><?= h($ad['city'] ?? 'Tenkasi') ?></a>
              <span>›</span>
              <span class="ad-breadcrumb-current"><?= h($ad['title'] ?? '') ?></span>
            <?php endif; ?>
          </nav>
        </div>

        <?php if (!$isFound): ?>
          <div class="ad-card-box" style="text-align: center; padding: 48px 20px;">
            <div style="font-size: 46px; margin-bottom: 10px;">🔎</div>
            <h1 style="font-size: 22px; font-weight: 800; color: #002F34; margin-bottom: 8px;">Ad Not Found</h1>
            <p style="font-size: 14px; color: #406367; margin-bottom: 18px;">This listing may have been removed or the URL is incorrect. Browse recent classifieds below.</p>
            <a href="index.html" class="ad-back-btn" style="background: #002F34; color: #FFCE32; border-color: #002F34;">🏠 Go to Home</a>
          </div>
        <?php else:
          $seoImgAlt = trim(($ad['title'] ?? 'Listing') . ' - ' . $cat['en'] . ' in ' . ($ad['city'] ?? 'Tenkasi') . ' | mithraads.com');
          $postedIso = date('c', strtotime((string)($ad['postedDate'] ?? 'now')) ?: time());
        ?>
          <article class="ad-single-flow" itemscope itemtype="https://schema.org/Product">
            <meta itemprop="url" content="<?= h($canonicalUrl) ?>">
            <meta itemprop="sku" content="<?= h($ad['id']) ?>">

            <!-- 1. TITLE, PRICE & META SUMMARY -->
            <header class="ad-card-box ad-title-hero-card">
              <div class="ad-title-top-row">
                <div>
                  <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap; margin-bottom:10px;">
                    <span style="background:#EFF1F3; color:#002F34; font-size:11px; font-weight:800; padding:3px 9px; border-radius:4px; text-transform:uppercase;"><?= h($ad['propertyType'] ?? $cat['en']) ?></span>
                    <?php if (!empty($ad['isPriceNegotiable'])): ?>
                      <span style="background:#ECFDF5; color:#065F46; font-size:11px; font-weight:800; padding:3px 9px; border-radius:4px;">Negotiable</span>
                    <?php endif; ?>
                    <?php if (!empty($ad['isFeatured'])): ?>
                      <span style="background:#FFCE32; color:#002F34; font-size:11px; font-weight:800; padding:3px 9px; border-radius:4px;">FEATURED</span>
                    <?php endif; ?>
                    <?php if (!empty($ad['isPremium'])): ?>
                      <span style="background:#FFFBEB; color:#B45309; border:1px solid #FDE68A; font-size:11px; font-weight:800; padding:3px 9px; border-radius:4px;">⭐ PREMIUM</span>
                    <?php elseif (!empty($ad['isVerified'])): ?>
                      <span style="background:#E6F9F0; color:#059669; font-size:11px; font-weight:800; padding:3px 9px; border-radius:4px;">✓ VERIFIED</span>
                    <?php endif; ?>
                  </div>
                  <h1 class="ad-h1-title" itemprop="name" style="margin-bottom:8px; font-size:24px; color:#002F34; font-weight:800;"><?= h($ad['title']) ?></h1>
                </div>

                <div class="ad-title-price-col">
                  <div class="ad-price-hero" itemprop="offers" itemscope itemtype="https://schema.org/Offer">
                    <meta itemprop="priceCurrency" content="INR">
                    <meta itemprop="price" content="<?= h((string)round((float)($ad['price'] ?? 0))) ?>">
                    <?= h($priceDisplay) ?>
                  </div>
                  <div style="display:flex; gap:8px; justify-content:flex-end; margin-top:8px;">
                    <a href="#adSellerContactSection" class="ad-jump-contact-btn">📞 Contact Seller ↓</a>
                  </div>
                </div>
              </div>

              <div class="ad-meta-row">
                <span>📍 <?= h($ad['location'] ?? 'Tenkasi') ?></span>
                <span>🕒 Posted <time datetime="<?= h($postedIso) ?>"><?= h(mithraFormatDateLabel($ad['postedDate'] ?? '')) ?></time> • 👁️ <?= (int)($ad['views'] ?? 0) ?> views • AD ID: <?= h($ad['id']) ?></span>
              </div>
            </header>

            <!-- 2. IMAGES GALLERY -->
            <figure class="ad-card-box" style="padding: 12px; margin-bottom: 16px;">
              <div class="ad-gallery-stage">
                <?php if (!empty($ad['isFeatured'])): ?>
                  <div class="badge-hot-tag" style="top: 12px; left: 12px; z-index: 2;">FEATURED</div>
                <?php endif; ?>

                <div class="ad-gallery-top-actions">
                  <button type="button" id="adDetailFavBtn" class="ad-circle-action" onclick="toggleFavorite(event, '<?= h($ad['id']) ?>')" title="Save Favorite" aria-label="Save Favorite">
                    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                  </button>
                  <button type="button" class="ad-circle-action" onclick="shareCurrentAd()" title="Share Ad" aria-label="Share Ad">
                    <svg viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="2"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"/><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"/></svg>
                  </button>
                </div>

                <img id="adMainGalleryImg" src="<?= h($images[0]) ?>" alt="<?= h($seoImgAlt) ?>" itemprop="image">

                <?php if (count($images) > 1): ?>
                  <button type="button" class="ad-gallery-nav prev" onclick="stepAdGallery(-1)" aria-label="Previous image">‹</button>
                  <button type="button" class="ad-gallery-nav next" onclick="stepAdGallery(1)" aria-label="Next image">›</button>
                  <div class="ad-gallery-counter" id="adGalleryCounter">1 / <?= count($images) ?></div>
                <?php endif; ?>
              </div>

              <?php if (count($images) > 1): ?>
                <div class="ad-thumbs-strip" id="adThumbsStrip">
                  <?php foreach ($images as $idx => $imgSrc): ?>
                    <button type="button" class="ad-thumb-btn <?= $idx === 0 ? 'active' : '' ?>" onclick="selectAdGalleryImage(<?= $idx ?>)">
                      <img src="<?= h($imgSrc) ?>" alt="<?= h($seoImgAlt) ?> - Photo <?= $idx + 1 ?>" loading="lazy">
                    </button>
                  <?php endforeach; ?>
                </div>
              <?php endif; ?>
              <figcaption class="ad-gallery-caption"><?= h($ad['title']) ?> • <?= h($cat['en']) ?> • <?= h($ad['location'] ?? 'Tenkasi') ?></figcaption>
            </figure>

            <!-- 3. DETAILS, SPECIFICATIONS & DESCRIPTION -->
            <section class="ad-card-box" aria-labelledby="specsHeading">
              <h2 id="specsHeading" class="ad-section-heading">
                <span>📋</span>
                <span data-i18n="ad_details_heading">Details &amp; Specifications</span>
              </h2>

              <dl class="detail-specs-grid" style="margin-bottom: 0;">
                <?php foreach ($specsRows as $row): ?>
                  <div class="detail-spec-item">
                    <dt class="detail-spec-label"><?= h($row['label']) ?></dt>
                    <dd class="detail-spec-val" style="margin:0;"><?= h($row['val']) ?></dd>
                  </div>
                <?php endforeach; ?>
              </dl>

              <?php if (!empty($allHighlights)): ?>
                <div class="ad-feature-pills">
                  <?php foreach ($allHighlights as $feat): ?>
                    <span class="ad-feature-pill">✓ <?= h($feat) ?></span>
                  <?php endforeach; ?>
                </div>
              <?php endif; ?>

              <hr style="border:none; border-top:1px solid #EBEFEF; margin:18px 0;">

              <h2 id="descHeading" class="ad-section-heading">
                <span>📝</span>
                <span data-i18n="ad_desc_heading">Description</span>
              </h2>
              <div class="ad-description-text" itemprop="description"><?= h($ad['description'] ?: 'Verified listing on mithraads.com. Contact the seller directly via chat, phone, or WhatsApp.') ?></div>

              <?php if (mithraIsRealEstate($ad)): ?>
                <div class="ad-feature-pills">
                  <?php if (!empty($ad['isBankLoanAvailable'])): ?><span class="ad-feature-pill">🏦 Bank Loan Available</span><?php endif; ?>
                  <?php if (!empty($ad['waterSource'])): ?><span class="ad-feature-pill">💧 Water: <?= h($ad['waterSource']) ?></span><?php endif; ?>
                  <?php if (!empty($ad['approvalType'])): ?><span class="ad-feature-pill">📜 <?= h($ad['approvalType']) ?></span><?php endif; ?>
                </div>
              <?php endif; ?>

              <div class="ad-seo-context-box">
                <strong>mithraads.com Marketplace — <?= h($ad['city'] ?? 'Tenkasi') ?>:</strong>
                Explore verified <strong><?= h($cat['en']) ?></strong> listings in <strong><?= h($ad['location'] ?? 'Tenkasi') ?></strong>.
                Chat directly with <strong><?= h($sellerName) ?></strong>, inspect in person, or compare similar <?= h(strtolower($cat['en'])) ?> ads below.
              </div>
            </section>

            <!-- 4. SELLER CONTACT DETAILS & SAFETY -->
            <section id="adSellerContactSection" class="ad-contact-grid" aria-labelledby="contactHeading">
              <div class="ad-card-box" style="margin-bottom:0;">
                <h2 id="contactHeading" class="ad-section-heading" style="margin-bottom:14px;">
                  <span>📞</span>
                  <span>Contact Details &amp; Seller Info</span>
                </h2>

                <div style="display:flex; align-items:center; justify-content:space-between; gap:10px; margin-bottom:14px;">
                  <div style="display:flex; align-items:center; gap:11px;">
                    <div style="width:46px; height:46px; border-radius:50%; background:#002F34; color:#FFCE32; display:flex; align-items:center; justify-content:center; font-weight:900; font-size:18px; flex-shrink:0;">
                      <?= h(mithraFirstInitial($sellerName)) ?>
                    </div>
                    <div>
                      <div style="font-size:15px; font-weight:800; color:#002F34;"><?= h($sellerName) ?></div>
                      <div style="font-size:12px; color:#059669; font-weight:700;">✓ <?= h($ad['posterType'] ?: ($ad['agent']['agencyName'] ?? 'Verified Seller')) ?></div>
                    </div>
                  </div>
                </div>

                <button type="button" class="ad-chat-cta-btn" onclick="openChatWithSeller('<?= h($ad['id']) ?>')">
                  <span>💬</span>
                  <span data-i18n="ad_chat_seller_btn">Chat with Seller</span>
                </button>

                <div id="adContactContainer">
                  <?php if (empty($ad['isPremium'])): ?>
                    <div style="background: #ECFDF5; padding: 13px; border-radius: 8px; border: 1.5px solid #10B981; margin-bottom: 12px;">
                      <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px;">
                        <div style="font-size: 12px; font-weight: 700; color: #065F46;">🟢 Direct Contact (Free Ad)</div>
                        <span style="background: #10B981; color: #fff; font-size: 10.5px; font-weight: 800; padding: 2px 7px; border-radius: 5px;">✓ 100% Free</span>
                      </div>
                      <div style="font-size: 15px; font-weight: 800; color: #059669;">📞 <?= h($sellerPhone) ?></div>
                    </div>
                    <div class="detail-actions-row" style="margin-top: 0;">
                      <a href="tel:<?= h($cleanPhone) ?>" class="btn-call">📞 Call Now</a>
                      <a href="https://wa.me/<?= h($cleanPhone) ?>?text=<?= rawurlencode('Hello, I saw your ad on mithraads.com: ' . ($ad['title'] ?? '') . ' (' . $priceDisplay . ').') ?>" target="_blank" class="btn-whatsapp">💬 WhatsApp</a>
                    </div>
                  <?php else: ?>
                    <div style="text-align:center; padding:12px; color:#406367; font-size:13px; font-weight:700;">⏳ Loading contact details...</div>
                  <?php endif; ?>
                </div>

                <div class="ad-share-row">
                  <a class="ad-share-btn" target="_blank" href="https://wa.me/?text=<?= rawurlencode(($ad['title'] ?? '') . ' - ' . $priceDisplay . ' | ' . $canonicalUrl) ?>">📲 Share WhatsApp</a>
                  <button type="button" class="ad-share-btn" id="copyAdLinkBtn" onclick="copyCurrentAdLink()">🔗 Copy Link</button>
                </div>

                <div style="display:flex; justify-content:space-between; align-items:center; margin-top:12px; padding-top:10px; border-top:1px solid #EBEFEF; font-size:11.5px; color:#6C8385; font-weight:700;">
                  <span>AD ID: <?= h($ad['id']) ?></span>
                  <span>📍 <?= h($ad['city'] ?? 'Tenkasi') ?></span>
                </div>
              </div>

              <!-- BUYER SAFETY TIPS -->
              <div class="ad-safety-box" style="margin-bottom:0; height:100%;">
                <div style="font-size: 14px; font-weight: 800; color: #002F34; margin-bottom:6px;">🛡️ Buyer Safety &amp; Verification Tips</div>
                <ul>
                  <li>Meet the seller in a safe public location and inspect the item directly.</li>
                  <li>Verify item condition or original property documents before making payment.</li>
                  <li>Need property document verification? Try our <a href="#" onclick="openLegalAdviceModal(); return false;" style="color:#002F34; font-weight:800;">Legal Advice</a> service.</li>
                </ul>
              </div>
            </section>
          </article>
        <?php endif; ?>

        <!-- 4. RELATED ADS SECTION BELOW -->
        <section class="related-ads-section" aria-label="Related Ads">
          <?php
            $adCityLower = $isFound ? strtolower(trim((string)($ad['city'] ?? 'Tenkasi'))) : '';
            $sameCatCount = 0;
            $sameCityCount = 0;
            foreach ($relatedAds as $relItem) {
              $relGroupId = mithraNormalizeCategoryGroup($relItem['propertyType'] ?? '')['id'];
              if ($isFound && $relGroupId === $cat['id']) $sameCatCount++;
              $relCityLow = strtolower(trim((string)($relItem['city'] ?? '')));
              $relLocLow = strtolower(trim((string)($relItem['location'] ?? '')));
              if ($adCityLower !== '' && ($relCityLow === $adCityLower || str_contains($relLocLow, $adCityLower))) {
                $sameCityCount++;
              }
            }
          ?>
          <div class="related-ads-header">
            <h2 data-i18n="related_ads_title">Related Ads</h2>
            <a class="related-view-more" href="index.html?category=<?= h(urlencode($cat['id'])) ?>">
              View all in <?= h($cat['en']) ?> →
            </a>
          </div>

          <?php if (!empty($relatedAds)): ?>
            <div class="related-filter-tabs" role="tablist" aria-label="Filter Related Ads">
              <button type="button" class="related-filter-pill active" onclick="filterRelatedAds('all', this)">
                All Related (<?= count($relatedAds) ?>)
              </button>
              <?php if ($isFound && $sameCatCount > 0): ?>
                <button type="button" class="related-filter-pill" onclick="filterRelatedAds('same_cat', this)">
                  Same Category • <?= h($cat['en']) ?> (<?= $sameCatCount ?>)
                </button>
              <?php endif; ?>
              <?php if ($isFound && $sameCityCount > 0): ?>
                <button type="button" class="related-filter-pill" onclick="filterRelatedAds('same_city', this)">
                  📍 Near <?= h($ad['city'] ?? 'Tenkasi') ?> (<?= $sameCityCount ?>)
                </button>
              <?php endif; ?>
            </div>
          <?php endif; ?>

          <?php if (empty($relatedAds)): ?>
            <div style="text-align:center; padding:24px; color:#6C8385; font-weight:700;">More listings coming soon.</div>
          <?php else: ?>
            <div class="feed-grid-4col" id="relatedAdsGrid">
              <?php foreach ($relatedAds as $rel):
                $relUrl = mithraBuildAdUrl($rel, false);
                $relImgs = mithraResolveAdImages($rel);
                $relImg = $relImgs[0] ?? '/assets/images/rec_house.png';
                $relMonthly = mithraIsMonthlyListing($rel);
                $relPrice = mithraFormatPrice($rel['price'] ?? 0, $relMonthly);
                $relSpec = trim((string)($rel['landmark'] ?? ''));
                if ($relSpec === '') {
                  if (mithraIsRealEstate($rel)) {
                    $relSpec = mithraFormatAreaDisplay($rel);
                  } else {
                    $specTmp = trim(implode(' • ', array_filter([$rel['rentalSubType'] ?? '', $rel['furnishingStatus'] ?? ''])));
                    $relSpec = $specTmp !== '' ? $specTmp : ($rel['propertyType'] ?? 'For Sale');
                  }
                }
                $relLoc = strtoupper(trim(explode(',', (string)($rel['location'] ?? 'TENKASI'))[0]));
                $relDate = mithraFormatDateLabel($rel['postedDate'] ?? '');
                $relFeat = !empty($rel['isFeatured']);
                $relPrem = !empty($rel['isPremium']);
                $relGroup = mithraNormalizeCategoryGroup($rel['propertyType'] ?? '');
                $isSameCatCard = $isFound && ($relGroup['id'] === $cat['id']);
                $relCityLow = strtolower(trim((string)($rel['city'] ?? '')));
                $relLocLow = strtolower(trim((string)($rel['location'] ?? '')));
                $isSameCityCard = ($adCityLower !== '') && ($relCityLow === $adCityLower || str_contains($relLocLow, $adCityLower));
              ?>
                <a href="<?= h($relUrl) ?>" class="mp-property-card <?= $relFeat ? 'is-featured-card' : '' ?> <?= $relPrem ? 'premium-card' : '' ?>" data-same-cat="<?= $isSameCatCard ? '1' : '0' ?>" data-same-city="<?= $isSameCityCard ? '1' : '0' ?>">
                  <div class="card-top-thumbnail">
                    <img src="<?= h($relImg) ?>" alt="<?= h($rel['title'] ?? '') ?>" loading="lazy">
                    <?php if ($relFeat): ?><div class="badge-hot-tag">FEATURED</div><?php endif; ?>
                    <?php if ($isSameCatCard): ?>
                      <div class="related-match-badge">Similar <?= h($relGroup['en']) ?></div>
                    <?php elseif ($isSameCityCard): ?>
                      <div class="related-match-badge">📍 Nearby</div>
                    <?php endif; ?>
                    <button type="button" class="card-favorite-icon" data-fav-id="<?= h($rel['id']) ?>" onclick="toggleFavorite(event, '<?= h($rel['id']) ?>')" title="Save Favorite" aria-label="Favorite">
                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                    </button>
                  </div>
                  <div class="card-content-wrap">
                    <div>
                      <div class="card-price-row">
                        <div class="card-price-text <?= $relPrem ? 'premium-price' : '' ?>"><?= h($relPrice) ?></div>
                        <?php if ($relPrem): ?>
                          <span class="card-inline-tag tag-premium">⭐ PREMIUM</span>
                        <?php elseif (!empty($rel['isVerified'])): ?>
                          <span class="card-inline-tag tag-free">✓ VERIFIED</span>
                        <?php endif; ?>
                      </div>
                      <div class="card-specs-line"><?= h($relSpec) ?></div>
                      <div class="card-title-text" title="<?= h($rel['title'] ?? '') ?>"><?= h($rel['title'] ?? '') ?></div>
                    </div>
                    <div class="card-footer-info">
                      <span class="card-footer-loc"><?= h($relLoc) ?></span>
                      <span class="card-footer-date"><?= h($relDate) ?></span>
                    </div>
                  </div>
                </a>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </section>

      </div>
    </main>

    <!-- 5. FOOTER -->
    <footer class="site-footer">
      <div class="container-xl">
        <div class="footer-columns">
          <div>
            <div class="footer-col-title" data-i18n="footer_loc_title">Popular Locations</div>
            <ul class="footer-links-list" id="footerLocationsList">
              <li><a href="index.html?location=Tenkasi">Tenkasi</a></li>
              <li><a href="index.html?location=Courtallam">Courtallam</a></li>
              <li><a href="index.html?location=Surandai">Surandai</a></li>
              <li><a href="index.html?location=Shenkottai">Shenkottai</a></li>
              <li><a href="index.html?location=Sankarankovil">Sankarankovil</a></li>
              <li><a href="index.html?location=Tirunelveli">Tirunelveli</a></li>
            </ul>
          </div>

          <div>
            <div class="footer-col-title" data-i18n="footer_cat_title">Trending Categories</div>
            <ul class="footer-links-list">
              <li><a href="index.html?category=cars">🚗 <span data-i18n="fcat_cars">Used Cars</span></a></li>
              <li><a href="index.html?category=mobiles">📱 <span data-i18n="fcat_mobiles">Mobiles &amp; Tablets</span></a></li>
              <li><a href="index.html?category=bikes">🏍️ <span data-i18n="fcat_bikes">Bikes &amp; Scooters</span></a></li>
              <li><a href="index.html?category=properties">🏠 <span data-i18n="fcat_properties">Properties &amp; Rentals</span></a></li>
              <li><a href="index.html?category=electronics">💻 <span data-i18n="fcat_electronics">Electronics &amp; Appliances</span></a></li>
              <li><a href="index.html?category=jobs">💼 <span data-i18n="fcat_jobs">Jobs</span></a></li>
            </ul>
          </div>

          <div>
            <div class="footer-col-title" data-i18n="footer_tools_title">Services &amp; Legal</div>
            <ul class="footer-links-list">
              <li><a onclick="openChatListModal()">💬 <span data-i18n="ftool_chat">My Chats</span></a></li>
              <li><a onclick="openBuyerBoardModal()">📋 <span data-i18n="ftool_demands">Buyer Demands</span></a></li>
              <li><a onclick="openCalculatorModal()">📐 <span data-i18n="ftool_calc">Land Unit Calculator</span></a></li>
              <li><a onclick="openLegalAdviceModal()">⚖️ <span data-i18n="ftool_legal">Legal Advice</span></a></li>
              <li><a href="terms.html">📜 <span data-i18n="ftool_terms">Terms &amp; Conditions</span></a></li>
              <li><a href="privacy.html">🔒 <span data-i18n="ftool_privacy">Privacy Policy</span></a></li>
              <li><a href="refund.html">💳 <span data-i18n="ftool_refund">Refund Policy</span></a></li>
            </ul>
          </div>

          <div>
            <div class="footer-col-title">mithraads.com (Buy &amp; Sell)</div>
            <p style="font-size: 12.5px; color: var(--mp-text-sec); line-height: 1.5; margin-bottom: 10px;" data-i18n="footer_about_desc">
              Trusted local classifieds marketplace to buy &amp; sell Cars, Bikes, Mobiles, Electronics, Furniture, Properties &amp; Jobs near you.
            </p>
            <div style="font-size: 12px; font-weight: 700; color: var(--mp-navy);">📞 Phone: <a href="tel:+919942101990" style="color: inherit; text-decoration: none;">+91 99421 01990</a></div>
            <div style="font-size: 12px; font-weight: 700; color: #25D366; margin-top: 4px;">💬 WhatsApp: <a href="https://wa.me/919942101990" target="_blank" style="color: inherit; text-decoration: none;">+91 99421 01990</a></div>
            <div style="font-size: 12px; font-weight: 700; color: #002f34; margin-top: 4px;">✉️ Email: <a href="mailto:info@mithraads.com" style="color: inherit; text-decoration: none;">info@mithraads.com</a></div>
          </div>
        </div>
      </div>

      <div class="footer-bottom-bar">
        <div class="container-xl" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
          <div>© 2026 <strong>mithraads.com</strong> • All Rights Reserved</div>
          <div>Direct Classifieds Marketplace • Zero Brokerage</div>
        </div>
      </div>
    </footer>

    <!-- MOBILE BOTTOM NAVIGATION -->
    <nav class="mobile-bottom-nav">
      <div class="nav-item" onclick="window.location.href='index.html'">
        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/></svg>
        <span data-i18n="nav_home">Home</span>
      </div>
      <div class="nav-item" onclick="openChatListModal()">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
        <span data-i18n="nav_chats">Chats</span>
      </div>
      <div class="nav-item-sell" onclick="openPostAdModal()">+</div>
      <div class="nav-item" onclick="window.location.href='index.html?favs=1'">
        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
        <span data-i18n="nav_favs">My Ads</span>
      </div>
      <div class="nav-item" onclick="openGoogleLoginModal()">
        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
        <span data-i18n="nav_account">Account</span>
      </div>
    </nav>

  </div>

  <!-- SHARED INTERACTIVE MODALS -->
  <div class="modal-overlay" id="calculatorModal">
    <div class="modal-sheet">
      <div class="modal-header">
        <div class="modal-title">📐 Land Unit Calculator</div>
        <button class="modal-close-btn" onclick="closeModal('calculatorModal')">✕</button>
      </div>
      <div class="modal-body">
        <div class="calc-input-group">
          <label>Enter Land Area Value:</label>
          <input type="number" id="calcInputVal" value="5" step="any">
        </div>
        <div class="calc-input-group">
          <label>Select Unit:</label>
          <select id="calcInputUnit">
            <option value="cent" selected>Cent</option>
            <option value="kuzhi">Kuzhi</option>
            <option value="acre">Acre</option>
            <option value="ground">Ground</option>
            <option value="hectare">Hectare</option>
            <option value="sqft">Square Feet (Sq.Ft)</option>
          </select>
        </div>
        <table class="calc-results-table">
          <tr><td>Cent</td><td id="resCent">5.00</td></tr>
          <tr><td>Kuzhi</td><td id="resKuzhi">15.13</td></tr>
          <tr><td>Acre</td><td id="resAcre">0.0500</td></tr>
          <tr><td>Ground</td><td id="resGround">0.91</td></tr>
          <tr><td>Hectare</td><td id="resHectare">0.0202</td></tr>
          <tr><td>Square Feet (Sq.Ft)</td><td id="resSqft">2,178.0</td></tr>
        </table>
      </div>
    </div>
  </div>

  <div class="modal-overlay" id="buyerBoardModal">
    <div class="modal-sheet">
      <div class="modal-header">
        <div class="modal-title">📋 Buyer Demands Board</div>
        <button class="modal-close-btn" onclick="closeModal('buyerBoardModal')">✕</button>
      </div>
      <div class="modal-body" id="buyerBoardList"></div>
    </div>
  </div>

  <div class="modal-overlay" id="googleLoginModal">
    <div class="modal-sheet" style="max-width: 420px;">
      <div class="modal-header">
        <div class="modal-title">mithraads.com - Sign In</div>
        <button class="modal-close-btn" onclick="closeModal('googleLoginModal')">✕</button>
      </div>
      <div class="modal-body" id="googleLoginBody"></div>
    </div>
  </div>

  <div class="modal-overlay" id="userPhoneModal">
    <div class="modal-sheet" style="max-width: 440px; padding: 0; overflow: hidden; border-radius: 16px;">
      <div style="background: linear-gradient(135deg, #002f34 0%, #004d40 100%); color: #fff; padding: 20px 24px; position: relative;">
        <button class="modal-close-btn" style="position: absolute; right: 16px; top: 16px; color: #fff; background: rgba(255,255,255,0.15); border-radius: 50%; width: 30px; height: 30px; display: flex; align-items: center; justify-content: center; font-size: 14px;" onclick="closeModal('userPhoneModal')">✕</button>
        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 4px;">
          <span style="font-size: 22px;">📱</span>
          <div style="font-size: 17px; font-weight: 800;">Add Mobile Number</div>
        </div>
        <div style="font-size: 12px; color: #E0F2FE;">Enter your mobile number to unlock 3 free seller contacts</div>
      </div>
      <div class="modal-body" style="padding: 22px 24px;">
        <form onsubmit="handleUserPhoneSubmit(event)">
          <div style="font-size: 13px; color: #475569; margin-bottom: 14px; line-height: 1.5;">
            Welcome <b id="userPhoneModalName" style="color: #0F172A;">User</b>! Your Gmail account (<span id="userPhoneModalEmail" style="color:#0284C7; font-weight:700;"></span>) is linked.
          </div>
          <div style="margin-bottom: 16px;">
            <label style="display: block; font-size: 12.5px; font-weight: 700; color: #1E293B; margin-bottom: 6px;">10-Digit Mobile Number *</label>
            <div style="display: flex; gap: 8px;">
              <span style="padding: 11px 12px; background: #F1F5F9; border: 1.5px solid #CBD5E1; border-radius: 8px; font-size: 14px; font-weight: 700; color: #1E293B;">+91</span>
              <input type="tel" id="primaryUserPhoneInput" required maxlength="10" placeholder="e.g. 99421 01990" style="flex: 1; padding: 11px 14px; border: 1.5px solid #CBD5E1; border-radius: 8px; font-size: 15px; font-weight: 600;">
            </div>
            <div style="font-size: 11.5px; color: #059669; font-weight: 700; margin-top: 6px; display: flex; align-items: center; gap: 4px;">
              <span>✓</span> No OTP required - save once and continue!
            </div>
          </div>
          <button type="submit" style="width: 100%; background: #002f34; color: #fff; border: none; padding: 13px; border-radius: 8px; font-size: 14.5px; font-weight: 800; cursor: pointer;">
            🔓 Save &amp; Unlock Free Contact
          </button>
        </form>
      </div>
    </div>
  </div>

  <div class="modal-overlay" id="contactUnlockModal">
    <div class="modal-sheet" style="max-width: 440px;">
      <div class="modal-header">
        <div class="modal-title">📞 Unlock Seller Contact</div>
        <button class="modal-close-btn" onclick="closeModal('contactUnlockModal')">✕</button>
      </div>
      <div class="modal-body" id="contactUnlockBody"></div>
    </div>
  </div>

  <div class="modal-overlay" id="legalAdviceModal">
    <div class="modal-sheet" style="max-width: 520px; padding: 0; overflow: hidden; border-radius: 16px;">
      <div style="background: linear-gradient(135deg, #0F172A 0%, #1E293B 100%); color: #fff; padding: 22px 24px; position: relative;">
        <button class="modal-close-btn" style="position: absolute; right: 16px; top: 16px; color: #fff; background: rgba(255,255,255,0.15); border-radius: 50%; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; font-size: 14px;" onclick="closeModal('legalAdviceModal')">✕</button>
        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 6px;">
          <span style="font-size: 24px;">⚖️</span>
          <div style="font-size: 18px; font-weight: 800;">Legal Advice &amp; Verification</div>
        </div>
        <div style="font-size: 12.5px; color: #E2E8F0; line-height: 1.5;">Experienced property legal guidance &amp; document verification across Tenkasi &amp; Tamil Nadu</div>
      </div>
      <div class="modal-body" style="padding: 22px 24px;">
        <form id="legalAdviceForm" onsubmit="handleLegalAdviceSubmit(event)">
          <div class="post-form-row"><label>Your Name*</label><input type="text" name="name" required placeholder="e.g. Murugan"></div>
          <div class="post-form-row"><label>Mobile Number*</label><input type="tel" name="phone" required placeholder="e.g. 99421 01990"></div>
          <div class="post-form-row"><label>Property Location*</label><input type="text" name="location" required placeholder="e.g. Tenkasi"></div>
          <div class="post-form-row">
            <label>Legal Service Needed*</label>
            <select name="serviceType" style="font-weight: 700;">
              <option value="Document &amp; Deed Verification">📜 Document &amp; Deed Verification</option>
              <option value="Patta &amp; Chitta Transfer">📑 Patta &amp; Chitta Transfer</option>
              <option value="Encumbrance Certificate (EC) Check">🔍 Encumbrance Certificate (EC) Check</option>
              <option value="Land Survey &amp; Boundary Check">📐 Land Survey &amp; Boundary Check</option>
              <option value="DTCP / RERA Approval Guidance">🏛️ DTCP / RERA Approval Guidance</option>
              <option value="General Real Estate Legal Advice">⚖️ General Real Estate Legal Advice</option>
            </select>
          </div>
          <div class="post-form-row"><label>Additional Notes</label><textarea name="notes" placeholder="Enter details or questions about your property..."></textarea></div>
          <button type="submit" id="submitLegalAdviceBtn" style="width: 100%; background: linear-gradient(135deg, #0F172A, #1E293B); color: #fff; border: 1px solid #F59E0B; padding: 13px; border-radius: 10px; font-size: 15px; font-weight: 800; cursor: pointer;">⚖️ Submit Request</button>
        </form>
        <div id="legalAdviceSuccessBox" style="display: none; background: #ECFDF5; border: 1.5px solid #86EFAC; border-radius: 12px; padding: 16px; margin-top: 14px; text-align: center;">
          <div style="font-size: 32px; margin-bottom: 6px;">✅</div>
          <div style="font-size: 15px; font-weight: 800; color: #065F46; margin-bottom: 6px;">Request Submitted Successfully!</div>
          <div style="display: flex; gap: 8px; justify-content: center;">
            <a href="https://wa.me/919942101990" target="_blank" style="padding: 8px 14px; background: #25D366; color: white; border-radius: 8px; font-size: 12.5px; font-weight: 700; text-decoration: none;">💬 WhatsApp</a>
            <a href="tel:9942101990" style="padding: 8px 14px; background: #0F172A; color: white; border-radius: 8px; font-size: 12.5px; font-weight: 700; text-decoration: none;">📞 Call Now</a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="modal-overlay" id="locationPickerModal">
    <div class="modal-sheet" style="max-width: 460px; padding: 0; overflow: hidden; border-radius: 16px;">
      <div style="background: linear-gradient(135deg, #002f34 0%, #004d40 100%); color: #fff; padding: 18px 22px; position: relative;">
        <button class="modal-close-btn" style="position: absolute; right: 16px; top: 16px; color: #fff; background: rgba(255,255,255,0.15); border-radius: 50%; width: 30px; height: 30px; display: flex; align-items: center; justify-content: center; font-size: 14px;" onclick="closeModal('locationPickerModal')">✕</button>
        <div style="display: flex; align-items: center; gap: 8px;"><span style="font-size: 20px;">📍</span><div style="font-size: 16px; font-weight: 800;">Select Location / GPS</div></div>
      </div>
      <div class="modal-body" style="padding: 18px 22px;">
        <button type="button" id="gpsDetectBtn" onclick="detectGpsLocation()" style="width: 100%; background: linear-gradient(135deg, #2563EB, #1D4ED8); color: #fff; border: none; padding: 12px 14px; border-radius: 10px; font-size: 13.5px; font-weight: 800; cursor: pointer; margin-bottom: 12px;">📡 Use Current GPS Location</button>
        <div id="gpsStatusBox" style="display: none; font-size: 12px; padding: 8px 12px; border-radius: 8px; margin-bottom: 12px; font-weight: 600;"></div>
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px;">
          <button type="button" onclick="window.location.href='index.html?location=all'" style="padding: 9px 10px; background: #ECFDF5; border: 1.5px solid #10B981; color: #065F46; border-radius: 8px; font-size: 12px; font-weight: 800; cursor: pointer; text-align: left;">🌐 All Areas</button>
          <button type="button" onclick="window.location.href='index.html?location=Tenkasi'" style="padding: 9px 10px; background: #F8FAFC; border: 1px solid #CBD5E1; color: #0F172A; border-radius: 8px; font-size: 12px; font-weight: 700; cursor: pointer; text-align: left;">📍 Tenkasi</button>
          <button type="button" onclick="window.location.href='index.html?location=Courtallam'" style="padding: 9px 10px; background: #F8FAFC; border: 1px solid #CBD5E1; color: #0F172A; border-radius: 8px; font-size: 12px; font-weight: 700; cursor: pointer; text-align: left;">📍 Courtallam</button>
          <button type="button" onclick="window.location.href='index.html?location=Surandai'" style="padding: 9px 10px; background: #F8FAFC; border: 1px solid #CBD5E1; color: #0F172A; border-radius: 8px; font-size: 12px; font-weight: 700; cursor: pointer; text-align: left;">📍 Surandai</button>
          <button type="button" onclick="window.location.href='index.html?location=Shenkottai'" style="padding: 9px 10px; background: #F8FAFC; border: 1px solid #CBD5E1; color: #0F172A; border-radius: 8px; font-size: 12px; font-weight: 700; cursor: pointer; text-align: left;">📍 Shenkottai</button>
          <button type="button" onclick="window.location.href='index.html?location=Tirunelveli'" style="padding: 9px 10px; background: #F8FAFC; border: 1px solid #CBD5E1; color: #0F172A; border-radius: 8px; font-size: 12px; font-weight: 700; cursor: pointer; text-align: left;">📍 Tirunelveli</button>
        </div>
      </div>
    </div>
  </div>

  <div class="modal-overlay" id="chatModal">
    <div class="modal-sheet" style="max-width: 520px;">
      <div class="modal-header">
        <div class="modal-title" id="chatModalTitle">💬 My Chats</div>
        <button class="modal-close-btn" onclick="closeModal('chatModal')">✕</button>
      </div>
      <div class="modal-body" id="chatModalBody"></div>
    </div>
  </div>

  <script>
    window.__CURRENT_AD__ = <?= $jsSafeAd ?>;
    window.__AD_GALLERY__ = <?= $jsSafeImages ?>;
    window.__AD_CANONICAL_URL__ = <?= $jsSafeUrl ?>;
    window.__AD_TITLE__ = <?= $jsSafeTitle ?>;
  </script>
  <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
  <script src="https://www.gstatic.com/firebasejs/10.12.2/firebase-app-compat.js"></script>
  <script src="https://www.gstatic.com/firebasejs/10.12.2/firebase-auth-compat.js"></script>
  <script src="https://www.gstatic.com/firebasejs/10.12.2/firebase-firestore-compat.js"></script>
  <script src="https://accounts.google.com/gsi/client" async defer></script>
  <script src="js/app.js?v=20261222_v24"></script>
</body>
</html>
<?php
$adRenderedHtml = ob_get_clean();
$pdoConn = function_exists('getDbConnection') ? getDbConnection() : null;
echo injectCustomCodeIntoHtml($adRenderedHtml, $pdoConn, false);

