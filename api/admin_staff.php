<?php
/**
 * MithraAds.com - Staff Management, RBAC Roles, Permissions Matrix, Tasks & Performance API (Section 2G, 7, 8)
 * Security rules enforced strictly on backend:
 *  - Non-Super-Admin cannot create/modify/assign Super Admin.
 *  - Staff cannot modify their own roles or permissions.
 */

require_once __DIR__ . '/core/rbac.php';

$pdo = getDbConnection();
if (!$pdo) {
    sendResponse(['success' => false, 'message' => 'Database connection required'], 503);
}

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$action = $_GET['action'] ?? '';

if ($method === 'GET') {
    $staff = requirePermission($pdo, 'staff', 'view');

    $staffList = $pdo->query("SELECT s.`id`, s.`username`, s.`full_name`, s.`email`, s.`phone`, s.`staff_code`, s.`department_id`, s.`designation_id`, s.`assigned_state_id`, s.`assigned_district_id`, s.`assigned_only_flag`, s.`status`, s.`two_factor_enabled`, s.`joining_date`, s.`last_login_at`, s.`created_at`, d.`name` AS `department_name`, dg.`name` AS `designation_name`, st.`name` AS `assigned_state_name`, dist.`name` AS `assigned_district_name`, r.`id` AS `role_id`, r.`role_key`, r.`role_name`
        FROM `staff` s
        LEFT JOIN `departments` d ON d.`id` = s.`department_id`
        LEFT JOIN `designations` dg ON dg.`id` = s.`designation_id`
        LEFT JOIN `states` st ON st.`id` = s.`assigned_state_id`
        LEFT JOIN `districts` dist ON dist.`id` = s.`assigned_district_id`
        LEFT JOIN `staff_roles` sr ON sr.`staff_id` = s.`id`
        LEFT JOIN `roles` r ON r.`id` = sr.`role_id`
        ORDER BY s.`created_at` ASC")->fetchAll(PDO::FETCH_ASSOC);

    $departments = $pdo->query("SELECT d.*, (SELECT COUNT(*) FROM `staff` s WHERE s.`department_id` = d.`id`) AS `staff_count` FROM `departments` d ORDER BY d.`name` ASC")->fetchAll(PDO::FETCH_ASSOC);
    $designations = $pdo->query("SELECT dg.*, (SELECT COUNT(*) FROM `staff` s WHERE s.`designation_id` = dg.`id`) AS `staff_count` FROM `designations` dg ORDER BY dg.`name` ASC")->fetchAll(PDO::FETCH_ASSOC);
    $roles = $pdo->query("SELECT r.*, (SELECT COUNT(*) FROM `staff_roles` sr WHERE sr.`role_id` = r.`id`) AS `members_count` FROM `roles` r ORDER BY r.`is_system_role` DESC, r.`role_name` ASC")->fetchAll(PDO::FETCH_ASSOC);
    $permissions = $pdo->query("SELECT * FROM `permissions` ORDER BY `module_name` ASC, `action_name` ASC")->fetchAll(PDO::FETCH_ASSOC);
    $rolePerms = $pdo->query("SELECT `role_id`, `permission_id` FROM `role_permissions`")->fetchAll(PDO::FETCH_ASSOC);

    $tasks = $pdo->query("SELECT t.*, s.`full_name` AS `assignee_name`, c.`full_name` AS `creator_name` FROM `staff_tasks` t LEFT JOIN `staff` s ON s.`id` = t.`assigned_to` LEFT JOIN `staff` c ON c.`id` = t.`created_by` ORDER BY FIELD(t.`status`, 'in_progress', 'pending', 'completed'), t.`created_at` DESC LIMIT 200")->fetchAll(PDO::FETCH_ASSOC);

    $performance = $pdo->query("SELECT s.`id`, s.`full_name`, s.`staff_code`, r.`role_name`,
        SUM(CASE WHEN l.`decision` = 'approved' THEN 1 ELSE 0 END) AS `approvals`,
        SUM(CASE WHEN l.`decision` = 'rejected' THEN 1 ELSE 0 END) AS `rejections`,
        (SELECT COUNT(*) FROM `staff_tasks` t WHERE t.`assigned_to` = s.`id` AND t.`status` = 'completed') AS `tasks_completed`,
        (SELECT COUNT(*) FROM `staff_tasks` t WHERE t.`assigned_to` = s.`id` AND t.`status` IN ('pending','in_progress')) AS `tasks_open`
        FROM `staff` s
        LEFT JOIN `staff_roles` sr ON sr.`staff_id` = s.`id`
        LEFT JOIN `roles` r ON r.`id` = sr.`role_id`
        LEFT JOIN `ad_moderation_logs` l ON l.`moderator_id` = s.`id`
        GROUP BY s.`id`, s.`full_name`, s.`staff_code`, r.`role_name`
        ORDER BY `approvals` DESC, s.`full_name` ASC")->fetchAll(PDO::FETCH_ASSOC);

    sendResponse([
        'success' => true,
        'staff' => $staffList,
        'departments' => $departments,
        'designations' => $designations,
        'roles' => $roles,
        'permissions' => $permissions,
        'role_permissions' => $rolePerms,
        'tasks' => $tasks,
        'performance' => $performance
    ]);
} elseif ($method === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
    if (empty($action) && !empty($input['action'])) {
        $action = (string)$input['action'];
    }

    // 1. Create or Update Staff
    if ($action === 'save_staff') {
        $targetId = trim((string)($input['id'] ?? ''));
        $isEdit = $targetId !== '';
        $actor = requirePermission($pdo, 'staff', $isEdit ? 'edit' : 'create');

        $roleId = trim((string)($input['role_id'] ?? 'role_moderator'));
        $targetIsSuper = false;
        if ($isEdit) {
            $tRole = $pdo->prepare("SELECT `role_id` FROM `staff_roles` WHERE `staff_id` = ?");
            $tRole->execute([$targetId]);
            $existingRoles = $tRole->fetchAll(PDO::FETCH_COLUMN);
            if (in_array('role_super_admin', $existingRoles, true)) $targetIsSuper = true;
        }

        // Security Rule: Only Super Admin can create/modify Super Admin
        if (($roleId === 'role_super_admin' || $targetIsSuper) && empty($actor['is_super_admin'])) {
            sendResponse(['success' => false, 'message' => 'Security rule: Only Super Admin can create or modify a Super Admin account.'], 403);
        }
        // Security Rule: Staff cannot modify their own role
        if ($isEdit && $targetId === $actor['id'] && isset($input['role_id']) && $roleId !== ($actor['roles'][0]['id'] ?? '')) {
            sendResponse(['success' => false, 'message' => 'Security rule: Staff cannot modify their own role or permissions.'], 403);
        }

        $username = trim((string)($input['username'] ?? ''));
        $fullName = trim((string)($input['full_name'] ?? ''));
        if ($username === '' || $fullName === '') {
            sendResponse(['success' => false, 'message' => 'Username and Full Name are required.'], 400);
        }

        if ($isEdit) {
            $pdo->prepare("UPDATE `staff` SET `username` = ?, `full_name` = ?, `email` = ?, `phone` = ?, `department_id` = ?, `designation_id` = ?, `assigned_state_id` = ?, `assigned_district_id` = ?, `status` = ?, `two_factor_enabled` = ? WHERE `id` = ?")
                ->execute([
                    $username,
                    $fullName,
                    trim((string)($input['email'] ?? '')) ?: null,
                    trim((string)($input['phone'] ?? '')) ?: null,
                    trim((string)($input['department_id'] ?? '')) ?: null,
                    trim((string)($input['designation_id'] ?? '')) ?: null,
                    !empty($input['assigned_state_id']) ? (int)$input['assigned_state_id'] : null,
                    !empty($input['assigned_district_id']) ? (int)$input['assigned_district_id'] : null,
                    trim((string)($input['status'] ?? 'active')),
                    !empty($input['two_factor_enabled']) ? 1 : 0,
                    $targetId
                ]);
            if (!empty($input['password'])) {
                $pdo->prepare("UPDATE `staff` SET `password_hash` = ? WHERE `id` = ?")
                    ->execute([password_hash((string)$input['password'], PASSWORD_BCRYPT), $targetId]);
            }
            if ($targetId !== $actor['id'] && $roleId !== '') {
                $pdo->prepare("DELETE FROM `staff_roles` WHERE `staff_id` = ?")->execute([$targetId]);
                $pdo->prepare("INSERT INTO `staff_roles` (`staff_id`, `role_id`) VALUES (?, ?)")->execute([$targetId, $roleId]);
            }
            logAudit($pdo, $actor, 'update_staff', 'staff', 'staff', $targetId, null, ['username' => $username, 'role_id' => $roleId]);
            sendResponse(['success' => true, 'message' => 'Staff account updated successfully.']);
        } else {
            $dupChk = $pdo->prepare("SELECT `id` FROM `staff` WHERE `username` = ? LIMIT 1");
            $dupChk->execute([$username]);
            if ($dupChk->fetchColumn()) {
                sendResponse(['success' => false, 'message' => "Staff username '{$username}' already exists."], 409);
            }
            $password = (string)($input['password'] ?? '');
            if (strlen($password) < 6) {
                sendResponse(['success' => false, 'message' => 'Password must be at least 6 characters.'], 400);
            }
            $newId = 'staff_' . bin2hex(random_bytes(5));
            $code = trim((string)($input['staff_code'] ?? ('MA-' . rand(1000, 9999))));
            $pdo->prepare("INSERT INTO `staff` (`id`, `username`, `password_hash`, `full_name`, `email`, `phone`, `staff_code`, `department_id`, `designation_id`, `assigned_state_id`, `assigned_district_id`, `status`, `two_factor_enabled`, `joining_date`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, CURDATE())")
                ->execute([
                    $newId,
                    $username,
                    password_hash($password, PASSWORD_BCRYPT),
                    $fullName,
                    trim((string)($input['email'] ?? '')) ?: null,
                    trim((string)($input['phone'] ?? '')) ?: null,
                    $code,
                    trim((string)($input['department_id'] ?? '')) ?: null,
                    trim((string)($input['designation_id'] ?? '')) ?: null,
                    !empty($input['assigned_state_id']) ? (int)$input['assigned_state_id'] : null,
                    !empty($input['assigned_district_id']) ? (int)$input['assigned_district_id'] : null,
                    trim((string)($input['status'] ?? 'active')),
                    !empty($input['two_factor_enabled']) ? 1 : 0,
                ]);
            $pdo->prepare("INSERT INTO `staff_roles` (`staff_id`, `role_id`) VALUES (?, ?)")->execute([$newId, $roleId]);
            logAudit($pdo, $actor, 'create_staff', 'staff', 'staff', $newId, null, ['username' => $username, 'role_id' => $roleId, 'staff_code' => $code]);
            sendResponse(['success' => true, 'message' => 'Staff account created successfully.', 'id' => $newId]);
        }
    }

    // 2. Reset Staff Password
    if ($action === 'reset_password') {
        $actor = requirePermission($pdo, 'staff', 'edit');
        $targetId = trim((string)($input['staff_id'] ?? ''));
        $newPass = (string)($input['password'] ?? '');
        if ($targetId === '' || strlen($newPass) < 6) {
            sendResponse(['success' => false, 'message' => 'Valid staff_id and password (min 6 chars) required.'], 400);
        }
        $tRole = $pdo->prepare("SELECT `role_id` FROM `staff_roles` WHERE `staff_id` = ?");
        $tRole->execute([$targetId]);
        if (in_array('role_super_admin', $tRole->fetchAll(PDO::FETCH_COLUMN), true) && empty($actor['is_super_admin'])) {
            sendResponse(['success' => false, 'message' => 'Only Super Admin can reset a Super Admin password.'], 403);
        }
        $pdo->prepare("UPDATE `staff` SET `password_hash` = ? WHERE `id` = ?")->execute([password_hash($newPass, PASSWORD_BCRYPT), $targetId]);
        $pdo->prepare("UPDATE `admin_sessions` SET `revoked_at` = ? WHERE `staff_id` = ? AND `revoked_at` IS NULL")->execute([gmdate('Y-m-d H:i:s'), $targetId]);
        logAudit($pdo, $actor, 'reset_staff_password', 'staff', 'staff', $targetId);
        sendResponse(['success' => true, 'message' => 'Password reset and active sessions invalidated.']);
    }

    if ($action === 'delete_staff') {
        $actor = requirePermission($pdo, 'staff', 'delete');
        $targetId = trim((string)($input['staff_id'] ?? ''));
        if ($targetId === '' || $targetId === $actor['id']) {
            sendResponse(['success' => false, 'message' => 'Invalid staff_id or cannot delete own account.'], 400);
        }
        $tRole = $pdo->prepare("SELECT `role_id` FROM `staff_roles` WHERE `staff_id` = ?");
        $tRole->execute([$targetId]);
        if (in_array('role_super_admin', $tRole->fetchAll(PDO::FETCH_COLUMN), true)) {
            sendResponse(['success' => false, 'message' => 'Security rule: Super Admin account cannot be deleted.'], 403);
        }
        $pdo->prepare("DELETE FROM `admin_sessions` WHERE `staff_id` = ?")->execute([$targetId]);
        $pdo->prepare("DELETE FROM `staff_roles` WHERE `staff_id` = ?")->execute([$targetId]);
        $pdo->prepare("DELETE FROM `staff` WHERE `id` = ?")->execute([$targetId]);
        logAudit($pdo, $actor, 'delete_staff', 'staff', 'staff', $targetId);
        sendResponse(['success' => true, 'message' => 'Staff account deleted.']);
    }

    // 3. Create Department or Designation
    if ($action === 'save_department' || $action === 'save_designation') {
        $actor = requirePermission($pdo, 'staff', 'create');
        $name = trim((string)($input['name'] ?? ''));
        $desc = trim((string)($input['description'] ?? ''));
        if ($name === '') sendResponse(['success' => false, 'message' => 'Name is required.'], 400);
        $table = $action === 'save_department' ? 'departments' : 'designations';
        $prefix = $action === 'save_department' ? 'dept_' : 'desig_';
        $id = $prefix . substr(md5($name . time()), 0, 8);
        $pdo->prepare("INSERT INTO `{$table}` (`id`, `name`, `description`) VALUES (?, ?, ?)")->execute([$id, $name, $desc]);
        logAudit($pdo, $actor, $action, 'staff', $table, $id, null, ['name' => $name]);
        sendResponse(['success' => true, 'message' => ucfirst(str_replace('save_', '', $action)) . ' created.']);
    }

    // 4. Create Role / Save Role Permissions Matrix (Requires permissions module!)
    if ($action === 'create_role') {
        $actor = requirePermission($pdo, 'permissions', 'create');
        $roleName = trim((string)($input['role_name'] ?? ''));
        $desc = trim((string)($input['description'] ?? ''));
        if ($roleName === '') sendResponse(['success' => false, 'message' => 'Role name is required.'], 400);
        $roleKey = strtolower(trim(preg_replace('/[^a-z0-9]+/i', '_', $roleName), '_'));
        $roleId = 'role_' . $roleKey . '_' . rand(10, 99);
        $pdo->prepare("INSERT INTO `roles` (`id`, `role_key`, `role_name`, `description`, `is_system_role`) VALUES (?, ?, ?, ?, 0)")
            ->execute([$roleId, $roleKey, $roleName, $desc]);
        logAudit($pdo, $actor, 'create_role', 'permissions', 'role', $roleId, null, ['role_name' => $roleName]);
        sendResponse(['success' => true, 'message' => "Custom role '{$roleName}' created.", 'role_id' => $roleId]);
    }

    if ($action === 'save_role_permissions') {
        $actor = requirePermission($pdo, 'permissions', 'manage_settings');
        $roleId = trim((string)($input['role_id'] ?? ''));
        $perms = is_array($input['permissions'] ?? null) ? $input['permissions'] : [];
        if ($roleId === '') sendResponse(['success' => false, 'message' => 'role_id is required'], 400);
        if ($roleId === 'role_super_admin') {
            sendResponse(['success' => false, 'message' => 'Super Admin role retains full access permanently.'], 400);
        }
        $pdo->prepare("DELETE FROM `role_permissions` WHERE `role_id` = ?")->execute([$roleId]);
        $ins = $pdo->prepare("INSERT IGNORE INTO `role_permissions` (`role_id`, `permission_id`) VALUES (?, ?)");
        foreach ($perms as $pid) {
            $ins->execute([$roleId, (string)$pid]);
        }
        logAudit($pdo, $actor, 'update_role_permissions', 'permissions', 'role', $roleId, null, ['permissions_count' => count($perms)]);
        sendResponse(['success' => true, 'message' => 'Role permissions matrix updated and enforced immediately.']);
    }

    // 5. Assign / Complete Staff Tasks
    if ($action === 'create_task') {
        $actor = requirePermission($pdo, 'staff', 'assign');
        $title = trim((string)($input['title'] ?? ''));
        $assignedTo = trim((string)($input['assigned_to'] ?? ''));
        if ($title === '' || $assignedTo === '') sendResponse(['success' => false, 'message' => 'Title and assigned_to staff are required.'], 400);
        $tid = 'task_' . bin2hex(random_bytes(5));
        $pdo->prepare("INSERT INTO `staff_tasks` (`id`, `title`, `description`, `assigned_to`, `priority`, `due_date`, `status`, `created_by`, `created_at`) VALUES (?, ?, ?, ?, ?, ?, 'pending', ?, ?)")
            ->execute([
                $tid,
                $title,
                trim((string)($input['description'] ?? '')),
                $assignedTo,
                strtolower(trim((string)($input['priority'] ?? 'medium'))),
                !empty($input['due_date']) ? $input['due_date'] : null,
                $actor['id'],
                gmdate('Y-m-d H:i:s')
            ]);
        logAudit($pdo, $actor, 'create_staff_task', 'staff', 'task', $tid, null, $input);
        sendResponse(['success' => true, 'message' => 'Staff task assigned.', 'id' => $tid]);
    }

    if ($action === 'update_task_status') {
        $actor = requirePermission($pdo, 'staff', 'edit');
        $tid = trim((string)($input['id'] ?? ''));
        $status = strtolower(trim((string)($input['status'] ?? 'completed')));
        $compAt = $status === 'completed' ? gmdate('Y-m-d H:i:s') : null;
        $pdo->prepare("UPDATE `staff_tasks` SET `status` = ?, `completed_at` = ? WHERE `id` = ?")->execute([$status, $compAt, $tid]);
        logAudit($pdo, $actor, 'update_task_status', 'staff', 'task', $tid, null, ['status' => $status]);
        sendResponse(['success' => true, 'message' => 'Task status updated.']);
    }

    sendResponse(['success' => false, 'message' => 'Unsupported action'], 400);
} else {
    sendResponse(['success' => false, 'message' => 'Method not allowed'], 405);
}
