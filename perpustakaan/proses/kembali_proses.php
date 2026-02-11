<?php
include "../config/database.php";

$id_transaksi = $_GET['id'];

$data = mysqli_query($koneksi, "SELECT * FROM transaksi WHERE id_transaksi='$id_transaksi'");
$trx = mysqli_fetch_assoc($data);

$id_buku = $trx['id_buku'];

$tanggal_kembali = date("Y-m-d");

mysqli_query($koneksi, "UPDATE transaksi SET
tanggal_kembali='$tanggal_kembali',
status='dikembalikan'
WHERE id_transaksi='$id_transaksi'");

mysqli_query($koneksi, "UPDATE buku SET stok = stok + 1 WHERE id_buku='$id_buku'");

header("Location: ../admin/transaksi.php?pesan=buku_dikembalikan");
