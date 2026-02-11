<?php
include "../middleware/auth.php";
include "../config/database.php";

// proteksi khusus siswa
if ($_SESSION['role'] != "siswa") {
  header("Location: ../login.php?pesan=belum_login");
  exit;
}

// ambil data anggota berdasarkan id_user
$id_user = $_SESSION['id_user'];

$qAnggota = mysqli_query($koneksi, "SELECT * FROM anggota WHERE id_user='$id_user'");
$anggota = mysqli_fetch_assoc($qAnggota);

$id_anggota = $anggota['id_anggota'];

// hitung buku dipinjam
$qPinjam = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM transaksi 
  WHERE id_anggota='$id_anggota' AND status='dipinjam'");
$dataPinjam = mysqli_fetch_assoc($qPinjam);

// hitung riwayat transaksi
$qRiwayat = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM transaksi 
  WHERE id_anggota='$id_anggota'");
$dataRiwayat = mysqli_fetch_assoc($qRiwayat);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Siswa - Perpustakaan</title>
  <link rel="stylesheet" href="../assets/css/style.css">

  <style>
    .info-box {
      display: flex;
      gap: 10px;
      margin-top: 15px;
      flex-wrap: wrap;
    }
    .card {
      flex: 1;
      min-width: 200px;
      background: #f8f9fa;
      border: 1px solid #ddd;
      padding: 15px;
      border-radius: 10px;
      text-align: left;
    }
    .card h3 {
      margin: 0;
      font-size: 16px;
    }
    .card p {
      margin: 8px 0 0;
      font-size: 20px;
      font-weight: bold;
    }
  </style>
</head>
<body>

<div class="container" style="max-width: 900px;">

  <h2>📌 Dashboard Siswa</h2>
  <p>Selamat datang, <b><?= $_SESSION['nama']; ?></b></p>

  <hr style="margin: 20px 0;">

  <div style="text-align:left;">
    <p><b>NIS:</b> <?= $anggota['nis']; ?></p>
    <p><b>Kelas:</b> <?= $anggota['kelas']; ?></p>
  </div>

  <div class="info-box">
    <div class="card">
      <h3>📚 Buku Sedang Dipinjam</h3>
      <p><?= $dataPinjam['total']; ?></p>
    </div>

    <div class="card">
      <h3>🧾 Total Riwayat Transaksi</h3>
      <p><?= $dataRiwayat['total']; ?></p>
    </div>
  </div>

  <hr style="margin: 20px 0;">


  <a class="btn" href="pinjam.php">📌 Pinjam Buku</a>
  <a class="btn" href="riwayat.php">🧾 Riwayat Peminjaman</a>
  <a class="btn btn-green" href="kembali.php">🔄 Pengembalian</a>
  <a href="request_buku.php" class="btn btn-green">📩 Request Buku</a>






  <a class="btn" href="../logout.php">🚪 Logout</a>
  




  <p style="margin-top: 15px;">
    <a href="../index.php">⬅ Kembali ke Beranda</a>
  </p>

</div>

</body>
</html>
