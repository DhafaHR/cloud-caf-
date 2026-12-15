<?php
require_once __DIR__ . '/session.php';
wajib_login();

$menu = db()->query('SELECT id, nama, harga FROM menu ORDER BY id')->fetchAll();
$menuById = array_column($menu, null, 'id');
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $menuId = (int) ($_POST['menu_id'] ?? 0);
    $jumlah = (int) ($_POST['jumlah'] ?? 0);

    if (!csrf_valid()) {
        $errors[] = 'Sesi formulir kedaluwarsa. Silakan coba lagi.';
    }
    if (!isset($menuById[$menuId])) {
        $errors[] = 'Pilih salah satu menu.';
    }
    if ($jumlah < 1 || $jumlah > 50) {
        $errors[] = 'Jumlah harus antara 1 dan 50.';
    }

    if (!$errors) {
        $stmt = db()->prepare(
            'INSERT INTO pesanan (user_id, menu_id, jumlah, server_id, dibuat_pada) VALUES (?, ?, ?, ?, NOW())'
        );
        $stmt->execute([$_SESSION['user_id'], $menuId, $jumlah, SERVER_ID]);
        $m = $menuById[$menuId];
        flash(sprintf(
            'Pesanan #%d dicatat oleh Barista %s: %d × %s (%s).',
            db()->lastInsertId(), SERVER_ID, $jumlah, $m['nama'], rupiah($m['harga'] * $jumlah)
        ));
        header('Location: pesan.php');
        exit;
    }
}

$stmt = db()->prepare(
    'SELECT p.id, p.jumlah, p.server_id, p.dibuat_pada, m.nama, m.harga
     FROM pesanan p JOIN menu m ON m.id = p.menu_id
     WHERE p.user_id = ? ORDER BY p.id DESC LIMIT 10'
);
$stmt->execute([$_SESSION['user_id']]);
$riwayat = $stmt->fetchAll();

$pilihan = (int) ($_POST['menu_id'] ?? ($menu[0]['id'] ?? 0));

render_header('Pesan', 'pesan.php');
?>
<div class="judul-seksi">
    <h1>Pesan kopi</h1>
    <p class="muted">Pesananmu akan dicatat oleh <b>Barista <?= e(SERVER_ID) ?></b>.</p>
</div>

<?php foreach ($errors as $err): ?>
    <div class="alert alert-error"><?= e($err) ?></div>
<?php endforeach; ?>

<div class="layout-pesan">
    <form method="post" class="kartu">
        <?= csrf_field() ?>
        <?php if (!$menu): ?>
            <p class="kosong">Belum ada menu di database.</p>
        <?php else: ?>
            <div class="pilih-menu">
                <?php foreach ($menu as $m): ?>
                    <label class="opsi-menu">
                        <input type="radio" name="menu_id" value="<?= (int) $m['id'] ?>" <?= $pilihan === (int) $m['id'] ? 'checked' : '' ?>>
                        <span class="opsi-isi">
                            <span class="opsi-nama"><?= e($m['nama']) ?></span>
                            <span class="opsi-harga"><?= rupiah($m['harga']) ?></span>
                        </span>
                    </label>
                <?php endforeach; ?>
            </div>
            <div class="baris-pesan">
                <label class="jumlah">Jumlah
                    <input type="number" name="jumlah" value="<?= (int) ($_POST['jumlah'] ?? 1) ?>" min="1" max="50" required>
                </label>
                <button type="submit" class="btn btn-primary">Pesan sekarang</button>
            </div>
        <?php endif; ?>
    </form>

    <div class="kartu">
        <h3>Riwayat pesananmu</h3>
        <?php if (!$riwayat): ?>
            <p class="muted">Belum ada pesanan. Ayo pesan yang pertama!</p>
        <?php else: ?>
            <ul class="riwayat">
                <?php foreach ($riwayat as $r): ?>
                    <li>
                        <div>
                            <b><?= (int) $r['jumlah'] ?>× <?= e($r['nama']) ?></b>
                            <small class="muted">#<?= (int) $r['id'] ?> · <?= e(date('d M Y H:i', strtotime($r['dibuat_pada']))) ?></small>
                        </div>
                        <div class="kanan">
                            <span class="tag tag-server server-<?= e($r['server_id']) ?>">Barista <?= e($r['server_id']) ?></span>
                            <small><?= rupiah($r['harga'] * $r['jumlah']) ?></small>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
</div>
<?php render_footer();
