<?php
require_once __DIR__ . '/../koneksi.php';
wajib_admin();

$data = $pdo->query("SELECT * FROM pendaftaran_anggota ORDER BY 1 DESC")->fetchAll();

$judul = 'Data Pendaftar';
include __DIR__ . '/../layout/header.php';
?>
<main class="ticket-container" style="max-width:1100px">
    <div class="ticket-heading">
        <span class="section-label">AREA ADMIN</span>
        <h2>Data Pendaftar Museum</h2>
        <p>Total pendaftar: <strong><?= count($data) ?></strong></p>
    </div>

    <div style="overflow-x:auto">
    <table class="tabel-admin">
        <thead>
            <tr><th>No</th><th>Nama</th><th>Email</th><th>Telepon</th><th>Kategori</th><th>Minat</th><th>Alasan</th></tr>
        </thead>
        <tbody>
        <?php if (!$data): ?>
            <tr><td colspan="7" style="text-align:center">Belum ada pendaftar.</td></tr>
        <?php endif; ?>
        <?php foreach ($data as $i => $d): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= e($d['nama']) ?></td>
                <td><?= e($d['email']) ?></td>
                <td><?= e($d['telepon']) ?></td>
                <td><?= e($d['kategori_anggota']) ?></td>
                <td><?= e($d['minat']) ?></td>
                <td><?= e($d['alasan']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
</main>
<?php include __DIR__ . '/../layout/footer.php'; ?>