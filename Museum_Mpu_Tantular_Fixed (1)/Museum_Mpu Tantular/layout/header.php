<?php require_once __DIR__ . '/../koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi Museum Mpu Tantular</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <header class="home-header">
        <a href="index.php" class="home-brand">
            <span class="collection-brand-symbol">MMT</span>
            <span>
                <strong>MUSEUM MPU TANTULAR</strong>
                <small>Sidoarjo, Jawa Timur</small>
            </span>
        </a>

        <nav class="registration-nav">
            <a href="index.php">Beranda</a>
            <a href="formulir.php">Pendaftaran</a>
            <a href="koleksi.php">Koleksi</a>
            <a href="index.php" class="nav-btn-active">Layanan Tiket</a>
            <?php if (sudah_login()): ?>
                <a href="logout.php">Logout (<?= e($_SESSION['nama']) ?>)</a>
            <?php else: ?>
                <a href="login.php">Login</a>
            <?php endif; ?>
        </nav>
    </header>
