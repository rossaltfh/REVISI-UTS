<?php
require_once "../app/Models/Kategori.php";

class KategoriController {

    private $conn;
    private $model;

    public function __construct($conn) {
        $this->conn = $conn;
        $this->model = new Kategori($this->conn);
    }

    public function index() {
        $kategori = $this->model->getAll();
        require "../app/Views/kategori/index.php";
    }

    public function create() {
        require "../app/Views/kategori/create.php";
    }

    public function store() {
        $nama = $_POST['nama_kategori'];
        $this->model->insert($nama);
        header("Location: index.php?c=kategori");
        exit;
    }

    public function edit() {
        $id = $_GET['id'];
        $kategori = $this->model->getById($id);
        require "../app/Views/kategori/edit.php";
    }

    public function update() {
        $id   = $_POST['id'];
        $nama = $_POST['nama_kategori'];
        $this->model->update($id, $nama);
        header("Location: index.php?c=kategori");
        exit;
    }

    public function delete() {
        $id = $_GET['id'];
        $this->model->delete($id);
        header("Location: index.php?c=kategori");
        exit;
    }
}
