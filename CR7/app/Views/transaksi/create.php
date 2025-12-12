<?php if(!isset($_SESSION)) session_start(); ?> 
<!-- Cek apakah session sudah dimulai, jika belum maka session_start() -->

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Transaksi</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icon Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body class="p-4">

<?php 
// Memanggil file navbar
require_once "../app/Views/partials/navbar.php"; 
?>

<div class="container">
    <h3 class="mb-3">Tambah Transaksi</h3>

    <!-- 
        Form input transaksi baru
        Mengirim data ke controller: TransaksiController@store
    -->
    <form action="index.php?c=transaksi&m=store" method="POST">

        <!-- Dropdown daftar produk -->
        <div class="mb-3">
            <label>Produk</label>
            <select name="id_produk" class="form-select" required>
                <option value="">-- Pilih Produk --</option>

                <!-- 
                    Loop produk dari database 
                    Setiap baris menampilkan nama produk + harga
                -->
                <?php while($p = $produk->fetch_assoc()): ?>
                    <option value="<?= $p['id'] ?>">
                        <!-- htmlspecialchars → menghindari karakter HTML -->
                        <?= htmlspecialchars($p['nama']) ?> 
                        (Rp <?= number_format($p['harga']) ?>)
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <!-- Input Qty -->
        <div class="mb-3">
            <label>Qty</label>
            <!-- Default qty = 1 -->
            <input type="number" name="qty" class="form-control" min="1" value="1" required>
        </div>

        <!-- Input harga per produk (readonly agar user tidak mengubah manual) -->
        <div class="mb-3">
            <label>Harga</label>
            <input type="number" name="harga" class="form-control" value="" readonly>
            <small class="text-muted">Harga akan otomatis berdasarkan produk yang dipilih</small>
        </div>

        <!-- Tombol aksi -->
        <div class="mt-3 d-flex gap-2">
            <button type="submit" class="btn btn-success">
                <i class="bi bi-check-lg"></i> Simpan
            </button>

            <a href="index.php?c=transaksi&m=index" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>

    </form>
</div>

<!-- 
    SCRIPT: Mengambil harga otomatis dari teks option
    Tidak mengubah struktur form sama sekali.
-->
<script>
document.querySelector("select[name='id_produk']").addEventListener("change", function() {
    let opsi = this.options[this.selectedIndex];
    let teks = opsi.textContent;

    // Ambil angka setelah tulisan "Rp"
    let match = teks.match(/Rp\s*([\d\.,]+)/);

    if (match) {
        // Hilangkan titik/koma → jadi angka murni (15000)
        let harga = match[1].replace(/[.,]/g, "");

        // Taruh ke input harga
        document.querySelector("input[name='harga']").value = harga;
    }
});
</script>

</body>
</html>
