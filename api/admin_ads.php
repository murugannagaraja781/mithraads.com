<?php
/**
 * MithraAds.com - Enterprise Advertisement Management & Hybrid Moderation API (Section 2C & 4)
 * Views: all, pending, auto_approved, manual_review, active, rejected, expired,
 *        suspended, featured, premium, reported, deleted
 */

require_once __DIR__ . '/core/rbac.php';
require_once __DIR__ . '/core/moderation.php';
require_once __DIR__ . '/events.php';

$pdo = getDbConnection();
if (!$pdo) {
    sendResponse(['success' => false, 'message' => 'Database connection required'], 503);
}

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$action = $_GET['action'] ?? '';

function syncJsonPropertiesStatus(array $ids, array $fields): void {
    $props = readJsonStorage('properties.json');
    if (!is_array($props)) return;
    $idMap = array_flip(array_map('strval', $ids));
    $changed = false;
    foreach ($props as &$p) {
        $pid = (string)($p['id'] ?? '');
        if (isset($idMap[$pid])) {
            foreach ($fields as $k => $v) {
                $p[$k] = $v;
            }
            $changed = true;
        }
    }
    if ($changed) {
        writeJsonStorage('properties.json', $props);
    }
}

if ($method === 'GET') {
    $staff = requirePermission($pdo, 'ads', 'view');

    if ($action === 'get_rules') {
        sendResponse(['success' => true, 'rules' => getModerationSettings($pdo)]);
    }

    if ($action === 'inspect') {
        $adId = trim((string)($_GET['id'] ?? ''));
        if ($adId === '') sendResponse(['success' => false, 'message' => 'id is required'], 400);

        $stmt = $pdo->prepare("SELECT * FROM `properties` WHERE `id` = ? LIMIT 1");
        $stmt->execute([$adId]);
        $ad = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$ad) sendResponse(['success' => false, 'message' => 'Ad not found'], 404);

        $histStmt = $pdo->prepare("SELECT * FROM `ad_status_history` WHERE `ad_id` = ? ORDER BY `created_at` DESC");
        $histStmt->execute([$adId]);
        $modStmt = $pdo->prepare("SELECT m.*, s.`full_name` AS `moderator_name` FROM `ad_moderation_logs` m LEFT JOIN `staff` s ON s.`id` = m.`moderator_id` WHERE m.`ad_id` = ? ORDER BY m.`created_at` DESC");
        $modStmt->execute([$adId]);

        $dupStmt = $pdo->prepare("SELECT `id`, `title`, `sellerPhone`, `status`, `postedDate` FROM `properties` WHERE `id` != ? AND `deleted_at` IS NULL AND (LOWER(TRIM(`title`)) = LOWER(TRIM(?)) OR (`sellerPhone` != '' AND `sellerPhone` = ?)) LIMIT 10");
        $dupStmt->execute([$adId, $ad['title'] ?? '', $ad['sellerPhone'] ?? '']);

        sendResponse([
            'success' => true,
            'ad' => $ad,
            'status_history' => $histStmt->fetchAll(PDO::FETCH_ASSOC),
            'moderation_logs' => $modStmt->fetchAll(PDO::FETCH_ASSOC),
            'potential_duplicates' => $dupStmt->fetchAll(PDO::FETCH_ASSOC),
        ]);
    }

    $view = strtolower(trim((string)($_GET['view'] ?? 'all')));
    $search = trim((string)($_GET['search'] ?? ''));
    $category = trim((string)($_GET['category'] ?? 'all'));
    $stateId = isset($_GET['state_id']) && $_GET['state_id'] !== '' ? (int)$_GET['state_id'] : null;
    $districtId = isset($_GET['district_id']) && $_GET['district_id'] !== '' ? (int)$_GET['district_id'] : null;
    $staffId = trim((string)($_GET['staff_id'] ?? ''));
    $page = max(1, (int)($_GET['page'] ?? 1));
    $limit = min(100, max(10, (int)($_GET['limit'] ?? 25)));
    $offset = ($page - 1) * $limit;

    $where = [];
    $params = [];

    switch ($view) {
        case 'pending':
            $where[] = "p.`deleted_at` IS NULL AND LOWER(COALESCE(p.`status`,'')) = 'pending'";
            break;
        case 'auto_approved':
            $where[] = "p.`deleted_at` IS NULL AND p.`approval_method` = 'auto' AND LOWER(COALESCE(p.`status`,'')) = 'active'";
            break;
        case 'manual_review':
            $where[] = "p.`deleted_at` IS NULL AND (LOWER(COALESCE(p.`status`,'')) = 'pending' OR p.`moderation_status` IN ('manual_review', 'under_review'))";
            break;
        case 'active':
            $where[] = "p.`deleted_at` IS NULL AND LOWER(COALESCE(p.`status`,'')) = 'active'";
            break;
        case 'rejected':
            $where[] = "p.`deleted_at` IS NULL AND LOWER(COALESCE(p.`status`,'')) = 'rejected'";
            break;
        case 'expired':
            $where[] = "p.`deleted_at` IS NULL AND (LOWER(COALESCE(p.`status`,'')) = 'expired' OR (p.`expiry_at` IS NOT NULL AND p.`expiry_at` < UTC_TIMESTAMP()))";
            break;
        case 'suspended':
            $where[] = "p.`deleted_at` IS NULL AND LOWER(COALESCE(p.`status`,'')) = 'suspended'";
            break;
        case 'featured':
            $where[] = "p.`deleted_at` IS NULL AND (p.`isFeatured` = 1 OR p.`promotion_type` = 'featured')";
            break;
        case 'premium':
            $where[] = "p.`deleted_at` IS NULL AND (p.`isPremium` = 1 OR p.`promotion_type` = 'premium')";
            break;
        case 'reported':
            $where[] = "p.`deleted_at` IS NULL AND COALESCE(p.`reported_count`, 0) > 0";
            break;
        case 'deleted':
            $where[] = "(p.`deleted_at` IS NOT NULL OR LOWER(COALESCE(p.`status`,'')) IN ('deleted', 'archived'))";
            break;
        case 'all':
        default:
            $where[] = "p.`deleted_at` IS NULL";
            break;
    }

    if ($search !== '') {
        $where[] = "(p.`title` LIKE ? OR p.`location` LIKE ? OR p.`city` LIKE ? OR p.`sellerName` LIKE ? OR p.`sellerPhone` LIKE ? OR p.`id` LIKE ?)";
        $q = "%{$search}%";
        array_push($params, $q, $q, $q, $q, $q, $q);
    }
    if ($category !== '' && $category !== 'all') {
        $where[] = "LOWER(COALESCE(p.`propertyType`,'')) LIKE ?";
        $params[] = '%' . strtolower($category) . '%';
    }
    if ($stateId) {
        $where[] = "p.`state_id` = ?";
        $params[] = $stateId;
    }
    if ($districtId) {
        $where[] = "p.`district_id` = ?";
        $params[] = $districtId;
    }
    if ($staffId !== '') {
        $where[] = "p.`assigned_staff_id` = ?";
        $params[] = $staffId;
    }

    $whereSql = $where ? ('WHERE ' . implode(' AND ', $where)) : '';

    $countStmt = $pdo->prepare("SELECT COUNT(*) FROM `properties` p {$whereSql}");
    $countStmt->execute($params);
    $total = (int)$countStmt->fetchColumn();

    $sql = "SELECT p.*, s.`full_name` AS `assigned_staff_name`
            FROM `properties` p
            LEFT JOIN `staff` s ON s.`id` = p.`assigned_staff_id`
            {$whereSql}
            ORDER BY p.`postedDate` DESC, p.`created_at` DESC
            LIMIT {$limit} OFFSET {$offset}";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $ads = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($ads as &$a) {
        $a['imageUrls'] = json_decode((string)($a['imageUrls'] ?? '[]'), true) ?: [];
        $a['landFeatures'] = json_decode((string)($a['landFeatures'] ?? '[]'), true) ?: [];
    }

    sendResponse([
        'success' => true,
        'view' => $view,
        'total' => $total,
        'page' => $page,
        'limit' => $limit,
        'ads' => $ads
    ]);
} elseif ($method === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
    if (empty($action) && !empty($input['action'])) {
        $action = (string)$input['action'];
    }

    if ($action === 'save_rules') {
        $staff = requirePermission($pdo, 'ads', 'manage_settings');
        $allowedKeys = [
            'hybrid_auto_approve_enabled', 'auto_approve_max_risk_score',
            'daily_free_ads_per_user', 'default_ad_expiry_days',
            'prohibited_keywords', 'require_images_for_auto_approve', 'flag_duplicate_titles'
        ];
        $stmt = $pdo->prepare("INSERT INTO `system_settings` (`setting_key`, `setting_value`, `updated_by`) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE `setting_value` = VALUES(`setting_value`), `updated_by` = VALUES(`updated_by`)");
        foreach ($allowedKeys as $k) {
            if (array_key_exists($k, $input)) {
                $stmt->execute([$k, (string)$input[$k], $staff['id']]);
            }
        }
        logAudit($pdo, $staff, 'update_moderation_rules', 'ads', 'moderation_rules', 'global', null, $input);
        sendResponse(['success' => true, 'message' => 'Hybrid moderation rules updated.', 'rules' => getModerationSettings($pdo)]);
    }

    $ids = [];
    if (!empty($input['ids']) && is_array($input['ids'])) {
        $ids = array_values(array_filter(array_map('strval', $input['ids'])));
    } elseif (!empty($input['id'])) {
        $ids = [(string)$input['id']];
    }

    if (empty($ids)) {
        sendResponse(['success' => false, 'message' => 'Ad ID or list of ids required'], 400);
    }

    $nowUtc = gmdate('Y-m-d H:i:s');
    $reason = trim((string)($input['reason'] ?? ''));

    if ($action === 'approve' || $action === 'bulk_approve') {
        $staff = requirePermission($pdo, 'ads', 'approve');
        $in = implode(',', array_fill(0, count($ids), '?'));
        $pdo->prepare("UPDATE `properties` SET `status` = 'active', `moderation_status` = 'approved', `approval_method` = 'manual', `isVerified` = 1, `approved_by` = ?, `approved_at` = ?, `rejection_reason` = NULL WHERE `id` IN ({$in})")
            ->execute(array_merge([$staff['id'], $nowUtc], $ids));

        $hStmt = $pdo->prepare("INSERT INTO `ad_status_history` (`ad_id`, `old_status`, `new_status`, `reason`, `changed_by`, `created_at`) VALUES (?, 'pending', 'active', ?, ?, ?)");
        $mStmt = $pdo->prepare("INSERT INTO `ad_moderation_logs` (`ad_id`, `moderator_id`, `decision`, `approval_method`, `reason`, `created_at`) VALUES (?, ?, 'approved', 'manual', ?, ?)");
        foreach ($ids as $id) {
            $hStmt->execute([$id, $reason ?: 'Approved by moderator', $staff['id'], $nowUtc]);
            $mStmt->execute([$id, $staff['id'], $reason ?: 'Approved by moderator', $nowUtc]);
        }
        syncJsonPropertiesStatus($ids, ['status' => 'active', 'isVerified' => true]);
        logAudit($pdo, $staff, $action, 'ads', 'ad', implode(',', $ids), null, ['status' => 'active', 'count' => count($ids)]);
        sendResponse(['success' => true, 'message' => count($ids) . ' ad(s) approved and published live.']);
    }

    if ($action === 'reject' || $action === 'bulk_reject') {
        $staff = requirePermission($pdo, 'ads', 'reject');
        if ($reason === '') {
            sendResponse(['success' => false, 'message' => 'Rejection reason is required.'], 400);
        }
        $in = implode(',', array_fill(0, count($ids), '?'));
        $pdo->prepare("UPDATE `properties` SET `status` = 'rejected', `moderation_status` = 'rejected', `isVerified` = 0, `rejection_reason` = ? WHERE `id` IN ({$in})")
            ->execute(array_merge([$reason], $ids));

        $hStmt = $pdo->prepare("INSERT INTO `ad_status_history` (`ad_id`, `old_status`, `new_status`, `reason`, `changed_by`, `created_at`) VALUES (?, 'pending', 'rejected', ?, ?, ?)");
        $mStmt = $pdo->prepare("INSERT INTO `ad_moderation_logs` (`ad_id`, `moderator_id`, `decision`, `approval_method`, `reason`, `created_at`) VALUES (?, ?, 'rejected', 'manual', ?, ?)");
        foreach ($ids as $id) {
            $hStmt->execute([$id, $reason, $staff['id'], $nowUtc]);
            $mStmt->execute([$id, $staff['id'], $reason, $nowUtc]);
        }
        syncJsonPropertiesStatus($ids, ['status' => 'rejected', 'isVerified' => false]);
        logAudit($pdo, $staff, $action, 'ads', 'ad', implode(',', $ids), null, ['status' => 'rejected', 'reason' => $reason]);
        sendResponse(['success' => true, 'message' => count($ids) . ' ad(s) rejected.']);
    }

    if ($action === 'bulk_assign' || $action === 'assign') {
        $staff = requirePermission($pdo, 'ads', 'assign');
        $assignee = trim((string)($input['staff_id'] ?? ''));
        if ($assignee === '') sendResponse(['success' => false, 'message' => 'staff_id is required'], 400);
        $in = implode(',', array_fill(0, count($ids), '?'));
        $pdo->prepare("UPDATE `properties` SET `assigned_staff_id` = ? WHERE `id` IN ({$in})")
            ->execute(array_merge([$assignee], $ids));
        $saStmt = $pdo->prepare("INSERT INTO `staff_assignments` (`staff_id`, `record_type`, `record_id`, `assigned_by`, `assigned_at`, `status`) VALUES (?, 'ad', ?, ?, ?, 'assigned')");
        foreach ($ids as $id) {
            $saStmt->execute([$assignee, $id, $staff['id'], $nowUtc]);
        }
        logAudit($pdo, $staff, 'assign_ads', 'ads', 'ad', implode(',', $ids), null, ['assigned_to' => $assignee]);
        sendResponse(['success' => true, 'message' => count($ids) . ' ad(s) assigned to staff.']);
    }

    if ($action === 'bulk_extend_expiry') {
        $staff = requirePermission($pdo, 'ads', 'edit');
        $days = max(1, (int)($input['days'] ?? 30));
        $in = implode(',', array_fill(0, count($ids), '?'));
        $pdo->prepare("UPDATE `properties` SET `expiry_at` = DATE_ADD(COALESCE(NULLIF(`expiry_at`, '0000-00-00 00:00:00'), UTC_TIMESTAMP()), INTERVAL {$days} DAY), `status` = CASE WHEN `status` = 'expired' THEN 'active' ELSE `status` END WHERE `id` IN ({$in})")
            ->execute($ids);
        logAudit($pdo, $staff, 'extend_expiry', 'ads', 'ad', implode(',', $ids), null, ['extended_days' => $days]);
        sendResponse(['success' => true, 'message' => "Extended validity by {$days} days for " . count($ids) . " ad(s)."]);
    }

    if ($action === 'update_status') {
        $staff = requirePermission($pdo, 'ads', 'edit');
        $status = strtolower(trim((string)($input['status'] ?? 'active')));
        $allowed = ['draft', 'pending', 'active', 'under_review', 'suspended', 'expired', 'sold', 'archived', 'rejected'];
        if (!in_array($status, $allowed, true)) {
            sendResponse(['success' => false, 'message' => 'Invalid status'], 400);
        }
        $in = implode(',', array_fill(0, count($ids), '?'));
        $pdo->prepare("UPDATE `properties` SET `status` = ?, `moderation_status` = ?, `deleted_at` = NULL WHERE `id` IN ({$in})")
            ->execute(array_merge([$status, $status], $ids));
        $hStmt = $pdo->prepare("INSERT INTO `ad_status_history` (`ad_id`, `old_status`, `new_status`, `reason`, `changed_by`, `created_at`) VALUES (?, '', ?, ?, ?, ?)");
        foreach ($ids as $id) {
            $hStmt->execute([$id, $status, $reason ?: 'Status updated by staff', $staff['id'], $nowUtc]);
        }
        syncJsonPropertiesStatus($ids, ['status' => $status]);
        logAudit($pdo, $staff, 'update_ad_status', 'ads', 'ad', implode(',', $ids), null, ['status' => $status, 'reason' => $reason]);
        sendResponse(['success' => true, 'message' => "Ad status updated to {$status}."]);
    }

    if ($action === 'soft_delete' || $action === 'delete') {
        $staff = requirePermission($pdo, 'ads', 'delete');
        $in = implode(',', array_fill(0, count($ids), '?'));
        $pdo->prepare("UPDATE `properties` SET `status` = 'deleted', `moderation_status` = 'deleted', `deleted_at` = ? WHERE `id` IN ({$in})")
            ->execute(array_merge([$nowUtc], $ids));
        syncJsonPropertiesStatus($ids, ['status' => 'deleted']);
        logAudit($pdo, $staff, 'soft_delete_ads', 'ads', 'ad', implode(',', $ids), null, ['deleted_at' => $nowUtc]);
        sendResponse(['success' => true, 'message' => count($ids) . ' ad(s) moved to archive/deleted.']);
    }

    if ($action === 'restore') {
        $staff = requirePermission($pdo, 'ads', 'restore');
        $in = implode(',', array_fill(0, count($ids), '?'));
        $pdo->prepare("UPDATE `properties` SET `status` = 'active', `moderation_status` = 'approved', `deleted_at` = NULL WHERE `id` IN ({$in})")
            ->execute($ids);
        syncJsonPropertiesStatus($ids, ['status' => 'active']);
        logAudit($pdo, $staff, 'restore_ads', 'ads', 'ad', implode(',', $ids), null, ['status' => 'active']);
        sendResponse(['success' => true, 'message' => count($ids) . ' ad(s) restored cleanly.']);
    }

    if ($action === 'add_note') {
        $staff = requirePermission($pdo, 'ads', 'edit');
        $note = trim((string)($input['note'] ?? ''));
        if ($note === '') sendResponse(['success' => false, 'message' => 'note is required'], 400);
        $mStmt = $pdo->prepare("INSERT INTO `ad_moderation_logs` (`ad_id`, `moderator_id`, `decision`, `approval_method`, `notes`, `created_at`) VALUES (?, ?, 'note', 'manual', ?, ?)");
        foreach ($ids as $id) {
            $mStmt->execute([$id, $staff['id'], $note, $nowUtc]);
        }
        logAudit($pdo, $staff, 'add_moderation_note', 'ads', 'ad', implode(',', $ids), null, ['note' => $note]);
        sendResponse(['success' => true, 'message' => 'Moderation note saved.']);
    }

    sendResponse(['success' => false, 'message' => 'Unsupported action'], 400);
} else {
    sendResponse(['success' => false, 'message' => 'Method not allowed'], 405);
}
