<?php
require 'koneksi.php';
if (isset($_SESSION['user_id'])) { header('Location: dashboard.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama_lengkap'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $konfirmasi = $_POST['konfirmasi_password'] ?? '';
    if ($nama === '' || $username === '' || $password === '') {
        $error = 'Semua kolom wajib diisi.';
    } elseif ($password !== $konfirmasi) {
        $error = 'Konfirmasi password tidak sama.';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter.';
    } else {
        try {
            $stmt = $pdo->prepare('INSERT INTO users (nama_lengkap, username, password) VALUES (?, ?, ?)');
            $stmt->execute([$nama, $username, password_hash($password, PASSWORD_DEFAULT)]);
            header('Location: login.php?daftar=berhasil'); exit;
        } catch (PDOException $ex) {
            $error = 'Username sudah digunakan. Silakan pilih username lain.';
        }
    }
}
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Registrasi</title><link rel="stylesheet" href="style.css"></head><body>
<div class="auth-wrap">
  <h1>Registrasi</h1>
  <p class="subtitle">Buat akun untuk mengelola penjualan warung/kantin.</p>
  <?php if ($error): ?><div class="alert"><?= e($error) ?></div><?php endif; ?>
  <form method="post">
    <div class="form-group"><label>Nama Lengkap</label><input type="text" name="nama_lengkap" placeholder="Masukkan nama lengkap" required></div>
    <div class="form-group"><label>Username</label><input type="text" name="username" placeholder="Buat username" required></div>
    <div class="form-group"><label>Password</label><input type="password" name="password" placeholder="Masukkan password" required></div>
    <div class="form-group"><label>Konfirmasi Password</label><input type="password" name="konfirmasi_password" placeholder="Ulangi password" required></div>
    <button class="btn btn-full" type="submit">Daftar</button>
  </form>
  <p class="auth-foot">Sudah memiliki akun? &nbsp;<a href="login.php">Login</a></p>
</div></body></html>
