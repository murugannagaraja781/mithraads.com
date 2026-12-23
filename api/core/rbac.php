<?php
/**
 * MithraAds.com - RBAC, Session Auth, 2FA, Rate Limiting & Immutable Audit Logging
 */

require_once __DIR__ . '/db_schema.php';

function getClientIp(): string {
    foreach (['HTTP_CF_CONNECTING_IP', 'HTTP_X_FORWARDED_FOR', 'REMOTE_ADDR'] as $k) {
        if (!empty($_SERVER[$k])) {
            $parts = explode(',', $_SERVER[$k]);
            return trim($parts[0]);
        }
    }
    return '0.0.0.0';
}

function getBearerToken(): ?string {
    $headers = function_exists('getallheaders') ? getallheaders() : [];
    $auth = $headers['Authorization'] ?? $headers['authorization'] ?? ($_SERVER['HTTP_AUTHORIZATION'] ?? '');
    if (preg_match('/Bearer\s+(.+)/i', trim($auth), $m)) {
        return trim($m[1]);
    }
    return $_GET['token'] ?? null;
}

function checkLoginRateLimit(PDO $pdo, string $ip, string $username): ?string {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM `login_history` WHERE (`ip_address` = ? OR `username` = ?) AND `login_status` = 'failed' AND `logged_at` >= DATE_SUB(UTC_TIMESTAMP(), INTERVAL 15 MINUTE)");
    $stmt->execute([$ip, $username]);
    $fails = (int)$stmt->fetchColumn();
    if ($fails >= 8) {
        return 'Too many failed login attempts. Please wait 15 minutes before retrying.';
    }
    return null;
}

function recordLoginAttempt(PDO $pdo, ?string $userId, string $username, string $status, ?string $reason = null): void {
    try {
        $stmt = $pdo->prepare("INSERT INTO `login_history` (`user_id`, `username`, `ip_address`, `device_info`, `login_status`, `failure_reason`, `logged_at`) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $userId,
            $username,
            getClientIp(),
            substr($_SERVER['HTTP_USER_AGENT'] ?? 'Unknown', 0, 250),
            $status,
            $reason,
            gmdate('Y-m-d H:i:s'),
        ]);
    } catch (Exception $e) {}
}

function getStaffEffectivePermissions(PDO $pdo, string $staffId): array {
    $rolesStmt = $pdo->prepare("SELECT r.`id`, r.`role_key`, r.`role_name` FROM `roles` r INNER JOIN `staff_roles` sr ON sr.`role_id` = r.`id` WHERE sr.`staff_id` = ?");
    $rolesStmt->execute([$staffId]);
    $roles = $rolesStmt->fetchAll(PDO::FETCH_ASSOC);

    $isSuperAdmin = false;
    $roleIds = [];
    foreach ($roles as $r) {
        $roleIds[] = $r['id'];
        if ($r['role_key'] === 'super_admin' || $r['id'] === 'role_super_admin') {
            $isSuperAdmin = true;
        }
    }

    $permMap = [];
    if ($isSuperAdmin) {
        $allPerms = $pdo->query("SELECT `id` FROM `permissions`")->fetchAll(PDO::FETCH_COLUMN);
        foreach ($allPerms as $pid) $permMap[$pid] = true;
        return ['roles' => $roles, 'is_super_admin' => true, 'permissions' => array_keys($permMap), 'permission_map' => $permMap];
    }

    if (!empty($roleIds)) {
        $in = implode(',', array_fill(0, count($roleIds), '?'));
        $rpStmt = $pdo->prepare("SELECT DISTINCT `permission_id` FROM `role_permissions` WHERE `role_id` IN ({$in})");
        $rpStmt->execute($roleIds);
        foreach ($rpStmt->fetchAll(PDO::FETCH_COLUMN) as $pid) {
            $permMap[$pid] = true;
        }
    }

    $ovStmt = $pdo->prepare("SELECT `permission_id`, `allowed` FROM `staff_permission_overrides` WHERE `staff_id` = ? AND (`expires_at` IS NULL OR `expires_at` > UTC_TIMESTAMP())");
    $ovStmt->execute([$staffId]);
    foreach ($ovStmt->fetchAll(PDO::FETCH_ASSOC) as $ov) {
        if ((int)$ov['allowed'] === 1) {
            $permMap[$ov['permission_id']] = true;
        } else {
            unset($permMap[$ov['permission_id']]);
        }
    }

    return ['roles' => $roles, 'is_super_admin' => false, 'permissions' => array_keys($permMap), 'permission_map' => $permMap];
}

