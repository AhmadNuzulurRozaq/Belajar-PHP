<?php
    $pilihan = "1";

    if ($pilihan == "merah"){
        echo "Anda harus berhenti !";
    } else if($pilihan == "kuning"){
        echo "Bersiap untuk perjalanan";
    } else if ($pilihan == "hijau"){
        echo "Silahkan dilanjut perjalanan";
    } else {
        echo "Pilihan tidak valid";
    }
?>