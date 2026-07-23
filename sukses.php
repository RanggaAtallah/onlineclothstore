<?php
session_start();
include 'config/koneksi.php';

$id = (int)($_GET['id'] ?? 0);
if ($id == 0) {
    // Jika tidak ada id, coba ambil dari session (jika ada)
    if (isset($_SESSION['pesanan_selesai']['id'])) {
        $id = (int)$_SESSION['pesanan_selesai']['id'];
    } else {
        header("Location: index.php");
        exit;
    }
}

$res = mysqli_query($conn, "SELECT * FROM pesanan WHERE id = $id");
$order = mysqli_fetch_assoc($res);
if (!$order) {
    header("Location: index.php");
    exit;
}

$page_title = 'Pesanan Berhasil · YESTEG';
include 'header.php';
include 'navbar.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 text-center">
            <div class="card border-0 shadow-lg">
                <div class="card-body p-5">
                    <i class="bi bi-check-circle-fill text-success display-1"></i>
                    <h2 class="mt-3">Pesanan Berhasil!</h2>
                    <p class="lead">Terima kasih telah berbelanja di YESTEG.</p>
                    <hr>
                    <div class="text-start bg-light p-3 rounded">
                        <p><strong>Kode Pesanan:</strong> <?= htmlspecialchars($order['kode_pesanan']) ?></p>
                        <p><strong>Total Pembayaran:</strong> Rp <?= number_format($order['total'], 0, ',', '.') ?></p>
                        <p><strong>Metode:</strong> <?= htmlspecialchars($order['metode']) ?></p>
                        <p><strong>Kurir:</strong> <?= htmlspecialchars($order['kurir']) ?></p>
                        <p><strong>Status Bayar:</strong> 
                            <span class="badge bg-<?= $order['status_bayar'] == 'Lunas' ? 'success' : 'warning' ?>">
                                <?= htmlspecialchars($order['status_bayar']) ?>
                            </span>
                        </p>
                        <p><strong>Status Pesanan:</strong> <?= htmlspecialchars($order['status']) ?></p>
                    </div>
                    <a href="index.php" class="btn btn-dark mt-4">Kembali ke Beranda</a>
                    <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="orders.php" class="btn btn-outline-secondary mt-4 ms-2">Lihat Pesanan Saya</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>