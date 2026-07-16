<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once 'config/Database.php';
require_once 'classes/Barang.php';
require_once 'classes/Transaksi.php';

$database = new Database();
$db = $database->getConnection();

$barangObj = new Barang($db);
$transaksiObj = new Transaksi($db);

$pesan = "";

// Proses input transaksi baru
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['simpan_transaksi'])) {
    $id_barang = $_POST['id_barang'];
    $jenis = $_POST['jenis_transaksi'];
    $jumlah = intval($_POST['jumlah']);
    $keterangan = $_POST['keterangan'];

    if ($id_barang && $jenis && $jumlah > 0) {
        $proses = $transaksiObj->createTransaction($id_barang, $jenis, $jumlah, $keterangan);
        if ($proses === true) {
            $pesan = "<div class='alert alert-success alert-dismissible fade show' role='alert'>Transaksi berhasil dicatat dan stok telah diperbarui!<button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
        } else {
            $pesan = "<div class='alert alert-danger alert-dismissible fade show' role='alert'>Gagal: " . $proses . "<button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
        }
    } else {
        $pesan = "<div class='alert alert-warning alert-dismissible fade show' role='alert'>Mohon isi semua form dengan benar!<button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
    }
}

// Ambil data dropdown & tabel
$listBarang = $barangObj->readAll();
$listTransaksi = $transaksiObj->readAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi - Admin Inventaris</title>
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
                <h2>Transaksi Barang Masuk & Keluar</h2>
                <span class="text-muted">Log Aktivitas Logistik</span>
            </div>
            <hr>

            <?= $pesan; ?>

            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-success text-white fw-bold">Input Transaksi Baru</div>
                        <div class="card-body">
                            <form method="POST" action="">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Pilih Barang</label>
                                    <select name="id_barang" class="form-select" required>
                                        <option value="">-- Pilih Barang --</option>
                                        <?php while ($b = $listBarang->fetch(PDO::FETCH_ASSOC)) : ?>
                                            <option value="<?= $b['id_barang']; ?>">
                                                <?= htmlspecialchars($b['kode_barang'] . " - " . $b['nama_barang']); ?> (Stok: <?= $b['stok']; ?>)
                                            </option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Jenis Transaksi</label>
                                    <select name="jenis_transaksi" class="form-select" required>
                                        <option value="masuk">📥 Barang Masuk (Tambah Stok)</option>
                                        <option value="keluar">📤 Barang Keluar (Kurangi Stok)</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Jumlah</label>
                                    <input type="number" name="jumlah" class="form-control" min="1" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Keterangan</label>
                                    <textarea name="keterangan" class="form-control" rows="2" placeholder="Nama supplier / tujuan divisi"></textarea>
                                </div>
                                <button type="submit" name="simpan_transaksi" class="btn btn-success w-100 shadow-sm">Simpan Transaksi</button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-md-8">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-dark text-white fw-bold">Log Aktivitas Inventaris</div>
                        <div class="card-body table-responsive">
                            <table class="table table-bordered table-hover align-middle">
                                <thead class="table-secondary">
                                    <tr>
                                        <th>Waktu</th>
                                        <th>Barang</th>
                                        <th>Jenis</th>
                                        <th>Jumlah</th>
                                        <th>Keterangan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if($listTransaksi->rowCount() == 0): ?>
                                        <tr><td colspan="5" class="text-center text-muted">Belum ada riwayat transaksi.</td></tr>
                                    <?php endif; ?>
                                    
                                    <?php while ($t = $listTransaksi->fetch(PDO::FETCH_ASSOC)) : ?>
                                    <tr>
                                        <td><small class="text-muted"><?= date('d/m/Y H:i', strtotime($t['tanggal'])); ?></small></td>
                                        <td>
                                            <strong>[<?= htmlspecialchars($t['kode_barang']); ?>]</strong><br>
                                            <span class="text-secondary"><?= htmlspecialchars($t['nama_barang']); ?></span>
                                        </td>
                                        <td>
                                            <span class="badge bg-<?= $t['jenis_transaksi'] == 'masuk' ? 'success' : 'danger'; ?>">
                                                <?= strtoupper($t['jenis_transaksi']); ?>
                                            </span>
                                        </td>
                                        <td><strong><?= $t['jumlah']; ?></strong></td>
                                        <td><small class="text-wrap"><?= htmlspecialchars($t['keterangan']); ?></small></td>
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