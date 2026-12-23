<?php
/**
 * MithraAds.com - Enterprise User Management API (Section 2B)
 * Views: all, active, inactive, verified, unverified, blocked, suspended, deleted, activity_history
 */

require_once __DIR__ . '/core/rbac.php';

$pdo = getDbConnection();
if (!$pdo) {
    sendResponse(['success' => false, 'message' => 'Database connection required'], 503);
}

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$action = $_GET['action'] ?? '';

if ($method === 'GET') {
    $staff = requirePermission($pdo, 'users', 'view');

    if ($action === 'activity') {
        $userId = trim((string)($_GET['user_id'] ?? ''));
        $phone = preg_replace('/[^0-9]/', '', (string)($_GET['phone'] ?? ''));
        $email = trim((string)($_GET['email'] ?? ''));

        $where = [];
        $params = [];
        if ($userId !== '') { $where[] = '`user_id` = ?'; $params[] = $userId; }
        if ($email !== '') { $where[] = '`user_email` = ?'; $params[] = $email; }
        if ($phone !== '') {
            $where[] = "REPLACE(REPLACE(REPLACE(COALESCE(`user_phone`,''),' ',''),'+',''),'-','') LIKE ?";
            $params[] = '%' . substr($phone, -10);
        }

        $acts = [];
        if (!empty($where)) {
            $stmt = $pdo->prepare("SELECT * FROM `user_activities` WHERE (" . implode(' OR ', $where) . ") ORDER BY `created_at` DESC LIMIT 100");
            $stmt->execute($params);
            $acts = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        $adsStmt = $pdo->prepare("SELECT `id`, `title`, `propertyType`, `price`, `status`, `moderation_status`, `postedDate` FROM `properties` WHERE `deleted_at` IS NULL AND (COALESCE(`user_id`,'') = ? OR (? != '' AND REPLACE(REPLACE(REPLACE(COALESCE(`sellerPhone`,''),' ',''),'+',''),'-','') LIKE ?)) ORDER BY `postedDate` DESC LIMIT 50");
        $adsStmt->execute([$userId, $phone, '%' . substr($phone, -10)]);
        $userAds = $adsStmt->fetchAll(PDO::FETCH_ASSOC);

        sendResponse([
            'success' => true,
            'activities' => $acts,
            'ads' => $userAds
        ]);
    }

    // List users with filter + pagination
    $segment = strtolower(trim((string)($_GET['segment'] ?? 'all')));
    $search = trim((string)($_GET['search'] ?? ''));
    $stateId = isset($_GET['state_id']) && $_GET['state_id'] !== '' ? (int)$_GET['state_id'] : null;
    $districtId = isset($_GET['district_id']) && $_GET['district_id'] !== '' ? (int)$_GET['district_id'] : null;
    $page = max(1, (int)($_GET['page'] ?? 1));
    $limit = min(100, max(10, (int)($_GET['limit'] ?? 25)));
    $offset = ($page - 1) * $limit;

    $where = [];
    $params = [];

    switch ($segment) {
        case 'active':
            $where[] = "u.`deleted_at` IS NULL AND u.`account_status` = 'active'";
            break;
        case 'inactive':
            $where[] = "u.`deleted_at` IS NULL AND u.`account_status` = 'inactive'";
            break;
        case 'verified':
            $where[] = "u.`deleted_at` IS NULL AND (u.`email_verified_at` IS NOT NULL OR u.`phone_verified_at` IS NOT NULL)";
            break;
        case 'unverified':
            $where[] = "u.`deleted_at` IS NULL AND u.`email_verified_at` IS NULL AND u.`phone_verified_at` IS NULL";
            break;
        case 'blocked':
            $where[] = "u.`deleted_at` IS NULL AND u.`account_status` = 'blocked'";
            break;
        case 'suspended':
            $where[] = "u.`deleted_at` IS NULL AND u.`account_status` = 'suspended'";
            break;
        case 'deleted':
            $where[] = "u.`deleted_at` IS NOT NULL";
            break;
        case 'all':
        default:
            $where[] = "u.`deleted_at` IS NULL";
            break;
    }

    if ($search !== '') {
        $where[] = "(u.`name` LIKE ? OR u.`email` LIKE ? OR u.`phone` LIKE ? OR u.`id` LIKE ?)";
        $q = "%{$search}%";
        array_push($params, $q, $q, $q, $q);
    }
    if ($stateId) {
        $where[] = "up.`state_id` = ?";
        $params[] = $stateId;
    }
    if ($districtId) {
        $where[] = "up.`district_id` = ?";
        $params[] = $districtId;
    }

    $whereSql = $where ? ('WHERE ' . implode(' AND ', $where)) : '';

    $countStmt = $pdo->prepare("SELECT COUNT(*) FROM `users` u LEFT JOIN `user_profiles` up ON up.`user_id` = u.`id` {$whereSql}");
    $countStmt->execute($params);
    $total = (int)$countStmt->fetchColumn();

    $sql = "SELECT u.*, up.`state_id`, up.`district_id`, up.`city_id`, up.`locality`,
            s.`name` AS `state_name`, d.`name` AS `district_name`, c.`name` AS `city_name`,
            (SELECT COUNT(*) FROM `properties` p WHERE p.`deleted_at` IS NULL AND (p.`user_id` = u.`id` OR (u.`phone` IS NOT NULL AND u.`phone` != '' AND p.`sellerPhone` = u.`phone`))) AS `ads_count`
            FROM `users` u
            LEFT JOIN `user_profiles` up ON up.`user_id` = u.`id`
            LEFT JOIN `states` s ON s.`id` = up.`state_id`
            LEFT JOIN `districts` d ON d.`id` = up.`district_id`
            LEFT JOIN `cities` c ON c.`id` = up.`city_id`
            {$whereSql}
            ORDER BY u.`created_at` DESC
            LIMIT {$limit} OFFSET {$offset}";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    sendResponse([
        'success' => true,
        'segment' => $segment,
        'total' => $total,
        'page' => $page,
        'limit' => $limit,
        'users' => $rows
    ]);
} elseif ($method === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
    if (empty($action) && !empty($input['action'])) {
        $action = (string)$input['action'];
    }

    if ($action === 'create') {
        $staff = requirePermission($pdo, 'users', 'create');
        $name = trim((string)($input['name'] ?? ''));
        $phone = trim((string)($input['phone'] ?? ''));
        $email = trim((string)($input['email'] ?? ''));
        if ($name === '' || ($phone === '' && $email === '')) {
            sendResponse(['success' => false, 'message' => 'Name and either phone or email are required.'], 400);
        }
        $uid = 'user_' . bin2hex(random_bytes(6));
        $now = gmdate('Y-m-d H:i:s');
        $pdo->prepare("INSERT INTO `users` (`id`, `name`, `email`, `phone`, `account_status`, `phone_verified_at`, `created_at`) VALUES (?, ?, ?, ?, 'active', ?, ?)")
            ->execute([$uid, $name, $email ?: null, $phone ?: null, $phone !== '' ? $now : null, $now]);
        $pdo->prepare("INSERT INTO `user_profiles` (`user_id`, `state_id`, `district_id`, `city_id`, `locality`) VALUES (?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE `state_id` = VALUES(`state_id`)")
            ->execute([
                $uid,
                !empty($input['state_id']) ? (int)$input['state_id'] : null,
                !empty($input['district_id']) ? (int)$input['district_id'] : null,
                !empty($input['city_id']) ? (int)$input['city_id'] : null,
                trim((string)($input['locality'] ?? '')) ?: null,
            ]);
        logAudit($pdo, $staff, 'create_user', 'users', 'user', $uid, null, $input);
        sendResponse(['success' => true, 'message' => 'User created successfully.', 'user_id' => $uid]);
    }

    $userId = trim((string)($input['user_id'] ?? ''));
    if ($userId === '') {
        sendResponse(['success' => false, 'message' => 'user_id is required'], 400);
    }

    $oldStmt = $pdo->prepare("SELECT * FROM `users` WHERE `id` = ? LIMIT 1");
    $oldStmt->execute([$userId]);
    $oldUser = $oldStmt->fetch(PDO::FETCH_ASSOC);
    if (!$oldUser) {
        sendResponse(['success' => false, 'message' => 'User not found'], 404);
    }

    if ($action === 'update_status') {
        $staff = requirePermission($pdo, 'users', 'edit');
        $newStatus = strtolower(trim((string)($input['status'] ?? 'active')));
        if (!in_array($newStatus, ['active', 'inactive', 'blocked', 'suspended'], true)) {
            sendResponse(['success' => false, 'message' => 'Invalid account_status'], 400);
        }
        $pdo->prepare("UPDATE `users` SET `account_status` = ?, `updated_at` = ? WHERE `id` = ?")
            ->execute([$newStatus, gmdate('Y-m-d H:i:s'), $userId]);
        logAudit($pdo, $staff, 'update_user_status', 'users', 'user', $userId, ['account_status' => $oldUser['account_status']], ['account_status' => $newStatus, 'reason' => $input['reason'] ?? '']);
        sendResponse(['success' => true, 'message' => "User status updated to {$newStatus}."]);
    }

    if ($action === 'verify') {
        $staff = requirePermission($pdo, 'users', 'edit');
        $now = gmdate('Y-m-d H:i:s');
        $pdo->prepare("UPDATE `users` SET `email_verified_at` = COALESCE(`email_verified_at`, ?), `phone_verified_at` = COALESCE(`phone_verified_at`, ?), `updated_at` = ? WHERE `id` = ?")
            ->execute([$now, $now, $now, $userId]);
        logAudit($pdo, $staff, 'verify_user', 'users', 'user', $userId, null, ['verified' => true]);
        sendResponse(['success' => true, 'message' => 'User account marked verified.']);
    }

    if ($action === 'delete') {
        $staff = requirePermission($pdo, 'users', 'delete');
        $now = gmdate('Y-m-d H:i:s');
        $pdo->prepare("UPDATE `users` SET `account_status` = 'deleted', `deleted_at` = ?, `updated_at` = ? WHERE `id` = ?")
            ->execute([$now, $now, $userId]);
        logAudit($pdo, $staff, 'soft_delete_user', 'users', 'user', $userId, $oldUser, ['deleted_at' => $now]);
        sendResponse(['success' => true, 'message' => 'User moved to deleted archive.']);
    }

    if ($action === 'restore') {
        $staff = requirePermission($pdo, 'users', 'restore');
        $now = gmdate('Y-m-d H:i:s');
        $pdo->prepare("UPDATE `users` SET `account_status` = 'active', `deleted_at` = NULL, `updated_at` = ? WHERE `id` = ?")
            ->execute([$now, $userId]);
        logAudit($pdo, $staff, 'restore_user', 'users', 'user', $userId, $oldUser, ['account_status' => 'active']);
        sendResponse(['success' => true, 'message' => 'User account restored cleanly.']);
    }

    sendResponse(['success' => false, 'message' => 'Unsupported action'], 400);
} else {
    sendResponse(['success' => false, 'message' => 'Method not allowed'], 405);
}
