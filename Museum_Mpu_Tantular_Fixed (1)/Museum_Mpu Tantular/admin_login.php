<?php
require_once __DIR__ . '/koneksi.php';

if (is_admin()) {
    header('Location: koleksi.php');
    exit;
}

$error = "";
$username = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare('SELECT id, username, password, nama FROM admin WHERE username = ?');
    $stmt->execute([$username]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $admin['id'];
        $_SESSION['nama']    = $admin['nama'];
        $_SESSION['role']    = 'admin';
        header('Location: koleksi.php');
        exit;
    }

    // Fallback: cek akun di pendaftaran_anggota berdasarkan email
    $stmt = $pdo->prepare('SELECT id, nama, password, role FROM pendaftaran_anggota WHERE email = ?');
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && $user['password'] && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['nama']    = $user['nama'];
        $_SESSION['role']    = $user['role'] ?: 'user';
        header('Location: ' . (is_admin() ? 'koleksi.php' : 'index.php'));
        exit;
    }

    $error = "Username atau password salah.";
}

$judul = 'Login Admin';
include __DIR__ . '/layout/header.php';
$flash = ambil_flash();
?>
<main class="ticket-container">
    <div class="ticket-heading">
        <span class="section-label">AREA ADMIN</span>
        <h2>Login Admin</h2>
        <p>Masuk untuk mengelola koleksi dan melihat data pendaftar.</p>
    </div>

    <?php if ($flash): ?><div class="error"><p><?= e($flash[1]) ?></p></div><?php endif; ?>

    <form method="POST" action="">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">

        <label>Username</label>
        <input type="text" name="username" value="<?= e($username) ?>" placeholder="Masukkan username" required>

        <label>Password</label>
        <input type="password" name="password" placeholder="Masukkan password" required>

        <button type="submit">Masuk</button>
    </form>

    <?php if ($error): ?><div class="error"><p><?= e($error) ?></p></div><?php endif; ?>
</main>
<?php include "layout/footer.php"; ?>