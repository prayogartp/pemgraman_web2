<?php
class mahasiswa {
    public $nama = "Prayoga";

    public function tampilkanNama() {
        echo "Nama: ". $this->nama;
        echo "<br>";
    }
    public function tampilkanAlamat() {
        echo "Alamat: Depok";
    }
}

$mhs = new Mahasiswa();
$mhs->tampilkanNama();
$mhs->tampilkanAlamat();
?>