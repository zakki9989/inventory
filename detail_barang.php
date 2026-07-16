<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once 'config/Database.php';
require_once 'classes/Barang.php';

// Pastikan ada parameter ID di URL
if (!isset($_GET['id'])) {
    header("Location: master_barang.php");
    exit();
}

$database = new Database();
$db = $database->getConnection();

$barangObj = new Barang($db);
$detail = $barangObj->readOne($_GET['id']);

// Jika barang tidak ditemukan
if (!$detail) {
    echo "Barang tidak ditemukan!";
    exit();
}

// Mengambil riwayat transaksi khusus barang ini
$queryTx = "SELECT * FROM transaksi WHERE id_barang = :id_barang ORDER BY tanggal DESC";
$stmtTx = $db->prepare($queryTx);
$stmtTx->bindParam(':id_barang', $_GET['id']);
$stmtTx->execute();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Barang - <?= htmlspecialchars($detail['nama_barang']); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">Inventory Admin</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="master_barang.php">Kembali ke Master</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h2>Detail Master Barang</h2>
        <hr>

        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-info text-white">Informasi Produk</div>
                    <div class="card-body">
                        <table class="table table-borderless">
                            <tr>
                                <th>Kode</th>
                                : <td><?= htmlspecialchars($detail['kode_barang']); ?></td>
                            </tr>
                            <tr>
                                <th>Nama</th>
                                : <td><?= htmlspecialchars($detail['nama_barang']); ?></td>
                            </tr>
                            <tr>
                                <th>Stok Saat Ini</th>
                                : <td><span class="badge bg-secondary fs-6"><?= $detail['stok']; ?></span></td>
                            </tr>
                            <tr>
                                <th>Deskripsi</th>
                                : <td><?= nl2br(htmlspecialchars($detail['deskripsi'])); ?></td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-dark text-white">Riwayat Log Transaksi Barang</div>
                    <div class="card-body">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Jenis</th>
                                    <th>Jumlah</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if($stmtTx->rowCount() == 0): ?>
                                    <tr><td colspan="4" class="text-center text-muted">Belum ada transaksi untuk barang ini.</td></tr>
                                <?php endif; ?>
                                
                                <?php while ($tx = $stmtTx->fetch(PDO::FETCH_ASSOC)) : ?>
                                <tr>
                                    <td><?= date('d-m-Y H:i', strtotime($tx['tanggal'])); ?></td>
                                    <td>
                                        <span class="badge bg-<?= $tx['jenis_transaksi'] == 'masuk' ? 'success' : 'danger'; ?>">
                                            <?= strtoupper($tx['jenis_transaksi']); ?>
                                        </span>
                                    </td>
                                    <td><?= $tx['jumlah']; ?></td>
                                    <td><?= htmlspecialchars($tx['keterangan']); ?></td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>