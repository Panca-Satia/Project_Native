<?php
session_start();
include 'koneksi.php';
if (!isset($_SESSION['uid'])) header('Location: login.php');

if ($_POST) {
    $uid    = $_SESSION['uid'];
    $jenis  = $_POST['jenis'];
    $jumlah = $_POST['jumlah'];
    $ket    = $_POST['ket'];
    $tgl    = $_POST['tanggal'];

    $stmt = mysqli_prepare($koneksi,
        "INSERT INTO transaksi (user_id, jenis, jumlah, keterangan, tanggal)
         VALUES (?,?,?,?,?)"
    );
    mysqli_stmt_bind_param($stmt, "isiss", $uid, $jenis, $jumlah, $ket, $tgl);
    mysqli_stmt_execute($stmt);

    echo "Tersimpan! <a href='riwayat.php'>Lihat</a>";
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Tambah Transaksi</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
  <h2>Tambah Transaksi</h2>

  <form method="POST">
    <select name="jenis">
      <option value="masuk">Uang Masuk</option>
      <option value="keluar">Uang Keluar</option>
    </select>

    <input type="number" name="jumlah" placeholder="Jumlah">
    <input type="date" name="tanggal">
    <textarea name="ket" placeholder="Keterangan"></textarea>

    <button>Simpan</button>
  </form>
</div>

</body>
</html>
