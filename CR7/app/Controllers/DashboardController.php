<?php
require_once "../app/Models/Laporan.php";

class DashboardController {
    private $model;

    public function __construct($db) {
        $this->model = new Laporan($db);
    }

    public function index() {

        // ====== DATA STATISTIK DASHBOARD ======
        $totalTransaksi = $this->model->totalTransaksi();
        $totalPenjualan = $this->model->totalPenjualan();
        $perProduk      = $this->model->transaksiPerProduk();
        $terbaru        = $this->model->transaksiTerbaru();

        // Total produk yang terjual (jumlah jenis)
        $totalProduk    = $perProduk->num_rows;

        // TAMBAHAN: total kategori
        $totalKategori  = $this->model->totalKategori();

        // ====== DATA GRAFIK PENJUALAN ======
        $result = $this->model->penjualanBulanan();

        $bulanChart = [];
        $totalChart = [];

        while ($row = $result->fetch_assoc()) {
            $bulan = date("M Y", strtotime($row['bulan'] . "-01"));
            $bulanChart[] = $bulan;
            $totalChart[] = (int)$row['total'];
        }

        // Kirim ke view
        require_once "../app/Views/dashboard/index.php";
    }
}
