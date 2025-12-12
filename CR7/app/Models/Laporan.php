<?php
class Laporan {
    private $db; // objek mysqli

    public function __construct($db) {
        $this->db = $db;
    }

    // TOTAL TRANSAKSI
    public function totalTransaksi() {
        $sql = "SELECT COUNT(*) AS total FROM transaksi";
        return $this->db->query($sql)->fetch_assoc()['total'];
    }

    // TOTAL PENJUALAN
    public function totalPenjualan() {
        $sql = "SELECT SUM(total_harga) AS total FROM transaksi";
        return $this->db->query($sql)->fetch_assoc()['total'] ?? 0;
    }

    // TRANSAKSI PER PRODUK
    public function transaksiPerProduk() {
        $sql = "SELECT p.nama AS nama, 
                       COUNT(t.id) AS jumlah, 
                       SUM(t.total_harga) AS total
                FROM transaksi t
                JOIN produk p ON t.produk_id = p.id
                GROUP BY t.produk_id
                ORDER BY total DESC";
        return $this->db->query($sql);
    }

    // TRANSAKSI TERBARU
    public function transaksiTerbaru($limit = 5) {
        $sql = "SELECT t.id, t.jumlah, t.total_harga, 
                       p.nama AS nama
                FROM transaksi t
                JOIN produk p ON t.produk_id = p.id
                ORDER BY t.id DESC
                LIMIT $limit";
        return $this->db->query($sql);
    }

    // LAPORAN BULANAN
    public function laporanBulanan($bulan, $tahun) {
        $sql = "SELECT 
                    COUNT(*) AS total_transaksi, 
                    SUM(total_harga) AS total_pendapatan
                FROM transaksi
                WHERE MONTH(tanggal) = $bulan 
                AND YEAR(tanggal) = $tahun";
        return $this->db->query($sql)->fetch_assoc();
    }

    // STOK BULANAN
    public function stokBulanan($bulan, $tahun) {
        $sql = "
            SELECT 
                p.id,
                p.nama,

                (SELECT COALESCE(SUM(jumlah),0)
                 FROM stok 
                 WHERE produk_id = p.id
                   AND tipe = 'masuk'
                   AND MONTH(tanggal) = $bulan
                   AND YEAR(tanggal) = $tahun
                ) AS stok_masuk,

                (SELECT COALESCE(SUM(jumlah),0)
                 FROM transaksi
                 WHERE produk_id = p.id
                   AND MONTH(tanggal) = $bulan
                   AND YEAR(tanggal) = $tahun
                ) AS stok_keluar

            FROM produk p
            ORDER BY p.nama ASC
        ";
        return $this->db->query($sql);
    }

    // PENJUALAN PER BULAN
    public function penjualanBulanan() {
        $sql = "
            SELECT 
                DATE_FORMAT(t.tanggal, '%Y-%m') AS bulan,
                SUM(t.total_harga) AS total
            FROM transaksi t
            GROUP BY DATE_FORMAT(t.tanggal, '%Y-%m')
            ORDER BY bulan ASC
        ";
        return $this->db->query($sql);
    }

    // TOTAL KATEGORI (FIX)
    public function totalKategori() {
        $sql = "SELECT COUNT(*) AS total FROM kategori";
        return $this->db->query($sql)->fetch_assoc()['total'];
    }
}
?>
