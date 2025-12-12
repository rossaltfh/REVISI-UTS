<?php
require_once "../app/Models/Stok.php";
require_once "../app/Models/Produk.php";

class StokController {

    private $model;
    private $produkModel;

    public function __construct($conn)
    {
        $this->model = new Stok($conn);
        $this->produkModel = new Produk($conn);
    }

    public function index()
    {
        $stok = $this->model->getAll();
        $sisa = $this->model->getSisaStok();

        require "../app/Views/stok/index.php";
    }

    public function edit()
    {
        if (!isset($_GET['id'])) {
            echo "ID tidak ditemukan.";
            exit;
        }

        $id = (int) $_GET['id'];
        $stok = $this->model->getById($id);

        require "../app/Views/stok/edit.php";
    }

    public function update()
    {
        $id     = $_POST['id'];
        $jumlah = $_POST['jumlah'];
        $tipe   = $_POST['tipe'];

        $this->model->update($id, $jumlah, $tipe);
        header("Location: index.php?c=stok");
    }

    public function delete()
    {
        $id = $_GET['id'];
        $this->model->delete($id);
        header("Location: index.php?c=stok");
    }
}
