<?php
require_once 'koneksi.php';
$koleksi = $pdo->query("SELECT * FROM koleksi ORDER BY id")->fetchAll();
$flash = ambil_flash();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Koleksi | Museum Mpu Tantular Sidoarjo</title>
    <link rel="stylesheet" href="style.css?v=3">
</head>

<body class="collection-body">

<header class="collection-header">
    <a href="index.php" class="collection-brand">
        <span class="collection-brand-symbol">MMT</span>
        <span>
            <strong>MUSEUM MPU TANTULAR</strong>
            <small>Sidoarjo, Jawa Timur</small>
        </span>
    </a>

    <nav class="registration-nav">
        <a href="index.php">Beranda</a>
        <a href="formulir.php">Pendaftaran</a>
        <a href="koleksi.php" class="active">Koleksi</a>
        <a href="layanan.php" class="nav-btn-active">Layanan Tiket</a>
        <?php if (sudah_login()): ?>
            <a href="logout.php">Logout (<?= e($_SESSION['nama']) ?>)</a>
        <?php else: ?>
            <a href="login.php">Login</a>
        <?php endif; ?>
    </nav>
</header>

<main class="collection-main">

    <section class="collection-hero">
        <div class="collection-hero-content">
            <span class="collection-hero-label">KATALOG DIGITAL MUSEUM</span>
            <h1>Jelajahi Jejak<br>Sejarah dan Budaya.</h1>
            <p>Temukan beragam koleksi cagar budaya, arsip, dan literatur yang menyimpan cerita perjalanan sejarah serta kebudayaan.</p>
            <a href="#daftar-koleksi" class="collection-hero-button">Jelajahi Koleksi <span>↓</span></a>
        </div>
        <div class="hero-decoration">
            <span>02</span>
            <small>WARISAN SEJARAH<br>DAN BUDAYA</small>
        </div>
    </section>

    <section class="collection-intro">
        <div>
            <span class="collection-eyebrow">01 — GALERI KOLEKSI</span>
            <h2>Temukan Koleksi Museum</h2>
        </div>
        <p>Setiap koleksi memiliki cerita dan nilai sejarah. Jelajahi katalog digital untuk mengenal lebih dekat berbagai peninggalan yang tersimpan di museum.</p>
    </section>

    <section class="collection-tools">
        <div class="collection-search">
            <span class="search-icon">⌕</span>
            <input type="text" id="collectionSearch"
                   placeholder="Cari nama koleksi atau kode inventaris..."
                   aria-label="Cari koleksi">
            <button type="button" id="searchButton">Cari</button>
        </div>

        <div class="collection-category-area">
            <div>
                <span class="category-caption">JELAJAHI BERDASARKAN</span>
                <h3>Kategori Koleksi</h3>
            </div>
            <div class="collection-category-list">
                <button type="button" class="category-filter active" data-category="semua">Semua Koleksi</button>
                <button type="button" class="category-filter" data-category="cagar budaya">Cagar Budaya</button>
                <button type="button" class="category-filter" data-category="arsip">Arsip</button>
                <button type="button" class="category-filter" data-category="buku">Buku</button>
            </div>
        </div>
    </section>
    <?php if (is_admin()): ?>
