<?php
require_once "../app/Models/Produk.php";
require_once "../app/Models/Kategori.php";

class ProdukController {

    private $conn;
    private $produkModel;
    private $kategoriModel;

    public function __construct($conn) {
        $this->conn = $conn;
        $this->produkModel = new Produk($this->conn);
        $this->kategoriModel = new Kategori($this->conn);
    }

    public function index() {
        $produk = $this->produkModel->getAll();
        require "../app/Views/produk/index.php";
    }

    public function create() {
        $kategori = $this->kategoriModel->getAll();
        require "../app/Views/produk/create.php";
    }

    public function store() {
        $nama = $_POST['nama'];
        $harga = $_POST['harga'];
        $stok = $_POST['stok'];
        $kategori_id = $_POST['kategori_id'];

        $this->produkModel->insert($nama, $harga, $stok, $kategori_id);

        header("Location: index.php?c=produk");
        exit;
    }

    public function edit() {
        $id = $_GET['id'];
        $produk = $this->produkModel->getById($id);
        $kategori = $this->kategoriModel->getAll();

        require "../app/Views/produk/edit.php";
    }

    public function update() {
        $id = $_POST['id'];
        $nama = $_POST['nama'];
        $harga = $_POST['harga'];
        $stok = $_POST['stok'];
        $kategori_id = $_POST['kategori_id'];

        $this->produkModel->update($id, $nama, $harga, $stok, $kategori_id);

        header("Location: index.php?c=produk");
        exit;
    }

    public function delete() {
        $id = $_GET['id'];
        $this->produkModel->delete($id);
        header("Location: index.php?c=produk");
        exit;
    }
}
