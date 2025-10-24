<?php
    $jumlah = 0;

    $arr_produk=[
        [
            'kode_produk'=>'Pr-001',
            'nama_produk'=>'Nutrisari',
            'stok_produk'=>10,
            'harga_produk'=>1000,
            'desk_produk'=>'Jeruk kok makan jeruk',
        ],
        [
            'kode_produk'=>'Pr-002',
            'nama_produk'=>'Jasjus',
            'stok_produk'=>12,
            'harga_produk'=>1200,
            'desk_produk'=>'Segerrr',
        ],
        [
            'kode_produk'=>'Pr-003',
            'nama_produk'=>'Marimar',
            'stok_produk'=>20,
            'harga_produk'=>2000,
            'desk_produk'=>'Auuuu',
        ],
        [
            'kode_produk'=>'Pr-004',
            'nama_produk'=>'Finto',
            'stok_produk'=>31,
            'harga_produk'=>3100,
            'desk_produk'=>'Manis e poll',
        ],
        [
            'kode_produk'=>'Pr-005',
            'nama_produk'=>'Cola-cola',
            'stok_produk'=>30,
            'harga_produk'=>3000,
            'desk_produk'=>'Gantinya Coca-cola'
        ],
        [
            'kode_produk'=>'Pr-006',
            'nama_produk'=>'Frestea',
            'stok_produk'=>25,
            'harga_produk'=>5000,
            'desk_produk'=>'Dingin segerrr',
        ],
        ];
?>

<!DOCTYPE html>
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List Produk</title>
</head>
<body>
    <h1>List Produk</h1>
    <hr>
    <a href="form_produk.php">Tambah Produk</a>
    <table border = 1>
        <tr>
            <th>No.</th>
            <th>Kode</th>
            <th>Nama</th>
            <th>Stok</th>
            <th>Harga</th>
            <th>Deskripsi</th>
            <th>Aksi</th>
        </tr>
        <?php
            foreach($arr_produk as $index=>$row) { ?>
            <tr>
                <td><?= ($index+1) ?></td>
                <td>
                    <a href="detail_produk.php">
                        <?= $row['kode_produk']?>
                    </a>
                </td>
                <td><?= $row['nama_produk']?></td>
                <td><?= $row['stok_produk']?></td>
                <td>Rp<?= $row['harga_produk']?></td>
                <td><?= $row['desk_produk']?></td>
                <td>
                    <a href="form_produk.php?kode=<?= $row['kode_produk']?>">Ubah</a>
                    <a href="proses_hapus.php?kode=<?= $row['kode_produk']?>">Hapus</a>
                </td>
                <?php $jumlah++;?>
            </tr>
        <?php } ?> 
    </table>

    <p>Jumlah barang saat ini : <?= $jumlah; ?></p>
</body>
</html>