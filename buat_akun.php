<?php
require_once __DIR__ . '/session.php';

if (sudah_login()) {
    header('Location: dashboard.php');
    exit;
}

$errors = [];
$nama = trim($_POST['nama'] ?? '');
$username = trim($_POST['username'] ?? '');

if (!buat_akun_terkunci() && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = (string) ($_POST['password'] ?? '');
    $konfirmasi = (string) ($_POST['konfirmasi'] ?? '');

    if (!csrf_valid()) {
        $errors[] = 'Sesi formulir kedaluwarsa. Silakan coba lagi.';
    }
    if ($nama === '' || mb_strlen($nama) > 100) {
        $errors[] = 'Nama wajib diisi (maks. 100 karakter).';
    }
    if (!preg_match('/^[A-Za-z0-9_.]{3,30}$/', $username)) {
        $errors[] = 'Username 3–30 karakter: huruf, angka, titik, atau garis bawah.';
    }
    if (strlen($password) < 6) {
        $errors[] = 'Password minimal 6 karakter.';
    }
    if ($password !== $konfirmasi) {
        $errors[] = 'Konfirmasi password tidak sama.';
    }

    if (!$errors) {
        try {
            $stmt = db()->prepare('INSERT INTO users (username, password_hash, nama) VALUES (?, ?, ?)');
            $stmt->execute([$username, password_hash($password, PASSWORD_DEFAULT), $nama]);
            flash('Akun berhasil dibuat. Silakan masuk.');
            header('Location: login.php');
            exit;
        } catch (PDOException $ex) {
            $errors[] = $ex->getCode() === '23000'
                ? 'Username sudah dipakai, pilih yang lain.'
                : 'Gagal menyimpan akun. Coba lagi.';
        }
    }
}

render_header('Buat Akun', 'buat_akun.php');
?>
<div class="form-wrap">
    <div class="kartu kartu-form">
        <?php if (buat_akun_terkunci()): ?>
            <div class="ikon-besar">🔒</div>
            <h1>Pendaftaran ditutup</h1>
            <p class="muted">Pembuatan akun baru sedang dikunci oleh admin. Silakan masuk dengan akun yang sudah ada.</p>
            <a href="login.php" class="btn btn-primary btn-block">Ke halaman masuk</a>
        <?php else: ?>
            <h1>Buat akun</h1>
            <p class="muted">Gabung dan mulai pesan kopi dari awan.</p>
            <?php foreach ($errors as $err): ?>
                <div class="alert alert-error"><?= e($err) ?></div>
            <?php endforeach; ?>
            <form method="post" autocomplete="off">
                <?= csrf_field() ?>
                <label>Nama lengkap
                    <input type="text" name="nama" value="<?= e($nama) ?>" required maxlength="100">
                </label>
                <label>Username
                    <input type="text" name="username" value="<?= e($username) ?>" required maxlength="30">
                </label>
                <label>Password
                    <input type="password" name="password" required minlength="6">
                </label>
                <label>Ulangi password
                    <input type="password" name="konfirmasi" required minlength="6">
                </label>
                <button type="submit" class="btn btn-primary btn-block">Daftar</button>
            </form>
            <p class="form-catatan">Sudah punya akun? <a href="login.php">Masuk</a></p>
        <?php endif; ?>
    </div>
</div>
<?php render_footer();
