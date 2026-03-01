<?php
    /**
     * trim($string)
     * Fungsi : Menghilangkan spasi di awal dan di akhir string.
     */
    $text = " Ahmad Nuzulur Rozaq ";
    echo "-" . trim($text) . "-";

    /**
     * ltrim($string)
     * Fungsi : Menghilangkan spasi di awal string (left trim).
     */
    $text = " Ahmad Nuzulur Rozaq ";
    echo "-" . ltrim($text) . "-";

    /**
     * rtrim($string)
     * Fungsi : Menghilangkan spasi di akhir string (right trim).
     */
    $text = " Ahmad Nuzulur Rozaq ";
    echo "-" . rtrim($text) . "-";

    /**
     * 
     */
    $hobi = "Makan,Minum,Belajar";
    $arrayHobi = explode(",", $hobi);
    print_r($arrayHobi);
?>