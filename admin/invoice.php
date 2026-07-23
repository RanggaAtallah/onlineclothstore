<?php
include '../config/koneksi.php';

$id = (int)$_GET['id'];

// Ambil data pesanan
$pesanan = mysqli_query($conn, "SELECT * FROM pesanan WHERE id = $id");
$p = mysqli_fetch_assoc($pesanan);

// Ambil detail item pesanan
$detail = mysqli_query($conn, "
    SELECT dp.*, pr.nama_produk, pr.gambar 
    FROM detail_pesanan dp
    JOIN produk pr ON dp.produk_id = pr.id
    WHERE dp.pesanan_id = $id
");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Invoice #<?= $p['kode_pesanan'] ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #fff; padding: 30px; font-family: 'Inter', sans-serif; }
        .invoice-box { max-width: 800px; margin: auto; border: 1px solid #eee; padding: 20px; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
<div class="invoice-box">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>🧾 INVOICE</h2>
        <h4>CLOTHSTORE</h4>
    </div>
    <hr>
    <div class="row mb-3">
        <div class="col-6">
            <strong>Kode Pesanan:</strong> <?= $p['kode_pesanan'] ?><br>
            <strong>Tanggal:</strong> <?= date('d F Y H:i', strtotime($p['tanggal'])) ?><br>
            <strong>Status:</strong> <?= $p['status'] ?>
        </div>
        <div class="col-6 text-end">
            <strong>Kepada:</strong><br>
            <?= htmlspecialchars($p['nama']) ?><br>
            <?= nl2br(htmlspecialchars($p['alamat'])) ?><br>
            <?= $p['no_hp'] ?>
        </div>
    </div>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Produk</th>
                <th>Qty</th>
                <th>Harga Satuan</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($d = mysqli_fetch_assoc($detail)): ?>
            <tr>
                <td>
                    <img src="../assets/images/<?= $d['gambar'] ?>" width="40" class="me-2"> 
                    <?= $d['nama_produk'] ?>
                </td>
                <td><?= $d['qty'] ?></td>
                <td>Rp <?= number_format($d['harga_satuan'], 0, ',', '.') ?></td>
                <td>Rp <?= number_format($d['subtotal'], 0, ',', '.') ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="3" class="text-end">Total</th>
                <th>Rp <?= number_format($p['total'], 0, ',', '.') ?></th>
            </tr>
        </tfoot>
    </table>

    <div class="mt-3">
        <p><strong>Metode Pembayaran:</strong> <?= $p['metode'] ?></p>
        <p><strong>Status Bayar:</strong> <?= $p['status_bayar'] ?></p>
        <?php if (!empty($p['kurir'])): ?>
        <p><strong>Pengiriman:</strong> <?= $p['kurir'] ?> - <?= $p['resi'] ?></p>
        <?php endif; ?>
    </div>

    <button class="btn btn-primary no-print mt-3" onclick="window.print()"><i class="bi bi-printer"></i> Cetak Invoice</button>
</div>
</body>
</html>