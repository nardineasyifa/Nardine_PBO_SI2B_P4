<?php
class Angsuran {
    private $pinjaman;
    private $bunga;
    private $lama;

    public function setData($pinjaman, $bunga, $lama) {
        $this->pinjaman = $pinjaman;
        $this->bunga = $bunga;
        $this->lama = $lama;
    }

    public function getPinjaman() {
        return $this->pinjaman;
    }
    public function getBunga() {
        return $this->bunga;
    }
    public function getLama() {
        return $this->lama;
    }

    // Hitung semua angsuran
    public function hitungAngsuran() {
        $angsuranPokok = $this->pinjaman / $this->lama;
        $bungaAwal = ($this->pinjaman * $this->bunga) / 100;
        $hasil = [];

        for ($i = 1; $i <= $this->lama; $i++) {
            $bungaBulan = $bungaAwal - (($i - 1) * ($bungaAwal / $this->lama));
            $total = $angsuranPokok + $bungaBulan;

            // simpan ke array
            $hasil[] = [
                "bulan" => $i,
                "pokok" => $angsuranPokok,
                "bunga" => $bungaBulan,
                "total" => $total
            ];
        }

        return $hasil;
    }
}

// Input data
$pinjaman = 1000000;
$bunga = 10;  // persen
$lama = 5;    // bulan

$angsuran = new Angsuran();
$angsuran->setData($pinjaman, $bunga, $lama);

// Header
echo "<h3>Latihan 4</h3>";
echo "TOKO PEGADAIAN SYARIAH<br>";
echo "Jl Keadilan No 16<br>";
echo "Telp 732746238<br><br>";

echo "Program Penghitung Besaran Angsuran Hutang<br>";
echo "Besaran Pinjaman : Rp. " . number_format($angsuran->getPinjaman(), 0, ',', '.') . "<br>";
echo "Masukan Besaran Bunga (%) : " . $angsuran->getBunga() . "<br>";
echo "Lama Angsuran (bulan) : " . $angsuran->getLama() . "<br><br>";

// Tampilkan angsuran
$data = $angsuran->hitungAngsuran();

foreach ($data as $d) {
    $nomor = $d["bulan"];
    $ket = "";

    // tambahkan keterangan ordinal
    if ($nomor == 1) $ket = "pertama";
    elseif ($nomor == 2) $ket = "kedua";
    elseif ($nomor == 3) $ket = "ketiga";
    elseif ($nomor == 4) $ket = "keempat";
    elseif ($nomor == 5) $ket = "kelima";
    else $ket = "ke-" . $nomor;

    echo "Angsuran $ket : " 
        . number_format($d["pokok"], 0, ',', '.') . " + " 
        . number_format($d["bunga"], 0, ',', '.') . " = " 
        . number_format($d["total"], 0, ',', '.') . "<br>";
}
?>
