<?php
session_start();
include 'config/koneksi.php';   // Path yang benar untuk file di root project

if (!isset($_SESSION['user_id'])) {
    header("Location: login_user.php");
    exit;
}

$id = (int)($_GET['id'] ?? 0);
$user_id = $_SESSION['user_id'];
$query = mysqli_query($conn, "SELECT * FROM pesanan WHERE id = $id AND user_id = $user_id");
$order = mysqli_fetch_assoc($query);

if (!$order) {
    echo "Pesanan tidak ditemukan.";
    exit;
}

// Ambil detail item
$detail = mysqli_query($conn, 
    "SELECT dp.*, p.nama_produk, p.gambar 
     FROM detail_pesanan dp 
     JOIN produk p ON dp.produk_id = p.id 
     WHERE dp.pesanan_id = $id"
);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Invoice #<?= $order['kode_pesanan'] ?> · YESTEG</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #fff; padding: 30px; }
        .invoice-box { max-width: 800px; margin: auto; border: 1px solid #eee; padding: 20px; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
<div class="invoice-box">
    <div class="d-flex justify-content-between mb-4">
        <h2>INVOICE</h2>
        <h4>YESTEG</h4>
    </div>
    <hr>
    <div class="row mb-3">
        <div class="col-6">
            <strong>Kode Pesanan:</strong> <?= $order['kode_pesanan'] ?><br>
            <strong>Tanggal:</strong> <?= date('d F Y H:i', strtotime($order['tanggal'])) ?><br>
            <strong>Status:</strong> <?= $order['status'] ?>
        </div>
        <div class="col-6 text-end">
            <strong>Kepada:</strong><br>
            <?= htmlspecialchars($order['nama']) ?><br>
            <?= nl2br(htmlspecialchars($order['alamat'])) ?><br>
            <?= $order['no_hp'] ?>
        </div>
    </div>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Produk</th>
                <th>Qty</th>
                <th>Ukuran</th>
                <th>Harga Satuan</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $subtotal_produk = 0;
            while ($item = mysqli_fetch_assoc($detail)): 
                $subtotal_produk += $item['subtotal'];
            ?>
            <tr>
                <td>
                    <img src="assets/images/<?= $item['gambar'] ?>" width="40" class="me-2">
                    <?= $item['nama_produk'] ?>
                </td>
                <td><?= $item['qty'] ?></td>
                <td><?= htmlspecialchars($item['ukuran'] ?? '-') ?></td>
                <td>Rp <?= number_format($item['harga_satuan']) ?></td>
                <td>Rp <?= number_format($item['subtotal']) ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="4" class="text-end">Subtotal Produk</th>
                <td>Rp <?= number_format($subtotal_produk) ?></td>
            </tr>
            <?php if ($order['diskon'] > 0): ?>
            <tr>
                <th colspan="4" class="text-end text-success">Diskon Member 15%</th>
                <td>- Rp <?= number_format($order['diskon']) ?></td>
            </tr>
            <?php endif; ?>
            <tr>
                <th colspan="4" class="text-end">Ongkir (<?= $order['kurir'] ?>)</th>
                <td>Rp <?= number_format($order['ongkir']) ?></td>
            </tr>
            <tr>
                <th colspan="4" class="text-end">Total Bayar</th>
                <td>Rp <?= number_format($order['total']) ?></td>
            </tr>
        </tfoot>
    </table>

    <div class="mt-3">
        <p><strong>Metode Pembayaran:</strong> <?= $order['metode'] ?></p>
        <p><strong>Status Bayar:</strong> <?= $order['status_bayar'] ?? 'Menunggu' ?></p>
    </div>

    <button class="btn btn-dark no-print mt-3" onclick="window.print()">Cetak Invoice</button>
</div>
</body>
</html>