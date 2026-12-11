<?php require_once __DIR__ . '/koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($judul ?? 'Museum Mpu Tantular') ?> | Museum Mpu Tantular</title>
    <link rel="stylesheet" href="style.css?v=4">
</head>
<body class="<?= e($body_class ?? '') ?>">
    <header class="home-header">
        <a href="index.php" class="home-brand">
            <span class="collection-brand-symbol">MMT</span>
            <span>
                <strong>MUSEUM MPU TANTULAR</strong>
                <small>Sidoarjo, Jawa Timur</small>
            </span>
        </a>
        <nav class="registration-nav"><?= menu_nav() ?></nav>
    </header>