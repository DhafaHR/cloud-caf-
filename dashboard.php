<?php
require_once __DIR__ . '/session.php';
wajib_login();

$jam = (int) date('G');
$sapaan = $jam < 11 ? 'Selamat pagi' : ($jam < 15 ? 'Selamat siang' : ($jam < 18 ? 'Selamat sore' : 'Selamat malam'));

$stmt = db()->prepare('SELECT COUNT(*) AS n, COALESCE(SUM(jumlah), 0) AS item FROM pesanan WHERE user_id = ?');
$stmt->execute([$_SESSION['user_id']]);
$saya = $stmt->fetch();
$jumlahMenu = (int) db()->query('SELECT COUNT(*) FROM menu')->fetchColumn();
$totalPesanan = (int) db()->query('SELECT COUNT(*) FROM pesanan')->fetchColumn();

$fitur = [
    ['pesan.php', '🧾', 'Pesan Kopi', 'Pilih menu dan catat pesanan. Server yang mencatat ikut tersimpan.'],
    ['tim.php', '👥', 'Tim Kami', 'Kenali anggota tim beserta peran di kafe dan di cloud.'],
    ['statistik.php', '📊', 'Statistik Server', 'Lihat pembagian pesanan antara Barista 1 dan Barista 2.'],
    ['index.php', '🏠', 'Beranda', 'Halaman depan dengan penanda server dan jumlah menu.'],
    ['health.php', '💚', 'Health Check', 'Endpoint untuk ALB: membalas OK bila database terhubung.'],
];

render_header('Dashboard', 'dashboard.php');
?>
<section class="sapaan">
    <div>
        <span class="chip"><?= e($sapaan) ?> ☕</span>
        <h1>Halo, <?= e($_SESSION['nama']) ?>!</h1>
        <p class="lead">Kamu sedang dilayani oleh <b>Barista <?= e(SERVER_ID) ?></b>.
            <?php if (($_SESSION['login_di_server'] ?? SERVER_ID) !== SERVER_ID): ?>
                Kamu login lewat Barista <?= e($_SESSION['login_di_server']) ?>, tapi sesimu tetap aman karena disimpan di database bersama.
            <?php else: ?>
                Muat ulang halaman: sesimu tetap aktif walau server berganti.
            <?php endif; ?>
        </p>
    </div>
</section>

<section class="grid grid-3 statistik-mini">
    <div class="kartu stat"><div class="label">Pesanan saya</div><div class="angka-besar"><?= (int) $saya['n'] ?></div><small class="muted"><?= (int) $saya['item'] ?> item</small></div>
    <div class="kartu stat"><div class="label">Menu tersedia</div><div class="angka-besar"><?= $jumlahMenu ?></div><small class="muted">dari database</small></div>
    <div class="kartu stat"><div class="label">Total pesanan kafe</div><div class="angka-besar"><?= $totalPesanan ?></div><small class="muted">semua pelanggan</small></div>
</section>

<section>
    <div class="judul-seksi"><h2>Semua fitur</h2></div>
    <div class="grid grid-3">
        <?php foreach ($fitur as [$href, $ikon, $judul, $desk]): ?>
            <a class="kartu kartu-fitur" href="<?= $href ?>">
                <div class="ikon-fitur"><?= $ikon ?></div>
                <h3><?= $judul ?></h3>
                <p class="muted"><?= $desk ?></p>
                <span class="panah">→</span>
            </a>
        <?php endforeach; ?>
    </div>
</section>
<?php render_footer();
