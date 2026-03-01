<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h3>Aplikasi Belanja + Diskon</h3>
    <fieldset>
        <form action="" method="POST">
            <label for="nama">Nama : </label>
            <input type="text" name="nama" id="">

            <label for="jumlah">Jumlah : </label>
            <input type="number" name="jumlah" id="">

            <label for="harga">Harga : </label>
            <input type="number" name="harga" id="">
    
            <button type="submit">KIRIM</button>
        </form>
    </fieldset>
</body>
</html>

<?php

if ($_SERVER["REQUEST_METHOD"] == "POST"){
    $namaBarang = htmlspecialchars($_POST['nama']);
    $jumlahBarang = (int)($_POST['jumlah']);
    $hargaBarang = (int)($_POST['harga']);

    $total = $hargaBarang * $jumlahBarang;

    if ($jumlahBarang < 0 || $hargaBarang < 0){
        echo "Inputan tidak boleh di isi minus !";
    } else {
        if ($total >= 50000){
            $diskon = $total * 0.20;
        } elseif ($total >= 30000){
            $diskon = $total * 0.10;
        } else {
            $diskon = 0;
        }
    }

    $totalKeseluruhan = $total - $diskon;

    echo "List Belanja Barang <br>";
    echo "==================== <br>";
    echo "Nama Barang : " . $namaBarang . "<br>";
    echo "Jumlah Barang : " . $jumlahBarang . "<br>";
    echo "Harga Awal : " . $total . "<br>";
    echo "Diskon : " . $diskon . "<br>";
    echo "TOTAL : " . $totalKeseluruhan;

}

?>