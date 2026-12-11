<?php
require_once 'koneksi.php';

if (!is_admin()) { http_response_code(403); exit('Akses ditolak.'); }

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM koleksi WHERE id = ?");
$stmt->execute([$id]);
$k = $stmt->fetch();
if (!$k) { set_flash('error', 'Koleksi tidak ditemukan.'); header('Location: koleksi.php'); exit; }

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(400); exit('Token tidak valid.');
    }

    $nama      = trim($_POST['nama_koleksi'] ?? '');
    $inventaris= trim($_POST['nomor_inventaris'] ?? '');
    $kategori  = $_POST['kategori'] ?? '';
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $fotoBaru  = $k['foto'];

    if ($nama === '' || $inventaris === '' || $deskripsi === ''
        || !in_array($kategori, ['cagar budaya', 'arsip', 'buku'], true)) {
        $error = 'Semua field wajib diisi dengan benar.';
    }

    // Cek nomor inventaris tidak dipakai koleksi lain
    if (!$error) {
        $cek = $pdo->prepare("SELECT id FROM koleksi WHERE nomor_inventaris = ? AND id <> ?");
        $cek->execute([$inventaris, $id]);
        if ($cek->fetch()) $error = 'Nomor inventaris sudah dipakai koleksi lain.';
    }

    // Upload foto baru (opsional)
    if (!$error && !empty($_FILES['foto']['name'])) {
        try {
            $fotoBaru = simpan_foto($_FILES['foto']) ?? $fotoBaru;
        } catch (RuntimeException $ex) {
            $error = $ex->getMessage();
        }
    }

    if (!$error) {
        $pdo->prepare("UPDATE koleksi
                       SET nama_koleksi=?, nomor_inventaris=?, kategori=?, deskripsi=?, foto=?
                       WHERE id=?")
            ->execute([$nama, $inventaris, $kategori, $deskripsi, $fotoBaru, $id]);

        if ($fotoBaru !== $k['foto']) hapus_foto($k['foto']);

        set_flash('ok', 'Koleksi berhasil diperbarui.');
        header("Location: koleksi.php#koleksi-$id");
        exit;
    }

    // tampilkan ulang input user kalau error
    $k = array_merge($k, [
        'nama_koleksi' => $nama, 'nomor_inventaris' => $inventaris,
        'kategori' => $kategori, 'deskripsi' => $deskripsi,
    ]);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Koleksi | Museum Mpu Tantular</title>
    <link rel="stylesheet" href="style.css?v=3">
</head>
<body class="collection-body">
<main class="collection-main">
    <div class="add-collection-content">
        <div class="add-form-heading">
            <span>KELOLA KATALOG</span>
            <h2>Edit Koleksi</h2>
        </div>

        <?php if ($error): ?><div class="flash error"><?= e($error) ?></div><?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="id" value="<?= (int)$k['id'] ?>">

            <div class="add-form-grid">
                <div class="add-form-group">
                    <label>Nama Koleksi</label>
                    <input type="text" name="nama_koleksi" value="<?= e($k['nama_koleksi']) ?>" required>
                </div>
                <div class="add-form-group">
                    <label>Nomor Inventaris</label>
                    <input type="text" name="nomor_inventaris" value="<?= e($k['nomor_inventaris']) ?>" required>
                </div>
                <div class="add-form-group">
                    <label>Kategori Koleksi</label>
                    <select name="kategori" required>
                        <?php foreach (['cagar budaya' => 'Cagar Budaya', 'arsip' => 'Arsip', 'buku' => 'Buku'] as $v => $l): ?>
                            <option value="<?= $v ?>" <?= $k['kategori'] === $v ? 'selected' : '' ?>><?= $l ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="add-form-group">
                    <label>Foto Koleksi (kosongkan jika tidak diganti)</label>
                    <?php if ($k['foto']): ?>
                        <img src="<?= foto_url($k['foto']) ?>" alt="" style="max-width:120px;display:block;margin-bottom:8px">
                    <?php endif; ?>
                    <input type="file" name="foto" accept="image/jpeg,image/png,image/webp">
                </div>
                <div class="add-form-group full">
                    <label>Deskripsi Koleksi</label>
                    <textarea name="deskripsi" required><?= e($k['deskripsi']) ?></textarea>
                </div>
            </div>

            <div class="add-form-actions">
                <button type="submit" class="save-collection">Simpan Perubahan</button>
                <a href="koleksi.php#daftar-koleksi" class="reset-collection">Batal</a>
            </div>
        </form>
    </div>
</main>
</body>
</html>
