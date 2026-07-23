<?php
session_start();
include '../config/koneksi.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// ==================== HAPUS PESANAN ====================
if (isset($_GET['hapus_pesanan'])) {
    $id = (int)$_GET['hapus_pesanan'];
    mysqli_query($conn, "DELETE FROM detail_pesanan WHERE pesanan_id=$id");
    mysqli_query($conn, "DELETE FROM pesanan WHERE id=$id");
    header("Location: admin.php?page=pesanan&msg=deleted");
    exit;
}

// ==================== KIRIM PESANAN ====================
if (isset($_GET['kirim_pesanan'])) {
    $id = (int)$_GET['kirim_pesanan'];
    mysqli_query($conn, "UPDATE pesanan SET status='Dikirim' WHERE id=$id");
    header("Location: admin.php?page=pesanan&msg=updated");
    exit;
}

// ==================== HAPUS PRODUK ====================
if (isset($_GET['hapus_produk'])) {
    $id = (int)$_GET['hapus_produk'];
    $res = mysqli_query($conn, "SELECT gambar, gambar2, gambar3 FROM produk WHERE id=$id");
    $row = mysqli_fetch_assoc($res);
    if ($row) {
        mysqli_query($conn, "DELETE FROM stok_ukuran WHERE produk_id=$id");
        mysqli_query($conn, "DELETE FROM detail_pesanan WHERE produk_id=$id");
        foreach (['gambar','gambar2','gambar3'] as $img) {
            if (!empty($row[$img]) && file_exists("../assets/images/".$row[$img])) {
                unlink("../assets/images/".$row[$img]);
            }
        }
        mysqli_query($conn, "DELETE FROM produk WHERE id=$id");
    }
    header("Location: admin.php?page=produk&msg=deleted");
    exit;
}

// ==================== UPDATE STOK PER UKURAN (M, L, XL) ====================
if (isset($_POST['stok_ukuran_action'])) {
    $produk_id = (int)$_POST['produk_id'];
    $ukuran    = $_POST['ukuran']; // hanya M, L, XL
    $action    = $_POST['stok_ukuran_action']; // 'tambah' atau 'kurang'

    // Cek apakah record sudah ada
    $cek = mysqli_query($conn, "SELECT id, stok FROM stok_ukuran WHERE produk_id = $produk_id AND ukuran = '$ukuran'");
    if (mysqli_num_rows($cek) > 0) {
        $row = mysqli_fetch_assoc($cek);
        $current_stok = $row['stok'];
        if ($action == 'tambah') {
            mysqli_query($conn, "UPDATE stok_ukuran SET stok = stok + 1 WHERE id = {$row['id']}");
        } else { // kurang
            if ($current_stok > 0) {
                mysqli_query($conn, "UPDATE stok_ukuran SET stok = stok - 1 WHERE id = {$row['id']}");
            }
        }
    } else {
        // Record belum ada
        if ($action == 'tambah') {
            mysqli_query($conn, "INSERT INTO stok_ukuran (produk_id, ukuran, stok) VALUES ($produk_id, '$ukuran', 1)");
        }
        // jika kurang, abaikan karena stok 0
    }

    // Update stok total produk
    $total = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(stok) as total FROM stok_ukuran WHERE produk_id = $produk_id"))['total'] ?? 0;
    mysqli_query($conn, "UPDATE produk SET stok = $total WHERE id = $produk_id");
    header("Location: admin.php?page=produk&msg=stok_updated");
    exit;
}

// ==================== HAPUS MEMBER ====================
if (isset($_GET['hapus_member'])) {
    $id = (int)$_GET['hapus_member'];
    mysqli_query($conn, "UPDATE pesanan SET user_id=NULL WHERE user_id=$id");
    mysqli_query($conn, "DELETE FROM users WHERE id=$id");
    header("Location: admin.php?page=member&msg=deleted");
    exit;
}

// ==================== HAPUS BANNER ====================
if (isset($_GET['hapus_banner'])) {
    $id = (int)$_GET['hapus_banner'];
    $res = mysqli_query($conn, "SELECT image FROM banners WHERE id=$id");
    $row = mysqli_fetch_assoc($res);
    if ($row) {
        if (!empty($row['image']) && file_exists("../assets/images/".$row['image'])) {
            unlink("../assets/images/".$row['image']);
        }
        mysqli_query($conn, "DELETE FROM banners WHERE id=$id");
    }
    header("Location: admin.php?page=banner&msg=deleted");
    exit;
}

