<?php
session_start();
include 'config/koneksi.php';

$cart_count = isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;
$banners = mysqli_query($conn, "SELECT * FROM banners WHERE is_active=1 ORDER BY id");
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$where = $search != '' ? " WHERE nama_produk LIKE '%$search%' OR deskripsi LIKE '%$search%'" : '';
$produk_query = "SELECT * FROM produk $where ORDER BY id DESC";
$result = mysqli_query($conn, $produk_query);
$ulasan_terbaru = mysqli_query($conn,
    "SELECT r.*, u.nama, p.nama_produk, p.gambar 
     FROM reviews r
     JOIN users u ON r.user_id = u.id
     JOIN produk p ON r.produk_id = p.id
     ORDER BY r.created_at DESC LIMIT 5"
);
$is_logged_in = isset($_SESSION['user_id']);
$user_id = $is_logged_in ? (int)$_SESSION['user_id'] : 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>YESTEG · UPGRADE YOUR STYLE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        /* Banner dengan aspect ratio 4:3 (1200x900) */
        .hero-banner {
            position: relative;
            width: 100%;
            padding-bottom: 75%; /* 900/1200 = 0.75 = 75% */
            background: #000;
            overflow: hidden;
        }
        .hero-banner .carousel,
        .hero-banner .carousel-inner,
        .hero-banner .carousel-item {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }
        .hero-banner .carousel-item img {
            width: 100%;
            height: 100%;
            object-fit: cover; /* Gambar akan mengisi seluruh area 4:3, bisa diubah ke contain jika ingin menampilkan seluruh gambar tanpa terpotong */
            filter: brightness(0.85);
        }
        .hero-banner .carousel-caption {
            background: rgba(0,0,0,0.5);
            backdrop-filter: blur(8px);
            border-radius: 30px;
            padding: 1.5rem 2.5rem;
            bottom: 20%;
            left: 50%;
            transform: translateX(-50%);
            max-width: 650px;
            width: 80%;
        }
        .hero-banner .carousel-caption h3 {
            font-size: 2.8rem;
            font-weight: 700;
            color: white;
            text-shadow: 0 2px 12px rgba(0,0,0,0.4);
        }
        .hero-banner .carousel-caption p {
            font-size: 1.2rem;
            opacity: 0.9;
        }

        /* Sidebar */
        .sidebar-card {
            background: white;
            border-radius: 20px;
            padding: 1.2rem;
            box-shadow: 0 8px 20px rgba(0,0,0,0.02);
            margin-bottom: 1.5rem;
            border: 1px solid #f1f1f1;
        }
        .sidebar-title {
            font-weight: 600;
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid #e9ecef;
            font-size: 1rem;
        }

        /* Katalog Produk */
        .product-card {
            background: white;
            border-radius: 20px;
            transition: transform 0.3s;
            height: 100%;
            border: 1px solid #f0f0f0;
            overflow: hidden;
        }
        .product-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 24px rgba(0,0,0,0.06);
        }
        .product-card .card-img-top-wrapper {
            position: relative;
            width: 100%;
            padding-top: 100%; /* 1:1 */
            overflow: hidden;
        }
        .product-card .card-img-top-wrapper img {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s;
        }
        .product-card:hover .card-img-top-wrapper img {
            transform: scale(1.04);
        }
        .product-card .card-body {
            padding: 0.9rem 1rem;
        }
        .product-card .product-name {
            font-weight: 600;
            font-size: 0.9rem;
            color: #1e1e2f;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            display: block;
        }
        .product-card .product-price {
            font-weight: 700;
            color: #1e1e2f;
            margin-bottom: 0.2rem;
        }
        .product-card .product-stock {
            font-size: 0.75rem;
            color: #6c757d;
            margin-bottom: 0;
        }
        .product-card .btn {
            font-size: 0.8rem;
            padding: 0.35rem 0.8rem;
        }

        /* Partner */
        .partner-section {
            background: #ffffff;
            border-radius: 24px;
            padding: 2rem 1.8rem;
            box-shadow: 0 6px 18px rgba(0,0,0,0.04);
            margin-bottom: 2rem;
        }
        .partner-badge {
            background: #f8f9fa;
            color: #1e1e2f;
            padding: 0.5rem 1.2rem;
            border-radius: 40px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s;
            border: 1px solid #e9ecef;
            font-size: 0.85rem;
        }
        .partner-badge:hover {
            background: #1e1e2f;
            color: white;
            transform: translateY(-2px);
        }

        @media (max-width: 992px) {
            .hero-banner .carousel-caption h3 {
                font-size: 2rem;
            }
            .product-card .product-name {
                font-size: 0.85rem;
            }
        }
        @media (max-width: 768px) {
            .hero-banner .carousel-caption {
                padding: 1rem 1.5rem;
                bottom: 10%;
                width: 90%;
            }
            .hero-banner .carousel-caption h3 {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
<?php include 'navbar.php'; ?>

<!-- Banner dengan aspect ratio presisi 4:3 -->
<?php if (mysqli_num_rows($banners) > 0): ?>
<div class="hero-banner">
    <div id="bannerCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <?php for ($i = 0; $i < mysqli_num_rows($banners); $i++): ?>
            <button type="button" data-bs-target="#bannerCarousel" data-bs-slide-to="<?= $i ?>" <?= $i==0?'class="active"':'' ?>></button>
            <?php endfor; ?>
        </div>
        <div class="carousel-inner">
            <?php $idx = 0; mysqli_data_seek($banners, 0); while($b = mysqli_fetch_assoc($banners)): ?>
            <div class="carousel-item <?= $idx==0?'active':'' ?>">
                <img src="assets/images/<?= $b['image'] ?>" alt="<?= htmlspecialchars($b['title']) ?>">
                <div class="carousel-caption text-center">
                    <h3><?= htmlspecialchars($b['title']) ?></h3>
                    <p class="mb-0"><?= htmlspecialchars($b['subtitle']) ?></p>
                </div>
            </div>
            <?php $idx++; endwhile; ?>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#bannerCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#bannerCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>
</div>
<?php endif; ?>

<!-- Flash Message -->
<?php if (isset($_SESSION['message'])): ?>
<div class="container mt-3"><div class="alert alert-success"><?= $_SESSION['message']; unset($_SESSION['message']); ?></div></div>
<?php endif; ?>

<!-- Katalog & Sidebar -->
<div class="container my-5">
    <div class="row g-4">
        <!-- Sidebar Kiri -->
        <div class="col-lg-2 order-1 order-lg-1">
            <div class="sidebar-card">
                <h5 class="sidebar-title"><i class="bi bi-search me-1"></i>Search</h5>
                <form method="GET" action="index.php">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control rounded-start-pill" placeholder="Produk..." value="<?= htmlspecialchars($search) ?>">
                        <button class="btn btn-dark rounded-end-pill" type="submit"><i class="bi bi-search"></i></button>
                    </div>
                </form>
                <?php if ($search != ''): ?>
                <a href="index.php" class="btn btn-outline-secondary btn-sm w-100 mt-2 rounded-pill"><i class="bi bi-x-circle"></i> Reset</a>
                <?php endif; ?>
            </div>
        </div>

        <!-- Area Produk -->
        <div class="col-lg-8 order-3 order-lg-2">
            <h3 class="mb-4 fw-bold">OUR COLLECTIONS <?= $search ? ': "'.htmlspecialchars($search).'"' : '' ?></h3>
            <?php if (mysqli_num_rows($result) == 0): ?>
                <div class="alert alert-warning">Produk tidak ditemukan.</div>
            <?php else: ?>
                <div class="row row-cols-2 row-cols-sm-3 row-cols-md-3 row-cols-lg-4 g-3">
                    <?php while ($row = mysqli_fetch_assoc($result)):
                        $stok = $row['stok'] ?? 10;
                        $habis = ($stok <= 0);
                        $in_wish = false;
                        if ($is_logged_in) {
                            $check_w = mysqli_query($conn, "SELECT id FROM wishlist WHERE user_id = $user_id AND produk_id = {$row['id']}");
                            $in_wish = mysqli_num_rows($check_w) > 0;
                        }
                    ?>
                    <div class="col">
                        <div class="card product-card border-0">
                            <a href="detail.php?id=<?= $row['id'] ?>" class="text-decoration-none">
                                <div class="card-img-top-wrapper">
                                    <img src="assets/images/<?= htmlspecialchars($row['gambar']) ?>" alt="<?= htmlspecialchars($row['nama_produk']) ?>" onerror="this.src='assets/images/placeholder.jpg'">
                                    <?php if ($habis): ?>
                                    <div class="position-absolute top-0 end-0 m-2">
                                        <span class="badge bg-secondary">Habis</span>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </a>
                            <div class="card-body text-center">
                                <a href="detail.php?id=<?= $row['id'] ?>" class="text-dark text-decoration-none">
                                    <span class="product-name" title="<?= htmlspecialchars($row['nama_produk']) ?>"><?= htmlspecialchars($row['nama_produk']) ?></span>
                                </a>
                                <p class="product-price mt-1">Rp <?= number_format($row['harga'],0,',','.') ?></p>
                                <p class="product-stock">Stok: <?= $stok ?></p>
                                <div class="d-flex gap-1 justify-content-center mt-2">
                                    <?php if ($habis): ?>
                                        <button class="btn btn-secondary btn-sm" disabled>Habis</button>
                                    <?php else: ?>
                                        <a href="keranjang.php?action=add&id=<?= $row['id'] ?>" class="btn btn-outline-dark btn-sm" title="Keranjang">🛒</a>
                                    <?php endif; ?>
                                    <?php if ($is_logged_in): ?>
                                        <a href="add_wishlist.php?action=<?= $in_wish ? 'remove' : 'add' ?>&id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-danger" title="<?= $in_wish ? 'Hapus' : 'Simpan' ?>"><i class="bi bi-heart<?= $in_wish ? '-fill' : '' ?>"></i></a>
                                    <?php else: ?>
                                        <a href="login_user.php" class="btn btn-sm btn-outline-danger" title="Login"><i class="bi bi-heart"></i></a>
                                    <?php endif; ?>
                                    <a href="detail.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-link text-secondary">Detail</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Sidebar Kanan -->
        <div class="col-lg-2 order-2 order-lg-3">
            <div class="sidebar-card">
                <h5 class="sidebar-title"><i class="bi bi-chat-quote me-1"></i>Ulasan</h5>
                <?php if (mysqli_num_rows($ulasan_terbaru) > 0): ?>
                    <?php while ($rev = mysqli_fetch_assoc($ulasan_terbaru)): ?>
                    <div class="d-flex align-items-start gap-2 mb-3">
                        <img src="assets/images/<?= htmlspecialchars($rev['gambar']) ?>" width="35" height="35" class="rounded object-fit-cover" onerror="this.src='assets/images/placeholder.jpg'">
                        <div>
                            <a href="detail.php?id=<?= $rev['produk_id'] ?>" class="fw-semibold text-dark text-decoration-none small"><?= htmlspecialchars($rev['nama_produk']) ?></a>
                            <div class="text-warning small">
                                <?php for($i=1; $i<=5; $i++): ?><i class="bi bi-star<?= $i<=$rev['rating']?'-fill':'' ?>"></i><?php endfor; ?>
                            </div>
                            <p class="small text-secondary mb-0">"<?= htmlspecialchars(substr($rev['komentar'],0,40)) ?>..."</p>
                        </div>
                    </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p class="text-muted small">Belum ada ulasan.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Partners -->
<div class="container">
    <div class="partner-section">
        <div class="row g-4 align-items-center">
            <div class="col-md-6">
                <h5 class="fw-bold mb-3"><i class="bi bi-shield-check text-primary me-2"></i>Payment Methods</h5>
                <div class="d-flex flex-wrap gap-2">
                    <span class="partner-badge"><i class="bi bi-qr-code"></i> QRIS</span>
                    <span class="partner-badge"><i class="bi bi-bank"></i> BCA VA</span>
                    <span class="partner-badge"><i class="bi bi-bank"></i> BNI VA</span>
                </div>
            </div>
            <div class="col-md-6">
                <h5 class="fw-bold mb-3"><i class="bi bi-truck text-primary me-2"></i>Delivery Options</h5>
                <div class="d-flex flex-wrap gap-2">
                    <span class="partner-badge"><i class="bi bi-box"></i> JNE</span>
                    <span class="partner-badge"><i class="bi bi-truck"></i> J&T</span>
                    <span class="partner-badge"><i class="bi bi-rocket"></i> SiCepat</span>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>