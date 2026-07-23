<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Jika sudah login, langsung ke admin
if (isset($_SESSION['login']) && $_SESSION['login'] === true) {
    header("Location: admin.php");
    exit;
}

$error = '';
if (isset($_POST['login'])) {
    if ($_POST['username'] == "admin" && $_POST['password'] == "123") {
        $_SESSION['login'] = true;
        header("Location: admin.php");
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin · YESTEG</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root {
            --black: #1e1e1e;
            --dark-gray: #2d2d2d;
            --white: #ffffff;
        }
        body {
            background: linear-gradient(135deg, #1e1e2f 0%, #2d2d44 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            font-family: 'Inter', sans-serif;
        }
        .login-card {
            background: var(--white);
            border-radius: 24px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
            padding: 3rem;
            max-width: 420px;
            width: 100%;
            margin: auto;
        }
        .login-card h3 {
            color: var(--black);
            font-weight: 700;
            letter-spacing: -0.5px;
        }
        .login-card .btn-dark {
            background-color: var(--black);
            border: none;
            padding: 0.8rem;
            font-weight: 600;
            border-radius: 30px;
            transition: all 0.2s;
        }
        .login-card .btn-dark:hover {
            background-color: var(--dark-gray);
            transform: translateY(-2px);
        }
        .form-control {
            border-radius: 30px;
            padding: 0.8rem 1.2rem;
            border: 1.5px solid #e0e0e0;
        }
        .form-control:focus {
            border-color: var(--black);
            box-shadow: 0 0 0 3px rgba(0,0,0,0.05);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="login-card">
            <div class="text-center mb-4">
                <h3>YESTEG<br><small class="text-muted">Admin Panel</small></h3>
            </div>
            <?php if ($error): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
                </div>
                <div class="mb-4">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                </div>
                <button type="submit" name="login" class="btn btn-dark w-100">Masuk</button>
                <div class="text-center mt-3">
                    <a href="../index.php" class="text-muted"><i class="bi bi-arrow-left"></i> Kembali ke Toko</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>