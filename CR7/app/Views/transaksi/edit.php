<?php if(!isset($_SESSION)) session_start(); ?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Transaksi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body class="p-4">

<?php require_once "../app/Views/partials/navbar.php"; ?>

<div class="container">
    <h3 class="mb-3">Edit Transaksi</h3>

    <form action="index.php?c=transaksi&m=update&id=<?= $transaksi['id'] ?>" method="POST">

        <!-- Pilihan produk -->
        <div class="mb-3">
            <label>Produk</label>
            <select name="id_produk" class="form-select" required>
                <?php while($p = $produk->fetch_assoc()): ?>
                    <option 
                        value="<?= $p['id'] ?>" 
                        <?= ($p['id'] == $transaksi['produk_id']) ? 'selected' : '' ?>
                    >
                        <?= htmlspecialchars($p['nama']) ?> (Rp <?= number_format($p['harga']) ?>)
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <!-- Qty -->
        <div class="mb-3">
            <label>Qty</label>
            <input 
                type="number" 
                name="qty" 
                class="form-control" 
                min="1" 
                value="<?= $transaksi['jumlah'] ?>"
                required
            >
        </div>

        <!-- Harga satuan -->
        <div class="mb-3">
            <label>Harga Produk</label>
            <input 
                type="number" 
                class="form-control" 
                value="<?= $harga_produk ?>" 
                readonly>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-success">
                <i class="bi bi-check-lg"></i> Update
            </button>

            <a href="index.php?c=transaksi&m=index" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>

    </form>
</div>

</body>
</html>
