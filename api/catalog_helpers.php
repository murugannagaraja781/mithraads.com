<?php
/**
 * mithraads.com - Shared Catalog, SEO & Related Ads Helpers
 */

require_once __DIR__ . '/config.php';

/**
 * Fetch all property/classified listings from MySQL with JSON fallback.
 */
function getPropertiesData($includeCustomBase64 = false) {
    $pdo = getDbConnection();
    if ($pdo) {
        try {
            $stmt = $pdo->query("SELECT * FROM `properties` ORDER BY `postedDate` DESC, `created_at` DESC");
            $rows = $stmt->fetchAll();
            if ($rows !== false) {
                $properties = [];
                foreach ($rows as $r) {
                    $rawImageUrls = json_decode($r['imageUrls'] ?? '[]', true);
                    if (!is_array($rawImageUrls)) {
                        if (!empty($r['imageUrls']) && (str_starts_with($r['imageUrls'], '/9j/') || str_starts_with($r['imageUrls'], 'data:image/') || strlen($r['imageUrls']) > 500)) {
                            $uploadDir = __DIR__ . '/uploads/props';
                            if (!file_exists($uploadDir)) @mkdir($uploadDir, 0777, true);
                            $cleanBase64 = preg_replace('/^data:image\/[a-zA-Z0-9+]+;base64,/', '', $r['imageUrls']);
                            $decoded = base64_decode($cleanBase64);
                            $filename = 'prop_' . preg_replace('/[^a-zA-Z0-9_-]/', '', $r['id'] ?? 'unknown') . '_img.jpg';
                            @file_put_contents($uploadDir . '/' . $filename, $decoded);
                            $serverHost = $_SERVER['HTTP_HOST'] ?? 'mithraads.com';
                            $publicUrl = 'https://' . $serverHost . '/api/uploads/props/' . $filename;
                            $rawImageUrls = [$publicUrl];
                            try {
                                $pdo->exec("UPDATE `properties` SET `imageUrls` = " . $pdo->quote(json_encode([$publicUrl])) . " WHERE `id` = " . $pdo->quote($r['id']));
                            } catch (Exception $e) {}
                        } else {
                            $rawImageUrls = [];
                        }
                    } else {
                        $updatedArray = [];
                        $hasBase64 = false;
                        foreach ($rawImageUrls as $idx => $u) {
                            if (is_string($u) && (str_starts_with($u, '/9j/') || str_starts_with($u, 'data:image/') || strlen($u) > 500)) {
                                $uploadDir = __DIR__ . '/uploads/props';
                                if (!file_exists($uploadDir)) @mkdir($uploadDir, 0777, true);
                                $cleanBase64 = preg_replace('/^data:image\/[a-zA-Z0-9+]+;base64,/', '', $u);
                                $decoded = base64_decode($cleanBase64);
                                $filename = 'prop_' . preg_replace('/[^a-zA-Z0-9_-]/', '', $r['id'] ?? 'unknown') . '_' . $idx . '.jpg';
                                @file_put_contents($uploadDir . '/' . $filename, $decoded);
                                $serverHost = $_SERVER['HTTP_HOST'] ?? 'mithraads.com';
                                $publicUrl = 'https://' . $serverHost . '/api/uploads/props/' . $filename;
                                $updatedArray[] = $publicUrl;
                                $hasBase64 = true;
                            } else {
                                $updatedArray[] = $u;
                            }
                        }
                        if ($hasBase64) {
                            $rawImageUrls = $updatedArray;
                            try {
                                $pdo->exec("UPDATE `properties` SET `imageUrls` = " . $pdo->quote(json_encode($rawImageUrls)) . " WHERE `id` = " . $pdo->quote($r['id']));
                            } catch (Exception $e) {}
                        }
                    }

                    $firstImageUrl = count($rawImageUrls) > 0 ? $rawImageUrls[0] : null;

                    $properties[] = [
                        'id' => $r['id'],
                        'title' => $r['title'] ?? '',
                        'description' => $r['description'] ?? '',
                        'price' => (float)($r['price'] ?? 0),
                        'location' => $r['location'] ?? 'Tenkasi',
                        'city' => $r['city'] ?? 'Tenkasi',
                        'propertyType' => $r['propertyType'] ?? 'Land',
                        'areaSqFt' => (int)($r['areaSqFt'] ?? 0),
                        'superBuiltUpSqFt' => isset($r['superBuiltUpSqFt']) ? (int)$r['superBuiltUpSqFt'] : null,
                        'carpetAreaSqFt' => isset($r['carpetAreaSqFt']) ? (int)$r['carpetAreaSqFt'] : null,
                        'bedrooms' => isset($r['bedrooms']) && $r['bedrooms'] !== '' ? (int)$r['bedrooms'] : null,
                        'bathrooms' => isset($r['bathrooms']) && $r['bathrooms'] !== '' ? (int)$r['bathrooms'] : null,
                        'furnishingStatus' => $r['furnishingStatus'] ?? 'Unfurnished',
                        'facing' => $r['facing'] ?? 'East',
                        'floor' => $r['floor'] ?? 'Ground Floor',
                        'maintenanceMonthly' => isset($r['maintenanceMonthly']) ? (float)$r['maintenanceMonthly'] : null,
                        'landmark' => $r['landmark'] ?? '',
                        'posterType' => $r['posterType'] ?? 'Direct Owner',
                        'landUnit' => $r['landUnit'] ?? null,
                        'landUnitValue' => isset($r['landUnitValue']) ? (float)$r['landUnitValue'] : null,
                        'landFeatures' => json_decode($r['landFeatures'] ?? '[]', true) ?: [],
                        'approvalType' => $r['approvalType'] ?? null,
                        'isBankLoanAvailable' => (bool)($r['isBankLoanAvailable'] ?? false),
                        'isPriceNegotiable' => (bool)($r['isPriceNegotiable'] ?? true),
                        'waterSource' => $r['waterSource'] ?? 'Both',
                        'hasLift' => (bool)($r['hasLift'] ?? false),
                        'hasTrees' => (bool)($r['hasTrees'] ?? false),
                        'treesDetails' => $r['treesDetails'] ?? '',
                        'hasIncome' => (bool)($r['hasIncome'] ?? false),
                        'incomeDetails' => $r['incomeDetails'] ?? '',
                        'isLease' => (bool)($r['isLease'] ?? false),
                        'rentalSubType' => $r['rentalSubType'] ?? '',
                        'advanceAmount' => isset($r['advanceAmount']) ? (float)$r['advanceAmount'] : null,
                        'commercialAreaType' => $r['commercialAreaType'] ?? '',
                        'hasTable' => (bool)($r['hasTable'] ?? false),
                        'hasFan' => (bool)($r['hasFan'] ?? false),
                        'hasWaterSupply' => (bool)($r['hasWaterSupply'] ?? false),
                        'hasShutter' => (bool)($r['hasShutter'] ?? false),
                        'powerPhase' => $r['powerPhase'] ?? 'Single Phase',
                        'contactPhone' => $r['contactPhone'] ?? '+91 99421 01990',
                        'sellerName' => $r['sellerName'] ?? 'Direct Owner',
                        'sellerPhone' => $r['sellerPhone'] ?? '+91 99421 01990',
                        'imageKeys' => json_decode($r['imageKeys'] ?? '[]', true) ?: [],
                        'imageUrls' => $rawImageUrls,
                        'imageUrl' => $firstImageUrl,
                        'customImageBase64' => $includeCustomBase64 ? ($r['customImageBase64'] ?? null) : null,
                        'amenities' => json_decode($r['amenities'] ?? '[]', true) ?: [],
                        'agent' => [
                            'id' => $r['agent_id'] ?? 'admin_agent',
                            'name' => $r['agent_name'] ?? $r['sellerName'] ?? 'Direct Owner',
                            'agencyName' => $r['agent_agencyName'] ?? 'Direct Owner',
                            'phone' => $r['agent_phone'] ?? $r['sellerPhone'] ?? '+91 99421 01990',
                            'email' => $r['agent_email'] ?? 'info@mithraads.com'
                        ],
                        'postedDate' => $r['postedDate'] ?? $r['created_at'] ?? date('c'),
                        'status' => $r['status'] ?? 'active',
                        'isFavorite' => (bool)($r['isFavorite'] ?? false),
                        'isVerified' => (bool)($r['isVerified'] ?? true),
                        'isFeatured' => (bool)($r['isFeatured'] ?? false),
                        'isUserPosted' => (bool)($r['isUserPosted'] ?? false),
                        'isPremium' => (bool)($r['isPremium'] ?? false),
                        'views' => (int)($r['views'] ?? 0),
                        'enquiries' => (int)($r['enquiries'] ?? 0)
                    ];
                }
                return $properties;
            }
        } catch (Exception $e) {
            // DB table query failed, fallback to json storage
        }
    }
    return readJsonStorage('properties.json');
}

