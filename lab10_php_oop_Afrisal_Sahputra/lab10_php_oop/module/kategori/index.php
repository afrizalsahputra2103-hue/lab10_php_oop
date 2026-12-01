<?php
$db = new Database();
$daftarKategori = $db->getAllKategori();
?>
<h2>Daftar Kategori</h2>
<a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/kategori/tambah" class="btn">+ Tambah Kategori</a>
<table class="data-table">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Kategori</th>
            <th>Deskripsi</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php $no = 1; foreach ($daftarKategori as $kat): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($kat['nama_kategori'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($kat['deskripsi'], ENT_QUOTES, 'UTF-8') ?></td>
            <td>
                <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/kategori/ubah?id=<?= (int)$kat['id'] ?>" class="btn btn-sm">Ubah</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
