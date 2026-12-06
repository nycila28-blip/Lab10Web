<?php
$db = new Database();
$pesan = "";
$kategoriList = [
    "Komputer"   => "Komputer",
    "Elektronik" => "Elektronik",
    "Hand Phone" => "Hand Phone"
];

$id = (int)($_GET["id"] ?? 0);
$data = $db->getBarang($id);

if (!$data) {
    http_response_code(404);
    echo "<h2>Data barang tidak ditemukan</h2>";
    return;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama      = trim($_POST["nama"] ?? "");
    $kategori  = $_POST["kategori"] ?? "";
    $hargaBeli = (int)($_POST["harga_beli"] ?? 0);
    $hargaJual = (int)($_POST["harga_jual"] ?? 0);
    $stok      = (int)($_POST["stok"] ?? 0);
    $gambar    = null;

    if ($nama === "" || !isset($kategoriList[$kategori])) {
        $pesan = "Nama wajib diisi dan kategori harus valid.";
    } else {
        $valid = true;
        $f = $_FILES["file_gambar"] ?? null;

        if ($f && $f["error"] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($f["name"], PATHINFO_EXTENSION));
            if (!in_array($ext, ["jpg", "jpeg", "png", "gif", "webp"], true)
                || @getimagesize($f["tmp_name"]) === false) {
                $valid = false;
                $pesan = "File harus berupa gambar (jpg, png, gif, webp).";
            } else {
                $gambar = uniqid("brg_", true) . "." . $ext;
                if (!move_uploaded_file($f["tmp_name"], __DIR__ . "/../../gambar/" . $gambar)) {
                    $valid = false;
                    $pesan = "Gagal mengunggah gambar.";
                }
            }
        }

        if ($valid) {
            $ok = $db->updateBarang($id, $nama, $kategori, $hargaBeli, $hargaJual, $stok, $gambar);
            if ($ok) {
                header("Location: /lab10_php_oop/barang/index");
                exit;
            }
            $pesan = "Data gagal diubah.";
        }
    }

    // tampilkan kembali input yang tadi diketik
    $data["nama"] = $nama;
    $data["kategori"] = $kategori;
    $data["harga_beli"] = $hargaBeli;
    $data["harga_jual"] = $hargaJual;
    $data["stok"] = $stok;
}

$form = new Form("/lab10_php_oop/barang/ubah?id=" . $id, "Simpan Perubahan");
$form->addField("nama", "Nama Barang", "text", [], true, $data["nama"]);
$form->addField("kategori", "Kategori", "select", $kategoriList, true, $data["kategori"]);
$form->addField("harga_beli", "Harga Beli", "number", [], true, $data["harga_beli"]);
$form->addField("harga_jual", "Harga Jual", "number", [], true, $data["harga_jual"]);
$form->addField("stok", "Stok", "number", [], true, $data["stok"]);
$form->addField("file_gambar", "Ganti Gambar", "file");
?>
<h2>Ubah Barang</h2>
<?php if ($pesan !== ""): ?>
<p style="color:#dc2626"><strong><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></strong></p>
<?php endif; ?>
<?php if (!empty($data["gambar"])): ?>
<p>Gambar saat ini:<br>
<img src="/lab10_php_oop/gambar/<?= htmlspecialchars($data["gambar"], ENT_QUOTES, "UTF-8") ?>" width="100" alt=""></p>
<?php endif; ?>
<?php $form->displayForm(); ?>