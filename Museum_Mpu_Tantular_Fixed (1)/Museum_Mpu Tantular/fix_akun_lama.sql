-- Jalankan di phpMyAdmin (tab SQL) pada database museum_mpu_tantular.
-- Memastikan kolom login ada. Kalau muncul "Duplicate column", abaikan saja.
ALTER TABLE pendaftaran_anggota ADD COLUMN password VARCHAR(255) NOT NULL DEFAULT '';
ALTER TABLE pendaftaran_anggota ADD COLUMN role ENUM('user','admin') NOT NULL DEFAULT 'user';

-- Akun lama (nitavale, karel) tersimpan tanpa password, jadi hapus lalu daftar ulang.
DELETE FROM pendaftaran_anggota WHERE password = '';
