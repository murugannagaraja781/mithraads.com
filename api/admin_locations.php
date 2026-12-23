<?php
/**
 * MithraAds.com - Hierarchical India Location Management API (Section 2E & 6)
 * Country -> State (36 States/UTs) -> District -> City -> Locality
 */

require_once __DIR__ . '/core/rbac.php';

$pdo = getDbConnection();
if (!$pdo) {
    sendResponse(['success' => false, 'message' => 'Database connection required'], 503);
}

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$action = $_GET['action'] ?? '';

if ($method === 'GET') {
    ensurePhase1Schema($pdo);
    // Allow public dropdown fetch without auth for forms
    if ($action === 'public_tree') {
        $states = $pdo->query("SELECT `id`, `name`, `code` FROM `states` WHERE `is_active` = 1 ORDER BY `name` ASC")->fetchAll(PDO::FETCH_ASSOC);
        $stateId = isset($_GET['state_id']) ? (int)$_GET['state_id'] : 0;
        $districtId = isset($_GET['district_id']) ? (int)$_GET['district_id'] : 0;
        $cityId = isset($_GET['city_id']) ? (int)$_GET['city_id'] : 0;

        $districts = $stateId ? $pdo->query("SELECT `id`, `name` FROM `districts` WHERE `state_id` = {$stateId} AND `is_active` = 1 ORDER BY `name` ASC")->fetchAll(PDO::FETCH_ASSOC) : [];
        $cities = $districtId ? $pdo->query("SELECT `id`, `name` FROM `cities` WHERE `district_id` = {$districtId} AND `is_active` = 1 ORDER BY `name` ASC")->fetchAll(PDO::FETCH_ASSOC) : [];
        $localities = $cityId ? $pdo->query("SELECT `id`, `name`, `postal_code` FROM `localities` WHERE `city_id` = {$cityId} AND `is_active` = 1 ORDER BY `name` ASC")->fetchAll(PDO::FETCH_ASSOC) : [];

        sendResponse(['success' => true, 'states' => $states, 'districts' => $districts, 'cities' => $cities, 'localities' => $localities]);
    }

    $staff = requirePermission($pdo, 'locations', 'view');

    if ($action === 'analytics') {
        $stateStats = $pdo->query("SELECT s.`id`, s.`name`, s.`code`,
            (SELECT COUNT(*) FROM `districts` d WHERE d.`state_id` = s.`id`) AS `districts_count`,
            (SELECT COUNT(*) FROM `properties` p WHERE p.`state_id` = s.`id` AND p.`deleted_at` IS NULL) AS `ads_count`,
            (SELECT COUNT(*) FROM `user_profiles` up WHERE up.`state_id` = s.`id`) AS `users_count`
            FROM `states` s ORDER BY `ads_count` DESC, s.`name` ASC")->fetchAll(PDO::FETCH_ASSOC);

        $districtStats = $pdo->query("SELECT d.`id`, d.`name`, s.`name` AS `state_name`,
            (SELECT COUNT(*) FROM `cities` c WHERE c.`district_id` = d.`id`) AS `cities_count`,
            (SELECT COUNT(*) FROM `properties` p WHERE (p.`district_id` = d.`id` OR LOWER(p.`city`) = LOWER(d.`name`)) AND p.`deleted_at` IS NULL) AS `ads_count`
            FROM `districts` d LEFT JOIN `states` s ON s.`id` = d.`state_id` ORDER BY `ads_count` DESC, d.`name` ASC LIMIT 60")->fetchAll(PDO::FETCH_ASSOC);

        sendResponse(['success' => true, 'states' => $stateStats, 'districts' => $districtStats]);
    }

    $level = strtolower(trim((string)($_GET['level'] ?? 'states')));
    $parentId = isset($_GET['parent_id']) && $_GET['parent_id'] !== '' ? (int)$_GET['parent_id'] : null;
    $search = trim((string)($_GET['search'] ?? ''));

    $countries = $pdo->query("SELECT * FROM `countries` ORDER BY `name` ASC")->fetchAll(PDO::FETCH_ASSOC);
    $states = $pdo->query("SELECT s.*, (SELECT COUNT(*) FROM `districts` d WHERE d.`state_id` = s.`id`) AS `child_count` FROM `states` s ORDER BY s.`name` ASC")->fetchAll(PDO::FETCH_ASSOC);

    $rows = [];
    if ($level === 'countries') {
        $rows = $countries;
    } elseif ($level === 'states') {
        $rows = $states;
    } elseif ($level === 'districts') {
        $sql = "SELECT d.*, s.`name` AS `parent_name`, (SELECT COUNT(*) FROM `cities` c WHERE c.`district_id` = d.`id`) AS `child_count` FROM `districts` d LEFT JOIN `states` s ON s.`id` = d.`state_id`";
        $conds = [];
        $params = [];
        if ($parentId) { $conds[] = "d.`state_id` = ?"; $params[] = $parentId; }
        if ($search !== '') { $conds[] = "d.`name` LIKE ?"; $params[] = "%{$search}%"; }
        if ($conds) $sql .= ' WHERE ' . implode(' AND ', $conds);
        $sql .= ' ORDER BY s.`name` ASC, d.`name` ASC LIMIT 200';
        $st = $pdo->prepare($sql);
        $st->execute($params);
        $rows = $st->fetchAll(PDO::FETCH_ASSOC);
    } elseif ($level === 'cities') {
        $sql = "SELECT c.*, d.`name` AS `parent_name`, s.`name` AS `state_name`, (SELECT COUNT(*) FROM `localities` l WHERE l.`city_id` = c.`id`) AS `child_count` FROM `cities` c LEFT JOIN `districts` d ON d.`id` = c.`district_id` LEFT JOIN `states` s ON s.`id` = d.`state_id`";
        $conds = [];
        $params = [];
        if ($parentId) { $conds[] = "c.`district_id` = ?"; $params[] = $parentId; }
        if ($search !== '') { $conds[] = "c.`name` LIKE ?"; $params[] = "%{$search}%"; }
        if ($conds) $sql .= ' WHERE ' . implode(' AND ', $conds);
        $sql .= ' ORDER BY c.`name` ASC LIMIT 200';
        $st = $pdo->prepare($sql);
        $st->execute($params);
        $rows = $st->fetchAll(PDO::FETCH_ASSOC);
    } elseif ($level === 'localities') {
        $sql = "SELECT l.*, c.`name` AS `parent_name`, d.`name` AS `district_name` FROM `localities` l LEFT JOIN `cities` c ON c.`id` = l.`city_id` LEFT JOIN `districts` d ON d.`id` = c.`district_id`";
        $conds = [];
        $params = [];
        if ($parentId) { $conds[] = "l.`city_id` = ?"; $params[] = $parentId; }
        if ($search !== '') { $conds[] = "(l.`name` LIKE ? OR l.`postal_code` LIKE ?)"; $params[] = "%{$search}%"; $params[] = "%{$search}%"; }
        if ($conds) $sql .= ' WHERE ' . implode(' AND ', $conds);
        $sql .= ' ORDER BY l.`name` ASC LIMIT 200';
        $st = $pdo->prepare($sql);
        $st->execute($params);
        $rows = $st->fetchAll(PDO::FETCH_ASSOC);
    }

    sendResponse([
        'success' => true,
        'level' => $level,
        'countries' => $countries,
        'states' => $states,
        'items' => $rows
    ]);
} elseif ($method === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
    if (empty($action) && !empty($input['action'])) {
        $action = (string)$input['action'];
    }

    if ($action === 'import') {
        $staff = requirePermission($pdo, 'locations', 'create');
        $level = strtolower(trim((string)($input['level'] ?? 'districts')));
        $parentId = (int)($input['parent_id'] ?? 0);
        $lines = preg_split('/\r?\n/', trim((string)($input['lines'] ?? '')));
        $added = 0;

        foreach ($lines as $ln) {
            $ln = trim($ln);
            if ($ln === '') continue;
            $parts = array_map('trim', explode(',', $ln));
            $name = $parts[0] ?? '';
            $extra = $parts[1] ?? '';
            if ($name === '') continue;

            try {
                if ($level === 'districts' && $parentId > 0) {
                    $pdo->prepare("INSERT IGNORE INTO `districts` (`state_id`, `name`, `is_active`) VALUES (?, ?, 1)")->execute([$parentId, $name]);
                    $added++;
                } elseif ($level === 'cities' && $parentId > 0) {
                    $pdo->prepare("INSERT IGNORE INTO `cities` (`district_id`, `name`, `is_active`) VALUES (?, ?, 1)")->execute([$parentId, $name]);
                    $added++;
                } elseif ($level === 'localities' && $parentId > 0) {
                    $pdo->prepare("INSERT IGNORE INTO `localities` (`city_id`, `name`, `postal_code`, `is_active`) VALUES (?, ?, ?, 1)")->execute([$parentId, $name, $extra ?: null]);
                    $added++;
                }
            } catch (Exception $e) {}
        }

        logAudit($pdo, $staff, 'import_locations', 'locations', $level, (string)$parentId, null, ['imported' => $added]);
        sendResponse(['success' => true, 'message' => "Imported {$added} {$level} (duplicates skipped)."]);
    }

    $level = strtolower(trim((string)($input['level'] ?? 'districts')));
    $id = !empty($input['id']) ? (int)$input['id'] : 0;

    if ($action === 'toggle') {
        $staff = requirePermission($pdo, 'locations', 'edit');
        $tableMap = ['countries' => 'countries', 'states' => 'states', 'districts' => 'districts', 'cities' => 'cities', 'localities' => 'localities'];
        $tbl = $tableMap[$level] ?? '';
        if (!$tbl || !$id) sendResponse(['success' => false, 'message' => 'Invalid location target'], 400);
        $active = !empty($input['is_active']) ? 1 : 0;
        $pdo->prepare("UPDATE `{$tbl}` SET `is_active` = ? WHERE `id` = ?")->execute([$active, $id]);
        logAudit($pdo, $staff, 'toggle_location', 'locations', $level, (string)$id, null, ['is_active' => $active]);
        sendResponse(['success' => true, 'message' => 'Location availability updated.']);
    }

    if ($action === 'save') {
        $staff = requirePermission($pdo, 'locations', $id > 0 ? 'edit' : 'create');
        $name = trim((string)($input['name'] ?? ''));
        $parentId = (int)($input['parent_id'] ?? 0);
        if ($name === '') sendResponse(['success' => false, 'message' => 'Location name is required.'], 400);

        if ($level === 'states') {
            $code = strtoupper(trim((string)($input['code'] ?? substr($name, 0, 2))));
            $cId = $parentId > 0 ? $parentId : 1;
            if ($id > 0) {
                $pdo->prepare("UPDATE `states` SET `name` = ?, `code` = ? WHERE `id` = ?")->execute([$name, $code, $id]);
            } else {
                $pdo->prepare("INSERT INTO `states` (`country_id`, `name`, `code`, `is_active`) VALUES (?, ?, ?, 1)")->execute([$cId, $name, $code]);
            }
        } elseif ($level === 'districts') {
            if ($id > 0) {
                $pdo->prepare("UPDATE `districts` SET `name` = ? WHERE `id` = ?")->execute([$name, $id]);
            } else {
                if ($parentId <= 0) sendResponse(['success' => false, 'message' => 'Select a State first.'], 400);
                $pdo->prepare("INSERT INTO `districts` (`state_id`, `name`, `is_active`) VALUES (?, ?, 1)")->execute([$parentId, $name]);
            }
        } elseif ($level === 'cities') {
            if ($id > 0) {
                $pdo->prepare("UPDATE `cities` SET `name` = ? WHERE `id` = ?")->execute([$name, $id]);
            } else {
                if ($parentId <= 0) sendResponse(['success' => false, 'message' => 'Select a District first.'], 400);
                $pdo->prepare("INSERT INTO `cities` (`district_id`, `name`, `is_active`) VALUES (?, ?, 1)")->execute([$parentId, $name]);
            }
        } elseif ($level === 'localities') {
            $pin = trim((string)($input['postal_code'] ?? ''));
            if ($id > 0) {
                $pdo->prepare("UPDATE `localities` SET `name` = ?, `postal_code` = ? WHERE `id` = ?")->execute([$name, $pin ?: null, $id]);
            } else {
                if ($parentId <= 0) sendResponse(['success' => false, 'message' => 'Select a City first.'], 400);
                $pdo->prepare("INSERT INTO `localities` (`city_id`, `name`, `postal_code`, `is_active`) VALUES (?, ?, ?, 1)")->execute([$parentId, $name, $pin ?: null]);
            }
        } else {
            sendResponse(['success' => false, 'message' => 'Unsupported level'], 400);
        }

        logAudit($pdo, $staff, $id > 0 ? 'edit_location' : 'create_location', 'locations', $level, (string)$id, null, $input);
        sendResponse(['success' => true, 'message' => 'Location saved cleanly.']);
    }

    sendResponse(['success' => false, 'message' => 'Unsupported action'], 400);
} else {
    sendResponse(['success' => false, 'message' => 'Method not allowed'], 405);
}
