<?php
session_start();
include 'config/koneksi.php';

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$error = '';
if (isset($_POST['login'])) {
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $query);
    if (mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_nama'] = $user['nama'];
            header("Location: index.php");
            exit;
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Email tidak ditemukan!";
    }
}

// Ambil 3 produk terbaru untuk showcase
$produk_showcase = mysqli_query($conn, "SELECT * FROM produk ORDER BY id DESC LIMIT 3");

$page_title = 'Login Member · YESTEG';
include 'header.php';
?>

<style>
    .login-wrapper {
        min-height: 100vh;
        display: flex;
        align-items: center;
        background: linear-gradient(135deg, #f5f7fa 0%, #e9ecef 100%);
    }
    .login-card {
        border: none;
        border-radius: 24px;
        box-shadow: 0 12px 28px rgba(0,0,0,0.08);
        overflow: hidden;
    }
    .showcase-title {
        font-weight: 600;
        color: #1e1e2f;
    }
    .product-showcase-card {
        transition: transform 0.2s;
        border: none;
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 4px 12px rgba(0,0,0,0.04);
    }
    .product-showcase-card:hover {
        transform: translateY(-4px);
    }
</style>
</head>
<body>

<div class="login-wrapper">
    <div class="container">
        <div class="row g-0 justify-content-center">
            <div class="col-md-10 col-lg-9">
                <div class="card login-card">
                    <div class="row g-0">
                        <!-- Kolom Kiri: Form Login -->
                        <div class="col-md-6 bg-white p-4 p-lg-5">
                            <h3 class="fw-bold mb-3">🔐 Masuk ke YESTEG</h3>
                            <p class="text-secondary mb-4">Login untuk dapatkan diskon member 15% dan lacak pesananmu.</p>

                            <?php if ($error): ?>
                            <div class="alert alert-danger"><?= $error ?></div>
                            <?php endif; ?>

                            <form method="POST">
                                <div class="mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="email" class="form-control" placeholder="nama@email.com" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Password</label>
                                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                                </div>
                                <button type="submit" name="login" class="btn btn-dark w-100 py-2">Masuk</button>
                            </form>

                            <p class="mt-4 text-center">Belum punya akun? <a href="register.php" class="fw-semibold">Daftar Sekarang</a></p>
                            <div class="text-center mt-3">
                                <a href="index.php" class="text-secondary"><i class="bi bi-arrow-left"></i> Kembali ke Beranda</a>
                            </div>
                        </div>

                        <!-- Kolom Kanan: Showcase Produk -->
                        <div class="col-md-6 bg-light p-4 p-lg-5 d-flex flex-column justify-content-center">
                            <h5 class="showcase-title mb-3"><i class="bi bi-star-fill text-warning me-2"></i>Koleksi Terbaru</h5>
                            <p class="text-secondary mb-4">Yuk intip produk terbaru kami. Login untuk belanja dengan diskon spesial!</p>

                            <div class="row g-3">
                                <?php while($p = mysqli_fetch_assoc($produk_showcase)): ?>
                                <div class="col-12">
                                    <div class="product-showcase-card p-3 d-flex align-items-center">
                                        <img src="assets/images/<?= htmlspecialchars($p['gambar']) ?>" 
                                             width="70" height="70" class="rounded-3 object-fit-cover me-3"
                                             onerror="this.src='assets/images/placeholder.jpg'">
                                        <div>
                                            <h6 class="fw-semibold mb-1"><?= htmlspecialchars($p['nama_produk']) ?></h6>
                                            <p class="text-primary fw-bold mb-0">Rp <?= number_format($p['harga'],0,',','.') ?></p>
                                            <small class="text-muted">Stok: <?= $p['stok'] ?></small>
                                        </div>
                                    </div>
                                </div>
                                <?php endwhile; ?>
                            </div>

                            <div class="mt-4 text-center">
                                <a href="index.php" class="btn btn-outline-dark rounded-pill px-4">Lihat Semua Produk <i class="bi bi-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>