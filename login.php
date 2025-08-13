<?php
session_start();

// Jika sudah login
if (isset($_SESSION['login'])) {
    if ($_SESSION['role'] === 'admin') {
        header("location: admin/index.php");
    } else {
        header("location: petugas/index.php");
    }
    exit;
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Parkir</title>
    <?php require_once('template/css.php'); ?>
</head>
<body class="bg-light">

<div class="container d-flex flex-column min-vh-100 justify-content-center align-items-center">
    <div class="login-card shadow-lg rounded-4 overflow-hidden" style="width: 100%; max-width: 400px;">
        <div class="card-header bg-primary text-white p-4">
            <div class="d-flex align-items-center">
                <div class="bg-white rounded-circle p-2 me-3">
                    <i class="bi bi-lock-fill text-primary fs-4"></i>
                </div>
                <div>
                    <h4 class="mb-0 fw-semibold">login </h4>
                    <small class="opacity-75">Administrator / Petugas Login</small>
                </div>
            </div>
        </div>
        
        <div class="card-body p-4 bg-white">
            <form method="post" action="config/do_login.php">
                <div class="mb-3">
                    <label class="form-label small fw-semibold text-muted">Username</label>
                    <input type="text" class="form-control" name="username" required>
                </div>
                <div class="mb-4">
                    <label class="form-label small fw-semibold text-muted">Password</label>
                    <input type="password" class="form-control" name="password" required>
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                    <i class="bi bi-box-arrow-in-right me-2"></i> Login
                </button>
            </form>
        </div>
        
        <div class="card-footer bg-light p-3 text-center">
            <a href="index.php" class="text-decoration-none small text-muted">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Homepage
            </a>
            <div class="mt-2">
                <a href="register.php" class="btn btn-link small text-primary">Belum punya akun? Daftar di sini</a>
            </div>
        </div>
    </div>
</div>

<?php require_once('template/js.php'); ?>
</body>
</html>
