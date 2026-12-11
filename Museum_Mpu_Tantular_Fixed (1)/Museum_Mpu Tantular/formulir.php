<?php require_once __DIR__ . '/koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Anggota | Museum Mpu Tantular</title>
    <link rel="stylesheet" href="style.css">
</head>

<body class="registration-body">

    <!-- HEADER -->
    <header class="site-header registration-header">
        <a href="index.php" class="registration-brand">
            <span class="collection-brand-symbol">MMT</span>
            <span>
                <strong>MUSEUM MPU TANTULAR</strong>
                <small>Sidoarjo, Jawa Timur</small>
            </span>
        </a>

        <nav class="registration-nav">
            <?= menu_nav() ?>
        </nav>
    </header>

    <main class="registration-main">

        <!-- BANNER PEMBUKA -->
        <section class="registration-hero">
            <div class="hero-overlay">
                <span class="hero-label">LAYANAN PENGUNJUNG MUSEUM</span>
                <h1>Jelajahi Sejarah,<br>Kenali Warisan Budaya.</h1>
                <p>
                    Jadikan kunjungan Anda sebagai pengalaman untuk
                    mengenal lebih dekat sejarah dan kekayaan budaya
                    Indonesia bersama Museum Mpu Tantular.
                </p>
                <a href="#form-pendaftaran" class="hero-button">
                    Daftar Sekarang <span>↓</span>
                </a>
            </div>
            <div class="hero-decoration">
                <span>01</span>
                <small>PENDAFTARAN<br>DAFTAR</small>
            </div>
        </section>

        <!-- JUDUL HALAMAN -->
        <section class="registration-intro">
            <span class="intro-label">PENDAFTARAN ANGGOTA</span>
            <h2>Mulai Perjalanan Anda Bersama Kami</h2>
            <p>
                Lengkapi informasi berikut untuk melakukan pendaftaran
                anggota Museum Mpu Tantular. Pastikan data yang Anda
                masukkan sudah benar.
            </p>
        </section>

        <!-- KONTEN PENDAFTARAN -->
        <section class="registration-layout" id="form-pendaftaran">

            <!-- PANEL INFORMASI -->
            <aside class="registration-info-panel">
                <span class="info-kicker">SELAMAT DATANG</span>

                <h2>Lebih Dekat dengan Sejarah dan Budaya</h2>

                <p>
                    Museum Mpu Tantular menjadi tempat untuk mengenal,
                    mempelajari, dan mengapresiasi peninggalan sejarah
                    serta kebudayaan.
                </p>

                <div class="info-divider"></div>

                <h3>Informasi Pendaftaran</h3>

                <div class="info-item">
                    <span class="info-icon">01</span>
                    <div> 
                        <strong>Isi Data Diri</strong>
                        <p>Lengkapi identitas sesuai informasi yang benar.</p>
                    </div>
                </div>

                <div class="info-item">
                    <span class="info-icon">02</span>
                    <div>
                        <strong>Pilih Minat Koleksi</strong>
                        <p>Tentukan bidang koleksi yang menarik perhatian Anda.</p>
                    </div>
                </div>

                <div class="info-item">
                    <span class="info-icon">03</span>
                    <div>
                        <strong>Kirim Pendaftaran</strong>
                        <p>Periksa kembali data sebelum mengirim formulir.</p>
                    </div>
                </div>

                <div class="info-note">
                    <span>✦</span>
                    <p>
                        Kolom bertanda <strong>*</strong> wajib diisi.
                        Pastikan seluruh informasi sudah sesuai.
                    </p>
                </div>

                <div class="info-bottom">
                    <span>WARISAN MASA LALU, INSPIRASI MASA DEPAN</span>
                </div>
            </aside>

            <!-- FORMULIR -->
            <section class="registration-form-card">

                <div class="form-heading">
                    <div>
                        <span class="form-step">FORMULIR ANGGOTA</span>
                        <h2>Formulir Pendaftaran</h2>
                        <p>Silakan isi informasi di bawah ini.</p>
                    </div>
                    <div class="form-number">01</div>
                </div>

                <form action="simpan.php" method="post">

                    <!-- IDENTITAS -->
                    <fieldset class="registration-fieldset">
                        <legend>
                            <span class="legend-number">01</span>
                            Identitas Pengguna
                        </legend>

                        <div class="registration-fields">

                            <div class="registration-field full-width">
                                <label for="nama">Nama Lengkap <span>*</span></label>
                                <input
                                    type="text"
                                    id="nama"
                                    name="nama"
                                    placeholder="Masukkan nama lengkap Anda"
                                    minlength="3"
                                    maxlength="100"
                                    required>
                            </div>

                            <div class="registration-field">
                                <label for="email">Alamat Email <span>*</span></label>
                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    placeholder="contoh@email.com"
                                    required>
                            </div>
                    <div class="registration-field full-width">
    <label for="password">Password <span>*</span></label>
    <input type="password" id="password" name="password"
           placeholder="Minimal 6 karakter" minlength="6" required>
