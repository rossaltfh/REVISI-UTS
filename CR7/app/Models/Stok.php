<?php
class Stok {

    private $db;
    private $table = "stok";

    public function __construct($conn)
    {
        $this->db = $conn;
    }

    // Ambil semua transaksi stok
    public function getAll()
    {
        $sql = "SELECT s.*, p.nama 
                FROM stok s 
                JOIN produk p ON p.id = s.produk_id 
                ORDER BY s.id DESC";

        return $this->db->query($sql);
    }

    // Ambil 1 transaksi stok berdasarkan ID
    public function getById($id)
    {
        $sql = "SELECT s.*, p.nama 
                FROM stok s
                JOIN produk p ON p.id = s.produk_id
                WHERE s.id = ?
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $result = $stmt->get_result();
        return $result->fetch_assoc() ?: null;
    }

    // Update transaksi stok
    public function update($id, $jumlah, $tipe)
    {
        $sql = "UPDATE stok SET jumlah = ?, tipe = ? WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("isi", $jumlah, $tipe, $id);
        return $stmt->execute();
    }

    // Hapus transaksi stok
    public function delete($id)
    {
        $sql = "DELETE FROM stok WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    // ==========================
    // HITUNG SISA STOK PER PRODUK
    // ==========================
    public function getSisaStok()
    {
        $sql = "
            SELECT 
                p.id,
                p.nama,
                COALESCE(SUM(CASE WHEN s.tipe = 'masuk' THEN s.jumlah END), 0) AS total_masuk,
                COALESCE(SUM(CASE WHEN s.tipe = 'keluar' THEN s.jumlah END), 0) AS total_keluar,
                ( COALESCE(SUM(CASE WHEN s.tipe='masuk' THEN s.jumlah END), 0)
                -
                  COALESCE(SUM(CASE WHEN s.tipe='keluar' THEN s.jumlah END), 0)
                ) AS sisa_stok
            FROM produk p
            LEFT JOIN stok s ON s.produk_id = p.id
            GROUP BY p.id
            ORDER BY p.id ASC
        ";

        return $this->db->query($sql);
    }
}
