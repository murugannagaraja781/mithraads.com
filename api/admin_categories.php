<?php
/**
 * MithraAds.com - Dynamic Category & Custom Fields Engine (Section 2D & 5)
 * Syncs top-level categories to api/data/categories.json to preserve mithraads.com & Ads.apk.
 */

require_once __DIR__ . '/core/rbac.php';

$pdo = getDbConnection();
if (!$pdo) {
    sendResponse(['success' => false, 'message' => 'Database connection required'], 503);
}

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$action = $_GET['action'] ?? '';

function syncCategoriesDbToJson(PDO $pdo): void {
    $cats = $pdo->query("SELECT * FROM `categories` WHERE `parent_id` IS NULL AND `is_active` = 1 ORDER BY `display_order` ASC, `name` ASC")->fetchAll(PDO::FETCH_ASSOC);
    $subStmt = $pdo->prepare("SELECT `name` FROM `categories` WHERE `parent_id` = ? AND `is_active` = 1 ORDER BY `display_order` ASC, `name` ASC");

    $export = [];
    foreach ($cats as $c) {
        $subStmt->execute([$c['id']]);
        $subs = $subStmt->fetchAll(PDO::FETCH_COLUMN);
        $export[] = [
            'id' => $c['id'],
            'nameTa' => $c['name_ta'] ?: $c['name'],
            'nameEn' => $c['name'],
            'image' => $c['image'] ?: 'assets/images/cat_house.png',
            'icon' => $c['icon'] ?: '📁',
            'badge' => $c['badge'] ?: implode(', ', array_slice($subs, 0, 4)),
            'subcategories' => $subs,
            'seo_title' => $c['seo_title'] ?? '',
            'seo_description' => $c['seo_description'] ?? '',
        ];
    }
    writeJsonStorage('categories.json', $export);
}

