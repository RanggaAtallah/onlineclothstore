<?php
session_start();
include 'config/koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login_user.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$produk_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$action = isset($_GET['action']) ? $_GET['action'] : 'add';

if ($produk_id > 0) {
    if ($action == 'add') {
        $check = mysqli_query($conn, "SELECT id FROM wishlist WHERE user_id = $user_id AND produk_id = $produk_id");
        if (mysqli_num_rows($check) == 0) {
            mysqli_query($conn, "INSERT INTO wishlist (user_id, produk_id) VALUES ($user_id, $produk_id)");
            $_SESSION['message'] = "❤️ Produk ditambahkan ke wishlist.";
        }
    } elseif ($action == 'remove') {
        mysqli_query($conn, "DELETE FROM wishlist WHERE user_id = $user_id AND produk_id = $produk_id");
        $_SESSION['message'] = "🗑️ Produk dihapus dari wishlist.";
    }
}
$ref = $_SERVER['HTTP_REFERER'] ?? 'index.php';
header("Location: $ref");
exit;