function mithraNormalizeCategoryGroup($propType) {
    $t = strtolower(trim((string)$propType));
    if (str_contains($t, 'commercial vehicle') || str_contains($t, 'truck') || str_contains($t, 'pickup') || str_contains($t, 'tractor')) {
        return ['id' => 'commercial', 'en' => 'Commercial Vehicles', 'ta' => 'வணிக வாகனங்கள்', 'img' => 'assets/images/cat_commercial.jpg'];
    }
    if (str_contains($t, 'bike') || str_contains($t, 'scooter') || str_contains($t, 'motorcycle') || str_contains($t, 'cycle')) {
        return ['id' => 'bikes', 'en' => 'Bikes & Scooters', 'ta' => 'பைக் & ஸ்கூட்டர்', 'img' => 'assets/images/cat_bike.jpg'];
    }
    if (str_contains($t, 'car')) {
        return ['id' => 'cars', 'en' => 'Cars', 'ta' => 'கார்கள்', 'img' => 'assets/images/cat_car.jpg'];
    }
    if (str_contains($t, 'mobile') || str_contains($t, 'phone') || str_contains($t, 'tablet')) {
        return ['id' => 'mobiles', 'en' => 'Mobiles & Tablets', 'ta' => 'மொபைல்கள்', 'img' => 'assets/images/cat_mobile.jpg'];
    }
    if (str_contains($t, 'electronic') || str_contains($t, 'appliance') || str_contains($t, 'laptop') || str_contains($t, 'tv')) {
        return ['id' => 'electronics', 'en' => 'Electronics & Appliances', 'ta' => 'எலக்ட்ரானிக்ஸ்', 'img' => 'assets/images/cat_electronics.jpg'];
    }
    if (str_contains($t, 'job') || str_contains($t, 'hiring')) {
        return ['id' => 'jobs', 'en' => 'Jobs', 'ta' => 'வேலைவாய்ப்பு', 'img' => 'assets/images/cat_jobs.jpg'];
    }
    if (str_contains($t, 'furniture') || str_contains($t, 'sofa') || str_contains($t, 'bed')) {
        return ['id' => 'furniture', 'en' => 'Furniture', 'ta' => 'பர்னிச்சர்', 'img' => 'assets/images/cat_furniture.jpg'];
    }
    if (str_contains($t, 'fashion') || str_contains($t, 'watch') || str_contains($t, 'shoe')) {
        return ['id' => 'fashion', 'en' => 'Fashion', 'ta' => 'ஃபேஷன்', 'img' => 'assets/images/cat_fashion.jpg'];
    }
    if (str_contains($t, 'book') || str_contains($t, 'sport') || str_contains($t, 'hobbi') || str_contains($t, 'guitar')) {
        return ['id' => 'hobbies', 'en' => 'Books & Sports', 'ta' => 'புத்தகம் & விளையாட்டு', 'img' => 'assets/images/cat_hobbies.jpg'];
    }
    if (str_contains($t, 'pet') || str_contains($t, 'dog') || str_contains($t, 'bird')) {
        return ['id' => 'pets', 'en' => 'Pets', 'ta' => 'செல்லப்பிராணிகள்', 'img' => 'assets/images/cat_pets.jpg'];
    }
    if (str_contains($t, 'service') || str_contains($t, 'repair')) {
        return ['id' => 'services', 'en' => 'Services', 'ta' => 'சேவைகள்', 'img' => 'assets/images/cat_services.jpg'];
    }
    return ['id' => 'properties', 'en' => 'Properties', 'ta' => 'சொத்துக்கள்', 'img' => 'assets/images/rec_house.png'];
}

