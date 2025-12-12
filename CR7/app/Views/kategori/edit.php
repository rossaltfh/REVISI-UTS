<!DOCTYPE html>
<html>
<head>
    <title>Edit Kategori</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-4">

    <h3><i class="bi bi-pencil"></i> Edit Kategori</h3>

    <div class="card shadow-sm">
        <div class="card-body">

            <form action="index.php?c=kategori&m=update" method="POST">
                <input type="hidden" name="id" value="<?= $kategori['kategori_id'] ?>">

                <div class="mb-3">
                    <label>Nama Kategori</label>
                    <input type="text" name="nama_kategori" value="<?= $kategori['nama_kategori'] ?>" class="form-control" required>
                </div>

                <button class="btn btn-warning">Update</button>
                <a href="index.php?c=kategori" class="btn btn-secondary">Kembali</a>

            </form>

        </div>
    </div>

</div>

</body>
</html>
