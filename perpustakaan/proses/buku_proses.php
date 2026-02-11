<?php
include "../config/database.php";

$aksi = $_GET['aksi'];

if ($aksi == "tambah") {
    $kode = $_POST['kode_buku'];
    $judul = $_POST['judul'];
    $pengarang = $_POST['pengarang'];
    $penerbit = $_POST['penerbit'];
    $tahun = $_POST['tahun'];
    $stok = $_POST['stok'];

    mysqli_query($koneksi, "INSERT INTO buku (kode_buku, judul, pengarang, penerbit, tahun, stok)
    VALUES ('$kode','$judul','$pengarang','$penerbit','$tahun','$stok')");

    header("Location: ../admin/buku.php");
}

elseif ($aksi == "hapus") {
    $id = $_GET['id'];
    mysqli_query($koneksi, "DELETE FROM buku WHERE id_buku='$id'");
    header("Location: ../admin/buku.php");
}

elseif ($aksi == "edit") {
    $id = $_POST['id_buku'];
    $kode = $_POST['kode_buku'];
    $judul = $_POST['judul'];
    $pengarang = $_POST['pengarang'];
    $penerbit = $_POST['penerbit'];
    $tahun = $_POST['tahun'];
    $stok = $_POST['stok'];

    mysqli_query($koneksi, "UPDATE buku SET
    kode_buku='$kode',
    judul='$judul',
    pengarang='$pengarang',
    penerbit='$penerbit',
    tahun='$tahun',
    stok='$stok'
    WHERE id_buku='$id'");

    header("Location: ../admin/buku.php");
}
