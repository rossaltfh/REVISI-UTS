<?php
class Kategori {

    private $conn;
    private $table = "kategori";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll() {
        $sql = "SELECT * FROM kategori ORDER BY kategori_id DESC";
        return $this->conn->query($sql);
    }

    public function getById($id) {
        $sql = "SELECT * FROM kategori WHERE kategori_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function insert($nama) {
        $sql = "INSERT INTO kategori (nama_kategori) VALUES (?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $nama);
        return $stmt->execute();
    }

    public function update($id, $nama) {
        $sql = "UPDATE kategori SET nama_kategori = ? WHERE kategori_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("si", $nama, $id);
        return $stmt->execute();
    }

    public function delete($id) {
        $sql = "DELETE FROM kategori WHERE kategori_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