function mithraIsRealEstate($prop) {
    $t = strtolower((string)($prop['propertyType'] ?? ''));
    if (str_contains($t, 'commercial vehicle')) return false;
    foreach (['house', 'villa', 'land', 'plot', 'farm', 'thottam', 'shop', 'office', 'apartment', 'flat', 'rental', 'lease'] as $k) {
        if (str_contains($t, $k)) return true;
    }
    return $t === 'commercial';
}

function mithraIsMonthlyListing($prop) {
    $t = strtolower((string)($prop['propertyType'] ?? ''));
    return str_contains($t, 'rental') || str_contains($t, 'lease') || str_contains($t, 'job') || str_contains($t, 'வாடகை');
}

function mithraFormatInr($num) {
    $num = (string)((int)round((float)$num));
    if (strlen($num) <= 3) return $num;
    $last3 = substr($num, -3);
    $rest = substr($num, 0, -3);
    $rest = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $rest);
    return $rest . ',' . $last3;
}

function mithraFormatPrice($amount, $isMonthly = false) {
    $val = (float)($amount ?? 0);
    if ($val <= 0) return 'Price on Call';
    return '₹ ' . mithraFormatInr($val) . ($isMonthly ? '/mo' : '');
}

function mithraFormatAreaDisplay($prop) {
    if (!empty($prop['landUnitValue']) && !empty($prop['landUnit'])) {
        return $prop['landUnitValue'] . ' ' . $prop['landUnit'];
    }
    return ((int)($prop['areaSqFt'] ?? 0)) . ' sq.ft';
}

