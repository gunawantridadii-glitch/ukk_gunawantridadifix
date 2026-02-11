<?php
session_start();

if (isset($_SESSION['role'])) {
  if ($_SESSION['role'] == "admin") {
    header("Location: admin/index.php");
  } else {
    header("Location: user/index.php");
  }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Perpustakaan</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

  <div class="container">
    <h2>🔐 Login Perpustakaan</h2>

    <?php if (isset($_GET['pesan'])) : ?>
      <?php if ($_GET['pesan'] == "gagal") : ?>
        <p class="alert alert-red">Username atau password salah!</p>
      <?php elseif ($_GET['pesan'] == "belum_login") : ?>
        <p class="alert alert-yellow">Silakan login terlebih dahulu.</p>
      <?php elseif ($_GET['pesan'] == "register_berhasil") : ?>
        <p class="alert alert-green">Register berhasil, silakan login.</p>
      <?php endif; ?>
    <?php endif; ?>

    <form action="proses/login_proses.php" method="POST">
      <label>Username</label>
      <input type="text" name="username" placeholder="Masukkan username" required>

      <label>Password</label>
      <input type="password" name="password" placeholder="Masukkan password" required>

      <button type="submit" class="btn">Login</button>
    </form>

    <p style="margin-top: 15px;">
      Belum punya akun? <a href="register.php">Register Siswa</a>
    </p>

    <p style="margin-top: 10px;">
      <a href="index.php">⬅ Kembali ke Beranda</a>
    </p>
  </div>

</body>
</html>
