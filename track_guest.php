<?php
session_start();
include 'config/koneksi.php';

$kode  = isset($_GET['kode']) ? mysqli_real_escape_string($conn, $_GET['kode']) : '';
$email = isset($_GET['email']) ? mysqli_real_escape_string($conn, $_GET['email']) : '';
$order = null;
$error = '';
$items = [];

if ($kode != '' && $email != '') {
    // Cari pesanan guest berdasarkan kode dan email (user_id IS NULL)
    $query = "SELECT * FROM pesanan WHERE kode_pesanan = '$kode' AND email = '$email' AND user_id IS NULL";
    $result = mysqli_query($conn, $query);
    if (mysqli_num_rows($result) == 1) {
        $order = mysqli_fetch_assoc($result);
        // Ambil detail item
        $detail = mysqli_query($conn,
            "SELECT dp.*, p.nama_produk, p.gambar 
             FROM detail_pesanan dp 
             JOIN produk p ON dp.produk_id = p.id 
             WHERE dp.pesanan_id = " . $order['id']
        );
        while ($item = mysqli_fetch_assoc($detail)) {
            $items[] = $item;
        }
    } else {
        $error = "Pesanan tidak ditemukan. Periksa kembali kode dan email Anda.";
    }
}

$page_title = 'Lacak Pesanan · YESTEG';
include 'header.php';
include 'navbar.php';
?>

<div class="container mt-4 mb-5">
    <h2 class="mb-4"><i class="bi bi-search"></i> Lacak Pesanan</h2>

    <?php if (!$order): ?>
        <!-- Form pencarian jika belum ada data -->
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-4">
                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?= $error ?></div>
                        <?php endif; ?>
                        <form method="GET" action="track_guest.php">
                            <div class="mb-3">
                                <label class="form-label">Kode Pesanan</label>
                                <input type="text" name="kode" class="form-control" placeholder="Contoh: YST250101ABC" value="<?= htmlspecialchars($kode) ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" placeholder="email@anda.com" value="<?= htmlspecialchars($email) ?>" required>
                            </div>
                            <button type="submit" class="btn btn-dark w-100"><i class="bi bi-search"></i> Cari Pesanan</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    <?php else: ?>
        <!-- Tampilkan tracking jika pesanan ditemukan -->
        <?php
        $status = $order['status'];
        $status_bayar = $order['status_bayar'] ?? 'Menunggu';
        $progress = 0;
        if ($status_bayar == 'Lunas') $progress = 25;
        if ($status == 'Diproses') $progress = 50;
        if ($status == 'Dikirim') $progress = 75;
        if ($status == 'Selesai') $progress = 100;
        ?>
        <div class="mb-3">
            <a href="orders_guest.php" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Kembali ke Pesanan Saya</a>
        </div>
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white d-flex justify-content-between">
                <div>
                    <strong><?= $order['kode_pesanan'] ?></strong>
                    <span class="text-muted ms-3"><?= date('d M Y H:i', strtotime($order['tanggal'])) ?></span>
                </div>
                <span class="badge bg-<?= $status_bayar == 'Lunas' ? 'success' : 'warning' ?>"><?= $status_bayar ?></span>
            </div>
            <div class="card-body">
                <!-- Progress Tracking -->
                <div class="mb-4">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="small">Menunggu Bayar</span>
                        <span class="small">Diproses</span>
                        <span class="small">Dikirim</span>
                        <span class="small">Selesai</span>
                    </div>
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar bg-dark" role="progressbar" style="width: <?= $progress ?>%;"></div>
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
                        <h6>Detail Produk</h6>
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead><tr><th>Produk</th><th>Qty</th><th>Ukuran</th><th>Harga</th><th>Subtotal</th></tr></thead>
                                <tbody>
                                    <?php foreach ($items as $item): ?>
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
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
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
                        <hr>
                        <p><strong>Penerima:</strong><br>
                            <?= htmlspecialchars($order['nama']) ?><br>
                            <?= nl2br(htmlspecialchars($order['alamat'])) ?><br>
                            <?= $order['no_hp'] ?>
                        </p>
                        <a href="invoice_user.php?id=<?= $order['id'] ?>" target="_blank" class="btn btn-outline-secondary btn-sm mt-2"><i class="bi bi-printer"></i> Invoice</a>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>