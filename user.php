<?php
class User {
    private $conn;
    private $table_name = "master.users";

    public function __construct($db) {
        $this->conn = $db;
    }

    // Fungsi untuk Register
    // Fungsi untuk Register dengan penambahan Role
    public function register($username, $password, $role) {
        $password_hash = password_hash($password, PASSWORD_BCRYPT);

        $query = "INSERT INTO " . $this->table_name . " (username, password, role) VALUES (:username, :password, :role)";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':password', $password_hash);
        $stmt->bindParam(':role', $role);

        try {
            if ($stmt->execute()) {
                return true;
            }
        } catch (PDOException $e) {
            if ($e->getCode() == '23505') {
                return "Username sudah digunakan!";
            }
            return "Terjadi kesalahan: " . $e->getMessage();
        }
        return false;
    }

    // Fungsi untuk Login
    public function login($username, $password) {
        $query = "SELECT id, username, password, role FROM " . $this->table_name . " WHERE username = :username LIMIT 1";
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':username', $username);
        $stmt->execute();

        // Cek apakah username ditemukan
        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // Verifikasi password yang diinput dengan hash di database
            if (password_verify($password, $row['password'])) {
                return $row; // Mengembalikan data user jika sukses
            }
        }
        return false; // Login gagal
    }
}
?>