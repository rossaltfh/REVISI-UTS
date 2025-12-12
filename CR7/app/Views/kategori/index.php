<!DOCTYPE html>
<html>
<head>
    <title>Data Kategori</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-4">

    <h3><i class="bi bi-tags-fill"></i> Data Kategori</h3>

    <a href="index.php?c=kategori&m=create" class="btn btn-primary mb-3">
        <i class="bi bi-plus-lg"></i> Tambah Kategori
    </a>

    <table class="table table-bordered table-hover bg-white">
        <thead class="table-primary">
            <tr>
                <th>ID</th>
                <th>Nama Kategori</th>
                <th width="150">Aksi</th>
            </tr>
        </thead>

        <tbody>
            <?php while($row = $kategori->fetch_assoc()): ?>
            <tr>
                <td><?= $row['kategori_id'] ?></td>
                <td><?= $row['nama_kategori'] ?></td>
                <td>
                    <a href="index.php?c=kategori&m=edit&id=<?= $row['kategori_id'] ?>" class="btn btn-warning btn-sm">
                        Edit
                    </a>
                    <a onclick="return confirm('Hapus kategori ini?')" 
                       href="index.php?c=kategori&m=delete&id=<?= $row['kategori_id'] ?>" 
                       class="btn btn-danger btn-sm">
                       Hapus
                    </a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>

    </table>

    <a href="index.php?c=dashboard" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>

</div>

</body>
</html>
