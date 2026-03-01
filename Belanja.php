<?php

class Belanja{
    public $idBarang, $namaBarang, $harga, $stock;

    public function __construct($idBarang, $namaBarang, $harga, $stock = 0)
    {
        $this->idBarang = $idBarang;
        $this->namaBarang = $namaBarang;
        $this->harga = $harga;
        $this->stock = $stock;
    }

    public function tampilkan(){
        echo "Id Barang : " . $this->idBarang . "<br>";
        echo "Nama Barang : " . $this->namaBarang . "<br>";
        echo "Harga Barang : Rp " . $this->harga . "<br>";
        echo "Stock Barang : " . $this->stock . "<br>";
    }

    public function beli($jumlah){
        $this->stock -= $jumlah;
        echo "Anda membeli dengan jumlah : {$jumlah} <br>";
    }
}

$barang1 = new Belanja("S-001", "Pisang", 2000, 5);
$barang2 = new Belanja("S-002", "Apel", 2000, 5);

$barang1->tampilkan();
$barang2->tampilkan();

// $barang1->beli(2);
// $barang1->tampilkan();

?>