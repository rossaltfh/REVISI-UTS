<?php
require_once "../app/Models/Transaksi.php";
require_once "../app/Models/Produk.php";

class TransaksiController {
    private $model;
    private $productModel;
    private $db;

    public function __construct($db) {
        $this->db = $db;
        $this->model = new Transaksi($db);
        $this->productModel = new Produk($db);
    }

    public function index() {
        $produkFilter = $_GET['produk'] ?? '';
        $data = $this->model->getAll($produkFilter);
        $produk = $this->productModel->getAll();
        require_once "../app/Views/transaksi/index.php";
    }

    public function create() {
        $produk = $this->productModel->getAll();
        require_once "../app/Views/transaksi/create.php";
    }

    // ================================
    // STORE TRANSAKSI + STOK KELUAR
    // ================================
    public function store() {
        $produk_id = $_POST['produk_id'] ?? $_POST['id_produk'] ?? null;
        $qty = $_POST['qty'] ?? $_POST['jumlah'] ?? null;
        $qty = (int)$qty;

        if (!$produk_id || !$qty) {
            echo "<script>alert('Input tidak lengkap');history.back();</script>";
            return;
        }

        $harga = $this->productModel->getHargaById($produk_id);
        $total = $qty * $harga;

        // simpan transaksi
        $ok = $this->model->insert($produk_id, $qty, $total);
        if (!$ok) {
            echo "<script>alert('Stok tidak cukup');history.back();</script>";
            return;
        }

        // ======= INSERT STOK KELUAR ======
        $this->db->query("
            INSERT INTO stok (produk_id, jumlah, tipe, tanggal)
            VALUES ($produk_id, $qty, 'keluar', NOW())
        ");

        header("Location: index.php?c=transaksi");
    }

    public function edit() {
        $id = $_GET['id'] ?? null;
        if (!$id) { header("Location: index.php?c=transaksi"); exit; }

        $transaksi = $this->model->getById($id);
        if (!$transaksi) { header("Location: index.php?c=transaksi"); exit; }

        $produk = $this->productModel->getAll();
        $harga_produk = $this->productModel->getHargaById($transaksi['produk_id']);
        require_once "../app/Views/transaksi/edit.php";
    }

    // ================================
    // UPDATE TRANSAKSI + UPDATE STOK KELUAR
    // ================================
    public function update() {
        $id = $_GET['id'] ?? null;
        if (!$id) { header("Location: index.php?c=transaksi"); exit; }

        $produk_id = $_POST['produk_id'] ?? $_POST['id_produk'] ?? null;
        $qty = $_POST['qty'] ?? $_POST['jumlah'] ?? null;
        $qty = (int)$qty;

        if (!$produk_id || !$qty) {
            echo "<script>alert('Input tidak lengkap');history.back();</script>";
            return;
        }

        $harga = $this->productModel->getHargaById($produk_id);
        $total = $qty * $harga;

        // Ambil qty lama
        $lama = $this->model->getById($id);
        $qty_lama = (int)$lama['jumlah'];

        // Update transaksi
        $ok = $this->model->update($id, $produk_id, $qty, $total);
        if (!$ok) {
            echo "<script>alert('Stok tidak cukup');history.back();</script>";
            return;
        }

        // ========== UPDATE STOK KELUAR ===============
        $selisih = $qty - $qty_lama;

        if ($selisih != 0) {
            if ($selisih > 0) {
                // tambah stok keluar
                $this->db->query("
                    INSERT INTO stok (produk_id, jumlah, tipe, tanggal)
                    VALUES ($produk_id, $selisih, 'keluar', NOW())
                ");
            } else {
                // kurangi stok keluar (selisih negatif)
                $selisih = abs($selisih);
                $this->db->query("
                    INSERT INTO stok (produk_id, jumlah, tipe, tanggal)
                    VALUES ($produk_id, $selisih, 'masuk', NOW())
                ");
            }
        }

        header("Location: index.php?c=transaksi");
    }

    // ================================
    // DELETE TRANSAKSI + HAPUS STOK KELUAR
    // ================================
    public function delete() {
        $id = $_GET['id'] ?? null;
        if ($id) {

            // ambil data transaksi
            $t = $this->model->getById($id);
            $produk_id = $t['produk_id'];
            $qty = $t['jumlah'];

            // hapus transaksi
            $this->model->delete($id);

            // balikin stok
            $this->db->query("
                INSERT INTO stok (produk_id, jumlah, tipe, tanggal)
                VALUES ($produk_id, $qty, 'masuk', NOW())
            ");
        }

        header("Location: index.php?c=transaksi");
    }
}
