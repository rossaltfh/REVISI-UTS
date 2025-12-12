<!DOCTYPE html>
<html>
<head>
    <title>Laporan Transaksi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body { background-color: #eef1ff; }
        h3 { color: #3f3d56; font-weight: 600; }
        .card-gradient {
            background: linear-gradient(135deg, #6a5acd, #7f7fee);
            color: white; border: none;
        }
        .card-gradient-green {
            background: linear-gradient(135deg, #4caf50, #6bcf72);
            color: white; border: none;
        }
        .header-purple { background-color: #6a5acd; color: white; font-weight: bold; }
        .header-purple-light { background-color: #8b86ff; color: white; font-weight: bold; }
        table { border: 1px solid #d7d9ff; }
        thead { background-color: #6a5acd; color: white; }
        .table-hover tbody tr:hover { background-color: #f0f2ff; }
        .btn-secondary { background-color: #7e77d7; border-color: #7e77d7; }
        .btn-secondary:hover { background-color: #6a63c7; }
        .btn-primary { background-color: #6a5acd; border-color: #6a5acd; }
        .btn-primary:hover { background-color: #5a4abc; }
    </style>
</head>
<body>

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Laporan Transaksi</h3>
        <a href="index.php?c=dashboard" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <!-- Filter Bulan & Tahun -->
    <div class="card shadow-sm mb-4">
        <div class="card-header header-purple-light">Filter Laporan Bulanan</div>
        <div class="card-body">
            <form method="GET" action="" class="row g-3">
                <input type="hidden" name="c" value="laporan">
                <input type="hidden" name="m" value="index">

                <div class="col-md-4">
                    <label>Bulan</label>
                    <select name="bulan" class="form-control">
                        <?php for ($i = 1; $i <= 12; $i++): ?>
                            <option value="<?= $i ?>" <?= ($bulan == $i) ? 'selected' : '' ?>>
                                <?= date('F', mktime(0, 0, 0, $i, 1)) ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>

                <div class="col-md-4">
                    <label>Tahun</label>
                    <select name="tahun" class="form-control">
                        <?php for ($t = 2023; $t <= date("Y"); $t++): ?>
                            <option value="<?= $t ?>" <?= ($tahun == $t) ? 'selected' : '' ?>><?= $t ?></option>
                        <?php endfor; ?>
                    </select>
                </div>

                <div class="col-md-4">
                    <label>&nbsp;</label>
                    <button class="btn btn-primary w-100">Tampilkan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Rekap Bulanan -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card card-gradient mb-3 shadow">
                <div class="card-body">
                    <h5 class="card-title">Transaksi Bulan Ini</h5>
                    <p class="card-text display-6"><?= $laporanBulanan['total_transaksi'] ?></p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-gradient-green mb-3 shadow">
                <div class="card-body">
                    <h5 class="card-title">Penjualan Bulan Ini</h5>
                    <p class="card-text display-6"><?= number_format($laporanBulanan['total_pendapatan'] ?? 0) ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Rekap Stok Bulanan -->
    <div class="card shadow-sm mb-4">
        <div class="card-header header-purple">Rekap Stok Bulanan</div>
        <div class="card-body p-0">
            <table class="table table-bordered table-hover mb-0">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Stok Masuk</th>
                        <th>Stok Keluar</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($s = $stokBulanan->fetch_assoc()): ?>
                        <tr>
                            <td><?= $s['nama'] ?></td>
                            <td><?= $s['stok_masuk'] ?></td>
                            <td><?= $s['stok_keluar'] ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Statistik Total Keseluruhan -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card card-gradient mb-3 shadow">
                <div class="card-body">
                    <h5 class="card-title">Total Transaksi Keseluruhan</h5>
                    <p class="card-text display-6"><?= $totalTransaksi ?></p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-gradient-green mb-3 shadow">
                <div class="card-body">
                    <h5 class="card-title">Total Penjualan Keseluruhan</h5>
                    <p class="card-text display-6">Rp <?= number_format($totalPenjualan) ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Per Produk -->
    <div class="card shadow-sm mb-4">
        <div class="card-header header-purple">Transaksi per Produk (Keseluruhan)</div>
        <div class="card-body p-0">
            <table class="table table-bordered table-hover mb-0">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Jumlah Transaksi</th>
                        <th>Total Penjualan (Rp)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $perProduk->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['nama']) ?></td>
                            <td><?= $row['jumlah'] ?></td>
                            <td>Rp <?= number_format($row['total']) ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Transaksi Terbaru -->
    <div class="card shadow-sm mb-4">
        <div class="card-header header-purple-light">Transaksi Terbaru</div>
        <div class="card-body p-0">
            <table class="table table-bordered table-hover mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Produk</th>
                        <th>Qty</th>
                        <th>Total (Rp)</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $terbaru->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= htmlspecialchars($row['nama']) ?></td>
                            <td><?= $row['jumlah'] ?? 0 ?></td>
                            <td>Rp <?= number_format($row['total_harga'] ?? 0) ?></td>
                            <td>
                                <a href="index.php?c=transaksi&m=edit&id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                                <a onclick="return confirm('Hapus transaksi ini?')" href="index.php?c=transaksi&m=delete&id=<?= $row['id'] ?>" class="btn btn-danger btn-sm">
                                    <i class="bi bi-trash"></i> Hapus
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
