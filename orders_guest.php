<?php
session_start();
include 'config/koneksi.php';

$email = '';
$orders = [];
$error = '';

if (isset($_POST['cari'])) {
    $email = trim($_POST['email']);
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Format email tidak valid.";
    } else {
        $email_escaped = mysqli_real_escape_string($conn, $email);
        $result = mysqli_query($conn, "SELECT * FROM pesanan WHERE email = '$email_escaped' AND user_id IS NULL ORDER BY id DESC");
        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                $orders[] = $row;
            }
        }
    }
}

// Cek apakah ada pesan dari proses_terima_guest
$msg = $_SESSION['message'] ?? '';
if ($msg) {
    unset($_SESSION['message']);
}

$page_title = 'Pesanan Saya (Guest) · YESTEG';
include 'header.php';
include 'navbar.php';
?>

<div class="container mt-4 mb-5">
    <h2 class="mb-4"><i class="bi bi-box-seam"></i> Pesanan Saya</h2>
    <p class="text-muted">Masukkan email yang Anda gunakan saat checkout untuk melihat semua pesanan.</p>

    <?php if ($msg): ?>
        <div class="alert alert-success"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

    <div class="row justify-content-center mb-4">
        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <form method="POST">
                        <div class="input-group">
                            <input type="email" name="email" class="form-control" placeholder="email@anda.com" value="<?= htmlspecialchars($email) ?>" required>
                            <button type="submit" name="cari" class="btn btn-dark">Cari</button>
                        </div>
                        <?php if ($error): ?>
                            <div class="text-danger small mt-2"><?= $error ?></div>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <?php if (!empty($orders)): ?>
        <div class="row">
            <?php foreach ($orders as $order): 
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
                        <div><strong><?= $order['kode_pesanan'] ?></strong> <span class="text-muted ms-3"><?= date('d M Y H:i', strtotime($order['tanggal'])) ?></span></div>
                        <span class="badge bg-<?= $status_bayar == 'Lunas' ? 'success' : 'warning' ?>"><?= $status_bayar ?></span>
                    </div>
                    <div class="card-body">
                        <div class="mb-4">
                            <div class="d-flex justify-content-between mb-2 small"><span>Menunggu Bayar</span><span>Diproses</span><span>Dikirim</span><span>Selesai</span></div>
                            <div class="progress" style="height:8px"><div class="progress-bar bg-dark" style="width:<?= $progress ?>%"></div></div>
                            <p class="mt-2"><strong>Status:</strong> <?= $status ?> <?php if ($order['kurir'] && $order['resi']): ?><br><small>Kurir: <?= $order['kurir'] ?> | Resi: <?= $order['resi'] ?></small><?php endif; ?></p>
                        </div>
                        <div class="row">
                            <div class="col-md-8">
                                <?php
                                $detail = mysqli_query($conn, "SELECT dp.*, p.nama_produk, p.gambar FROM detail_pesanan dp JOIN produk p ON dp.produk_id = p.id WHERE dp.pesanan_id = " . $order['id']);
                                ?>
                                <table class="table table-sm">
                                    <thead><tr><th>Produk</th><th>Qty</th><th>Ukuran</th><th>Harga</th><th>Subtotal</th></tr></thead>
                                    <tbody>
                                    <?php while($item = mysqli_fetch_assoc($detail)): ?>
                                    <tr>
                                        <td><img src="assets/images/<?= $item['gambar'] ?>" width="30" class="me-2"><?= $item['nama_produk'] ?></td>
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
                                <?php $subtotal_produk = $order['total'] - $order['ongkir'] + $order['diskon']; ?>
                                <p><strong>Subtotal Produk:</strong> Rp <?= number_format($subtotal_produk) ?></p>
                                <?php if ($order['diskon'] > 0): ?><p class="text-success"><strong>Diskon 15%:</strong> - Rp <?= number_format($order['diskon']) ?></p><?php endif; ?>
                                <p><strong>Ongkir (<?= $order['kurir'] ?>):</strong> Rp <?= number_format($order['ongkir']) ?></p>
                                <p><strong>Total Bayar:</strong> Rp <?= number_format($order['total']) ?></p>
                                <p><strong>Metode:</strong> <?= $order['metode'] ?></p>
                                <p><strong>Penerima:</strong><br><?= htmlspecialchars($order['nama']) ?><br><?= nl2br(htmlspecialchars($order['alamat'])) ?><br><?= $order['no_hp'] ?></p>
                                <div class="d-flex gap-2 mt-3">
                                    <a href="invoice_user.php?id=<?= $order['id'] ?>" target="_blank" class="btn btn-outline-secondary btn-sm"><i class="bi bi-printer"></i> Invoice</a>
                                    <?php if ($order['status'] == 'Dikirim'): ?>
                                    <!-- Tombol Pesanan Diterima untuk guest -->
                                    <a href="proses_terima_guest.php?kode=<?= urlencode($order['kode_pesanan']) ?>&email=<?= urlencode($email) ?>" class="btn btn-success btn-sm" onclick="return confirm('Konfirmasi pesanan sudah diterima?')"><i class="bi bi-check-circle"></i> Pesanan Diterima</a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php elseif ($email != '' && empty($orders)): ?>
        <div class="alert alert-info">Tidak ada pesanan dengan email tersebut.</div>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>