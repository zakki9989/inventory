<?php
class Transaksi {
    private $conn;
    private $table_name = "master.transaksi";

    public function __construct($db) {
        $this->conn = $db;
    }

    // Mengambil semua riwayat transaksi gabungan
    public function readAll() {
        // Tambahkan 'master.' sebelum nama tabel barang di bagian JOIN
        $query = "SELECT t.*, b.nama_barang, b.kode_barang 
                  FROM " . $this->table_name . " t
                  JOIN master.barang b ON t.id_barang = b.id_barang 
                  ORDER BY t.tanggal DESC";
                  
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Mencatat Transaksi Baru sekaligus Update Stok secara Otomatis
    public function createTransaction($id_barang, $jenis_transaksi, $jumlah, $keterangan) {
        try {
            // 1. Mulai Database Transaction
            $this->conn->beginTransaction();

            // 2. Cek stok saat ini terlebih dahulu
            $queryCek = "SELECT stok FROM master.barang WHERE id_barang = ? FOR UPDATE";
            $stmtCek = $this->conn->prepare($queryCek);
            $stmtCek->execute([$id_barang]);
            $barang = $stmtCek->fetch(PDO::FETCH_ASSOC);

            if (!$barang) {
                throw new Exception("Barang tidak ditemukan.");
            }

            // Validasi: Jika barang keluar, stok tidak boleh minus
            if ($jenis_transaksi == 'keluar' && $barang['stok'] < $jumlah) {
                throw new Exception("Stok tidak mencukupi untuk melakukan transaksi keluar!");
            }

            // 3. Insert ke tabel transaksi
            $queryIns = "INSERT INTO " . $this->table_name . " (id_barang, jenis_transaksi, jumlah, keterangan) 
                         VALUES (:id_barang, :jenis, :jumlah, :ket)";
            $stmtIns = $this->conn->prepare($queryIns);
            $stmtIns->bindParam(':id_barang', $id_barang);
            $stmtIns->bindParam(':jenis', $jenis_transaksi);
            $stmtIns->bindParam(':jumlah', $jumlah);
            $stmtIns->bindParam(':ket', $keterangan);
            $stmtIns->execute();

            // 4. Update stok di tabel barang
            if ($jenis_transaksi == 'masuk') {
                $queryUp = "UPDATE master.barang SET stok = stok + :jumlah WHERE id_barang = :id";
            } else {
                $queryUp = "UPDATE master.barang SET stok = stok - :jumlah WHERE id_barang = :id";
            }
            
            $stmtUp = $this->conn->prepare($queryUp);
            $stmtUp->bindParam(':jumlah', $jumlah);
            $stmtUp->bindParam(':id', $id_barang);
            $stmtUp->execute();

            // Jika semua query sukses berjalan tanpa kendala, simpan permanen
            $this->conn->commit();
            return true;

        } catch (Exception $e) {
            // Jika ada salah satu query yang gagal/error, batalkan semua perubahan data
            $this->conn->rollBack();
            return $e->getMessage();
        }
    }
}
?>