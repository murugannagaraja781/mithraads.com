<?php
require_once __DIR__ . '/config.php';

// Use DB-aware property loader
function getPropertiesForStats() {
    $pdo = getDbConnection();
    if ($pdo) {
        try {
            $stmt = $pdo->query("SELECT `propertyType`, `status`, `isVerified`, `views`, `enquiries` FROM `properties`");
            $rows = $stmt->fetchAll();
            if ($rows !== false) return $rows;
        } catch (Exception $e) {}
    }
    return readJsonStorage('properties.json');
}

function getRequirementsForStats() {
    $pdo = getDbConnection();
    if ($pdo) {
        try {
            $stmt = $pdo->query("SELECT `status` FROM `buyer_requirements`");
            $rows = $stmt->fetchAll();
            if ($rows !== false) return $rows;
        } catch (Exception $e) {}
    }
    return readJsonStorage('requirements.json');
}

$properties = getPropertiesForStats();
$requirements = getRequirementsForStats();

$total = count($properties);
$active = 0;
$pending = 0;
$sold = 0;
$verified = 0;
$totalViews = 0;
$totalEnquiries = 0;

$categories = [
    'House' => 0,
    'Land' => 0,
    'Farmland' => 0,
    'Shop' => 0,
    'Apartment' => 0,
    'Rental' => 0,
    'Cars' => 0,
    'Bikes' => 0,
    'Mobiles' => 0,
    'Jobs' => 0,
    'Electronics' => 0,
    'Commercial' => 0,
    'Furniture' => 0,
    'Fashion' => 0,
    'Hobbies' => 0,
    'Pets' => 0,
    'Services' => 0,
    'Properties' => 0
];

foreach ($properties as $p) {
    $status = strtolower($p['status'] ?? 'active');
    if ($status === 'active') $active++;
    elseif ($status === 'pending') $pending++;
    elseif ($status === 'sold') $sold++;

    if (!empty($p['isVerified'])) $verified++;

    $totalViews += (int)($p['views'] ?? 0);
    $totalEnquiries += (int)($p['enquiries'] ?? 0);

    $type = strtolower($p['propertyType'] ?? '');
    if ($type === 'cars' || $type === 'car') {
        $categories['Cars']++;
    } elseif (str_contains($type, 'bike') || str_contains($type, 'scooter') || str_contains($type, 'motorcycle')) {
        $categories['Bikes']++;
    } elseif (str_contains($type, 'mobile') || str_contains($type, 'phone') || str_contains($type, 'tablet')) {
        $categories['Mobiles']++;
    } elseif (str_contains($type, 'job')) {
        $categories['Jobs']++;
    } elseif (str_contains($type, 'electronic') || str_contains($type, 'appliance')) {
        $categories['Electronics']++;
    } elseif (str_contains($type, 'commercial vehicle') || str_contains($type, 'pickup') || str_contains($type, 'truck')) {
        $categories['Commercial']++;
    } elseif (str_contains($type, 'furniture')) {
        $categories['Furniture']++;
    } elseif (str_contains($type, 'fashion')) {
        $categories['Fashion']++;
    } elseif (str_contains($type, 'book') || str_contains($type, 'sport') || str_contains($type, 'hobbi')) {
        $categories['Hobbies']++;
    } elseif (str_contains($type, 'pet')) {
        $categories['Pets']++;
    } elseif (str_contains($type, 'service')) {
        $categories['Services']++;
    } elseif (str_contains($type, 'farm') || str_contains($type, 'thottam')) {
        $categories['Farmland']++;
        $categories['Properties']++;
    } elseif (str_contains($type, 'house') || str_contains($type, 'villa')) {
        $categories['House']++;
        $categories['Properties']++;
    } elseif (str_contains($type, 'land') || str_contains($type, 'plot')) {
        $categories['Land']++;
        $categories['Properties']++;
    } elseif (str_contains($type, 'shop') || $type === 'commercial' || str_contains($type, 'office')) {
        $categories['Shop']++;
        $categories['Properties']++;
    } elseif (str_contains($type, 'apartment') || str_contains($type, 'flat')) {
        $categories['Apartment']++;
        $categories['Properties']++;
    } elseif (!empty($p['isRental']) || str_contains($type, 'rental') || str_contains($type, 'lease')) {
        $categories['Rental']++;
        $categories['Properties']++;
    } else {
        $categories['Properties']++;
    }
}

$reqTotal = count($requirements);
$reqActive = 0;
foreach ($requirements as $r) {
    if (($r['status'] ?? 'active') === 'active') $reqActive++;
}

sendResponse([
    'success' => true,
    'stats' => [
        'totalProperties' => $total,
        'activeProperties' => $active,
        'pendingProperties' => $pending,
        'soldProperties' => $sold,
        'verifiedProperties' => $verified,
        'unverifiedProperties' => $total - $verified,
        'totalViews' => $totalViews,
        'totalEnquiries' => $totalEnquiries,
        'categories' => $categories,
        'buyerRequirementsTotal' => $reqTotal,
        'buyerRequirementsActive' => $reqActive,
        'timestamp' => date('c')
    ]
]);