function mithraFormatDateLabel($dateStr) {
    if (empty($dateStr)) return 'TODAY';
    $ts = strtotime((string)$dateStr);
    if ($ts === false) return 'RECENT';
    $today = strtotime(date('Y-m-d'));
    $dayTs = strtotime(date('Y-m-d', $ts));
    $diff = (int)(($today - $dayTs) / 86400);
    if ($diff <= 0) return 'TODAY';
    if ($diff === 1) return 'YESTERDAY';
    return strtoupper(date('M d', $ts));
}

function mithraNormalizeImagePath($url) {
    if (!is_string($url)) return '';
    $u = trim($url);
    if ($u === '') return '';
    if (str_starts_with($u, '../')) $u = substr($u, 3);
    // Map legacy image filenames seamlessly to clean cat_*.jpg equivalents while keeping external uploads intact
    $u = preg_replace('/\/assets\/images\/olx_([a-z]+)\.(jpg|png|webp)/i', '/assets/images/cat_$1.$2', $u);
    $u = preg_replace('/^assets\/images\/olx_([a-z]+)\.(jpg|png|webp)/i', 'assets/images/cat_$1.$2', $u);
    if (!str_starts_with($u, 'http') && !str_starts_with($u, 'data:') && !str_starts_with($u, '/')) {
        $u = '/' . $u;
    }
    return $u;
}

function mithraResolveAdImages($prop) {
    $raw = is_array($prop['imageUrls'] ?? null) ? $prop['imageUrls'] : [];
    $imgs = [];
    foreach ($raw as $item) {
        $clean = mithraNormalizeImagePath($item);
        if ($clean !== '') $imgs[] = $clean;
    }
    if (empty($imgs) && !empty($prop['imageUrl'])) {
        $clean = mithraNormalizeImagePath($prop['imageUrl']);
        if ($clean !== '') $imgs[] = $clean;
    }
    if (empty($imgs)) {
        $cat = mithraNormalizeCategoryGroup($prop['propertyType'] ?? '');
        $imgs[] = '/' . ltrim($cat['img'], '/');
    }
    return array_values(array_unique($imgs));
}

