<?php
$db = new Database();
if (isset($_GET['hapus'])) {
    $idHapus = (int)$_GET['hapus'];
    if ($db->deleteArtikel($idHapus)) {
        echo '<div class="alert">Artikel berhasil dihapus.</div>';
    }
}
$daftarArtikel = $db->getAllArtikel();
?>
<h2>Daftar Artikel</h2>
<a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/artikel/tambah" class="btn">+ Tambah Artikel</a>

<table class="data-table">
    <thead>
        <tr>
            <th>No</th>
            <th>Judul</th>
            <th>Kategori</th>
            <th>Status</th>
            <th>Tag</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($daftarArtikel)): ?>
            <tr><td colspan="6">Belum ada data artikel.</td></tr>
        <?php else: ?>
            <?php $no = 1; foreach ($daftarArtikel as $row): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($row['judul'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($row['kategori'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($row['status'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($row['tag'], ENT_QUOTES, 'UTF-8') ?></td>
                <td>
                    <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/artikel/ubah?id=<?= (int)$row['id'] ?>" class="btn btn-sm">Ubah</a>
                    <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/artikel/index?hapus=<?= (int)$row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus artikel ini?')">Hapus</a>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>
