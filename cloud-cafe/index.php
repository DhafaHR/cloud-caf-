<?php
require_once __DIR__ . '/session.php';

$jumlahMenu = 0;
$menuUnggulan = [];
$dbError = false;
try {
    $jumlahMenu = (int) db()->query('SELECT COUNT(*) FROM menu')->fetchColumn();
    $menuUnggulan = db()->query('SELECT nama, harga FROM menu ORDER BY id LIMIT 6')->fetchAll();
} catch (PDOException $ex) {
    $dbError = true;
}

render_header('Beranda', 'index.php');
?>
<section class="hero">
    <div class="hero-teks">
        <span class="chip">☁️ Disajikan dari awan</span>
        <h1>Kopi hangat,<br><em>dilayani dua barista</em> di atas awan.</h1>
        <p class="lead">Cloud Café adalah kafe virtual yang berjalan di dua web server di belakang load balancer.
            Setiap kali halaman dimuat, lihat siapa barista yang melayanimu.</p>
        <div class="hero-aksi">
            <?php if (sudah_login()): ?>
                <a href="dashboard.php" class="btn btn-primary">Buka Dashboard</a>
                <a href="pesan.php" class="btn btn-ghost">Pesan Sekarang</a>
            <?php else: ?>
                <a href="login.php" class="btn btn-primary">Masuk</a>
                <?php if (!buat_akun_terkunci()): ?>
                    <a href="buat_akun.php" class="btn btn-ghost">Buat Akun</a>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
    <div class="hero-kartu">
        <div class="kartu kartu-server">
            <div class="label">Server aktif</div>
            <div class="angka-besar">Barista <?= e(SERVER_ID) ?></div>
            <p class="muted">Muat ulang halaman untuk melihat load balancer bekerja.</p>
            <hr>
            <div class="label">Menu tersedia</div>
            <div class="angka-besar"><?= $dbError ? '—' : $jumlahMenu ?> <small>item</small></div>
            <p class="muted"><?= $dbError ? 'Database belum terhubung.' : 'Diambil langsung dari database MySQL.' ?></p>
        </div>
    </div>
</section>

<?php if ($menuUnggulan): ?>
<section>
    <div class="judul-seksi">
        <h2>Menu kami</h2>
        <p class="muted">Pilihan favorit pelanggan Cloud Café.</p>
    </div>
    <div class="grid grid-3">
        <?php foreach ($menuUnggulan as $m): ?>
            <div class="kartu kartu-menu">
                <div class="ikon-menu">☕</div>
                <h3><?= e($m['nama']) ?></h3>
                <div class="harga"><?= rupiah($m['harga']) ?></div>
            </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>
<?php render_footer();
