<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once 'config/Database.php';
require_once 'classes/Barang.php';

$database = new Database();
$db = $database->getConnection();
$barang = new Barang($db);

$pesan = "";

// Logika Tambah Barang
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['tambah'])) {
    $kode = $_POST['kode_barang'];
    $nama = $_POST['nama_barang'];
    $deskripsi = $_POST['deskripsi'];

    if ($barang->create($kode, $nama, $deskripsi)) {
        $pesan = "<div class='alert alert-success alert-dismissible fade show' role='alert'>Barang berhasil ditambahkan!<button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
    } else {
        $pesan = "<div class='alert alert-danger alert-dismissible fade show' role='alert'>Gagal menambah barang (Kode mungkin sudah ada).<button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
    }
}

// Logika Hapus Barang
if (isset($_GET['hapus'])) {
    $id_hapus = $_GET['hapus'];
    if ($barang->delete($id_hapus)) {
        header("Location: master_barang.php");
        exit();
    }
}

// Ambil semua data barang
$stmt = $barang->readAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Master Barang - Admin Inventaris</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Gaya Tata Letak Kiri (Sidebar) dan Kanan (Konten) */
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
    </style>
</head>
<body>

    <div class="wrapper">
        <?php include 'sidebar.php'; ?>

        <div class="main-content">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2>Data Master Barang</h2>
                <span class="text-muted">Kelola Stok Dasar</span>
            </div>
            <hr>

            <?= $pesan; ?>

            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-primary text-white fw-bold">Tambah Barang Baru</div>
                        <div class="card-body">
                            <form method="POST" action="">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Kode Barang</label>
                                    <input type="text" name="kode_barang" class="form-control" required placeholder="Contoh: BRG-001">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Nama Barang</label>
                                    <input type="text" name="nama_barang" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Deskripsi</label>
                                    <textarea name="deskripsi" class="form-control" rows="3"></textarea>
                                </div>
                                <button type="submit" name="tambah" class="btn btn-primary w-100 shadow-sm">Simpan Barang</button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-md-8">
                    <div class="card shadow-sm border-0">
                        <div class="card-body table-responsive">
                            <table class="table table-bordered table-hover align-middle">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Kode</th>
                                        <th>Nama Barang</th>
                                        <th>Stok</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) : ?>
                                    <tr>
                                        <td><span class="badge bg-secondary"><?= htmlspecialchars($row['kode_barang']); ?></span></td>
                                        <td><?= htmlspecialchars($row['nama_barang']); ?></td>
                                        <td><strong><?= $row['stok']; ?></strong></td>
                                        <td class="text-center">
                                            <a href="detail_barang.php?id=<?= $row['id_barang']; ?>" class="btn btn-info btn-sm text-white shadow-sm">Detail</a>
                                            <a href="master_barang.php?hapus=<?= $row['id_barang']; ?>" class="btn btn-danger btn-sm shadow-sm" onclick="return confirm('Yakin ingin menghapus barang ini?');">Hapus</a>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>