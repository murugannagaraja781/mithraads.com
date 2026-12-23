<?php
/**
 * MithraAds.com - Complaints, Reported Users & Customer Support Ticketing API (Section 2H, 2K & 10)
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
    if ($action === 'public_faqs') {
        $faqs = $pdo->query("SELECT * FROM `faq_items` WHERE `is_active` = 1 ORDER BY `display_order` ASC")->fetchAll(PDO::FETCH_ASSOC);
        sendResponse(['success' => true, 'faqs' => $faqs]);
    }

    $staff = requirePermission($pdo, 'complaints', 'view');

    if ($action === 'thread') {
        $tid = trim((string)($_GET['ticket_id'] ?? ''));
        $tStmt = $pdo->prepare("SELECT * FROM `support_tickets` WHERE `id` = ? LIMIT 1");
        $tStmt->execute([$tid]);
        $ticket = $tStmt->fetch(PDO::FETCH_ASSOC);
        $mStmt = $pdo->prepare("SELECT * FROM `ticket_messages` WHERE `ticket_id` = ? ORDER BY `created_at` ASC");
        $mStmt->execute([$tid]);
        sendResponse(['success' => true, 'ticket' => $ticket, 'messages' => $mStmt->fetchAll(PDO::FETCH_ASSOC)]);
    }

    $status = strtolower(trim((string)($_GET['status'] ?? 'all')));
    $kind = strtolower(trim((string)($_GET['kind'] ?? 'all')));

    $where = [];
    $params = [];
    if ($status !== 'all') { $where[] = "t.`status` = ?"; $params[] = $status; }
    if ($kind !== 'all') { $where[] = "t.`ticket_kind` = ?"; $params[] = $kind; }
    $wSql = $where ? ('WHERE ' . implode(' AND ', $where)) : '';

    $st = $pdo->prepare("SELECT t.*, s.`full_name` AS `assigned_staff_name` FROM `support_tickets` t LEFT JOIN `staff` s ON s.`id` = t.`assigned_staff_id` {$wSql} ORDER BY FIELD(t.`status`,'escalated','open','assigned','in_progress','waiting_user','resolved','closed'), t.`created_at` DESC LIMIT 200");
    $st->execute($params);
    $tickets = $st->fetchAll(PDO::FETCH_ASSOC);

    $faqs = $pdo->query("SELECT * FROM `faq_items` ORDER BY `display_order` ASC")->fetchAll(PDO::FETCH_ASSOC);
    $reportedAds = $pdo->query("SELECT `id`, `title`, `sellerName`, `sellerPhone`, `reported_count`, `status` FROM `properties` WHERE COALESCE(`reported_count`, 0) > 0 AND `deleted_at` IS NULL ORDER BY `reported_count` DESC LIMIT 100")->fetchAll(PDO::FETCH_ASSOC);

    sendResponse([
        'success' => true,
        'tickets' => $tickets,
        'faqs' => $faqs,
        'reported_ads' => $reportedAds
    ]);
} elseif ($method === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
    if (empty($action) && !empty($input['action'])) $action = (string)$input['action'];

    // Public report/support submission endpoint
    if ($action === 'public_submit') {
        $subj = trim((string)($input['subject'] ?? 'User Enquiry'));
        $desc = trim((string)($input['description'] ?? ''));
        if ($desc === '') sendResponse(['success' => false, 'message' => 'Description is required.'], 400);
        $tid = 'tkt_' . bin2hex(random_bytes(5));
        $num = 'MA-' . rand(100000, 999999);
        $adId = trim((string)($input['ad_id'] ?? ''));
        $kind = trim((string)($input['ticket_kind'] ?? ($adId !== '' ? 'complaint' : 'support')));
        $pdo->prepare("INSERT INTO `support_tickets` (`id`, `ticket_number`, `ticket_kind`, `user_name`, `user_phone`, `ad_id`, `category`, `subject`, `description`, `priority`, `status`, `created_at`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'high', 'open', ?)")
            ->execute([$tid, $num, $kind, trim((string)($input['user_name'] ?? 'Guest')), trim((string)($input['user_phone'] ?? '')), $adId ?: null, trim((string)($input['category'] ?? 'General')), $subj, $desc, gmdate('Y-m-d H:i:s')]);
        if ($adId !== '') {
            $pdo->prepare("UPDATE `properties` SET `reported_count` = COALESCE(`reported_count`, 0) + 1 WHERE `id` = ?")->execute([$adId]);
        }
        sendResponse(['success' => true, 'message' => "Submitted cleanly (Ticket {$num}).", 'ticket_number' => $num]);
    }

    if ($action === 'create_ticket') {
        $staff = requirePermission($pdo, 'support_tickets', 'create');
        $subj = trim((string)($input['subject'] ?? ''));
        if ($subj === '') sendResponse(['success' => false, 'message' => 'Subject is required.'], 400);
        $tid = 'tkt_' . bin2hex(random_bytes(5));
        $num = 'MA-' . rand(100000, 999999);
        $pdo->prepare("INSERT INTO `support_tickets` (`id`, `ticket_number`, `ticket_kind`, `user_name`, `user_phone`, `ad_id`, `category`, `subject`, `description`, `priority`, `status`, `assigned_staff_id`, `created_at`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)")
            ->execute([
                $tid, $num,
                trim((string)($input['ticket_kind'] ?? 'support')),
                trim((string)($input['user_name'] ?? 'Customer')),
                trim((string)($input['user_phone'] ?? '')),
                !empty($input['ad_id']) ? trim((string)$input['ad_id']) : null,
                trim((string)($input['category'] ?? 'General Enquiry')),
                $subj,
                trim((string)($input['description'] ?? '')),
                strtolower(trim((string)($input['priority'] ?? 'medium'))),
                !empty($input['assigned_staff_id']) ? 'assigned' : 'open',
                !empty($input['assigned_staff_id']) ? trim((string)$input['assigned_staff_id']) : null,
                gmdate('Y-m-d H:i:s')
            ]);
        logAudit($pdo, $staff, 'create_ticket', 'support_tickets', 'ticket', $tid, null, ['ticket_number' => $num]);
        sendResponse(['success' => true, 'message' => "Ticket {$num} created.", 'id' => $tid]);
    }

    if ($action === 'reply_ticket') {
        $staff = requirePermission($pdo, 'support_tickets', 'edit');
        $tid = trim((string)($input['ticket_id'] ?? ''));
        $msg = trim((string)($input['message'] ?? ''));
        if ($tid === '' || $msg === '') sendResponse(['success' => false, 'message' => 'Ticket and message are required.'], 400);
        $isInt = !empty($input['is_internal']) ? 1 : 0;
        $pdo->prepare("INSERT INTO `ticket_messages` (`ticket_id`, `sender_name`, `sender_type`, `is_internal`, `message`, `created_at`) VALUES (?, ?, 'staff', ?, ?, ?)")
            ->execute([$tid, $staff['full_name'] ?? $staff['username'], $isInt, $msg, gmdate('Y-m-d H:i:s')]);
        if (!empty($input['status'])) {
            $stVal = strtolower(trim((string)$input['status']));
            $resAt = in_array($stVal, ['resolved', 'closed'], true) ? gmdate('Y-m-d H:i:s') : null;
            $pdo->prepare("UPDATE `support_tickets` SET `status` = ?, `resolved_at` = COALESCE(?, `resolved_at`) WHERE `id` = ?")->execute([$stVal, $resAt, $tid]);
        }
        logAudit($pdo, $staff, 'reply_ticket', 'support_tickets', 'ticket', $tid, null, ['internal' => $isInt]);
        sendResponse(['success' => true, 'message' => 'Reply added cleanly.']);
    }

    if ($action === 'update_ticket') {
        $staff = requirePermission($pdo, 'support_tickets', 'edit');
        $tid = trim((string)($input['id'] ?? ''));
        $stVal = strtolower(trim((string)($input['status'] ?? 'in_progress')));
        $resAt = in_array($stVal, ['resolved', 'closed'], true) ? gmdate('Y-m-d H:i:s') : null;
        $pdo->prepare("UPDATE `support_tickets` SET `status` = ?, `assigned_staff_id` = COALESCE(NULLIF(?, ''), `assigned_staff_id`), `priority` = COALESCE(NULLIF(?, ''), `priority`), `resolved_at` = COALESCE(?, `resolved_at`) WHERE `id` = ?")
            ->execute([$stVal, trim((string)($input['assigned_staff_id'] ?? '')), trim((string)($input['priority'] ?? '')), $resAt, $tid]);
        logAudit($pdo, $staff, 'update_ticket', 'support_tickets', 'ticket', $tid, null, $input);
        sendResponse(['success' => true, 'message' => "Ticket updated to {$stVal}."]);
    }

    if ($action === 'save_faq') {
        $staff = requirePermission($pdo, 'support_tickets', 'create');
        $q = trim((string)($input['question'] ?? ''));
        $a = trim((string)($input['answer'] ?? ''));
        if ($q === '' || $a === '') sendResponse(['success' => false, 'message' => 'Question and answer are required.'], 400);
        $fid = trim((string)($input['id'] ?? ('faq_' . substr(md5($q . time()), 0, 8))));
        $pdo->prepare("INSERT INTO `faq_items` (`id`, `category`, `question`, `answer`, `display_order`, `is_active`) VALUES (?, ?, ?, ?, ?, 1) ON DUPLICATE KEY UPDATE `category`=VALUES(`category`), `question`=VALUES(`question`), `answer`=VALUES(`answer`)")
            ->execute([$fid, trim((string)($input['category'] ?? 'General')), $q, $a, (int)($input['display_order'] ?? 10)]);
        logAudit($pdo, $staff, 'save_faq', 'support_tickets', 'faq', $fid);
        sendResponse(['success' => true, 'message' => 'FAQ saved cleanly.']);
    }

    if ($action === 'delete_faq') {
        $staff = requirePermission($pdo, 'support_tickets', 'delete');
        $fid = trim((string)($input['id'] ?? ''));
        $pdo->prepare("DELETE FROM `faq_items` WHERE `id` = ?")->execute([$fid]);
        sendResponse(['success' => true, 'message' => 'FAQ deleted.']);
    }

    sendResponse(['success' => false, 'message' => 'Unsupported action'], 400);
} else {
    sendResponse(['success' => false, 'message' => 'Method not allowed'], 405);
}