function mithraAbsUrl($path) {
    if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
        return $path;
    }
    $clean = '/' . ltrim((string)$path, '/');
    return 'https://mithraads.com' . $clean;
}

function mithraSlugify($text) {
    $s = strtolower(trim((string)$text));
    $s = preg_replace('/[^a-z0-9]+/', '-', $s);
    $s = trim($s, '-');
    return $s;
}

function mithraBuildAdSlug($prop) {
    $titleSlug = mithraSlugify($prop['title'] ?? '');
    $cat = mithraNormalizeCategoryGroup($prop['propertyType'] ?? '');
    $citySlug = mithraSlugify($prop['city'] ?? $prop['location'] ?? 'tenkasi');
    $parts = [];
    if ($titleSlug !== '') {
        $parts[] = $titleSlug;
    } else {
        $parts[] = mithraSlugify($cat['en'] ?: 'listing');
    }
    if ($citySlug !== '' && !str_contains($parts[0], $citySlug)) {
        $parts[] = $citySlug;
    }
    $slug = implode('-', array_filter($parts));
    if (strlen($slug) > 72) {
        $slug = rtrim(substr($slug, 0, 72), '-');
    }
    return $slug ?: 'classified-ad';
}

function mithraBuildAdUrl($prop, $absolute = false) {
    $slug = mithraBuildAdSlug($prop);
    $id = urlencode((string)($prop['id'] ?? ''));
    $rel = 'ad.php?slug=' . urlencode($slug) . '&id=' . $id;
    return $absolute ? ('https://mithraads.com/' . $rel) : $rel;
}

function mithraGetCustomFieldsForAd($adId) {
    $pdo = getDbConnection();
    if (!$pdo || empty($adId)) return [];
    try {
        $stmt = $pdo->prepare("SELECT cf.`field_name`, cf.`field_label`, v.`value`
            FROM `ad_custom_values` v
            INNER JOIN `category_custom_fields` cf ON cf.`id` = v.`custom_field_id`
            WHERE v.`ad_id` = ? AND COALESCE(TRIM(v.`value`), '') != ''
            ORDER BY cf.`display_order` ASC, cf.`id` ASC");
        $stmt->execute([$adId]);
        $out = [];
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $r) {
            $val = trim((string)$r['value']);
            if (str_starts_with($val, '[')) {
                $arr = json_decode($val, true);
                if (is_array($arr)) $val = implode(', ', $arr);
            }
            $out[] = ['label' => trim((string)($r['field_label'] ?: $r['field_name'])), 'val' => $val];
        }
        return $out;
    } catch (Exception $e) {
        return [];
    }
}

