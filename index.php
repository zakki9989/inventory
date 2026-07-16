<?php
session_start();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Inventaris - Landing Page</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        body {
            background-color: #f8f9fa;
        }
        .hero-section {
            padding: 100px 20px;
            background: linear-gradient(135deg, #0d6efd 0%, #0dcaf0 100%);
            color: white;
            border-radius: 0 0 50px 50px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .fitur-box {
            padding: 30px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            margin-bottom: 20px;
            transition: transform 0.3s ease;
        }
        .fitur-box:hover {
            transform: translateY(-5px);
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php"><strong>Inventory Web Admin</strong></a>
        </div>
    </nav>

    <div class="hero-section text-center">
        <div class="container">
            <h1 class="display-4 fw-bold">Kelola Barang Jadi Lebih Mudah</h1>
            <p class="lead mt-3 mb-5">Sistem informasi manajemen inventaris untuk mencatat barang masuk, barang keluar, dan memantau stok secara real-time.</p>
            
            <?php if(isset($_SESSION['user_id'])): ?>
                <a href="dashboard.php" class="btn btn-light btn-lg px-4 me-2 shadow">Masuk ke Dashboard</a>
                <a href="logout.php" class="btn btn-outline-light btn-lg px-4">Logout</a>
            <?php else: ?>
                <a href="login.php" class="btn btn-light btn-lg px-5 me-2 shadow text-primary fw-bold">Login Admin</a>
                <a href="katalog.php" class="btn btn-warning btn-lg px-4 shadow-sm fw-bold">Lihat Stok Barang</a>
                <a href="register.php" class="btn btn-outline-light btn-lg px-5">Register</a>
            <?php endif; ?>
        </div>
    </div>

    <div class="container mt-5">
        <div class="row text-center">
            <div class="col-md-4">
                <div class="fitur-box">
                    <h3 class="text-primary">📦 Master Barang</h3>
                    <p class="text-muted mt-3">Kelola data seluruh barang yang ada di gudang dengan mudah. Tambah, ubah, dan hapus data master hanya dalam beberapa klik.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="fitur-box">
                    <h3 class="text-success">📥 Barang Masuk</h3>
                    <p class="text-muted mt-3">Catat setiap penambahan stok dari *supplier*. Stok pada master barang akan otomatis bertambah saat transaksi disimpan.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="fitur-box">
                    <h3 class="text-danger">📤 Barang Keluar</h3>
                    <p class="text-muted mt-3">Monitoring pengeluaran barang secara akurat. Sistem akan otomatis mengurangi stok dan mencegah transaksi jika stok tidak mencukupi.</p>
                </div>
            </div>
        </div>
    </div>

    <footer class="text-center mt-5 mb-3 text-muted">
        <small>&copy; <?= date('Y'); ?> Sistem Inventaris Web Admin. All rights reserved.</small>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>