<?php
session_start();
include 'config/koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login_user.php");
    exit;
}

$id = (int)($_GET['id'] ?? 0);
if ($id == 0) {
    header("Location: orders.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$query = mysqli_query($conn, "SELECT * FROM pesanan WHERE id = $id AND user_id = $user_id");
$order = mysqli_fetch_assoc($query);

if (!$order) {
    echo "Pesanan tidak ditemukan.";
    exit;
}

// Tentukan langkah tracking
$steps = [
    ['status' => 'Menunggu Pembayaran', 'label' => 'Menunggu Pembayaran', 'date' => null],
    ['status' => 'Lunas', 'label' => 'Pembayaran Dikonfirmasi', 'date' => null],
    ['status' => 'Diproses', 'label' => 'Pesanan Diproses', 'date' => null],
    ['status' => 'Dikirim', 'label' => 'Pesanan Dikirim', 'date' => null],
    ['status' => 'Selesai', 'label' => 'Pesanan Selesai', 'date' => null]
];

$current_status = $order['status'];
if ($order['status_bayar'] == 'Lunas' && $current_status == 'Menunggu Pembayaran') {
    $current_status = 'Lunas';
}

$page_title = 'Lacak Pesanan · YESTEG';
include 'header.php';
include 'navbar.php';
?>

<div class="container mt-4 mb-5">
    <h3><i class="bi bi-truck"></i> Lacak Pesanan #<?= $order['kode_pesanan'] ?></h3>
    
    <div class="card shadow-sm mt-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-8">
                    <div class="tracking-timeline">
                        <?php 
                        $found = false;
                        foreach ($steps as $step): 
                            $is_active = false;
                            $is_done = false;
                            
                            if ($step['status'] == 'Lunas' && $order['status_bayar'] == 'Lunas') {
                                $is_done = true;
                            } elseif ($step['status'] == $order['status']) {
                                $is_active = true;
                                $found = true;
                            } elseif (!$found) {
                                $is_done = true;
                            }
                        ?>
                        <div class="d-flex mb-4">
                            <div class="me-3">
                                <?php if ($is_done): ?>
                                    <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center" style="width:40px;height:40px;">
                                        <i class="bi bi-check-lg"></i>
                                    </div>
                                <?php elseif ($is_active): ?>
                                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width:40px;height:40px;">
                                        <i class="bi bi-arrow-repeat"></i>
                                    </div>
                                <?php else: ?>
                                    <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center" style="width:40px;height:40px;">
                                        <i class="bi bi-clock"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div>
                                <h6 class="mb-0"><?= $step['label'] ?></h6>
                                <small class="text-muted">
                                    <?php if ($is_done || $is_active): ?>
                                        <?= date('d M Y H:i', strtotime($order['tanggal'])) ?>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </small>
                                <?php if ($step['status'] == 'Dikirim' && $order['kurir']): ?>
                                    <div class="mt-2">
                                        <span class="badge bg-light text-dark"><?= $order['kurir'] ?>: <?= $order['resi'] ?></span>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="border-start ps-3">
                        <h6>Informasi Pengiriman</h6>
                        <p class="mb-1"><strong>Penerima:</strong> <?= $order['nama'] ?></p>
                        <p class="mb-1"><strong>Alamat:</strong> <?= nl2br(htmlspecialchars($order['alamat'])) ?></p>
                        <p class="mb-1"><strong>Kurir:</strong> <?= $order['kurir'] ?? 'Belum dipilih' ?></p>
                        <p class="mb-1"><strong>No. Resi:</strong> <?= $order['resi'] ?? '-' ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>