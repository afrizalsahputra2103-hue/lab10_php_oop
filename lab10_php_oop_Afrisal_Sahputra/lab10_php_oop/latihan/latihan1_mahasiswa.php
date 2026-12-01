<?php
class Mahasiswa
{
    private string $nim;
    private string $nama;
    private string $programStudi;

    public function __construct(string $nim, string $nama, string $programStudi)
    {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->programStudi = $programStudi;
    }

    public function ubahProgramStudi(string $prodiBaru): void
    {
        $this->programStudi = $prodiBaru;
    }

    public function tampilkanData(): void
    {
        echo "NIM: " . htmlspecialchars($this->nim, ENT_QUOTES, 'UTF-8') . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama, ENT_QUOTES, 'UTF-8') . "<br>";
        echo "Program Studi: " . htmlspecialchars($this->programStudi, ENT_QUOTES, 'UTF-8') . "<br><br>";
    }
}

$mhs1 = new Mahasiswa("312510398", "Afrisal Sahputra", "Teknik Informatika");
$mhs2 = new Mahasiswa("312510399", "Budi Santoso", "Sistem Informasi");
$mhs3 = new Mahasiswa("312510400", "Citra Lestari", "Teknik Industri");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Latihan 1 - Class Mahasiswa</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="card" style="max-width:600px; margin:2rem auto;">
    <h2>Latihan 1: Class dan Object Mahasiswa</h2>
    <h3>Data Awal</h3>
    <?php
    $mhs1->tampilkanData();
    $mhs2->tampilkanData();
    $mhs3->tampilkanData();
    $mhs2->ubahProgramStudi("Teknik Informatika");
    ?>
    <h3>Setelah Mahasiswa 2 Ubah Program Studi</h3>
    <?php
    $mhs1->tampilkanData();
    $mhs2->tampilkanData();
    ?>
</div>
</body>
</html>
