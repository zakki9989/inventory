<div class="d-flex flex-column flex-shrink-0 p-3 text-white bg-dark shadow-lg" style="width: 260px; min-height: 100vh; position: sticky; top: 0;">
    <a href="user_dashboard.php" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none">
        <span class="fs-4 fw-bold">📦 Info Logistik</span>
    </a>
    <hr>
    
    <?php 
    // Mengambil nama file untuk efek menu aktif
    $current_page = basename($_SERVER['PHP_SELF']); 
    ?>

    <ul class="nav nav-pills flex-column mb-auto">
        <li class="nav-item mb-2">
            <a href="user_dashboard.php" class="nav-link text-white <?= $current_page == 'user_dashboard.php' ? 'active bg-primary' : ''; ?>">
                🏠 Katalog Stok
            </a>
        </li>
        </ul>
    
    <hr>
    <div class="dropdown">
        <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" id="dropdownUser" data-bs-toggle="dropdown" aria-expanded="false">
            <strong>👤 <?= htmlspecialchars($_SESSION['username'] ?? 'User'); ?></strong>
        </a>
        <ul class="dropdown-menu dropdown-menu-dark text-small shadow" aria-labelledby="dropdownUser">
            <li><span class="dropdown-item-text text-muted">Akses: User Biasa</span></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item text-danger fw-bold" href="logout.php">Logout</a></li>
        </ul>
    </div>
</div>