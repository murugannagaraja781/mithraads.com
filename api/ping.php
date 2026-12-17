<?php
if (function_exists('opcache_reset')) {
    @opcache_reset();
}
require_once __DIR__ . '/config.php';

$dbStatus = getDbConnection() !== null ? 'MySQL Connected' : 'JSON Storage Active';

sendResponse([
    'success' => true,
    'app' => 'mithraads.com Super Admin API',
    'version' => '2.0.0',
    'status' => 'online',
    'storage' => $dbStatus,
    'server_time' => date('Y-m-d H:i:s')
]);
