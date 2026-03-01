<?php

    class PasarBuah_v2{
        public $data = [];
        
        public function tambahBarang($namaBuah, $hargaBuah, $stockBuah){
            $this->data[] = [
                "namaBuah" => $namaBuah,
                "hargaBuah" => $hargaBuah,
                "stockBuah" => $stockBuah,
            ];
        }

        public function beliBuah($namaBuah, $jumlah){
            $ditemukan = false;

            if ($jumlah <= 0){
                throw new RuntimeException("Jumlah buah harus lebih besar dari 0 ! <br>");
            }

            foreach ($this->data as $key => $item){
                if ($item["namaBuah"] == $namaBuah){
                    $ditemukan = true;
                    if ($item["stockBuah"] < $jumlah){
                        throw new RuntimeException("Stock buah {$namaBuah} tidak mencukupi ! <br>");
                    } else {
                        $this->data[$key]["stockBuah"] -= $jumlah;
                        echo "Anda membeli {$jumlah} {$namaBuah}<br>";
                        $total = $item["hargaBuah"] * $jumlah;
                        echo "Total Harga : Rp " . number_format($total, 0, ',', '.') . "<br>";
                        break;
                    }
                }
            }
            if(!$ditemukan){
                throw new RuntimeException("Buah {$namaBuah} tidak ditemukan ! <br>");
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

        public function restockBuah($namaBuah, $jumlah){
            $ditemukan = false;
            foreach ($this->data as $key => $item){
                if ($item["namaBuah"] == $namaBuah){
                    $ditemukan = true;
                    $this->data[$key]["stockBuah"] += $jumlah;
                    echo "Anda menambahkan {$jumlah} {$namaBuah} <br>";
                    break;
                }
            }
            if (!$ditemukan){
                throw new RuntimeException("Buah {$namaBuah} tidak ditemukan ! <br>");
            }
        }
    }

    try{
        $buah = new PasarBuah_v2();
        $buah->tambahBarang("Apel", 2000, 10);
        $buah->tambahBarang("Pisang", 3000, 10);
        $buah->tambahBarang("Jeruk", 4000, 10);

        $buah->beliBuah("Apel", 10);
        $buah->tampilkanData();

        $buah->restockBuah("Pisang", 10);
        $buah->tampilkanData();

    } catch (Exception $e){
        echo $e->getMessage();
    }

?>