<?php
/** Template bersama: header (navbar) dan footer (penanda server). */

function logo_svg(int $size = 34): string
{
    return '<svg width="' . $size . '" height="' . $size . '" viewBox="0 0 48 48" aria-hidden="true">'
        . '<path d="M14 15c0-3.3 2.7-6 6-6 1.6-2.4 4.3-4 7.4-4 4.4 0 8 3.3 8.5 7.6 2.3.6 4 2.7 4 5.2 0 3-2.4 5.2-5.4 5.2H15.6c-2.6 0-4.6-2-4.6-4.5 0-2 1.3-3.6 3-4.2z" fill="#fff" opacity=".95"/>'
        . '<path d="M9 26h28v6c0 6.6-5.4 12-12 12h-4c-6.6 0-12-5.4-12-12v-6z" fill="#c8864a"/>'
        . '<path d="M37 28h2.5a4.5 4.5 0 010 9H36" fill="none" stroke="#c8864a" stroke-width="3" stroke-linecap="round"/>'
        . '</svg>';
}

function render_header(string $judul, string $aktif = ''): void
{
    $menu = sudah_login()
        ? ['dashboard.php' => 'Dashboard', 'pesan.php' => 'Pesan', 'tim.php' => 'Tim', 'statistik.php' => 'Statistik']
        : ['index.php' => 'Beranda', 'login.php' => 'Masuk'];
    if (!sudah_login() && !buat_akun_terkunci()) {
        $menu['buat_akun.php'] = 'Daftar';
    }
    ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($judul) ?> · Cloud Café</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>☕</text></svg>">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="bg-awan" aria-hidden="true"><span></span><span></span><span></span></div>
<header class="nav">
    <div class="wrap nav-inner">
        <a class="brand" href="<?= sudah_login() ? 'dashboard.php' : 'index.php' ?>">
            <?= logo_svg() ?><span>Cloud <b>Café</b></span>
        </a>
        <input type="checkbox" id="nav-toggle" class="nav-toggle" aria-label="Buka menu">
        <label for="nav-toggle" class="nav-burger" aria-hidden="true"><span></span></label>
        <nav class="nav-links">
            <?php foreach ($menu as $href => $label): ?>
                <a href="<?= $href ?>" class="<?= $aktif === $href ? 'aktif' : '' ?>"><?= $label ?></a>
            <?php endforeach; ?>
            <?php if (sudah_login()): ?>
                <form method="post" action="logout.php" class="nav-logout">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-ghost btn-sm">Keluar</button>
                </form>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main class="wrap konten">
    <?php foreach (ambil_flash() as $f): ?>
        <div class="alert alert-<?= e($f['tipe']) ?>"><?= e($f['pesan']) ?></div>
    <?php endforeach; ?>
<?php
}

function render_footer(): void
{
    ?>
</main>
<footer class="footer">
    <div class="wrap footer-inner">
        <div class="server-badge server-<?= e(SERVER_ID) ?>" title="Server yang melayani request ini">
            <span class="dot"></span> Dilayani oleh <b>Barista <?= e(SERVER_ID) ?></b>
        </div>
        <small>© <?= date('Y') ?> Cloud Café · Tugas Besar Komputasi Awan</small>
    </div>
</footer>
</body>
</html>
<?php
}
