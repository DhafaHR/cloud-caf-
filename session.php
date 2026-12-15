<?php
/**
 * Custom session handler: sesi disimpan di tabel `sessions` (MySQL bersama),
 * sehingga login tetap berlaku walau ALB memindahkan request ke server lain.
 *
 * Tabel: sessions(id VARCHAR(128) PK, data TEXT, last_access INT)
 */
require_once __DIR__ . '/config.php';

class DbSessionHandler implements SessionHandlerInterface
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function open(string $path, string $name): bool
    {
        return true;
    }

    public function close(): bool
    {
        return true;
    }

    public function read(string $id): string|false
    {
        $stmt = $this->pdo->prepare('SELECT data FROM sessions WHERE id = ?');
        $stmt->execute([$id]);
        $data = $stmt->fetchColumn();
        return $data === false ? '' : (string) $data;
    }

    public function write(string $id, string $data): bool
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO sessions (id, data, last_access) VALUES (?, ?, ?)
             ON DUPLICATE KEY UPDATE data = VALUES(data), last_access = VALUES(last_access)'
        );
        return $stmt->execute([$id, $data, time()]);
    }

    public function destroy(string $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM sessions WHERE id = ?');
        return $stmt->execute([$id]);
    }

    public function gc(int $max_lifetime): int|false
    {
        $stmt = $this->pdo->prepare('DELETE FROM sessions WHERE last_access < ?');
        $stmt->execute([time() - $max_lifetime]);
        return $stmt->rowCount();
    }
}

try {
    session_set_save_handler(new DbSessionHandler(db()), true);
} catch (PDOException $ex) {
    http_response_code(500);
    header('Content-Type: text/plain; charset=utf-8');
    exit('Database tidak dapat dihubungi. Coba lagi sebentar.');
}

session_name('CLOUDCAFESESS');
session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'httponly' => true,
    'samesite' => 'Lax',
    'secure'   => !empty($_SERVER['HTTPS']) || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https'),
]);
ini_set('session.use_strict_mode', '1');
ini_set('session.gc_maxlifetime', '7200');
session_start();

/* ---------- Helper sesi ---------- */

function sudah_login(): bool
{
    return isset($_SESSION['user_id']);
}

function wajib_login(): void
{
    if (!sudah_login()) {
        flash('Silakan masuk terlebih dahulu.', 'info');
        header('Location: login.php');
        exit;
    }
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function csrf_valid(): bool
{
    return isset($_POST['csrf'], $_SESSION['csrf']) && hash_equals($_SESSION['csrf'], (string) $_POST['csrf']);
}

function flash(string $pesan, string $tipe = 'sukses'): void
{
    $_SESSION['flash'][] = ['pesan' => $pesan, 'tipe' => $tipe];
}

function ambil_flash(): array
{
    $list = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $list;
}

require_once __DIR__ . '/layout.php';
