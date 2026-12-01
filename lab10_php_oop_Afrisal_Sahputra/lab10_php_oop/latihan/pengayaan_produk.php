<?php
class Produk
{
    private string $kode;
    private string $nama;
    private int $harga;
    private int $stok;

    public function __construct(string $kode, string $nama, int $harga, int $stok)
    {
        $this->kode  = $kode;
        $this->nama  = $nama;
        $this->harga = $harga;
        $this->stok  = $stok;
    }

    public function ubahHarga(int $hargaBaru): void
    {
        if ($hargaBaru >= 0) {
            $this->harga = $hargaBaru;
        }
    }

    public function tambahStok(int $jumlah): void
    {
        if ($jumlah > 0) {
            $this->stok += $jumlah;
        }
    }

    public function tampilkanInfo(): void
    {
        echo "Kode: " . htmlspecialchars($this->kode, ENT_QUOTES, 'UTF-8') . "<br>";
        echo "Nama Produk: " . htmlspecialchars($this->nama, ENT_QUOTES, 'UTF-8') . "<br>";
        echo "Harga: Rp " . number_format($this->harga, 0, ',', '.') . "<br>";
        echo "Stok: " . $this->stok . " unit<br><br>";
    }
}

$p1 = new Produk("PRD-01", "Laptop ASUS ROG", 18500000, 5);
$p1->ubahHarga(17900000);
$p1->tambahStok(3);
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Pengayaan A - Class Produk</title><link rel="stylesheet" href="../assets/css/style.css"></head>
<body>
<div class="card" style="max-width:600px; margin:2rem auto;">
    <h2>Latihan Pengayaan A: Class Produk</h2>
    <?php $p1->tampilkanInfo(); ?>
</div>
</body>
</html>
