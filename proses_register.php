<?php
session_start();
include 'config/koneksi.php';

if (isset($_POST['register'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    $konfirmasi = $_POST['konfirmasi'];
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    $no_hp = mysqli_real_escape_string($conn, $_POST['no_hp']);

    // Validasi
    if ($password !== $konfirmasi) {
        $_SESSION['error'] = "Konfirmasi password tidak cocok!";
        header("Location: register.php");
        exit;
    }

    // Cek email sudah ada
    $cek = mysqli_query($conn, "SELECT id FROM users WHERE email = '$email'");
    if (mysqli_num_rows($cek) > 0) {
        $_SESSION['error'] = "Email sudah terdaftar!";
        header("Location: register.php");
        exit;
    }

    // Hash password
    $hashed = password_hash($password, PASSWORD_DEFAULT);

    $query = "INSERT INTO users (nama, email, password, alamat, no_hp) 
              VALUES ('$nama', '$email', '$hashed', '$alamat', '$no_hp')";
    
    if (mysqli_query($conn, $query)) {
        $_SESSION['message'] = "Registrasi berhasil! Silakan login.";
        header("Location: login.php");
    } else {
        $_SESSION['error'] = "Gagal mendaftar: " . mysqli_error($conn);
        header("Location: register.php");
    }
    exit;
}