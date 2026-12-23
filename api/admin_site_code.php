<?php
/**
 * MithraAds.com - Admin Header, Footer, Meta Tags & Custom Code API (Section 2M SEO & Content)
 */

require_once __DIR__ . '/core/rbac.php';
require_once __DIR__ . '/core/site_custom_code.php';

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$action = $_GET['action'] ?? '';
$pdo = getDbConnection();
if ($pdo) {
    ensurePhase1Schema($pdo);
}

$robotsPath = __DIR__ . '/../robots.txt';

if ($method === 'GET') {
    $cfg = loadSiteCustomCode($pdo);

    if ($action === 'public') {
        sendResponse([
            'success' => true,
            'site_code' => $cfg
        ]);
    }

    if (!$pdo) {
        sendResponse(['success' => false, 'message' => 'Database connection required'], 503);
    }

    $staff = requirePermission($pdo, 'seo', 'view');
    $robotsTxt = file_exists($robotsPath) ? (string)file_get_contents($robotsPath) : '';

    sendResponse([
        'success' => true,
        'site_code' => $cfg,
        'robots_txt' => $robotsTxt
    ]);
} elseif ($method === 'POST') {
    if (!$pdo) {
        sendResponse(['success' => false, 'message' => 'Database connection required'], 503);
    }

    $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
    if (empty($action) && !empty($input['action'])) {
        $action = (string)$input['action'];
    }

    if ($action === 'save_robots') {
        $staff = requirePermission($pdo, 'seo', 'edit');
        $robots = (string)($input['robots_txt'] ?? '');
        if (trim($robots) === '') {
            sendResponse(['success' => false, 'message' => 'robots.txt content cannot be empty.'], 400);
        }
        $old = file_exists($robotsPath) ? (string)file_get_contents($robotsPath) : '';
        if (@file_put_contents($robotsPath, $robots) === false) {
            sendResponse(['success' => false, 'message' => 'Unable to write robots.txt on disk.'], 500);
        }
        logAudit($pdo, $staff, 'update_robots_txt', 'seo', 'file', 'robots.txt', ['length' => strlen($old)], ['length' => strlen($robots)]);
        sendResponse(['success' => true, 'message' => 'robots.txt saved cleanly.']);
    }

    if ($action === 'reset') {
        $staff = requirePermission($pdo, 'seo', 'edit');
        $old = loadSiteCustomCode($pdo);
        $clean = saveSiteCustomCode($pdo, getDefaultSiteCustomCode(), $staff['id']);
        logAudit($pdo, $staff, 'reset_site_custom_code', 'seo', 'site_custom_code', 'global', ['updated_at' => $old['updated_at'] ?? ''], ['reset' => true]);
        sendResponse(['success' => true, 'message' => 'Header, Footer & Custom Meta code reset to factory defaults.', 'site_code' => $clean]);
    }

    // Default / action=save
    $staff = requirePermission($pdo, 'seo', 'edit');
    $old = loadSiteCustomCode($pdo);
    $clean = saveSiteCustomCode($pdo, $input, $staff['id']);
    logAudit($pdo, $staff, 'update_site_custom_code', 'seo', 'site_custom_code', 'global', [
        'seo_title' => $old['seo_title'],
        'header_mode' => $old['header_custom_mode'],
        'footer_mode' => $old['footer_custom_mode'],
    ], [
        'seo_title' => $clean['seo_title'],
        'header_mode' => $clean['header_custom_mode'],
        'footer_mode' => $clean['footer_custom_mode'],
        'has_head_code' => trim($clean['custom_head_code']) !== '',
        'has_header_code' => trim($clean['custom_header_code']) !== '',
        'has_footer_code' => trim($clean['custom_footer_code']) !== '',
        'has_body_end_code' => trim($clean['custom_body_end_code']) !== '',
    ]);

    sendResponse([
        'success' => true,
        'message' => 'Header, Footer & Custom Meta settings saved and published live!',
        'site_code' => $clean
    ]);
} else {
    sendResponse(['success' => false, 'message' => 'Method not allowed'], 405);
}
