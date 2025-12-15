<?php
session_start();
include 'koneksi.php';
if (!isset($_SESSION['uid'])) header('Location: login.php');

$uid = $_SESSION['uid'];
$q = mysqli_query($koneksi,
    "SELECT * FROM transaksi WHERE user_id=$uid ORDER BY tanggal DESC"
);
?>

<!DOCTYPE html>
<html>
<head>
  <title>Riwayat Transaksi</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container" style="width:700px">
  <h2>Riwayat Transaksi</h2>

  <a href="index.php">← Kembali</a>

  <table>
   <table>
<tr>
  <th>Tanggal</th>
  <th>Jenis</th>
  <th>Jumlah</th>
  <th>Keterangan</th>
  <th>Aksi</th>
</tr>

<?php while ($d = mysqli_fetch_assoc($q)): ?>
<tr>
  <td><?= $d['tanggal'] ?></td>
  <td><?= ucfirst($d['jenis']) ?></td>
  <td>Rp <?= number_format($d['jumlah']) ?></td>
  <td><?= $d['keterangan'] ?></td>
  <td>
    <form action="hapus.php" method="POST" onsubmit="return confirm('Yakin hapus data?')">
      <input type="hidden" name="id" value="<?= $d['id'] ?>">
      <button class="btn-hapus">Hapus</button>
    </form>
  </td>
</tr>
<?php endwhile; ?>
</table>

</div>

</body>
</html>