// ==================== TAMBAH PRODUK ====================
if (isset($_POST['tambah_produk'])) {
    $nama       = mysqli_real_escape_string($conn, $_POST['nama']);
    $harga      = (int)$_POST['harga'];
    $stok       = (int)$_POST['stok']; // fallback (tidak digunakan jika ada stok per ukuran)
    $deskripsi  = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $bahan      = mysqli_real_escape_string($conn, $_POST['bahan'] ?? '');
    $sablon     = mysqli_real_escape_string($conn, $_POST['sablon'] ?? '');
    $cutting    = mysqli_real_escape_string($conn, $_POST['cutting'] ?? '');
    $ukuran_str = mysqli_real_escape_string($conn, $_POST['ukuran'] ?? ''); // daftar ukuran untuk tampilan, bisa tetap

    $gambar = ''; $gambar2 = ''; $gambar3 = '';
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
        $tmp = $_FILES['gambar']['tmp_name'];
        $ext = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
        $gambar = time().'_'.uniqid().'.'.$ext;
        move_uploaded_file($tmp, "../assets/images/".$gambar);
    }
    if (isset($_FILES['gambar2']) && $_FILES['gambar2']['error'] === UPLOAD_ERR_OK) {
        $tmp = $_FILES['gambar2']['tmp_name'];
        $ext = pathinfo($_FILES['gambar2']['name'], PATHINFO_EXTENSION);
        $gambar2 = time().'_'.uniqid().'.'.$ext;
        move_uploaded_file($tmp, "../assets/images/".$gambar2);
    }
    if (isset($_FILES['gambar3']) && $_FILES['gambar3']['error'] === UPLOAD_ERR_OK) {
        $tmp = $_FILES['gambar3']['tmp_name'];
        $ext = pathinfo($_FILES['gambar3']['name'], PATHINFO_EXTENSION);
        $gambar3 = time().'_'.uniqid().'.'.$ext;
        move_uploaded_file($tmp, "../assets/images/".$gambar3);
    }

    mysqli_query($conn, "INSERT INTO produk (nama_produk, harga, stok, deskripsi, bahan, sablon, cutting, ukuran, gambar, gambar2, gambar3)
        VALUES ('$nama', $harga, $stok, '$deskripsi', '$bahan', '$sablon', '$cutting', '$ukuran_str', '$gambar', '$gambar2', '$gambar3')");
    $new_id = mysqli_insert_id($conn);

    // Simpan stok awal per ukuran M, L, XL jika diisi di form (ukuran_list dan stok_list)
    if (isset($_POST['ukuran_list']) && is_array($_POST['ukuran_list'])) {
        $total_stok = 0;
        foreach ($_POST['ukuran_list'] as $i => $uk) {
            $uk = mysqli_real_escape_string($conn, trim($uk));
            $stk = (int)$_POST['stok_list'][$i];
            if ($uk !== '' && in_array($uk, ['M', 'L', 'XL'])) { // hanya terima M, L, XL
                mysqli_query($conn, "INSERT INTO stok_ukuran (produk_id, ukuran, stok) VALUES ($new_id, '$uk', $stk)");
                $total_stok += $stk;
            }
        }
        mysqli_query($conn, "UPDATE produk SET stok = $total_stok WHERE id = $new_id");
    }

    header("Location: admin.php?page=produk&msg=added");
    exit;
}

