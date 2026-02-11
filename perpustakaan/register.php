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
  <title>Register Siswa - Perpustakaan</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

  <div class="container">
    <h2>📝 Register Siswa</h2>
    <p>Silakan isi data dengan benar.</p>

    <?php if (isset($_GET['pesan'])) : ?>
      <?php if ($_GET['pesan'] == "username_sudah_ada") : ?>
        <p class="alert alert-red">Username sudah dipakai, coba yang lain!</p>
      <?php endif; ?>
    <?php endif; ?>

    <form action="proses/register_proses.php" method="POST">

      <label>Nama Lengkap</label>
      <input type="text" name="nama" placeholder="Contoh: Budi Santoso" required>

      <label>Username</label>
      <input type="text" name="username" placeholder="Contoh: budi123" required>

      <label>Password</label>
      <input type="password" name="password" placeholder="Buat password" required>

      <hr style="margin: 20px 0;">

      <label>NIS</label>
      <input type="text" name="nis" placeholder="Contoh: 12345678" required>

      <label>Kelas</label>
      <input type="text" name="kelas" placeholder="Contoh: XI RPL 1" required>

      <label>Alamat</label>
      <input type="text" name="alamat" placeholder="Contoh: Sleman, Yogyakarta" required>

      <label>No HP</label>
      <input type="text" name="no_hp" placeholder="Contoh: 08xxxxxxxxxx" required>

      <button type="submit" class="btn btn-green">Register</button>
    </form>

    <p style="margin-top: 15px;">
      Sudah punya akun? <a href="login.php">Login</a>
    </p>

    <p style="margin-top: 10px;">
      <a href="index.php">⬅ Kembali ke Beranda</a>
    </p>
  </div>

</body>
</html>
