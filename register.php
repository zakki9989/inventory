<?php
require_once 'config/Database.php';
require_once 'classes/User.php';

$database = new Database();
$db = $database->getConnection();
$user = new User($db);

$pesan = "";
$tipe_pesan = "danger"; // Default alert type

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if (!empty($username) && !empty($password)) {

        $role = $_POST['role']; // Menangkap role dari form
        $register = $user->register($username, $password, $role);
        if ($register === true) {
            $tipe_pesan = "success";
            $pesan = "Registrasi berhasil! Silakan <a href='login.php' class='alert-link'>Login di sini</a>";
        } else {
            $pesan = $register;
        }
    } else {
        $pesan = "Username dan Password tidak boleh kosong!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Inventory System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .register-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .btn-success {
            background-color: #2e7d32;
            border: none;
        }

        .btn-success:hover {
            background-color: #1b5e20;
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card register-card p-4">
                    <div class="card-body">
                        <div class="text-center mb-4">
                            <h3 class="fw-bold text-dark">Buat Akun</h3>
                            <p class="text-muted">Daftarkan akun admin inventaris baru</p>
                        </div>

                        <?php if ($pesan): ?>
                            <div class="alert alert-<?= $tipe_pesan; ?> text-center py-2" role="alert">
                                <?= $pesan; ?>
                            </div>
                        <?php endif; ?>

                        <form method="POST" action="">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Username Baru</label>
                                <input type="text" name="username" class="form-control form-control-lg" placeholder="Buat username" required autocomplete="off">
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-semibold">Password</label>
                                <input type="password" name="password" class="form-control form-control-lg" placeholder="Buat password minimal 6 karakter" required>
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-semibold">Daftar Sebagai</label>
                                <select name="role" class="form-select form-select-lg" required>
                                    <option value="user">User (Hanya Lihat Stok)</option>
                                    <option value="admin">Admin (Kelola Data)</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-success btn-lg w-100 shadow-sm mb-3">Daftar Sekarang</button>
                        </form>

                        <div class="text-center mt-3">
                            <p class="mb-0 text-muted">Sudah punya akun? <a href="login.php" class="text-decoration-none fw-bold text-success">Login di sini</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>

</html>