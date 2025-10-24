<?php 
    define("Id_produk","Pr-001");

    $kode_produk=$_POST['kode_produk'];
    $nama=$_POST['nama_produk'];
    $desk=$_POST['deskripsi_produk'];
    $stok=$_POST['stok_produk'];
    $harga=$_POST['harga_produk'];
    $kategori=$_POST['kategori_produk'];

    $base_url = 'http://localhost/1095/cart_online_1095/';
    $url_back_form = $base_url.'form_produk.php';

    if ($kode_produk == Id_produk) {
        header('Location: '.$url_back_form.'?error=kode_produk&');
    } elseif ($stok <= 1) {
        header('Location: '.$url_back_form.'?error=stok&');
    } elseif ($harga < 1000) {
        header('Location: '.$url_back_form.'?error=harga&');
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Produk</title>
</head>
<body>
    <h1>Konfirmasi Proses</h1>
    <hr>
    Berhasil menambahkan data produk baru! Berikut detail produk baru yang ditambahkan:
    <hr>
    <table border="0">
        <tr>
            <td>ID Produk</td>
            <td>:</td>
            <td><?= $kode_produk; ?></td>
        </tr>
        <tr>
            <td>Nama Produk</td>
            <td>:</td>
            <td><?= $nama; ?></td>
        </tr>
        <tr>
            <td>Deskripsi Produk</td>
            <td>:</td>
            <td><?= $desk; ?></td>
        </tr>
        <tr>
            <td>Stok Produk</td>
            <td>:</td>
            <td><?= $stok; ?></td>
        </tr>
        <tr>
            <td>Harga Produk</td>
            <td>:</td>
            <td><?= $harga; ?></td>
        </tr>
        <tr>
            <td valign="top">Kategori</td>
            <td valign="top">:</td>
            <td>
                <?php
                    for($i=0;$i<count($kategori);$i++){
                        echo ucwords($kategori[$i]).'<br/>';
                    }
                ?>
            </td>
        </tr>
    </table>
    <hr>
    <a href="index.php">Kembali ke List Produk</a>
</body>
</html>