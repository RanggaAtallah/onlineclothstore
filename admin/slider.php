<?php
session_start();
include '../config/koneksi.php';
if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }

// Tambah slider
if (isset($_POST['tambah'])) {
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $link = mysqli_real_escape_string($conn, $_POST['link']);
    $urutan = (int) $_POST['urutan'];

    $gambar = '';
    if ($_FILES['gambar']['error'] == UPLOAD_ERR_OK) {
        $tmp = $_FILES['gambar']['tmp_name'];
        $ext = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
        $gambar = 'slide_' . time() . '.' . $ext;
        move_uploaded_file($tmp, "../assets/images/slider/" . $gambar);
    }
    mysqli_query($conn, "INSERT INTO slider (judul, deskripsi, link, urutan, gambar) VALUES ('$judul', '$deskripsi', '$link', $urutan, '$gambar')");
    header("Location: slider.php");
    exit;
}

// Hapus slider
if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];
    $res = mysqli_query($conn, "SELECT gambar FROM slider WHERE id = $id");
    $row = mysqli_fetch_assoc($res);
    if ($row && file_exists("../assets/images/slider/" . $row['gambar'])) {
        unlink("../assets/images/slider/" . $row['gambar']);
    }
    mysqli_query($conn, "DELETE FROM slider WHERE id = $id");
    header("Location: slider.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Kelola Slider</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h3>🖼️ Kelola Slider</h3>
    <a href="admin.php?page=dashboard" class="btn btn-secondary mb-3">← Kembali ke Admin</a>

    <div class="card p-3 mb-4">
        <form method="POST" enctype="multipart/form-data">
            <div class="mb-2"><label>Judul</label><input name="judul" class="form-control"></div>
            <div class="mb-2"><label>Deskripsi</label><textarea name="deskripsi" class="form-control"></textarea></div>
            <div class="mb-2"><label>Link (opsional)</label><input name="link" class="form-control"></div>
            <div class="mb-2"><label>Urutan</label><input type="number" name="urutan" value="0" class="form-control"></div>
            <div class="mb-2"><label>Gambar</label><input type="file" name="gambar" class="form-control" required></div>
            <button type="submit" name="tambah" class="btn btn-primary">Tambah Slide</button>
        </form>
    </div>

    <table class="table table-bordered">
        <tr><th>Gambar</th><th>Judul</th><th>Urutan</th><th>Aksi</th></tr>
        <?php
        $data = mysqli_query($conn, "SELECT * FROM slider ORDER BY urutan");
        while ($row = mysqli_fetch_assoc($data)):
        ?>
        <tr>
            <td><img src="../assets/images/slider/<?= $row['gambar'] ?>" width="100"></td>
            <td><?= $row['judul'] ?></td>
            <td><?= $row['urutan'] ?></td>
            <td><a href="?hapus=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus slide?')">Hapus</a></td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>