<?php
include_once 'koneksi.php';

if (!isset($_GET['id'])) die('Error: ID barang tidak ada');

$id = mysqli_real_escape_string($conn, $_GET['id']);
$sql = "DELETE FROM data_barang WHERE id_barang = '{$id}'";
$result = mysqli_query($conn, $sql);

header('location: index.php');
?>