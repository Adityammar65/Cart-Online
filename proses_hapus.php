<?php
    $kode_produk=$_GET['kode'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Proses Hapus</title>
</head>
<body>
    <h1>Konfirmasi Proses Hapus</h1>
    <hr>
    Berhasil menghapuskan data produl dengan kode: <?= $kode_produk ?>
    <hr>
    <a href="index.php">Kembali ke List Produk</a>
</body>
</html>