<?php
class Kendaraan {
    private $merek;
    private $jmlRoda;
    private $harga;
    private $warna;
    private $bhnBakar;
    private $tahun;

    // Setter
    public function setMerek($merek) {
        $this->merek = $merek;
    }
    public function setJmlRoda($jmlRoda) {
        $this->jmlRoda = $jmlRoda;
    }
    public function setHarga($harga) {
        $this->harga = $harga;
    }
    public function setWarna($warna) {
        $this->warna = $warna;
    }
    public function setBhnBakar($bhnBakar) {
        $this->bhnBakar = $bhnBakar;
    }
    public function setTahun($tahun) {
        $this->tahun = $tahun;
    }

    // Getter
    public function getMerek() {
        return $this->merek;
    }
    public function getJmlRoda() {
        return $this->jmlRoda;
    }
    public function getHarga() {
        return $this->harga;
    }
    public function getWarna() {
        return $this->warna;
    }
    public function getBhnBakar() {
        return $this->bhnBakar;
    }
    public function getTahun() {
        return $this->tahun;
    }

    // Method tambahan
    public function dapatSubsidi() {
        if ($this->bhnBakar == "Premium" || $this->bhnBakar == "Solar") {
            return "Ya, dapat subsidi";
        } else {
            return "Tidak dapat subsidi";
        }
    }

    public function hargaSecondKendaraan() {
        $tahunSekarang = date("Y");
        $umur = $tahunSekarang - $this->tahun;

        // logika sederhana: harga berkurang 10% per tahun
        $hargaSecond = $this->harga - ($this->harga * (0.1 * $umur));
        if ($hargaSecond < 0) $hargaSecond = 0;

        return "Rp " . number_format($hargaSecond, 0, ',', '.');
    }
}

// Data kendaraan
$Data1 = array('Toyota Yaris','4','160000000','Merah','Pertamax','2014');
$Data2 = array('Honda Scoopy','2','13000000','Putih','Premium','2005');
$Data3 = array('Isuzu Panther','4','140000000','Hitam','Solar','1994');

// Membuat object kendaraan
for ($i = 1; $i <= 3; $i++) {
    ${"kendaraan$i"} = new Kendaraan();
    ${"kendaraan$i"}->setMerek(${"Data$i"}[0]);
    ${"kendaraan$i"}->setJmlRoda(${"Data$i"}[1]);
    ${"kendaraan$i"}->setHarga(${"Data$i"}[2]);
    ${"kendaraan$i"}->setWarna(${"Data$i"}[3]);
    ${"kendaraan$i"}->setBhnBakar(${"Data$i"}[4]);
    ${"kendaraan$i"}->setTahun(${"Data$i"}[5]);
}

// Menampilkan hasil
for ($i = 1; $i <= 3; $i++) {
    echo "<b>Kendaraan $i</b><br>";
    echo "Merek : " . ${"kendaraan$i"}->getMerek() . "<br>";
    echo "Jumlah Roda : " . ${"kendaraan$i"}->getJmlRoda() . "<br>";
    echo "Harga : Rp " . number_format(${"kendaraan$i"}->getHarga(),0,',','.') . "<br>";
    echo "Warna : " . ${"kendaraan$i"}->getWarna() . "<br>";
    echo "Bahan Bakar : " . ${"kendaraan$i"}->getBhnBakar() . "<br>";
    echo "Tahun : " . ${"kendaraan$i"}->getTahun() . "<br>";
    echo "Subsidi : " . ${"kendaraan$i"}->dapatSubsidi() . "<br>";
    echo "Harga Second : " . ${"kendaraan$i"}->hargaSecondKendaraan() . "<br><br>";
}
?>
