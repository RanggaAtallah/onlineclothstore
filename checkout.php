<?php
session_start();
include 'config/koneksi.php';

if (empty($_SESSION['cart'])) {
    $_SESSION['message'] = "⛔ Keranjang kosong.";
    header("Location: index.php");
    exit;
}

$user = null;
$is_member = isset($_SESSION['user_id']);
if ($is_member) {
    $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $_SESSION['user_id']);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($res);
}

$subtotal_produk = 0;
$items = [];
foreach ($_SESSION['cart'] as $id => $qty) {
    $stmt = mysqli_prepare($conn, "SELECT nama_produk, harga, stok, gambar FROM produk WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $p = mysqli_fetch_assoc($res);
    if ($p) {
        $sub = $p['harga'] * $qty;
        $subtotal_produk += $sub;
        $ukuran = $_SESSION['cart_ukuran'][$id] ?? '';
        
        // Ambil stok per ukuran
        $stok_ukuran = null;
        if ($ukuran !== '') {
            $su = mysqli_query($conn, "SELECT stok FROM stok_ukuran WHERE produk_id = $id AND ukuran = '$ukuran'");
            if (mysqli_num_rows($su) > 0) {
                $stok_ukuran = mysqli_fetch_assoc($su)['stok'];
            }
        }

        $items[] = [
            'id' => $id,
            'nama' => $p['nama_produk'],
            'harga' => $p['harga'],
            'qty' => $qty,
            'subtotal' => $sub,
            'stok' => $p['stok'],
            'gambar' => $p['gambar'],
            'ukuran' => $ukuran,
            'stok_ukuran' => $stok_ukuran
        ];
    }
}

// Validasi stok sebelum checkout
foreach ($items as $item) {
    if ($item['ukuran'] !== '') {
        if ($item['stok_ukuran'] !== null && $item['stok_ukuran'] < $item['qty']) {
            $_SESSION['message'] = "❌ Stok ukuran {$item['ukuran']} untuk produk '{$item['nama']}' hanya tersisa {$item['stok_ukuran']}.";
            header("Location: keranjang.php");
            exit;
        }
    } else {
        if ($item['stok'] < $item['qty']) {
            $_SESSION['message'] = "❌ Stok produk '{$item['nama']}' hanya tersisa {$item['stok']}.";
            header("Location: keranjang.php");
            exit;
        }
    }
}

$diskon_nominal = $is_member ? floor($subtotal_produk * 0.15) : 0;
$total_setelah_diskon = $subtotal_produk - $diskon_nominal;

$page_title = 'Checkout · YESTEG';
include 'header.php';
include 'navbar.php';
?>

<div class="container mt-4 mb-5">
    <h2 class="mb-4"><i class="bi bi-bag-check"></i> Selesaikan Pesanan</h2>

    <?php if ($is_member): ?>
    <div class="alert alert-success"><i class="bi bi-tag"></i> Diskon member 15% aktif!</div>
    <?php else: ?>
    <div class="alert alert-info"><i class="bi bi-info-circle"></i> <a href="login_user.php">Login</a> untuk dapat diskon 15%.</div>
    <?php endif; ?>

    <div class="row g-4">
        <div class="col-md-7">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-bold">📋 Data Pengiriman</div>
                <div class="card-body">
                    <form action="proses_checkout.php" method="POST" id="checkoutForm">
                        <div class="mb-3"><label>Nama Lengkap *</label><input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($user['nama'] ?? '') ?>" required></div>
                        <div class="mb-3"><label>Email *</label><input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email'] ?? '') ?>" required></div>
                        <div class="mb-3"><label>Alamat Lengkap *</label><textarea name="alamat" class="form-control" rows="3" required><?= htmlspecialchars($user['alamat'] ?? '') ?></textarea></div>
                        <div class="mb-3"><label>Nomor HP *</label><input type="tel" name="no_hp" class="form-control" value="<?= htmlspecialchars($user['no_hp'] ?? '') ?>" required></div>
                        <div class="mb-3"><label>Kurir *</label><select name="kurir" id="kurirSelect" class="form-select" required><option value="">-- Pilih Kurir --</option><option value="JNE">JNE (Rp 10.000)</option><option value="J&T">J&T (Rp 10.000)</option><option value="SiCepat">SiCepat (Rp 10.000)</option></select><input type="hidden" name="ongkir" id="ongkirInput" value="0"></div>
                        <div class="mb-3"><label>Metode Pembayaran</label><select name="metode" class="form-select"><option value="QRIS">QRIS</option><option value="BCA Virtual Account">BCA Virtual Account</option><option value="BNI Virtual Account">BNI Virtual Account</option></select></div>
                        <input type="hidden" name="diskon" value="<?= $diskon_nominal ?>">
                        <div class="d-grid"><button type="submit" class="btn btn-dark btn-lg"><i class="bi bi-shield-check"></i> Buat Pesanan</button></div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-5">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-bold">🛍️ Ringkasan Belanja</div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <?php foreach ($items as $item): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-start">
                            <div class="d-flex align-items-center gap-2">
                                <img src="assets/images/<?= $item['gambar'] ?>" width="40" height="40" class="rounded">
                                <div>
                                    <span class="fw-semibold"><?= htmlspecialchars($item['nama']) ?></span>
                                    <?php if (!empty($item['ukuran'])): ?>
                                        <br><small class="text-muted">Ukuran: <?= htmlspecialchars($item['ukuran']) ?></small>
                                        <?php if ($item['stok_ukuran'] !== null): ?>
                                            <br><small class="text-<?= $item['stok_ukuran'] >= $item['qty'] ? 'success' : 'danger' ?>">Stok tersedia: <?= $item['stok_ukuran'] ?></small>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                    <span class="badge bg-secondary ms-2">x<?= $item['qty'] ?></span>
                                </div>
                            </div>
                            <span>Rp <?= number_format($item['subtotal'],0,',','.') ?></span>
                        </li>
                        <?php endforeach; ?>
                        <li class="list-group-item d-flex justify-content-between"><span>Subtotal</span> Rp <?= number_format($subtotal_produk,0,',','.') ?></li>
                        <?php if ($is_member): ?>
                        <li class="list-group-item d-flex justify-content-between text-success"><span>Diskon 15%</span> -Rp <?= number_format($diskon_nominal,0,',','.') ?></li>
                        <?php endif; ?>
                        <li class="list-group-item d-flex justify-content-between"><span>Ongkir</span> <span id="displayOngkir">Rp 0</span></li>
                        <li class="list-group-item d-flex justify-content-between fw-bold"><span>Total</span> <span id="displayTotal">Rp <?= number_format($total_setelah_diskon,0,',','.') ?></span></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
const kurirSelect = document.getElementById('kurirSelect');
const ongkirInput = document.getElementById('ongkirInput');
const displayOngkir = document.getElementById('displayOngkir');
const displayTotal = document.getElementById('displayTotal');
const subtotalSetelahDiskon = <?= $total_setelah_diskon ?>;
function f(x) { return 'Rp ' + x.toLocaleString('id-ID'); }
function updateTotal() { const o = parseInt(ongkirInput.value)||0; displayOngkir.textContent = f(o); displayTotal.textContent = f(subtotalSetelahDiskon + o); }
kurirSelect.addEventListener('change', function() { ongkirInput.value = this.value ? 10000 : 0; updateTotal(); });
document.getElementById('checkoutForm').addEventListener('submit', function(e) {
    const hp = document.querySelector('input[name="no_hp"]').value.trim();
    if (!/^[0-9+\-\s]{10,15}$/.test(hp)) { e.preventDefault(); alert('Nomor HP tidak valid'); }
    if (!kurirSelect.value) { e.preventDefault(); alert('Pilih kurir'); }
});
</script>
<?php include 'footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>