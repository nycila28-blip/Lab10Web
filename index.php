<?php
session_start();

require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
require_once __DIR__ . "/class/Auth.php";

$path = $_SERVER["PATH_INFO"] ?? "/artikel/index";
$segments = array_values(array_filter(explode("/", trim($path, "/"))));

$module   = $segments[0] ?? "artikel";
$page     = $segments[1] ?? "index";
$routeKey = $module . "/" . $page;

$routes = [
    "artikel/index"   => __DIR__ . "/module/artikel/index.php",
    "artikel/tambah"  => __DIR__ . "/module/artikel/tambah.php",
    "artikel/ubah"    => __DIR__ . "/module/artikel/ubah.php",
    "artikel/api-demo" => __DIR__ . "/module/artikel/api-demo.php",
    "barang/index"    => __DIR__ . "/module/barang/index.php",
    "barang/tambah"   => __DIR__ . "/module/barang/tambah.php",
    "barang/ubah"     => __DIR__ . "/module/barang/ubah.php",
    "barang/hapus"    => __DIR__ . "/module/barang/hapus.php",
    "auth/register"   => __DIR__ . "/module/auth/register.php",
    "auth/login"      => __DIR__ . "/module/auth/login.php",
    "auth/logout"     => __DIR__ . "/module/auth/logout.php",
    "auth/profil"     => __DIR__ . "/module/auth/profil.php",
    "dashboard/index" => __DIR__ . "/module/dashboard/index.php",
    "admin/users"     => __DIR__ . "/module/admin/users.php"
];

$protectedRoutes = [
    "dashboard/index",
    "auth/profil",
    "artikel/tambah",
    "artikel/ubah",
    "barang/tambah",
    "barang/ubah",
    "barang/hapus"
];

$adminRoutes = [
    "admin/users"
];

if (in_array($routeKey, $protectedRoutes, true)) {
    Auth::requireLogin();
}

if (in_array($routeKey, $adminRoutes, true)) {
    Auth::requireRole("admin");
}

ob_start();
include __DIR__ . "/template/header.php";

if (isset($routes[$routeKey])) {
    require $routes[$routeKey];
} else {
    http_response_code(404);
    echo "<h2>404 - Modul atau halaman tidak ditemukan</h2>";
}

include __DIR__ . "/template/footer.php";
ob_end_flush();
?>