function mithraGetSpecsRows($prop) {
    $type = strtolower((string)($prop['propertyType'] ?? ''));
    $rows = [];
    if (mithraIsRealEstate($prop)) {
        $rows = [
            ['label' => 'Property Type', 'val' => $prop['propertyType'] ?: 'Property'],
            ['label' => 'Area / Size', 'val' => mithraFormatAreaDisplay($prop)],
            ['label' => 'Facing', 'val' => $prop['facing'] ?: 'East'],
            ['label' => 'Approval', 'val' => $prop['approvalType'] ?: 'Patta / Approved']
        ];
        if (!empty($prop['bedrooms'])) $rows[] = ['label' => 'Bedrooms', 'val' => $prop['bedrooms'] . ' BHK'];
        if (!empty($prop['bathrooms'])) $rows[] = ['label' => 'Bathrooms', 'val' => (string)$prop['bathrooms']];
        if (!empty($prop['furnishingStatus'])) $rows[] = ['label' => 'Furnishing', 'val' => $prop['furnishingStatus']];
        if (!empty($prop['floor'])) $rows[] = ['label' => 'Floor', 'val' => $prop['floor']];
        if (!empty($prop['advanceAmount'])) $rows[] = ['label' => 'Advance Deposit', 'val' => '₹ ' . mithraFormatInr($prop['advanceAmount'])];
    } elseif (str_contains($type, 'job')) {
        $rows = [
            ['label' => 'Category', 'val' => $prop['rentalSubType'] ?: 'Jobs'],
            ['label' => 'Role / Shift', 'val' => $prop['landmark'] ?: 'Full Time'],
            ['label' => 'Experience', 'val' => $prop['furnishingStatus'] ?: 'Fresher / Experienced'],
            ['label' => 'Joining', 'val' => $prop['approvalType'] ?: 'Immediate Joining']
        ];
    } else {
        $isVehicle = false;
        foreach (['car', 'bike', 'scooter', 'motorcycle', 'commercial vehicle', 'truck', 'pickup'] as $kw) {
            if (str_contains($type, $kw)) { $isVehicle = true; break; }
        }
        if ($isVehicle) {
            $rows = [
                ['label' => 'Category', 'val' => $prop['propertyType'] ?: 'Vehicle'],
                ['label' => 'Brand / Model', 'val' => $prop['rentalSubType'] ?: ($prop['propertyType'] ?: 'Vehicle')],
                ['label' => 'Key Specs', 'val' => $prop['landmark'] ?: 'Well Maintained'],
                ['label' => 'Condition', 'val' => $prop['furnishingStatus'] ?: 'Used - Good'],
                ['label' => 'Location', 'val' => trim(explode(',', (string)($prop['location'] ?: 'Tenkasi'))[0])]
            ];
        } else {
            $rows = [
                ['label' => 'Category', 'val' => $prop['propertyType'] ?: 'Classified'],
                ['label' => 'Sub-Category', 'val' => $prop['rentalSubType'] ?: 'Standard'],
                ['label' => 'Highlights', 'val' => $prop['landmark'] ?: 'Original Quality'],
                ['label' => 'Condition', 'val' => $prop['furnishingStatus'] ?: 'Like New'],
                ['label' => 'Location', 'val' => trim(explode(',', (string)($prop['location'] ?: 'Tenkasi'))[0])]
            ];
        }
    }

    if (!empty($prop['id'])) {
        $custom = mithraGetCustomFieldsForAd($prop['id']);
        foreach ($custom as $cf) {
            $rows[] = $cf;
        }
    }
    return $rows;
}

function mithraGetRelatedAds($currentAd, $allAds, $limit = 8) {
    $currentId = (string)($currentAd['id'] ?? '');
    $currGroup = mithraNormalizeCategoryGroup($currentAd['propertyType'] ?? '')['id'];
    $currType = strtolower(trim((string)($currentAd['propertyType'] ?? '')));
    $currCity = strtolower(trim((string)($currentAd['city'] ?? '')));
    $currLocHead = strtolower(trim(explode(',', (string)($currentAd['location'] ?? ''))[0]));
    $currSub = strtolower(trim((string)($currentAd['rentalSubType'] ?? '')));
    $currPrice = (float)($currentAd['price'] ?? 0);

    $scored = [];
    foreach ($allAds as $item) {
        if ((string)($item['id'] ?? '') === $currentId) continue;
        if (strtolower((string)($item['status'] ?? 'active')) !== 'active') continue;

        $score = 0;
        $g = mithraNormalizeCategoryGroup($item['propertyType'] ?? '')['id'];
        $t = strtolower(trim((string)($item['propertyType'] ?? '')));
        $city = strtolower(trim((string)($item['city'] ?? '')));
        $loc = strtolower(trim((string)($item['location'] ?? '')));
        $sub = strtolower(trim((string)($item['rentalSubType'] ?? '')));
        $price = (float)($item['price'] ?? 0);

        if ($g === $currGroup) $score += 60;
        if ($currType !== '' && $t === $currType) $score += 25;
        if ($currCity !== '' && ($city === $currCity || str_contains($loc, $currCity))) $score += 20;
        elseif ($currLocHead !== '' && str_contains($loc, $currLocHead)) $score += 12;
        if ($currSub !== '' && $sub === $currSub) $score += 15;
        if ($currPrice > 0 && $price > 0) {
            $ratio = $price / $currPrice;
            if ($ratio >= 0.4 && $ratio <= 2.5) $score += 10;
        }
        if (!empty($item['isVerified'])) $score += 3;
        if (!empty($item['isFeatured'])) $score += 2;

        $scored[] = ['score' => $score, 'ts' => strtotime((string)($item['postedDate'] ?? '')) ?: 0, 'ad' => $item];
    }

    usort($scored, function ($a, $b) {
        if ($b['score'] !== $a['score']) return $b['score'] <=> $a['score'];
        return $b['ts'] <=> $a['ts'];
    });

    return array_slice(array_column($scored, 'ad'), 0, $limit);
}

