<?php

    class Saldo{
        public $nama;
        private $saldo = 0;

        public function topUp($jumlah){
            if ($jumlah > 0){
                $this->saldo += $jumlah;
                echo "Saldo anda berhasil di topup dengan jumlah Rp " . number_format($jumlah,0, ',', '.') . "<br>";
            } else {
                echo "Tidak boleh memasukkan angka minus ! <br>";
            }
        }

        public function cekSaldo(){
            echo "Halo {$this->nama} Saldo anda saat ini berjumlah : Rp " . number_format($this->saldo,0, ',', '.') . "<br>";
        }

        public function setor($jumlah){
            if ($this->saldo <= $jumlah){
                echo "Error saldo anda tidak cukup ! <br>";
            } else {
                $this->saldo -= $jumlah;
                echo "Berhasil setor denegan jumlah Rp " . number_format($jumlah,0, ',', '.') . "<br>";
            }
        }
    }

    $isi = new Saldo();
    $isi->nama = "Nuzul";
    $isi->topUp(50000);
    $isi->cekSaldo();
    echo "<br>";

    $isi->setor(30000);
    $isi->cekSaldo();

?>