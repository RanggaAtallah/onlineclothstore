<?php
session_start();
include 'config/koneksi.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = mysqli_prepare($conn, "SELECT * FROM produk WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($result);

if (!$row) {
    header("Location: index.php");
    exit;
}

$stok = $row['stok'] ?? 10;
$habis = ($stok <= 0);

$rating_query = mysqli_query($conn, "SELECT AVG(rating) as avg_rating, COUNT(*) as total_reviews FROM reviews WHERE produk_id = $id");
$rating_data = mysqli_fetch_assoc($rating_query);
$avg_rating = round($rating_data['avg_rating'] ?? 0, 1);
$total_reviews = $rating_data['total_reviews'] ?? 0;

$can_review = false;
$pesanan_id = 0;
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $check_order = mysqli_query($conn,
        "SELECT p.id as pesanan_id 
         FROM pesanan p
         JOIN detail_pesanan dp ON dp.pesanan_id = p.id
         WHERE p.user_id = $user_id AND p.status = 'Selesai' AND dp.produk_id = $id LIMIT 1"
    );
    if (mysqli_num_rows($check_order) > 0) {
        $order_data = mysqli_fetch_assoc($check_order);
        $pesanan_id = $order_data['pesanan_id'];
        $check_review = mysqli_query($conn,
            "SELECT id FROM reviews WHERE user_id = $user_id AND produk_id = $id AND pesanan_id = $pesanan_id"
        );
        if (mysqli_num_rows($check_review) == 0) {
            $can_review = true;
        }
    }
}

$is_wishlisted = false;
if (isset($_SESSION['user_id'])) {
    $check_wish = mysqli_query($conn, "SELECT id FROM wishlist WHERE user_id = {$_SESSION['user_id']} AND produk_id = $id");
    $is_wishlisted = mysqli_num_rows($check_wish) > 0;
}

// Kumpulkan gambar (maks 3)
$images = [];
if (!empty($row['gambar'])) $images[] = $row['gambar'];
if (!empty($row['gambar2'])) $images[] = $row['gambar2'];
if (!empty($row['gambar3'])) $images[] = $row['gambar3'];

// Data stok per ukuran untuk ditampilkan
$stok_ukuran = [];
$q = mysqli_query($conn, "SELECT ukuran, stok FROM stok_ukuran WHERE produk_id = $id");
while ($s = mysqli_fetch_assoc($q)) {
    $stok_ukuran[$s['ukuran']] = (int)$s['stok'];
}

$page_title = htmlspecialchars($row['nama_produk']) . ' · YESTEG';
include 'header.php';
include 'navbar.php';
?>

