<?php
session_start();

// PROTEKSI: Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once 'config/Database.php';
require_once 'classes/Barang.php';

$database = new Database();
$db = $database->getConnection();
$barang = new Barang($db);

// Ambil semua data barang
$stmt = $barang->readAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard User - Stok Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Gaya Tata Letak Sidebar dan Konten */
        .wrapper {
            display: flex;
            width: 100%;
            align-items: stretch;
            background-color: #f4f6f9;
        }
        .main-content {
            flex-grow: 1;
            padding: 30px;
            min-height: 100vh;
        }
        /* Desain Kartu Barang */
        .card-barang { 
            border-radius: 15px; 
            border: none; 
            transition: transform 0.3s ease, box-shadow 0.3s ease; 
        }
        .card-barang:hover { 
            transform: translateY(-5px); 
            box-shadow: 0 10px 20px rgba(0,0,0,0.15); 
        }
    </style>
</head>
<body>

    <div class="wrapper">
        <?php include 'sidebar_user.php'; ?>

        <div class="main-content">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-bold mb-0">Katalog Ketersediaan Barang</h2>
                    <span class="text-muted">Cek stok perlengkapan secara real-time</span>
                </div>
                <span class="text-muted fw-semibold"><?= date('d F Y'); ?></span>
            </div>
            <hr class="mb-4">

            <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-4">
                
                <?php if ($stmt->rowCount() == 0): ?>
                    <div class="col-12 text-center mt-5">
                        <h5 class="text-muted">Belum ada barang yang tersedia di gudang.</h5>
                    </div>
                <?php endif; ?>
                
                <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) : 
                    // Logika warna badge status
                    $stok = $row['stok'];
                    if ($stok > 10) { 
                        $badge = "bg-success"; 
                        $status = "Tersedia"; 
                    } elseif ($stok > 0) { 
                        $badge = "bg-warning text-dark"; 
                        $status = "Menipis"; 
                    } else { 
                        $badge = "bg-danger"; 
                        $status = "Habis"; 
                    }
                ?>
                    <div class="col">
                        <div class="card card-barang h-100 shadow-sm">
                            <div class="card-body text-center mt-2">
                                <h5 class="fw-bold mb-1"><?= htmlspecialchars($row['nama_barang']); ?></h5>
                                <span class="badge bg-secondary mb-3"><?= htmlspecialchars($row['kode_barang']); ?></span>
                                <p class="text-muted small px-2"><?= htmlspecialchars($row['deskripsi']) ?: 'Tidak ada deskripsi.'; ?></p>
                            </div>
                            <div class="card-footer bg-white border-0 text-center pb-4">
                                <span class="text-muted small d-block mb-1">Status: <?= $status; ?></span>
                                <span class="badge <?= $badge; ?> fs-6 px-3 py-2 shadow-sm">Sisa Stok: <?= $stok; ?> Unit</span>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>