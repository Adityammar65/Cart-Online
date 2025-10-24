<?php
    define("Id_produk", "Pr-001");
    $nama = "Produk ABC";
    $desk = "Ini Deskripsi Produk";
    $stok = 20;
    $harga = 5000;
?>

<!DOCTYPE html>
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Produk</title>
</head>
<body>
    <h1>Detail Produk</h1>
    <hr>
    <table border = "0">
        <tr>
            <td>ID Produk</td>
            <td>:</td>
            <td><?php echo Id_produk; ?></td>
        </tr>
        <tr>
            <td>Nama Produk</td>
            <td>:</td>
            <td><?= $nama ?></td>
        </tr>
        <tr>
            <td>Deskripsi Produk</td>
            <td>:</td>
            <td><?= $desk ?></td>
        </tr>
        <tr>
            <td>Stok Produk</td>
            <td>:</td>
            <td><?= $stok ?></td>
        </tr>
        <tr>
            <td>Harga Produk</td>
            <td>:</td>
            <td><?= $harga ?></td>
        </tr>
    </table>
</body>
</html>