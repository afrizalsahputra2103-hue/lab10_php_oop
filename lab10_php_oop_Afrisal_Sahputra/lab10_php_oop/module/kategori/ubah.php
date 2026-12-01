<?php
$db = new Database();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$kat = $db->getKategoriById($id);
if (!$kat) {
    echo "<h2>Kategori tidak ditemukan</h2>";
    return;
}
$pesan = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST['nama_kategori'] ?? "");
    $deskripsi = trim($_POST['deskripsi'] ?? "");
    if ($nama !== "" && $db->updateKategori($id, $nama, $deskripsi)) {
        $pesan = "Kategori berhasil diperbarui.";
        $kat = $db->getKategoriById($id);
    }
}
$form = new Form("", "Update Kategori");
$form->addField("nama_kategori", "Nama Kategori", "text", [], $kat['nama_kategori'], true);
$form->addField("deskripsi", "Deskripsi", "textarea", [], $kat['deskripsi']);
?>
<h2>Ubah Kategori</h2>
<?php if ($pesan !== ""): ?><div class="alert"><?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
<?php $form->displayForm(); ?>
