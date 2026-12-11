<?php
require_once 'koneksi.php';

if (!is_admin()) { http_response_code(403); exit('Akses ditolak.'); }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: koleksi.php'); exit; }

// Verifikasi CSRF (sesuaikan dengan fungsi/kunci session di koneksi.php)
if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
    http_response_code(400); exit('Token tidak valid.');
}

$id = (int)($_POST['id'] ?? 0);

$stmt = $pdo->prepare("SELECT foto FROM koleksi WHERE id = ?");
$stmt->execute([$id]);
$row = $stmt->fetch();

if ($row) {
    $pdo->prepare("DELETE FROM koleksi WHERE id = ?")->execute([$id]);

    // hapus file fotonya juga (sesuaikan folder upload)
    $path = __DIR__ . '/uploads/' . basename($row['foto']);
    if ($row['foto'] && is_file($path)) unlink($path);

    set_flash('ok', 'Koleksi berhasil dihapus.');
} else {
    set_flash('error', 'Koleksi tidak ditemukan.');
}

header('Location: koleksi.php#daftar-koleksi');
exit;