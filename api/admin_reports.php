<?php
/**
 * MithraAds.com - Reporting, Export Engine, System Health & Database Backup API (Section 2J, 2N & 11)
 */

require_once __DIR__ . '/core/rbac.php';

$pdo = getDbConnection();
if (!$pdo) {
    sendResponse(['success' => false, 'message' => 'Database connection required'], 503);
}
ensurePhase1Schema($pdo);

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$type = strtolower(trim((string)($_GET['type'] ?? 'summary')));
$export = strtolower(trim((string)($_GET['export'] ?? '')));

if ($method !== 'GET') {
    sendResponse(['success' => false, 'message' => 'Only GET supported'], 405);
}

if ($type === 'backup_json') {
    $staff = requirePermission($pdo, 'backup_restore', 'export');
    $tables = ['users', 'properties', 'categories', 'category_custom_fields', 'packages', 'coupons', 'banners', 'support_tickets', 'blocked_phones', 'audit_logs'];
    $dump = [
        'generated_at_utc' => gmdate('c'),
        'generated_by' => $staff['username'],
        'app' => 'MithraAds.com',
        'tables' => []
    ];
    foreach ($tables as $tbl) {
        try {
            $dump['tables'][$tbl] = $pdo->query("SELECT * FROM `{$tbl}` LIMIT 5000")->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            $dump['tables'][$tbl] = [];
        }
    }
    logAudit($pdo, $staff, 'download_db_backup', 'backup_restore', 'database', 'all', null, ['tables' => count($tables)]);
    header('Content-Type: application/json; charset=utf-8');
    header('Content-Disposition: attachment; filename="mithraads_backup_' . gmdate('Ymd_His') . '.json"');
    echo json_encode($dump, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    exit();
}

if ($type === 'system_health') {
    $staff = requirePermission($pdo, 'system_settings', 'view');
    $counts = [];
    foreach (['users', 'properties', 'categories', 'states', 'districts', 'staff', 'audit_logs', 'support_tickets', 'packages', 'banners'] as $tbl) {
        try { $counts[$tbl] = (int)$pdo->query("SELECT COUNT(*) FROM `{$tbl}`")->fetchColumn(); } catch (Exception $e) { $counts[$tbl] = 0; }
    }
    $mysqlVer = '';
    try { $mysqlVer = (string)$pdo->query("SELECT VERSION()")->fetchColumn(); } catch (Exception $e) {}

    sendResponse([
        'success' => true,
        'health' => [
            'php_version' => PHP_VERSION,
            'mysql_version' => $mysqlVer,
            'server_time_utc' => gmdate('Y-m-d H:i:s'),
            'schema_version' => PHASE1_SCHEMA_VERSION,
            'disk_free_gb' => round(@disk_free_space(__DIR__) / (1024 * 1024 * 1024), 2),
            'table_counts' => $counts,
        ]
    ]);
}

$staff = requirePermission($pdo, 'reports', 'view');
if ($export === 'csv') {
    requirePermission($pdo, 'reports', 'export');
}

$rows = [];
if ($type === 'users') {
    $rows = $pdo->query("SELECT `id`, `name`, `phone`, `email`, `account_status`, DATE(`created_at`) AS `joined_date` FROM `users` WHERE `deleted_at` IS NULL ORDER BY `created_at` DESC LIMIT 500")->fetchAll(PDO::FETCH_ASSOC);
} elseif ($type === 'categories') {
    $rows = $pdo->query("SELECT COALESCE(p.`propertyType`, 'Other') AS `category`, COUNT(*) AS `ads_count`, SUM(CASE WHEN LOWER(p.`status`)='active' THEN 1 ELSE 0 END) AS `active_ads`, SUM(COALESCE(p.`views`,0)) AS `total_views`, ROUND(AVG(COALESCE(p.`price`,0)), 2) AS `avg_price` FROM `properties` p WHERE p.`deleted_at` IS NULL GROUP BY p.`propertyType` ORDER BY `ads_count` DESC")->fetchAll(PDO::FETCH_ASSOC);
} elseif ($type === 'locations') {
    $rows = $pdo->query("SELECT COALESCE(p.`city`, 'Tenkasi') AS `city`, COUNT(*) AS `ads_count`, SUM(CASE WHEN LOWER(p.`status`)='active' THEN 1 ELSE 0 END) AS `active_ads`, SUM(COALESCE(p.`views`,0)) AS `total_views` FROM `properties` p WHERE p.`deleted_at` IS NULL GROUP BY COALESCE(p.`city`, 'Tenkasi') ORDER BY `ads_count` DESC")->fetchAll(PDO::FETCH_ASSOC);
} elseif ($type === 'staff') {
    $rows = $pdo->query("SELECT s.`full_name`, s.`username`, s.`staff_code`, COUNT(m.`id`) AS `reviews_count`, SUM(CASE WHEN m.`decision`='approved' THEN 1 ELSE 0 END) AS `approved`, SUM(CASE WHEN m.`decision`='rejected' THEN 1 ELSE 0 END) AS `rejected` FROM `staff` s LEFT JOIN `ad_moderation_logs` m ON m.`moderator_id` = s.`id` GROUP BY s.`id`, s.`full_name`, s.`username`, s.`staff_code` ORDER BY `reviews_count` DESC")->fetchAll(PDO::FETCH_ASSOC);
} else {
    $rows = $pdo->query("SELECT `id`, `title`, `propertyType`, `price`, `city`, `sellerName`, `sellerPhone`, `status`, `moderation_status`, `approval_method`, `views`, `postedDate` FROM `properties` WHERE `deleted_at` IS NULL ORDER BY `postedDate` DESC LIMIT 500")->fetchAll(PDO::FETCH_ASSOC);
}

if ($export === 'csv') {
    logAudit($pdo, $staff, 'export_report_csv', 'reports', 'report', $type, null, ['rows' => count($rows)]);
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="mithraads_report_' . $type . '_' . gmdate('Ymd') . '.csv"');
    $out = fopen('php://output', 'w');
    if (!empty($rows)) {
        fputcsv($out, array_keys($rows[0]));
        foreach ($rows as $r) fputcsv($out, $r);
    }
    fclose($out);
    exit();
}

sendResponse([
    'success' => true,
    'type' => $type,
    'count' => count($rows),
    'rows' => $rows
]);
