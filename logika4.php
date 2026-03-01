<?php

class IDCard{
    public $nama, $alamat;

    public function __construct($nama, $alamat)
    {
        $this->nama = $nama;
        $this->alamat = $alamat;
    }

    public function view(){
        echo "Nama : " . $this->nama; "<br>";
        echo "Alamat : " . $this->alamat . "<br>";
    }
}

$user1 = new IDCard("Nuzul ", "Balung Lor");
$user2 = new IDCard("Nazil ", "Balung Lor");
$user3 = new IDCard("Nuzha ", "Balung Lor");

$user1->view();
$user2->view();
$user3->view();

?>