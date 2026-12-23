<?php
/**
 * MithraAds.com - Fraud Detection, Duplicate Scanner & Phone/IP Blocklist API (Section 2L)
 */

require_once __DIR__ . '/core/rbac.php';

$pdo = getDbConnection();
if (!$pdo) {
    sendResponse(['success' => false, 'message' => 'Database connection required'], 503);
}
ensurePhase1Schema($pdo);

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$action = $_GET['action'] ?? '';

if ($method === 'GET') {
    $staff = requirePermission($pdo, 'ads', 'view');

    $duplicates = $pdo->query("SELECT LOWER(TRIM(`title`)) AS `norm_title`, COUNT(*) AS `copies`, GROUP_CONCAT(`id` SEPARATOR ', ') AS `ad_ids`, MIN(`sellerPhone`) AS `phone`
        FROM `properties` WHERE `deleted_at` IS NULL
        GROUP BY LOWER(TRIM(`title`)) HAVING COUNT(*) > 1 ORDER BY `copies` DESC LIMIT 50")->fetchAll(PDO::FETCH_ASSOC);

    $highRisk = $pdo->query("SELECT `id`, `title`, `sellerName`, `sellerPhone`, `risk_score`, `status`, `moderation_status`, `postedDate`
        FROM `properties` WHERE `deleted_at` IS NULL AND (`risk_score` >= 30 OR `moderation_status` = 'manual_review') ORDER BY `risk_score` DESC, `postedDate` DESC LIMIT 100")->fetchAll(PDO::FETCH_ASSOC);

    $blockedPhones = $pdo->query("SELECT * FROM `blocked_phones` ORDER BY `created_at` DESC")->fetchAll(PDO::FETCH_ASSOC);
    $blockedIps = $pdo->query("SELECT * FROM `blocked_ips` ORDER BY `created_at` DESC")->fetchAll(PDO::FETCH_ASSOC);
    $events = $pdo->query("SELECT * FROM `fraud_events` ORDER BY `created_at` DESC LIMIT 100")->fetchAll(PDO::FETCH_ASSOC);

    sendResponse([
        'success' => true,
        'duplicates' => $duplicates,
        'high_risk_ads' => $highRisk,
        'blocked_phones' => $blockedPhones,
        'blocked_ips' => $blockedIps,
        'fraud_events' => $events
    ]);
} elseif ($method === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
    if (empty($action) && !empty($input['action'])) $action = (string)$input['action'];

    if ($action === 'block_phone') {
        $staff = requirePermission($pdo, 'users', 'edit');
        $phone = trim((string)($input['phone'] ?? ''));
        $reason = trim((string)($input['reason'] ?? 'Blocked by Fraud Team'));
        if ($phone === '') sendResponse(['success' => false, 'message' => 'Phone number is required.'], 400);
        $pdo->prepare("INSERT IGNORE INTO `blocked_phones` (`phone`, `reason`, `blocked_by`, `created_at`) VALUES (?, ?, ?, ?)")
            ->execute([$phone, $reason, $staff['id'], gmdate('Y-m-d H:i:s')]);
        logAudit($pdo, $staff, 'block_phone', 'security', 'phone', $phone, null, ['reason' => $reason]);
        sendResponse(['success' => true, 'message' => "Phone {$phone} added to fraud blocklist."]);
    }

    if ($action === 'unblock_phone') {
        $staff = requirePermission($pdo, 'users', 'edit');
        $id = (int)($input['id'] ?? 0);
        $pdo->prepare("DELETE FROM `blocked_phones` WHERE `id` = ?")->execute([$id]);
        logAudit($pdo, $staff, 'unblock_phone', 'security', 'phone', (string)$id);
        sendResponse(['success' => true, 'message' => 'Phone removed from blocklist.']);
    }

    if ($action === 'block_ip') {
        $staff = requirePermission($pdo, 'system_settings', 'manage_settings');
        $ip = trim((string)($input['ip_address'] ?? ''));
        $reason = trim((string)($input['reason'] ?? 'Suspicious login / spam traffic'));
        if ($ip === '') sendResponse(['success' => false, 'message' => 'IP address is required.'], 400);
        $pdo->prepare("INSERT IGNORE INTO `blocked_ips` (`ip_address`, `reason`, `blocked_by`, `created_at`) VALUES (?, ?, ?, ?)")
            ->execute([$ip, $reason, $staff['id'], gmdate('Y-m-d H:i:s')]);
        logAudit($pdo, $staff, 'block_ip', 'security', 'ip', $ip, null, ['reason' => $reason]);
        sendResponse(['success' => true, 'message' => "IP {$ip} blocked cleanly."]);
    }

    if ($action === 'unblock_ip') {
        $staff = requirePermission($pdo, 'system_settings', 'manage_settings');
        $id = (int)($input['id'] ?? 0);
        $pdo->prepare("DELETE FROM `blocked_ips` WHERE `id` = ?")->execute([$id]);
        logAudit($pdo, $staff, 'unblock_ip', 'security', 'ip', (string)$id);
        sendResponse(['success' => true, 'message' => 'IP unblocked cleanly.']);
    }

    sendResponse(['success' => false, 'message' => 'Unsupported action'], 400);
} else {
    sendResponse(['success' => false, 'message' => 'Method not allowed'], 405);
}
