<?php
session_start();
include 'config/koneksi.php';

if (isset($_POST['update'])) {
    foreach ($_POST['qty'] as $id => $qty) {
        $id = (int)$id;
        $qty = (int)$qty;
        
        // Cek stok terbaru
        $stmt = mysqli_prepare($conn, "SELECT stok FROM produk WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $stok = mysqli_fetch_assoc($res)['stok'] ?? 0;
        
        if ($qty > $stok) {
            $qty = $stok;
            $_SESSION['message'] = "⚠️ Jumlah produk melebihi stok, disesuaikan menjadi $stok.";
        }
        
        if ($qty > 0) {
            $_SESSION['cart'][$id] = $qty;
            // Ukuran tetap dipertahankan (tidak diubah saat update qty)
        } else {
            unset($_SESSION['cart'][$id]);
            unset($_SESSION['cart_ukuran'][$id]); // Hapus ukuran jika qty 0
        }
    }
    header("Location: keranjang.php");
    exit;
} elseif (isset($_GET['remove'])) {
    $id = (int)$_GET['remove'];
    unset($_SESSION['cart'][$id]);
    unset($_SESSION['cart_ukuran'][$id]); // Hapus ukuran saat remove
    $_SESSION['message'] = "🗑️ Item dihapus dari keranjang.";
    header("Location: keranjang.php");
    exit;
} elseif (isset($_GET['clear'])) {
    unset($_SESSION['cart']);
    unset($_SESSION['cart_ukuran']); // Hapus semua ukuran saat clear
    $_SESSION['message'] = "🧹 Keranjang telah dikosongkan.";
    header("Location: keranjang.php");
    exit;
} else {
    header("Location: keranjang.php");
    exit;
}