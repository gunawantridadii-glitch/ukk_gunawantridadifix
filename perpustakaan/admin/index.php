<?php
include "../middleware/auth.php";

// proteksi khusus admin
if ($_SESSION['role'] != "admin") {
  header("Location: ../login.php?pesan=belum_login");
  exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Admin - Perpustakaan</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

  <div class="container">
    <h2>📌 Dashboard Admin</h2>
    <p>Selamat datang, <b><?= $_SESSION['nama']; ?></b></p>

    <hr style="margin: 20px 0;">

    <a class="btn" href="buku.php">📚 Kelola Buku</a>
    <a class="btn btn-green" href="anggota.php">👥 Kelola Anggota</a>
    <a class="btn" href="transaksi.php">🔄 Data Transaksi</a>
    <a class="btn" href="request_buku.php">📩 Request Buku</a>
    <a class="btn btn-green" href="laporan.php">🧾 Laporan</a>
    

    <a class="btn btn-red" href="../logout.php">🚪 Logout</a>

    <p style="margin-top: 15px;">
      <a href="../index.php">⬅ Kembali ke Beranda</a>
    </p>
  </div>

</body>
</html>
