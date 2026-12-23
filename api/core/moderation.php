<?php
/**
 * MithraAds.com - Hybrid Automatic + Manual Ad Moderation Engine
 * Evaluates risk score, mandatory fields, account status, images, duplicates, and prohibited keywords.
 * High-risk ads ALWAYS route to manual review.
 */

function getModerationSettings(PDO $pdo): array {
    $defaults = [
        'hybrid_auto_approve_enabled' => '1',
        'auto_approve_max_risk_score' => '25',
        'daily_free_ads_per_user' => '5',
        'default_ad_expiry_days' => '45',
        'prohibited_keywords' => 'scam,betting,casino,lottery,jackpot,fake currency,hacking,weapons,escort,black magic',
        'require_images_for_auto_approve' => '0',
        'flag_duplicate_titles' => '1',
    ];
    try {
        $rows = $pdo->query("SELECT `setting_key`, `setting_value` FROM `system_settings`")->fetchAll(PDO::FETCH_ASSOC);
        foreach ($rows as $r) {
            if (array_key_exists($r['setting_key'], $defaults)) {
                $defaults[$r['setting_key']] = (string)$r['setting_value'];
            }
        }
    } catch (Exception $e) {}
    return $defaults;
}

function evaluateAdForModeration(?PDO $pdo, array $ad): array {
    $riskScore = 0;
    $reasons = [];

    $title = trim((string)($ad['title'] ?? ''));
    $desc = trim((string)($ad['description'] ?? ''));
    $price = (float)($ad['price'] ?? 0);
    $type = trim((string)($ad['propertyType'] ?? ''));
    $location = trim((string)($ad['location'] ?? ''));
    $sellerPhone = preg_replace('/[^0-9]/', '', (string)($ad['sellerPhone'] ?? $ad['contactPhone'] ?? ''));
    $images = is_array($ad['imageUrls'] ?? null) ? $ad['imageUrls'] : [];

    // 1. Validate mandatory fields
    if (mb_strlen($title) < 5) {
        $riskScore += 35;
        $reasons[] = 'Title too short or incomplete';
    }
    if ($type === '' || $location === '') {
        $riskScore += 30;
        $reasons[] = 'Missing category or location';
    }
    if (strlen($sellerPhone) < 10) {
        $riskScore += 45;
        $reasons[] = 'Invalid or missing 10-digit seller phone';
    }
    if ($price < 0) {
        $riskScore += 40;
        $reasons[] = 'Negative price';
    }

    if (!$pdo) {
        return [
            'status' => 'pending',
            'moderation_status' => 'manual_review',
            'approval_method' => 'manual',
            'isVerified' => false,
            'risk_score' => max($riskScore, 10),
            'reasons' => $reasons ?: ['Database offline — routed to manual review'],
            'expiry_at' => gmdate('Y-m-d H:i:s', strtotime('+45 days')),
        ];
    }

    $cfg = getModerationSettings($pdo);
    $hybridEnabled = ($cfg['hybrid_auto_approve_enabled'] ?? '1') === '1';
    $maxRisk = (int)($cfg['auto_approve_max_risk_score'] ?? 25);
    $dailyLimit = max(1, (int)($cfg['daily_free_ads_per_user'] ?? 5));
    $expiryDays = max(7, (int)($cfg['default_ad_expiry_days'] ?? 45));
    $requireImages = ($cfg['require_images_for_auto_approve'] ?? '0') === '1';
    $checkDuplicates = ($cfg['flag_duplicate_titles'] ?? '1') === '1';

    // 2. Validate user account status
    if ($sellerPhone !== '') {
        try {
            $uStmt = $pdo->prepare("SELECT `account_status` FROM `users` WHERE REPLACE(REPLACE(REPLACE(COALESCE(`phone`, ''), ' ', ''), '+', ''), '-', '') LIKE ? LIMIT 1");
            $uStmt->execute(['%' . substr($sellerPhone, -10)]);
            $uRow = $uStmt->fetch(PDO::FETCH_ASSOC);
            if ($uRow && in_array(strtolower($uRow['account_status']), ['blocked', 'suspended', 'deleted'], true)) {
                $riskScore += 80;
                $reasons[] = 'Seller account status is ' . $uRow['account_status'];
            }
            $blkStmt = $pdo->prepare("SELECT `reason` FROM `blocked_phones` WHERE REPLACE(REPLACE(REPLACE(`phone`, ' ', ''), '+', ''), '-', '') LIKE ? LIMIT 1");
            $blkStmt->execute(['%' . substr($sellerPhone, -10)]);
            if ($blkReason = $blkStmt->fetchColumn()) {
                $riskScore += 90;
                $reasons[] = 'Phone is on Fraud Blocklist: ' . $blkReason;
            }
        } catch (Exception $e) {}
    }

    // 3. Validate image uploads if configured
    if ($requireImages && count($images) === 0) {
        $riskScore += 30;
        $reasons[] = 'No image uploaded';
    }

    // 4. Prohibited & suspicious keywords
    $haystack = strtolower($title . ' ' . $desc);
    $badWords = array_filter(array_map('trim', explode(',', strtolower($cfg['prohibited_keywords'] ?? ''))));
    foreach ($badWords as $kw) {
        if ($kw !== '' && str_contains($haystack, $kw)) {
            $riskScore += 75;
            $reasons[] = "Prohibited/suspicious keyword detected: {$kw}";
            break;
        }
    }

    // Suspicious URL / spam links inside text
    if (preg_match('/https?:\/\/|t\.me\/|bit\.ly\//i', $haystack)) {
        $riskScore += 35;
        $reasons[] = 'External promotional URL in ad copy';
    }

    // 5. Duplicate ad content check & daily posting limit
    if ($checkDuplicates && $title !== '') {
        try {
            $dupStmt = $pdo->prepare("SELECT COUNT(*) FROM `properties` WHERE LOWER(TRIM(`title`)) = LOWER(TRIM(?)) AND `id` != ? AND `status` IN ('active', 'pending')");
            $dupStmt->execute([$title, (string)($ad['id'] ?? '')]);
            if ((int)$dupStmt->fetchColumn() > 0) {
                $riskScore += 45;
                $reasons[] = 'Duplicate ad title detected';
            }
        } catch (Exception $e) {}
    }

    if ($sellerPhone !== '') {
        try {
            $limStmt = $pdo->prepare("SELECT COUNT(*) FROM `properties` WHERE REPLACE(REPLACE(REPLACE(COALESCE(`sellerPhone`, ''), ' ', ''), '+', ''), '-', '') LIKE ? AND `postedDate` >= DATE_SUB(UTC_TIMESTAMP(), INTERVAL 24 HOUR)");
            $limStmt->execute(['%' . substr($sellerPhone, -10)]);
            if ((int)$limStmt->fetchColumn() >= $dailyLimit) {
                $riskScore += 40;
                $reasons[] = "Daily posting threshold ({$dailyLimit}/24h) exceeded";
            }
        } catch (Exception $e) {}
    }

    // High-risk NEVER auto-approves
    if ($hybridEnabled && $riskScore <= $maxRisk && count($reasons) === 0) {
        return [
            'status' => 'active',
            'moderation_status' => 'auto_approved',
            'approval_method' => 'auto',
            'isVerified' => true,
            'risk_score' => $riskScore,
            'reasons' => ['Auto-approved by hybrid moderation rules'],
            'expiry_at' => gmdate('Y-m-d H:i:s', strtotime("+{$expiryDays} days")),
        ];
    }

    return [
        'status' => 'pending',
        'moderation_status' => 'manual_review',
        'approval_method' => 'manual',
        'isVerified' => false,
        'risk_score' => max($riskScore, $hybridEnabled ? 30 : 0),
        'reasons' => $reasons ?: ['Routed to Manual Review Queue'],
        'expiry_at' => gmdate('Y-m-d H:i:s', strtotime("+{$expiryDays} days")),
    ];
}
