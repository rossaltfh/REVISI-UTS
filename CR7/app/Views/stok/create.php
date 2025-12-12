<!DOCTYPE html>
<html>
<head>
    <title>Tambah Stok</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
<div class="container mt-4">

    <h3>Tambah Stok</h3>

    <form action="index.php?c=stok&m=store" method="POST">
        
        <div class="mb-3">
            <label class="form-label">Pilih Produk</label>
            <select name="produk_id" class="form-control" required>
                <option value="">-- Pilih Produk --</option>
                <?php while ($row = $produk->fetch_assoc()): ?>
                    <option value="<?= $row['id'] ?>">
                        <?= $row['nama'] ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Jumlah</label>
            <input type="number" name="jumlah" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Tipe</label>
            <select name="tipe" class="form-control" required>
                <option value="masuk">Masuk</option>
                <option value="keluar">Keluar</option>
            </select>
        </div>

        <button class="btn btn-primary">Simpan</button>
        <a href="index.php?c=stok" class="btn btn-secondary">Kembali</a>

    </form>

</div>
</body>
</html>
