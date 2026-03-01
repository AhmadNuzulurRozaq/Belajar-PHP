<?php
    $uang = 10000;
    $pilihanMenu = 3;
    $harga = 0;

    if ($pilihanMenu == 1){
        $harga = 10000;
    } else if ($pilihanMenu == 2){
        $harga = 20000;
    } 
    if ($harga > 0){
        if ($uang >= $harga){
            $kembalian = $uang - $harga;
            echo "Anda memilih menu <b>$pilihanMenu</b> dengan harga <b>Rp $harga</b><br>";
            echo "Kembalian anda adalah : <b>Rp $kembalian</b>";
        } else {
            echo "Uang anda kurang broooo !";
        }
    } else {
        echo "MENU TIDAK VALID !!";
    }
?>