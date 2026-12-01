<?php
class Mobil
{
    private string $warna;
    private string $merk;
    private int $harga;

    public function __construct(string $warna = "Biru", string $merk = "BMW", int $harga = 100000000)
    {
        $this->warna = $warna;
        $this->merk  = $merk;
        $this->harga = $harga;
    }

    public function gantiWarna(string $warnaBaru): void
    {
        $this->warna = $warnaBaru;
    }

    public function tampilkanInfo(): void
    {
        echo "Merk: " . htmlspecialchars($this->merk, ENT_QUOTES, 'UTF-8') . "<br>";
        echo "Warna: " . htmlspecialchars($this->warna, ENT_QUOTES, 'UTF-8') . "<br>";
        echo "Harga: Rp " . number_format($this->harga, 0, ',', '.');
    }
}

$mobilA = new Mobil();
$mobilB = new Mobil("Hijau", "Toyota", 250000000);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Praktik Class Mobil</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="card" style="max-width:600px; margin:2rem auto;">
    <h2>Praktik 2.2: Class dan Object Mobil</h2>
    <h3>Mobil pertama</h3>
    <p><?php $mobilA->tampilkanInfo(); ?></p>
    <hr style="margin:1rem 0;">
    <?php $mobilA->gantiWarna("Merah"); ?>
    <h3>Mobil pertama setelah ganti warna</h3>
    <p><?php $mobilA->tampilkanInfo(); ?></p>
    <hr style="margin:1rem 0;">
    <h3>Mobil kedua (Independen)</h3>
    <p><?php $mobilB->tampilkanInfo(); ?></p>
</div>
</body>
</html>
