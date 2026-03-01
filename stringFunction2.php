<?php
    /**
     * substr($string, $start, $length)
     * Fungsi : Memotong string dari posisi tertentu.
     */
    echo substr("Indonesia", 0, 4); // Output: Indo
    echo substr("Indonesia", 4); // Output: nesia

    /**
     * str_replace($cari, $ganti, $string);
     * Fungsi : Mencari dan mengganti teks dalam string.
     */
    echo str_replace("a", "o", "balon"); // Output: bolon
    echo str_replace("ikan", "Nasi", "Saya sedang makan ikan"); // Output: Saya sedang makan Nasi

    /**
     * str_repeat($string, $jumlah)
     * Fungsi : Mengulang string sebanyak jumlah tertentu.
     */
    echo str_repeat("Nuzul ", 3); // Output: Nuzul Nuzul Nuzul

    /**
     * strrev($string)
     * Fungsi : Membalikkan teks/string.
     */
    echo strrev("Nuzul"); // Output: luzuN
?>