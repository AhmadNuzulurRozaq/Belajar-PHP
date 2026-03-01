<?php
    $uang = 50000;
    $pilihanMenu = 2;
    $jumlahMenu = 2;
    $harga = 0;

    if ($pilihanMenu == 1 ){
        $harga = 5000;
    } else if ($pilihanMenu == 2){
        $harga = 10000;
    }

    if ($harga > 0){
        $total = $harga * $jumlahMenu;
        if ($uang >= $total){
            $kembalian = $uang - $total;
            echo "Anda memilih menu <b>$pilihanMenu</b> dengan jumlah <b>$jumlahMenu</b> harga <b>Rp $harga</b><br>";
            echo "Kembalian anda adalah : <b>Rp $kembalian</b>";
        } else {
            echo "Uang anda kurang !";
        }
    } else {
        echo "PILIHAN TIDAK VALID";
    }
?>