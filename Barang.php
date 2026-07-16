<?php
class Barang {
    private $conn;
    private $table_name = "master.barang";

    public function __construct($db) {
        $this->conn = $db;
    }

    // CREATE: Tambah Barang Baru
    public function create($kode, $nama, $deskripsi) {
        $query = "INSERT INTO " . $this->table_name . " (kode_barang, nama_barang, deskripsi, stok) VALUES (:kode, :nama, :deskripsi, 0)";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':kode', $kode);
        $stmt->bindParam(':nama', $nama);
        $stmt->bindParam(':deskripsi', $deskripsi);

        return $stmt->execute();
    }

    // READ: Tampil Semua Barang
    public function readAll() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY id_barang DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // READ ONE: Tampil Detail Satu Barang
    public function readOne($id_barang) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id_barang = ? LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id_barang);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // DELETE: Hapus Barang
    public function delete($id_barang) {
        $query = "DELETE FROM " . $this->table_name . " WHERE id_barang = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id_barang);
        return $stmt->execute();
    }
}
?>