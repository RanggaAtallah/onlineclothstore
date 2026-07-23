<?php
session_start();
include 'config/koneksi.php';

$kode  = $_GET['kode'] ?? '';
$email = $_GET['email'] ?? '';

if ($kode && $email) {
    $kode_esc  = mysqli_real_escape_string($conn, $kode);
    $email_esc = mysqli_real_escape_string($conn, $email);

    // Cek apakah pesanan guest valid dan statusnya 'Dikirim'
    $check = mysqli_query($conn, "SELECT id FROM pesanan WHERE kode_pesanan = '$kode_esc' AND email = '$email_esc' AND user_id IS NULL AND status = 'Dikirim'");
    if (mysqli_num_rows($check) > 0) {
        $order = mysqli_fetch_assoc($check);
        mysqli_query($conn, "UPDATE pesanan SET status = 'Selesai' WHERE id = {$order['id']}");
        $_SESSION['message'] = "✅ Terima kasih! Pesanan telah diselesaikan.";
    } else {
        $_SESSION['message'] = "❌ Tidak dapat mengubah status pesanan.";
    }
} else {
    $_SESSION['message'] = "❌ Data tidak lengkap.";
}

header("Location: orders_guest.php");
exit;