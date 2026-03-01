<?php
    class TokoMakanan{
        
        public $hargaSatuan;
        public $namaPembeli;
        public $uangPembeli;
        public $jumlahMenu;

        public function __construct($harga, $nama, $uang, $jumlah)
        {
            $this->hargaSatuan = $harga;
            $this->namaPembeli = $nama;
            $this->uangPembeli = $uang;
            $this->jumlahMenu = $jumlah;
        }

        public function hitungTotal(){
            return $this->hargaSatuan * $this->jumlahMenu;
        }

        public function hitungDiskon(){
            $total = $this->hitungTotal();
            if ($total >= 50000){
                return $total * 0.10;
            } else{
                return 0;
            }
        }

        public function totalKeseluruhan(){
            return $this->hitungTotal() - $this->hitungDiskon();
        }

        public function totalKembalian(){
            return $this->uangPembeli - $this->totalKeseluruhan();
        }

        public function cetakStruk(){
            echo "
                <b>STRUK PEMBAYARAN WARUNG ANR_FOOD - 2006</b><br>
                -----------------------------------------------<br>
                Nama Pembeli        : <b>$this->namaPembeli</b><br>
                Harga Awal          : <b>Rp ". number_format($this->hargaSatuan, 0, ',', '.') ."</b><br>
                Jumlah Menu         : <b>$this->jumlahMenu</b><br>
            ";
            if ($this->hitungDiskon() > 0){
                echo "---------------------------------<br>";
                echo "Anda mendapatkan diskon 10%<br>";
                echo "Diskon        : <b>Rp ". number_format($this->hitungDiskon(),0, ',', '.') ."</b><br>";
                echo "---------------------------------<br>";
            } else {
                echo "---------------------------------<br>";
                echo "Anda belum mendapatkan diskon<br>";
                echo "---------------------------------<br>";
            }

            echo "
                Total Keseluruhan   : <b>Rp ". number_format($this->totalKeseluruhan(),0, ',', '.') ."</b><br>
                Jumlah Uang         : <b>Rp ". number_format($this->uangPembeli,0, ',', '.') ."</b><br>
                Kembalian           : <b>Rp ". number_format($this->totalKembalian(),0, ',', '.') ." </b><br>
            ";
        }
    }
    $pembeli1 = new TokoMakanan(10000, "Ahmad Nuzulur Rozaq", 100000, 5);
    $pembeli1->cetakStruk();
    echo "<br>";
    $pembeli2 = new TokoMakanan(10000, "Aditya Alif Fahresi", 100000, 2);
    $pembeli2->cetakStruk();
?>