<?php require_once __DIR__ . '/koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda | Museum Mpu Tantular</title>
    <link rel="stylesheet" href="style.css">
</head>

<body class="home-body">

    <!-- HEADER -->
    <header class="home-header">
        <a href="index.php" class="home-brand">
            <span class="collection-brand-symbol">MMT</span>
            <span>
                <strong>MUSEUM MPU TANTULAR</strong>
                <small>Sidoarjo, Jawa Timur</small>
            </span>
        </a>

        <nav class="home-nav">
            <?= menu_nav() ?>
        </nav>
    </header>

    <main>

        <!-- HERO SECTION -->
        <section class="home-hero">
            <div class="home-hero-content">
                <span class="home-label">MUSEUM NEGERI JAWA TIMUR</span>

                <h1>Mengenal Sejarah,<br>
                    Melestarikan Budaya.</h1>

                <p>
                    Selamat datang di Museum Mpu Tantular.
                    Temukan berbagai peninggalan sejarah, seni,
                    dan budaya yang menjadi bagian dari kekayaan
                    warisan bangsa Indonesia.
                </p>

                <div class="home-buttons">

                    <a href="formulir.php" class="home-button secondary">
                        Daftar Kunjungan
                    </a>
                </div>
            </div>

            <div class="home-hero-image">
                <img src="observasi-museum_58.jpg"
                     alt="Koleksi benda bersejarah Museum Mpu Tantular">
                <div class="home-image-caption">
                    <strong>Warisan Sejarah dan Budaya</strong>
                    <span>Museum Mpu Tantular, Jawa Timur</span>
                </div>
            </div>
        </section>

        <!-- INTRODUCTION -->
        <section class="home-introduction">
            <div class="home-section-heading">
                <span>TENTANG MUSEUM</span>
                <h2>Mengenal Museum Mpu Tantular</h2>
            </div>

            <div class="home-introduction-content">
                <p>
                    Museum Mpu Tantular merupakan museum yang berada
                    di Kabupaten Sidoarjo, Jawa Timur. Museum ini
                    menyimpan berbagai benda peninggalan sejarah,
                    arkeologi, seni, dan budaya yang memiliki nilai
                    penting bagi kehidupan masyarakat.
                </p>

                <p>
                    Melalui website ini, pengunjung dapat mengenal
                    informasi museum dan melihat berbagai koleksi
                    secara digital. Kehadiran platform ini diharapkan
                    dapat mempermudah masyarakat dalam mengakses
                    informasi, mempelajari sejarah, serta meningkatkan
                    apresiasi terhadap kekayaan budaya Indonesia.
                </p>
            </div>
        </section>

        <!-- HIGHLIGHT -->
        <section class="home-highlight">
            <div class="home-section-heading">
                <span>JELAJAHI WEBSITE</span>
                <h2>Temukan Informasi Museum</h2>
                <p>
                    Akses berbagai informasi menarik melalui layanan
                    digital Museum Mpu Tantular.
                </p>
            </div>

            <div class="home-feature-grid">

                
            <article class="home-feature-card">
                    <div class="home-feature-number">01</div>
                    <div class="home-feature-icon">🏛️</div>
                    <h3>Pendaftaran Kunjungan</h3>
                    <p>
                        Akses formulir pendaftaran untuk mengisi
                        informasi rencana kunjungan museum.
                    </p>
                    <a href="formulir.php">
                        Isi Formulir <span>→</span>
                    </a>
                </article>

            </div>
        </section>

        <!-- CLOSING BANNER -->
        <section class="home-closing">
            <div>
                <span>JELAJAHI WARISAN BUDAYA</span>
                <h2>Sejarah adalah bagian dari identitas kita.</h2>
                <p>
                    Mari mengenal dan menjaga warisan sejarah
                    serta budaya Indonesia bersama Museum Mpu Tantular.
                </p>
            </div>

            
                
            </a>
        </section>

    </main>

    <!-- FOOTER -->
    <footer class="home-footer">
        <div>
            <strong>MUSEUM MPU TANTULAR</strong>
            <p>Sidoarjo, Jawa Timur</p>
        </div>
 <p>
            &copy; 2026 Museum Mpu Tantular.
            Dibuat oleh: Valerina Aulia Reksinita
            - NIM: 250911700833
        </p>
    </footer>

</body>
</html>
