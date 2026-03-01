<?php

    class Manusia{
        public $nama;
        public $umur;

        public function __construct($nama, $umur)
        {
            $this->nama = $nama;
            $this->umur = $umur;
        }

        public function infoManusia(){
            echo "Nama saya : " . $this->nama . "<br>";
            echo "Umur saya : " . $this->umur . "<br>";
        }
    }

    class CiriCiri extends Manusia{
        public $kulit;
        public $tinggiBadan;
        public $beratBadan;

        public function __construct($nama, $umur, $kulit, $tinggiBadan, $beratBadan){
            parent::__construct($nama, $umur);

            $this->kulit = $kulit;
            $this->tinggiBadan = $tinggiBadan;
            $this->beratBadan = $beratBadan;

        }

        public function ciriKeseluruhan(){
            echo "Ciri-Ciri : <br>";
            echo "---------------------------- <br>";
            echo "Nama : " .$this->nama . "<br>";
            echo "Kulit : " .$this->kulit . "<br>";
            echo "Tinggi Badan : " .$this->tinggiBadan . "<br>";
            echo "Berat Badan : " .$this->beratBadan . "<br>";
        }
    }

    $manusia1 = new CiriCiri("Nuzul", 19, "Sawo Matang", 170, 70);
    $manusia1->infoManusia();
    
    $manusia1->ciriKeseluruhan();
?>