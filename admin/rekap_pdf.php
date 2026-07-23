<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$tgl_mulai = $_GET['tgl_mulai'] ?? date('Y-m-d', strtotime('-30 days'));
$tgl_selesai = $_GET['tgl_selesai'] ?? date('Y-m-d');

$rekap_query = "
    SELECT DATE(tanggal) as tgl, 
           COUNT(*) as jumlah_pesanan, 
           SUM(total) as total_penjualan,
           SUM(diskon) as total_diskon,
           SUM(ongkir) as total_ongkir
    FROM pesanan 
    WHERE DATE(tanggal) BETWEEN '$tgl_mulai' AND '$tgl_selesai'
    GROUP BY DATE(tanggal)
    ORDER BY tgl DESC
";
$rekap_data = mysqli_query($conn, $rekap_query);

$total_pesanan = 0;
$total_penjualan = 0;
$total_diskon = 0;
$total_ongkir = 0;
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Rekap Penjualan YESTEG</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #fff; padding: 30px; font-family: 'Inter', sans-serif; }
        @media print {
            .no-print { display: none; }
            body { padding: 0; }
        }
    </style>
</head>
<body>
<div class="container">
    <div class="text-center mb-4">
        <h2>YESTEG</h2>
        <h4>Laporan Penjualan</h4>
        <p>Periode: <?= date('d M Y', strtotime($tgl_mulai)) ?> - <?= date('d M Y', strtotime($tgl_selesai)) ?></p>
    </div>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Jumlah Pesanan</th>
                <th>Total Penjualan</th>
                <th>Total Diskon</th>
                <th>Total Ongkir</th>
                <th>Pendapatan Bersih</th>
            </tr>
        </thead>
        <tbody>
            <?php while($r = mysqli_fetch_assoc($rekap_data)):
                $total_pesanan += $r['jumlah_pesanan'];
                $total_penjualan += $r['total_penjualan'];
                $total_diskon += $r['total_diskon'];
                $total_ongkir += $r['total_ongkir'];
            ?>
            <tr>
                <td><?= date('d M Y', strtotime($r['tgl'])) ?></td>
                <td><?= $r['jumlah_pesanan'] ?></td>
                <td>Rp <?= number_format($r['total_penjualan']) ?></td>
                <td>Rp <?= number_format($r['total_diskon']) ?></td>
                <td>Rp <?= number_format($r['total_ongkir']) ?></td>
                <td><strong>Rp <?= number_format($r['total_penjualan'] - $r['total_diskon'] + $r['total_ongkir']) ?></strong></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
        <tfoot>
            <tr>
                <th>Total</th>
                <th><?= $total_pesanan ?></th>
                <th>Rp <?= number_format($total_penjualan) ?></th>
                <th>Rp <?= number_format($total_diskon) ?></th>
                <th>Rp <?= number_format($total_ongkir) ?></th>
                <th>Rp <?= number_format($total_penjualan - $total_diskon + $total_ongkir) ?></th>
            </tr>
        </tfoot>
    </table>

    <div class="no-print text-center mt-4">
        <button class="btn btn-primary" onclick="window.print()">Cetak / Simpan PDF</button>
        <button class="btn btn-secondary" onclick="window.close()">Tutup</button>
    </div>
</div>
</body>
</html>