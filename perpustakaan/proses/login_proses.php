<?php
session_start();
include "../config/database.php";

$username = $_POST['username'];
$password = $_POST['password'];

$password_hash = hash('sha256', $password);

$query = mysqli_query($koneksi, "SELECT * FROM user WHERE username='$username' AND password='$password_hash'");
$data = mysqli_fetch_assoc($query);

if ($data) {
    $_SESSION['id_user'] = $data['id_user'];
    $_SESSION['nama'] = $data['nama'];
    $_SESSION['role'] = $data['role'];

    if ($data['role'] == 'admin') {
        header("Location: ../admin/index.php");
    } else {
        header("Location: ../user/index.php");
    }
} else {
    header("Location: ../login.php?pesan=gagal");
}
