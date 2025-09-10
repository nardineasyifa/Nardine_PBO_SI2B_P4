<?php
class Mahasiswa {
    private $nama;
    private $kelas;
    private $matkul;
    private $nilai;

    // Setter
    public function setData($nama, $kelas, $matkul, $nilai) {
        $this->nama = $nama;
        $this->kelas = $kelas;
        $this->matkul = $matkul;
        $this->nilai = $nilai;
    }

    // Getter
    public function getNama() {
        return $this->nama;
    }
    public function getKelas() {
        return $this->kelas;
    }
    public function getMatkul() {
        return $this->matkul;
    }
    public function getNilai() {
        return $this->nilai;
    }

    // Cek kelulusan
    public function getKeterangan() {
        if ($this->nilai >= 60) {
            return "Lulus Kuis";
        } else {
            return "Tidak Lulus Kuis";
        }
    }
}

// Data mahasiswa menggunakan array 2 dimensi
$dataMhs = [
    ['Aditya', 'SI 2', 'Pemrograman Berorientasi Objek', 80],
    ['Shinta', 'SI 2', 'Pemrograman Berorientasi Objek', 75],
    ['Ineu',   'SI 2', 'Pemrograman Berorientasi Objek', 55]
];

// Perulangan untuk membuat object
foreach ($dataMhs as $d) {
    $mhs = new Mahasiswa();
    $mhs->setData($d[0], $d[1], $d[2], $d[3]);

    // Tampilkan hasil
    echo "Nama : " . $mhs->getNama() . "<br>";
    echo "Kelas : " . $mhs->getKelas() . "<br>";
    echo "Mata Kuliah : " . $mhs->getMatkul() . "<br>";
    echo "Nilai : " . $mhs->getNilai() . "<br>";
    echo $mhs->getKeterangan() . "<br><hr>";
}
?>
