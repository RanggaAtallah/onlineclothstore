<?php
session_start();
include 'config/koneksi.php';

if (empty($_SESSION['cart'])) {
    header("Location: index.php");
    exit;
}

$nama   = trim($_POST['nama'] ?? '');
$email  = trim($_POST['email'] ?? '');
$alamat = trim($_POST['alamat'] ?? '');
$no_hp  = trim($_POST['no_hp'] ?? '');
$metode = $_POST['metode'] ?? 'QRIS';
$kurir  = $_POST['kurir'] ?? '';
$ongkir = (int)($_POST['ongkir'] ?? 0);
$diskon = (int)($_POST['diskon'] ?? 0);

if ($nama === '' || $email === '' || $alamat === '' || $no_hp === '' || $kurir === '') {
    $_SESSION['message'] = "❌ Semua field wajib diisi.";
    header("Location: checkout.php");
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['message'] = "❌ Format email tidak valid.";
    header("Location: checkout.php");
    exit;
}

$subtotal = 0;
$items = [];
foreach ($_SESSION['cart'] as $id => $qty) {
    $stmt = mysqli_prepare($conn, "SELECT harga, stok FROM produk WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $p = mysqli_fetch_assoc($res);
    if (!$p) {
        $_SESSION['message'] = "❌ Produk tidak ditemukan.";
        header("Location: keranjang.php");
        exit;
    }

    $ukuran = $_SESSION['cart_ukuran'][$id] ?? '';

    // Validasi stok
    if ($ukuran !== '') {
        // Cek stok_ukuran
        $check = mysqli_query($conn, "SELECT stok FROM stok_ukuran WHERE produk_id = $id AND ukuran = '$ukuran'");
        if (mysqli_num_rows($check) > 0) {
            $stok_ukuran = mysqli_fetch_assoc($check)['stok'];
            if ($stok_ukuran < $qty) {
                $_SESSION['message'] = "❌ Stok ukuran $ukuran untuk produk tidak mencukupi (tersedia $stok_ukuran).";
                header("Location: keranjang.php");
                exit;
            }
        } else {
            // Jika tidak ada di stok_ukuran, cek stok umum
            if ($p['stok'] < $qty) {
                $_SESSION['message'] = "❌ Stok produk tidak mencukupi.";
                header("Location: keranjang.php");
                exit;
            }
        }
    } else {
        if ($p['stok'] < $qty) {
            $_SESSION['message'] = "❌ Stok produk tidak mencukupi.";
            header("Location: keranjang.php");
            exit;
        }
    }

    $sub = $p['harga'] * $qty;
    $subtotal += $sub;
    $items[] = [
        'id' => $id,
        'harga' => $p['harga'],
        'qty' => $qty,
        'subtotal' => $sub,
        'ukuran' => $ukuran
    ];
}

$total_bayar = $subtotal - $diskon + $ongkir;
$kode = 'YST' . date('ymd') . strtoupper(substr(uniqid(), -4));
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;

mysqli_begin_transaction($conn);
try {
    $stmt1 = mysqli_prepare($conn,
        "INSERT INTO pesanan (user_id, kode_pesanan, nama, email, alamat, no_hp, metode, total, diskon, ongkir, kurir, status, status_bayar)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Menunggu Pembayaran', 'Menunggu')"
    );
    mysqli_stmt_bind_param($stmt1, "issssssiiis", $user_id, $kode, $nama, $email, $alamat, $no_hp, $metode, $total_bayar, $diskon, $ongkir, $kurir);
    mysqli_stmt_execute($stmt1);
    $pesanan_id = mysqli_insert_id($conn);

    $stmt2 = mysqli_prepare($conn,
        "INSERT INTO detail_pesanan (pesanan_id, produk_id, qty, harga_satuan, subtotal, ukuran) VALUES (?, ?, ?, ?, ?, ?)"
    );

    foreach ($items as $item) {
        // Kurangi stok ukuran jika ada
        if ($item['ukuran'] !== '') {
            mysqli_query($conn, "UPDATE stok_ukuran SET stok = stok - {$item['qty']} WHERE produk_id = {$item['id']} AND ukuran = '{$item['ukuran']}'");
        }
        // Kurangi stok umum
        mysqli_query($conn, "UPDATE produk SET stok = stok - {$item['qty']} WHERE id = {$item['id']}");

        mysqli_stmt_bind_param($stmt2, "iiiids", $pesanan_id, $item['id'], $item['qty'], $item['harga'], $item['subtotal'], $item['ukuran']);
        mysqli_stmt_execute($stmt2);
    }

    mysqli_commit($conn);

    unset($_SESSION['cart']);
    unset($_SESSION['cart_ukuran']);

    $_SESSION['pesanan_selesai'] = [
        'id'      => $pesanan_id,
        'kode'    => $kode,
        'total'   => $total_bayar,
        'metode'  => $metode,
        'kurir'   => $kurir,
        'ongkir'  => $ongkir,
        'diskon'  => $diskon
    ];

    header("Location: pembayaran.php");
    exit;

} catch (Exception $e) {
    mysqli_rollback($conn);
    $_SESSION['message'] = "❌ Terjadi kesalahan: " . $e->getMessage();
    header("Location: checkout.php");
    exit;
}