<?php
$db = new Database();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$artikel = $db->getArtikelById($id);

if (!$artikel) {
    echo "<h2>Artikel tidak ditemukan</h2>";
    return;
}

$pesan = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judul = trim($_POST['judul'] ?? "");
    $kategori = $_POST['kategori'] ?? "";
    $status = $_POST['status'] ?? "Draft";
    $tagArr = $_POST['tag'] ?? [];
    $tagStr = is_array($tagArr) ? implode(", ", $tagArr) : "";
    $isi = trim($_POST['isi'] ?? "");

    if ($judul === "" || $isi === "") {
        $pesan = "Judul dan isi wajib diisi.";
    } else {
        if ($db->updateArtikel($id, $judul, $kategori, $status, $tagStr, $isi)) {
            $pesan = "Artikel berhasil diperbarui.";
            $artikel = $db->getArtikelById($id);
        } else {
            $pesan = "Gagal memperbarui artikel.";
        }
    }
}

$kategoriList = $db->getAllKategori();
$opsiKategori = [];
foreach ($kategoriList as $kat) {
    $opsiKategori[$kat['nama_kategori']] = $kat['nama_kategori'];
}
if (empty($opsiKategori)) {
    $opsiKategori = ["Pemrograman Web" => "Pemrograman Web", "Basis Data" => "Basis Data"];
}

$form = new Form("", "Update Artikel");
$form->addField("judul", "Judul Artikel", "text", [], $artikel['judul'], true);
$form->addField("kategori", "Kategori", "select", $opsiKategori, $artikel['kategori'], true);
$form->addField("status", "Status Publikasi", "radio", [
    "Draft" => "Draft",
    "Published" => "Published"
], $artikel['status'], true);
$form->addField("tag", "Tag Topik", "checkbox", [
    "PHP" => "PHP",
    "OOP" => "OOP",
    "MySQL" => "MySQL",
    "Routing" => "Routing"
], $artikel['tag']);
$form->addField("isi", "Isi Artikel", "textarea", [], $artikel['isi'], true);
?>
<h2>Ubah Artikel</h2>
<?php if ($pesan !== ""): ?>
    <div class="alert"><?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>
<?php $form->displayForm(); ?>
