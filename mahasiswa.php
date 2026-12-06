<?php
class Mahasiswa
{
    private $nim;
    private $nama;
    private $programStudi;

    public function __construct($nim, $nama, $programStudi)
    {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->programStudi = $programStudi;
    }

    public function ubahProgramStudi($programStudiBaru)
    {
        $this->programStudi = $programStudiBaru;
    }

    public function tampilkanData()
    {
        echo "NIM: " . htmlspecialchars($this->nim) . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama) . "<br>";
        echo "Program Studi: " . htmlspecialchars($this->programStudi) . "<br><br>";
    }
}

// Tiga object dengan data berbeda
$mhs1 = new Mahasiswa("312510143", "Naysila Rahil Maulana", "Teknik Informatika");
$mhs2 = new Mahasiswa("2024002", "Jason Duval", "Sistem Informasi");
$mhs3 = new Mahasiswa("2024003", "Lucia Aminos", "Teknik Industri");

echo "<h3>Data awal</h3>";
$mhs1->tampilkanData();
$mhs2->tampilkanData();
$mhs3->tampilkanData();

// Ubah program studi HANYA pada mhs2
$mhs2->ubahProgramStudi("Manajemen Informatika");

echo "<h3>Setelah program studi Jason diubah</h3>";
$mhs1->tampilkanData();
$mhs2->tampilkanData();
$mhs3->tampilkanData();
?>