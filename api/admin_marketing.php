<?php
/**
 * MithraAds.com - Marketing Banners, Sponsored Listings & Broadcast Campaigns API (Section 2I)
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
    if ($action === 'public') {
        $banners = $pdo->query("SELECT `id`, `title`, `image_url`, `target_url`, `placement`, `device_type` FROM `banners` WHERE `is_active` = 1 ORDER BY `created_at` DESC")->fetchAll(PDO::FETCH_ASSOC);
        sendResponse(['success' => true, 'banners' => $banners]);
    }

    $staff = requirePermission($pdo, 'marketing', 'view');
    $banners = $pdo->query("SELECT * FROM `banners` ORDER BY `created_at` DESC")->fetchAll(PDO::FETCH_ASSOC);
    $sponsored = $pdo->query("SELECT `id`, `title`, `propertyType`, `price`, `location`, `isFeatured`, `isPremium`, `views`, `status` FROM `properties` WHERE `deleted_at` IS NULL AND (`isFeatured` = 1 OR `isPremium` = 1) ORDER BY `postedDate` DESC LIMIT 50")->fetchAll(PDO::FETCH_ASSOC);
    $campaigns = $pdo->query("SELECT * FROM `notifications` WHERE `type` IN ('admin_broadcast', 'promo_campaign') ORDER BY `timestamp` DESC LIMIT 50")->fetchAll(PDO::FETCH_ASSOC);

    sendResponse([
        'success' => true,
        'banners' => $banners,
        'sponsored_ads' => $sponsored,
        'campaigns' => $campaigns
    ]);
} elseif ($method === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
    if (empty($action) && !empty($input['action'])) $action = (string)$input['action'];

    if ($action === 'save_banner') {
        $id = trim((string)($input['id'] ?? ''));
        $staff = requirePermission($pdo, 'marketing', $id !== '' ? 'edit' : 'create');
        $title = trim((string)($input['title'] ?? ''));
        $imgUrl = trim((string)($input['image_url'] ?? ''));
        if ($title === '' || $imgUrl === '') sendResponse(['success' => false, 'message' => 'Banner title and image_url are required.'], 400);
        if ($id === '') $id = 'ban_' . substr(md5($title . time()), 0, 8);
        $pdo->prepare("INSERT INTO `banners` (`id`, `title`, `image_url`, `target_url`, `placement`, `device_type`, `is_active`, `created_at`) VALUES (?, ?, ?, ?, ?, ?, 1, ?) ON DUPLICATE KEY UPDATE `title`=VALUES(`title`), `image_url`=VALUES(`image_url`), `target_url`=VALUES(`target_url`), `placement`=VALUES(`placement`), `device_type`=VALUES(`device_type`)")
            ->execute([$id, $title, $imgUrl, trim((string)($input['target_url'] ?? '')), trim((string)($input['placement'] ?? 'homepage_top')), trim((string)($input['device_type'] ?? 'all')), gmdate('Y-m-d H:i:s')]);
        logAudit($pdo, $staff, 'save_banner', 'marketing', 'banner', $id, null, $input);
        sendResponse(['success' => true, 'message' => 'Banner saved cleanly.', 'id' => $id]);
    }

    if ($action === 'toggle_banner') {
        $staff = requirePermission($pdo, 'marketing', 'edit');
        $id = trim((string)($input['id'] ?? ''));
        $act = !empty($input['is_active']) ? 1 : 0;
        $pdo->prepare("UPDATE `banners` SET `is_active` = ? WHERE `id` = ?")->execute([$act, $id]);
        logAudit($pdo, $staff, 'toggle_banner', 'marketing', 'banner', $id, null, ['is_active' => $act]);
        sendResponse(['success' => true, 'message' => 'Banner status updated.']);
    }

    if ($action === 'delete_banner') {
        $staff = requirePermission($pdo, 'marketing', 'delete');
        $id = trim((string)($input['id'] ?? ''));
        $pdo->prepare("DELETE FROM `banners` WHERE `id` = ?")->execute([$id]);
        logAudit($pdo, $staff, 'delete_banner', 'marketing', 'banner', $id);
        sendResponse(['success' => true, 'message' => 'Banner deleted.']);
    }

    if ($action === 'toggle_featured') {
        $staff = requirePermission($pdo, 'marketing', 'edit');
        $adId = trim((string)($input['id'] ?? ''));
        $feat = !empty($input['isFeatured']) ? 1 : 0;
        $pdo->prepare("UPDATE `properties` SET `isFeatured` = ?, `promotion_type` = IF(? = 1, 'featured', 'free') WHERE `id` = ?")->execute([$feat, $feat, $adId]);
        logAudit($pdo, $staff, 'toggle_featured', 'marketing', 'ad', $adId, null, ['isFeatured' => $feat]);
        sendResponse(['success' => true, 'message' => 'Sponsored/Featured badge updated.']);
    }

    sendResponse(['success' => false, 'message' => 'Unsupported action'], 400);
} else {
    sendResponse(['success' => false, 'message' => 'Method not allowed'], 405);
}
