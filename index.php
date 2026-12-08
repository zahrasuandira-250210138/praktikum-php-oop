<?php

// INTERFACE DapatDipinjam
interface DapatDipinjam
{
    public function pinjam(): void;
    public function kembalikan(): void;
    public function getStatusPeminjaman(): string;
}

// TRAIT MencatatAktivitas
trait MencatatAktivitas
{
    private array $riwayatAktivitas = [];

    private function catatAktivitas(string $aktivitas): void
    {
        $this->riwayatAktivitas[] = [
            'aktivitas' => $aktivitas,
            'waktu' => date("Y-m-d H:i:s")
        ];
    }

    public function tampilkanRiwayatAktivitas(): void
    {
        echo "<b>Riwayat Aktivitas:</b><br>";

        if (empty($this->riwayatAktivitas)) {
            echo "Belum ada aktivitas.<br><br>";
            return;
        }

        foreach ($this->riwayatAktivitas as $riwayat) {
            echo "- " . $riwayat['aktivitas'];
            echo " | " . $riwayat['waktu'] . "<br>";
        }

        echo "<br>";
    }
}

// ABSTRACT CLASS KoleksiPerpustakaan
abstract class KoleksiPerpustakaan
{
    protected string $judul;
    protected int $tahunTerbit;

    public function __construct(string $judul, int $tahunTerbit)
    {
        $this->judul = $judul;
        $this->tahunTerbit = $tahunTerbit;
    }

    abstract public function tampilkanInformasi(): void;
}

// CLASS Buku
class Buku extends KoleksiPerpustakaan implements DapatDipinjam
{
    use MencatatAktivitas;

    private string $penulis;
    private bool $statusPeminjaman = false;

    public function __construct(
        string $judul,
        string $penulis,
        int $tahunTerbit
    ) {
        parent::__construct($judul, $tahunTerbit);
        $this->penulis = $penulis;

        $this->catatAktivitas("Objek buku dibuat");
    }

    public function tampilkanInformasi(): void
    {
        echo "Judul Buku: " . $this->judul . "<br>";
        echo "Penulis: " . $this->penulis . "<br>";
        echo "Tahun Terbit: " . $this->tahunTerbit . "<br>";
        echo "Status: " . $this->getStatusPeminjaman() . "<br><br>";

        $this->catatAktivitas("Informasi buku ditampilkan");
    }

    public function pinjam(): void
    {
        if ($this->statusPeminjaman) {
            echo "Buku sedang dipinjam.<br>";
            return;
        }

        $this->statusPeminjaman = true;
        $this->catatAktivitas("Buku dipinjam");
        echo "Buku berhasil dipinjam.<br>";
    }

    public function kembalikan(): void
    {
        if (!$this->statusPeminjaman) {
            echo "Buku belum dipinjam.<br>";
            return;
        }

        $this->statusPeminjaman = false;
        $this->catatAktivitas("Buku dikembalikan");
        echo "Buku berhasil dikembalikan.<br>";
    }

    public function getStatusPeminjaman(): string
    {
        return $this->statusPeminjaman ? "Dipinjam" : "Tersedia";
    }
}

// CLASS Majalah
class Majalah extends KoleksiPerpustakaan
{
    use MencatatAktivitas;

    private string $edisi;

    public function __construct(
        string $judul,
        string $edisi,
        int $tahunTerbit
    ) {
        parent::__construct($judul, $tahunTerbit);
        $this->edisi = $edisi;

        $this->catatAktivitas("Objek majalah dibuat");
    }

    public function tampilkanInformasi(): void
    {
        echo "Judul Majalah: " . $this->judul . "<br>";
        echo "Edisi: " . $this->edisi . "<br>";
        echo "Tahun Terbit: " . $this->tahunTerbit . "<br><br>";

        $this->catatAktivitas("Informasi majalah ditampilkan");
    }
}

// MEMBUAT OBJEK
$buku1 = new Buku("Pemrograman PHP", "Budi Santoso", 2022);

$buku2 = new Buku("Dasar-Dasar Basis Data", "Andi Wijaya", 2023);

$majalah1 = new Majalah("Teknologi Informasi", "Edisi 10", 2024);

// MENAMPILKAN INFORMASI
echo "<h3>DATA BUKU</h3>";

$buku1->tampilkanInformasi();
$buku2->tampilkanInformasi();

echo "<h3>DATA MAJALAH</h3>";

$majalah1->tampilkanInformasi();

// PROSES PEMINJAMAN
echo "<h3>PEMINJAMAN BUKU 1</h3>";

$buku1->pinjam();

echo "Status: " . $buku1->getStatusPeminjaman() . "<br>";

$buku1->kembalikan();

echo "Status: " . $buku1->getStatusPeminjaman() . "<br><br>";

// MENAMPILKAN RIWAYAT AKTIVITAS
echo "<h3>RIWAYAT BUKU 1</h3>";
$buku1->tampilkanRiwayatAktivitas();

echo "<h3>RIWAYAT BUKU 2</h3>";
$buku2->tampilkanRiwayatAktivitas();

echo "<h3>RIWAYAT MAJALAH</h3>";
$majalah1->tampilkanRiwayatAktivitas();

?>