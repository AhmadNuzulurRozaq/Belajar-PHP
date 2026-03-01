<?php
    $x = 5; // Ini adalah variabel yang ada di dalam lingkup global.

    function myTest(){
        /**
         * Variabel X yang ada di luar fungsi (function) tidak akan tampil di dalam sini.
         * Contoh bisa dilihat dibawah ini.
         * Output nya disini adalah error karena x belum didefinisikan.
         */
        echo "Variabel di dalam fungsi adalah : <br>";
    }
    myTest();

    echo "Variabel di luar fungsi adalah :  $x <br>";

    function myTest2(){
        /**
         * Ini merupakan variabel yang ada di dalam fungsi (function) bisa disebut masuk ke lingkup lokal.
         */
        $y = 5;
        echo "Variabel di dalam fungsi adalah : $y <br>";
    }
    myTest2();
?>