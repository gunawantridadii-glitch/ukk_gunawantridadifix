<?php
include "../middleware/auth.php";
include "../config/database.php";

// proteksi siswa
if ($_SESSION['role'] != "siswa") {
  header("Location: ../login.php?pesan=belum_login");
  exit;
}

$id_user = $_SESSION['id_user'];

// ambil id_anggota
$qAnggota = mysqli_query($koneksi, "SELECT * FROM anggota WHERE id_user='$id_user'");
$anggota = mysqli_fetch_assoc($qAnggota);

$id_anggota = $anggota['id_anggota'];

// ambil transaksi yang masih dipinjam
$query = mysqli_query($koneksi, "
  SELECT transaksi.*, buku.kode_buku, buku.judul
  FROM transaksi
  JOIN buku ON transaksi.id_buku = buku.id_buku
  WHERE transaksi.id_anggota='$id_anggota'
    AND transaksi.status='dipinjam'
  ORDER BY transaksi.id_transaksi DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pengembalian Buku - Siswa</title>
  <link rel="stylesheet" href="../assets/css/style.css">

  <style>
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 15px;
      font-size: 14px;
    }
    th, td {
      border: 1px solid #ddd;
      padding: 10px;
      text-align: left;
      vertical-align: top;
    }
    th { background: #f1f1f1; }

    .btn-sm {
      padding: 6px 10px;
      font-size: 12px;
      border-radius: 6px;
      text-decoration: none;
      color: white;
      display: inline-block;
      border: none;
      cursor: pointer;
    }
    .btn-kembali {
      background: #28a745;
    }
  </style>
</head>
<body>

<div class="container" style="max-width: 1100px;">

  <h2>🔄 Pengembalian Buku</h2>
  <p>Halo, <b><?= $_SESSION['nama']; ?></b></p>

  <a class="btn" href="index.php">⬅ Kembali Dashboard</a>

  <hr style="margin: 20px 0;">

  <?php if (isset($_GET['pesan'])) : ?>
    <?php if ($_GET['pesan'] == "berhasil") : ?>
      <p class="alert alert-green">Buku berhasil dikembalikan!</p>
    <?php endif; ?>
  <?php endif; ?>

  <h3>📌 Buku yang Sedang Dipinjam</h3>

  <table>
    <tr>
      <th>No</th>
      <th>Kode Buku</th>
      <th>Judul Buku</th>
      <th>Tanggal Pinjam</th>
      <th>Aksi</th>
    </tr>

    <?php
    $no = 1;
    if (mysqli_num_rows($query) == 0) :
    ?>
      <tr>
        <td colspan="5" style="text-align:center;">Tidak ada buku yang sedang dipinjam.</td>
      </tr>
    <?php
    endif;
    ?>

    <?php while ($row = mysqli_fetch_assoc($query)) : ?>
      <tr>
        <td><?= $no++; ?></td>
        <td><?= $row['kode_buku']; ?></td>
        <td><?= $row['judul']; ?></td>
        <td><?= $row['tanggal_pinjam']; ?></td>
        <td>
          <a class="btn-sm btn-kembali"
             href="../proses/kembali_proses.php?= $row['id_transaksi']; ?>"
             onclick="return confirm('Yakin ingin mengembalikan buku ini?')">
             Kembalikan
          </a>
        </td>
      </tr>
    <?php endwhile; ?>

  </table>

</div>

</body>
</html>
