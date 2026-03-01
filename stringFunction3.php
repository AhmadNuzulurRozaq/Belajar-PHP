<?php

    /**
     * strpos($string, $cari)
     * Fungsi : Mencari posisi pertama kemunculan substring.
     */
    echo strpos("Ahmad Nuzulur Rozaq", "Nuzul");

    /**
     * strrpos($string, $cari)
     * Fungsi : Mencari posisi terakhir kemunculan substring.
     */
    echo strrpos("halo nuzul", "nuzul");

    /**
     * stripos($string, $cari)
     * Fungsi : Mirip strpos() tapi case-intensive.
     */
    echo stripos("Halo Nuzul PHP", "php");

    /**
     * strstr($string, $cari)
     * Fungsi : Mengembalikan bagian string dari kemunculan pertama.
     */

    echo strstr("Ahmad Nuzulur Rozaq", "N");
?>