<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Admin Inventaris</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Desain pembungkus utama */
        .wrapper {
            display: flex;
            width: 100%;
            align-items: stretch;
            background-color: #f4f6f9; /* Warna background abu-abu muda */
        }
        /* Area konten di sebelah kanan sidebar */
        .main-content {
            flex-grow: 1;
            padding: 30px;
            min-height: 100vh;
        }
    </style>
</head>
<body>

    <div class="wrapper">
        <?php include 'sidebar.php'; ?>

        <div class="main-content">
            
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Selamat Datang, <strong><?= htmlspecialchars($_SESSION['username']); ?></strong>!</h2>
                <span class="text-muted"><?= date('d F Y'); ?></span>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-body text-center py-5">
                            <h3 class="card-title text-primary">📦 Master Barang</h3>
                            <p class="card-text text-muted">Kelola data mentah barang (Tambah, Edit, Hapus).</p>
                            <a href="master_barang.php" class="btn btn-outline-primary">Buka Master</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-body text-center py-5">
                            <h3 class="card-title text-success">🔄 Transaksi</h3>
                            <p class="card-text text-muted">Catat barang masuk & keluar untuk update stok.</p>
                            <a href="transaksi.php" class="btn btn-outline-success">Kelola Transaksi</a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>