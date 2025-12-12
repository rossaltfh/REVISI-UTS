<?php if(!isset($_SESSION)) session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Transaksi Penjualan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background-color: #eef1ff;
            padding: 20px;
        }

        h3 {
            color: #3f3d56;
            font-weight: 600;
        }

        .wrapper-box {
            background: #ffffff;
            padding: 25px;
            border-radius: 10px;
            border: 1px solid #dadcf4;
        }

        .btn-primary {
            background-color: #5667c8;
            border-color: #5667c8;
        }

        .btn-primary:hover {
            background-color: #4453b3;
        }

        .btn-secondary {
            background-color: #7e77d7;
            border-color: #7e77d7;
        }

        .btn-secondary:hover {
            background-color: #6a63c7;
        }

        thead {
            background-color: #5667c8;
            color: white;
        }

        table {
            border: 1px solid #cfd2f3;
        }

        tbody tr:hover {
            background-color: #f1f3ff;
        }

        .badge-success {
            background-color: #4caf50 !important;
        }

        .badge-danger {
            background-color: #e53935 !important;
        }
    </style>
</head>
<body>

<?php require_once "../app/Views/partials/navbar.php"; ?>

<div class="container wrapper-box">

    <h3 class="mb-4">Transaksi Penjualan</h3>

    <div class="mb-3 d-flex gap-2">
        <a href="index.php?c=transaksi&m=create" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Tambah Transaksi
        </a>
        <a href="index.php?c=dashboard&m=index" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <form method="GET" class="mb-3 d-flex align-items-center gap-2">
        <input type="hidden" name="c" value="transaksi">
        <select name="produk" class="form-select w-auto">
            <option value="">-- Semua Produk --</option>

            <?php
            $produk->data_seek(0);
            while ($p = $produk->fetch_assoc()):
                $selected = ($p['id'] == ($_GET['produk'] ?? '')) ? 'selected' : '';
            ?>
                <option value="<?= $p['id'] ?>" <?= $selected ?>>
                    <?= htmlspecialchars($p['nama']) ?>
                </option>
            <?php endwhile; ?>
        </select>

        <button class="btn btn-secondary">Filter</button>
    </form>

    <table class="table table-bordered table-hover">
        <thead class="text-center">
            <tr>
                <th>ID</th>
                <th>Produk</th>
                <th>Qty</th>
                <th>Harga</th>
                <th>Total</th>
                <th>Status Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
        <?php while ($row = $data->fetch_assoc()): ?>
            <tr>
                <!-- ID -->
                <td class="text-center"><?= $row['id'] ?></td>

                <!-- Nama Produk -->
                <td><?= htmlspecialchars($row['nama']) ?></td>

                <!-- Qty -->
                <td class="text-center"><?= $row['jumlah'] ?></td>

                <!-- Harga -->
                <td>Rp <?= number_format($row['harga']) ?></td>

                <!-- Total Harga -->
                <td><b>Rp <?= number_format($row['total_harga']) ?></b></td>

                <!-- Status Stok -->
                <td class="text-center">
                    <?php if ($row['jumlah'] <= $row['jumlah_stok']): ?>
                        <span class="badge bg-success">Cukup</span>
                    <?php else: ?>
                        <span class="badge bg-danger">Kurang</span>
                    <?php endif; ?>
                </td>

                <!-- Tombol Aksi -->
                <td class="text-center">
                    <a href="index.php?c=transaksi&m=edit&id=<?= $row['id'] ?>" 
                       class="btn btn-warning btn-sm">
                        <i class="bi bi-pencil"></i>
                    </a>

                    <a href="index.php?c=transaksi&m=delete&id=<?= $row['id'] ?>"
                       onclick="return confirm('Hapus transaksi ini?')"
                       class="btn btn-danger btn-sm">
                        <i class="bi bi-trash"></i>
                    </a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>

    </table>

</div>

</body>
</html>
