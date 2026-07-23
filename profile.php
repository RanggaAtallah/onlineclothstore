<?php
session_start();
include 'config/koneksi.php';

// Proteksi: harus login
if (!isset($_SESSION['user_id'])) {
    header("Location: login_user.php");
    exit;
}

$user_id = (int) $_SESSION['user_id'];

// Ambil data user langsung dengan query
$query = mysqli_query($conn, "SELECT * FROM users WHERE id = $user_id");

// Jika query gagal atau user tidak ditemukan
if (!$query || mysqli_num_rows($query) == 0) {
    // Hancurkan session dan redirect ke login
    session_destroy();
    header("Location: login_user.php?error=user_not_found");
    exit;
}

$user = mysqli_fetch_assoc($query);

// Pastikan variabel user adalah array dan memiliki kunci yang dibutuhkan
$nama   = isset($user['nama']) && $user['nama'] != '' ? htmlspecialchars($user['nama']) : '<span class="text-muted fst-italic">Belum diisi</span>';
$email  = isset($user['email']) && $user['email'] != '' ? htmlspecialchars($user['email']) : '<span class="text-muted fst-italic">Belum diisi</span>';
$alamat = isset($user['alamat']) && $user['alamat'] != '' ? nl2br(htmlspecialchars($user['alamat'])) : '<span class="text-muted fst-italic">Belum diisi</span>';
$no_hp  = isset($user['no_hp']) && $user['no_hp'] != '' ? htmlspecialchars($user['no_hp']) : '<span class="text-muted fst-italic">Belum diisi</span>';
$tgl    = isset($user['created_at']) ? date('d F Y', strtotime($user['created_at'])) : date('d F Y');

$page_title = 'Profil · ';
include 'header.php';
include 'navbar.php';
?>

<div class="container mt-4 mb-5">
    <h3 class="mb-4"><i class="bi bi-person-circle"></i> Profil Saya</h3>

    <div class="row">
        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <table class="table table-borderless">
                        <tr>
                            <th width="150">Nama</th>
                            <td><?= $nama ?></td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td><?= $email ?></td>
                        </tr>
                        <tr>
                            <th>Alamat</th>
                            <td><?= $alamat ?></td>
                        </tr>
                        <tr>
                            <th>Nomor HP</th>
                            <td><?= $no_hp ?></td>
                        </tr>
                        <tr>
                            <th>Bergabung Sejak</th>
                            <td><?= $tgl ?></td>
                        </tr>
                    </table>

                    <a href="edit_profile.php" class="btn btn-outline-dark btn-sm rounded-pill mt-2">
                        <i class="bi bi-pencil"></i> Edit Profil
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h5><i class="bi bi-tag"></i> Keuntungan Member</h5>
                    <hr>
                    <p><i class="bi bi-check-circle text-success"></i> Diskon 15% setiap pembelian</p>
                    <p><i class="bi bi-check-circle text-success"></i> Lacak pesanan real-time</p>
                    <p><i class="bi bi-check-circle text-success"></i> Wishlist produk favorit</p>
                    <p><i class="bi bi-check-circle text-success"></i> Checkout lebih cepat</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>