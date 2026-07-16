<?php
session_start();

// Jika user sudah login, arahkan langsung ke dashboard
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

require_once 'config/Database.php';
require_once 'classes/User.php';

$database = new Database();
$db = $database->getConnection();
$user = new User($db);

$pesan = "";

// Jika form disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if (!empty($username) && !empty($password)) {
        $login = $user->login($username, $password);
        
        if ($login) {
            // Set session jika login sukses
            $_SESSION['user_id'] = $login['id'];
            $_SESSION['username'] = $login['username'];
            $_SESSION['role'] = $login['role'];
            
            // Pengecekan Role (Multi-Level Login)
            if ($_SESSION['role'] == 'admin') {
                header("Location: dashboard.php"); // Ke halaman kelola inventaris
            } else {
                header("Location: user_dashboard.php"); // Ke halaman katalog/stok
            }
            exit();
        } else {
            $pesan = "Username atau Password salah!";
        }
}
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Inventory System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }
        .btn-primary {
            background-color: #2a5298;
            border: none;
        }
        .btn-primary:hover {
            background-color: #1e3c72;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card login-card p-4">
                <div class="card-body">
                    <div class="text-center mb-4">
                        <h3 class="fw-bold text-dark">Selamat Datang</h3>
                        <p class="text-muted">Silakan login untuk mengelola inventaris</p>
                    </div>

                    <?php if ($pesan): ?>
                        <div class="alert alert-danger text-center py-2" role="alert">
                            <?= $pesan; ?>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Username</label>
                            <input type="text" name="username" class="form-control form-control-lg" placeholder="Masukkan username" required autocomplete="off">
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Password</label>
                            <input type="password" name="password" class="form-control form-control-lg" placeholder="Masukkan password" required>
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg w-100 shadow-sm mb-3">Masuk Sistem</button>
                    </form>

                    <div class="text-center mt-3">
                        <p class="mb-0 text-muted">Belum punya akun? <a href="register.php" class="text-decoration-none fw-bold" style="color: #2a5298;">Daftar di sini</a></p>
                        <hr class="text-muted">
                        <a href="index.php" class="text-muted small text-decoration-none">← Kembali ke Landing Page</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>