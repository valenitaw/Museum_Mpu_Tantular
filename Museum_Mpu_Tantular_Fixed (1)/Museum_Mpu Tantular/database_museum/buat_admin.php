<?php
// Taruh di folder Museum_Mpu Tantular, buka di browser SEKALI:
// http://localhost/Museum_Mpu%20Tantular/buat_admin.php
// Setelah berhasil, HAPUS file ini.
require_once 'koneksi.php';

$email    = "admin@museum.com";
$password = "admin123";

$hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $pdo->prepare("SELECT id FROM pendaftaran_anggota WHERE email = ?");
$stmt->execute([$email]);

if ($stmt->fetch()) {
    $pdo->prepare("UPDATE pendaftaran_anggota SET password=?, role='admin' WHERE email=?")
        ->execute([$hash, $email]);
} else {
    $pdo->prepare(
        "INSERT INTO pendaftaran_anggota
         (nama, email, tanggal_lahir, jenis_kelamin, telepon, kategori_anggota, minat, alasan, persetujuan, password, role)
         VALUES ('Admin Museum', ?, '2000-01-01', 'Laki-laki', '081234567890', 'Umum', '', 'Akun administrator', 'Ya', ?, 'admin')"
    )->execute([$email, $hash]);
}

echo "Admin siap. Email: $email | Password: $password<br>HAPUS file buat_admin.php sekarang.";
