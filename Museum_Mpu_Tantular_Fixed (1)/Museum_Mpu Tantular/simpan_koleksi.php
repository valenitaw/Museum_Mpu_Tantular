<?php
require_once 'koneksi.php';
wajib_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header("Location: koleksi.php"); exit; }
cek_csrf();

$foto = null;
$idBaru = null;

try {
    $nama      = trim($_POST['nama_koleksi'] ?? '');
    $nomor     = trim($_POST['nomor_inventaris'] ?? '');
    $kategori  = trim($_POST['kategori'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');

    if ($nama === '' || $nomor === '' || $kategori === '' || $deskripsi === '') {
        throw new RuntimeException("Semua data wajib diisi.");
    }
    if (!in_array($kategori, ['cagar budaya', 'arsip', 'buku'], true)) {
        throw new RuntimeException("Kategori tidak valid.");
    }

    $cek = $pdo->prepare("SELECT id FROM koleksi WHERE nomor_inventaris = ?");
    $cek->execute([$nomor]);
    if ($cek->fetch()) throw new RuntimeException("Nomor inventaris sudah digunakan.");

    $foto = simpan_foto($_FILES['foto'] ?? []);
    if (!$foto) throw new RuntimeException("Foto koleksi wajib diunggah.");

    $pdo->prepare("INSERT INTO koleksi (nama_koleksi, nomor_inventaris, kategori, foto, deskripsi)
                   VALUES (?, ?, ?, ?, ?)")
        ->execute([$nama, $nomor, $kategori, $foto, $deskripsi]);

    $idBaru = $pdo->lastInsertId();
    set_flash('ok', 'Koleksi berhasil ditambahkan!');

} catch (Throwable $e) {
    hapus_foto($foto);
    set_flash('error', 'Gagal menambahkan koleksi: ' . $e->getMessage());
}

header("Location: koleksi.php#" . ($idBaru ? "koleksi-$idBaru" : "daftar-koleksi"));
exit;