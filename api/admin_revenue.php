<?php
/**
 * MithraAds.com - Enterprise Revenue, Packages, Coupons, Refunds & Invoices API (Section 2F & 9)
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
    $staff = requirePermission($pdo, 'payments', 'view');

    $packages = $pdo->query("SELECT * FROM `packages` ORDER BY `price` ASC")->fetchAll(PDO::FETCH_ASSOC);
    $coupons = $pdo->query("SELECT * FROM `coupons` ORDER BY `created_at` DESC")->fetchAll(PDO::FETCH_ASSOC);
    $refunds = $pdo->query("SELECT * FROM `refunds` ORDER BY `created_at` DESC LIMIT 200")->fetchAll(PDO::FETCH_ASSOC);

    $payments = readJsonStorage('payments.json');
    if (!is_array($payments)) $payments = [];
    try {
        $dbPays = $pdo->query("SELECT * FROM `land_payments` ORDER BY `created_at` DESC LIMIT 200")->fetchAll(PDO::FETCH_ASSOC);
        $seen = array_flip(array_map(fn($x) => (string)($x['id'] ?? $x['transactionId'] ?? ''), $payments));
        foreach ($dbPays as $dp) {
            $k = (string)($dp['razorpay_payment_id'] ?? $dp['id'] ?? '');
            if ($k !== '' && !isset($seen[$k])) {
                $payments[] = [
                    'id' => $dp['razorpay_payment_id'] ?? ('pay_' . $dp['id']),
                    'propertyId' => $dp['property_id'] ?? '',
                    'propertyTitle' => $dp['property_title'] ?? 'Contact Unlock',
                    'userName' => $dp['user_name'] ?? 'Customer',
                    'userPhone' => $dp['user_phone'] ?? '',
                    'amount' => (float)($dp['amount'] ?? 0),
                    'paymentMethod' => 'Razorpay',
                    'status' => $dp['status'] ?? 'success',
                    'timestamp' => $dp['created_at'] ?? gmdate('c'),
                ];
            }
        }
    } catch (Exception $e) {}

    $totRev = 0.0;
    foreach ($payments as $pay) {
        if (in_array(strtolower((string)($pay['status'] ?? 'success')), ['success', 'paid', 'captured'], true)) {
            $totRev += (float)($pay['amount'] ?? 0);
        }
    }
    $totRefunded = 0.0;
    foreach ($refunds as $rf) {
        if ($rf['status'] === 'approved') $totRefunded += (float)$rf['amount'];
    }

    sendResponse([
        'success' => true,
        'summary' => [
            'total_revenue' => $totRev,
            'net_revenue' => max(0, $totRev - $totRefunded),
            'total_refunded' => $totRefunded,
            'packages_count' => count($packages),
            'coupons_count' => count($coupons),
            'transactions_count' => count($payments),
        ],
        'packages' => $packages,
        'coupons' => $coupons,
        'transactions' => $payments,
        'refunds' => $refunds,
    ]);
} elseif ($method === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
    if (empty($action) && !empty($input['action'])) $action = (string)$input['action'];

    if ($action === 'save_package') {
        $id = trim((string)($input['id'] ?? ''));
        $staff = requirePermission($pdo, 'packages', $id !== '' ? 'edit' : 'create');
        $name = trim((string)($input['name'] ?? ''));
        if ($name === '') sendResponse(['success' => false, 'message' => 'Package name is required.'], 400);
        if ($id === '') $id = 'pkg_' . substr(md5($name . time()), 0, 8);
        $feats = $input['features'] ?? ($input['features_json'] ?? '[]');
        if (is_string($feats) && !str_starts_with(trim($feats), '[')) {
            $feats = json_encode(array_values(array_filter(array_map('trim', explode(',', $feats)))), JSON_UNESCAPED_UNICODE);
        } elseif (is_array($feats)) {
            $feats = json_encode($feats, JSON_UNESCAPED_UNICODE);
        }

        $pdo->prepare("INSERT INTO `packages` (`id`, `name`, `package_type`, `price`, `validity_days`, `ad_limit`, `features_json`, `is_active`)
            VALUES (?, ?, ?, ?, ?, ?, ?, 1)
            ON DUPLICATE KEY UPDATE `name`=VALUES(`name`), `package_type`=VALUES(`package_type`), `price`=VALUES(`price`), `validity_days`=VALUES(`validity_days`), `ad_limit`=VALUES(`ad_limit`), `features_json`=VALUES(`features_json`)")
            ->execute([
                $id, $name,
                trim((string)($input['package_type'] ?? 'featured')),
                (float)($input['price'] ?? 0),
                max(1, (int)($input['validity_days'] ?? 30)),
                max(1, (int)($input['ad_limit'] ?? 1)),
                (string)$feats
            ]);
        logAudit($pdo, $staff, 'save_package', 'packages', 'package', $id, null, $input);
        sendResponse(['success' => true, 'message' => 'Package saved cleanly.', 'id' => $id]);
    }

    if ($action === 'toggle_package') {
        $staff = requirePermission($pdo, 'packages', 'edit');
        $id = trim((string)($input['id'] ?? ''));
        $act = !empty($input['is_active']) ? 1 : 0;
        $pdo->prepare("UPDATE `packages` SET `is_active` = ? WHERE `id` = ?")->execute([$act, $id]);
        logAudit($pdo, $staff, 'toggle_package', 'packages', 'package', $id, null, ['is_active' => $act]);
        sendResponse(['success' => true, 'message' => 'Package status updated.']);
    }

    if ($action === 'save_coupon') {
        $staff = requirePermission($pdo, 'packages', 'create');
        $code = strtoupper(trim((string)($input['code'] ?? '')));
        if ($code === '') sendResponse(['success' => false, 'message' => 'Coupon code is required.'], 400);
        $id = trim((string)($input['id'] ?? ('cpn_' . strtolower($code))));
        $pdo->prepare("INSERT INTO `coupons` (`id`, `code`, `discount_type`, `discount_value`, `max_uses`, `expires_at`, `is_active`)
            VALUES (?, ?, ?, ?, ?, ?, 1)
            ON DUPLICATE KEY UPDATE `discount_type`=VALUES(`discount_type`), `discount_value`=VALUES(`discount_value`), `max_uses`=VALUES(`max_uses`), `expires_at`=VALUES(`expires_at`)")
            ->execute([
                $id, $code,
                trim((string)($input['discount_type'] ?? 'percent')),
                (float)($input['discount_value'] ?? 10),
                max(1, (int)($input['max_uses'] ?? 100)),
                !empty($input['expires_at']) ? $input['expires_at'] : null,
            ]);
        logAudit($pdo, $staff, 'save_coupon', 'packages', 'coupon', $id, null, $input);
        sendResponse(['success' => true, 'message' => "Coupon {$code} saved cleanly."]);
    }

    if ($action === 'toggle_coupon') {
        $staff = requirePermission($pdo, 'packages', 'edit');
        $id = trim((string)($input['id'] ?? ''));
        $act = !empty($input['is_active']) ? 1 : 0;
        $pdo->prepare("UPDATE `coupons` SET `is_active` = ? WHERE `id` = ?")->execute([$act, $id]);
        logAudit($pdo, $staff, 'toggle_coupon', 'packages', 'coupon', $id, null, ['is_active' => $act]);
        sendResponse(['success' => true, 'message' => 'Coupon status updated.']);
    }

    if ($action === 'request_refund') {
        $staff = requirePermission($pdo, 'payments', 'edit');
        $txId = trim((string)($input['transaction_id'] ?? ''));
        $amt = (float)($input['amount'] ?? 0);
        $reason = trim((string)($input['reason'] ?? ''));
        if ($txId === '' || $amt <= 0 || $reason === '') {
            sendResponse(['success' => false, 'message' => 'Transaction ID, positive amount, and reason are required.'], 400);
        }
        $rid = 'ref_' . bin2hex(random_bytes(5));
        $pdo->prepare("INSERT INTO `refunds` (`id`, `transaction_id`, `user_name`, `user_phone`, `amount`, `reason`, `status`, `requested_by`, `created_at`) VALUES (?, ?, ?, ?, ?, ?, 'pending', ?, ?)")
            ->execute([$rid, $txId, trim((string)($input['user_name'] ?? 'Customer')), trim((string)($input['user_phone'] ?? '')), $amt, $reason, $staff['id'], gmdate('Y-m-d H:i:s')]);
        logAudit($pdo, $staff, 'request_refund', 'payments', 'refund', $rid, null, $input);
        sendResponse(['success' => true, 'message' => 'Refund request logged for approval.']);
    }

    if ($action === 'approve_refund' || $action === 'reject_refund') {
        $staff = requirePermission($pdo, 'payments', 'approve');
        $rid = trim((string)($input['id'] ?? ''));
        $newStatus = $action === 'approve_refund' ? 'approved' : 'rejected';
        $pdo->prepare("UPDATE `refunds` SET `status` = ?, `approved_by` = ? WHERE `id` = ?")->execute([$newStatus, $staff['id'], $rid]);
        logAudit($pdo, $staff, $action, 'payments', 'refund', $rid, null, ['status' => $newStatus]);
        sendResponse(['success' => true, 'message' => "Refund marked {$newStatus}."]);
    }

    sendResponse(['success' => false, 'message' => 'Unsupported revenue action'], 400);
} else {
    sendResponse(['success' => false, 'message' => 'Method not allowed'], 405);
}
