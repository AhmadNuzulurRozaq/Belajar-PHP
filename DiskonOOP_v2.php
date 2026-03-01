<?php
    class TokoBarang
    {
        public $namaPembeli;
        public $uangPembeli;
        public $namaBarang;
        public $jumlahBarang;
        public $hargaBarang;

        public function __construct($nama, $uang, $barang, $jumlah, $harga)
        {
            $this->namaPembeli = $nama;
            $this->uangPembeli = $uang;
            $this->namaBarang = $barang;
            $this->jumlahBarang = $jumlah;
            $this->hargaBarang = $harga;
        }

        public function totalHarga()
        {
            return $this->hargaBarang * $this->jumlahBarang;
        }

        public function totalDiskon()
        {
            $total = $this->totalHarga();
            if ($total >= 1000000) {
                // echo "<b>Selamat Anda Mendapatkan Diskon Sebesar 50%</b>";
                return $total * 0.50;
            } else if ($total >= 500000) {
                // echo "<b>Selamat Anda Mendapatkan Diskon Sebesar 30%</b>";
                return $total * 0.30;
            } else if ($total >= 100000) {
                // echo "<b>Selamat Anda Mendapatkan Diskon Sebesar 10%</b>";
                return $total * 0.10;
            } else {
                // echo "<b>Maaf anda belum mendapatkan diskon.</b>";
                return 0;
            }
        }

        public function totalKeseluruhan()
        {
            return $this->totalHarga() - $this->totalDiskon();
        }

        public function totalKembalian()
        {
            return $this->uangPembeli - $this->totalKeseluruhan();
        }

        public function cetakStruk()
        {
            echo "
                
            <table>
                <tr>
                    <td><b>STRUK PEMBAYARAN</b></td>
                </tr>
                <tr>
                    <td>Nama Pembeli</td>
                    <td>:</td>
                    <td>
                        <b>$this->namaPembeli</b>
                    </td>
                </tr>
                <tr>
                    <td>Nama Barang</td>
                    <td>:</td>
                    <td>
                        <b>$this->namaBarang</b>
                    </td>
                </tr>
                <tr>
                    <td>Jumlah Barang</td>
                    <td>:</td>
                    <td>
                        <b>$this->jumlahBarang</b>
                    </td>
                </tr>
                <tr>
                    <td>Harga Barang</td>
                    <td>:</td>
                    <td>
                        <b>Rp " . number_format($this->hargaBarang, 0, ',', '.') . "</b>
                    </td>
                </tr>
            
            ";

            if ($this->totalDiskon() > 0){
                echo "
                    <tr>
                        <td>Diskon</td>
                        <td>:</td>
                        <td>
                            <b>Rp. ". number_format($this->totalDiskon(),0, ',', '.') ."</b>
                        </td>
                    </tr>
                ";
            } else{
                echo "
                    <tr>
                        <td>Diskon</td>
                        <td>:</td>
                        <td>
                            <b>Maaf anda belum mendapatkan diskon</b>
                        </td>
                    </tr>
                ";
            }

            echo "
                <tr>
                    <td>Total Keseluruhan</td>
                    <td>:</td>
                    <td>
                        <b>Rp ". number_format($this->totalKeseluruhan(),0, ',', '.') ."</b>
                    </td>
                </tr>
                <tr>
                    <td>Jumlah Uang</td>
                    <td>:</td>
                    <td>
                        <b>Rp ". number_format($this->uangPembeli,0, ',', '.') ."</b>
                    </td>
                </tr>
                <tr>
                    <td>Kembalian</td>
                    <td>:</td>
                    <td>
                        <b>Rp ". number_format($this->totalKembalian(),0, ',', '.') ."</b>
                    </td>
                </tr>
            ";
        }
    }
    $pembeli1 = new TokoBarang("Ahmad Nuzulur Rozaq", 1000000, "HDD 2.5 500GB", 1, 500000);
    $pembeli1->cetakStruk();
?>
