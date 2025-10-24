<?php
    $kode_produk=isset($_GET['kode']) ? $_GET['kode'] : '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Produk</title>
</head>
<body>
    <h1>Form Produk</h1>
    <hr>

    <?php
        $pesan = 'Silahkan isi form dibawah untuk di input / ubah data produk';
        if (isset($_GET['error'])) {
            if($_GET['error']=='kode_produk'){
                $pesan_err = 'ERROR : Kode Produk Sudah Ada di Sistem';
            } elseif($_GET['error']=='stok'){
                $pesan_err = 'ERROR : Stok minimal 2';
            } elseif($_GET['error']=='harga'){
                $pesan_err = 'ERROR : Harga minimal Rp1000';
            } else {
                $pesan_err = 'ERROR tidak dikenali';
            }
            $pesan.='<br/><b>'.$pesan_err.'<b>';
        }

        echo '<h3>'.$pesan.'</h3>';
    ?>

    <form action="proses_input.php" method="POST">
        <table>
            <tr>
                <td>Kode Produk</td>
                <td>:</td>
                <td>
                    <input type="text" name="kode_produk" value="<?= $kode_produk ?>">
                </td>
            </tr>
            <tr>
                <td>Nama Produk</td>
                <td>:</td>
                <td>
                    <input type="text" name="nama_produk" value="">
                </td>
            </tr>
            <tr>
                <td>Deskripsi Produk</td>
                <td>:</td>
                <td>
                    <textarea name="deskripsi_produk"></textarea>
                </td>
            </tr>
            <tr>
                <td>Stok Produk</td>
                <td>:</td>
                <td>
                    <input type="number" name="stok_produk" value="1" min="1">
                </td>
            </tr>
            <tr>
                <td>Harga Produk</td>
                <td>:</td>
                <td>
                    <input type="number" name="harga_produk" value="500" min="500" max="1000000">
                </td>
            </tr>
            <tr>
                <td valign="top">Kategori Produk</td>
                <td valign="top">:</td>
                <td>
                    Pilih lebih dari 1 dengan memilih sambil tekan tombol CTRL <br>
                    <select name="kategori_produk[]" multiple="" size="5">
                        <option value="makanan">Makanan</option>
                        <option value="minuman">Minuman</option>
                        <option value="snack">Snack</option>
                        <option value="jamu">Jamu</option>
                        <option value="softdrink">Softdrink</option>
                        <option value="roti">Roti</option>
                        <option value="bumbu">Bumbu</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td colspan="">
                    <input type="submit" name="" value="Simpan data">
                </td>
            </tr>
        </table>
    </form>
</body>
</html>