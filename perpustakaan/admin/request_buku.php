<?php
include "../middleware/auth.php";
include "../config/database.php";

if ($_SESSION['role'] != "admin") {
  header("Location: ../login.php?pesan=belum_login");
  exit;
}

$cari = isset($_GET['cari']) ? $_GET['cari'] : "";

$query = mysqli_query($koneksi, "
  SELECT request_buku.*, user.nama, user.username
  FROM request_buku
  JOIN user ON request_buku.id_user = user.id_user
  WHERE user.nama LIKE '%$cari%'
     OR user.username LIKE '%$cari%'
     OR request_buku.judul LIKE '%$cari%'
  ORDER BY request_buku.id_request DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Request Buku - Admin</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="container" style="max-width:1200px;">

  <h2>📩 Request Buku (Siswa)</h2>
  <p>Halo Admin, <b><?= $_SESSION['nama']; ?></b></p>

  <a href="index.php" class="btn">⬅ Kembali Dashboard</a>

  <hr style="margin:20px 0;">

  <!-- SEARCH -->
  <form method="GET" style="display:flex; gap:10px; margin-bottom:15px;">
    <input type="text" name="cari" placeholder="Cari nama / judul..."
           value="<?= htmlspecialchars($cari); ?>"
           style="flex:1; padding:10px; border-radius:6px; border:1px solid #ccc;">
    <button type="submit" class="btn" style="width:auto;">Cari</button>
  </form>

  <table style="width:100%; border-collapse:collapse;">
    <tr style="background:#f1f1f1;">
      <th style="border:1px solid #ddd; padding:10px;">No</th>
      <th style="border:1px solid #ddd; padding:10px;">Nama</th>
      <th style="border:1px solid #ddd; padding:10px;">Judul</th>
      <th style="border:1px solid #ddd; padding:10px;">Pengarang</th>
      <th style="border:1px solid #ddd; padding:10px;">Penerbit</th>
      <th style="border:1px solid #ddd; padding:10px;">Tahun</th>
      <th style="border:1px solid #ddd; padding:10px;">Alasan</th>
      <th style="border:1px solid #ddd; padding:10px;">Status</th>
      <th style="border:1px solid #ddd; padding:10px;">Aksi</th>
    </tr>

    <?php $no=1; while($row=mysqli_fetch_assoc($query)) : ?>
    <tr>
      <td style="border:1px solid #ddd; padding:10px;"><?= $no++; ?></td>
      <td style="border:1px solid #ddd; padding:10px;">
        <?= $row['nama']; ?><br>
        <small>@<?= $row['username']; ?></small>
      </td>
      <td style="border:1px solid #ddd; padding:10px;"><?= $row['judul']; ?></td>
      <td style="border:1px solid #ddd; padding:10px;"><?= $row['pengarang']; ?></td>
      <td style="border:1px solid #ddd; padding:10px;"><?= $row['penerbit']; ?></td>
      <td style="border:1px solid #ddd; padding:10px;"><?= $row['tahun']; ?></td>
      <td style="border:1px solid #ddd; padding:10px;"><?= $row['alasan']; ?></td>
      <td style="border:1px solid #ddd; padding:10px;"><b><?= $row['status']; ?></b></td>
      <td style="border:1px solid #ddd; padding:10px;">

        <?php if ($row['status'] == "pending") : ?>
          <a class="btn btn-green" style="width:auto; padding:6px 10px;"
             href="../proses/request_buku_proses.php?aksi=setuju&id=<?= $row['id_request']; ?>">
             Setujui
          </a>

          <a class="btn btn-red" style="width:auto; padding:6px 10px;"
             href="../proses/request_buku_proses.php?aksi=tolak&id=<?= $row['id_request']; ?>">
             Tolak
          </a>
        <?php else : ?>
          -
        <?php endif; ?>

      </td>
    </tr>
    <?php endwhile; ?>
  </table>

</div>

</body>
</html>
