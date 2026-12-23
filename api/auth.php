<?php
/**
 * MithraAds.com - Enterprise Staff Authentication, Sessions & 2FA API
 * Backward-compatible with existing admin3 / AdsAdmin.apk login.
 */

require_once __DIR__ . '/core/rbac.php';

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$action = $_GET['action'] ?? '';
$pdo = getDbConnection();
if ($pdo) {
    ensurePhase1Schema($pdo);
}

if ($method === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
    if (empty($action) && !empty($input['action'])) {
        $action = (string)$input['action'];
    }

    // 1. Logout / Revoke current session
    if ($action === 'logout') {
        if ($pdo) {
            $token = getBearerToken();
            if ($token) {
                $hash = hash('sha256', $token);
                $staff = authenticateAdminRequest($pdo, false);
                $pdo->prepare("UPDATE `admin_sessions` SET `revoked_at` = ? WHERE `token_hash` = ?")
                    ->execute([gmdate('Y-m-d H:i:s'), $hash]);
                if ($staff) {
                    logAudit($pdo, $staff, 'logout', 'auth', 'session', $staff['session_id'] ?? null);
                }
            }
        }
        sendResponse(['success' => true, 'message' => 'Signed out successfully.']);
    }

    // 2. Revoke a specific session (Super Admin / Security)
    if ($action === 'revoke_session') {
        $staff = requirePermission($pdo, 'system_settings', 'manage_settings');
        $sessionId = trim((string)($input['session_id'] ?? ''));
        if ($sessionId === '') {
            sendResponse(['success' => false, 'message' => 'session_id is required'], 400);
        }
        $pdo->prepare("UPDATE `admin_sessions` SET `revoked_at` = ? WHERE `id` = ?")
            ->execute([gmdate('Y-m-d H:i:s'), $sessionId]);
        logAudit($pdo, $staff, 'revoke_session', 'security', 'admin_session', $sessionId);
        sendResponse(['success' => true, 'message' => 'Session revoked successfully.']);
    }

    // 3. Setup / Verify / Toggle 2FA for self or Super Admin target
    if ($action === 'setup_2fa') {
        $staff = authenticateAdminRequest($pdo, true);
        $secret = generateTotpSecret(16);
        $pdo->prepare("UPDATE `staff` SET `two_factor_secret` = ? WHERE `id` = ?")
            ->execute([$secret, $staff['id']]);
        $issuer = rawurlencode('MithraAds Admin');
        $acct = rawurlencode($staff['username']);
        $otpauth = "otpauth://totp/{$issuer}:{$acct}?secret={$secret}&issuer={$issuer}";
        sendResponse([
            'success' => true,
            'secret' => $secret,
            'otpauth_url' => $otpauth
        ]);
    }

    if ($action === 'enable_2fa') {
        $staff = authenticateAdminRequest($pdo, true);
        $code = trim((string)($input['code'] ?? ''));
        $enable = !isset($input['enable']) || (bool)$input['enable'];
        $rowStmt = $pdo->prepare("SELECT `two_factor_secret` FROM `staff` WHERE `id` = ?");
        $rowStmt->execute([$staff['id']]);
        $secret = (string)($rowStmt->fetchColumn() ?: '');

        if ($enable) {
            if ($secret === '' || !verifyTotpCode($secret, $code)) {
                sendResponse(['success' => false, 'message' => 'Invalid 6-digit authenticator code.'], 400);
            }
            $pdo->prepare("UPDATE `staff` SET `two_factor_enabled` = 1 WHERE `id` = ?")->execute([$staff['id']]);
            logAudit($pdo, $staff, 'enable_2fa', 'security', 'staff', $staff['id']);
            sendResponse(['success' => true, 'message' => 'Two-Factor Authentication enabled.']);
        } else {
            $pdo->prepare("UPDATE `staff` SET `two_factor_enabled` = 0 WHERE `id` = ?")->execute([$staff['id']]);
            logAudit($pdo, $staff, 'disable_2fa', 'security', 'staff', $staff['id']);
            sendResponse(['success' => true, 'message' => 'Two-Factor Authentication disabled.']);
        }
    }

    // 4. Primary Login (supports username / email / staff_code + optional 2FA step)
    $username = trim((string)($input['username'] ?? ''));
    $password = trim((string)($input['password'] ?? ''));
    $totpCode = trim((string)($input['totp_code'] ?? $input['otp_code'] ?? ''));

    if ($username === '' || $password === '') {
        sendResponse([
            'success' => false,
            'message' => 'Username and password are required.'
        ], 400);
    }

    $ip = getClientIp();
    if ($pdo) {
        $rateErr = checkLoginRateLimit($pdo, $ip, $username);
        if ($rateErr !== null) {
            recordLoginAttempt($pdo, null, $username, 'blocked', 'rate_limit_exceeded');
            sendResponse(['success' => false, 'message' => $rateErr], 429);
        }

        $stmt = $pdo->prepare("SELECT * FROM `staff` WHERE (`username` = ? OR `email` = ? OR `staff_code` = ?) LIMIT 1");
        $stmt->execute([$username, $username, $username]);
        $staffRow = $stmt->fetch(PDO::FETCH_ASSOC);

        // Seamless env-synced fallback migration if SUPER_ADMIN_USER changed in .env
        if (!$staffRow && $username === SUPER_ADMIN_USER && $password === SUPER_ADMIN_PASS) {
            seedDefaultSuperAdminStaff($pdo);
            $stmt->execute([$username, $username, $username]);
            $staffRow = $stmt->fetch(PDO::FETCH_ASSOC);
        }

        $passwordValid = false;
        if ($staffRow) {
            $passwordValid = password_verify($password, (string)$staffRow['password_hash']);
            // Allow backward-compatible env match for super admin account and upgrade hash
            if (!$passwordValid && $staffRow['username'] === SUPER_ADMIN_USER && $password === SUPER_ADMIN_PASS) {
                $passwordValid = true;
                $pdo->prepare("UPDATE `staff` SET `password_hash` = ? WHERE `id` = ?")
                    ->execute([password_hash($password, PASSWORD_BCRYPT), $staffRow['id']]);
            }
        }

        if (!$staffRow || !$passwordValid) {
            recordLoginAttempt($pdo, $staffRow['id'] ?? null, $username, 'failed', 'invalid_credentials');
            sendResponse(['success' => false, 'message' => 'Invalid username or password.'], 401);
        }

        if (strtolower((string)$staffRow['status']) !== 'active') {
            recordLoginAttempt($pdo, $staffRow['id'], $username, 'failed', 'account_' . $staffRow['status']);
            sendResponse(['success' => false, 'message' => 'Staff account is ' . $staffRow['status'] . '. Contact Super Admin.'], 403);
        }

        // Check 2FA if enabled on this privileged account
        if ((int)($staffRow['two_factor_enabled'] ?? 0) === 1 && !empty($staffRow['two_factor_secret'])) {
            if ($totpCode === '') {
                sendResponse([
                    'success' => true,
                    'requires_2fa' => true,
                    'message' => 'Two-Factor Authentication code required.'
                ], 200);
            }
            if (!verifyTotpCode((string)$staffRow['two_factor_secret'], $totpCode)) {
                recordLoginAttempt($pdo, $staffRow['id'], $username, 'failed', 'invalid_2fa_code');
                sendResponse(['success' => false, 'message' => 'Invalid 6-digit 2FA verification code.'], 401);
            }
        }

        $token = 'tk_admin_' . bin2hex(random_bytes(24));
        $tokenHash = hash('sha256', $token);
        $sessId = 'sess_' . bin2hex(random_bytes(10));
        $nowUtc = gmdate('Y-m-d H:i:s');
        $expUtc = gmdate('Y-m-d H:i:s', time() + 86400);

        $pdo->prepare("INSERT INTO `admin_sessions` (`id`, `staff_id`, `token_hash`, `ip_address`, `device_info`, `expires_at`, `last_seen_at`, `created_at`) VALUES (?, ?, ?, ?, ?, ?, ?, ?)")
            ->execute([$sessId, $staffRow['id'], $tokenHash, $ip, substr($_SERVER['HTTP_USER_AGENT'] ?? 'Browser', 0, 250), $expUtc, $nowUtc, $nowUtc]);

        $pdo->prepare("UPDATE `staff` SET `last_login_at` = ? WHERE `id` = ?")->execute([$nowUtc, $staffRow['id']]);
        recordLoginAttempt($pdo, $staffRow['id'], $staffRow['username'], 'success', null);

        $rbac = getStaffEffectivePermissions($pdo, $staffRow['id']);
        $userObj = [
            'id' => $staffRow['id'],
            'username' => $staffRow['username'],
            'staff_code' => $staffRow['staff_code'],
            'role' => $rbac['roles'][0]['role_name'] ?? 'Super Admin',
            'role_key' => $rbac['roles'][0]['role_key'] ?? 'super_admin',
            'roles' => $rbac['roles'],
            'is_super_admin' => $rbac['is_super_admin'],
            'name' => $staffRow['full_name'],
            'email' => $staffRow['email'],
            'two_factor_enabled' => (int)($staffRow['two_factor_enabled'] ?? 0) === 1,
            'avatar' => 'admin_avatar',
            'permissions' => $rbac['permissions'],
            'permission_map' => $rbac['permission_map']
        ];

        logAudit($pdo, ['id' => $staffRow['id'], 'full_name' => $staffRow['full_name']], 'login', 'auth', 'admin_session', $sessId);

        sendResponse([
            'success' => true,
            'message' => 'Login successful! Welcome back, ' . $staffRow['full_name'],
            'token' => $token,
            'user' => $userObj
        ], 200);
    }

    // Fallback when DB offline
    if ($username === SUPER_ADMIN_USER && $password === SUPER_ADMIN_PASS) {
        sendResponse([
            'success' => true,
            'message' => 'Super Admin signed in (fallback mode).',
            'token' => 'tk_admin_' . bin2hex(random_bytes(16)) . '_' . time(),
            'user' => [
                'id' => 'staff_super_1',
                'username' => SUPER_ADMIN_USER,
                'role' => 'Super Admin',
                'role_key' => 'super_admin',
                'is_super_admin' => true,
                'name' => 'MithraAds Super Admin',
                'permissions' => ['all'],
            ]
        ], 200);
    }

    sendResponse(['success' => false, 'message' => 'Invalid username or password.'], 401);
} elseif ($method === 'GET') {
    if (!$pdo) {
        sendResponse(['success' => true, 'authenticated' => false, 'message' => 'DB offline']);
    }

    if ($action === 'sessions') {
        $staff = requirePermission($pdo, 'system_settings', 'manage_settings');
        $stmt = $pdo->query("SELECT sess.`id`, sess.`staff_id`, s.`username`, s.`full_name`, sess.`ip_address`, sess.`device_info`, sess.`last_seen_at`, sess.`expires_at`, sess.`created_at`, sess.`revoked_at` FROM `admin_sessions` sess LEFT JOIN `staff` s ON s.`id` = sess.`staff_id` ORDER BY sess.`created_at` DESC LIMIT 100");
        sendResponse(['success' => true, 'sessions' => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
    }

    $staff = authenticateAdminRequest($pdo, false);
    if ($staff) {
        sendResponse([
            'success' => true,
            'authenticated' => true,
            'user' => [
                'id' => $staff['id'],
                'username' => $staff['username'],
                'staff_code' => $staff['staff_code'] ?? '',
                'role' => $staff['role'],
                'role_key' => $staff['role_key'],
                'roles' => $staff['roles'],
                'is_super_admin' => $staff['is_super_admin'],
                'name' => $staff['full_name'],
                'email' => $staff['email'] ?? '',
                'two_factor_enabled' => (int)($staff['two_factor_enabled'] ?? 0) === 1,
                'permissions' => $staff['permissions'],
                'permission_map' => $staff['permission_map']
            ]
        ], 200);
    }

    sendResponse(['success' => true, 'authenticated' => false, 'message' => 'Not authenticated'], 200);
} else {
    sendResponse(['success' => false, 'message' => 'Method not allowed'], 405);
}
