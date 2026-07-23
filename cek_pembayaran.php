<?php
session_start();
include 'config/koneksi.php';

$id = (int)($_GET['id'] ?? 0);
if ($id > 0) {
    // Update status bayar menjadi Lunas
    mysqli_query($conn, "UPDATE pesanan SET status_bayar = 'Lunas', status = 'Diproses' WHERE id = $id");
    $_SESSION['message'] = "✅ Pembayaran berhasil dikonfirmasi! Pesanan sedang diproses.";
}

// Hapus session pesanan selesai
unset($_SESSION['pesanan_selesai']);
header("Location: sukses.php?id=$id");
exit;