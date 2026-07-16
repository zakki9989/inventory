<?php
class Database {
    private $host = "localhost";
    private $db_name = "inventory_db";
    private $username = "postgres"; // Sesuaikan username DB Anda
    private $password = "zakki1102"; // Sesuaikan password DB Anda
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO("pgsql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $exception) {
            echo "Koneksi Error: " . $exception->getMessage();
        }
        return $this->conn;
    }
}
?>