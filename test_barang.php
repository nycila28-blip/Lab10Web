<?php
require_once __DIR__ . '/class/Database.php';

$db = new Database();
$data = $db->getAllBarang();
echo "Jumlah data barang: " . count($data);
echo "<pre>" . htmlspecialchars(print_r($data[0] ?? [], true)) . "</pre>";