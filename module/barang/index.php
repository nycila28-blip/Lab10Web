<?php
$db = new Database();
$barang = $db->getAllBarang();
$login = Auth::check();

function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}
?>
<h2>Data Barang</h2>
<?php if ($login): ?>
<a href="/lab10_php_oop/barang/tambah">Tambah Barang</a>
<?php endif; ?>

<table class="tabel-barang">
    <tr>
        <th>Gambar</th>
        <th>Nama Barang</th>
        <th>Kategori</th>
        <th>Harga Beli</th>
        <th>Harga Jual</th>
        <th>Stok</th>
        <?php if ($login): ?><th>Aksi</th><?php endif; ?>
    </tr>
    <?php if (count($barang) === 0): ?>
    <tr><td colspan="7">Belum ada data</td></tr>
    <?php endif; ?>
    <?php foreach ($barang as $b): ?>
    <tr>
        <td>
            <?php if (!empty($b["gambar"])): ?>
            <img src="/lab10_php_oop/gambar/<?= e($b["gambar"]) ?>" alt="<?= e($b["nama"]) ?>" width="80">
            <?php endif; ?>
        </td>
        <td><?= e($b["nama"]) ?></td>
        <td><?= e($b["kategori"]) ?></td>
        <td>Rp <?= number_format($b["harga_beli"], 0, ',', '.') ?></td>
        <td>Rp <?= number_format($b["harga_jual"], 0, ',', '.') ?></td>
        <td><?= e($b["stok"]) ?></td>
        <?php if ($login): ?>
        <td>
            <a href="/lab10_php_oop/barang/ubah?id=<?= e($b["id_barang"]) ?>">Ubah</a>
            <a href="/lab10_php_oop/barang/hapus?id=<?= e($b["id_barang"]) ?>" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
        </td>
        <?php endif; ?>
    </tr>
    <?php endforeach; ?>
</table>