if ($method === 'GET') {
    ensurePhase1Schema($pdo);
    // Allow public frontend schema query cleanly without admin token
    if ($action === 'public_schema') {
        $cats = $pdo->query("SELECT * FROM `categories` WHERE `is_active` = 1 ORDER BY `display_order` ASC, `name` ASC")->fetchAll(PDO::FETCH_ASSOC);
        $fields = $pdo->query("SELECT * FROM `category_custom_fields` WHERE `is_active` = 1 ORDER BY `display_order` ASC")->fetchAll(PDO::FETCH_ASSOC);
        foreach ($fields as &$f) {
            $f['options'] = json_decode((string)($f['options_json'] ?? '[]'), true) ?: [];
            $f['validation'] = json_decode((string)($f['validation_json'] ?? '{}'), true) ?: [];
        }
        sendResponse(['success' => true, 'categories' => $cats, 'custom_fields' => $fields]);
    }

    $staff = requirePermission($pdo, 'categories', 'view');

    $cats = $pdo->query("SELECT c.*, p.`name` AS `parent_name`, (SELECT COUNT(*) FROM `category_custom_fields` cf WHERE cf.`category_id` = c.`id`) AS `fields_count` FROM `categories` c LEFT JOIN `categories` p ON p.`id` = c.`parent_id` ORDER BY COALESCE(c.`parent_id`, c.`id`) ASC, c.`display_order` ASC, c.`name` ASC")->fetchAll(PDO::FETCH_ASSOC);

    $catId = trim((string)($_GET['category_id'] ?? ''));
    if ($catId !== '') {
        $fStmt = $pdo->prepare("SELECT * FROM `category_custom_fields` WHERE `category_id` = ? ORDER BY `display_order` ASC, `field_label` ASC");
        $fStmt->execute([$catId]);
        $fields = $fStmt->fetchAll(PDO::FETCH_ASSOC);
    } else {
        $fields = $pdo->query("SELECT cf.*, c.`name` AS `category_name` FROM `category_custom_fields` cf LEFT JOIN `categories` c ON c.`id` = cf.`category_id` ORDER BY cf.`category_id` ASC, cf.`display_order` ASC")->fetchAll(PDO::FETCH_ASSOC);
    }

    sendResponse([
        'success' => true,
        'categories' => $cats,
        'custom_fields' => $fields
    ]);
} elseif ($method === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
    if (empty($action) && !empty($input['action'])) {
        $action = (string)$input['action'];
    }

    // 1. Save / Create / Edit Category or Subcategory
    if ($action === 'save_category') {
        $id = trim((string)($input['id'] ?? ''));
        $isEdit = false;
        if ($id !== '') {
            $chk = $pdo->prepare("SELECT * FROM `categories` WHERE `id` = ?");
            $chk->execute([$id]);
            $oldCat = $chk->fetch(PDO::FETCH_ASSOC);
            $isEdit = (bool)$oldCat;
        } else {
            $oldCat = null;
        }

        $staff = requirePermission($pdo, 'categories', $isEdit ? 'edit' : 'create');
        $name = trim((string)($input['name'] ?? ''));
        if ($name === '') sendResponse(['success' => false, 'message' => 'Category name is required.'], 400);

        $parentId = !empty($input['parent_id']) ? trim((string)$input['parent_id']) : null;
        $slug = trim((string)($input['slug'] ?? ''));
        if ($slug === '') {
            $slug = strtolower(preg_replace('/[^a-z0-9]+/i', '-', $parentId ? "{$parentId}-{$name}" : $name));
            $slug = trim($slug, '-');
        }
        if ($id === '') {
            $id = str_replace('-', '_', $slug) . '_' . rand(10, 99);
        }

        // Optional uploaded image
        $imageUrl = trim((string)($input['image'] ?? ($oldCat['image'] ?? 'assets/images/cat_house.png')));
        if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = UPLOADS_DIR . '/categories';
            if (!file_exists($uploadDir)) @mkdir($uploadDir, 0777, true);
            $ext = strtolower(pathinfo($_FILES['image_file']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['png', 'jpg', 'jpeg', 'webp', 'svg'], true)) {
                $fname = 'cat_' . preg_replace('/[^a-z0-9_-]/i', '', $id) . '_' . time() . '.' . $ext;
                if (move_uploaded_file($_FILES['image_file']['tmp_name'], $uploadDir . '/' . $fname)) {
                    $imageUrl = 'api/uploads/categories/' . $fname;
                }
            }
        }

        $stmt = $pdo->prepare("INSERT INTO `categories` (`id`, `parent_id`, `name`, `name_ta`, `slug`, `description`, `badge`, `icon`, `image`, `seo_title`, `seo_description`, `display_order`, `is_active`)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE
            `parent_id`=VALUES(`parent_id`), `name`=VALUES(`name`), `name_ta`=VALUES(`name_ta`),
            `slug`=VALUES(`slug`), `description`=VALUES(`description`), `badge`=VALUES(`badge`),
            `icon`=VALUES(`icon`), `image`=VALUES(`image`), `seo_title`=VALUES(`seo_title`),
            `seo_description`=VALUES(`seo_description`), `display_order`=VALUES(`display_order`), `is_active`=VALUES(`is_active`)");
        $stmt->execute([
            $id,
            $parentId,
            $name,
            trim((string)($input['name_ta'] ?? '')),
            $slug,
            trim((string)($input['description'] ?? '')),
            trim((string)($input['badge'] ?? '')),
            trim((string)($input['icon'] ?? '📁')),
            $imageUrl,
            trim((string)($input['seo_title'] ?? '')),
            trim((string)($input['seo_description'] ?? '')),
            (int)($input['display_order'] ?? 100),
            isset($input['is_active']) ? ((int)!empty($input['is_active'])) : 1
        ]);

        syncCategoriesDbToJson($pdo);
        logAudit($pdo, $staff, $isEdit ? 'edit_category' : 'create_category', 'categories', 'category', $id, $oldCat, $input);
        sendResponse(['success' => true, 'message' => 'Category saved successfully.', 'id' => $id]);
    }

    if ($action === 'toggle_category') {
        $staff = requirePermission($pdo, 'categories', 'edit');
        $id = trim((string)($input['id'] ?? ''));
        $active = !empty($input['is_active']) ? 1 : 0;
        $pdo->prepare("UPDATE `categories` SET `is_active` = ? WHERE `id` = ?")->execute([$active, $id]);
        syncCategoriesDbToJson($pdo);
        logAudit($pdo, $staff, 'toggle_category', 'categories', 'category', $id, null, ['is_active' => $active]);
        sendResponse(['success' => true, 'message' => 'Category status updated.']);
    }

    if ($action === 'delete_category') {
        $staff = requirePermission($pdo, 'categories', 'delete');
        $id = trim((string)($input['id'] ?? ''));
        $pdo->prepare("DELETE FROM `categories` WHERE `id` = ? OR `parent_id` = ?")->execute([$id, $id]);
        $pdo->prepare("DELETE FROM `category_custom_fields` WHERE `category_id` = ?")->execute([$id]);
        syncCategoriesDbToJson($pdo);
        logAudit($pdo, $staff, 'delete_category', 'categories', 'category', $id);
        sendResponse(['success' => true, 'message' => 'Category deleted.']);
    }

    // 2. Dynamic Custom Field Builder
    if ($action === 'save_custom_field') {
        $cfId = trim((string)($input['id'] ?? ''));
        $isEdit = false;
        if ($cfId !== '') {
            $c = $pdo->prepare("SELECT * FROM `category_custom_fields` WHERE `id` = ?");
            $c->execute([$cfId]);
            $isEdit = (bool)$c->fetch(PDO::FETCH_ASSOC);
        }
        $staff = requirePermission($pdo, 'categories', $isEdit ? 'edit' : 'create');

        $catId = trim((string)($input['category_id'] ?? ''));
        $fieldLabel = trim((string)($input['field_label'] ?? ''));
        $fieldName = strtolower(preg_replace('/[^a-z0-9_]+/i', '_', trim((string)($input['field_name'] ?? $fieldLabel))));
        $fieldName = trim($fieldName, '_');
        $fieldType = strtolower(trim((string)($input['field_type'] ?? 'text')));
        $validTypes = ['text', 'textarea', 'number', 'dropdown', 'multi_select', 'radio', 'checkbox', 'date', 'range', 'image', 'boolean'];

        if ($catId === '' || $fieldLabel === '' || $fieldName === '' || !in_array($fieldType, $validTypes, true)) {
            sendResponse(['success' => false, 'message' => 'Valid category_id, field_label, field_name and field_type are required.'], 400);
        }

        if ($cfId === '') {
            $cfId = 'cf_' . substr(md5($catId . '_' . $fieldName . '_' . time()), 0, 10);
        }

        $optionsRaw = $input['options'] ?? ($input['options_json'] ?? []);
        if (is_string($optionsRaw)) {
            $decoded = json_decode($optionsRaw, true);
            $optionsArr = is_array($decoded) ? $decoded : array_values(array_filter(array_map('trim', explode(',', $optionsRaw))));
        } else {
            $optionsArr = is_array($optionsRaw) ? $optionsRaw : [];
        }

        $valRaw = $input['validation_json'] ?? ($input['validation'] ?? '{}');
        $valJson = is_string($valRaw) ? $valRaw : json_encode($valRaw);

        $stmt = $pdo->prepare("INSERT INTO `category_custom_fields` (`id`, `category_id`, `field_name`, `field_label`, `field_type`, `options_json`, `placeholder`, `default_value`, `is_required`, `is_searchable`, `is_filterable`, `validation_json`, `display_order`, `is_active`)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE
            `field_label`=VALUES(`field_label`), `field_type`=VALUES(`field_type`), `options_json`=VALUES(`options_json`),
            `placeholder`=VALUES(`placeholder`), `default_value`=VALUES(`default_value`),
            `is_required`=VALUES(`is_required`), `is_searchable`=VALUES(`is_searchable`),
            `is_filterable`=VALUES(`is_filterable`), `validation_json`=VALUES(`validation_json`),
            `display_order`=VALUES(`display_order`), `is_active`=VALUES(`is_active`)");
        $stmt->execute([
            $cfId,
            $catId,
            $fieldName,
            $fieldLabel,
            $fieldType,
            json_encode($optionsArr, JSON_UNESCAPED_UNICODE),
            trim((string)($input['placeholder'] ?? '')),
            trim((string)($input['default_value'] ?? '')),
            !empty($input['is_required']) ? 1 : 0,
            !empty($input['is_searchable']) ? 1 : 0,
            !empty($input['is_filterable']) ? 1 : 0,
            $valJson,
            (int)($input['display_order'] ?? 10),
            isset($input['is_active']) ? (!empty($input['is_active']) ? 1 : 0) : 1
        ]);

        logAudit($pdo, $staff, $isEdit ? 'edit_custom_field' : 'create_custom_field', 'categories', 'custom_field', $cfId, null, $input);
        sendResponse(['success' => true, 'message' => 'Custom field saved cleanly.', 'id' => $cfId]);
    }

    if ($action === 'delete_custom_field') {
        $staff = requirePermission($pdo, 'categories', 'delete');
        $cfId = trim((string)($input['id'] ?? ''));
        $pdo->prepare("DELETE FROM `category_custom_fields` WHERE `id` = ?")->execute([$cfId]);
        logAudit($pdo, $staff, 'delete_custom_field', 'categories', 'custom_field', $cfId);
        sendResponse(['success' => true, 'message' => 'Custom field removed.']);
    }

    sendResponse(['success' => false, 'message' => 'Unsupported action'], 400);
} else {
    sendResponse(['success' => false, 'message' => 'Method not allowed'], 405);
}
