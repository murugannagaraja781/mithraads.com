<?php
/**
 * MithraAds.com - Enterprise Dashboard Analytics API (Section 3)
 * Supports Date Range + India State/District/City filtering & 10 Chart datasets.
 */

require_once __DIR__ . '/core/rbac.php';

$pdo = getDbConnection();
if (!$pdo) {
    sendResponse(['success' => false, 'message' => 'Database required for dashboard analytics'], 503);
}

$staff = requirePermission($pdo, 'dashboard', 'view');

$range = strtolower(trim((string)($_GET['range'] ?? 'last_30')));
$customStart = trim((string)($_GET['start'] ?? ''));
$customEnd = trim((string)($_GET['end'] ?? ''));
$stateId = isset($_GET['state_id']) && $_GET['state_id'] !== '' ? (int)$_GET['state_id'] : null;
$districtId = isset($_GET['district_id']) && $_GET['district_id'] !== '' ? (int)$_GET['district_id'] : null;
$cityId = isset($_GET['city_id']) && $_GET['city_id'] !== '' ? (int)$_GET['city_id'] : null;

// Compute IST date range converted cleanly to UTC boundaries
$tzIst = new DateTimeZone('Asia/Kolkata');
$tzUtc = new DateTimeZone('UTC');
$nowIst = new DateTimeImmutable('now', $tzIst);

switch ($range) {
    case 'today':
        $startIst = $nowIst->setTime(0, 0, 0);
        $endIst = $nowIst->setTime(23, 59, 59);
        break;
    case 'yesterday':
        $y = $nowIst->modify('-1 day');
        $startIst = $y->setTime(0, 0, 0);
        $endIst = $y->setTime(23, 59, 59);
        break;
    case 'last_7':
        $startIst = $nowIst->modify('-6 days')->setTime(0, 0, 0);
        $endIst = $nowIst->setTime(23, 59, 59);
        break;
    case 'this_month':
        $startIst = $nowIst->modify('first day of this month')->setTime(0, 0, 0);
        $endIst = $nowIst->setTime(23, 59, 59);
        break;
    case 'last_month':
        $startIst = $nowIst->modify('first day of last month')->setTime(0, 0, 0);
        $endIst = $nowIst->modify('last day of last month')->setTime(23, 59, 59);
        break;
    case 'this_year':
        $startIst = $nowIst->setDate((int)$nowIst->format('Y'), 1, 1)->setTime(0, 0, 0);
        $endIst = $nowIst->setTime(23, 59, 59);
        break;
    case 'custom':
        $startIst = $customStart ? new DateTimeImmutable($customStart . ' 00:00:00', $tzIst) : $nowIst->modify('-29 days')->setTime(0, 0, 0);
        $endIst = $customEnd ? new DateTimeImmutable($customEnd . ' 23:59:59', $tzIst) : $nowIst->setTime(23, 59, 59);
        break;
    case 'last_30':
    default:
        $startIst = $nowIst->modify('-29 days')->setTime(0, 0, 0);
        $endIst = $nowIst->setTime(23, 59, 59);
        break;
}

$startSql = $startIst->setTimezone($tzUtc)->format('Y-m-d H:i:s');
$endSql = $endIst->setTimezone($tzUtc)->format('Y-m-d H:i:s');

// Resolve location text hints for legacy rows missing state_id/district_id/city_id
$locJoinClause = '';
$locParams = [];
if ($stateId) {
    $locJoinClause .= " AND p.`state_id` = ?";
    $locParams[] = $stateId;
}
if ($districtId) {
    $locJoinClause .= " AND p.`district_id` = ?";
    $locParams[] = $districtId;
}
if ($cityId) {
    $locJoinClause .= " AND p.`city_id` = ?";
    $locParams[] = $cityId;
}

// 1. User Statistics
$todayStart = $nowIst->setTime(0, 0, 0)->setTimezone($tzUtc)->format('Y-m-d H:i:s');
$yesterdayStart = $nowIst->modify('-1 day')->setTime(0, 0, 0)->setTimezone($tzUtc)->format('Y-m-d H:i:s');
$yesterdayEnd = $nowIst->modify('-1 day')->setTime(23, 59, 59)->setTimezone($tzUtc)->format('Y-m-d H:i:s');
$monthStart = $nowIst->modify('first day of this month')->setTime(0, 0, 0)->setTimezone($tzUtc)->format('Y-m-d H:i:s');

