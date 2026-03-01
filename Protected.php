<?php

class Dagangan{
    public $nama;
    protected $barang1 = "Laptop";
    // protected $barang2 = "Komputer";
    // protected $barang3 = "HP";

    protected function jenisBarang(){

        echo "Barang 1 : " . $this->barang1;
        // echo "Barang 2 : " . $this->barang2;
        // echo "Barang 3 : " . $this->barang3;
    }
}

class Ambil extends Dagangan{
    public function pilihBarang(){
        echo "Halo {$this->nama}, Nama barang yang anda pilih adalah : <br>";
        echo $this->jenisBarang();
    }
}

$dagangan = new Ambil();
$dagangan->nama = "Nuzul";
$dagangan->pilihBarang();

?>

<!-- Output : Halo Nuzul, Nama barang yang anda pilih adalah 
              -> Barang 1 : Laptop
-->