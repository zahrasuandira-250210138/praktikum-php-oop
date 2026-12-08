<?php

// Trait Mencatat Aktivitas
trait MencatatAktivitas
{
    private array $riwayatAktivitas = [];

    public function catatAktivitas(string $aktivitas): void
    {
        $this->riwayatAktivitas[] = [
            'aktivitas' => $aktivitas,
            'waktu' => date("Y-m-d H:i:s")
        ];
    }

    public function tampilkanRiwayatAktivitas(): void
    {
        echo "<b>Riwayat Aktivitas:</b><br>";

        foreach ($this->riwayatAktivitas as $riwayat) {
            echo "- " . $riwayat['aktivitas'];
            echo " | " . $riwayat['waktu'] . "<br>";
        }

        echo "<br>";
    }
}

// Class Buku
class Buku
{
    use MencatatAktivitas;

    public $judul;
    public $penulis;
    public $tahunTerbit;

    public function tampilkanInformasi(): void
    {
        echo "Judul Buku: " . $this->judul . "<br>";
        echo "Penulis: " . $this->penulis . "<br>";
        echo "Tahun Terbit: " . $this->tahunTerbit . "<br><br>";

        $this->catatAktivitas("Informasi buku ditampilkan");
    }
}

// Class Majalah
class Majalah
{
    use MencatatAktivitas;

    public $judul;
    public $penerbit;
    public $tahunTerbit;

    public function tampilkanInformasi(): void
    {
        echo "Judul Majalah: " . $this->judul . "<br>";
        echo "Penerbit: " . $this->penerbit . "<br>";
        echo "Tahun Terbit: " . $this->tahunTerbit . "<br><br>";

        $this->catatAktivitas("Informasi majalah ditampilkan");
    }
}

// Membuat objek Buku pertama
$buku1 = new Buku();
$buku1->judul = "Pemrograman PHP";
$buku1->penulis = "Budi Santoso";
$buku1->tahunTerbit = 2022;

// Membuat objek Buku kedua
$buku2 = new Buku();
$buku2->judul = "Dasar-Dasar Basis Data";
$buku2->penulis = "Andi Wijaya";
$buku2->tahunTerbit = 2023;

// Membuat objek Majalah
$majalah1 = new Majalah();
$majalah1->judul = "Teknologi Informasi";
$majalah1->penerbit = "Media Informatika";
$majalah1->tahunTerbit = 2024;

// Menampilkan informasi
echo "<h3>DATA BUKU</h3>";
$buku1->tampilkanInformasi();
$buku2->tampilkanInformasi();

echo "<h3>DATA MAJALAH</h3>";
$majalah1->tampilkanInformasi();

// Menampilkan riwayat aktivitas
echo "<h3>RIWAYAT BUKU 1</h3>";
$buku1->tampilkanRiwayatAktivitas();

echo "<h3>RIWAYAT BUKU 2</h3>";
$buku2->tampilkanRiwayatAktivitas();

echo "<h3>RIWAYAT MAJALAH</h3>";
$majalah1->tampilkanRiwayatAktivitas();

?>
