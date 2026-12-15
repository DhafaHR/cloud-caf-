<?php
/**
 * Cloud Café — konfigurasi utama.
 * Kredensial DB TIDAK disimpan di repo: dibaca dari /etc/cloudcafe/db.php
 * (berisi define DB_HOST, DB_USER, DB_PASS, DB_NAME).
 */

date_default_timezone_set('Asia/Jakarta');

$dbConfigFile = '/etc/cloudcafe/db.php';
if (!is_readable($dbConfigFile)) {
    http_response_code(500);
    header('Content-Type: text/plain; charset=utf-8');
    exit("Konfigurasi DB tidak ditemukan: $dbConfigFile");
}
require_once $dbConfigFile;

/*
 * Kunci halaman buat_akun.php.
 * Cara 1: ubah nilai di bawah menjadi true lalu commit + git pull di kedua server.
 * Cara 2 (tanpa commit): buat file penanda di tiap server:
 *         sudo touch /etc/cloudcafe/buat_akun_terkunci
 */
define('BUAT_AKUN_TERKUNCI', false);

function buat_akun_terkunci(): bool
{
    return BUAT_AKUN_TERKUNCI || file_exists('/etc/cloudcafe/buat_akun_terkunci');
}

/* Penanda server: isi file /etc/cloudcafe/server_id adalah "1" atau "2". */
$serverIdFile = '/etc/cloudcafe/server_id';
$serverId = is_readable($serverIdFile) ? trim((string) file_get_contents($serverIdFile)) : '';
define('SERVER_ID', $serverId !== '' ? substr($serverId, 0, 10) : '?');

/** Koneksi PDO tunggal (dibuat saat pertama dipakai). */
function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
            PDO::ATTR_TIMEOUT            => 3,
        ]);
    }
    return $pdo;
}

/** Escape HTML. */
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/** Format rupiah. */
function rupiah($angka): string
{
    return 'Rp ' . number_format((int) $angka, 0, ',', '.');
}
