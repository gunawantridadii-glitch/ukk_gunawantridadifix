<?php
session_start();
include "../config/database.php";

if (!isset($_SESSION['role'])) {
  header("Location: ../login.php?pesan=belum_login");
  exit;
}

$aksi = isset($_GET['aksi']) ? $_GET['aksi'] : "";

/* =========================================================
   USER - TAMBAH REQUEST
========================================================= */
if ($aksi == "tambah") {

  // hanya user
  if ($_SESSION['role'] != "user") {
    header("Location: ../login.php?pesan=belum_login");
    exit;
  }

  $id_user   = $_SESSION['id_user'];
  $judul     = mysqli_real_escape_string($koneksi, $_POST['judul']);
  $pengarang = mysqli_real_escape_string($koneksi, $_POST['pengarang']);
  $penerbit  = mysqli_real_escape_string($koneksi, $_POST['penerbit']);
  $tahun     = mysqli_real_escape_string($koneksi, $_POST['tahun']);
  $alasan    = mysqli_real_escape_string($koneksi, $_POST['alasan']);

  // status default = menunggu
  $status = "menunggu";

  $insert = mysqli_query($koneksi, "
    INSERT INTO request_buku (id_user, judul, pengarang, penerbit, tahun, alasan, status, tanggal_request)
    VALUES ('$id_user', '$judul', '$pengarang', '$penerbit', '$tahun', '$alasan', '$status', NOW())
  ");

  if ($insert) {
    header("Location: ../user/request_buku.php?pesan=berhasil");
  } else {
    header("Location: ../user/request_buku.php?pesan=gagal");
  }
  exit;
}

/* =========================================================
   ADMIN - TERIMA REQUEST
========================================================= */
if ($aksi == "terima") {

  if ($_SESSION['role'] != "admin") {
    header("Location: ../login.php?pesan=belum_login");
    exit;
  }

  $id = $_GET['id'];

  $update = mysqli_query($koneksi, "
    UPDATE request_buku SET status='diterima'
    WHERE id_request='$id'
  ");

  header("Location: ../admin/request_buku.php");
  exit;
}

/* =========================================================
   ADMIN - TOLAK REQUEST
========================================================= */
if ($aksi == "tolak") {

  if ($_SESSION['role'] != "admin") {
    header("Location: ../login.php?pesan=belum_login");
    exit;
  }

  $id = $_GET['id'];

  $update = mysqli_query($koneksi, "
    UPDATE request_buku SET status='ditolak'
    WHERE id_request='$id'
  ");

  header("Location: ../admin/request_buku.php");
  exit;
}

/* =========================================================
   ADMIN - HAPUS REQUEST
========================================================= */
if ($aksi == "hapus") {

  if ($_SESSION['role'] != "admin") {
    header("Location: ../login.php?pesan=belum_login");
    exit;
  }

  $id = $_GET['id'];

  $hapus = mysqli_query($koneksi, "
    DELETE FROM request_buku WHERE id_request='$id'
  ");

  header("Location: ../admin/request_buku.php");
  exit;
}

/* =========================================================
   JIKA AKSI TIDAK DIKENAL
========================================================= */
header("Location: ../index.php");
exit;
?>
