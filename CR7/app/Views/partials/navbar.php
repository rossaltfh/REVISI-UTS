<?php if(!isset($_SESSION)) session_start(); ?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="index.php?c=dashboard&m=index">
            <i class="bi bi-shop"></i> KonterCR7
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">

            <ul class="navbar-nav me-auto">

                <li class="nav-item">
                    <a class="nav-link" href="index.php?c=dashboard&m=index">Dashboard</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="index.php?c=produk&m=index">Produk</a>
                </li>

                <!-- 🔥 MENU KATEGORI BARU -->
                <li class="nav-item">
                    <a class="nav-link" href="index.php?c=kategori&m=index">
                        Kategori
                    </a>
                </li>
                <!-- 🔥 END MENU KATEGORI -->

                <li class="nav-item">
                    <a class="nav-link" href="index.php?c=stok&m=index">Stok</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="index.php?c=transaksi&m=index">Transaksi</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="index.php?c=laporan&m=index">Laporan</a>
                </li>

            </ul>

            <ul class="navbar-nav">
                <?php if(isset($_SESSION['user'])): ?>
                <li class="nav-item">
                    <span class="navbar-text me-3">
                        <i class="bi bi-person-circle"></i> <?= htmlspecialchars($_SESSION['user']) ?>
                    </span>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-danger" href="index.php?c=auth&m=logout">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </a>
                </li>
                <?php else: ?>
                <li class="nav-item">
                    <a class="nav-link" href="index.php?c=auth&m=index">Login</a>
                </li>
                <?php endif; ?>
            </ul>

        </div>
    </div>
</nav>
