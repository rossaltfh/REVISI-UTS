<?php
class Produk {
    private $conn;
    private $table = "produk";

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function getAll() {
        $sql = "SELECT p.*, k.nama_kategori
                FROM produk p
                LEFT JOIN kategori k ON k.kategori_id = p.kategori_id
                ORDER BY p.id DESC";
        return $this->conn->query($sql);
    }

    public function getById($id) {
        $sql = "SELECT p.*, k.nama_kategori
                FROM produk p
                LEFT JOIN kategori k ON k.kategori_id = p.kategori_id
                WHERE p.id = ? LIMIT 1";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc() ?: null;
    }

    public function insert($nama, $harga, $kategori_id) {
        $sql = "INSERT INTO produk (nama, harga, kategori_id) VALUES (?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sii", $nama, $harga, $kategori_id);
        return $stmt->execute();
    }

    public function update($id, $nama, $harga, $kategori_id) {
        $sql = "UPDATE produk 
                SET nama = ?, harga = ?, kategori_id = ?
                WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("siii", $nama, $harga, $kategori_id, $id);
        return $stmt->execute();
    }

    public function delete($id) {
        $sql = "DELETE FROM produk WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function getHargaById($id) {
        $sql = "SELECT harga FROM produk WHERE id = ? LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $r = $stmt->get_result()->fetch_assoc();
        return $r['harga'] ?? 0;
    }
}
?>
