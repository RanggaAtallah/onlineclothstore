<?php
session_start();
if (!isset($_SESSION['pesanan_selesai'])) {
    // Jika tidak ada session, kembalikan ke index atau tampilkan pesan
    $_SESSION['message'] = "Tidak ada pesanan yang sedang diproses.";
    header("Location: index.php");
    exit;
}
$data = $_SESSION['pesanan_selesai'];

$page_title = 'Pembayaran · YESTEG';
include 'header.php';
include 'navbar.php';
?>

<div class="container mt-4 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h4 class="mb-0"><i class="bi bi-credit-card"></i> Instruksi Pembayaran</h4>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <strong>Kode Pesanan:</strong> <?= htmlspecialchars($data['kode']) ?><br>
                        <strong>Total Pembayaran:</strong> Rp <?= number_format($data['total'], 0, ',', '.') ?>
                    </div>

                    <?php if ($data['metode'] == 'QRIS'): ?>
                        <!-- Simulasi QRIS -->
                        <div class="text-center py-4">
                            <h5>Scan QR Code di Bawah Ini</h5>
                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=YESTEG-<?= urlencode($data['kode']) ?>" 
                                 alt="QRIS YESTEG" class="img-fluid border p-2 rounded">
                            <p class="mt-3 text-muted">Gunakan aplikasi e-wallet atau mobile banking untuk scan QRIS</p>
                            <hr>
                            <p><strong>NMID:</strong> YESTEG01<br><strong>Merchant:</strong> YESTEG Official Store</p>
                        </div>
                    <?php else: ?>
                        <!-- Simulasi Virtual Account -->
                        <?php
                        $bank = str_replace(' Virtual Account', '', $data['metode']);
                        $va_number = '8123' . rand(10000000, 99999999);
                        ?>
                        <div class="py-3">
                            <h5>Virtual Account <?= htmlspecialchars($bank) ?></h5>
                            <div class="bg-light p-4 rounded text-center my-3">
                                <h3 class="fw-bold mb-0"><?= $va_number ?></h3>
                                <small class="text-muted">Nomor Virtual Account</small>
                            </div>
                            <p><strong>Atas Nama:</strong> YESTEG Official</p>
                            <p><strong>Total Tagihan:</strong> Rp <?= number_format($data['total'], 0, ',', '.') ?></p>
                            <hr>
                            <small class="text-muted">*Klik tombol di bawah untuk konfirmasi pembayaran otomatis </small>
                        </div>
                    <?php endif; ?>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                        <a href="cek_pembayaran.php?id=<?= $data['id'] ?>" class="btn btn-success">
                            <i class="bi bi-check-circle"></i> Konfirmasi Pembayaran
                        </a>
                        <a href="index.php" class="btn btn-outline-secondary">Kembali Belanja</a>
                    </div>
                    <p class="text-muted small mt-3">*Verifikasi dilakukan otomatis oleh payment gateway.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>