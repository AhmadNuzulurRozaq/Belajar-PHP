<?php
    $uang = 500000;
    $pilihanMenu = 2;
    $jumlahMenu = 4;
    $harga = 0;

    if ($pilihanMenu == 1){
        $harga = 10000;
    } else if ($pilihanMenu == 2){
        $harga = 30000;
    }

    if ($harga > 0){
        $total = $harga * $jumlahMenu;
        $diskon = 0;
        if ($total >= 50000){
            $diskon = ($total * 10) / 100;
            echo "SELAMAT ANDA MENDAPATKAN DISKON 10% !<br>";
        } else {
            echo "Maaf anda belum mendapatkan diskon !<br>";
        }

        $totalBayar = $total - $diskon;
        $kembalian = $uang - $totalBayar;

        echo "
            Jenis Menu  : $pilihanMenu<br>
            Jumlah Menu : $jumlahMenu<br>
            Jumlah Uang : Rp ". number_format($uang, 0, ',', '.') . "<br>
            Total       : Rp ". number_format($total, 0, ',', '.') . "<br>
            -----------------------------------------------------------<br>
            Diskon      : Rp ". number_format($diskon, 0, ',', '.') . "<br>
            Kembalian   : Rp ". number_format($kembalian, 0, ',', '.') . "<br>
        ";
    }
?>