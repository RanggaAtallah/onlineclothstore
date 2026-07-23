<?php
session_start();
include 'config/koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login_user.php");
    exit;
}

$user_id = (int) $_SESSION['user_id'];
$result = mysqli_query($conn, "SELECT * FROM users WHERE id = $user_id");

if (!$result || mysqli_num_rows($result) == 0) {
    session_destroy();
    header("Location: login_user.php");
    exit;
}

$user = mysqli_fetch_assoc($result);

$error = '';
$success = '';

if (isset($_POST['update'])) {
    $nama   = trim($_POST['nama']);
    $alamat = trim($_POST['alamat']);
    $no_hp  = trim($_POST['no_hp']);
    $password = $_POST['password'];

    if (empty($nama)) {
        $error = "Nama tidak boleh kosong.";
    } else {
        $nama   = mysqli_real_escape_string($conn, $nama);
        $alamat = mysqli_real_escape_string($conn, $alamat);
        $no_hp  = mysqli_real_escape_string($conn, $no_hp);

        if (!empty($password)) {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $update = "UPDATE users SET 
                        nama = '$nama', 
                        alamat = '$alamat', 
                        no_hp = '$no_hp', 
                        password = '$hashed' 
                       WHERE id = $user_id";
        } else {
            $update = "UPDATE users SET 
                        nama = '$nama', 
                        alamat = '$alamat', 
                        no_hp = '$no_hp' 
                       WHERE id = $user_id";
        }

        if (mysqli_query($conn, $update)) {
            $_SESSION['user_nama'] = $nama;
            $success = "Profil berhasil diperbarui.";
            // Refresh data
            $result = mysqli_query($conn, "SELECT * FROM users WHERE id = $user_id");
            $user = mysqli_fetch_assoc($result);
        } else {
            $error = "Gagal update: " . mysqli_error($conn);
        }
    }
}

$page_title = 'Edit Profil · YESTEG';
include 'header.php';
include 'navbar.php';
?>

<div class="container mt-4 mb-5">
    <h3 class="mb-4"><i class="bi bi-pencil-square"></i> Edit Profil</h3>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php elseif ($success): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <div class="row">
        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="nama" class="form-control" 
                                   value="<?= htmlspecialchars($user['nama'] ?? '') ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" 
                                   value="<?= htmlspecialchars($user['email'] ?? '') ?>" disabled>
                            <small class="text-muted">Email tidak dapat diubah.</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Alamat</label>
                            <textarea name="alamat" class="form-control" rows="3"><?= htmlspecialchars($user['alamat'] ?? '') ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nomor HP</label>
                            <input type="text" name="no_hp" class="form-control" 
                                   value="<?= htmlspecialchars($user['no_hp'] ?? '') ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password Baru</label>
                            <input type="password" name="password" class="form-control" 
                                   placeholder="Kosongkan jika tidak diubah">
                        </div>

                        <button type="submit" name="update" class="btn btn-dark">
                            <i class="bi bi-check-lg"></i> Simpan Perubahan
                        </button>
                        <a href="profile.php" class="btn btn-outline-secondary ms-2">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h5><i class="bi bi-info-circle"></i> Informasi</h5>
                    <hr>
                    <p>Pastikan data Anda akurat untuk memudahkan proses pengiriman.</p>
                    <p>Password baru hanya perlu diisi jika Anda ingin mengganti password.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>