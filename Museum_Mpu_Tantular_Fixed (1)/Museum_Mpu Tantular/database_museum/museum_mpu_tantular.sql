-- ==========================================================
-- Database Museum Mpu Tantular
-- Cara pakai: phpMyAdmin -> Import -> pilih file ini -> Kirim
-- PERHATIAN: tabel lama (koleksi & pendaftaran_anggota) akan dihapus
-- ==========================================================

CREATE DATABASE IF NOT EXISTS museum_mpu_tantular
  CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;

USE museum_mpu_tantular;

DROP TABLE IF EXISTS admin;
DROP TABLE IF EXISTS koleksi;
DROP TABLE IF EXISTS pendaftaran_anggota;

CREATE TABLE admin (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  nama VARCHAR(100) NOT NULL,
  password VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

INSERT INTO admin (username, nama, password) VALUES
('admin', 'Administrator', '$2y$12$dvN3eQKEuG06UeeY3wS0G.zdfHwerrVqpRSy1Y0wJ0NrG8F0xhysO');

-- Tabel anggota (dipakai formulir.html, simpan.php, login.php)
CREATE TABLE pendaftaran_anggota (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  tanggal_lahir DATE NOT NULL,
  jenis_kelamin VARCHAR(20) NOT NULL,
  telepon VARCHAR(20) NOT NULL,
  kategori_anggota VARCHAR(30) NOT NULL,
  minat VARCHAR(255) DEFAULT '',
  alasan TEXT NOT NULL,
  persetujuan VARCHAR(5) NOT NULL,
  password VARCHAR(255) NOT NULL DEFAULT '',
  role ENUM('user','admin') NOT NULL DEFAULT 'user',
  dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Tabel koleksi (dipakai koleksi.php, detail.php, tambah/edit/hapus)
CREATE TABLE koleksi (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_koleksi VARCHAR(150) NOT NULL,
  nomor_inventaris VARCHAR(50) NOT NULL UNIQUE,
  kategori ENUM('cagar budaya','arsip','buku') NOT NULL,
  foto VARCHAR(255) DEFAULT NULL,
  deskripsi TEXT NOT NULL
) ENGINE=InnoDB;

-- Data contoh koleksi (6 item, tanpa duplikat)
INSERT INTO koleksi (nama_koleksi, nomor_inventaris, kategori, foto, deskripsi) VALUES
('Benda Bersejarah',  'MT-001', 'cagar budaya', 'IMG_0716.JPG', 'Koleksi benda bersejarah yang menjadi bagian dari warisan budaya Jawa Timur.'),
('Arsip Sejarah',     'MT-002', 'arsip',        'Museum Archives Behind Glass.png', 'Dokumen dan arsip yang berkaitan dengan sejarah Museum Mpu Tantular.'),
('Buku Sejarah',      'MT-003', 'buku',         'Antiquarian Books at Museum Mpu Tantular.png', 'Koleksi buku dan literatur mengenai sejarah serta kebudayaan Jawa Timur.'),
('Koleksi Arkeologi', 'MT-004', 'cagar budaya', 'Archaeological Treasures at Museum Mpu Tantular.png', 'Benda arkeologi yang mempunyai nilai sejarah dan budaya.'),
('Dokumen Museum',    'MT-005', 'arsip',        'Ancient Manuscript Museum Display.png', 'Dokumentasi dan sumber informasi sejarah museum.'),
('Literatur Budaya',  'MT-006', 'buku',         'Javanese Cultural Heritage Exhibit.png', 'Literatur yang membahas budaya dan sejarah Jawa Timur.');