// ==================== TAMBAH BANNER ====================
if (isset($_POST['tambah_banner'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $subtitle = mysqli_real_escape_string($conn, $_POST['subtitle']);
    $link = mysqli_real_escape_string($conn, $_POST['link']);
    $gambar = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $tmp = $_FILES['image']['tmp_name'];
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $gambar = 'banner_'.time().'.'.$ext;
        move_uploaded_file($tmp, "../assets/images/".$gambar);
    }
    mysqli_query($conn, "INSERT INTO banners (title, subtitle, image, link) VALUES ('$title', '$subtitle', '$gambar', '$link')");
    header("Location: admin.php?page=banner&msg=added");
    exit;
}

$page = $_GET['page'] ?? 'dashboard';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin YESTEG</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root { --black: #1e1e1e; --dark-gray: #2d2d2d; }
        body { background: #f4f7fc; font-family: 'Inter', sans-serif; }
        .sidebar { min-height: 100vh; background: var(--black); color: white; padding: 20px 0; }
        .sidebar a { color: #adb5bd; display: block; padding: 10px 20px; text-decoration: none; }
        .sidebar a:hover, .sidebar a.active { background: var(--dark-gray); color: white; }
        .sidebar h4 { padding: 0 20px 20px; border-bottom: 1px solid #343a40; color: white; }
        .card-stat { border-radius: 16px; border: none; box-shadow: 0 4px 12px rgba(0,0,0,0.05); background: white; }
        .card-dashboard { border-radius: 16px; border: none; box-shadow: 0 2px 8px rgba(0,0,0,0.04); background: white; transition: all 0.2s; }
        .card-dashboard:hover { transform: translateY(-2px); box-shadow: 0 6px 16px rgba(0,0,0,0.08); }
        .table td { vertical-align: middle; }
        .stok-ukuran-inline form { display: inline-block; }
        .quick-actions .btn { margin: 0.2rem; }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-2 sidebar d-flex flex-column">
            <h4>YESTEG</h4>
            <a href="?page=dashboard" class="<?= $page=='dashboard'?'active':'' ?>"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
            <a href="?page=produk" class="<?= $page=='produk'?'active':'' ?>"><i class="bi bi-box-seam me-2"></i>Produk</a>
            <a href="?page=pesanan" class="<?= $page=='pesanan'?'active':'' ?>"><i class="bi bi-cart-check me-2"></i>Pesanan</a>
            <a href="?page=member" class="<?= $page=='member'?'active':'' ?>"><i class="bi bi-people me-2"></i>Member</a>
            <a href="?page=banner" class="<?= $page=='banner'?'active':'' ?>"><i class="bi bi-image me-2"></i>Banner</a>
            <a href="?page=rekap" class="<?= $page=='rekap'?'active':'' ?>"><i class="bi bi-bar-chart me-2"></i>Rekap Penjualan</a>
            <div class="mt-auto"><a href="logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></div>
        </div>

        <!-- Main Content -->
        <div class="col-md-10 p-4">
            <!-- ==================== DASHBOARD ==================== -->
            <?php if ($page == 'dashboard'): 
                $total_penjualan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(total) as t FROM pesanan"))['t'] ?? 0;
                $jml_pesanan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as j FROM pesanan"))['j'] ?? 0;
                $jml_produk = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as j FROM produk"))['j'] ?? 0;
                $jml_member = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as j FROM users"))['j'] ?? 0;
                $pendapatan_hari_ini = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(total) as t FROM pesanan WHERE DATE(tanggal) = CURDATE()"))['t'] ?? 0;
                $pesanan_perlu_dikirim = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as j FROM pesanan WHERE status = 'Diproses'"))['j'] ?? 0;
                $member_baru_minggu_ini = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as j FROM users WHERE created_at >= DATE(NOW()) - INTERVAL 7 DAY"))['j'] ?? 0;

                $grafik_data = mysqli_query($conn, "SELECT DATE(tanggal) as tgl, SUM(total) as total FROM pesanan WHERE tanggal >= DATE(NOW()) - INTERVAL 7 DAY GROUP BY DATE(tanggal)");
                $labels = []; $values = [];
                while ($g = mysqli_fetch_assoc($grafik_data)) { $labels[] = date('d M', strtotime($g['tgl'])); $values[] = $g['total']; }

                $best_seller = mysqli_query($conn, "SELECT p.id, p.nama_produk, p.gambar, SUM(dp.qty) as terjual FROM detail_pesanan dp JOIN produk p ON dp.produk_id = p.id GROUP BY dp.produk_id ORDER BY terjual DESC LIMIT 5");
                $pesanan_baru = mysqli_query($conn, "SELECT * FROM pesanan WHERE status IN ('Menunggu Pembayaran', 'Diproses') ORDER BY id DESC LIMIT 5");
                $stok_menipis = mysqli_query($conn, "SELECT * FROM produk WHERE stok <= 5 ORDER BY stok ASC LIMIT 5");
                $ulasan_terbaru_admin = mysqli_query($conn, "SELECT r.*, u.nama, p.nama_produk FROM reviews r JOIN users u ON r.user_id = u.id JOIN produk p ON r.produk_id = p.id ORDER BY r.created_at DESC LIMIT 5");
            ?>
            <h3 class="mb-4 fw-bold">📊 Dashboard</h3>

            <!-- Statistik Utama -->
            <div class="row g-3 mb-4">
                <div class="col-md-3"><div class="card card-stat p-3"><span class="text-secondary">Total Penjualan</span><h4 class="fw-bold mt-2">Rp <?= number_format($total_penjualan,0,',','.') ?></h4></div></div>
                <div class="col-md-3"><div class="card card-stat p-3"><span class="text-secondary">Jumlah Pesanan</span><h4 class="fw-bold mt-2"><?= $jml_pesanan ?></h4></div></div>
                <div class="col-md-3"><div class="card card-stat p-3"><span class="text-secondary">Produk Aktif</span><h4 class="fw-bold mt-2"><?= $jml_produk ?></h4></div></div>
                <div class="col-md-3"><div class="card card-stat p-3"><span class="text-secondary">Member Terdaftar</span><h4 class="fw-bold mt-2"><?= $jml_member ?></h4></div></div>
            </div>

            <!-- Statistik Tambahan & Quick Actions -->
            <div class="row g-3 mb-4">
                <div class="col-md-3"><div class="card card-stat p-3"><span class="text-secondary">Pendapatan Hari Ini</span><h5 class="fw-bold mt-2">Rp <?= number_format($pendapatan_hari_ini,0,',','.') ?></h5></div></div>
                <div class="col-md-3"><div class="card card-stat p-3"><span class="text-secondary">Pesanan Perlu Dikirim</span><h5 class="fw-bold mt-2"><?= $pesanan_perlu_dikirim ?> Pesanan</h5></div></div>
                <div class="col-md-3"><div class="card card-stat p-3"><span class="text-secondary">Member Baru Minggu Ini</span><h5 class="fw-bold mt-2"><?= $member_baru_minggu_ini ?> Member</h5></div></div>
                <div class="col-md-3"><div class="card card-stat p-3 quick-actions"><span class="text-secondary">Quick Actions</span>
                    <div class="mt-2">
                        <a href="?page=produk" class="btn btn-outline-dark btn-sm rounded-pill"><i class="bi bi-plus-circle"></i> Tambah Produk</a>
                        <a href="?page=pesanan" class="btn btn-outline-dark btn-sm rounded-pill"><i class="bi bi-cart-check"></i> Lihat Pesanan</a>
                        <a href="?page=rekap" class="btn btn-outline-dark btn-sm rounded-pill"><i class="bi bi-bar-chart"></i> Rekap</a>
                    </div>
                </div></div>
            </div>

            <!-- Grafik & Best Seller -->
            <div class="row g-4 mb-4">
                <div class="col-md-8"><div class="card card-dashboard p-4"><h5 class="fw-bold mb-3">📈 Penjualan 7 Hari Terakhir</h5><canvas id="salesChart" height="100"></canvas></div></div>
                <div class="col-md-4"><div class="card card-dashboard p-4"><h5 class="fw-bold mb-3">🏆 Best Seller</h5>
                <?php if (mysqli_num_rows($best_seller) > 0): ?><ul class="list-group list-group-flush"><?php while($bs = mysqli_fetch_assoc($best_seller)): ?><li class="list-group-item d-flex align-items-center gap-3 px-0"><img src="../assets/images/<?= $bs['gambar'] ?>" width="50" height="50" class="rounded" style="object-fit:cover;"><div><span class="fw-semibold"><?= htmlspecialchars($bs['nama_produk']) ?></span><br><small class="text-success">Terjual: <?= $bs['terjual'] ?></small></div></li><?php endwhile; ?></ul><?php else: ?><p class="text-muted">Belum ada penjualan.</p><?php endif; ?></div></div>
            </div>

            <!-- Pesanan Baru, Stok Menipis, Ulasan Terbaru -->
            <div class="row g-4">
                <div class="col-md-4"><div class="card card-dashboard p-4"><h5 class="fw-bold mb-3">📦 Pesanan Baru</h5>
                <?php if (mysqli_num_rows($pesanan_baru) > 0): ?><ul class="list-group list-group-flush"><?php while($pb = mysqli_fetch_assoc($pesanan_baru)): ?><li class="list-group-item d-flex justify-content-between align-items-center px-0"><div><span class="fw-semibold"><?= $pb['kode_pesanan'] ?></span><br><small class="text-muted"><?= htmlspecialchars($pb['nama']) ?> · <?= date('d/m', strtotime($pb['tanggal'])) ?></small></div><span class="badge bg-<?= $pb['status']=='Diproses'?'info':'warning' ?>"><?= $pb['status'] ?></span></li><?php endwhile; ?></ul><?php else: ?><p class="text-muted">Tidak ada pesanan baru.</p><?php endif; ?><a href="?page=pesanan" class="btn btn-outline-dark btn-sm rounded-pill mt-3">Lihat Semua Pesanan</a></div></div>
                <div class="col-md-4"><div class="card card-dashboard p-4"><h5 class="fw-bold mb-3">⚠️ Stok Menipis</h5>
                <?php if (mysqli_num_rows($stok_menipis) > 0): ?><ul class="list-group list-group-flush"><?php while($sm = mysqli_fetch_assoc($stok_menipis)): ?><li class="list-group-item d-flex justify-content-between align-items-center px-0"><div><span class="fw-semibold"><?= htmlspecialchars($sm['nama_produk']) ?></span><br><small class="text-muted">Stok: <?= $sm['stok'] ?></small></div><?php if ($sm['stok'] == 0): ?><span class="badge bg-danger">Habis</span><?php elseif ($sm['stok'] <= 3): ?><span class="badge bg-warning text-dark">Segera Habis</span><?php else: ?><span class="badge bg-info">Menipis</span><?php endif; ?></li><?php endwhile; ?></ul><?php else: ?><p class="text-muted">Semua stok aman.</p><?php endif; ?><a href="?page=produk" class="btn btn-outline-dark btn-sm rounded-pill mt-3">Kelola Stok</a></div></div>
                <div class="col-md-4"><div class="card card-dashboard p-4"><h5 class="fw-bold mb-3">💬 Ulasan Terbaru</h5>
                <?php if (mysqli_num_rows($ulasan_terbaru_admin) > 0): ?><ul class="list-group list-group-flush"><?php while($rev = mysqli_fetch_assoc($ulasan_terbaru_admin)): ?><li class="list-group-item px-0"><div class="d-flex justify-content-between"><span class="fw-semibold"><?= htmlspecialchars($rev['nama']) ?></span><small class="text-muted"><?= date('d/m', strtotime($rev['created_at'])) ?></small></div><div class="text-warning small mb-1"><?php for($i=1; $i<=5; $i++): ?><i class="bi bi-star<?= $i<=$rev['rating']?'-fill':'' ?>"></i><?php endfor; ?></div><small class="text-secondary">Produk: <?= htmlspecialchars($rev['nama_produk']) ?></small><br><small>"<?= htmlspecialchars(substr($rev['komentar'], 0, 60)) ?>..."</small></li><?php endwhile; ?></ul><?php else: ?><p class="text-muted">Belum ada ulasan.</p><?php endif; ?></div></div>
            </div>

            <script>new Chart(document.getElementById('salesChart'), { type: 'line', data: { labels: <?= json_encode($labels) ?>, datasets: [{ label: 'Total Penjualan (Rp)', data: <?= json_encode($values) ?>, borderColor: '#1e1e1e', backgroundColor: 'rgba(30,30,30,0.05)', tension: 0.3, fill: true }] }, options: { responsive: true, plugins: { legend: { display: false } } } });</script>
            <?php endif; ?>

            <!-- ==================== PRODUK ==================== -->
            <?php if ($page == 'produk'): 
                $data = mysqli_query($conn, "SELECT * FROM produk ORDER BY id DESC");
            ?>
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3>📦 Produk</h3>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah"><i class="bi bi-plus-circle"></i> Tambah Produk</button>
            </div>
            <?php if(isset($_GET['msg'])): ?><div class="alert alert-success alert-dismissible fade show" role="alert"><?= $_GET['msg'] == 'added' ? '✅ Produk ditambahkan' : ($_GET['msg'] == 'stok_updated' ? '✅ Stok diperbarui' : '🗑️ Produk dihapus') ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>
            <div class="table-responsive bg-white p-3 rounded shadow-sm">
                <table class="table align-middle">
                    <thead><tr><th>Gambar</th><th>Nama</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr></thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($data)): ?>
                        <tr>
                            <td><img src="../assets/images/<?= $row['gambar'] ?>" width="60" height="60" class="rounded object-fit-cover"></td>
                            <td><?= htmlspecialchars($row['nama_produk']) ?></td>
                            <td>Rp <?= number_format($row['harga'],0,',','.') ?></td>
                            <td>
                                <div class="stok-ukuran-inline">
                                    <strong>Total: <?= $row['stok'] ?></strong><br>
                                    <?php 
                                    // Tiga ukuran default: M, L, XL
                                    $ukuran_list = ['M', 'L', 'XL'];
                                    foreach ($ukuran_list as $uk):
                                        // Ambil stok saat ini untuk ukuran ini
                                        $stok_uk = 0;
                                        $q = mysqli_query($conn, "SELECT stok FROM stok_ukuran WHERE produk_id = {$row['id']} AND ukuran = '$uk'");
                                        if (mysqli_num_rows($q) > 0) {
                                            $stok_uk = mysqli_fetch_assoc($q)['stok'];
                                        }
                                    ?>
                                    <div class="d-inline-block me-3 mb-1">
                                        <span class="badge bg-light text-dark"><?= $uk ?></span>
                                        <form method="POST" style="display:inline;">
                                            <input type="hidden" name="produk_id" value="<?= $row['id'] ?>">
                                            <input type="hidden" name="ukuran" value="<?= $uk ?>">
                                            <button type="submit" name="stok_ukuran_action" value="kurang" class="btn btn-sm btn-outline-secondary rounded-pill px-2 py-0">−</button>
                                            <span class="mx-1 fw-bold"><?= $stok_uk ?></span>
                                            <button type="submit" name="stok_ukuran_action" value="tambah" class="btn btn-sm btn-outline-secondary rounded-pill px-2 py-0">+</button>
                                        </form>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                            </td>
                            <td>
                                <a href="?page=produk&hapus_produk=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus produk ini?')"><i class="bi bi-trash"></i> Hapus</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

            <!-- Modal Tambah Produk (dengan input stok M, L, XL opsional) -->
            <div class="modal fade" id="modalTambah" tabindex="-1">
                <div class="modal-dialog modal-lg">
                    <form method="POST" enctype="multipart/form-data" class="modal-content p-4">
                        <h5 class="mb-3">Tambah Produk Baru</h5>
                        <div class="row">
                            <div class="col-md-6 mb-3"><label>Nama Produk</label><input name="nama" class="form-control" required></div>
                            <div class="col-md-3 mb-3"><label>Harga</label><input type="number" name="harga" class="form-control" required></div>
                            <div class="col-md-3 mb-3"><label>Stok Awal (fallback)</label><input type="number" name="stok" value="10" class="form-control" required></div>
                        </div>
                        <div class="mb-3"><label>Deskripsi</label><textarea name="deskripsi" class="form-control" rows="2"></textarea></div>
                        <div class="row">
                            <div class="col-md-3 mb-3"><label>Bahan</label><input name="bahan" class="form-control" placeholder="Katun Combed 30s"></div>
                            <div class="col-md-3 mb-3"><label>Sablon</label><input name="sablon" class="form-control" placeholder="Plastisol"></div>
                            <div class="col-md-3 mb-3"><label>Cutting</label><input name="cutting" class="form-control" placeholder="Regular / Oversize"></div>
                            <div class="col-md-3 mb-3"><label>Ukuran (tampilan)</label><input name="ukuran" class="form-control" placeholder="M, L, XL" value="M, L, XL"></div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Stok per Ukuran (opsional)</label>
                            <div class="row">
                                <div class="col-4"><label class="form-label small">M</label><input type="number" name="stok_list[]" class="form-control" value="0" min="0"><input type="hidden" name="ukuran_list[]" value="M"></div>
                                <div class="col-4"><label class="form-label small">L</label><input type="number" name="stok_list[]" class="form-control" value="0" min="0"><input type="hidden" name="ukuran_list[]" value="L"></div>
                                <div class="col-4"><label class="form-label small">XL</label><input type="number" name="stok_list[]" class="form-control" value="0" min="0"><input type="hidden" name="ukuran_list[]" value="XL"></div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4 mb-3"><label>Gambar Utama *</label><input type="file" name="gambar" class="form-control" required></div>
                            <div class="col-md-4 mb-3"><label>Gambar 2 (opsional)</label><input type="file" name="gambar2" class="form-control"></div>
                            <div class="col-md-4 mb-3"><label>Gambar 3 (opsional)</label><input type="file" name="gambar3" class="form-control"></div>
                        </div>
                        <button type="submit" name="tambah_produk" class="btn btn-primary">Simpan Produk</button>
                    </form>
                </div>
            </div>
            <?php endif; ?>

            <!-- ==================== PESANAN ==================== -->
            <?php if ($page == 'pesanan'): 
                $data = mysqli_query($conn, "SELECT p.*, u.nama as member_nama FROM pesanan p LEFT JOIN users u ON p.user_id = u.id ORDER BY p.id DESC");
            ?>
            <h3>Pesanan</h3>
            <?php if(isset($_GET['msg'])): ?><div class="alert alert-success">Status diperbarui / dihapus.</div><?php endif; ?>
            <div class="table-responsive bg-white p-3 rounded shadow-sm">
                <table class="table table-hover align-middle">
                    <thead><tr><th>Kode</th><th>Pelanggan</th><th>Total</th><th>Status</th><th>Kurir/Resi</th><th>Aksi</th></tr></thead>
                    <tbody>
                    <?php while($row = mysqli_fetch_assoc($data)): ?>
                    <tr>
                        <td><strong><?= $row['kode_pesanan'] ?></strong><br><small><?= date('d/m/Y H:i', strtotime($row['tanggal'])) ?></small></td>
                        <td><?= htmlspecialchars($row['nama']) ?><?php if($row['member_nama']): ?><br><small class="text-success"><?= htmlspecialchars($row['member_nama']) ?></small><?php endif; ?></td>
                        <td>Rp <?= number_format($row['total']) ?></td>
                        <td><span class="badge bg-<?= $row['status']=='Selesai'?'success':($row['status']=='Dikirim'?'info':'warning') ?>"><?= $row['status'] ?></span></td>
                        <td><?= $row['kurir']??'-' ?> <?= $row['resi']?'<br><small>'.$row['resi'].'</small>':'' ?></td>
                        <td>
                            <a href="invoice_pdf.php?id=<?= $row['id'] ?>" target="_blank" class="btn btn-sm btn-outline-primary" title="Detail / Invoice"><i class="bi bi-eye"></i></a>
                            <?php if($row['status'] != 'Dikirim' && $row['status'] != 'Selesai'): ?>
                            <a href="?page=pesanan&kirim_pesanan=<?= $row['id'] ?>" class="btn btn-sm btn-outline-success" onclick="return confirm('Tandai sebagai dikirim?')" title="Kirim"><i class="bi bi-truck"></i></a>
                            <?php endif; ?>
                            <a href="invoice_pdf.php?id=<?= $row['id'] ?>" target="_blank" class="btn btn-sm btn-outline-secondary" title="Cetak PDF"><i class="bi bi-printer"></i></a>
                            <a href="?page=pesanan&hapus_pesanan=<?= $row['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus permanen?')" title="Hapus"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>

            <!-- ==================== MEMBER ==================== -->
            <?php if ($page == 'member'): 
                $members = mysqli_query($conn, "SELECT * FROM users ORDER BY id DESC");
            ?>
            <h3>Daftar Member</h3>
            <table class="table bg-white">
                <thead><tr><th>ID</th><th>Nama</th><th>Email</th><th>No HP</th><th>Bergabung</th><th>Aksi</th></tr></thead>
                <tbody><?php while($m=mysqli_fetch_assoc($members)): ?><tr><td><?= $m['id'] ?></td><td><?= htmlspecialchars($m['nama']) ?></td><td><?= $m['email'] ?></td><td><?= $m['no_hp'] ?></td><td><?= date('d/m/Y', strtotime($m['created_at'])) ?></td><td><a href="?page=member&hapus_member=<?= $m['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus member?')">Hapus</a></td></tr><?php endwhile; ?></tbody>
            </table>
            <?php endif; ?>

            <!-- ==================== BANNER ==================== -->
            <?php if ($page == 'banner'): 
                $banners = mysqli_query($conn, "SELECT * FROM banners ORDER BY id DESC");
            ?>
            <div class="d-flex justify-content-between"><h3>Banner Slide</h3><button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalBanner">+ Tambah</button></div>
            <table class="table bg-white mt-3">
                <thead><tr><th>Gambar</th><th>Judul</th><th>Subjudul</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody><?php while($b=mysqli_fetch_assoc($banners)): ?><tr><td><img src="../assets/images/<?= $b['image'] ?>" width="100"></td><td><?= $b['title'] ?></td><td><?= $b['subtitle'] ?></td><td><?= $b['is_active'] ? 'Aktif' : 'Nonaktif' ?></td><td><a href="?page=banner&hapus_banner=<?= $b['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus?')">Hapus</a></td></tr><?php endwhile; ?></tbody>
            </table>
            <!-- Modal Tambah Banner -->
            <div class="modal fade" id="modalBanner"><div class="modal-dialog"><form method="POST" enctype="multipart/form-data" class="modal-content p-3"><h5>Tambah Banner</h5><input name="title" class="form-control mb-2" placeholder="Judul"><input name="subtitle" class="form-control mb-2" placeholder="Subjudul"><input name="link" class="form-control mb-2" placeholder="Link (opsional)"><input type="file" name="image" class="form-control mb-2" required><button type="submit" name="tambah_banner" class="btn btn-primary">Simpan</button></form></div></div>
            <?php endif; ?>

            <!-- ==================== REKAP PENJUALAN ==================== -->
            <?php if ($page == 'rekap'): 
                $tgl_mulai = $_GET['tgl_mulai'] ?? date('Y-m-d', strtotime('-30 days'));
                $tgl_selesai = $_GET['tgl_selesai'] ?? date('Y-m-d');
                $rekap_data = mysqli_query($conn, "SELECT DATE(tanggal) as tgl, COUNT(*) as jumlah_pesanan, SUM(total) as total_penjualan, SUM(diskon) as total_diskon, SUM(ongkir) as total_ongkir FROM pesanan WHERE DATE(tanggal) BETWEEN '$tgl_mulai' AND '$tgl_selesai' GROUP BY DATE(tanggal) ORDER BY tgl DESC");
            ?>
            <h3 class="fw-bold mb-4"><i class="bi bi-bar-chart"></i> Rekap Penjualan</h3>
            <div class="card card-dashboard p-4 mb-4">
                <form method="GET" class="row g-3 align-items-end">
                    <input type="hidden" name="page" value="rekap">
                    <div class="col-md-3"><label class="form-label">Tanggal Mulai</label><input type="date" name="tgl_mulai" class="form-control" value="<?= $tgl_mulai ?>"></div>
                    <div class="col-md-3"><label class="form-label">Tanggal Selesai</label><input type="date" name="tgl_selesai" class="form-control" value="<?= $tgl_selesai ?>"></div>
                    <div class="col-md-3"><button type="submit" class="btn btn-dark">Filter</button><a href="?page=rekap" class="btn btn-outline-secondary ms-2">Reset</a></div>
                    <div class="col-md-3 text-end"><div class="btn-group"><a href="?page=rekap&tgl_mulai=<?= date('Y-m-d') ?>&tgl_selesai=<?= date('Y-m-d') ?>" class="btn btn-sm btn-outline-secondary">Hari Ini</a><a href="?page=rekap&tgl_mulai=<?= date('Y-m-d', strtotime('monday this week')) ?>&tgl_selesai=<?= date('Y-m-d', strtotime('sunday this week')) ?>" class="btn btn-sm btn-outline-secondary">Minggu Ini</a><a href="?page=rekap&tgl_mulai=<?= date('Y-m-01') ?>&tgl_selesai=<?= date('Y-m-t') ?>" class="btn btn-sm btn-outline-secondary">Bulan Ini</a></div></div>
                </form>
            </div>
            <div class="mb-3"><a href="rekap_pdf.php?tgl_mulai=<?= $tgl_mulai ?>&tgl_selesai=<?= $tgl_selesai ?>" target="_blank" class="btn btn-outline-dark"><i class="bi bi-download"></i> Unduh Rekap PDF</a></div>
            <?php $total_pesanan = 0; $total_penjualan = 0; $total_diskon = 0; $total_ongkir = 0; ?>
            <div class="card card-dashboard p-4"><div class="table-responsive"><table class="table table-hover"><thead><tr><th>Tanggal</th><th>Jumlah Pesanan</th><th>Total Penjualan</th><th>Total Diskon</th><th>Total Ongkir</th><th>Pendapatan Bersih</th></tr></thead><tbody><?php if (mysqli_num_rows($rekap_data) > 0): while($r = mysqli_fetch_assoc($rekap_data)): $total_pesanan += $r['jumlah_pesanan']; $total_penjualan += $r['total_penjualan']; $total_diskon += $r['total_diskon']; $total_ongkir += $r['total_ongkir']; ?><tr><td><?= date('d M Y', strtotime($r['tgl'])) ?></td><td><?= $r['jumlah_pesanan'] ?></td><td>Rp <?= number_format($r['total_penjualan']) ?></td><td>Rp <?= number_format($r['total_diskon']) ?></td><td>Rp <?= number_format($r['total_ongkir']) ?></td><td><strong>Rp <?= number_format($r['total_penjualan'] - $r['total_diskon'] + $r['total_ongkir']) ?></strong></td></tr><?php endwhile; else: ?><tr><td colspan="6" class="text-center">Tidak ada data penjualan pada periode ini.</td></tr><?php endif; ?></tbody><tfoot class="table-dark"><tr><th>Total</th><th><?= $total_pesanan ?></th><th>Rp <?= number_format($total_penjualan) ?></th><th>Rp <?= number_format($total_diskon) ?></th><th>Rp <?= number_format($total_ongkir) ?></th><th>Rp <?= number_format($total_penjualan - $total_diskon + $total_ongkir) ?></th></tr></tfoot></table></div></div>
            <?php endif; ?>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>