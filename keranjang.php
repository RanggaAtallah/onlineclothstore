<?php
session_start();
include 'config/koneksi.php';

// Proses tambah item ke keranjang (dengan ukuran)
if (isset($_GET['action']) && $_GET['action'] == 'add' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $ukuran = $_GET['ukuran'] ?? '';
    
    $stmt = mysqli_prepare($conn, "SELECT stok FROM produk WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $produk = mysqli_fetch_assoc($result);
    
    $stok = $produk['stok'] ?? 0;
    if ($stok > 0) {
        $new_qty = isset($_SESSION['cart'][$id]) ? $_SESSION['cart'][$id] + 1 : 1;
        if ($new_qty <= $stok) {
            $_SESSION['cart'][$id] = $new_qty;
            $_SESSION['cart_ukuran'][$id] = $ukuran; // Simpan ukuran
            $_SESSION['message'] = "✅ Produk ditambahkan ke keranjang.";
        } else {
            $_SESSION['message'] = "⚠️ Stok hanya tersedia $stok item.";
        }
    } else {
        $_SESSION['message'] = "❌ Stok produk habis.";
    }
    header("Location: keranjang.php");
    exit;
}

// Cek dan sesuaikan qty dengan stok terbaru
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $id => $qty) {
        $stmt = mysqli_prepare($conn, "SELECT stok FROM produk WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $stok = mysqli_fetch_assoc($res)['stok'] ?? 0;
        if ($stok < $qty) {
            $_SESSION['cart'][$id] = $stok;
            $_SESSION['message'] = "⚠️ Stok beberapa produk berubah, jumlah disesuaikan.";
        }
        if ($stok == 0) {
            unset($_SESSION['cart'][$id]);
            unset($_SESSION['cart_ukuran'][$id]);
            $_SESSION['message'] = "⚠️ Produk yang habis dihapus dari keranjang.";
        }
    }
}

$cart_count = isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;
$page_title = 'Keranjang Belanja · YESTEG';
include 'header.php';
include 'navbar.php';
?>

<div class="container mt-4 mb-5">
    <h2 class="mb-4"><i class="bi bi-cart3"></i> Keranjang Belanja</h2>

    <?php if (isset($_SESSION['message'])): ?>
    <div class="alert alert-info alert-dismissible fade show" role="alert">
        <?= $_SESSION['message']; unset($_SESSION['message']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <?php if (!empty($_SESSION['cart'])): ?>
    <form action="update_cart.php" method="POST">
        <div class="table-responsive">
            <table class="table align-middle bg-white shadow-sm rounded-3 overflow-hidden">
                <thead class="table-light"><tr><th>Produk</th><th>Harga</th><th>Jumlah</th><th>Subtotal</th><th></th></tr></thead>
                <tbody>
                    <?php 
                    $total = 0;
                    foreach ($_SESSION['cart'] as $id => $qty):
                        $stmt = mysqli_prepare($conn, "SELECT nama_produk, harga, gambar, stok FROM produk WHERE id = ?");
                        mysqli_stmt_bind_param($stmt, "i", $id);
                        mysqli_stmt_execute($stmt);
                        $res = mysqli_stmt_get_result($stmt);
                        $p = mysqli_fetch_assoc($res);
                        if (!$p) continue;
                        
                        $subtotal = $p['harga'] * $qty;
                        $total += $subtotal;
                        $max_stok = $p['stok'] ?? 0;
                        $ukuran_item = $_SESSION['cart_ukuran'][$id] ?? '';
                    ?>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <img src="assets/images/<?= htmlspecialchars($p['gambar']) ?>" 
                                     width="60" height="60" class="rounded object-fit-cover"
                                     onerror="this.src='assets/images/placeholder.jpg'">
                                <div>
                                    <span class="fw-semibold"><?= htmlspecialchars($p['nama_produk']) ?></span>
                                    <?php if ($ukuran_item): ?>
                                        <br><small class="text-muted">Ukuran: <?= htmlspecialchars($ukuran_item) ?></small>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </td>
                        <td>Rp <?= number_format($p['harga'], 0, ',', '.') ?></td>
                        <td>
                            <input type="number" name="qty[<?= $id ?>]" value="<?= $qty ?>" 
                                   min="1" max="<?= $max_stok ?>" class="form-control form-control-sm" style="width:80px;"
                                   onchange="if(this.value > <?= $max_stok ?>) { alert('Stok hanya tersedia <?= $max_stok ?> item.'); this.value = <?= $max_stok ?>; }">
                        </td>
                        <td>Rp <?= number_format($subtotal, 0, ',', '.') ?></td>
                        <td>
                            <a href="update_cart.php?remove=<?= $id ?>" 
                               class="btn btn-sm btn-outline-danger" 
                               onclick="return confirm('Hapus item ini?')">
                                <i class="bi bi-trash3"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot class="table-group-divider">
                    <tr>
                        <td colspan="3" class="text-end fw-bold fs-5">Total Belanja:</td>
                        <td class="fw-bold fs-5 text-primary">Rp <?= number_format($total, 0, ',', '.') ?></td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>
        
        <div class="d-flex justify-content-between mt-3">
            <div>
                <a href="index.php" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Lanjut Belanja
                </a>
                <a href="update_cart.php?clear=1" class="btn btn-outline-danger ms-2" 
                   onclick="return confirm('Bersihkan semua isi keranjang?')">
                    <i class="bi bi-cart-x"></i> Kosongkan
                </a>
            </div>
            <div>
                <button type="submit" name="update" class="btn btn-outline-primary me-2">
                    <i class="bi bi-arrow-repeat"></i> Update Keranjang
                </button>
                <a href="checkout.php" class="btn btn-success">
                    <i class="bi bi-credit-card"></i> Checkout Sekarang
                </a>
            </div>
        </div>
    </form>
    <?php else: ?>
    <div class="text-center py-5">
        <i class="bi bi-cart-x display-1 text-muted"></i>
        <h4 class="mt-3">Keranjang kamu kosong nih</h4>
        <p class="text-secondary">Yuk, mulai belanja koleksi terbaru kami!</p>
        <a href="index.php" class="btn btn-dark mt-2">Jelajahi Produk</a>
    </div>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>