function authenticateAdminRequest(?PDO $pdo = null, bool $required = true): ?array {
    $pdo = $pdo ?: getDbConnection();
    if (!$pdo) {
        if ($required) sendResponse(['success' => false, 'message' => 'Database connection required for admin authorization'], 503);
        return null;
    }

    ensurePhase1Schema($pdo);
    $token = getBearerToken();
    if (!$token) {
        if ($required) sendResponse(['success' => false, 'message' => 'Authentication required (missing Bearer token)'], 401);
        return null;
    }

    $hash = hash('sha256', $token);
    $stmt = $pdo->prepare("SELECT s.*, sess.`id` AS `session_id`, sess.`expires_at` FROM `admin_sessions` sess INNER JOIN `staff` s ON s.`id` = sess.`staff_id` WHERE sess.`token_hash` = ? AND sess.`revoked_at` IS NULL AND sess.`expires_at` > UTC_TIMESTAMP() AND s.`status` = 'active' LIMIT 1");
    $stmt->execute([$hash]);
    $staff = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$staff) {
        if ($required) sendResponse(['success' => false, 'message' => 'Invalid or expired admin session. Please sign in again.'], 401);
        return null;
    }

    try {
        $pdo->prepare("UPDATE `admin_sessions` SET `last_seen_at` = ? WHERE `id` = ?")->execute([gmdate('Y-m-d H:i:s'), $staff['session_id']]);
    } catch (Exception $e) {}

    $rbac = getStaffEffectivePermissions($pdo, $staff['id']);
    unset($staff['password_hash'], $staff['two_factor_secret']);
    $staff['roles'] = $rbac['roles'];
    $staff['role'] = $rbac['roles'][0]['role_name'] ?? 'Staff';
    $staff['role_key'] = $rbac['roles'][0]['role_key'] ?? 'staff';
    $staff['is_super_admin'] = $rbac['is_super_admin'];
    $staff['permissions'] = $rbac['permissions'];
    $staff['permission_map'] = $rbac['permission_map'];
    return $staff;
}

function hasPermission(array $staff, string $module, string $action): bool {
    if (!empty($staff['is_super_admin'])) return true;
    return !empty($staff['permission_map']["{$module}.{$action}"]);
}

function requirePermission(PDO $pdo, string $module, string $action): array {
    $staff = authenticateAdminRequest($pdo, true);
    if (!hasPermission($staff, $module, $action)) {
        logAudit($pdo, $staff, 'permission_denied', $module, 'endpoint', "{$module}.{$action}", null, ['required' => "{$module}.{$action}"]);
        sendResponse([
            'success' => false,
            'message' => "Access denied: missing permission {$module}.{$action}"
        ], 403);
    }
    return $staff;
}

function logAudit(?PDO $pdo, ?array $actor, string $action, string $module, ?string $recordType = null, ?string $recordId = null, $oldValues = null, $newValues = null): void {
    if (!$pdo) return;
    try {
        $stmt = $pdo->prepare("INSERT INTO `audit_logs` (`actor_id`, `actor_name`, `action`, `module`, `record_type`, `record_id`, `old_values_json`, `new_values_json`, `ip_address`, `device_info`, `created_at`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $actor['id'] ?? 'system',
            $actor['full_name'] ?? ($actor['username'] ?? 'System'),
            $action,
            $module,
            $recordType,
            $recordId,
            $oldValues !== null ? json_encode($oldValues, JSON_UNESCAPED_UNICODE) : null,
            $newValues !== null ? json_encode($newValues, JSON_UNESCAPED_UNICODE) : null,
            getClientIp(),
            substr($_SERVER['HTTP_USER_AGENT'] ?? 'API', 0, 250),
            gmdate('Y-m-d H:i:s'),
        ]);
    } catch (Exception $e) {
        error_log('Audit log write failed: ' . $e->getMessage());
    }
}

// Minimal RFC 6238 TOTP generator/verifier (zero external dependencies)
function generateTotpSecret(int $length = 16): string {
    $alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
    $out = '';
    for ($i = 0; $i < $length; $i++) {
        $out .= $alphabet[random_int(0, 31)];
    }
    return $out;
}

function base32DecodeCustom(string $input): string {
    $alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
    $input = strtoupper(preg_replace('/[^A-Z2-7]/', '', $input));
    $bits = '';
    for ($i = 0; $i < strlen($input); $i++) {
        $pos = strpos($alphabet, $input[$i]);
        if ($pos === false) continue;
        $bits .= str_pad(decbin($pos), 5, '0', STR_PAD_LEFT);
    }
    $bytes = '';
    foreach (str_split($bits, 8) as $chunk) {
        if (strlen($chunk) === 8) $bytes .= chr(bindec($chunk));
    }
    return $bytes;
}

function verifyTotpCode(string $secret, string $code, int $window = 1): bool {
    $code = preg_replace('/[^0-9]/', '', $code);
    if (strlen($code) !== 6) return false;
    $key = base32DecodeCustom($secret);
    if ($key === '') return false;
    $timeSlice = (int)floor(time() / 30);
    for ($i = -$window; $i <= $window; $i++) {
        $counter = pack('N*', 0) . pack('N*', $timeSlice + $i);
        $hash = hash_hmac('sha1', $counter, $key, true);
        $offset = ord(substr($hash, -1)) & 0x0F;
        $val = (
            ((ord($hash[$offset]) & 0x7F) << 24) |
            ((ord($hash[$offset + 1]) & 0xFF) << 16) |
            ((ord($hash[$offset + 2]) & 0xFF) << 8) |
            (ord($hash[$offset + 3]) & 0xFF)
        ) % 1000000;
        if (hash_equals(str_pad((string)$val, 6, '0', STR_PAD_LEFT), $code)) {
            return true;
        }
    }
    return false;
}
