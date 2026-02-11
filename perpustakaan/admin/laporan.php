<?php
include "../middleware/auth.php";
include "../config/database.php";

// proteksi admin
if ($_SESSION['role'] != "admin") {
  header("Location: ../login.php?pesan=belum_login");
  exit;
}

$cari = isset($_GET['cari']) ? $_GET['cari'] : "";
$status = isset($_GET['status']) ? $_GET['status'] : "";
$dari = isset($_GET['dari']) ? $_GET['dari'] : "";
$sampai = isset($_GET['sampai']) ? $_GET['sampai'] : "";

// query utama
$sql = "
  SELECT 
    transaksi.*,
    user.nama,
    anggota.nis,
    anggota.kelas,
    buku.kode_buku,
    buku.judul
  FROM transaksi
  JOIN anggota ON transaksi.id_anggota = anggota.id_anggota
  JOIN user ON anggota.id_user = user.id_user
  JOIN buku ON transaksi.id_buku = buku.id_buku
  WHERE (
    user.nama LIKE '%$cari%' OR
    anggota.nis LIKE '%$cari%' OR
    buku.judul LIKE '%$cari%' OR
    buku.kode_buku LIKE '%$cari%'
  )
";

// filter status
if ($status != "") {
  $sql .= " AND transaksi.status='$status' ";
}

// filter tanggal pinjam
if ($dari != "" && $sampai != "") {
  $sql .= " AND transaksi.tanggal_pinjam BETWEEN '$dari' AND '$sampai' ";
}

$sql .= " ORDER BY transaksi.id_transaksi DESC";

$query = mysqli_query($koneksi, $sql);

// hitung total
$total = mysqli_num_rows($query);

$qDipinjam = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM transaksi WHERE status='dipinjam'");
$dipinjam = mysqli_fetch_assoc($qDipinjam)['total'];

$qKembali = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM transaksi WHERE status='dikembalikan'");
$kembali = mysqli_fetch_assoc($qKembali)['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Laporan Perpustakaan</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<div class="container container-lg">

  <div class="no-print">
    <h2>🧾 Laporan Perpustakaan</h2>
    <p>Halo Admin, <b><?= $_SESSION['nama']; ?></b></p>

    <div class="flex gap-10">
      <a class="btn" href="index.php">⬅ Kembali Dashboard</a>
      <button onclick="window.print()" class="btn btn-green">🖨 Print</button>
    </div>

    <hr class="hr-space">
  </div>

  <!-- FILTER -->
  <form method="GET" class="no-print filter-form">
    <input type="text" name="cari" placeholder="Cari nama / nis / judul..."
           value="<?= htmlspecialchars($cari); ?>">

    <select name="status">
      <option value="">Semua Status</option>
      <option value="dipinjam" <?= ($status=="dipinjam") ? "selected" : ""; ?>>Dipinjam</option>
      <option value="dikembalikan" <?= ($status=="dikembalikan") ? "selected" : ""; ?>>Dikembalikan</option>
    </select>

    <input type="date" name="dari" value="<?= $dari; ?>">
    <input type="date" name="sampai" value="<?= $sampai; ?>">

    <button type="submit" class="btn">Tampilkan</button>
  </form>

  <!-- INFO -->
  <div class="box-info">
    <div class="info">
      <div>Total Data</div>
      <b><?= $total; ?></b>
    </div>
    <div class="info">
      <div>Total Dipinjam</div>
      <b><?= $dipinjam; ?></b>
    </div>
    <div class="info">
      <div>Total Dikembalikan</div>
      <b><?= $kembali; ?></b>
    </div>
  </div>

  <hr class="hr-space">

  <h3>📌 Data Laporan Transaksi</h3>

  <table class="table">
    <tr>
      <th>No</th>
      <th>Nama</th>
      <th>NIS</th>
      <th>Kelas</th>
      <th>Kode Buku</th>
      <th>Judul</th>
      <th>Tgl Pinjam</th>
      <th>Tgl Kembali</th>
      <th>Status</th>
    </tr>

    <?php
    $no = 1;
    mysqli_data_seek($query, 0);
    while ($row = mysqli_fetch_assoc($query)) :
    ?>
      <tr>
        <td><?= $no++; ?></td>
        <td><?= $row['nama']; ?></td>
        <td><?= $row['nis']; ?></td>
        <td><?= $row['kelas']; ?></td>
        <td><?= $row['kode_buku']; ?></td>
        <td><?= $row['judul']; ?></td>
        <td><?= $row['tanggal_pinjam']; ?></td>
        <td><?= ($row['tanggal_kembali'] == NULL) ? "-" : $row['tanggal_kembali']; ?></td>
        <td><?= $row['status']; ?></td>
      </tr>
    <?php endwhile; ?>
  </table>

</div>

</body>
</html>
