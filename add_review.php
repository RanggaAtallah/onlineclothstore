<?php
session_start();
include 'config/koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login_user.php");
    exit;
}

if (isset($_POST['submit_review'])) {
    $user_id = $_SESSION['user_id'];
    $produk_id = (int)$_POST['produk_id'];
    $pesanan_id = (int)$_POST['pesanan_id'];
    $rating = (int)$_POST['rating'];
    $komentar = mysqli_real_escape_string($conn, trim($_POST['komentar']));

    // Validasi: pastikan pesanan milik user, status selesai, dan produk ada di pesanan
    $check = mysqli_query($conn,
        "SELECT p.id 
         FROM pesanan p
         JOIN detail_pesanan dp ON dp.pesanan_id = p.id
         WHERE p.id = $pesanan_id 
           AND p.user_id = $user_id 
           AND p.status = 'Selesai' 
           AND dp.produk_id = $produk_id"
    );
    if (mysqli_num_rows($check) == 0) {
        $_SESSION['message'] = "❌ Anda tidak berhak memberikan ulasan untuk produk ini.";
        header("Location: detail.php?id=$produk_id");
        exit;
    }

    // Cek apakah sudah pernah review
    $exist = mysqli_query($conn,
        "SELECT id FROM reviews 
         WHERE user_id = $user_id AND produk_id = $produk_id AND pesanan_id = $pesanan_id"
    );
    if (mysqli_num_rows($exist) > 0) {
        $_SESSION['message'] = "⚠️ Anda sudah memberikan ulasan untuk pesanan ini.";
        header("Location: detail.php?id=$produk_id");
        exit;
    }

    // Simpan review
    $query = "INSERT INTO reviews (user_id, produk_id, pesanan_id, rating, komentar) 
              VALUES ($user_id, $produk_id, $pesanan_id, $rating, '$komentar')";
    if (mysqli_query($conn, $query)) {
        $_SESSION['message'] = "✅ Terima kasih! Ulasan Anda telah dikirim.";
    } else {
        $_SESSION['message'] = "❌ Gagal menyimpan ulasan.";
    }
    header("Location: detail.php?id=$produk_id");
    exit;
} else {
    header("Location: index.php");
    exit;
}