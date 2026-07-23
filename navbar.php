<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'config/koneksi.php';

// Hitung jumlah item di keranjang
$cart_count = isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;

// Hitung jumlah wishlist jika user login
$wish_count = 0;
if (isset($_SESSION['user_id'])) {
    $user_id = (int) $_SESSION['user_id'];
    $res = mysqli_query($conn, "SELECT COUNT(*) as cnt FROM wishlist WHERE user_id = $user_id");
    if ($res) {
        $wish_count = mysqli_fetch_assoc($res)['cnt'];
    }
}
?>
<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <!-- Brand -->
        <a class="navbar-brand fw-bold" href="index.php">YESTEG</a>

        <!-- Toggle Mobile -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Menu Navigasi -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item">
                    <a class="nav-link" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="about.php">About</a>
                </li>

                <?php if (isset($_SESSION['user_id'])): ?>
                    <!-- Member Dropdown -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                           data-bs-toggle="dropdown" aria-expanded="false">
                            👤 <?= htmlspecialchars($_SESSION['user_nama'] ?? 'Member') ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                            <li><a class="dropdown-item" href="profile.php">Profil Saya</a></li>
                            <li><a class="dropdown-item" href="orders.php">Pesanan Saya</a></li>
                            <li><a class="dropdown-item" href="wishlist.php">Wishlist</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                        </ul>
                    </li>

                    <!-- Ikon Wishlist -->
                    <li class="nav-item ms-2">
                        <a href="wishlist.php" class="btn btn-outline-light position-relative">
                            ❤️
                            <?php if ($wish_count > 0): ?>
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                    <?= $wish_count ?>
                                </span>
                            <?php endif; ?>
                        </a>
                    </li>
                <?php else: ?>
                    <!-- Guest Menu -->
                    <li class="nav-item">
                        <a class="nav-link" href="login_user.php">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="register.php">Daftar</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="orders_guest.php"><i class="bi bi-box-seam"></i> Pesanan Saya</a>
                    </li>
                <?php endif; ?>

                <!-- Ikon Keranjang -->
                <li class="nav-item ms-2">
                    <a href="keranjang.php" class="btn btn-outline-light position-relative">
                        🛒
                        <?php if ($cart_count > 0): ?>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                <?= $cart_count ?>
                            </span>
                        <?php endif; ?>
                    </a>
                </li>

                <!-- Tombol Toggle Dark/Light Mode -->
                <li class="nav-item ms-2">
                    <button class="btn btn-outline-light rounded-circle" id="themeToggle" title="Ganti Tema">
                        <i class="bi bi-moon-stars-fill"></i>
                    </button>
                </li>
            </ul>
        </div>
    </div>
</nav>