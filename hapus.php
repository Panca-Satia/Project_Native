<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['uid'])) {
    header('Location: login.php');
    exit;
}

$id  = $_POST['id'] ?? null;
$uid = $_SESSION['uid'];

if ($id) {
    $stmt = mysqli_prepare(
        $koneksi,
        "DELETE FROM transaksi WHERE id=? AND user_id=?"
    );
    mysqli_stmt_bind_param($stmt, "ii", $id, $uid);
    mysqli_stmt_execute($stmt);
}

header('Location: riwayat.php');
exit;
