<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/catalog_helpers.php';
require_once __DIR__ . '/events.php';
require_once __DIR__ . '/core/rbac.php';
require_once __DIR__ . '/core/moderation.php';
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

// Helper to save property to DB + JSON
function savePropertyToDb($prop) {
    $pdo = getDbConnection();
    if (!$pdo) return false;

    try {
        $agent = $prop['agent'] ?? [];
        $sql = "INSERT INTO `properties` 
            (`id`, `title`, `description`, `price`, `location`, `city`, `propertyType`, `areaSqFt`, `superBuiltUpSqFt`, `carpetAreaSqFt`, `bedrooms`, `bathrooms`, `furnishingStatus`, `facing`, `floor`, `maintenanceMonthly`, `landmark`, `posterType`, `landUnit`, `landUnitValue`, `landFeatures`, `approvalType`, `isBankLoanAvailable`, `isPriceNegotiable`, `waterSource`, `hasLift`, `hasTrees`, `treesDetails`, `hasIncome`, `incomeDetails`, `isLease`, `rentalSubType`, `advanceAmount`, `commercialAreaType`, `hasTable`, `hasFan`, `hasWaterSupply`, `hasShutter`, `powerPhase`, `contactPhone`, `sellerName`, `sellerPhone`, `imageKeys`, `imageUrls`, `amenities`, `agent_id`, `agent_name`, `agent_agencyName`, `agent_phone`, `agent_email`, `postedDate`, `status`, `isFavorite`, `isVerified`, `isFeatured`, `isUserPosted`, `isPremium`, `views`, `enquiries`)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE 
                `title`=VALUES(`title`), `description`=VALUES(`description`), `price`=VALUES(`price`),
                `location`=VALUES(`location`), `propertyType`=VALUES(`propertyType`), `landmark`=VALUES(`landmark`),
                `landFeatures`=VALUES(`landFeatures`), `rentalSubType`=VALUES(`rentalSubType`),
                `furnishingStatus`=VALUES(`furnishingStatus`), `approvalType`=VALUES(`approvalType`),
                `imageUrls`=VALUES(`imageUrls`), `status`=VALUES(`status`), `isVerified`=VALUES(`isVerified`),
                `isFeatured`=VALUES(`isFeatured`), `isPremium`=VALUES(`isPremium`), `views`=VALUES(`views`), `enquiries`=VALUES(`enquiries`)";
        
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([
            $prop['id'],
            $prop['title'] ?? '',
            $prop['description'] ?? '',
            $prop['price'] ?? 0,
            $prop['location'] ?? 'Tenkasi',
            $prop['city'] ?? 'Tenkasi',
            $prop['propertyType'] ?? 'Land',
            $prop['areaSqFt'] ?? 0,
            $prop['superBuiltUpSqFt'] ?? null,
            $prop['carpetAreaSqFt'] ?? null,
            $prop['bedrooms'] ?? null,
            $prop['bathrooms'] ?? null,
            $prop['furnishingStatus'] ?? 'Unfurnished',
            $prop['facing'] ?? 'East',
            $prop['floor'] ?? 'Ground Floor',
            $prop['maintenanceMonthly'] ?? null,
            $prop['landmark'] ?? null,
            $prop['posterType'] ?? 'Direct Owner',
            $prop['landUnit'] ?? null,
            $prop['landUnitValue'] ?? null,
            json_encode($prop['landFeatures'] ?? [], JSON_UNESCAPED_UNICODE),
            $prop['approvalType'] ?? null,
            !empty($prop['isBankLoanAvailable']) ? 1 : 0,
            isset($prop['isPriceNegotiable']) ? ($prop['isPriceNegotiable'] ? 1 : 0) : 1,
            $prop['waterSource'] ?? 'Both',
            !empty($prop['hasLift']) ? 1 : 0,
            !empty($prop['hasTrees']) ? 1 : 0,
            $prop['treesDetails'] ?? null,
            !empty($prop['hasIncome']) ? 1 : 0,
            $prop['incomeDetails'] ?? null,
            !empty($prop['isLease']) ? 1 : 0,
            $prop['rentalSubType'] ?? null,
            $prop['advanceAmount'] ?? null,
            $prop['commercialAreaType'] ?? null,
            !empty($prop['hasTable']) ? 1 : 0,
            !empty($prop['hasFan']) ? 1 : 0,
            !empty($prop['hasWaterSupply']) ? 1 : 0,
            !empty($prop['hasShutter']) ? 1 : 0,
            $prop['powerPhase'] ?? null,
            $prop['contactPhone'] ?? '',
            $prop['sellerName'] ?? 'Direct Owner',
            $prop['sellerPhone'] ?? '',
            json_encode($prop['imageKeys'] ?? [], JSON_UNESCAPED_UNICODE),
            json_encode($prop['imageUrls'] ?? [], JSON_UNESCAPED_UNICODE),
            json_encode($prop['amenities'] ?? [], JSON_UNESCAPED_UNICODE),
            $agent['id'] ?? 'admin_agent',
            $agent['name'] ?? $prop['sellerName'] ?? 'Direct Owner',
            $agent['agencyName'] ?? 'Direct Owner',
            $agent['phone'] ?? $prop['sellerPhone'] ?? '',
            $agent['email'] ?? $prop['sellerEmail'] ?? 'user@mithraads.com',
            $prop['postedDate'] ?? date('Y-m-d H:i:s'),
            $prop['status'] ?? 'active',
            !empty($prop['isFavorite']) ? 1 : 0,
            isset($prop['isVerified']) ? ($prop['isVerified'] ? 1 : 0) : 1,
            !empty($prop['isFeatured']) ? 1 : 0,
            !empty($prop['isUserPosted']) ? 1 : 0,
            !empty($prop['isPremium']) ? 1 : 0,
            $prop['views'] ?? 0,
            $prop['enquiries'] ?? 0
        ]);
    } catch (Exception $e) {
        return false;
    }
}

