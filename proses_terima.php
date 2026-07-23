<?php
session_start();
include 'config/koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login_user.php");
    exit;
}

$id = (int)($_GET['id'] ?? 0);
$user_id = $_SESSION['user_id'];

// Pastikan pesanan milik user yang login dan statusnya 'Dikirim'
$check = mysqli_query($conn, "SELECT id FROM pesanan WHERE id = $id AND user_id = $user_id AND status = 'Dikirim'");
if (mysqli_num_rows($check) > 0) {
    mysqli_query($conn, "UPDATE pesanan SET status = 'Selesai' WHERE id = $id");
    $_SESSION['message'] = "✅ Terima kasih! Pesanan telah diselesaikan.";
} else {
    $_SESSION['message'] = "❌ Tidak dapat mengubah status pesanan.";
}

header("Location: orders.php");
exit;