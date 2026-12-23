<?php
/**
 * MithraAds.com - Immutable Audit Logs, Staff Activity & Login History API (Section 2O)
 * Strict rule: Audit logs have NO update or delete API.
 */

require_once __DIR__ . '/core/rbac.php';

$pdo = getDbConnection();
if (!$pdo) {
    sendResponse(['success' => false, 'message' => 'Database connection required'], 503);
}

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
if ($method !== 'GET') {
    sendResponse(['success' => false, 'message' => 'Audit logs are immutable (read-only).'], 405);
}

$staff = requirePermission($pdo, 'audit_logs', 'view');
$type = strtolower(trim((string)($_GET['type'] ?? 'admin_activity')));
$search = trim((string)($_GET['search'] ?? ''));
$module = trim((string)($_GET['module'] ?? ''));
$exportCsv = !empty($_GET['export']) && $_GET['export'] === 'csv';
$limit = min(500, max(20, (int)($_GET['limit'] ?? 150)));

if ($exportCsv) {
    $staff = requirePermission($pdo, 'audit_logs', 'export');
}

$rows = [];
if ($type === 'login_history') {
    $where = [];
    $params = [];
    if ($search !== '') {
        $where[] = "(`username` LIKE ? OR `ip_address` LIKE ? OR `failure_reason` LIKE ?)";
        $q = "%{$search}%";
        array_push($params, $q, $q, $q);
    }
    $wSql = $where ? ('WHERE ' . implode(' AND ', $where)) : '';
    $st = $pdo->prepare("SELECT * FROM `login_history` {$wSql} ORDER BY `logged_at` DESC LIMIT {$limit}");
    $st->execute($params);
    $rows = $st->fetchAll(PDO::FETCH_ASSOC);
} else {
    $where = [];
    $params = [];

    if ($type === 'staff_activity') {
        $where[] = "`actor_id` != 'staff_super_1'";
    } elseif ($type === 'permission_changes') {
        $where[] = "(`module` IN ('permissions', 'staff') OR `action` LIKE '%permission%' OR `action` LIKE '%role%')";
    } elseif ($type === 'data_modifications') {
        $where[] = "(`old_values_json` IS NOT NULL OR `new_values_json` IS NOT NULL)";
    } elseif ($type === 'security_events') {
        $where[] = "(`module` IN ('security', 'auth') OR `action` IN ('permission_denied', 'revoke_session', 'reset_staff_password', 'enable_2fa', 'disable_2fa'))";
    }

    if ($module !== '' && $module !== 'all') {
        $where[] = "`module` = ?";
        $params[] = $module;
    }
    if ($search !== '') {
        $where[] = "(`actor_name` LIKE ? OR `action` LIKE ? OR `module` LIKE ? OR `record_id` LIKE ? OR `ip_address` LIKE ?)";
        $q = "%{$search}%";
        array_push($params, $q, $q, $q, $q, $q);
    }

    $wSql = $where ? ('WHERE ' . implode(' AND ', $where)) : '';
    $st = $pdo->prepare("SELECT * FROM `audit_logs` {$wSql} ORDER BY `created_at` DESC LIMIT {$limit}");
    $st->execute($params);
    $rows = $st->fetchAll(PDO::FETCH_ASSOC);
}

if ($exportCsv) {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="mithraads_' . $type . '_' . gmdate('Ymd_His') . '.csv"');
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
    'logs' => $rows
]);
