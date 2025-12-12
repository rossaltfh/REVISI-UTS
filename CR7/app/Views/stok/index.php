<!DOCTYPE html>
<html>
<head>
    <title>Manajemen Stok</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light p-3">

<div class="container">

    <div class="d-flex justify-content-between mb-3">
        <h3>Manajemen Stok</h3>
        <div>
            <a href="index.php?c=stok&m=create" class="btn btn-primary">+ Tambah Stok</a>
            <a href="index.php?c=dashboard" class="btn btn-secondary">← Kembali</a>
        </div>
    </div>

    <!-- TABEL SISA STOK -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-success text-white">
            Sisa Stok Produk
        </div>

        <div class="card-body p-0">
            <table class="table table-bordered table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Produk</th>
                        <th>Total Masuk</th>
                        <th>Total Keluar</th>
                        <th>Sisa Stok</th>
                    </tr>
                </thead>

                <tbody>
                    <?php while($row = $sisa->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= $row['nama'] ?></td>
                            <td><?= $row['total_masuk'] ?></td>
                            <td><?= $row['total_keluar'] ?></td>
                            <td><b><?= $row['sisa_stok'] ?></b></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>

            </table>
        </div>
    </div>

    <!-- TABEL RIWAYAT TRANSAKSI -->
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            Daftar Transaksi Stok
        </div>

        <div class="card-body p-0">
            <table class="table table-bordered table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Produk</th>
                        <th>Jumlah</th>
                        <th>Tipe</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php while($row = $stok->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= $row['nama'] ?></td>
                            <td><?= $row['jumlah'] ?></td>
                            <td><?= ucfirst($row['tipe']) ?></td>
                            <td><?= $row['tanggal'] ?></td>

                            <td>
                                <a href="index.php?c=stok&m=edit&id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                                <a onclick="return confirm('Hapus?')" href="index.php?c=stok&m=delete&id=<?= $row['id'] ?>" class="btn btn-danger btn-sm">Hapus</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>

            </table>
        </div>
    </div>

</div>

</body>
</html>
