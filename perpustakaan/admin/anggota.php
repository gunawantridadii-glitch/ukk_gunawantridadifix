<?php
include "../middleware/auth.php";
include "../config/database.php";

// proteksi admin
if ($_SESSION['role'] != "admin") {
  header("Location: ../login.php?pesan=belum_login");
  exit;
}

// pencarian
$cari = "";
if (isset($_GET['cari'])) {
  $cari = $_GET['cari'];
}

// ambil data anggota + user
$query = mysqli_query($koneksi, "
  SELECT anggota.*, user.nama, user.username
  FROM anggota
  JOIN user ON anggota.id_user = user.id_user
  WHERE user.nama LIKE '%$cari%'
     OR anggota.nis LIKE '%$cari%'
     OR anggota.kelas LIKE '%$cari%'
     OR user.username LIKE '%$cari%'
  ORDER BY anggota.id_anggota DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kelola Anggota - Admin</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="container" style="max-width: 1100px;">

  <h2>👥 Kelola Anggota</h2>
  <p>Halo Admin, <b><?= $_SESSION['nama']; ?></b></p>

  <a class="btn" href="index.php">⬅ Kembali Dashboard</a>

  <hr style="margin: 20px 0;">

  <!-- SEARCH -->
  <form method="GET" class="form-search">
    <input type="text" name="cari" placeholder="Cari nama / NIS / kelas / username..."
           value="<?= htmlspecialchars($cari); ?>">
    <button type="submit" class="btn btn-search">Cari</button>
  </form>

  <h3>📌 Data Anggota (Siswa)</h3>

  <table class="table">
    <tr>
      <th>No</th>
      <th>Nama</th>
      <th>Username</th>
      <th>NIS</th>
      <th>Kelas</th>
      <th>No HP</th>
      <th>Alamat</th>
      <th>Aksi</th>
    </tr>

    <?php
    $no = 1;
    if (mysqli_num_rows($query) == 0) :
    ?>
      <tr>
        <td colspan="8" style="text-align:center;">Data anggota tidak ditemukan.</td>
      </tr>
    <?php endif; ?>

    <?php while ($row = mysqli_fetch_assoc($query)) : ?>
      <tr>
        <td><?= $no++; ?></td>
        <td><?= $row['nama']; ?></td>
        <td><?= $row['username']; ?></td>
        <td><?= $row['nis']; ?></td>
        <td><?= $row['kelas']; ?></td>
        <td><?= $row['no_hp']; ?></td>
        <td><?= $row['alamat']; ?></td>
        <td>
          <a class="btn-sm btn-hapus"
             href="../proses/anggota_proses.php?aksi=hapus&id=<?= $row['id_anggota']; ?>"
             onclick="return confirm('Yakin hapus anggota ini?')">
             Hapus
          </a>
        </td>
      </tr>
    <?php endwhile; ?>
  </table>

</div>

</body>
</html>