</div>

                            <div class="registration-field">
                                <label for="tanggal_lahir">Tanggal Lahir</label>
                                <input
                                    type="date"
                                    id="tanggal_lahir"
                                    name="tanggal_lahir">
                            </div>

                            <div class="registration-field full-width">
                                <label>Jenis Kelamin <span>*</span></label>
                                <div class="registration-options">
                                    <label class="choice-card">
                                        <input
                                            type="radio"
                                            name="jenis_kelamin"
                                            value="Laki-laki"
                                            required>
                                        <span class="choice-text">Laki-laki</span>
                                    </label>

                                    <label class="choice-card">
                                        <input
                                            type="radio"
                                            name="jenis_kelamin"
                                            value="Perempuan"
                                            required>
                                        <span class="choice-text">Perempuan</span>
                                    </label>
                                </div>
                            </div>
   <div class="registration-field full-width">
                <label for="telepon">Nomor Telepon <span>*</span></label>
                <input type="tel" id="telepon" name="telepon"
                    placeholder="081234567890"
                    pattern="08[0-9]{8,11}"
                    title="Nomor harus diawali 08 dan terdiri dari 10–13 digit."
                    required>
            </div>
              <label for="kategori_anggota">Kategori Anggota</label>

<select name="kategori_anggota" id="kategori_anggota" required>
    <option value="" disabled selected>-- Pilih Kategori --</option>
    <option value="Pelajar">Pelajar</option>
    <option value="Mahasiswa">Mahasiswa</option>
    <option value="Umum">Umum</option>
    <option value="Peneliti">Peneliti</option>
</select>
                                </select>
                            </div>

                        </div>
                    </fieldset>

                    <!-- MINAT DAN KEBUTUHAN -->
                    <fieldset class="registration-fieldset">
                        <legend>
                            <span class="legend-number">02</span>
                            Minat dan Kebutuhan Informasi
                        </legend>

                        <div class="registration-field">
                            <label>Minat Koleksi Museum</label>
                            <p class="field-description">
                                Pilih satu atau beberapa koleksi yang Anda minati.
                            </p>

                            <div class="interest-grid">

                                <label class="interest-card">
                    <input type="checkbox"
                        name="minat[]" value="Sejarah">
                    <span class="interest-icon">✦</span>
                    <span>Sejarah</span>
                </label>

                                  <label class="interest-card">
                    <input type="checkbox"
                        name="minat[]" value="Koleksi Museum">
                    <span class="interest-icon">◈</span>
                    <span>Koleksi Museum</span>
                </label>

                                <label class="interest-card">
                    <input type="checkbox"
                        name="minat[]" value="Penelitian">
                    <span class="interest-icon">⌂</span>
                    <span>Penelitian</span>
                </label>

                            </div>
                        </div>
                          <div class="registration-field">
            <label for="alasan">Alasan Bergabung <span>*</span></label>

            <textarea id="alasan" name="alasan"
                rows="4"
                minlength="10"
                maxlength="500"
                placeholder="Tuliskan alasan Anda ingin bergabung dengan Museum Mpu Tantular..."
                required></textarea>
        </div>
                    </fieldset>

                    <!-- PERSETUJUAN -->
                    <div class="registration-consent">
                        <label>
                            <input
                                type="checkbox"
                                name="persetujuan"
                                value="setuju"
                                required>
                            <span>
                                Saya menyatakan bahwa seluruh data yang
                                diisi adalah benar dan dapat dipertanggungjawabkan.
                                <strong>*</strong>
                            </span>
                        </label>
                    </div>

                    <!-- TOMBOL -->
                    <div class="registration-buttons">
                        <button type="reset" class="reset-button">
                            Reset Formulir
                        </button>

                        <button type="submit" class="submit-button">
                            Kirim Pendaftaran <span>→</span>
                        </button>
                    </div>

                    <p class="form-footer-note">
                        Terima kasih telah memilih Museum Mpu Tantular
                        sebagai tempat untuk mengenal sejarah dan budaya.
                    </p>

                </form>
            </section>
        </section>

    </main>
    <!-- FOOTER -->
    <footer class="registration-footer">
        <p>
            © 2026 Museum Mpu Tantular Sidoarjo, Jawa Timur.
            Melestarikan sejarah dan budaya untuk generasi mendatang.
        </p>
    </footer>

</body>
</html>

