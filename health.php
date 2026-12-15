<?php
/**
 * Health check untuk ALB. Tanpa sesi, tanpa HTML.
 * 200 "OK" bila DB terhubung; 500 bila tidak.
 */
require_once __DIR__ . '/config.php';

header('Content-Type: text/plain; charset=utf-8');
header('Cache-Control: no-store');

try {
    db()->query('SELECT 1');
    http_response_code(200);
    echo 'OK';
} catch (Throwable $ex) {
    http_response_code(500);
    echo 'DB ERROR';
}
