<?php
session_start();
include "../config/database.php";

$id_buku = $_POST['id_buku'];
$id_user = $_SESSION['id_user'];

$dataAnggota = mysqli_query($koneksi, "SELECT * FROM anggota WHERE id_user='$id_user'");
$anggota = mysqli_fetch_assoc($dataAnggota);

$id_anggota = $anggota['id_anggota'];

$dataBuku = mysqli_query($koneksi, "SELECT * FROM buku WHERE id_buku='$id_buku'");
$buku = mysqli_fetch_assoc($dataBuku);

if ($buku['stok'] <= 0) {
    header("Location: ../user/buku.php?pesan=stok_habis");
    exit;
}

$tanggal_pinjam = date("Y-m-d");

mysqli_query($koneksi, "INSERT INTO transaksi (id_anggota, id_buku, tanggal_pinjam, status)
VALUES ('$id_anggota', '$id_buku', '$tanggal_pinjam', 'dipinjam')");

mysqli_query($koneksi, "UPDATE buku SET stok = stok - 1 WHERE id_buku='$id_buku'");

header("Location: ../user/riwayat.php?pesan=pinjam_berhasil");
