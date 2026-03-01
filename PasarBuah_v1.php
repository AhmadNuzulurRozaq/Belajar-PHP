<?php

    class PasarBuah_v1{
        public $namaBuah;
        public $stockBuah;
        public $hargaBuah;
        public $data = [];
        
        public function tambahBarang($namaBuah, $hargaBuah, $stockBuah){
            $this->data[] = [
                "namaBuah" => $namaBuah,
                "hargaBuah" => $hargaBuah,
                "stockBuah" => $stockBuah,
            ];
        }

        public function beliBarang($namaBuah, $jumlah){
            $ditemukan = false;
            foreach ($this->data as $key => $item){
                if ($item["namaBuah"] == $namaBuah){
                    $ditemukan = true;
                    if ($item["stockBuah"] < $jumlah){
                        throw new RuntimeException("Stock buah {$namaBuah} tidak mencukupi !. <br>");
                    } else {
                        $this->data[$key]["stockBuah"] -= $jumlah;
                        echo "Anda membeli {$jumlah} {$namaBuah} <br>";
                    }
                    break;
                }
            }

            if (!$ditemukan){
                throw new RuntimeException("Buah {$namaBuah} tidak ditemukan !. <br>");
            }
        }

        public function tampilkanData(){
            foreach ($this->data as $key => $item){
                echo "Nomor : " . ($key+1) . "<br>";
                echo "Nama Buah : " . $item["namaBuah"] . "<br>";
                echo "Harga : " . $item["hargaBuah"] . "<br>";
                echo "Stock : " . $item["stockBuah"] . "<br>";
                echo "<br>";
            }
        }
    }

    try{
        $buah = new PasarBuah_v1();
        $buah->tambahBarang("Apel", 2000, 10);
        $buah->tambahBarang("Pisang", 3000, 10);
        $buah->tambahBarang("Jeruk", 4000, 10);
        
        $buah->tampilkanData();

        $buah->beliBarang("Jeruk", 6);
        $buah->tampilkanData();

    } catch (Exception $e){
        echo $e->getMessage();
    }
?>