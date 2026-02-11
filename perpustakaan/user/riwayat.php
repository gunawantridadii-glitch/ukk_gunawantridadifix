<?php
include "../middleware/auth.php";
include "../config/database.php";

// proteksi khusus siswa
if ($_SESSION['role'] != "siswa") {
  header("Location: ../login.php?pesan=belum_login");
  exit;
}

$id_user = $_SESSION['id_user'];

// ambil id_anggota
$qAnggota = mysqli_query($koneksi, "SELECT * FROM anggota WHERE id_user='$id_user'");
$anggota = mysqli_fetch_assoc($qAnggota);

$id_anggota = $anggota['id_anggota'];

// pencarian
$cari = "";
if (isset($_GET['cari'])) {
  $cari = $_GET['cari'];
}

// ambil riwayat transaksi siswa
$query = mysqli_query($koneksi, "
  SELECT transaksi.*, buku.kode_buku, buku.judul
  FROM transaksi
  JOIN buku ON transaksi.id_buku = buku.id_buku
  WHERE transaksi.id_anggota='$id_anggota'
    AND (
      buku.judul LIKE '%$cari%'
      OR buku.kode_buku LIKE '%$cari%'
      OR transaksi.status LIKE '%$cari%'
    )
  ORDER BY transaksi.id_transaksi DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Riwayat Peminjaman - Siswa</title>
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
    th {
      background: #f1f1f1;
    }
    .badge {
      padding: 5px 10px;
      border-radius: 6px;
      font-size: 12px;
      color: white;
      display: inline-block;
    }
    .dipinjam {
      background: #ffc107;
      color: #000;
    }
    .dikembalikan {
      background: #28a745;
    }
  </style>
</head>
<body>

<div class="container" style="max-width: 1100px;">

  <h2>🧾 Riwayat Peminjaman</h2>
  <p>Halo, <b><?= $_SESSION['nama']; ?></b></p>

  <a class="btn" href="index.php">⬅ Kembali Dashboard</a>

  <hr style="margin: 20px 0;">

  <!-- pesan -->
  <?php if (isset($_GET['pesan'])) : ?>
    <?php if ($_GET['pesan'] == "pinjam_berhasil") : ?>
      <div class="alert alert-green">Berhasil meminjam buku!</div>
    <?php endif; ?>
  <?php endif; ?>

  <!-- SEARCH -->
  <form method="GET" style="display:flex; gap:10px; margin-bottom:15px;">
    <input type="text" name="cari" placeholder="Cari judul / kode buku / status..."
           value="<?= htmlspecialchars($cari); ?>"
           style="flex:1; padding:10px; border-radius:6px; border:1px solid #ccc;">
    <button type="submit" class="btn" style="width:auto;">Cari</button>
  </form>

  <h3>📌 Data Transaksi Anda</h3>

  <table>
    <tr>
      <th>No</th>
      <th>Kode Buku</th>
      <th>Judul Buku</th>
      <th>Tanggal Pinjam</th>
      <th>Tanggal Kembali</th>
      <th>Status</th>
    </tr>

    <?php
    $no = 1;
    while ($row = mysqli_fetch_assoc($query)) :
    ?>
      <tr>
        <td><?= $no++; ?></td>
        <td><?= $row['kode_buku']; ?></td>
        <td><?= $row['judul']; ?></td>
        <td><?= $row['tanggal_pinjam']; ?></td>
        <td><?= $row['tanggal_kembali'] ? $row['tanggal_kembali'] : '-'; ?></td>
        <td>
          <?php if ($row['status'] == "dipinjam") : ?>
            <span class="badge dipinjam">Dipinjam</span>
          <?php else : ?>
            <span class="badge dikembalikan">Dikembalikan</span>
          <?php endif; ?>
        </td>
      </tr>
    <?php endwhile; ?>
  </table>

</div>

</body>
</html>
