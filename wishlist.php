<?php
session_start();
include 'config/koneksi.php';

if (!isset($_SESSION['user_id'])) { header("Location: login_user.php"); exit; }
$user_id = $_SESSION['user_id'];
$wishlist = mysqli_query($conn, "SELECT w.*, p.nama_produk, p.harga, p.gambar, p.stok FROM wishlist w JOIN produk p ON w.produk_id = p.id WHERE w.user_id = $user_id ORDER BY w.created_at DESC");
$page_title = 'Wishlist · YESTEG';
include 'header.php';
include 'navbar.php';
?>

<div class="container mt-4 mb-5">
    <h3 class="mb-4"><i class="bi bi-heart-fill text-danger"></i> Wishlist Saya</h3>
    <?php if (mysqli_num_rows($wishlist) == 0): ?>
        <div class="alert alert-info">Wishlist kosong. <a href="index.php">Jelajahi produk</a>.</div>
    <?php else: ?>
        <div class="row g-4">
            <?php while ($row = mysqli_fetch_assoc($wishlist)): $habis = ($row['stok'] <= 0); ?>
            <div class="col-6 col-md-4 col-lg-3">
                <div class="card product-card h-100 border-0 shadow-sm">
                    <a href="detail.php?id=<?= $row['produk_id'] ?>"><div class="ratio ratio-1x1 position-relative"><img src="assets/images/<?= htmlspecialchars($row['gambar']) ?>" class="card-img-top object-fit-cover" alt="<?= htmlspecialchars($row['nama_produk']) ?>" onerror="this.src='assets/images/placeholder.jpg'"><?php if ($habis): ?><div class="position-absolute top-0 end-0 m-2"><span class="badge bg-secondary">Habis</span></div><?php endif; ?></div></a>
                    <div class="card-body text-center p-2">
                        <h6 class="card-title fw-semibold small"><a href="detail.php?id=<?= $row['produk_id'] ?>" class="text-dark text-decoration-none"><?= htmlspecialchars($row['nama_produk']) ?></a></h6>
                        <p class="text-primary fw-bold mb-1 small">Rp <?= number_format($row['harga'],0,',','.') ?></p>
                        <p class="small text-muted mb-2">Stok: <?= $row['stok'] ?></p>
                        <div class="d-flex gap-1 justify-content-center">
                            <?php if (!$habis): ?><a href="keranjang.php?action=add&id=<?= $row['produk_id'] ?>" class="btn btn-outline-dark btn-sm">🛒</a><?php else: ?><button class="btn btn-secondary btn-sm" disabled>Habis</button><?php endif; ?>
                            <a href="add_wishlist.php?action=remove&id=<?= $row['produk_id'] ?>" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></a>
                            <a href="detail.php?id=<?= $row['produk_id'] ?>" class="btn btn-sm btn-link text-secondary">Detail</a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    <?php endif; ?>
</div>
<?php include 'footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>