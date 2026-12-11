<?php

$nama_pengunjung = "";
$jumlah_tiket = "";
$harga_tiket = 15000;
$total_harga = 0;
$errors = [];
$berhasil = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama_pengunjung = trim($_POST["nama_pengunjung"] ?? "");
    $jumlah_tiket = $_POST["jumlah_tiket"] ?? "";

    if ($nama_pengunjung == "") {
        $errors[] = "Nama pengunjung wajib diisi.";
    }

    $jumlah_valid = filter_var(
        $jumlah_tiket,
        FILTER_VALIDATE_INT
    );

    if ($jumlah_valid === false || $jumlah_valid < 1) {
        $errors[] = "Jumlah tiket minimal 1.";
    }

    if (empty($errors)) {
        $total_harga = $harga_tiket * $jumlah_valid;
        $jumlah_tiket = $jumlah_valid;
        $berhasil = true;
    }
}

include "layout/header.php";
?>

<main class="ticket-container">

    <div class="ticket-heading">
        <span class="section-label">
            LAYANAN PENGUNJUNG MUSEUM
        </span>

        <h2>Pemesanan Tiket Kunjungan Museum</h2>

        <p>
            Silakan masukkan data pengunjung dan
            jumlah tiket yang ingin dipesan.
        </p>
    </div>

    <div class="ticket-price">
        <strong>Harga tiket:</strong>
        Rp15.000 per orang
    </div>

    <form method="POST" action="">

        <label>Nama Pengunjung</label>

        <input
            type="text"
            name="nama_pengunjung"
            placeholder="Masukkan nama pengunjung"
            value="<?= htmlspecialchars($nama_pengunjung) ?>"
            required
        >

        <label>Jumlah Tiket</label>

        <input
            type="number"
            name="jumlah_tiket"
            min="1"
            placeholder="Masukkan jumlah tiket"
            value="<?= htmlspecialchars((string)$jumlah_tiket) ?>"
            required
        >

        <button type="submit">
            Proses Pemesanan
        </button>

    </form>

    <?php if (!empty($errors)): ?>
        <div class="error">
            <?php foreach ($errors as $error): ?>
                <p><?= htmlspecialchars($error) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if ($berhasil): ?>
        <div class="hasil">
            <h3>Hasil Perhitungan Tiket</h3>

            <p>Nama: <?= htmlspecialchars($nama_pengunjung) ?></p>

            <p>Jumlah Tiket: <?= $jumlah_tiket ?></p>

            <p>Harga Satuan: Rp15.000</p>

            <h3>
                Total Pembayaran:
                Rp<?= number_format($total_harga, 0, ',', '.') ?>
            </h3>
        </div>
    <?php endif; ?>

</main>

<?php include "layout/footer.php"; ?>