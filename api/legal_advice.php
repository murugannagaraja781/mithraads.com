<?php
require_once __DIR__ . '/config.php';

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$legalFile = DATA_DIR . '/legal_advice.json';

function readLegalAdviceData() {
    global $legalFile;
    $pdo = getDbConnection();
    if ($pdo) {
        try {
            $pdo->exec("CREATE TABLE IF NOT EXISTS legal_advice_requests (
                id VARCHAR(64) PRIMARY KEY,
                name VARCHAR(120) NOT NULL,
                phone VARCHAR(40) NOT NULL,
                location VARCHAR(255) NULL,
                service_type VARCHAR(160) NULL,
                notes TEXT NULL,
                status VARCHAR(32) DEFAULT 'pending',
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

            $stmt = $pdo->query("SELECT * FROM legal_advice_requests ORDER BY created_at DESC LIMIT 200");
            $rows = $stmt->fetchAll();
            if (is_array($rows) && count($rows) > 0) {
                return array_map(function ($r) {
                    return [
                        'id' => $r['id'],
                        'name' => $r['name'],
                        'phone' => $r['phone'],
                        'location' => $r['location'] ?? '',
                        'serviceType' => $r['service_type'] ?? '',
                        'notes' => $r['notes'] ?? '',
                        'status' => $r['status'] ?? 'pending',
                        'createdAt' => $r['created_at'] ?? ''
                    ];
                }, $rows);
            }
        } catch (Exception $e) {}
    }

    if (!file_exists($legalFile)) return [];
    $data = json_decode(file_get_contents($legalFile), true);
    return is_array($data) ? $data : [];
}

if ($method === 'GET') {
    $items = readLegalAdviceData();
    sendResponse([
        'success' => true,
        'count' => count($items),
        'requests' => $items
    ]);
} elseif ($method === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
    $name = trim($input['name'] ?? '');
    $phone = trim($input['phone'] ?? '');
    $location = trim($input['location'] ?? '');
    $serviceType = trim($input['serviceType'] ?? 'பொதுவான சட்ட ஆலோசனை');
    $notes = trim($input['notes'] ?? '');

    if ($name === '' || $phone === '') {
        sendResponse([
            'success' => false,
            'message' => 'Name and mobile number are required.'
        ], 400);
    }

    $id = 'legal_' . time() . '_' . rand(100, 999);
    $now = date('Y-m-d H:i:s');
    $item = [
        'id' => $id,
        'name' => $name,
        'phone' => $phone,
        'location' => $location,
        'serviceType' => $serviceType,
        'notes' => $notes,
        'status' => 'pending',
        'createdAt' => date('c')
    ];

    $pdo = getDbConnection();
    if ($pdo) {
        try {
            $pdo->exec("CREATE TABLE IF NOT EXISTS legal_advice_requests (
                id VARCHAR(64) PRIMARY KEY,
                name VARCHAR(120) NOT NULL,
                phone VARCHAR(40) NOT NULL,
                location VARCHAR(255) NULL,
                service_type VARCHAR(160) NULL,
                notes TEXT NULL,
                status VARCHAR(32) DEFAULT 'pending',
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

            $stmt = $pdo->prepare("INSERT INTO legal_advice_requests (id, name, phone, location, service_type, notes, status, created_at) VALUES (?, ?, ?, ?, ?, ?, 'pending', ?)");
            $stmt->execute([$id, $name, $phone, $location, $serviceType, $notes, $now]);

            // Notify Admin panel
            $notifId = 'notif_' . time() . '_' . rand(100, 999);
            $nStmt = $pdo->prepare("INSERT INTO `notifications` (`id`, `type`, `title`, `message`, `propertyId`, `propertyTitle`, `sellerName`, `sellerPhone`, `price`, `propertyType`, `location`, `isRead`, `status`, `timestamp`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 0, 'pending', ?)");
            $nStmt->execute([
                $notifId, 'legal_advice', '⚖️ புதிய சட்ட ஆலோசனை கோரிக்கை',
                "{$name} ({$phone}) — {$serviceType} ({$location})",
                $id, $serviceType, $name, $phone, 0, 'Legal Advice', $location, date('c')
            ]);
        } catch (Exception $e) {}
    }

    $all = file_exists($legalFile) ? json_decode(file_get_contents($legalFile), true) : [];
    if (!is_array($all)) $all = [];
    array_unshift($all, $item);
    file_put_contents($legalFile, json_encode(array_slice($all, 0, 500), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

    sendResponse([
        'success' => true,
        'message' => 'Legal advice request submitted successfully.',
        'request' => $item
    ], 201);
} else {
    sendResponse(['success' => false, 'message' => 'Method not allowed'], 405);
}
