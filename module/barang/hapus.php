<?php
$id = (int)($_GET["id"] ?? 0);

if ($id > 0) {
    $db = new Database();
    $db->deleteBarang($id);
}

header("Location: /lab10_php_oop/barang/index");
exit;