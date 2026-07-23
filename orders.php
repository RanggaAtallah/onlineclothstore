<?php
session_start();
include 'config/koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login_user.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$orders = mysqli_query($conn, "SELECT * FROM pesanan WHERE user_id = $user_id ORDER BY id DESC");

$page_title = 'Pesanan Saya · YESTEG';
include 'header.php';
include 'navbar.php';
?>

<div class="container mt-4 mb-5">
    <h3 class="mb-4"><i class="bi bi-box-seam"></i> Riwayat Pesanan Saya</h3>

    <?php if (mysqli_num_rows($orders) == 0): ?>
        <div class="alert alert-info">Anda belum memiliki pesanan.</div>
    <?php else: ?>
        <div class="row">
            <?php while ($order = mysqli_fetch_assoc($orders)): 
                $status = $order['status'];
                $status_bayar = $order['status_bayar'] ?? 'Menunggu';
                $progress = 0;
                if ($status_bayar == 'Lunas') $progress = 25;
                if ($status == 'Diproses') $progress = 50;
                if ($status == 'Dikirim') $progress = 75;
                if ($status == 'Selesai') $progress = 100;
            ?>
            <div class="col-12 mb-4">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white d-flex justify-content-between">
                        <div>
                            <strong><?= $order['kode_pesanan'] ?></strong>
                            <span class="text-muted ms-3"><?= date('d M Y H:i', strtotime($order['tanggal'])) ?></span>
                        </div>
                        <span class="badge bg-<?= $status_bayar == 'Lunas' ? 'success' : 'warning' ?>">
                            <?= $status_bayar ?>
                        </span>
                    </div>
                    <div class="card-body">
                        <!-- Progress bar -->
                        <div class="mb-4">
                            <div class="d-flex justify-content-between mb-2 small">
                                <span>Menunggu Bayar</span><span>Diproses</span><span>Dikirim</span><span>Selesai</span>
                            </div>
                            <div class="progress" style="height:8px">
                                <div class="progress-bar bg-dark" style="width:<?= $progress ?>%"></div>
                            </div>
                            <p class="mt-2">
                                <strong>Status:</strong> <?= $status ?>
                                <?php if ($order['kurir'] && $order['resi']): ?>
                                    <br><small>Kurir: <?= $order['kurir'] ?> | Resi: <?= $order['resi'] ?></small>
                                <?php endif; ?>
                            </p>
                        </div>

                        <div class="row">
                            <div class="col-md-8">
                                <?php
                                $detail = mysqli_query($conn, 
                                    "SELECT dp.*, p.nama_produk, p.gambar 
                                     FROM detail_pesanan dp 
                                     JOIN produk p ON dp.produk_id = p.id 
                                     WHERE dp.pesanan_id = " . $order['id']
                                );
                                $first_produk_id = null;
                                ?>
                                <table class="table table-sm">
                                    <thead><tr><th>Produk</th><th>Qty</th><th>Ukuran</th><th>Harga</th><th>Subtotal</th></tr></thead>
                                    <tbody>
                                    <?php while($item = mysqli_fetch_assoc($detail)): 
                                        if (!$first_produk_id) $first_produk_id = $item['produk_id'];
                                    ?>
                                    <tr>
                                        <td>
                                            <img src="assets/images/<?= $item['gambar'] ?>" width="30" class="me-2">
                                            <?= $item['nama_produk'] ?>
                                        </td>
                                        <td><?= $item['qty'] ?></td>
                                        <td><?= htmlspecialchars($item['ukuran'] ?? '-') ?></td>
                                        <td>Rp <?= number_format($item['harga_satuan']) ?></td>
                                        <td>Rp <?= number_format($item['subtotal']) ?></td>
                                    </tr>
                                    <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                            <div class="col-md-4 border-start">
                                <?php
                                $subtotal_produk = $order['total'] - $order['ongkir'] + $order['diskon'];
                                ?>
                                <p><strong>Subtotal Produk:</strong> Rp <?= number_format($subtotal_produk) ?></p>
                                <?php if ($order['diskon'] > 0): ?>
                                <p class="text-success"><strong>Diskon 15%:</strong> - Rp <?= number_format($order['diskon']) ?></p>
                                <?php endif; ?>
                                <p><strong>Ongkir (<?= $order['kurir'] ?>):</strong> Rp <?= number_format($order['ongkir']) ?></p>
                                <p><strong>Total Bayar:</strong> Rp <?= number_format($order['total']) ?></p>
                                <p><strong>Metode:</strong> <?= $order['metode'] ?></p>

                                <div class="d-flex flex-wrap gap-2 mt-3">
                                    <a href="track.php?id=<?= $order['id'] ?>" class="btn btn-outline-dark btn-sm"><i class="bi bi-truck"></i> Lacak</a>
                                    <a href="invoice_user.php?id=<?= $order['id'] ?>" target="_blank" class="btn btn-outline-secondary btn-sm"><i class="bi bi-printer"></i> Invoice</a>
                                    <?php if ($order['status'] == 'Dikirim'): ?>
                                    <a href="proses_terima.php?id=<?= $order['id'] ?>" class="btn btn-success btn-sm" onclick="return confirm('Konfirmasi pesanan sudah diterima?')"><i class="bi bi-check-circle"></i> Pesanan Diterima</a>
                                    <?php endif; ?>

                                    <?php if ($order['status'] == 'Selesai' && $first_produk_id): ?>
                                        <?php
                                        $review_check = mysqli_query($conn, 
                                            "SELECT id FROM reviews WHERE user_id = $user_id AND produk_id = $first_produk_id AND pesanan_id = {$order['id']}"
                                        );
                                        $has_reviewed = mysqli_num_rows($review_check) > 0;
                                        ?>
                                        <?php if (!$has_reviewed): ?>
                                            <a href="detail.php?id=<?= $first_produk_id ?>" class="btn btn-outline-warning btn-sm"><i class="bi bi-star"></i> Beri Ulasan</a>
                                        <?php else: ?>
                                            <span class="badge bg-success"><i class="bi bi-check-lg"></i> Telah Diulas</span>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </div>
                            </div>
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