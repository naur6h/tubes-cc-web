<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

header('Content-Type: text/plain; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate');

$instanceId = get_instance_id();

// Opsional: cek koneksi DB saat dipanggil dengan /health.php?db=1
if (isset($_GET['db']) && $_GET['db'] === '1') {
    try {
        $pdo = get_db();
        $pdo->query('SELECT 1');
        http_response_code(200);
        echo "OK - Instance {$instanceId} | DB: Connected\n";
    } catch (Throwable $e) {
        http_response_code(503);
        echo "ERROR - Instance {$instanceId} | DB: Disconnected\n";
    }
    exit;
}

http_response_code(200);
echo "OK - Instance {$instanceId}\n";