<div class="container mt-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item active"><?= htmlspecialchars($row['nama_produk']) ?></li>
        </ol>
    </nav>

    <div class="row g-4">
        <div class="col-md-6">
            <?php if (count($images) > 1): ?>
                <!-- Slider dengan aspect ratio 1:1 (persegi) -->
                <div id="productSlider" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner rounded-3 overflow-hidden" style="position: relative; width: 100%; padding-bottom: 100%;">
                        <?php foreach ($images as $i => $img): ?>
                        <div class="carousel-item <?= $i === 0 ? 'active' : '' ?>" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%;">
                            <img src="assets/images/<?= htmlspecialchars($img) ?>" 
                                 style="width: 100%; height: 100%; object-fit: cover;" 
                                 alt="<?= htmlspecialchars($row['nama_produk']) ?>">
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#productSlider" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon"></span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#productSlider" data-bs-slide="next">
                        <span class="carousel-control-next-icon"></span>
                    </button>
                </div>
            <?php else: ?>
                <!-- Single image dengan aspect ratio 1:1 -->
                <div class="rounded-3 overflow-hidden" style="position: relative; width: 100%; padding-bottom: 100%;">
                    <img src="assets/images/<?= htmlspecialchars($images[0] ?? '') ?>" 
                         style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover;" 
                         alt="<?= htmlspecialchars($row['nama_produk']) ?>">
                </div>
            <?php endif; ?>
        </div>
        <div class="col-md-6">
            <h2 class="fw-bold"><?= htmlspecialchars($row['nama_produk']) ?></h2>
            <div class="d-flex align-items-center gap-2 mb-2">
                <div class="text-warning">
                    <?php for($i=1; $i<=5; $i++): ?>
                        <?php if ($i <= round($avg_rating)): ?><i class="bi bi-star-fill"></i>
                        <?php elseif ($i - 0.5 <= $avg_rating): ?><i class="bi bi-star-half"></i>
                        <?php else: ?><i class="bi bi-star"></i><?php endif; ?>
                    <?php endfor; ?>
                </div>
                <span class="text-secondary">(<?= $avg_rating ?> / 5) · <?= $total_reviews ?> ulasan</span>
            </div>
            <h3 class="text-primary">Rp <?= number_format($row['harga'], 0, ',', '.') ?></h3>
            <p class="text-secondary"><i class="bi bi-box-seam"></i> Stok: <?= $habis ? '<span class="text-danger fw-bold">Habis</span>' : "<span class=\"text-success\">Tersedia ($stok item)</span>" ?></p>

            <!-- Spesifikasi -->
            <?php if (!empty($row['bahan']) || !empty($row['sablon']) || !empty($row['cutting']) || !empty($row['ukuran'])): ?>
            <div class="mt-3">
                <h5>Spesifikasi</h5>
                <table class="table table-sm table-borderless">
                    <?php if (!empty($row['bahan'])): ?>
                    <tr><td width="100"><strong>Bahan</strong></td><td><?= htmlspecialchars($row['bahan']) ?></td></tr>
                    <?php endif; ?>
                    <?php if (!empty($row['sablon'])): ?>
                    <tr><td><strong>Sablon</strong></td><td><?= htmlspecialchars($row['sablon']) ?></td></tr>
                    <?php endif; ?>
                    <?php if (!empty($row['cutting'])): ?>
                    <tr><td><strong>Cutting</strong></td><td><?= htmlspecialchars($row['cutting']) ?></td></tr>
                    <?php endif; ?>
                    <?php if (!empty($row['ukuran'])): ?>
                    <tr><td><strong>Ukuran Tersedia</strong></td><td><?= htmlspecialchars($row['ukuran']) ?></td></tr>
                    <?php endif; ?>
                </table>
            </div>
            <?php endif; ?>

            <p class="mt-3"><?= nl2br(htmlspecialchars($row['deskripsi'] ?? 'Deskripsi produk belum tersedia.')) ?></p>
            
            <div class="mt-4">
                <?php if (!$habis): ?>
                    <?php $ukuran_list = array_filter(array_map('trim', explode(',', $row['ukuran'] ?? ''))); ?>
                    <?php if (count($ukuran_list) > 0): ?>
                    <form method="GET" action="keranjang.php" id="formUkuran">
                        <input type="hidden" name="action" value="add">
                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                        
                        <label class="form-label fw-semibold">Pilih Ukuran</label>
                        <div class="btn-group d-flex flex-wrap mb-3" role="group">
                            <?php foreach($ukuran_list as $u): 
                                $val = trim($u);
                                $stok_u = $stok_ukuran[$val] ?? null;
                                $disabled = ($stok_u !== null && $stok_u <= 0);
                            ?>
                            <input type="radio" class="btn-check" name="ukuran" id="ukuran-<?= $val ?>" value="<?= $val ?>" autocomplete="off" required <?= $disabled ? 'disabled' : '' ?>>
                            <label class="btn btn-outline-dark btn-sm rounded-pill px-3 me-2 mb-2 <?= $disabled ? 'text-muted' : '' ?>" for="ukuran-<?= $val ?>">
                                <?= $val ?> <?= $disabled ? '<small>(Habis)</small>' : '' ?>
                            </label>
                            <?php endforeach; ?>
                        </div>
                        
                        <button type="submit" class="btn btn-dark btn-lg px-4">
                            <i class="bi bi-cart-plus"></i> Tambah ke Keranjang
                        </button>
                    </form>
                    <?php else: ?>
                    <a href="keranjang.php?action=add&id=<?= $row['id'] ?>&ukuran=" class="btn btn-dark btn-lg px-4">
                        <i class="bi bi-cart-plus"></i> Keranjang
                    </a>
                    <?php endif; ?>
                <?php else: ?>
                <button class="btn btn-secondary btn-lg px-4" disabled>Stok Habis</button>
                <?php endif; ?>
                
                <div class="mt-3">
                    <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="add_wishlist.php?action=<?= $is_wishlisted ? 'remove' : 'add' ?>&id=<?= $id ?>" class="btn btn-outline-danger btn-lg px-4">
                        <i class="bi bi-heart<?= $is_wishlisted ? '-fill' : '' ?>"></i> <?= $is_wishlisted ? 'Hapus dari Wishlist' : 'Simpan ke Wishlist' ?>
                    </a>
                    <?php else: ?>
                    <a href="login_user.php" class="btn btn-outline-danger btn-lg px-4"><i class="bi bi-heart"></i> Simpan</a>
                    <?php endif; ?>
                    <a href="index.php" class="btn btn-outline-secondary btn-lg px-4 ms-2">← Lanjut Belanja</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Ulasan (tidak berubah) -->
    <div class="row mt-5">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4><i class="bi bi-chat-square-text"></i> Ulasan Pembeli</h4>
                <?php if ($can_review): ?>
                    <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#reviewModal"><i class="bi bi-pencil-square"></i> Tulis Ulasan</button>
                <?php endif; ?>
            </div>
            <?php $reviews = mysqli_query($conn, "SELECT r.*, u.nama FROM reviews r JOIN users u ON r.user_id = u.id WHERE r.produk_id = $id ORDER BY r.created_at DESC"); ?>
            <?php if (mysqli_num_rows($reviews) > 0): ?>
                <div class="row g-3">
                    <?php while($rev = mysqli_fetch_assoc($reviews)): ?>
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <strong><?= htmlspecialchars($rev['nama']) ?></strong>
                                        <span class="text-warning ms-2">
                                            <?php for($i=1; $i<=5; $i++): ?><i class="bi bi-star<?= $i<=$rev['rating']?'-fill':'' ?>"></i><?php endfor; ?>
                                        </span>
                                    </div>
                                    <small class="text-muted"><?= date('d M Y', strtotime($rev['created_at'])) ?></small>
                                </div>
                                <p class="mt-2 mb-0"><?= nl2br(htmlspecialchars($rev['komentar'])) ?></p>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <div class="alert alert-light border">Belum ada ulasan.</div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php if ($can_review): ?>
<!-- Modal Ulasan -->
<div class="modal fade" id="reviewModal" tabindex="-1">
    <div class="modal-dialog"><form action="add_review.php" method="POST" class="modal-content p-3">
        <input type="hidden" name="produk_id" value="<?= $id ?>">
        <input type="hidden" name="pesanan_id" value="<?= $pesanan_id ?>">
        <h5 class="mb-3">Beri Ulasan</h5>
        <div class="mb-3"><label>Rating</label><select name="rating" class="form-select" required>
            <option value="5">★★★★★ (5)</option><option value="4">★★★★☆ (4)</option><option value="3">★★★☆☆ (3)</option><option value="2">★★☆☆☆ (2)</option><option value="1">★☆☆☆☆ (1)</option>
        </select></div>
        <div class="mb-3"><label>Komentar</label><textarea name="komentar" class="form-control" rows="3"></textarea></div>
        <button type="submit" name="submit_review" class="btn btn-dark">Kirim Ulasan</button>
    </form></div>
</div>
<?php endif; ?>

<?php include 'footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>