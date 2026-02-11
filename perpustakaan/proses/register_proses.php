<?php
include "../config/database.php";

$nama     = $_POST['nama'];
$username = $_POST['username'];
$password = $_POST['password'];
$nis      = $_POST['nis'];
$kelas    = $_POST['kelas'];
$alamat   = $_POST['alamat'];
$no_hp    = $_POST['no_hp'];

$password_hash = hash('sha256', $password);

$cek = mysqli_query($koneksi, "SELECT * FROM user WHERE username='$username'");
if (mysqli_num_rows($cek) > 0) {
    header("Location: ../register.php?pesan=username_sudah_ada");
    exit;
}

mysqli_query($koneksi, "INSERT INTO user (nama, username, password, role)
VALUES ('$nama', '$username', '$password_hash', 'siswa')");

$id_user = mysqli_insert_id($koneksi);

mysqli_query($koneksi, "INSERT INTO anggota (id_user, nis, kelas, alamat, no_hp)
VALUES ('$id_user', '$nis', '$kelas', '$alamat', '$no_hp')");

header("Location: ../login.php?pesan=register_berhasil");
