<!DOCTYPE html>
<html>
<head>
    <title>Tambah Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-4">

    <h3><i class="bi bi-plus-lg"></i> Tambah Produk</h3>

    <div class="card shadow-sm">
        <div class="card-body">

            <form action="index.php?c=produk&m=store" method="POST">

                <div class="mb-3">
                    <label>Nama Produk</label>
                    <input type="text" name="nama" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Harga</label>
                    <input type="number" name="harga" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Stok</label>
                    <input type="number" name="stok" class="form-control" value="0">
                </div>

                <div class="mb-3">
                    <label>Kategori</label>
                    <select name="kategori_id" class="form-control">
                        <?php while($k = $kategori->fetch_assoc()): ?>
                        <option value="<?= $k['kategori_id'] ?>">
                            <?= $k['nama_kategori'] ?>
                        </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <button class="btn btn-primary">Simpan</button>
                <a href="index.php?c=produk" class="btn btn-secondary">Kembali</a>

            </form>

        </div>
    </div>
</div>

</body>
</html>
