<?php
function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo "Halaman ini hanya menerima data dari form. <a href='form_input.php'>Kembali ke form</a>";
    exit;
}

$nama      = trim($_POST["nama"] ?? "");
$email     = trim($_POST["email"] ?? "");
$tglLahir  = $_POST["tgl_lahir"] ?? "";
$jk        = $_POST["jenis_kelamin"] ?? "";
$agama     = $_POST["agama"] ?? "";
$hobi      = $_POST["hobi"] ?? [];
$alamat    = trim($_POST["alamat"] ?? "");
$hobiTeks  = is_array($hobi) && count($hobi) > 0 ? implode(", ", $hobi) : "(tidak ada)";
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Data Diterima</title></head>
<body>
<h2>Data yang Diterima</h2>
<table border="1" cellpadding="6">
    <tr><td>Nama</td><td><?= e($nama) ?></td></tr>
    <tr><td>Email</td><td><?= e($email) ?></td></tr>
    <tr><td>Password</td><td>******** (tidak ditampilkan)</td></tr>
    <tr><td>Tanggal Lahir</td><td><?= e($tglLahir) ?></td></tr>
    <tr><td>Jenis Kelamin</td><td><?= e($jk) ?></td></tr>
    <tr><td>Agama</td><td><?= e($agama) ?></td></tr>
    <tr><td>Hobi</td><td><?= e($hobiTeks) ?></td></tr>
    <tr><td>Alamat</td><td><?= nl2br(e($alamat)) ?></td></tr>
</table>
<p><a href="form_input.php">Kembali ke form</a></p>
</body>
</html>