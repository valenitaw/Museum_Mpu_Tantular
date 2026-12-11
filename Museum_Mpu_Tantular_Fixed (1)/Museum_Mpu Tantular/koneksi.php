<?php
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0, 'path' => '/', 'httponly' => true,
        'samesite' => 'Lax', 'secure' => false // localhost
    ]);
    session_start();
}

try {
    $pdo = new PDO(
        "mysql:host=localhost;dbname=museum_mpu_tantular;charset=utf8mb4",
        "root", "",
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
         PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
    );
} catch (PDOException $e) {
    exit("Koneksi database gagal.");
}

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function sudah_login() { return !empty($_SESSION['user_id']); }
function is_admin() { return sudah_login() && ($_SESSION['role'] ?? '') === 'admin'; }

function wajib_admin() {
    if (!is_admin()) {
        set_flash('error', 'Halaman ini khusus admin. Silakan login.');
        header("Location: login.php");
        exit;
    }
}

function csrf_token() {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}

function cek_csrf() {
    $s = $_SESSION['csrf'] ?? '';
    $f = $_POST['csrf'] ?? '';
    if ($s === '' || $f === '' || !hash_equals($s, $f)) {
        http_response_code(400);
        exit("Token keamanan tidak valid. Silakan muat ulang halaman.");
    }
}

// Flash: tipe 'ok' atau 'error'
function set_flash($tipe, $pesan) { $_SESSION['flash'] = [$tipe, $pesan]; }
function ambil_flash() {
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}

// Menu navigasi bersama (dipakai semua halaman)
function menu_nav() {
    $h = basename($_SERVER['SCRIPT_NAME']);
    $item = function ($file, $label, $aktif = []) use ($h) {
        $aktif[] = $file;
        $cls = in_array($h, $aktif, true) ? ' class="active"' : '';
        return '<a href="' . $file . '"' . $cls . '>' . $label . '</a>';
    };
    $o  = $item('index.php', 'Beranda');
    $o .= $item('formulir.php', 'Pendaftaran');
    $o .= $item('koleksi.php', 'Koleksi', ['detail.php', 'edit_koleksi.php']);
    $o .= $item('layanan.php', 'Layanan Tiket');
    if (is_admin()) {
        $o .= $item('admin_pendaftar.php', 'Data Pendaftar');
        $o .= '<a href="logout.php">Logout (' . e($_SESSION['nama'] ?? 'Admin') . ')</a>';
    } else {
        $o .= $item('login.php', 'Login Admin');
    }
    return $o;
}

// ---------- FOTO ----------
function foto_url($f) {
    if (!$f) return "";
    return is_file(__DIR__ . "/uploads/" . basename($f))
        ? "uploads/" . rawurlencode($f)
        : rawurlencode($f);
}

function simpan_foto($f) {
    if (!is_array($f) || ($f['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) return null;
    if (in_array($f['error'], [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true)) {
        throw new RuntimeException("Ukuran foto melebihi batas upload server (" . ini_get('upload_max_filesize') . ").");
    }
    if ($f['error'] !== UPLOAD_ERR_OK) throw new RuntimeException("Upload foto gagal.");
    if ($f['size'] > 5 * 1024 * 1024) throw new RuntimeException("Ukuran foto maksimal 5 MB.");

    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
    $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][$mime] ?? null;
    if (!$ext) throw new RuntimeException("Foto harus berformat JPG, PNG, atau WEBP.");

    $dir = __DIR__ . "/uploads/";
    if (!is_dir($dir)) mkdir($dir, 0755, true);

    $nama = bin2hex(random_bytes(8)) . "." . $ext;
    if (!move_uploaded_file($f['tmp_name'], $dir . $nama)) {
        throw new RuntimeException("Foto gagal disimpan.");
    }
    return $nama;
}

function hapus_foto($f) {
    if (!$f) return;
    $p = __DIR__ . "/uploads/" . basename((string)$f);
    if (is_file($p)) unlink($p);
}
