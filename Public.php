<?php

    class Motor{
        public $merk;
        public $seri;

        public function tampilkan(){
            echo "Merk Motor : " . $this->merk . "<br>";
            echo "Seri Motor : " . $this->seri . " tahun <br>";
        }
    }

    $orang1 = new Motor();
    $orang1->merk = "Honda";
    $orang1->seri = "Vario";
    $orang1->tampilkan();
?>