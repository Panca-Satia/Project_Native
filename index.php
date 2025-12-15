<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['uid'])) header('Location: login.php');

$uid = $_SESSION['uid'];

$masuk = mysqli_fetch_assoc(mysqli_query(
    $koneksi,
    "SELECT SUM(jumlah) AS total FROM transaksi WHERE user_id=$uid AND jenis='masuk'"
))['total'] ?? 0;

$keluar = mysqli_fetch_assoc(mysqli_query(
    $koneksi,
    "SELECT SUM(jumlah) AS total FROM transaksi WHERE user_id=$uid AND jenis='keluar'"
))['total'] ?? 0;

$saldo = $masuk - $keluar;
?>

<!DOCTYPE html>
<html>
<head>
  <title>Dashboard</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
  <h2>Halo, <?= $_SESSION['username'] ?></h2>
  <div class="saldo">Rp <?= number_format($saldo) ?></div>
  <a href="logout.php">Logout</a>

  <div class="nav">
    <a href="tambah.php">+ Tambah Transaksi</a>
    <a href="riwayat.php">Riwayat</a>
  </div>
</div>

</body>
</html>