function mithraIncrementAdViews($propId) {
    $pdo = getDbConnection();
    if (!$pdo || empty($propId)) return;
    try {
        $stmt = $pdo->prepare("UPDATE `properties` SET `views` = COALESCE(`views`, 0) + 1 WHERE `id` = ?");
        $stmt->execute([$propId]);
    } catch (Exception $e) {}
}

function mithraUtf8Chars($str) {
    $s = (string)$str;
    if (preg_match_all('/./us', $s, $m)) {
        return $m[0];
    }
    return str_split($s);
}

function mithraStrlen($str) {
    if (function_exists('mb_strlen')) return mb_strlen((string)$str, 'UTF-8');
    return count(mithraUtf8Chars($str));
}

function mithraTruncate($str, $max = 158, $suffix = '...') {
    $s = trim((string)$str);
    if (function_exists('mb_strimwidth')) return mb_strimwidth($s, 0, $max, $suffix, 'UTF-8');
    $chars = mithraUtf8Chars($s);
    if (count($chars) <= $max) return $s;
    return implode('', array_slice($chars, 0, max(1, $max - strlen($suffix)))) . $suffix;
}

function mithraFirstInitial($str) {
    $s = trim((string)$str);
    if ($s === '') return 'S';
    if (function_exists('mb_substr') && function_exists('mb_strtoupper')) {
        return mb_strtoupper(mb_substr($s, 0, 1, 'UTF-8'), 'UTF-8');
    }
    $chars = mithraUtf8Chars($s);
    return strtoupper($chars[0] ?? 'S');
}

