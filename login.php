<?php
require_once __DIR__ . '/session.php';

if (sudah_login()) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
$username = trim($_POST['username'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = (string) ($_POST['password'] ?? '');
    if (!csrf_valid()) {
        $error = 'Sesi formulir kedaluwarsa. Silakan coba lagi.';
    } else {
        $stmt = db()->prepare('SELECT id, username, password_hash, nama FROM users WHERE username = ?');
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int) $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['nama'] = $user['nama'];
            $_SESSION['login_di_server'] = SERVER_ID;
            flash('Selamat datang kembali, ' . $user['nama'] . '!');
            header('Location: dashboard.php');
            exit;
        }
        $error = 'Username atau password salah.';
    }
}

render_header('Masuk', 'login.php');
?>
<div class="form-wrap">
    <div class="kartu kartu-form">
        <div class="ikon-besar"><?= logo_svg(56) ?></div>
        <h1>Masuk</h1>
        <p class="muted">Barista <?= e(SERVER_ID) ?> siap melayani pesananmu.</p>
        <?php if ($error): ?>
            <div class="alert alert-error"><?= e($error) ?></div>
        <?php endif; ?>
        <form method="post">
            <?= csrf_field() ?>
            <label>Username
                <input type="text" name="username" value="<?= e($username) ?>" required autofocus>
            </label>
            <label>Password
                <input type="password" name="password" required>
            </label>
            <button type="submit" class="btn btn-primary btn-block">Masuk</button>
        </form>
        <?php if (!buat_akun_terkunci()): ?>
            <p class="form-catatan">Belum punya akun? <a href="buat_akun.php">Buat akun</a></p>
        <?php endif; ?>
    </div>
</div>
<?php render_footer();