// Helper to update property in DB
function updatePropertyInDb($id, $updates) {
    $pdo = getDbConnection();
    if (!$pdo) return false;

    try {
        $sets = [];
        $params = [];
        foreach ($updates as $k => $v) {
            if ($k === 'id' || $k === 'agent') continue;
            if (in_array($k, ['landFeatures', 'imageKeys', 'imageUrls', 'amenities'])) {
                $sets[] = "`$k` = ?";
                $params[] = json_encode($v, JSON_UNESCAPED_UNICODE);
            } elseif (is_bool($v)) {
                $sets[] = "`$k` = ?";
                $params[] = $v ? 1 : 0;
            } else {
                $sets[] = "`$k` = ?";
                $params[] = $v;
            }
        }
        if (empty($sets)) return false;
        $params[] = $id;
        $sql = "UPDATE `properties` SET " . implode(', ', $sets) . " WHERE `id` = ?";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute($params);
    } catch (Exception $e) {
        return false;
    }
}

// Helper to delete property from DB
function deletePropertyFromDb($id) {
    $pdo = getDbConnection();
    if (!$pdo) return false;
    try {
        $stmt = $pdo->prepare("DELETE FROM `properties` WHERE `id` = ?");
        $stmt->execute([$id]);
        return $stmt->rowCount() > 0;
    } catch (Exception $e) {
        return false;
    }
}

// Helper to save all properties (JSON fallback + sync)
function savePropertiesData($properties) {
    writeJsonStorage('properties.json', $properties);
}