function mithraBuildSeoMeta($ad, $canonicalUrl, $images) {
    $title = trim((string)($ad['title'] ?? 'Classified Ad'));
    $cat = mithraNormalizeCategoryGroup($ad['propertyType'] ?? '');
    $city = trim((string)($ad['city'] ?? 'Tenkasi'));
    $location = trim((string)($ad['location'] ?? $city));
    $priceStr = mithraFormatPrice($ad['price'] ?? 0, mithraIsMonthlyListing($ad));
    $descRaw = trim((string)($ad['description'] ?? ''));

    $pageTitle = $title . ' - ' . $priceStr . ' in ' . $city . ' | mithraads.com';
    if (mithraStrlen($pageTitle) > 88) {
        $pageTitle = mithraTruncate($title, 52, '...') . ' - ' . $priceStr . ' | mithraads.com';
    }

    $metaSummary = $priceStr . ' | ' . ($ad['propertyType'] ?? $cat['en']) . ' in ' . $location . '. ';
    $metaDesc = $metaSummary . ($descRaw !== '' ? $descRaw : ('Verified listing in ' . $city . ' on mithraads.com. Direct chat, call & WhatsApp with seller.'));
    $metaDesc = mithraTruncate(preg_replace('/\s+/', ' ', $metaDesc), 158, '...');

    $kwParts = array_filter([
        $ad['propertyType'] ?? '',
        $cat['en'],
        $ad['rentalSubType'] ?? '',
        'buy ' . $cat['en'] . ' in ' . $city,
        $location,
        $city . ' classifieds',
        'mithraads.com'
    ]);
    $keywords = implode(', ', array_unique($kwParts));

    $absImages = array_map('mithraAbsUrl', $images);
    $primaryImg = $absImages[0] ?? 'https://mithraads.com/assets/images/icon_512.png';
    $sellerName = trim((string)($ad['agent']['name'] ?? $ad['sellerName'] ?? 'Verified Seller'));

    $breadcrumbSchema = [
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => 'https://mithraads.com/'],
            ['@type' => 'ListItem', 'position' => 2, 'name' => $cat['en'], 'item' => 'https://mithraads.com/index.html?category=' . urlencode($cat['id'])],
            ['@type' => 'ListItem', 'position' => 3, 'name' => $title, 'item' => $canonicalUrl]
        ]
    ];

    $priceVal = (float)($ad['price'] ?? 0);
    $specsForSchema = [];
    foreach (mithraGetSpecsRows($ad) as $sr) {
        $specsForSchema[] = ['@type' => 'PropertyValue', 'name' => $sr['label'], 'value' => $sr['val']];
    }
    $validUntil = date('Y-m-d', strtotime('+45 days', strtotime((string)($ad['postedDate'] ?? 'now')) ?: time()));
    $isVehicleCat = in_array($cat['id'], ['cars', 'bikes', 'commercial'], true);

    if (str_contains(strtolower((string)($ad['propertyType'] ?? '')), 'job')) {
        $itemSchema = [
            '@type' => 'JobPosting',
            'title' => $title,
            'description' => $descRaw ?: $metaDesc,
            'datePosted' => date('Y-m-d', strtotime((string)($ad['postedDate'] ?? 'now')) ?: time()),
            'validThrough' => $validUntil,
            'hiringOrganization' => ['@type' => 'Organization', 'name' => $sellerName],
            'jobLocation' => [
                '@type' => 'Place',
                'address' => ['@type' => 'PostalAddress', 'addressLocality' => $location, 'addressRegion' => 'Tamil Nadu', 'addressCountry' => 'IN']
            ]
        ];
        if ($priceVal > 0) {
            $itemSchema['baseSalary'] = [
                '@type' => 'MonetaryAmount',
                'currency' => 'INR',
                'value' => ['@type' => 'QuantitativeValue', 'value' => $priceVal, 'unitText' => 'MONTH']
            ];
        }
    } elseif (mithraIsRealEstate($ad)) {
        $itemSchema = [
            '@type' => 'RealEstateListing',
            'name' => $title,
            'description' => $descRaw ?: $metaDesc,
            'url' => $canonicalUrl,
            'image' => $absImages,
            'datePosted' => date('Y-m-d', strtotime((string)($ad['postedDate'] ?? 'now')) ?: time()),
            'additionalProperty' => $specsForSchema,
            'offers' => [
                '@type' => 'Offer',
                'price' => $priceVal > 0 ? $priceVal : 0,
                'priceCurrency' => 'INR',
                'priceValidUntil' => $validUntil,
                'availability' => 'https://schema.org/InStock',
                'url' => $canonicalUrl,
                'seller' => ['@type' => 'Person', 'name' => $sellerName]
            ]
        ];
    } else {
        $itemSchema = [
            '@type' => $isVehicleCat ? ['Product', 'Vehicle'] : 'Product',
            'name' => $title,
            'description' => $descRaw ?: $metaDesc,
            'category' => $cat['en'],
            'sku' => (string)($ad['id'] ?? ''),
            'image' => $absImages,
            'brand' => ['@type' => 'Brand', 'name' => $ad['rentalSubType'] ?: $cat['en']],
            'additionalProperty' => $specsForSchema,
            'offers' => [
                '@type' => 'Offer',
                'price' => $priceVal > 0 ? $priceVal : 0,
                'priceCurrency' => 'INR',
                'priceValidUntil' => $validUntil,
                'availability' => 'https://schema.org/InStock',
                'itemCondition' => 'https://schema.org/UsedCondition',
                'url' => $canonicalUrl,
                'seller' => ['@type' => 'Person', 'name' => $sellerName]
            ]
        ];
    }

    $jsonLd = json_encode([
        '@context' => 'https://schema.org',
        '@graph' => [$breadcrumbSchema, $itemSchema]
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

    return [
        'title' => $pageTitle,
        'description' => $metaDesc,
        'keywords' => $keywords,
        'og_image' => $primaryImg,
        'schema_json' => $jsonLd
    ];
}
