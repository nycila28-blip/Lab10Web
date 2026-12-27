<?php
require_once __DIR__ . '/../class/Database.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    header('Allow: GET');
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Method tidak diizinkan'
    ]);
    exit;
}

try {
    $db = new Database();

    $keyword = (isset($_GET['q']) && is_string($_GET['q'])) ? trim($_GET['q']) : '';
    $page    = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT);
    $perPage = 10;

    $page   = ($page && $page > 0) ? $page : 1;
    $offset = ($page - 1) * $perPage;

    $total      = $db->countArticles($keyword);
    $items      = $db->searchArticles($keyword, $perPage, $offset);
    $totalPages = (int) ceil($total / $perPage);

    echo json_encode([
        'success'    => true,
        'data'       => $items,
        'pagination' => [
            'current_page' => $page,
            'per_page'     => $perPage,
            'total'        => $total,
            'total_pages'  => $totalPages
        ]
    ], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan saat mengambil data.'
    ]);
}