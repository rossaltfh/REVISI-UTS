<?php 
$produkData = null;
if ($stok) {
    $produkData = $this->produkModel->getById($stok['produk_id']);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Stok</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light p-4">

<div class="container col-md-5">
    <div class="card shadow-sm">

        <div class="card-header bg-warning">
            Edit Transaksi Stok
        </div>

        <div class="card-body">

            <?php if (!$stok): ?>
                <div class="alert alert-danger">Data stok tidak ditemukan.</div>
                <a href="index.php?c=stok" class="btn btn-secondary">Kembali</a>
                </div></div></div></body></html>
                <?php exit; ?>
            <?php endif; ?>

            <form action="index.php?c=stok&m=update" method="POST">

                <input type="hidden" name="id" value="<?= $stok['id'] ?>">

                <div class="mb-3">
                    <label>Produk:</label>
                    <input class="form-control" value="<?= $produkData['nama'] ?>" disabled>
                </div>

                <div class="mb-3">
                    <label>Jumlah</label>
                    <input type="number" name="jumlah" value="<?= $stok['jumlah'] ?>" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Tipe</label>
                    <select name="tipe" class="form-control">
                        <option value="masuk"  <?= $stok['tipe']=='masuk'?'selected':'' ?>>Stok Masuk</option>
                        <option value="keluar" <?= $stok['tipe']=='keluar'?'selected':'' ?>>Stok Keluar</option>
                    </select>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="index.php?c=stok" class="btn btn-secondary">Kembali</a>
                    <button class="btn btn-warning" type="submit">Update</button>
                </div>

            </form>

        </div>
    </div>
</div>

</body>
</html>
