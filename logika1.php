<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h3>APLIKASI NILAI SEDERHANA</h3>
    <fieldset>
        <form action="" method="POST">
            <label for="nama">Nama : </label>
            <input type="text" name="nama" id="">
            <label for="nilai">Nilai : </label>
            <input type="number" name="nilai" id="">
            
            <button type="submit">PROSES</button>
        </form>
    </fieldset>
</body>

</html>

<?php


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = htmlspecialchars($_POST['nama']);
    $nilai = htmlspecialchars($_POST['nilai']);

    echo "Nama anda : <b>{$nama}</b> <br>";

    if ($nilai < 0) {
        echo "Angka tidak boleh minus";
    } else {
        if ($nilai >= 90 ){
            echo "Anda mendapatkan nilai <b>{$nilai}</b> dengan grade : <b>A</b> <br>";
        } elseif ($nilai >= 80 ){
            echo "Anda mendapatkan nilai <b>{$nilai}</b> dengan grade : <b>B</b> <br>";
        } elseif ($nilai >= 70 ){
            echo "Anda mendapatkan nilai <b>{$nilai}</b> dengan grade : <b>C</b> <br>";
        } else {
            echo "Anda tidak lulus <br>";
        }
    }
}

?>