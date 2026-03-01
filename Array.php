<?php

class Barang{
    public $data = [];

    public function tambahData($namaBarang, $harga){
        $this->data[] = [
            "namaBarang" => $namaBarang,
            "harga" => $harga,
        ];
    }

    public function tampilkanData(){
        foreach ($this->data as $key => $item){
            echo "Nomor : " . $key+1 . "<br>";
            echo "Nama Barang : " . $item["namaBarang"] . "<br>";
            echo "Harga : " . $item["harga"] . "<br>";
        }
    }

    public function viewArray(){
        echo "<pre>";
        print_r($this->data);
        echo "</pre>";
    }
}

$barang1 = new Barang();
$barang1->tambahData("Laptop", 1000000);
$barang1->tambahData("HP", 2000000);
$barang1->tampilkanData();
$barang1->viewArray();
?>