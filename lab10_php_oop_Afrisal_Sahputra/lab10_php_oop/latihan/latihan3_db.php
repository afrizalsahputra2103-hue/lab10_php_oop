<?php
require_once __DIR__ . '/../class/Database.php';

$status = "";
$users = [];
try {
    $db = new Database();
    $status = "Koneksi database berhasil.";
    $users = $db->getAllUsers();
} catch (RuntimeException $e) {
    $status = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Latihan 3 - Uji Koneksi Database</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="card" style="max-width:650px; margin:2rem auto;">
    <h2>Latihan 3: Pengujian Class Database</h2>
    <div class="alert"><?= htmlspecialchars($status, ENT_QUOTES, 'UTF-8') ?></div>
    <h3>Daftar Users di Database</h3>
    <table class="data-table">
        <thead><tr><th>ID</th><th>Nama</th><th>Email</th></tr></thead>
        <tbody>
            <?php foreach ($users as $u): ?>
            <tr>
                <td><?= (int)$u['id'] ?></td>
                <td><?= htmlspecialchars($u['nama'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($u['email'], ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>
