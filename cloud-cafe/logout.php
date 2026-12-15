<?php
require_once __DIR__ . '/session.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valid()) {
    header('Location: ' . (sudah_login() ? 'dashboard.php' : 'index.php'));
    exit;
}

$_SESSION = [];
$p = session_get_cookie_params();
setcookie(session_name(), '', [
    'expires'  => time() - 3600,
    'path'     => $p['path'],
    'secure'   => $p['secure'],
    'httponly' => $p['httponly'],
    'samesite' => $p['samesite'] ?: 'Lax',
]);
session_destroy();

session_start();
flash('Kamu sudah keluar. Sampai jumpa lagi!', 'info');
header('Location: login.php');
exit;
