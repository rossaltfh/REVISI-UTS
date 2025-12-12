<?php if(!isset($_SESSION)) session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8" />
    <title>Dashboard Penjualan</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">

    <!-- Bootstrap & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body { background: #f3f4f7; }
        .header-elegant {
            background: linear-gradient(135deg, #4c6ef5, #b197fc);
            padding: 22px;
            border-radius: 14px;
            color: white;
            box-shadow: 0 6px 18px rgba(0,0,0,0.12);
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .stat-card {
            border-radius: 12px;
            backdrop-filter: blur(6px);
            background: rgba(255,255,255,0.85);
            box-shadow: 0 6px 15px rgba(0,0,0,0.06);
            padding: 16px;
        }
        .stat-icon { width: 68px; }
        table { border-radius: 10px; overflow: hidden; }
    </style>
</head>
<body class="p-4">

<?php
// include navbar jika ada
if (file_exists(__DIR__ . '/../partials/navbar.php')) {
    require_once __DIR__ . '/../partials/navbar.php';
}
?>

<div class="container">

    <!-- Header -->
    <div class="header-elegant mb-4">
        <img src="https://cdn-icons-png.flaticon.com/512/993/993681.png" width="56" alt="icon">
        <div>
            <h3 class="fw-bold mb-0">Dashboard Penjualan</h3>
            <small class="text-white-50">Ringkasan penjualan & laporan bulanan</small>
        </div>
    </div>

    <!-- Stat cards -->
    <div class="row mb-4 g-4">
        <div class="col-md-4">
            <div class="stat-card d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-secondary">Total Transaksi</small>
                    <h3 class="fw-bold mb-0"><?= isset($totalTransaksi) ? (int)$totalTransaksi : 0 ?></h3>
                </div>
                <img src="https://cdn-icons-png.flaticon.com/512/6470/6470993.png" class="stat-icon" alt="">
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-secondary">Total Penjualan</small>
                    <h3 class="fw-bold mb-0">Rp <?= isset($totalPenjualan) ? number_format($totalPenjualan) : '0' ?></h3>
                </div>
                <img src="https://cdn-icons-png.flaticon.com/512/891/891462.png" class="stat-icon" alt="">
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-secondary">Jenis Produk Terjual</small>
                    <h3 class="fw-bold mb-0"><?= isset($totalProduk) ? (int)$totalProduk : 0 ?></h3>
                </div>
                <img src="https://cdn-icons-png.flaticon.com/512/1040/1040230.png" class="stat-icon" alt="">
            </div>
        </div>
    </div>

    <!-- Grafik Penjualan Bulanan -->
    <div class="card shadow-sm border-0 rounded-4 mb-4">
        <div class="card-header bg-primary text-white fw-bold">
            Grafik Penjualan Bulanan
        </div>
        <div class="card-body">
            <canvas id="chartBulanan" height="120"></canvas>
        </div>
    </div>

    <!-- Transaksi per Produk -->
    <h5 class="fw-bold mb-2">📦 Transaksi per Produk</h5>
    <div class="card shadow-sm border-0 rounded-4 mb-4">
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Produk</th>
                        <th>Jumlah Transaksi</th>
                        <th>Total Penjualan (Rp)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (isset($perProduk) && $perProduk && $perProduk->num_rows > 0):
                        $no = 1;
                        while ($row = $perProduk->fetch_assoc()):
                            // jemput nama produk dari beberapa kemungkinan nama kolom
                            $produkNama = $row['nama'] ?? $row['nama_produk'] ?? '';
                            $jumlahTransaksi = $row['jumlah'] ?? $row['jumlah_transaksi'] ?? 0;
                            $totalPenj = $row['total'] ?? $row['total_penjualan'] ?? $row['total_harga'] ?? 0;
                    ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($produkNama) ?></td>
                        <td><?= (int)$jumlahTransaksi ?></td>
                        <td>Rp <?= number_format((int)$totalPenj) ?></td>
                    </tr>
                    <?php endwhile;
                    else: ?>
                    <tr><td colspan="4" class="text-center">Tidak ada data.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Transaksi Terbaru -->
    <h5 class="fw-bold mb-2">🧾 Transaksi Terbaru</h5>
    <div class="card shadow-sm border-0 rounded-4 mb-4">
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Produk</th>
                        <th>Qty</th>
                        <th>Total (Rp)</th>
                        <th>Status Stok</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (isset($terbaru) && $terbaru && $terbaru->num_rows > 0):
                        while ($row = $terbaru->fetch_assoc()):
                            $produkNama = $row['nama'] ?? $row['nama_produk'] ?? '';
                            $jumlah = $row['jumlah'] ?? 0;
                            $totalH = $row['total_harga'] ?? $row['total'] ?? 0;
                    ?>
                    <tr>
                        <td><?= htmlspecialchars($row['id']) ?></td>
                        <td><?= htmlspecialchars($produkNama) ?></td>
                        <td><?= (int)$jumlah ?></td>
                        <td>Rp <?= number_format((int)$totalH) ?></td>
                        <td>
                            <!-- contoh logika status stok: kalau stok tersedia tampil 'Cukup' -->
                            <span class="badge bg-success">Cukup</span>
                        </td>
                    </tr>
                    <?php endwhile;
                    else: ?>
                    <tr><td colspan="5" class="text-center">Belum ada transaksi.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div> <!-- /container -->

<script>
// Data untuk grafik: ambil dari variabel yang dikirim controller (jika ada),
// bila controller tidak mengirim, fallback ke array kosong.
const labels = <?= json_encode($bulanChart ?? []) ?>;
const dataValues = <?= json_encode($totalChart ?? []) ?>;

// Konversi angka supaya Chart.js menerima number
for (let i = 0; i < dataValues.length; i++) dataValues[i] = Number(dataValues[i]);

const ctx = document.getElementById('chartBulanan').getContext('2d');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: labels,
        datasets: [{
            label: 'Total Penjualan (Rp)',
            data: dataValues,
            borderWidth: 3,
            fill: true,
            backgroundColor: 'rgba(76,110,245,0.18)',
            borderColor: '#4c6ef5',
            tension: 0.3,
            pointRadius: 3
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: true },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        let val = context.parsed.y || 0;
                        return 'Rp ' + val.toLocaleString();
                    }
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(val) { return 'Rp ' + Number(val).toLocaleString(); }
                }
            }
        }
    }
});
</script>

</body>
</html>
