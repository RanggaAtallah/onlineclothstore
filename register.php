<?php
session_start();
include 'config/koneksi.php';

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$error = '';
if (isset($_POST['register'])) {
    $nama     = trim($_POST['nama']);
    $email    = trim($_POST['email']);
    $password = $_POST['password'];
    $alamat   = trim($_POST['alamat']);
    $no_hp    = trim($_POST['no_hp']);

    // Validasi
    if (empty($nama) || empty($email) || empty($password)) {
        $error = "Nama, Email, dan Password wajib diisi.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Format email tidak valid.";
    } else {
        // Cek apakah email sudah terdaftar
        $check = mysqli_query($conn, "SELECT id FROM users WHERE email = '" . mysqli_real_escape_string($conn, $email) . "'");
        if (mysqli_num_rows($check) > 0) {
            $error = "Email sudah terdaftar. Silakan login.";
        } else {
            // Hash password
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            
            // Escape semua input
            $nama   = mysqli_real_escape_string($conn, $nama);
            $email  = mysqli_real_escape_string($conn, $email);
            $alamat = mysqli_real_escape_string($conn, $alamat);
            $no_hp  = mysqli_real_escape_string($conn, $no_hp);

            $query = "INSERT INTO users (nama, email, password, alamat, no_hp) 
                      VALUES ('$nama', '$email', '$hashed', '$alamat', '$no_hp')";
            
            if (mysqli_query($conn, $query)) {
                $user_id = mysqli_insert_id($conn);
                $_SESSION['user_id'] = $user_id;
                $_SESSION['user_nama'] = $nama;
                header("Location: index.php");
                exit;
            } else {
                $error = "Gagal mendaftar: " . mysqli_error($conn);
            }
        }
    }
}

// Ambil 3 produk terbaru untuk showcase
$produk_showcase = mysqli_query($conn, "SELECT * FROM produk ORDER BY id DESC LIMIT 3");

$page_title = 'Daftar Member · YESTEG';
include 'header.php';
?>

<style>
    .register-wrapper {
        min-height: 100vh;
        display: flex;
        align-items: center;
        background: linear-gradient(135deg, #f5f7fa 0%, #e9ecef 100%);
    }
    .register-card {
        border: none;
        border-radius: 24px;
        box-shadow: 0 12px 28px rgba(0,0,0,0.08);
        overflow: hidden;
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

<div class="register-wrapper">
    <div class="container">
        <div class="row g-0 justify-content-center">
            <div class="col-md-11 col-lg-10">
                <div class="card register-card">
                    <div class="row g-0">
                        <div class="col-md-6 bg-white p-4 p-lg-5">
                            <h3 class="fw-bold mb-3">📝 Daftar Member YESTEG</h3>
                            <p class="text-secondary mb-4">Dapatkan diskon 15% setiap belanja dan lacak pesananmu dengan mudah.</p>

                            <?php if ($error): ?>
                                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                            <?php endif; ?>

                            <form method="POST" action="">
                                <div class="mb-3">
                                    <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                    <input type="text" name="nama" class="form-control" placeholder="Nama kamu" required value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Email <span class="text-danger">*</span></label>
                                    <input type="email" name="email" class="form-control" placeholder="nama@email.com" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Password <span class="text-danger">*</span></label>
                                    <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Alamat</label>
                                    <textarea name="alamat" class="form-control" rows="2" placeholder="Alamat lengkap (opsional)"><?= htmlspecialchars($_POST['alamat'] ?? '') ?></textarea>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Nomor HP</label>
                                    <input type="text" name="no_hp" class="form-control" placeholder="0812xxxxxx (opsional)" value="<?= htmlspecialchars($_POST['no_hp'] ?? '') ?>">
                                </div>
                                <button type="submit" name="register" class="btn btn-dark w-100 py-2">Daftar Sekarang</button>
                            </form>

                            <p class="mt-4 text-center">Sudah punya akun? <a href="login_user.php" class="fw-semibold">Login di sini</a></p>
                            <div class="text-center mt-3">
                                <a href="index.php" class="text-secondary"><i class="bi bi-arrow-left"></i> Kembali ke Beranda</a>
                            </div>
                        </div>

                        <div class="col-md-6 bg-light p-4 p-lg-5 d-flex flex-column justify-content-center">
                            <h5 class="fw-bold mb-3"><i class="bi bi-tag-fill text-success me-2"></i>Keuntungan Member</h5>
                            <ul class="list-unstyled text-secondary">
                                <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Diskon 15% setiap pembelian</li>
                                <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Lacak pesanan real-time</li>
                                <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Checkout lebih cepat</li>
                            </ul>
                            <hr>
                            <h6 class="fw-bold mb-3">✨ Produk Terbaru</h6>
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
                                <a href="index.php" class="btn btn-outline-dark rounded-pill px-4">Jelajahi Koleksi <i class="bi bi-arrow-right"></i></a>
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