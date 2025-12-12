<?php
class Transaksi {
    private $db;
    private $conn;

    public function __construct($db) {
        $this->db = $db;
        $this->conn = $db->conn ?? $db;
    }

    // Hitung stok real (masuk - keluar) untuk produk
    private function getStokReal($produk_id) {
        $pid = (int)$produk_id;
        $sql = "SELECT COALESCE(SUM(CASE WHEN tipe='masuk' THEN jumlah WHEN tipe='keluar' THEN -jumlah ELSE 0 END),0) AS stok
                FROM stok
                WHERE produk_id = $pid";
        $res = $this->conn->query($sql);
        if (!$res) return 0;
        $row = $res->fetch_assoc();
        return (int)($row['stok'] ?? 0);
    }

    // Ambil semua transaksi (termasuk nama produk, harga satuan, total, stok sekarang)
    public function getAll($produkFilter = '') {
        $where = '';
        if ($produkFilter !== '') {
            $pid = (int)$produkFilter;
            $where = " WHERE t.produk_id = $pid";
        }

        $sql = "SELECT 
                    t.id,
                    t.produk_id,
                    t.jumlah,
                    t.total_harga,
                    t.tanggal,
                    p.nama,
                    p.harga,
                    COALESCE((
                        SELECT SUM(CASE WHEN tipe='masuk' THEN jumlah WHEN tipe='keluar' THEN -jumlah ELSE 0 END)
                        FROM stok s WHERE s.produk_id = t.produk_id
                    ),0) AS jumlah_stok
                FROM transaksi t
                JOIN produk p ON t.produk_id = p.id
                $where
                ORDER BY t.id ASC";
        return $this->conn->query($sql);
    }

    public function getById($id) {
        $id = (int)$id;
        $sql = "SELECT t.id, t.produk_id, t.jumlah, t.total_harga, t.tanggal,
                       p.nama, p.harga
                FROM transaksi t
                JOIN produk p ON t.produk_id = p.id
                WHERE t.id = $id
                LIMIT 1";
        $res = $this->conn->query($sql);
        return $res ? $res->fetch_assoc() : null;
    }

    // Insert transaksi: cek stok, masukkan transaksi, catat stok keluar. Gunakan transaksi DB.
    public function insert($produk_id, $jumlah, $total_harga) {
        $pid = (int)$produk_id;
        $qty = (int)$jumlah;
        if ($pid <= 0 || $qty <= 0) return false;

        // cek stok real
        $stok = $this->getStokReal($pid);
        if ($stok < $qty) return false;

        // mulai transaksi DB
        $this->conn->begin_transaction();
        try {
            $tanggal = date('Y-m-d');
            $ins = "INSERT INTO transaksi (produk_id, jumlah, total_harga, tanggal)
                    VALUES ($pid, $qty, $total_harga, '$tanggal')";
            $this->conn->query($ins);

            // catat stok keluar
            $ins2 = "INSERT INTO stok (produk_id, jumlah, tipe, tanggal)
                     VALUES ($pid, $qty, 'keluar', '$tanggal')";
            $this->conn->query($ins2);

            $this->conn->commit();
            return true;
        } catch (Exception $e) {
            $this->conn->rollback();
            return false;
        }
    }

    // Update transaksi: kembalikan stok lama (masuk), cek stok baru, insert stok keluar baru, update transaksi
    public function update($id, $produk_id, $jumlah, $total_harga) {
        $id = (int)$id;
        $pid = (int)$produk_id;
        $qty = (int)$jumlah;
        if ($id <= 0 || $pid <= 0 || $qty <= 0) return false;

        $old = $this->getById($id);
        if (!$old) return false;

        $this->conn->begin_transaction();
        try {
            $tanggal = date('Y-m-d');

            // kembalikan stok lama dengan mencatat 'masuk' sebanyak old jumlah
            $this->conn->query("INSERT INTO stok (produk_id, jumlah, tipe, tanggal) VALUES ({$old['produk_id']}, {$old['jumlah']}, 'masuk', '$tanggal')");

            // cek stok real sekarang untuk produk target
            $stokSekarang = $this->getStokReal($pid);
            if ($stokSekarang < $qty) {
                $this->conn->rollback();
                return false;
            }

            // catat stok keluar baru
            $this->conn->query("INSERT INTO stok (produk_id, jumlah, tipe, tanggal) VALUES ($pid, $qty, 'keluar', '$tanggal')");

            // update transaksi
            $upd = "UPDATE transaksi SET produk_id = $pid, jumlah = $qty, total_harga = $total_harga WHERE id = $id";
            $this->conn->query($upd);

            $this->conn->commit();
            return true;
        } catch (Exception $e) {
            $this->conn->rollback();
            return false;
        }
    }

    public function delete($id) {
        $id = (int)$id;
        $old = $this->getById($id);
        if (!$old) return false;

        $this->conn->begin_transaction();
        try {
            // kembalikan stok (masuk)
            $tanggal = date('Y-m-d');
            $this->conn->query("INSERT INTO stok (produk_id, jumlah, tipe, tanggal) VALUES ({$old['produk_id']}, {$old['jumlah']}, 'masuk', '$tanggal')");

            // hapus transaksi
            $this->conn->query("DELETE FROM transaksi WHERE id = $id");

            $this->conn->commit();
            return true;
        } catch (Exception $e) {
            $this->conn->rollback();
            return false;
        }
    }
}
