<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="POST">
        <label for="">Nama Buah : </label>
        <input type="text" name="nama" id="">

        <button type="submit">KIRIM</button>
    </form>
</body>
</html>

<?php
session_start();
if ($_SERVER["REQUEST_METHOD"] == "POST"){
    $namaBuah = htmlspecialchars($_POST['nama']);

    if (!isset($_SESSION['koleksiBuah'])){
        $_SESSION['koleksiBuah'] = [];
    }

    array_push($_SESSION['koleksiBuah'], $namaBuah);

    print_r($_SESSION['koleksiBuah']);
}

?>