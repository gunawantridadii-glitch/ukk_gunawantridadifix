<?php
session_start();

if (!isset($_SESSION['id_user'])) {
  header("Location: ../login.php?pesan=belum_login");
  exit;
}

if (!isset($_SESSION['role'])) {
  header("Location: ../login.php?pesan=belum_login");
  exit;
}
