<?php
$db = new Database();
$pesan = "";
$judul = $_POST['judul'] ?? "";
$kategori = $_POST['kategori'] ?? "Pemrograman Web";
$status = $_POST['status'] ?? "Published";
$tag = $_POST['tag'] ?? [];
$isi = $_POST['isi'] ?? "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judul = trim($judul);
    $isi = trim($isi);
    $tagStr = is_array($tag) ? implode(", ", $tag) : "";

    if ($judul === "" || $isi === "") {
        $pesan = "Judul dan isi artikel wajib diisi!";
    } else {
        if ($db->insertArtikel($judul, $kategori, $status, $tagStr, $isi)) {
            $pesan = "Artikel berhasil ditambahkan.";
            $judul = "";
            $isi = "";
            $tag = [];
        } else {
            $pesan = "Gagal menyimpan artikel.";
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

$form = new Form("", "Simpan Artikel");
$form->addField("judul", "Judul Artikel", "text", [], $judul, true);
$form->addField("kategori", "Kategori", "select", $opsiKategori, $kategori, true);
$form->addField("status", "Status Publikasi", "radio", [
    "Draft" => "Draft",
    "Published" => "Published"
], $status, true);
$form->addField("tag", "Tag Topik", "checkbox", [
    "PHP" => "PHP",
    "OOP" => "OOP",
    "MySQL" => "MySQL",
    "Routing" => "Routing"
], $tag);
$form->addField("isi", "Isi Artikel", "textarea", [], $isi, true);
?>
<h2>Tambah Artikel</h2>
<?php if ($pesan !== ""): ?>
    <div class="alert"><?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>
<?php $form->displayForm(); ?>
