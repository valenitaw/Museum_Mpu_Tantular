<?php
require_once 'koneksi.php';

$id = (int)($_GET["id"] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM koleksi WHERE id = ?");
$stmt->execute([$id]);
$k = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Koleksi | Museum Mpu Tantular</title>
    <link rel="stylesheet" href="style.css">
</head>

<body class="detail-body">

<header class="detail-header">
    <a href="index.php" class="brand">
        <span class="collection-brand-symbol">MMT</span>
        <span class="brand-text">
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

<main class="detail-main">
    <div class="breadcrumb">
        <a href="index.php">Beranda</a><span>/</span>
        <a href="koleksi.php">Koleksi</a><span>/</span>
        <a href="#"><?= $k ? e($k["nama_koleksi"]) : "Tidak ditemukan" ?></a>
    </div>

<?php if (!$k): ?>
    <section class="information-card">
        <h3>Koleksi Tidak Ditemukan</h3>
        <p>Maaf, informasi koleksi yang Anda cari belum tersedia.</p>
        <a href="koleksi.php" class="back-button"><span>←</span> Kembali ke Galeri</a>
    </section>
<?php else: ?>
    <section class="detail-hero">
        <div class="detail-image">
            <span class="image-label">KOLEKSI MUSEUM</span>
            <?php if ($k["foto"]): ?>
                <img src="<?= foto_url($k["foto"]) ?>" alt="<?= e($k["nama_koleksi"]) ?>">
            <?php endif; ?>
        </div>

        <div class="detail-content">
            <span class="detail-kicker">INFORMASI KOLEKSI</span>
            <span class="collection-code"><?= e($k["nomor_inventaris"]) ?></span>
            <h1><?= e($k["nama_koleksi"]) ?></h1>
            <p class="detail-description"><?= e(mb_strimwidth($k["deskripsi"], 0, 140, "…")) ?></p>

            <div class="detail-line"></div>

            <div class="metadata">
                <div class="metadata-item">
                    <span>Kategori Koleksi</span>
                    <strong><?= e(ucwords($k["kategori"])) ?></strong>
                </div>
                <div class="metadata-item">
                    <span>Kode Inventaris</span>
                    <strong><?= e($k["nomor_inventaris"]) ?></strong>
                </div>
                <div class="metadata-item">
                    <span>Lokasi Koleksi</span>
                    <strong>Museum Mpu Tantular</strong>
                </div>
                <div class="metadata-item">
                    <span>Status Koleksi</span>
                    <strong>Tersedia untuk Informasi</strong>
                </div>
            </div>

            <a href="koleksi.php" class="back-button"><span>←</span> Kembali ke Galeri</a>
        </div>
    </section>

    <section class="detail-information">
        <div class="information-heading">
            <span class="detail-kicker">MENGENAL LEBIH DEKAT</span>
            <h2>Tentang Koleksi Ini</h2>
            <p>Pelajari informasi mengenai koleksi yang tersimpan dan dilestarikan oleh Museum Mpu Tantular.</p>
        </div>

        <div class="information-card">
            <h3>Deskripsi Koleksi</h3>
            <p><?= nl2br(e($k["deskripsi"])) ?></p>
        </div>
    </section>
<?php endif; ?>
</main>

<footer class="detail-footer">
    <p>© 2026 Museum Mpu Tantular Sidoarjo, Jawa Timur. Melestarikan sejarah dan budaya untuk generasi mendatang.</p>
</footer>

</body>
</html>