$uCounts = $pdo->query("SELECT
    COUNT(*) AS total,
    SUM(CASE WHEN `created_at` >= '{$todayStart}' THEN 1 ELSE 0 END) AS today_reg,
    SUM(CASE WHEN `created_at` BETWEEN '{$yesterdayStart}' AND '{$yesterdayEnd}' THEN 1 ELSE 0 END) AS yesterday_reg,
    SUM(CASE WHEN `created_at` >= '{$monthStart}' THEN 1 ELSE 0 END) AS month_reg,
    SUM(CASE WHEN `account_status` = 'active' AND `deleted_at` IS NULL THEN 1 ELSE 0 END) AS active,
    SUM(CASE WHEN `account_status` = 'inactive' AND `deleted_at` IS NULL THEN 1 ELSE 0 END) AS inactive,
    SUM(CASE WHEN `account_status` IN ('blocked', 'suspended') AND `deleted_at` IS NULL THEN 1 ELSE 0 END) AS blocked
    FROM `users` WHERE `deleted_at` IS NULL")->fetch(PDO::FETCH_ASSOC) ?: [];

// 2. Advertisement Statistics (filtered by location when provided)
$adStmt = $pdo->prepare("SELECT
    COUNT(*) AS total,
    SUM(CASE WHEN p.`postedDate` >= ? THEN 1 ELSE 0 END) AS today_ads,
    SUM(CASE WHEN LOWER(COALESCE(p.`status`,'')) = 'pending' AND p.`deleted_at` IS NULL THEN 1 ELSE 0 END) AS pending,
    SUM(CASE WHEN LOWER(COALESCE(p.`status`,'')) = 'active' AND p.`deleted_at` IS NULL THEN 1 ELSE 0 END) AS active,
    SUM(CASE WHEN p.`approval_method` = 'auto' AND p.`deleted_at` IS NULL THEN 1 ELSE 0 END) AS auto_approved,
    SUM(CASE WHEN p.`approval_method` = 'manual' AND LOWER(COALESCE(p.`status`,'')) = 'active' AND p.`deleted_at` IS NULL THEN 1 ELSE 0 END) AS manually_approved,
    SUM(CASE WHEN LOWER(COALESCE(p.`status`,'')) = 'rejected' AND p.`deleted_at` IS NULL THEN 1 ELSE 0 END) AS rejected,
    SUM(CASE WHEN LOWER(COALESCE(p.`status`,'')) = 'expired' AND p.`deleted_at` IS NULL THEN 1 ELSE 0 END) AS expired,
    SUM(CASE WHEN (p.`isFeatured` = 1 OR p.`promotion_type` = 'featured') AND p.`deleted_at` IS NULL THEN 1 ELSE 0 END) AS featured,
    SUM(CASE WHEN COALESCE(p.`reported_count`, 0) > 0 AND p.`deleted_at` IS NULL THEN 1 ELSE 0 END) AS reported,
    SUM(CASE WHEN p.`assigned_staff_id` IS NULL AND LOWER(COALESCE(p.`status`,'')) = 'pending' AND p.`deleted_at` IS NULL THEN 1 ELSE 0 END) AS unassigned_ads,
    SUM(CASE WHEN p.`isPremium` = 1 AND p.`deleted_at` IS NULL THEN 1 ELSE 0 END) AS premium
    FROM `properties` p WHERE p.`deleted_at` IS NULL {$locJoinClause}");
$adStmt->execute(array_merge([$todayStart], $locParams));
$adCounts = $adStmt->fetch(PDO::FETCH_ASSOC) ?: [];

// 3. Revenue Statistics (from land_payments + JSON fallback)
$revTotal = 0.0;
$revToday = 0.0;
$revMonth = 0.0;
$revFeatured = 0.0;
$revPremium = 0.0;
$revPending = 0.0;
$revRefund = 0.0;
$dailyRevMap = [];

$payRows = [];
try {
    $payRows = $pdo->query("SELECT `amount`, `status`, `method`, `date`, `created_at` FROM `land_payments`")->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {}
if (empty($payRows)) {
    $payJson = readJsonStorage('payments.json');
    $payRows = $payJson['payments'] ?? [];
}

foreach ($payRows as $pr) {
    $amt = (float)($pr['amount'] ?? 0);
    $st = strtolower((string)($pr['status'] ?? 'completed'));
    $dt = (string)($pr['date'] ?? $pr['created_at'] ?? '');
    $dayKey = $dt !== '' ? substr($dt, 0, 10) : date('Y-m-d');

    if (in_array($st, ['completed', 'success'], true)) {
        $revTotal += $amt;
        $revPremium += $amt;
        if ($dt >= $todayStart) $revToday += $amt;
        if ($dt >= $monthStart) $revMonth += $amt;
        $dailyRevMap[$dayKey] = ($dailyRevMap[$dayKey] ?? 0) + $amt;
    } elseif ($st === 'pending' || $st === 'initiated') {
        $revPending += $amt;
    } elseif (str_contains($st, 'refund')) {
        $revRefund += $amt;
    }
}

// 4. Operational Statistics
$activeStaffCount = (int)$pdo->query("SELECT COUNT(*) FROM `staff` WHERE `status` = 'active'")->fetchColumn();
$overdueTasks = (int)$pdo->query("SELECT COUNT(*) FROM `staff_tasks` WHERE `status` IN ('pending', 'in_progress') AND `due_date` IS NOT NULL AND `due_date` < UTC_TIMESTAMP()")->fetchColumn();
$pendingNotifications = (int)$pdo->query("SELECT COUNT(*) FROM `notifications` WHERE `status` = 'pending'")->fetchColumn();

// 5. Charts
$dailyAdsStmt = $pdo->prepare("SELECT DATE(p.`postedDate`) AS d, COUNT(*) AS c FROM `properties` p WHERE p.`postedDate` BETWEEN ? AND ? AND p.`deleted_at` IS NULL {$locJoinClause} GROUP BY DATE(p.`postedDate`) ORDER BY d ASC");
$dailyAdsStmt->execute(array_merge([$startSql, $endSql], $locParams));
$dailyAds = $dailyAdsStmt->fetchAll(PDO::FETCH_ASSOC);

$dailyUsersStmt = $pdo->prepare("SELECT DATE(`created_at`) AS d, COUNT(*) AS c FROM `users` WHERE `created_at` BETWEEN ? AND ? AND `deleted_at` IS NULL GROUP BY DATE(`created_at`) ORDER BY d ASC");
$dailyUsersStmt->execute([$startSql, $endSql]);
$dailyUsers = $dailyUsersStmt->fetchAll(PDO::FETCH_ASSOC);

$monthlyAds = $pdo->query("SELECT DATE_FORMAT(`postedDate`, '%Y-%m') AS m, COUNT(*) AS c FROM `properties` WHERE `deleted_at` IS NULL GROUP BY DATE_FORMAT(`postedDate`, '%Y-%m') ORDER BY m ASC LIMIT 12")->fetchAll(PDO::FETCH_ASSOC);

$catAdsStmt = $pdo->prepare("SELECT COALESCE(p.`propertyType`, 'Other') AS label, COUNT(*) AS c FROM `properties` p WHERE p.`deleted_at` IS NULL {$locJoinClause} GROUP BY p.`propertyType` ORDER BY c DESC LIMIT 12");
$catAdsStmt->execute($locParams);
$categoryAds = $catAdsStmt->fetchAll(PDO::FETCH_ASSOC);

$stateAds = $pdo->query("SELECT COALESCE(st.`name`, 'Tamil Nadu') AS label, COUNT(*) AS c FROM `properties` p LEFT JOIN `states` st ON st.`id` = p.`state_id` WHERE p.`deleted_at` IS NULL GROUP BY COALESCE(st.`name`, 'Tamil Nadu') ORDER BY c DESC LIMIT 10")->fetchAll(PDO::FETCH_ASSOC);

$districtAds = $pdo->query("SELECT COALESCE(d.`name`, NULLIF(p.`city`, ''), 'Tenkasi') AS label, COUNT(*) AS c FROM `properties` p LEFT JOIN `districts` d ON d.`id` = p.`district_id` WHERE p.`deleted_at` IS NULL GROUP BY COALESCE(d.`name`, NULLIF(p.`city`, ''), 'Tenkasi') ORDER BY c DESC LIMIT 12")->fetchAll(PDO::FETCH_ASSOC);

$staffPerf = $pdo->query("SELECT COALESCE(s.`full_name`, 'System / Auto') AS label, COUNT(*) AS c FROM `ad_moderation_logs` l LEFT JOIN `staff` s ON s.`id` = l.`moderator_id` GROUP BY COALESCE(s.`full_name`, 'System / Auto') ORDER BY c DESC LIMIT 10")->fetchAll(PDO::FETCH_ASSOC);

$approvalTrends = $pdo->query("SELECT COALESCE(`approval_method`, 'manual') AS label, COUNT(*) AS c FROM `properties` WHERE `deleted_at` IS NULL GROUP BY COALESCE(`approval_method`, 'manual')")->fetchAll(PDO::FETCH_ASSOC);

ksort($dailyRevMap);
$revenueGrowth = [];
foreach ($dailyRevMap as $dk => $val) {
    $revenueGrowth[] = ['d' => $dk, 'c' => $val];
}

// 6. System Alerts
$alerts = [];
if ((int)($adCounts['pending'] ?? 0) > 0) {
    $alerts[] = [
        'severity' => 'warning',
        'title' => (int)$adCounts['pending'] . ' ads waiting in Pending / Manual Review queue',
        'target_tab' => 'ads-manual-review'
    ];
}
if ($overdueTasks > 0) {
    $alerts[] = [
        'severity' => 'danger',
        'title' => $overdueTasks . ' staff tasks are overdue',
        'target_tab' => 'staff-tasks'
    ];
}
$failedLogins24h = (int)$pdo->query("SELECT COUNT(*) FROM `login_history` WHERE `login_status` = 'failed' AND `logged_at` >= DATE_SUB(UTC_TIMESTAMP(), INTERVAL 24 HOUR)")->fetchColumn();
if ($failedLogins24h >= 3) {
    $alerts[] = [
        'severity' => 'danger',
        'title' => "{$failedLogins24h} failed admin login attempts in the last 24h",
        'target_tab' => 'audit-login'
    ];
}

sendResponse([
    'success' => true,
    'filter' => [
        'range' => $range,
        'start_ist' => $startIst->format('Y-m-d H:i:s'),
        'end_ist' => $endIst->format('Y-m-d H:i:s'),
        'state_id' => $stateId,
        'district_id' => $districtId,
        'city_id' => $cityId,
    ],
    'kpis' => [
        'users' => [
            'total' => (int)($uCounts['total'] ?? 0),
            'today_registrations' => (int)($uCounts['today_reg'] ?? 0),
            'yesterday_registrations' => (int)($uCounts['yesterday_reg'] ?? 0),
            'this_month_registrations' => (int)($uCounts['month_reg'] ?? 0),
            'active' => (int)($uCounts['active'] ?? 0),
            'inactive' => (int)($uCounts['inactive'] ?? 0),
            'blocked' => (int)($uCounts['blocked'] ?? 0),
        ],
        'ads' => [
            'total' => (int)($adCounts['total'] ?? 0),
            'today' => (int)($adCounts['today_ads'] ?? 0),
            'pending' => (int)($adCounts['pending'] ?? 0),
            'active' => (int)($adCounts['active'] ?? 0),
            'auto_approved' => (int)($adCounts['auto_approved'] ?? 0),
            'manually_approved' => (int)($adCounts['manually_approved'] ?? 0),
            'rejected' => (int)($adCounts['rejected'] ?? 0),
            'expired' => (int)($adCounts['expired'] ?? 0),
            'featured' => (int)($adCounts['featured'] ?? 0),
            'reported' => (int)($adCounts['reported'] ?? 0),
            'premium' => (int)($adCounts['premium'] ?? 0),
        ],
        'revenue' => [
            'total' => $revTotal,
            'today' => $revToday,
            'monthly' => $revMonth,
            'package' => 0,
            'featured' => $revFeatured,
            'premium' => $revPremium,
            'pending' => $revPending,
            'refund' => $revRefund,
        ],
        'operational' => [
            'pending_complaints' => 0,
            'open_support_tickets' => 0,
            'unassigned_ads' => (int)($adCounts['unassigned_ads'] ?? 0),
            'unassigned_complaints' => 0,
            'overdue_tasks' => $overdueTasks,
            'active_staff' => $activeStaffCount,
            'unread_notifications' => $pendingNotifications,
        ],
    ],
    'charts' => [
        'daily_users' => $dailyUsers,
        'daily_ads' => $dailyAds,
        'monthly_ads' => $monthlyAds,
        'revenue_growth' => $revenueGrowth,
        'category_ads' => $categoryAds,
        'state_ads' => $stateAds,
        'district_ads' => $districtAds,
        'staff_performance' => $staffPerf,
        'approval_trends' => $approvalTrends,
        'complaint_trends' => [],
    ],
    'alerts' => $alerts,
]);
