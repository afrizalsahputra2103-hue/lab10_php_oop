<?php
$db = new Database();
$pesan = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST['nama_kategori'] ?? "");
    $deskripsi = trim($_POST['deskripsi'] ?? "");
    if ($nama !== "") {
        if ($db->insertKategori($nama, $deskripsi)) {
            $pesan = "Kategori berhasil ditambahkan.";
        }
    } else {
        $pesan = "Nama kategori wajib diisi.";
    }
}
$form = new Form("", "Simpan Kategori");
$form->addField("nama_kategori", "Nama Kategori", "text", [], "", true);
$form->addField("deskripsi", "Deskripsi", "textarea");
?>
<h2>Tambah Kategori</h2>
<?php if ($pesan !== ""): ?><div class="alert"><?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
<?php $form->displayForm(); ?>
