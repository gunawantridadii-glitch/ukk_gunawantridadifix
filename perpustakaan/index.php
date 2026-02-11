<?php
session_start();
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Perpustakaan</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

  <div class="container">
    <h1>📚  Perpustakaan</h1>
    <p>Selamat datang di aplikasi peminjaman Buku</p>

    <?php if (isset($_SESSION['role'])) : ?>
      <p>Halo, <b><?= $_SESSION['nama']; ?></b> (<?= $_SESSION['role']; ?>)</p>

      <?php if ($_SESSION['role'] == "admin") : ?>
        <a class="btn" href="admin/index.php">Masuk Dashboard Admin</a>
      <?php else : ?>
        <a class="btn" href="user/index.php">Masuk Dashboard Siswa</a>
      <?php endif; ?>

      <a class="btn btn-red" href="logout.php">Logout</a>

    <?php else : ?>
      <a class="btn" href="login.php">Login</a>
      <a class="btn btn-green" href="register.php">Register Siswa</a>
    <?php endif; ?>

  </div>

</body>
</html>
