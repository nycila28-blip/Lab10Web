<?php
class Database
{
    protected $conn;

    public function __construct()
    {
        require __DIR__ . '/../config.php';
        $this->conn = new mysqli(
            $config["host"], $config["username"],
            $config["password"], $config["db_name"]
        );
        if ($this->conn->connect_error) {
            error_log($this->conn->connect_error);
            throw new RuntimeException("Koneksi database gagal.");
        }
        $this->conn->set_charset("utf8mb4");
    }

    public function query($sql)
    {
        return $this->conn->query($sql);
    }

    public function getAllUsers()
    {
            $result = $this->conn->query("SELECT id, nama, email, role FROM users");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function insertUser($nama, $email)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email) VALUES (?, ?)"
        );
        $stmt->bind_param("ss", $nama, $email);
        return $stmt->execute();
    }

    public function deleteUser($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

        // ===== Data Barang =====

    public function getAllBarang()
    {
        $result = $this->conn->query("SELECT * FROM data_barang ORDER BY id_barang");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getBarang($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM data_barang WHERE id_barang = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        return $row ?: null;
    }

    public function insertBarang($nama, $kategori, $hargaBeli, $hargaJual, $stok, $gambar)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO data_barang (nama, kategori, harga_beli, harga_jual, stok, gambar)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("ssiiis", $nama, $kategori, $hargaBeli, $hargaJual, $stok, $gambar);
        return $stmt->execute();
    }

    public function updateBarang($id, $nama, $kategori, $hargaBeli, $hargaJual, $stok, $gambar = null)
    {
        if (!empty($gambar)) {
            $stmt = $this->conn->prepare(
                "UPDATE data_barang SET nama = ?, kategori = ?, harga_beli = ?,
                 harga_jual = ?, stok = ?, gambar = ? WHERE id_barang = ?"
            );
            $stmt->bind_param("ssiiisi", $nama, $kategori, $hargaBeli, $hargaJual, $stok, $gambar, $id);
        } else {
            $stmt = $this->conn->prepare(
                "UPDATE data_barang SET nama = ?, kategori = ?, harga_beli = ?,
                 harga_jual = ?, stok = ? WHERE id_barang = ?"
            );
            $stmt->bind_param("ssiiii", $nama, $kategori, $hargaBeli, $hargaJual, $stok, $id);
        }
        return $stmt->execute();
    }

    public function deleteBarang($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM data_barang WHERE id_barang = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

        // ===== Autentikasi (Praktikum 11) =====

    public function findUserByEmail($email)
    {
        $stmt = $this->conn->prepare(
            "SELECT id, nama, email, password_hash, role
             FROM users WHERE email = ? LIMIT 1"
        );
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc() ?: null;
    }

    public function registerUser($nama, $email, $passwordHash)
    {
        $role = "user";
        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email, password_hash, role)
             VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("ssss", $nama, $email, $passwordHash, $role);
        return $stmt->execute();
    }

        // ===== Artikel (Praktikum 12) =====

    public function getAllArticles()
    {
        $result = $this->conn->query(
            "SELECT id, judul, isi FROM artikel ORDER BY id DESC"
        );
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function insertArticle($judul, $isi)
    {
        $stmt = $this->conn->prepare("INSERT INTO artikel (judul, isi) VALUES (?, ?)");
        $stmt->bind_param("ss", $judul, $isi);
        if ($stmt->execute()) { return $stmt->insert_id; }
        return false;
    }

    public function getArticle($id)
    {
        $stmt = $this->conn->prepare("SELECT id, judul, isi FROM artikel WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc() ?: null;
    }

    public function updateArticle($id, $judul, $isi)
    {
        $stmt = $this->conn->prepare("UPDATE artikel SET judul = ?, isi = ? WHERE id = ?");
        $stmt->bind_param("ssi", $judul, $isi, $id);
        return $stmt->execute();
    }

    public function deleteArticle($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM artikel WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

        // ===== Pagination dan pencarian artikel (Praktikum 13) =====
        private function likePattern($keyword)
    {
        // Netralkan karakter khusus LIKE (\, %, _) agar dicari sebagai teks biasa.
        return '%' . addcslashes($keyword, '\\%_') . '%';
    }

    public function countArticles($keyword)
    {
        $like = $this->likePattern($keyword);
        $stmt = $this->conn->prepare("SELECT COUNT(*) AS total FROM artikel WHERE judul LIKE ?");
        $stmt->bind_param("s", $like);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return (int) $row['total'];
    }

    public function searchArticles($keyword, $limit, $offset)
    {
        $like = $this->likePattern($keyword);
        $stmt = $this->conn->prepare(
            "SELECT id, judul, isi FROM artikel WHERE judul LIKE ? ORDER BY id DESC LIMIT ? OFFSET ?"
        );
        $stmt->bind_param("sii", $like, $limit, $offset);
        $stmt->execute();
        $items = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $items;
    }

    public function close()
    {
        $this->conn->close();
    }
}
?>