<?php
require_once __DIR__ . '/class/Database.php';

function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

$pesan = "";
$users = [];

try {
    $db = new Database();

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $aksi = $_POST["aksi"] ?? "";

        if ($aksi === "tambah") {
            $nama  = trim($_POST["nama"] ?? "");
            $email = trim($_POST["email"] ?? "");

            if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $pesan = "Gagal: nama wajib diisi dan email harus valid.";
            } else {
                try {
                    $pesan = $db->insertUser($nama, $email)
                        ? "Berhasil: data user ditambahkan."
                        : "Gagal: data tidak tersimpan.";
                } catch (mysqli_sql_exception $ex) {
                    error_log($ex->getMessage());
                    $pesan = "Gagal: email sudah terdaftar atau terjadi kesalahan database.";
                }
            }
        } elseif ($aksi === "hapus") {
            $id = (int)($_POST["id"] ?? 0);
            $pesan = $db->deleteUser($id)
                ? "Berhasil: data user dihapus."
                : "Gagal: data tidak bisa dihapus.";
        }
    }

    $users = $db->getAllUsers();
} catch (Throwable $ex) {
    error_log($ex->getMessage());
    $pesan = "Terjadi kesalahan pada koneksi atau database.";
}
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Latihan 3 - Database</title></head>
<body>
<h2>Latihan 3: Uji Class Database</h2>

<?php if ($pesan !== ""): ?>
    <p><strong><?= e($pesan) ?></strong></p>
<?php endif; ?>

<h3>Tambah User</h3>
<form method="post">
    <input type="hidden" name="aksi" value="tambah">
    <p>Nama: <input type="text" name="nama" required></p>
    <p>Email: <input type="text" name="email" required></p>
    <button type="submit">Simpan</button>
</form>

<h3>Daftar User</h3>
<table border="1" cellpadding="6">
    <tr><th>ID</th><th>Nama</th><th>Email</th><th>Aksi</th></tr>
    <?php if (count($users) === 0): ?>
        <tr><td colspan="4">Belum ada data.</td></tr>
    <?php endif; ?>
    <?php foreach ($users as $u): ?>
        <tr>
            <td><?= e($u["id"]) ?></td>
            <td><?= e($u["nama"]) ?></td>
            <td><?= e($u["email"]) ?></td>
            <td>
                <form method="post" style="margin:0">
                    <input type="hidden" name="aksi" value="hapus">
                    <input type="hidden" name="id" value="<?= e($u["id"]) ?>">
                    <button type="submit">Hapus</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
</body>
</html>