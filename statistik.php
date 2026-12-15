<?php
require_once __DIR__ . '/session.php';
wajib_login();

$data = db()->query(
    'SELECT server_id, COUNT(*) AS jumlah_pesanan, COALESCE(SUM(jumlah), 0) AS total_item
     FROM pesanan GROUP BY server_id ORDER BY server_id'
)->fetchAll();

$total = array_sum(array_column($data, 'jumlah_pesanan'));
$maks = $data ? max(array_column($data, 'jumlah_pesanan')) : 0;

render_header('Statistik', 'statistik.php');
?>
<div class="judul-seksi">
    <h1>Statistik server</h1>
    <p class="muted">Jumlah pesanan yang dicatat oleh masing-masing web server. Bukti bahwa load balancer membagi beban.</p>
</div>

<?php if (!$data): ?>
    <div class="kartu kosong">Belum ada pesanan. <a href="pesan.php">Buat pesanan pertama</a>.</div>
<?php else: ?>
    <div class="grid grid-2">
        <div class="kartu">
            <h3>Pesanan per server</h3>
            <div class="chart">
                <?php foreach ($data as $d):
                    $persen = $total ? round($d['jumlah_pesanan'] / $total * 100) : 0;
                    $lebar = $maks ? max(4, round($d['jumlah_pesanan'] / $maks * 100)) : 0; ?>
                    <div class="bar-baris">
                        <div class="bar-label">Barista <?= e($d['server_id']) ?></div>
                        <div class="bar-track">
                            <div class="bar-isi server-<?= e($d['server_id']) ?>" style="width: <?= $lebar ?>%"></div>
                        </div>
                        <div class="bar-nilai"><?= (int) $d['jumlah_pesanan'] ?> <small>(<?= $persen ?>%)</small></div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="kartu">
            <h3>Rincian</h3>
            <table class="tabel">
                <thead><tr><th>Server</th><th>Pesanan</th><th>Total item</th></tr></thead>
                <tbody>
                <?php foreach ($data as $d): ?>
                    <tr>
                        <td><span class="tag tag-server server-<?= e($d['server_id']) ?>">Barista <?= e($d['server_id']) ?></span></td>
                        <td><?= (int) $d['jumlah_pesanan'] ?></td>
                        <td><?= (int) $d['total_item'] ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
                <tfoot><tr><th>Total</th><th><?= (int) $total ?></th><th><?= (int) array_sum(array_column($data, 'total_item')) ?></th></tr></tfoot>
            </table>
        </div>
    </div>
<?php endif; ?>
<?php render_footer();
