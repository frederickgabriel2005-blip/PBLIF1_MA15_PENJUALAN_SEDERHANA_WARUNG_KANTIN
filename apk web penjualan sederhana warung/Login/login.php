<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="auth-container">
    <h1>Login</h1>
    <p>Masuk untuk mencatat penjualan dan pengeluaran harian.</p>

    <form>
        <label>Username</label>
        <input type="text" placeholder="Masukkan username">

        <label>Password</label>
        <input type="password" placeholder="Masukkan password">

        <button type="button" onclick="location.href='dashboard.php'">
            Masuk
        </button>
    </form>

    <div class="auth-footer">
        Belum memiliki akun?
        <a href="register.php">Registrasi</a>
    </div>
</div>

</body>
</html>