<details class="add-collection">
    <summary>Tambahkan Koleksi</summary>

    <div class="add-collection-content">

        <div class="add-form-heading">
            <span>KELOLA KATALOG</span>
            <h2>Tambah Koleksi Terbaru</h2>
            <p>Tambahkan informasi koleksi terbaru Museum Mpu Tantular.</p>
        </div>

                <form action="simpan_koleksi.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">

                    <div class="add-form-grid">
                        <div class="add-form-group">
                            <label>Nama Koleksi</label>
                            <input type="text" name="nama_koleksi" placeholder="Masukkan nama koleksi" required>
                        </div>

                        <div class="add-form-group">
                            <label>Nomor Inventaris</label>
                            <input type="text" name="nomor_inventaris" placeholder="Contoh: MT-007" required>
                        </div>

                        <div class="add-form-group">
                            <label>Kategori Koleksi</label>
                            <select name="kategori" required>
                                <option value="">Pilih Kategori</option>
                                <option value="cagar budaya">Cagar Budaya</option>
                                <option value="arsip">Arsip</option>
                                <option value="buku">Buku</option>
                            </select>
                        </div>

                        <div class="add-form-group">
                            <label>Foto Koleksi</label>
                            <input type="file" name="foto" accept="image/jpeg,image/png,image/webp" required>
                        </div>

                        <div class="add-form-group full">
                            <label>Deskripsi Koleksi</label>
                            <textarea name="deskripsi" placeholder="Tuliskan deskripsi koleksi..." required></textarea>
                        </div>
                    </div>

                    <div class="add-form-actions">
                        <button type="submit" class="save-collection">Simpan Koleksi</button>
                        <button type="reset" class="reset-collection">Reset</button>
                    </div>
                </form>
            </div>
        </details>
        <?php endif; ?>
    <section class="collection-catalog" id="daftar-koleksi">

        <?php if ($flash): ?>
            <div class="flash <?= e($flash[0]) ?>"><?= e($flash[1]) ?></div>
        <?php endif; ?>

        <div class="catalog-heading">
            <div>
                <span class="collection-eyebrow">KOLEKSI PILIHAN</span>
                <h2>Galeri Museum</h2>
            </div>
            <p>Jelajahi berbagai koleksi yang tersedia.</p>
        </div>

        <div class="collection-grid">
            <?php foreach ($koleksi as $i => $k): ?>
            <article class="museum-card" id="koleksi-<?= (int)$k['id'] ?>" data-category="<?= e($k['kategori']) ?>">
                <div class="museum-card-image">
                    <?php if ($k['foto']): ?>
                        <img src="<?= foto_url($k['foto']) ?>" alt="<?= e($k['nama_koleksi']) ?>">
                    <?php endif; ?>
                    <span class="museum-card-number"><?= str_pad($i + 1, 2, '0', STR_PAD_LEFT) ?></span>
                </div>

                <div class="museum-card-content">
                    <span class="museum-category"><?= e(ucwords($k['kategori'])) ?></span>
                    <h3><?= e($k['nama_koleksi']) ?></h3>
                    <p><?= e(mb_strimwidth($k['deskripsi'], 0, 110, '…')) ?></p>

                    <div class="museum-card-footer">
                        <span class="museum-inventory"><?= e($k['nomor_inventaris']) ?></span>
                        <a href="detail.php?id=<?= (int)$k['id'] ?>" class="museum-detail-link">
                            Lihat Detail <span>→</span>
                        </a>
                    </div>
                </div>

                <?php if (is_admin()): ?>
                <div class="aksi-admin">
                    <a href="edit_koleksi.php?id=<?= (int)$k['id'] ?>">Edit</a>
                    <form action="hapus_koleksi.php" method="POST"
                          onsubmit="return confirm('Hapus koleksi ini?');">
                        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                        <input type="hidden" name="id" value="<?= (int)$k['id'] ?>">
                        <button type="submit" class="btn-hapus">Hapus</button>
                    </form>
                </div>
                <?php endif; ?>
            </article>
            <?php endforeach; ?>
        </div>

        <p class="collection-empty" id="collectionEmpty" <?= $koleksi ? 'hidden' : '' ?>>
            Koleksi yang kamu cari tidak ditemukan.
        </p>
    </section>

    <section class="collection-bottom">
        <div>
            <span>KENALI WARISAN BUDAYA KITA</span>
            <h2>Sejarah adalah cerita yang terus hidup.</h2>
            <p>Mari mengenal dan menghargai kekayaan sejarah serta budaya melalui koleksi museum.</p>
        </div>
        <a href="index.php" class="collection-bottom-button">Layanan Tiket <span>→</span></a>
    </section>

    <div class="collection-back">
        <a href="formulir.php">← Kembali ke Formulir</a>
    </div>
</main>

<footer class="collection-footer">
    <div class="collection-footer-brand">
        <strong>MUSEUM MPU TANTULAR</strong>
        <span>Sidoarjo, Jawa Timur</span>
    </div>
    <p>© 2026 Katalog Digital Museum Mpu Tantular. Melestarikan sejarah dan budaya untuk generasi mendatang.</p>
</footer>

<script>
    const searchInput = document.getElementById("collectionSearch");
    const searchButton = document.getElementById("searchButton");
    const filterButtons = document.querySelectorAll(".category-filter");
    const cards = document.querySelectorAll(".museum-card");
    const emptyMessage = document.getElementById("collectionEmpty");
    let selectedCategory = "semua";

    function filterCollections() {
        const keyword = searchInput.value.toLowerCase().trim();
        let visibleCount = 0;
        cards.forEach(card => {
            const categoryMatch = selectedCategory === "semua" || card.dataset.category === selectedCategory;
            const searchMatch = card.textContent.toLowerCase().includes(keyword);
            const show = categoryMatch && searchMatch;
            card.hidden = !show;
            if (show) visibleCount++;
        });
        emptyMessage.hidden = visibleCount !== 0;
    }

    filterButtons.forEach(button => {
        button.addEventListener("click", () => {
            filterButtons.forEach(b => b.classList.remove("active"));
            button.classList.add("active");
            selectedCategory = button.dataset.category;
            filterCollections();
        });
    });

    searchButton.addEventListener("click", filterCollections);
    searchInput.addEventListener("input", filterCollections);
</script>

</body>
</html>