<?php
require_once __DIR__ . '/../class/Form.php';
require_once __DIR__ . '/../class/Database.php';

$pesan = "";
$db = new Database();

if (isset($_GET['hapus'])) {
    if ($db->deleteUser((int)$_GET['hapus'])) {
        $pesan = "User berhasil dihapus.";
    }
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama"] ?? "");
    $email = trim($_POST["email"] ?? "");

    if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = "Nama wajib diisi dan email harus valid.";
    } else {
        try {
            $pesan = $db->insertUser($nama, $email)
                ? "Data berhasil disimpan."
                : "Data gagal disimpan.";
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = "Terjadi kesalahan saat menyimpan data (Email mungkin sudah terdaftar).";
        }
    }
}

$form = new Form("", "Simpan Pengguna");
$form->addField("nama", "Nama Lengkap", "text", [], "", true);
$form->addField("email", "Email", "email", [], "", true);
$users = $db->getAllUsers();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Integrasi Form dan Database</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="card" style="max-width:700px; margin:2rem auto;">
    <h2>Bagian 6: Integrasi Class Form &amp; Database</h2>
    <?php if ($pesan !== ""): ?>
        <div class="alert"><?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>
    <?php $form->displayForm(); ?>

    <h3 style="margin-top:1.5rem;">Data Users Tersimpan</h3>
    <table class="data-table">
        <thead><tr><th>ID</th><th>Nama</th><th>Email</th><th>Aksi</th></tr></thead>
        <tbody>
            <?php foreach ($users as $u): ?>
            <tr>
                <td><?= (int)$u['id'] ?></td>
                <td><?= htmlspecialchars($u['nama'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($u['email'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><a href="?hapus=<?= (int)$u['id'] ?>" class="btn btn-sm btn-danger">Hapus</a></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>
