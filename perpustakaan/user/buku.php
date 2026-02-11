<?php
include "../middleware/auth.php";
include "../config/database.php";

// proteksi khusus siswa
if ($_SESSION['role'] != "siswa") {
  header("Location: ../login.php?pesan=belum_login");
  exit;
}

// pencarian
$cari = "";
if (isset($_GET['cari'])) {
  $cari = $_GET['cari'];
}

// ambil data buku
$query = mysqli_query($koneksi, "
  SELECT * FROM buku
  WHERE judul LIKE '%$cari%'
     OR kode_buku LIKE '%$cari%'
     OR pengarang LIKE '%$cari%'
     OR penerbit LIKE '%$cari%'
  ORDER BY id_buku DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Buku - Siswa</title>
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
    .btn-pinjam {
      background: #007bff;
    }
    .btn-disable {
      background: #6c757d;
      cursor: not-allowed;
    }
    .alert {
      padding: 10px;
      border-radius: 6px;
      margin: 12px 0;
    }
    .alert-red {
      background: #ffd6d6;
      color: #a10000;
    }
    .alert-green {
      background: #d4edda;
      color: #155724;
    }
  </style>
</head>
<body>

<div class="container" style="max-width: 1200px;">

  <h2>📖 Daftar Buku</h2>
  <p>Halo, <b><?= $_SESSION['nama']; ?></b></p>

  <a class="btn" href="index.php">⬅ Kembali Dashboard</a>

  <hr style="margin: 20px 0;">

  <!-- pesan -->
  <?php if (isset($_GET['pesan'])) : ?>
    <?php if ($_GET['pesan'] == "stok_habis") : ?>
      <div class="alert alert-red">Maaf, stok buku habis!</div>
    <?php elseif ($_GET['pesan'] == "pinjam_berhasil") : ?>
      <div class="alert alert-green">Berhasil meminjam buku!</div>
    <?php endif; ?>
  <?php endif; ?>

  <!-- SEARCH -->
  <form method="GET" style="display:flex; gap:10px; margin-bottom:15px;">
    <input type="text" name="cari" placeholder="Cari judul / kode / pengarang / penerbit..."
           value="<?= htmlspecialchars($cari); ?>"
           style="flex:1; padding:10px; border-radius:6px; border:1px solid #ccc;">
    <button type="submit" class="btn" style="width:auto;">Cari</button>
  </form>

  <h3>📚 List Buku</h3>

  <table>
    <tr>
      <th>No</th>
      <th>Kode</th>
      <th>Judul</th>
      <th>Pengarang</th>
      <th>Penerbit</th>
      <th>Tahun</th>
      <th>Stok</th>
      <th>Aksi</th>
    </tr>

    <?php
    $no = 1;
    while ($row = mysqli_fetch_assoc($query)) :
    ?>
      <tr>
        <td><?= $no++; ?></td>
        <td><?= $row['kode_buku']; ?></td>
        <td><?= $row['judul']; ?></td>
        <td><?= $row['pengarang']; ?></td>
        <td><?= $row['penerbit']; ?></td>
        <td><?= $row['tahun']; ?></td>
        <td><?= $row['stok']; ?></td>
        <td>
          <?php if ($row['stok'] > 0) : ?>
            <form action="../proses/pinjam_proses.php" method="POST" style="margin:0;">
              <input type="hidden" name="id_buku" value="<?= $row['id_buku']; ?>">
              <button type="submit" class="btn-sm btn-pinjam"
                      onclick="return confirm('Yakin ingin meminjam buku ini?')">
                Pinjam
              </button>
            </form>
          <?php else : ?>
            <span class="btn-sm btn-disable">Stok Habis</span>
          <?php endif; ?>
        </td>
      </tr>
    <?php endwhile; ?>
  </table>

</div>

</body>
</html>
