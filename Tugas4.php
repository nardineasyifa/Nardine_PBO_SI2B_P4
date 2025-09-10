<?php
class BangunRuang {
    var $nama;
    var $sisi;
    var $jari;
    var $tinggi;

    // Setter
    public function setData($nama, $sisi, $jari, $tinggi) {
        $this->nama = $nama;
        $this->sisi = $sisi;
        $this->jari = $jari;
        $this->tinggi = $tinggi;
    }

    // Getter
    public function getNama() { return $this->nama; }
    public function getSisi() { return $this->sisi; }
    public function getJari() { return $this->jari; }
    public function getTinggi() { return $this->tinggi; }

    // Fungsi hitung volume pakai if else
    public function getVolume() {
        if ($this->nama == "Bola") {
            return (4/3) * M_PI * pow($this->jari, 3);
        } elseif ($this->nama == "Kerucut") {
            return (1/3) * M_PI * pow($this->jari, 2) * $this->tinggi;
        } elseif ($this->nama == "Limas Segi Empat") {
            return (1/3) * pow($this->sisi, 2) * $this->tinggi;
        } elseif ($this->nama == "Kubus") {
            return pow($this->sisi, 3);
        } elseif ($this->nama == "Tabung") {
            return M_PI * pow($this->jari, 2) * $this->tinggi;
        } else {
            return 0;
        }
    }
}

// Data array bangun ruang
$data = [
    ["Bola", 0, 7, 0],
    ["Kerucut", 0, 14, 10],
    ["Limas Segi Empat", 8, 0, 24],
    ["Kubus", 30, 0, 0],
    ["Tabung", 0, 7, 10]
];

// Cetak 

foreach ($data as $item) {
    $obj = new BangunRuang();
    $obj->setData($item[0], $item[1], $item[2], $item[3]);

    echo "Jenis Bangun Ruang : ".$obj->getNama()."<br/>";
    echo "Sisi              : ".$obj->getSisi()."<br/>";
    echo "Jari-jari         : ".$obj->getJari()."<br/>";
    echo "Tinggi            : ".$obj->getTinggi()."<br/>";
    echo "Volume            : ".$obj->getVolume()."<br/>";
    echo "-----------------------------------------<br/>";
}
?>
