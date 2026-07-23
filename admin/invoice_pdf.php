<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$id = (int)($_GET['id'] ?? 0);
if ($id == 0) { echo "ID pesanan tidak valid."; exit; }

$query = mysqli_query($conn, "SELECT p.*, u.nama as member_nama FROM pesanan p LEFT JOIN users u ON p.user_id = u.id WHERE p.id = $id");
$order = mysqli_fetch_assoc($query);
if (!$order) { echo "Pesanan tidak ditemukan."; exit; }

$detail = mysqli_query($conn, "SELECT dp.*, pr.nama_produk, pr.gambar FROM detail_pesanan dp JOIN produk pr ON dp.produk_id = pr.id WHERE dp.pesanan_id = $id");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8"><title>Invoice #<?= $order['kode_pesanan'] ?> - YESTEG</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #fff; padding: 30px; font-family: 'Inter', sans-serif; }
        .invoice-box { max-width: 900px; margin: auto; border: 1px solid #ddd; padding: 25px; }
        @media print { body { padding: 0; } .invoice-box { border: none; padding: 0; } .no-print { display: none; } }
    </style>
</head>
<body>
<div class="invoice-box">
    <div class="d-flex justify-content-between mb-4"><h2>INVOICE</h2><h4>YESTEG</h4></div>
    <hr>
    <div class="row mb-4">
        <div class="col-6"><strong>Kode Pesanan:</strong> <?= $order['kode_pesanan'] ?><br><strong>Tanggal:</strong> <?= date('d F Y H:i', strtotime($order['tanggal'])) ?><br><strong>Status:</strong> <?= $order['status'] ?><br><strong>Status Bayar:</strong> <?= $order['status_bayar'] ?? 'Menunggu' ?></div>
        <div class="col-6 text-end"><strong>Pelanggan:</strong><br><?= htmlspecialchars($order['nama']) ?><br><?= nl2br(htmlspecialchars($order['alamat'])) ?><br><?= $order['no_hp'] ?><br><?= $order['email'] ?><br><?= $order['member_nama'] ? 'Member: '.htmlspecialchars($order['member_nama']) : '' ?></div>
    </div>
    <table class="table table-bordered">
        <thead><tr><th>Produk</th><th>Qty</th><th>Ukuran</th><th>Harga Satuan</th><th>Subtotal</th></tr></thead>
        <tbody>
            <?php while($item = mysqli_fetch_assoc($detail)): ?>
            <tr>
                <td><?= htmlspecialchars($item['nama_produk']) ?></td>
                <td><?= $item['qty'] ?></td>
                <td><?= htmlspecialchars($item['ukuran'] ?? '-') ?></td>
                <td>Rp <?= number_format($item['harga_satuan']) ?></td>
                <td>Rp <?= number_format($item['subtotal']) ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
        <tfoot>
            <tr><th colspan="4" class="text-end">Subtotal</th><td>Rp <?= number_format($order['total'] - $order['ongkir'] + $order['diskon']) ?></td></tr>
            <?php if($order['diskon'] > 0): ?><tr><th colspan="4" class="text-end">Diskon Member</th><td>- Rp <?= number_format($order['diskon']) ?></td></tr><?php endif; ?>
            <tr><th colspan="4" class="text-end">Ongkir (<?= $order['kurir'] ?>)</th><td>Rp <?= number_format($order['ongkir']) ?></td></tr>
            <tr><th colspan="4" class="text-end">Total Bayar</th><td>Rp <?= number_format($order['total']) ?></td></tr>
        </tfoot>
    </table>
    <div class="row mt-4">
        <div class="col-6"><strong>Metode Pembayaran:</strong> <?= $order['metode'] ?></div>
        <div class="col-6 text-end"><strong>Kurir:</strong> <?= $order['kurir'] ?><br><strong>No. Resi:</strong> <?= $order['resi'] ?: '-' ?></div>
    </div>
    <div class="text-center mt-5 no-print">
        <button class="btn btn-primary" onclick="window.print()"><i class="bi bi-printer"></i> Cetak / Simpan PDF</button>
        <button class="btn btn-secondary" onclick="window.close()">Tutup</button>
    </div>
</div>
</body>
</html>