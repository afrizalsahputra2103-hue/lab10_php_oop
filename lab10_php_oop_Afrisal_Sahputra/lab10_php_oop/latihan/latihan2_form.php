<?php
require_once __DIR__ . '/../class/Form.php';

$form = new Form("", "Simpan Data Mahasiswa");
$form->addField("nama", "Nama Lengkap", "text", [], "Afrisal Sahputra", true);
$form->addField("email", "Email", "email", [], "", true);
$form->addField("tgl_lahir", "Tanggal Lahir", "date", [], "2004-05-12", true);
$form->addField("pass", "Password", "password", [], "", true);
$form->addField("jenis_kelamin", "Jenis Kelamin", "radio", [
    "L" => "Laki-laki",
    "P" => "Perempuan"
], "L", true);
$form->addField("agama", "Agama", "select", [
    "Islam" => "Islam",
    "Kristen" => "Kristen",
    "Katolik" => "Katolik",
    "Hindu" => "Hindu",
    "Budha" => "Budha"
], "Islam", true);
$form->addField("hobi", "Hobi", "checkbox", [
    "Membaca" => "Membaca",
    "Coding" => "Coding",
    "Traveling" => "Traveling"
], ["Coding"]);
$form->addField("alamat", "Alamat Lengkap", "textarea", [], "Bekasi, Jawa Barat", true);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Latihan 2 - Form Mahasiswa</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="card" style="max-width:700px; margin:2rem auto;">
    <h2>Latihan 2: Pengembangan Class Form</h2>
    <?php $form->displayForm(); ?>

    <?php if ($_SERVER["REQUEST_METHOD"] === "POST"): ?>
        <div class="alert" style="margin-top:1.5rem;">
            <h3>Hasil Input Form (Escaped):</h3>
            <p><strong>Nama:</strong> <?= htmlspecialchars($_POST['nama'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
            <p><strong>Email:</strong> <?= htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
            <p><strong>Tanggal Lahir:</strong> <?= htmlspecialchars($_POST['tgl_lahir'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
            <p><strong>Jenis Kelamin:</strong> <?= htmlspecialchars($_POST['jenis_kelamin'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
            <p><strong>Agama:</strong> <?= htmlspecialchars($_POST['agama'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
            <p><strong>Hobi:</strong> <?= htmlspecialchars(implode(", ", $_POST['hobi'] ?? []), ENT_QUOTES, 'UTF-8') ?></p>
            <p><strong>Alamat:</strong> <?= htmlspecialchars($_POST['alamat'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
        </div>
    <?php endif; ?>
</div>
</body>
</html>
