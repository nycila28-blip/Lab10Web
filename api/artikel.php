<?php
session_start();
require_once __DIR__ . '/../class/Database.php';
require_once __DIR__ . '/../class/Auth.php';

header('Content-Type: application/json; charset=utf-8');

function kirim($status, array $payload)
{
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];

if (!in_array($method, ['GET', 'POST', 'PUT', 'PATCH', 'DELETE'], true)) {
    header('Allow: GET, POST, PUT, PATCH, DELETE');
    kirim(405, ['success' => false, 'message' => 'Method tidak diizinkan']);
}

try {
    $db = new Database();

    // ===== GET: publik =====
    if ($method === 'GET') {
        kirim(200, ['success' => true, 'data' => $db->getAllArticles()]);
    }

    // ===== Selain GET: wajib login =====
    if (!Auth::check()) {
        kirim(401, ['success' => false, 'message' => 'Silakan login terlebih dahulu']);
    }

    // ===== POST: tambah =====
    if ($method === 'POST') {
        $input = json_decode(file_get_contents('php://input'), true);
        if (!is_array($input)) {
            $input = [];
        }

        $judul = trim($input['judul'] ?? '');
        $isi   = trim($input['isi'] ?? '');

        if ($judul === '' || $isi === '') {
            kirim(400, ['success' => false, 'message' => 'Judul dan isi wajib diisi']);
        }

        $id = $db->insertArticle($judul, $isi);
        if ($id === false) {
            throw new RuntimeException('Gagal menyimpan artikel');
        }

        kirim(201, [
            'success' => true,
            'message' => 'Artikel berhasil ditambahkan',
            'id'      => $id
        ]);
    }

    // ===== PUT, PATCH, DELETE: butuh id yang valid dan ada =====
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    if ($id === false || $id === null || $id < 1) {
        kirim(400, ['success' => false, 'message' => 'ID tidak valid']);
    }

    $artikel = $db->getArticle($id);
    if ($artikel === null) {
        kirim(404, ['success' => false, 'message' => 'Artikel tidak ditemukan']);
    }

    // ===== DELETE =====
    if ($method === 'DELETE') {
        if (!$db->deleteArticle($id)) {
            throw new RuntimeException('Gagal menghapus artikel');
        }
        kirim(200, ['success' => true, 'message' => 'Artikel berhasil dihapus']);
    }

    // ===== PUT dan PATCH: ubah =====
    $input = json_decode(file_get_contents('php://input'), true);
    if (!is_array($input)) {
        $input = [];
    }

    if ($method === 'PUT') {
        $judul = trim($input['judul'] ?? '');
        $isi   = trim($input['isi'] ?? '');
    } else { // PATCH: kolom yang tidak dikirim tetap memakai nilai lama
        $judul = array_key_exists('judul', $input) ? trim($input['judul']) : $artikel['judul'];
        $isi   = array_key_exists('isi', $input)   ? trim($input['isi'])   : $artikel['isi'];
    }

    if ($judul === '' || $isi === '') {
        kirim(400, ['success' => false, 'message' => 'Judul dan isi wajib diisi']);
    }

    if (!$db->updateArticle($id, $judul, $isi)) {
        throw new RuntimeException('Gagal mengubah artikel');
    }

    kirim(200, ['success' => true, 'message' => 'Artikel berhasil diubah']);
} catch (Throwable $e) {
    error_log($e->getMessage());
    kirim(500, ['success' => false, 'message' => 'Terjadi kesalahan pada server']);
}