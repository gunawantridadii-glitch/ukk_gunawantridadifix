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

$query = mysqli_query($koneksi, "SELECT * FROM buku 
  WHERE judul LIKE '%$cari%' 
  OR pengarang LIKE '%$cari%'
  OR penerbit LIKE '%$cari%'
  OR kode_buku LIKE '%$cari%'
  ORDER BY id_buku DESC
");

// untuk edit
$edit = null;
if (isset($_GET['edit'])) {
  $id_edit = $_GET['edit'];
  $qedit = mysqli_query($koneksi, "SELECT * FROM buku WHERE id_buku='$id_edit'");
  $edit = mysqli_fetch_assoc($qedit);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kelola Buku - Admin</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>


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
    }
    th {
      background: #f1f1f1;
    }
    .btn-sm {
      padding: 6px 10px;
      font-size: 12px;
      border-radius: 6px;
      display: inline-block;
      text-decoration: none;
      color: white;
      margin-right: 5px;
    }
    .btn-edit {
      background: #28a745;
    }
    .btn-hapus {
      background: #dc3545;
    }
    .form-box {
      text-align: left;
      margin-top: 15px;
    }
    .form-box input {
      width: 100%;
      padding: 10px;
      margin-top: 5px;
      margin-bottom: 10px;
      border: 1px solid #ccc;
      border-radius: 6px;
    }
  </style>
</head>
<body>

<div class="container" style="max-width: 1000px;">

  <h2>📚 Kelola Buku</h2>
  <p>Halo Admin, <b><?= $_SESSION['nama']; ?></b></p>

  <a class="btn" href="index.php">⬅ Kembali Dashboard</a>

  <hr style="margin: 20px 0;">

  <!-- SEARCH -->
  <form method="GET" style="display:flex; gap:10px; margin-bottom:15px;">
    <input type="text" name="cari" placeholder="Cari judul/kode/pengarang/penerbit..."
           value="<?= htmlspecialchars($cari); ?>" style="flex:1; padding:10px; border-radius:6px; border:1px solid #ccc;">
    <button type="submit" class="btn" style="width:auto;">Cari</button>
  </form>

  <!-- FORM TAMBAH / EDIT -->
  <div class="form-box">
    <?php if ($edit) : ?>
      <h3>✏️ Edit Buku</h3>
      <form action="../proses/buku_proses.php?aksi=edit" method="POST">
        <input type="hidden" name="id_buku" value="<?= $edit['id_buku']; ?>">

        <label>Kode Buku</label>
        <input type="text" name="kode_buku" required value="<?= $edit['kode_buku']; ?>">

        <label>Judul</label>
        <input type="text" name="judul" required value="<?= $edit['judul']; ?>">

        <label>Pengarang</label>
        <input type="text" name="pengarang" required value="<?= $edit['pengarang']; ?>">

        <label>Penerbit</label>
        <input type="text" name="penerbit" required value="<?= $edit['penerbit']; ?>">

        <label>Tahun</label>
        <input type="number" name="tahun" required value="<?= $edit['tahun']; ?>">

        <label>Stok</label>
        <input type="number" name="stok" required value="<?= $edit['stok']; ?>">

        <button type="submit" class="btn btn-green">Update</button>
        <a href="buku.php" class="btn btn-red">Batal</a>
      </form>

    <?php else : ?>
      <h3>➕ Tambah Buku</h3>
      <form action="../proses/buku_proses.php?aksi=tambah" method="POST">

        <label>Kode Buku</label>
        <input type="text" name="kode_buku" required placeholder="Contoh: BK001">

        <label>Judul</label>
        <input type="text" name="judul" required placeholder="Judul buku">

        <label>Pengarang</label>
        <input type="text" name="pengarang" required placeholder="Nama pengarang">

        <label>Penerbit</label>
        <input type="text" name="penerbit" required placeholder="Nama penerbit">

        <label>Tahun</label>
        <input type="number" name="tahun" required placeholder="Contoh: 2020">

        <label>Stok</label>
        <input type="number" name="stok" required placeholder="Contoh: 10">

        <button type="submit" class="btn btn-green">Simpan</button>
      </form>
    <?php endif; ?>
  </div>

  <hr style="margin: 20px 0;">

  <!-- TABEL DATA -->
  <h3>📖 Data Buku</h3>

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
          <a class="btn-sm btn-edit" href="buku.php?edit=<?= $row['id_buku']; ?>">Edit</a>
          <a class="btn-sm btn-hapus"
             href="../proses/buku_proses.php?aksi=hapus&id=<?= $row['id_buku']; ?>"
             onclick="return confirm('Yakin hapus buku ini?')">
             Hapus
          </a>
        </td>
      </tr>
    <?php endwhile; ?>
  </table>

</div>

</body>
</html>
