<?php
require_once 'koneksi.php';   // sudah berisi koneksi $pdo

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    exit("Silakan kirim data melalui formulir pendaftaran.");
}

$nama          = trim($_POST["nama"] ?? "");
$email         = trim($_POST["email"] ?? "");
$tanggal_lahir = $_POST["tanggal_lahir"] ?? "";
$jenis_kelamin = $_POST["jenis_kelamin"] ?? "";
$telepon       = trim($_POST["telepon"] ?? "");
$kategori      = trim($_POST["kategori_anggota"] ?? "");
$minat         = $_POST["minat"] ?? [];
$alasan        = trim($_POST["alasan"] ?? "");
$password      = $_POST["password"] ?? "";
$persetujuan   = isset($_POST["persetujuan"]) ? "Ya" : "Tidak";

$errors = [];

if (strlen($nama) < 3 || strlen($nama) > 100) {
    $errors[] = "Nama harus terdiri dari 3 sampai 100 karakter.";
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) {
    $errors[] = "Format email tidak valid.";
}

$tanggal = DateTime::createFromFormat("!Y-m-d", $tanggal_lahir);
if (!$tanggal || $tanggal->format("Y-m-d") !== $tanggal_lahir || $tanggal_lahir > date("Y-m-d")) {
    $errors[] = "Tanggal lahir tidak valid.";
}

if ($jenis_kelamin !== "Laki-laki" && $jenis_kelamin !== "Perempuan") {
    $errors[] = "Jenis kelamin harus dipilih.";
}
if (!preg_match('/^08[0-9]{8,11}$/', $telepon)) {
    $errors[] = "Nomor telepon harus diawali 08 dan berisi 10–13 digit.";
}
if (!in_array($kategori, ["Pelajar", "Mahasiswa", "Umum", "Peneliti"], true)) {
    $errors[] = "Kategori anggota tidak valid.";
}

$pilihan_minat = ["Sejarah", "Koleksi Museum", "Penelitian"];
if (!is_array($minat)) {
    $errors[] = "Pilihan minat tidak valid.";
} else {
    foreach ($minat as $item) {
        if (!in_array($item, $pilihan_minat, true)) {
            $errors[] = "Pilihan minat tidak valid.";
            break;
        }
    }
}
$minat_db = is_array($minat) ? implode(", ", $minat) : "";

if (strlen($alasan) < 10 || strlen($alasan) > 500) {
    $errors[] = "Alasan harus terdiri dari 10 sampai 500 karakter.";
}
if (strlen($password) < 6) {
    $errors[] = "Password minimal 6 karakter.";
}
if ($persetujuan !== "Ya") {
    $errors[] = "Persetujuan wajib dicentang.";
}

if (!empty($errors)) {
    echo "<h2>Pendaftaran belum berhasil</h2><ul>";
    foreach ($errors as $error) {
        echo "<li>" . e($error) . "</li>";
    }
    echo '</ul><p><a href="formulir.php">Kembali ke formulir</a></p>';
    exit;
}

try {
    $stmt = $pdo->prepare(
        "INSERT INTO pendaftaran_anggota
         (nama, email, tanggal_lahir, jenis_kelamin, telepon,
          kategori_anggota, minat, alasan, persetujuan, password)
         VALUES
         (:nama, :email, :tanggal_lahir, :jenis_kelamin, :telepon,
          :kategori, :minat, :alasan, :persetujuan, :password)"
    );
    $stmt->execute([
        ":nama"          => $nama,
        ":email"         => $email,
        ":tanggal_lahir" => $tanggal_lahir,
        ":jenis_kelamin" => $jenis_kelamin,
        ":telepon"       => $telepon,
        ":kategori"      => $kategori,
        ":minat"         => $minat_db,
        ":alasan"        => $alasan,
        ":persetujuan"   => $persetujuan,
        ":password"      => password_hash($password, PASSWORD_DEFAULT),
    ]);
} catch (PDOException $ex) {
    if ($ex->getCode() == 23000) {
        ?>
        <!DOCTYPE html>
        <html lang="id">
        <head>
            <meta charset="UTF-8">
            <title>Email Sudah Terdaftar | Museum Mpu Tantular</title>
            <link rel="stylesheet" href="style.css">
        </head>
        <body class="status-page">
            <div class="status-card">
                <div class="status-icon">!</div>
                <h2>Email Sudah Terdaftar</h2>
                <p>Silakan login menggunakan akun yang sudah ada.</p>
                <div class="status-buttons">
                    <a href="login.php" class="btn-login">Login</a>
                    <a href="formulir.php" class="btn-back">Kembali</a>
                </div>
            </div>
        </body>
        </html>
        <?php
        exit;
    }
    exit("Pendaftaran gagal: " . e($ex->getMessage()));

} catch (PDOException $ex) {
    if ($ex->getCode() == 23000) {
        ?>
        <!DOCTYPE html>
        <html lang="id">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Email Sudah Terdaftar | Museum Mpu Tantular</title>
            <link rel="stylesheet" href="style.css">
        </head>
        <body class="status-page">
            <div class="status-card">
                <div class="status-icon">!</div>

                <h2>Email Sudah Terdaftar</h2>

                <p>
                    Email yang kamu gunakan sudah terdaftar.
                    Silakan login menggunakan akun yang sudah ada
                    atau kembali ke halaman pendaftaran.
                </p>

                <div class="status-buttons">
                    <a href="login.php" class="btn-login">Login</a>
                    <a href="formulir.php" class="btn-back">Kembali</a>
                </div>
            </div>
        </body>
        </html>
        <?php
        exit;
    }
    exit("Pendaftaran gagal. Periksa struktur tabel pendaftaran_anggota.");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Berhasil | Museum Mpu Tantular</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="success-page">
    <main class="success-container">
        <section class="success-card">
            <div class="success-icon">&#10003;</div>
            <h1>Pendaftaran Berhasil!</h1>
            <p>Terima kasih, <?= e($nama) ?>. Data pendaftaran berhasil disimpan.</p>
            <a href="login.php">Login Sekarang</a>
            <a class="success-button" href="formulir.php">Kembali ke Formulir</a>
        </section>
    </main>
</body>
</html>
