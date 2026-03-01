<?php

    class BukuPeminjaman{

        public $data = [];

        public function tambahBuku($idBuku, $judulBuku, $penulisBuku){
            $ditemukan = false;
            foreach ($this->data as $key => &$item){
                if ($item['idBuku'] == $idBuku ){
                    $ditemukan = true;
                    echo "\nID Buku {$idBuku} telah tersedia. Coba ID yang lain ! \n";
                } 
                break;
            }
            if (!$ditemukan){
                $this->data[] = [
                    'idBuku' => $idBuku,
                    'judulBuku' => $judulBuku,
                    'penulisBuku' => $penulisBuku,
                    'statusBuku' => false,
                    'namaPeminjam' => $namaPeminjam = "",
                ];
                echo "\nDATA BERHASIL DITAMBAHKAN ! \n";
            }
        }

        public function pinjamBuku($idBuku){
            $ditemukan = false;

            foreach ($this->data as $key => &$item){
                if ($item['idBuku'] == $idBuku){
                    $ditemukan = true;

                    if ($item['statusBuku'] == true ){
                        echo "\nMaaf buku dengan ID {$idBuku} sedang dipinjam ! \n";
                    } else {
                        $item['statusBuku'] = true;
                        $nama = readline("Nama Peminjam : ");
                        $item['namaPeminjam'] = $nama;
                        echo "\nBuku berhasil dipinjam \n";
                    }
                    break;
                } 
            }

            if (!$ditemukan){
                echo "\nBuku dengan ID {$idBuku} tidak ditemukan \n";
            }
        }

        public function kembalikanBuku($idBuku){
            $ditemukan = false;

            foreach ($this->data as $key => &$item){
                if ($item['idBuku'] == $idBuku){
                    $ditemukan = true;

                    if ($item['statusBuku'] == true ){
                        $item['statusBuku'] = false;
                        $item['namaPeminjam'] = "";
                        echo "\nBuku dengan id {$idBuku} berhasil dikembalikan ! \n";
                    } else {
                        echo "\nBuku dengan ID {$idBuku} sedang tidak dipinjam ! \n";
                    }
                    break;
                }
            }

            if (!$ditemukan){
                echo "\nBuku dengan ID {$idBuku} tidak ditemukan \n";
            }
        }

        public function tampilkanBuku(){

            if (empty($this->data)){
                echo "\nData Masih Kosong \n";
                return;
            }

            foreach ($this->data as $key => $item) {
                echo "\nID Buku : " .$item['idBuku'] . "\n";
                echo "Judul Buku : " .$item['judulBuku'] . "\n";
                echo "Penulis Buku : " .$item['penulisBuku'] . "\n";
                $status = ($item['statusBuku']) ? "Dipinjam \n" : "Belum dipinjam \n";
                echo "Status Buku sedang : {$status}";
                echo "Nama Peminjam : " .$item['namaPeminjam'] . "\n";
            }
        }

        public function viewArr(){
            return print_r($this->data);
        }
    }

    $buku = new BukuPeminjaman();

    while(true){
        echo "\n================= \n";
        echo "DATA PERPUSTAKAAN \n";
        echo "================= \n";

        echo "1. Tambah Data Buku \n";
        echo "2. Tampilkan Data Buku \n";
        echo "3. Pinjam Buku \n";
        echo "4. Kembalikan Buku \n";
        echo "5. Keluar \n";

        $pilihan = readline("Silahkan pilih menu ini 1-5 : ");

        if ($pilihan == 1){
            $id = readline("Masukkan ID Buku : ");
            $judul = readline("Masukkan Judul Buku : ");
            $penulis = readline("Masukkan Penulis Buku : ");

            $buku->tambahBuku($id, $judul, $penulis);

        } elseif ($pilihan == 2){
            $buku->tampilkanBuku();
            // $buku->viewArr();

        } elseif ($pilihan == 3){
            $pilihIdBuku = readline("Masukkan ID buku yang ingin dipinjam : ");

            $buku->pinjamBuku($pilihIdBuku);

        } elseif ($pilihan == 4 ){
            $pilihIdBuku = readline("Masukkan ID buku yang ingin dipinjam : ");

            $buku->kembalikanBuku($pilihIdBuku);

        } elseif ($pilihan == 5){
            echo "\nKeluar. Terima kasih";
            break;

        } else {
            echo "\nPilihan tidak valid !. Silkahkan coba lagi ";

        }
    }

?>