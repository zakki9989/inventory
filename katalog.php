<?php
// Tidak perlu session_start() untuk proteksi login karena ini halaman publik
require_once 'config/Database.php';
require_once 'classes/Barang.php';

$database = new Database();
$db = $database->getConnection();
$barang = new Barang($db);

// Mengambil semua data barang dari database
$stmt = $barang->readAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Stok Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .hero-section {
            background: linear-gradient(135deg, #0dcaf0 0%, #0d6efd 100%);
            color: white;
            padding: 60px 0;
            margin-bottom: 40px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .card-barang {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: none;
            border-radius: 15px;
        }
        .card-barang:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.15);
        }
        .stok-badge {
            font-size: 1.1rem;
            padding: 8px 15px;
            border-radius: 10px;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="katalog.php">📦 Info Logistik</a>
            <div class="ms-auto">
                <a href="index.php" class="btn btn-outline-light btn-sm">Kembali ke Beranda</a>
            </div>
        </div>
    </nav>

    <div class="hero-section text-center">
        <div class="container">
            <h1 class="display-5 fw-bold">Ketersediaan Stok Barang</h1>
            <p class="lead mt-2">Cek ketersediaan perlengkapan dan logistik secara real-time di sini.</p>
        </div>
    </div>

    <div class="container mb-5">
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            
            <?php 
            // Cek apakah ada barang di database
            if ($stmt->rowCount() == 0): 
            ?>
                <div class="col-12 text-center mt-5">
                    <h4 class="text-muted">Belum ada data barang yang tersedia.</h4>
                </div>
            <?php 
            endif; 
            
            // Looping data barang
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) : 
                // Menentukan warna badge berdasarkan jumlah stok
                $stok = $row['stok'];
                if ($stok > 10) {
                    $badge_class = "bg-success";
                    $status_text = "Tersedia";
                } elseif ($stok > 0 && $stok <= 10) {
                    $badge_class = "bg-warning text-dark";
                    $status_text = "Stok Menipis";
                } else {
                    $badge_class = "bg-danger";
                    $status_text = "Habis";
                }
            ?>
            
                <div class="col">
                    <div class="card card-barang h-100 shadow-sm">
                        <div class="card-body text-center mt-3">
                            <h5 class="card-title fw-bold text-dark mb-1"><?= htmlspecialchars($row['nama_barang']); ?></h5>
                            <span class="badge bg-secondary mb-3"><?= htmlspecialchars($row['kode_barang']); ?></span>
                            
                            <p class="card-text text-muted small px-2" style="min-height: 40px;">
                                <?= htmlspecialchars($row['deskripsi']) ?: 'Tidak ada deskripsi.'; ?>
                            </p>
                        </div>
                        <div class="card-footer bg-white border-0 text-center pb-4">
                            <div class="d-flex flex-column align-items-center">
                                <span class="text-muted small mb-1">Status Stok: <?= $status_text; ?></span>
                                <span class="badge <?= $badge_class; ?> stok-badge shadow-sm">
                                    Total: <?= $stok; ?> unit
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

            <?php endwhile; ?>

        </div>
    </div>

    <footer class="text-center py-4 text-muted bg-light border-top">
        <small>&copy; <?= date('Y'); ?> Sistem Informasi Inventaris Logistik.</small>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>