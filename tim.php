<?php
require_once __DIR__ . '/session.php';
wajib_login();

$anggota = db()->query('SELECT nama, nim, peran_cafe, peran_cloud FROM anggota ORDER BY id')->fetchAll();

function inisial(string $nama): string
{
    $kata = preg_split('/\s+/', trim($nama));
    $hasil = '';
    foreach (array_slice($kata, 0, 2) as $k) {
        $hasil .= mb_strtoupper(mb_substr($k, 0, 1));
    }
    return $hasil;
}

render_header('Tim', 'tim.php');
?>
<div class="judul-seksi">
    <h1>Tim Cloud Café</h1>
    <p class="muted">Orang-orang di balik kafe, dan di balik infrastrukturnya.</p>
</div>

<?php if (!$anggota): ?>
    <div class="kartu kosong">Belum ada data anggota di tabel <code>anggota</code>.</div>
<?php else: ?>
    <div class="grid grid-3">
        <?php foreach ($anggota as $i => $a): ?>
            <div class="kartu kartu-tim">
                <div class="avatar avatar-<?= $i % 4 ?>"><?= e(inisial($a['nama'])) ?></div>
                <h3><?= e($a['nama']) ?></h3>
                <div class="nim"><?= e($a['nim']) ?></div>
                <div class="peran">
                    <span class="tag tag-kopi">☕ <?= e($a['peran_cafe']) ?></span>
                    <span class="tag tag-awan">☁️ <?= e($a['peran_cloud']) ?></span>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<?php render_footer();