// Helper to update notifications file
function syncNotificationStatus($propertyId, $newStatus) {
    // Update JSON
    $notifsFile = DATA_DIR . '/notifications.json';
    if (file_exists($notifsFile)) {
        $notifs = json_decode(file_get_contents($notifsFile), true);
        if (is_array($notifs)) {
            $updated = false;
            foreach ($notifs as &$n) {
                if (($n['propertyId'] ?? '') == $propertyId) {
                    $n['status'] = $newStatus;
                    $n['isRead'] = true;
                    $updated = true;
                }
            }
            if ($updated) {
                file_put_contents($notifsFile, json_encode(array_values($notifs), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
            }
        }
    }
    // Update DB
    $pdo = getDbConnection();
    if ($pdo) {
        try {
            $stmt = $pdo->prepare("UPDATE `notifications` SET `status` = ?, `isRead` = 1 WHERE `propertyId` = ?");
            $stmt->execute([$newStatus, $propertyId]);
        } catch (Exception $e) {}
    }
}

// Helper to process and persist uploaded property image (Base64 -> File URL)
function processPropertyImage($input, $propertyId) {
    $rawList = is_array($input['imageUrls'] ?? null) ? $input['imageUrls'] : (!empty($input['imageUrl']) ? [$input['imageUrl']] : (!empty($input['images']) && is_array($input['images']) ? $input['images'] : []));
    $customBase64 = $input['customImageBase64'] ?? $input['imageBase64'] ?? null;
    if (!empty($customBase64) && !in_array($customBase64, $rawList)) {
        array_unshift($rawList, $customBase64);
    }

    $uploadDir = __DIR__ . '/uploads/props';
    if (!file_exists($uploadDir)) {
        @mkdir($uploadDir, 0777, true);
    }
    $serverHost = $_SERVER['HTTP_HOST'] ?? 'mithraads.com';
    $protocol = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? 'https' : 'https';
    $cleanId = preg_replace('/[^a-zA-Z0-9_-]/', '', $propertyId);

    $finalUrls = [];
    $imgIndex = 0;

    foreach ($rawList as $item) {
        if (!is_string($item) || empty($item)) continue;

        if (str_starts_with($item, 'data:image/')) {
            try {
                $cleanBase64 = preg_replace('/^data:image\/[a-zA-Z0-9+]+;base64,/', '', $item);
                $decoded = base64_decode($cleanBase64);
                if ($decoded !== false && strlen($decoded) > 50) {
                    $imgIndex++;
                    $filename = 'prop_' . $cleanId . '_' . time() . '_' . $imgIndex . '.jpg';
                    $filePath = $uploadDir . '/' . $filename;
                    if (@file_put_contents($filePath, $decoded) !== false) {
                        $publicUrl = $protocol . '://' . $serverHost . '/api/uploads/props/' . $filename;
                        $finalUrls[] = $publicUrl;
                        continue;
                    }
                }
            } catch (Exception $e) {
                error_log('Image processing error: ' . $e->getMessage());
            }
        } else {
            // Already a URL or path
            $finalUrls[] = $item;
        }
    }

    $finalUrls = array_values(array_unique(array_filter($finalUrls)));
    return [
        'imageUrls' => $finalUrls,
        'imageUrl' => count($finalUrls) > 0 ? $finalUrls[0] : null,
        'customImageBase64' => count($finalUrls) > 0 ? $finalUrls[0] : null
    ];
}

switch ($method) {
    case 'GET':
        // Ultra-lightweight status check for Super Admin (1ms, ~50 bytes)
        if (isset($_GET['action']) && $_GET['action'] === 'pending_check') {
            $pdo = getDbConnection();
            $cnt = 0;
            $latestId = '';
            $latestTitle = '';
            if ($pdo) {
                try {
                    $stmt = $pdo->query("SELECT `id`, `title` FROM `properties` WHERE LOWER(`status`) = 'pending' ORDER BY `postedDate` DESC, `created_at` DESC LIMIT 1");
                    $row = $stmt->fetch(PDO::FETCH_ASSOC);
                    if ($row) {
                        $latestId = $row['id'] ?? '';
                        $latestTitle = $row['title'] ?? '';
                    }
                    $cntStmt = $pdo->query("SELECT COUNT(*) as cnt FROM `properties` WHERE LOWER(`status`) = 'pending'");
                    $cnt = (int)($cntStmt->fetch(PDO::FETCH_ASSOC)['cnt'] ?? 0);
                } catch (Exception $e) {}
            }
            sendResponse([
                'success' => true,
                'pending_count' => $cnt,
                'latest_pending_id' => $latestId,
                'latest_pending_title' => $latestTitle
            ]);
            exit();
        }

        $properties = getPropertiesData(!empty($_GET['id']));
        
        // Single property lookup
        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            foreach ($properties as $p) {
                if ($p['id'] == $id) {
                    $pdo = getDbConnection();
                    if ($pdo) {
                        try {
                            $cfStmt = $pdo->prepare("SELECT v.`custom_field_id`, v.`value`, cf.`field_name`, cf.`field_label`, cf.`field_type` FROM `ad_custom_values` v LEFT JOIN `category_custom_fields` cf ON cf.`id` = v.`custom_field_id` WHERE v.`ad_id` = ?");
                            $cfStmt->execute([$id]);
                            $p['customFields'] = $cfStmt->fetchAll(PDO::FETCH_ASSOC);
                        } catch (Exception $e) {}
                    }
                    sendResponse(['success' => true, 'property' => $p]);
                }
            }
            sendResponse(['success' => false, 'message' => 'Ad not found'], 404);
        }

        // Search & Filter
        $filtered = $properties;

        // Category filter (Supports all 12 marketplace categories + Real Estate sub-categories)
        if (!empty($_GET['category']) && $_GET['category'] !== 'all') {
            $cat = strtolower(trim($_GET['category']));
            $filtered = array_filter($filtered, function ($p) use ($cat) {
                $type = strtolower($p['propertyType'] ?? '');
                if ($cat === 'properties' || $cat === 'property') {
                    return str_contains($type, 'house') || str_contains($type, 'villa') ||
                           str_contains($type, 'land') || str_contains($type, 'plot') ||
                           str_contains($type, 'farm') || str_contains($type, 'thottam') ||
                           str_contains($type, 'shop') || str_contains($type, 'office') ||
                           str_contains($type, 'apartment') || str_contains($type, 'flat') ||
                           str_contains($type, 'rental') || str_contains($type, 'lease') ||
                           str_contains($type, 'propert') || ($type === 'commercial');
                }
                if ($cat === 'cars' || $cat === 'car') return $type === 'cars' || $type === 'car';
                if ($cat === 'bikes' || $cat === 'bike') return str_contains($type, 'bike') || str_contains($type, 'scooter') || str_contains($type, 'motorcycle') || str_contains($type, 'cycle');
                if ($cat === 'mobiles' || $cat === 'mobile') return str_contains($type, 'mobile') || str_contains($type, 'phone') || str_contains($type, 'tablet');
                if ($cat === 'electronics') return str_contains($type, 'electronic') || str_contains($type, 'appliance') || str_contains($type, 'laptop') || str_contains($type, 'tv');
                if ($cat === 'commercial' || $cat === 'commercial vehicles') return str_contains($type, 'commercial vehicle') || str_contains($type, 'truck') || str_contains($type, 'pickup') || str_contains($type, 'tractor');
                if ($cat === 'furniture') return str_contains($type, 'furniture') || str_contains($type, 'sofa');
                if ($cat === 'fashion') return str_contains($type, 'fashion');
                if ($cat === 'hobbies' || $cat === 'books' || $cat === 'books & sports') return str_contains($type, 'book') || str_contains($type, 'sport') || str_contains($type, 'hobbi');
                if ($cat === 'pets' || $cat === 'pet') return str_contains($type, 'pet');
                if ($cat === 'services' || $cat === 'service') return str_contains($type, 'service');
                if ($cat === 'jobs' || $cat === 'job') return str_contains($type, 'job');
                if ($cat === 'house' || $cat === 'villa') return str_contains($type, 'house') || str_contains($type, 'villa');
                if ($cat === 'land' || $cat === 'plot' || $cat === 'plots') return $type === 'land' || str_contains($type, 'land') || str_contains($type, 'plot');
                if ($cat === 'farmland' || $cat === 'thottam' || $cat === 'farm land') return str_contains($type, 'farm') || str_contains($type, 'thottam');
                if ($cat === 'shop') return str_contains($type, 'shop') || $type === 'commercial' || str_contains($type, 'office');
                if ($cat === 'apartment' || $cat === 'flat') return str_contains($type, 'apartment') || str_contains($type, 'flat');
                if ($cat === 'rental' || $cat === 'lease') return ($p['isRental'] ?? false) || str_contains($type, 'rental') || str_contains($type, 'lease');
                return str_contains($type, $cat);
            });
        }

        // Filter by user_phone (for My Ads / Profile) - STRICT ISOLATION
        if (!empty($_GET['user_phone'])) {
            $rawPhone = preg_replace('/[^0-9]/', '', $_GET['user_phone']);
            if (strlen($rawPhone) >= 10) {
                $rawPhoneSuffix = substr($rawPhone, -10);
                $filtered = array_filter($filtered, function ($p) use ($rawPhoneSuffix) {
                    $cp = preg_replace('/[^0-9]/', '', $p['contactPhone'] ?? '');
                    $sp = preg_replace('/[^0-9]/', '', $p['sellerPhone'] ?? '');
                    $ap = preg_replace('/[^0-9]/', '', $p['agent']['phone'] ?? '');
                    return str_ends_with($cp, $rawPhoneSuffix) ||
                           str_ends_with($sp, $rawPhoneSuffix) ||
                           str_ends_with($ap, $rawPhoneSuffix);
                });
            } else {
                $filtered = [];
            }
        }

        // Filter by user_email (for Google Sign-In My Ads / Profile) - STRICT ISOLATION
        if (!empty($_GET['user_email'])) {
            $targetEmail = strtolower(trim($_GET['user_email']));
            $filtered = array_filter($filtered, function ($p) use ($targetEmail) {
                $agentEmail = strtolower(trim($p['agent']['email'] ?? ''));
                $sellerEmail = strtolower(trim($p['sellerEmail'] ?? ''));
                return ($agentEmail === $targetEmail) || ($sellerEmail === $targetEmail);
            });
        }

        // Status filter:
        // Public listing requests MUST ONLY see 'active' (approved) properties.
        // Non-active (pending, rejected) properties are ONLY returned if:
        // 1. A specific user_email or user_phone is provided (user viewing their own posts history in "My Posts"), OR
        // 2. An explicit status is requested (e.g. status=pending, status=rejected, status=all), OR
        // 3. Admin / full sync query is requested (all=true, admin=true).
        $isUserMyPostsQuery = !empty($_GET['user_phone']) || !empty($_GET['user_email']);
        $hasExplicitStatus  = !empty($_GET['status']);
        $isAllOrAdmin       = (isset($_GET['all']) && $_GET['all'] === 'true') ||
                              (isset($_GET['admin']) && $_GET['admin'] === 'true') ||
                              (isset($_GET['status']) && $_GET['status'] === 'all');

        if ($hasExplicitStatus && $_GET['status'] !== 'all') {
            $status = strtolower($_GET['status']);
            $filtered = array_filter($filtered, function ($p) use ($status) {
                return strtolower($p['status'] ?? 'active') === $status;
            });
        } elseif (!$isUserMyPostsQuery && !$isAllOrAdmin) {
            // STRICT SERVER-SIDE ENFORCEMENT: Public guest listings ONLY show 'active' (approved) properties!
            $filtered = array_filter($filtered, function ($p) {
                $st = strtolower($p['status'] ?? 'active');
                return $st === 'active';
            });
        }

        // Search query
        if (!empty($_GET['query']) || !empty($_GET['search'])) {
            $q = strtolower(trim($_GET['query'] ?? $_GET['search']));
            $filtered = array_filter($filtered, function ($p) use ($q) {
                return str_contains(strtolower($p['title'] ?? ''), $q) ||
                       str_contains(strtolower($p['location'] ?? ''), $q) ||
                       str_contains(strtolower($p['city'] ?? ''), $q) ||
                       str_contains(strtolower($p['description'] ?? ''), $q) ||
                       str_contains(strtolower($p['landmark'] ?? ''), $q) ||
                       str_contains(strtolower($p['rentalSubType'] ?? ''), $q) ||
                       str_contains(strtolower($p['propertyType'] ?? ''), $q);
            });
        }

        $totalCount = count($filtered);
        $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 0;
        
        $pagedList = array_values($filtered);
        $totalPages = 1;
        
        if ($limit > 0) {
            $totalPages = max(1, (int)ceil($totalCount / $limit));
            $offset = ($page - 1) * $limit;
            $pagedList = array_slice($pagedList, $offset, $limit);
        }

        // Strictly strip customImageBase64 and convert base64 imageUrls to file URLs for all list responses
        if (empty($_GET['id'])) {
            $uploadDir = __DIR__ . '/uploads/props';
            if (!file_exists($uploadDir)) @mkdir($uploadDir, 0777, true);
            $serverHost = $_SERVER['HTTP_HOST'] ?? 'mithraads.com';

            foreach ($pagedList as &$item) {
                unset($item['customImageBase64']);
                if (isset($item['imageUrls']) && is_array($item['imageUrls'])) {
                    foreach ($item['imageUrls'] as $k => $imgStr) {
                        if (is_string($imgStr) && strlen($imgStr) > 500) {
                            $cleanBase64 = preg_replace('/^data:image\/[a-zA-Z0-9+]+;base64,/', '', $imgStr);
                            $decoded = base64_decode($cleanBase64);
                            if ($decoded !== false && strlen($decoded) > 50) {
                                $filename = 'prop_' . preg_replace('/[^a-zA-Z0-9_-]/', '', $item['id'] ?? 'unknown') . '_' . $k . '.jpg';
                                @file_put_contents($uploadDir . '/' . $filename, $decoded);
                                $item['imageUrls'][$k] = 'https://' . $serverHost . '/api/uploads/props/' . $filename;
                            }
                        }
                    }
                    $item['imageUrl'] = count($item['imageUrls']) > 0 ? $item['imageUrls'][0] : null;
                }
            }
            unset($item);
        }

        sendResponse([
            'success' => true,
            'count' => count($pagedList),
            'total' => $totalCount,
            'page' => $page,
            'limit' => $limit,
            'total_pages' => $totalPages,
            'has_more' => ($limit > 0 && $page < $totalPages),
            'properties' => $pagedList,
            'data' => $pagedList
        ]);
        break;

    case 'POST':
        $action = $_GET['action'] ?? '';
        $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
        if (empty($action) && isset($input['action'])) {
            $action = $input['action'];
        }

        // Handle Admin Quick Approval, Rejection & Update Status Actions
        if ($action === 'update_status' || $action === 'approve' || $action === 'reject') {
            $propId = $input['id'] ?? $_GET['id'] ?? null;
            if (!$propId) {
                sendResponse(['success' => false, 'message' => 'Property ID is required'], 400);
            }

            $newStatus = 'active';
            if ($action === 'approve') {
                $newStatus = 'active';
            } elseif ($action === 'reject') {
                $newStatus = 'rejected';
            } else {
                $newStatus = strtolower(trim($input['status'] ?? $_GET['status'] ?? 'active'));
            }

            $pdo = getDbConnection();
            $actor = null;
            if ($pdo) {
                $neededPerm = ($action === 'reject' || $newStatus === 'rejected') ? 'reject' : (($action === 'approve' || $newStatus === 'active') ? 'approve' : 'edit');
                $actor = requirePermission($pdo, 'ads', $neededPerm);
            }

            $reason = trim((string)($input['reason'] ?? $input['rejection_reason'] ?? ''));
            if ($newStatus === 'rejected' && $reason === '') {
                $reason = 'Rejected during moderation review';
            }
            $isVerified = ($newStatus === 'active');

            // Update in DB
            updatePropertyInDb($propId, ['status' => $newStatus, 'isVerified' => $isVerified]);
            if ($pdo) {
                try {
                    $oldStmt = $pdo->prepare("SELECT `status` FROM `properties` WHERE `id` = ? LIMIT 1");
                    $oldStmt->execute([$propId]);
                    $oldStatus = (string)($oldStmt->fetchColumn() ?: 'pending');

                    $modStatus = $newStatus === 'active' ? 'approved' : $newStatus;
                    $nowUtc = gmdate('Y-m-d H:i:s');
                    $pdo->prepare("UPDATE `properties` SET `moderation_status` = ?, `approval_method` = 'manual', `approved_by` = ?, `approved_at` = IF(? = 'active', ?, `approved_at`), `rejection_reason` = IF(? = 'rejected', ?, `rejection_reason`) WHERE `id` = ?")
                        ->execute([$modStatus, $actor['id'] ?? null, $newStatus, $nowUtc, $newStatus, $reason, $propId]);
                    $pdo->prepare("INSERT INTO `ad_status_history` (`ad_id`, `old_status`, `new_status`, `reason`, `changed_by`, `created_at`) VALUES (?, ?, ?, ?, ?, ?)")
                        ->execute([$propId, $oldStatus, $newStatus, $reason ?: "Quick action: {$newStatus}", $actor['id'] ?? 'admin', $nowUtc]);
                    $pdo->prepare("INSERT INTO `ad_moderation_logs` (`ad_id`, `moderator_id`, `decision`, `approval_method`, `reason`, `risk_score`, `created_at`) VALUES (?, ?, ?, 'manual', ?, 0, ?)")
                        ->execute([$propId, $actor['id'] ?? 'admin', $modStatus, $reason, $nowUtc]);
                    logAudit($pdo, $actor, $action, 'ads', 'ad', (string)$propId, ['status' => $oldStatus], ['status' => $newStatus, 'reason' => $reason]);
                } catch (Exception $e) {}
            }

            // Update in JSON
            $properties = readJsonStorage('properties.json');
            $sellerPhone = '';
            foreach ($properties as &$p) {
                if ($p['id'] == $propId) {
                    $p['status'] = $newStatus;
                    $p['isVerified'] = $isVerified;
                    if ($reason !== '') $p['rejection_reason'] = $reason;
                    $sellerPhone = $p['sellerPhone'] ?? $p['contactPhone'] ?? '';
                    break;
                }
            }
            writeJsonStorage('properties.json', $properties);
            syncNotificationStatus($propId, $newStatus);

            // Emit real-time events to Super Admin and seller
            emitRealtimeEvent('admin', 'pending_ad_action_taken', [
                'propertyId' => $propId,
                'status' => $newStatus,
                'action' => $newStatus
            ]);
            if (!empty($sellerPhone)) {
                emitRealtimeEvent($sellerPhone, 'property_approval_status', [
                    'propertyId' => $propId,
                    'status' => $newStatus,
                    'message' => ($newStatus === 'active')
                        ? 'Your ad has been approved and published live!'
                        : ('Your ad was rejected.' . ($reason ? " Reason: {$reason}" : ''))
                ]);
            }

            sendResponse([
                'success' => true,
                'message' => ($newStatus === 'active')
                    ? 'Ad approved and published live!'
                    : 'Ad status updated to ' . $newStatus,
                'propertyId' => $propId,
                'status' => $newStatus
            ]);
            break;
        }

        // Handle Admin Toggle Premium / Free Action
        if ($action === 'toggle_premium') {
            $propId = $input['id'] ?? $_GET['id'] ?? null;
            if (!$propId) {
                sendResponse(['success' => false, 'message' => 'Property ID is required'], 400);
            }
            $pdo = getDbConnection();
            $actor = $pdo ? requirePermission($pdo, 'ads', 'edit') : null;
            $isPremium = !empty($input['isPremium']);
            // Update in DB
            updatePropertyInDb($propId, ['isPremium' => $isPremium ? 1 : 0]);
            if ($pdo) {
                try {
                    $pdo->prepare("UPDATE `properties` SET `promotion_type` = ? WHERE `id` = ?")->execute([$isPremium ? 'premium' : 'free', $propId]);
                    logAudit($pdo, $actor, 'toggle_premium', 'ads', 'ad', (string)$propId, null, ['isPremium' => $isPremium]);
                } catch (Exception $e) {}
            }
            // Update in JSON
            $properties = readJsonStorage('properties.json');
            foreach ($properties as &$p) {
                if ($p['id'] == $propId) {
                    $p['isPremium'] = $isPremium;
                    break;
                }
            }
            writeJsonStorage('properties.json', $properties);

            sendResponse([
                'success' => true,
                'message' => $isPremium ? 'Listing upgraded to Premium (Paid)!' : 'Listing switched to Free tier!',
                'propertyId' => $propId,
                'isPremium' => $isPremium
            ]);
            break;
        }

        // Standard Property Creation (Public User or Admin)
        $fromAdmin = !empty($input['fromAdmin']) && ($input['fromAdmin'] === true || $input['fromAdmin'] === 'true' || $input['fromAdmin'] === 1 || $input['fromAdmin'] === '1');
        $isUserSubmission = !$fromAdmin;

        $pdo = getDbConnection();
        $actor = null;
        if ($fromAdmin && $pdo) {
            $actor = requirePermission($pdo, 'ads', 'create');
        } elseif ($pdo) {
            ensurePhase1Schema($pdo);
        }

        $agentInput = $input['agent'] ?? [];
        $sellerPhone = trim($input['sellerPhone'] ?? $input['agent_phone'] ?? $input['contactPhone'] ?? ($agentInput['phone'] ?? ''));
        $sellerEmail = trim($input['sellerEmail'] ?? $input['agent_email'] ?? $input['user_email'] ?? ($agentInput['email'] ?? ''));
        $sellerName = trim($input['sellerName'] ?? $input['agent_name'] ?? $input['agentName'] ?? ($agentInput['name'] ?? ($fromAdmin ? 'Super Admin' : 'Direct Owner')));
        $rawTitle = trim($input['title'] ?? '');
        $rawType = trim($input['propertyType'] ?? 'Land');

        if (empty($rawTitle)) {
            sendResponse(['success' => false, 'message' => 'Ad title is required'], 400);
        }

        $newId = 'prop_' . (time()) . '_' . rand(100, 999);

        $status = $isUserSubmission ? 'pending' : trim($input['status'] ?? 'active');
        $isVerified = $isUserSubmission ? false : (isset($input['isVerified']) ? (bool)$input['isVerified'] : true);
        $isUserPosted = $isUserSubmission ? true : (bool)($input['isUserPosted'] ?? false);

        $posterType = trim($input['posterType'] ?? ($fromAdmin ? 'Super Admin' : 'Direct Owner'));
        $isPremium = isset($input['isPremium']) ? (bool)$input['isPremium'] : false;

        // Process property image (Base64 -> Public File URL)
        $imgResult = processPropertyImage($input, $newId);
        $finalImageUrls = $imgResult['imageUrls'];
        $finalImageUrl = $imgResult['imageUrl'];
        $finalBase64 = $imgResult['customImageBase64'];

        $newProperty = [
            'id' => $newId,
            'title' => trim($input['title']),
            'description' => trim($input['description'] ?? ''),
            'price' => (float)($input['price'] ?? 0),
            'location' => trim($input['location'] ?? 'Tenkasi, Tamil Nadu'),
            'city' => trim($input['city'] ?? 'Tenkasi'),
            'propertyType' => trim($input['propertyType']),
            'areaSqFt' => (int)($input['areaSqFt'] ?? 0),
            'superBuiltUpSqFt' => (int)($input['superBuiltUpSqFt'] ?? $input['areaSqFt'] ?? 0),
            'carpetAreaSqFt' => (int)($input['carpetAreaSqFt'] ?? $input['areaSqFt'] ?? 0),
            'bedrooms' => isset($input['bedrooms']) && $input['bedrooms'] !== '' ? (int)$input['bedrooms'] : null,
            'bathrooms' => isset($input['bathrooms']) && $input['bathrooms'] !== '' ? (int)$input['bathrooms'] : null,
            'furnishingStatus' => trim($input['furnishingStatus'] ?? 'Unfurnished'),
            'facing' => trim($input['facing'] ?? 'East'),
            'floor' => trim($input['floor'] ?? 'Ground Floor'),
            'maintenanceMonthly' => isset($input['maintenanceMonthly']) ? (float)$input['maintenanceMonthly'] : null,
            'landmark' => trim($input['landmark'] ?? ''),
            'posterType' => $posterType,
            'landUnit' => trim($input['landUnit'] ?? 'Cent'),
            'landUnitValue' => isset($input['landUnitValue']) ? (float)$input['landUnitValue'] : null,
            'landFeatures' => is_array($input['landFeatures'] ?? null) ? $input['landFeatures'] : [],
            'approvalType' => trim($input['approvalType'] ?? 'DTCP Approved'),
            'isBankLoanAvailable' => (bool)($input['isBankLoanAvailable'] ?? false),
            'isPriceNegotiable' => (bool)($input['isPriceNegotiable'] ?? true),
            'waterSource' => trim($input['waterSource'] ?? 'Both'),
            'hasLift' => (bool)($input['hasLift'] ?? false),
            // Farmland
            'hasTrees' => (bool)($input['hasTrees'] ?? false),
            'treesDetails' => trim($input['treesDetails'] ?? ''),
            'hasIncome' => (bool)($input['hasIncome'] ?? false),
            'incomeDetails' => trim($input['incomeDetails'] ?? ''),
            // Rental & Commercial
            'isLease' => (bool)($input['isLease'] ?? false),
            'rentalSubType' => trim($input['rentalSubType'] ?? ''),
            'advanceAmount' => isset($input['advanceAmount']) ? (float)$input['advanceAmount'] : null,
            'commercialAreaType' => trim($input['commercialAreaType'] ?? ''),
            'hasTable' => (bool)($input['hasTable'] ?? false),
            'hasFan' => (bool)($input['hasFan'] ?? false),
            'hasWaterSupply' => (bool)($input['hasWaterSupply'] ?? false),
            'hasShutter' => (bool)($input['hasShutter'] ?? false),
            'powerPhase' => trim($input['powerPhase'] ?? 'Single Phase'),
            'contactPhone' => $sellerPhone,
            'sellerName' => $sellerName,
            'sellerPhone' => $sellerPhone,
            'sellerEmail' => $sellerEmail,
            'imageKeys' => is_array($input['imageKeys'] ?? null) && count($input['imageKeys']) > 0 ? $input['imageKeys'] : ['house_1'],
            'imageUrls' => $finalImageUrls,
            'imageUrl' => $finalImageUrl,
            'customImageBase64' => $finalBase64,
            'amenities' => is_array($input['amenities'] ?? null) ? $input['amenities'] : ['24x7 Security', 'Power Backup'],
            'agent' => [
                'id' => $isUserSubmission ? ('user_' . time()) : 'admin_agent',
                'name' => $sellerName,
                'agencyName' => $isUserSubmission ? 'Direct Owner' : 'mithraads.com',
                'phone' => $sellerPhone,
                'email' => !empty($sellerEmail) ? $sellerEmail : ($fromAdmin ? 'info@mithraads.com' : 'user@mithraads.com')
            ],
            'postedDate' => date('c'),
            'status' => $status,
            'isFavorite' => false,
            'isVerified' => $isVerified,
            'isFeatured' => isset($input['isFeatured']) ? (bool)$input['isFeatured'] : false,
            'isUserPosted' => $isUserPosted,
            'isPremium' => $isPremium,
            'views' => 1,
            'enquiries' => 0
        ];

        // Save to DB
        savePropertyToDb($newProperty);

        // Hybrid Moderation & Enterprise Metadata Persistence
        $modResult = [
            'status' => $status,
            'moderation_status' => $status === 'active' ? 'approved' : $status,
            'approval_method' => $fromAdmin ? 'admin' : 'manual',
            'isVerified' => $isVerified,
            'risk_score' => 0,
            'reasons' => [$fromAdmin ? 'Published directly by admin' : 'Standard submission'],
            'expiry_at' => gmdate('Y-m-d H:i:s', strtotime('+45 days')),
        ];
        if ($isUserSubmission) {
            $modResult = evaluateAdForModeration($pdo, $newProperty);
            $status = $modResult['status'];
            $isVerified = $modResult['isVerified'];
            $newProperty['status'] = $status;
            $newProperty['isVerified'] = $isVerified;
            $newProperty['moderation_status'] = $modResult['moderation_status'];
            $newProperty['approval_method'] = $modResult['approval_method'];
            $newProperty['risk_score'] = $modResult['risk_score'];
            updatePropertyInDb($newId, ['status' => $status, 'isVerified' => $isVerified]);
        }

        if ($pdo) {
            try {
                $nowUtc = gmdate('Y-m-d H:i:s');
                $approvedAt = ($status === 'active') ? $nowUtc : null;
                $promoType = !empty($newProperty['isFeatured']) ? 'featured' : (!empty($newProperty['isPremium']) ? 'premium' : 'free');
                $pdo->prepare("UPDATE `properties` SET `category_id` = ?, `subcategory` = ?, `state_id` = ?, `district_id` = ?, `city_id` = ?, `locality` = ?, `promotion_type` = ?, `moderation_status` = ?, `approval_method` = ?, `approved_by` = ?, `approved_at` = ?, `risk_score` = ?, `expiry_at` = ? WHERE `id` = ?")
                    ->execute([
                        $input['category_id'] ?? strtolower($rawType),
                        $input['rentalSubType'] ?? ($input['subcategory'] ?? null),
                        !empty($input['state_id']) ? (int)$input['state_id'] : null,
                        !empty($input['district_id']) ? (int)$input['district_id'] : null,
                        !empty($input['city_id']) ? (int)$input['city_id'] : null,
                        $input['locality'] ?? ($input['landmark'] ?? null),
                        $promoType,
                        $modResult['moderation_status'],
                        $modResult['approval_method'],
                        $fromAdmin ? ($actor['id'] ?? 'staff_super_1') : null,
                        $approvedAt,
                        (int)$modResult['risk_score'],
                        $modResult['expiry_at'],
                        $newId
                    ]);
                $pdo->prepare("INSERT INTO `ad_status_history` (`ad_id`, `old_status`, `new_status`, `reason`, `changed_by`, `created_at`) VALUES (?, 'draft', ?, ?, ?, ?)")
                    ->execute([$newId, $status, implode('; ', $modResult['reasons']), $fromAdmin ? ($actor['id'] ?? 'admin') : 'system_moderation', $nowUtc]);
                $pdo->prepare("INSERT INTO `ad_moderation_logs` (`ad_id`, `moderator_id`, `decision`, `approval_method`, `reason`, `risk_score`, `created_at`) VALUES (?, ?, ?, ?, ?, ?, ?)")
                    ->execute([$newId, $fromAdmin ? ($actor['id'] ?? 'admin') : 'auto_engine', $modResult['moderation_status'], $modResult['approval_method'], implode('; ', $modResult['reasons']), (int)$modResult['risk_score'], $nowUtc]);

                if (!empty($input['customFields']) && is_array($input['customFields'])) {
                    $cfIns = $pdo->prepare("INSERT INTO `ad_custom_values` (`ad_id`, `custom_field_id`, `value`) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE `value` = VALUES(`value`)");
                    foreach ($input['customFields'] as $fieldId => $val) {
                        if ($fieldId === '') continue;
                        $cfIns->execute([$newId, (string)$fieldId, is_array($val) ? json_encode($val, JSON_UNESCAPED_UNICODE) : (string)$val]);
                    }
                }
                if ($fromAdmin) {
                    logAudit($pdo, $actor, 'create_ad', 'ads', 'ad', $newId, null, ['title' => $newProperty['title'], 'status' => $status]);
                }
            } catch (Exception $e) {}
        }

        // Save to JSON (as backup)
        $properties = readJsonStorage('properties.json');
        array_unshift($properties, $newProperty);
        writeJsonStorage('properties.json', $properties);

        // If user submitted & routed to manual review, send high-priority Pending Notification + FCM
        if ($isUserSubmission && $status === 'pending') {
            $formattedPrice = '₹' . number_format($newProperty['price']);
            $newNotif = [
                'id' => 'notif_' . time() . '_' . rand(100, 999),
                'type' => 'new_property_ad',
                'title' => 'Pending Ad Review Required!',
                'message' => "{$sellerName} ({$sellerPhone}) posted '{$newProperty['title']}' ({$formattedPrice}). Risk Score: {$modResult['risk_score']} (" . implode(', ', $modResult['reasons']) . ").",
                'propertyId' => $newId,
                'propertyTitle' => $newProperty['title'],
                'sellerName' => $sellerName,
                'sellerPhone' => $sellerPhone,
                'price' => $newProperty['price'],
                'propertyType' => $newProperty['propertyType'],
                'location' => $newProperty['location'],
                'timestamp' => date('c'),
                'isRead' => false,
                'status' => 'pending'
            ];

            // Save notification to JSON
            $notifsFile = DATA_DIR . '/notifications.json';
            $notifs = file_exists($notifsFile) ? json_decode(file_get_contents($notifsFile), true) : [];
            if (!is_array($notifs)) $notifs = [];
            array_unshift($notifs, $newNotif);
            file_put_contents($notifsFile, json_encode(array_values($notifs), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

            // Save notification to DB
            if ($pdo) {
                try {
                    $nStmt = $pdo->prepare("INSERT INTO `notifications` (`id`, `type`, `title`, `message`, `propertyId`, `propertyTitle`, `sellerName`, `sellerPhone`, `price`, `propertyType`, `location`, `isRead`, `status`, `timestamp`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                    $nStmt->execute([
                        $newNotif['id'], $newNotif['type'], $newNotif['title'], $newNotif['message'],
                        $newNotif['propertyId'], $newNotif['propertyTitle'], $newNotif['sellerName'],
                        $newNotif['sellerPhone'], $newNotif['price'], $newNotif['propertyType'],
                        $newNotif['location'], 0, 'pending', $newNotif['timestamp']
                    ]);
                } catch (Exception $e) {}
            }

            // Emit real-time event to Super Admin immediately!
            emitRealtimeEvent('admin', 'new_pending_ad', [
                'property' => $newProperty,
                'notification' => $newNotif,
                'timestamp' => date('c')
            ]);

            // Trigger high-priority FCM push notification with loud call/alarm ringtone to Super Admin!
            try {
                require_once __DIR__ . '/fcm_service.php';
                sendAdminNewAdNotification($newProperty);
            } catch (Exception $e) {
                error_log('FCM dispatch error: ' . $e->getMessage());
            }
        } elseif ($isUserSubmission && $status === 'active') {
            emitRealtimeEvent('admin', 'new_auto_approved_ad', [
                'property' => $newProperty,
                'moderation' => $modResult,
                'timestamp' => date('c')
            ]);
        }

        $successMsg = $isUserSubmission
            ? ($status === 'active'
                ? 'Your ad passed automated checks and is now live!'
                : 'Your ad has been submitted and queued for manual review.')
            : 'Ad created successfully!';

        sendResponse([
            'success' => true,
            'message' => $successMsg,
            'property' => $newProperty,
            'moderation' => $modResult,
            'isPendingApproval' => ($isUserSubmission && $status === 'pending')
        ], 201);
        break;

    case 'PUT':
        $pdo = getDbConnection();
        $actor = $pdo ? requirePermission($pdo, 'ads', 'edit') : null;
        $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
        $id = $input['id'] ?? $_GET['id'] ?? null;

        if (!$id) {
            sendResponse(['success' => false, 'message' => 'Property ID is required'], 400);
        }

        // Process images if updated
        if (!empty($input['customImageBase64']) || !empty($input['imageUrl']) || !empty($input['imageUrls'])) {
            $imgResult = processPropertyImage($input, $id);
            $input['imageUrls'] = $imgResult['imageUrls'];
            $input['imageUrl'] = $imgResult['imageUrl'];
        }

        // Update in DB
        updatePropertyInDb($id, $input);
        if ($pdo) {
            try {
                if (isset($input['status'])) {
                    $newSt = strtolower(trim($input['status']));
                    $pdo->prepare("UPDATE `properties` SET `moderation_status` = ? WHERE `id` = ?")->execute([$newSt === 'active' ? 'approved' : $newSt, $id]);
                    $pdo->prepare("INSERT INTO `ad_status_history` (`ad_id`, `old_status`, `new_status`, `reason`, `changed_by`, `created_at`) VALUES (?, NULL, ?, 'Updated via PUT API', ?, ?)")
                        ->execute([$id, $newSt, $actor['id'] ?? 'admin', gmdate('Y-m-d H:i:s')]);
                }
                logAudit($pdo, $actor, 'update_ad', 'ads', 'ad', (string)$id, null, array_intersect_key($input, array_flip(['title', 'price', 'status', 'location', 'propertyType', 'isFeatured', 'isPremium'])));
            } catch (Exception $e) {}
        }

        // Update in JSON (backup)
        $properties = readJsonStorage('properties.json');
        $foundIndex = -1;
        foreach ($properties as $idx => $p) {
            if ($p['id'] == $id) {
                $foundIndex = $idx;
                break;
            }
        }

        if ($foundIndex !== -1) {
            foreach ($input as $k => $v) {
                if ($k !== 'id') {
                    if ($k === 'agent_agencyName' && is_array($properties[$foundIndex]['agent'] ?? null)) {
                        $properties[$foundIndex]['agent']['agencyName'] = $v;
                    } else {
                        $properties[$foundIndex][$k] = $v;
                    }
                }
            }
            writeJsonStorage('properties.json', $properties);
        }

        // Sync notification if status changed
        if (isset($input['status'])) {
            syncNotificationStatus($id, $input['status'] === 'active' ? 'approved' : $input['status']);
        }

        $updatedProp = $foundIndex !== -1 ? $properties[$foundIndex] : $input;
        sendResponse([
            'success' => true,
            'message' => 'Ad updated successfully!',
            'property' => $updatedProp
        ]);
        break;

    case 'DELETE':
        $pdo = getDbConnection();
        $actor = $pdo ? requirePermission($pdo, 'ads', 'delete') : null;
        $id = $_GET['id'] ?? null;
        if (!$id) {
            $input = json_decode(file_get_contents('php://input'), true);
            $id = $input['id'] ?? null;
        }

        if (!$id) {
            sendResponse(['success' => false, 'message' => 'Property ID is required'], 400);
        }

        // Delete from DB
        $dbDeleted = deletePropertyFromDb($id);
        if ($pdo && $dbDeleted) {
            try {
                $pdo->prepare("INSERT INTO `ad_status_history` (`ad_id`, `old_status`, `new_status`, `reason`, `changed_by`, `created_at`) VALUES (?, NULL, 'deleted', 'Deleted by admin', ?, ?)")
                    ->execute([$id, $actor['id'] ?? 'admin', gmdate('Y-m-d H:i:s')]);
                logAudit($pdo, $actor, 'delete_ad', 'ads', 'ad', (string)$id, null, ['deleted' => true]);
            } catch (Exception $e) {}
        }

        // Delete from JSON
        $properties = readJsonStorage('properties.json');
        $initialCount = count($properties);
        $properties = array_filter($properties, function ($p) use ($id) {
            return $p['id'] != $id;
        });
        $jsonDeleted = count($properties) !== $initialCount;

        if (!$dbDeleted && !$jsonDeleted) {
            sendResponse(['success' => false, 'message' => 'Property not found'], 404);
        }

        if ($jsonDeleted) {
            writeJsonStorage('properties.json', array_values($properties));
        }
        syncNotificationStatus($id, 'deleted');

        sendResponse([
            'success' => true,
            'message' => 'Ad deleted successfully!'
        ]);
        break;

    default:
        sendResponse(['success' => false, 'message' => 'Method not allowed'], 405);
}
